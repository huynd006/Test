<?php
$page_title = "Đăng Ký - PhoneStore";
require_once __DIR__ . '/../layout/header.php';
?>

<section class="auth-section">
    <div class="auth-container">
        <h2>Đăng Ký</h2>
        <form method="POST" action="index.php?action=register">
            <div class="form-group">
                <label>Tên đăng nhập:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Mật khẩu:</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Xác nhận mật khẩu:</label>
                <input type="password" name="confirm_password" required>
            </div>
            <div class="form-group">
                <label>Họ và tên:</label>
                <input type="text" name="full_name">
            </div>
            <div class="form-group">
                <label>Số điện thoại:</label>
                <input type="text" name="phone">
            </div>
            <div class="form-group">
                <label>Địa chỉ:</label>
                <textarea name="address" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Đăng Ký</button>
        </form>
        <p class="auth-link">Đã có tài khoản? <a href="index.php?action=login">Đăng nhập ngay</a></p>
    </div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

