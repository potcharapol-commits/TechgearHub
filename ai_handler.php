<?php
// ai_handler.php (ฉบับโค้ดซับซ้อน - แก้ปัญหา AI อ่านบท)

session_start();
set_time_limit(300);
header('Content-Type: application/json; charset=UTF-8');
include 'db.php';

// -----------------------------------------------------------------
// [FIX 1] "ผ่าตัด" ฟังก์ชัน searchProducts ให้ฉลาดขึ้น
// -----------------------------------------------------------------
function searchProducts($conn, $query)
{
    if (!$conn || $conn->connect_error) {
        return "Error: ไม่สามารถเชื่อมต่อฐานข้อมูลได้";
    }

    $context = "";
    $keywords = [];
    $types = "";
    $params = [];
    $sql = "";

    // 1. [COMPLEX LOGIC] ตรวจจับ "รุ่นสินค้า" (เช่น Ryzen 5 5500, RTX 4060)
    preg_match_all('/\b(ryzen|core|i[3579]|rtx|gtx|rx)[\s-]?(\d{4,5}[kfx]?)\b/i', $query, $model_matches);

    // 2. [COMPLEX LOGIC] ตรวจจับ "หมวดหมู่" (เช่น เคส, การ์ดจอ)
    preg_match_all('/\b(cpu|การ์ดจอ|เคส|ram|ssd|mainboard|power supply)\b/i', $query, $category_matches);

    // 3. [COMPLEX LOGIC] ตรวจจับ "งบประมาณ" (เช่น 15000, ไม่เกิน 2000)
    preg_match('/(งบ|ราคา|ไม่เกิน)\s*([\d,]+)/', $query, $price_match);
    $price_limit = null;
    if ($price_match) {
        $price_limit = (int) str_replace(',', '', $price_match[2]);
    }

    // --- เริ่มสร้าง SQL ---
    $sql = "SELECT product_name, price, stock_quantity, category_name FROM v_product_list WHERE 1=1";
    $conditions = [];

    if (!empty($model_matches[0])) {
        // --- A. ถ้าเจอรุ่นสินค้า (ฉลาดที่สุด) ---
        // (เช่น "Ryzen 5 5500", "RTX 4060")
        foreach ($model_matches[0] as $model_name) {
            $conditions[] = "product_name LIKE ?";
            $types .= "s";
            $params[] = "%" . $model_name . "%";
        }
        $sql .= " AND (" . implode(' OR ', $conditions) . ")"; // ค้นหาทุกรุ่นที่เจอ
    } else {
        // --- B. ถ้าไม่เจอรุ่น (ค้นหาแบบ AND) ---
        preg_match_all('/\b\w{3,}\b/u', $query, $general_matches);
        $keywords = $general_matches[0];

        if (empty($keywords)) return "ไม่พบข้อมูลสินค้า (คีย์เวิร์ดสั้นไป)";

        foreach ($keywords as $word) {
            // กรองคำทั่วไปที่ทำข้อมูล "สกปรก"
            if (in_array(strtolower($word), ['บาท', 'ครับ', 'ค่ะ', 'และ', 'กับ'])) continue;

            $conditions[] = "product_name LIKE ?";
            $types .= "s";
            $params[] = "%" . $word . "%";
        }
        if (!empty($conditions)) {
            $sql .= " AND " . implode(' AND ', $conditions); // ใช้ AND เพื่อให้แม่นยำ
        }
    }

    // 4. [COMPLEX LOGIC] เพิ่มเงื่อนไข "งบประมาณ" (ถ้ามี)
    if ($price_limit !== null) {
        $sql .= " AND price <= ?";
        $types .= "i";
        $params[] = $price_limit;
    }

    $sql .= " LIMIT 5"; // ส่งให้ AI ไม่เกิน 5 รายการ

    // --- 5. รัน SQL ---
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        return "Error: SQL prepare failed 1";
    }
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    // 6. [COMPLEX LOGIC] Fallback: ถ้า AND ไม่เจอ ให้ลอง OR
    if ($result->num_rows == 0 && empty($model_matches[0]) && !empty($conditions)) {

        // ต้อง re-build params ใหม่สำหรับ OR (โดยไม่เอางบ)
        $or_conditions = [];
        $or_types = "";
        $or_params = [];
        foreach ($keywords as $word) {
            if (in_array(strtolower($word), ['บาท', 'ครับ', 'ค่ะ', 'และ', 'กับ'])) continue;
            $or_conditions[] = "product_name LIKE ?";
            $or_types .= "s";
            $or_params[] = "%" . $word . "%";
        }

        if (empty($or_conditions)) {
            return "ไม่พบข้อมูลสินค้าที่ตรงกับคำว่า: " . htmlspecialchars($query);
        }

        $sql = "SELECT product_name, price, stock_quantity, category_name FROM v_product_list WHERE "
            . implode(' OR ', $or_conditions); // เปลี่ยนกลับเป็น OR

        if ($price_limit !== null) {
            $sql .= " AND price <= ?";
            $or_types .= "i";
            $or_params[] = $price_limit;
        }
        $sql .= " LIMIT 3"; // ลดจำนวนลง

        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            return "Error: SQL prepare failed 2";
        }
        $stmt->bind_param($or_types, ...$or_params);
        $stmt->execute();
        $result = $stmt->get_result();
    }

    // --- 7. สรุป Context ---
    if ($result->num_rows == 0) {
        return "ไม่พบสินค้าที่ตรงกับคำว่า: " . htmlspecialchars($query);
    }
    $context = "ข้อมูลสินค้าที่เกี่ยวข้อง (ใช้สรุปตอบ):\n";
    while ($row = $result->fetch_assoc()) {
        $context .= "- " . $row['product_name'] . " (ราคา: " . number_format($row['price']) . " บาท)\n";
    }
    $stmt->close();
    return $context;
}
// --- จบฟังก์ชันค้นหาสินค้า ---

