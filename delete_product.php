<?php
// (ใหม่) include header ซึ่งจะจัดการ session และ security ให้เอง
include("admin_header.php");
include("db.php");

// (แก้ไข) ใช้ intval
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: admin_products.php");
    exit();
}

// 3. (ใหม่) ดึง Category ID เพื่อหาตาราง Detail
$product = $conn->query("SELECT category_id FROM products WHERE product_id = $id")->fetch_assoc();
if (!$product) {
    header("Location: admin_products.php?msg=notfound");
    exit();
}
$category_id = $product['category_id'];

// 4. (ใหม่) $tableMap 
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

// 5. (ใหม่) ใช้ Transaction เพื่อลบข้อมูลทั้งหมด
$conn->begin_transaction();
try {
    // ก. ลบจากตาราง Detail (ถ้ามี)
    if ($detailTable) {
        $table_check = $conn->query("SHOW TABLES LIKE '$detailTable'");
        if ($table_check->num_rows > 0) {
            $conn->query("DELETE FROM $detailTable WHERE product_id = $id");
        }
    }

    // ข. ลบรูปภาพ (เหมือนเดิม แต่ควรลบไฟล์จริงด้วย)
    $imgResult = $conn->query("SELECT image_url FROM product_images WHERE product_id = $id");
    while ($img = $imgResult->fetch_assoc()) {
        if (!empty($img['image_url']) && file_exists($img['image_url'])) {
            unlink($img['image_url']); // ลบไฟล์รูปในโฟลเดอร์
        }
    }
    $conn->query("DELETE FROM product_images WHERE product_id = $id");

    // ค. ลบจาก cart_items (ป้องกัน Foreign Key Error)
    $conn->query("DELETE FROM cart_items WHERE product_id = $id");

    // ง. ลบจาก order_items (*** ข้อควรระวัง: ทำให้ประวัติออเดอร์เก่าเสียหาย ***)
    // $conn->query("DELETE FROM order_items WHERE product_id = $id");
    // หมายเหตุ: การลบแบบนี้จะทำให้แอดมินดูรายละเอียดออเดอร์เก่าที่มีสินค้านี้ไม่ได้
    // ในระบบจริง จะใช้วิธี "ซ่อน" สินค้า (Soft Delete) แต่ในโปรเจกต์นี้ การลบ (Hard Delete) จะง่ายกว่า

    // จ. (ใหม่) ลบจาก spec_template_parts (ป้องกัน Foreign Key Error)
    $conn->query("DELETE FROM spec_template_parts WHERE product_id = $id");

    // ฉ. ลบสินค้าหลัก
    $conn->query("DELETE FROM products WHERE product_id = $id");

    // ถ้่าทำสำเร็จทั้งหมด
    $conn->commit();
    header("Location: admin_products.php?msg=deleted");
    exit();
} catch (Exception $e) {
    // ถ้ามีอะไรพลาดสักอย่าง ให้ย้อนกลับทั้งหมด
    $conn->rollback();
    // (สำหรับ Debug) echo "Failed: " . $e->getMessage();
    header("Location: admin_products.php?msg=delete_error");
    exit();
}

// (ใหม่) ส่วนนี้ไม่จำเป็นแล้ว เพราะ header อยู่ด้านบน
// แต่เราจะเพิ่ม closing tag
?>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>