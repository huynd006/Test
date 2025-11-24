<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Review.php';

class ProductController {
    private $conn;
    private $product;
    private $category;
    private $review;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->product = new Product($this->conn);
        $this->category = new Category($this->conn);
        $this->review = new Review($this->conn);
    }

    public function index() {
        $category_id = $_GET['category'] ?? null;
        $search = $_GET['search'] ?? '';
        
        if($search) {
            $products = $this->product->search($search);
        } elseif($category_id) {
            $products = $this->product->getByCategory($category_id);
        } else {
            $products = $this->product->getAll();
        }
        
        $categories_stmt = $this->category->getAll();
        $categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../views/products/index.php';
    }

    public function detail() {
        $id = $_GET['id'] ?? null;
        
        if(!$id) {
            header("Location: index.php?action=products");
            exit;
        }
        
        $product = $this->product->getById($id);
        
        if(!$product) {
            header("Location: index.php?action=products");
            exit;
        }
        
        $reviews = $this->review->getProductReviews($id);
        $rating_info = $this->review->getAverageRating($id);
        $has_reviewed = isset($_SESSION['user_id']) ? 
            $this->review->hasUserReviewed($id, $_SESSION['user_id']) : false;
        
        require_once __DIR__ . '/../views/products/detail.php';
    }
}
?>

