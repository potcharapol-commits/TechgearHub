<?php
session_start();
include "db.php";

// 1. ตรวจสอบว่าผู้ใช้ล็อกอินหรือยัง
if (!isset($_SESSION['user']['id'])) {
    // (*** แก้ไขส่วนนี้ ***)
    // ถ้ายังไม่ล็อกอิน ให้เด้งกลับไปหน้าเดิม พร้อมสัญญาณให้เปิด Modal

    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $redirect_url = "Home.php?show_login=1"; // หน้าเริ่มต้น

    if ($product_id > 0) {
        // ถ้ามี ID สินค้า ให้เด้งกลับไปหน้าสินค้านั้น
        $redirect_url = "product_details.php?product_id=$product_id&show_login=1";
    }

    header("Location: " . $redirect_url);
    exit;
    // (*** จบส่วนแก้ไข ***)
}

// 2. รับข้อมูลจากฟอร์ม
$user_id = $_SESSION['user']['id'];
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

if ($product_id <= 0 || $quantity <= 0) {
    header("Location: product_details.php?product_id=$product_id&error=InvalidData");
    exit;
}

// 3. ค้นหาราคาและสต็อกของสินค้า
$stmt = $conn->prepare("SELECT price, stock_quantity FROM products WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$prod_result = $stmt->get_result();

if ($prod_result->num_rows == 0) {
    header("Location: Home.php?error=ProductNotFound");
    exit;
}
$product = $prod_result->fetch_assoc();
$product_price = $product['price'];

// 4. ค้นหา "ตะกร้าที่ยังใช้งานอยู่ (active)" ของผู้ใช้
$cart_id = null;
$stmt = $conn->prepare("SELECT id FROM carts WHERE user_id = ? AND status = 'active'");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_result = $stmt->get_result();

if ($cart_result->num_rows > 0) {
    $cart = $cart_result->fetch_assoc();
    $cart_id = $cart['id'];
} else {
    $stmt = $conn->prepare("INSERT INTO carts (user_id, status) VALUES (?, 'active')");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $cart_id = $conn->insert_id;
}
$stmt->close();

if (!$cart_id) {
    header("Location: product_details.php?product_id=$product_id&error=CartError");
    exit;
}

// 5. ตรวจสอบว่าสินค้านี้มีอยู่ในตะกร้าแล้วหรือยัง
$stmt = $conn->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?");
$stmt->bind_param("ii", $cart_id, $product_id);
$stmt->execute();
$item_result = $stmt->get_result();

if ($item_result->num_rows > 0) {
    // มีสินค้าอยู่แล้ว -> อัปเดตจำนวน (บวกเพิ่ม)
    $item = $item_result->fetch_assoc();
    $new_quantity = $item['quantity'] + $quantity;

    if ($new_quantity > $product['stock_quantity']) {
        header("Location: product_details.php?product_id=$product_id&error=OutOfStock");
        exit;
    }

    $update_stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
    $update_stmt->bind_param("ii", $new_quantity, $item['id']);
    $update_stmt->execute();
    $update_stmt->close();
} else {
    // สินค้าใหม่ -> เพิ่มลงตะกร้า
    if ($quantity > $product['stock_quantity']) {
        header("Location: product_details.php?product_id=$product_id&error=OutOfStock");
        exit;
    }

    $insert_stmt = $conn->prepare("INSERT INTO cart_items (cart_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $insert_stmt->bind_param("iiid", $cart_id, $product_id, $quantity, $product_price);
    $insert_stmt->execute();
    $insert_stmt->close();
}
$stmt->close();

// 6. ส่งผู้ใช้ไปยังหน้าที่เหมาะสม
if (isset($_POST['buy_now']) && $_POST['buy_now'] == '1') {
    // ถ้ากด "ซื้อทันที" -> ไปหน้า checkout (ต้องแก้ checkout.php ให้รับ GET)
    // (แก้ไข) ส่ง cart_item_id ที่เพิ่งเพิ่ม/อัปเดตไป
    $last_item_id = $conn->query("SELECT id FROM cart_items WHERE cart_id = $cart_id AND product_id = $product_id")->fetch_assoc()['id'];
    header("Location: checkout.php?buy_now_item_id=$last_item_id");
} else {
    // ถ้ากด "เพิ่มลงตะกร้า" -> ไปหน้าตะกร้า
    header("Location: cart.php");
}
exit;
