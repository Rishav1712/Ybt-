<?php
// app/models/Order.php
class Order
{
    protected $db;

    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }

    public function createOrder($userId, $totalCents, $currency = 'INR')
    {
        $stmt = $this->db->prepare('INSERT INTO orders (user_id, total_cents, currency, payment_status) VALUES (:user_id, :total_cents, :currency, :payment_status)');
        $stmt->execute(['user_id' => $userId, 'total_cents' => $totalCents, 'currency' => $currency, 'payment_status' => 'pending']);
        return $this->db->lastInsertId();
    }

    public function addItem($orderId, $productId, $priceCents, $qty = 1)
    {
        $stmt = $this->db->prepare('INSERT INTO order_items (order_id, product_id, price_cents, qty) VALUES (:order_id, :product_id, :price_cents, :qty)');
        return $stmt->execute(['order_id' => $orderId, 'product_id' => $productId, 'price_cents' => $priceCents, 'qty' => $qty]);
    }
}
