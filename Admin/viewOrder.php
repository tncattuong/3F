<?php
session_start();
include('../plus/connect.php');

if (!isset($_GET['id'])) {
    echo "Thiếu ID đơn hàng!";
    exit();
}

$orderId = intval($_GET['id']);

// Lấy thông tin đơn hàng
$order_sql = "SELECT orders.*, users.name AS customer_name, users.email 
              FROM orders 
              JOIN users ON orders.user_id = users.id 
              WHERE orders.id = $orderId";
$order_result = mysqli_query($conn, $order_sql);
if (mysqli_num_rows($order_result) == 0) {
    echo "Đơn hàng không tồn tại!";
    exit();
}
$order = mysqli_fetch_assoc($order_result);

// Lấy chi tiết món ăn
$items_sql = "SELECT products.name, order_items.quantity, order_items.price 
              FROM order_items 
              JOIN products ON order_items.product_id = products.id 
              WHERE order_items.order_id = $orderId";
$items_result = mysqli_query($conn, $items_sql);

include('../plus/headerAD.php');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết đơn hàng #<?= $orderId ?></title>
    <link rel="stylesheet" href="cssAD/orders.css">
</head>
<body>
<div class="container">
    <h1>Chi tiết đơn hàng #<?= $orderId ?></h1>
    <p><strong>Khách hàng:</strong> <?= htmlspecialchars($order['customer_name']) ?> (<?= $order['email'] ?>)</p>
    <p><strong>Ngày đặt:</strong> <?= $order['created_at'] ?></p>
    <p><strong>Trạng thái:</strong> <?= $order['status'] === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' ?></p>
    <p><strong>Tổng tiền:</strong> <?= number_format($order['total_price'], 0, ',', '.') ?> VNĐ</p>

    <h2>Danh sách món ăn</h2>
    <table class="order-table">
        <thead>
            <tr>
                <th>Tên Món</th>
                <th>Số Lượng</th>
                <th>Giá</th>
                <th>Thành Tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['price'], 0, ',', '.') ?> VNĐ</td>
                    <td><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> VNĐ</td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <br>
    <a href="orders.php" class="back-action" style="text-decoration: none">← Quay lại danh sách đơn hàng</a>
</div>
</body>
</html>

<?php
mysqli_close($conn);
?>
