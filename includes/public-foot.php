<footer class="site-footer">
  <div class="container footer-main">
    <div class="footer-brand">
      <a class="brand" href="index.php" aria-label="SoundStage home"><span><?=e(setting('site_name','SOUND')==='SoundStage'?'SOUND':setting('site_name','SOUND'))?></span></a>
      <p>Songs and videos, sorted by the things that matter — artist, album, year, genre and language.</p>
      <div class="cluster" style="margin-top:16px">
        <span class="badge badge-neutral">Regional</span>
        <span class="badge badge-neutral">English</span>
        <span class="badge badge-neutral">Discover</span>
      </div>
    </div>
    <div class="footer-col">
      <h4>Explore</h4>
      <ul>
        <li><a href="music.php">Music</a></li>
        <li><a href="videos.php">Videos</a></li>
        <li><a href="artists.php">Artists</a></li>
        <li><a href="albums.php">Albums</a></li>
        <li><a href="genres.php">Genres</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Account</h4>
      <ul>
        <li><a href="login.php">Log in</a></li>
        <li><a href="register.php">Create account</a></li>
        <li><a href="account.php">My profile</a></li>
        <li><a href="about.php">About us</a></li>
        <li><a href="about.php#contact">Contact</a></li>
      </ul>
    </div>
    <div class="footer-col newsletter-col">
      <h4>Stay in the loop</h4>
      <p style="color:var(--muted);font-size:.84rem">Hear about future releases. Your address is saved securely for announcements.</p>
      <form class="newsletter" aria-label="Release announcements" action="api/subscribe.php" method="post"><?=csrf_field()?>
        <div class="field">
          <label class="sr-only" for="news-email">Email address</label>
          <input class="input" id="news-email" name="email" type="email" placeholder="you@example.com" required>
        </div>
        <button class="btn btn-primary" type="submit">Keep me updated <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></button>
      </form>
    </div>
  </div>
  <div class="container footer-bottom">
    <span>© <?=date("Y")?> <?=e(setting("site_name","SoundStage"))?> — SOUND Group.</span>
    <div class="links">
      <a href="about.php">About</a>
      <a href="about.php#contact">Contact</a>
      <a href="privacy.php">Privacy</a>
    </div>
  </div>
</footer>
<div class="player-bar" data-player role="region" aria-label="Now playing">
  <audio data-audio preload="metadata"></audio>
  <div class="container player-inner">
    <div class="player-track">
      <div class="cover cv3" data-player-cover><span class="initials">KE</span></div>
      <div class="info"><strong data-player-title>Kesariya</strong><span data-player-artist>Arijit Singh</span></div>
      <button class="btn-icon" type="button" data-player-like aria-label="Save to favourites" aria-pressed="false"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8z"/></svg></button>
    </div>
    <div class="player-center">
      <div class="player-buttons">
        <button class="control-btn" type="button" data-player-prev aria-label="Previous track"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 20 9 12l10-8z" fill="currentColor" stroke="none"/><path d="M5 19V5"/></svg></button>
        <button class="control-btn primary" type="button" data-player-toggle aria-label="Play"><span class="p-play"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 4.5v15l13-7.5z" fill="currentColor" stroke="none"/></svg></span><span class="p-pause"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="4" width="4" height="16" rx="1" fill="currentColor" stroke="none"/><rect x="14" y="4" width="4" height="16" rx="1" fill="currentColor" stroke="none"/></svg></span></button>
        <button class="control-btn" type="button" data-player-next aria-label="Next track"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 4 10 8-10 8z" fill="currentColor" stroke="none"/><path d="M19 5v14"/></svg></button>
      </div>
      <div class="timeline">
        <div class="times"><span data-player-current>0:00</span><span data-player-duration>4:28</span></div>
        <input class="audio-range seek-range" data-player-seek type="range" min="0" max="1" value="0" step="0.1" aria-label="Playback position">
      </div>
    </div>
    <div class="player-right">
      <button class="btn-icon" type="button" aria-label="Queue"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 2 9 5-9 5-9-5z"/><path d="m3 12 9 5 9-5"/><path d="m3 17 9 5 9-5"/></svg></button>
      <div class="volume"><button class="btn-icon" type="button" data-player-mute aria-label="Mute" style="width:28px;height:28px;margin-left:-4px"><svg class="icon icon-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 5 6 9H2v6h4l5 4z"/><path d="M15.5 8.5a5 5 0 0 1 0 7"/><path d="M18.5 5.5a9 9 0 0 1 0 13"/></svg></button><input class="audio-range volume-range" data-volume-range type="range" min="0" max="100" value="70" step="1" aria-label="Volume"><output data-volume-value aria-hidden="true">70%</output></div>
    </div>
  </div>
</div>
</body>
</html>
