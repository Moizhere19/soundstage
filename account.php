<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/app.php';

$user = require_login();

$counts = db()->prepare(
    'SELECT
        (SELECT COUNT(*) FROM reviews WHERE user_id = :uid) AS review_count,
        (SELECT COUNT(*) FROM ratings WHERE user_id = :uid2) AS rating_count,
        (SELECT ROUND(AVG(stars), 1) FROM ratings WHERE user_id = :uid3) AS avg_given'
);
$counts->execute([':uid' => $user['id'], ':uid2' => $user['id'], ':uid3' => $user['id']]);
$stats = $counts->fetch() ?: ['review_count' => 0, 'rating_count' => 0, 'avg_given' => '—'];

$reviews = db()->prepare(
    'SELECT r.id, r.title, r.body, r.status, r.created_at,
            m.title AS media_title, m.media_type
     FROM reviews r
     JOIN media m ON m.id = r.media_id
     WHERE r.user_id = :uid
     ORDER BY r.created_at DESC
     LIMIT 20'
);
$reviews->execute([':uid' => $user['id']]);
$reviews = $reviews->fetchAll();

$ratings = db()->prepare(
    'SELECT ra.stars, ra.updated_at, m.title AS media_title, m.media_type
     FROM ratings ra
     JOIN media m ON m.id = ra.media_id
     WHERE ra.user_id = :uid
     ORDER BY ra.updated_at DESC
     LIMIT 20'
);
$ratings->execute([':uid' => $user['id']]);
$ratings = $ratings->fetchAll();

$saved=db()->prepare("SELECT m.id,m.title,m.media_type,a.name artist FROM favourites f JOIN media m ON m.id=f.media_id JOIN artists a ON a.id=m.artist_id WHERE f.user_id=? AND m.deleted_at IS NULL AND m.status='published' ORDER BY f.created_at DESC LIMIT 200");
$saved->execute([$user['id']]);$saved=$saved->fetchAll();
$roleClass = $user['role'] === 'admin' ? 'badge-accent' : ($user['role'] === 'editor' ? 'badge-warning' : 'badge-neutral');
$statusClass = $user['status'] === 'active' ? 'badge-success' : ($user['status'] === 'pending' ? 'badge-warning' : 'badge-danger');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My account · <?= e(APP_NAME) ?></title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%238b5cf6'/%3E%3Cpath d='M9 20V12M13 23V9M17 18V14M21 22V10' stroke='%23140a24' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E">
  <link rel="stylesheet" href="<?=e(asset_url('assets/css/style.css'))?>">
  <link rel="stylesheet" href="<?=e(asset_url('assets/css/admin.css'))?>">
  <link rel="stylesheet" href="<?=e(asset_url('assets/css/lavender-theme.css'))?>">
<script src="<?=e(asset_url('assets/js/main.js'))?>" defer></script><script src="<?=e(asset_url('assets/js/release-public.js'))?>" defer></script>
<link rel="stylesheet" href="<?=e(asset_url('assets/css/paper-vinyl.css'))?>"><?php require __DIR__.'/includes/theme-head.php'; ?>
</head>
<body class="paper-vinyl">
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.php" aria-label="SoundStage home"><span><?=e(setting('site_name','SOUND')==='SoundStage'?'SOUND':setting('site_name','SOUND'))?></span></a>
    <input class="nav-toggle" type="checkbox" id="nav-toggle" aria-label="Toggle navigation"><label class="nav-burger" for="nav-toggle" aria-label="Open menu">☰</label><nav class="main-nav" aria-label="Primary">
      <a href="index.php">Home</a>
      <a href="music.php">Music</a>
      <a href="videos.php">Videos</a>
      <a href="artists.php">Artists</a>
      <a href="albums.php">Albums</a>
      <a href="genres.php">Genres</a>
    </nav>
    <div class="header-actions"><?php require __DIR__.'/includes/theme-switcher.php'; ?>
      <a class="header-user" href="account.php">
        <span class="avatar cv1" style="--size:30px;font-size:.64rem"><?= e(initials($user['full_name'])) ?></span>
        <span><?= e($user['full_name']) ?></span>
      </a>
      <a class="btn btn-ghost btn-sm" href="auth/logout.php">Log out</a>
    </div>
  </div>
</header>

