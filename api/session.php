<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/app.php';
try {
    $u=current_user();
    $favourites=[];if($u){$s=db()->prepare("SELECT f.media_id FROM favourites f JOIN media m ON m.id=f.media_id WHERE f.user_id=? AND m.status='published' AND m.deleted_at IS NULL");$s->execute([$u['id']]);$favourites=array_map('intval',$s->fetchAll(PDO::FETCH_COLUMN));}
    json_response(['favourite_ids'=>$favourites,'ok'=>true,'csrf_token'=>csrf_token(),'user'=>$u?['id'=>(int)$u['id'],'name'=>$u['full_name'],'role'=>$u['role']]:null]);
} catch(Throwable $e) {error_log($e->getMessage());json_response(['ok'=>false,'error'=>'Service temporarily unavailable.'],503);}
