<?php
session_start();
include "db.php";

if (!isset($_SESSION['user']['id'])) {
    header("Location: login.php?redirect=checkout.php");
    exit;
}
$user_id = $_SESSION['user']['id'];

// 2. ดึงข้อมูลผู้ใช้ (สำหรับกรอกฟอร์มอัตโนมัติ)
$user_stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user = $user_stmt->get_result()->fetch_assoc();
$user_stmt->close();

// --- (แก้ไข) 3. ตรรกะการดึงข้อมูลตะกร้า ---
$cart_items = []; // นี่คือรายการที่จะไป checkout
$total_price = 0;
$cart_id = null;
$item_ids_to_query = [];
$param_types = "";
$params = [];

$sql_base = "SELECT 
            c.id as cart_id, ci.id as cart_item_id, p.product_id, p.product_name, 
            ci.quantity, ci.price, (ci.quantity * ci.price) AS subtotal,
            (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
        FROM carts c
        JOIN cart_items ci ON c.id = ci.cart_id
        JOIN products p ON ci.product_id = p.product_id
        WHERE c.user_id = ? AND c.status = 'active'";
$params[] = $user_id;
$param_types = "i";

// กรณีที่ 1: มาจากหน้า Cart (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_items'])) {
    $item_ids_to_query = $_POST['selected_items'];
    if (empty($item_ids_to_query)) {
        header("Location: cart.php?error=NoItemsSelected");
        exit;
    }
}
// (ลบ) กรณีอื่นๆ
else {
    header("Location: cart.php?error=NoItems");
    exit;
}

// สร้าง SQL IN clause
$placeholders = implode(',', array_fill(0, count($item_ids_to_query), '?')); // ?,?,?
$sql_base .= " AND ci.id IN ($placeholders)";
$param_types .= str_repeat('i', count($item_ids_to_query)); // 'iii'
$params = array_merge($params, $item_ids_to_query);

$stmt = $conn->prepare($sql_base);
$stmt->bind_param($param_types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: cart.php?error=ItemsNotFound");
    exit;
}

while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
    $total_price += $row['subtotal'];
    $cart_id = $row['cart_id'];
}
$stmt->close();

