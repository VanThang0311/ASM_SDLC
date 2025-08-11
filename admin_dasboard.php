<?php
session_start();
// Bảo vệ trang: Yêu cầu đăng nhập VÀ phải là admin
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    echo "Bạn không có quyền truy cập trang này.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div class="logo">Lew Food - Admin</div>
        <div class="header-icons">
            <a href="shop.php">Xem Cửa hàng</a>
            <a href="logout.php">Đăng xuất</a>
        </div>
    </header>
    <main class="admin-main">
        <h1>Bảng điều khiển</h1>
        <div class="dashboard-grid">
            <div class="dashboard-panel">
                <h3>Quản lý Người dùng</h3>
                <p>Thêm, sửa, xóa tài khoản khách hàng và tài xế.</p>
                <a href="manage_users.php" class="btn btn-primary">Đi đến</a>
            </div>
            <div class="dashboard-panel">
                <h3>Quản lý Món ăn</h3>
                <p>Thêm, sửa, xóa các sản phẩm và danh mục.</p>
                <a href="#" class="btn btn-primary">Đi đến (sắp có)</a>
            </div>
            <div class="dashboard-panel">
                <h3>Quản lý Đơn hàng</h3>
                <p>Xem và cập nhật trạng thái các đơn hàng.</p>
                <a href="manage_orders.php" class="btn btn-primary">Đi đến</a>
            </div>
             <div class="dashboard-panel">
                <h3>Thống kê</h3>
                <p>Xem báo cáo doanh thu và hoạt động.</p>
                <a href="#" class="btn btn-primary">Đi đến (sắp có)</a>
            </div>
        </div>
    </main>
</div>
</body>
</html>