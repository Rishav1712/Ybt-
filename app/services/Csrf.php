<?php
// app/services/Csrf.php
class Csrf
{
    const TOKEN_KEY = '_csrf_tokens';

    public static function generateToken($form = 'default')
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $token = bin2hex(random_bytes(16));
        $_SESSION[self::TOKEN_KEY][$form] = ['token' => $token, 'created' => time()];
        return $token;
    }

    public static function getToken($form = 'default')
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return $_SESSION[self::TOKEN_KEY][$form]['token'] ?? null;
    }

    public static function validate($token, $form = 'default')
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $stored = $_SESSION[self::TOKEN_KEY][$form] ?? null;
        if (!$stored) return false;
        if (!hash_equals($stored['token'], (string)$token)) return false;
        // optional expiry 2 hours
        if ($stored['created'] + 7200 < time()) return false;
        // consume token
        unset($_SESSION[self::TOKEN_KEY][$form]);
        return true;
    }

    public static function inputField($form = 'default')
    {
        $t = self::generateToken($form);
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($t, ENT_QUOTES, 'UTF-8') . '">';
    }
}
