<?php
/**
 * artists.php — edit this page's PHP and HTML here.
 * Shared header/footer live in includes/public-head.php and public-foot.php.
 */
declare(strict_types=1);

$page='artists';

$page_title='Artists';

require_once __DIR__.'/includes/public-init.php';

require __DIR__.'/includes/public-head.php';

?>
<main id="main">
<?php
    ?><!-- ARTISTS PAGE: artist cards and links. -->
<section class="section">
<div class="container">
<h1><?=e($page_title)?></h1>
<div class="grid-5" style="margin-top:32px"><?php
    $table=$page;
$rows=db()->query("SELECT * FROM `$table` ORDER BY ".($page==='albums'?'title':'name'))->fetchAll();

    foreach($rows as $r):$label=$r['name']??$r['title'];
$href=$page==='genres'?'music.php?genre_id='.$r['id']:($page==='artists'?'artist':'album').'.php?id='.$r['id'];
?><a class="<?=$page==='artists'?'artist-card':'album-card'?>" href="<?=e($href)?>">
<img class="media-art" src="<?=e(($page==='genres'?artwork($r['image']??null):collection_artwork($r,$page==='artists'?'artist':'album')))?>" alt="" loading="lazy" width="400" height="400">
<h2 class="title" style="font-size:1.1rem"><?=e($label)?></h2><?php if($page==='albums'):?><p class="sub"><?=(int)$r['release_year']?></p><?php endif?></a><?php endforeach?></div>
</div>
</section><?php

?>
</main>
<?php require __DIR__.'/includes/public-foot.php';
 ?>
