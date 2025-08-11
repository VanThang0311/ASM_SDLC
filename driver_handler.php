<?php
session_start();
include "connect.php";

// Bảo vệ: Yêu cầu đăng nhập và phải là tài xế
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'driver') {
    die("Truy cập bị từ chối.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accept_order'])) {
    $order_id = $_POST['order_id'];
    $driver_id = $_SESSION['user_id'];

    // Cập nhật đơn hàng: gán tài xế và đổi trạng thái thành "Đang giao"
    // Thêm điều kiện `driver_id IS NULL` để đảm bảo chỉ một tài xế nhận được đơn
    $stmt = $conn->prepare("
        UPDATE orders 
        SET status = 'Đang giao', driver_id = ? 
        WHERE id = ? AND status = 'Sẵn sàng giao' AND driver_id IS NULL
    ");
    $stmt->bind_param("ii", $driver_id, $order_id);
    $stmt->execute();

    header("Location: driver_dashboard.php");
    exit();
}
?>