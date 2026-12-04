<?php
/**
 * about.php — edit this page's PHP and HTML here.
 * Shared header/footer live in includes/public-head.php and public-foot.php.
 */
declare(strict_types=1);

$page='about';

$page_title='About SoundStage';

require_once __DIR__.'/includes/public-init.php';

require __DIR__.'/includes/public-head.php';

?>
<main id="main">
<?php
    ?><section class="section">
<div class="container">
<span class="eyebrow">SOUND GROUP</span>
<h1 style="margin:20px 0">A place to find your sound.</h1>
<p class="lead"><?=e(setting('site_description','Discover songs, artists, albums and videos across languages.'))?></p>
<section class="panel release-panel" id="contact">
<h2>Contact</h2><?php if($email=setting('contact_email')):?><a class="section-link" href="mailto:<?=e($email)?>"><?=e($email)?></a><?php else:?><p>Contact information will be available soon.</p><?php endif?></section>
<p>Signed-in favourites, account details, ratings and reviews are saved to your account. Listening position, volume and background-motion preferences stay on your device.</p>
</div>
</section><?php

?>
</main>
<?php require __DIR__.'/includes/public-foot.php';
 ?>
