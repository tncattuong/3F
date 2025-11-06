<?php
session_start();
$currentPage = 'feedback';
require '../plus/connect.php';
include '../plus/header.php';


if (!isset($_SESSION['user_email'])) {
    header('Location: ../log/logIn.php');
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = (int) $_POST['rating'];
    $comment = trim($_POST['comment']);
    $product_id = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;

    if ($rating >= 1 && $rating <= 5 && $product_id) {
        $stmt1 = $conn->prepare("INSERT INTO ratings (rating_value, user_id, created_at) VALUES (?, ?, NOW())");
        $stmt1->bind_param("ii", $rating, $user_id);
        $stmt1->execute();

        $stmt2 = $conn->prepare("INSERT INTO feedback (user_id, product_id, rating_value, comments, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt2->bind_param("iiis", $user_id, $product_id, $rating, $comment);
        $stmt2->execute();

        $message = "Cảm ơn bạn đã đánh giá!";
    } else {
        $message = "Vui lòng chọn số sao từ 1 đến 5 và món cần đánh giá.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Gửi đánh giá</title>
  <link rel="stylesheet" href="CSS/styles.css">
  <link rel="stylesheet" href="CSS/feedback.css">
</head>

<body>
  <div class="feedback-container">
    <h2>Gửi Đánh Giá</h2>
    <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>
    <form method="post">
      <div class="stars" id="star-container">
        <?php for ($i = 1; $i <= 5; $i++): ?>
          <label for="star<?= $i ?>" data-value="<?= $i ?>" title="<?= $i ?> sao">★</label>
          <input type="radio" id="star<?= $i ?>" name="rating" value="<?= $i ?>">
        <?php endfor; ?>
      </div>

      <textarea name="comment" rows="4" placeholder="Nhận xét của bạn..."></textarea>

      <select name="product_id" required>
        <option value="">-- Chọn món --</option>
        <?php
        $res = $conn->query("SELECT id, name FROM products WHERE available = 1");
        while ($row = $res->fetch_assoc()):
        ?>
          <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
        <?php endwhile; ?>
      </select>

      <button type="submit" class="submit-btn">Gửi đánh giá</button>
    </form>

    <!-- Hiển thị đánh giá 5 sao -->
    <div class="feedback-list">
      <hr>
      <h3>✨ Một số đánh giá 5 sao gần đây:</h3>
      <ul>
      <?php
      $sql5 = "SELECT f.comments, p.name AS product_name, f.created_at
               FROM feedback f
               JOIN products p ON f.product_id = p.id
               WHERE f.rating_value = 5
               ORDER BY f.created_at DESC
               LIMIT 5";
      $result5 = $conn->query($sql5);

      if ($result5->num_rows > 0):
        while ($row5 = $result5->fetch_assoc()):
      ?>
        <li>
          <strong><?= htmlspecialchars($row5['product_name']) ?></strong>: “<?= htmlspecialchars($row5['comments']) ?>”
          <em style="color:gray;">(<?= date('d/m/Y H:i', strtotime($row5['created_at'])) ?>)</em>
        </li>
      <?php endwhile; else: ?>
        <li>Chưa có đánh giá 5 sao nào.</li>
      <?php endif; ?>
      </ul>
    </div>
    <?php include('../plus/footer.php') ?>
  </div>

  <!-- JavaScript để tô màu sao khi rê chuột -->
<script src="script/feedback.js"></script>
</body>
</html>
