<?php
$page_title = "Đăng Nhập - PhoneStore";
require_once __DIR__ . '/../layout/header.php';
?>

<section class="auth-section">
    <div class="auth-container">
        <h2>Đăng Nhập</h2>
        <form method="POST" action="index.php?action=login">
            <div class="form-group">
                <label>Tên đăng nhập hoặc Email:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Đăng Nhập</button>
        </form>
        <p class="auth-link">Chưa có tài khoản? <a href="index.php?action=register">Đăng ký ngay</a></p>
    </div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

