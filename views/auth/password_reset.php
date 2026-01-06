<?php include __DIR__ . '/../partials/header.php'; ?>

<h1>Reset Password</h1>
<form method="post" action="/auth/password-reset/confirm" data-validate="true">
  <input type="hidden" name="token" value="<?= htmlspecialchars($_GET['token'] ?? '') ?>">
  <?= \Csrf::inputField('password_reset_confirm') ?>
  <div class="field"><label>New Password: <input type="password" name="password" data-required="true"></label></div>
  <button type="submit">Reset</button>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>