// 4. (สำหรับ Header) (แก้ไข) ลบ LIMIT 5
$modal_cart_items = [];
$modal_total_price = 0;
$modal_sql = "SELECT ci.id as cart_item_id, p.product_name, ci.quantity, ci.price, (ci.quantity * ci.price) AS subtotal,
              (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
              FROM carts c JOIN cart_items ci ON c.id = ci.cart_id JOIN products p ON ci.product_id = p.product_id
              WHERE c.user_id = ? AND c.status = 'active' ORDER BY ci.created_at DESC";
$modal_stmt = $conn->prepare($modal_sql);
$modal_stmt->bind_param("i", $user_id);
$modal_stmt->execute();
$modal_result = $modal_stmt->get_result();
while ($row = $modal_result->fetch_assoc()) {
    $modal_cart_items[] = $row;
    $modal_total_price += $row['subtotal'];
}
$modal_stmt->close();
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>สินค้า | TechGear Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet" href="page-specific/checkout.css">
</head>

<body>
    <header>
        <div class="top-bar">
            <div class="contact-info"><span><i class="fas fa-phone-alt"></i> 086 982 5545</span><span><i class="fas fa-envelope"></i> info@techgearhub.com</span></div>
            <div class="welcome-message"><span>TechGear Hub ศูนย์รวมอุปกรณ์ไอทีออนไลน์</span></div>
        </div>
        <div class="main-header">
            <a href="Home.php" class="logo" style="text-decoration: none;">
                <h1>TECHGEAR <span class="hub">HUB</span></h1>
            </a>
            <div class="search-bar"><input type="text" placeholder="ค้นหาสินค้า"><i class="fas fa-search"></i></div>
            <div class="user-icons">
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'admin'): ?><a href="admin_orders.php" title="จัดการสินค้า"><i class="fas fa-toolbox"></i></a><?php endif; ?>
                <?php if (isset($_SESSION['user'])): ?>
                    <?php $initials = mb_substr($_SESSION['user']['firstname'], 0, 2, "UTF-8"); ?>
                    <div id="userIcon" style="display:flex;align-items:center;justify-content:center;width:35px;height:35px;border-radius:50%;background:#007bff;color:#fff;font-weight:bold;font-size:14px;"><?= $initials ?></div>
                <?php else: ?><i class="fas fa-user-circle" id="userIcon"></i><?php endif; ?>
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
                <li><a href="Home.php">หน้าแรก</a></li>
                <li><a href="pc_builder.php">จัดสเปคคอมพิวเตอร์</a></li>
                <li><a href="Aboutme.php">เกี่ยวกับเรา</a></li>
                <li><a href="cart.php" class="active">ตะกร้าสินค้า</a></li>
            </ul>
        </nav>
    </header>

    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <?php if (!isset($_SESSION['user'])): ?>
                <h2>เข้าสู่ระบบ</h2>
                <form method="POST" action="login.php?redirect=checkout.php">
                    <input type="email" name="email" placeholder="อีเมล" required>
                    <input type="password" name="password" placeholder="รหัสผ่าน" required>
                    <button type="submit">เข้าสู่ระบบ</button>
                </form>
                <div class="modal-footer">
                    <p>ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a></p>
                    <p><a href="forgotpassword.php">ลืมรหัสผ่าน?</a></p>
                </div>
            <?php else: ?>
                <h2>ยินดีต้อนรับ, <?= $_SESSION['user']['firstname']; ?> </h2>
                <a href="account.php">บัญชีของฉัน</a><br><a href="logout.php">ออกจากระบบ</a>
            <?php endif; ?>
        </div>
    </div>

    <main class="container-checkout">
        <h2><i class="fas fa-money-check-alt"></i> ยืนยันการสั่งซื้อและชำระเงิน</h2>
        <form action="place_order.php" method="POST" class="checkout-layout">
            <input type="hidden" name="cart_id" value="<?= $cart_id ?>">
            <?php foreach ($item_ids_to_query as $item_id): ?>
                <input type="hidden" name="selected_item_ids[]" value="<?= $item_id ?>">
            <?php endforeach; ?>

            <section class="checkout-form">
                <h3>1. ข้อมูลสำหรับจัดส่ง</h3>
                <div class="form-row">
                    <div class="form-group"><label for="firstname">ชื่อ*</label><input type="text" id="firstname" name="firstname" value="<?= htmlspecialchars($user['firstname']) ?>" required></div>
                    <div class="form-group"><label for="lastname">นามสกุล*</label><input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($user['lastname']) ?>" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="email">อีเมล*</label><input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></div>
                    <div class="form-group"><label for="phone">เบอร์โทรศัพท์*</label><input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required></div>
                </div>
                <div class="form-group"><label for="address">ที่อยู่ (บ้านเลขที่, ถนน, ตำบล/แขวง)*</label><textarea id="address" name="address" required><?= htmlspecialchars($user['address']) ?></textarea></div>
                <div class="form-row">
                    <div class="form-group"><label for="city">อำเภอ/เขต*</label><input type="text" id="city" name="city" value="<?= htmlspecialchars($user['city']) ?>" required></div>
                    <div class="form-group"><label for="province">จังหวัด*</label><input type="text" id="province" name="province" value="<?= htmlspecialchars($user['province']) ?>" required></div>
                </div>
                <div class="form-group"><label for="postal_code">รหัสไปรษณีย์*</label><input type="text" id="postal_code" name="postal_code" value="<?= htmlspecialchars($user['postal_code']) ?>" required></div>
                <h3>2. ช่องทางการชำระเงิน</h3>
                <div class="payment-options">
                    <div class="payment-option"><label><input type="radio" name="payment_method" value="bank_transfer" checked required> <i class="fas fa-university"></i> โอนผ่านบัญชีธนาคาร</label></div>
                    <div class="payment-option"><label style="color: #999;"><input type="radio" name="payment_method" value="credit_card" disabled> <i class="fas fa-credit-card"></i> บัตรเครดิต (เร็วๆ นี้)</label></div>
                </div>
            </section>

            <aside class="order-summary">
                <h3>สรุปรายการสั่งซื้อ</h3>
                <div id="checkout-summary-items">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="summary-item" id="summary-item-<?= $item['cart_item_id'] ?>">
                            <img src="<?= htmlspecialchars($item['image_url'] ? $item['image_url'] : 'img/default.jpg') ?>" alt="">
                            <div class="summary-item-info">
                                <p><?= htmlspecialchars($item['product_name']) ?></p>
                                <p>จำนวน: <?= $item['quantity'] ?></p>
                            </div>
                            <span class="summary-item-price"><?= number_format($item['subtotal']) ?> บ.</span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="summary-total-row">
                    <span>ยอดสุทธิ</span>
                    <span id="checkout-total-price"><?= number_format($total_price) ?> บ.</span>
                </div>
                <button type="submit" class="confirm-order-btn">
                    <i class="fas fa-check-circle"></i> ยืนยันการสั่งซื้อ
                </button>
            </aside>
        </form>
    </main>

    <script>
        const userIcon = document.getElementById("userIcon");
        const loginModal = document.getElementById("loginModal");
        const closeModal = document.getElementById("closeModal");
        if (userIcon) {
            userIcon.addEventListener("click", function(event) {
                event.stopPropagation();
                loginModal.style.display = "block";
                document.getElementById("cartModal").style.display = "none";
            });
        }
        if (closeModal) {
            closeModal.addEventListener("click", function() {
                loginModal.style.display = "none";
            });
        }
        const cartIcon = document.getElementById("cartIcon");
        const cartModal = document.getElementById("cartModal");
        if (cartIcon) {
            cartIcon.addEventListener("click", function(event) {
                event.stopPropagation();
                if (cartModal.style.display === "block") {
                    cartModal.style.display = "none";
                } else {
                    cartModal.style.display = "block";
                    loginModal.style.display = "none";
                }
            });
        }
        window.onclick = function(event) {
            if (event.target == loginModal) {
                loginModal.style.display = "none";
            }
            if (event.target != cartModal && !cartModal.contains(event.target) && event.target != cartIcon) {
                cartModal.style.display = "none";
            }
        }
    </script>
    <script src="js/cart-scripts.js" defer></script>
</body>

</html>