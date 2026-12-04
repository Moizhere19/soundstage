<?php
/**
 * privacy.php — edit this page's PHP and HTML here.
 * Shared header/footer live in includes/public-head.php and public-foot.php.
 */
declare(strict_types=1);

$page='privacy';

$page_title='Privacy';

require_once __DIR__.'/includes/public-init.php';

require __DIR__.'/includes/public-head.php';

?>
<main id="main">
<?php
    ?><section class="section">
<div class="container">
<h1>Privacy &amp; your account</h1>
<section class="panel release-panel">
<h2>Information you provide</h2>
<p>Your name, email, phone number and address are stored with your account. Passwords are stored as one-way hashes. Your approved reviews display your name and review text publicly; ratings are included in aggregate scores.</p>
</section>
<section class="panel release-panel">
<h2>Cookies and device storage</h2>
<p>A session cookie keeps you signed in and protects forms. Signed-in favourites are stored with your account and sync across devices. Listening position, volume and background-motion preferences are stored locally in your browser. Guest favourites remain on that device.</p>
</section>
<section class="panel release-panel">
<h2>Your choices</h2>
<p>You can update or remove your own review and rating on its release page. Clear your browser storage to remove device preferences. Contact the site administrator for corrections to account information or subscriber preferences.</p>
<a class="btn btn-ghost" href="about.php#contact">Contact</a>
</section>
</div>
</section><?php

?>
</main>
<?php require __DIR__.'/includes/public-foot.php';
 ?>
