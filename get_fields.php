<?php
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// แมป category_id → table name
$map = [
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

$cat = $_GET['cat'] ?? null;
if ($cat && isset($map[$cat])) {
    $table = $map[$cat];
    $fields = [];
    $result = $conn->query("SHOW COLUMNS FROM $table");
    while ($row = $result->fetch_assoc()) {
        if ($row['Field'] != "product_id") { // ไม่ให้แสดง product_id
            $fields[] = $row['Field'];
        }
    }
    echo json_encode(["table" => $table, "fields" => $fields]);
} else {
    echo json_encode(["table" => "", "fields" => []]);
}
