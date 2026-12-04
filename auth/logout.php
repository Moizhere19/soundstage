<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/app.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') {
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Log out · SoundStage</title><link rel="stylesheet" href="../assets/css/style.css"><link rel="stylesheet" href="../assets/css/lavender-theme.css"><link rel="stylesheet" href="<?=e(asset_url('../assets/css/paper-vinyl.css'))?>">
</head><body class="paper-vinyl"><main class="container section"><h1>Log out</h1><form method="post"><?=csrf_field()?><button class="btn btn-primary" type="submit">Confirm log out</button><a class="btn btn-ghost" href="../account.php">Cancel</a></form></main></body></html><?php exit;
}
require_post();forget_device();$_SESSION=[];
if(ini_get('session.use_cookies')){$params=session_get_cookie_params();setcookie(session_name(),'',time()-42000,$params['path'],$params['domain'],(bool)$params['secure'],(bool)$params['httponly']);}
session_destroy();redirect(APP_URL.'/login.php');
