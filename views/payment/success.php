<?php
$page_title = "Đặt Hàng Thành Công - PhoneStore";
require_once __DIR__ . '/../layout/header.php';
?>

<section class="order-success">
    <div class="success-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1>Đặt Hàng Thành Công!</h1>
        <p class="order-number">Mã đơn hàng: #<?php echo $order['id']; ?></p>
        
        <div class="order-details">
            <h2>Chi Tiết Đơn Hàng</h2>
            <table class="order-table">
                <tr>
                    <td><strong>Ngày đặt hàng:</strong></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                </tr>
                <tr>
                    <td><strong>Tổng tiền:</strong></td>
                    <td><?php echo number_format($order['total_amount'], 0, ',', '.'); ?> đ</td>
                </tr>
                <tr>
                    <td><strong>Phương thức thanh toán:</strong></td>
                    <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                </tr>
                <tr>
                    <td><strong>Địa chỉ giao hàng:</strong></td>
                    <td><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></td>
                </tr>
                <tr>
                    <td><strong>Trạng thái:</strong></td>
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                </tr>
            </table>
            
            <h3>Sản Phẩm</h3>
            <table class="order-items-table">
                <thead>
                    <tr>
                        <th>Sản Phẩm</th>
                        <th>Số Lượng</th>
                        <th>Giá</th>
                        <th>Tổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($item = $order_items->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                            <td><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> đ</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div class="success-actions">
            <a href="index.php" class="btn btn-primary">Về Trang Chủ</a>
            <a href="index.php?action=products" class="btn btn-secondary">Tiếp Tục Mua Sắm</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

