<?php
// app/bootstrap.php
$cfgFile = __DIR__ . '/../config/config.php';
if (file_exists($cfgFile)) {
	$config = require $cfgFile;
} else {
	$config = require __DIR__ . '/../config/config.example.php';
}
$dsn = $config['db']['dsn'];
$user = $config['db']['user'];
$pass = $config['db']['pass'];
$options = $config['db']['options'] ?? [];
$pdo = new PDO($dsn, $user, $pass, $options);

// Secure session cookie settings
$cookieParams = [
	'lifetime' => 0,
	'path' => '/',
	'domain' => '',
	'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on',
	'httponly' => true,
	'samesite' => 'Lax'
];
if (PHP_VERSION_ID >= 70300) session_set_cookie_params($cookieParams);
else session_set_cookie_params($cookieParams['lifetime'], $cookieParams['path'], $cookieParams['domain']);

if (session_status() === PHP_SESSION_NONE) session_start();

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer-when-downgrade');
header("X-XSS-Protection: 1; mode=block");
if (!empty($config['app']['hsts']) && isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
	header('Strict-Transport-Security: max-age=63072000; includeSubDomains; preload');
}
// Content Security Policy - allow stripe and same-origin scripts/styles
header("Content-Security-Policy: default-src 'self'; script-src 'self' https://js.stripe.com 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:;");
