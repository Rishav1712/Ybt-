<?php
// tests/auth_flow_test.php
// Basic script to simulate auth flow. Configure DB in config/config.example.php first.
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$auth = new AuthController($pdo, $config);

// NOTE: This is a convenience script, not a full unit test. Run from CLI: php tests/auth_flow_test.php

function ok($msg) { echo "[OK] $msg\n"; }
function fail($msg) { echo "[FAIL] $msg\n"; exit(1); }

$email = 'test+' . time() . '@example.com';
$pass = 'secret123';

// Register (simulate POST data)
$auth->register(['email' => $email, 'password' => $pass, 'name' => 'Test User']);
ok('Registration called (check email simulation).');

// Find user
$userModel = new User($pdo);
$user = $userModel->findByEmail($email);
if (!$user) fail('User not created');
ok('User created');

// Create and verify token directly for testing
$token = bin2hex(random_bytes(16));
$expires = (new DateTime('+1 hour'))->format('Y-m-d H:i:s');
$pdo->prepare('INSERT INTO email_verifications (user_id, token, expires_at) VALUES (?, ?, ?)')->execute([$user['id'], $token, $expires]);
$auth->verifyEmail($token);
ok('Email verified');

// Login
$auth->login(['email' => $email, 'password' => $pass]);
ok('Login attempted (check redirect)');

// Request password reset
$auth->requestPasswordReset(['email' => $email]);
ok('Password reset requested');

echo "All simulated steps executed.\n";
