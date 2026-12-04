(() => {
  'use strict';
  const $ = (s, root = document) => root.querySelector(s);
  const $$ = (s, root = document) => Array.from(root.querySelectorAll(s));
  const escape = value => String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
  const base = new URL('.', location.href);
  const session = fetch(new URL('api/session.php',base), {headers:{Accept:'application/json'}})
    .then(async response => { const data = await response.json(); if(!response.ok || !data.ok) throw Error('The service is temporarily unavailable. Please try again.'); return data; });
  session.catch(() => {});
  let favouriteRequests = Promise.resolve();
  session.then(state => {
    if(state.user){window.SS?.store.set('soundstage.likes.v1',(state.favourite_ids||[]).map(id=>`id:${id}`));document.dispatchEvent(new Event('soundstage:likes'));}
  });
  document.addEventListener('soundstage:favourite-change',event=>{
    const {id,on}=event.detail;if(!id)return;
    favouriteRequests=favouriteRequests.then(async()=>{
      const state=await session;if(!state.user)return;
      const body=new URLSearchParams({csrf_token:state.csrf_token,media_id:String(id),saved:on?'1':'0'});
      const response=await fetch(new URL('api/favourites.php',base),{method:'POST',body});
      const data=await response.json();if(!response.ok||!data.ok)throw Error(data.error||'Could not save favourite.');
      window.SS?.store.set('soundstage.likes.v1',(data.ids||[]).map(value=>`id:${value}`));document.dispatchEvent(new Event('soundstage:likes'));
    }).catch(error=>{
      const values=window.SS?.store.get('soundstage.likes.v1',[])||[];const key=`id:${id}`;
      const next=on?values.filter(item=>item!==key):Array.from(new Set([...values,key]));
      window.SS?.store.set('soundstage.likes.v1',next);document.dispatchEvent(new Event('soundstage:likes'));notice(error.message,true);
    });
  });
  const notice = (text,error=false) => window.SS?.toast(text,error?'error':'success');
  async function submit(form, extra={}) {
    const state = await session;
    const body = new FormData(form);
    body.set('csrf_token',state.csrf_token);
    Object.entries(extra).forEach(([key,value])=>body.set(key,value));
    const response=await fetch(form.action,{method:'POST',body,headers:{Accept:'application/json'}});
    const data=await response.json();
    if(!response.ok || !data.ok)throw Error(data.error || 'Could not save your changes.');
    return data;
  }
  $$('form[action^="auth/"]').forEach(form => {
    const buttons=$$('button[type="submit"],input[type="submit"]',form);
    buttons.forEach(button=>button.disabled=true);
    session.then(data=>{
      let input=$('input[name=csrf_token]',form);if(!input){input=document.createElement('input');input.type='hidden';input.name='csrf_token';form.appendChild(input);}input.value=data.csrf_token;
      buttons.forEach(button=>button.disabled=false);
    }).catch(error=>{
      const message=document.createElement('p');message.className='alert alert-danger';message.setAttribute('role','alert');message.textContent=error.message;form.appendChild(message);
    });
  });
  $$('form.newsletter').forEach(form=>{
    form.action=new URL('api/subscribe.php',base).href;form.method='post';
    form.addEventListener('submit',async event=>{
      event.preventDefault();if(!form.reportValidity())return;
      const button=$('button[type="submit"]',form);if(button)button.disabled=true;
      try{const data=await submit(form);notice(data.message);form.reset();}catch(error){notice(error.message,true);}finally{if(button)button.disabled=false;}
    });
  });
  const track=$('[data-detail-track]');
  if(track)window.SS?.playTrack?.({id:Number(track.dataset.trackId)||0,title:track.dataset.trackTitle,artist:track.dataset.trackArtist,src:track.dataset.trackSrc,art:track.dataset.trackArt,duration:(()=>{const p=track.dataset.trackDuration.split(':').map(Number);return p[0]*60+p[1]})(),cv:3},false);
  const community=$('[data-community]');
  if(!community)return;
  const form=$('[data-live-review]',community);
  const list=$('[data-live-reviews]',community);
  let mineLoaded=false;
  async function loadReviews(){
    try{
      const response=await fetch(new URL(`api/reviews.php?media_id=${encodeURIComponent(community.dataset.mediaId)}`,base));
      const data=await response.json();if(!response.ok||!data.ok)throw Error(data.error||'Could not load reviews.');
      $('[data-rating-summary]',community).textContent=`${data.rating.average} / 5 · ${data.rating.count} ratings`;
      list.innerHTML=data.reviews.length?data.reviews.map(review=>`<article class="review"><div><h3>${escape(review.title)}</h3><p>${escape(review.body)}</p><span class="text-muted">${escape(review.author)} · ${Number(review.stars)||0} stars · ${escape(review.created_at)}</span></div></article>`).join(''):'<p class="live-empty">Be the first to share your thoughts.</p>';
      if(form){
        const mine=data.mine;
        $('[data-review-state]',form).textContent=mine?`Your review: ${mine.status}`:'Reviews may require approval before appearing here.';
        $('[data-remove-review]',form).hidden=!mine || mine.status==='hidden';
        if(mine && !mineLoaded){form.elements.title.value=mine.title;form.elements.body.value=mine.body;form.elements.rating.value=String(mine.stars||5);}
        mineLoaded=true;
      }
    }catch(error){list.textContent=error.message;}
  }
  form?.addEventListener('submit',async event=>{
    event.preventDefault();if(!form.reportValidity())return;
    const button=$('button[type="submit"]',form);button.disabled=true;
    try{const data=await submit(form);notice(data.message);await loadReviews();}catch(error){notice(error.message,true);}finally{button.disabled=false;}
  });
  $('[data-remove-review]',community)?.addEventListener('click',async()=>{
    if(!confirm('Remove your review and rating?'))return;
    try{const data=await submit(form,{action:'delete'});notice(data.message);form.reset();mineLoaded=false;await loadReviews();}catch(error){notice(error.message,true);}
  });
  loadReviews();
})();
