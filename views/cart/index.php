<?php
$page_title = "Giỏ Hàng - PhoneStore";
require_once __DIR__ . '/../layout/header.php';
?>

<section class="cart-section">
    <h1>Giỏ Hàng</h1>
    
    <?php 
    $cart_items_array = [];
    while($row = $cart_items->fetch(PDO::FETCH_ASSOC)) {
        $cart_items_array[] = $row;
    }
    
    if(empty($cart_items_array)): 
    ?>
        <p class="empty-cart">Giỏ hàng của bạn đang trống.</p>
        <a href="index.php?action=products" class="btn btn-primary">Tiếp Tục Mua Sắm</a>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Sản Phẩm</th>
                    <th>Giá</th>
                    <th>Số Lượng</th>
                    <th>Tổng</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($cart_items_array as $item): ?>
                    <tr>
                        <td>
                            <div class="cart-item-info">
                                <img src="public/images/<?php echo htmlspecialchars($item['image'] ?? 'no-image.jpg'); ?>" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>"
                                     onerror="this.src='public/images/no-image.jpg'">
                                <span><?php echo htmlspecialchars($item['name']); ?></span>
                            </div>
                        </td>
                        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                        <td>
                            <form method="POST" action="index.php?action=cart_update" class="update-quantity-form">
                                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                       min="1" max="<?php echo $item['stock']; ?>">
                                <button type="submit" class="btn btn-small">Cập Nhật</button>
                            </form>
                        </td>
                        <td><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> đ</td>
                        <td>
                            <a href="index.php?action=cart_remove&id=<?php echo $item['id']; ?>" 
                               class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Tổng Cộng:</strong></td>
                    <td><strong><?php echo number_format($total, 0, ',', '.'); ?> đ</strong></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        
        <div class="cart-actions">
            <a href="index.php?action=products" class="btn btn-secondary">Tiếp Tục Mua Sắm</a>
            <a href="index.php?action=checkout" class="btn btn-primary">Thanh Toán</a>
        </div>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

