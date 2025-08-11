<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header("Location: login.html"); exit(); }
$message = $_GET['type'] ?? 'cash';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt hàng thành công</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="success-container">
    <div class="success-checkmark">
        <div class="check-icon">
            <span class="icon-line line-tip"></span>
            <span class="icon-line line-long"></span>
            <div class="icon-circle"></div>
            <div class="icon-fix"></div>
        </div>
    </div>
    <?php if ($message === 'bank'): ?>
        <h1>Bạn Đã Thanh Toán Thành Công!</h1>
        <p>Cảm ơn bạn đã đặt hàng tại Lew Food.</p>
    <?php else: ?>
        <h1>Cảm ơn Bạn Đã Đặt Hàng!</h1>
        <p>Đơn hàng của bạn đang được chuẩn bị. Tài xế sẽ liên hệ với bạn sớm.</p>
    <?php endif; ?>
    <a href="my_orders.php" class="btn btn-primary">Xem đơn hàng</a>
    <a href="shop.php" class="btn btn-secondary">Tiếp tục mua sắm</a>
</div>
</body>
</html>