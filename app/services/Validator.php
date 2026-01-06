<?php
// app/services/Validator.php
class Validator
{
    public static function sanitizeString($s, $max = 1024)
    {
        $s = (string)$s;
        $s = trim($s);
        // remove control characters
        $s = preg_replace('/[\x00-\x1F\x7F]/u', '', $s);
        if ($max) {
            if (function_exists('mb_substr')) {
                $s = mb_substr($s, 0, $max);
            } else {
                $s = substr($s, 0, $max);
            }
        }
        return $s;
    }

    public static function sanitizeSlug($s)
    {
        $s = strtolower(self::sanitizeString($s, 200));
        $s = preg_replace('/[^a-z0-9-_]+/', '-', $s);
        $s = trim($s, '-');
        return $s ?: ('product-' . bin2hex(random_bytes(4)));
    }

    public static function validateEmail($email)
    {
        return (bool)filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function sanitizeHtmlLimited($html, $allowed = '<p><br><strong><em><ul><ol><li><a>')
    {
        // remove disallowed tags
        return strip_tags((string)$html, $allowed);
    }

    public static function validatePrice($v)
    {
        if ($v === null || $v === '') return 0;
        $f = filter_var($v, FILTER_VALIDATE_FLOAT);
        if ($f === false) return null;
        return round($f, 2);
    }
}
