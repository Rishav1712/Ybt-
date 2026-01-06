<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="card product-hero">
  <div class="gallery">
    <img src="/assets/images/product-placeholder.svg" alt="product" style="width:100%;border-radius:8px">
  </div>
  <div class="details">
    <h1><?= htmlspecialchars($product['title']) ?></h1>
    <p class="text-muted small"><?= nl2br(htmlspecialchars($product['short_description'] ?? '')) ?></p>
    <p class="price"><?= number_format($product['price_cents'] / 100, 2) ?> <?= htmlspecialchars($product['currency']) ?></p>

    <?php if (!empty($files)): ?>
      <h4>Included files</h4>
      <ul>
      <?php foreach ($files as $f): ?>
        <li><?= htmlspecialchars($f['filename']) ?> (<?= round($f['filesize'] / 1024) ?> KB)</li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" action="/checkout/buy" data-validate="true">
      <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
      <?= \Csrf::inputField('buy') ?>
      <button type="submit">Buy Now</button>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>