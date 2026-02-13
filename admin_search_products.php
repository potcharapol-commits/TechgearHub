<?php
include("db.php");
header('Content-Type: application/json');

$term = isset($_GET['term']) ? $conn->real_escape_string($_GET['term']) : '';
$cat_id = isset($_GET['cat_id']) ? intval($_GET['cat_id']) : 0;

// (ใหม่) รับ Filters ความเข้ากันได้
$socket_filter = isset($_GET['socket']) ? $conn->real_escape_string($_GET['socket']) : '';
$ram_type_filter = isset($_GET['ram_type']) ? $conn->real_escape_string($_GET['ram_type']) : '';

if ($cat_id == 0) {
    echo json_encode(['results' => []]);
    exit;
}

// (ใหม่) สร้าง SQL ที่ซับซ้อนขึ้น
$sql = "SELECT p.product_id, p.product_name, p.price, 
               cd.socket_type, 
               md.cpu_socket, md.memory_type 
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.category_id
        LEFT JOIN cpu_details cd ON p.product_id = cd.product_id
        LEFT JOIN mainboard_details md ON p.product_id = md.product_id
        WHERE p.category_id = ? AND p.product_name LIKE ?";

// (ใหม่) เพิ่มเงื่อนไขการกรอง (Filter)
$params = ["i", "s"];
$param_values = [$cat_id, "%" . $term . "%"];

// 1. กรอง Mainboard ตาม Socket ของ CPU
if ($cat_id == 4 && !empty($socket_filter)) { // 4 = Mainboard
    $sql .= " AND md.cpu_socket = ?";
    $params[0] .= "s";
    $param_values[] = $socket_filter;
}

// 2. กรอง RAM ตาม Memory Type ของ Mainboard
if ($cat_id == 5 && !empty($ram_type_filter)) { // 5 = RAM
    $sql .= " AND (p.product_name LIKE ? OR p.product_name LIKE 'DDR5%')"; // (ตัวอย่างการกรองแรม, ควรใช้ตาราง ram_details ถ้ามี)
    $params[0] .= "s";
    $param_values[] = "%" . $ram_type_filter . "%";
}

$sql .= " LIMIT 20";

$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param(implode("", $params), ...$param_values);
    $stmt->execute();
    $result = $stmt->get_result();

    $products = [];
    while ($row = $result->fetch_assoc()) {
        // (ใหม่) ส่งข้อมูลสำคัญกลับไปเป็น JSON
        $products[] = [
            'id' => $row['product_id'],
            'text' => $row['product_name'] . " (" . number_format($row['price'], 0) . " บ.)",
            'price' => $row['price'], // <-- สำคัญมากสำหรับ Price Control
            'socket_type' => $row['socket_type'], // <-- สำคัญมากสำหรับ Compatibility
            'cpu_socket' => $row['cpu_socket'],
            'memory_type' => $row['memory_type']
        ];
    }
    echo json_encode(['results' => $products]);
} else {
    echo json_encode(['error' => $conn->error]);
}
