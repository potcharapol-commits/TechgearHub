<?php
session_start();

// เชื่อมต่อฐานข้อมูล
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// สมัครสมาชิก
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $firstname = trim($_POST['firstname']);
  $lastname  = trim($_POST['lastname']);
  $phone     = trim($_POST['phone']);
  $birthday  = $_POST['birthday'];
  $email     = trim($_POST['email']);
  $raw_password = $_POST['password'];

  // ตรวจสอบอีเมล
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('รูปแบบอีเมลไม่ถูกต้อง'); window.history.back();</script>";
    exit;
  }

  // ตรวจสอบเบอร์โทร
  if (!preg_match('/^[0-9]{10}$/', $phone)) {
    echo "<script>alert('กรุณากรอกเบอร์โทรศัพท์ให้ถูกต้อง 10 หลัก'); window.history.back();</script>";
    exit;
  }

  // ตรวจสอบความแข็งแรงของรหัสผ่าน
  if (
    strlen($raw_password) < 8 ||
    !preg_match('/[a-z]/', $raw_password) ||
    !preg_match('/[A-Z]/', $raw_password)
  ) {
    echo "<script>alert('รหัสผ่านต้องมีอย่างน้อย 8 ตัว และมีทั้งพิมพ์เล็กและพิมพ์ใหญ่'); window.history.back();</script>";
    exit;
  }

  // เข้ารหัสรหัสผ่าน
  $password = password_hash($raw_password, PASSWORD_DEFAULT);

  // ตรวจสอบ email ซ้ำ
  $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
  $check->bind_param("s", $email);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    echo "<script>alert('อีเมลนี้ถูกใช้แล้ว กรุณาใช้อีเมลอื่น'); window.history.back();</script>";
    exit;
  }

  // บันทึกลง DB
  $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, phone, birthday, email, password) 
                            VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssssss", $firstname, $lastname, $phone, $birthday, $email, $password);

  if ($stmt->execute()) {
    //
    // ===== จุดที่แก้ไข =====
    //
    $_SESSION['user'] = [
      'firstname' => $firstname,
      'lastname'  => $lastname,
      'email'     => $email,
      'role'      => 'user' // <-- เพิ่มค่า role เริ่มต้นให้ user ใหม่
    ];
    echo "<script>alert('สมัครสมาชิกสำเร็จ!'); window.location='Home.php';</script>";
    //
    // ======================
    //
  } else {
    echo "<script>alert('เกิดข้อผิดพลาด: " . addslashes($conn->error) . "'); window.history.back();</script>";
  }
}
?>


