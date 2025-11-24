<?php
require_once __DIR__ . '/../config/database.php';

class Order {
    private $conn;
    private $table = "orders";
    private $items_table = "order_items";

    public $id;
    public $user_id;
    public $total_amount;
    public $status;
    public $shipping_address;
    public $payment_method;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function createOrder($user_id, $cart_items, $shipping_address, $payment_method) {
        try {
            $this->conn->beginTransaction();
            
            // Tính tổng tiền
            $total = 0;
            foreach($cart_items as $item) {
                $total += $item['price'] * $item['quantity'];
            }
            
            // Tạo đơn hàng
            $query = "INSERT INTO " . $this->table . " 
                      SET user_id=:user_id, total_amount=:total_amount, 
                          shipping_address=:shipping_address, payment_method=:payment_method";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $user_id);
            $stmt->bindParam(":total_amount", $total);
            $stmt->bindParam(":shipping_address", $shipping_address);
            $stmt->bindParam(":payment_method", $payment_method);
            $stmt->execute();
            
            $order_id = $this->conn->lastInsertId();
            
            // Thêm chi tiết đơn hàng
            foreach($cart_items as $item) {
                $itemQuery = "INSERT INTO " . $this->items_table . " 
                              SET order_id=:order_id, product_id=:product_id, 
                                  quantity=:quantity, price=:price";
                $itemStmt = $this->conn->prepare($itemQuery);
                $itemStmt->bindParam(":order_id", $order_id);
                $itemStmt->bindParam(":product_id", $item['product_id']);
                $itemStmt->bindParam(":quantity", $item['quantity']);
                $itemStmt->bindParam(":price", $item['price']);
                $itemStmt->execute();
            }
            
            $this->conn->commit();
            return $order_id;
        } catch(Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getUserOrders($user_id) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE user_id=:user_id 
                  ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt;
    }

    public function getOrderById($order_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id=:id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $order_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getOrderItems($order_id) {
        $query = "SELECT oi.*, p.name, p.image 
                  FROM " . $this->items_table . " oi 
                  JOIN products p ON oi.product_id = p.id 
                  WHERE oi.order_id=:order_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":order_id", $order_id);
        $stmt->execute();
        return $stmt;
    }
}
?>

