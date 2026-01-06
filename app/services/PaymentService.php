<?php
// app/services/PaymentService.php
class PaymentService
{
    protected $pdo;
    protected $config;

    public function __construct(PDO $pdo, array $config)
    {
        $this->pdo = $pdo;
        $this->config = $config;
    }

    public function createStripePaymentIntent($orderId, $amountCents, $currency = 'INR')
    {
        // Use stripe-php if available
        if (class_exists('\Stripe\Stripe')) {
            \Stripe\Stripe::setApiKey($this->config['stripe']['secret_key']);
            $intent = \Stripe\PaymentIntent::create([
                'amount' => (int)$amountCents,
                'currency' => strtolower($currency),
                'metadata' => ['order_id' => $orderId]
            ]);
            // Save gateway reference
            $stmt = $this->pdo->prepare('UPDATE payments SET gateway = :gateway, gateway_payment_id = :gp WHERE order_id = :order_id');
            $stmt->execute(['gateway' => 'stripe', 'gp' => $intent->id, 'order_id' => $orderId]);
            return $intent;
        }

        // Fallback: store placeholder and return minimal object
        $stmt = $this->pdo->prepare('UPDATE payments SET gateway = :gateway WHERE order_id = :order_id');
        $stmt->execute(['gateway' => 'stripe_placeholder', 'order_id' => $orderId]);
        return (object)['id' => 'pi_placeholder_' . uniqid(), 'client_secret' => 'cs_placeholder_' . uniqid()];
    }

    public function handleStripeWebhook($payload, $sigHeader)
    {
        // Validate signature if available
        $secret = $this->config['stripe']['webhook_secret'] ?? null;
        if (class_exists('\Stripe\Webhook') && $secret) {
            try {
                $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $secret);
            } catch (\UnexpectedValueException $e) {
                http_response_code(400); return 'Invalid payload';
            } catch (\Stripe\Exception\SignatureVerificationException $e) {
                http_response_code(400); return 'Invalid signature';
            }
        } else {
            $event = json_decode($payload);
        }

        // Handle payment_intent.succeeded
        if (($event->type ?? ($event->object->type ?? null)) === 'payment_intent.succeeded' || ($event->type ?? null) === 'payment_intent.succeeded') {
            $pi = $event->data->object ?? $event->object;
            $this->markPaymentSuccessFromStripeIntent($pi);
        }

        return 'ok';
    }

    protected function markPaymentSuccessFromStripeIntent($pi)
    {
        $gpId = $pi->id ?? ($pi->payment_intent ?? null);
        if (!$gpId) return;

        // find payments row
        $stmt = $this->pdo->prepare('SELECT * FROM payments WHERE gateway_payment_id = :gp LIMIT 1');
        $stmt->execute(['gp' => $gpId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            // try search by order metadata
            $orderId = $pi->metadata->order_id ?? null;
            if ($orderId) {
                $stmt = $this->pdo->prepare('SELECT * FROM payments WHERE order_id = :order_id LIMIT 1');
                $stmt->execute(['order_id' => $orderId]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
            }
        }

        if (!$row) return;

        // mark payment success
        $this->pdo->prepare('UPDATE payments SET status = :s, gateway_payment_id = :gp WHERE id = :id')->execute(['s' => 'success', 'gp' => $gpId, 'id' => $row['id']]);
        // update order
        $this->pdo->prepare('UPDATE orders SET payment_status = :s WHERE id = :id')->execute(['s' => 'success', 'id' => $row['order_id']]);

        // find order and user
        $stmtOrder = $this->pdo->prepare('SELECT user_id FROM orders WHERE id = :id');
        $stmtOrder->execute(['id' => $row['order_id']]);
        $orderInfo = $stmtOrder->fetch(PDO::FETCH_ASSOC);
        $userId = $orderInfo['user_id'] ?? null;

        // generate downloads for each order_item
        $stmt = $this->pdo->prepare('SELECT * FROM order_items WHERE order_id = :order_id');
        $stmt->execute(['order_id' => $row['order_id']]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as $it) {
            $token = TokenService::generateToken(18);
            $expires = (new DateTime('+7 days'))->format('Y-m-d H:i:s');
            TokenService::createDownload($this->pdo, $row['order_id'], $it['product_id'], $userId, $token, $expires);

            // send email to user with download link
            $stmt2 = $this->pdo->prepare('SELECT email FROM users WHERE id = :id');
            $stmt2->execute(['id' => $userId]);
            $u = $stmt2->fetch(PDO::FETCH_ASSOC);
            if ($u) {
                $link = rtrim($this->config['app']['base_url'], '/') . '/download?token=' . urlencode($token);
                $body = "Your purchase is ready. Download here: $link\n\nThis link expires on $expires";
                $mailer = new Mailer($this->config['mail']);
                $mailer->send($u['email'], 'Your download is ready', $body, false);
            }
        }
    }

    public function refundPayment($gatewayPaymentId)
    {
        if (!$gatewayPaymentId) return false;

        // If Stripe available, attempt refund
        if (class_exists('\Stripe\Refund')) {
            try {
                $refund = \Stripe\Refund::create(['payment_intent' => $gatewayPaymentId]);
            } catch (\Exception $e) {
                error_log('Refund error: ' . $e->getMessage());
                return false;
            }
        } else {
            $refund = (object)['id' => 'refund_placeholder_' . uniqid()];
        }

        // mark payment & order refunded in DB
        $stmt = $this->pdo->prepare('SELECT * FROM payments WHERE gateway_payment_id = :gp LIMIT 1');
        $stmt->execute(['gp' => $gatewayPaymentId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return false;

        $this->pdo->prepare('UPDATE payments SET status = :s WHERE id = :id')->execute(['s' => 'refunded', 'id' => $row['id']]);
        $this->pdo->prepare('UPDATE orders SET payment_status = :s WHERE id = :id')->execute(['s' => 'refunded', 'id' => $row['order_id']]);

        return $refund;
    }
}
