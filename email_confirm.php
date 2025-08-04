<?php 
require('admin/inc/db_config.php');
require('admin/inc/essentials.php');
date_default_timezone_set('Asia/Ho_Chi_Minh');


$message = "Liên kết không hợp lệ!";
if (isset($_GET['type']) && $_GET['type'] === 'email_confirmation') {
    $data = filteration($_GET);
    $email = $data['email'] ?? '';
    $token = $data['token'] ?? '';

    $query = select(
        "SELECT * FROM `user_cred` WHERE `email` = ? AND `token` = ? LIMIT 1",
        [$email, $token],
        "ss"
    );

    if (mysqli_num_rows($query) === 1) {
        $fetch = mysqli_fetch_assoc($query);

        if ($fetch['is_verified'] == 1) {
            $message = "Tài khoản của bạn đã được xác minh trước đó.";
        } else {
            $update = update(
                "UPDATE `user_cred` SET `is_verified` = ? WHERE `id` = ?",
                [1, $fetch['id']],
                "ii"
            );
            $message = $update
                ? "Tài khoản của bạn đã được xác minh thành công."
                : "Có lỗi xảy ra. Vui lòng thử lại sau.";
        }
    } else {
        $message = "Liên kết không hợp lệ hoặc đã hết hạn.";
    }
}

// Hiển thị thông báo rồi chuyển về index.php
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Xác minh email</title>
</head>
<body>
    <script>
        alert("<?= addslashes($message) ?>");
        window.location.href = "index.php";
    </script>
</body>
</html>
