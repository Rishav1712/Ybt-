<?php
// views/partials/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
$user = null;
if (!empty($_SESSION['user_id'])) {
  if (!class_exists('User')) require_once __DIR__ . '/../../app/models/User.php';
  $um = new User($GLOBALS['pdo']);
  $user = $um->findById($_SESSION['user_id']);
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="/assets/css/style.css">
  <script src="/assets/js/main.js" defer></script>
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <div class="brand"><a href="/"><img src="/assets/images/product-placeholder.svg" alt="logo" style="height:30px;vertical-align:middle;margin-right:.5rem">YBT Digital</a></div>
    <nav>
      <a href="/products">Products</a>
      <?php if ($user): ?>
        <a href="/account">Account</a>
        <?php if ($user['role'] === 'admin'): ?><a href="/admin/products">Admin</a><?php endif; ?>
        <a href="/auth/logout">Logout</a>
      <?php else: ?>
        <a href="/auth/login">Login</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
