<?php
// (ใหม่) เราจะใช้ session_start() ใน header นี้เลย
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// (ใหม่) ตรวจสอบสิทธิ์ Admin ที่นี่ที่เดียว
// ไฟล์อื่นๆ ที่ include header นี้ ก็จะถูกป้องกันไปด้วย
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: Home.php");
    exit();
}

// (ใหม่) หาว่าไฟล์ปัจจุบันคือไฟล์อะไร เพื่อ active เมนู
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="admin.css">
</head>

<body>
    <div class="admin-wrapper">
        <nav class="admin-sidebar">
            <a href="admin_orders.php" class="logo">Admin <span class="logo-hub">TechGear</span></a>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'admin_orders.php' || $current_page == 'admin_order_details.php') ? 'active' : '' ?>" href="admin_orders.php">
                        <i class="bi bi-box-seam"></i> จัดการออเดอร์
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'admin_products.php' || $current_page == 'add_product.php' || $current_page == 'edit_product.php') ? 'active' : '' ?>" href="admin_products.php">
                        <i class="bi bi-boxes"></i> จัดการสินค้า
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'admin_specs.php' || $current_page == 'admin_spec_form.php') ? 'active' : '' ?>" href="admin_specs.php">
                        <i class="bi bi-motherboard"></i> จัดการสเปค
                    </a>
                </li>
            </ul>
            <div class="sidebar-divider"></div>
            <a href="Home.php" class="nav-link"><i class="bi bi-house-door"></i> กลับสู่หน้าหลัก</a>
        </nav>

        <main class="admin-main-content">
            <nav class="admin-navbar">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-4 me-2"></i>
                        <strong><?= htmlspecialchars($_SESSION['user']['firstname']) ?></strong>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="logout.php">ออกจากระบบ</a></li>
                    </ul>
                </div>
            </nav>