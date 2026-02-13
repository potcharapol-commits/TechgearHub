<?php
// 1. เริ่ม Session (ถ้ายังไม่เริ่ม)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. เชื่อมต่อฐานข้อมูล
include_once "db.php";

// 3. ดึงข้อมูลตะกร้าสินค้าสำหรับ Modal (โค้ดนี้มาจาก Home.php)
$modal_cart_items = [];
$modal_total_price = 0;
if (isset($_SESSION['user']['id']) && isset($conn)) {
    $user_id = $_SESSION['user']['id'];
    $modal_sql = "SELECT 
                    ci.id as cart_item_id, 
                    p.product_name, 
                    ci.quantity, 
                    ci.price,
                    (ci.quantity * ci.price) AS subtotal,
                    (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
                FROM carts c
                JOIN cart_items ci ON c.id = ci.cart_id
                JOIN products p ON ci.product_id = p.product_id
                WHERE c.user_id = ? AND c.status = 'active'
                ORDER BY ci.created_at DESC";

    $modal_stmt = $conn->prepare($modal_sql);
    $modal_stmt->bind_param("i", $user_id);
    $modal_stmt->execute();
    $modal_result = $modal_stmt->get_result();

    while ($row = $modal_result->fetch_assoc()) {
        $modal_cart_items[] = $row;
        $modal_total_price += $row['subtotal'];
    }
    $modal_stmt->close();
}

// 4. (ใหม่) ตรวจสอบหน้าปัจจุบันสำหรับ Active Nav
$current_page_name = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($page_title ?? 'TechGear Hub'); ?></title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <?php if (isset($page_css)): ?>
        <link rel="stylesheet" href="<?php echo $page_css; ?>">
    <?php endif; ?>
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
            <a href="Home.php" class="logo" style="text-decoration: none;">
                <h1>TECHGEAR <span class="hub">HUB</span></h1>
            </a>
            <div class="search-bar">
                <input type="text" id="global-search" placeholder="ค้นหาสินค้าทั้งหมด..." oninput="loadProductsOnGlobalSearch()">
                <i class="fas fa-search"></i>
            </div>
            <div class="user-icons">
                <?php if (isset($_SESSION['user'], $_SESSION['user']['role']) && $_SESSION['user']['role'] == 'admin'): ?>
                    <a href="admin_orders.php" title="จัดการสินค้า"> <i class="fas fa-toolbox"></i>
                    </a>
                <?php endif; ?>

                <?php if (isset($_SESSION['user'])): ?>
                    <?php $initials = mb_substr($_SESSION['user']['firstname'], 0, 2, "UTF-8"); ?>
                    <div id="userIcon" style="display:flex;align-items:center;justify-content:center;width:35px;height:35px;border-radius:50%;background:#007bff;color:#fff;font-weight:bold;font-size:14px;">
                        <?= $initials ?>
                    </div>
                <?php else: ?>
                    <i class="fas fa-user-circle" id="userIcon"></i>
                <?php endif; ?>

                <i class="fas fa-shopping-cart" id="cartIcon"></i>

                <div id="cartModal" class="cart-modal">
                    <div class="cart-modal-content">
                        <h3>ตะกร้าสินค้า</h3>
                        <div id="cart-modal-items">
                            <?php if (empty($modal_cart_items)): ?>
                                <p class="cart-empty-msg">ตะกร้าของคุณว่างเปล่า</p>
                            <?php else: ?>
                                <?php foreach ($modal_cart_items as $item): ?>
                                    <div class="cart-modal-item" id="modal-item-<?= $item['cart_item_id'] ?>">
                                        <img src="<?= htmlspecialchars($item['image_url'] ? $item['image_url'] : 'img/default.jpg') ?>" alt="<?= htmlspecialchars($item['product_name']) ?>">
                                        <div class="cart-modal-item-info">
                                            <p title="<?= htmlspecialchars($item['product_name']) ?>"><?= htmlspecialchars($item['product_name']) ?></p>
                                            <p>จำนวน: <?= $item['quantity'] ?></p>
                                        </div>
                                        <span class="cart-modal-item-price"><?= number_format($item['subtotal']) ?> บ.</span>
                                        <button class="cart-modal-remove-btn" data-item-id="<?= $item['cart_item_id'] ?>" title="ลบ">&times;</button>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <div class="cart-modal-footer">
                            <strong>ยอดรวม: <span id="cart-modal-total"><?= number_format($modal_total_price) ?></span> บาท</strong>
                            <a href="cart.php" class="btn-view-cart">ดูตะกร้าสินค้า</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <nav class="main-nav">
            <ul>
                <li><a href="Home.php" class="<?= ($current_page_name == 'Home.php') ? 'active' : '' ?>">หน้าแรก</a></li>
                <li><a href="pc_builder.php" class="<?= ($current_page_name == 'pc_builder.php') ? 'active' : '' ?>">จัดสเปคคอมพิวเตอร์</a></li>
                <li><a href="Aboutme.php" class="<?= ($current_page_name == 'Aboutme.php') ? 'active' : '' ?>">เกี่ยวกับเรา</a></li>
                <li><a href="products.php" class="<?= ($current_page_name == 'products.php' || $current_page_name == 'product_details.php') ? 'active' : '' ?>">สินค้าทั้งหมด</a></li>
                <li><a href="ai_spec.php" class="<?= ($current_page_name == 'ai_spec.php') ? 'active' : '' ?>">AI ถามตอบ</a></li>
            </ul>
        </nav>
    </header>

    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <?php if (!isset($_SESSION['user'])): ?>
                <h2>เข้าสู่ระบบ</h2>
                <?php
                // หน้ารวม header นี้ สามารถตั้งค่า $login_redirect_url ได้
                // เช่น $login_redirect_url = "pc_builder.php";
                $redirect_query = '';
                if (isset($login_redirect_url)) {
                    $redirect_query = '?redirect=' . urlencode($login_redirect_url);
                }
                ?>
                <form method="POST" action="login.php<?php echo $redirect_query; ?>">
                    <input type="email" name="email" placeholder="อีเมล" required>
                    <input type="password" name="password" placeholder="รหัสผ่าน" required>
                    <button type="submit">เข้าสู่ระบบ</button>
                </form>
                <div class="modal-footer">
                    <p>ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a></p>
                    <p><a href="forgotpassword.php">ลืมรหัสผ่าน?</a></p>
                </div>
            <?php else: ?>
                <h2>ยินดีต้อนรับ, <?= htmlspecialchars($_SESSION['user']['firstname']); ?> </h2>
                <a href="account.php">บัญชีของฉัน</a><br>
                <a href="logout.php">ออกจากระบบ</a>
            <?php endif; ?>
        </div>
    </div>