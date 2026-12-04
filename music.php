<?php
/**
 * music.php — edit this page's PHP and HTML here.
 * Shared header/footer live in includes/public-head.php and public-foot.php.
 */
declare(strict_types=1);

$page='music';

$page_title='Music';

require_once __DIR__.'/includes/public-init.php';

// Song/video cards on THIS page. Edit the markup below to change this page only.
function media_cards(array $rows):void{

    if(!$rows){
        echo '<p class="live-empty">Nothing here yet. Check back for new releases.</p>';
        return;
        }

    echo '<div class="grid-5">';
    foreach($rows as $r){
        $detail=$r['media_type']==='music'?'song':'video';
        $src=safe_asset($r['file_path'])?'api/stream.php?id='.(int)$r['id']:null;
        ?><article class="media-card">
<a href="<?=$detail?>.php?id=<?=(int)$r['id']?>">
<img class="media-art" src="<?=e(media_artwork($r))?>" alt="" loading="lazy" width="400" height="400">
<h3 class="title"><?=e($r['title'])?></h3>
</a>
<p class="sub">
<a href="artist.php?id=<?=(int)$r['artist_id']?>"><?=e($r['artist'])?></a>
</p>
<div class="meta">
<span><?=e($r['genre']??$r['language'])?></span>
<span><?=$r['rating_count']?'★ '.e((string)$r['rating']):'New'?></span>
</div><?php if($detail==='song'&&$src):?><button class="play-fab" type="button" aria-label="Play <?=e($r['title'])?>" data-track-art="<?=e(media_artwork($r))?>" data-track-id="<?=(int)$r['id']?>" data-track-title="<?=e($r['title'])?>" data-track-artist="<?=e($r['artist'])?>" data-track-src="<?=e($src)?>" data-track-duration="<?=e(format_duration((int)$r['duration_sec']))?>">▶</button><?php endif?></article><?php }
    echo '</div>';

}

require __DIR__.'/includes/public-head.php';

?>
<main id="main">
<?php
    $filters=['playable'=>1];
$q=request_text('q',180,$_GET);
$filters['q']=$q;

    foreach(['genre_id','language_id','artist_id','album_id'] as $key)$filters[$key]=request_id($key,$_GET);

    $rows=media_rows('music',$filters,500);

    ?><!-- MUSIC PAGE: search/filter form and song list. -->
<section class="section">
<div class="container">
<span class="eyebrow">YOUR MOMENT, YOUR SOUND</span>
<h1 style="margin:20px 0"><?=e($page_title)?></h1>
<form class="catalogue-toolbar" method="get">
<label class="sr-only" for="catalogue-q">Search music and videos</label>
<input class="input" id="catalogue-q" name="q" type="search" value="<?=e($q)?>" placeholder="Songs, artists or albums"><?php foreach(['genre_id'=>'genres','language_id'=>'languages'] as $key=>$table):?><select class="select" name="<?=$key?>" aria-label="<?=e(ucfirst($table))?>">
<option value="">All <?=e($table)?></option><?php foreach(db()->query("SELECT id,name FROM `$table` ORDER BY name") as $opt):?><option value="<?=(int)$opt['id']?>" <?=$filters[$key]==$opt['id']?'selected':''?>><?=e($opt['name'])?></option><?php endforeach?></select><?php endforeach?><button class="btn btn-primary" type="submit">Find your sound</button>
<a class="btn btn-ghost" href="<?=$page?>.php">Reset</a>
</form>
<p class="text-muted" role="status" style="margin-bottom:24px"><?=count($rows)?> results<?=$q!==''?' for “'.e($q).'”':''?></p><?php media_cards($rows);
?></div>
</section><?php

?>
</main>
<?php require __DIR__.'/includes/public-foot.php';
 ?>
