<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

set_exception_handler(static function (Throwable $error): void {
    error_log('SoundStage request failed: '.$error->getMessage());
    http_response_code($error instanceof InvalidArgumentException ? 400 : 503);
    if(str_contains($_SERVER['SCRIPT_NAME']??'','/api/')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok'=>false,'error'=>$error instanceof InvalidArgumentException?'Invalid request.':'Service temporarily unavailable. Please try again.']);
    } else {
        echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SoundStage</title><h1>We could not complete that request.</h1><p>Please check the address or try again shortly.</p></html>';
    }
});


if (PHP_SAPI !== 'cli' && APP_ENV === 'production' && (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off')) {
    if (!str_starts_with(APP_URL, 'https://')) { http_response_code(503); exit('Secure site configuration is required.'); }
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $base = rtrim((string) parse_url(APP_URL, PHP_URL_PATH), '/');
    if ($base !== '' && str_starts_with($uri, $base . '/')) $uri = substr($uri, strlen($base));
    header('Location: ' . APP_URL . '/' . ltrim($uri, '/'), true, 307);
    exit;
}
if (PHP_SAPI !== 'cli') {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; media-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'self'; form-action 'self'");
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Cache-Control: no-store');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
}

if (session_status() === PHP_SESSION_NONE && PHP_SAPI !== 'cli') {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path'     => '/',
        'httponly' => true,
        'secure' => APP_ENV === 'production' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'samesite' => 'Lax',
    ]);
    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function format_duration(int $seconds): string
{
    $seconds = max(0, $seconds);
    return sprintf('%d:%02d', intdiv($seconds, 60), $seconds % 60);
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $parts = array_values(array_filter($parts, static fn ($part) => $part !== ''));
    if (count($parts) === 0) {
        return '?';
    }
    if (count($parts) === 1) {
        return strtoupper(substr($parts[0], 0, 2));
    }
    return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
}

function asset_url(string $path): string {
    $file = dirname(__DIR__).'/'.preg_replace('~^(\.\./)+~','',$path);
    return $path.(is_file($file)?'?v='.(string)filemtime($file):'');
}
function remember_cookie(string $value, int $expires): void {
    setcookie('soundstage_remember',$value,['expires'=>$expires,'path'=>'/','secure'=>APP_ENV==='production'||(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off'),'httponly'=>true,'samesite'=>'Lax']);
}
function forget_device(): void {
    $value=$_COOKIE['soundstage_remember']??'';
    if(is_string($value)&&preg_match('/^([a-f0-9]{24}):[a-f0-9]{64}$/',$value,$match)){
        $s=db()->prepare('DELETE FROM remember_tokens WHERE selector=?');$s->execute([$match[1]]);
    }
    remember_cookie('',time()-3600);unset($_COOKIE['soundstage_remember']);
}
function remember_device(int $userId): void {
    forget_device();
    $selector=bin2hex(random_bytes(12));$token=bin2hex(random_bytes(32));
    $s=db()->prepare('INSERT INTO remember_tokens(selector,user_id,token_hash,expires_at) VALUES(?,?,?,DATE_ADD(UTC_TIMESTAMP(),INTERVAL 30 DAY))');
    $s->execute([$selector,$userId,hash('sha256',$token)]);remember_cookie($selector.':'.$token,time()+30*86400);
}
function restore_device(): void {
    $cookie=$_COOKIE['soundstage_remember']??'';
    if(!is_string($cookie)||!preg_match('/^([a-f0-9]{24}):([a-f0-9]{64})$/',$cookie,$match))return;
    $s=db()->prepare("SELECT t.*,u.status FROM remember_tokens t JOIN users u ON u.id=t.user_id WHERE t.selector=? AND t.expires_at>UTC_TIMESTAMP()");$s->execute([$match[1]]);$token=$s->fetch();
    if(!$token||$token['status']!=='active'||!hash_equals($token['token_hash'],hash('sha256',$match[2]))){forget_device();return;}
    session_regenerate_id(true);$_SESSION['user_id']=(int)$token['user_id'];$_SESSION['last_seen']=time();
    // The persistent secret is never stored in plaintext and is rotated on restoration.
    $next=bin2hex(random_bytes(32));$s=db()->prepare('UPDATE remember_tokens SET token_hash=? WHERE selector=?');$s->execute([hash('sha256',$next),$match[1]]);
    remember_cookie($match[1].':'.$next,(int)strtotime($token['expires_at'].' UTC'));
}

function current_user(): ?array
{
    if(empty($_SESSION['user_id']) && PHP_SAPI!=='cli')restore_device();
    if(empty($_SESSION['user_id']))return null;

    if(isset($_SESSION['last_seen']) && time()-(int)$_SESSION['last_seen']>SESSION_LIFETIME){$_SESSION=[];if(PHP_SAPI!=='cli')restore_device();if(empty($_SESSION['user_id']))return null;}
    $_SESSION['last_seen'] = time();
    $statement = db()->prepare(
        'SELECT id, full_name, email, phone, address, role, status, created_at
         FROM users WHERE id = :id LIMIT 1'
    );
    $statement->execute([':id' => (int) $_SESSION['user_id']]);
    $user = $statement->fetch();

    if (!$user || $user['status'] !== 'active') {
        unset($_SESSION['user_id']);
        if(PHP_SAPI!=='cli')forget_device();
        return null;
    }

    return $user;
}

function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        redirect(APP_URL . '/login.php?error=' . rawurlencode('Please log in to continue.'));
    }
    return $user;
}

function is_admin(?array $user = null): bool
{
    $user ??= current_user();
    return $user !== null && $user['role'] === 'admin';
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $value;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $token = $_POST['csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function media_type_label(string $type): string
{
    return $type === 'video' ? 'Video' : 'Music';
}
