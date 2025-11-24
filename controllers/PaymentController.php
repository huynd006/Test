<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../helpers/QRCodeHelper.php';

class PaymentController {
    private $conn;
    private $cart;
    private $order;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->cart = new Cart($this->conn);
        $this->order = new Order($this->conn);
        $this->user = new User($this->conn);
    }

    public function checkout() {
        if(!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = "Vui lòng đăng nhập để thanh toán";
            header("Location: index.php?action=login");
            exit;
        }
        
        $cart_items_result = $this->cart->getCartItems($_SESSION['user_id']);
        $cart_items = [];
        while($row = $cart_items_result->fetch(PDO::FETCH_ASSOC)) {
            $cart_items[] = $row;
        }
        
        if(empty($cart_items)) {
            $_SESSION['error'] = "Giỏ hàng trống";
            header("Location: index.php?action=cart");
            exit;
        }
        
        $total = $this->cart->getCartTotal($_SESSION['user_id']);
        $user_info = $this->user->getUserById($_SESSION['user_id']);
        
        // Thông tin tài khoản ngân hàng
        $bank_info = [
            'bank_name' => 'Vietcombank',
            'account_number' => '0123456789',
            'account_name' => 'CÔNG TY TNHH PHONESTORE'
        ];
        
        // Tạo QR code cho chuyển khoản
        $qr_code_url = QRCodeHelper::generateBankTransfer(
            $bank_info['bank_name'],
            $bank_info['account_number'],
            $bank_info['account_name'],
            $total,
            'Thanh toan don hang PhoneStore'
        );
        
        require_once __DIR__ . '/../views/payment/checkout.php';
    }

    public function process() {
        if(!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        
        $shipping_address = $_POST['shipping_address'] ?? '';
        $payment_method = $_POST['payment_method'] ?? '';
        
        if(empty($shipping_address) || empty($payment_method)) {
            $_SESSION['error'] = "Vui lòng nhập đầy đủ thông tin";
            header("Location: index.php?action=checkout");
            exit;
        }
        
        $cart_items_result = $this->cart->getCartItems($_SESSION['user_id']);
        $cart_items = [];
        while($row = $cart_items_result->fetch(PDO::FETCH_ASSOC)) {
            $cart_items[] = [
                'product_id' => $row['product_id'],
                'quantity' => $row['quantity'],
                'price' => $row['price']
            ];
        }
        
        if(empty($cart_items)) {
            $_SESSION['error'] = "Giỏ hàng trống";
            header("Location: index.php?action=cart");
            exit;
        }
        
        $order_id = $this->order->createOrder(
            $_SESSION['user_id'],
            $cart_items,
            $shipping_address,
            $payment_method
        );
        
        if($order_id) {
            $this->cart->clearCart($_SESSION['user_id']);
            $_SESSION['success'] = "Đặt hàng thành công. Mã đơn hàng: #" . $order_id;
            header("Location: index.php?action=order_success&id=" . $order_id);
            exit;
        } else {
            $_SESSION['error'] = "Đặt hàng thất bại";
            header("Location: index.php?action=checkout");
            exit;
        }
    }

    public function success() {
        $order_id = $_GET['id'] ?? null;
        
        if(!$order_id || !isset($_SESSION['user_id'])) {
            header("Location: index.php");
            exit;
        }
        
        $order = $this->order->getOrderById($order_id);
        
        if(!$order || $order['user_id'] != $_SESSION['user_id']) {
            header("Location: index.php");
            exit;
        }
        
        $order_items = $this->order->getOrderItems($order_id);
        require_once __DIR__ . '/../views/payment/success.php';
    }
}
?>

