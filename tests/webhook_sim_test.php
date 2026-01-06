<?php
// tests/webhook_sim_test.php - simulate a stripe webhook handling (without signature)
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/services/PaymentService.php';

$ps = new PaymentService($pdo, $config);

// Simulate a minimal payment_intent.succeeded payload
$payload = json_encode([
    'type' => 'payment_intent.succeeded',
    'data' => ['object' => (object)['id' => 'pi_test_123', 'metadata' => (object)['order_id' => 1]]]
]);

$res = $ps->handleStripeWebhook($payload, '');
echo "Webhook handler responded: $res\n";
