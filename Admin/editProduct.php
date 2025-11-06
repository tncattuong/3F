<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="cssAD/addProduct.css" />
    <title>Chỉnh sửa sản phẩm</title>
    <style>
        /* Thêm style mới cho phần hình ảnh */
        .image-container {
            display: flex;
            gap: 30px;
            margin-bottom: 15px;
            align-items: flex-start;
        }
        
        .image-box {
            flex: 1;
            border: 1px solid #e0e0e0;
            padding: 15px;
            border-radius: 8px;
            background: #f9f9f9;
            text-align: center;
            min-height: 200px;
        }
        
        .image-box h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #555;
        }
        
        .image-box img {
            max-width: 100%;
            max-height: 150px;
            object-fit: contain;
            border-radius: 5px;
        }
        
        .image-upload {
            margin-top: 10px;
        }
        
        #newImageBox {
            display: none;
        }
    </style>
</head>
<body>
    <?php 
    if (empty($_GET['id'])) {
        header('location:manaProduct.php?error=truyen ma de chinh sua');
        exit;
    }
    $id = $_GET['id'];
    require '../plus/connect.php';
   
    $sql = "SELECT * FROM products WHERE id = '$id'";
    $ket_qua = mysqli_query($conn, $sql);
    $san_pham = mysqli_fetch_array($ket_qua);

    $sql2 = "SELECT id, name FROM categories"; 
    $res = mysqli_query($conn, $sql2);
    ?>

    <div class="container">
        <main class="admin-main">
            <h1 class="heading">Chỉnh sửa sản phẩm</h1>

            <section class="add-form">
                <form id="productForm" action="process_edit.php" method="POST" enctype="multipart/form-data" class="product-form">
                    <input type="hidden" name="id" value="<?= $san_pham['id'] ?>" />
                    <input type="hidden" name="photo_old" value="<?= $san_pham['image_url'] ?>" />

                    <!-- Các trường thông tin khác giữ nguyên -->
                    <div class="form-group">
                        <label for="productName">Tên sản phẩm</label>
                        <input type="text" id="productName" name="productName" value="<?= $san_pham['name'] ?>" />
                    </div>

                    <div class="form-group full">
                        <label for="productDescription">Mô tả</label>
                        <textarea id="productDescription" name="productDescription"><?= $san_pham['description'] ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="productPrice">Giá (VNĐ)</label>
                        <input type="number" id="productPrice" name="productPrice" value="<?= $san_pham['price'] ?>" />
                    </div>

                    <div class="form-group">
                        <label for="category">Loại sản phẩm</label>
                        <select id="category" name="category" required>
                            <option value="">-- Chọn loại --</option>
                            <?php while ($row = mysqli_fetch_assoc($res)): ?>
                                <option value="<?= $row['id'] ?>" <?= $row['id'] == $san_pham['category_id'] ? 'selected' : '' ?>>
                                    <?= $row['name'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group full">
                        <label>Hình ảnh sản phẩm</label>
                        <div class="image-container">
                            <div class="image-box">
                                <h4>Ảnh hiện tại</h4>
                                <img src="../Uploads/<?= $san_pham['image_url'] ?>" alt="Ảnh hiện tại">
                            </div>
                            
                            <div class="image-box" id="newImageBox">
                                <h4>Ảnh mới (xem trước)</h4>
                                <img id="preview" src="#" alt="Xem trước ảnh mới">
                            </div>
                        </div>
                        
                        <div class="image-upload">
                            <input type="file" id="photo_new" name="photo_new" accept="image/*" onchange="previewImage(event)" />
                        </div>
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
    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('newImageBox').style.display = 'none';
    });

    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('preview');
        const newImageBox = document.getElementById('newImageBox');

        if (input.files && input.files[0]) {
            const file = input.files[0];
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    preview.src = e.target.result;
                    newImageBox.style.display = 'block';
                }

                reader.readAsDataURL(file);
            } else {
                alert("Vui lòng chọn một tệp hình ảnh hợp lệ.");
                input.value = ''; // Reset input
                preview.src = '';
                newImageBox.style.display = 'block';
            }
        }
    }
    <img id="preview" style="display: none;" alt="Xem trước ảnh mới">

    function resetPreview() {
        const preview = document.getElementById('preview');
        const newImageBox = document.getElementById('newImageBox');
        const fileInput = document.getElementById('photo_new');

        preview.src = '';
        newImageBox.style.display = 'none';
        fileInput.value = '';
    }
</script>

</body>
</html>