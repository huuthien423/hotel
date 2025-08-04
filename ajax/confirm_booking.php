<?php
session_start();
require('../admin/inc/db_config.php');
require('../admin/inc/essentials.php');

header('Content-Type: application/json');

try {
    if(isset($_POST['check_availability'])) {
        $frm_data = filteration($_POST);
        
        // Validate required fields
        if(!isset($frm_data['check_in']) || !isset($frm_data['check_out']) || 
           !isset($frm_data['room_id']) || !isset($frm_data['room_quantity'])) {
            throw new Exception("Missing required fields");
        }

        $result = check_booking_availability(
            $frm_data['room_id'],
            $frm_data['check_in'],
            $frm_data['check_out'],
            $frm_data['room_quantity']
        );

        // Log the result for debugging
        error_log("Availability check result: " . print_r($result, true));
        
        echo json_encode($result);
    } else if(isset($_POST['book_room'])) {
        $frm_data = filteration($_POST);
        
        // Validate required fields
        $required_fields = ['room_id', 'checkin', 'checkout', 'room_quantity', 'payment_method'];
        foreach ($required_fields as $field) {
            if (!isset($frm_data[$field]) || empty($frm_data[$field])) {
                throw new Exception("Thiếu thông tin bắt buộc: $field");
            }
        }

        // Check availability first
        $availability = check_booking_availability(
            $frm_data['room_id'],
            $frm_data['checkin'],
            $frm_data['checkout'],
            $frm_data['room_quantity']
        );

        if($availability['status'] !== 'available') {
            throw new Exception($availability['message']);
        }

        // Generate unique order ID
        $order_id = 'ORD_' . $_SESSION['uId'] . '_' . random_int(11111, 99999);

        // Calculate total price
        $checkin = new DateTime($frm_data['checkin']);
        $checkout = new DateTime($frm_data['checkout']);
        $days = $checkout->diff($checkin)->days;
        $total_pay = $frm_data['price'] * $frm_data['room_quantity'] * $days;

        if ($frm_data['payment_method'] === 'counter') {
            // Start transaction
            mysqli_begin_transaction($con);
            
            try {
                // Insert booking order with "Chờ Xác Nhận" status
                $query = "INSERT INTO booking_order (user_id, room_id, check_in, check_out, 
                            arrival, booking_status, order_id, room_quantity) 
                         VALUES (?, ?, ?, ?, 0, 'Chờ Xác Nhận', ?, ?)";
                
                $values = [
                    $_SESSION['uId'],
                    $frm_data['room_id'],
                    $frm_data['checkin'],
                    $frm_data['checkout'],
                    $order_id,
                    $frm_data['room_quantity']
                ];
                
                $stmt = mysqli_prepare($con, $query);
                mysqli_stmt_bind_param($stmt, 'iisssi', ...$values);
                
                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception("Không thể tạo đơn đặt phòng");
                }
                
                $booking_id = mysqli_insert_id($con);

                // Get room details
                $room_res = select("SELECT * FROM `rooms` WHERE `id`=? LIMIT 1", [$frm_data['room_id']], 'i');
                $room_data = mysqli_fetch_assoc($room_res);

                // Get user details
                $user_res = select("SELECT * FROM `user_cred` WHERE `id`=? LIMIT 1", [$_SESSION['uId']], 'i');
                $user_data = mysqli_fetch_assoc($user_res);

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
                    $frm_data['checkin'],
                    $frm_data['checkout'],
                    $frm_data['room_quantity'],
                    'add'
                );

                // Commit transaction
                mysqli_commit($con);
                
                echo 'success';
                
            } catch (Exception $e) {
                mysqli_rollback($con);
                throw new Exception("Lỗi khi xử lý đặt phòng: " . $e->getMessage());
            }
        } else {
            // For other payment methods (vnpay, momo)
            $_SESSION['booking'] = [
                'room_id' => $frm_data['room_id'],
                'check_in' => $frm_data['checkin'],
                'check_out' => $frm_data['checkout'],
                'room_quantity' => $frm_data['room_quantity'],
                'order_id' => $order_id,
                'total_pay' => $total_pay
            ];

            echo 'success';
        }
    } else {
        throw new Exception("Invalid request");
    }
} catch(Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

// Update check_booking_availability function
function check_booking_availability($room_id, $check_in, $check_out, $room_quantity = 1) {
    global $con;
    
    // First check if room exists and has quantity > 0
    $room_query = "SELECT * FROM rooms WHERE id = ? AND status = 1 AND removed = 0";
    $stmt = mysqli_prepare($con, $room_query);
    mysqli_stmt_bind_param($stmt, 'i', $room_id);
    mysqli_stmt_execute($stmt);
    $room_result = mysqli_stmt_get_result($stmt);
    $room_data = mysqli_fetch_assoc($room_result);

    if (!$room_data) {
        return [
            'status' => 'error',
            'message' => 'Không tìm thấy thông tin phòng'
        ];
    }

    // Convert dates to proper format
    $check_in = date('Y-m-d', strtotime($check_in));
    $check_out = date('Y-m-d', strtotime($check_out));
    $current_date = date('Y-m-d');

    // Validate dates
    if (strtotime($check_in) < strtotime(date('Y-m-d'))) {
        return [
            'status' => 'error',
            'message' => 'Ngày nhận phòng không thể là ngày trong quá khứ'
        ];
    }

    if (strtotime($check_out) <= strtotime($check_in)) {
        return [
            'status' => 'error',
            'message' => 'Ngày trả phòng phải sau ngày nhận phòng'
        ];
    }

    // Check availability for each date in the range
    $current_date = new DateTime($check_in);
    $end_date = new DateTime($check_out);
    $unavailable_dates = [];
    $min_available = $room_data['quantity'];

    while ($current_date < $end_date) {
        $date = $current_date->format('Y-m-d');
        
        // Get booked quantity for this date
        $query = "SELECT COALESCE(SUM(room_quantity), 0) as booked 
                 FROM booking_order 
                 WHERE room_id = ? 
                 AND ? BETWEEN check_in AND DATE_SUB(check_out, INTERVAL 1 DAY)
                 AND booking_status NOT IN ('Đã Huỷ', 'Đã Trả Phòng')";
        
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, 'is', $room_id, $date);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);
        
        $available_on_date = $room_data['quantity'] - $row['booked'];
        
        if ($available_on_date < $room_quantity) {
            $unavailable_dates[] = [
                'date' => $date,
                'available' => $available_on_date
            ];
        }
        
        $min_available = min($min_available, $available_on_date);
        $current_date->modify('+1 day');
    }

    // If we have enough rooms available for all dates
    if (empty($unavailable_dates)) {
        return [
            'status' => 'available',
            'available_rooms' => $min_available,
            'message' => sprintf(
                "Có %d phòng trống cho khoảng thời gian này",
                $min_available
            )
        ];
    }

    // If some dates don't have enough rooms, group consecutive dates
    $date_ranges = [];
    $range_start = null;
    $range_end = null;
    $current_available = null;

    foreach ($unavailable_dates as $i => $date_info) {
        if ($range_start === null) {
            $range_start = $date_info['date'];
            $range_end = $date_info['date'];
            $current_available = $date_info['available'];
        } else {
            $prev_date = date('Y-m-d', strtotime($range_end . ' +1 day'));
            if ($date_info['date'] === $prev_date && $date_info['available'] === $current_available) {
                $range_end = $date_info['date'];
            } else {
                $date_ranges[] = [
                    'start' => $range_start,
                    'end' => $range_end,
                    'available' => $current_available
                ];
                $range_start = $date_info['date'];
                $range_end = $date_info['date'];
                $current_available = $date_info['available'];
            }
        }
    }

    // Add the last range
    if ($range_start !== null) {
        $date_ranges[] = [
            'start' => $range_start,
            'end' => $range_end,
            'available' => $current_available
        ];
    }

    // Format the message with date ranges
    $message = "Không đủ phòng trống trong khoảng thời gian yêu cầu.\n";
    foreach ($date_ranges as $range) {
        $start_formatted = date('d/m/Y', strtotime($range['start']));
        $end_formatted = date('d/m/Y', strtotime($range['end']));
        
        if ($start_formatted === $end_formatted) {
            $message .= sprintf("Ngày %s: còn %d phòng\n", 
                $start_formatted, $range['available']);
        } else {
            $message .= sprintf("Từ %s đến %s: còn %d phòng\n", 
                $start_formatted, $end_formatted, $range['available']);
        }
    }

    return [
        'status' => 'unavailable',
        'available_rooms' => $min_available,
        'message' => rtrim($message), // Remove trailing newline
        'date_ranges' => $date_ranges
    ];
}
?>