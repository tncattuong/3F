<?php
session_start();
require '../plus/connect.php';

$back_link = $_SESSION['checkout_back'];

if (!isset($_SESSION['user_id'])) {
    header("Location: ../log/logIn.html");
    exit();
}

$total = 0;
$user_id = $_SESSION['user_id'];

// Lấy thông tin người dùng
$user_stmt = $conn->prepare("SELECT name, phone, address FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result()->fetch_assoc();
$name = $user_result['name'] ?? '';
$phone = $user_result['phone'] ?? '';
$address = $user_result['address'] ?? '';

// Lấy thông tin sản phẩm từ cart_items_cache
$sql = "SELECT p.id AS product_id, p.name, p.price, c.quantity FROM cart_items_cache c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<script>alert('Không có sản phẩm trong giỏ hàng.'); window.location='$back_link';</script>";
    exit();
}

while ($row = $result->fetch_assoc()) {
    $subtotal = $row['price'] * $row['quantity'];
    $total += $subtotal;
    $items[] = [
        'product_id' => $row['product_id'],
        'name' => $row['name'],
        'price' => $row['price'],
        'quantity' => $row['quantity'],
        'subtotal' => $subtotal
    ];
}

// Xử lý hủy đơn hàng
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['cancel_order'])) {
    $payment_status = 'failed';
    $payment_method = $_POST['payment_method'];
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $update_stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
    $update_stmt->bind_param("sssi", $name, $phone, $address, $user_id);
    $update_stmt->execute();

    $stmt = $conn->prepare("INSERT INTO orders (user_id, status, total_price) VALUES (?, 'cancelled', ?)");
    $stmt->bind_param("id", $user_id, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    foreach ($items as $item) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt->execute();
    }

    $stmt = $conn->prepare("INSERT INTO payments (order_id, method, status) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $order_id, $payment_method, $payment_status);
    $stmt->execute();

    $conn->query("DELETE FROM cart_items_cache WHERE user_id = $user_id");

    echo "<script>alert('Đơn hàng đã được hủy. Quay về trang trước!'); window.location='$back_link';</script>";
    exit();
}

// Xử lý đặt hàng
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_order'])) {
    $payment_method = $_POST['payment_method'];
    $payment_status = 'success';
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    $update_stmt = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
    $update_stmt->bind_param("sssi", $name, $phone, $address, $user_id);
    $update_stmt->execute();

    $stmt = $conn->prepare("INSERT INTO orders (user_id, status, total_price) VALUES (?, 'pending', ?)");
    $stmt->bind_param("id", $user_id, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    foreach ($items as $item) {
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        $stmt->execute();
    }

    if (!($back_link=="menu.php")) {
        $stmt = $conn->prepare("SELECT product_id FROM cart_items_cache WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $product_ids = [];
        while ($row = $result->fetch_assoc()) {
            $product_ids[] = $row['product_id'];
        }

        if (!empty($product_ids)) {
            $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
            $types = str_repeat('i', count($product_ids));
            $delete_sql = "DELETE FROM cart_items WHERE user_id = ? AND product_id IN ($placeholders)";
            $stmt = $conn->prepare($delete_sql);
            $stmt->bind_param("i" . $types, $user_id, ...$product_ids);
            $stmt->execute();
        }
    }

    $conn->query("DELETE FROM cart_items_cache WHERE user_id = $user_id");

    $stmt = $conn->prepare("INSERT INTO payments (order_id, method, status) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $order_id, $payment_method, $payment_status);
    $stmt->execute();

    if ($payment_status === 'success') {
        $order_status = ($payment_method === 'cash') ? 'pending' : 'paid';
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $order_status, $order_id);
        $stmt->execute();
    }

    echo "<script>alert('Đặt hàng thành công! Quay về trang trước!'); window.location='$back_link';</script>";
    exit();
}
?>

<!-- Giao diện HTML -->
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán</title>
    <link rel="stylesheet" href="CSS/checkout.css">
</head>
<body>
<div class="container">
    <h2>Xác nhận đơn hàng</h2>

    <form method="post">
        <h3>Thông tin người nhận</h3>
        <label>Họ tên: <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required></label><br>
        <label>SĐT: <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>" required></label><br>
        <label>Địa chỉ: <textarea name="address" required><?= htmlspecialchars($address) ?></textarea></label><br>

        <!-- Khung bọc sản phẩm -->
        <h3>Sản phẩm</h3>
        <div class="order-summary">
            <ul>
                <?php foreach ($items as $item): ?>
                    <li><?= htmlspecialchars($item['name']) ?> x <?= $item['quantity'] ?> = <?= number_format($item['subtotal'], 0, ',', '.') ?> VNĐ</li>
                <?php endforeach; ?>
            </ul>
            <p><strong>Tổng cộng: <?= number_format($total, 0, ',', '.') ?> VNĐ</strong></p>
        </div>

        <!-- Khung bọc phương thức thanh toán -->
        <h3>Phương thức thanh toán</h3>
        <div class="payment-method">
            <select name="payment_method" required>
                <option value="cash">Tiền mặt</option>
                <option value="banking">Chuyển khoản</option>
            </select><br><br>
        </div>

        <!-- Nút quay lại -->
        <button type="submit" name="cancel_order" style="background-color: red; color: #fff; padding: 10px 20px; margin-bottom: 10px;">Quay lại</button><br>

        <!-- Nút xác nhận -->
        <button type="submit" name="confirm_order" style="background-color: #28a745; color: white; padding: 10px 20px;">Xác nhận đơn hàng</button>
    </form>
</div>
</body>
</html>
