<?php
require_once __DIR__ . '/../config/database.php';

class Statistics {
    private $conn;
    private $orders_table = "orders";
    private $order_items_table = "order_items";
    private $products_table = "products";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Lấy tổng doanh thu
     */
    public function getTotalRevenue($start_date = null, $end_date = null) {
        $query = "SELECT SUM(total_amount) as total FROM " . $this->orders_table . " 
                  WHERE status IN ('processing', 'shipped', 'delivered')";
        
        if($start_date) {
            $query .= " AND created_at >= :start_date";
        }
        if($end_date) {
            $query .= " AND created_at <= :end_date";
        }
        
        $stmt = $this->conn->prepare($query);
        
        if($start_date) {
            $stmt->bindParam(":start_date", $start_date);
        }
        if($end_date) {
            $stmt->bindParam(":end_date", $end_date);
        }
        
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    /**
     * Lấy doanh thu theo ngày
     */
    public function getRevenueByDate($days = 30) {
        $query = "SELECT DATE(created_at) as date, SUM(total_amount) as revenue, COUNT(*) as orders
                  FROM " . $this->orders_table . " 
                  WHERE status IN ('processing', 'shipped', 'delivered')
                  AND created_at >= DATE_SUB(NOW(), INTERVAL :days DAY)
                  GROUP BY DATE(created_at)
                  ORDER BY date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":days", $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Lấy doanh thu theo tháng
     */
    public function getRevenueByMonth($months = 12) {
        $query = "SELECT DATE_FORMAT(created_at, '%Y-%m') as month, 
                  SUM(total_amount) as revenue, COUNT(*) as orders
                  FROM " . $this->orders_table . " 
                  WHERE status IN ('processing', 'shipped', 'delivered')
                  AND created_at >= DATE_SUB(NOW(), INTERVAL :months MONTH)
                  GROUP BY DATE_FORMAT(created_at, '%Y-%m')
                  ORDER BY month DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":months", $months, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Lấy sản phẩm bán chạy
     */
    public function getTopProducts($limit = 10) {
        $query = "SELECT p.id, p.name, p.price, SUM(oi.quantity) as total_sold, 
                  SUM(oi.quantity * oi.price) as total_revenue
                  FROM " . $this->order_items_table . " oi
                  JOIN " . $this->products_table . " p ON oi.product_id = p.id
                  JOIN " . $this->orders_table . " o ON oi.order_id = o.id
                  WHERE o.status IN ('processing', 'shipped', 'delivered')
                  GROUP BY p.id, p.name, p.price
                  ORDER BY total_sold DESC
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Lấy thống kê đơn hàng
     */
    public function getOrderStatistics() {
        $query = "SELECT 
                  COUNT(*) as total_orders,
                  SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_orders,
                  SUM(CASE WHEN status = 'processing' THEN 1 ELSE 0 END) as processing_orders,
                  SUM(CASE WHEN status = 'shipped' THEN 1 ELSE 0 END) as shipped_orders,
                  SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) as delivered_orders,
                  SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_orders,
                  SUM(total_amount) as total_revenue
                  FROM " . $this->orders_table;
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Lấy doanh thu theo phương thức thanh toán
     */
    public function getRevenueByPaymentMethod() {
        $query = "SELECT payment_method, 
                  SUM(total_amount) as revenue, 
                  COUNT(*) as orders
                  FROM " . $this->orders_table . " 
                  WHERE status IN ('processing', 'shipped', 'delivered')
                  GROUP BY payment_method
                  ORDER BY revenue DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>











