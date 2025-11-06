<?php
session_start();
include '../plus/connect.php';

$isLoggedIn = isset($_SESSION['user_email']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Về chúng tôi</title>
  <link rel="stylesheet" href="CSS/styles.css"/>
  <link rel="stylesheet" href="CSS/about.css"/>
</head>

<body>
  <div class="container">
    <?php $currentPage = 'about'; include '../plus/header.php'; ?>

  <section class="about-us">
    <main class="main">
      <div class="left">
        <div class="hours">
          <p>WE ARE OPEN FROM</p>
          <p><strong>Mon-Sat:</strong> 07:00–20:00</p>
          <p><strong>Sunday:</strong> 08:00–18:00</p>
        </div>

        <h1 class="heading">
          About <br>3F</br>
          <span id="greeting">Fun - Fast - Fresh</span>
        </h1>
        
        <p class="docx">Chúng tôi mang đến trải nghiệm ẩm thực nhanh chóng, ngon miệng và an toàn cho mọi gia đình!</p>

        <div class="order-now" onclick="window.location.href='menu.php'">
          🛒<span>ĂN THÔI</span>
        </div>
      </div>

      <div class="right">
        <img src="../FastFoodPictures/foodCute.png" class="food-img"/>
      </div>
    </main>
  </section>

    <!-- Phần giới thiệu -->
    <section class="about-us">
      <h2 class="section-title">Về Chúng Tôi</h2>
      <p class="about-text">
        3F - viết tắt của Fun, Fast, Fresh - là hệ thống bán đồ ăn nhanh hiện đại, phục vụ các món ăn được chế biến từ nguyên liệu tươi sạch, đáp ứng nhu cầu tiện lợi và ngon miệng cho mọi thực khách.
      </p>
      <p class="about-text">
        Thành lập từ năm 2023, 3F đã nhanh chóng chiếm được cảm tình của khách hàng nhờ phong cách phục vụ thân thiện, thực đơn phong phú và cam kết chất lượng. Chúng tôi luôn đặt khách hàng là trung tâm trong mọi quyết định.
      </p>
      <p class="about-text">
        Với khẩu hiệu "The Ultimate Fast Food Experience", 3F mong muốn mang đến không gian ẩm thực đầy cảm hứng – nơi mọi người có thể thưởng thức món ngon mọi lúc, mọi nơi.
      </p>
      <p class="about-text">
        Chúng tôi cam kết:
        <ul>
          <li>✅ Nguyên liệu sạch – tươi – có nguồn gốc rõ ràng</li>
          <li>✅ Giao hàng nhanh – đúng giờ</li>
          <li>✅ Dịch vụ thân thiện – tận tâm</li>
        </ul>
      </p>

      <div class="about-gallery">
        <div class="image-box">
          <img src="../hinh/thupham.jpg" alt="Thực phẩm tươi sạch">
          <p>Thực phẩm tươi ngon mỗi ngày</p>
        </div>
        <div class="image-box">
          <img src="../hinh/daubep.jpg" alt="Đầu bếp chuyên nghiệp">
          <p>Đội ngũ đầu bếp chuyên nghiệp</p>
        </div>
        <div class="image-box">
          <img src="../hinh/vesinhantoan.png" alt="Vệ sinh an toàn">
          <p>Đảm bảo vệ sinh an toàn thực phẩm</p>
        </div>
      </div>
    </section>
    <?php include('../plus/footer.php') ?>
  </div>
</body>
</html>
