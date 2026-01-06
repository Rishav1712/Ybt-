<!doctype html>
<html>
<head><meta charset="utf-8"><title>Order #<?= htmlspecialchars($order['id']) ?></title></head>
<body>
<h1>Order #<?= htmlspecialchars($order['id']) ?></h1>
<p>User: <?= htmlspecialchars($order['email']) ?></p>
<p>Total: <?= number_format($order['total_cents'] / 100, 2) ?> <?= htmlspecialchars($order['currency']) ?></p>
<p>Status: <?= htmlspecialchars($order['payment_status']) ?></p>
<h2>Items</h2>
<ul>
<?php foreach ($items as $it): ?>
  <li><?= htmlspecialchars($it['title']) ?> — <?= number_format($it['price_cents']/100,2) ?> x <?= $it['qty'] ?></li>
<?php endforeach; ?>
</ul>
<h2>Payments</h2>
<ul>
<?php foreach ($payments as $pay): ?>
  <li>Gateway: <?= htmlspecialchars($pay['gateway']) ?> — Status: <?= htmlspecialchars($pay['status']) ?> — GP ID: <?= htmlspecialchars($pay['gateway_payment_id']) ?></li>
<?php endforeach; ?>
</ul>
<h2>Downloads</h2>
<ul>
<?php foreach ($downloads as $d): ?>
  <li>Token: <?= htmlspecialchars($d['token']) ?> — Expires: <?= htmlspecialchars($d['expires_at']) ?> — Downloads: <?= $d['download_count'] ?></li>
<?php endforeach; ?>

<?php if ($order['payment_status'] === 'success'): ?>
  <form method="post" action="/admin/order/refund">
    <?= \Csrf::inputField('admin_refund') ?>
    <input type="hidden" name="order_id" value="<?= htmlspecialchars($order['id']) ?>">
    <button type="submit" onclick="return confirm('Confirm refund?')">Refund</button>
  </form>
<?php endif; ?>

<p><a href="/admin/orders">Back to orders</a></p>
</body>
</html>