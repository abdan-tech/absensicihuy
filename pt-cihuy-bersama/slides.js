(function () {
  const stage = document.getElementById('deckStage');
  const viewport = document.getElementById('deckViewport');
  const overview = document.getElementById('deckOverview');
  const overviewGrid = document.getElementById('overviewGrid');
  const gridBtn = document.getElementById('deckGridBtn');
  const closeBtn = document.getElementById('deckOverviewClose');
  const prevBtn = document.getElementById('deckPrev');
  const nextBtn = document.getElementById('deckNext');
  const countEl = document.getElementById('deckCount');
  const progress = document.getElementById('deckProgress');
  const fill = document.getElementById('deckProgressFill');
  const announcer = document.getElementById('deckAnnouncer');
  const fsBtn = document.getElementById('deckFsBtn');
  const printBtn = document.getElementById('deckPrintBtn');

  if (!stage || !viewport || !overview || !overviewGrid) return;

  const slides = Array.from(stage.children).filter(function (el) { return el.classList.contains('slide'); });
  const total = slides.length;
  if (!total) return;

  const thumbs = [];
  let current = 0;
  let lastFocus = null;
  let touchX = 0;
  let touchY = 0;

  const match = /^#slide-(\d+)$/.exec(window.location.hash);
  if (match) {
    const parsed = parseInt(match[1], 10) - 1;
    if (Number.isFinite(parsed)) current = Math.min(Math.max(parsed, 0), total - 1);
  }

  function updateThumbScale() {
    const frame = overviewGrid.querySelector('.thumb-frame');
    if (!frame || !frame.clientWidth) return;
    overviewGrid.style.setProperty('--thumb-scale', String(frame.clientWidth / 1280));
  }

  function buildOverview() {
    slides.forEach(function (slide, index) {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'thumb';
      button.setAttribute('aria-label', 'Buka slide ' + (index + 1) + ': ' + (slide.dataset.title || ''));

      const frame = document.createElement('div');
      frame.className = 'thumb-frame';

      const clone = slide.cloneNode(true);
      clone.removeAttribute('id');
      clone.removeAttribute('aria-label');
      clone.removeAttribute('aria-hidden');
      clone.removeAttribute('inert');
      clone.classList.remove('is-active');
      clone.querySelectorAll('[id]').forEach(function (el) { el.removeAttribute('id'); });
      frame.appendChild(clone);

      const label = document.createElement('span');
      label.className = 'thumb-label';
      const title = document.createElement('strong');
      title.textContent = slide.dataset.title || 'Slide ' + (index + 1);
      const number = document.createElement('span');
      number.textContent = String(index + 1).padStart(2, '0');
      label.appendChild(title);
      label.appendChild(number);

      button.appendChild(frame);
      button.appendChild(label);
      button.addEventListener('click', function () {
        tutupOverview();
        buka(index);
      });

      overviewGrid.appendChild(button);
      thumbs.push(button);
    });
    updateThumbScale();
    if ('ResizeObserver' in window) {
      const observer = new ResizeObserver(updateThumbScale);
      observer.observe(overviewGrid);
    } else {
      window.addEventListener('resize', updateThumbScale);
    }
  }

  function perbaruiStatus() {
    slides.forEach(function (slide, index) {
      const aktif = index === current;
      slide.classList.toggle('is-active', aktif);
      slide.setAttribute('aria-hidden', aktif ? 'false' : 'true');
      if (aktif) slide.removeAttribute('inert');
      else slide.setAttribute('inert', '');
    });

    if (countEl) countEl.textContent = (current + 1) + ' / ' + total;
    if (progress) {
      progress.setAttribute('aria-valuemax', String(total));
      progress.setAttribute('aria-valuenow', String(current + 1));
    }
    if (fill) fill.style.width = (((current + 1) / total) * 100) + '%';
    if (prevBtn) prevBtn.disabled = current === 0;
    if (nextBtn) nextBtn.disabled = current === total - 1;
    if (announcer) announcer.textContent = 'Slide ' + (current + 1) + ' dari ' + total + ': ' + (slides[current].dataset.title || '');

    thumbs.forEach(function (thumb, index) {
      thumb.classList.toggle('is-current', index === current);
      thumb.setAttribute('aria-current', index === current ? 'true' : 'false');
    });

    try {
      const hash = '#slide-' + (current + 1);
      if (window.location.hash !== hash) window.history.replaceState(null, '', hash);
    } catch (error) {
      void error;
    }
  }

  function buka(index) {
    const tujuan = Math.min(Math.max(index, 0), total - 1);
    if (tujuan === current) return;
    stage.style.setProperty('--deck-dir', tujuan > current ? '1' : '-1');
    current = tujuan;
    perbaruiStatus();
  }

  function bukaOverview() {
    lastFocus = document.activeElement;
    overview.hidden = false;
    if (gridBtn) gridBtn.setAttribute('aria-expanded', 'true');
    updateThumbScale();
    const aktif = thumbs[current] || thumbs[0];
    if (aktif) {
      aktif.focus();
      if (aktif.scrollIntoView) aktif.scrollIntoView({ block: 'nearest' });
    }
  }

  function tutupOverview() {
    if (overview.hidden) return;
    overview.hidden = true;
    if (gridBtn) gridBtn.setAttribute('aria-expanded', 'false');
    if (lastFocus && document.contains(lastFocus)) lastFocus.focus();
  }

  function gantiOverview() {
    if (overview.hidden) bukaOverview();
    else tutupOverview();
  }

  function gantiLayarPenuh() {
    if (!document.fullscreenElement) {
      if (document.documentElement.requestFullscreen) {
        const permintaan = document.documentElement.requestFullscreen();
        if (permintaan && permintaan.catch) permintaan.catch(function () {});
      }
    } else if (document.exitFullscreen) {
      const keluar = document.exitFullscreen();
      if (keluar && keluar.catch) keluar.catch(function () {});
    }
  }

  function sesuaikan() {
    const lebar = viewport.clientWidth - 32;
    const tinggi = viewport.clientHeight - 32;
    const cair = lebar < 860 || tinggi < 460;
    document.body.classList.toggle('deck--fluid', cair);
    if (cair) {
      stage.style.setProperty('--deck-scale', '1');
    } else {
      const skala = Math.max(0.25, Math.min(lebar / 1280, tinggi / 720, 1.5));
      stage.style.setProperty('--deck-scale', String(skala));
    }
    updateThumbScale();
  }

  if (prevBtn) prevBtn.addEventListener('click', function () { buka(current - 1); });
  if (nextBtn) nextBtn.addEventListener('click', function () { buka(current + 1); });
  if (gridBtn) gridBtn.addEventListener('click', gantiOverview);
  if (closeBtn) closeBtn.addEventListener('click', tutupOverview);
  if (fsBtn) fsBtn.addEventListener('click', gantiLayarPenuh);
  if (printBtn) printBtn.addEventListener('click', function () { window.print(); });

  overview.addEventListener('click', function (event) {
    if (event.target === overview) tutupOverview();
  });

  document.addEventListener('keydown', function (event) {
    if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.altKey) return;
    const elemen = event.target;
    if (elemen && elemen.closest && elemen.closest('input, textarea, select, [contenteditable="true"]')) return;

    const kunci = event.key;
    if (kunci === 'ArrowRight' || kunci === 'PageDown') {
      event.preventDefault();
      buka(current + 1);
    } else if (kunci === 'ArrowLeft' || kunci === 'PageUp') {
      event.preventDefault();
      buka(current - 1);
    } else if (kunci === 'Home') {
      event.preventDefault();
      buka(0);
    } else if (kunci === 'End') {
      event.preventDefault();
      buka(total - 1);
    } else if (kunci === 'g' || kunci === 'G') {
      event.preventDefault();
      gantiOverview();
    } else if (kunci === 'f' || kunci === 'F') {
      event.preventDefault();
      gantiLayarPenuh();
    } else if (kunci === 'Escape') {
      if (!overview.hidden) {
        event.preventDefault();
        tutupOverview();
      }
    } else if (kunci === ' ' || kunci === 'Spacebar') {
      if (elemen === document.body || elemen === viewport || elemen === stage) {
        event.preventDefault();
        buka(current + 1);
      }
    }
  });

  viewport.addEventListener('touchstart', function (event) {
    if (event.touches.length !== 1) return;
    touchX = event.touches[0].clientX;
    touchY = event.touches[0].clientY;
  }, { passive: true });

  viewport.addEventListener('touchend', function (event) {
    if (!event.changedTouches.length) return;
    const deltaX = event.changedTouches[0].clientX - touchX;
    const deltaY = event.changedTouches[0].clientY - touchY;
    if (Math.abs(deltaX) > 60 && Math.abs(deltaX) > Math.abs(deltaY) * 1.3) {
      buka(current + (deltaX < 0 ? 1 : -1));
    }
  }, { passive: true });

  document.addEventListener('fullscreenchange', function () {
    if (!fsBtn) return;
    const aktif = Boolean(document.fullscreenElement);
    fsBtn.setAttribute('aria-label', aktif ? 'Keluar layar penuh' : 'Masuk layar penuh');
    const ikon = fsBtn.querySelector('i');
    if (ikon) ikon.className = aktif ? 'ri-fullscreen-exit-line' : 'ri-fullscreen-line';
    sesuaikan();
  });

  window.addEventListener('hashchange', function () {
    const cocok = /^#slide-(\d+)$/.exec(window.location.hash);
    if (!cocok) return;
    const indeks = parseInt(cocok[1], 10) - 1;
    if (Number.isFinite(indeks)) buka(indeks);
  });

  let jadwalUkur = 0;
  window.addEventListener('resize', function () {
    if (jadwalUkur) window.cancelAnimationFrame(jadwalUkur);
    jadwalUkur = window.requestAnimationFrame(function () {
      jadwalUkur = 0;
      sesuaikan();
    });
  });

  buildOverview();
  perbaruiStatus();
  sesuaikan();
})();
