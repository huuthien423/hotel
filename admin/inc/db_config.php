<?php 

  $hname = 'localhost';
  $uname = 'root';
  $pass = '';
  $db = 'ql_ks';

  $con = mysqli_connect($hname,$uname,$pass,$db);

  if(!$con){
    die("Cannot Connect to Database".mysqli_connect_error());
  }

  // Create room_availability table if not exists
  $create_table = "CREATE TABLE IF NOT EXISTS room_availability (
    id INT PRIMARY KEY AUTO_INCREMENT,
    room_id INT NOT NULL,
    date DATE NOT NULL,
    booked_quantity INT NOT NULL DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY room_date (room_id, date)
  )";
  
  mysqli_query($con, $create_table);

  if(!function_exists('updateRoomAvailability')) {
    function updateRoomAvailability($room_id, $check_in, $check_out, $quantity, $operation = 'add') {
      global $con;
      
      // Convert dates to proper format
      $check_in = date('Y-m-d', strtotime($check_in));
      $check_out = date('Y-m-d', strtotime($check_out));
      
      // Get all dates between check_in and check_out
      $current_date = new DateTime($check_in);
      $end_date = new DateTime($check_out);
      
      while ($current_date < $end_date) {
        $date = $current_date->format('Y-m-d');
        
        if ($operation === 'add') {
          // Add booking - increase booked quantity
          $query = "INSERT INTO room_availability (room_id, date, booked_quantity) 
                   VALUES (?, ?, ?) 
                   ON DUPLICATE KEY UPDATE 
                   booked_quantity = booked_quantity + ?";
        } else {
          // Cancel booking - decrease booked quantity
          $query = "UPDATE room_availability 
                   SET booked_quantity = GREATEST(0, booked_quantity - ?) 
                   WHERE room_id = ? AND date = ?";
        }
        
        $stmt = mysqli_prepare($con, $query);
        
        if ($operation === 'add') {
          mysqli_stmt_bind_param($stmt, 'isii', $room_id, $date, $quantity, $quantity);
        } else {
          mysqli_stmt_bind_param($stmt, 'iis', $quantity, $room_id, $date);
        }
        
        mysqli_stmt_execute($stmt);
        $current_date->modify('+1 day');
      }
    }
  }

