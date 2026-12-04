<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="soundstage-controls" content="20261025-controls-v2">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="SoundStage — music and video streaming portal for SOUND Group.">
  <title><?=e($page_title)?> · <?=e(setting("site_name","SoundStage"))?></title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%238b5cf6'/%3E%3Cpath d='M9 20V12M13 23V9M17 18V14M21 22V10' stroke='%23140a24' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E">
  <link rel="stylesheet" href="<?=e(asset_url('assets/css/style.css'))?>">
  <script src="<?=e(asset_url('assets/js/main.js'))?>" defer></script>
  
  <link rel="stylesheet" href="<?=e(asset_url('assets/css/upgrade.css'))?>">
  <script src="<?=e(asset_url('assets/js/upgrade.js'))?>" defer></script>
  <link rel="stylesheet" href="<?=e(asset_url('assets/css/lavender-theme.css'))?>">
<link rel="stylesheet" href="<?=e(asset_url('assets/css/release.css'))?>"><script src="<?=e(asset_url('assets/js/release-public.js'))?>" defer></script>
<script src="<?=e(asset_url('assets/js/background.js'))?>" defer></script>
<link rel="stylesheet" href="<?=e(asset_url('assets/css/paper-vinyl.css'))?>">
<?php require __DIR__.'/theme-head.php'; ?>
</head>
<body class="has-player  paper-vinyl">
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="index.php" aria-label="SoundStage home"><span><?=e(setting('site_name','SOUND')==='SoundStage'?'SOUND':setting('site_name','SOUND'))?></span></a>
    <input class="nav-toggle" type="checkbox" id="nav-toggle" aria-label="Toggle navigation">
    <label class="nav-burger" for="nav-toggle" aria-label="Open menu"><svg class="icon icon-lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg></label>
    <nav class="main-nav" aria-label="Primary"><a href="index.php" class="<?=$page==='index'?'is-active':''?>" <?=$page==='index'?'aria-current="page"':''?>>Home</a><a href="music.php" class="<?=$page==='music'?'is-active':''?>" <?=$page==='music'?'aria-current="page"':''?>>Music</a><a href="videos.php" class="<?=$page==='videos'?'is-active':''?>" <?=$page==='videos'?'aria-current="page"':''?>>Videos</a><a href="artists.php" class="<?=$page==='artists'?'is-active':''?>" <?=$page==='artists'?'aria-current="page"':''?>>Artists</a><a href="albums.php" class="<?=$page==='albums'?'is-active':''?>" <?=$page==='albums'?'aria-current="page"':''?>>Albums</a><a href="genres.php" class="<?=$page==='genres'?'is-active':''?>" <?=$page==='genres'?'aria-current="page"':''?>>Genres</a></nav>
    <form class="header-search" role="search" action="search.php" method="get">
      <label class="sr-only" for="header-q">Search SoundStage</label>
      <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input id="header-q" name="q" type="search" placeholder="Search songs, artists, albums…" autocomplete="off">
    </form>
    <div class="header-actions"><?php require __DIR__.'/theme-switcher.php'; ?><?php if($viewer):?><a class="btn btn-quiet btn-sm" href="account.php"><?=e($viewer['full_name'])?></a><?php if(is_admin($viewer)):?><a class="btn btn-primary btn-sm" href="admin/index.php">Admin</a><?php endif?><?php else:?><a class="btn btn-quiet btn-sm" href="login.php">Log in</a><a class="btn btn-primary btn-sm" href="register.php">Sign up</a><?php endif?></div>
  </div>
</header>
