<?php
session_start();
include('../plus/connect.php');

if (isset($_GET['id'])) {
    $productId = intval($_GET['id']);

    // Kiểm tra sản phẩm có tồn tại
    $check = mysqli_query($conn, "SELECT * FROM products WHERE id = $productId");
    if ($check && mysqli_num_rows($check) > 0) {
        // Xóa các bản ghi liên quan đến sản phẩm trước
        mysqli_query($conn, "DELETE FROM cart_items WHERE product_id = $productId");
        mysqli_query($conn, "DELETE FROM cart_items_cache WHERE product_id = $productId");
        mysqli_query($conn, "DELETE FROM order_items WHERE product_id = $productId");
        mysqli_query($conn, "DELETE FROM feedback WHERE product_id = $productId");

        // Xóa sản phẩm chính
        mysqli_query($conn, "DELETE FROM products WHERE id = $productId");
    }
}

header("Location: manaProduct.php");
exit();
?>
