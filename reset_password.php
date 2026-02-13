<?php
session_start();
include "db.php"; // (ไฟล์เชื่อมต่อ MySQL/MariaDB - MySQLi)
include "header.php";

$token = $_GET['token'] ?? '';
$error = "";
$message = "";
$show_form = false;
$email = "";

if (empty($token)) {
    $error = "ไม่พบ Token หรือลิงก์ไม่ถูกต้อง";
} else {
    try {
        // 1. ค้นหา Token ในฐานข้อมูล (แก้ไขเป็น MySQLi)
        $sql_check = "SELECT email, expires FROM password_resets WHERE token = ? AND expires > NOW()";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("s", $token);
        $stmt_check->execute();
        $result = $stmt_check->get_result();
        $reset_request = $result->fetch_assoc();
        $stmt_check->close();

        if ($reset_request) {
            $show_form = true;
            $email = $reset_request['email'];
        } else {
            $error = "ลิงก์นี้ไม่ถูกต้องหรือหมดอายุแล้ว กรุณาลองขอรีเซ็ตใหม่";
        }
    } catch (Exception $e) {
        $error = "เกิดข้อผิดพลาด: " . $e->getMessage();
    }
}

// 3. ตรรกะการตั้งรหัสผ่านใหม่ (เมื่อฟอร์มถูกส่ง)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['password'])) {
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $token_hidden = $_POST['token'];
    $email_hidden = $_POST['email'];

    // (ตรวจสอบ Token อีกครั้ง - แก้ไขเป็น MySQLi)
    $sql_check2 = "SELECT email FROM password_resets WHERE token = ? AND email = ? AND expires > NOW()";
    $stmt_check2 = $conn->prepare($sql_check2);
    $stmt_check2->bind_param("ss", $token_hidden, $email_hidden);
    $stmt_check2->execute();
    $result2 = $stmt_check2->get_result();
    $token_valid = $result2->fetch_assoc();
    $stmt_check2->close();

    if (!$token_valid) {
        $error = "Token ไม่ถูกต้องหรือหมดอายุ (อาจมีคนพยายามรีเซ็ตซ้ำ)";
        $show_form = false;
    } elseif ($password !== $password_confirm) {
        $error = "รหัสผ่านทั้งสองช่องไม่ตรงกัน";
        $show_form = true;
    } elseif (strlen($password) < 6) {
        $error = "รหัสผ่านต้องมีความยาวอย่างน้อย 6 ตัวอักษร";
        $show_form = true;
    } else {
        try {
            // 4. Hash รหัสผ่านใหม่
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // 5. อัปเดตรหัสผ่านในตาราง users (แก้ไขเป็น MySQLi)
            $sql_update = "UPDATE users SET password = ? WHERE email = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ss", $hashed_password, $email_hidden);
            $stmt_update->execute();
            $stmt_update->close();

            // 6. ลบ Token ที่ใช้แล้ว (แก้ไขเป็น MySQLi)
            $stmt_del = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
            $stmt_del->bind_param("s", $token_hidden);
            $stmt_del->execute();
            $stmt_del->close();

            $message = "ตั้งรหัสผ่านใหม่สำเร็จแล้ว! <a href='login.php'>คลิกที่นี่เพื่อเข้าสู่ระบบ</a>";
            $show_form = false;
        } catch (Exception $e) {
            $error = "เกิดข้อผิดพลาดในการอัปเดตรหัสผ่าน: " . $e->getMessage();
            $show_form = true;
        }
    }
}
?>

<div class="container">
    <main class="content">
        <h2>ตั้งรหัสผ่านใหม่</h2>
        <div style="max-width: 500px; margin: 20px auto;">
            <div class="card">
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <?php if ($show_form): ?>
                        <form method="POST" action="reset_password.php?token=<?php echo htmlspecialchars($token); ?>">
                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                            <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">

                            <p>กำลังตั้งรหัสผ่านใหม่สำหรับ: <strong><?php echo htmlspecialchars($email); ?></strong></p>

                            <div class="mb-3">
                                <label for="password" class="form-label">รหัสผ่านใหม่:</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="password_confirm" class="form-label">ยืนยันรหัสผ่านใหม่:</label>
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                            </div>
                            <button type="submit" class="btn btn-primary" style="width: 100%;">บันทึกรหัสผ่านใหม่</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>