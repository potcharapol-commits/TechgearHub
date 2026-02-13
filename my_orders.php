<?php
session_start();
include "db.php";
include "header.php"; // (สำคัญ) ต้อง include header เพื่อโหลด CSS

// 1. ตรวจสอบว่าล็อกอินหรือยัง
if (!isset($_SESSION['user']['id'])) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user']['id'];

// 2. ดึงข้อมูลออเดอร์ทั้งหมดของผู้ใช้คนนี้
// เรียงจากล่าสุดไปเก่าสุด
$sql = "SELECT id, created_at, total_price, status 
        FROM orders 
        WHERE user_id = ? 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();
$conn->close();
?>

<div class="container">

    <aside class="sidebar">
        <h3>เมนูบัญชี</h3>
        <ul>
            <li><a href="account.php"><i class="fa fa-user"></i>ข้อมูลส่วนตัว</a></li>
            <li><a href="my_orders.php" class="active"><i class="fa fa-box"></i>คำสั่งซื้อของฉัน</a></li>
            <li><a href="cart.php"><i class="fa fa-shopping-cart"></i>ตะกร้าสินค้า</a></li>
            <li><a href="change_password.php"><i class="fa fa-key"></i>เปลี่ยนรหัสผ่าน</a></li>
            <li><a href="logout.php" class="text-danger"><i class="fa fa-sign-out-alt"></i>ออกจากระบบ</a></li>
        </ul>
    </aside>

    <main class="content">
        <h2><i class="fa fa-box"></i> คำสั่งซื้อของฉัน</h2>

        <?php if (empty($orders)): ?>
            <div class="card">
                <div class="card-body text-center">
                    <p>คุณยังไม่มีคำสั่งซื้อ</p>
                    <a href="index.php" class="btn">เลือกซื้อสินค้าเลย</a>
                </div>
            </div>

        <?php else: ?>
            <div class="card">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>เลขที่ออเดอร์</th>
                                    <th>วันที่สั่งซื้อ</th>
                                    <th class="text-end">ยอดรวม (บาท)</th>
                                    <th class="text-center">สถานะ</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td><strong>#<?php echo htmlspecialchars($order['id']); ?></strong></td>
                                        <td><?php echo date("d M Y, H:i", strtotime($order['created_at'])); ?></td>
                                        <td class="text-end"><?php echo number_format($order['total_price'], 2); ?></td>

                                        <td class="text-center">
                                            <?php
                                            $status = htmlspecialchars($order['status']);
                                            if ($status == 'pending') {
                                                echo '<span class="badge bg-warning text-dark">รอการชำระเงิน</span>';
                                            } elseif ($status == 'completed') {
                                                echo '<span style="color: green; font-weight: 500;">สำเร็จ</span>';
                                            } elseif ($status == 'cancelled') {
                                                echo '<span class="text-danger" style="font-weight: 500;">ยกเลิกแล้ว</span>';
                                            } else {
                                                echo htmlspecialchars(ucfirst($status));
                                            }
                                            ?>
                                        </td>

                                        <td class="text-center">
                                            <a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn btn-outline-secondary btn-sm">
                                                ดูรายละเอียด
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </main>
</div>

<?php
include "footer.php"; // (สำคัญ) ต้อง include footer
?>