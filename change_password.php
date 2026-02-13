<?php
session_start();
// (บังคับล็อกอินก่อน)
if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    session_destroy();
    header("Location: login.php?redirect=change_password.php");
    exit;
}
$user_id = $_SESSION['user']['id'];

include "db.php"; // (ต้องใช้ $conn)

$message = '';
$message_type = ''; // 'success' or 'error'

// (ส่วนที่ 1: ประมวลผลการอัปเดต)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // 1. Validation
        if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
            throw new Exception("กรุณากรอกข้อมูลให้ครบทุกช่อง");
        }
        if ($new_password !== $confirm_password) {
            throw new Exception("รหัสผ่านใหม่และการยืนยันไม่ตรงกัน");
        }
        if (strlen($new_password) < 8) { // (ควรใช้เงื่อนไขเดียวกับตอนสมัคร)
            throw new Exception("รหัสผ่านใหม่ต้องมีอย่างน้อย 8 ตัวอักษร");
        }

        // 2. ตรวจสอบรหัสผ่านปัจจุบัน
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!$user || !password_verify($current_password, $user['password'])) {
            throw new Exception("รหัสผ่านปัจจุบันไม่ถูกต้อง");
        }

        // 3. (ผ่าน) เข้ารหัสและอัปเดตรหัสใหม่
        $new_hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update_stmt->bind_param("si", $new_hashed_password, $user_id);

        if ($update_stmt->execute()) {
            $message = "เปลี่ยนรหัสผ่านเรียบร้อยแล้ว!";
            $message_type = 'success';
        } else {
            throw new Exception("ไม่สามารถอัปเดตรหัสผ่านได้: " . $update_stmt->error);
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = 'error';
    }
}

// 1. ตั้งค่าตัวแปรสำหรับ Header
$page_title = "เปลี่ยนรหัสผ่าน - TechGear Hub";
$page_css = "page-specific/account.css"; // (ใช้ CSS เดียวกัน)
$login_redirect_url = "change_password.php";

// 2. เรียกใช้ Header
include 'header.php';
?>

<main class="container">
    <aside class="sidebar">
        <h3>เมนูบัญชี</h3>
        <ul>
            <li><a href="account.php">ข้อมูลส่วนตัว</a></li>
            <li><a href="my_orders.php">คำสั่งซื้อของฉัน</a></li>
            <li><a href="cart.php">ตะกร้าสินค้า</a></li>
            <li><a href="change_password.php" class="active">เปลี่ยนรหัสผ่าน</a></li>
            <li><a href="logout.php" style="color: #dc3545;">ออกจากระบบ</a></li>
        </ul>
    </aside>

    <section class="content">
        <h2>เปลี่ยนรหัสผ่าน</h2>

        <?php if ($message): ?>
            <div class="alert <?php echo ($message_type == 'success') ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="change_password.php" class="profile-form">
            <div class="form-group">
                <label for="current_password">รหัสผ่านปัจจุบัน*</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>
            <div class="form-group">
                <label for="new_password">รหัสผ่านใหม่*</label>
                <input type="password" id="new_password" name="new_password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">ยืนยันรหัสผ่านใหม่*</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary-action">เปลี่ยนรหัสผ่าน</button>
                <a href="account.php" class="btn-secondary-action">ยกเลิก</a>
            </div>
        </form>
    </section>
</main>

<?php
// 5. เรียกใช้ Footer
include 'footer.php';
?>