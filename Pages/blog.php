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
  <title>Blog thú vị</title>
  <link rel="stylesheet" href="CSS/styles.css"/>
  <link rel="stylesheet" href="CSS/blog.css"/>
</head>

<body>
  <div class="container">
    <?php $currentPage = 'blog'; include '../plus/header.php'; ?>

    <?php
      $id = $_GET['id'] ?? null;
      if ($id === '1' || $id === '2' || $id === '3'):
    ?>
    <section class="blog-detail">
      <?php if ($id === '1'): ?>
        <h2>Mẹo chọn đồ ăn nhanh lành mạnh</h2>
        <img src="../hinh/blog1.jpg" alt="Blog 1">
        <p>Chọn đồ ăn nhanh không nhất thiết là phải thiếu lành mạnh. Bạn có thể ưu tiên các món có rau xanh, ít dầu mỡ và hạn chế đồ chiên. Đừng quên xem bảng dinh dưỡng để kiểm soát lượng calo.</p>
        <p>Ví dụ, thay vì chọn gà rán, bạn có thể chọn bánh mì gà nướng kèm salad. Tránh thức uống có đường và thay bằng nước lọc hoặc trà không đường là lựa chọn tốt hơn.</p>
      <?php elseif ($id === '2'): ?>
        <h2>Hậu trường bếp 3F</h2>
        <img src="../hinh/blog2.jpg" alt="Blog 2">
        <p>Nhà bếp tại 3F luôn tuân thủ quy trình vệ sinh nghiêm ngặt. Mỗi nguyên liệu được kiểm định đầu vào, lưu trữ đúng điều kiện nhiệt độ và chế biến trong không gian sạch sẽ, đảm bảo an toàn thực phẩm tuyệt đối.</p>
        <p>Đội ngũ đầu bếp được đào tạo bài bản, luôn tuân thủ quy định về trang phục, rửa tay, khử khuẩn trước và sau khi chế biến món ăn.</p>
      <?php elseif ($id === '3'): ?>
        <h2>Món mới tháng 5: Gà cay phô mai</h2>
        <img src="../hinh/blog3.jpg" alt="Blog 3">
        <p>Sự kết hợp giữa vị cay nồng của gà và độ béo ngậy của phô mai đã tạo nên món ăn "gây nghiện" nhất mùa hè này. Gà được tẩm ướp trong sốt cay đặc biệt và chiên vàng giòn, phủ phô mai Mozzarella tan chảy thơm lừng.</p>
        <p>Đây là món không thể bỏ lỡ với tín đồ mê cay và phô mai! Có mặt tại tất cả chi nhánh 3F từ ngày 5/5.</p>
      <?php endif; ?>
      <a href="blog.php" class="back-btn">← Quay lại danh sách</a>
    </section>

    <?php else: ?>
    <!-- Giao diện chính khi chưa bấm xem thêm -->
    <section class="blog-us">
      <main class="main">
        <div class="left">
          <div class="hours">
            <p>WE ARE OPEN FROM</p>
            <p><strong>Mon-Sat:</strong> 07:00–20:00</p>
            <p><strong>Sunday:</strong> 08:00–18:00</p>
          </div>

          <h1 class="heading">
            Blog <br>3F</br>
            <span id="greeting">Fun - Fast - Fresh</span>
          </h1>

          <p class="docx">Khám phá câu chuyện, bí quyết và món ngon tại 3F!</p>

          <a href="menu.php">
            <div class="order-now">
              🛒<span>ĂN NÀO</span>
            </div>
          </a>
        </div>

        <div class="right">
          <img src="../FastFoodPictures/foodCute.png" class="food-img"/>
        </div>
      </main>
    </section>

    <section class="blog-section">
      <h2 class="blog-title">Bài viết mới nhất</h2>
      <div class="blog-posts">
        <!-- Post 1 -->
        <div class="blog-post">
          <img src="../hinh/blog1.jpg" alt="Mẹo chọn đồ ăn nhanh lành mạnh">
          <div class="blog-content">
            <h3>Mẹo chọn đồ ăn nhanh lành mạnh</h3>
            <p>Làm sao để ăn ngon mà vẫn tốt cho sức khỏe? Xem ngay bí quyết lựa chọn món ăn nhanh hợp lý từ chuyên gia dinh dưỡng của 3F.</p>
            <a href="blog.php?id=1" class="read-more">Xem thêm →</a>
          </div>
        </div>

        <!-- Post 2 -->
        <div class="blog-post">
          <img src="../hinh/blog2.jpg" alt="Behind the scenes: 3F Kitchen">
          <div class="blog-content">
            <h3>Hậu trường bếp 3F</h3>
            <p>Cùng khám phá quy trình chuẩn bị món ăn tại bếp 3F, từ nguyên liệu đến tay bạn – sạch sẽ, gọn gàng và đầy tâm huyết!</p>
            <a href="blog.php?id=2" class="read-more">Xem thêm →</a>
          </div>
        </div>

        <!-- Post 3 -->
        <div class="blog-post">
          <img src="../hinh/blog3.jpg" alt="Món mới ra mắt tháng 5">
          <div class="blog-content">
            <h3>Món mới tháng 5: Gà cay phô mai</h3>
            <p>Tháng 5 rực lửa cùng món mới siêu hấp dẫn – Gà cay phô mai kéo sợi. Hãy là người đầu tiên thử ngay tại cửa hàng 3F!</p>
            <a href="blog.php?id=3" class="read-more">Xem thêm →</a>
          </div>
        </div>
      </div>
    </section>
    <?php include('../plus/footer.php') ?>
    <?php endif; ?>
  </div>
</body>
</html>
