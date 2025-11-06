<?php
session_start();
require_once("../plus/connect.php");

$currentPage = 'manaProduct.php';
include '../plus/headerAD.php';

// Lấy danh sách các loại sản phẩm để tạo dropdown filter
$categories = [];  
$catResult = $conn->query("SELECT id, name FROM categories");

if ($catResult) {
    while ($row = $catResult->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Lấy loại sản phẩm và phạm vi giá được chọn từ form
$categoryFilter = isset($_GET['category_id']) ? $_GET['category_id'] : '';
$minPrice = isset($_GET['min_price']) && is_numeric($_GET['min_price']) && $_GET['min_price'] >= 0 ? (float)$_GET['min_price'] : 0;
$maxPrice = isset($_GET['max_price']) && is_numeric($_GET['max_price']) && $_GET['max_price'] >= $minPrice ? (float)$_GET['max_price'] : '';

// Lấy danh sách sản phẩm, có lọc nếu có điều kiện
$products = [];
$sql = "SELECT p.id, p.name, p.description, p.price, p.image_url, c.name AS category_name, p.available 
        FROM products p 
        JOIN categories c ON p.category_id = c.id";

$conditions = [];

if ($categoryFilter != '') {
    $conditions[] = "p.category_id = " . intval($categoryFilter);
}

if ($minPrice !== '') {
    $conditions[] = "p.price >= " . $minPrice;
}

if ($maxPrice !== '') {
    $conditions[] = "p.price <= " . $maxPrice;
}

if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY p.id ASC";

$result = $conn->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Quản Lý Sản Phẩm</title>
    <link rel="stylesheet" href="cssAD/manaProduct.css" />
</head>
<body>
    <div class="container">
        <main class="admin-main">
            <h1 class="heading">Quản Lý Sản Phẩm</h1>

            <!-- Bộ lọc loại sản phẩm và giá -->
            <section class="filter-bar">
                <form method="GET" action="manaProduct.php" id="filterForm">
                    <label for="category_id">Lọc theo loại sản phẩm:</label>
                    <select name="category_id" id="category_id">
                        <option value="">Tất cả loại</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" <?= ($category['id'] == $categoryFilter) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="min_price">Giá tối thiểu:</label>
                    <input type="number" name="min_price" id="min_price" min="0" value="<?= htmlspecialchars($minPrice) ?>" placeholder="Nhập giá tối thiểu" />

                    <label for="max_price">Giá tối đa:</label>
                    <input type="number" name="max_price" id="max_price" min="0" value="<?= htmlspecialchars($maxPrice !== '' ? $maxPrice : '') ?>" placeholder="Nhập giá tối đa" />

                    <button type="submit">Lọc</button>
                </form>

                <!-- JavaScript kiểm tra giá trị -->
                <script>
                document.getElementById('filterForm').addEventListener('submit', function(e) {
                    const minInput = document.getElementById('min_price');
                    const maxInput = document.getElementById('max_price');
                    const min = parseFloat(minInput.value) || 0;
                    const max = parseFloat(maxInput.value);

                    if (min < 0) {
                        alert("Giá tối thiểu không được âm.");
                        e.preventDefault();
                        return;
                    }

                    if (maxInput.value !== '' && max < min) {
                        alert("Giá tối đa phải lớn hơn hoặc bằng giá tối thiểu.");
                        e.preventDefault();
                    }
                });
                </script>
            </section>

            <!-- Hiển thị danh sách sản phẩm -->
            <section class="product-list">
                <?php if (count($products) > 0): ?>
                    <table class="product-table">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên sản phẩm</th>
                                <th>Ảnh</th>
                                <th>Giá</th>
                                <th>Loại sản phẩm</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $index => $product): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td> <!-- STT -->
                                    <td><?= htmlspecialchars($product['name']) ?></td>
                                    <td>
                                        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
                                    </td>
                                    <td><?= number_format($product['price'], 0, ',', '.') ?> VNĐ</td>
                                    <td><?= htmlspecialchars($product['category_name']) ?></td>
                                    <td><?= $product['available'] == 1 ? 'Có sẵn' : 'Hết hàng' ?></td>
                                    <td>
                                        <a href="editProduct.php?id=<?= $product['id'] ?>">Sửa</a> |
                                        <a href="deleteProduct.php?id=<?= $product['id'] ?>" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                <?php else: ?>
                    <?php if ($categoryFilter || $minPrice !== 0 || $maxPrice !== ''): ?>
                        <p>Không tìm thấy sản phẩm phù hợp với bộ lọc!</p>
                    <?php else: ?>
                        <p>Không có sản phẩm nào trong hệ thống!</p>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
