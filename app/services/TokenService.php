<?php
// app/services/TokenService.php
class TokenService
{
    public static function generateToken($bytes = 32)
    {
        return bin2hex(random_bytes($bytes));
    }

    public static function createEmailVerification(PDO $pdo, $userId, $token, $expiresAt)
    {
        $stmt = $pdo->prepare('INSERT INTO email_verifications (user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)');
        return $stmt->execute(['user_id' => $userId, 'token' => $token, 'expires_at' => $expiresAt]);
    }

    public static function findEmailVerificationByToken(PDO $pdo, $token)
    {
        $stmt = $pdo->prepare('SELECT * FROM email_verifications WHERE token = :token LIMIT 1');
        $stmt->execute(['token' => $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function markEmailVerificationUsed(PDO $pdo, $id)
    {
        $stmt = $pdo->prepare('UPDATE email_verifications SET used = 1 WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public static function createPasswordReset(PDO $pdo, $userId, $token, $expiresAt)
    {
        $stmt = $pdo->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)');
        return $stmt->execute(['user_id' => $userId, 'token' => $token, 'expires_at' => $expiresAt]);
    }

    public static function findPasswordResetByToken(PDO $pdo, $token)
    {
        $stmt = $pdo->prepare('SELECT * FROM password_resets WHERE token = :token LIMIT 1');
        $stmt->execute(['token' => $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function deletePasswordReset(PDO $pdo, $id)
    {
        $stmt = $pdo->prepare('DELETE FROM password_resets WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    // Downloads
    public static function createDownload(PDO $pdo, $orderId, $productId, $userId, $token, $expiresAt)
    {
        $stmt = $pdo->prepare('INSERT INTO downloads (order_id, product_id, user_id, token, expires_at) VALUES (:order_id, :product_id, :user_id, :token, :expires_at)');
        return $stmt->execute(['order_id' => $orderId, 'product_id' => $productId, 'user_id' => $userId, 'token' => $token, 'expires_at' => $expiresAt]);
    }

    public static function findDownloadByToken(PDO $pdo, $token)
    {
        $stmt = $pdo->prepare('SELECT * FROM downloads WHERE token = :token LIMIT 1');
        $stmt->execute(['token' => $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function incrementDownloadCount(PDO $pdo, $id)
    {
        $stmt = $pdo->prepare('UPDATE downloads SET download_count = download_count + 1 WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
