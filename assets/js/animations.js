/* ============================================================
   SoundStage — motion layer
   Progressive enhancement: IntersectionObserver reveals, scroll
   progress, header state, hero parallax, counters and cursor wash.
   ============================================================ */
(() => {
  'use strict';

  const root = document.documentElement;
  const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduced || !('IntersectionObserver' in window)) return;

  root.classList.add('ss-motion');

  const revealSelectors = [
    '.section-head',
    '.media-card',
    '.video-card',
    '.artist-card',
    '.album-card',
    '.genre-tile',
    '.panel',
    '.stat-card',
    '.form-card',
    '.auth-card',
    '.filter-bar',
    '.search-box-large',
    '.page-head',
    '.detail-hero > .container',
    '.profile-head',
    '.profile-stats',
    '.admin-page-head',
    '.footer-main > *',
    '.release-panel'
  ];

  const targets = [];
  const seen = new Set();
  revealSelectors.forEach((selector) => {
    document.querySelectorAll(selector).forEach((element) => {
      if (seen.has(element) || element.closest('.player-bar')) return;
      seen.add(element);
      element.classList.add('ss-reveal');
      const siblings = Array.from(element.parentElement ? element.parentElement.children : []);
      const index = Math.min(siblings.indexOf(element), 7);
      element.style.setProperty('--ss-delay', `${Math.max(0, index) * 55}ms`);
      targets.push(element);
    });
  });

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      const element = entry.target;
      element.classList.add('ss-in');
      window.setTimeout(() => element.classList.add('ss-done'), 1100);
      obs.unobserve(element);
    });
  }, { rootMargin: '0px 0px -4% 0px', threshold: 0.08 });

  targets.forEach((element) => observer.observe(element));

  // Scroll progress + header shrink.
  const progress = document.createElement('div');
  progress.className = 'ss-scroll-progress';
  progress.setAttribute('aria-hidden', 'true');
  const progressFill = document.createElement('i');
  progress.appendChild(progressFill);
  document.body.appendChild(progress);

  const header = document.querySelector('.site-header');
  const heroArt = document.querySelector('.paper-hero-art');
  let ticking = false;

  const updateScroll = () => {
    const top = window.scrollY || document.documentElement.scrollTop || 0;
    const max = document.documentElement.scrollHeight - window.innerHeight;
    progressFill.style.width = `${max > 0 ? Math.min(100, (top / max) * 100) : 0}%`;

    if (header) header.classList.toggle('is-scrolled', top > 18);

    if (heroArt && top < 900) {
      const shift = Math.min(top * 0.075, 52);
      heroArt.style.transform = '';
      heroArt.style.setProperty('--ss-hero-shift', `${shift.toFixed(2)}px`);
    } else if (heroArt) {
      heroArt.style.transform = '';
      heroArt.style.setProperty('--ss-hero-shift', '0px');
    }
    ticking = false;
  };

  const onScroll = () => {
    if (!ticking) {
      ticking = true;
      window.requestAnimationFrame(updateScroll);
    }
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll, { passive: true });
  updateScroll();

  // Animated admin counters.
  const counters = Array.from(document.querySelectorAll('.stat-card h2, .stat-card strong')).filter((element) => /\d/.test(element.textContent || ''));
  if (counters.length) {
    const countObserver = new IntersectionObserver((entries, obs) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const element = entry.target;
        const original = element.textContent || '';
        const match = original.match(/^(\D*)([\d,]+)(\D*)$/);
        if (!match) return;
        const target = Number(match[2].replace(/,/g, ''));
        if (!Number.isFinite(target) || target < 1) return;
        const started = performance.now();
        const duration = 850;
        const tick = (now) => {
          const progressValue = Math.min(1, (now - started) / duration);
          const eased = 1 - Math.pow(1 - progressValue, 3);
          const value = Math.round(target * eased);
          element.textContent = `${match[1]}${value.toLocaleString('en-US')}${match[3]}`;
          if (progressValue < 1) window.requestAnimationFrame(tick);
          else element.textContent = original;
        };
        window.requestAnimationFrame(tick);
        obs.unobserve(element);
      });
    }, { threshold: 0.4 });
    counters.forEach((counter) => countObserver.observe(counter));
  }

  // Cursor wash only on a fine pointer; CSS only shows it in Aurora.
  if (window.matchMedia && window.matchMedia('(pointer: fine)').matches) {
    const cursor = document.createElement('div');
    cursor.className = 'ss-cursor';
    cursor.setAttribute('aria-hidden', 'true');
    document.body.appendChild(cursor);
    let cursorFrame = 0;
    let cursorX = -400;
    let cursorY = -400;

    const paintCursor = () => {
      cursor.style.transform = `translate3d(${cursorX}px, ${cursorY}px, 0)`;
      cursorFrame = 0;
    };

    document.addEventListener('pointermove', (event) => {
      cursorX = event.clientX;
      cursorY = event.clientY;
      cursor.classList.add('is-active');
      if (!cursorFrame) cursorFrame = window.requestAnimationFrame(paintCursor);
    }, { passive: true });

    document.addEventListener('pointerleave', () => {
      cursor.classList.remove('is-active');
    });
  }
})();
