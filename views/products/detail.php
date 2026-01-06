<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="card">
  <h1><?= htmlspecialchars($product['title']) ?></h1>
  <p><?= nl2br(htmlspecialchars($product['short_description'] ?? '')) ?></p>
  <p><strong>Price:</strong> <?= number_format($product['price_cents'] / 100, 2) ?> <?= htmlspecialchars($product['currency']) ?></p>

  <?php if (!empty($files)): ?>
    <h3>Files</h3>
    <ul>
    <?php foreach ($files as $f): ?>
      <li><?= htmlspecialchars($f['filename']) ?> (<?= round($f['filesize'] / 1024) ?> KB)</li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form method="post" action="/checkout/buy" data-validate="true">
    <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
    <button type="submit">Buy Now</button>
  </form>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>