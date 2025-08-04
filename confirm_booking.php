<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php require('inc/links.php'); ?>
  <title><?php echo "TH HOTEL" ?> - CONFIRM BOOKING</title>
  <style>
    .button-disabled {
      background-color: #77d7c9; 
      color: #999;
      cursor: not-allowed; 
      pointer-events: none;
    }

    /* Custom spinner styles */
    .quantity-spinner {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .quantity-spinner button {
      background-color: #2ec1ac;
      border: none;
      color: white;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      cursor: pointer;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.3s;
    }

    .quantity-spinner button:hover {
      background-color: #279e8c;
    }

    .quantity-spinner input {
      width: 60px;
      text-align: center;
      border: 1px solid #ddd;
      border-radius: 4px;
      padding: 5px;
    }

    .quantity-spinner input::-webkit-inner-spin-button,
    .quantity-spinner input::-webkit-outer-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }

    .btn-quantity {
      background-color: #2ec1ac;
      border: none;
      color: white;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      cursor: pointer;
      font-size: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: background-color 0.3s;
      padding: 0;
      min-width: 30px;
    }

    .btn-quantity:hover {
      background-color: #279e8c;
    }

    .btn-quantity:active {
      transform: scale(0.95);
    }

    .alert {
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid transparent;
        border-radius: 4px;
    }
    .alert-danger {
        color: #721c24;
        background-color: #f8d7da;
        border-color: #f5c6cb;
    }
    .alert-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }
    .bi {
        display: inline-block;
        vertical-align: -0.125em;
    }

    #availability_message {
        display: block;
        width: 100%;
        margin-bottom: 1rem;
    }

    #availability_message .alert {
        margin-bottom: 1rem;
        padding: 1rem;
        border-radius: 0.25rem;
    }

    #availability_message .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c6cb;
        color: #721c24;
    }

    #availability_message .alert-success {
        background-color: #d4edda;
        border-color: #c3e6cb;
        color: #155724;
    }

    #availability_message .bi {
        margin-right: 0.5rem;
    }

    #availability_message .fw-bold {
        font-weight: 600;
    }

    #availability_message .ms-3 {
        margin-left: 1rem;
    }

    #availability_message .mb-1 {
        margin-bottom: 0.25rem;
    }

    #availability_message .mb-2 {
        margin-bottom: 0.5rem;
    }

    /* Add these payment method specific styles */
    .payment-methods {
        padding: 20px;
        border-radius: 8px;
        background-color: #f8f9fa;
    }

    .payment-methods h6 {
        color: #2ec1ac;
        font-weight: 600;
        margin-bottom: 25px;
        font-size: 1.1rem;
    }

    .payment-method-item {
        background: white;
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .payment-method-item:hover {
        border-color: #2ec1ac;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .payment-method-item input[type="radio"] {
        display: none;
    }

    .payment-method-item input[type="radio"]:checked + label {
        color: #2ec1ac;
    }

    .payment-method-item input[type="radio"]:checked + label img {
        transform: scale(1.05);
    }

    .payment-method-item input[type="radio"]:checked + label .payment-check {
        opacity: 1;
    }

    .payment-method-item label {
        margin: 0;
        cursor: pointer;
        text-align: center;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
    }

    .payment-method-item img {
        width: 80px;
        height: 80px;
        object-fit: contain;
        margin-bottom: 10px;
        transition: transform 0.3s ease;
    }

    .payment-method-item .payment-title {
        font-size: 0.9rem;
        color: #495057;
        margin-top: 8px;
        font-weight: 500;
    }

    .payment-check {
        position: absolute;
        top: -10px;
        right: -10px;
        background: #2ec1ac;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    @media (max-width: 768px) {
        .payment-method-item {
            margin-bottom: 15px;
        }
    }
  </style>
</head>

<body class="bg-light">

  <?php require('inc/header.php'); ?>

  <?php
  // Display error message if any
  if(isset($_GET['error'])) {
      echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
              '.htmlspecialchars($_GET['error']).'
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
  }
  ?>

  <?php

  // Add new function to check date availability
  function check_booking_availability($room_id, $check_in, $check_out, $room_quantity = 1) {
    global $con;
    
    // Convert dates to proper format
    $check_in = date('Y-m-d', strtotime($check_in));
    $check_out = date('Y-m-d', strtotime($check_out));

    // Get room total quantity
    $room_q = "SELECT quantity FROM rooms WHERE id = ?";
    $stmt = mysqli_prepare($con, $room_q);
    mysqli_stmt_bind_param($stmt, 'i', $room_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $room = mysqli_fetch_assoc($result);
    $total_quantity = $room['quantity'];

    // Check each date in the range
    $current_date = new DateTime($check_in);
    $end_date = new DateTime($check_out);
    $available = true;
    $min_available = $total_quantity;

    while ($current_date < $end_date) {
        $date = $current_date->format('Y-m-d');
        
        // Get booked quantity for this date
        $query = "SELECT COALESCE(SUM(room_quantity), 0) as booked 
                 FROM booking_order 
                 WHERE room_id = ? 
                 AND ? BETWEEN check_in AND DATE_SUB(check_out, INTERVAL 1 DAY)
                 AND booking_status != 'Đã Huỷ'";
        
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, 'is', $room_id, $date);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        
        $available_on_date = $total_quantity - $row['booked'];
        if ($available_on_date < $room_quantity) {
            $available = false;
        }
        $min_available = min($min_available, $available_on_date);
        
        $current_date->modify('+1 day');
    }

    return [
        'status' => $available ? 'available' : 'unavailable',
        'available_rooms' => $min_available,
        'message' => $available ? 
            "Có $min_available phòng trống cho khoảng thời gian này" : 
            "Chỉ còn $min_available phòng trống cho khoảng thời gian này\nVui lòng chọn số lượng phòng ít hơn"
    ];
  }

  /*
      Check room id from url is present or not
      Shutdown mode is active or not
      User is logged in or not
    */

  if (!isset($_GET['id']) || $settings_r['shutdown'] == true) {
    redirect('rooms.php');
  } else if (!(isset($_SESSION['login']) && $_SESSION['login'] == true)) {
    redirect('rooms.php');
  }

  // filter and get room and user data

  $data = filteration($_GET);

  $room_res = select("SELECT * FROM `rooms` WHERE `id`=? AND `status`=? AND `removed`=?", [$data['id'], 1, 0], 'iii');

  if (mysqli_num_rows($room_res) == 0) {
    redirect('rooms.php');
  }

  $room_data = mysqli_fetch_assoc($room_res);

  $_SESSION['room'] = [
    "id" => $room_data['id'],
    "name" => $room_data['name'],
    "price" => $room_data['price'],
    "payment" => null,
    "available" => false,
  ];


  $user_res = select("SELECT * FROM `user_cred` WHERE `id`=? LIMIT 1", [$_SESSION['uId']], "i");
  $user_data = mysqli_fetch_assoc($user_res);
  ?>



  <div class="container">
    <div class="row">

      <div class="col-12 my-5 mb-4 px-4">
        <h2 class="fw-bold">XÁC NHẬN ĐẶT PHÒNG</h2>
        <div style="font-size: 14px;">
          <a href="index.php" class="text-secondary text-decoration-none">TRANG CHỦ</a>
          <span class="text-secondary"> > </span>
          <a href="rooms.php" class="text-secondary text-decoration-none">PHÒNG</a>
          <span class="text-secondary"> > </span>
          <a href="#" class="text-secondary text-decoration-none">XÁC NHẬN</a>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-7 col-md-12 px-4">
          <div class="card p-3 shadow-sm rounded">
            <h5 class="mb-4">CHI TIẾT ĐẶT PHÒNG</h5>
            
            <div id="availability_message" class="mb-3"></div>
            
            <form id="booking_form" method="POST">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Tên</label>
                  <input name="name" type="text" value="<?php echo $user_data['name'] ?>" class="form-control shadow-none" required readonly>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Số Điện Thoại</label>
                  <input name="phonenum" type="number" value="<?php echo $user_data['phonenum'] ?>" class="form-control shadow-none" required readonly>
                </div>
                <div class="col-12 mb-3">
                  <label class="form-label">Địa Chỉ</label>
                  <textarea name="address" class="form-control shadow-none" rows="1" required readonly><?php echo $user_data['address'] ?></textarea>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Ngày Nhận Phòng</label>
                  <input type="date" name="checkin" id="checkin" class="form-control shadow-none" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo isset($_GET['checkin']) ? $_GET['checkin'] : ''; ?>">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Ngày Trả Phòng</label>
                  <input type="date" name="checkout" id="checkout" class="form-control shadow-none" required min="<?php echo date('Y-m-d'); ?>" value="<?php echo isset($_GET['checkout']) ? $_GET['checkout'] : ''; ?>">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">Số Lượng Phòng</label>
                  <div class="quantity-spinner">
                    <button type="button" class="btn-quantity" onclick="decrementQuantity()">-</button>
                    <input type="number" name="room_quantity" id="room_quantity" value="1" min="1" max="<?php echo $room_data['quantity']; ?>" class="form-control shadow-none" required readonly>
                    <button type="button" class="btn-quantity" onclick="incrementQuantity()">+</button>
                  </div>
                  <small class="text-muted">Số lượng phòng có sẵn: <?php echo $room_data['quantity']; ?></small>
                </div>

                <div class="col-12 mb-3">
                  <div id="info_loader" class="text-center p-3 d-none">
                    <i class="bi bi-arrow-repeat d-block fs-1 mb-2"></i>
                    <span>Đang kiểm tra...</span>
                  </div>
                </div>

                <div class="col-12 mb-4">
                  <div class="card p-3 shadow-sm rounded">
                    <h6 class="text-center mb-3">CHI TIẾT THANH TOÁN</h6>
                    <div class="row">
                      <div class="col-md-6 mb-2">
                        <p class="mb-1 fw-bold">Giá phòng:</p>
                        <p><?php echo number_format($room_data['price'], 0, ',', '.') ?> VNĐ/đêm</p>
                      </div>
                      <div class="col-md-6 mb-2">
                        <p class="mb-1 fw-bold">Số lượng phòng:</p>
                        <p id="quantity_display">1 phòng</p>
                      </div>
                      <div class="col-md-6 mb-2">
                        <p class="mb-1 fw-bold">Số đêm:</p>
                        <p id="nights_display">0 đêm</p>
                      </div>
                      <div class="col-md-6 mb-2">
                        <p class="mb-1 fw-bold">Tổng tiền:</p>
                        <p id="total_amount" class="text-success fw-bold fs-5">0 VNĐ</p>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12" id="pay_info" style="display: none;">
                  <div class="payment-methods">
                    <h6 class="text-center">CHỌN PHƯƠNG THỨC THANH TOÁN</h6>
                    <div class="row g-3">
                      <div class="col-md-4">
                        <div class="payment-method-item">
                          <input type="radio" name="payment_method" value="vnpay" id="vnpay" required>
                          <label for="vnpay">
                            <div class="payment-check">
                              <i class="bi bi-check"></i>
                            </div>
                            <img src="images/payment/vnpay.png" alt="VNPay">
                            <span class="payment-title">Thanh toán VNPay</span>
                          </label>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="payment-method-item">
                          <input type="radio" name="payment_method" value="momo" id="momo" required>
                          <label for="momo">
                            <div class="payment-check">
                              <i class="bi bi-check"></i>
                            </div>
                            <img src="images/payment/momo.png" alt="Momo">
                            <span class="payment-title">Thanh toán Momo</span>
                          </label>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="payment-method-item">
                          <input type="radio" name="payment_method" value="counter" id="counter" required>
                          <label for="counter">
                            <div class="payment-check">
                              <i class="bi bi-check"></i>
                            </div>
                            <img src="images/payment/counter.png" alt="Thanh toán tại quầy">
                            <span class="payment-title">Thanh toán tại quầy</span>
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <input type="hidden" name="room_id" value="<?php echo $room_data['id'] ?>">
                <input type="hidden" name="price" value="<?php echo $room_data['price'] ?>">

                <div class="col-12 text-center mt-4">
                  <button type="submit" class="btn btn-primary" id="book-now">
                    Đặt Phòng
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>

        <div class="col-lg-5 col-md-12 px-4">
          <div class="card p-3 shadow-sm rounded">
            <h5 class="mb-4">CHI TIẾT PHÒNG</h5>
            <h6>Tên Phòng: <?php echo $room_data['name'] ?></h6>
            <h6>Giá: <?php echo number_format($room_data['price'], 0, ',', '.') ?> VNĐ/đêm</h6>
            <?php 
              if(isset($_SESSION['room']['available_count'])) {
                echo "<h6 class='mb-4'>Số phòng còn trống: ".$_SESSION['room']['available_count']." phòng</h6>";
              }

              // Lấy hình ảnh phòng
              $room_thumb = ROOMS_IMG_PATH."thumbnail.jpg";
              $thumb_q = mysqli_query($con,"SELECT * FROM `room_images` 
                WHERE `room_id`='$room_data[id]' 
                AND `thumb`='1'");

              if(mysqli_num_rows($thumb_q)>0){
                $thumb_res = mysqli_fetch_assoc($thumb_q);
                $room_thumb = ROOMS_IMG_PATH.$thumb_res['image'];
              }

              echo "<img src='$room_thumb' class='img-fluid rounded mb-4'>";

              // Hiển thị các tiện nghi
              $fac_q = mysqli_query($con,"SELECT f.name FROM `facilities` f 
                INNER JOIN `room_facilities` rfac ON f.id = rfac.facilities_id 
                WHERE rfac.room_id = '$room_data[id]'");

              echo "<div class='facilities mb-3'>
                <h6 class='mb-1'>Tiện nghi</h6>";
              while($fac_row = mysqli_fetch_assoc($fac_q)){
                echo "<span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                  $fac_row[name]
                </span>";
              }
              echo "</div>";

              // Hiển thị số người
              echo "<div class='guests'>
                <h6 class='mb-1'>Số người</h6>
                <span class='badge rounded-pill bg-light text-dark text-wrap'>
                  $room_data[adult] Người lớn
                </span>
                <span class='badge rounded-pill bg-light text-dark text-wrap'>
                  $room_data[children] Trẻ em
                </span>
              </div>";
            ?>
          </div>
        </div>
      </div>

    </div>
  </div>



  <?php require('inc/footer.php'); ?>
  <script>
    let booking_form = document.getElementById('booking_form');
    let info_loader = document.getElementById('info_loader');
    let pay_info = document.getElementById('pay_info');
    let room_quantity_input = document.getElementById('room_quantity');
    let book_now_btn = document.getElementById('book-now');
    let availability_message = document.getElementById('availability_message');
    let payment_methods = document.querySelector('.payment-methods');
    let lastRequest = null;

    // Get date inputs
    let checkin = document.getElementById('checkin');
    let checkout = document.getElementById('checkout');
    let room_quantity = document.getElementById('room_quantity');

    // Get display elements
    let quantity_display = document.getElementById('quantity_display');
    let nights_display = document.getElementById('nights_display');
    let total_amount = document.getElementById('total_amount');
    let room_price = <?php echo $room_data['price']; ?>;

    function updateTotalAmount() {
      let checkinDate = new Date(checkin.value);
      let checkoutDate = new Date(checkout.value);
      let quantity = parseInt(room_quantity.value);

      if (checkin.value && checkout.value && !isNaN(checkinDate) && !isNaN(checkoutDate)) {
        let nights = Math.ceil((checkoutDate - checkinDate) / (1000 * 60 * 60 * 24));
        if (nights > 0) {
          let total = room_price * quantity * nights;
          quantity_display.textContent = quantity + (quantity > 1 ? ' phòng' : ' phòng');
          nights_display.textContent = nights + (nights > 1 ? ' đêm' : ' đêm');
          total_amount.textContent = new Intl.NumberFormat('vi-VN', { 
            style: 'currency', 
            currency: 'VND',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
          }).format(total);
        }
      }
    }

    // Add event listeners for date and quantity changes
    checkin.addEventListener('change', function() {
      updateTotalAmount();
      checkAvailability();
    });

    checkout.addEventListener('change', function() {
      updateTotalAmount();
      checkAvailability();
    });

    room_quantity.addEventListener('change', function() {
      updateTotalAmount();
      checkAvailability();
    });

    // Initial calculation if dates are pre-filled
    if (checkin.value && checkout.value) {
      updateTotalAmount();
    }

    function incrementQuantity() {
      let max = parseInt(room_quantity_input.max);
      let current = parseInt(room_quantity_input.value);
      if (current < max) {
        room_quantity_input.value = current + 1;
        updateTotalAmount();
        checkAvailability();
      }
    }

    function decrementQuantity() {
      let current = parseInt(room_quantity_input.value);
      if (current > 1) {
        room_quantity_input.value = current - 1;
        updateTotalAmount();
        checkAvailability();
      }
    }

    // Form submission handler
    booking_form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Check if dates are selected
        if (!checkin.value || !checkout.value) {
            alert('Vui lòng chọn ngày nhận và trả phòng');
            return false;
        }

        // Check if room quantity is valid
        if (!room_quantity.value || room_quantity.value < 1) {
            alert('Vui lòng chọn số lượng phòng hợp lệ');
            return false;
        }

        // Check if payment method is selected
        let payment_method = document.querySelector('input[name="payment_method"]:checked');
        if (!payment_method) {
            alert('Vui lòng chọn phương thức thanh toán');
            return false;
        }

        // Submit the form
        let formData = new FormData(this);
        formData.append('book_room', '');

        // Handle payment methods
        if (payment_method.value === 'counter') {
            fetch('ajax/confirm_booking.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if(data.includes('success')) {
                    window.location.href = 'bookings.php';
                } else {
                    alert(data);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra khi xử lý đặt phòng');
            });
        } else {
            // For vnpay and momo
            fetch('ajax/confirm_booking.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                if(data.includes('success')) {
                    // Submit form to pay_now.php instead of directly redirecting
                    let payForm = document.createElement('form');
                    payForm.method = 'POST';
                    payForm.action = 'pay_now.php';
                    
                    // Add payment method
                    let methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = 'payment_method';
                    methodInput.value = payment_method.value;
                    payForm.appendChild(methodInput);
                    
                    // Add other necessary fields
                    let fields = ['room_id', 'price', 'checkin', 'checkout', 'room_quantity'];
                    fields.forEach(field => {
                        let input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = field;
                        input.value = this.elements[field].value;
                        payForm.appendChild(input);
                    });
                    
                    document.body.appendChild(payForm);
                    payForm.submit();
                } else {
                    alert(data);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra khi xử lý đặt phòng');
            });
        }
    });

    function checkAvailability() {
        const availabilityMessage = document.getElementById('availability_message');
        if (!availabilityMessage) {
            console.error('availability_message element not found in checkAvailability!');
            return;
        }

        if (!checkin.value || !checkout.value || !room_quantity.value) {
            return;
        }

        console.log('Checking availability with:');
        console.log('Check-in:', checkin.value);
        console.log('Check-out:', checkout.value);
        console.log('Room quantity:', room_quantity.value);

        info_loader.classList.remove('d-none');
        pay_info.style.display = 'none';
        availabilityMessage.innerHTML = '';

        let data = new FormData();
        data.append('check_availability', '');
        data.append('room_id', <?php echo $room_data['id']; ?>);
        data.append('check_in', checkin.value);
        data.append('check_out', checkout.value);
        data.append('room_quantity', room_quantity.value);

        fetch('ajax/confirm_booking.php', {
            method: 'POST',
            body: data
        })
        .then(response => response.text())
        .then(data => {
            info_loader.classList.add('d-none');
            console.log('Server response:', data);
            
            let info;
            try {
                info = JSON.parse(data);
            } catch (e) {
                console.error('Error parsing JSON:', e);
                console.log('Raw response:', data);
                throw e;
            }
            
            console.log('Parsed response:', info);
            
            if(info.status === 'available') {
                pay_info.style.display = 'block';
                availabilityMessage.innerHTML = `
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i> ${info.message}
                    </div>`;
                book_now_btn.disabled = false;
            } else {
                pay_info.style.display = 'none';
                
                // Split message into lines
                let messageLines = info.message.split('\n');
                console.log('Message lines:', messageLines);
                
                let formattedMessage = '';
                messageLines.forEach((line, index) => {
                    if (line.trim()) {
                        if (index === 0) {
                            // First line (main message)
                            formattedMessage += `<div class="fw-bold text-danger mb-2">${line}</div>`;
                        } else {
                            // Availability details
                            formattedMessage += `<div class="ms-3 mb-1">• ${line}</div>`;
                        }
                    }
                });
                
                console.log('Formatted message:', formattedMessage);
                
                availabilityMessage.innerHTML = `
                    <div class="alert alert-danger">
                        <div class="mb-2">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <strong>Thông tin tình trạng phòng:</strong>
                        </div>
                        ${formattedMessage}
                    </div>`;
                
                // Verify the message was set
                console.log('Message HTML after setting:', availabilityMessage.innerHTML);
                
                book_now_btn.disabled = true;
                
                // Clear any selected payment method
                let payment_methods = document.querySelectorAll('input[name="payment_method"]');
                payment_methods.forEach(method => method.checked = false);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            info_loader.classList.add('d-none');
            pay_info.style.display = 'none';
            availabilityMessage.innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Có lỗi xảy ra khi kiểm tra tình trạng phòng
                </div>`;
            book_now_btn.disabled = true;
            
            // Clear any selected payment method
            let payment_methods = document.querySelectorAll('input[name="payment_method"]');
            payment_methods.forEach(method => method.checked = false);
        });
    }

    // Add console.log to debug
    checkin.addEventListener('change', function() {
        console.log('Checkin date changed:', this.value);
        checkAvailability();
    });

    checkout.addEventListener('change', function() {
        console.log('Checkout date changed:', this.value);
        checkAvailability();
    });

    room_quantity.addEventListener('change', function() {
        console.log('Room quantity changed:', this.value);
        checkAvailability();
    });

    // Initial check if dates are set
    if (checkin.value && checkout.value && room_quantity.value) {
        console.log('Initial check - Dates and quantity are set');
        console.log('Checkin:', checkin.value);
        console.log('Checkout:', checkout.value);
        console.log('Quantity:', room_quantity.value);
        checkAvailability();
    }

    // Add this after your existing JavaScript
    document.addEventListener('DOMContentLoaded', function() {
        // Verify availability_message element exists
        const availabilityMessage = document.getElementById('availability_message');
        if (!availabilityMessage) {
            console.error('availability_message element not found!');
        } else {
            console.log('availability_message element found:', availabilityMessage);
        }
    });
  </script>

  <?php
    // function query($query, $params, $types) {
    //   $pdo = new PDO('mysql:host=localhost;dbname=vinhhotel', 'root', '');
    //   $stmt = $pdo->prepare($query);
    //   $stmt->execute($params);
    //   return $stmt->fetchAll(PDO::FETCH_ASSOC);
    // }

    // // Lấy số lượng phòng còn lại từ cơ sở dữ liệu
    // $q_quantity = "SELECT `quantity` FROM `rooms` WHERE `id` = ?";
    // $result = query($q_quantity, [$_SESSION['room']['id']], 'iiiiiiiii');
    // $remaining_quantity = $result[0]['quantity'];

    // echo $remaining_quantity;
    // if ($remaining_quantity == 0) {
    //   // Hiển thị thông báo đã hết phòng
    //   // Thêm lớp CSS mới vào nút đặt phòng
    //   echo '<script>document.getElementById("book-now").classList.add("button-disabled");</script>';
    //   echo '<script>document.getElementById("pay_info").innerHTML = "Đã hết phòng, vui lòng chọn phòng khác!!!";</script>';
    //   // echo "<script>let booking_form = document.getElementById('booking_form');booking_form.elements['pay_now'].setAttribute('disabled', true);</script>";
    // }

    // if ($remaining_quantity > 8) {
    //   // Hiển thị thông báo đã hết phòng
    //   echo "Đã hết phòng";
    //   // Thêm lớp CSS mới vào nút đặt phòng và disable nút đó
    //   echo "<script>let booking_form = document.getElementById('booking_form');booking_form.elements['pay_now'].setAttribute('disabled', true);booking_form.elements['pay_now'].style.opacity = '0.5';</script>";
    // } else {
    //   // Xóa lớp CSS và enable nút đặt phòng
    //   echo "<script>let booking_form = document.getElementById('booking_form');booking_form.elements['pay_now'].removeAttribute('disabled');booking_form.elements['pay_now'].style.opacity = '1';</script>";
    // }
    
  ?>

  <?php
  if(isset($_POST['book_room'])) {
    try {
        $frm_data = filteration($_POST);
        
        // Validate required fields
        $required_fields = ['room_id', 'checkin', 'checkout', 'room_quantity', 'payment_method', 'price'];
        foreach ($required_fields as $field) {
            if (!isset($frm_data[$field]) || empty($frm_data[$field])) {
                throw new Exception("Missing required field: " . $field);
            }
        }

        // Validate dates kiểm tra ngày 
        $checkin = new DateTime($frm_data['checkin']);
        $checkout = new DateTime($frm_data['checkout']);
        $today = new DateTime();

        if($checkin < $today) {
            throw new Exception("Ngày nhận phòng không thể là ngày trong quá khứ!");
        }

        if($checkout <= $checkin) {
            throw new Exception("Ngày trả phòng phải sau ngày nhận phòng!");
        }

        // Check availability kiểm tra phòng còn trống -> trả về một mảng JSON với status và message
        $availability = check_booking_availability(
            $frm_data['room_id'],
            $frm_data['checkin'],
            $frm_data['checkout'],
            $frm_data['room_quantity']
        );

        if($availability['status'] !== 'available') {
            throw new Exception($availability['message']);
        }

        // Calculate total price
        $interval = $checkin->diff($checkout);
        $days = $interval->days;
        $total_pay = $frm_data['price'] * $frm_data['room_quantity'] * $days;

        if($total_pay <= 0) {
            throw new Exception("Số tiền thanh toán không hợp lệ");
        }

        // Generate unique order ID
        $order_id = 'ORD_' . $_SESSION['uId'] . random_int(11111, 99999);

        // Save booking data in session
        $_SESSION['booking'] = [
            'room_id' => $frm_data['room_id'],
            'check_in' => $checkin->format('Y-m-d'),
            'check_out' => $checkout->format('Y-m-d'),
            'room_quantity' => $frm_data['room_quantity'],
            'order_id' => $order_id,
            'total_pay' => $total_pay
        ];

        // Process payment based on method
        switch($frm_data['payment_method']) {
            case 'vnpay':
                $_SESSION['payment_data'] = [
                    'order_id' => $order_id,
                    'amount' => $total_pay,
                    'payment_method' => 'vnpay'
                ];
                header('Location: thanhtoan/process_payment.php');
                exit;

            case 'momo':
                $_SESSION['payment_data'] = [
                    'order_id' => $order_id,
                    'amount' => $total_pay,
                    'payment_method' => 'momo'
                ];
                header('Location: thanhtoan/process_payment.php');
                exit;

            case 'counter':
                // Start transaction
                mysqli_begin_transaction($con);
                
                try {
                    // Insert booking order
                    $query = "INSERT INTO booking_order (user_id, room_id, check_in, check_out, 
                                arrival, booking_status, order_id, room_quantity) 
                             VALUES (?, ?, ?, ?, 0, 'Chờ Thanh Toán', ?, ?)";
                    
                    $values = [
                        $_SESSION['uId'],
                        $frm_data['room_id'],
                        $checkin->format('Y-m-d'),
                        $checkout->format('Y-m-d'),
                        $order_id,
                        $frm_data['room_quantity']
                    ];
                    
                    $stmt = mysqli_prepare($con, $query);
                    mysqli_stmt_bind_param($stmt, 'iisssi', ...$values);
                    
                    if (!mysqli_stmt_execute($stmt)) {
                        throw new Exception("Không thể tạo đơn đặt phòng");
                    }
                    
                    $booking_id = mysqli_insert_id($con);

                    // Insert booking details
                    $detail_query = "INSERT INTO booking_details (booking_id, room_name, price, 
                                    total_pay, user_name, phonenum, address, room_quantity) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                    
                    $detail_values = [
                        $booking_id,
                        $room_data['name'],
                        $room_data['price'],
                        $total_pay,
                        $user_data['name'],
                        $user_data['phonenum'],
                        $user_data['address'],
                        $frm_data['room_quantity']
                    ];
                    
                    $detail_stmt = mysqli_prepare($con, $detail_query);
                    mysqli_stmt_bind_param($detail_stmt, 'isiisssi', ...$detail_values);
                    
                    if (!mysqli_stmt_execute($detail_stmt)) {
                        throw new Exception("Không thể lưu chi tiết đặt phòng");
                    }

                    // Update room availability
                    updateRoomAvailability(
                        $frm_data['room_id'],
                        $checkin->format('Y-m-d'),
                        $checkout->format('Y-m-d'),
                        $frm_data['room_quantity'],
                        'add'
                    );

                    // Commit transaction
                    mysqli_commit($con);
                    
                    echo "<script>
                        alert('Đặt phòng thành công! Vui lòng thanh toán tại quầy.');
                        window.location.href='booking.php';
                    </script>";
                    
                } catch (Exception $e) {
                    mysqli_rollback($con);
                    throw new Exception("Lỗi khi xử lý đặt phòng: " . $e->getMessage());
                }
                break;

            default:
                throw new Exception("Phương thức thanh toán không hợp lệ!");
        }

    } catch(Exception $e) {
        echo "<script>alert('" . $e->getMessage() . "');</script>";
    }
  }
  ?>

</body>

</html>