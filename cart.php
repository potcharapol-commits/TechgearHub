<?php
session_start();
include "db.php";

// (ลบ) $categories (ดูเหมือนไม่ได้ใช้ในหน้านี้)

// --- (แก้ไข) ดึงข้อมูล Modal (ลบ LIMIT 5) ---
$modal_cart_items = [];
$modal_total_price = 0;
if (isset($_SESSION['user']['id'])) {
    $user_id = $_SESSION['user']['id'];

    // *** (แก้ไข) ลบ LIMIT 5 ***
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
                ORDER BY ci.created_at DESC"; // <-- ลบ LIMIT 5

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

// --- ดึงข้อมูลหน้า Cart (เหมือนเดิม) ---
$cart_items = [];
$total_price = 0; // นี่คือราคารวม "ทั้งหมด" (ใช้เป็นค่าเริ่มต้น)
if (isset($_SESSION['user']['id'])) {
    $user_id = $_SESSION['user']['id'];
    $sql = "SELECT 
                ci.id as cart_item_id,
                p.product_id, 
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
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
        $total_price += $row['subtotal'];
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>สินค้า | TechGear Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet" href="page-specific/cart.css">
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
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'admin'): ?>
                    <a href="admin_orders.php" title="จัดการสินค้า"><i class="fas fa-toolbox"></i></a>
                <?php endif; ?>
                <?php if (isset($_SESSION['user'])): ?>
                    <?php $initials = mb_substr($_SESSION['user']['firstname'], 0, 2, "UTF-8"); ?>
                    <div id="userIcon" style="display:flex;align-items:center;justify-content:center;width:35px;height:35px;border-radius:50%;background:#007bff;color:#fff;font-weight:bold;font-size:14px;"><?= $initials ?></div>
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
                <form method="POST" action="login.php">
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

    <main class="container-cart">
        <h2><i class="fas fa-shopping-cart"></i> ตะกร้าสินค้าของคุณ</h2>

        <?php if (!isset($_SESSION['user'])): ?>
            <div class="empty-cart-message" style="display: block;">
                <h3>คุณยังไม่ได้เข้าสู่ระบบ</h3>
                <p>กรุณาเข้าสู่ระบบเพื่อดูตะกร้าสินค้าของคุณ</p>
                <button class="btn-shop" id="loginButton">เข้าสู่ระบบ</button>
            </div>
        <?php endif; ?>

        <div class="empty-cart-message" <?php if (isset($_SESSION['user']) && empty($cart_items)) echo 'style="display: block;"'; ?>>
            <h3>ตะกร้าของคุณว่างเปล่า</h3>
            <p>ยังไม่มีสินค้าในตะกร้า ลองไปเลือกซื้อสินค้ากันเลย!</p>
            <a href="Home.php" class="btn-shop">ไปหน้าแรก</a>
        </div>

        <form id="cart-form" action="checkout.php" method="POST">
            <div class="cart-layout" <?php if (!isset($_SESSION['user']) || empty($cart_items)) echo 'style="display: none;"'; ?>>
                <section class="cart-items">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th class="checkbox-cell">
                                    <input type="checkbox" id="select-all-check" class="cart-checkbox" checked>
                                </th>
                                <th style="width: 45%;">สินค้า</th>
                                <th style="width: 20%;">ราคา</th>
                                <th style="width: 15%;">จำนวน</th>
                                <th style="width: 15%;">รวม</th>
                                <th style="width: 5%;">ลบ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <tr id="cart-row-<?= $item['cart_item_id'] ?>"
                                    data-item-id="<?= $item['cart_item_id'] ?>"
                                    data-price="<?= $item['price'] ?>"
                                    data-quantity="<?= $item['quantity'] ?>">
                                    <td class="checkbox-cell">
                                        <input type="checkbox" name="selected_items[]" class="cart-checkbox cart-item-check" value="<?= $item['cart_item_id'] ?>" checked>
                                    </td>
                                    <td>
                                        <div class="cart-product-info">
                                            <img src="<?= htmlspecialchars($item['image_url'] ? $item['image_url'] : 'img/default.jpg') ?>" alt="<?= htmlspecialchars($item['product_name']) ?>">
                                            <p><?= htmlspecialchars($item['product_name']) ?></p>
                                        </div>
                                    </td>
                                    <td><?= number_format($item['price']) ?> บ.</td>
                                    <td>
                                        <input type="number" class="quantity-input" value="<?= $item['quantity'] ?>" min="0" data-item-id="<?= $item['cart_item_id'] ?>">
                                    </td>
                                    <td class="price"><?= number_format($item['subtotal']) ?> บ.</td>
                                    <td>
                                        <button type="button" class="remove-btn" data-item-id="<?= $item['cart_item_id'] ?>" title="ลบสินค้า">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </section>

                <aside class="cart-summary">
                    <h3>สรุปยอดสั่งซื้อ</h3>
                    <div class="summary-row">
                        <span>ยอดรวม (ที่เลือก)</span>
                        <span id="summary-total"><?= number_format($total_price) ?> บ.</span>
                    </div>
                    <div class="summary-row">
                        <span>ค่าจัดส่ง</span>
                        <span>ฟรี</span>
                    </div>
                    <hr>
                    <div class="total-row">
                        <span>ยอดสุทธิ</span>
                        <span id="summary-net-total"><?= number_format($total_price) ?> บ.</span>
                    </div>
                    <button type="submit" id="checkout-btn" class="checkout-button">
                        ไปที่หน้าชำระเงิน <i class="fas fa-arrow-right"></i>
                    </button>
                </aside>
            </div>
        </form>
    </main>

    <script>
        // --- Modal Login Script (เหมือนเดิม) ---
        const userIcon = document.getElementById("userIcon");
        const loginModal = document.getElementById("loginModal");
        const closeModal = document.getElementById("closeModal");
        const loginButton = document.getElementById("loginButton");
        if (userIcon) {
            userIcon.addEventListener("click", (e) => {
                e.stopPropagation();
                loginModal.style.display = "block";
                document.getElementById("cartModal").style.display = "none";
            });
        }
        if (closeModal) {
            closeModal.addEventListener("click", () => {
                loginModal.style.display = "none";
            });
        }
        if (loginButton) {
            loginButton.addEventListener("click", () => {
                loginModal.style.display = "block";
            });
        }
        const cartIcon = document.getElementById("cartIcon");
        const cartModal = document.getElementById("cartModal");
        if (cartIcon) {
            cartIcon.addEventListener("click", (e) => {
                e.stopPropagation();
                if (cartModal.style.display === "block") {
                    cartModal.style.display = "none";
                } else {
                    cartModal.style.display = "block";
                    if (loginModal) loginModal.style.display = "none";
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

        // --- (ใหม่) Cart Page Checkbox & Summary Logic ---
        document.addEventListener('DOMContentLoaded', () => {
            const selectAll = document.getElementById('select-all-check');
            const itemCheckboxes = document.querySelectorAll('.cart-item-check');
            const cartForm = document.getElementById('cart-form');

            // 1. Event Listener สำหรับ Checkbox "เลือกทั้งหมด"
            if (selectAll) {
                selectAll.addEventListener('change', () => {
                    itemCheckboxes.forEach(box => {
                        box.checked = selectAll.checked;
                    });
                    updateCartSummary();
                });
            }

            // 2. Event Listener สำหรับ Checkbox "แต่ละรายการ"
            itemCheckboxes.forEach(box => {
                box.addEventListener('change', () => {
                    if (!box.checked) {
                        selectAll.checked = false;
                    } else if (document.querySelectorAll('.cart-item-check:checked').length === itemCheckboxes.length) {
                        selectAll.checked = true;
                    }
                    updateCartSummary();
                });
            });

            // 3. ป้องกันการ Submit ถ้าไม่ได้เลือกอะไรเลย
            if (cartForm) {
                cartForm.addEventListener('submit', (e) => {
                    const selectedCount = document.querySelectorAll('.cart-item-check:checked').length;
                    if (selectedCount === 0) {
                        e.preventDefault(); // หยุดการส่งฟอร์ม
                        alert('กรุณาเลือกสินค้าอย่างน้อย 1 รายการเพื่อชำระเงิน');
                    }
                });
            }
        });

        /**
         * (ใหม่) คำนวณราคาสรุปจากรายการที่ติ๊กเลือก
         */
        function updateCartSummary() {
            let selectedTotalPrice = 0;
            const checkedItems = document.querySelectorAll('.cart-item-check:checked');
            const checkoutBtn = document.getElementById('checkout-btn');

            checkedItems.forEach(box => {
                const row = box.closest('tr');
                const price = parseFloat(row.dataset.price);
                const quantity = parseInt(row.dataset.quantity, 10);

                if (!isNaN(price) && !isNaN(quantity)) {
                    selectedTotalPrice += (price * quantity);
                }
            });

            // อัปเดตตัวเลขใน Summary
            const totalSpan = document.getElementById('summary-total');
            const netTotalSpan = document.getElementById('summary-net-total');

            if (totalSpan) totalSpan.innerText = `${formatCurrency(selectedTotalPrice)} บ.`;
            if (netTotalSpan) netTotalSpan.innerText = `${formatCurrency(selectedTotalPrice)} บ.`;

            // เปิด/ปิด ปุ่มชำระเงิน
            if (checkoutBtn) {
                checkoutBtn.disabled = (selectedTotalPrice === 0);
            }
        }

        /**
         * (ใหม่) ฟังก์ชันที่ cart-scripts.js จะเรียกใช้
         */
        function updateCartPage(action, itemId, cart, updatedItem) {
            const row = document.getElementById(`cart-row-${itemId}`);
            if (!row) return;

            if (action === 'remove' || (action === 'update' && updatedItem.quantity === 0)) {
                row.remove(); // ลบแถวออกจากตาราง
            } else if (action === 'update' && updatedItem) {
                // อัปเดตข้อมูลในแถว
                row.dataset.quantity = updatedItem.quantity;
                row.querySelector('.quantity-input').value = updatedItem.quantity;
                row.querySelector('.price').innerText = `${formatCurrency(updatedItem.subtotal)} บ.`;
            }

            // คำนวณราคาสรุปใหม่
            updateCartSummary();

            // เช็กว่าตะกร้าว่างหรือยัง
            if (cart.items.length === 0) {
                document.querySelector('.cart-layout').style.display = 'none';
                document.querySelector('.empty-cart-message').style.display = 'block';
            }
        }

        // (ใหม่) เรียกใช้ครั้งแรกตอนโหลดหน้า
        document.addEventListener('DOMContentLoaded', updateCartSummary);
    </script>
    <script src="js/cart-scripts.js" defer></script>
</body>

</html>