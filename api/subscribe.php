<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/app.php';
require_once __DIR__.'/../mailer/bootstrap.php';
try {
    api_post();if(!rate_limit('subscribe',10,3600))json_response(['ok'=>false,'error'=>'Please try again later.'],429);
    $email=strtolower(request_text('email',150));if(!filter_var($email,FILTER_VALIDATE_EMAIL))json_response(['ok'=>false,'error'=>'Enter a valid email.'],422);
    $s=db()->prepare("INSERT INTO subscriptions(email) VALUES(?) ON DUPLICATE KEY UPDATE status='subscribed'");$s->execute([$email]);
    if($s->rowCount()>0 && soundstage_mail_configured()){
        $site=e(setting('site_name','SoundStage'));
        $html='<div style="font-family:Segoe UI,Arial,sans-serif;background:#05030d;color:#f6f1ff;padding:32px;border-radius:18px">'
            .'<p style="color:#22e5ff;font-size:12px;letter-spacing:2px;text-transform:uppercase">'.$site.'</p>'
            .'<h1 style="margin:0 0 12px;font-size:28px">You are on the list.</h1>'
            .'<p style="color:#d6cbf0;line-height:1.6">Thanks for joining '.$site.'. We will send new releases, artist stories and listening notes to this address.</p>'
            .'<p style="color:#9d8fc2;font-size:12px;margin-top:24px">You received this because this address subscribed on '.$site.'.</p></div>';
        soundstage_send_mail($email,'Welcome to '.setting('site_name','SoundStage'),$html);
    }
    json_response(['ok'=>true,'message'=>'Your interest has been saved. Email announcements will begin when available.']);
} catch(Throwable $e){error_log($e->getMessage());json_response(['ok'=>false,'error'=>'Could not save your request.'],500);}
