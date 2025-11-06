<?php
session_start();
session_unset();
session_destroy();

// Xóa cookie nếu có
setcookie('remember_email', '', time() - 3600, "/");
setcookie('remember_password', '', time() - 3600, "/");

header("Location: ../Pages/home.php");
exit;
?>
