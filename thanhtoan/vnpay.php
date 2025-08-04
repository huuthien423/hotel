<?php
session_start();
require_once('PaymenVnpayClass.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'] ?? '';
    $order_price = $_POST['order_price'] ?? 0;

    if (empty($order_id) || empty($order_price)) {
        die("Thiếu thông tin thanh toán!");
    }

    $vnpay = new payment();
    $vnpay->vnpay_payment($order_id, $order_price);
} else {
    header('Location: ../index.php');
    exit;
}
?> 