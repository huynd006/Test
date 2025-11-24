<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Statistics.php';

class StatisticsController {
    private $conn;
    private $statistics;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->statistics = new Statistics($this->conn);
    }

    public function index() {
        // Kiểm tra quyền admin
        if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            $_SESSION['error'] = "Bạn không có quyền truy cập trang này";
            header("Location: index.php");
            exit;
        }

        $start_date = $_GET['start_date'] ?? null;
        $end_date = $_GET['end_date'] ?? null;
        $period = $_GET['period'] ?? 'month'; // day, month

        $total_revenue = $this->statistics->getTotalRevenue($start_date, $end_date);
        $order_stats = $this->statistics->getOrderStatistics();
        
        if($period == 'day') {
            $revenue_data = $this->statistics->getRevenueByDate(30);
        } else {
            $revenue_data = $this->statistics->getRevenueByMonth(12);
        }
        
        $top_products = $this->statistics->getTopProducts(10);
        $revenue_by_payment = $this->statistics->getRevenueByPaymentMethod();

        require_once __DIR__ . '/../views/statistics/index.php';
    }
}
?>











