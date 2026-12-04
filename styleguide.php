<?php
/**
 * styleguide.php — edit this page's PHP and HTML here.
 * Shared header/footer live in includes/public-head.php and public-foot.php.
 */
declare(strict_types=1);

$page='styleguide';

$page_title='Styleguide';

require_once __DIR__.'/includes/public-init.php';

require __DIR__.'/includes/public-head.php';

?>
<main id="main">
<?php
    ?><section class="section">
<div class="container">
<span class="eyebrow">SOUNDSTAGE DESIGN</span>
<h1>Paper &amp; Vinyl</h1>
<p class="lead">Warm paper, expressive serif type, rust accents and controls that respond to your music.</p>
<div class="cluster" style="margin-top:24px">
<a class="btn btn-primary" href="music.php">Explore music</a>
<a class="btn btn-ghost" href="videos.php">Browse videos</a>
<a class="btn btn-soft" href="account.php">My account</a>
</div>
<section class="panel release-panel">
<h2>Keyboard controls</h2>
<p>Use Tab to move between controls, Enter or Space to activate buttons, arrow keys to change playback position or volume, and Escape to close the queue or mobile menu.</p>
</section>
</div>
</section><?php

?>
</main>
<?php require __DIR__.'/includes/public-foot.php';
 ?>
