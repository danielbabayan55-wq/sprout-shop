<?php
session_start();

require_once __DIR__ . '/app/core/config.php';
require_once 'app/core/Database.php';
require_once 'app/core/Controller.php';
require_once __DIR__ . '/app/core/Csrf.php';

require_once 'app/core/Router.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($_SERVER['REQUEST_METHOD'] === 'GET' && strpos($path, '/admin') !== 0 && !preg_match('/\.\w+$/', $path)) {
    $pdo = Database::connect();
    $stmt = $pdo->prepare("INSERT INTO visits (session_id, user_id, page) VALUES (?, ?, ?)");
    $stmt->execute([md5(session_id()), $_SESSION['user']['id'] ?? null, substr($path, 0, 255)]);
}

$router = new Router();

$router->get('/', ['PageController', 'index']);
$router->get('/allproducts', ['PageController', 'allProducts']);
$router->get('/plants', ['PageController', 'plants']);
$router->get('/pots', ['PageController', 'pots']);
$router->get('/sale', ['PageController', 'sale']);

//Admin
$router->get('/admin', ['AdminController','index'], true);
$router->post('/admin/product/add', ['AdminController','addProduct'], true);
$router->post('/admin/product/delete', ['AdminController','deleteProduct'], true);
$router->get('/admin/product/edit', ['AdminController', 'editForm'], true);
$router->post('/admin/product/update', ['AdminController', 'updateProduct'], true);
$router->get('/admin/dashboard', ['AdminController', 'dashboard'], true);


$router->get('/newarivals', ['PageController', 'newArrivals']);

$router->get('/subscriptions', ['PageController', 'subscriptions']);

$router->get('/product', ['PageController', 'product']);

$router->get('/cart', ['CartController', 'index']);
$router->post('/cart/add', ['CartController', 'add']);
$router->post('/cart/remove', ['CartController', 'remove']);
$router->post('/cart/checkout', ['CartController', 'checkout']);
$router->post('/cart/update', ['CartController', 'update']);


$router->get('/login', ['AuthController', 'loginForm']);
$router->post('/login', ['AuthController', 'login']);
$router->get('/register', ['AuthController', 'registerForm']);
$router->post('/register', ['AuthController', 'register']);
$router->post('/logout', ['AuthController', 'logout']);
$router->get('/logout', ['AuthController', 'logout']);


$router->get('/account', ['AuthController', 'index']);

foreach (['about', 'contact', 'faq', 'privacy', 'terms', 'careers', 'press'] as $p) {
    $router->get("/$p", ['PageController', 'info']);
}



$router->run();