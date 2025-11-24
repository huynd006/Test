<?php
$page_title = "Sản Phẩm - PhoneStore";
require_once __DIR__ . '/../layout/header.php';
?>

<section class="products-page">
    <h1>Sản Phẩm</h1>
    
    <div class="products-filter">
        <form method="GET" action="index.php">
            <input type="hidden" name="action" value="products">
            <input type="text" name="search" placeholder="Tìm kiếm sản phẩm..." 
                   value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            <select name="category">
                <option value="">Tất cả danh mục</option>
                <?php foreach($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>" 
                            <?php echo (isset($_GET['category']) && $_GET['category'] == $category['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Tìm Kiếm</button>
        </form>
    </div>
    
    <div class="product-grid">
        <?php 
        $has_products = false;
        while($product = $products->fetch(PDO::FETCH_ASSOC)): 
            $has_products = true;
        ?>
            <div class="product-card">
                <img src="public/images/<?php echo htmlspecialchars($product['image'] ?? 'no-image.jpg'); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     onerror="this.src='public/images/no-image.jpg'">
                <div class="product-info">
                    <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-price"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</p>
                    <p class="product-stock">Còn lại: <?php echo $product['stock']; ?> sản phẩm</p>
                    <a href="index.php?action=product_detail&id=<?php echo $product['id']; ?>" 
                       class="btn btn-primary">Xem Chi Tiết</a>
                </div>
            </div>
        <?php endwhile; ?>
        
        <?php if(!$has_products): ?>
            <p class="no-products">Không tìm thấy sản phẩm nào.</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

