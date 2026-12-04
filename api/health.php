<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

try {
    $pdo = db();
    if (APP_ENV !== 'local' && !is_admin(current_user())) json_response(['ok'=>true,'app'=>APP_NAME]);
    $version = $pdo->query('SELECT VERSION()')->fetchColumn();
    $counts = [
        'users'   => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
        'artists' => (int) $pdo->query('SELECT COUNT(*) FROM artists')->fetchColumn(),
        'albums'  => (int) $pdo->query('SELECT COUNT(*) FROM albums')->fetchColumn(),
        'media'   => (int) $pdo->query('SELECT COUNT(*) FROM media WHERE deleted_at IS NULL')->fetchColumn(),
        'music'   => (int) $pdo->query("SELECT COUNT(*) FROM media WHERE deleted_at IS NULL AND media_type = 'music'")->fetchColumn(),
        'videos'  => (int) $pdo->query("SELECT COUNT(*) FROM media WHERE deleted_at IS NULL AND media_type = 'video'")->fetchColumn(),
        'reviews' => (int) $pdo->query('SELECT COUNT(*) FROM reviews')->fetchColumn(),
        'ratings' => (int) $pdo->query('SELECT COUNT(*) FROM ratings')->fetchColumn(),
    ];

    json_response([
        'ok'       => true,
        'app'      => APP_NAME,
        'database' => DB_NAME,
        'driver'   => 'pdo_mysql',
        'server'   => 'MariaDB ' . $version,
        'php'      => PHP_VERSION,
        'counts'   => $counts,
        'time'     => date(DATE_ATOM),
    ]);
} catch (Throwable $exception) {
    json_response([
        'ok'    => false,
        'error' => APP_ENV === 'local' ? $exception->getMessage() : 'Database unavailable',
        'time'  => date(DATE_ATOM),
    ], 500);
}
