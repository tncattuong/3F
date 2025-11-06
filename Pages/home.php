<?php
session_start();
include '../plus/connect.php';
// Lấy tổng số đánh giá và trung bình sao
$sql = "SELECT COUNT(*) AS total, AVG(rating_value) AS average FROM ratings";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$totalRatings = $row['total'];
$averageRating = round($row['average'], 1);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>3F Xin chào</title>
  <link rel="stylesheet" href="CSS/styles.css"/>
</head>
<body>
  <div class="container">
    <!-- Header lấy từ header.php -->
    <?php $currentPage = 'home'; include '../plus/header.php'; ?>

        <!-- Main centent -->
    <main class="main">
      <div class="left">
        <div class="hours">
          <p>WE ARE OPEN FROM</p>
          <p><strong>Mon-Sat:</strong> 07:00–20:00</p>
          <p><strong>Sunday:</strong> 08:00–18:00</p>
        </div>

        <h1 class="heading">
          Welcome to
          <br>3F</br>
          <span id="greeting">Chào buổi sáng</span>
        </h1>
        
        <p class="docx">Fun, Fast, Fresh</p>
        <p class="docx">The Ultimate Fast Food Experience!</p>

        <a href="menu.php">
          <div class="order-now">
            🛒<span>ĂN NGAY</span>
          </div>
        </a>
      </div>

      <div class="right">
      <div class="rating">
        <span><?= number_format($totalRatings) ?> Rating</span>
        <span>⭐ <?= $averageRating ?></span>
      </div>
        <img src="../FastFoodPictures/foodCute.png" class="food-img"/>
      </div>
    </main>
    <?php include('../plus/footer.php') ?>
  </div>

</body>
</html>
