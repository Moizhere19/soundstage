<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once __DIR__.'/../includes/app.php';
$checks=[];
function check_release(string $name,bool $ok):void{global $checks;$checks[]=['check'=>$name,'ok'=>$ok];echo ($ok?'PASS ':'FAIL ').$name."\n";}
check_release('PHP 8.2 or newer',version_compare(PHP_VERSION,'8.2','>='));
foreach(['pdo_mysql','fileinfo','mbstring'] as $ext)check_release($ext.' extension',extension_loaded($ext));
check_release('Production mode',APP_ENV==='production');
check_release('HTTPS canonical URL',str_starts_with(APP_URL,'https://')&&!str_contains(APP_URL,'.example'));
check_release('Dedicated database credentials',DB_USER!==''&&DB_USER!=='root'&&DB_PASS!=='');
check_release('PHP media streaming endpoint exists',is_file(__DIR__.'/../api/stream.php'));
check_release('Apache protection file exists',is_file(__DIR__.'/../.htaccess'));
$dir=__DIR__.'/../assets/uploads';check_release('Upload directory writable',is_dir($dir)&&is_writable($dir));
try {
    db()->query('SELECT 1');check_release('Database connection',true);
    foreach(['media','artists','albums','genres','languages','users','reviews','ratings','site_content','subscriptions','request_limits','audit_events','favourites','remember_tokens'] as $table){$s=db()->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=? AND table_name=?');$s->execute([DB_NAME,$table]);check_release('Table '.$table,(bool)$s->fetchColumn());}
    check_release('Release migration applied',(bool)db()->query("SHOW COLUMNS FROM media LIKE 'allow_reviews'")->fetch());
    check_release('Active administrator exists',(int)db()->query("SELECT COUNT(*) FROM users WHERE role='admin' AND status='active'")->fetchColumn()>0);
    check_release('No example/demo accounts',(int)db()->query("SELECT COUNT(*) FROM users WHERE email LIKE '%.test' OR email LIKE '%@example.com' OR email LIKE '%@example.invalid'")->fetchColumn()===0);
    $missing=0;foreach(db()->query("SELECT file_path FROM media WHERE status='published' AND deleted_at IS NULL AND file_path IS NOT NULL AND file_path<>''") as $row){$path=safe_asset($row['file_path']);if(!$path||!is_file(__DIR__.'/../'.$path))$missing++;}
    check_release('Published media files exist',$missing===0);
    $contact=setting('contact_email');check_release('Contact email configured',filter_var($contact,FILTER_VALIDATE_EMAIL)!==false&&!preg_match('/\.(example|invalid|test)$/',$contact));
}catch(Throwable $e){check_release('Database/schema ready',false);}
echo "Preflight does not verify DNS, TLS certificates, mail delivery, host limits or the host's Apache configuration. Test the deployment URL after installation.\n";
exit(count(array_filter($checks,fn($c)=>!$c['ok']))?1:0);