<!DOCTYPE html>
<html lang="th">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>สมัครสมาชิก - TechGear Hub</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Prompt', sans-serif;
      background-color: #f7f9fc;
      margin: 0;
      padding: 0;
    }

    /* ===== Header ===== */
    header {
      background-color: #fff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .top-bar {
      background-color: #007bff;
      color: #fff;
      padding: 8px 15px;
      font-size: 0.9em;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .main-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 20px;
    }

    .logo h1 {
      font-size: 1.8em;
      margin: 0;
      color: #333;
    }

    .logo .hub {
      color: #007bff;
    }

    .search-bar {
      position: relative;
      width: 350px;
    }

    .search-bar input {
      width: 100%;
      padding: 8px 40px 8px 15px;
      border: 1px solid #ccc;
      border-radius: 20px;
    }

    .search-bar i {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #888;
    }

    .user-icons i {
      margin-left: 15px;
      font-size: 1.5em;
      color: #555;
      cursor: pointer;
    }

    .main-nav {
      background-color: #fff;
      border-top: 1px solid #eee;
    }

    .main-nav ul {
      list-style: none;
      margin: 0;
      padding: 0 20px;
      display: flex;
    }

    .main-nav ul li a {
      display: block;
      padding: 14px 20px;
      color: #333;
      text-decoration: none;
    }

    .main-nav ul li a:hover,
    .main-nav ul li a.active {
      background-color: #f0f0f0;
      color: #007bff;
    }

    /* ===== Form Register ===== */
    .register-container {
      max-width: 500px;
      background: #fff;
      margin: 50px auto;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .register-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #007bff;
    }

    .register-container label {
      font-weight: bold;
      display: block;
      margin-top: 10px;
    }

    .register-container input {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    .register-container button {
      width: 100%;
      margin-top: 20px;
      padding: 12px;
      border: none;
      background: #007bff;
      color: #fff;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
    }

    .register-container button:hover {
      background: #0056b3;
    }

    /* ===== Footer ===== */
    footer {
      margin-top: 60px;
      background: #222;
      color: #ddd;
      padding: 40px 20px 20px;
    }

    .footer-container {
      max-width: 1100px;
      margin: auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
    }

    .footer-box h4 {
      margin-bottom: 15px;
      color: #fff;
    }

    .footer-box ul {
      list-style: none;
      padding: 0;
    }

    .footer-box ul li {
      margin-bottom: 10px;
    }

    .footer-box ul li a {
      color: #ddd;
      text-decoration: none;
    }

    .footer-box ul li a:hover {
      color: #007bff;
    }

    .footer-bottom {
      text-align: center;
      margin-top: 20px;
      font-size: 0.9em;
      border-top: 1px solid #444;
      padding-top: 15px;
    }
  </style>
</head>

<body>

  <header>
    <div class="top-bar">
      <div class="contact-info">
        <span><i class="fas fa-phone-alt"></i> 086 982 5545</span>
        <span><i class="fas fa-envelope"></i> info@techgearhub.com</span>
      </div>
      <div class="welcome-message">
        <span>TechGear Hub ศูนย์รวมอุปกรณ์ไอทีออนไลน์</span>
      </div>
    </div>
    <div class="main-header">
      <div class="logo">
        <h1>TECHGEAR <span class="hub">HUB</span></h1>
      </div>
      <div class="search-bar">
        <input type="text" placeholder="ค้นหาสินค้า">
        <i class="fas fa-search"></i>
      </div>
      <div class="user-icons">
        <i class="fas fa-user-circle"></i>
        <i class="fas fa-shopping-cart"></i>
      </div>
    </div>
    <nav class="main-nav">
      <ul>
        <li><a href="Home.php">หน้าแรก</a></li>
        <li><a href="#">จัดสเปคคอมพิวเตอร์</a></li>
        <li><a href="Aboutme.php">เกี่ยวกับเรา</a></li>
      </ul>
    </nav>
  </header>

  <div class="register-container">
    <h2>สมัครสมาชิก</h2>
    <form method="POST" action="">
      <label>ชื่อจริง</label>
      <input type="text" name="firstname" required>

      <label>นามสกุล</label>
      <input type="text" name="lastname" required>

      <label>เบอร์โทรศัพท์</label>
      <input type="text" name="phone" required>

      <label>วันเกิด</label>
      <input type="date" name="birthday" required>

      <label>อีเมล</label>
      <input type="email" name="email" required>

      <label>รหัสผ่าน</label>
      <input type="password" name="password" required>

      <button type="submit">สมัครสมาชิก</button>
    </form>
  </div>

  <footer>
    <div class="footer-container">
      <div class="footer-box">
        <h4>TECHGEAR HUB</h4>
        <p>ร้านค้าออนไลน์ที่คุณไว้ใจได้ ศูนย์รวมอุปกรณ์คอมพิวเตอร์และเกมมิ่งครบวงจร</p>
      </div>
      <div class="footer-box">
        <h4>ลิงก์ด่วน</h4>
        <ul>
          <li><a href="Home.php">หน้าแรก</a></li>
          <li><a href="#">สินค้า</a></li>
          <li><a href="Aboutme.php">เกี่ยวกับเรา</a></li>
          <li><a href="contact.php">ติดต่อเรา</a></li>
        </ul>
      </div>
      <div class="footer-box">
        <h4>ติดต่อเรา</h4>
        <p><i class="fas fa-map-marker-alt"></i> กรุงเทพฯ</p>
        <p><i class="fas fa-phone-alt"></i> 02 105 4757</p>
        <p><i class="fas fa-envelope"></i> info@techgearhub.com</p>
      </div>
    </div>
    <div class="footer-bottom">
      © 2025 TECHGEAR HUB | All Rights Reserved
    </div>
  </footer>

</body>

</html>