<?php
// public/index.php - minimal router for auth flows
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/ProductController.php';
require_once __DIR__ . '/../app/controllers/AdminProductController.php';
require_once __DIR__ . '/../app/controllers/AdminOrderController.php';
require_once __DIR__ . '/../app/controllers/CheckoutController.php';
require_once __DIR__ . '/../app/controllers/DownloadController.php';
require_once __DIR__ . '/../app/services/PaymentService.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
$auth = new AuthController($pdo, $config);

// Home
if ($uri === '/' && $method === 'GET') {
    include __DIR__ . '/../views/home.php';
    exit;
}

if ($uri === '/auth/register' && $method === 'GET') {
    $auth->showRegister();
    exit;
}

if ($uri === '/auth/register' && $method === 'POST') {
    $auth->register($_POST);
    exit;
}

if ($uri === '/auth/login' && $method === 'GET') {
    $auth->showLogin();
    exit;
}

if ($uri === '/auth/login' && $method === 'POST') {
    $auth->login($_POST);
    exit;
}

if ($uri === '/auth/logout') {
    $auth->logout();
    exit;
}

// Admin product routes
if ($uri === '/admin/products' && $method === 'GET') {
    $ctrl = new AdminProductController($pdo);
    $ctrl->index();
    exit;
}

if ($uri === '/admin/product/create' && $method === 'GET') {
    $ctrl = new AdminProductController($pdo);
    $ctrl->createForm();
    exit;
}

if ($uri === '/admin/product/store' && $method === 'POST') {
    $ctrl = new AdminProductController($pdo);
    $ctrl->store($_POST, $_FILES);
    exit;
}

// Admin orders
if ($uri === '/admin/orders' && $method === 'GET') {
    $c = new AdminOrderController($pdo);
    $c->index();
    exit;
}

if ($uri === '/admin/order/view' && $method === 'GET') {
    $id = $_GET['id'] ?? 0;
    $c = new AdminOrderController($pdo);
    $c->view($id);
    exit;
}

if ($uri === '/admin/order/refund' && $method === 'POST') {
    $c = new AdminOrderController($pdo);
    $c->refund($_POST);
    exit;
}

// Public product routes
if ($uri === '/products' && $method === 'GET') {
    $pc = new ProductController($pdo);
    $pc->index();
    exit;
}

if (preg_match('#^/product/([^/]+)$#', $uri, $m) && $method === 'GET') {
    $pc = new ProductController($pdo);
    $pc->showBySlug(urldecode($m[1]));
    exit;
}

// Checkout
if ($uri === '/checkout/buy' && $method === 'POST') {
    $cc = new CheckoutController($pdo);
    $cc->buy($_POST);
    exit;
}

// Stripe webhook
if ($uri === '/webhook/stripe' && $method === 'POST') {
    $payload = @file_get_contents('php://input');
    $sig = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
    $svc = new PaymentService($pdo, $config['stripe'] ? array_merge($config, ['stripe' => $config['stripe']]) : $config);
    $res = $svc->handleStripeWebhook($payload, $sig);
    echo $res;
    exit;
}

// Download route
if ($uri === '/download' && $method === 'GET') {
    $token = $_GET['token'] ?? '';
    $d = new DownloadController($pdo);
    $d->download($token);
    exit;
}

// Dev helper: generate CSRF token for a form (for testing only)
if ($uri === '/_tools/get_csrf' && $method === 'GET') {
    require_once __DIR__ . '/../scripts/get_csrf.php';
    exit;
}

if ($uri === '/auth/verify' && $method === 'GET') {
    $token = $_GET['token'] ?? '';
    $auth->verifyEmail($token);
    exit;
}

if ($uri === '/auth/password-reset' && $method === 'GET') {
    include __DIR__ . '/../views/auth/password_reset_request.php';
    exit;
}

if ($uri === '/auth/password-reset' && $method === 'POST') {
    $auth->requestPasswordReset($_POST);
    exit;
}

if ($uri === '/auth/password-reset/confirm' && $method === 'POST') {
    $token = $_POST['token'] ?? '';
    $auth->resetPassword($token, $_POST);
    exit;
}

// fallback
http_response_code(404);
echo "Not Found";
