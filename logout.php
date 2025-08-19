<?php
session_start();

// Lưu thông tin user trước khi xóa session
$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? null;

// Xóa tất cả session data
session_destroy();

// Tạo session mới để hiển thị thông báo
session_start();
$_SESSION['logout_success'] = 'Logged out successfully! Goodbye ' . $user_name . '!';

// Redirect về trang chủ
header('Location: index.php');
exit;
?>

