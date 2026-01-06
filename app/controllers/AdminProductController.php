<?php
// app/controllers/AdminProductController.php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../services/Validator.php';

class AdminProductController
{
    protected $pdo;
    protected $productModel;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->productModel = new Product($pdo);
    }

    protected function requireAdmin()
    {
        session_start();
        if (empty($_SESSION['user_id'])) {
            header('Location: /auth/login'); exit;
        }
        $userModel = new User($this->pdo);
        $user = $userModel->findById($_SESSION['user_id']);
        if (!$user || $user['role'] !== 'admin') {
            http_response_code(403); echo 'Forbidden'; exit;
        }
    }

    public function index()
    {
        $this->requireAdmin();
        $products = $this->productModel->all(100, 0);
        include __DIR__ . '/../../views/admin/product_list.php';
    }

    public function createForm()
    {
        $this->requireAdmin();
        include __DIR__ . '/../../views/admin/product_form.php';
    }

    public function store(array $post, array $files)
    {
        $this->requireAdmin();

        // CSRF
        if (empty($post['csrf_token']) || !\Csrf::validate($post['csrf_token'], 'admin_product_store')) {
            $error = 'Invalid CSRF token.';
            include __DIR__ . '/../../views/admin/product_form.php';
            return;
        }

        $title = Validator::sanitizeString($post['title'] ?? '', 255);
        $slugRaw = $post['slug'] ?? '';
        $slug = $slugRaw ? Validator::sanitizeSlug($slugRaw) : Validator::sanitizeSlug($title);
        $priceFloat = Validator::validatePrice($post['price'] ?? null);
        if ($priceFloat === null) { $error = 'Invalid price format'; include __DIR__ . '/../../views/admin/product_form.php'; return; }
        $price = (int)round($priceFloat * 100);

        if (!$title) { $error = 'Title required'; include __DIR__ . '/../../views/admin/product_form.php'; return; }

        $productId = $this->productModel->create([
            'title' => $title,
            'slug' => $slug,
            'short_description' => Validator::sanitizeString($post['short_description'] ?? '', 500),
            'description' => Validator::sanitizeHtmlLimited($post['description'] ?? ''),
            'price_cents' => $price,
            'currency' => $post['currency'] ?? 'INR',
            'sku' => $post['sku'] ?? null,
            'is_active' => isset($post['is_active']) ? 1 : 0,
            'category_id' => $post['category_id'] ?? null
        ]);

        // handle uploads
        $this->handleUploads($productId, $files);

        header('Location: /admin/products'); exit;
    }

    protected function handleUploads($productId, $files)
    {
        if (empty($files['files'])) return;
        $uploadDir = __DIR__ . '/../../storage/products';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        foreach ($files['files']['error'] as $idx => $err) {
            if ($err !== UPLOAD_ERR_OK) continue;
            $tmp = $files['files']['tmp_name'][$idx];
            $name = basename($files['files']['name'][$idx]);
            $size = filesize($tmp);
            $mime = mime_content_type($tmp) ?: 'application/octet-stream';

            // Basic validation: allow common types and limit size (e.g., 50MB)
            if ($size > 50 * 1024 * 1024) continue;

            $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
            $dest = $uploadDir . '/' . $safeName;
            if (move_uploaded_file($tmp, $dest)) {
                $stmt = $this->pdo->prepare('INSERT INTO product_files (product_id, path, filename, filesize, mime_type, is_primary) VALUES (:product_id, :path, :filename, :filesize, :mime_type, :is_primary)');
                $stmt->execute([
                    'product_id' => $productId,
                    'path' => $dest,
                    'filename' => $name,
                    'filesize' => $size,
                    'mime_type' => $mime,
                    'is_primary' => 0
                ]);
            }
        }
    }
}
