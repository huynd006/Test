<?php
$page_title = "Thanh Toán - PhoneStore";
require_once __DIR__ . '/../layout/header.php';
?>

<section class="checkout-section">
    <h1>Thanh Toán</h1>
    
    <div class="checkout-container">
        <div class="checkout-summary">
            <h2>Đơn Hàng</h2>
            <table class="checkout-table">
                <thead>
                    <tr>
                        <th>Sản Phẩm</th>
                        <th>Số Lượng</th>
                        <th>Giá</th>
                        <th>Tổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($cart_items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
                            <td><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?> đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3"><strong>Tổng Cộng:</strong></td>
                        <td><strong><?php echo number_format($total, 0, ',', '.'); ?> đ</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="checkout-form">
            <h2>Thông Tin Giao Hàng</h2>
            <form method="POST" action="index.php?action=payment_process">
                <div class="form-group">
                    <label>Họ và tên:</label>
                    <input type="text" value="<?php echo htmlspecialchars($user_info['full_name'] ?? ''); ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" value="<?php echo htmlspecialchars($user_info['email'] ?? ''); ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Số điện thoại:</label>
                    <input type="text" value="<?php echo htmlspecialchars($user_info['phone'] ?? ''); ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Địa chỉ giao hàng: <span class="required">*</span></label>
                    <textarea name="shipping_address" rows="4" required><?php echo htmlspecialchars($user_info['address'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Phương thức thanh toán: <span class="required">*</span></label>
                    <select name="payment_method" id="payment_method" required onchange="toggleQRCode()">
                        <option value="">Chọn phương thức thanh toán</option>
                        <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                        <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                        <option value="credit_card">Thẻ tín dụng</option>
                    </select>
                </div>
                
                <div id="bank_transfer_info" class="bank-transfer-info" style="display: none;">
                    <h3>Thông Tin Chuyển Khoản</h3>
                    <div class="bank-details">
                        <p><strong>Ngân hàng:</strong> <?php echo htmlspecialchars($bank_info['bank_name']); ?></p>
                        <p><strong>Số tài khoản:</strong> <?php echo htmlspecialchars($bank_info['account_number']); ?></p>
                        <p><strong>Chủ tài khoản:</strong> <?php echo htmlspecialchars($bank_info['account_name']); ?></p>
                        <p><strong>Số tiền:</strong> <span class="amount"><?php echo number_format($total, 0, ',', '.'); ?> đ</span></p>
                        <p><strong>Nội dung:</strong> Thanh toan don hang PhoneStore</p>
                    </div>
                    <div class="qr-code-container">
                        <h4>Quét mã QR để chuyển khoản:</h4>
                        <img src="<?php echo $qr_code_url; ?>" alt="QR Code" class="qr-code-image">
                        <p class="qr-note">Sử dụng ứng dụng ngân hàng để quét mã QR và chuyển khoản</p>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Xác Nhận Đặt Hàng</button>
            </form>
        </div>
    </div>
</section>

<script>
function toggleQRCode() {
    const paymentMethod = document.getElementById('payment_method').value;
    const bankInfo = document.getElementById('bank_transfer_info');
    
    if(paymentMethod === 'bank_transfer') {
        bankInfo.style.display = 'block';
    } else {
        bankInfo.style.display = 'none';
    }
}
</script>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>

