<?php
// app/services/Mailer.php - simple wrapper. Replace with PHPMailer/SMTP in production.
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

class Mailer
{
    protected $from;
    protected $smtp;

    // Accept either an array of SMTP settings or a string for the from-address
    public function __construct($smtpConfig = [])
    {
        // Accept either an array of SMTP settings or a string for the from-address
        if (is_array($smtpConfig)) {
            $this->smtp = $smtpConfig;
            $this->from = $smtpConfig['smtp_from'] ?? ($smtpConfig['from'] ?? 'no-reply@example.com');
        } else {
            $this->smtp = [];
            $this->from = is_string($smtpConfig) && $smtpConfig ? $smtpConfig : 'no-reply@example.com';
        }
    }

    public function send($to, $subject, $body, $isHtml = false)
    {
        // Use PHPMailer if installed
        if (class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
            $mail = new PHPMailer(true);
            try {
                // Server settings
                if (!empty($this->smtp['smtp_host'])) {
                    $mail->isSMTP();
                    $mail->Host = $this->smtp['smtp_host'];
                    $mail->SMTPAuth = true;
                    $mail->Username = $this->smtp['smtp_user'];
                    $mail->Password = $this->smtp['smtp_pass'];
                    $mail->SMTPSecure = $this->smtp['smtp_secure'] ?? PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = $this->smtp['smtp_port'] ?? 587;
                }

                $mail->setFrom($this->from);
                $mail->addAddress($to);
                $mail->isHTML($isHtml);
                $mail->Subject = $subject;
                $mail->Body = $body;
                if (!$isHtml) $mail->AltBody = $body;

                return $mail->send();
            } catch (\Exception $e) {
                error_log('Mailer error: ' . $e->getMessage());
                return false;
            }
        }

        // Fallback to mail()
        $hdrs = "From: {$this->from}\r\n";
        if ($isHtml) $hdrs .= "MIME-Version: 1.0\r\nContent-type: text/html; charset=UTF-8\r\n";
        return mail($to, $subject, $body, $hdrs);
    }
}
