<?php
// app/controllers/DownloadController.php
require_once __DIR__ . '/../services/TokenService.php';
require_once __DIR__ . '/../models/Product.php';

class DownloadController
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function download($token)
    {
        $row = TokenService::findDownloadByToken($this->pdo, $token);
        if (!$row) { http_response_code(404); echo 'Invalid token'; return; }

        if (new DateTime($row['expires_at']) < new DateTime()) { http_response_code(410); echo 'Link expired'; return; }

        // get product file (first file)
        $productModel = new Product($this->pdo);
        $files = $productModel->getFiles($row['product_id']);
        if (empty($files)) { http_response_code(404); echo 'File not found'; return; }
        $file = $files[0];

        // increment counter
        TokenService::incrementDownloadCount($this->pdo, $row['id']);

        // Serve file securely
        $path = $file['path'];
        if (!is_file($path)) { http_response_code(404); echo 'File missing'; return; }

        header('Content-Description: File Transfer');
        header('Content-Type: ' . ($file['mime_type'] ?? 'application/octet-stream'));
        header('Content-Disposition: attachment; filename="' . basename($file['filename']) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }
}
