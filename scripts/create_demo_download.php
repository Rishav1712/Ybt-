<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/services/TokenService.php';

$orderId = $argv[1] ?? 5;
$productId = $argv[2] ?? 3;
// find order to get user
$stmt = $pdo->prepare('SELECT user_id FROM orders WHERE id = :id LIMIT 1');
$stmt->execute(['id'=>$orderId]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) { echo "Order not found\n"; exit(1); }
$userId = $row['user_id'];
$token = TokenService::generateToken(16);
$expires = (new DateTime('+7 days'))->format('Y-m-d H:i:s');
TokenService::createDownload($pdo, $orderId, $productId, $userId, $token, $expires);
$url = rtrim(($config['app']['base_url'] ?? 'http://localhost:8080'), '/') . '/download?token=' . $token;
echo "Created download token: $token\n";
echo "Download URL: $url\n";
