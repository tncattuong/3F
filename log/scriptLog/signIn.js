// Toggle hiện/ẩn mật khẩu
function togglePassword() {
    const passwordInput = document.getElementById("password");
    const eyeIcon = document.getElementById("eye-icon");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.src = "../hinh/eyeOpen.png"; // Đảm bảo hình này tồn tại
    } else {
        passwordInput.type = "password";
        eyeIcon.src = "../hinh/eyeClosed.png";
    }
}

// Kiểm tra định dạng email và mật khẩu trước khi gửi
function validateForm() {
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();
    const emailError = document.getElementById("email-error");
    const passwordError = document.getElementById("password-error");

    let valid = true;
    emailError.textContent = "";
    passwordError.textContent = "";

    // Kiểm tra định dạng email
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
        emailError.textContent = "Email không hợp lệ.";
        valid = false;
    }

    // Kiểm tra độ dài mật khẩu
    if (password.length < 6) {
        passwordError.textContent = "Mật khẩu phải có ít nhất 6 ký tự.";
        valid = false;
    }

    return valid;
}
