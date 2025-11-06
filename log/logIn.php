<?php
session_start();

// Nếu đã đăng nhập, chuyển hướng theo role
if (isset($_SESSION['user_role'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: ../Admin/homeAD.php");
    } else {
        header("Location: ../Pages/home.php");
    }
    exit;
}

// Xử lý cookie nhớ tài khoản
$email = $_COOKIE['remember_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>3F's Log In</title>
    <link rel="stylesheet" href="cssLog/logIn.css">
</head>
<body>
<div id="khung">
    <div class="logo-section">
        <a href="../Pages/home.php"><img src="../hinh/logo.png" alt="Logo"></a>
    </div>

    <div>
        <div class="header">
            <h1>Welcome back to 3F</h1>
            <p><em><strong>Log in to your account and start exploring</strong></em></p>
        </div>
        <div class="divider"><hr><hr></div>

        <form action="logIn.php" method="post" onsubmit="return validateForm();">
            <div class="email-input">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
                <p id="email-error" style="color:red;"></p>
            </div>

            <div class="password-input">
                <label for="password">Password:</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" required>
                    <span onclick="togglePassword()" class="eye-icon">
                        <img src="../hinh/eyeClosed.png" id="eye-icon">
                    </span>
                </div>
                <p id="password-error" style="color:red;"></p>
            </div>

            <div class="remember-me">
                <input type="checkbox" id="remember" name="remember" <?= $email ? 'checked' : '' ?>>
                <label for="remember">Remember me</label>
            </div>

            <div class="submit-btn">
                <button type="submit">Log in with email</button>
            </div>
        </form>

        <div class="forgot-password"><a href="FP.php">Forgot your password?</a></div>

        <div class="footer">
            <p>By proceeding, you agree to our
                <a href="terms.html">Terms</a> and
                <a href="policy.html">Privacy Policy</a>.
            </p>
            <p>Don't have an account?
                <a href="signUp.php">Sign up</a> now.
            </p>
        </div>
    </div>
</div>

<script src="scriptLog/signIn.js"></script>
</body>
</html>

<?php
// ==== Xử lý sau khi gửi form ====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    include '../plus/connect.php';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        // Kiểm tra mật khẩu nếu người dùng đã tồn tại
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_id'] = $user['id']; // <-- Ghi nhớ ID người dùng

            if ($remember) {
                setcookie('remember_email', $email, time() + (86400 * 7), "/");
            } else {
                setcookie('remember_email', '', time() - 3600, "/");
            }

            // Chuyển hướng tùy theo vai trò
            if ($user['role'] === 'admin') {
                header("Location: ../Admin/homeAD.php");
            } else {
                header("Location: ../Pages/home.php");
            }
            exit;
        } else {
            echo "<script>alert('Sai mật khẩu.');</script>";
        }
    } else {
        // Nếu không tìm thấy tài khoản, thông báo và chuyển đến trang đăng ký
        echo "<script>alert('Tài khoản chưa tồn tại!'); 
                window.location.href = 'signUp.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
