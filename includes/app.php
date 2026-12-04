<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';

function request_text(string $key, int $max = 255, ?array $source = null): string {
    $value = ($source ?? $_POST)[$key] ?? '';
    if (!is_scalar($value)) throw new InvalidArgumentException('Invalid field: ' . $key);
    $value = trim((string) $value);
    if (mb_strlen($value) > $max) throw new InvalidArgumentException('Field is too long: ' . $key);
    return $value;
}
function request_password(string $key): string {
    $value=$_POST[$key]??'';
    if(!is_string($value)||strlen($value)>128)throw new InvalidArgumentException('Invalid password field.');
    return $value;
}
function request_id(string $key, ?array $source = null): int {
    $value = request_text($key, 12, $source);
    if ($value === '') return 0;
    if (!ctype_digit($value)) throw new InvalidArgumentException('Invalid identifier.');
    return (int) $value;
}
function require_admin(): array {
    $user = require_login();
    if (!is_admin($user)) { http_response_code(403); exit('Administrator access required.'); }
    return $user;
}
function require_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Allow: POST'); http_response_code(405); exit('POST required.'); }
    if (!verify_csrf()) { http_response_code(403); exit('Your session token is invalid or expired. Reload the form and try again.'); }
}
function api_user(): array {
    $user = current_user();
    if (!$user) json_response(['ok'=>false,'error'=>'Please log in to continue.'],401);
    return $user;
}
function api_post(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Allow: POST'); json_response(['ok'=>false,'error'=>'POST required.'],405); }
    if (!verify_csrf()) json_response(['ok'=>false,'error'=>'Your session expired. Refresh and try again.'],403);
}
function settings_all(): array {
    static $settings;
    if ($settings === null) $settings = db()->query('SELECT content_key, content_value FROM site_content')->fetchAll(PDO::FETCH_KEY_PAIR);
    return $settings;
}
function setting(string $key, string $fallback = ''): string { return (string) (settings_all()[$key] ?? $fallback); }
function save_setting(string $key, string $value): void {
    $s=db()->prepare('INSERT INTO site_content(content_key,content_value) VALUES(?,?) ON DUPLICATE KEY UPDATE content_value=VALUES(content_value)');
    $s->execute([$key,$value]);
}
function rate_limit(string $scope, int $limit, int $seconds): bool {
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'cli');
    $key = hash('sha256', $scope . '|' . $ip);
    $s=db()->prepare('INSERT INTO request_limits (bucket_key, hits, expires_at) VALUES (?,1,DATE_ADD(NOW(),INTERVAL ? SECOND)) ON DUPLICATE KEY UPDATE hits=IF(expires_at<NOW(),1,hits+1), expires_at=IF(expires_at<NOW(),VALUES(expires_at),expires_at)');
    $s->execute([$key,$seconds]);
    $s=db()->prepare('SELECT hits FROM request_limits WHERE bucket_key=?');$s->execute([$key]);
    return (int)$s->fetchColumn() <= $limit;
}
function audit_event(int $actor, string $action, string $entity, int $id): void {
    $s=db()->prepare('INSERT INTO audit_events(actor_id,action,entity,entity_id) VALUES(?,?,?,?)');$s->execute([$actor,$action,$entity,$id]);
}
function safe_asset(?string $path): ?string {
    if (!$path || str_contains($path,'..') || !preg_match('#^assets/(img|songs|uploads)/[a-zA-Z0-9_ ./()\[\],&~+\-]+$#u', $path)) return null;
    return $path;
}
function upload_asset(string $field, string $kind, array &$created): ?string {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f=$_FILES[$field];
    if (!is_scalar($f['error']) || $f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) throw new InvalidArgumentException('Upload failed. Check the file and server upload limit.');
    $limits=['image'=>2*1024*1024,'music'=>20*1024*1024,'video'=>32*1024*1024];
    if ($f['size'] < 1 || $f['size'] > $limits[$kind]) throw new InvalidArgumentException('Upload exceeds the allowed size. Images: 2 MB; audio: 20 MB; video: 32 MB.');
    $ext=strtolower(pathinfo((string)$f['name'], PATHINFO_EXTENSION));
    $types=[
        'image'=>['jpg'=>['image/jpeg'],'jpeg'=>['image/jpeg'],'png'=>['image/png'],'webp'=>['image/webp']],
        'music'=>['mp3'=>['audio/mpeg','audio/mp3'],'m4a'=>['audio/mp4','video/mp4','audio/x-m4a'],'wav'=>['audio/x-wav','audio/wav','audio/vnd.wave']],
        'video'=>['mp4'=>['video/mp4'],'webm'=>['video/webm']]
    ];
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($types[$kind][$ext]) || !in_array($mime,$types[$kind][$ext],true)) throw new InvalidArgumentException('This file type is not allowed or does not match its contents.');
    if ($kind==='image') {
        $size=@getimagesize($f['tmp_name']);
        if (!$size || $size[0]>8000 || $size[1]>8000 || $size[0]*$size[1]>30000000) throw new InvalidArgumentException('Invalid image or image dimensions are too large.');
    }
    $folder='assets/uploads/'.(getenv('SOUNDSTAGE_TEST_MODE')==='1'?'qa/':'').($kind==='image'?'images':$kind);
    $dir=dirname(__DIR__).'/'.$folder;
    if (!is_dir($dir) && !mkdir($dir,0755,true)) throw new RuntimeException('Upload folder is not writable.');
    $name=bin2hex(random_bytes(20)).'.'.$ext;
    $relative=$folder.'/'.$name;
    if (!move_uploaded_file($f['tmp_name'],dirname(__DIR__).'/'.$relative)) throw new RuntimeException('Could not save the uploaded file.');
    $created[]=dirname(__DIR__).'/'.$relative;
    return $relative;
}
function rollback_uploads(array $created): void {
    foreach ($created as $file) if (is_file($file) && str_starts_with($file,dirname(__DIR__).'/assets/uploads/')) unlink($file);
}
function media_rows(string $type='', array $filters=[], int $limit=200): array {
    $where=["m.deleted_at IS NULL", "m.status='published'", "a.name IS NOT NULL"];$args=[];
    if ($type!=='') {$where[]='m.media_type=?';$args[]=$type;}
    foreach (['id'=>'m.id','artist_id'=>'m.artist_id','album_id'=>'m.album_id','genre_id'=>'m.genre_id','language_id'=>'m.language_id'] as $key=>$column) {
        if (!empty($filters[$key])) {$where[]=$column.'=?';$args[]=(int)$filters[$key];}
    }
    if (!empty($filters['q'])) {$where[]='(m.title LIKE ? OR a.name LIKE ? OR al.title LIKE ?)';for($i=0;$i<3;$i++)$args[]='%'.$filters['q'].'%';}
    if (!empty($filters['playable'])) $where[]="m.file_path IS NOT NULL AND m.file_path<>''";
    $s=db()->prepare("SELECT m.*, a.name artist, al.title album, g.name genre, l.name language, COALESCE(r.score,0) rating,COALESCE(r.total,0) rating_count FROM media m JOIN artists a ON a.id=m.artist_id LEFT JOIN albums al ON al.id=m.album_id LEFT JOIN genres g ON g.id=m.genre_id JOIN languages l ON l.id=m.language_id LEFT JOIN (SELECT media_id,ROUND(AVG(stars),1) score,COUNT(*) total FROM ratings GROUP BY media_id) r ON r.media_id=m.id WHERE ".implode(' AND ',$where).' ORDER BY m.is_featured DESC,m.added_on DESC,m.id DESC LIMIT '.max(1,min(500,$limit)));
    $s->execute($args);return $s->fetchAll();
}
