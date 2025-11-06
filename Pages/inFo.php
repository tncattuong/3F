<?php
session_start();
if (!isset($_SESSION['user_email'])) {
  header("Location: ../log/logIn.php");
  exit;
}

// Kết nối DB và truy xuất thông tin người dùng
$conn = new mysqli('localhost', 'root', '', 'fastfood_web');
if ($conn->connect_error) {
  die("Lỗi kết nối: " . $conn->connect_error);
}

$email = $_SESSION['user_email'];
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = $_POST['name'] ?? '';
  $phone = $_POST['phone'] ?? '';
  $address = $_POST['address'] ?? '';

  $update = $conn->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE email = ?");
  $update->bind_param("ssss", $name, $phone, $address, $email);
  $update->execute();

  echo "<script>alert('Cập nhật thành công!'); window.location.href = 'home.php';</script>";
  exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Cập nhật thông tin</title>
  <link rel="stylesheet" href="../log/cssLog/logIn.css">
</head>
<body>
<div id="khung">
  <div class="logo-section">
    <a href="home.php"><img src="../hinh/logo.png" alt="Logo"></a>
  </div>
  <div>
    <div class="header">
      <h1>Thông tin cá nhân</h1>
      <p><em><strong>Cập nhật thông tin của bạn</strong></em></p>
    </div>
    <div class="divider"><hr><hr></div>
    <form method="post">
      <div class="email-input">
        <label for="name">Tên:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
      </div>
      <div class="email-input">
        <label for="phone">Số điện thoại:</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
      </div>
      <div class="email-input">
        <label for="address">Địa chỉ:</label>
        <input type="text" name="address" value="<?= htmlspecialchars($user['address']) ?>">
      </div>
      <div class="submit-btn">
        <button type="submit">Cập nhật</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
