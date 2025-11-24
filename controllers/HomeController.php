<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class HomeController {
    private $conn;
    private $product;
    private $category;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->product = new Product($this->conn);
        $this->category = new Category($this->conn);
    }

    public function index() {
        $products = $this->product->getAll();
        $categories = $this->category->getAll();
        require_once __DIR__ . '/../views/home/index.php';
    }

    public function about() {
        require_once __DIR__ . '/../views/home/about.php';
    }
}
?>

