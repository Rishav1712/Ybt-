<?php
// app/controllers/AuthController.php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../services/Mailer.php';
require_once __DIR__ . '/../services/Csrf.php';
require_once __DIR__ . '/../services/RateLimiter.php';
require_once __DIR__ . '/../services/TokenService.php';
require_once __DIR__ . '/../services/Validator.php';

class AuthController
{
    protected $pdo;
    protected $userModel;
    protected $config;
    protected $mailer;

    public function __construct(PDO $pdo, array $config)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
        $this->config = $config;
        $this->mailer = new Mailer($config['app']['mailer_from'] ?? 'no-reply@example.com');
    }

    public function showRegister()
    {
        include __DIR__ . '/../../views/auth/register.php';
    }

    public function register(array $post)
    {
        // CSRF check
        if (empty($post['csrf_token']) || !Csrf::validate($post['csrf_token'], 'register')) {
            $error = 'Invalid CSRF token.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        $emailRaw = $post['email'] ?? '';
        $email = Validator::validateEmail($emailRaw) ? Validator::sanitizeString($emailRaw, 255) : false;
        $password = $post['password'] ?? '';
        $name = Validator::sanitizeString($post['name'] ?? '', 200);

        if (!$email || strlen($password) < 6) {
            $error = 'Invalid email or password (min 6 chars).';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        // Rate limit registrations by IP
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (RateLimiter::tooManyAttempts('register:' . $ip, 10, 3600)) {
            $error = 'Too many registration attempts. Try later.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        if ($this->userModel->findByEmail($email)) {
            $error = 'Email already registered. Please login or reset password.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $userId = $this->userModel->create([
            'email' => $email,
            'password_hash' => $hash,
            'name' => $name,
            'role' => 'user',
            'is_verified' => 0
        ]);

        // create email verification token
        $token = TokenService::generateToken();
        $expires = (new DateTime('+24 hours'))->format('Y-m-d H:i:s');
        TokenService::createEmailVerification($this->pdo, $userId, $token, $expires);

        $link = rtrim($this->config['app']['base_url'], '/') . '/auth/verify?token=' . urlencode($token);
        $body = "Hello,\n\nPlease verify your email by clicking: $link\n\nIf you didn't sign up, ignore.";
        $this->mailer->send($email, 'Verify your email', $body);

        include __DIR__ . '/../../views/auth/register_success.php';
    }

    public function showLogin()
    {
        include __DIR__ . '/../../views/auth/login.php';
    }

    public function login(array $post)
    {
        // CSRF
        if (empty($post['csrf_token']) || !Csrf::validate($post['csrf_token'], 'login')) {
            $error = 'Invalid CSRF token.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        $emailRaw = $post['email'] ?? '';
        $email = Validator::validateEmail($emailRaw) ? Validator::sanitizeString($emailRaw, 255) : false;
        $password = $post['password'] ?? '';

        if (!$email || !$password) {
            $error = 'Invalid credentials.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        // rate limit login attempts by IP
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (RateLimiter::tooManyAttempts('login:' . $ip, 5, 60)) {
            $error = 'Too many login attempts. Try again later.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user || !$this->userModel->verifyPassword($user, $password)) {
            $error = 'Invalid email or password.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        if (empty($user['is_verified'])) {
            $error = 'Email not verified. Please check your inbox.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        // Create session
        session_start();
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];

        header('Location: /account');
        exit;
    }

    public function logout()
    {
        session_start();
        session_unset();
        session_destroy();
        header('Location: /');
        exit;
    }

    public function verifyEmail($token)
    {
        $row = TokenService::findEmailVerificationByToken($this->pdo, $token);
        if (!$row) {
            $error = 'Invalid or expired token.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        if ($row['used']) {
            $error = 'Token already used.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        if (new DateTime($row['expires_at']) < new DateTime()) {
            $error = 'Token expired.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        // mark used & mark user verified
        TokenService::markEmailVerificationUsed($this->pdo, $row['id']);
        $this->userModel->markVerified($row['user_id']);

        include __DIR__ . '/../../views/auth/verify_success.php';
    }

    public function requestPasswordReset(array $post)
    {
        if (empty($post['csrf_token']) || !Csrf::validate($post['csrf_token'], 'password_reset_request')) {
            $error = 'Invalid CSRF token.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        $emailRaw = $post['email'] ?? '';
        $email = Validator::validateEmail($emailRaw) ? Validator::sanitizeString($emailRaw, 255) : false;
        if (!$email) {
            $error = 'Invalid email.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        // rate limit password reset requests
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (RateLimiter::tooManyAttempts('pwreset:' . $ip, 5, 3600)) {
            // do not reveal
            include __DIR__ . '/../../views/auth/password_reset_sent.php';
            return;
        }

        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            // don't reveal user existence
            include __DIR__ . '/../../views/auth/password_reset_sent.php';
            return;
        }

        $token = TokenService::generateToken();
        $expires = (new DateTime('+1 hour'))->format('Y-m-d H:i:s');
        TokenService::createPasswordReset($this->pdo, $user['id'], $token, $expires);

        $link = rtrim($this->config['app']['base_url'], '/') . '/auth/password-reset?token=' . urlencode($token);
        $body = "Hello,\n\nReset your password: $link\n\nIf you didn't request, ignore.";
        $this->mailer->send($email, 'Password reset', $body);

        include __DIR__ . '/../../views/auth/password_reset_sent.php';
    }

    public function resetPassword($token, array $post)
    {
        // CSRF
        if (empty($post['csrf_token']) || !Csrf::validate($post['csrf_token'], 'password_reset_confirm')) {
            $error = 'Invalid CSRF token.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        $row = TokenService::findPasswordResetByToken($this->pdo, $token);
        if (!$row) {
            $error = 'Invalid or expired token.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        if (new DateTime($row['expires_at']) < new DateTime()) {
            $error = 'Token expired.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        $password = $post['password'] ?? '';
        if (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
            include __DIR__ . '/../../views/auth/auth_error.php';
            return;
        }

        $this->userModel->setPassword($row['user_id'], $password);
        TokenService::deletePasswordReset($this->pdo, $row['id']);

        include __DIR__ . '/../../views/auth/password_reset_success.php';
    }
}
