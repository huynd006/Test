<?php
$page_title = htmlspecialchars($product['name']) . " - PhoneStore";
require_once __DIR__ . '/../layout/header.php';
?>

<section class="product-detail">
    <div class="product-detail-container">
        <div class="product-image">
            <img src="public/images/<?php echo htmlspecialchars($product['image'] ?? 'no-image.jpg'); ?>" 
                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                 onerror="this.src='public/images/no-image.jpg'">
        </div>
        
        <div class="product-info-detail">
            <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
            <h1><?php echo htmlspecialchars($product['name']); ?></h1>
            
            <?php if($rating_info['avg_rating']): ?>
                <div class="product-rating">
                    <span class="rating-stars">
                        <?php 
                        $avg_rating = round($rating_info['avg_rating']);
                        for($i = 1; $i <= 5; $i++): 
                        ?>
                            <i class="fas fa-star <?php echo $i <= $avg_rating ? 'active' : ''; ?>"></i>
                        <?php endfor; ?>
                    </span>
                    <span>(<?php echo $rating_info['total_reviews']; ?> đánh giá)</span>
                </div>
            <?php endif; ?>
            
            <p class="product-price"><?php echo number_format($product['price'], 0, ',', '.'); ?> đ</p>
            <p class="product-stock">Còn lại: <?php echo $product['stock']; ?> sản phẩm</p>
            <p class="product-brand">Thương hiệu: <?php echo htmlspecialchars($product['brand']); ?></p>
            
            <div class="product-description">
                <h3>Mô Tả Sản Phẩm</h3>
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
            
            <?php if($product['stock'] > 0): ?>
                <form method="POST" action="index.php?action=cart_add" class="add-to-cart-form">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                    <button type="submit" class="btn btn-primary">Thêm Vào Giỏ Hàng</button>
                </form>
            <?php else: ?>
                <p class="out-of-stock">Hết hàng</p>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="product-reviews">
        <h2>Đánh Giá Sản Phẩm</h2>
        
        <?php if(isset($_SESSION['user_id']) && !$has_reviewed): ?>
            <div class="add-review">
                <h3>Thêm Đánh Giá</h3>
                <form method="POST" action="index.php?action=review_add">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <div class="rating-input">
                        <label>Đánh giá:</label>
                        <select name="rating" required>
                            <option value="">Chọn đánh giá</option>
                            <option value="5">5 sao - Tuyệt vời</option>
                            <option value="4">4 sao - Tốt</option>
                            <option value="3">3 sao - Bình thường</option>
                            <option value="2">2 sao - Không tốt</option>
                            <option value="1">1 sao - Rất tệ</option>
                        </select>
                    </div>
                    <textarea name="comment" placeholder="Nhận xét của bạn..." rows="4" required></textarea>
                    <button type="submit" class="btn btn-primary">Gửi Đánh Giá</button>
                </form>
            </div>
        <?php elseif(!isset($_SESSION['user_id'])): ?>
            <p>Vui lòng <a href="index.php?action=login">đăng nhập</a> để đánh giá sản phẩm.</p>
        <?php endif; ?>
        
        <div class="reviews-list">
            <?php 
            $has_reviews = false;
            while($review = $reviews->fetch(PDO::FETCH_ASSOC)): 
                $has_reviews = true;
            ?>
                <div class="review-item">
                    <div class="review-header">
                        <strong><?php echo htmlspecialchars($review['full_name'] ?? $review['username']); ?></strong>
                        <span class="review-date"><?php echo date('d/m/Y H:i', strtotime($review['created_at'])); ?></span>
                        <div class="review-rating">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'active' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p class="review-comment"><?php echo nl2br(htmlspecialchars($review['comment'])); ?></p>
                </div>
            <?php endwhile; ?>
            
            <?php if(!$has_reviews): ?>
                <p>Chưa có đánh giá nào cho sản phẩm này.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

