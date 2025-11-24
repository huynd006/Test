<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Product.php';

class CartController {
    private $conn;
    private $cart;
    private $product;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->cart = new Cart($this->conn);
        $this->product = new Product($this->conn);
    }

    public function index() {
        if(!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = "Vui lòng đăng nhập để xem giỏ hàng";
            header("Location: index.php?action=login");
            exit;
        }
        
        $cart_items = $this->cart->getCartItems($_SESSION['user_id']);
        $total = $this->cart->getCartTotal($_SESSION['user_id']);
        require_once __DIR__ . '/../views/cart/index.php';
    }

    public function add() {
        if(!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = "Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng";
            header("Location: index.php?action=login");
            exit;
        }
        
        $product_id = $_POST['product_id'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;
        
        if(!$product_id) {
            $_SESSION['error'] = "Sản phẩm không hợp lệ";
            header("Location: index.php?action=products");
            exit;
        }
        
        if($this->cart->addToCart($_SESSION['user_id'], $product_id, $quantity)) {
            $_SESSION['success'] = "Đã thêm sản phẩm vào giỏ hàng";
        } else {
            $_SESSION['error'] = "Không thể thêm sản phẩm vào giỏ hàng";
        }
        
        header("Location: index.php?action=cart");
        exit;
    }

    public function update() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        
        $id = $_POST['id'] ?? null;
        $quantity = $_POST['quantity'] ?? 1;
        
        if($id && $quantity > 0) {
            $this->cart->updateQuantity($id, $quantity);
        }
        
        header("Location: index.php?action=cart");
        exit;
    }

    public function remove() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        
        $id = $_GET['id'] ?? null;
        
        if($id) {
            $this->cart->removeItem($id);
            $_SESSION['success'] = "Đã xóa sản phẩm khỏi giỏ hàng";
        }
        
        header("Location: index.php?action=cart");
        exit;
    }
}
?>

