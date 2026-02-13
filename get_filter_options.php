<?php
include 'db.php';
header('Content-Type: application/json');

$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

if ($category_id === 0) {
    echo json_encode([]); // ถ้าเป็น "สินค้าทั้งหมด" ก็ไม่มีตัวกรอง
    exit;
}

// 1. Map ตารางรายละเอียด (เหมือนใน fetch_products.php)
$details_tables = [
    1 => 'notebook_details',
    2 => 'cpu_details',
    3 => 'vga_details',
    4 => 'mainboard_details',
    5 => 'ram_details',
    6 => 'storage_details',
    7 => 'power_supply_details',
    8 => 'case_details',
    9 => 'cooling_details',
    10 => 'monitor_details',
    // (หมวดหมู่อื่นๆ ที่ไม่มีตารางรายละเอียด จะไม่ถูกกรอง)
];

// ... (โค้ดส่วน $details_tables) ...

if (!isset($details_tables[$category_id])) {
    echo json_encode([]); // หมวดหมู่นี้ไม่มีตารางให้กรอง
    exit;
}

$table_name = $details_tables[$category_id];

// 2. (สำคัญ) ระบุว่าคอลัมน์ไหนบ้างที่เราจะใช้เป็นตัวกรอง
// (อัปเดตใหม่ให้ครอบคลุมและละเอียดขึ้น)
$filterable_columns = [];
switch ($category_id) {
    case 1: // Notebooks
        $filterable_columns = ['brand', 'cpu_brand', 'graphics_brand', 'screen_size_inch', 'resolution', 'ram_size_gb'];
        break;
    case 2: // CPUs
        $filterable_columns = ['brand', 'series', 'socket_type', 'cores', 'threads'];
        break;
    case 3: // Graphics Cards (VGA)
        $filterable_columns = ['brand', 'chipset_brand', 'series', 'memory_size_gb'];
        break;
    case 4: // Motherboards
        $filterable_columns = ['brand', 'cpu_socket', 'chipset', 'form_factor', 'memory_type'];
        break;
    case 5: // RAM
        $filterable_columns = ['brand', 'memory_type', 'capacity_gb', 'speed_mhz'];
        break;
    case 6: // Storage (SSDs/HDDs)
        $filterable_columns = ['brand', 'type', 'capacity_gb', 'interface'];
        break;
    case 7: // Power Supplies (PSU)
        $filterable_columns = ['brand', 'continuous_power_w', 'efficiency_rating'];
        break;
    case 8: // Cases
        $filterable_columns = ['brand', 'case_type', 'mainboard_support'];
        break;
    case 9: // Cooling Systems
        $filterable_columns = ['brand', 'cooler_type', 'cpu_socket'];
        break;
    case 10: // Monitors
        $filterable_columns = ['brand', 'screen_size_inch', 'resolution', 'panel_type', 'refresh_rate_hz'];
        break;
    case 11: // Keyboards
        $filterable_columns = ['brand', 'switch_type', 'connection_type', 'layout'];
        break;
    case 12: // Mouse
        $filterable_columns = ['brand', 'sensor_type', 'connection_type'];
        break;
    case 13: // Headsets
        $filterable_columns = ['brand', 'connection_type'];
        break;
    case 16: // Gaming Chairs
        $filterable_columns = ['brand', 'material'];
        break;
        // (หมวดหมู่อื่นๆ ที่ไม่มีตัวกรองที่น่าสนใจ เช่น 14, 15, 17, 18 จะส่งค่าว่างไป)
}

if (empty($filterable_columns)) {
    echo json_encode([]);
    exit;
}

// 3. สร้าง Query เพื่อดึงค่าที่ไม่ซ้ำกัน (DISTINCT)
// ... (โค้ดส่วนที่เหลือของไฟล์ get_filter_options.php ให้คงไว้เหมือนเดิม) ...

// 3. สร้าง Query เพื่อดึงค่าที่ไม่ซ้ำกัน (DISTINCT)
$filters = [];
foreach ($filterable_columns as $column) {
    // ตรวจสอบว่าคอลัมน์มีอยู่จริงหรือไม่ (ป้องกัน SQL Error)
    $check_col_sql = "SHOW COLUMNS FROM `$table_name` LIKE '$column'";
    $col_result = $conn->query($check_col_sql);

    if ($col_result && $col_result->num_rows > 0) {
        // ดึงค่า DISTINCT
        $sql = "SELECT DISTINCT `$column` FROM `$table_name` WHERE `$column` IS NOT NULL AND `$column` != '' ORDER BY `$column` ASC";
        $result = $conn->query($sql);
        $options = [];
        while ($row = $result->fetch_assoc()) {
            $options[] = $row[$column];
        }

        if (!empty($options)) {
            $filters[$column] = $options;
        }
    }
}

echo json_encode($filters);
$conn->close();
