<?php
session_start();
include('../plus/connect.php');

// Tự động xóa đơn hàng chưa thanh toán cũ hơn 7 ngày
$sql_auto_delete = "DELETE FROM orders WHERE created_at < NOW() - INTERVAL 7 DAY AND status = 'pending'";
mysqli_query($conn, $sql_auto_delete);

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");
    
    $delete_order = "DELETE FROM orders WHERE id = $delete_id";
    mysqli_query($conn, $delete_order);
    
    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
    
    header("Location: orders.php");
    exit();
}

// Lấy dữ liệu đơn hàng
$sql = "SELECT orders.id AS order_id, users.name AS customer_name, orders.created_at AS order_date, 
        orders.total_price, orders.status
        FROM orders
        JOIN users ON orders.user_id = users.id
        ORDER BY orders.id ASC";
$result = mysqli_query($conn, $sql);

// Tính tổng doanh thu và lưu đơn hàng
$totalRevenue = 0;
$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    if ($row['status'] === 'paid') {
        $totalRevenue += $row['total_price'];
    }
    $orders[] = $row;
}

$currentPage = 'orders.php';
include('../plus/headerAD.php');
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách đơn hàng</title>
    <link rel="stylesheet" href="cssAD/orders.css">
</head>
<body>

<div class="container">
    <h1>Danh sách đơn hàng</h1>

    <!-- Nút xóa tất cả đơn chưa thanh toán -->
    <form method="POST" action="deleteAllOrders.php">
        <button type="submit" class="delete-all-action"
            onclick="return confirm('Bạn có chắc chắn muốn xóa tất cả đơn hàng chưa thanh toán?')">
            Xóa Tất Cả
        </button>
    </form>

    <table class="order-table">
        <thead>
            <tr>
                <th>Số Thứ Tự</th>
                <th>Khách Hàng</th>
                <th>Ngày Đặt</th>
                <th>Tổng Tiền</th>
                <th>Trạng Thái</th>
                <th>Hành Động</th>
            </tr>
        </thead>
            <tbody>
                <?php if (count($orders) > 0): ?>
                    <?php foreach ($orders as $index => $row): ?>
                        <?php $status_text = $row['status'] === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán'; ?>
                        <tr>
                            <td><?= $index + 1 ?></td> <!-- STT -->
                            <td><?= htmlspecialchars($row['customer_name']) ?></td>
                            <td><?= $row['order_date'] ?></td>
                            <td><?= number_format($row['total_price'], 0, ',', '.') ?> VNĐ</td>
                            <td><?= $status_text ?></td>
                            <td>
                                <a href="viewOrder.php?id=<?= $row['order_id'] ?>" class="view-action">Xem</a>
                                | <a href="printOrder.php?id=<?= $row['order_id'] ?>" class="print-action">In</a>
                                <?php if ($row['status'] === 'pending'): ?>
                                    | <a href="orders.php?delete_id=<?= $row['order_id'] ?>" class="delete-action"
                                        onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng này?')">Xóa</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="no-orders">Không có đơn hàng nào!</td></tr>
                <?php endif; ?>
            </tbody>
    </table>

    <!-- Tổng doanh thu -->
    <div class="total-revenue">
        <h3>Tổng Doanh Thu (Đã thanh toán): <?= number_format($totalRevenue, 0, ',', '.') ?> VNĐ</h3>
    </div>
</div>

</body>
</html>

<?php mysqli_close($conn); ?>
