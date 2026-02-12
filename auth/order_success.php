<?php
session_start();
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($order_id <= 0) {
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заказ оформлен</title>
    <link rel="stylesheet" href="maincss/style.css">
</head>
<body>
<div style="text-align: center; margin: 50px;">
    <h2>Спасибо за заказ!</h2>
    <p>Ваш заказ №<strong><?php echo $order_id; ?></strong> успешно оформлен.</p>
    <p>Мы свяжемся с вами для подтверждения доставки.</p>
    <br>
    <a href="../maincss/good.php" style="color: #007bff; text-decoration: underline;">Вернуться в каталог</a>
</div>
</body>
</html>