<?php
// config.example.php - copy to config.php and update values
return [
    'db' => [
        'dsn' => 'mysql:host=127.0.0.1;dbname=ybt_digital;charset=utf8mb4',
        'user' => 'dbuser',
        'pass' => 'dbpass',
        'options' => [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    ],

    'app' => [
        'base_url' => 'http://localhost/ybt-digital/public',
        'hmac_secret' => 'replace_with_random_secret',
        'mailer_from' => 'no-reply@ybt.example'
    ],

    'mail' => [
        // SMTP config - copy values into config.php or use env overrides
        'smtp_host' => 'smtp.example.com',
        'smtp_port' => 587,
        'smtp_user' => 'smtp-user',
        'smtp_pass' => 'smtp-pass',
        'smtp_secure' => 'tls', // or 'ssl'
        'smtp_from' => 'no-reply@ybt.example',
    ]
    ,
    'stripe' => [
        'secret_key' => 'sk_test_xxx',
        'publishable_key' => 'pk_test_xxx',
        'webhook_secret' => 'whsec_xxx'
    ]
];