<?php
session_start();
include "db.php"; // (ไฟล์เชื่อมต่อ MySQL/MariaDB - MySQLi)
include "header.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
    $email = $_POST['email'];

    try {
        // 1. ตรวจสอบว่ามีอีเมลนี้ในระบบหรือไม่ (แก้ไขเป็น MySQLi)
        $sql_check = "SELECT id FROM users WHERE email = ?";
        $stmt_check = $conn->prepare($sql_check);
        $stmt_check->bind_param("s", $email); // <-- (MySQLi)
        $stmt_check->execute();
        $result = $stmt_check->get_result(); // <-- (MySQLi)
        $user = $result->fetch_assoc(); // <-- (MySQLi) บรรทัดที่ 17 เดิม
        $stmt_check->close();

        if ($user) {
            // 2. ถ้ามี User จริง ให้สร้าง Token
            $token = bin2hex(random_bytes(32));

            // 3. ลบ Token เก่า (ถ้ามี) (แก้ไขเป็น MySQLi)
            $stmt_del = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
            $stmt_del->bind_param("s", $email);
            $stmt_del->execute();
            $stmt_del->close();

            // 4. เพิ่ม Token ใหม่ (แก้ไขเป็น MySQLi)
            $sql_insert = "INSERT INTO password_resets (email, token, expires) VALUES (?, ?, NOW() + INTERVAL 1 HOUR)";
            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("ss", $email, $token);
            $stmt_insert->execute();
            $stmt_insert->close();

            // 5. สร้างลิงก์รีเซ็ต
            $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/Project/reset_password.php?token=" . $token;

            // (สำหรับ Development) แสดงลิงก์บนจอแทนการส่งอีเมล
            $message = "หากอีเมลนี้มีอยู่ในระบบ เราได้ส่งลิงก์รีเซ็ตรหัสผ่านไปแล้ว <br>(สำหรับทดสอบ: <a href='$reset_link'>คลิกที่นี่เพื่อรีเซ็ต</a>)";
        } else {
            $message = "หากอีเมลนี้มีอยู่ในระบบ เราได้ส่งลิงก์รีเซ็ตรหัสผ่านไปแล้ว";
        }
    } catch (Exception $e) {
        // (MySQLi อาจโยน Exception ถ้าตั้งค่าไว้ หรือแสดง Error ธรรมดา)
        $error = "เกิดข้อผิดพลาด: " . $e->getMessage();
    }
}
?>

<div class="container">
    <main class="content">
        <h2>ลืมรหัสผ่าน</h2>
        <p>กรุณากรอกอีเมลที่ใช้สมัครสมาชิก ระบบจะส่งลิงก์สำหรับรีเซ็ตรหัสผ่านไปให้คุณ</p>

        <div style="max-width: 500px; margin: 20px auto;">
            <div class="card">
                <div class="card-body">
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST" action="forgotpassword.php">
                        <div class="mb-3">
                            <label for="email" class="form-label">อีเมล:</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">ส่งคำขอรีเซ็ต</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include "footer.php"; ?>