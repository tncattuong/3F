<?php
ob_start();
session_start();
include '../plus/connect.php';

$isLoggedIn = isset($_SESSION['user_email']);
$userId = $_SESSION['user_id'] ?? 0;

// Lấy thời gian hiện tại theo múi giờ Việt Nam hoặc giả lập để test
$currentTime = new DateTime("2025-05-13 14:30:00", new DateTimeZone("Asia/Ho_Chi_Minh")); // Giả lập: thứ Ba, 14:30
// $currentTime = new DateTime("now", new DateTimeZone("Asia/Ho_Chi_Minh")); // Dùng khi chạy thực tế

$dayOfWeek = (int) $currentTime->format('w'); // 0 = CN, 1 = T2, ..., 6 = T7
$hour = (int) $currentTime->format('H');
$minute = (int) $currentTime->format('i');
$currentMinutes = $hour * 60 + $minute;

$working = false;

// Kiểm tra giờ làm việc
if ($dayOfWeek >= 1 && $dayOfWeek <= 6) {
    if ($currentMinutes >= 420 && $currentMinutes <= 1200) { // 07:00–20:00
        $working = true;
    }
} elseif ($dayOfWeek === 0) {
    if ($currentMinutes >= 480 && $currentMinutes <= 1080) { // 08:00–18:00
        $working = true;
    }
}

// Thời điểm trong ngày
if ($currentMinutes >= 420 && $currentMinutes < 660) {
    $timeOfDay = "sáng";
} elseif ($currentMinutes >= 660 && $currentMinutes < 840) {
    $timeOfDay = "trưa";
} elseif ($currentMinutes >= 840 && $currentMinutes < 1080) {
    $timeOfDay = "chiều";
} elseif ($currentMinutes >= 1080 && $currentMinutes <= 1200) {
    $timeOfDay = "tối";
} else {
    $timeOfDay = "ngoài giờ";
}

