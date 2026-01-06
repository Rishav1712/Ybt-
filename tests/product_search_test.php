<?php
// tests/product_search_test.php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/models/Product.php';

$p = new Product($pdo);

// Basic smoke tests
$filters = ['q' => '', 'min_price' => '', 'max_price' => ''];
$total = $p->countSearch($filters);
echo "Total active products: $total\n";
$perPage = 5;
$results = $p->search($filters, $perPage, 0);
echo "Fetched " . count($results) . " products (perPage=$perPage)\n";

// Search by keyword
$filters = ['q' => 'course'];
echo "Products matching 'course': " . $p->countSearch($filters) . "\n";

// Price range
$filters = ['min_price' => 10, 'max_price' => 100];
echo "Products between 10 and 100: " . $p->countSearch($filters) . "\n";
