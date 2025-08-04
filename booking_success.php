<?php
require('admin/inc/db_config.php');
require('admin/inc/essentials.php');

if(!isset($_GET['booking_id'])) {
    redirect('index.php');
}

$booking_q = "SELECT bo.*, r.name AS room_name, r.price, uc.name AS user_name, uc.email, uc.phonenum 
             FROM booking_order bo 
             INNER JOIN rooms r ON bo.room_id = r.id 
             INNER JOIN user_cred uc ON bo.user_id = uc.id 
             WHERE bo.booking_id = ?";

$booking_res = select($booking_q, [$_GET['booking_id']], 's');

if(!$booking_res || mysqli_num_rows($booking_res)==0) {
    redirect('index.php');
}

$booking_data = mysqli_fetch_assoc($booking_res);

// Define payment status text
$payment_status = isset($booking_data['payment_status']) ? $booking_data['payment_status'] : 'Chưa thanh toán';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Phòng Thành Công - TH HOTEL</title>
    <?php require('inc/links.php'); ?>
</head>
<body class="bg-light">

    <?php require('inc/header.php'); ?>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-12 px-4">
                <div class="card mb-4 border-0 shadow-sm rounded-3">
                    <div class="card-body">
                        <h1 class="text-center text-success mb-4">Đặt Phòng Thành Công!</h1>
                        
                        <h5 class="mb-4">Chi Tiết Đặt Phòng</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <p><strong>Mã Đặt Phòng:</strong> <?php echo $booking_data['booking_id'] ?></p>
                                <p><strong>Tên Khách Hàng:</strong> <?php echo $booking_data['user_name'] ?></p>
                                <p><strong>Email:</strong> <?php echo $booking_data['email'] ?></p>
                                <p><strong>Số Điện Thoại:</strong> <?php echo $booking_data['phonenum'] ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <p><strong>Tên Phòng:</strong> <?php echo $booking_data['room_name'] ?></p>
                                <p><strong>Ngày Nhận Phòng:</strong> <?php echo date('d-m-Y', strtotime($booking_data['check_in'])) ?></p>
                                <p><strong>Ngày Trả Phòng:</strong> <?php echo date('d-m-Y', strtotime($booking_data['check_out'])) ?></p>
                                <p><strong>Tổng Tiền:</strong> <?php echo number_format($booking_data['price'], 0, ',', '.') ?> VNĐ</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="mb-2">Trạng thái:</h6>
                            <p class="<?php echo $payment_status == 'Đã thanh toán' ? 'text-success' : 'text-warning'; ?>">
                                <?php echo $payment_status; ?>
                            </p>
                        </div>

                        <div class="alert alert-info">
                            <h6 class="mb-2">Lưu ý:</h6>
                            <ul class="mb-0">
                                <li>Vui lòng đến đúng ngày nhận phòng đã đặt</li>
                                <li>Mang theo CCCD/CMND khi nhận phòng</li>
                                <li>Liên hệ số hotline nếu cần hỗ trợ: <?php echo !empty($contact_r['pn1']) ? $contact_r['pn1'] : '0123456789'; ?></li>
                            </ul>
                        </div>

                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-primary">Về Trang Chủ</a>
                            <a href="bookings.php" class="btn btn-success">Xem Đơn Đặt Phòng</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require('inc/footer.php'); ?>

</body>
</html> 