<?php
session_start();
include "db.php";
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? null;

// --- Action 1: (แก้ไข) ดึงสเปคอัตโนมัติจาก DB (ใช้ Logic ใหม่) ---
if ($action == 'get_auto_spec') {
    $use_case = $conn->real_escape_string($data['use_case'] ?? '');
    $budget = intval($data['budget'] ?? 0);

    if (empty($use_case) || $budget <= 0) {
        echo json_encode(['error' => 'Invalid use case or budget.']);
        exit;
    }

    try {
        // 1. (ใหม่) ค้นหาสเปคที่ดีที่สุดที่ "ไม่เกินงบ"
        $sql_template = "SELECT id, budget FROM spec_templates 
                         WHERE use_case = ? AND budget <= ? AND is_active = 1
                         ORDER BY budget DESC 
                         LIMIT 1";
        $stmt_template = $conn->prepare($sql_template);
        $stmt_template->bind_param("si", $use_case, $budget);
        $stmt_template->execute();
        $template_result = $stmt_template->get_result();

        $template = $template_result->fetch_assoc();
        $stmt_template->close();

        // 2. (ใหม่) Fallback: ถ้างบน้อยเกินไป (ไม่เจอเลย) ให้เอา "สเปคที่ถูกที่สุด" ของการใช้งานนั้น
        if (!$template) {
            $sql_fallback = "SELECT id, budget FROM spec_templates
                              WHERE use_case = ? AND is_active = 1
                              ORDER BY budget ASC
                              LIMIT 1";
            $stmt_fallback = $conn->prepare($sql_fallback);
            $stmt_fallback->bind_param("s", $use_case);
            $stmt_fallback->execute();
            $template = $stmt_fallback->get_result()->fetch_assoc();
            $stmt_fallback->close();
        }

        if (!$template) {
            echo json_encode(['error' => 'ไม่พบสเปคอัตโนมัติสำหรับการใช้งานนี้ (แอดมินยังไม่ไดเพิ่ม)']);
            exit;
        }

        $template_id = $template['id'];
        $template_budget = $template['budget']; // (ใหม่) ส่งงบของสเปคกลับไปด้วย

        // 3. ดึง Product ID จาก Template ที่ได้
        $sql_parts = "SELECT stp.product_id, stp.component_key, 
                             p.product_name, p.price, p.stock_quantity,
                             (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
                      FROM spec_template_parts stp
                      JOIN products p ON stp.product_id = p.product_id
                      WHERE stp.template_id = ?";

        $stmt_parts = $conn->prepare($sql_parts);
        $stmt_parts->bind_param("i", $template_id);
        $stmt_parts->execute();
        $result = $stmt_parts->get_result();
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        $stmt_parts->close();

        // (ใหม่) ส่งงบของ template กลับไปให้ JavaScript ด้วย
        echo json_encode(['products' => $products, 'template_budget' => $template_budget]);
    } catch (Exception $e) {
        echo json_encode(['error' => 'Failed to fetch auto-spec: ' . $e->getMessage()]);
    }
    exit;
}

// --- Action 2: ดึงข้อมูลสินค้าจาก ID (เหมือนเดิม) ---
if ($action == 'get_products_by_ids') {
    $product_ids = $data['product_ids'] ?? [];
    if (empty($product_ids)) {
        echo json_encode([]);
        exit;
    }
    $ids = array_map('intval', $product_ids);
    if (empty($ids)) {
        echo json_encode([]);
        exit;
    }
    $in_placeholders = implode(',', array_fill(0, count($ids), '?'));
    $param_types = str_repeat('i', count($ids));
    $sql = "SELECT p.product_id, p.product_name, p.price, p.stock_quantity,
                   (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
            FROM products p WHERE p.product_id IN ($in_placeholders)";
    try {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($param_types, ...$ids);
        $stmt->execute();
        $result = $stmt->get_result();
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[] = $row;
        }
        $stmt->close();
        echo json_encode($products);
    } catch (Exception $e) {
        error_log("Fetch IDs Error: " . $e->getMessage());
        echo json_encode(['error' => 'Failed to fetch product details: ' . $e->getMessage()]);
    }
    exit;
}

// --- Action 3: (แก้ไข) ดึง Component ที่เข้ากันได้ (เพิ่ม Cooler, Monitor) ---
if ($action == 'get_compatible_components') {
    $current_selection = $data['current_selection'] ?? [];
    $target_category_id = intval($data['target_category_id'] ?? 0);

    if ($target_category_id <= 0) {
        echo json_encode(['error' => 'Invalid target category ID.']);
        exit;
    }

    $sql = "SELECT p.product_id, p.product_name, p.price, p.stock_quantity,
                   (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
            FROM products p ";

    $joins = [];
    $where_clauses = ["p.category_id = ?", "p.stock_quantity > 0"];
    $params = [$target_category_id];
    $param_types = "i";

    // --- ตรรกะ Compatibility ---
    // 1. ถ้าเลือก Mainboard (cat=4) และมี CPU
    if ($target_category_id == 4 && isset($current_selection['cpu']['id'])) {
        $cpu_id = intval($current_selection['cpu']['id']);
        $joins[] = "JOIN mainboard_details md ON p.product_id = md.product_id";
        $where_clauses[] = "md.cpu_socket = (SELECT socket_type FROM cpu_details WHERE product_id = ?)";
        $params[] = $cpu_id;
        $param_types .= "i";
    }
    // 2. ถ้าเลือก CPU (cat=2) และมี Mainboard
    elseif ($target_category_id == 2 && isset($current_selection['mainboard']['id'])) {
        $mb_id = intval($current_selection['mainboard']['id']);
        $joins[] = "JOIN cpu_details cd ON p.product_id = cd.product_id";
        $where_clauses[] = "cd.socket_type = (SELECT cpu_socket FROM mainboard_details WHERE product_id = ?)";
        $params[] = $mb_id;
        $param_types .= "i";
    }
    // 3. ถ้าเลือก RAM (cat=5) และมี Mainboard
    elseif ($target_category_id == 5 && isset($current_selection['mainboard']['id'])) {
        $mb_id = intval($current_selection['mainboard']['id']);
        $joins[] = "JOIN ram_details rd ON p.product_id = rd.product_id";
        $where_clauses[] = "rd.memory_type = (SELECT memory_type FROM mainboard_details WHERE product_id = ?)";
        $params[] = $mb_id;
        $param_types .= "i";
    }
    // 4. (ใหม่) ถ้าเลือก Cooler (cat=9) และมี CPU
    elseif ($target_category_id == 9 && isset($current_selection['cpu']['id'])) {
        $cpu_id = intval($current_selection['cpu']['id']);
        $joins[] = "JOIN cooling_details csd ON p.product_id = csd.product_id";
        // เช็กว่า cpu_socket ของ Cooler (Text) มี Socket ของ CPU (Text) อยู่หรือไม่
        $where_clauses[] = "csd.cpu_socket LIKE CONCAT('%', (SELECT socket_type FROM cpu_details WHERE product_id = ?), '%')";
        $params[] = $cpu_id;
        $param_types .= "i";
    }
    // 5. ถ้าเลือก Case (cat=8) และมี Mainboard
    elseif ($target_category_id == 8 && isset($current_selection['mainboard']['id'])) {
        $mb_id = intval($current_selection['mainboard']['id']);
        $joins[] = "JOIN case_details cased ON p.product_id = cased.product_id";
        $where_clauses[] = "cased.mainboard_support LIKE CONCAT('%', (SELECT form_factor FROM mainboard_details WHERE product_id = ?), '%')";
        $params[] = $mb_id;
        $param_types .= "i";
    }
    // 6. ถ้าเลือก PSU (cat=7)
    elseif ($target_category_id == 7) {
        $joins[] = "JOIN power_supply_details psud ON p.product_id = psud.product_id";
        $estimated_wattage = 150; // Base
        if (isset($current_selection['cpu']['id'])) {
            $cpu_tdp_q = $conn->query("SELECT default_tdp FROM cpu_details WHERE product_id = " . intval($current_selection['cpu']['id']));
            if ($cpu_tdp_q && $cpu_tdp_row = $cpu_tdp_q->fetch_assoc()) {
                preg_match('/(\d+)/', $cpu_tdp_row['default_tdp'], $matches);
                if (isset($matches[1])) $estimated_wattage += intval($matches[1]);
            }
        }
        if (isset($current_selection['gpu']['id'])) {
            $gpu_req_q = $conn->query("SELECT power_requirement FROM vga_details WHERE product_id = " . intval($current_selection['gpu']['id']));
            if ($gpu_req_q && $gpu_req_row = $gpu_req_q->fetch_assoc()) {
                preg_match('/(\d+)/', $gpu_req_row['power_requirement'], $matches);
                if (isset($matches[1])) $estimated_wattage += intval($matches[1]) * 0.6;
            }
        }
        $required_psu_wattage = ceil($estimated_wattage * 1.2);
        $where_clauses[] = "CAST(REGEXP_REPLACE(psud.continuous_power_w, '[^0-9]+', '') AS UNSIGNED) >= ?";
        $params[] = $required_psu_wattage;
        $param_types .= "i";
    }
    // 7. (ใหม่) ถ้าเลือก Monitor (cat=10)
    elseif ($target_category_id == 10) {
        // ไม่ต้องมี Logic พิเศษ
        // จะใช้ Query พื้นฐาน (category_id = 10)
    }

    // --- รวม Query ---
    if (!empty($joins)) {
        $sql .= " " . implode(" ", $joins);
    }
    if (!empty($where_clauses)) {
        $sql .= " WHERE " . implode(" AND ", $where_clauses);
    }
    $sql .= " ORDER BY p.price ASC";

    try {
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("SQL prepare failed: " . $conn->error . " | Query: " . $sql);
        }
        if (!empty($params)) {
            $stmt->bind_param($param_types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $components = [];
        while ($row = $result->fetch_assoc()) {
            $components[] = $row;
        }
        $stmt->close();
        echo json_encode($components);
    } catch (Exception $e) {
        error_log("Fetch Component Error: " . $e->getMessage());
        echo json_encode(['error' => 'เกิดข้อผิดพลาดในการดึงข้อมูลส่วนประกอบ']);
    }
    exit;
}

// ถ้าไม่มี action ที่ตรง
echo json_encode(['error' => 'Invalid action specified.']);
