<?php
session_start();
require_once('PaymentMomoClass.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? '';
    $order_price = $_POST['order_price'] ?? 0;
    $order_info = $_POST['order_info'] ?? '';

    if (empty($order_id) || empty($order_price) || empty($order_info)) {
        die("Thiếu thông tin thanh toán!");
    }

    $momo = new payment_momo();
    $momo->payment_momo($order_id, $order_price, $order_info);
} else {
    header('Location: ../index.php');
    exit;
}
?> 