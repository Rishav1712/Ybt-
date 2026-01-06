<?php
require_once __DIR__ . '/../app/bootstrap.php';
$stmt = $pdo->query('SELECT d.*, p.title as product_title, u.email as user_email FROM downloads d JOIN products p ON p.id=d.product_id JOIN users u ON u.id=d.user_id ORDER BY d.id DESC');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($rows as $r){
  $url = rtrim(($config['app']['base_url'] ?? 'http://localhost:8080'), '/') . '/download?token=' . $r['token'];
  echo "Download id: {$r['id']} product: {$r['product_title']} user: {$r['user_email']} token: {$r['token']} url: $url expires: {$r['expires_at']}\n";
}
