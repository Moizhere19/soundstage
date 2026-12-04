<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

/**
 * Single shared PDO connection.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        DB_HOST,
        DB_PORT,
        DB_NAME
    );

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_STRINGIFY_FETCHES  => false,
        ]);
    } catch (PDOException $exception) {
        error_log('SoundStage DB connection failed: ' . $exception->getMessage());
        throw new RuntimeException(
            APP_ENV === 'local'
                ? 'Database connection failed. Check that MySQL is running in XAMPP and that config/config.php is correct.'
                : 'Database connection failed.',
            0,
            $exception
        );
    }

    return $pdo;
}
