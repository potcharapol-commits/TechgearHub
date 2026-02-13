<?php
// 1. ตั้งค่าตัวแปรสำหรับ Header
$page_title = "TechGear Hub - หน้าแรก";
$page_css = "page-specific/home.css"; // (ลิงก์ CSS เฉพาะหน้านี้)

// 2. เรียกใช้ Header
include 'header.php';

// --- ดึงข้อมูลสำหรับทุก Section ที่ต้องใช้ ---
$limit = 10;
// -----------------------------------------------------------------
// SECTION 1: สินค้ายอดนิยม (Popular Products - Site-Wide)
// -----------------------------------------------------------------
$popular_items = [];
$popular_sql = "SELECT
                    p.product_id, p.product_name, p.price, c.category_name,
                    (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url,
                    SUM(oi.quantity) as total_ordered
                FROM order_items oi
                JOIN products p ON oi.product_id = p.product_id
                JOIN categories c ON p.category_id = c.category_id
                WHERE p.stock_quantity > 0
                GROUP BY p.product_id, p.product_name, p.price, c.category_name, image_url
                ORDER BY total_ordered DESC
                LIMIT {$limit}";

$popular_result = $conn->query($popular_sql);
if ($popular_result && $popular_result->num_rows > 0) {
    while ($row = $popular_result->fetch_assoc()) {
        $popular_items[] = $row;
    }
}

// -----------------------------------------------------------------
// SECTION 2: สินค้าแนะนำ (AI Recommendations - Personalized)
// (อัปเดต Logic การหา Seed Product)
// -----------------------------------------------------------------
$rec_items = [];
$is_recommendation = false;
$seed_product_name = "";
$top_seed_products = []; // เก็บสินค้าตั้งต้น 3 ชิ้น

if (isset($_SESSION['user']['id'])) {
    $user_id = $_SESSION['user']['id'];

    // 1. (ใหม่) พยายามหาสินค้า "ที่สั่งซื้อมากที่สุด" 3 ชิ้น
    $order_sql = "SELECT oi.product_id, p.product_name, SUM(oi.quantity) as total_qty
                  FROM order_items oi
                  JOIN orders o ON oi.order_id = o.id
                  JOIN products p ON oi.product_id = p.product_id
                  WHERE o.user_id = ? 
                  GROUP BY oi.product_id, p.product_name
                  ORDER BY total_qty DESC
                  LIMIT 3";
    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("i", $user_id);
    $order_stmt->execute();
    $order_result = $order_stmt->get_result();

    while ($row = $order_result->fetch_assoc()) {
        $top_seed_products[] = $row;
    }
    $order_stmt->close();

    // 2. ถ้ายังไม่ครบ 3 ชิ้น หรือไม่เคยซื้อ ให้เติมจาก "ตะกร้าสินค้า" (quantity > 0)
    if (count($top_seed_products) < 3) {
        $cart_sql = "SELECT ci.product_id, p.product_name, ci.quantity as total_qty
                     FROM cart_items ci
                     JOIN carts c ON ci.cart_id = c.id
                     JOIN products p ON ci.product_id = p.product_id
                     WHERE c.user_id = ? AND c.status = 'active'
                     ORDER BY ci.quantity DESC 
                     LIMIT 3";
        $cart_stmt = $conn->prepare($cart_sql);
        $cart_stmt->bind_param("i", $user_id);
        $cart_stmt->execute();
        $cart_result = $cart_stmt->get_result();

        while ($row = $cart_result->fetch_assoc()) {
            // ป้องกันสินค้าซ้ำจากยอดซื้อ
            $exists = false;
            foreach ($top_seed_products as $existing) {
                if ($existing['product_id'] == $row['product_id']) {
                    $exists = true;
                    break;
                }
            }
            if (!$exists) {
                $top_seed_products[] = $row;
            }
        }
        $cart_stmt->close();
        // จำกัดแค่ 3 ชิ้น
        $top_seed_products = array_slice($top_seed_products, 0, 3);
    }

    // 3. (ใหม่) ถ้าเจอสินค้าตั้งต้น ให้ยิง API หา recommendation จากทุกชิ้น
    $all_rec_ids = [];
    $seed_names = [];

    foreach ($top_seed_products as $seed) {
        $api_url = "http://127.0.0.1:5000/recommend?id={$seed['product_id']}&n=4"; // ดึงมา 4 ชิ้นต่อ Seed
        $resp = @file_get_contents($api_url);

        if ($resp !== FALSE) {
            $api_items = json_decode($resp, true);
            foreach ($api_items as $item) {
                // เก็บ ID สินค้าที่แนะนำ (ห้ามซ้ำ และห้ามซ้ำกับ Seed)
                if (!in_array($item['product_id'], $all_rec_ids) && $item['product_id'] != $seed['product_id']) {
                    $all_rec_ids[] = $item['product_id'];
                }
            }
        }
        $seed_names[] = $seed['product_name'];
    }

    // 4. สรุปผลลัพธ์
    if (!empty($all_rec_ids)) {
        // จำกัดเหลือแค่ 8 ชิ้น
        $final_rec_ids = array_slice($all_rec_ids, 0, $limit);
        $is_recommendation = true;
        $seed_product_name = count($seed_names) > 1
            ? "สินค้าที่คุณซื้อ/สนใจมากที่สุด"
            : $seed_names[0];

        // (ส่วนนี้ใช้ Logic การดึงข้อมูลเต็มๆ จาก DB ด้วย ID ที่รวมมาแล้ว)
        // ... (โค้ด SQL ที่ใช้ IN (...) และ FIELD(...) เพื่อดึงข้อมูลสินค้าเต็มๆ)
        $id_placeholders = implode(',', array_fill(0, count($final_rec_ids), '?'));
        $types = str_repeat('i', count($final_rec_ids));

        $rec_sql = "SELECT
                        p.product_id, p.product_name, p.price, c.category_name,
                        (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
                    FROM products p
                    JOIN categories c ON p.category_id = c.category_id
                    WHERE p.product_id IN ($id_placeholders)";
        // ... (Execute และ fetch_assoc เหมือนเดิม)
        $rec_stmt = $conn->prepare($rec_sql);
        $rec_stmt->bind_param($types, ...$final_rec_ids);
        $rec_stmt->execute();
        $rec_result = $rec_stmt->get_result();

        while ($row = $rec_result->fetch_assoc()) {
            $rec_items[] = $row;
        }
    }
}

// -----------------------------------------------------------------
// SECTION 3: สินค้ามาใหม่ (New Products - Random Categories)
// -----------------------------------------------------------------
$newest_items = [];
$newest_sql = "
    WITH RankedProducts AS (
        SELECT 
            p.product_id, p.product_name, p.price, c.category_name, p.category_id,
            (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url,
            ROW_NUMBER() OVER(PARTITION BY p.category_id ORDER BY p.product_id DESC) as rn
        FROM products p
        JOIN categories c ON p.category_id = c.category_id
        WHERE p.stock_quantity > 0
    )
    SELECT product_id, product_name, price, category_name, image_url 
    FROM RankedProducts
    WHERE rn = 1
    ORDER BY RAND()
    LIMIT {$limit};";

$newest_result = $conn->query($newest_sql);
if ($newest_result && $newest_result->num_rows > 0) {
    while ($row = $newest_result->fetch_assoc()) {
        $newest_items[] = $row;
    }
}

// 4. (สำหรับ Section "หมวดหมู่สินค้า")
$cat_sql = "SELECT category_id, category_name FROM categories ORDER BY category_name";
$categories = $conn->query($cat_sql);

/**
 * ฟังก์ชันสำหรับแสดงผล Product Card
 */
function render_product_card($item)
{
    $pid = htmlspecialchars($item['product_id']);
    $name = htmlspecialchars($item['product_name']);
    $cat = htmlspecialchars($item['category_name']);
    $price = number_format($item['price'], 0);
    $img = !empty($item['image_url']) ? htmlspecialchars($item['image_url']) : "img/placeholder.png";

    echo "
    <div class='product-item'>
      <a href='product_details.php?product_id={$pid}' class='product-link'>
        <img src='{$img}' alt='{$name}'>
        <div class='product-name' title='{$name}'>
            <strong>{$cat}</strong><br>" . mb_strimwidth($name, 0, 50, "...") . "
        </div>
        <p class='price'>{$price} บาท</p>
      </a>
    </div>
    ";
}
?>

<main class="home-content-wrapper">

    <section class="banners-grid">
        <div class="banner"><img src="img/banner.PNG" alt="Banner AMD Ryzen"></div>
        <div class="banner"><img src="img/banner2.PNG" alt="Banner MSI Fastest Ever"></div>
    </section>

    <section class="recommended-products-container">
        <h2>สินค้ายอดนิยม</h2>
        <div class="product-grid">
            <?php
            if (!empty($popular_items)) {
                foreach ($popular_items as $item) render_product_card($item);
            } else {
                echo "<p style='grid-column: 1/-1; text-align: center;'>ยังไม่มียอดสั่งซื้อสินค้า</p>";
            }
            ?>
        </div>
    </section>

    <?php if ($is_recommendation): ?>
        <section class="recommended-products-container">
            <h2>สินค้าแนะนำ</h2>
            <div class="product-grid">
                <?php foreach ($rec_items as $item) render_product_card($item); ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="recommended-products-container">
        <h2>สินค้ามาใหม่</h2>
        <div class="product-grid">
            <?php
            if (!empty($newest_items)) {
                foreach ($newest_items as $item) render_product_card($item);
            } else {
                echo "<p style='grid-column: 1/-1; text-align: center;'>ไม่พบสินค้าใหม่</p>";
            }
            ?>
        </div>
    </section>

    <section class="category-section-container">
        <h2>เลือกซื้อตามหมวดหมู่</h2>
        <div class="category-grid">
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <a href="products.php?category_id=<?= $cat['category_id'] ?>" class="category-item">
                    <?= htmlspecialchars($cat['category_name']) ?>
                </a>
            <?php endwhile; ?>
        </div>
    </section>

</main>

<script>
    // JS สำหรับ Modal Login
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

    // JS สำหรับ Cart Modal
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

    // คลิกนอก Modal
    window.onclick = function(event) {
        if (event.target == loginModal) {
            loginModal.style.display = "none";
        }
        if (cartModal && cartIcon && event.target != cartModal && !cartModal.contains(event.target) && event.target != cartIcon) {
            cartModal.style.display = "none";
        }
    }

    // JS สำหรับรับ URL parameter 'show_login'
    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('show_login') === '1') {
            if (loginModal) loginModal.style.display = "block";
        }
    });
</script>
<script src="js/cart-scripts.js" defer></script>
</body>

</html>