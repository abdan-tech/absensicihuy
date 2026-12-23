(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const bar = document.createElement('div');
  bar.className = 'transisi-bar';
  bar.setAttribute('aria-hidden', 'true');
  document.body.prepend(bar);

  requestAnimationFrame(function () {
    requestAnimationFrame(function () {
      bar.classList.add('selesai');
    });
  });

  function keluar(lanjut) {
    document.body.classList.add('sedang-keluar');
    bar.classList.remove('selesai');
    bar.classList.add('berjalan');
    window.setTimeout(function () {
      lanjut();
      window.setTimeout(function () {
        document.body.classList.remove('sedang-keluar');
      }, 700);
    }, 190);
  }

  document.addEventListener('click', function (event) {
    if (event.defaultPrevented || event.button !== 0) return;
    if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

    const tautan = event.target.closest('a[href]');
    if (!tautan || tautan.hasAttribute('download') || tautan.dataset.transisi === 'mati') return;

    const href = tautan.getAttribute('href');
    if (!href || href.charAt(0) === '#') return;
    if (tautan.target && tautan.target !== '_self') return;

    const tujuan = new URL(tautan.href, window.location.href);
    if (tujuan.origin !== window.location.origin) return;
    const sama = tujuan.pathname === window.location.pathname && tujuan.search === window.location.search;
    if (sama && tujuan.hash) return;
    if (tujuan.href === window.location.href) return;

    event.preventDefault();
    keluar(function () {
      window.location.assign(tujuan.href);
    });
  });

  window.addEventListener('pageshow', function () {
    document.body.classList.remove('sedang-keluar');
  });
})();
