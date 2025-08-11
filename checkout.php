<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header("Location: login.html"); exit(); }
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['selected_products'])) {
    header("Location: cart.php");
    exit();
}
$selected_products = $_POST['selected_products'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chọn phương thức thanh toán</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <main class="admin-main">
        <h1>Chọn phương thức thanh toán</h1>
        <div class="payment-options">
            <form action="checkout_process.php" method="POST" class="payment-form">
                <?php foreach ($selected_products as $product_id): ?>
                    <input type="hidden" name="selected_products[]" value="<?= htmlspecialchars($product_id) ?>">
                <?php endforeach; ?>
                <button type="submit" class="payment-method">
                    <span class="icon">💵</span>
                    <h3>Thanh toán tiền mặt</h3>
                    <p>Trả tiền khi nhận hàng (COD)</p>
                </button>
            </form>

            <form action="checkout_process.php" method="POST" class="payment-form" id="bankPaymentForm">
                 <?php foreach ($selected_products as $product_id): ?>
                    <input type="hidden" name="selected_products[]" value="<?= htmlspecialchars($product_id) ?>">
                <?php endforeach; ?>
                <button type="button" class="payment-method" onclick="handleBankPayment()">
                    <span class="icon">💳</span>
                    <h3>Chuyển khoản ngân hàng</h3>
                    <p>Quét mã QR để thanh toán</p>
                </button>
            </form>
        </div>

        <div id="qr-code-container" style="display:none; text-align:center; margin-top: 20px;">
            <h2>Quét mã để thanh toán</h2>
            <img src="images/qr-code.png" alt="QR Code Thanh toán" style="width:250px; height:250px;">
            <p id="countdown">Đang xử lý trong 5 giây...</p>
        </div>
    </main>
</div>

<script>
    function handleBankPayment() {
        document.getElementById('qr-code-container').style.display = 'block';
        let seconds = 5;
        const countdownElement = document.getElementById('countdown');
        const bankForm = document.getElementById('bankPaymentForm');

        const interval = setInterval(() => {
            seconds--;
            countdownElement.textContent = `Đang xử lý trong ${seconds} giây...`;
            if (seconds <= 0) {
                clearInterval(interval);
                bankForm.submit(); // Tự động submit form sau 5 giây
            }
        }, 1000);
    }
</script>
</body>
</html>