<?php
require('admin/inc/db_config.php');
require('admin/inc/essentials.php');

$vnp_HashSecret = "YOUR_HASH_SECRET"; // Chuỗi bí mật

$vnp_SecureHash = $_GET['vnp_SecureHash'];
$inputData = array();
foreach ($_GET as $key => $value) {
    if (substr($key, 0, 4) == "vnp_") {
        $inputData[$key] = $value;
    }
}
unset($inputData['vnp_SecureHash']);
ksort($inputData);
$i = 0;
$hashData = "";
foreach ($inputData as $key => $value) {
    if ($i == 1) {
        $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
    } else {
        $hashData = urlencode($key) . "=" . urlencode($value);
        $i = 1;
    }
}

$secureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

$vnp_Amount = $_GET['vnp_Amount']/100;
$vnp_OrderInfo = $_GET['vnp_OrderInfo'];
$vnp_TxnRef = $_GET['vnp_TxnRef'];
$vnp_ResponseCode = $_GET['vnp_ResponseCode'];
$vnp_TransactionStatus = $_GET['vnp_TransactionStatus'];
$vnp_PayDate = $_GET['vnp_PayDate'];

// Kiểm tra chữ ký đúng
if ($secureHash == $vnp_SecureHash) {
    // Lấy thông tin đơn hàng
    $booking_query = "SELECT * FROM booking_order WHERE booking_id = ?";
    $booking_result = select($booking_query, [$vnp_TxnRef], 's');
    
    if($booking_result && mysqli_num_rows($booking_result) > 0) {
        $booking_data = mysqli_fetch_assoc($booking_result);
        
        // Cập nhật trạng thái thanh toán
        if ($vnp_ResponseCode == '00' && $vnp_TransactionStatus == '00') {
            // Thanh toán thành công
            $query = "UPDATE booking_order SET 
                     order_status = ?,
                     payment_status = ?,
                     trans_id = ?,
                     trans_date = ?
                     WHERE booking_id = ?";
            
            $values = [
                'booked',
                'Đã thanh toán',
                $_GET['vnp_TransactionNo'],
                date('Y-m-d H:i:s', strtotime($vnp_PayDate)),
                $vnp_TxnRef
            ];
            
            $res = update($query, $values, 'sssss');
            
            if($res) {
                redirect('booking_success.php?booking_id='.$vnp_TxnRef);
            } else {
                echo "<script>alert('Lỗi cập nhật trạng thái thanh toán!');</script>";
                redirect('index.php');
            }
        } else {
            // Thanh toán thất bại
            $query = "UPDATE booking_order SET 
                     order_status = ?,
                     payment_status = ?
                     WHERE booking_id = ?";
            
            $values = ['failed', 'Thanh toán thất bại', $vnp_TxnRef];
            update($query, $values, 'sss');
            
            echo "<script>alert('Thanh toán thất bại! Mã lỗi: ".$vnp_ResponseCode."');</script>";
            redirect('index.php');
        }
    } else {
        echo "<script>alert('Không tìm thấy thông tin đơn hàng!');</script>";
        redirect('index.php');
    }
} else {
    echo "<script>alert('Chữ ký không hợp lệ!');</script>";
    redirect('index.php');
}
?> 