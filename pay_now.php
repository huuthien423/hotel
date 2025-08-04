<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require('admin/inc/db_config.php');
require('admin/inc/essentials.php');
require('thanhtoan/PaymenVnpayClass.php');
require('thanhtoan/PaymentMomoClass.php');

date_default_timezone_set('Asia/Ho_Chi_Minh');

session_start();

// Debug log function
function debug_log($message) {
    error_log(date('Y-m-d H:i:s') . " - " . $message . "\n", 3, "payment_debug.log");
}

debug_log("Payment process started");

// Check login status
if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    debug_log("User not logged in - redirecting to index.php");
    redirect('index.php');
}

// Check if POST data exists
if (!isset($_POST['payment_method']) || !isset($_POST['room_id']) || !isset($_POST['price'])) {
    debug_log("Missing required POST data");
    redirect('index.php');
}

try {
    $frm_data = filteration($_POST);
    debug_log("POST data received: " . print_r($frm_data, true));

    // Validate dates
    $checkin = new DateTime($frm_data['checkin']);
    $checkout = new DateTime($frm_data['checkout']);
    $today = new DateTime(date('Y-m-d')); // Remove time component

    if($checkin->format('Y-m-d') < $today->format('Y-m-d')) {
        throw new Exception("Ngày nhận phòng không thể là ngày trong quá khứ!");
    }

    if($checkout->format('Y-m-d') <= $checkin->format('Y-m-d')) {
        throw new Exception("Ngày trả phòng phải sau ngày nhận phòng!");
    }

    // Calculate total price
    $days = $checkout->diff($checkin)->days;
    $total_pay = $frm_data['price'] * $frm_data['room_quantity'] * $days;

    if($total_pay <= 0) {
        throw new Exception("Số tiền thanh toán không hợp lệ");
    }

    // Generate unique order ID
    $order_id = 'ORD_' . $_SESSION['uId'] . '_' . random_int(11111, 99999);

    // Save booking data in session
    $_SESSION['booking'] = [
        'room_id' => $frm_data['room_id'],
        'check_in' => $checkin->format('Y-m-d'),
        'check_out' => $checkout->format('Y-m-d'),
        'room_quantity' => $frm_data['room_quantity'],
        'order_id' => $order_id,
        'total_pay' => $total_pay
    ];

    // Save payment data in session
    $_SESSION['payment_data'] = [
        'order_id' => $order_id,
        'amount' => $total_pay,
        'payment_method' => $frm_data['payment_method']
    ];

    debug_log("Session booking data saved: " . print_r($_SESSION['booking'], true));
    debug_log("Session payment data saved: " . print_r($_SESSION['payment_data'], true));

    // Process payment based on method
    switch($frm_data['payment_method']) {
        case 'vnpay':
            $vnpay = new payment();
            $vnpay->vnpay_payment($order_id, $total_pay);
            break;

        case 'momo':
            $momo = new payment_momo();
            $momo->payment_momo($order_id, $total_pay, "Thanh toan phong khach san");
            break;

        default:
            throw new Exception("Phương thức thanh toán không hợp lệ");
    }

} catch (Exception $e) {
    debug_log("Error: " . $e->getMessage());
    redirect('confirm_booking.php?error=' . urlencode($e->getMessage()));
}
?>