(() => {
 document.querySelectorAll('form[data-confirm]').forEach(form=>form.addEventListener('submit',event=>{if(!confirm(form.dataset.confirm))event.preventDefault()}));
 const toggle=document.querySelector('#admin-menu-toggle');
 toggle?.addEventListener('click',()=>{const open=document.body.classList.toggle('admin-menu-open');toggle.setAttribute('aria-expanded',String(open));});
 document.addEventListener('keydown',event=>{if(event.key==='Escape'){document.body.classList.remove('admin-menu-open');toggle?.setAttribute('aria-expanded','false');}});
})();