// Kiểm tra phòng còn trống từng ngày
  if(!function_exists('getRoomAvailability')) {
    function getRoomAvailability($room_id, $date) {
      global $con;
      
      // Get room total quantity
      $room_q = "SELECT quantity FROM rooms WHERE id = ?";
      $stmt = mysqli_prepare($con, $room_q);
      mysqli_stmt_bind_param($stmt, 'i', $room_id);
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);
      $room = mysqli_fetch_assoc($result);
      $total_quantity = $room['quantity'];
      
      // Get booked quantity for specific date
      // Lấy số lượng đã đặt cho ngày cụ thể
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
      
      return [
        'total' => $total_quantity,
        'booked' => $row['booked'],
        'available' => $total_quantity - $row['booked']
      ];
    }
  }

  // Lọc ngày không đủ phòng +Gợi ý ngày thay thế
  if(!function_exists('check_booking_availability')) {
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
      // Kiểm tra từng ngày trong phạm vi
      $current_date = new DateTime($check_in);
      $end_date = new DateTime($check_out);
      $available = true;
      $min_available = $total_quantity;
      $unavailable_dates = [];

      while ($current_date < $end_date) {
        $date = $current_date->format('Y-m-d');
        
        // Get availability for this date
        // Nhận thông tin về tình trạng phòng trống cho ngày này
        $availability = getRoomAvailability($room_id, $date);
        
        if ($availability['available'] < $room_quantity) {
          $available = false;
          $unavailable_dates[] = [
            'date' => $date,
            'available' => $availability['available']
          ];
        }
        $min_available = min($min_available, $availability['available']);
        
        $current_date->modify('+1 day');
      }

      // Find alternative dates if current dates are not available
      // Tìm ngày thay thế nếu ngày hiện tại không có sẵn
      $alternative_dates = [];
      if (!$available) {
        // Look for next available dates
        $start = new DateTime($check_out);
        $end = clone $start;
        $end->modify('+30 days'); // Look ahead 30 days
        
        $potential_start = clone $start;
        while ($potential_start < $end) {
          $is_available = true;
          $check_end = clone $potential_start;
          $check_end->modify('+' . $end_date->diff($current_date)->days . ' days');
          
          $check_date = clone $potential_start;
          while ($check_date < $check_end) {
            $availability = getRoomAvailability($room_id, $check_date->format('Y-m-d'));
            if ($availability['available'] < $room_quantity) {
              $is_available = false;
              break;
            }
            $check_date->modify('+1 day');
          }
          
          if ($is_available) {
            $alternative_dates[] = [
              'check_in' => $potential_start->format('Y-m-d'),
              'check_out' => $check_end->format('Y-m-d'),
              'available' => $min_available
            ];
            break;
          }
          
          $potential_start->modify('+1 day');
        }
      }

      return [
        'status' => $available ? 'available' : 'unavailable',
        'available_rooms' => $min_available,
        'message' => $available ? 
          "Có $min_available phòng trống cho khoảng thời gian này" : 
          "Chỉ còn $min_available phòng trống cho khoảng thời gian này.\nVui lòng chọn số lượng phòng ít hơn hoặc chọn ngày khác.",
        'unavailable_dates' => $unavailable_dates,
        'alternative_dates' => $alternative_dates
      ];
    }
  }

  if(!function_exists('filteration')) {
    function filteration($data){
      foreach($data as $key => $value){
        $value = trim($value);
        $value = stripslashes($value);
        $value = strip_tags($value);
        $value = htmlspecialchars($value);
        $data[$key] = $value;
      }
      return $data;
    }
  }

  if(!function_exists('selectAll')) {
    function selectAll($table)
    {
      $con = $GLOBALS['con'];
      $res = mysqli_query($con,"SELECT * FROM $table");
      return $res;
    }
  }

  if(!function_exists('select')) {
    function select($sql,$values,$datatypes)
    {
      $con = $GLOBALS['con'];
      if($stmt = mysqli_prepare($con,$sql))
      {
        mysqli_stmt_bind_param($stmt,$datatypes,...$values);
        if(mysqli_stmt_execute($stmt)){
          $res = mysqli_stmt_get_result($stmt);
          mysqli_stmt_close($stmt);
          return $res;
        }
        else{
          mysqli_stmt_close($stmt);
          die("Query cannot be executed - Select");
        }
      }
      else{
        die("Query cannot be prepared - Select");
      }
    }
  }

  if(!function_exists('update')) {
    function update($sql,$values,$datatypes)
    {
      $con = $GLOBALS['con'];
      if($stmt = mysqli_prepare($con,$sql))
      {
        mysqli_stmt_bind_param($stmt,$datatypes,...$values);
        if(mysqli_stmt_execute($stmt)){
          $res = mysqli_stmt_affected_rows($stmt);
          mysqli_stmt_close($stmt);
          return $res;
        }
        else{
          mysqli_stmt_close($stmt);
          die("Query cannot be executed - Update");
        }
      }
      else{
        die("Query cannot be prepared - Update");
      }
    }
  }

  if(!function_exists('insert')) {
    function insert($sql,$values,$datatypes)
    {
      $con = $GLOBALS['con'];
      if($stmt = mysqli_prepare($con,$sql))
      {
        mysqli_stmt_bind_param($stmt,$datatypes,...$values);
        if(mysqli_stmt_execute($stmt)){
          $res = mysqli_stmt_affected_rows($stmt);
          mysqli_stmt_close($stmt);
          return $res;
        }
        else{
          mysqli_stmt_close($stmt);
          die("Query cannot be executed - Insert");
        }
      }
      else{
        die("Query cannot be prepared - Insert");
      }
    }
  }

  if(!function_exists('delete')) {
    function delete($sql,$values,$datatypes)
    {
      $con = $GLOBALS['con'];
      if($stmt = mysqli_prepare($con,$sql))
      {
        mysqli_stmt_bind_param($stmt,$datatypes,...$values);
        if(mysqli_stmt_execute($stmt)){
          $res = mysqli_stmt_affected_rows($stmt);
          mysqli_stmt_close($stmt);
          return $res;
        }
        else{
          mysqli_stmt_close($stmt);
          die("Query cannot be executed - Delete");
        }
      }
      else{
        die("Query cannot be prepared - Delete");
      }
    }
  }

?>