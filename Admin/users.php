<?php
session_start();
include('../plus/connect.php');

$currentPage = 'users.php'; 
include '../plus/headerAD.php';

// Hiển thị thông báo nếu có
$success = isset($_GET['success']) ? $_GET['success'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Thêm người dùng mới
if (isset($_POST['add_user'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $role = $_POST['role'];

    $query = "INSERT INTO users (name, email, password_hash, phone, address, role) 
              VALUES ('$name', '$email', '$password_hash', '$phone', '$address', '$role')";
    mysqli_query($conn, $query);
    header('Location: users.php');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    try {
        // 1. Xóa các mục trong giỏ hàng của người dùng
        mysqli_query($conn, "DELETE FROM cart_items WHERE user_id = $id");
        
        // 2. Xóa các phản hồi (feedback) của người dùng
        mysqli_query($conn, "DELETE FROM feedback WHERE user_id = $id");
        
        // 3. Xóa các đánh giá (ratings) của người dùng
        mysqli_query($conn, "DELETE FROM ratings WHERE user_id = $id");
        
        // 4. Xóa các thanh toán liên quan đến đơn hàng của người dùng
        $order_ids = [];
        $order_query = mysqli_query($conn, "SELECT id FROM orders WHERE user_id = $id");
        while ($row = mysqli_fetch_assoc($order_query)) {
            $order_ids[] = $row['id'];
        }
        
        if (!empty($order_ids)) {
            $order_ids_str = implode(',', $order_ids);
            mysqli_query($conn, "DELETE FROM payments WHERE order_id IN ($order_ids_str)");
            mysqli_query($conn, "DELETE FROM order_items WHERE order_id IN ($order_ids_str)");
        }
        
        // 5. Xóa các đơn hàng của người dùng
        mysqli_query($conn, "DELETE FROM orders WHERE user_id = $id");
        
        // 6. Cuối cùng xóa người dùng
        $query = "DELETE FROM users WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'i', $id);
        $delete_success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        
        if ($delete_success) {
            mysqli_commit($conn);
            header('Location: users.php?success=Xóa người dùng thành công');
            exit;
        } else {
            throw new Exception("Lỗi khi xóa người dùng");
        }
    } catch (Exception $e) {
        mysqli_rollback($conn);
        header('Location: users.php?error=Lỗi khi xóa người dùng: ' . $e->getMessage());
        exit;
    }
}

// Sửa thông tin người dùng
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $query = "SELECT * FROM users WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);
}

if (isset($_POST['update_user'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $role = $_POST['role'];

    $query = "UPDATE users SET name = '$name', email = '$email', phone = '$phone', address = '$address', role = '$role' WHERE id = $id";
    mysqli_query($conn, $query);
    header('Location: users.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý người dùng</title>
    <link rel="stylesheet" href="cssAD/users.css">
    <style>
        .message { padding: 10px; margin-bottom: 10px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <h1>Danh sách người dùng</h1>

    <!-- Hiển thị thông báo -->
    <?php if ($success): ?>
        <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Hiển thị danh sách người dùng -->
    <table>
        <tr>
            <th>STT</th>
            <th>Tên</th>
            <th>Email</th>
            <th>Điện thoại</th>
            <th>Địa chỉ</th>
            <th>Vai trò</th>
            <th>Hành động</th>
        </tr>
        <?php
        $query = "SELECT * FROM users";
        $result = mysqli_query($conn, $query);
        $stt = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$stt}</td>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . htmlspecialchars($row['email']) . "</td>
                    <td>" . htmlspecialchars($row['phone']) . "</td>
                    <td>" . htmlspecialchars($row['address']) . "</td>
                    <td>" . htmlspecialchars($row['role']) . "</td>
                    <td>
                        <a href='users.php?edit={$row['id']}'>Sửa</a> | 
                        <a href='users.php?action=delete&id={$row['id']}' class='delete-btn' onclick='return confirm(\"Bạn có chắc chắn muốn xóa người dùng này?\")'>Xóa</a>
                    </td>
                </tr>";
            $stt++;
        }
        ?>
    </table>

    <!-- Form sửa người dùng -->
    <?php if (isset($user)) { ?>
        <h2>Sửa thông tin người dùng</h2>
        <form method="POST" action="users.php">
            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required><br>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br>
            <input type="text" name="phone" value="<?php echo $user['phone']; ?>"><br>
            <textarea name="address"><?php echo $user['address']; ?></textarea><br>
            <select name="role">
                <option value="customer" <?php if ($user['role'] == 'customer') echo 'selected'; ?>>Khách hàng</option>
                <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>Quản trị viên</option>
            </select><br>
            <button type="submit" name="update_user">Cập nhật thông tin</button>
        </form>
    <?php } ?>

    <!-- Form thêm người dùng -->
    <h2>Thêm người dùng mới</h2>
    <form method="POST" action="users.php">
        <input type="text" name="name" placeholder="Tên" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Mật khẩu" required><br>
        <input type="text" name="phone" placeholder="Số điện thoại"><br>
        <textarea name="address" placeholder="Địa chỉ"></textarea><br>
        <select name="role">
            <option value="customer">Khách hàng</option>
            <option value="admin">Quản trị viên</option>
        </select><br>
        <button type="submit" name="add_user">Thêm người dùng</button>
    </form>
</body>
</html>