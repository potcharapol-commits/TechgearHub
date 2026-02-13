<?php
session_start();
include "db.php"; // (ต้องมีไฟล์เชื่อมต่อฐานข้อมูล)
include "header.php"; // (ต้องมีไฟล์ header)

// 1. ตรวจสอบว่ามี ID ออเดอร์ล่าสุดใน Session หรือไม่
if (!isset($_SESSION['last_order_id'])) {
    // ถ้าไม่มี (เช่น user กด refresh หรือเข้ามาหน้านี้ตรงๆ)
    echo "<div class='order-container'>
            <div class='card'>
                <div class='card-body text-center'>
                    <p>ไม่พบข้อมูลการสั่งซื้อ</p>
                    <a href='Home.php' class='btn'>กลับหน้าแรก</a>
                </div>
            </div>
          </div>";
    include "footer.php"; // (ต้องมีไฟล์ footer)
    exit;
}

$order_id = $_SESSION['last_order_id'];

// 2. ดึงข้อมูลออเดอร์จากฐานข้อมูล
$sql = "SELECT * FROM orders WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

// 4. (สำคัญมาก) ล้าง ID ออกจาก Session
// เพื่อป้องกันไม่ให้หน้านี้แสดงข้อมูลเดิมซ้ำเมื่อ user กด refresh
unset($_SESSION['last_order_id']);

if (!$order) {
    // กรณีหา ID ไม่เจอ (เกิดขึ้นได้ยาก)
    echo "<div class='order-container'>
            <div class='card'>
                <div class='card-body text-center'>
                    <p>เกิดข้อผิดพลาดในการดึงข้อมูลออเดอร์</p>
                    <a href='index.php' class='btn'>กลับหน้าแรก</a>
                </div>
            </div>
          </div>";
    include "footer.php";
    exit;
}
?>

<div class="order-container">
    <div class="order-grid">
        <div class="order-col-full">

            <div class="alert alert-success text-center">
                <h4 class="alert-heading">สั่งซื้อสำเร็จ! 🎉</h4>
                <p>ขอบคุณสำหรับการสั่งซื้อ เลขที่คำสั่งซื้อของคุณคือ #<strong><?php echo htmlspecialchars($order['id']); ?></strong></p>
                <hr>
                <p class="mb-0">เราได้รับคำสั่งซื้อของคุณแล้ว และจะติดต่อกลับเพื่อยืนยันการชำระเงินและการจัดส่ง</p>
            </div>

            <div class="card">
                <div class="card-header">
                    สรุปข้อมูลการสั่งซื้อ
                </div>
                <div class="card-body">
                    <p><strong>ผู้รับ:</strong> <?php echo htmlspecialchars($order['shipping_firstname'] . ' ' . $order['shipping_lastname']); ?></p>

                    <p><strong>ยอดชำระ:</strong> <span class="h5 text-danger"><?php echo number_format($order['total_price'], 2); ?> บาท</span></p>

                    <p><strong>ช่องทางการชำระเงิน:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>

                    <p><strong>ที่อยู่จัดส่ง:</strong><br>
                        <?php echo nl2br(htmlspecialchars($order['shipping_address'])); // ใช้ nl2br เพื่อให้แสดงผลการขึ้นบรรทัดใหม่
                        ?><br>
                        <?php echo htmlspecialchars($order['shipping_city']); ?>, <?php echo htmlspecialchars($order['shipping_province']); ?><br>
                        <?php echo htmlspecialchars($order['shipping_postal_code']); ?>
                    </p>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="Home.php" class="btn">🏠 กลับไปหน้าแรก</a>
                <a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn btn-outline-secondary">ดูรายละเอียดออเดอร์นี้</a>
            </div>

        </div>
    </div>
</div>

<?php
include "footer.php"; // (ต้องมีไฟล์ footer)
?>