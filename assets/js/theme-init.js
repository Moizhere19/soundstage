(function () {
  try {
    var queryTheme = new URLSearchParams(window.location.search).get('theme');
    var theme = queryTheme || localStorage.getItem('soundstage.theme');
    if (theme !== 'dark' && theme !== 'colorful') theme = 'paper';
    document.documentElement.dataset.theme = theme;
    document.querySelectorAll('link[data-theme-colorful-css]').forEach(function (link) {
      link.media = theme === 'colorful' ? 'all' : 'not all';
    });
  } catch (error) {
    document.documentElement.dataset.theme = 'paper';
    document.querySelectorAll('link[data-theme-colorful-css]').forEach(function (link) {
      link.media = 'not all';
    });
  }
})();
