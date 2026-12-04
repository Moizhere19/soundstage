<?php
declare(strict_types=1);

/**
 * Private mail settings. Copy to config/mail.php and keep that file private.
 * Values can also be supplied through SOUNDSTAGE_SMTP_* environment variables.
 */
return [
    'host' => getenv('SOUNDSTAGE_SMTP_HOST') ?: 'smtp.gmail.com',
    'port' => (int) (getenv('SOUNDSTAGE_SMTP_PORT') ?: 587),
    'username' => getenv('SOUNDSTAGE_SMTP_USER') ?: 'hello@soundstage.local',
    'password' => getenv('SOUNDSTAGE_SMTP_PASSWORD') ?: '',
    'encryption' => getenv('SOUNDSTAGE_SMTP_ENCRYPTION') ?: 'tls',
    'from_email' => getenv('SOUNDSTAGE_MAIL_FROM') ?: 'hello@soundstage.local',
    'from_name' => getenv('SOUNDSTAGE_MAIL_FROM_NAME') ?: 'SoundStage',
    'admin_email' => getenv('SOUNDSTAGE_MAIL_ADMIN') ?: 'hello@soundstage.local',
];
