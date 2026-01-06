<?php
// tests/rate_limit_test.php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/services/RateLimiter.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$key = 'test-ip';
$passed = true;
for ($i=0;$i<6;$i++){
    $tooMany = RateLimiter::tooManyAttempts($key, 5, 60);
    if ($i < 5 && $tooMany) { echo "[FAIL] Too early throttle at attempt $i\n"; $passed=false; break; }
    if ($i >=5 && !$tooMany) { echo "[FAIL] Should throttle at attempt $i\n"; $passed=false; break; }
}
if ($passed) echo "[OK] Rate limiter behavior as expected\n";
