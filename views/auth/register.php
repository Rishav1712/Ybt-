<?php include __DIR__ . '/../partials/header.php'; ?>

<h1>Register</h1>
<form method="post" action="/auth/register" data-validate="true">
  <?= \Csrf::inputField('register') ?>
  <div class="field"><label>Email: <input type="email" name="email" data-required="true"></label></div>
  <div class="field"><label>Name: <input type="text" name="name"></label></div>
  <div class="field"><label>Password: <input type="password" name="password" data-required="true"></label></div>
  <button type="submit">Register</button>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>