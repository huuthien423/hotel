<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
date_default_timezone_set('Asia/Ho_Chi_Minh');

class payment 
{
    private function debug_log($message) {
        error_log(date('Y-m-d H:i:s') . " - VNPay: " . $message . "\n", 3, "payment_debug.log");
    }

    function vnpay_payment ($order_id, $order_price) {
        $this->debug_log("Starting VNPay payment for order: " . $order_id . ", amount: " . $order_price);
        
        $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_Returnurl = "http://localhost/KimochiHotel/thanhtoan/success.php";
        $vnp_TmnCode = "262XSFHX"; // Mã website tại VNPAY 
        $vnp_HashSecret = "MMZXWISZNUUUNKGOZQPCPASLLTHYGMTB"; // Chuỗi bí mật
        $vnp_TxnRef = $order_id;
        $vnp_OrderInfo = "Thanh toan GD:" . $order_id;
        $vnp_OrderType = 'billpayment';
        $vnp_Amount = $order_price * 100;
        $vnp_Locale = 'vn';
        $vnp_BankCode = '';
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR'];

        $this->debug_log("VNPay parameters prepared");
        
        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );
    
        if (isset($vnp_BankCode) && $vnp_BankCode != "") {
            $inputData['vnp_BankCode'] = $vnp_BankCode;
        }
    
        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }
    
        $vnp_Url = $vnp_Url . "?" . $query;
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);  
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        $this->debug_log("Generated VNPay URL: " . $vnp_Url);
        
        try {
            header('Location: ' . $vnp_Url);
            $this->debug_log("Redirecting to VNPay payment page");
            die();
        } catch (Exception $e) {
            $this->debug_log("Error redirecting to VNPay: " . $e->getMessage());
            throw $e;
        }
    }
}
?>