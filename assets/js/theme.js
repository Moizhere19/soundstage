/* ============================================================
   SoundStage — theme switcher
   Default is Paper & Vinyl (light). Adds Dark and Colorful.
   ============================================================ */
(() => {
  'use strict';

  const KEY = 'soundstage.theme';
  const THEMES = ['paper', 'dark', 'colorful'];
  const LABELS = { paper: 'Light', dark: 'Dark', colorful: 'Colorful' };
  const root = document.documentElement;
  const sw = (selector) => Array.from(document.querySelectorAll(selector));

  function normalise(theme) {
    return THEMES.includes(theme) ? theme : 'paper';
  }

  function closeMenus() {
    sw('.theme-switcher.is-open').forEach((box) => {
      box.classList.remove('is-open');
      const toggle = box.querySelector('[data-theme-toggle]');
      if (toggle) toggle.setAttribute('aria-expanded', 'false');
    });
  }

  function apply(theme, persist = true) {
    const value = normalise(theme);
    root.dataset.theme = value;
    document.querySelectorAll('link[data-theme-colorful-css]').forEach((link) => {
      link.media = value === 'colorful' ? 'all' : 'not all';
    });
    if (persist) {
      try { localStorage.setItem(KEY, value); } catch (error) { /* private mode */ }
      try {
        const url = new URL(window.location.href);
        if (url.searchParams.has('theme')) {
          url.searchParams.delete('theme');
          window.history.replaceState(null, '', url);
        }
      } catch (error) { /* ignore */ }
    }

    document.querySelectorAll('[data-theme-option]').forEach((option) => {
      const active = option.dataset.themeOption === value;
      option.setAttribute('aria-checked', active ? 'true' : 'false');
      option.classList.toggle('is-current', active);
    });

    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
      toggle.setAttribute('aria-label', `Change color theme (current: ${LABELS[value]})`);
      toggle.setAttribute('title', `Theme: ${LABELS[value]}`);
    });

    const meta = document.querySelector('meta[name="theme-color"]');
    if (meta) {
      meta.setAttribute('content', value === 'dark' ? '#171411' : value === 'colorful' ? '#05030d' : '#f5ecd9');
    }

    document.dispatchEvent(new CustomEvent('soundstage:themechange', { detail: { theme: value } }));
  }

  function init() {
    let stored = 'paper';
    try { stored = localStorage.getItem(KEY) || 'paper'; } catch (error) { /* ignore */ }
    const queryTheme = new URLSearchParams(window.location.search).get('theme');
    if (THEMES.includes(queryTheme)) stored = queryTheme;
    apply(stored, false);

    document.addEventListener('click', (event) => {
      const toggle = event.target.closest('[data-theme-toggle]');
      if (toggle) {
        const box = toggle.closest('.theme-switcher');
        const isOpen = box && !box.classList.contains('is-open');
        closeMenus();
        if (box && isOpen) {
          box.classList.add('is-open');
          toggle.setAttribute('aria-expanded', 'true');
        }
        return;
      }

      const option = event.target.closest('[data-theme-option]');
      if (option) {
        const box = option.closest('.theme-switcher');
        const toggle = box ? box.querySelector('[data-theme-toggle]') : null;
        apply(option.dataset.themeOption, true);
        closeMenus();
        if (toggle) toggle.focus();
        return;
      }

      if (!event.target.closest('[data-theme-switcher]')) closeMenus();
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') closeMenus();
    });

    window.addEventListener('storage', (event) => {
      if (event.key === KEY) apply(event.newValue, false);
    });
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
