<?php
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $hashed_password);

$success = false;
$message = "";

if ($stmt->execute()) {
    $success = true;
    $message = "Đăng ký thành công!";
} else {
    $message = "Username đã tồn tại!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Thông báo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="message-page">
    <div class="message-box">
        
        <div class="icon <?php echo $success ? 'success' : 'error'; ?>">
            <?php echo $success ? '✔️' : '❌'; ?>
        </div>

        <h2 class="<?php echo $success ? 'success' : 'error'; ?>">
            <?php echo $success ? 'Thành công' : 'Thất bại'; ?>
        </h2>

        <p><?php echo $message; ?></p>

        <?php if ($success): ?>
            <a href="login.html" class="btn">Đăng nhập</a>
        <?php else: ?>
            <a href="register.html" class="btn">Thử lại</a>
        <?php endif; ?>

    </div>
</div>

</body>
</html>