<?php
require_once __DIR__ . '/../config/database.php';

class Cart {
    private $conn;
    private $table = "cart";

    public $id;
    public $user_id;
    public $product_id;
    public $quantity;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function addToCart($user_id, $product_id, $quantity = 1) {
        $checkQuery = "SELECT * FROM " . $this->table . " 
                       WHERE user_id=:user_id AND product_id=:product_id";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(":user_id", $user_id);
        $checkStmt->bindParam(":product_id", $product_id);
        $checkStmt->execute();
        
        if($checkStmt->rowCount() > 0) {
            $query = "UPDATE " . $this->table . " 
                      SET quantity = quantity + :quantity 
                      WHERE user_id=:user_id AND product_id=:product_id";
        } else {
            $query = "INSERT INTO " . $this->table . " 
                      SET user_id=:user_id, product_id=:product_id, quantity=:quantity";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":product_id", $product_id);
        $stmt->bindParam(":quantity", $quantity);
        
        return $stmt->execute();
    }

    public function getCartItems($user_id) {
        $query = "SELECT c.*, p.name, p.price, p.image, p.stock 
                  FROM " . $this->table . " c 
                  JOIN products p ON c.product_id = p.id 
                  WHERE c.user_id=:user_id 
                  ORDER BY c.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt;
    }

    public function updateQuantity($id, $quantity) {
        $query = "UPDATE " . $this->table . " SET quantity=:quantity WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":quantity", $quantity);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function removeItem($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function clearCart($user_id) {
        $query = "DELETE FROM " . $this->table . " WHERE user_id=:user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        return $stmt->execute();
    }

    public function getCartTotal($user_id) {
        $query = "SELECT SUM(c.quantity * p.price) as total 
                  FROM " . $this->table . " c 
                  JOIN products p ON c.product_id = p.id 
                  WHERE c.user_id=:user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
}
?>

