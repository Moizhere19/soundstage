<?php
/**
 * index.php — edit this page's PHP and HTML here.
 * Shared header/footer live in includes/public-head.php and public-foot.php.
 */
declare(strict_types=1);

$page='index';

$page_title='A world of sound';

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
<main id="main" class="paper-home">
    <!-- HOME HERO: heading, photograph and real listening links. -->
    <section class="paper-hero">
        <img class="paper-hero-art" src="assets/img/demo-record.svg" alt="" width="1536" height="1024" fetchpriority="high" aria-hidden="true">
        <div class="container paper-hero-inner">
            <div class="paper-hero-copy">
                <span class="eyebrow">A more human way to listen</span>
                <h1>Music, made<br>personal.</h1>
                <p class="lead">Discover new sounds, deeper stories, and the artists who move you. From timeless classics to today's freshest releases — all in one place.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="music.php"><span aria-hidden="true">▶</span> Start listening</a>
                    <a class="section-link" href="videos.php">Watch videos →</a>
                </div>
                <p class="paper-caption"><?=(int)db()->query("SELECT COUNT(*) FROM media WHERE media_type='music' AND status='published' AND deleted_at IS NULL AND file_path IS NOT NULL AND file_path<>''")->fetchColumn()?> tracks. A world of feeling.</p>
            </div>
        </div>
    </section>

    <!-- NEW ADDITIONS: real published songs and existing player controls. -->
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div><h2>New additions</h2><p>Fresh tracks for your playlist</p></div>
                <a class="section-link" href="music.php">View all →</a>
            </div>
            <?php media_cards(media_rows('music',['playable'=>1],6)); ?>
        </div>
    </section>

    <!-- FEATURED ARTISTS: counts come from the actual catalogue. -->
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div><h2>Featured artists</h2><p>Voices that move the world</p></div>
                <a class="section-link" href="artists.php">View all →</a>
            </div>
            <div class="paper-artists">
                <?php foreach(db()->query("SELECT a.id,a.name,a.image,COUNT(m.id) releases FROM artists a JOIN media m ON m.artist_id=a.id AND m.deleted_at IS NULL AND m.status='published' AND m.file_path IS NOT NULL AND m.file_path<>'' GROUP BY a.id,a.name,a.image ORDER BY releases DESC,a.name LIMIT 7") as $artist): ?>
                    <a class="artist-card" href="artist.php?id=<?=(int)$artist['id']?>">
                        <img class="media-art" src="<?=e(collection_artwork($artist,'artist'))?>" alt="" loading="lazy" width="300" height="300">
                        <h3 class="title"><?=e($artist['name'])?></h3>
                        <p class="sub"><?=(int)$artist['releases']?> releases</p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- MOOD / GENRE LINKS: each opens a real filtered music page. -->
    <section class="section">
        <div class="container">
            <div class="section-head"><div><h2>Explore by mood or genre</h2><p>Find the sound for every you</p></div></div>
            <div class="genre-grid">
                <?php foreach(db()->query('SELECT id,name FROM genres ORDER BY id') as $genre): ?>
                    <a class="genre-tile" href="music.php?genre_id=<?=(int)$genre['id']?>"><?=e($genre['name'])?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- NEWSLETTER: existing PHP/MySQL subscription endpoint. -->
    <section class="paper-newsletter">
        <div>
            <span class="eyebrow">Stay in tune</span>
            <h2>More music for brighter days.</h2>
            <p>Get fresh releases and artist stories — straight to your inbox.</p>
        </div>
        <form class="newsletter" action="api/subscribe.php" method="post" aria-label="Music announcements">
            <?=csrf_field()?>
            <label class="sr-only" for="home-news-email">Your email address</label>
            <input id="home-news-email" name="email" type="email" placeholder="Your email address" required>
            <button class="btn btn-primary" type="submit">Subscribe</button>
        </form>
    </section>
</main>
<?php require __DIR__.'/includes/public-foot.php';
 ?>
