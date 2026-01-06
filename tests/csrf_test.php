<?php
// tests/csrf_test.php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/services/Csrf.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$token = Csrf::generateToken('testform');
if (!$token) { echo "[FAIL] Token not generated\n"; exit(1); }
if (!Csrf::validate($token, 'testform')) { echo "[FAIL] Token validation failed\n"; exit(1); }
if (Csrf::validate($token, 'testform')) { echo "[FAIL] Token should not validate twice\n"; exit(1); }

echo "[OK] CSRF generate & validate tests passed\n";
