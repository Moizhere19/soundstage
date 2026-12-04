/* ============================================================
   SoundStage — public interactions
   Vanilla JS, no dependencies.
   ============================================================ */
(() => {
  'use strict';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const store = {
    get(key, fallback) {
      try {
        const raw = localStorage.getItem(key);
        return raw === null ? fallback : JSON.parse(raw);
      } catch (err) { return fallback; }
    },
    set(key, value) {
      try { localStorage.setItem(key, JSON.stringify(value)); } catch (err) { /* ignore */ }
    }
  };

  const ICONS = {
    check: '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m20 6-11 11-5-5"/></svg>',
    alert: '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>',
    pause: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6 4h4v16H6zm8 0h4v16h-4z"/></svg>',
    loading: '<svg class="icon" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="3" stroke-dasharray="32 20"/></svg>',
    play: '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5v15l13-7.5z" fill="currentColor"/></svg>'
  };

  const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[char]));

  function toast(message, type = 'success') {
    let stack = $('.toast-stack');
    if (!stack) {
      stack = document.createElement('div');
      stack.className = 'toast-stack';
      stack.setAttribute('role', 'status');
      stack.setAttribute('aria-live', 'polite');
      document.body.appendChild(stack);
    }
    const item = document.createElement('div');
    item.className = 'toast' + (type === 'error' ? ' is-error' : '');
    item.innerHTML = (type === 'error' ? ICONS.alert : ICONS.check) + '<span></span>';
    item.querySelector('span').textContent = message;
    stack.appendChild(item);
    window.setTimeout(() => {
      item.style.opacity = '0';
      item.style.transform = 'translateY(6px)';
      window.setTimeout(() => item.remove(), 220);
    }, 3200);
  }

  window.SS = { toast, $, $$, store };

  /* ------------------------------------------------------------
     Mobile navigation — keep aria state in sync with the CSS toggle
     ------------------------------------------------------------ */
  function initNav() {
    const toggle = $('#nav-toggle');
    const burger = $('.nav-burger');
    if (!toggle || !burger) return;
    burger.tabIndex = 0;
    burger.setAttribute('role', 'button');
    burger.addEventListener('keydown', event => { if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); toggle.checked = !toggle.checked; sync(); } });
    const sync = () => burger.setAttribute('aria-expanded', String(toggle.checked));
    sync();
    toggle.addEventListener('change', sync);
    $$('.main-nav a').forEach((link) => {
      link.addEventListener('click', () => { toggle.checked = false; sync(); });
    });
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape' && toggle.checked) { toggle.checked = false; sync(); burger.focus(); }
    });
  }

  /* ------------------------------------------------------------
     Password visibility
     ------------------------------------------------------------ */
  function initPasswords() {
    $$('input[type="password"]').forEach((input) => {
      if (input.dataset.passwordReady) return;
      input.dataset.passwordReady = '1';
      const wrap = document.createElement('div');
      wrap.className = 'password-wrap';
      input.parentNode.insertBefore(wrap, input);
      wrap.appendChild(input);
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'password-toggle';
      btn.setAttribute('aria-label', 'Show password');
      btn.innerHTML = '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
      wrap.appendChild(btn);
      btn.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        btn.classList.toggle('is-active', show);
      });
    });
  }

  /* ------------------------------------------------------------
     Persistent audio player
     ------------------------------------------------------------ */
  const TRACK_KEY = 'soundstage.player.v1';
  const LIKE_KEY = 'soundstage.likes.v1';
  const trackKey = track => track.id ? `id:${track.id}` : (track.src || `${track.title}|${track.artist || ''}`);
  const favouriteKey = track => track.id ? `id:${track.id}` : track.title;
  const readLikes = () => { const value=store.get(LIKE_KEY, []); return new Set(Array.isArray(value)?value:[]); };
  const buttonTrack = button => ({id:Number(button.dataset.trackId)||0,title:button.dataset.trackTitle,artist:button.dataset.trackArtist||'',duration:parseDuration(button.dataset.trackDuration),src:button.dataset.trackSrc||'',art:button.dataset.trackArt||'',cv:3,initials:initialsOf(button.dataset.trackTitle)});

  const DEFAULT_TRACKS = [{title:'Choose a song',artist:'SoundStage',duration:0,cv:3,initials:'SS'}];

  function parseDuration(text) {
    const parts = String(text || '0:00').split(':').map(Number);
    return parts.length === 2 ? parts[0] * 60 + parts[1] : (parts[0] || 0);
  }

  function formatTime(seconds) {
    const s = Math.max(0, Math.floor(seconds));
    return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`;
  }

  function initialsOf(title) {
    const words = String(title).replace(/&/g, ' & ').split(/\s+/).filter(Boolean);
    return words.length > 1 ? (words[0][0] + words[1][0]).toUpperCase() : String(title).slice(0, 2).toUpperCase();
  }

  function initPlayer() {
    const bar = $('[data-player]');
    if (!bar) return;

    const available = $$('[data-track-title]').map(buttonTrack);
    const tracks = available.length ? Array.from(new Map(available.map(track=>[trackKey(track),track])).values()) : DEFAULT_TRACKS.slice();
    const els = {
      cover: $('[data-player-cover]', bar),
      title: $('[data-player-title]', bar),
      artist: $('[data-player-artist]', bar),
      current: $('[data-player-current]', bar),
      duration: $('[data-player-duration]', bar),
      fill: $('[data-player-fill]', bar),
      toggle: $('[data-player-toggle]', bar),
      prev: $('[data-player-prev]', bar),
      next: $('[data-player-next]', bar),
      like: $('[data-player-like]', bar),
      mute: $('[data-player-mute]', bar),
      volume: $('[data-volume-fill]', bar),
      audio: $('[data-audio]', bar),
      seek: $('[data-player-seek]',bar),
      volumeRange: $('[data-volume-range]',bar),
      volumeValue: $('[data-volume-value]',bar)
    };

    const saved = store.get(TRACK_KEY, null);
    let index = 0;
    let progress = 0;
    if (saved?.track?.title) {
      const found = tracks.findIndex((item) => trackKey(item) === trackKey(saved.track) || (!saved.track.id && item.src && item.src === saved.track.src));
      if (found >= 0) tracks[found] = { ...saved.track, ...tracks[found] };
      else { tracks.push(saved.track); index = tracks.length - 1; }
      if (found >= 0) index = found;
      progress = Math.min(Math.max(0, Number(saved.progress) || 0), tracks[index].duration || 0);
    } else if (Number.isInteger(saved?.index) && saved.index >= 0 && saved.index < tracks.length) {
      index = saved.index;
      progress = typeof saved?.progress === 'number' ? Math.min(saved.progress, tracks[index].duration) : 0;
    }

    let playing = false;
    let loading = false;
    let timer = null;
    const preferences=store.get('soundstage.audio.preferences',{});
    let volumeLevel=Number.isFinite(Number(preferences?.volume))?Math.max(0,Math.min(1,Number(preferences.volume))):0.7;
    let lastNonZero=volumeLevel>0?volumeLevel:0.7;
    let muted = Boolean(preferences?.muted);
    let audioMode = false;
    let pendingSeek = null;
    let seekDragging = false;
    let lastPersist = 0;
    let liked = readLikes();

    function current() { return tracks[index]; }

    function totalDuration() {
      const live = audioMode && els.audio && Number.isFinite(els.audio.duration) ? els.audio.duration : 0;
      return live || current().duration || 0;
    }

    function paintLikes() {
      liked = readLikes();
      const on = liked.has(favouriteKey(current()));
      if (els.like) {
        els.like.classList.toggle('is-liked', on);
        els.like.setAttribute('aria-pressed', String(on));
        els.like.setAttribute('aria-label', on ? 'Remove from favourites' : 'Save to favourites');
      }
    }

    function paint() {
      const track = current();
      const total = Math.max(1, totalDuration());
      if(els.toggle)els.toggle.disabled=!track.src&&!track.id; if(els.like)els.like.disabled=!track.src&&!track.id;
      if (els.title) els.title.textContent = track.title;
      if (els.artist) els.artist.textContent = track.artist;
      if (els.cover) {
        els.cover.className = `cover cv${track.cv || 1}`;
        const art=String(track.art||'');const safeArt=art.startsWith('assets/')&&!art.includes('..');
        const renderKey=trackKey(track)+'|'+art;
        if(els.cover.dataset.renderKey!==renderKey){els.cover.dataset.renderKey=renderKey;els.cover.innerHTML=safeArt?`<img src="${escapeHtml(art)}" alt="">`:`<span class="initials">${escapeHtml(track.initials || initialsOf(track.title))}</span>`;}
      }
      if (els.current) els.current.textContent = formatTime(progress);
      if (els.duration) els.duration.textContent = formatTime(total);
      const seekBar=$('.player-center .timeline .bar',bar); if(seekBar){seekBar.setAttribute('aria-valuemax',String(Math.round(total)));seekBar.setAttribute('aria-valuenow',String(Math.round(progress)));seekBar.setAttribute('aria-valuetext',`${formatTime(progress)} of ${formatTime(total)}`);}
      if(els.seek){els.seek.max=String(total);if(!seekDragging)els.seek.value=String(Math.min(progress,total));els.seek.disabled=!track.src&&!track.id;els.seek.style.setProperty('--range-progress',`${Math.min(100,progress/total*100)}%`);els.seek.setAttribute('aria-valuenow',String(Math.round(progress)));els.seek.setAttribute('aria-valuetext',`${formatTime(progress)} of ${formatTime(total)}`);}
      if (els.fill) els.fill.style.width = `${Math.min(100, (progress / total) * 100)}%`;
      bar.classList.toggle('is-playing', playing);
      bar.setAttribute('aria-busy', String(loading));
      if (els.toggle) { els.toggle.innerHTML = loading ? ICONS.loading : playing ? ICONS.pause : ICONS.play; els.toggle.setAttribute('aria-pressed',String(playing)); }
      $$('[data-track-title]').forEach(button => {
        const selected = trackKey(buttonTrack(button)) === trackKey(track);
        const active = selected && playing;
        const busy = selected && loading;
        button.innerHTML = busy ? ICONS.loading : active ? ICONS.pause : ICONS.play;
        if(button.hasAttribute('data-detail-track')) button.appendChild(document.createTextNode(busy ? ' Loading…' : active ? ' Pause' : selected && progress > 0 ? ' Resume' : ' Play now'));
        button.setAttribute('aria-label', `${active || busy ? 'Pause' : 'Play'} ${button.dataset.trackTitle}`);
        button.setAttribute('aria-pressed',String(active));
        button.setAttribute('aria-busy',String(busy));
        button.closest('.media-card')?.classList.toggle('is-playing',active);
      });
      if (els.toggle) els.toggle.setAttribute('aria-label', playing ? 'Pause' : 'Play');
      const detailTimeline = $('.player-card .timeline');
      if (detailTimeline) {
        const times = $$('.times span', detailTimeline);
        if (times[0]) times[0].textContent = formatTime(progress);
        if (times[1]) times[1].textContent = formatTime(total);
        const fill = $('.bar span', detailTimeline); if (fill) fill.style.width = `${Math.min(100,progress / total * 100)}%`;
      }
      const detailPlay = $('.player-card .player-controls .primary');
      if (detailPlay) {
        detailPlay.setAttribute('aria-label', playing ? 'Pause' : 'Play');
        detailPlay.innerHTML = playing ? '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6 4h4v16H6zm8 0h4v16h-4z"/></svg>' : ICONS.play;
      }
      paintLikes();
    }

    function persist() {
      store.set(TRACK_KEY, { index, progress, track: current() });
    }

    function stopTimer() {
      if (timer) { window.clearInterval(timer); timer = null; }
    }

    let playbackRequest = 0;
    async function play() {
      loading = true; paint();
      const request = ++playbackRequest;
      const track = current();
      try {
        if (!track.src || !track.id) {
          const response = await fetch(`api/media.php?type=music&has_file=1&q=${encodeURIComponent(track.title)}&limit=200`);
          if (!response.ok) throw new Error('Could not load this track. Please try again.');
          const payload = await response.json();
          if (!payload.ok) throw new Error('Could not load this track. Please try again.');
          const match = (payload.data || []).find(row => row.title.toLowerCase() === track.title.toLowerCase() && (!track.artist || row.artist === track.artist));
          if (!match?.file) throw new Error('Audio is not available for this track. Choose a song from Your Library.');
          track.src = match.stream_url || match.file;
          track.id = Number(match.id)||track.id;
        }
        if (request !== playbackRequest || track !== current()) return;
        if (!els.audio) throw new Error('Audio player is unavailable on this page.');
        audioMode = true;
        if (els.audio.getAttribute('src') !== track.src) {
          pendingSeek=progress>0?progress:null;
          els.audio.src = track.src;
          els.audio.load();
        }
        applyPendingSeek();
        await els.audio.play();
        if (request !== playbackRequest) return;
        playing = true; loading = false;
        paint();
        persist();
      } catch (error) {
        if (request !== playbackRequest) return;
        playing = false; loading = false;
        paint();
        toast(error.message || 'Could not play this file', 'error');
      }
    }

    function pause() {
      playbackRequest++;
      playing = false; loading = false;
      stopTimer();
      if (audioMode && els.audio) els.audio.pause();
      persist();
      paint();
    }

    function toggle() { playing || loading ? pause() : play(); }

    function setTrack(nextIndex, autoplay = false, startAt = 0) {
      playbackRequest++;
      stopTimer();
      playing = false; loading = false;
      if (els.audio) els.audio.pause();
      index = (nextIndex + tracks.length) % tracks.length;
      progress = Math.max(0, Number(startAt) || 0);
      pendingSeek = progress>0?progress:null;
      const track = current();
      if(track.id && track.src)track.src=`api/stream.php?id=${Number(track.id)}`;

      if (els.audio) {
        if (track.src) {
          audioMode = true;
          if (els.audio.getAttribute('src') !== track.src) {
            els.audio.src = track.src;
            els.audio.load();
          } else if (Number.isFinite(els.audio.duration)) {
            pendingSeek=progress;applyPendingSeek();
          }
        } else {
          audioMode = false;
          els.audio.pause();
          els.audio.removeAttribute('src');
          els.audio.load();
        }
      } else {
        audioMode = false;
      }

      persist();
      paint();
      if (autoplay) play();
    }

    if (els.toggle) els.toggle.addEventListener('click', toggle);
    if (els.prev) els.prev.addEventListener('click', () => setTrack(index - 1, playing));
    if (els.next) els.next.addEventListener('click', () => setTrack(index + 1, playing));

    if (els.like) els.like.addEventListener('click', () => {
      liked = readLikes();
      const key = favouriteKey(current());
      if (liked.has(key)) { liked.delete(key); toast('Removed from favourites'); }
      else { liked.add(key); toast('Saved to favourites'); }
      store.set(LIKE_KEY, Array.from(liked));
      paintLikes();
      document.dispatchEvent(new Event('soundstage:likes'));
      document.dispatchEvent(new CustomEvent('soundstage:favourite-change',{detail:{id:current().id,on:liked.has(key)}}));
    });

    if(els.mute)els.mute.addEventListener('click',()=>{
      if(!els.audio)return;
      const unmute=els.audio.muted||els.audio.volume===0;
      if(unmute&&els.audio.volume===0)els.audio.volume=lastNonZero||0.7;
      els.audio.muted=!unmute;
      paintVolume();
    });

    if (els.audio) {
      els.audio.volume = volumeLevel;
      els.audio.muted = muted;
      els.audio.addEventListener('error', () => { playing = false; loading = false; paint(); toast('This audio file could not be loaded.', 'error'); });
      els.audio.addEventListener('loadedmetadata', () => {
        if (Number.isFinite(els.audio.duration)) current().duration = els.audio.duration;
        applyPendingSeek();
        paint();
      });
      els.audio.addEventListener('timeupdate', () => {
        if (!audioMode) return;
        if(pendingSeek!==null&&Math.abs(els.audio.currentTime-pendingSeek)>0.75){paint();return;}
        pendingSeek=null;
        progress = els.audio.currentTime;
        if (Number.isFinite(els.audio.duration)) current().duration = els.audio.duration;
        paint();
        if (Date.now() - lastPersist > 2000) { lastPersist = Date.now(); persist(); }
      });
      els.audio.addEventListener('durationchange',applyPendingSeek);
      els.audio.addEventListener('seeked',()=>{if(pendingSeek!==null&&Math.abs(els.audio.currentTime-pendingSeek)>0.75)return;pendingSeek=null;progress=els.audio.currentTime;loading=false;paint();persist();});
      els.audio.addEventListener('volumechange',paintVolume);
      els.audio.addEventListener('ended', () => setTrack(index + 1, true, 0));
      els.audio.addEventListener('play', () => { playing = true; loading = false; paint(); });
      els.audio.addEventListener('waiting', () => { if (playing) { loading = true; paint(); } });
      els.audio.addEventListener('playing', () => { playing = true; loading = false; paint(); });
      els.audio.addEventListener('pause', () => {
        if (!els.audio.ended) { playing = false; loading = false; paint(); }
      });
    }

    function applyPendingSeek(){
      if(pendingSeek===null||!els.audio||!Number.isFinite(els.audio.duration)||els.audio.duration<=0)return;
      const target=Math.max(0,Math.min(els.audio.duration,pendingSeek));
      pendingSeek=target;progress=target;
      try{els.audio.currentTime=target;}catch(error){return;}
    }
    function seekTo(value){
      const duration=totalDuration();
      if(!els.audio||!audioMode||!Number.isFinite(duration)||duration<=0)return;
      const target=Math.max(0,Math.min(duration,Number(value)||0));
      pendingSeek=target;progress=target;
      applyPendingSeek();paint();persist();
    }
    if(els.seek){
      els.seek.addEventListener('input',()=>seekTo(els.seek.value));
      els.seek.addEventListener('change',()=>{seekDragging=false;seekTo(els.seek.value);});
      els.seek.addEventListener('pointerdown',()=>{seekDragging=true;});
      window.addEventListener('pointerup',()=>{if(seekDragging){seekDragging=false;paint();persist();}});
      els.seek.addEventListener('keydown',event=>{
        if(!['ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End'].includes(event.key))return;
        event.preventDefault();
        const next=event.key==='Home'?0:event.key==='End'?totalDuration():progress+(['ArrowRight','ArrowUp'].includes(event.key)?5:-5);
        seekTo(next);
      });
    }

    // Play buttons on cards — delegated so dynamically loaded cards work too
    document.addEventListener('click', (event) => {
      const trigger = event.target.closest('[data-track-title]');
      if (!trigger) return;
      event.preventDefault();
      const track = buttonTrack(trigger);
      let found = tracks.findIndex(item => trackKey(item) === trackKey(track));
      if (found === index) { toggle(); return; }
      if (found === -1) { tracks.push(track); found = tracks.length - 1; }
      else { tracks[found] = { ...tracks[found], ...track }; }
      setTrack(found, true, 0);

    });

    $$('[data-player-start]').forEach((link) => {
      link.addEventListener('click', (event) => {
        event.preventDefault();
        play();
        $('#player')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    });

    document.addEventListener('soundstage:likes', paintLikes);
    window.SS.player = { toggle, pause, next:()=>setTrack(index+1,playing||loading), previous:()=>setTrack(index-1,playing||loading), seek:seekTo,getState:()=>({track:{...current()},playing,loading,progress,pendingSeek,volume:els.audio?.volume,muted:els.audio?.muted}) };
    window.SS.playTrack = (track, autoplay = true) => {
      let found = tracks.findIndex(item => trackKey(item) === trackKey(track));
      if (found < 0) { tracks.push(track); found = tracks.length - 1; }
      else tracks[found] = { ...tracks[found], ...track };
      setTrack(found, autoplay, 0);
    };
    $$('.player-card .player-controls button').forEach(button => {
      const label = button.getAttribute('aria-label');
      button.addEventListener('click', () => {
        if (label === 'Play') toggle();
        else if (label === 'Next') setTrack(index + 1, playing);
        else if (label === 'Previous') setTrack(index - 1, playing);
        else if (label === 'Volume') els.mute?.click();
      });
    });
    const detailBar = $('.player-card .timeline .bar');
    if (detailBar) detailBar.addEventListener('click', event => {
      if (!audioMode || !els.audio || !Number.isFinite(els.audio.duration)) return;
      const rect = detailBar.getBoundingClientRect();
      els.audio.currentTime = Math.max(0,Math.min(1,(event.clientX-rect.left)/rect.width)) * els.audio.duration;
      progress = els.audio.currentTime; paint(); persist();
    });
    const queueButton = $('[aria-label="Queue"]', bar);
    if (queueButton) queueButton.addEventListener('click', () => {
      let panel = $('#listening-queue');
      if (panel) { panel.remove(); queueButton.setAttribute('aria-expanded', 'false'); return; }
      panel = document.createElement('section'); panel.id = 'listening-queue'; panel.className = 'queue-popover';
      panel.setAttribute('aria-label', 'Listening queue');
      panel.innerHTML = '<h2>Listening queue</h2><button type="button" class="btn btn-quiet" data-close-queue>Close</button>';
      tracks.forEach((track, i) => {
        const button = document.createElement('button'); button.type = 'button'; button.className = 'queue-option';
        button.textContent = `${track.title} · ${track.artist}`;
        button.addEventListener('click', () => { setTrack(i, true, 0); panel.remove(); queueButton.setAttribute('aria-expanded','false'); });
        panel.appendChild(button);
      });
      panel.querySelector('[data-close-queue]').addEventListener('click', () => { panel.remove(); queueButton.setAttribute('aria-expanded','false'); queueButton.focus(); });
      panel.addEventListener('keydown', event => { if (event.key === 'Escape') { panel.remove(); queueButton.setAttribute('aria-expanded','false'); queueButton.focus(); } });
      document.body.appendChild(panel); queueButton.setAttribute('aria-expanded','true'); panel.querySelector('button').focus();
    });
    function paintVolume(){
      if(!els.audio)return;
      volumeLevel=els.audio.volume;muted=els.audio.muted;
      if(volumeLevel>0)lastNonZero=volumeLevel;
      const percent=Math.round((muted?0:volumeLevel)*100);
      if(els.volumeRange){els.volumeRange.value=String(percent);els.volumeRange.style.setProperty('--range-progress',`${percent}%`);els.volumeRange.setAttribute('aria-valuenow',String(percent));els.volumeRange.setAttribute('aria-valuetext',muted?'Muted':`${percent}%`);}
      if(els.volumeValue)els.volumeValue.textContent=`${percent}%`;
      if(els.volume)els.volume.style.width=`${percent}%`;
      if(els.mute){const silent=muted||volumeLevel===0;els.mute.classList.toggle('is-liked',silent);els.mute.setAttribute('aria-label',silent?'Unmute':'Mute');els.mute.setAttribute('aria-pressed',String(silent));}
      store.set('soundstage.audio.preferences',{volume:volumeLevel,muted});
    }
    function setVolume(value){
      if(!els.audio)return;
      els.audio.volume=Math.max(0,Math.min(1,(Number(value)||0)/100));
      els.audio.muted=false;paintVolume();
    }
    if(els.volumeRange){
      els.volumeRange.addEventListener('input',()=>setVolume(els.volumeRange.value));
      els.volumeRange.addEventListener('change',()=>setVolume(els.volumeRange.value));
      els.volumeRange.addEventListener('keydown',event=>{
        if(!['ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End'].includes(event.key))return;
        event.preventDefault();
        const value=Number(els.volumeRange.value)+(event.key==='ArrowRight'||event.key==='ArrowUp'?5:-5);
        setVolume(event.key==='Home'?0:event.key==='End'?100:value);
      });
    }
    paintVolume();
    window.addEventListener('beforeunload', persist);
    document.addEventListener('visibilitychange', () => { if (document.hidden) persist(); });

    setTrack(index, false, progress);
  }

  /* ------------------------------------------------------------
     Likes / share on static buttons
     ------------------------------------------------------------ */
  function initLikes() {
    let liked = readLikes();
    $$('[data-like]').forEach((btn) => {
      const key = btn.dataset.likeId ? `id:${btn.dataset.likeId}` : btn.dataset.like || btn.getAttribute('aria-label') || 'item';
      if (liked.has(key)) btn.classList.add('is-liked');
      const paintLike = () => { const on=readLikes().has(key); btn.classList.toggle('is-liked',on); btn.setAttribute('aria-pressed',String(on)); btn.textContent=on?'Saved to favourites':'Save to favourites'; };
      paintLike();
      document.addEventListener('soundstage:likes',paintLike);
      btn.addEventListener('click', () => {
        liked = readLikes();
        const on = !liked.has(key);
        on ? liked.add(key) : liked.delete(key);
        btn.classList.toggle('is-liked', on);
        btn.setAttribute('aria-pressed', String(on));
        store.set(LIKE_KEY, Array.from(liked));
        document.dispatchEvent(new Event('soundstage:likes'));
        document.dispatchEvent(new CustomEvent('soundstage:favourite-change',{detail:{id:Number(btn.dataset.likeId)||0,on}}));
        toast(on ? 'Saved' : 'Removed');
      });
    });

    $$('[data-share]').forEach((btn) => {
      btn.addEventListener('click', async () => {
        const url = window.location.href;
        try {
          if (navigator.share) { await navigator.share({ title: document.title, url }); }
          else { await navigator.clipboard.writeText(url); toast('Link copied to clipboard'); }
        } catch (err) {
          if (err.name === 'AbortError') return;
          let dialog = $('#share-link-dialog');
          if (dialog) dialog.remove();
          dialog = document.createElement('dialog'); dialog.id='share-link-dialog'; dialog.className='share-dialog';
          dialog.innerHTML='<h2>Share this release</h2><label for="share-url">Copy this link</label><input class="input" id="share-url" readonly><button class="btn btn-primary" type="button">Close</button>';
          $('input',dialog).value=url;
          $('button',dialog).addEventListener('click',()=>{dialog.close();dialog.remove();btn.focus();});
          document.body.appendChild(dialog);
          if(dialog.showModal)dialog.showModal();else dialog.setAttribute('open','');
          $('input',dialog).select();
        }
      });
    });
  }

  /* ------------------------------------------------------------
     Server-side auth messages (?error= / ?notice=)
     ------------------------------------------------------------ */
  function initQueryNotice() {
    const params = new URLSearchParams(window.location.search);
    const error = params.get('error');
    const notice = params.get('notice');
    if (error) toast(error, 'error');
    if (notice) toast(notice);
    if (error || notice) {
      const clean = new URL(window.location.href);
      clean.searchParams.delete('error');
      clean.searchParams.delete('notice');
      window.history.replaceState({}, '', clean);
    }
  }

  /* ------------------------------------------------------------
     Boot
     ------------------------------------------------------------ */
  function boot() {
    initNav();
    initPasswords();
    initPlayer();
    initLikes();



    initQueryNotice();



  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
  else boot();
})();
