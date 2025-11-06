<?php
session_start();
require_once("../plus/connect.php");

$currentPage = 'homeAD.php'; 
include '../plus/headerAD.php';

// Xử lý khi gửi form thêm sản phẩm
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['productName']);
    $description = trim($_POST['productDescription']);
    $price = floatval($_POST['productPrice']);
    $category_id = intval($_POST['category']);
    $imagePath = '';

    // Upload ảnh
    if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../uploads";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES['productImage']['name+']);
        $targetFile = $targetDir . '/' . $filename;

        if (move_uploaded_file($_FILES['productImage']['tmp_name'], $targetFile)) {
            $imagePath = $targetFile;
        }
    }

    // Thêm vào CSDL
    if ($imagePath !== '') {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, image_url, category_id, available) VALUES (?, ?, ?, ?, ?, 1)");
        $stmt->bind_param("ssdsi", $name, $description, $price, $imagePath, $category_id);
        if ($stmt->execute()) {
            echo "<script>alert('Thêm sản phẩm thành công!'); window.location.href='manaProduct.php';</script>";
        } else {
            echo "<script>alert('Lỗi khi thêm sản phẩm.');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Vui lòng chọn ảnh hợp lệ.');</script>";
    }
}

// Lấy danh sách loại sản phẩm
$categories = [];
$result = $conn->query("SELECT id, name FROM categories");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="cssAD/addProduct.css" />
</head>
<body>
  <div class="container">

    <main class="admin-main">
      <h1 class="heading">Thêm Sản Phẩm</h1>

      <section class="add-form">
        <form id="productForm" action="" method="POST" enctype="multipart/form-data" class="product-form">
          <div class="form-group">
            <label for="productName">Tên sản phẩm</label>
            <input type="text" id="productName" name="productName" required />
          </div>

          <div class="form-group full">
            <label for="productDescription">Mô tả</label>
            <textarea id="productDescription" name="productDescription" required></textarea>
          </div>

          <div class="form-group">
            <label for="productPrice">Giá (VNĐ)</label>
            <input type="number" id="productPrice" name="productPrice" required step="1000" min="0" />
          </div>

          <div class="form-group">
            <label for="category">Loại sản phẩm</label>
            <select id="category" name="category" required>
              <option value="">-- Chọn loại --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group full">
            <label for="productImage">Ảnh sản phẩm</label>
            <input type="file" id="productImage" name="productImage" accept="image/*" required onchange="previewImage(event)" />
            <img id="preview" src="#" alt="Xem trước ảnh"/>
          </div>

          <div class="form-buttons">
            <button type="submit" class="btn-save">Lưu</button>
            <button type="reset" class="btn-reset" onclick="resetPreview()">Làm lại</button>
          </div>
        </form>
      </section>
    </main>
  </div>

  <script>
    // xem trước ảnh
    function previewImage(event) {
      const reader = new FileReader();
      const preview = document.getElementById('preview');

      reader.onload = function () {
        preview.src = reader.result;
        preview.style.display = 'block';
      };

      if (event.target.files[0]) {
        reader.readAsDataURL(event.target.files[0]);
      } else {
        preview.src = '#';
        preview.style.display = 'none';
      }
    }

    function resetPreview() {
      const preview = document.getElementById('preview');
      preview.src = '#';
      preview.style.display = 'none';
    }
  </script>
</body>
</html>
