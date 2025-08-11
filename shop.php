<?php
session_start();
include "connect.php";

// Bảo vệ trang
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.html");
    exit();
}

// Nếu là admin hoặc tài xế, chuyển hướng họ đến trang dashboard phù hợp
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
    exit();
} elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'driver') {
    header("Location: driver_dashboard.php");
    exit();
}



// --- Code cho Customer ---

// Lấy danh sách các danh mục
$categories_result = mysqli_query($conn, "SELECT * FROM categories");

// Lọc sản phẩm theo danh mục được chọn
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'all';
$products_result = null;

if ($selected_category == 'all') {
    $products_result = mysqli_query($conn, "SELECT * FROM products");
} else {
    $stmt = $conn->prepare("SELECT * FROM products WHERE category = ?");
    $stmt->bind_param("s", $selected_category);
    $stmt->execute();
    $products_result = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lew Food</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <div class="logo">Lew Food</div>
        <div class="header-icons">
            <a href="my_orders.php" title="Đơn hàng của tôi">Đơn hàng</a>
            <a href="cart.php" title="Giỏ hàng">🛒 Giỏ hàng</a>
            <a href="logout.php" title="Đăng xuất">Đăng xuất</a>
        </div>
    </header>

    <nav class="category-tabs with-images">
        <a href="shop.php" class="<?= ($selected_category == 'all') ? 'active' : '' ?>">
            <img src="images/categories/all.png" alt="Tất cả">
            <span>Tất cả</span>
        </a>
        <?php
        if ($categories_result) {
            while ($cat = mysqli_fetch_assoc($categories_result)) {
                $is_active = ($selected_category == $cat['name']) ? 'active' : '';
                echo '<a href="shop.php?category=' . urlencode($cat['name']) . '" class="' . $is_active . '">';
                echo '  <img src="' . htmlspecialchars($cat['image_url']) . '" alt="' . htmlspecialchars($cat['name']) . '">';
                echo '  <span>' . htmlspecialchars($cat['name']) . '</span>';
                echo '</a>';
            }
        }
        ?>
    </nav>

    <main>
        <div class="product-grid">
            <?php
            if ($products_result && mysqli_num_rows($products_result) > 0) {
while ($product = mysqli_fetch_assoc($products_result)) {
    echo '<div class="product-card">';
    echo '    <img src="' . htmlspecialchars($product['image_url']) . '" alt="' . htmlspecialchars($product['name']) . '">';
    echo '    <h3>' . htmlspecialchars($product['name']) . '</h3>';
    echo '    <p class="price">' . number_format($product['price']) . 'đ</p>';
    
    // --- SỬA LỖI Ở ĐÂY ---
    // Form giờ sẽ gửi kèm action=add
    echo '    <form action="cart_handler.php?action=add" method="POST">';
    echo '        <input type="hidden" name="product_id" value="' . $product['id'] . '">';
    echo '        <button type="submit" class="btn btn-primary">THÊM VÀO GIỎ</button>';
    echo '    </form>';
    // --- KẾT THÚC SỬA LỖI ---

    echo '    <button class="btn btn-secondary">MUA NGAY</button>';
    echo '</div>';
}
            } else {
                echo '<p>Không tìm thấy sản phẩm nào trong danh mục này.</p>';
            }
            ?>
        </div>
    </main>
</div>
</body>
</html>