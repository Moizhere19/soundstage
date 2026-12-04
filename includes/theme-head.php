<?php
/**
 * Apply the saved color theme before the body paints, then load the
 * theme palette and switcher behaviour.
 * Optional: set $theme_asset_base = '../' before including from /admin.
 */
$theme_asset_base = $theme_asset_base ?? '';
?>
<link rel="stylesheet" href="<?= e(asset_url($theme_asset_base . 'assets/css/themes.css')) ?>">
<link id="theme-colorful-css" data-theme-colorful-css rel="stylesheet" href="<?= e(asset_url($theme_asset_base . 'assets/css/aurora-liquid.css')) ?>" media="not all">
<link id="theme-colorful-admin-css" data-theme-colorful-css rel="stylesheet" href="<?= e(asset_url($theme_asset_base . 'assets/css/aurora-liquid-admin.css')) ?>" media="not all">
<link rel="stylesheet" href="<?= e(asset_url($theme_asset_base . 'assets/css/animations.css')) ?>">
<link rel="stylesheet" href="<?= e(asset_url($theme_asset_base . 'assets/css/motion-pack.css')) ?>">
<script src="<?= e(asset_url($theme_asset_base . 'assets/js/theme-init.js')) ?>"></script>
<script src="<?= e(asset_url($theme_asset_base . 'assets/js/theme.js')) ?>" defer></script>
<script src="<?= e(asset_url($theme_asset_base . 'assets/js/animations.js')) ?>" defer></script>
<script src="<?= e(asset_url($theme_asset_base . 'assets/js/motion-pack.js')) ?>" defer></script>
<meta name="theme-color" content="#f5ecd9">
