<?php
session_start();
include('../plus/connect.php');

// Lấy tất cả đơn hàng có trạng thái "pending"
$result = mysqli_query($conn, "SELECT id FROM orders WHERE status = 'pending'");

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $orderId = intval($row['id']);

        // Xóa thanh toán liên quan
        mysqli_query($conn, "DELETE FROM payments WHERE order_id = $orderId");

        // Xóa chi tiết đơn hàng
        mysqli_query($conn, "DELETE FROM order_items WHERE order_id = $orderId");

        // Xóa đơn hàng chính
        mysqli_query($conn, "DELETE FROM orders WHERE id = $orderId");
    }
}

// Chuyển hướng về danh sách đơn hàng sau khi xóa
header("Location: orders.php?deleted=all_pending");
exit();
?>
    