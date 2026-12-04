<?php
declare(strict_types=1);
date_default_timezone_set('Asia/Karachi');
define('APP_NAME','SoundStage');
$productionConfig = is_file(__DIR__.'/production.php');
$host = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? 'localhost')[0]);
define('APP_ENV', getenv('SOUNDSTAGE_ENV') ?: ($productionConfig ? 'production' : (in_array($host,['localhost','127.0.0.1','[::1]'],true) ? 'local' : 'production')));
$local = APP_ENV === 'local' && is_file(__DIR__.'/local.php') ? require __DIR__.'/local.php' : (APP_ENV==='production' && $productionConfig ? require __DIR__.'/production.php' : []);
function app_env(string $key, string $fallback=''): string { $value=getenv($key);return $value===false?$fallback:$value; }
$base = rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/.');
if (preg_match('~/(admin|api|auth)$~',$base)) $base=dirname($base);
$base = rtrim(str_replace('\\','/',$base), '/');
$base = $base === '/' ? '' : $base;
$scheme = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off' ? 'https' : 'http';
$detectedUrl = PHP_SAPI==='cli' ? 'http://127.0.0.1:8080' : $scheme.'://'.($_SERVER['HTTP_HOST'] ?? 'localhost').$base;
define('APP_URL',rtrim(app_env('SOUNDSTAGE_URL',$local['APP_URL'] ?? $detectedUrl),'/'));
foreach(['DB_HOST'=>'127.0.0.1','DB_PORT'=>'3306','DB_NAME'=>'soundstage','DB_USER'=>'','DB_PASS'=>''] as $key=>$fallback) define($key,app_env('SOUNDSTAGE_'.$key,$local[$key] ?? $fallback));
define('SESSION_NAME','soundstage_session');
define('SESSION_LIFETIME',60*60*8);
if(APP_ENV!=='local'){ini_set('display_errors','0');ini_set('log_errors','1');}
