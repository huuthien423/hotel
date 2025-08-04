<?php

require('../admin/inc/db_config.php'); // gọi file db_config.php để sử dụng các biến kết nối đến database
require('../admin/inc/essentials.php'); // gọi file essential.php để sử dụng các hàm trong đó

require('../vendor/autoload.php');
require('../vendor/phpmailer/src/PHPMailer.php');
require('../vendor/phpmailer/src/Exception.php');
require('../vendor/phpmailer/src/SMTP.php');

date_default_timezone_set('Asia/Ho_Chi_Minh');


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

//function send_mail($email, $name, $token) {
function send_mail($email, $token,$type) {
    
    if($type === "email_confirmation")
    {
        // $page = "index.php";
        $page = "email_confirm.php";
        $subject = "Account Verification Link Hotel TH";
        $body = "Xác minh tài khoản";
    }
    else if ($type === "account_recovery")
    {
        $page = "index.php";
        $subject = "Account Reset Link Hotel TH";
        $body = "Đặt lại Mật khẩu của tài khoản";
    }
    else {
        throw new Exception("Unknown mail type: $type");
    }
    
    
    $mail = new PHPMailer(true);

    try {
        // Cấu hình SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'huuthien423@gmail.com';
        $mail->Password   = 'dmlb yzco wfqs eewv';  // App password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('huuthien423@gmail.com', 'Hotel TH');
        $mail->addAddress($email);  
        // $mail->addAddress($email, $name);  

        $mail->isHTML(true);
        $mail->Subject = $subject;
        
        $mail->Body = "
        Bạn vừa yêu cầu: <strong>$subject</strong><br><br>
        Vui lòng nhấn vào liên kết bên dưới:<br> 
        <a href='" . SITE_URL . "$page?type=$type&email=$email&token=$token'>
            BẤM VÀO ĐÂY
        </a>
        ";

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Mail Error: " . $mail->ErrorInfo);
        return false;
    }
}

if (isset($_POST['register'])) {
    // Lọc dữ liệu
    $data = filteration($_POST);

    // Kiểm tra password
    if ($data['pass'] !== $data['cpass']) {
        echo 'pass_mismatch';
        exit;
    }

    // Kiểm tra tồn tại email hoặc điện thoại
    $u_exist = select(
        "SELECT * FROM `user_cred` WHERE `email` = ? OR `phonenum` = ? LIMIT 1",
        [$data['email'], $data['phonenum']],
        "ss"
    );

    if (mysqli_num_rows($u_exist) > 0) {
        $u = mysqli_fetch_assoc($u_exist);
        echo ($u['email'] === $data['email']) ? 'email_already' : 'phone_already';
        exit;
    }

    // Tạo token và gửi mail xác thực
    $token = bin2hex(random_bytes(16));
    if (!send_mail($data['email'], $token, "email_confirmation")) {
        echo 'mail_failed';
        exit;
    }

    // Xử lý upload ảnh
    $img = uploadUserImage($_FILES['profile']);
    if ($img === 'inv_img') {
        echo 'inv_img';
        exit;
    }

    // Hash password và insert
    $enc_pass = password_hash($data['pass'], PASSWORD_BCRYPT);
    $query = "INSERT INTO `user_cred`
      (`name`, `email`, `address`, `phonenum`, `pincode`, `dob`, `profile`, `password`, `token`)
      VALUES (?,?,?,?,?,?,?,?,?)";
    $values = [
        $data['name'], $data['email'], $data['address'],
        $data['phonenum'], $data['pincode'], $data['dob'],
        $img, $enc_pass, $token
    ];

    if (insert($query, $values, 'sssssssss')) {
        echo 'success';
    } else {
        echo 'ins_failed';
    }
    exit;
}


if (isset($_POST['login'])) {
  $data = filteration($_POST);

  $u_exist = select(
    "SELECT * FROM `user_cred` WHERE `email`=? OR `phonenum`=? LIMIT 1",
    [$data['email_mob'], $data['email_mob']],
    "ss"
  );

  if (mysqli_num_rows($u_exist) == 0) {
    echo 'inv_email_mob';
  } else {
    $u_fetch = mysqli_fetch_assoc($u_exist);
    if ($u_fetch['is_verified'] == 0) {
      echo 'not_verified';
    } else if ($u_fetch['status'] == 0) {
      echo 'inactive';
    } else if (!password_verify($data['pass'], $u_fetch['password'])) {
      echo 'invalid_pass';
    } else {
      session_start();
      $_SESSION['login'] = true;
      $_SESSION['uId'] = $u_fetch['id'];
      $_SESSION['uName'] = $u_fetch['name'];
      $_SESSION['uPic'] = $u_fetch['profile'];
      $_SESSION['uPhone'] = $u_fetch['phonenum'];
      echo 1;
    }
  }
}


if (isset($_POST['forgot_pass'])) {
  $data = filteration($_POST);

  $u_exist = select("SELECT * FROM `user_cred` WHERE `email`=? LIMIT 1", [$data['email']], "s");

  if (mysqli_num_rows($u_exist) == 0) {
    echo 'inv_email';
  } else {
    $u_fetch = mysqli_fetch_assoc($u_exist);
    if ($u_fetch['is_verified'] == 0) {
      echo 'not_verified';
    } else if ($u_fetch['status'] == 0) {
      echo 'inactive';
    } else {
      // send reset link to email
      $token = bin2hex(random_bytes(16));

      if (!send_mail($data['email'], $token, 'account_recovery')) {
        echo 'mail_failed';
      } else {
        $date = date("Y-m-d");

        $query = mysqli_query($con, "UPDATE `user_cred` SET `token`='$token', `t_expire`='$date' 
            WHERE `id`='$u_fetch[id]'");

        if ($query) {
          echo 1;
        } else {
          echo 'upd_failed';
        }
      }
    }
  }
}

if (isset($_POST['recover_user'])) {
  $data = filteration($_POST);

  $enc_pass = password_hash($data['pass'], PASSWORD_BCRYPT);

  $query = "UPDATE `user_cred` SET `password`=?, `token`=?, `t_expire`=? 
      WHERE `email`=? AND `token`=?";

  $values = [$enc_pass, null, null, $data['email'], $data['token']];

  if (update($query, $values, 'sssss')) {
    echo 1;
  } else {
    echo 'failed';
  }
}
