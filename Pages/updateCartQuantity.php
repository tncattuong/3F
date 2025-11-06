<?php
session_start();
require '../plus/connect.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo "Bạn chưa đăng nhập.";
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['cart_id']) && isset($_POST['action'])) {
    $cart_id = intval($_POST['cart_id']);
    $action = $_POST['action'];

    $stmt = $conn->prepare("SELECT quantity FROM cart_items WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $cart_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $quantity = $row['quantity'];
        if ($action === 'increase') {
            $quantity++;
        } elseif ($action === 'decrease' && $quantity > 1) {
            $quantity--;
        }

        $update = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE id = ? AND user_id = ?");
        $update->bind_param("iii", $quantity, $cart_id, $user_id);
        if ($update->execute()) {
            echo $quantity;
        } else {
            http_response_code(500);
            echo "Lỗi cập nhật.";
        }
    } else {
        http_response_code(404);
        echo "Không tìm thấy sản phẩm.";
    }
} else {
    http_response_code(400);
    echo "Thiếu dữ liệu.";
}
