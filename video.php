<?php
/**
 * video.php — edit this page's PHP and HTML here.
 * Shared header/footer live in includes/public-head.php and public-foot.php.
 */
declare(strict_types=1);

$page='video';

$page_title='Video';

require_once __DIR__.'/includes/public-init.php';

// Load the requested record and return a proper 404 when missing.
$detail=null;
$id=request_id('id',$_GET);
$rows=media_rows('video',['id'=>$id,'playable'=>1],1);
if(!$id||!$rows){
    http_response_code(404);
    $page_title='Item not found';
    $page='missing';
}else{
    $detail=$rows[0];
    $page_title=$detail['title'];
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

    $src=safe_asset($detail['file_path'])?'api/stream.php?id='.(int)$detail['id']:null;

    ?><section class="detail-hero">
<div class="container detail-grid">
<img class="media-art" src="<?=e(media_artwork($detail))?>" alt="" width="400" height="400">
<div>
<span class="eyebrow"><?=e(ucfirst($detail['media_type']))?></span>
<h1 class="detail-title" style="margin:20px 0"><?=e($detail['title'])?></h1>
<p class="detail-sub">
<a href="artist.php?id=<?=(int)$detail['artist_id']?>"><?=e($detail['artist'])?></a><?php if($detail['album_id']):?> · <a href="album.php?id=<?=(int)$detail['album_id']?>"><?=e($detail['album'])?></a><?php endif?></p>
<p class="detail-meta"><?=e(implode(' · ',array_filter([$detail['release_year'],$detail['genre'],$detail['language'],format_duration((int)$detail['duration_sec'])])))?></p>
<p class="lead" style="margin:20px 0"><?=nl2br(e($detail['description']??''))?></p><?php if($page==='song'&&$src):?><button class="btn btn-primary" type="button" data-detail-track data-track-art="<?=e(media_artwork($detail))?>" data-track-id="<?=(int)$detail['id']?>" data-track-title="<?=e($detail['title'])?>" data-track-artist="<?=e($detail['artist'])?>" data-track-src="<?=e($src)?>" data-track-duration="<?=e(format_duration((int)$detail['duration_sec']))?>">▶ Play now</button><?php endif?><button class="btn btn-ghost" type="button" data-like-id="<?=(int)$detail['id']?>" data-like="<?=e($detail['title'])?>">Save to favourites</button>
<button class="btn btn-ghost" type="button" data-share>Share</button>
</div>
</div>
</section>
<section class="section-sm">
<div class="container"><?php if($page==='video'&&$src):?><video controls playsinline preload="metadata" poster="<?=e(media_artwork($detail))?>" style="width:100%;border-radius:20px" src="<?=e($src)?>">
</video><?php endif?><section class="panel community-panel" data-community data-media-id="<?=(int)$detail['id']?>">
<h2>Ratings &amp; reviews</h2>
<p data-rating-summary class="text-muted">Loading reviews…</p>
<div data-live-reviews aria-live="polite">
</div><?php if($detail['allow_reviews']&&$viewer):?><form data-live-review method="post" action="api/reviews.php"><?=csrf_field()?><input type="hidden" name="media_id" value="<?=(int)$detail['id']?>">
<div class="field">
<label for="review-rating">Your rating</label>
<select class="select" id="review-rating" name="rating" required><?php for($i=5;$i>=1;$i--):?><option value="<?=$i?>"><?=$i?> stars</option><?php endfor?></select>
</div>
<div class="field">
<label for="review-title">Title</label>
<input class="input" id="review-title" name="title" maxlength="150">
</div>
<div class="field">
<label for="review-body">Your review</label>
<textarea class="textarea" id="review-body" name="body" required minlength="20" maxlength="5000">
</textarea>
</div>
<p data-review-state class="hint">
</p>
<button class="btn btn-primary" type="submit">Save review</button>
<button class="btn btn-ghost" type="button" data-remove-review hidden>Remove my review</button>
</form><?php elseif(!$viewer):?><p>
<a class="btn btn-ghost" href="login.html">Log in to rate and review</a>
</p><?php else:?><p>Reviews are closed for this release.</p><?php endif?></section>
</div>
</section><?php

}

?>
</main>
<?php require __DIR__.'/includes/public-foot.php';
 ?>
