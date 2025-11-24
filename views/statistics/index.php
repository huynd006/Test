<?php
$page_title = "Thống Kê Doanh Thu - PhoneStore";
require_once __DIR__ . '/../layout/header.php';
?>

<section class="statistics-section">
    <h1>Thống Kê Doanh Thu</h1>
    
    <div class="statistics-filters">
        <form method="GET" action="index.php" class="filter-form">
            <input type="hidden" name="action" value="statistics">
            <div class="filter-group">
                <label>Từ ngày:</label>
                <input type="date" name="start_date" value="<?php echo htmlspecialchars($_GET['start_date'] ?? ''); ?>">
            </div>
            <div class="filter-group">
                <label>Đến ngày:</label>
                <input type="date" name="end_date" value="<?php echo htmlspecialchars($_GET['end_date'] ?? ''); ?>">
            </div>
            <div class="filter-group">
                <label>Chu kỳ:</label>
                <select name="period">
                    <option value="day" <?php echo (($_GET['period'] ?? 'month') == 'day') ? 'selected' : ''; ?>>Theo ngày</option>
                    <option value="month" <?php echo (($_GET['period'] ?? 'month') == 'month') ? 'selected' : ''; ?>>Theo tháng</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Lọc</button>
            <a href="index.php?action=statistics" class="btn btn-secondary">Xóa bộ lọc</a>
        </form>
    </div>

    <div class="statistics-cards">
        <div class="stat-card">
            <div class="stat-icon revenue">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-content">
                <h3>Tổng Doanh Thu</h3>
                <p class="stat-value"><?php echo number_format($total_revenue, 0, ',', '.'); ?> đ</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orders">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-content">
                <h3>Tổng Đơn Hàng</h3>
                <p class="stat-value"><?php echo number_format($order_stats['total_orders'], 0, ',', '.'); ?></p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon pending">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h3>Đơn Chờ Xử Lý</h3>
                <p class="stat-value"><?php echo number_format($order_stats['pending_orders'], 0, ',', '.'); ?></p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon delivered">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <h3>Đơn Đã Giao</h3>
                <p class="stat-value"><?php echo number_format($order_stats['delivered_orders'], 0, ',', '.'); ?></p>
            </div>
        </div>
    </div>

    <div class="statistics-grid">
        <div class="stat-chart">
            <h2>Doanh Thu <?php echo $period == 'day' ? 'Theo Ngày' : 'Theo Tháng'; ?></h2>
            <div class="chart-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><?php echo $period == 'day' ? 'Ngày' : 'Tháng'; ?></th>
                            <th>Số Đơn</th>
                            <th>Doanh Thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $revenue_data->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row[$period == 'day' ? 'date' : 'month']); ?></td>
                                <td><?php echo number_format($row['orders'], 0, ',', '.'); ?></td>
                                <td><?php echo number_format($row['revenue'], 0, ',', '.'); ?> đ</td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="stat-chart">
            <h2>Sản Phẩm Bán Chạy</h2>
            <div class="chart-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Sản Phẩm</th>
                            <th>Số Lượng</th>
                            <th>Doanh Thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($product = $top_products->fetch(PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo number_format($product['total_sold'], 0, ',', '.'); ?></td>
                                <td><?php echo number_format($product['total_revenue'], 0, ',', '.'); ?> đ</td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="stat-chart full-width">
        <h2>Doanh Thu Theo Phương Thức Thanh Toán</h2>
        <div class="chart-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Phương Thức</th>
                        <th>Số Đơn</th>
                        <th>Doanh Thu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($payment = $revenue_by_payment->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td>
                                <?php 
                                $method_names = [
                                    'cod' => 'Thanh toán khi nhận hàng',
                                    'bank_transfer' => 'Chuyển khoản ngân hàng',
                                    'credit_card' => 'Thẻ tín dụng'
                                ];
                                echo htmlspecialchars($method_names[$payment['payment_method']] ?? $payment['payment_method']);
                                ?>
                            </td>
                            <td><?php echo number_format($payment['orders'], 0, ',', '.'); ?></td>
                            <td><?php echo number_format($payment['revenue'], 0, ',', '.'); ?> đ</td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>











