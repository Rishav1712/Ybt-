<?php
// app/models/User.php
class User
{
    protected $db;

    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data)
    {
        $stmt = $this->db->prepare('INSERT INTO users (email, password_hash, name, role, is_verified) VALUES (:email, :password_hash, :name, :role, :is_verified)');
        $stmt->execute([
            'email' => $data['email'],
            'password_hash' => $data['password_hash'],
            'name' => $data['name'] ?? null,
            'role' => $data['role'] ?? 'user',
            'is_verified' => $data['is_verified'] ?? 0
        ]);
        return $this->db->lastInsertId();
    }

    public function setPassword($userId, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
        return $stmt->execute(['hash' => $hash, 'id' => $userId]);
    }

    public function verifyPassword($user, $password)
    {
        if (!$user) return false;
        return password_verify($password, $user['password_hash']);
    }

    public function markVerified($userId)
    {
        $stmt = $this->db->prepare('UPDATE users SET is_verified = 1 WHERE id = :id');
        return $stmt->execute(['id' => $userId]);
    }
}
