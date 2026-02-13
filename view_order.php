<?php
session_start();
include "db.php";
include "header.php"; // ‼️ สำคัญ: ต้อง include header เพื่อโหลด CSS

// 1. ตรวจสอบว่าล็อกอินหรือยัง
if (!isset($_SESSION['user']['id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user']['id'];

// 2. ตรวจสอบว่ามี order id ส่งมาใน URL หรือไม่
if (!isset($_GET['id'])) {
    echo "<div class='order-container'>
            <div class='card'><div class='card-body text-center'>ไม่พบรหัสคำสั่งซื้อ</div></div>
          </div>";
    include "footer.php"; // ‼️ อย่าลืม include footer
    exit;
}
$order_id = intval($_GET['id']);

// 3. ดึงข้อมูลออเดอร์หลัก (เช็ค user_id เพื่อความปลอดภัย)
$sql_order = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
$stmt_order = $conn->prepare($sql_order);
$stmt_order->bind_param("ii", $order_id, $user_id);
$stmt_order->execute();
$result_order = $stmt_order->get_result();

if ($result_order->num_rows == 0) {
    // ไม่พบออเดอร์ หรือออเดอร์นี้ไม่ใช่ของผู้ใช้
    echo "<div class='order-container'>
            <div class='card'><div class='card-body text-center'>ไม่พบข้อมูลคำสั่งซื้อ หรือคุณไม่มีสิทธิ์เข้าถึง</div></div>
          </div>";
    include "footer.php"; // ‼️ อย่าลืม include footer
    exit;
}
$order = $result_order->fetch_assoc();
$stmt_order->close();

// 4. ดึงรายการสินค้าในออเดอร์
$sql_items = "SELECT oi.quantity, oi.price, p.product_name, p.product_id, pi.image_url 
              FROM order_items oi
              JOIN products p ON oi.product_id = p.product_id
              LEFT JOIN product_images pi ON p.product_id = pi.product_id
              WHERE oi.order_id = ?
              GROUP BY p.product_id, oi.quantity, oi.price";

$stmt_items = $conn->prepare($sql_items);
$stmt_items->bind_param("i", $order_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();
$items = [];
while ($row = $result_items->fetch_assoc()) {
    $items[] = $row;
}
$stmt_items->close();
$conn->close();
?>

<div class="order-container">
    <div class="mb-3">
        <h2>รายละเอียดคำสั่งซื้อ #<?php echo htmlspecialchars($order['id']); ?></h2>
        <a href="my_orders.php" class="btn btn-outline-secondary btn-sm">← กลับไปหน้ารายการสั่งซื้อ</a>
    </div>

    <div class="order-grid">

        <div>
            <div class="card">
                <div class="card-header">ข้อมูลการจัดส่ง</div>
                <div class="card-body">
                    <p>
                        <strong>ผู้รับ:</strong> <?php echo htmlspecialchars($order['shipping_firstname'] . ' ' . $order['shipping_lastname']); ?><br>
                        <strong>โทรศัพท์:</strong> <?php echo htmlspecialchars($order['shipping_phone']); ?><br>
                        <strong>ที่อยู่:</strong><br>
                        <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?><br>
                        <?php echo htmlspecialchars($order['shipping_city']); ?>, <?php echo htmlspecialchars($order['shipping_province']); ?><br>
                        <?php echo htmlspecialchars($order['shipping_postal_code']); ?>
                    </p>
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header">สรุปคำสั่งซื้อ</div>
                <div class="card-body">
                    <p>
                        <strong>สถานะ:</strong> <span class="badge bg-warning text-dark"><?php echo htmlspecialchars(ucfirst($order['status'])); ?></span><br>
                        <strong>วันที่สั่งซื้อ:</strong> <?php echo date("d M Y, H:i", strtotime($order['created_at'])); ?><br>
                        <strong>ช่องทางชำระเงิน:</strong> <?php echo htmlspecialchars($order['payment_method']); ?><br>
                        <strong class="h5 text-danger">ยอดรวมสุทธิ: <?php echo number_format($order['total_price'], 2); ?> บาท</strong>
                    </p>
                </div>
            </div>
        </div>

        <div class="order-col-full">
            <div class="card">
                <div class="card-header">รายการสินค้า</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 50%;">สินค้า</th>
                                    <th class="text-end">ราคาต่อหน่วย</th>
                                    <th class="text-center">จำนวน</th>
                                    <th class="text-end">ราคารวม</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="order-item-info">
                                                <img src="<?php echo htmlspecialchars($item['image_url'] ?? 'img/placeholder.png'); ?>" alt="Product Image">
                                                <a href="product_details.php?product_id=<?php echo $item['product_id']; ?>">
                                                    <?php echo htmlspecialchars($item['product_name']); ?>
                                                </a>
                                            </div>
                                        </td>
                                        <td class="text-end"><?php echo number_format($item['price'], 2); ?></td>
                                        <td class="text-center"><?php echo $item['quantity']; ?></td>
                                        <td class="text-end"><?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>ยอดรวมสุทธิ</strong></td>
                                    <td class="text-end"><strong class="h5 text-danger"><?php echo number_format($order['total_price'], 2); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include "footer.php"; // ‼️ สำคัญ: ต้อง include footer เพื่อปิดหน้า
?>