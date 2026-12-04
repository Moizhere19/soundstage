<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/mailer/bootstrap.php';

$config = soundstage_mail_config();
$to = $argv[1] ?? (string) $config['admin_email'];
if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage: php tools/test-mail.php recipient@example.com\n");
    exit(2);
}

$html = '<h1>SoundStage mail test</h1><p>PHPMailer is wired correctly.</p>';
$result = soundstage_send_mail($to, 'SoundStage mail test', $html, "PHPMailer is wired correctly.\n");
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
exit($result['ok'] ? 0 : 1);
