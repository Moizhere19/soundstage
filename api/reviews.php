<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/app.php';
try {
    $id=request_id('media_id',$_SERVER['REQUEST_METHOD']==='POST'?$_POST:$_GET);
    $s=db()->prepare("SELECT id,allow_reviews FROM media WHERE id=? AND deleted_at IS NULL AND status='published'");$s->execute([$id]);$media=$s->fetch();
    if(!$media)json_response(['ok'=>false,'error'=>'Media not found.'],404);
    $user=current_user();
    if($_SERVER['REQUEST_METHOD']==='POST') {
        $user=api_user();api_post();
        if(!$media['allow_reviews'])json_response(['ok'=>false,'error'=>'Reviews are closed for this item.'],403);
        if(!rate_limit('reviews',30,3600))json_response(['ok'=>false,'error'=>'Too many requests. Try again later.'],429);
        $action=request_text('action',20);
        if($action==='delete') {
            db()->beginTransaction();
            $s=db()->prepare("UPDATE reviews SET status='hidden' WHERE media_id=? AND user_id=?");$s->execute([$id,$user['id']]);
            $s=db()->prepare('DELETE FROM ratings WHERE media_id=? AND user_id=?');$s->execute([$id,$user['id']]);
            db()->commit();
        } else {
            $title=request_text('title',150);$body=request_text('body',5000);$stars=request_id('rating');
            if(mb_strlen($body)<20 || $stars<1 || $stars>5)json_response(['ok'=>false,'error'=>'Write at least 20 characters and choose a rating from 1 to 5.'],422);
            db()->beginTransaction();
            $lock=db()->prepare('SELECT id FROM users WHERE id=? FOR UPDATE');$lock->execute([$user['id']]);
            $s=db()->prepare('SELECT id FROM reviews WHERE media_id=? AND user_id=? ORDER BY id LIMIT 1 FOR UPDATE');$s->execute([$id,$user['id']]);$review=$s->fetchColumn();
            $status=setting('review_moderation','1')==='1'?'pending':'approved';
            if($review){$s=db()->prepare('UPDATE reviews SET title=?,body=?,status=? WHERE id=?');$s->execute([$title?:'Listener review',$body,$status,$review]);}
            else{$s=db()->prepare('INSERT INTO reviews(media_id,user_id,title,body,status) VALUES(?,?,?,?,?)');$s->execute([$id,$user['id'],$title?:'Listener review',$body,$status]);}
            $s=db()->prepare('INSERT INTO ratings(media_id,user_id,stars) VALUES(?,?,?) ON DUPLICATE KEY UPDATE stars=VALUES(stars)');$s->execute([$id,$user['id'],$stars]);
            db()->commit();
            json_response(['ok'=>true,'status'=>$status,'message'=>$status==='pending'?'Review saved and awaiting approval.':'Review published.']);
        }
        json_response(['ok'=>true,'message'=>'Review and rating removed.']);
    }
    $s=db()->prepare("SELECT r.id,r.title,r.body,r.status,r.created_at,u.full_name author,rt.stars FROM reviews r JOIN users u ON u.id=r.user_id AND u.status='active' LEFT JOIN ratings rt ON rt.media_id=r.media_id AND rt.user_id=r.user_id WHERE r.media_id=? AND r.status='approved' ORDER BY r.created_at DESC LIMIT 100");$s->execute([$id]);$rows=$s->fetchAll();
    $mine=null;if($user){$s=db()->prepare('SELECT r.title,r.body,r.status,rt.stars FROM reviews r LEFT JOIN ratings rt ON rt.media_id=r.media_id AND rt.user_id=r.user_id WHERE r.media_id=? AND r.user_id=? ORDER BY r.id LIMIT 1');$s->execute([$id,$user['id']]);$mine=$s->fetch()?:null;}
    $s=db()->prepare('SELECT COUNT(*) count,COALESCE(ROUND(AVG(stars),1),0) average FROM ratings WHERE media_id=?');$s->execute([$id]);
    json_response(['ok'=>true,'reviews'=>$rows,'mine'=>$mine,'rating'=>$s->fetch(),'allow_reviews'=>(bool)$media['allow_reviews']]);
} catch(InvalidArgumentException $e){json_response(['ok'=>false,'error'=>$e->getMessage()],422);}
catch(Throwable $e){try{if(db()->inTransaction())db()->rollBack();}catch(Throwable $ignored){}error_log($e->getMessage());json_response(['ok'=>false,'error'=>'Could not save or load reviews. Please try again.'],500);}
