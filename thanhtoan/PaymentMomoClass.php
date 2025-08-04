<?php
class payment_momo
{
    private function debug_log($message) {
        error_log(date('Y-m-d H:i:s') . " - MoMo: " . $message . "\n", 3, "payment_debug.log");
    }

    private function getBaseUrl() {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $domainName = $_SERVER['HTTP_HOST'];
        return $protocol . $domainName . "/KimochiHotel";
    }

    public function payment_momo($order_id, $order_price, $order_info)
    {
        try {
            $this->debug_log("Starting MoMo payment for order: " . $order_id . ", amount: " . $order_price);

            // Lưu session vào file tạm thời
            if(isset($_SESSION['booking']) && isset($_SESSION['payment_data'])) {
                $temp_data = [
                    'booking' => $_SESSION['booking'],
                    'payment_data' => $_SESSION['payment_data']
                ];
                $temp_file = sys_get_temp_dir() . '/payment_' . $order_id . '.json';
                file_put_contents($temp_file, json_encode($temp_data));
                $this->debug_log("Saved session data to temp file: " . $temp_file);
            }

            $endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
            $partnerCode = 'MOMOBKUN20180529';
            $accessKey = 'klm05TvNBzhg7h7j';
            $secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';
            $orderInfo = $order_info;
            $amount = (int)$order_price;
            
            if ($amount <= 0) {
                throw new Exception("Số tiền không hợp lệ: " . $amount);
            }

            $orderId = $order_id . "_" . time();
            $baseUrl = $this->getBaseUrl();
            $redirectUrl = $baseUrl . "/thanhtoan/success.php";
            $ipnUrl = $baseUrl . "/thanhtoan/success.php";
            $extraData = "";
            
            $requestId = time() . "";
            $requestType = "payWithATM";
            
            $this->debug_log("MoMo parameters prepared");
            $this->debug_log("Redirect URL: " . $redirectUrl);
            $this->debug_log("IPN URL: " . $ipnUrl);
            
            $rawHash = "accessKey=" . $accessKey . "&amount=" . $amount . "&extraData=" . $extraData . "&ipnUrl=" . $ipnUrl . "&orderId=" . $orderId . "&orderInfo=" . $orderInfo . "&partnerCode=" . $partnerCode . "&redirectUrl=" . $redirectUrl . "&requestId=" . $requestId . "&requestType=" . $requestType;
            $signature = hash_hmac("sha256", $rawHash, $secretKey);
            
            $data = array(
                'partnerCode' => $partnerCode,
                'partnerName' => "Test",
                "storeId" => "MomoTestStore",
                'requestId' => $requestId,
                'amount' => $amount,
                'orderId' => $orderId,
                'orderInfo' => $orderInfo,
                'redirectUrl' => $redirectUrl,
                'ipnUrl' => $ipnUrl,
                'lang' => 'vi',
                'extraData' => $extraData,
                'requestType' => $requestType,
                'signature' => $signature
            );

            $this->debug_log("Sending request to MoMo with data: " . print_r($data, true));

            $result = $this->execPostRequest($endpoint, json_encode($data));
            
            if ($result === false) {
                throw new Exception("Không thể kết nối đến MoMo");
            }

            $jsonResult = json_decode($result, true);
            
            if ($jsonResult === null) {
                throw new Exception("Không thể xử lý phản hồi từ MoMo");
            }

            $this->debug_log("MoMo response: " . print_r($jsonResult, true));

            if (!isset($jsonResult['payUrl'])) {
                throw new Exception("Không nhận được URL thanh toán từ MoMo: " . (isset($jsonResult['message']) ? $jsonResult['message'] : 'Unknown error'));
            }

            $this->debug_log("Redirecting to MoMo payment page: " . $jsonResult['payUrl']);
            
            // Lưu thông tin giao dịch vào session
            $_SESSION['momo_transaction'] = [
                'order_id' => $orderId,
                'amount' => $amount,
                'request_id' => $requestId,
                'redirect_time' => time()
            ];

            header('Location: ' . $jsonResult['payUrl']);
            exit;

        } catch (Exception $e) {
            $this->debug_log("Error in payment_momo: " . $e->getMessage());
            throw $e;
        }
    }

    private function execPostRequest($url, $data)
    {
        $this->debug_log("Executing POST request to: " . $url);
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Content-Type: application/json',
                'Content-Length: ' . strlen($data))
        );
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Thêm option này để tránh lỗi SSL
        
        $result = curl_exec($ch);
        
        if ($result === false) {
            $error = curl_error($ch);
            $this->debug_log("cURL Error: " . $error);
            curl_close($ch);
            throw new Exception("Lỗi kết nối MoMo: " . $error);
        }
        
        curl_close($ch);
        return $result;
    }
}
?>