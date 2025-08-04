<?php
session_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');

function debug_log($message) {
    error_log(date('Y-m-d H:i:s') . " - Success: " . $message . "\n", 3, "payment_debug.log");
}

debug_log("Payment callback received");
debug_log("GET params: " . print_r($_GET, true));
debug_log("SESSION data: " . print_r($_SESSION, true));

// Kiểm tra và khôi phục session từ file tạm nếu cần
if (!isset($_SESSION['booking'])) {
    debug_log("Session booking not found, attempting to restore from temp file");
    
    // Tìm file tạm dựa trên order_id từ response
    $order_id = isset($_GET['vnp_TxnRef']) ? $_GET['vnp_TxnRef'] : (isset($_GET['orderId']) ? $_GET['orderId'] : null);
    
    if ($order_id) {
        $temp_file = sys_get_temp_dir() . '/payment_' . $order_id . '.json';
        if (file_exists($temp_file)) {
            $temp_data = json_decode(file_get_contents($temp_file), true);
            if ($temp_data) {
                $_SESSION['booking'] = $temp_data['booking'];
                $_SESSION['payment_data'] = $temp_data['payment_data'];
                debug_log("Session restored from temp file");
                unlink($temp_file); // Xóa file tạm sau khi khôi phục
            }
        }
    }
}

if(!isset($_SESSION['booking'])) {
    debug_log("No booking session found after restore attempt");
    redirect('../index.php');
}

try {
    // Start transaction
    mysqli_begin_transaction($con);
    debug_log("Started database transaction");

    $booking_data = $_SESSION['booking'];
    $order_id = $booking_data['order_id'];
    $user_id = $_SESSION['uId'];
    $payment_success = false;
    $error_message = "";
    $trans_amt = 0;
    $trans_id = "";

    // Xử lý response từ VNPAY
    if(isset($_GET['vnp_ResponseCode'])) {
        debug_log("Processing VNPAY response");
        if($_GET['vnp_ResponseCode'] == '00') {
            $trans_amt = $_GET['vnp_Amount'] / 100;
            $trans_id = $_GET['vnp_TransactionNo'];
            $payment_success = true;
        } else {
            $error_message = "Lỗi VNPAY: " . $_GET['vnp_ResponseCode'];
            debug_log("VNPAY error: " . $error_message);
        }
    } 
    // Xử lý response từ MOMO
    else if(isset($_GET['resultCode'])) {
        debug_log("Processing MOMO response");
        if($_GET['resultCode'] == '0') {
            $trans_amt = $_GET['amount'];
            $trans_id = $_GET['transId'];
            $payment_success = true;
        } else {
            $error_message = "Lỗi MOMO: " . $_GET['message'];
            debug_log("MOMO error: " . $error_message);
        }
    } 
    else {
        $error_message = "Không nhận được phản hồi từ cổng thanh toán";
        debug_log("No payment gateway response found");
    }

    if ($payment_success) {
        debug_log("Payment successful, proceeding with database update");
        
        // Verify amount
        if (abs($trans_amt - $booking_data['total_pay']) > 1) { // Allow 1 VND difference for rounding
            throw new Exception("Số tiền thanh toán không khớp");
        }

        // Get room details
        $room_q = "SELECT * FROM rooms WHERE id = ?";
        $room_res = select($room_q, [$booking_data['room_id']], 'i');
        if (!$room_res || mysqli_num_rows($room_res) == 0) {
            throw new Exception("Không tìm thấy thông tin phòng");
        }
        $room_data = mysqli_fetch_assoc($room_res);

        // Get user details
        $user_q = "SELECT * FROM user_cred WHERE id = ?";
        $user_res = select($user_q, [$user_id], 'i');
        if (!$user_res || mysqli_num_rows($user_res) == 0) {
            throw new Exception("Không tìm thấy thông tin người dùng");
        }
        $user_data = mysqli_fetch_assoc($user_res);

        // Insert into booking_order
        $query = "INSERT INTO booking_order (user_id, room_id, check_in, check_out, 
                    arrival, booking_status, order_id, trans_id, trans_amt, trans_status, room_quantity) 
                 VALUES (?, ?, ?, ?, 1, 'Đã Thanh Toán', ?, ?, ?, 'TXN_SUCCESS', ?)";
        
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, 'iissssdi', 
            $user_id,
            $booking_data['room_id'],
            $booking_data['check_in'],
            $booking_data['check_out'],
            $order_id,
            $trans_id,
            $trans_amt,
            $booking_data['room_quantity']
        );
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Không thể lưu thông tin đặt phòng: " . mysqli_error($con));
        }
        
        $booking_id = mysqli_insert_id($con);
        debug_log("Booking saved successfully with ID: " . $booking_id);

        // Insert booking details
        $detail_query = "INSERT INTO booking_details (booking_id, room_name, price, 
                        total_pay, user_name, phonenum, address, room_quantity) 
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $detail_values = [
            $booking_id,
            $room_data['name'],
            $room_data['price'],
            $booking_data['total_pay'],
            $user_data['name'],
            $user_data['phonenum'],
            $user_data['address'],
            $booking_data['room_quantity']
        ];
        
        $detail_stmt = mysqli_prepare($con, $detail_query);
        mysqli_stmt_bind_param($detail_stmt, 'isiisssi', ...$detail_values);
        
        if (!mysqli_stmt_execute($detail_stmt)) {
            throw new Exception("Không thể lưu chi tiết đặt phòng: " . mysqli_error($con));
        }

        debug_log("Booking details saved successfully");

        // Commit transaction
        mysqli_commit($con);
        
        // Clear sessions
        unset($_SESSION['booking']);
        unset($_SESSION['payment_data']);
        
        // Redirect to success page
        header("Location: ../bookings.php?success=1");
        exit;
    } else {
        throw new Exception($error_message);
    }

} catch (Exception $e) {
    debug_log("Error occurred: " . $e->getMessage());
    mysqli_rollback($con);
    
    // Clear sessions
    unset($_SESSION['booking']);
    unset($_SESSION['payment_data']);
    
    // Redirect to error page
    header("Location: ../bookings.php?error=" . urlencode($e->getMessage()));
    exit;
}
?>