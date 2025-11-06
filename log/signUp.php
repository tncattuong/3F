<?php
session_start();

// Nếu đã đăng nhập thì chuyển về trang chính
if (isset($_SESSION['user_email'])) {
    header("Location: ../Pages/home.php");
    exit;
}

// Xử lý form đăng ký
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Vui lòng nhập đầy đủ email và mật khẩu!";
    } else {
        include '../plus/connect.php';  // Kết nối CSDL

        // Kiểm tra email đã tồn tại
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email đã tồn tại!";
        } else {
            // Đăng ký người dùng mới
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $defaultName = "User";
            $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $defaultName, $email, $hashedPassword);

            if ($stmt->execute()) {
                header("Location: logIn.php");
                exit;
            } else {
                $error = "Lỗi khi tạo tài khoản: " . $stmt->error;
            }
        }

        $stmt->close();
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>3F's Sign Up</title>
    <!-- CSS từ thư mục cssLog/ -->
    <link rel="stylesheet" type="text/css" href="cssLog/logIn.css">
</head>
<body>
<div id="khung">
    <div class="logo-section">
        <!-- logo nằm trong thư mục hinh/ -->
        <a href="../Pages/home.php">
            <img src="../hinh/logo.png" alt="Logo">
        </a>
    </div>

    <div>
        <div class="header">
            <h1>Welcome to 3F</h1>
            <p><em><strong>Sign up and create new experiences</strong></em></p>
        </div>
        <div class="divider"><hr><hr></div>

        <?php if (!empty($error)) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>

        <form method="post" onsubmit="return validateForm();">
            <div class="email-input">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="user@email.com" required>
                <p id="email-error" style="color: red;"></p>
            </div>

            <div class="password-input">
                <label for="password">Password:</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" placeholder="********" required>
                    <span onclick="togglePassword()" class="eye-icon">
                        <!-- icon mắt trong thư mục hinh/ -->
                        <img src="../hinh/eyeClosed.png" id="eye-icon" alt="Show Password">
                    </span>
                </div>
                <p id="password-error" style="color: red;"></p>
            </div>

            <div class="submit-btn">
                <button type="submit">Sign up with email</button>
            </div>
        </form>

        <div class="forgot-password">
            <a href="FP.php">Forgot your password?</a>
        </div>

        <div class="footer">
            <p>By proceeding, you agree to our
                <a href="terms.html">Terms</a> and
                <a href="policy.html">Privacy Policy</a>.
            </p>
            <p>Have an account?
                <a href="logIn.php">Log in</a>.
            </p>
        </div>
    </div>
</div>

<!-- script nằm trong log/scriptLog -->
<script src="scriptLog/signIn.js"></script>
</body>
</html>
