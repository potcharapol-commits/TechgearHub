<?php
session_start();
// (ป้องกัน) เช็กสิทธิ์ Admin ก่อน
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}
include("db.php");
header('Content-Type: application/json');

if (!isset($_GET['category_id'])) {
    echo json_encode(['error' => 'No category ID specified']);
    exit;
}

$category_id = intval($_GET['category_id']);

// ใช้ $tableMap เดียวกับใน edit_product.php
$tableMap = [
    1 => "notebook_details",
    2 => "cpu_details",
    3 => "vga_details",
    4 => "mainboard_details",
    5 => "ram_details",
    6 => "storage_details",
    7 => "power_supply_details",
    8 => "case_details",
    9 => "cooling_details",
    10 => "monitor_details",
    11 => "keyboard_details",
    12 => "mouse_details",
    13 => "headset_details",
    14 => "accessories_details",
    15 => "mousepad_details",
    16 => "gaming_chair_details",
    17 => "gaming_table_details",
    18 => "software_details"
];

$detailTable = $tableMap[$category_id] ?? null;
$columns = [];

if ($detailTable) {
    try {
        $columnsRes = $conn->query("SHOW COLUMNS FROM `$detailTable`");
        if (!$columnsRes) {
            throw new Exception("Table not found or query failed: $detailTable");
        }
        while ($col = $columnsRes->fetch_assoc()) {
            if ($col['Field'] == 'product_id') continue; // ข้าม product_id
            $columns[] = $col['Field'];
        }
        echo json_encode(['fields' => $columns]);
    } catch (Exception $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
} else {
    // ถ้าไม่มีตารางรายละเอียด (เช่น หมวดหมู่ทั่วไป) ให้ส่ง array ว่าง
    echo json_encode(['fields' => []]);
}
