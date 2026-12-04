/* ============================================================
   SoundStage - AURORA MOTION PACK
   Heavy decorative motion for Paper, Midnight and Aurora.
   Everything is progressive enhancement and every effect is
   switched off for prefers-reduced-motion users.
   ============================================================ */
(() => {
  'use strict';

  const root = document.documentElement;
  const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce || !('IntersectionObserver' in window)) return;

  const body = document.body;
  const finePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;
  const isAdmin = () => body.classList.contains('admin-body');
  let started = false;
  let particles = null;
  let particleFrame = 0;

  function themePalette() {
    if (root.dataset.theme === 'paper') {
      return ['167, 71, 40', '189, 112, 75', '216, 172, 128'];
    }
    if (root.dataset.theme === 'dark') {
      return ['217, 119, 76', '239, 155, 112', '201, 163, 110'];
    }
    return ['34, 229, 255', '255, 46, 154', '170, 130, 255'];
  }

  /* ---------------------------------------------------------
     Intro curtain: first heavy-motion page load in this tab.
     --------------------------------------------------------- */
  function showIntro() {
    if (isAdmin()) return;
    const introKey = `soundstage.motion.intro.${root.dataset.theme || 'paper'}`;
    const themeName = root.dataset.theme === 'paper' ? 'Paper & Vinyl' : root.dataset.theme === 'dark' ? 'Midnight' : 'Aurora';
    const introTitle = root.dataset.theme === 'paper' ? 'Turn the page.' : root.dataset.theme === 'dark' ? 'After hours.' : 'Tune the light.';
    try {
      if (sessionStorage.getItem(introKey) === '1') return;
      sessionStorage.setItem(introKey, '1');
    } catch (error) { /* private mode */ }

    const intro = document.createElement('div');
    intro.className = 'ss-intro';
    intro.setAttribute('aria-hidden', 'true');
    intro.innerHTML = `
      <div class="ss-intro-stage">
        <div class="ss-intro-vinyl"></div>
        <div class="ss-intro-copy">
          <span class="ss-intro-kicker">SoundStage // ${themeName}</span>
          <strong>${introTitle}</strong>
          <div class="ss-intro-eq" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
        </div>
      </div>
      <div class="ss-intro-progress"><i></i></div>`;
    body.appendChild(intro);
    body.classList.add('ss-intro-open');

    window.setTimeout(() => intro.classList.add('is-out'), 1150);
    window.setTimeout(() => {
      intro.remove();
      body.classList.remove('ss-intro-open');
    }, 1700);
  }

  /* ---------------------------------------------------------
     Aurora sky: floating blobs + interactive particle canvas.
     --------------------------------------------------------- */
  function ensureSky() {
    if (!document.querySelector('.ss-aurora-bg')) {
      const sky = document.createElement('div');
      sky.className = 'ss-aurora-bg';
      sky.setAttribute('aria-hidden', 'true');
      sky.innerHTML = '<span class="ss-blob a"></span><span class="ss-blob b"></span><span class="ss-blob c"></span>';
      body.prepend(sky);
    }

    if (!document.querySelector('.ss-stars')) {
      const canvas = document.createElement('canvas');
      canvas.className = 'ss-stars';
      canvas.setAttribute('aria-hidden', 'true');
      body.appendChild(canvas);
      startParticles(canvas);
    }
  }

  function startParticles(canvas) {
    if (particles) return;
    const ctx = canvas.getContext('2d', { alpha: true });
    if (!ctx) return;

    const state = {
      canvas,
      ctx,
      width: 0,
      height: 0,
      dpr: 1,
      points: [],
      mouse: { x: -999, y: -999 }
    };
    particles = state;

    const count = () => {
      if (window.innerWidth < 600) return 24;
      if (window.innerWidth < 1100) return 42;
      return 76;
    };

    const rebuild = () => {
      state.dpr = Math.min(window.devicePixelRatio || 1, 1.6);
      state.width = window.innerWidth;
      state.height = window.innerHeight;
      canvas.width = Math.floor(state.width * state.dpr);
      canvas.height = Math.floor(state.height * state.dpr);
      canvas.style.width = `${state.width}px`;
      canvas.style.height = `${state.height}px`;
      state.ctx.setTransform(state.dpr, 0, 0, state.dpr, 0, 0);
      state.points = Array.from({ length: count() }, (_, index) => ({
        x: Math.random() * state.width,
        y: Math.random() * state.height,
        vx: (Math.random() - .5) * .24,
        vy: (Math.random() - .5) * .24,
        r: index % 7 === 0 ? 1.7 : Math.random() * 1.3 + .35,
        tone: index % 3
      }));
    };

    const draw = () => {
      particleFrame = 0;
      if (!particles || document.hidden) return;
      const { ctx: c, points: pts, width: w, height: h } = state;
      c.clearRect(0, 0, w, h);
      const colors = themePalette();

      for (const point of pts) {
        point.x += point.vx;
        point.y += point.vy;
        if (point.x < -20) point.x = w + 20;
        if (point.x > w + 20) point.x = -20;
        if (point.y < -20) point.y = h + 20;
        if (point.y > h + 20) point.y = -20;

        const dx = point.x - state.mouse.x;
        const dy = point.y - state.mouse.y;
        const dist = Math.hypot(dx, dy);
        if (dist < 130 && dist > 0) {
          const force = (130 - dist) / 130;
          point.x += (dx / dist) * force * 1.7;
          point.y += (dy / dist) * force * 1.7;
        }

        c.beginPath();
        const hue = colors[point.tone];
        c.fillStyle = `rgba(${hue}, ${point.r > 1 ? .72 : .38})`;
        c.shadowColor = `rgba(${hue}, .75)`;
        c.shadowBlur = point.r > 1 ? 10 : 4;
        c.arc(point.x, point.y, point.r, 0, Math.PI * 2);
        c.fill();
      }

      if (w > 700) {
        c.shadowBlur = 0;
        for (let i = 0; i < pts.length; i += 1) {
          for (let j = i + 1; j < pts.length; j += 1) {
            const dx = pts[i].x - pts[j].x;
            const dy = pts[i].y - pts[j].y;
            const dist = Math.hypot(dx, dy);
            if (dist < 112) {
              c.strokeStyle = `rgba(${colors[2]}, ${(1 - dist / 112) * .075})`;
              c.lineWidth = .6;
              c.beginPath();
              c.moveTo(pts[i].x, pts[i].y);
              c.lineTo(pts[j].x, pts[j].y);
              c.stroke();
            }
          }
        }
      }

      particleFrame = requestAnimationFrame(draw);
    };

    rebuild();
    particleFrame = requestAnimationFrame(draw);
    window.addEventListener('resize', rebuild, { passive: true });
    document.addEventListener('pointermove', (event) => {
      state.mouse.x = event.clientX;
      state.mouse.y = event.clientY;
    }, { passive: true });
    document.addEventListener('pointerleave', () => {
      state.mouse.x = -999;
      state.mouse.y = -999;
    }, { passive: true });
    document.addEventListener('visibilitychange', () => {
      if (!document.hidden && !particleFrame) particleFrame = requestAnimationFrame(draw);
    });
  }

  /* ---------------------------------------------------------
     Moving marquee below the public header.
     --------------------------------------------------------- */
  function ensureMarquee() {
    if (isAdmin()) return;
    const header = document.querySelector('.site-header');
    if (!header) return;
    const current = document.querySelector('.ss-marquee');
    if (current && current.dataset.ssTheme === root.dataset.theme) return;
    if (current) current.remove();
    const radio = root.dataset.theme === 'paper' ? 'Paper radio' : root.dataset.theme === 'dark' ? 'Midnight radio' : 'Aurora radio';
    const labels = ['New releases', '163 tracks', 'Regional + English', radio, 'Listen deeper'];
    const items = labels.map((label) => `<span class="ss-marquee-item">${label}</span>`).join('');
    const marquee = document.createElement('div');
    marquee.className = 'ss-marquee';
    marquee.dataset.ssTheme = root.dataset.theme || 'paper';
    marquee.setAttribute('aria-hidden', 'true');
    marquee.innerHTML = `<div class="ss-marquee-track">${items}${items}</div>`;
    header.insertAdjacentElement('afterend', marquee);
  }

  /* ---------------------------------------------------------
     Hero: grid, scanline, floating chips, split letters.
     --------------------------------------------------------- */
  function ensureHero() {
    const hero = document.querySelector('.paper-hero');
    if (!hero) return;

    if (!hero.querySelector('.ss-hero-grid')) {
      const grid = document.createElement('span');
      grid.className = 'ss-hero-grid';
      grid.setAttribute('aria-hidden', 'true');
      const scan = document.createElement('span');
      scan.className = 'ss-hero-scan';
      scan.setAttribute('aria-hidden', 'true');
      hero.append(grid, scan);
    }

    if (finePointer && window.innerWidth > 900 && !hero.querySelector('.ss-fx-chip')) {
      const chips = document.createElement('div');
      chips.className = 'ss-fx-chips';
      chips.setAttribute('aria-hidden', 'true');
      chips.innerHTML = `
        <div class="ss-fx-chip a"><span class="ss-fx-disc"></span><span class="ss-fx-copy"><b>Live sound</b><small>streaming right now</small></span><span class="ss-fx-eq"><i></i><i></i><i></i><i></i></span></div>
        <div class="ss-fx-chip b"><span class="ss-fx-disc"></span><span class="ss-fx-copy"><b>Sound in motion</b><small>new releases weekly</small></span><span class="ss-fx-eq"><i></i><i></i><i></i><i></i></span></div>`;
      hero.appendChild(chips);
    }

    const heading = hero.querySelector('.paper-hero-copy h1');
    if (heading && !heading.dataset.ssSplit) splitHeading(heading);

    if (!hero.dataset.ssPointer && finePointer) {
      hero.dataset.ssPointer = '1';
      const art = hero.querySelector('.paper-hero-art');
      if (art) {
        hero.addEventListener('pointermove', (event) => {
          const rect = hero.getBoundingClientRect();
          const x = (event.clientX - rect.left) / Math.max(rect.width, 1) - .5;
          const y = (event.clientY - rect.top) / Math.max(rect.height, 1) - .5;
          art.style.setProperty('--ss-hero-rx', `${(-y * 5).toFixed(2)}deg`);
          art.style.setProperty('--ss-hero-ry', `${(x * 7).toFixed(2)}deg`);
        }, { passive: true });
        hero.addEventListener('pointerleave', () => {
          art.style.setProperty('--ss-hero-rx', '0deg');
          art.style.setProperty('--ss-hero-ry', '0deg');
        });
      }
    }
  }

  function splitHeading(heading) {
    const accessibleLabel = heading.getAttribute('aria-label') || (heading.innerText || heading.textContent || '').replace(/\s+/g, ' ').trim();
    if (!accessibleLabel) return;
    let index = 0;
    const frag = document.createDocumentFragment();

    const makeWord = (word) => {
      const wordEl = document.createElement('span');
      wordEl.className = 'ss-word';
      [...word].forEach((char) => {
        const charEl = document.createElement('span');
        charEl.className = 'ss-char';
        charEl.textContent = char;
        charEl.style.setProperty('--ss-char-index', String(index));
        charEl.setAttribute('aria-hidden', 'true');
        wordEl.appendChild(charEl);
        index += 1;
      });
      return wordEl;
    };

    const walk = (node, target) => {
      if (node.nodeType === Node.TEXT_NODE) {
        const parts = (node.textContent || '').split(/(\s+)/);
        parts.forEach((part) => {
          if (!part) return;
          if (/^\s+$/.test(part)) {
            const space = document.createElement('span');
            space.className = 'ss-char-space';
            space.textContent = ' ';
            space.setAttribute('aria-hidden', 'true');
            target.appendChild(space);
          } else {
            target.appendChild(makeWord(part));
          }
        });
        return;
      }
      if (node.nodeType !== Node.ELEMENT_NODE) return;
      if (node.tagName === 'BR') {
        target.appendChild(document.createElement('br'));
        return;
      }
      const clone = node.cloneNode(false);
      Array.from(node.childNodes).forEach((child) => walk(child, clone));
      target.appendChild(clone);
    };

    Array.from(heading.childNodes).forEach((node) => walk(node, frag));
    heading.textContent = '';
    heading.appendChild(frag);
    heading.dataset.ssSplit = '1';
    heading.setAttribute('aria-label', accessibleLabel);
  }

  /* ---------------------------------------------------------
     3D tilt cards with a moving glare.
     --------------------------------------------------------- */
  function initTilt() {
    if (!finePointer) return;
    const selector = '.media-card, .artist-card, .album-card, .genre-tile, .stat-card, .auth-card, .release-panel';
    document.querySelectorAll(selector).forEach((card) => {
      if (card.dataset.ssTilt) return;
      card.dataset.ssTilt = '1';
      card.classList.add('ss-tilt');
      if (!card.querySelector(':scope > .ss-glare')) {
        const glare = document.createElement('span');
        glare.className = 'ss-glare';
        glare.setAttribute('aria-hidden', 'true');
        card.appendChild(glare);
      }
      card.addEventListener('pointermove', (event) => {
        const rect = card.getBoundingClientRect();
        const x = Math.max(0, Math.min(rect.width, event.clientX - rect.left));
        const y = Math.max(0, Math.min(rect.height, event.clientY - rect.top));
        const rx = ((.5 - y / Math.max(rect.height, 1)) * 7).toFixed(2);
        const ry = ((x / Math.max(rect.width, 1) - .5) * 9).toFixed(2);
        card.style.transform = `perspective(900px) rotateX(${rx}deg) rotateY(${ry}deg) translate3d(0, -6px, 0) scale(1.018)`;
        card.style.setProperty('--ss-gx', `${(x / Math.max(rect.width, 1) * 100).toFixed(1)}%`);
        card.style.setProperty('--ss-gy', `${(y / Math.max(rect.height, 1) * 100).toFixed(1)}%`);
      }, { passive: true });
      card.addEventListener('pointerleave', () => {
        card.style.transform = '';
        card.style.removeProperty('--ss-gx');
        card.style.removeProperty('--ss-gy');
      });
    });
  }

  function resetTilt() {
    document.querySelectorAll('.ss-tilt').forEach((card) => {
      card.style.transform = '';
      card.style.removeProperty('--ss-gx');
      card.style.removeProperty('--ss-gy');
    });
  }

  /* ---------------------------------------------------------
     Magnetic buttons and links.
     --------------------------------------------------------- */
  function initMagnetic() {
    if (!finePointer) return;
    document.querySelectorAll('.btn, .section-link, .play-fab, .theme-toggle').forEach((item) => {
      if (item.dataset.ssMagnetic) return;
      item.dataset.ssMagnetic = '1';
      item.classList.add('ss-magnetic');
      item.addEventListener('pointermove', (event) => {
        const rect = item.getBoundingClientRect();
        const dx = (event.clientX - rect.left - rect.width / 2) * .11;
        const dy = (event.clientY - rect.top - rect.height / 2) * .16;
        item.style.transform = `translate3d(${dx.toFixed(2)}px, ${dy.toFixed(2)}px, 0)`;
      }, { passive: true });
      item.addEventListener('pointerleave', () => {
        item.style.transform = '';
      });
    });
  }

  /* ---------------------------------------------------------
     Click ripples + play sparks.
     --------------------------------------------------------- */
  function initClicks() {
    document.addEventListener('click', (event) => {
      const target = event.target.closest('.btn, .play-fab, .section-link');
      if (target) {
        const rect = target.getBoundingClientRect();
        const ripple = document.createElement('span');
        ripple.className = 'ss-ripple';
        ripple.setAttribute('aria-hidden', 'true');
        ripple.style.left = `${event.clientX - rect.left}px`;
        ripple.style.top = `${event.clientY - rect.top}px`;
        target.appendChild(ripple);
        window.setTimeout(() => ripple.remove(), 700);
      }

      const play = event.target.closest('.play-fab, [data-player-toggle]');
      if (!play) return;
      const rect = play.getBoundingClientRect();
      const cx = rect.left + rect.width / 2;
      const cy = rect.top + rect.height / 2;
      for (let i = 0; i < 10; i += 1) {
        const spark = document.createElement('span');
        spark.className = 'ss-spark';
        spark.setAttribute('aria-hidden', 'true');
        spark.style.left = `${cx}px`;
        spark.style.top = `${cy}px`;
        spark.style.background = i % 2 ? 'var(--ss-c)' : 'var(--ss-a)';
        spark.style.color = spark.style.background;
        spark.style.setProperty('--dx', `${(Math.random() - .5) * 150}px`);
        spark.style.setProperty('--dy', `${(Math.random() - .5) * 120}px`);
        document.body.appendChild(spark);
        window.setTimeout(() => spark.remove(), 750);
      }
    });
  }

  /* ---------------------------------------------------------
     Two-part custom cursor.
     --------------------------------------------------------- */
  function initCursor() {
    if (!finePointer || window.innerWidth < 700) return;
    const ring = document.createElement('div');
    const dot = document.createElement('div');
    ring.className = 'ss-cursor-ring';
    dot.className = 'ss-cursor-dot';
    ring.setAttribute('aria-hidden', 'true');
    dot.setAttribute('aria-hidden', 'true');
    body.append(ring, dot);

    let x = -100;
    let y = -100;
    let ringX = x;
    let ringY = y;
    let frame = 0;
    const paint = () => {
      ringX += (x - ringX) * .18;
      ringY += (y - ringY) * .18;
      ring.style.transform = `translate3d(${ringX}px, ${ringY}px, 0)`;
      dot.style.transform = `translate3d(${x}px, ${y}px, 0)`;
      frame = requestAnimationFrame(paint);
    };

    document.addEventListener('pointermove', (event) => {
      x = event.clientX;
      y = event.clientY;
      ring.style.opacity = '1';
      dot.style.opacity = '1';
      if (!frame) frame = requestAnimationFrame(paint);
    }, { passive: true });
    document.addEventListener('pointerleave', () => {
      ring.style.opacity = '0';
      dot.style.opacity = '0';
    });
    document.addEventListener('pointerenter', () => {
      ring.style.opacity = '';
      dot.style.opacity = '';
    });
  }

  /* ---------------------------------------------------------
     Player equalizer.
     --------------------------------------------------------- */
  function initPlayerEq() {
    const info = document.querySelector('.player-track .info');
    if (!info || info.querySelector('.ss-player-eq')) return;
    const eq = document.createElement('span');
    eq.className = 'ss-player-eq';
    eq.setAttribute('aria-hidden', 'true');
    eq.innerHTML = '<i></i><i></i><i></i><i></i>';
    info.appendChild(eq);
  }

  /* ---------------------------------------------------------
     Admin grid + vinyl discs in media cards.
     --------------------------------------------------------- */
  function initAdmin() {
    if (!isAdmin() || document.querySelector('.ss-admin-grid')) return;
    const grid = document.createElement('div');
    grid.className = 'ss-admin-grid';
    grid.setAttribute('aria-hidden', 'true');
    body.prepend(grid);
  }

  function initVinyl() {
    document.querySelectorAll('.media-card').forEach((card) => {
      if (card.querySelector('.ss-vinyl')) return;
      const disc = document.createElement('span');
      disc.className = 'ss-vinyl';
      disc.setAttribute('aria-hidden', 'true');
      card.appendChild(disc);
    });
  }

  /* ---------------------------------------------------------
     Boot / theme changes.
     --------------------------------------------------------- */
  function refresh() {
    const heroArt = document.querySelector('.paper-hero-art');
    if (heroArt) heroArt.style.transform = '';
    ensureSky();
    ensureMarquee();
    ensureHero();
    initAdmin();
    initTilt();
    initMagnetic();
    initPlayerEq();
    initVinyl();
  }

  function boot() {
    if (started) return;
    started = true;
    showIntro();
    refresh();
    initClicks();
    initCursor();
    document.addEventListener('soundstage:themechange', refresh);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
  } else {
    boot();
  }
})();
