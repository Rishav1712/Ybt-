<?php
// tests/admin_product_test.php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/controllers/AdminProductController.php';

$ctrl = new AdminProductController($pdo);

// Note: This is a simple test script; to fully test admin flows, run via browser with admin session.
echo "Admin product scaffold created. To test, log in as admin and go to /admin/products\n";
