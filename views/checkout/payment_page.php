<?php include __DIR__ . '/../partials/header.php'; ?>

<h1>Complete Payment</h1>
<p>Amount: <?= number_format($amount_cents / 100, 2) ?> <?= htmlspecialchars($currency) ?></p>
<?php if (!empty($stripe_publishable)): ?>
  <!-- Minimal Stripe.js integration placeholder -->
  <script src="https://js.stripe.com/v3/"></script>
  <button id="pay">Pay with Stripe</button>
  <script>
    const clientSecret = "<?= htmlspecialchars($client_secret) ?>";
    const stripe = Stripe("<?= htmlspecialchars($stripe_publishable) ?>");
    document.getElementById('pay').addEventListener('click', function(){
      alert('This scaffold expects Stripe Elements; integrate a card UI for production.');
    });
  </script>
<?php else: ?>
  <p>Payment gateway not configured. This is a placeholder.</p>
<?php endif; ?>

<?php include __DIR__ . '/../partials/footer.php'; ?>