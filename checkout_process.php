<?php
session_start();
include "connect.php";

if (!isset($_SESSION['loggedin']) || !isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['selected_products'])) {
    $selected_products = $_POST['selected_products'];
    $total_price = 0;
    $order_items = [];

    // Tạo chuỗi placeholder (?, ?, ...) cho câu lệnh SQL
    $placeholders = implode(',', array_fill(0, count($selected_products), '?'));

    // Lấy thông tin sản phẩm được chọn từ giỏ hàng
    $query = "SELECT p.id, p.name, p.price, c.quantity FROM cart_items c JOIN products p ON c.product_id = p.id WHERE c.user_id = ? AND c.product_id IN ($placeholders)";
    $stmt = $conn->prepare($query);
    $types = "i" . str_repeat('i', count($selected_products));
    $stmt->bind_param($types, $user_id, ...$selected_products);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $total_price += $row['price'] * $row['quantity'];
        $order_items[] = $row;
    }

    if (!empty($order_items)) {
        // 1. Tạo đơn hàng mới trong bảng `orders`
        $insert_order_stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'Đang xử lý')");
        $insert_order_stmt->bind_param("id", $user_id, $total_price);
        $insert_order_stmt->execute();
        $order_id = $conn->insert_id; // Lấy ID của đơn hàng vừa tạo

        // 2. Thêm các sản phẩm vào bảng `order_details`
        $insert_detail_stmt = $conn->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($order_items as $item) {
            $insert_detail_stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
            $insert_detail_stmt->execute();
        }

        // 3. Xóa các sản phẩm đã thanh toán khỏi giỏ hàng
        $delete_cart_stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id IN ($placeholders)");
        $delete_cart_stmt->bind_param($types, $user_id, ...$selected_products);
        $delete_cart_stmt->execute();

        // Thông báo thành công và chuyển hướng
        echo "Thanh toán thành công! Đang chuyển về trang đơn hàng...";
        header("Location: order_success.php?type=cash");
        exit();
    }
}

// Nếu không có sản phẩm nào được chọn, quay lại giỏ hàng
echo "Lỗi: Không có sản phẩm nào được chọn. Đang quay lại giỏ hàng...";
header("Location: order_success.php?type=cash");
exit();
?>