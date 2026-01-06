<?php
// app/services/RateLimiter.php
class RateLimiter
{
    // simple session-based rate limiter
    public static function tooManyAttempts($key, $maxAttempts = 5, $decaySeconds = 60)
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $now = time();
        $_SESSION['rate_limiter'] = $_SESSION['rate_limiter'] ?? [];
        $bucket = &$_SESSION['rate_limiter'][$key];
        if (!is_array($bucket)) $bucket = [];
        // purge old
        $bucket = array_filter($bucket, function($ts) use ($now, $decaySeconds) { return ($ts + $decaySeconds) >= $now; });
        if (count($bucket) >= $maxAttempts) return true;
        // record
        $bucket[] = $now;
        $_SESSION['rate_limiter'][$key] = $bucket;
        return false;
    }
}
