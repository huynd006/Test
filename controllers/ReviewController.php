<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Review.php';

class ReviewController {
    private $conn;
    private $review;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->review = new Review($this->conn);
    }

    public function add() {
        if(!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = "Vui lòng đăng nhập để đánh giá sản phẩm";
            header("Location: index.php?action=login");
            exit;
        }
        
        $product_id = $_POST['product_id'] ?? null;
        $rating = $_POST['rating'] ?? 0;
        $comment = $_POST['comment'] ?? '';
        
        if(!$product_id || $rating < 1 || $rating > 5) {
            $_SESSION['error'] = "Đánh giá không hợp lệ";
            header("Location: index.php?action=product_detail&id=" . $product_id);
            exit;
        }
        
        if($this->review->hasUserReviewed($product_id, $_SESSION['user_id'])) {
            $_SESSION['error'] = "Bạn đã đánh giá sản phẩm này rồi";
            header("Location: index.php?action=product_detail&id=" . $product_id);
            exit;
        }
        
        $this->review->product_id = $product_id;
        $this->review->user_id = $_SESSION['user_id'];
        $this->review->rating = $rating;
        $this->review->comment = $comment;
        
        if($this->review->addReview()) {
            $_SESSION['success'] = "Đánh giá thành công";
        } else {
            $_SESSION['error'] = "Không thể thêm đánh giá";
        }
        
        header("Location: index.php?action=product_detail&id=" . $product_id);
        exit;
    }
}
?>