<main id="main">
<section class="container section-sm"><h2>My favourites</h2><div class="cluster" style="margin-top:20px"><?php foreach($saved as $item):?><a class="btn btn-ghost" href="<?=$item['media_type']==='music'?'song':'video'?>.php?id=<?=(int)$item['id']?>"><?=e($item['title'])?> · <?=e($item['artist'])?></a><?php endforeach?><?php if(!$saved):?><p class="text-muted">Save a release to find it here on any device.</p><?php endif?></div></section>
  <div class="profile-banner"></div>
  <div class="container">
    <div class="profile-head">
      <span class="avatar cv1" style="--size:124px;font-size:2rem"><?= e(initials($user['full_name'])) ?></span>
      <div class="profile-info">
        <h1><?= e($user['full_name']) ?></h1>
        <p><?= e($user['email']) ?> · Member since <?= e(date('F Y', strtotime($user['created_at']))) ?></p>
        <div class="badges">
          <span class="badge <?= e($roleClass) ?>"><?= e(ucfirst($user['role'])) ?></span>
          <span class="badge <?= e($statusClass) ?>"><?= e(ucfirst($user['status'])) ?></span>
        </div>
      </div>
      <div class="profile-actions">
        <?php if (is_admin($user)): ?>
          <a class="btn btn-ghost" href="admin/index.php">Admin console</a>
        <?php endif; ?>
        <a class="btn btn-primary" href="index.php">Browse music</a>
      </div>
    </div>

    <div class="profile-stats">
      <div><strong><?= (int) $stats['review_count'] ?></strong><span>Reviews</span></div>
      <div><strong><?= (int) $stats['rating_count'] ?></strong><span>Ratings</span></div>
      <div><strong><?= e((string) ($stats['avg_given'] ?? '—')) ?></strong><span>Avg. given</span></div>
      <div><strong><?= e(date('M Y', strtotime($user['created_at']))) ?></strong><span>Joined</span></div>
    </div>

    <div class="grid-2" style="margin-top:28px;align-items:start">
      <section class="panel">
        <div class="panel-head"><h2>Account details</h2></div>
        <div class="panel-body">
          <table class="simple-table">
            <tr><th>Name</th><td><?= e($user['full_name']) ?></td></tr>
            <tr><th>Email</th><td><?= e($user['email']) ?></td></tr>
            <tr><th>Phone</th><td><?= e($user['phone']) ?></td></tr>
            <tr><th>Address</th><td><?= e($user['address']) ?></td></tr>
            <tr><th>Role</th><td><?= e(ucfirst($user['role'])) ?></td></tr>
            <tr><th>Status</th><td><span class="badge <?= e($statusClass) ?>"><?= e(ucfirst($user['status'])) ?></span></td></tr>
          </table>
        </div>
      </section>

      <section class="panel">
        <div class="panel-head"><h2>Session</h2><span class="badge badge-success">Database connected</span></div>
        <div class="panel-body">
          <p class="text-muted" style="font-size:.84rem">Your account is active. Your ratings and reviews are saved to your account.</p>
          <div class="stack" style="margin-top:14px">
            
            
            <a class="btn btn-ghost btn-sm" href="auth/logout.php">Log out</a>
          </div>
        </div>
      </section>
    </div>

    <section class="panel" style="margin-top:18px">
      <div class="panel-head"><h2>My reviews</h2><span class="text-muted" style="font-size:.75rem"><?= count($reviews) ?> shown</span></div>
      <?php if (!$reviews): ?>
        <div class="panel-body"><p class="text-muted">No reviews yet. Open a song and post one from the review form.</p></div>
      <?php else: ?>
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th>Item</th><th>Review</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach ($reviews as $review): ?>
              <tr>
                <td><div class="cell-main"><div class="txt"><strong><?= e($review['media_title']) ?></strong><span><?= e(media_type_label($review['media_type'])) ?></span></div></div></td>
                <td><div class="txt"><strong><?= e($review['title']) ?></strong><span><?= e(mb_strimwidth($review['body'], 0, 90, '…')) ?></span></div></td>
                <td><span class="badge <?= $review['status'] === 'approved' ? 'badge-success' : ($review['status'] === 'pending' ? 'badge-warning' : 'badge-neutral') ?>"><?= e(ucfirst($review['status'])) ?></span></td>
                <td class="cell-muted"><?= e(date('d M Y', strtotime($review['created_at']))) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>

    <section class="panel" style="margin-top:18px;margin-bottom:40px">
      <div class="panel-head"><h2>My ratings</h2><span class="text-muted" style="font-size:.75rem"><?= count($ratings) ?> shown</span></div>
      <?php if (!$ratings): ?>
        <div class="panel-body"><p class="text-muted">No ratings yet.</p></div>
      <?php else: ?>
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th>Item</th><th>Type</th><th>Rating</th><th>Updated</th></tr></thead>
            <tbody>
            <?php foreach ($ratings as $rating): ?>
              <tr>
                <td><?= e($rating['media_title']) ?></td>
                <td class="cell-muted"><?= e(media_type_label($rating['media_type'])) ?></td>
                <td><span class="stars-mini" style="color:var(--warning)"><?= str_repeat('★', (int) $rating['stars']) ?></span></td>
                <td class="cell-muted"><?= e(date('d M Y', strtotime($rating['updated_at']))) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </div>
</main>

<footer class="site-footer">
  <div class="container footer-bottom" style="border-top:0">
    <span>© <?= date('Y') ?> <?= e(APP_NAME) ?> — an eProject for SOUND Group.</span>
    <div class="links"><a href="index.php">Home</a><a href="about.php">About</a></div>
  </div>
</footer>
</body>
</html>
