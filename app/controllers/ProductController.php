<?php
// app/controllers/ProductController.php
require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    protected $pdo;
    protected $productModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->productModel = new Product($pdo);
    }

    public function index()
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 12;
        $offset = ($page - 1) * $perPage;

        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'category_id' => $_GET['category_id'] ?? '',
            'min_price' => isset($_GET['min_price']) ? $_GET['min_price'] : '',
            'max_price' => isset($_GET['max_price']) ? $_GET['max_price'] : ''
        ];

        $products = $this->productModel->search($filters, $perPage, $offset);
        $total = $this->productModel->countSearch($filters);
        $totalPages = (int)ceil($total / $perPage);

        // categories for filter dropdown
        require_once __DIR__ . '/../models/Category.php';
        $catModel = new Category($this->pdo);
        $categories = $catModel->all();

        include __DIR__ . '/../../views/products/list.php';
    }

    public function showBySlug($slug)
    {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$product) {
            http_response_code(404); echo 'Product not found'; return;
        }
        $files = $this->productModel->getFiles($product['id']);
        include __DIR__ . '/../../views/products/detail.php';
    }
}
