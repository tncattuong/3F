<?php
$loggedIn = isset($_SESSION['user_email']);
$userEmail = $_SESSION['user_email'] ?? 'User';
$userRole = $_SESSION['user_role'] ?? 'user';

$cartItems = [];
if ($loggedIn) {
    $userId = $_SESSION['user_id'] ?? 0;
    $cartQuery = "SELECT p.id, p.name, p.price, p.image_url, ci.quantity 
                 FROM cart_items ci 
                 JOIN products p ON ci.product_id = p.id 
                 WHERE ci.user_id = $userId";
    $cartResult = $conn->query($cartQuery);
    while ($row = $cartResult->fetch_assoc()) {
        $cartItems[] = $row;
    }
}
$cartCount = count($cartItems);
?>

<header class="header">
  <div class="logo">
    <!-- Logo dẫn đến trang chủ -->
    <a href="../Pages/home.php"><img src="../hinh/logo.png" alt="Logo" /></a>
  </div>

  <nav class="nav">
    <!-- Menu với class active cho trang hiện tại -->
    <a href="../Pages/home.php" class="<?= ($currentPage == 'home') ? 'active' : '' ?>">Home</a>
    <a href="../Pages/menu.php" class="<?= ($currentPage == 'menu') ? 'active' : '' ?>">Menu</a>
    <a href="../Pages/about.php" class="<?= ($currentPage == 'about') ? 'active' : '' ?>">About us</a>
    <a href="../Pages/blog.php" class="<?= ($currentPage == 'blog') ? 'active' : '' ?>">Blog</a>
    <a href="../Pages/feedback.php" class="<?= ($currentPage == 'feedback') ? 'active' : '' ?>">Feedback</a>
  </nav>

  <div class="icons">
    <!-- Giỏ hàng -->
    <div class="cart-dropdown" onmouseenter="showCartDropdown(true)" onmouseleave="showCartDropdown(false)">
      <div class="icon-wrapper cart" onclick="window.location.href='../Pages/shoppingCart.php'">🛒
          <?php if ($cartCount > 0): ?>
          <span class="cart-count"><?= $cartCount ?></span>
        <?php endif; ?>
      </div>
      <div class="cart-dropdown-content" id="cart-dropdown">
        <?php if (count($cartItems) > 0): ?>
          <div class="cart-items">
            <?php foreach ($cartItems as $item): ?>
              <div class="cart-item">
                <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" width="50">
                <div class="cart-item-info">
                  <span><?= htmlspecialchars($item['name']) ?></span>
                  <span><?= number_format($item['price'], 0, ',', '.') ?> VNĐ x <?= $item['quantity'] ?></span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="cart-total">
            <span>Tổng cộng:</span>
            <span><?= number_format(array_reduce($cartItems, function($sum, $item) { 
              return $sum + ($item['price'] * $item['quantity']); 
            }, 0),0, ',', '.') ?> VNĐ</span>
          </div>
          <a href="../Pages/shoppingCart.php" class="view-cart-btn">Xem giỏ hàng</a>
        <?php else: ?>
          <div class="empty-cart">Giỏ hàng trống</div>
        <?php endif; ?>
      </div>
    </div>

    <!-- User menu -->
    <?php if ($loggedIn): ?>
      <div class="user-dropdown" onmouseenter="toggleUserMenu(true)" onmouseleave="toggleUserMenu(false)">
        <span class="icon-user">👤</span>
        <span class="user-email"><?= htmlspecialchars($userEmail) ?></span>
        <div class="dropdown-menu" id="user-menu">
          <?php if ($userRole === 'admin'): ?>
            <a href="../Admin/homeAD.php">Trang Admin</a>
          <?php else: ?>
            <a href="../Pages/inFo.php">Tài Khoản Của Tôi</a>
          <?php endif; ?>
          <a href="../log/logOut.php">Đăng Xuất</a>
        </div>
      </div>
    <?php else: ?>
      <!-- Hiển thị icon đăng nhập nếu chưa đăng nhập -->
      <div class="icon-wrapper">
        <a href="../log/logIn.php">👤</a>
      </div>
    <?php endif; ?>
  </div>
   <style>
    /* CSS cho dropdown giỏ hàng */
    .cart-dropdown {
      position: relative;
      display: inline-block;
      cursor: pointer;
    }
    
    .cart-count {
      position: absolute;
      top: -5px;
      right: -5px;
      background: red;
      color: white;
      border-radius: 50%;
      width: 18px;
      height: 18px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 12px;
    }
    
    .cart-dropdown-content {
      display: none;
      position: absolute;
      right: 0;
      top: 100%;
      width: 300px;
      background: white;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
      z-index: 1000;
      border-radius: 8px;
      padding: 15px;
    }
    
    .cart-items {
      max-height: 300px;
      overflow-y: auto;
    }
    
    .cart-item {
      display: flex;
      gap: 10px;
      padding: 10px 0;
      border-bottom: 1px solid #eee;
      align-items: center;
    }
    
    .cart-item-info {
      display: flex;
      flex-direction: column;
    }
    
    .cart-total {
      display: flex;
      justify-content: space-between;
      margin: 15px 0;
      font-weight: bold;
    }
    
    .view-cart-btn {
      display: block;
      text-align: center;
      padding: 8px;
      background: #ff6b6b;
      color: white;
      border-radius: 4px;
      text-decoration: none;
    }
    
    .empty-cart {
      text-align: center;
      padding: 20px;
      color: #666;
    }
  </style>

  <script src="script/page.js"></script>
</header>

