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
  <title>Create account · SoundStage</title>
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
      <span class="eyebrow">Join SoundStage</span>
      <h2 style="margin-top:14px">One account.<br><span class="accent">Everything</span> in tune.</h2>
      <p>Create a free account to rate songs, write reviews and keep your favourites in one place.</p>
      <ul class="auth-points">
        <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m20 6-11 11-5-5"/></svg> No subscription, no ads</li>
        <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m20 6-11 11-5-5"/></svg> Works on desktop and mobile</li>
        <li><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m20 6-11 11-5-5"/></svg> Your account, ratings and reviews stay together</li>
      </ul>
    </div>
    <p style="position:relative;z-index:1;font-size:.74rem;color:var(--muted)">SoundStage · an eProject for SOUND Group</p>
  </aside>
  <main class="auth-main">
    <div class="auth-card">
      <a class="brand" href="index.php" aria-label="SoundStage home"><span><?=e(setting('site_name','SOUND')==='SoundStage'?'SOUND':setting('site_name','SOUND'))?></span></a>
      <h1>Create account</h1>
      <p class="auth-sub">Create your account to save favourites, rate releases and share reviews.</p>
      <form class="auth-form" action="auth/register.php" method="post"><?=csrf_field()?>
        <div class="field">
          <label for="reg-name">Full name <span class="req">*</span></label>
          <input class="input" id="reg-name" name="name" type="text" placeholder="Your full name" autocomplete="name" required>
        </div>
        <div class="field">
          <label for="reg-email">Email address <span class="req">*</span></label>
          <input class="input" id="reg-email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required>
        </div>
        <div class="field">
          <label for="reg-phone">Phone number <span class="req">*</span></label>
          <input class="input" id="reg-phone" name="phone" type="tel" placeholder="+92 300 1234567" autocomplete="tel" required>
        </div>
        <div class="field">
          <label for="reg-address">Address <span class="req">*</span></label>
          <textarea class="textarea" id="reg-address" name="address" placeholder="House, street, city" style="min-height:74px" autocomplete="street-address" required></textarea>
        </div>
        <div class="form-row">
          <div class="field">
            <label for="reg-password">Password <span class="req">*</span></label>
            <input class="input" id="reg-password" name="password" type="password" placeholder="Min. 12 characters" autocomplete="new-password" minlength="12" required>
          </div>
          <div class="field">
            <label for="reg-confirm">Confirm password <span class="req">*</span></label>
            <input class="input" id="reg-confirm" name="confirm" type="password" placeholder="Repeat password" autocomplete="new-password" minlength="12" required>
          </div>
        </div>
        <label class="check"><input type="checkbox" name="terms" required> I have read the <a href="privacy.php">privacy notice</a>.</label>
        <button class="btn btn-primary btn-lg" type="submit" style="width:100%">Create account <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></button>
      </form>
      <p class="auth-alt">Already have an account? <a href="login.php">Log in</a></p>
    </div>
  </main>
</div>
</body>
</html>
