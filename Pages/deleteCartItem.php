<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: logIn.html");
    exit();
}

require '../plus/connect.php';

if (isset($_GET['id'])) {
    $cart_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];

    // Đảm bảo chỉ xóa món của chính người dùng
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();

    // Xóa xong quay lại giỏ hàng
    header("Location: shoppingCart.php");
    exit();
} else {
    echo "Thiếu ID món trong giỏ hàng.";
}
?>
