<?php
session_start();
include('../plus/connect.php');

if (!isset($_GET['id'])) {
    echo "Thiếu ID đơn hàng!";
    exit();
}

$orderId = intval($_GET['id']);

// Lấy thông tin đơn hàng và khách hàng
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
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa đơn đơn hàng #<?= $orderId ?></title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            padding: 40px;
        }
        h1, h2 {
            text-align: center;
        }
        .info {
            margin-bottom: 20px;
        }
        .info p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: left;
        }
        tfoot td {
            font-weight: bold;
        }
        .print-btn {
            margin-top: 20px;
            text-align: center;
        }
        @media print {
            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>

    <h1>HÓA ĐƠN ĐƠN HÀNG</h1>
    <h2>#<?= $orderId ?></h2>

    <div class="info">
        <p><strong>Khách hàng:</strong> <?= htmlspecialchars($order['customer_name']) ?> (<?= $order['email'] ?>)</p>
        <p><strong>Ngày đặt:</strong> <?= $order['created_at'] ?></p>
        <p><strong>Trạng thái:</strong> <?= $order['status'] === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán' ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tên món</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $total = 0;
            while ($item = mysqli_fetch_assoc($items_result)):
                $lineTotal = $item['price'] * $item['quantity'];
                $total += $lineTotal;
            ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($item['price'], 0, ',', '.') ?> VNĐ</td>
                    <td><?= number_format($lineTotal, 0, ',', '.') ?> VNĐ</td>
                </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Tổng cộng</td>
                <td><?= number_format($total, 0, ',', '.') ?> VNĐ</td>
            </tr>
        </tfoot>
    </table>

    <div class="print-btn">
        <button onclick="window.print()">🖨 In Hóa Đơn</button>
        <br><br>
        <a href="orders.php" style="text-decoration: none">← Quay lại danh sách đơn hàng</a>
    </div>

</body>
</html>
