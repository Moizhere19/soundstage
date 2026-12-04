<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/app.php';
try {
    $user=api_user();
    if($_SERVER['REQUEST_METHOD']==='POST') {
        api_post();$id=request_id('media_id');$on=request_text('saved',1)==='1';
        $s=db()->prepare("SELECT id FROM media WHERE id=? AND status='published' AND deleted_at IS NULL");$s->execute([$id]);
        if($on&&!$s->fetchColumn())json_response(['ok'=>false,'error'=>'This release is no longer available.'],404);
        if($on){$s=db()->prepare('INSERT IGNORE INTO favourites(user_id,media_id) VALUES(?,?)');$s->execute([$user['id'],$id]);}
        else{$s=db()->prepare('DELETE FROM favourites WHERE user_id=? AND media_id=?');$s->execute([$user['id'],$id]);}
    }
    $s=db()->prepare("SELECT f.media_id FROM favourites f JOIN media m ON m.id=f.media_id WHERE f.user_id=? AND m.status='published' AND m.deleted_at IS NULL ORDER BY f.created_at DESC");$s->execute([$user['id']]);
    json_response(['ok'=>true,'ids'=>array_map('intval',$s->fetchAll(PDO::FETCH_COLUMN))]);
} catch(InvalidArgumentException $e){json_response(['ok'=>false,'error'=>$e->getMessage()],422);}
catch(Throwable $e){error_log($e->getMessage());json_response(['ok'=>false,'error'=>'Could not update favourites. Please try again.'],500);}
