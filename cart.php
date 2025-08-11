<?php
session_start();
include "connect.php";

if (!isset($_SESSION['loggedin']) || !isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}
$user_id = $_SESSION['user_id'];

$query = "SELECT p.id as product_id, p.name, p.price, p.image_url, c.quantity
          FROM cart_items c
          JOIN products p ON c.product_id = p.id
          WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$cart_items = [];
while ($row = $result->fetch_assoc()) {
    $cart_items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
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
        <h1>Giỏ hàng của bạn</h1>
        <?php if (empty($cart_items)): ?>
            <p>Giỏ hàng của bạn đang trống.</p>
        <?php else: ?>
            <form action="cart_handler.php?action=update" method="POST" id="cartForm">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th colspan="2">Sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Tạm tính</th>
                            <th>Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                        <tr class="cart-item-row">
                            <td><img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="cart-product-thumbnail"></td>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td class="price" data-price="<?= $item['price'] ?>"><?= number_format($item['price']) ?>đ</td>
                            <td>
                                <input type="number" name="quantities[<?= $item['product_id'] ?>]" value="<?= $item['quantity'] ?>" min="0" class="quantity-input" oninput="updateTotals()">
                            </td>
                            <td class="subtotal"></td>
                            <td>
                                <a href="cart_handler.php?action=delete&product_id=<?= $item['product_id'] ?>" class="btn-delete" onclick="return confirm('Bạn chắc chắn muốn xóa?');">Xóa</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="cart-actions">
                    <button type="submit" class="btn btn-secondary">Cập nhật giỏ hàng</button>
                </div>
            </form>
            
            <form action="checkout.php" method="POST" id="checkoutForm">
                <div class="cart-total">
                    <h3>Tổng cộng: <strong id="total_price">0đ</strong></h3>
                    <div id="selected_products_container"></div> 
                    <button type="submit" class="btn btn-primary">Tiến hành thanh toán</button>
                </div>
            </form>

        <?php endif; ?>
    </main>
</div>

<script>
    function updateTotals() {
        let grandTotal = 0;
        const selectedProductsContainer = document.getElementById('selected_products_container');
        selectedProductsContainer.innerHTML = '';

        document.querySelectorAll('.cart-item-row').forEach(function(row) {
            const price = parseFloat(row.querySelector('.price').dataset.price);
            const quantityInput = row.querySelector('.quantity-input');
            const quantity = parseInt(quantityInput.value);
            const subtotal = price * quantity;

            row.querySelector('.subtotal').textContent = subtotal.toLocaleString('vi-VN') + 'đ';
            grandTotal += subtotal;

            if (quantity > 0) {
                const productId = quantityInput.name.match(/\[(\d+)\]/)[1];
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'selected_products[]';
                hiddenInput.value = productId;
                selectedProductsContainer.appendChild(hiddenInput);
            }
        });

        document.getElementById('total_price').textContent = grandTotal.toLocaleString('vi-VN') + 'đ';
    }

    document.addEventListener('DOMContentLoaded', updateTotals);
</script>

</body>
</html>