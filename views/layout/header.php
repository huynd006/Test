<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Cửa Hàng Điện Thoại'; ?></title>
    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php"><i class="fas fa-mobile-alt"></i> PhoneStore</a>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Trang Chủ</a></li>
                <li><a href="index.php?action=products">Sản Phẩm</a></li>
                <li><a href="index.php?action=about">Giới Thiệu</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="index.php?action=cart"><i class="fas fa-shopping-cart"></i> Giỏ Hàng</a></li>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="index.php?action=statistics"><i class="fas fa-chart-bar"></i> Thống Kê</a></li>
                    <?php endif; ?>
                    <li class="dropdown">
                        <a href="#"><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['full_name'] ?? $_SESSION['username']); ?></a>
                        <ul class="dropdown-menu">
                            <li><a href="index.php?action=logout">Đăng Xuất</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li><a href="index.php?action=login">Đăng Nhập</a></li>
                    <li><a href="index.php?action=register">Đăng Ký</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="container">
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