$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);
$userMessage = $input['message'] ?? '';

if (empty($userMessage)) {
    echo json_encode(['reply' => 'กรุณาพิมพ์ข้อความ']);
    exit;
}

// -----------------------------------------------------------------
// [FIX 2] ดัก Hard-code (เหมือนเดิม)
// -----------------------------------------------------------------
$norm_msg = strtolower(trim($userMessage));
$hardcoded_reply = null;

if (preg_match('/^(สวัสดี|hi|hello|ดีครับ)$/i', $norm_msg)) {
    $hardcoded_reply = 'สวัสดีครับ! TechGear Hub ยินดีให้บริการครับ สอบถามสเปคคอมได้เลย';
} else if (preg_match('/(ทำอะไรได้บ้าง|ช่วยอะไรได้บ้าง|คุณคือใคร)/i', $norm_msg)) {
    $hardcoded_reply = "ผมคือ AI Spec Advisor ครับ! ผมช่วยคุณได้ 3 เรื่องหลักๆ:
1.  **แนะนำสินค้า:** เช่น 'หาเคสคอม งบ 1500'
2.  **เปรียบเทียบสเปค:** เช่น 'การ์ดจอ A กับ B อันไหนดีกว่า'
3.  **จัดสเปคคอม:** เช่น 'จัดสเปคคอมเล่นเกม 30000'
ลองถามได้เลยครับ!";
} else if (preg_match('/(จัดสเปค|ขอคำแนะนำในการจัดสเปค|ประกอบคอม)/i', $norm_msg)) {
    $hardcoded_reply = "ยินดีครับ! 💻
    เพื่อให้ผมจัดสเปคที่เหมาะกับคุณที่สุด รบกวนขอ 2 อย่างครับ:
    1.  **งบประมาณทั้งหมด** (เช่น 'งบ 25,000 บาท')
    2.  **การใช้งานหลัก** (เช่น 'เล่นเกม', 'ทำงานกราฟิก', 'ตัดต่อวิดีโอ')
    พิมพ์บอกผมได้เลยครับ!";
}

if (!isset($_SESSION['chat_history_messages'])) {
    $_SESSION['chat_history_messages'] = [];
}
$_SESSION['chat_history_messages'][] = ["role" => "user", "content" => $userMessage];

