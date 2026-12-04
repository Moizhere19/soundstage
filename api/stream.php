<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/app.php';
try {
    if(!in_array($_SERVER['REQUEST_METHOD'],['GET','HEAD'],true)){header('Allow: GET, HEAD');http_response_code(405);exit;}
    $id=request_id('id',$_GET);
    $s=db()->prepare("SELECT file_path,media_type FROM media WHERE id=? AND status='published' AND deleted_at IS NULL");$s->execute([$id]);$row=$s->fetch();
    if(!$row||!$row['file_path']){http_response_code(404);exit('Media not found.');}
    $relative=safe_asset($row['file_path']);
    $root=realpath(dirname(__DIR__).'/assets');$file=$relative?realpath(dirname(__DIR__).'/'.$relative):false;
    $prefix=$root===false?'':rtrim(str_replace('\\','/',$root),'/').'/';
    if(!$file||!$prefix||!str_starts_with(strtolower(str_replace('\\','/',$file)),strtolower($prefix))||!is_file($file)){http_response_code(404);exit('Media not found.');}
    $types=['mp3'=>'audio/mpeg','m4a'=>'audio/mp4','wav'=>'audio/wav','mp4'=>'video/mp4','webm'=>'video/webm'];
    $ext=strtolower(pathinfo($file,PATHINFO_EXTENSION));
    if(!isset($types[$ext])){http_response_code(404);exit('Media not found.');}
    $size=filesize($file);if($size===false||$size<1){http_response_code(404);exit('Media not found.');}
    // Streaming must not hold the PHP session lock while other buttons use APIs.
    if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
    header('Content-Type: '.$types[$ext]);header('Accept-Ranges: bytes');header('Cache-Control: private, max-age=0, must-revalidate');
    header('Content-Disposition: inline; filename="media-'.$id.'.'.$ext.'"');
    $start=0;$end=$size-1;$partial=false;
    $range=$_SERVER['HTTP_RANGE']??'';
    if($range!==''&&$_SERVER['REQUEST_METHOD']==='GET'){
        if(!preg_match('/^bytes=(\d*)-(\d*)$/D',trim($range),$m)||($m[1]===''&&$m[2]==='')){http_response_code(416);header('Content-Range: bytes */'.$size);header('Content-Length: 0');exit;}
        if($m[1]===''){$suffix=(int)$m[2];if($suffix<1){http_response_code(416);header('Content-Range: bytes */'.$size);header('Content-Length: 0');exit;}$start=max(0,$size-$suffix);}
        else{$start=(int)$m[1];if($m[2]!=='')$end=min($end,(int)$m[2]);}
        if($start>=$size||$end<$start){http_response_code(416);header('Content-Range: bytes */'.$size);header('Content-Length: 0');exit;}
        $partial=true;
    }
    if($partial){http_response_code(206);header('Content-Range: bytes '.$start.'-'.$end.'/'.$size);}
    header('Content-Length: '.($end-$start+1));
    if($_SERVER['REQUEST_METHOD']==='HEAD')exit;
    $handle=fopen($file,'rb');if(!$handle){http_response_code(503);exit;}
    if($start>0)fseek($handle,$start);
    $remaining=$end-$start+1;
    while($remaining>0&&!feof($handle)&&!connection_aborted()){
        $chunk=fread($handle,min(65536,$remaining));if($chunk===false||$chunk==='')break;
        echo $chunk;$remaining-=strlen($chunk);
    }
    fclose($handle);
} catch(InvalidArgumentException $e){http_response_code(400);echo 'Invalid media request.';}
catch(Throwable $e){error_log('Media streaming failed: '.$e->getMessage());http_response_code(503);echo 'Media is temporarily unavailable.';}
