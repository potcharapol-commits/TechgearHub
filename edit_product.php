<?php
include("admin_header.php"); // (ใหม่) Header จัดการ Security
include("db.php");

if (!isset($_GET['id'])) {
    header("Location: admin_products.php");
    exit();
}
$id = intval($_GET['id']);

$product = $conn->query("SELECT * FROM products WHERE product_id = $id")->fetch_assoc();
if (!$product) {
    die("Product not found!");
}
$image = $conn->query("SELECT * FROM product_images WHERE product_id = $id")->fetch_assoc();
$category_id = $product['category_id'];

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
$detail = [];
$columns = [];

if ($detailTable) {
    // (ใหม่) ตรวจสอบว่าตาราง Detail มีจริง
    $table_check = $conn->query("SHOW TABLES LIKE '$detailTable'");
    if ($table_check->num_rows > 0) {
        $columnsRes = $conn->query("SHOW COLUMNS FROM $detailTable");
        while ($col = $columnsRes->fetch_assoc()) {
            $columns[] = $col['Field'];
        }
        $detailRes = $conn->query("SELECT * FROM $detailTable WHERE product_id = $id");
        if ($detailRes->num_rows > 0) {
            $detail = $detailRes->fetch_assoc();
        }
    } else {
        $detailTable = null; // ถ้าตารางไม่มีอยู่จริง
    }
}

// --- (ใหม่) ตรรกะการ Update ---
if (isset($_POST['submit'])) {
    $conn->begin_transaction();
    try {
        $name = $conn->real_escape_string($_POST['product_name']);
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock_quantity']);

        // 1. อัปเดตตาราง Products
        $stmt_prod = $conn->prepare("UPDATE products SET product_name = ?, price = ?, stock_quantity = ? WHERE product_id = ?");
        $stmt_prod->bind_param("sdii", $name, $price, $stock, $id);
        if (!$stmt_prod->execute()) {
            throw new Exception("Error updating product: " . $stmt_prod->error);
        }
        $stmt_prod->close();

        // 2. อัปเดตตาราง Detail
        if ($detailTable) {
            $update_fields = [];
            $param_types = "";
            $params = [];

            foreach ($columns as $field) {
                if ($field == 'product_id') continue;
                if (isset($_POST[$field])) {
                    $update_fields[] = "`$field` = ?";
                    $param_types .= "s"; // ใช้ 's' (string)
                    $params[] = $_POST[$field];
                }
            }

            if (!empty($update_fields)) {
                $params[] = $id; // เพิ่ม product_id สำหรับ WHERE
                $param_types .= "i";

                // ตรวจสอบว่ามีแถวข้อมูลอยู่หรือยัง
                if (!empty($detail)) {
                    // Update
                    $sql = "UPDATE `$detailTable` SET " . implode(", ", $update_fields) . " WHERE product_id = ?";
                } else {
                    // Insert (ถ้ายังไม่มีแถว)
                    $fields_for_insert = implode(", ", $update_fields);
                    $sql = "INSERT INTO `$detailTable` SET " . $fields_for_insert . ", `product_id` = ?";
                }

                $stmt_detail = $conn->prepare($sql);
                $stmt_detail->bind_param($param_types, ...$params);
                if (!$stmt_detail->execute()) {
                    throw new Exception("Error updating details: " . $stmt_detail->error . " | SQL: " . $sql);
                }
                $stmt_detail->close();
            }
        }

        // 3. อัปเดตรูปภาพ (ถ้ามี)
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $targetDir = "img/uploads/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
            $fileName = time() . "_" . basename($_FILES["image"]["name"]);
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                $imageUrl = $conn->real_escape_string($targetFile);
                if ($image) {
                    // ลบรูปเก่า (optional)
                    if (file_exists($image['image_url'])) {
                        unlink($image['image_url']);
                    }
                    $conn->query("UPDATE product_images SET image_url='$imageUrl' WHERE product_id=$id");
                } else {
                    $conn->query("INSERT INTO product_images(product_id, image_url) VALUES ($id, '$imageUrl')");
                }
            } else {
                throw new Exception("Error uploading file.");
            }
        }

        $conn->commit();
        header("Location: admin_products.php?msg=updated");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        die("Error: " . $e->getMessage());
    }
}
?>
<title>แก้ไขสินค้า: <?= htmlspecialchars($product['product_name']) ?></title>

<main class="container-fluid px-4">
    <div class="content-wrapper">
        <h2 class="mb-4">แก้ไขสินค้า: <span class="text-primary"><?= htmlspecialchars($product['product_name']) ?></span></h2>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">ชื่อสินค้า</label>
                <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>ราคา</label>
                    <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>จำนวนในสต็อก</label>
                    <input type="number" name="stock_quantity" value="<?= $product['stock_quantity'] ?>" class="form-control" required>
                </div>
            </div>

            <?php if ($detailTable): ?>
                <hr>
                <h4 class="mt-4 mb-3">รายละเอียดเพิ่มเติม</h4>
                <div class="row">
                    <?php foreach ($columns as $field): ?>
                        <?php if ($field == 'product_id') continue; ?>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-capitalize"><?= str_replace("_", " ", $field) ?></label>
                            <?php
                            $value = htmlspecialchars($detail[$field] ?? '');
                            // (ใหม่) เปลี่ยนเป็น textarea ถ้าฟิลด์ยาว
                            if (strlen($value) > 100 || strpos($field, 'description') !== false || strpos($field, 'support') !== false || strpos($field, 'io') !== false) {
                                echo "<textarea name='{$field}' class='form-control' rows='3'>{$value}</textarea>";
                            } else {
                                echo "<input type='text' name='{$field}' value='{$value}' class='form-control'>";
                            }
                            ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted">หมวดหมู่นี้ (ID: <?= $category_id ?>) ไม่มีตารางสเปค (Detail Table) ที่เชื่อมโยง</p>
            <?php endif; ?>

            <hr>
            <div class="mb-3 mt-4">
                <label class="form-label">รูปภาพสินค้า</label><br>
                <?php if ($image && file_exists($image['image_url'])): ?>
                    <img src="<?= $image['image_url'] ?>" width="120" class="mb-2 rounded border"><br>
                <?php else: ?>
                    <p class="text-muted">ไม่มีรูปภาพ</p>
                <?php endif; ?>
                <input type="file" name="image" class="form-control">
                <small class="form-text text-muted">อัปโหลดไฟล์ใหม่เพื่อทับไฟล์เดิม</small>
            </div>

            <div class="mt-4">
                <button type="submit" name="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
                <a href="admin_products.php" class="btn btn-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</main>

</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>