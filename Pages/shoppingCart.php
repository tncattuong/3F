<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../log/logIn.php");
    exit();
}

require '../plus/connect.php';
$user_id = $_SESSION['user_id'];

// Xử lý khi nhấn nút thanh toán các món đã chọn
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout_selected'])) {
    $selected_items = $_POST['selected_items'] ?? [];

    // Xóa cache cũ của người dùng
    $conn->query("DELETE FROM cart_items_cache WHERE user_id = $user_id");

    // Nếu có món được chọn
    if (!empty($selected_items)) {
        $placeholders = implode(',', array_fill(0, count($selected_items), '?'));
        $types = str_repeat('i', count($selected_items));
        $params = $selected_items;

        // Lấy số lượng các món đã chọn từ cart_items
        $query = "SELECT product_id, quantity FROM cart_items WHERE user_id = ? AND product_id IN ($placeholders)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i" . $types, $user_id, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();

        // Lưu vào cart_items_cache
        $insert_stmt = $conn->prepare("INSERT INTO cart_items_cache (user_id, product_id, quantity) VALUES (?, ?, ?)");
        while ($row = $result->fetch_assoc()) {
            $insert_stmt->bind_param("iii", $user_id, $row['product_id'], $row['quantity']);
            $insert_stmt->execute();
        }

        $_SESSION['checkout_back'] = "shoppingCart.php"; 
        header("Location: checkout.php");
        exit();
    } else {
        echo "<script>alert('Vui lòng chọn ít nhất một món để thanh toán.'); window.location='shoppingCart.php';</script>";
        exit();
    }
}

$sql = "SELECT ci.id AS cart_id, p.id AS product_id, p.name, p.price, p.image_url, ci.quantity 
        FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id 
        WHERE ci.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
    <link rel="stylesheet" href="CSS/styles.css">
    <link rel="stylesheet" href="CSS/cart.css">
    <script src="script/cart.js" defer></script>
</head>
<body>
<div class="container">
    <?php $currentPage = 'shoppingCart.php'; include '../plus/header.php'; ?>

    <main class="main">
        <div class="cart-header">
            <h2>🛒 Giỏ hàng của bạn</h2>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <?php $_SESSION['checkout_back'] = 'shoppingCart.php'; ?>
            <form action="shoppingCart.php" method="post" onsubmit="return validateCheckout();">
                <div>
                    <label><input type="checkbox" onclick="toggleSelectAll(this)"> Chọn tất cả</label>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Chọn</th>
                            <th>Ảnh</th>
                            <th>Tên món</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): 
                            $subtotal = $row['price'] * $row['quantity'];
                        ?>
                        <tr data-cart-id="<?= $row['cart_id'] ?>" data-price="<?= $row['price'] ?>" data-qty="<?= $row['quantity'] ?>">
                            <td><input type="checkbox" name="selected_items[]" value="<?= $row['product_id'] ?>" class="item-checkbox" onchange="updateTotal()"></td>
                            <td><img src="<?= $row['image_url'] ?>" alt="<?= htmlspecialchars($row['name']) ?>"></td>
                            <td><?= htmlspecialchars($row['name']) ?>
                                <input type="hidden" name="product_name[<?= $row['product_id'] ?>]" value="<?= htmlspecialchars($row['name']) ?>">
                            </td>
                            <td>
                                <?= number_format($row['price'], 0, ',', '.') ?>đ
                                <input type="hidden" name="product_price[<?= $row['product_id'] ?>]" value="<?= $row['price'] ?>">
                            </td>
                            <td>
                                <div class="quantity-wrapper">
                                    <button type="button" onclick="updateQuantity(<?= $row['cart_id'] ?>, 'decrease')">-</button>
                                    <input type="text" id="quantity_<?= $row['cart_id'] ?>" value="<?= $row['quantity'] ?>" readonly>
                                    <button type="button" onclick="updateQuantity(<?= $row['cart_id'] ?>, 'increase')">+</button>
                                </div>
                            </td>
                            <td><?= number_format($subtotal, 0, ',', '.') ?>đ</td>
                            <td>
                                <a class="btn" href="deleteCartItem.php?id=<?= $row['cart_id'] ?>" onclick="return confirm('Xóa món này khỏi giỏ?')">Xóa</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <div class="total-container">
                    <div class="total">
                        Tổng cộng món được chọn: <span id="selected-total">0đ</span>
                    </div>
                    <div class="actions">
                        <button class="btn" type="submit" name="checkout_selected">Thanh toán các món đã chọn</button>
                    </div>
                    <div class="actions">
                        <a class="btn" href="deleteAllCartItem.php" onclick="return confirm('Bạn có chắc muốn xóa toàn bộ giỏ hàng?')">Xóa tất cả</a>
                    </div>

                </div>
            </form>
        <?php else: ?>
            <div class="empty-message">
                Giỏ hàng của bạn đang trống. Hãy chọn món ăn từ <a href="menu.php" style="color:#ff6347; text-decoration:underline;">Menu</a>!
            </div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
