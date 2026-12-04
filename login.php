<?php
require_once __DIR__.'/includes/app.php';
if(current_user())redirect(APP_URL.'/account.php');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="SoundStage — music and video streaming portal for SOUND Group.">
  <title>Log in · SoundStage</title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%238b5cf6'/%3E%3Cpath d='M9 20V12M13 23V9M17 18V14M21 22V10' stroke='%23140a24' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E">
  <link rel="stylesheet" href="<?=e(asset_url('assets/css/style.css'))?>">
  <script src="<?=e(asset_url('assets/js/main.js'))?>" defer></script>
  
  <link rel="stylesheet" href="<?=e(asset_url('assets/css/upgrade.css'))?>">
  <script src="<?=e(asset_url('assets/js/upgrade.js'))?>" defer></script>
  <link rel="stylesheet" href="<?=e(asset_url('assets/css/lavender-theme.css'))?>">
<script src="<?=e(asset_url('assets/js/release-public.js'))?>" defer></script>
<link rel="stylesheet" href="<?=e(asset_url('assets/css/paper-vinyl.css'))?>"><?php require __DIR__.'/includes/theme-head.php'; ?>
</head>
<body class="auth-body paper-vinyl"><div class="auth-theme-switcher"><?php require __DIR__.'/includes/theme-switcher.php'; ?></div>
<div class="auth-wrap">
  <aside class="auth-aside">
    <a class="brand" href="index.php" aria-label="SoundStage home"><span><?=e(setting('site_name','SOUND')==='SoundStage'?'SOUND':setting('site_name','SOUND'))?></span></a>
    <div class="quote">
      <span class="eyebrow">Welcome back</span>
      <h2 style="margin-top:14px">Your music.<br>Your <span class="accent">library.</span></h2>
      <p>Pick up where you left off — your ratings, reviews and recently played tracks are waiting.</p>
      <ul class="auth-points">
        <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m20 6-11 11-5-5"/></svg> Rate and review every track</li>
        <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m20 6-11 11-5-5"/></svg> Save favourites to your account</li>
        <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m20 6-11 11-5-5"/></svg> Regional and English catalog</li>
      </ul>
    </div>
    <p style="position:relative;z-index:1;font-size:.74rem;color:var(--muted)">SoundStage · an eProject for SOUND Group</p>
  </aside>
  <main class="auth-main">
    <div class="auth-card">
      <a class="brand" href="index.php" aria-label="SoundStage home"><span><?=e(setting('site_name','SOUND')==='SoundStage'?'SOUND':setting('site_name','SOUND'))?></span></a>
      <h1>Log in</h1>
      <p class="auth-sub">Use your SoundStage account to continue.</p>
      <form class="auth-form" action="auth/login.php" method="post"><?=csrf_field()?>
        <div class="field">
          <label for="login-email">Email address</label>
          <input class="input" id="login-email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required>
        </div>
        <div class="field">
          <label for="login-password">Password</label>
          <input class="input" id="login-password" name="password" type="password" placeholder="••••••••" autocomplete="current-password" required>
        </div>
        <div class="spread">
          <label class="check"><input type="checkbox" name="remember"> Remember me</label>
          <a href="about.php#contact" style="font-size:.8rem;color:var(--accent)">Need help signing in?</a>
        </div>
        <button class="btn btn-primary btn-lg" type="submit" style="width:100%">Log in <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></button>
      </form>
      <p class="auth-alt">New to SoundStage? <a href="register.php">Create an account</a></p>
    </div>
  </main>
</div>
</body>
</html>
