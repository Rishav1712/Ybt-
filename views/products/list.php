<!doctype html>
<html>
<head><meta charset="utf-8"><title>Products</title></head>
<body>
<h1>Products</h1>
<?php include __DIR__ . '/../partials/header.php'; ?>

<section class="hero">
  <div class="container"><h1>Explore digital products</h1><p>Find courses, templates, and eBooks.</p></div>
</section>

<form method="get" action="/products">
  <input type="text" name="q" placeholder="Search" value="<?= htmlspecialchars($filters['q'] ?? '') ?>">
  <input type="number" step="0.01" name="min_price" placeholder="Min" value="<?= htmlspecialchars($filters['min_price'] ?? '') ?>">
  <input type="number" step="0.01" name="max_price" placeholder="Max" value="<?= htmlspecialchars($filters['max_price'] ?? '') ?>">
  <select name="category_id">
    <option value="">All categories</option>
    <?php foreach ($categories as $c): ?>
      <option value="<?= $c['id'] ?>" <?= (isset($filters['category_id']) && $filters['category_id'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <button type="submit">Search</button>
</form>

<div class="grid">
<?php foreach ($products as $p): ?>
  <div class="card">
    <h3><a href="/product/<?= urlencode($p['slug']) ?>"><?= htmlspecialchars($p['title']) ?></a></h3>
    <div class="meta">Price: <?= number_format($p['price_cents'] / 100, 2) ?> <?= htmlspecialchars($p['currency']) ?></div>
    <p><?= nl2br(htmlspecialchars($p['short_description'] ?? '')) ?></p>
  </div>
<?php endforeach; ?>
</div>

<?php if (!isset($page)) $page = 1; if (!isset($totalPages)) $totalPages = 1; ?>
<div>
  <?php if ($page > 1): ?>
    <a href="<?= build_query_uri('/products', array_merge($_GET, ['page' => $page - 1])) ?>">&laquo; Prev</a>
  <?php endif; ?>
  Page <?= $page ?> of <?= $totalPages ?>
  <?php if ($page < $totalPages): ?>
    <a href="<?= build_query_uri('/products', array_merge($_GET, ['page' => $page + 1])) ?>">Next &raquo;</a>
  <?php endif; ?>
</div>

<?php
// helper: build uri with query
function build_query_uri($path, $params = []) {
    $q = http_build_query(array_filter($params, function($v){ return $v !== null && $v !== ''; }));
    return $path . ($q ? ('?' . $q) : '');
}
?>

<?php include __DIR__ . '/../partials/footer.php'; ?>
</body>
</html>