<?php
session_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');

// Debug log function
function debug_log($message) {
    error_log(date('Y-m-d H:i:s') . " - Process Payment: " . $message . "\n", 3, "payment_debug.log");
}

debug_log("Starting payment process");
debug_log("SESSION data: " . print_r($_SESSION, true));

// Check login status
if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    debug_log("User not logged in");
    redirect('../index.php');
}

// Check required session data
if(!isset($_SESSION['payment_data']) || !isset($_SESSION['booking'])) {
    debug_log("Missing required session data");
    debug_log("payment_data exists: " . (isset($_SESSION['payment_data']) ? 'yes' : 'no'));
    debug_log("booking exists: " . (isset($_SESSION['booking']) ? 'yes' : 'no'));
    redirect('../index.php');
}

try {
    $payment_data = $_SESSION['payment_data'];
    $booking_data = $_SESSION['booking'];

    debug_log("Payment data: " . print_r($payment_data, true));
    debug_log("Booking data: " . print_r($booking_data, true));

    // Validate payment data
    if (!isset($payment_data['payment_method']) || !isset($payment_data['amount']) || !isset($payment_data['order_id'])) {
        throw new Exception("Thiếu thông tin thanh toán");
    }

    // Validate booking data
    if (!isset($booking_data['room_id']) || !isset($booking_data['check_in']) || !isset($booking_data['check_out'])) {
        throw new Exception("Thiếu thông tin đặt phòng");
    }

    // Process payment based on method
    switch($payment_data['payment_method']) {
        case 'vnpay':
            require('PaymenVnpayClass.php');
            $vnpay = new payment();
            $vnpay->vnpay_payment(
                $payment_data['order_id'],
                $payment_data['amount']
            );
            break;

        case 'momo':
            require('PaymentMomoClass.php');
            $momo = new payment_momo();
            $momo->payment_momo(
                $payment_data['order_id'],
                $payment_data['amount'],
                "Thanh toan phong khach san"
            );
            break;

        default:
            throw new Exception("Phương thức thanh toán không hợp lệ");
    }

} catch (Exception $e) {
    debug_log("Error in process_payment: " . $e->getMessage());
    redirect('../confirm_booking.php?error=' . urlencode($e->getMessage()));
}
?> 