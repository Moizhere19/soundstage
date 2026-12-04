<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once __DIR__.'/../includes/app.php';
$email=strtolower(trim(getenv('SOUNDSTAGE_ADMIN_EMAIL')?:''));
$password=getenv('SOUNDSTAGE_ADMIN_PASSWORD')?:'';
$name=getenv('SOUNDSTAGE_ADMIN_NAME')?:'Administrator';
if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<16){fwrite(STDERR,"Set SOUNDSTAGE_ADMIN_EMAIL and a unique SOUNDSTAGE_ADMIN_PASSWORD of at least 16 characters.\n");exit(1);}
try{$s=db()->prepare("INSERT INTO users(full_name,email,phone,address,password_hash,role,status) VALUES(?,?,?, ?,?,'admin','active')");$s->execute([$name,$email,'','',password_hash($password,PASSWORD_DEFAULT)]);echo "Administrator created. Clear the bootstrap password from your environment.\n";}
catch(Throwable $e){fwrite(STDERR,"Could not create administrator; check database settings and whether that email already exists.\n");exit(1);}
