(() => {
  const target=document.querySelector('meta[http-equiv="refresh"]')?.content.split('url=')[1];
  if(target) location.replace(target+location.search+location.hash);
})();
