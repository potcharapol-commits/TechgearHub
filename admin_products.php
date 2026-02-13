<?php
include("admin_header.php"); // (ใหม่) Header จัดการ Security
include("db.php");
?>
<title>Admin - จัดการสินค้า</title>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<main class="container-fluid px-4">
    <div class="content-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">จัดการสินค้า</h2>
            <a href="add_product.php" class="btn btn-success"><i class="bi bi-plus-lg"></i> เพิ่มสินค้าใหม่</a>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php
                if ($_GET['msg'] == 'added') echo 'เพิ่มสินค้าใหม่เรียบร้อยแล้ว';
                if ($_GET['msg'] == 'updated') echo 'บันทึกการแก้ไขเรียบร้อยแล้ว';
                if ($_GET['msg'] == 'deleted') echo 'ลบสินค้าเรียบร้อยแล้ว';
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <table id="productTable" class="table table-striped table-bordered" style="width:100%">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>รูปภาพ</th>
                    <th>ชื่อสินค้า</th>
                    <th>หมวดหมู่</th>
                    <th>ราคา (บาท)</th>
                    <th>สต็อก</th>
                    <th>การจัดการ</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT p.product_id, p.product_name, p.price, p.stock_quantity, c.category_name,
                               (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
                        FROM products p
                        LEFT JOIN categories c ON p.category_id = c.category_id
                        ORDER BY p.product_id DESC";
                $result = $conn->query($sql);
                while ($row = $result->fetch_assoc()) {
                    $image = (!empty($row['image_url']) && file_exists($row['image_url'])) ? $row['image_url'] : 'img/default.jpg'; // (ใหม่) เพิ่ม default
                    echo "<tr>
                        <td>{$row['product_id']}</td>
                        <td><img src='{$image}' width='60' class='rounded'></td>
                        <td>" . htmlspecialchars($row['product_name']) . "</td>
                        <td>{$row['category_name']}</td>
                        <td>" . number_format($row['price'], 2) . "</td>
                        <td>{$row['stock_quantity']}</td>
                        <td>
                            <a href='edit_product.php?id={$row['product_id']}' class='btn btn-warning btn-sm' title='แก้ไข'><i class='bi bi-pencil-fill'></i></a>
                            <a href='delete_product.php?id={$row['product_id']}' class='btn btn-danger btn-sm' title='ลบ' onclick=\"return confirm('คุณต้องการลบสินค้านี้ใช่หรือไม่? (การกระทำนี้จะลบสินค้าออกจากระบบถาวร)')\"><i class='bi bi-trash-fill'></i></a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#productTable').DataTable({
            "order": [
                [0, "desc"]
            ] // Sort by first column (ID) descending
        });
    });
</script>

</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>