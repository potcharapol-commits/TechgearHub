<?php
session_start();
// (บังคับล็อกอินก่อน)
if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    session_destroy();
    header("Location: login.php?redirect=edit_profile.php");
    exit;
}
$user_id = $_SESSION['user']['id'];
$user_email = $_SESSION['user']['email'];

include "db.php"; // (ต้องใช้ $conn)

$message = '';
$message_type = ''; // 'success' or 'error'

// (ส่วนที่ 1: ประมวลผลการอัปเดต)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // รับค่าและทำความสะอาด
        $firstname = trim($_POST['firstname']);
        $lastname = trim($_POST['lastname']);
        $phone = trim($_POST['phone']);
        $birthday = $_POST['birthday'];
        $address = trim($_POST['address']);
        $city = trim($_POST['city']);
        $province = trim($_POST['province']);
        $postal_code = trim($_POST['postal_code']);
        $country = trim($_POST['country']);

        // (เพิ่มการ Validation)
        if (empty($firstname) || empty($lastname) || empty($phone)) {
            throw new Exception("ชื่อ, นามสกุล และเบอร์โทรศัพท์ ห้ามว่าง");
        }
        if (!preg_match('/^[0-9]{9,10}$/', $phone)) {
            throw new Exception("กรุณากรอกเบอร์โทรศัพท์ให้ถูกต้อง 9-10 หลัก");
        }

        // อัปเดตข้อมูล
        $sql = "UPDATE users SET 
                    firstname = ?, lastname = ?, phone = ?, birthday = ?, 
                    address = ?, city = ?, province = ?, postal_code = ?, country = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssssssi",
            $firstname,
            $lastname,
            $phone,
            $birthday,
            $address,
            $city,
            $province,
            $postal_code,
            $country,
            $user_id
        );

        if ($stmt->execute()) {
            // (สำคัญ) อัปเดต Session เพื่อให้ Header แสดงชื่อใหม่
            $_SESSION['user']['firstname'] = $firstname;

            $message = "บันทึกข้อมูลเรียบร้อยแล้ว!";
            $message_type = 'success';
        } else {
            throw new Exception("ไม่สามารถบันทึกข้อมูลได้: " . $stmt->error);
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
        $message_type = 'error';
    }
}

// (ส่วนที่ 2: ดึงข้อมูลล่าสุดมาแสดงในฟอร์ม)
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();


// 1. ตั้งค่าตัวแปรสำหรับ Header
$page_title = "แก้ไขข้อมูลส่วนตัว - TechGear Hub";
$page_css = "page-specific/account.css"; // (ใช้ CSS เดียวกัน)
$login_redirect_url = "edit_profile.php";

// 2. เรียกใช้ Header
include 'header.php';
?>

<main class="container">
    <aside class="sidebar">
        <h3>เมนูบัญชี</h3>
        <ul>
            <li><a href="account.php" class="active">ข้อมูลส่วนตัว</a></li>
            <li><a href="orders.php">คำสั่งซื้อของฉัน</a></li>
            <li><a href="cart.php">ตะกร้าสินค้า</a></li>
            <li><a href="change_password.php">เปลี่ยนรหัสผ่าน</a></li>
            <li><a href="logout.php" style="color: #dc3545;">ออกจากระบบ</a></li>
        </ul>
    </aside>

    <section class="content">
        <h2>แก้ไขข้อมูลส่วนตัว</h2>

        <?php if ($message): ?>
            <div class="alert <?php echo ($message_type == 'success') ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="edit_profile.php" class="profile-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="firstname">ชื่อจริง*</label>
                    <input type="text" id="firstname" name="firstname" value="<?php echo htmlspecialchars($user['firstname']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="lastname">นามสกุล*</label>
                    <input type="text" id="lastname" name="lastname" value="<?php echo htmlspecialchars($user['lastname']); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">อีเมล (ไม่สามารถแก้ไขได้)</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="phone">เบอร์โทรศัพท์*</label>
                    <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="birthday">วันเกิด</label>
                    <input type="date" id="birthday" name="birthday" value="<?php echo htmlspecialchars($user['birthday']); ?>">
                </div>
            </div>

            <hr class="form-divider">
            <h3>ข้อมูลที่อยู่สำหรับจัดส่ง</h3>

            <div class="form-group">
                <label for="address">ที่อยู่ (บ้านเลขที่, ถนน, ตำบล/แขวง)</label>
                <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($user['address']); ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="city">อำเภอ/เขต</label>
                    <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($user['city']); ?>">
                </div>
                <div class="form-group">
                    <label for="province">จังหวัด</label>
                    <input type="text" id="province" name="province" value="<?php echo htmlspecialchars($user['province']); ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="postal_code">รหัสไปรษณีย์</label>
                    <input type="text" id="postal_code" name="postal_code" value="<?php echo htmlspecialchars($user['postal_code']); ?>">
                </div>
                <div class="form-group">
                    <label for="country">ประเทศ</label>
                    <input type="text" id="country" name="country" value="<?php echo htmlspecialchars($user['country']); ?>">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary-action">บันทึกการเปลี่ยนแปลง</button>
                <a href="account.php" class="btn-secondary-action">ยกเลิก</a>
            </div>
        </form>
    </section>
</main>

<?php
// 5. เรียกใช้ Footer
include 'footer.php';
?>