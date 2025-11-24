<?php
// Define base paths
define('BASE_PATH', dirname(__DIR__));
define('PUBLIC_PATH', BASE_PATH . '/public');
define('VIEWS_PATH', BASE_PATH . '/views');
define('MODELS_PATH', BASE_PATH . '/models');
define('CONTROLLERS_PATH', BASE_PATH . '/controllers');

// Define base URL (adjust based on your server configuration)
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$script = $_SERVER['SCRIPT_NAME'];
$dirname = dirname($script);
$base_url = $protocol . '://' . $host . ($dirname === '/' ? '' : $dirname) . '/';
define('BASE_URL', $base_url);
define('PUBLIC_URL', BASE_URL . 'public/');
?>











