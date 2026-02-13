<?php
// 1. (ใหม่) ตั้งค่าตัวแปรสำหรับ Header
$page_title = "บัญชีผู้ใช้ - TechGear Hub";
$page_css = "page-specific/account.css"; // (เราจะสร้างไฟล์นี้ในขั้นตอนที่ 2)
$login_redirect_url = "account.php"; // (หากผู้ใช้ถูกบังคับให้ล็อกอิน ให้เด้งกลับมาหน้านี้)

// 2. (ใหม่) เรียกใช้ Header
// (ไฟล์นี้จะจัดการ Session, DB, และตรวจสอบการล็อกอินให้อัตโนมัติ)
// (*** นี่คือส่วนที่ "แก้ไข" Fatal Error ของคุณ ***)
// (ไฟล์นี้จะดึงข้อมูล $conn มาให้ด้วย)
include 'header.php';

// 3. (เดิม) ดึงข้อมูลผู้ใช้จาก DB
// (เรามั่นใจได้ว่า $_SESSION['user']['email'] มีอยู่จริง เพราะ header.php ตรวจสอบให้แล้ว)
$user_email = $_SESSION['user']['email'];
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<main class="container">
    <aside class="sidebar">
        <h3>เมนูบัญชี</h3>
        <ul>
            <li><a href="account.php" class="active">ข้อมูลส่วนตัว</a></li>
            <li><a href="my_orders.php">คำสั่งซื้อของฉัน</a></li>
            <li><a href="cart.php">ตะกร้าสินค้า</a></li>
            <li><a href="change_password.php">เปลี่ยนรหัสผ่าน</a></li>
            <li><a href="logout.php" style="color: #dc3545;">ออกจากระบบ</a></li>
        </ul>
    </aside>

    <section class="content">
        <h2>ข้อมูลส่วนตัว</h2>
        <p><strong>ชื่อ-นามสกุล:</strong> <?php echo htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></p>
        <p><strong>อีเมล:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>เบอร์โทร:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
        <p><strong>วันเกิด:</strong> <?php echo htmlspecialchars($user['birthday']); ?></p>

        <p><strong>ที่อยู่:</strong>
            <?php
            $address_parts = array_filter([
                $user['address'],
                $user['city'],
                $user['province'],
                $user['postal_code'],
                $user['country']
            ]);
            echo !empty($address_parts) ? htmlspecialchars(implode(', ', $address_parts)) : 'N/A';
            ?>
        </p>

        <a href="edit_profile.php" class="btn-primary-action">แก้ไขข้อมูล</a>

        <div class="recommended-products-container" style="margin-top:40px;">
            <h2>สินค้าแนะนำสำหรับคุณ</h2>
            <div class="product-grid">
                <?php
                // (แก้ไข) แก้ไข Query ให้ดึงรูปภาพจากตาราง product_images
                // และปรับปรุงสไตล์การแสดงผล
                $prod_sql = "SELECT p.product_id, p.product_name, p.price, 
                                (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
                            FROM products p 
                            ORDER BY RAND() LIMIT 8"; // (เปลี่ยนเป็นสุ่ม)

                $prod_stmt = $conn->prepare($prod_sql);
                $prod_stmt->execute();
                $prod_result = $prod_stmt->get_result();

                while ($prod = $prod_result->fetch_assoc()) {
                    $image = htmlspecialchars($prod['image_url'] ?? 'img/default.jpg');
                    $name = htmlspecialchars($prod['product_name']);
                    $price = number_format($prod['price'], 0);

                    echo '
                    <div class="product-item">
                        <a href="product_details.php?product_id=' . $prod['product_id'] . '" class="product-link">
                            <img src="' . $image . '" alt="' . $name . '">
                            <p class="product-name">' . $name . '</p>
                            <p class="price">' . $price . ' บาท</p>
                        </a>
                    </div>
                    ';
                }
                ?>
            </div>
        </div>
    </section>
</main>

<style>
    .btn-primary-action {
        display: inline-block;
        margin-top: 15px;
        padding: 10px 20px;
        background: var(--primary-color);
        color: #fff;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.2s;
    }

    .btn-primary-action:hover {
        background: #0056b3;
    }
</style>

<?php
// 5. (ใหม่) เรียกใช้ Footer
// (ไฟล์นี้จะแสดง <footer> และ <script> ที่ใช้ร่วมกันทั้งหมด)
include 'footer.php';
?>