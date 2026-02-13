<?php
session_start();
include "db.php";

// --- (แก้ไข) ดึงข้อมูล Modal (ลบ LIMIT 5) ---
$modal_cart_items = [];
$modal_total_price = 0;
if (isset($_SESSION['user']['id'])) {
    $user_id = $_SESSION['user']['id'];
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
}

// --- ส่วนดึงข้อมูลสินค้า ---
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
if ($product_id <= 0) {
    die("รหัสสินค้าไม่ถูกต้อง");
}

$sql_main = "SELECT p.*, c.category_name 
         FROM products AS p
         JOIN categories AS c ON p.category_id = c.category_id
         WHERE p.product_id = $product_id";

$result_main = $conn->query($sql_main);

if ($result_main && $result_main->num_rows > 0) {
    $product = $result_main->fetch_assoc();
    $category_name = $product['category_name'];
} else {
    die("ไม่พบข้อมูลสินค้า");
}

$sql_images = "SELECT image_url FROM product_images WHERE product_id = $product_id";
$result_images = $conn->query($sql_images);
$images = [];
if ($result_images && $result_images->num_rows > 0) {
    while ($row_image = $result_images->fetch_assoc()) {
        $images[] = $row_image['image_url'];
    }
}

$details_table = '';
switch ($category_name) {
    case 'Notebooks':
        $details_table = 'notebook_details';
        break;
    case 'CPUs':
        $details_table = 'cpu_details';
        break;
    case 'Graphics Cards':
        $details_table = 'vga_details';
        break;
    case 'Motherboards':
        $details_table = 'mainboard_details';
        break;
    case 'RAM':
        $details_table = 'ram_details';
        break;
    case 'Hard Drives and SSDs':
        $details_table = 'storage_details';
        break;
    case 'Power Supplies':
        $details_table = 'power_supply_details';
        break;
    case 'Cases':
        $details_table = 'case_details';
        break;
    case 'Cooling Systems':
        $details_table = 'cooling_details';
        break;
    case 'Monitors':
        $details_table = 'monitor_details';
        break;
    case 'Keyboards':
        $details_table = 'keyboard_details';
        break;
    case 'Mouse':
        $details_table = 'mouse_details';
        break;
    case 'Headsets':
        $details_table = 'headset_details';
        break;
    case 'Gaming Chairs':
        $details_table = 'gaming_chair_details';
        break;
    case 'Software':
        $details_table = 'software_details';
        break;
    default:
        $details_table = null;
        break;
}

