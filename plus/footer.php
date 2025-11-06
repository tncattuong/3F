<?php
// Kết nối CSDL
$conn = new mysqli("localhost", "root", "", "fastfood_web");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Đếm tổng số sản phẩm
$total_sql = "SELECT COUNT(*) AS total_products FROM products WHERE available = TRUE";
$total_result = $conn->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total_products = $total_row['total_products'];

// Đếm số sản phẩm nước uống (category_id = 3)
$drink_sql = "SELECT COUNT(*) AS drink_products FROM products WHERE category_id = 3 AND available = TRUE";
$drink_result = $conn->query($drink_sql);
$drink_row = $drink_result->fetch_assoc();
$drink_products = $drink_row['drink_products'];

// Tính số món ăn còn lại
$food_products = $total_products - $drink_products;
?>

<section class="stats">
  <div class="stat">
    <h2><?php echo $food_products; ?>+</h2>
    <p>Món ăn</p>
  </div>
  <div class="stat">
    <h2><?php echo $drink_products; ?>+</h2>
    <p>Nước uống</p>
  </div>
</section>

<?php $conn->close(); ?>
