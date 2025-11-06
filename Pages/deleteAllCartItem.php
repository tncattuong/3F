<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: logIn.html");
    exit();
}

require '../plus/connect.php';
$user_id = $_SESSION['user_id'];

// Xóa toàn bộ món trong giỏ hàng của người dùng
$stmt = $conn->prepare("DELETE FROM cart_items WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

header("Location: shoppingCart.php");
exit();
?>
