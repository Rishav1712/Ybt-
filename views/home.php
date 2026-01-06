<?php include __DIR__ . '/partials/header.php'; ?>

<section class="hero">
  <div class="container">
    <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap">
      <div style="flex:1;min-width:220px">
        <h1>Welcome to YBT Digital</h1>
        <p>Beautiful, secure digital products for your customers — templates, eBooks, and more. Showcase your content here.</p>
        <p><a href="/products" class="button">Browse Products</a> <a href="/auth/register" class="button" style="background:#111;color:#fff">Sign up</a></p>
      </div>
      <div style="flex:1;min-width:220px;max-width:480px">
        <img src="/assets/images/hero.svg" alt="hero" style="width:100%;border-radius:8px;box-shadow:0 8px 20px rgba(16,24,40,0.06)">
      </div>
    </div>
  </div>
</section>

<section class="container">
  <h2>Why choose us?</h2>
  <div class="grid">
    <div class="card">
      <h3>Quality content</h3>
      <p class="text-muted small">Curated digital assets from creators with high standards.</p>
    </div>
    <div class="card">
      <h3>Instant delivery</h3>
      <p class="text-muted small">Secure token-based download links after successful payment.</p>
    </div>
    <div class="card">
      <h3>Easy licensing</h3>
      <p class="text-muted small">Clear licensing and product metadata to reduce friction.</p>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
