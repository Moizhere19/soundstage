<?php
declare(strict_types=1);

/**
 * PHPMailer bootstrap for SoundStage.
 *
 * The library is vendored in mailer/PHPMailer so the app does not need
 * Composer on shared hosting. SMTP credentials live in config/mail.php or
 * in SOUNDSTAGE_SMTP_* environment variables; they are never in this file.
 */

require_once __DIR__ . '/PHPMailer/src/Exception.php';
require_once __DIR__ . '/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;

function soundstage_mail_config(): array
{
    static $config = null;
    if (is_array($config)) {
        return $config;
    }

    $file = dirname(__DIR__) . '/config/mail.php';
    $loaded = is_file($file) ? require $file : [];
    if (!is_array($loaded)) {
        $loaded = [];
    }

    $defaults = [
        'host' => getenv('SOUNDSTAGE_SMTP_HOST') ?: 'smtp.gmail.com',
        'port' => (int) (getenv('SOUNDSTAGE_SMTP_PORT') ?: 587),
        'username' => getenv('SOUNDSTAGE_SMTP_USER') ?: 'hello@soundstage.local',
        'password' => getenv('SOUNDSTAGE_SMTP_PASSWORD') ?: '',
        'encryption' => getenv('SOUNDSTAGE_SMTP_ENCRYPTION') ?: 'tls',
        'from_email' => getenv('SOUNDSTAGE_MAIL_FROM') ?: 'hello@soundstage.local',
        'from_name' => getenv('SOUNDSTAGE_MAIL_FROM_NAME') ?: 'SoundStage',
        'admin_email' => getenv('SOUNDSTAGE_MAIL_ADMIN') ?: 'hello@soundstage.local',
    ];

    $config = array_merge($defaults, $loaded);
    return $config;
}

function soundstage_mail_configured(): bool
{
    $config = soundstage_mail_config();
    return trim((string) $config['host']) !== ''
        && trim((string) $config['username']) !== ''
        && trim((string) $config['password']) !== '';
}

function soundstage_mailer(): PHPMailer
{
    $config = soundstage_mail_config();
    if (!soundstage_mail_configured()) {
        throw new RuntimeException('SMTP password is not configured.');
    }

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = (string) $config['host'];
    $mail->Port = (int) $config['port'];
    $mail->SMTPAuth = true;
    $mail->Username = (string) $config['username'];
    $mail->Password = str_replace(' ', '', (string) $config['password']);
    $mail->SMTPSecure = strtolower((string) $config['encryption']) === 'ssl'
        ? PHPMailer::ENCRYPTION_SMTPS
        : PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Timeout = 15;
    $mail->CharSet = 'UTF-8';
    $mail->Encoding = 'base64';
    $mail->isHTML(true);
    $mail->setFrom((string) $config['from_email'], (string) $config['from_name']);

    return $mail;
}

/**
 * Send one HTML + plain-text message. Returns a small result array so API
 * endpoints can log a mail failure without breaking the user's action.
 */
function soundstage_send_mail(string $to, string $subject, string $html, string $text = ''): array
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'Invalid recipient.'];
    }

    try {
        $mail = soundstage_mailer();
        $mail->addAddress($to);
        $config = soundstage_mail_config();
        if (!empty($config['admin_email']) && filter_var($config['admin_email'], FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo((string) $config['admin_email'], (string) $config['from_name']);
        }
        $mail->Subject = $subject;
        $mail->Body = $html;
        $mail->AltBody = $text !== '' ? $text : trim(strip_tags(str_replace(['<br>', '</p>'], ["\n", "\n\n"], $html)));
        $mail->send();
        return ['ok' => true, 'error' => ''];
    } catch (Throwable $error) {
        error_log('SoundStage mail failed: ' . $error->getMessage());
        return ['ok' => false, 'error' => 'Mail could not be sent. Check SMTP settings.'];
    }
}