if ($hardcoded_reply !== null) {
    $_SESSION['chat_history_messages'][] = ["role" => "assistant", "content" => $hardcoded_reply];
    echo json_encode(['reply' => $hardcoded_reply]);
    exit;
}

// -----------------------------------------------------------------
// [FIX 3] "กฎ" ที่โหดและมีตัวอย่าง (Few-shot Prompting)
// -----------------------------------------------------------------

// 1. สร้าง "กฎ" ที่เข้มงวด
$systemPrompt = "คุณคือ 'AI Spec Advisor' ผู้เชี่ยวชาญคอมจากร้าน TechGear Hub

**กฎข้อบังคับ (สำคัญที่สุด):**
1.  **ตอบสั้นๆ (ไม่เกิน 3-4 ประโยค)** และเป็นภาษาไทย
2.  **ห้ามอ่าน 'ข้อมูลสินค้า' ออกมาตรงๆ**
3.  ให้ **'สรุป'** ข้อมูลนั้นเพื่อตอบคำถามลูกค้าเท่านั้น

**ตัวอย่างที่ 'ผิด' (ห้ามทำเด็ดขาด):**
User: ขอข้อมูล Ryzen 5 5500
Assistant: ข้อมูลสินค้าที่เกี่ยวข้อง: - Ryzen 5 5500 (ราคา: 3,000 บาท)... (นี่คือการอ่านบท ห้ามทำ!)

**ตัวอย่างที่ 'ถูก' (ต้องทำ):**
User: ขอข้อมูล Ryzen 5 5500
Assistant: Ryzen 5 5500 ที่ร้านเรามี ราคา 3,000 บาทครับ เป็น CPU ที่คุ้มค่าสำหรับ... (นี่คือการสรุป)";


// 2. [NEW] แยกตรรกะการส่ง Context
$messages_to_send = [];

// 3. [NEW] ใส่ "บทบาท" (System Prompt) ที่มี "กฎ" และ "ตัวอย่าง"
$messages_to_send[] = ["role" => "system", "content" => $systemPrompt];

// 4. [NEW] ค้นหาข้อมูลสินค้า (Context)
$productContext = searchProducts($conn, $userMessage);

// 5. [NEW] ใส่ Context เป็น "ประวัติแชทจำลอง" (เทคนิค RAG ที่ถูกต้อง)
// (นี่คือการ "สอน" AI ว่าข้อมูลนี้คืออะไร โดยไม่ปนกับ "กฎ")
if (!str_starts_with($productContext, 'Error:') && !str_starts_with($productContext, 'ไม่พบ')) {
    $messages_to_send[] = [
        "role" => "user",
        "content" => "นี่คือข้อมูลสินค้าที่ฉันค้นเจอในฐานข้อมูล: \n" . $productContext
    ];
    $messages_to_send[] = [
        "role" => "assistant",
        "content" => "รับทราบครับ ขอบคุณสำหรับข้อมูล" // บังคับให้ AI "รับทราบ" ข้อมูลก่อน
    ];
}

// 6. [NEW] ใส่ "ประวัติแชทจริง" (เพื่อให้ AI มีความจำ)
foreach ($_SESSION['chat_history_messages'] as $message) {
    $messages_to_send[] = $message;
}

// --- ส่วน cURL (เหมือนเดิม) ---
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost:5001/chat");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['messages' => $messages_to_send]));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_TIMEOUT, 300);

$response_json = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// (ส่วน Error Handling และการบันทึก Session เหมือนเดิม)
if ($response_json === false) {
    echo json_encode(['reply' => 'Error: cURL failed ' . curl_error($ch)]);
} else if ($httpcode != 200) {
    echo json_encode(['reply' => 'Error: Python server returned ' . $httpcode . ' ' . $response_json]);
} else {
    $response_data = json_decode($response_json, true);
    $ai_reply = $response_data['reply'] ?? 'Error: No reply key';
    $_SESSION['chat_history_messages'][] = ["role" => "assistant", "content" => $ai_reply];
    echo json_encode(['reply' => $ai_reply]);
}

$conn->close();
