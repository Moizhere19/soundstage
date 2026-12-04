(() => {
  'use strict';
  const videos=Array.from(document.querySelectorAll('[data-background-video]'));
  const buttons=Array.from(document.querySelectorAll('[data-background-toggle]'));
  if(!videos.length)return;
  const reduce=matchMedia('(prefers-reduced-motion: reduce)');
  const connection=navigator.connection;
  let paused=window.SS?.store.get('soundstage.background.paused',false)===true;
  function allowed(){return !reduce.matches&&!connection?.saveData;}
  function labels(){buttons.forEach(button=>{button.hidden=!allowed();button.textContent=paused?'Resume motion':'Pause motion';button.setAttribute('aria-pressed',String(paused));});}
  function sync(){
    labels();
    for(const video of videos){
      video.muted=true;
      if(!allowed()||paused||document.hidden){video.pause();continue;}
      if(!video.getAttribute('src'))video.src=video.dataset.videoSrc;
      const attempt=video.play();if(attempt?.catch)attempt.catch(()=>{ /* The static lavender background remains available. */ });
    }
  }
  buttons.forEach(button=>button.addEventListener('click',()=>{paused=!paused;window.SS?.store.set('soundstage.background.paused',paused);sync();}));
  document.addEventListener('visibilitychange',sync);
  reduce.addEventListener?.('change',sync);
  connection?.addEventListener?.('change',sync);
  for(const video of videos)video.addEventListener('error',()=>{video.pause();video.hidden=true;});
  sync();
})();
