<?php
// (ใหม่) include header ซึ่งจะจัดการ session และ security ให้เอง
include("admin_header.php");
include("db.php"); // (ใหม่) ย้าย db.php มาไว้ที่นี่

// (ใหม่) ย้าย $tableMap มาไว้ข้างบนเพื่อใช้ตอน POST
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

if (isset($_POST['submit'])) {
    $conn->begin_transaction(); // (ใหม่) เริ่ม Transaction
    try {
        $name = $conn->real_escape_string($_POST['product_name']);
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock_quantity']);
        $category = intval($_POST['category_id']);

        // 1. เพิ่มสินค้าหลัก
        $sql = "INSERT INTO products (product_name, price, stock_quantity, category_id) 
                VALUES (?, ?, ?, ?)";
        $stmt_prod = $conn->prepare($sql);
        $stmt_prod->bind_param("sdii", $name, $price, $stock, $category);

        if (!$stmt_prod->execute()) {
            throw new Exception("Error inserting product: " . $stmt_prod->error);
        }
        $product_id = $conn->insert_id;
        $stmt_prod->close();

        // 2. (ใหม่) เพิ่มข้อมูลในตาราง Detail
        $detailTable = $tableMap[$category] ?? null;
        if ($detailTable) {
            $fields = [];
            $values_placeholder = [];
            $param_types = "";
            $params = [];

            // ดึง Columns ของตาราง Detail
            $columnsRes = $conn->query("SHOW COLUMNS FROM `$detailTable`");
            $table_columns = [];
            while ($col = $columnsRes->fetch_assoc()) {
                $table_columns[] = $col['Field'];
            }

            // ลูปเฉพาะข้อมูลที่ส่งมา
            foreach ($_POST as $key => $val) {
                // ถ้า key ที่ส่งมา อยู่ในตาราง detail (และไม่ใช่ฟิลด์หลัก)
                if (in_array($key, $table_columns) && $key != 'product_id' && $val !== '') {
                    $fields[] = "`$key`";
                    $values_placeholder[] = "?";
                    $param_types .= "s"; // ใช้ 's' (string)
                    $params[] = $val;
                }
            }

            if (!empty($fields)) {
                // เพิ่ม product_id เข้าไป
                $fields[] = "`product_id`";
                $values_placeholder[] = "?";
                $param_types .= "i";
                $params[] = $product_id;

                $detail_sql = "INSERT INTO `$detailTable` (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $values_placeholder) . ")";

                $stmt = $conn->prepare($detail_sql);
                if (!$stmt) {
                    throw new Exception("Error preparing detail SQL: " . $conn->error);
                }
                $stmt->bind_param($param_types, ...$params);
                if (!$stmt->execute()) {
                    throw new Exception("Error inserting details: " . $stmt->error);
                }
                $stmt->close();
            }
        }

        // 3. เพิ่มรูปภาพ
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $targetDir = "img/uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $fileName = time() . "_" . basename($_FILES['image']['name']);
            $targetFile = $targetDir . $fileName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                $imageUrl = $conn->real_escape_string($targetFile);
                if (!$conn->query("INSERT INTO product_images (product_id, image_url) VALUES ($product_id, '$imageUrl')")) {
                    throw new Exception("Error inserting image: " . $conn->error);
                }
            } else {
                throw new Exception("Error uploading file.");
            }
        }

        // ถ้าทุกอย่างสำเร็จ
        $conn->commit();
        header("Location: admin_products.php?msg=added");
        exit();
    } catch (Exception $e) {
        $conn->rollback(); // ย้อนกลับหากมีข้อผิดพลาด
        // (ใหม่) แสดง Error ให้ชัดเจน
        die("Error: " . $e->getMessage());
    }
}
?>
<title>เพิ่มสินค้าใหม่</title>

<main class="container-fluid px-4">
    <div class="content-wrapper">
        <h2 class="mb-4">เพิ่มสินค้าใหม่</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="product_name" class="form-label">ชื่อสินค้า</label>
                <input type="text" id="product_name" name="product_name" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label">ราคา</label>
                    <input type="number" id="price" name="price" step="0.01" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="stock_quantity" class="form-label">จำนวนสต็อก</label>
                    <input type="number" id="stock_quantity" name="stock_quantity" class="form-control" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="category_id" class="form-label">หมวดหมู่</label>
                <select id="category_id" name="category_id" class="form-select" required>
                    <option value="">-- เลือกหมวดหมู่ --</option>
                    <?php
                    $result = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
                    while ($c = $result->fetch_assoc()) {
                        echo "<option value='{$c['category_id']}'>{$c['category_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">รูปภาพสินค้า</label>
                <input type="file" id="image" name="image" class="form-control">
            </div>

            <hr>
            <h4 class="mt-4 mb-3">รายละเอียดเพิ่มเติม (สเปค)</h4>
            <div id="detail-fields-container" class="row">
                <p class="text-muted">กรุณาเลือกหมวดหมู่เพื่อกรอกสเปค</p>
            </div>

            <hr>
            <div class="mt-4">
                <button type="submit" name="submit" class="btn btn-success">บันทึกสินค้า</button>
                <a href="admin_products.php" class="btn btn-secondary">ยกเลิก</a>
            </div>
        </form>
    </div>
</main>

<script>
    document.getElementById('category_id').addEventListener('change', function() {
        const categoryId = this.value;
        const container = document.getElementById('detail-fields-container');
        container.innerHTML = '<p class="text-info">กำลังโหลดฟอร์ม...</p>';

        if (!categoryId) {
            container.innerHTML = '<p class="text-muted">กรุณาเลือกหมวดหมู่เพื่อกรอกสเปค</p>';
            return;
        }

        fetch(`get_fields_for_category.php?category_id=${categoryId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.error) {
                    container.innerHTML = `<p class="text-danger">เกิดข้อผิดพลาด: ${data.error}</p>`;
                    return;
                }

                if (data.fields.length === 0) {
                    container.innerHTML = '<p class="text-muted">หมวดหมู่นี้ไม่มีสเปคเพิ่มเติม</p>';
                    return;
                }

                container.innerHTML = ''; // ล้างค่า "Loading..."
                data.fields.forEach(field => {
                    const col = document.createElement('div');
                    col.className = 'col-md-6 mb-3';

                    const label = document.createElement('label');
                    label.className = 'form-label text-capitalize';
                    label.setAttribute('for', `field_${field}`);
                    label.innerText = field.replace(/_/g, ' ');

                    // (ใหม่) ใช้ Textarea ถ้าฟิลด์ชื่อ 'description' หรือ 'support'
                    let input;
                    if (field.includes('description') || field.includes('support') || field.includes('io')) {
                        input = document.createElement('textarea');
                        input.className = 'form-control';
                        input.rows = 3;
                    } else {
                        input = document.createElement('input');
                        input.type = 'text';
                        input.className = 'form-control';
                    }

                    input.id = `field_${field}`;
                    input.name = field; // *** สำคัญ: ชื่อ name ต้องตรงกับคอลัมน์ใน DB ***

                    col.appendChild(label);
                    col.appendChild(input);
                    container.appendChild(col);
                });
            })
            .catch(error => {
                container.innerHTML = `<p class="text-danger">ไม่สามารถเชื่อมต่อได้: ${error}</p>`;
            });
    });
</script>

</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>