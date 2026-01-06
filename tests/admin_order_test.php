<?php
// tests/admin_order_test.php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/services/PaymentService.php';

$ps = new PaymentService($pdo, $config);

// Simulate refund for a known payment (make sure a payment exists)
$paymentId = 'pi_test_123';
$res = $ps->refundPayment($paymentId);
if ($res) echo "Refund simulated: " . (is_object($res) ? ($res->id ?? 'ok') : 'ok') . "\n";
else echo "Refund failed or payment not found\n";
