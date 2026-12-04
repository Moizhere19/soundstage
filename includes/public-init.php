<?php
declare(strict_types=1);
require_once __DIR__.'/app.php';
require_once __DIR__.'/page-artwork.php';
$viewer=current_user();
if(setting('maintenance','0')==='1'&&!is_admin($viewer)){http_response_code(503);header('Retry-After: 3600');exit('<!doctype html><html lang="en"><meta charset="utf-8"><title>SoundStage is taking a short break</title><h1>We will be back shortly.</h1><p>Please try again later.</p></html>');}
