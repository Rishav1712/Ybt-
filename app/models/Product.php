<?php
// app/models/Product.php
class Product
{
    protected $db;

    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare('INSERT INTO products (title, slug, short_description, description, price_cents, currency, sku, is_active, category_id) VALUES (:title, :slug, :short_description, :description, :price_cents, :currency, :sku, :is_active, :category_id)');
        $stmt->execute([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'short_description' => $data['short_description'] ?? null,
            'description' => $data['description'] ?? null,
            'price_cents' => $data['price_cents'] ?? 0,
            'currency' => $data['currency'] ?? 'INR',
            'sku' => $data['sku'] ?? null,
            'is_active' => $data['is_active'] ?? 1,
            'category_id' => $data['category_id'] ?? null
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, array $data)
    {
        $fields = [];
        $params = ['id' => $id];
        foreach (['title','slug','short_description','description','price_cents','currency','sku','is_active','category_id'] as $f) {
            if (array_key_exists($f, $data)) {
                $fields[] = "`$f` = :$f";
                $params[$f] = $data[$f];
            }
        }
        if (empty($fields)) return false;
        $sql = 'UPDATE products SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getFiles($productId)
    {
        $stmt = $this->db->prepare('SELECT * FROM product_files WHERE product_id = :product_id');
        $stmt->execute(['product_id' => $productId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function all($limit = 50, $offset = 0)
    {
        $stmt = $this->db->prepare('SELECT * FROM products ORDER BY created_at DESC LIMIT :offset, :limit');
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Search products with filters and pagination
     * $filters: ['q' => string, 'category_id' => int, 'min_price' => float, 'max_price' => float]
     */
    public function search(array $filters = [], $limit = 20, $offset = 0)
    {
        $where = ['is_active = 1'];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(title LIKE :q OR short_description LIKE :q OR description LIKE :q)';
            $params['q'] = '%' . $filters['q'] . '%';
        }

        if (!empty($filters['category_id'])) {
            $where[] = 'category_id = :category_id';
            $params['category_id'] = (int)$filters['category_id'];
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $params['min_price_cents'] = (int)round($filters['min_price'] * 100);
            $where[] = 'price_cents >= :min_price_cents';
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $params['max_price_cents'] = (int)round($filters['max_price'] * 100);
            $where[] = 'price_cents <= :max_price_cents';
        }

        $sql = 'SELECT * FROM products WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC LIMIT :offset, :limit';
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countSearch(array $filters = [])
    {
        $where = ['is_active = 1'];
        $params = [];

        if (!empty($filters['q'])) {
            $where[] = '(title LIKE :q OR short_description LIKE :q OR description LIKE :q)';
            $params['q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['category_id'])) {
            $where[] = 'category_id = :category_id';
            $params['category_id'] = (int)$filters['category_id'];
        }
        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $params['min_price_cents'] = (int)round($filters['min_price'] * 100);
            $where[] = 'price_cents >= :min_price_cents';
        }
        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $params['max_price_cents'] = (int)round($filters['max_price'] * 100);
            $where[] = 'price_cents <= :max_price_cents';
        }

        $sql = 'SELECT COUNT(*) as cnt FROM products WHERE ' . implode(' AND ', $where);
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['cnt'] ?? 0);
    }
}
