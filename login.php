<?php
session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$success = false;
$message = "";

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $success = true;
        $_SESSION['username'] = $username;
        $message = "Đăng nhập thành công!";
    } else {
        $message = "Sai mật khẩu!";
    }
} else {
    $message = "Tài khoản không tồn tại!";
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
            <a href="welcome.php" class="btn">Tiếp tục</a>
        <?php else: ?>
            <a href="login.html" class="btn">Thử lại</a>
        <?php endif; ?>

    </div>
</div>

</body>
</html>