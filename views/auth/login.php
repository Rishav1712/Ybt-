<?php include __DIR__ . '/../partials/header.php'; ?>

<h1>Login</h1>
<form method="post" action="/auth/login" data-validate="true">
  <?= \Csrf::inputField('login') ?>
  <div class="field"><label>Email: <input type="email" name="email" data-required="true"></label></div>
  <div class="field"><label>Password: <input type="password" name="password" data-required="true"></label></div>
  <button type="submit">Login</button>
</form>
<p><a href="/auth/password-reset">Forgot password?</a></p>

<?php include __DIR__ . '/../partials/footer.php'; ?>