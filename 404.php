<?php
/**
 * 404.php — edit this page's PHP and HTML here.
 * Shared header/footer live in includes/public-head.php and public-foot.php.
 */
declare(strict_types=1);

$page='missing';

$page_title='Missing';

require_once __DIR__.'/includes/public-init.php';

http_response_code(404);

require __DIR__.'/includes/public-head.php';

?>
<main id="main">
<?php
    ?><section class="section">
<div class="container">
<h1>We could not find that release.</h1>
<p>It may have been removed or is not published yet.</p>
<a class="btn btn-primary" href="music.php">Explore music</a>
</div>
</section><?php
?>
</main>
<?php require __DIR__.'/includes/public-foot.php';
 ?>
