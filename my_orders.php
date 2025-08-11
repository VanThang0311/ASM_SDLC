<?php
session_start();
include "connect.php";

// Bảo vệ trang, yêu cầu đăng nhập
if (!isset($_SESSION['loggedin']) || !isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_id = $_SESSION['user_id'];

// Lấy tất cả đơn hàng của người dùng, sắp xếp mới nhất lên đầu
$query = "SELECT id, total_price, status, order_date FROM orders WHERE user_id = ? ORDER BY order_date DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đơn hàng của tôi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div class="logo">Lew Food</div>
        <div class="header-icons">
            <a href="shop.php">Tiếp tục mua sắm</a>
            <a href="logout.php">Đăng xuất</a>
        </div>
    </header>

    <main class="admin-main">
        <h1>Đơn hàng của tôi</h1>
        <div class="order-list">
            <?php if ($result->num_rows > 0): ?>
                <?php while($order = $result->fetch_assoc()): ?>
                    <div class="order-item">
                        <div class="order-details">
                            <h4>Đơn hàng #<?= $order['id'] ?></h4>
                            <p>Trạng thái: <strong><?= htmlspecialchars($order['status']) ?></strong></p>
                            <p>Ngày đặt: <?= date("d/m/Y H:i", strtotime($order['order_date'])) ?></p>
                        </div>
                        <div class="order-total">
                            <span>Tổng cộng</span>
                            <strong><?= number_format($order['total_price']) ?>đ</strong>
                        </div>
                        <div class="order-actions">
                            <button class="btn btn-secondary">Xem chi tiết</button>
                            <?php if ($order['status'] == 'Đang xử lý'): ?>
                                <a href="cancel_order.php?id=<?= $order['id'] ?>" class="btn-delete">Hủy đơn</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Bạn chưa có đơn hàng nào.</p>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>