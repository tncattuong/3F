<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Quên Mật Khẩu - 3F</title>
  <link rel="stylesheet" type="text/css" href="cssLog/FP.css" />
</head>
<body>
  <div class="fp-container">
    <h1>Quên Mật Khẩu</h1>
    <p>Nhập email đã đăng ký để đặt lại mật khẩu</p>
    <form action="resetPassword.php" method="post">
      <input type="email" name="email" placeholder="Email của bạn" required />
      <button type="submit">Gửi liên kết đặt lại</button>
    </form>
    <div class="back-link">
      🔙 <a href="logIn.php">Quay lại đăng nhập</a>
    </div>
  </div>
</body>
</html>
