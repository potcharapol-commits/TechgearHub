<?php
session_start();
include "db.php";
header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => 'เกิดข้อผิดพลาด',
    'cart' => null,
    'reload' => false,
    'updated_item' => null // (ใหม่) ส่งข้อมูล item ที่อัปเดตกลับไป
];

if (!isset($_SESSION['user']['id'])) {
    $response['message'] = 'กรุณาเข้าสู่ระบบ';
    echo json_encode($response);
    exit;
}
$user_id = $_SESSION['user']['id'];
$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? null;
$item_id = $data['item_id'] ?? 0;

$conn->begin_transaction();
try {
    $cart_stmt = $conn->prepare("SELECT id FROM carts WHERE user_id = ? AND status = 'active'");
    $cart_stmt->bind_param("i", $user_id);
    $cart_stmt->execute();
    $cart_id = $cart_stmt->get_result()->fetch_assoc()['id'] ?? null;
    $cart_stmt->close();

    if (!$cart_id && $action !== 'remove') {
        $create_cart_stmt = $conn->prepare("INSERT INTO carts (user_id, status) VALUES (?, 'active')");
        $create_cart_stmt->bind_param("i", $user_id);
        $create_cart_stmt->execute();
        $cart_id = $conn->insert_id;
        $create_cart_stmt->close();
    }
    if (!$cart_id && $action === 'remove') {
        $response['success'] = true;
        $response['message'] = 'ไม่มีสินค้าในตะกร้า';
        $response['cart'] = ['items' => [], 'total_price' => 0, 'total_items' => 0];
        echo json_encode($response);
        exit;
    }

    if ($action == 'remove') {
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND cart_id = ?");
        $stmt->bind_param("ii", $item_id, $cart_id);
        $stmt->execute();
        $stmt->close();
        $response['message'] = 'ลบสินค้าแล้ว';
    } elseif ($action == 'update') {
        $quantity = intval($data['quantity']);
        if ($quantity <= 0) {
            $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND cart_id = ?");
            $stmt->bind_param("ii", $item_id, $cart_id);
            $stmt->execute();
            $stmt->close();
            $response['message'] = 'ลบสินค้าแล้ว';
            $response['updated_item'] = ['cart_item_id' => $item_id, 'quantity' => 0, 'subtotal' => 0]; // (ใหม่)
        } else {
            $stock_sql = "SELECT p.stock_quantity, p.product_name, ci.price 
                          FROM products p JOIN cart_items ci ON p.product_id = ci.product_id 
                          WHERE ci.id = ? AND ci.cart_id = ?";
            $stock_stmt = $conn->prepare($stock_sql);
            $stock_stmt->bind_param("ii", $item_id, $cart_id);
            $stock_stmt->execute();
            $product_info = $stock_stmt->get_result()->fetch_assoc();
            $stock_stmt->close();

            if (!$product_info) throw new Exception("ไม่พบสินค้า");
            $available_stock = $product_info['stock_quantity'];

            if ($quantity > $available_stock) {
                $response['reload'] = true;
                throw new Exception("สินค้า '" . $product_info['product_name'] . "' มีไม่พอ (เหลือ $available_stock ชิ้น)");
            }

            $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ? AND cart_id = ?");
            $stmt->bind_param("iii", $quantity, $item_id, $cart_id);
            $stmt->execute();
            $stmt->close();
            $response['message'] = 'อัปเดตจำนวนแล้ว';

            // (ใหม่) ส่งข้อมูล item ที่อัปเดตกลับไป
            $response['updated_item'] = [
                'cart_item_id' => $item_id,
                'quantity' => $quantity,
                'subtotal' => $quantity * $product_info['price']
            ];
        }
    } elseif ($action == 'add_build') {
        $product_ids = $data['product_ids'] ?? [];
        if (empty($product_ids)) throw new Exception("ไม่มีรายการสินค้าที่จะเพิ่ม");
        $check_item_stmt = $conn->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?");
        $update_item_stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
        $insert_item_stmt = $conn->prepare("INSERT INTO cart_items (cart_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $product_info_stmt = $conn->prepare("SELECT price, stock_quantity, product_name FROM products WHERE product_id = ?");
        foreach ($product_ids as $pid) {
            $product_id = intval($pid);
            if ($product_id <= 0) continue;
            $product_info_stmt->bind_param("i", $product_id);
            $product_info_stmt->execute();
            $prod_result = $product_info_stmt->get_result();
            if ($prod_result->num_rows == 0) throw new Exception("ไม่พบข้อมูลสินค้า ID: $product_id");
            $product = $prod_result->fetch_assoc();
            $product_price = $product['price'];
            $product_stock = $product['stock_quantity'];
            $product_name = $product['product_name'];
            $check_item_stmt->bind_param("ii", $cart_id, $product_id);
            $check_item_stmt->execute();
            $item_result = $check_item_stmt->get_result();
            $quantity_to_add = 1;
            if ($item_result->num_rows > 0) {
                $item = $item_result->fetch_assoc();
                $new_quantity = $item['quantity'] + $quantity_to_add;
                if ($new_quantity > $product_stock) throw new Exception("สินค้า '$product_name' มีไม่พอ (ต้องการ $new_quantity แต่มี $product_stock)");
                $update_item_stmt->bind_param("ii", $new_quantity, $item['id']);
                $update_item_stmt->execute();
            } else {
                if ($quantity_to_add > $product_stock) throw new Exception("สินค้า '$product_name' มีไม่พอ (ต้องการ $quantity_to_add แต่มี $product_stock)");
                $insert_item_stmt->bind_param("iiid", $cart_id, $product_id, $quantity_to_add, $product_price);
                $insert_item_stmt->execute();
            }
        }
        $check_item_stmt->close();
        $update_item_stmt->close();
        $insert_item_stmt->close();
        $product_info_stmt->close();
        $response['message'] = 'เพิ่มสเปคลงตะกร้าแล้ว';
    } else {
        throw new Exception("Invalid action.");
    }

    // --- ดึงข้อมูลตะกร้าล่าสุดทั้งหมดส่งกลับไป ---
    $cart_data = ['items' => [], 'total_price' => 0, 'total_items' => 0];
    $sql = "SELECT ci.id as cart_item_id, p.product_id, p.product_name, ci.quantity, ci.price,
                   (ci.quantity * ci.price) AS subtotal,
                   (SELECT image_url FROM product_images pi WHERE pi.product_id = p.product_id LIMIT 1) AS image_url
            FROM cart_items ci
            JOIN products p ON ci.product_id = p.product_id
            WHERE ci.cart_id = ? ORDER BY ci.created_at DESC";

    $stmt = $conn->prepare($sql);
    if (!$stmt) throw new Exception("Failed to prepare cart fetch query: " . $conn->error);
    $stmt->bind_param("i", $cart_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $cart_data['items'][] = $row;
        $cart_data['total_price'] += $row['subtotal'];
        $cart_data['total_items'] += $row['quantity'];
    }
    $stmt->close();

    $response['success'] = true;
    $response['cart'] = $cart_data;
    $conn->commit();
} catch (Exception $e) {
    $conn->rollback();
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
