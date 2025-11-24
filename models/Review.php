<?php
require_once __DIR__ . '/../config/database.php';

class Review {
    private $conn;
    private $table = "reviews";

    public $id;
    public $product_id;
    public $user_id;
    public $rating;
    public $comment;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function addReview() {
        $query = "INSERT INTO " . $this->table . " 
                  SET product_id=:product_id, user_id=:user_id, 
                      rating=:rating, comment=:comment";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":product_id", $this->product_id);
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":rating", $this->rating);
        $stmt->bindParam(":comment", $this->comment);
        
        return $stmt->execute();
    }

    public function getProductReviews($product_id) {
        $query = "SELECT r.*, u.username, u.full_name 
                  FROM " . $this->table . " r 
                  JOIN users u ON r.user_id = u.id 
                  WHERE r.product_id=:product_id 
                  ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":product_id", $product_id);
        $stmt->execute();
        return $stmt;
    }

    public function getAverageRating($product_id) {
        $query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
                  FROM " . $this->table . " 
                  WHERE product_id=:product_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":product_id", $product_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function hasUserReviewed($product_id, $user_id) {
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE product_id=:product_id AND user_id=:user_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":product_id", $product_id);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
}
?>

