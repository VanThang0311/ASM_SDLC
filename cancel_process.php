<?php
session_start();
include "connect.php";
if (!isset($_SESSION['loggedin']) || !isset($_SESSION['user_id'])) { header("Location: login.html"); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    $user_id = $_SESSION['user_id'];
    $reason = $_POST['reason'];

    if ($reason === 'other') {
        $reason = $_POST['other_reason'];
    }

    // Cập nhật trạng thái và lý do hủy
    $stmt = $conn->prepare("UPDATE orders SET status = 'Đã hủy', cancellation_reason = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $reason, $order_id, $user_id);
    $stmt->execute();

    header("Location: cancel_success.php");
    exit();
}
header("Location: my_orders.php");
exit();
?>