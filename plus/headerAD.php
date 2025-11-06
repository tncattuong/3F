<?php
if (!isset($_SESSION['user_email']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../log/logIn.php");
    exit;
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<head>
  <link rel="stylesheet" href="cssAD/stylesAD.css" />
</head>

<header class="header">
  <div class="logo">
    <a href="homeAD.php"><img src="../hinh/logo.png" alt="Logo" /></a>
  </div>

  <nav class="nav">
    <a href="homeAD.php" class="<?= $currentPage === 'homeAD.php' ? 'active' : '' ?>">Thêm Sản Phẩm</a>
    <a href="manaProduct.php" class="<?= $currentPage === 'manaProduct.php' ? 'active' : '' ?>">Quản Lý SP</a>
    <a href="orders.php" class="<?= $currentPage === 'orders.php' ? 'active' : '' ?>">Đơn hàng</a>
    <a href="users.php" class="<?= $currentPage === 'users.php' ? 'active' : '' ?>">Người dùng</a>
  </nav>

  <div class="icons">
    <div class="user-dropdown" onclick="toggleUserMenu()">
      <span class="icon-user">👤</span>
      <span class="user-email"><?= htmlspecialchars($_SESSION['user_email']) ?></span>
      <div class="dropdown-menu" id="user-menu" style="display: none;">
        <a href="../Pages/home.php">Trang Public</a>
        <a href="../log/logOut.php">Đăng Xuất</a>
      </div>
    </div>
  </div>

  <script src="scriptAD/pageAD.js"></script>
</header>
