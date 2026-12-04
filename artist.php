<?php
/**
 * artist.php — edit this page's PHP and HTML here.
 * Shared header/footer live in includes/public-head.php and public-foot.php.
 */
declare(strict_types=1);

$page='artist';

$page_title='Artist';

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

// Load the requested record and return a proper 404 when missing.
$id=request_id('id',$_GET);
$stmt=db()->prepare('SELECT * FROM artists WHERE id=?');
$stmt->execute([$id]);
$taxonomy=$stmt->fetch();
if(!$taxonomy){
    http_response_code(404);
    $page='missing';
    $page_title='Item not found';
}else{
    $page_title=$taxonomy['name'];
}

require __DIR__.'/includes/public-head.php';

?>
<main id="main">
<?php
if($page==='missing') {

    ?><section class="section">
<div class="container">
<h1>We could not find that release.</h1>
<p>It may have been removed or is not published yet.</p>
<a class="btn btn-primary" href="music.php">Explore music</a>
</div>
</section><?php
}
 else {

    $rows=media_rows('',['playable'=>1,($page==='artist'?'artist_id':'album_id')=>(int)$taxonomy['id']],500);

    ?><section class="detail-hero">
<div class="container detail-grid">
<img class="media-art" src="<?=e(collection_artwork($taxonomy,$page))?>" alt="" width="400" height="400">
<div>
<span class="eyebrow"><?=ucfirst($page)?></span>
<h1 style="margin:20px 0"><?=e($page_title)?></h1>
<p class="lead"><?=e($taxonomy['bio']??'')?></p>
<p><?=count($rows)?> playable releases</p>
</div>
</div>
</section>
<section class="section">
<div class="container"><?php media_cards($rows);
    ?></div>
</section><?php

}

?>
</main>
<?php require __DIR__.'/includes/public-foot.php';
 ?>
