<?php
// tests/product_flow_test.php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/models/Product.php';

$p = new Product($pdo);
$prod = $p->findById(1);
if ($prod) {
    echo "Sample product found: {$prod['title']}\n";
} else {
    echo "No sample product with id=1. Create via admin or DB.\n";
}
