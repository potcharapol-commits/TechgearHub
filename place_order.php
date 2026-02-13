<?php
session_start();
include "db.php";

if (!isset($_SESSION['user']['id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$conn->begin_transaction();
try {
    // 1. รับข้อมูลพื้นฐาน
    $user_id = $_SESSION['user']['id'];
    $cart_id = intval($_POST['cart_id']);
    $payment_method = $_POST['payment_method'];

    // 2. ✅ (สำคัญ) รับ ID ของ "รายการสินค้าที่เลือก" จากตะกร้า
    // (เราคาดหวังว่า Frontend จะส่ง input name="selected_item_ids[]" มา)
    $selected_item_ids = $_POST['selected_item_ids'] ?? [];
    if (empty($selected_item_ids)) {
        // ถ้าไม่มีการเลือกสินค้าเลย ให้โยน Error
        throw new Exception("No items selected for order.");
    }

    // 3. รับข้อมูลที่อยู่ (จากฟอร์ม)
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $province = $_POST['province'];
    $postal_code = $_POST['postal_code'];

    // 4. ✅ (แก้ไข) ดึงข้อมูล "เฉพาะสินค้าที่เลือก" เท่านั้น
    $cart_items = [];
    $total_price = 0;

    // สร้าง placeholders (?,?,?) สำหรับ SQL IN clause
    $placeholders = implode(',', array_fill(0, count($selected_item_ids), '?'));
    // สร้าง Type string ("ii" + "iii...")
    $param_types = "ii" . str_repeat('i', count($selected_item_ids));
    // รวม Array ของ Parameters (cart_id, user_id, และ ID ที่เลือกทั้งหมด)
    $params = array_merge([$cart_id, $user_id], $selected_item_ids);

    $sql = "SELECT 
                ci.id as cart_item_id, 
                ci.product_id, 
                ci.quantity, 
                ci.price, 
                p.stock_quantity, 
                p.product_name,
                (ci.quantity * ci.price) AS subtotal 
            FROM cart_items ci
            JOIN carts c ON ci.cart_id = c.id
            JOIN products p ON ci.product_id = p.product_id
            WHERE ci.cart_id = ? AND c.user_id = ? AND c.status = 'active'
            AND ci.id IN ($placeholders)"; // <-- ✅ กรองเฉพาะ ID ที่เลือก

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($param_types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        // ถ้าหา ID ที่เลือกไม่เจอในตะกร้า (อาจเกิดข้อผิดพลาด)
        throw new Exception("Selected items not found in cart.");
    }

    // `$cart_items` จะมี "เฉพาะ" รายการที่ถูกเลือกเท่านั้น
    while ($row = $result->fetch_assoc()) {
        if ($row['quantity'] > $row['stock_quantity']) {
            throw new Exception("Product '" . $row['product_name'] . "' is out of stock.");
        }
        $cart_items[] = $row;
        $total_price += $row['subtotal'];
    }
    $stmt->close();

    // 5. (Optional) อัปเดตข้อมูลที่อยู่ของ user
    $update_user_sql = "UPDATE users SET firstname = ?, lastname = ?, phone = ?, address = ?, city = ?, province = ?, postal_code = ? WHERE id = ?";
    $user_stmt = $conn->prepare($update_user_sql);
    $user_stmt->bind_param("sssssssi", $firstname, $lastname, $phone, $address, $city, $province, $postal_code, $user_id);
    $user_stmt->execute();
    $user_stmt->close();

    // 6. สร้างรายการสั่งซื้อ (Order)
    $order_sql = "INSERT INTO orders (user_id, cart_id, total_price, payment_method, status, shipping_firstname, shipping_lastname, shipping_phone, shipping_address, shipping_city, shipping_province, shipping_postal_code)
                  VALUES (?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?)";
    $order_stmt = $conn->prepare($order_sql);
    $order_stmt->bind_param("iidssssssss", $user_id, $cart_id, $total_price, $payment_method, $firstname, $lastname, $phone, $address, $city, $province, $postal_code);
    $order_stmt->execute();
    $order_id = $conn->insert_id;
    $order_stmt->close();

    // 7. ✅ (ถูกต้อง) ย้ายสินค้า, ตัดสต็อก, และ "ลบเฉพาะที่เลือก"
    $item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
    $item_stmt = $conn->prepare($item_sql);

    $stock_sql = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?";
    $stock_stmt = $conn->prepare($stock_sql);

    // ✅ ใช้ "cart_item_id" (ci.id) ในการลบ (แม่นยำที่สุด)
    $delete_sql = "DELETE FROM cart_items WHERE id = ?";
    $delete_stmt = $conn->prepare($delete_sql);

    // ลูปนี้จะวนซ้ำ "เฉพาะ" รายการที่เลือก (เพราะ $cart_items ถูกกรองมาแล้ว)
    foreach ($cart_items as $item) {
        // 7.1 เพิ่มใน order_items
        $item_stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $item_stmt->execute();

        // 7.2 ตัดสต็อก
        $stock_stmt->bind_param("ii", $item['quantity'], $item['product_id']);
        $stock_stmt->execute();

        // 7.3 ✅ ลบออกจาก cart_items โดยใช้ "cart_item_id"
        $delete_stmt->bind_param("i", $item['cart_item_id']);
        $delete_stmt->execute();
    }
    $item_stmt->close();
    $stock_stmt->close();
    $delete_stmt->close();

    // 8. ✅ (สำคัญ) "ห้าม" เปลี่ยนสถานะตะกร้า (carts) เป็น 'ordered'
    // เราจะปล่อยให้ตะกร้า (cart_id) นั้น active ต่อไป เพื่อให้สินค้าที่เหลือยังอยู่

    /*
    $cart_stmt = $conn->prepare("UPDATE carts SET status = 'ordered' WHERE id = ?");
    $cart_stmt->bind_param("i", $cart_id);
    $cart_stmt->execute();
    $cart_stmt->close();
    */

    // 9. ยืนยัน Transaction และไปหน้าสั่งซื้อสำเร็จ
    $conn->commit();
    $_SESSION['last_order_id'] = $order_id;
    header("Location: order_success.php");
    exit;
} catch (Exception $e) {
    // หากเกิดข้อผิดพลาด ให้ Rollback
    $conn->rollback();
    // (ในระบบจริง ควร log error: error_log($e->getMessage());)
    // ส่ง Error กลับไปหน้าตะกร้า (หรือ Checkout)
    header("Location: cart.php?error=" . urlencode($e->getMessage()));
    exit;
}
