<?php
$page_title = "Trang Chủ - PhoneStore";
require_once __DIR__ . '/../layout/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <h1>Chào Mừng Đến Với PhoneStore</h1>
        <p>Nơi cung cấp điện thoại chất lượng cao với giá tốt nhất</p>
        <a href="index.php?action=products" class="btn btn-primary">Xem Sản Phẩm</a>
    </div>
</section>

<section class="categories">
    <h2>Danh Mục Sản Phẩm</h2>
    <div class="category-grid">
        <?php while($category = $categories->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="category-card">
                <a href="index.php?action=products&category=<?php echo $category['id']; ?>">
                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['description'] ?? ''); ?></p>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<section class="featured-products">
    <h2>Sản Phẩm Nổi Bật</h2>
    <div class="product-grid">
        <?php 
        $count = 0;
        while(($product = $products->fetch(PDO::FETCH_ASSOC)) && $count < 8): 
            $count++;
        ?>
            <div class="product-card">
                <img src="public/images/<?php echo htmlspecialchars($product['image'] ?? 'no-image.jpg'); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     onerror="this.src='public/images/no-image.jpg'">
                <div class="product-info">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-price"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</p>
                    <a href="index.php?action=product_detail&id=<?php echo $product['id']; ?>" 
                       class="btn btn-primary">Xem Chi Tiết</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <div class="text-center">
        <a href="index.php?action=products" class="btn btn-secondary">Xem Tất Cả Sản Phẩm</a>
    </div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

