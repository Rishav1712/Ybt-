<?php
// app/controllers/CheckoutController.php
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../services/Validator.php';

class CheckoutController
{
    protected $pdo;
    protected $orderModel;
    protected $productModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->orderModel = new Order($pdo);
        $this->productModel = new Product($pdo);
    }

    protected function requireLogin()
    {
        session_start();
        if (empty($_SESSION['user_id'])) { header('Location: /auth/login'); exit; }
        return $_SESSION['user_id'];
    }

    public function buy(array $post)
    {
        $userId = $this->requireLogin();

        // CSRF
        if (empty($post['csrf_token']) || !\Csrf::validate($post['csrf_token'], 'buy')) {
            http_response_code(400); echo 'Invalid CSRF token'; return;
        }
        $productId = (int)($post['product_id'] ?? 0);
        $product = $this->productModel->findById($productId);
        if (!$product) { http_response_code(400); echo 'Invalid product'; return; }
        $quantity = isset($post['quantity']) ? max(1, min(100, (int)$post['quantity'])) : 1;

        // Price should always be taken from server-side product record
        $unitPrice = (int)$product['price_cents'];
        $total = $unitPrice * $quantity;

        $orderId = $this->orderModel->createOrder($userId, $total, $product['currency']);
        $this->orderModel->addItem($orderId, $productId, $unitPrice, $quantity);

        // Create a payments row as placeholder
        $stmt = $this->pdo->prepare('INSERT INTO payments (order_id, gateway, amount_cents, status) VALUES (:order_id, :gateway, :amount_cents, :status)');
        $stmt->execute(['order_id' => $orderId, 'gateway' => 'stripe', 'amount_cents' => $product['price_cents'], 'status' => 'initiated']);

        // Create Stripe PaymentIntent if configured
        $paymentSvc = new PaymentService($this->pdo, $this->pdo ? ($GLOBALS['config']['stripe'] ?? $GLOBALS['config']) : []);
        $intent = $paymentSvc->createStripePaymentIntent($orderId, $product['price_cents'], $product['currency']);

        // Show payment page
        $amount_cents = $product['price_cents'];
        $currency = $product['currency'];
        $client_secret = $intent->client_secret ?? ($intent->id ?? '');
        $stripe_publishable = $GLOBALS['config']['stripe']['publishable_key'] ?? '';
        include __DIR__ . '/../../views/checkout/payment_page.php';
    }
}
