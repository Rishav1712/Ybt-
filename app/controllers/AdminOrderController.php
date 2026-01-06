<?php
// app/controllers/AdminOrderController.php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../services/PaymentService.php';

class AdminOrderController
{
    protected $pdo;
    protected $paymentSvc;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->paymentSvc = new PaymentService($pdo, $GLOBALS['config']);
    }

    protected function requireAdmin()
    {
        session_start();
        if (empty($_SESSION['user_id'])) { header('Location: /auth/login'); exit; }
        $userModel = new User($this->pdo);
        $user = $userModel->findById($_SESSION['user_id']);
        if (!$user || $user['role'] !== 'admin') { http_response_code(403); echo 'Forbidden'; exit; }
    }

    public function index()
    {
        $this->requireAdmin();
        $stmt = $this->pdo->prepare('SELECT o.*, u.email FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.created_at DESC');
        $stmt->execute();
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        include __DIR__ . '/../../views/admin/order_list.php';
    }

    public function view($id)
    {
        $this->requireAdmin();
        $stmt = $this->pdo->prepare('SELECT o.*, u.email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = :id');
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$order) { http_response_code(404); echo 'Order not found'; return; }

        $stmt = $this->pdo->prepare('SELECT oi.*, p.title FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = :id');
        $stmt->execute(['id' => $id]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->pdo->prepare('SELECT * FROM payments WHERE order_id = :id');
        $stmt->execute(['id' => $id]);
        $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->pdo->prepare('SELECT * FROM downloads WHERE order_id = :id');
        $stmt->execute(['id' => $id]);
        $downloads = $stmt->fetchAll(PDO::FETCH_ASSOC);

        include __DIR__ . '/../../views/admin/order_view.php';
    }

    public function refund(array $post)
    {
        $this->requireAdmin();
        if (empty($post['csrf_token']) || !\Csrf::validate($post['csrf_token'], 'admin_refund')) {
            http_response_code(400); echo 'Invalid CSRF token'; return;
        }
        $orderId = (int)($post['order_id'] ?? 0);
        if (!$orderId) { http_response_code(400); echo 'Invalid order'; return; }

        $stmt = $this->pdo->prepare('SELECT * FROM payments WHERE order_id = :id LIMIT 1');
        $stmt->execute(['id' => $orderId]);
        $p = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$p) { http_response_code(400); echo 'No payment for order'; return; }

        $res = $this->paymentSvc->refundPayment($p['gateway_payment_id']);
        if ($res) {
            // log admin action
            $stmt = $this->pdo->prepare('INSERT INTO admin_logs (admin_user_id, action_type, details) VALUES (:admin, :act, :det)');
            $stmt->execute(['admin' => $_SESSION['user_id'], 'act' => 'refund', 'det' => json_encode(['order_id' => $orderId, 'payment' => $p['id']])]);
            header('Location: /admin/order/view?id=' . $orderId);
            exit;
        }

        echo 'Refund failed';
    }
}
