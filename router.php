<?php
// PHP's development server ignores .htaccess; enforce the same private paths here.
declare(strict_types=1);
$path=rawurldecode(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)?:'/');
if($path==='/router.php'||str_starts_with($path,'/admin/_')){http_response_code(404);exit('Not found.');}
if(str_contains($path,'..') || str_contains($path,"\0") || preg_match('~^/(config|includes|database|tools|docs)(/|$)|(^|/)\.|\.(sql|rar|zip|log|bak|md|ini|toml|json|py)$~i',$path)) {http_response_code(404);exit('Not found.');}
if(preg_match('~^/assets/uploads/.*\.(php\d*|phtml|phar|cgi|pl|py|sh|shtml|html|htm|js|svg)$~i',$path)){http_response_code(404);exit('Not found.');}
if($path==='/'){$path='/index.php';}
if(preg_match('~^/(admin/)?(index|music|videos|song|video|artists|artist|albums|album|genres|search|about|login|register|styleguide|404|song-form|video-form|taxonomy|users|reviews|settings)\.html$~',$path,$m)){
    $target='/'.($m[1]??'').$m[2].'.php';
    header('Location: '.$target.(isset($_SERVER['QUERY_STRING'])&&$_SERVER['QUERY_STRING']!==''?'?'.$_SERVER['QUERY_STRING']:''),true,302);exit;
}
if($path==='/profile.html'){header('Location: /account.php',true,302);exit;}
$file=__DIR__.$path;
if(!is_file($file)){http_response_code(404);require __DIR__.'/404.php';exit;}
if(strtolower(pathinfo($file,PATHINFO_EXTENSION))==='php'){
    $_SERVER['SCRIPT_NAME']=$path;$_SERVER['SCRIPT_FILENAME']=$file;require $file;return true;
}
return false;