// Lấy sản phẩm ngẫu nhiên nếu đang trong giờ
$products = [];
if ($working) {
    $query = "SELECT * FROM products WHERE available = 1 ORDER BY RAND() LIMIT 8";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Lấy tất cả sản phẩm nếu nút "Xem tất cả món" được nhấn
$allProducts = [];
$showAll = isset($_POST['show_all_products']) ? true : false;
if ($showAll && $working) {
    $queryAll = "SELECT * FROM products WHERE available = 1";
    $resultAll = $conn->query($queryAll);
    while ($row = $resultAll->fetch_assoc()) {
        $allProducts[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Món ngon hôm nay</title>
  <link rel="stylesheet" href="CSS/menu.css">
  <link rel="stylesheet" href="CSS/styles.css">
</head>

<body data-loggedin="<?= $isLoggedIn ? '1' : '0' ?>">
<div class="container">
  <?php $currentPage = 'menu'; include '../plus/header.php'; ?>
  <h2 style="text-align:center">
    <?php if ($working): ?>
      Thực đơn cho buổi <?= $timeOfDay ?>
    <?php else: ?>
      Hiện đã hết giờ làm việc, vui lòng quay lại sau!
    <?php endif; ?>
  </h2>

  <section class="menu-items">
    <?php if ($working && count($products) > 0): ?>
      <?php foreach($products as $row): ?>
        <div class="food-card">
          <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
          <h3><?= htmlspecialchars($row['name']) ?></h3>
          <p><?= htmlspecialchars(substr($row['description'], 0, 50)) ?>...</p>
          <p><strong>Giá:</strong> <?= number_format($row['price'], 0, ',', '.') ?> VNĐ</p>
          <div class="actions">
            <!-- Thêm vào giỏ -->
            <form method="post" action="" style="display:inline;">
              <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
              <button type="submit" name="add_to_cart" class="cart-btn">🛒</button>
            </form>

            <!-- Mua ngay -->
            <form method="post" action="" style="display:inline;">
              <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
              <input type="hidden" name="product_name" value="<?= htmlspecialchars($row['name']) ?>">
              <input type="hidden" name="product_price" value="<?= $row['price'] ?>">
              <button type="submit" name="buy_now" class="buy-btn">Mua ngay</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php elseif (!$working): ?>
      <p style="color: red; font-size: 18px; text-align: center; width: 100%; margin: auto;">
        Rất tiếc! Cửa hàng hoạt động từ Thứ 2 - Thứ 7 (07:00–20:00) và Chủ Nhật (08:00–18:00)
      </p>
    <?php else: ?>
      <p style="text-align:center">Không có món nào khả dụng.</p>
    <?php endif; ?>
  </section>

  <!-- Nút Xem tất cả món (ẩn khi đã nhấn) -->
  <?php if ($working && count($products) > 0 && !$showAll): ?>
    <form method="post">
      <button type="submit" name="show_all_products" class="view-all-btn">Xem tất cả món ăn</button>
    </form>
  <?php endif; ?>

  <section class="menu-items">
    <?php if (count($allProducts) > 0): ?>
      <?php foreach($allProducts as $row): ?>
        <div class="food-card">
          <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
          <h3><?= htmlspecialchars($row['name']) ?></h3>
          <p><?= htmlspecialchars(substr($row['description'], 0, 50)) ?>...</p>
          <p><strong>Giá:</strong> <?= number_format($row['price'], 0, ',', '.') ?> VNĐ</p>
          <div class="actions">
            <!-- Thêm vào giỏ -->
            <form method="post" action="" style="display:inline;">
              <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
              <button type="submit" name="add_to_cart" class="cart-btn">🛒</button>
            </form>

            <!-- Mua ngay -->
              <form method="post" action="" style="display:inline;">
              <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
              <input type="hidden" name="product_name" value="<?= htmlspecialchars($row['name']) ?>">
              <input type="hidden" name="product_price" value="<?= $row['price'] ?>">
              <button type="submit" name="buy_now" class="buy-btn">Mua ngay</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

</div>
<!-- Popup đăng nhập -->
<div class="popup-overlay" id="popup">
  <div class="popup-content">
    <h3>Bạn cần đăng nhập để tiếp tục!</h3>
    <button onclick="location.replace('../log/logIn.php')">Đăng nhập</button>
  </div>
</div>

<script>
// Hiện popup nếu chưa đăng nhập khi ấn giỏ hàng
document.addEventListener('DOMContentLoaded', () => {
  const allForms = document.querySelectorAll("form");
  const popup = document.getElementById('popup');
  const isLoggedIn = document.body.getAttribute('data-loggedin') === '1';

  allForms.forEach(form => {
    form.addEventListener('submit', function (e) {
      if (!isLoggedIn) {
        e.preventDefault();
        if (popup) {
          popup.style.display = 'flex';
        }
      }
    });
  });
});
</script>
</body>
</html>

<?php
// Xử lý thêm vào giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!$isLoggedIn) {
        echo "<script>document.getElementById('popup').style.display = 'flex';</script>";
        exit;
    }

    $productId = intval($_POST['product_id']);
    $check = $conn->query("SELECT * FROM cart_items WHERE user_id=$userId AND product_id=$productId");

    if ($check->num_rows > 0) {
        $conn->query("UPDATE cart_items SET quantity = quantity + 1 WHERE user_id=$userId AND product_id=$productId");
    } else {
        $conn->query("INSERT INTO cart_items (user_id, product_id, quantity) VALUES ($userId, $productId, 1)");
    }
}

// Xử lý khi mua ngay
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_now'])) {
    if (!$isLoggedIn) {
        echo "<script>document.getElementById('popup').style.display = 'flex';</script>";
        exit;
    }

    $productId = intval($_POST['product_id']);

    // Xóa toàn bộ dữ liệu cũ trong cart_items_cache của người dùng
    $conn->query("DELETE FROM cart_items_cache WHERE user_id = $userId");

    // Thêm món vừa được ấn mua vào lại cache
    $conn->query("INSERT INTO cart_items_cache (user_id, product_id, quantity) VALUES ($userId, $productId, 1)");

    // Chuyển sang trang thanh toán tạm thời
    $_SESSION['checkout_back'] = "menu.php";
    header("Location: checkout.php");
    exit;
}
ob_end_flush();
?>