$details = [];
if ($details_table) {
    $sql_details = "SELECT * FROM `$details_table` WHERE product_id = $product_id";
    $result_details = $conn->query($sql_details);
    if ($result_details && $result_details->num_rows > 0) {
        $details = $result_details->fetch_assoc();
    }
}
// 1. ตั้งค่าตัวแปรสำหรับ Header
$page_title = "เกี่ยวกับเรา - TechGear Hub";
// (หน้านี้ไม่ต้องใช้ $page_css)
// (หน้านี้ไม่ต้องใช้ $login_redirect_url)
$page_title = "สินค้าทั้งหมด - TechGear Hub";
$page_css = "page-specific/product-details.css";
// 2. เรียกใช้ Header
// (ไฟล์นี้จะแสดง <head>, <header>, และ loginModal ให้อัตโนมัติ)
include 'header.php';
?>
<main class="container-product">
    <div class="product-left">
        <div class="product-gallery">
            <?php $main_image = !empty($images) ? $images[0] : 'img/default.jpg'; ?>
            <img id="mainImage" src="<?php echo htmlspecialchars($main_image); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>" class="main-product-img">
            <?php if (count($images) > 1): ?>
                <div class="thumbnail-row">
                    <?php foreach ($images as $index => $image_url): ?>
                        <img src="<?php echo htmlspecialchars($image_url); ?>" alt="Thumbnail"
                            class="<?php echo $index == 0 ? 'active-thumb' : ''; ?>"
                            onclick="changeImage(this)">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="description-tabs">
            <ul class="tab-buttons">
                <li class="active" data-tab="tab-spec">ข้อมูลจำเพาะ</li>
                <li data-tab="tab-shipping">การจัดส่ง / การรับประกัน</li>
                <li data-tab="tab-review">รีวิว</li>
            </ul>
            <div id="tab-spec" class="tab-content active">
                <?php if (!empty($details)): ?>
                    <table class="spec-table">
                        <?php foreach ($details as $key => $value): ?>
                            <?php if ($key !== 'product_id' && !empty($value)): ?>
                                <tr>
                                    <td><?php echo ucfirst(str_replace('_', ' ', htmlspecialchars($key))); ?></td>
                                    <td><?php echo nl2br(htmlspecialchars($value)); ?></td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>ไม่มีข้อมูลจำเพาะสำหรับสินค้านี้</p>
                <?php endif; ?>
            </div>
            <div id="tab-shipping" class="tab-content">
                <ul>
                    <li>จัดส่งโดย TechGear Hub Express ภายใน 1-3 วันทำการ (กรุงเทพฯ และปริมณฑล)</li>
                    <li>จัดส่งโดย Kerry Express 2-4 วันทำการ (ต่างจังหวัด)</li>
                    <li>รับประกันสินค้า <?php echo !empty($details['warranty']) ? htmlspecialchars($details['warranty']) : 'ตามเงื่อนไขผู้ผลิต'; ?></li>
                    <li>สามารถคืนสินค้าได้ภายใน 7 วันหากพบปัญหา</li>
                </ul>
            </div>
            <div id="tab-review" class="tab-content">
                <p>ยังไม่มีรีวิวสำหรับสินค้านี้</p>
            </div>
        </div>
    </div>

    <div class="product-right">
        <div class="sticky-box">
            <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>
            <h2 class="price"><?php echo number_format($product['price'], 0); ?> บาท</h2>
            <p class="product-meta"><strong>หมวดหมู่:</strong>
                <a href="products.php?category_id=<?php echo $product['category_id']; ?>">
                    <?php echo htmlspecialchars($category_name); ?>
                </a>
            </p>

            <?php if ($product['stock_quantity'] > 0): ?>
                <p class="stock-info"><i class="fas fa-check-circle"></i> มีสินค้าในสต็อก (<?php echo htmlspecialchars($product['stock_quantity']); ?> ชิ้น)</p>

                <form action="add_to_cart.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <div class="add-cart">
                        <input type="number" id="quantity-input" name="quantity" min="1" value="1" max="<?php echo $product['stock_quantity']; ?>" class="quantity-input" required>
                        <button type="submit" class="btn-add-cart">
                            <i class="fas fa-shopping-cart"></i> เพิ่มลงตะกร้า
                        </button>
                    </div>
                </form>

                <form action="add_to_cart.php" method="POST" class="buy-now-form">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <input type="hidden" id="buy-now-quantity" name="quantity" value="1">
                    <input type="hidden" name="buy_now" value="1">
                    <button type="submit" class="btn-buy">
                        ซื้อทันที
                    </button>
                </form>

            <?php else: ?>
                <p class="stock-info out-of-stock"><i class="fas fa-times-circle"></i> สินค้าหมด</p>
                <button type="button" class="btn-add-cart" disabled>เพิ่มลงตะกร้า</button>
                <button type="button" class="btn-buy" disabled>ซื้อทันที</button>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
    // --- Modal Login Script ---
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

    // --- Cart Modal Script ---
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

    // --- Global Click Listeners ---
    window.onclick = function(event) {
        if (event.target == loginModal) {
            loginModal.style.display = "none";
        }
        if (event.target != cartModal && !cartModal.contains(event.target) && event.target != cartIcon) {
            cartModal.style.display = "none";
        }
    }

    // (*** ใหม่ ***) JS สำหรับรับ URL parameter 'show_login'
    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('show_login') === '1') {
            loginModal.style.display = "block";
            // (Optional) ลบ parameter ออกจาก URL เพื่อไม่ให้ค้างไว้
            window.history.replaceState({}, document.title, window.location.pathname + "?product_id=<?= $product_id ?>");
        }
    });

    // --- Product Detail Page Scripts (คงไว้) ---
    function changeImage(el) {
        document.getElementById('mainImage').src = el.src;
        document.querySelectorAll('.thumbnail-row img').forEach(img => img.classList.remove('active-thumb'));
        el.classList.add('active-thumb');
    }

    document.querySelectorAll('.tab-buttons li').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.tab-buttons li').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const tab = this.getAttribute('data-tab');
            document.querySelectorAll('.tab-content').forEach(tc => {
                tc.classList.remove('active');
                if (tc.id === tab) tc.classList.add('active');
            });
        })
    });

    const qtyInput = document.getElementById('quantity-input');
    if (qtyInput) {
        qtyInput.addEventListener('input', function() {
            document.getElementById('buy-now-quantity').value = this.value;
        });
    }
</script>
<script src="js/cart-scripts.js" defer></script>
</body>

</html>