<?php
/** Color theme switcher. Default is the existing Paper & Vinyl light theme. */
$theme_options = [
    'paper'    => ['label' => 'Light', 'sub' => 'Paper & Vinyl'],
    'dark'     => ['label' => 'Dark', 'sub' => 'Midnight'],
    'colorful' => ['label' => 'Colorful', 'sub' => 'Aurora Liquid'],
];
?>
<div class="theme-switcher" data-theme-switcher>
  <button class="theme-toggle" type="button" data-theme-toggle aria-haspopup="true" aria-expanded="false" aria-label="Change color theme">
    <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
    <span class="theme-label">Theme</span>
    <svg class="theme-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
  </button>
  <div class="theme-menu" role="menu" aria-label="Color theme">
    <?php foreach ($theme_options as $key => $option): ?>
      <button class="theme-option" type="button" role="menuitemradio" data-theme-option="<?= e($key) ?>" aria-checked="<?= $key === 'paper' ? 'true' : 'false' ?>">
        <span class="theme-swatch swatch-<?= e($key) ?>" aria-hidden="true"></span>
        <span><span class="theme-name"><?= e($option['label']) ?></span><span class="theme-sub"><?= e($option['sub']) ?></span></span>
        <svg class="theme-check icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m20 6-11 11-5-5"/></svg>
      </button>
    <?php endforeach; ?>
  </div>
</div>
