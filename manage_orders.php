<?php
session_start();
include "connect.php";

// BẢO VỆ TRANG: Yêu cầu đăng nhập VÀ phải là admin
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('Content-Type: text/html; charset=utf-8');
    die("Bạn không có quyền truy cập trang này.");
}

// XỬ LÝ CẬP NHẬT TRẠNG THÁI ĐƠN HÀNG
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();

    header("Location: manage_orders.php");
    exit();
}

// LẤY DỮ LIỆU ĐƠN HÀNG ĐỂ HIỂN THỊ
// Dùng JOIN để lấy tên khách hàng từ bảng `users`
$result = $conn->query("
    SELECT orders.*, users.FullName 
    FROM orders 
    JOIN users ON orders.user_id = users.UserID
    ORDER BY orders.order_date DESC
");

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Đơn hàng</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div class="logo">Lew Food - Admin</div>
        <nav class="header-nav">
            <a href="admin_dashboard.php">Bảng điều khiển</a>
            <a href="logout.php">Đăng xuất</a>
        </nav>
    </header>

    <main class="admin-main">
        <h1>Quản lý Đơn hàng</h1>

        <table class="user-table">
            <thead>
                <tr>
                    <th>ID Đơn hàng</th>
                    <th>Tên Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Ngày đặt</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($order = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['FullName']) ?></td>
                    <td><?= number_format($order['total_price']) ?>đ</td>
                    <td><?= date("d/m/Y H:i", strtotime($order['order_date'])) ?></td>
                    <td>
                        <form action="manage_orders.php" method="POST" class="status-form">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                            <select name="status">
    <option value="Đang xử lý" <?= $order['status'] == 'Đang xử lý' ? 'selected' : '' ?>>Đang xử lý</option>
    <option value="Sẵn sàng giao" <?= $order['status'] == 'Sẵn sàng giao' ? 'selected' : '' ?>>Sẵn sàng giao</option>
    <option value="Đang giao" <?= $order['status'] == 'Đang giao' ? 'selected' : '' ?>>Đang giao</option>
    <option value="Hoàn thành" <?= $order['status'] == 'Hoàn thành' ? 'selected' : '' ?>>Hoàn thành</option>
    <option value="Đã hủy" <?= $order['status'] == 'Đã hủy' ? 'selected' : '' ?>>Đã hủy</option>
</select>
                            <button type="submit" name="update_status" class="btn-update">Lưu</button>
                        </form>
                    </td>
                    <td>
                        <a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-secondary">Xem chi tiết</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</div>
</body>
</html>