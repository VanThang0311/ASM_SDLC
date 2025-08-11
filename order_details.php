<?php
session_start();
include "connect.php";

// BẢO VỆ TRANG
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    die("Bạn không có quyền truy cập.");
}

if (!isset($_GET['id'])) {
    header("Location: manage_orders.php");
    exit();
}
$order_id = $_GET['id'];

// Lấy thông tin chung của đơn hàng (JOIN với users)
$stmt_order = $conn->prepare("
    SELECT orders.*, users.FullName, users.PhoneNumber, users.Address 
    FROM orders 
    JOIN users ON orders.user_id = users.UserID 
    WHERE orders.id = ?
");
$stmt_order->bind_param("i", $order_id);
$stmt_order->execute();
$order_result = $stmt_order->get_result();
$order = $order_result->fetch_assoc();

// Lấy danh sách các món ăn trong đơn hàng (JOIN với products)
$stmt_details = $conn->prepare("
    SELECT order_details.*, products.name as product_name, products.image_url 
    FROM order_details 
    JOIN products ON order_details.product_id = products.id 
    WHERE order_details.order_id = ?
");
$stmt_details->bind_param("i", $order_id);
$stmt_details->execute();
$details_result = $stmt_details->get_result();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết Đơn hàng #<?= $order_id ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div class="logo">Lew Food - Admin</div>
        <nav class="header-nav">
            <a href="manage_orders.php">Quay lại danh sách</a>
            <a href="logout.php">Đăng xuất</a>
        </nav>
    </header>

    <main class="admin-main">
        <h1>Chi tiết Đơn hàng #<?= $order['id'] ?></h1>
        <div class="order-details-container">
            <div class="customer-info">
                <h3>Thông tin khách hàng</h3>
                <p><strong>Tên:</strong> <?= htmlspecialchars($order['FullName']) ?></p>
                <p><strong>SĐT:</strong> <?= htmlspecialchars($order['PhoneNumber']) ?></p>
                <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($order['Address']) ?></p>
            </div>
            <div class="order-summary">
                <h3>Thông tin đơn hàng</h3>
                <p><strong>Ngày đặt:</strong> <?= date("d/m/Y H:i", strtotime($order['order_date'])) ?></p>
                <p><strong>Trạng thái:</strong> <?= htmlspecialchars($order['status']) ?></p>
                <p><strong>Tổng tiền:</strong> <strong class="price"><?= number_format($order['total_price']) ?>đ</strong></p>
            </div>
        </div>

        <h3>Các món đã đặt</h3>
        <table class="user-table">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên món</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = $details_result->fetch_assoc()): ?>
                <tr>
                    <td><img src="<?= htmlspecialchars($item['image_url']) ?>" class="product-thumbnail"></td>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['price']) ?>đ</td>
                    <td><?= number_format($item['price'] * $item['quantity']) ?>đ</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>