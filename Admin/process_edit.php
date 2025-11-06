<?php 
if (empty($_POST['id'])) {
    header('location:manaProduct.php?error=*Truyền mã để sửa');
    exit;
}

$id = $_POST['id'];
if (empty($_POST['productName']) || empty($_POST['productDescription']) || empty($_POST['productPrice']) || empty($_POST['category'])) {
    header("location:editProduct.php?id=$id&error=*Điền đầy đủ thông tin");
    exit;
}

$name = $_POST['productName'];
$description = $_POST['productDescription'];
$price = $_POST['productPrice'];
$category_id = $_POST['category'];
$img_new = $_FILES['photo_new'];
$img = $_POST['photo_old']; 

// Xử lý ảnh mới nếu có
if ($img_new['size'] > 0) {
    $folder = '../FastFoodPictures/';
    $file_name = time() . '_' . basename($img_new["name"]); 
    $path_file = $folder . $file_name;

    // Di chuyển file ảnh
    if (move_uploaded_file($img_new["tmp_name"], $path_file)) {
        $img = $file_name; 
    } else {
        header("location:editProduct.php?id=$id&error=*Lỗi khi upload ảnh");
        exit;
    }
}

include '../plus/connect.php';


$sql = "update products 
        set name = ?, description = ?, price = ?, category_id = ?, image_url = ?
        where id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'ssdiss', $name, $description, $price, $category_id, $img, $id);
mysqli_stmt_execute($stmt);

$error = mysqli_error($conn);
mysqli_stmt_close($stmt);
mysqli_close($conn);

if (empty($error)) {
    header('location:manaProduct.php?success=*Sửa thành công!');
} else {
    header("location:editProduct.php?id=$id&error=*Lỗi truy vấn: $error");
}
?>