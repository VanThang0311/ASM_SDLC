<?php
session_start();
include "connect.php";

if (!isset($_SESSION['loggedin']) || !isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_id = $_SESSION['user_id'];

// Lấy action từ cả GET và POST để linh hoạt hơn
$action = $_REQUEST['action'] ?? null;

switch ($action) {
    // --- XỬ LÝ THÊM SẢN PHẨM ---
    case 'add':
        if (isset($_POST['product_id'])) {
            $product_id = $_POST['product_id'];
            $stmt = $conn->prepare("SELECT id, quantity FROM cart_items WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("ii", $user_id, $product_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $cart_item = $result->fetch_assoc();
                $new_quantity = $cart_item['quantity'] + 1;
                $update_stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
                $update_stmt->bind_param("ii", $new_quantity, $cart_item['id']);
                $update_stmt->execute();
            } else {
                $insert_stmt = $conn->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, 1)");
                $insert_stmt->bind_param("ii", $user_id, $product_id);
                $insert_stmt->execute();
            }
        }
        header("Location: shop.php");
        break;

    // --- XỬ LÝ XÓA SẢN PHẨM ---
    case 'delete':
        if (isset($_GET['product_id'])) {
            $product_id_to_delete = $_GET['product_id'];
            $stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
            $stmt->bind_param("ii", $user_id, $product_id_to_delete);
            $stmt->execute();
        }
        header("Location: cart.php");
        break;

    // --- CẬP NHẬT SỐ LƯỢNG ---
    case 'update':
        if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
            $quantities = $_POST['quantities'];
            $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
            
            foreach ($quantities as $product_id => $quantity) {
                $quantity = (int)$quantity;
                if ($quantity > 0) {
                    $stmt->bind_param("iii", $quantity, $user_id, $product_id);
                    $stmt->execute();
                } else {
                    $delete_stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
                    $delete_stmt->bind_param("ii", $user_id, $product_id);
                    $delete_stmt->execute();
                }
            }
        }
        header("Location: cart.php");
        break;

    default:
        // Nếu không có hành động nào, quay về shop
        header("Location: shop.php");
        break;
}

exit();
?>