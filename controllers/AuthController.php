<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $conn;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->user = new User($this->conn);
    }

    public function login() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if(empty($username) || empty($password)) {
                $_SESSION['error'] = "Vui lòng nhập đầy đủ thông tin";
                header("Location: index.php?action=login");
                exit;
            }
            
            if($this->user->login($username, $password)) {
                $_SESSION['user_id'] = $this->user->id;
                $_SESSION['username'] = $this->user->username;
                $_SESSION['full_name'] = $this->user->full_name;
                $_SESSION['role'] = $this->user->role;
                $_SESSION['success'] = "Đăng nhập thành công";
                header("Location: index.php");
                exit;
            } else {
                $_SESSION['error'] = "Tên đăng nhập hoặc mật khẩu không đúng";
                header("Location: index.php?action=login");
                exit;
            }
        } else {
            require_once __DIR__ . '/../views/auth/login.php';
        }
    }

    public function register() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';
            $full_name = $_POST['full_name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $address = $_POST['address'] ?? '';
            
            if(empty($username) || empty($email) || empty($password)) {
                $_SESSION['error'] = "Vui lòng nhập đầy đủ thông tin";
                header("Location: index.php?action=register");
                exit;
            }
            
            if($password !== $confirm_password) {
                $_SESSION['error'] = "Mật khẩu xác nhận không khớp";
                header("Location: index.php?action=register");
                exit;
            }
            
            if($this->user->checkUsernameExists($username)) {
                $_SESSION['error'] = "Tên đăng nhập đã tồn tại";
                header("Location: index.php?action=register");
                exit;
            }
            
            if($this->user->checkEmailExists($email)) {
                $_SESSION['error'] = "Email đã tồn tại";
                header("Location: index.php?action=register");
                exit;
            }
            
            $this->user->username = $username;
            $this->user->email = $email;
            $this->user->password = $password;
            $this->user->full_name = $full_name;
            $this->user->phone = $phone;
            $this->user->address = $address;
            
            if($this->user->register()) {
                $_SESSION['success'] = "Đăng ký thành công. Vui lòng đăng nhập.";
                header("Location: index.php?action=login");
                exit;
            } else {
                $_SESSION['error'] = "Đăng ký thất bại";
                header("Location: index.php?action=register");
                exit;
            }
        } else {
            require_once __DIR__ . '/../views/auth/register.php';
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
?>

