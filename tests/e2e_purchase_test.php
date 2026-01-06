<?php
// tests/e2e_purchase_test.php
// End-to-end simulation: create user, product, upload dummy file, perform checkout, simulate payment webhook, verify download & file delivery

require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/services/PaymentService.php';
require_once __DIR__ . '/../app/controllers/CheckoutController.php';
require_once __DIR__ . '/../app/controllers/DownloadController.php';
require_once __DIR__ . '/../app/services/Csrf.php';
require_once __DIR__ . '/../app/services/Mailer.php';

echo "Starting E2E purchase test...\n";

// 1) Create a test user
$email = 'e2e+' . time() . '@example.com';
$pass = password_hash('password123', PASSWORD_DEFAULT);
$pdo->prepare('INSERT INTO users (email, password_hash, name, is_verified) VALUES (?, ?, ?, 1)')->execute([$email, $pass, 'E2E User']);
$userId = $pdo->lastInsertId();
echo "Created user id=$userId ($email)\n";

// 2) Create a product
$title = 'E2E Sample Product ' . time();
$slug = 'e2e-sample-' . time();
$pdo->prepare('INSERT INTO products (title, slug, short_description, description, price_cents, currency, is_active) VALUES (?, ?, ?, ?, ?, ?, 1)')
    ->execute([$title, $slug, 'Short desc', 'Long desc', 5000, 'INR']);
$productId = $pdo->lastInsertId();
echo "Created product id=$productId\n";

// 3) Create dummy product file
$uploadDir = __DIR__ . '/../storage/products';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
$testFilename = 'e2e_file_' . time() . '.txt';
$path = $uploadDir . '/' . $testFilename;
file_put_contents($path, "This is a test file generated at " . date('c'));
$filesize = filesize($path);
$mime = mime_content_type($path) ?: 'text/plain';
$pdo->prepare('INSERT INTO product_files (product_id, path, filename, filesize, mime_type, is_primary) VALUES (?, ?, ?, ?, ?, 1)')
    ->execute([$productId, $path, $testFilename, $filesize, $mime]);
echo "Uploaded dummy file at $path\n";

// 4) Simulate login
if (session_status() === PHP_SESSION_NONE) session_start();
$_SESSION['user_id'] = $userId;

// 5) Checkout
$checkout = new CheckoutController($pdo);
// Perform two checkouts: one with quantity 5 and one with invalid quantity 0 (should normalize to 1)
$checkout->buy(['product_id' => $productId, 'quantity' => 5, 'csrf_token' => \Csrf::generateToken('buy')]);
$checkout->buy(['product_id' => $productId, 'quantity' => 0, 'csrf_token' => \Csrf::generateToken('buy')]);

// 6) Get latest order for user
// fetch the two most recent orders
$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = :uid ORDER BY id DESC LIMIT 2');
$stmt->execute(['uid' => $userId]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (count($orders) < 2) { echo "[FAIL] Orders not created as expected\n"; exit(1); }

// newest is the second checkout (invalid quantity normalized to 1 -> 5000 cents)
$latest = $orders[0];
$prev = $orders[1];
if ($latest['total_cents'] != 5000) { echo "[FAIL] Expected latest order total 5000, got {$latest['total_cents']}\n"; exit(1); }
if ($prev['total_cents'] != 25000) { echo "[FAIL] Expected previous order total 25000 (5 * 5000), got {$prev['total_cents']}\n"; exit(1); }
echo "Orders created: newest id={$latest['id']} total={$latest['total_cents']}, prev id={$prev['id']} total={$prev['total_cents']}\n";

// 7) Simulate Stripe webhook event for payment_intent.succeeded with metadata.order_id
$ps = new PaymentService($pdo, $config);
$payload = json_encode([
    'type' => 'payment_intent.succeeded',
    'data' => ['object' => (object)['id' => 'pi_e2e_' . uniqid(), 'metadata' => (object)['order_id' => $latest['id']]]]
]);
$res = $ps->handleStripeWebhook($payload, '');
echo "Webhook handler responded: $res\n";

// 8) Check downloads
$stmt = $pdo->prepare('SELECT * FROM downloads WHERE order_id = :oid');
$stmt->execute(['oid' => $latest['id']]);
$downloads = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (empty($downloads)) { echo "[FAIL] No downloads created for order\n"; exit(1); }

echo "Downloads created: " . count($downloads) . "\n";

// 9) Try to download the first token
$token = $downloads[0]['token'];
$dl = new DownloadController($pdo);
ob_start();
$dl->download($token);
$output = ob_get_clean();
if (strpos($output, 'This is a test file') !== false) {
    echo "[OK] File content delivered successfully\n";
} else {
    echo "[FAIL] File content not delivered or mismatch. Output length: " . strlen($output) . "\n";
    exit(1);
}

echo "E2E purchase test completed successfully.\n";
