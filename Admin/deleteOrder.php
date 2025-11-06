<?php
session_start();
include('../plus/connect.php');

if (isset($_GET['id'])) {
    $orderId = intval($_GET['id']);

    // Kiểm tra trạng thái đơn hàng trước khi xóa
    $check = mysqli_query($conn, "SELECT status FROM orders WHERE id = $orderId");
    if ($check && mysqli_num_rows($check) > 0) {
        $row = mysqli_fetch_assoc($check);
        if ($row['status'] === 'pending') {
            // Xóa thanh toán liên quan đến đơn hàng
            mysqli_query($conn, "DELETE FROM payments WHERE order_id = $orderId");
            
            // Xóa chi tiết đơn hàng
            mysqli_query($conn, "DELETE FROM order_items WHERE order_id = $orderId");

            // Xóa đơn hàng chính
            mysqli_query($conn, "DELETE FROM orders WHERE id = $orderId");
        }
    }
}

header("Location: orders.php");
exit();
?>
