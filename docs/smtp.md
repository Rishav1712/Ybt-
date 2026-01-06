# SMTP Configuration & Mailer

This project uses `app/services/Mailer.php` which will use PHPMailer (recommended) when installed, and falls back to `mail()` otherwise.

1. Install PHPMailer (recommended):
   - composer require phpmailer/phpmailer

2. Configure SMTP settings in `config/config.php` (copy from `config/config.example.php`):
   - `mail.smtp_host`, `mail.smtp_port`, `mail.smtp_user`, `mail.smtp_pass`, `mail.smtp_secure`, `mail.smtp_from`

3. Use the `Mailer` by passing the `mail` config array to its constructor:
   - `$mailer = new Mailer($config['mail']);`

4. The Mailer will send verification, password reset, and post-payment emails. Ensure your SMTP credentials are valid and TLS/SSL are enabled as required.
