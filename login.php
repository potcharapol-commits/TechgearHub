<?php
session_start();
include "db.php";

// (แก้ไข) ตรวจสอบว่าเป็นการส่งแบบ POST จริงๆ
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // (แก้ไข) ใช้ Prepared Statements เพื่อป้องกัน SQL Injection
    $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);

    // ตรวจสอบว่า prepare สำเร็จหรือไม่
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // ตรวจสอบรหัสผ่านกับ hash ที่เก็บใน DB
        if (password_verify($password, $row['password'])) {

            // ✅ (แก้ไข) ตั้ง Session เฉพาะข้อมูลที่จำเป็น
            // เพื่อความปลอดภัยและประสิทธิภาพ ไม่ควรเก็บ $row ทั้งหมด
            $_SESSION['user'] = [
                'id' => $row['id'],
                'firstname' => $row['firstname'],
                'email' => $row['email'],
                'role' => $row['role']
            ];

            // (ใหม่) ตรวจสอบว่ามี redirect URL ส่งมาหรือไม่
            $redirect_url = "Home.php"; // ค่าเริ่มต้น
            if (isset($_GET['redirect'])) {
                // ป้องกันการโจมตีแบบ Open Redirect
                $safe_redirect = basename($_GET['redirect']); // เอาเฉพาะชื่อไฟล์
                // อนุญาตเฉพาะไฟล์ที่ปลอดภัย
                if (in_array($safe_redirect, ['checkout.php', 'pc_builder.php', 'cart.php'])) {
                    $redirect_url = $safe_redirect;
                }
            }

            header("Location: " . $redirect_url);
            exit;
        } else {
            // รหัสผ่านไม่ถูกต้อง
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.location='Home.php';</script>";
            exit;
        }
    } else {
        // ไม่พบบัญชี
        echo "<script>alert('ไม่พบบัญชีผู้ใช้นี้'); window.location='Home.php';</script>";
        exit;
    }
    $stmt->close();
} else {
    // ถ้าไม่ได้เข้ามาแบบ POST ให้กลับหน้าแรก
    header("Location: Home.php");
    exit;
}

// (แก้ไข) ลบปีกกา '}' ที่เกินมาตรงนี้
