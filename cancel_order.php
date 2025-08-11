<?php
session_start();
if (!isset($_SESSION['loggedin'])) { header("Location: login.html"); exit(); }
if (!isset($_GET['id'])) { header("Location: my_orders.php"); exit(); }
$order_id = $_GET['id'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8"><title>Hủy đơn hàng</title><link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <main class="admin-main">
        <h1>Lý do hủy đơn hàng #<?= htmlspecialchars($order_id) ?></h1>
        <form action="cancel_process.php" method="POST" class="admin-form">
            <input type="hidden" name="order_id" value="<?= htmlspecialchars($order_id) ?>">
            <div class="cancellation-reasons">
                <label><input type="radio" name="reason" value="Quá đắt" required> Quá đắt</label>
                <label><input type="radio" name="reason" value="Không đủ tiền"> Không đủ tiền</label>
                <label><input type="radio" name="reason" value="Không thích nữa"> Không thích nữa</label>
                <label>
                    <input type="radio" name="reason" value="other" id="reason_other"> Lý do khác
                    <textarea name="other_reason" id="other_reason_text" placeholder="Vui lòng cho biết lý do của bạn..." style="display:none; width:100%; margin-top:10px;"></textarea>
                </label>
            </div>
            <button type="submit" class="btn btn-delete">Xác nhận hủy đơn</button>
        </form>
    </main>
</div>
<script>
    document.querySelectorAll('input[name="reason"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.getElementById('other_reason_text').style.display = 
                document.getElementById('reason_other').checked ? 'block' : 'none';
        });
    });
</script>
</body>
</html>