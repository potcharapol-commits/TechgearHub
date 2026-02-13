<?php
include("admin_header.php"); // (ใหม่) Header จัดการ Security
include("db.php");

if (!isset($_GET['id'])) {
    header("Location: admin_orders.php");
    exit();
}
$order_id = intval($_GET['id']);

// (ใหม่) ตรรกะสำหรับอัปเดตสถานะ
if (isset($_POST['update_status'])) {
    $new_status = $conn->real_escape_string($_POST['status']);

    // (Optional) ควรเพิ่ม Logic ตรวจสอบสต็อกสินค้าก่อนเปลี่ยนสถานะที่นี่

    $conn->query("UPDATE orders SET status = '$new_status' WHERE id = $order_id");
    header("Location: admin_order_details.php?id=$order_id&msg=updated");
    exit();
}

// 1. ดึงข้อมูลออเดอร์หลัก
$order_sql = "SELECT o.*, u.firstname, u.lastname, u.email, u.phone as user_phone
              FROM orders o
              JOIN users u ON o.user_id = u.id
              WHERE o.id = $order_id";
$order = $conn->query($order_sql)->fetch_assoc();
if (!$order) {
    die("Order not found!");
}

// 2. ดึงรายการสินค้าในออเดอร์
$items_sql = "SELECT oi.*, p.product_name 
              FROM order_items oi
              LEFT JOIN products p ON oi.product_id = p.product_id
              WHERE oi.order_id = $order_id";
$items = $conn->query($items_sql);

?>
<title>รายละเอียดออเดอร์ #<?= $order['id'] ?></title>

<main class="container-fluid px-4">
    <div class="content-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">รายละเอียดออเดอร์ #<?= $order['id'] ?></h2>
            <a href="admin_orders.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> กลับไปหน้ารวม</a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
            <div class="alert alert-success alert-dismissible fade show">
                อัปเดตสถานะเรียบร้อยแล้ว
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-6">
                <h4>ข้อมูลลูกค้า</h4>
                <ul class="list-group mb-4">
                    <li class="list-group-item"><strong>ชื่อ-สกุล (บัญชี):</strong> <?= htmlspecialchars($order['firstname'] . ' ' . $order['lastname']) ?></li>
                    <li class="list-group-item"><strong>อีเมล:</strong> <?= htmlspecialchars($order['email']) ?></li>
                    <li class="list-group-item"><strong>เบอร์โทร (บัญชี):</strong> <?= htmlspecialchars($order['user_phone']) ?></li>
                </ul>

                <h4>ข้อมูลการจัดส่ง</h4>
                <ul class="list-group mb-4">
                    <li class="list-group-item"><strong>ชื่อ-สกุล (ผู้รับ):</strong> <?= htmlspecialchars($order['shipping_firstname'] . ' ' . $order['shipping_lastname']) ?></li>
                    <li class="list-group-item"><strong>เบอร์โทร (จัดส่ง):</strong> <?= htmlspecialchars($order['shipping_phone']) ?></li>
                    <li class="list-group-item"><strong>ที่อยู่:</strong>
                        <p class="mb-0"><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
                        <?= htmlspecialchars($order['shipping_city']) ?>, <?= htmlspecialchars($order['shipping_province']) ?> <?= htmlspecialchars($order['shipping_postal_code']) ?>
                    </li>
                </ul>
            </div>

            <div class="col-lg-6">
                <h4>สถานะออเดอร์</h4>
                <form method="POST" class="d-flex gap-2 mb-4">
                    <select name="status" class="form-select">
                        <option value="pending" <?= ($order['status'] == 'pending') ? 'selected' : '' ?>>Pending (รอตรวจสอบ)</option>
                        <option value="processing" <?= ($order['status'] == 'processing') ? 'selected' : '' ?>>Processing (กำลังเตรียมของ)</option>
                        <option value="shipped" <?= ($order['status'] == 'shipped') ? 'selected' : '' ?>>Shipped (จัดส่งแล้ว)</option>
                        <option value="completed" <?= ($order['status'] == 'completed') ? 'selected' : '' ?>>Completed (สำเร็จ)</option>
                        <option value="cancelled" <?= ($order['status'] == 'cancelled') ? 'selected' : '' ?>>Cancelled (ยกเลิก)</option>
                    </select>
                    <button type="submit" name="update_status" class="btn btn-primary">อัปเดต</button>
                </form>

                <h4>ข้อมูลการชำระเงิน</h4>
                <ul class="list-group mb-4">
                    <li class="list-group-item"><strong>ช่องทาง:</strong> <?= htmlspecialchars($order['payment_method']) ?></li>
                    <li class="list-group-item list-group-item-info">
                        <strong>ยอดรวม: <span class="fs-5 float-end"><?= number_format($order['total_price'], 2) ?> บาท</span></strong>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="my-4">

        <h4>รายการสินค้าในออเดอร์</h4>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>#ID</th>
                    <th>สินค้า</th>
                    <th>ราคาต่อชิ้น (ณ เวลาซื้อ)</th>
                    <th>จำนวน</th>
                    <th>ราคารวม</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?= $item['product_id'] ?></td>
                        <td>
                            <?php
                            // (ใหม่) เช็กว่าสินค้าถูกลบไปหรือยัง
                            if (empty($item['product_name'])) {
                                echo "<span class='text-danger'>[สินค้านี้ถูกลบไปแล้ว ID: {$item['product_id']}]</span>";
                            } else {
                                echo htmlspecialchars($item['product_name']);
                            }
                            ?>
                        </td>
                        <td><?= number_format($item['price'], 2) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>

</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>