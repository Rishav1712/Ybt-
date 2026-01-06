<?php include __DIR__ . '/../partials/header.php'; ?>

<h1>Request Password Reset</h1>
<form method="post" action="/auth/password-reset" data-validate="true">
  <?= \Csrf::inputField('password_reset_request') ?>
  <div class="field"><label>Email: <input type="email" name="email" data-required="true"></label></div>
  <button type="submit">Send Reset Link</button>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>