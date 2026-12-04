/* ============================================================
   SoundStage v3 — motion layer
   Scroll progress, cursor glow, 3D tilt and reveal animations.
   ============================================================ */
(() => {
  'use strict';

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(pointer: fine)').matches;
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

  document.body.classList.add('js-ready');
  window.requestAnimationFrame(() => document.body.classList.add('is-ready'));

  /* Scroll progress + sticky header state */
  const progress = document.createElement('div');
  progress.className = 'scroll-progress';
  progress.setAttribute('aria-hidden', 'true');
  document.body.appendChild(progress);

  const header = $('.site-header');
  let scrollFrame = 0;
  const onScroll = () => {
    if (scrollFrame) return;
    scrollFrame = window.requestAnimationFrame(() => {
      const max = document.documentElement.scrollHeight - window.innerHeight;
      const ratio = max > 0 ? window.scrollY / max : 0;
      progress.style.width = `${Math.min(100, Math.max(0, ratio * 100))}%`;
      if (header) header.classList.toggle('is-scrolled', window.scrollY > 18);
      scrollFrame = 0;
    });
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* Cursor glow */
  if (finePointer && !reduceMotion && !document.querySelector('link[href*="lavender-theme.css"]')) {
    const glow = document.createElement('div');
    glow.className = 'cursor-glow';
    glow.setAttribute('aria-hidden', 'true');
    document.body.appendChild(glow);
    let mx = window.innerWidth / 2;
    let my = window.innerHeight / 2;
    let cx = mx;
    let cy = my;
    window.addEventListener('pointermove', (event) => {
      mx = event.clientX;
      my = event.clientY;
    }, { passive: true });
    const loop = () => {
      cx += (mx - cx) * 0.12;
      cy += (my - cy) * 0.12;
      glow.style.transform = `translate(${cx}px, ${cy}px) translate(-50%, -50%)`;
      window.requestAnimationFrame(loop);
    };
    loop();
  }

  /* 3D tilt */
  if (finePointer && !reduceMotion && !document.querySelector('link[href*="lavender-theme.css"]')) {
    const selector = '.media-card, .video-card, .album-card, .artist-card, .hero-feature, .stat-card';
    const reset = (card) => {
      card.style.setProperty('--rx', '0deg');
      card.style.setProperty('--ry', '0deg');
      card.style.setProperty('--mx', '50%');
      card.style.setProperty('--my', '50%');
    };
    document.addEventListener('pointermove', (event) => {
      const card = event.target.closest(selector);
      if (!card) return;
      const rect = card.getBoundingClientRect();
      const px = (event.clientX - rect.left) / rect.width;
      const py = (event.clientY - rect.top) / rect.height;
      card.style.setProperty('--rx', `${((0.5 - py) * 9).toFixed(2)}deg`);
      card.style.setProperty('--ry', `${((px - 0.5) * 11).toFixed(2)}deg`);
      card.style.setProperty('--mx', `${(px * 100).toFixed(1)}%`);
      card.style.setProperty('--my', `${(py * 100).toFixed(1)}%`);
    }, { passive: true });
    document.addEventListener('pointerout', (event) => {
      const card = event.target.closest(selector);
      if (card && !card.contains(event.relatedTarget)) reset(card);
    }, { passive: true });
  }

  // Page content is always visible. Large sections must not depend on an
  // intersection threshold or an animation callback to become readable.
  $$('.reveal').forEach(el => el.classList.add('is-in'));
})();
