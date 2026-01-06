<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="admin">
  <h1>Products</h1>
  <p><a href="/admin/product/create">Create new product</a></p>
  <div class="container">
  <table style="width:100%;border-collapse:collapse">
  <tr><th>ID</th><th>Title</th><th>Price</th><th>Active</th><th>Actions</th></tr>
  <?php foreach ($products as $p): ?>
  <tr>
    <td><?= htmlspecialchars($p['id']) ?></td>
    <td><?= htmlspecialchars($p['title']) ?></td>
    <td><?= number_format($p['price_cents'] / 100, 2) ?> <?= htmlspecialchars($p['currency']) ?></td>
    <td><?= $p['is_active'] ? 'Yes' : 'No' ?></td>
    <td><a href="/admin/product/edit?id=<?= $p['id'] ?>">Edit</a></td>
  </tr>
  <?php endforeach; ?>
  </table>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>