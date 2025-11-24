<?php
require_once __DIR__ . '/config/config.php';

// Routing
$action = $_GET['action'] ?? 'home';

switch($action) {
    case 'home':
    case '':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->index();
        break;
        
    case 'about':
        require_once __DIR__ . '/controllers/HomeController.php';
        $controller = new HomeController();
        $controller->about();
        break;
        
    case 'products':
        require_once __DIR__ . '/controllers/ProductController.php';
        $controller = new ProductController();
        $controller->index();
        break;
        
    case 'product_detail':
        require_once __DIR__ . '/controllers/ProductController.php';
        $controller = new ProductController();
        $controller->detail();
        break;
        
    case 'login':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;
        
    case 'register':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->register();
        break;
        
    case 'logout':
        require_once __DIR__ . '/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;
        
    case 'cart':
        require_once __DIR__ . '/controllers/CartController.php';
        $controller = new CartController();
        $controller->index();
        break;
        
    case 'cart_add':
        require_once __DIR__ . '/controllers/CartController.php';
        $controller = new CartController();
        $controller->add();
        break;
        
    case 'cart_update':
        require_once __DIR__ . '/controllers/CartController.php';
        $controller = new CartController();
        $controller->update();
        break;
        
    case 'cart_remove':
        require_once __DIR__ . '/controllers/CartController.php';
        $controller = new CartController();
        $controller->remove();
        break;
        
    case 'review_add':
        require_once __DIR__ . '/controllers/ReviewController.php';
        $controller = new ReviewController();
        $controller->add();
        break;
        
    case 'checkout':
        require_once __DIR__ . '/controllers/PaymentController.php';
        $controller = new PaymentController();
        $controller->checkout();
        break;
        
    case 'payment_process':
        require_once __DIR__ . '/controllers/PaymentController.php';
        $controller = new PaymentController();
        $controller->process();
        break;
        
    case 'order_success':
        require_once __DIR__ . '/controllers/PaymentController.php';
        $controller = new PaymentController();
        $controller->success();
        break;
        
    case 'statistics':
        require_once __DIR__ . '/controllers/StatisticsController.php';
        $controller = new StatisticsController();
        $controller->index();
        break;
        
    default:
        header("HTTP/1.0 404 Not Found");
        echo "404 - Page Not Found";
        break;
}
?>

