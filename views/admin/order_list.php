<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="admin">
  <h1>Orders</h1>
  <div class="container">
  <table style="width:100%;border-collapse:collapse">
  <tr><th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Created</th><th>Actions</th></tr>
  <?php foreach ($orders as $o): ?>
  <tr>
    <td><?= htmlspecialchars($o['id']) ?></td>
    <td><?= htmlspecialchars($o['email']) ?></td>
    <td><?= number_format($o['total_cents'] / 100, 2) ?> <?= htmlspecialchars($o['currency']) ?></td>
    <td><?= htmlspecialchars($o['payment_status']) ?></td>
    <td><?= htmlspecialchars($o['created_at']) ?></td>
    <td><a href="/admin/order/view?id=<?= $o['id'] ?>">View</a></td>
  </tr>
  <?php endforeach; ?>
  </table>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>