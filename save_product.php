<?php
$conn = new mysqli("localhost", "root", "", "project");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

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


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST['product_name'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];
    $category_id = $_POST['category_id'];

    // ✅ insert products
    $sql = "INSERT INTO products (product_name, price, stock_quantity, category_id)
            VALUES ('$product_name', '$price', '$stock_quantity', '$category_id')";
    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;

        // ✅ upload images
        foreach ($_FILES['image']['tmp_name'] as $i => $tmp) {
            if ($_FILES['image']['error'][$i] == 0) {
                $target_dir = "uploads/";
                if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
                $file_name = time() . "_" . basename($_FILES["image"]["name"][$i]);
                $target_file = $target_dir . $file_name;
                move_uploaded_file($tmp, $target_file);
                $conn->query("INSERT INTO product_images (product_id, image_url) VALUES ('$last_id', '$target_file')");
            }
        }

        // ✅ insert details (dynamic)
        if (isset($map[$category_id])) {
            $table = $map[$category_id];
            $cols = [];
            $vals = [];
            $result = $conn->query("SHOW COLUMNS FROM $table");
            while ($row = $result->fetch_assoc()) {
                $col = $row['Field'];
                if ($col == "product_id") continue;
                $cols[] = $col;
                $vals[] = "'" . ($conn->real_escape_string($_POST[$col] ?? "")) . "'";
            }
            if (!empty($cols)) {
                $sql = "INSERT INTO $table (product_id," . implode(",", $cols) . ")
                        VALUES ('$last_id'," . implode(",", $vals) . ")";
                $conn->query($sql);
            }
        }

        echo "<p style='color:green;'>✅ เพิ่มสินค้าเรียบร้อย!</p>";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
