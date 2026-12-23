window.apiRequest = async function (action, options = {}) {
  const params = new URLSearchParams({ action });
  if (options.id !== undefined) params.set('id', String(options.id));
  Object.entries(options.params || {}).forEach(([key, value]) => {
    if (value !== '' && value !== undefined && value !== null) params.set(key, String(value));
  });

  const config = {
    method: options.method || 'GET',
    headers: { Accept: 'application/json' }
  };
  if (options.body !== undefined) {
    config.headers['Content-Type'] = 'application/json';
    config.body = JSON.stringify(options.body);
  }

  let response;
  try {
    response = await fetch('../api.php?' + params.toString(), config);
  } catch (error) {
    throw new Error('Tidak dapat terhubung ke server. Periksa koneksi Anda.');
  }

  let result;
  try {
    result = await response.json();
  } catch (error) {
    throw new Error('Server mengembalikan respons yang tidak valid.');
  }
  if (!response.ok || result.ok === false) {
    throw new Error(result.message || 'Permintaan gagal diproses.');
  }
  return result;
};

window.escapeHtml = function (value) {
  const div = document.createElement('div');
  div.textContent = value === null || value === undefined ? '' : String(value);
  return div.innerHTML;
};

window.formatTanggal = function (iso) {
  if (!iso) return '-';
  const zona = new Date(iso + 'T00:00:00');
  if (Number.isNaN(zona.getTime())) return iso;
  return zona.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
};

window.inisial = function (nama) {
  return String(nama || '')
    .trim()
    .split(/\s+/)
    .slice(0, 2)
    .map((bagian) => bagian.charAt(0).toUpperCase())
    .join('');
};

window.avatarTabel = function (nama, fotoUrl, kelas = 'team-avatar') {
  const teks = escapeHtml(nama || '');
  const isi = fotoUrl
    ? '<img src="' + escapeHtml(fotoUrl) + '" alt="Foto profil ' + teks + '" />'
    : escapeHtml(inisial(nama));
  return '<span class="' + escapeHtml(kelas) + '">' + isi + '</span>';
};

window.jamSekarang = function () {
  return new Date().toLocaleTimeString('id-ID', { hour12: false });
};

window.pillStatus = function (status) {
  const kelas = {
    Hadir: 'pill-green',
    Terlambat: 'pill-yellow',
    Izin: 'pill-blue',
    Sakit: 'pill-red',
    Alpha: 'pill-gray',
    Aktif: 'pill-green',
    Nonaktif: 'pill-gray',
    Disetujui: 'pill-green',
    Menunggu: 'pill-yellow',
    Ditolak: 'pill-red'
  }[status] || 'pill-gray';
  return `<span class="pill ${kelas}">${escapeHtml(status)}</span>`;
};

const toastElement = document.createElement('div');
toastElement.className = 'toast-container position-fixed bottom-0 end-0 p-3';
toastElement.innerHTML = `
  <div id="appToast" class="toast" role="status" aria-live="polite">
    <div class="toast-body d-flex align-items-center gap-2">
      <i class="ri-checkbox-circle-line" id="toastIcon"></i>
      <span id="toastText"></span>
      <button type="button" class="btn-close ms-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
    </div>
  </div>`;
document.body.appendChild(toastElement);

let toast = null;
if (typeof bootstrap !== 'undefined' && bootstrap.Toast) {
  try {
    toast = new bootstrap.Toast(document.getElementById('appToast'));
  } catch (error) {
    toast = null;
  }
}

window.showToast = function (message, type = 'success') {
  const icon = document.getElementById('toastIcon');
  icon.className = type === 'error'
    ? 'ri-error-warning-line text-danger'
    : type === 'info'
      ? 'ri-information-line text-primary'
      : 'ri-checkbox-circle-line text-success';
  document.getElementById('toastText').textContent = message;
  if (toast) {
    toast.show();
    return;
  }
  const elemen = document.getElementById('appToast');
  elemen.classList.add('show');
  window.clearTimeout(window.__toastFallback);
  window.__toastFallback = window.setTimeout(() => elemen.classList.remove('show'), 3500);
};

window.flashDanMuatUlang = function (pesan, tipe = 'success') {
  try {
    sessionStorage.setItem('cicay-flash', JSON.stringify({ pesan, tipe }));
  } catch (error) {
    sessionStorage.removeItem('cicay-flash');
  }
  window.location.reload();
};

try {
  const flash = sessionStorage.getItem('cicay-flash');
  if (flash) {
    sessionStorage.removeItem('cicay-flash');
    const isi = JSON.parse(flash);
    if (isi.tipe === 'success') {
      window.setTimeout(() => window.tampilkanSukses(isi.pesan), 120);
    } else {
      window.setTimeout(() => showToast(isi.pesan, isi.tipe), 60);
    }
  }
} catch (error) {
  sessionStorage.removeItem('cicay-flash');
}

function pasangEvent(id, nama, fungsi) {
  const elemen = document.getElementById(id);
  if (elemen) elemen.addEventListener(nama, fungsi);
}

const sidebar = document.getElementById('sidebar');
const main = document.querySelector('.main');
const sidebarBackdrop = document.getElementById('sidebarBackdrop');
const menuToggle = document.getElementById('menuToggle');
const logoutModal = document.getElementById('logoutModal');
const konfirmasiModal = document.getElementById('konfirmasiModal');
const suksesModal = document.getElementById('suksesModal');

function setSidebarCollapsed(collapsed) {
  if (!sidebar || !main) return;
  sidebar.classList.toggle('collapsed', collapsed);
  main.classList.toggle('expanded', collapsed);
  localStorage.setItem('cicay-sidebar', collapsed ? 'collapsed' : 'open');
}

function sinkronSidebarMobile() {
  const terbuka = Boolean(sidebar && sidebar.classList.contains('open') && window.innerWidth < 992);
  if (sidebarBackdrop) sidebarBackdrop.classList.toggle('show', terbuka);
  document.body.classList.toggle('sidebar-scroll-lock', terbuka);
  if (menuToggle) menuToggle.setAttribute('aria-expanded', String(terbuka));
}

function tutupSidebarMobile() {
  if (!sidebar) return;
  sidebar.classList.remove('open');
  sinkronSidebarMobile();
}

pasangEvent('menuToggle', 'click', () => {
  if (!sidebar) return;
  sidebar.classList.remove('collapsed');
  sidebar.classList.toggle('open');
  sinkronSidebarMobile();
});
pasangEvent('sidebarClose', 'click', () => {
  if (!sidebar) return;
  if (window.innerWidth < 992) {
    tutupSidebarMobile();
  } else {
    setSidebarCollapsed(true);
  }
});
pasangEvent('sidebarBackdrop', 'click', tutupSidebarMobile);
pasangEvent('sidebarOpen', 'click', () => setSidebarCollapsed(false));

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  if (konfirmasiModal && konfirmasiModal.classList.contains('show')) {
    tutupDialog(konfirmasiModal);
    return;
  }
  if (logoutModal && logoutModal.classList.contains('show')) {
    tutupDialog(logoutModal);
    return;
  }
  tutupSidebarMobile();
  aturNotif(false);
});
window.addEventListener('resize', () => {
  if (window.innerWidth >= 992) tutupSidebarMobile();
  sinkronSidebarMobile();
});

if (localStorage.getItem('cicay-sidebar') === 'collapsed' && window.innerWidth >= 992) setSidebarCollapsed(true);

pasangEvent('helpLink', 'click', (event) => {
  event.preventDefault();
  tutupSidebarMobile();
  showToast('Tim bantuan akan segera menghubungi Anda.', 'info');
});

let pembukaDialog = null;
let penyelesaianKonfirmasi = null;

function bukaDialog(dialog) {
  if (!dialog) return;
  pembukaDialog = document.activeElement;
  dialog.classList.add('show');
  dialog.setAttribute('aria-hidden', 'false');
  document.body.classList.add('dialog-custom-open');
  const tombolTutup = dialog.querySelector('[data-dialog-close]');
  if (tombolTutup) tombolTutup.focus();
}

function selesaikanKonfirmasi(nilai) {
  if (!penyelesaianKonfirmasi) return;
  penyelesaianKonfirmasi(nilai);
  penyelesaianKonfirmasi = null;
}

function tutupDialog(dialog) {
  if (!dialog || !dialog.classList.contains('show')) return;
  selesaikanKonfirmasi(false);
  dialog.classList.remove('show');
  dialog.setAttribute('aria-hidden', 'true');
  document.body.classList.remove('dialog-custom-open');
  if (pembukaDialog && typeof pembukaDialog.focus === 'function') pembukaDialog.focus();
}

function pasangPerilakuDialog(dialog) {
  if (!dialog) return;
  dialog.querySelectorAll('[data-dialog-close]').forEach((tombol) => {
    tombol.addEventListener('click', () => tutupDialog(dialog));
  });
  dialog.addEventListener('keydown', (event) => {
    if (event.key !== 'Tab') return;
    const elemen = Array.from(dialog.querySelectorAll('button, a[href]'));
    const pertama = elemen[0];
    const terakhir = elemen[elemen.length - 1];
    if (event.shiftKey && document.activeElement === pertama) {
      event.preventDefault();
      terakhir.focus();
    } else if (!event.shiftKey && document.activeElement === terakhir) {
      event.preventDefault();
      pertama.focus();
    }
  });
}

pasangPerilakuDialog(logoutModal);
pasangPerilakuDialog(konfirmasiModal);
pasangPerilakuDialog(suksesModal);

window.tampilkanSukses = function (pesan) {
  if (!suksesModal) {
    showToast(pesan, 'success');
    return;
  }
  const elemenPesan = document.getElementById('suksesPesan');
  if (elemenPesan) elemenPesan.textContent = pesan || 'Data berhasil disimpan.';
  bukaDialog(suksesModal);
};

window.mintaKonfirmasi = function (opsi = {}) {
  return new Promise((resolve) => {
    if (!konfirmasiModal) return resolve(true);
    const elJudul = document.getElementById('konfirmasiJudul');
    const elDeskripsi = konfirmasiModal.querySelector('[data-konfirmasi-deskripsi]');
    const elTombol = konfirmasiModal.querySelector('[data-konfirmasi-lanjut]');
    if (elJudul) elJudul.textContent = opsi.judul || 'Hapus data?';
    if (elDeskripsi) elDeskripsi.textContent = opsi.deskripsi || 'Data ini akan dihapus permanen.';
    if (elTombol) elTombol.textContent = opsi.teksTombol || 'Ya, hapus';
    penyelesaianKonfirmasi = resolve;
    bukaDialog(konfirmasiModal);
  });
};

const tombolLanjutKonfirmasi = konfirmasiModal && konfirmasiModal.querySelector('[data-konfirmasi-lanjut]');
if (tombolLanjutKonfirmasi) {
  tombolLanjutKonfirmasi.addEventListener('click', () => {
    selesaikanKonfirmasi(true);
    tutupDialog(konfirmasiModal);
  });
}

document.querySelectorAll('.js-logout-trigger').forEach((tombol) => {
  tombol.addEventListener('click', (event) => {
    event.preventDefault();
    bukaDialog(logoutModal);
  });
});

function aturNotif(terbuka) {
  const menu = document.getElementById('notifMenu');
  const tombol = document.getElementById('notifBtn');
  if (menu) menu.classList.toggle('show', terbuka);
  if (tombol) tombol.setAttribute('aria-expanded', String(terbuka));
}

pasangEvent('notifBtn', 'click', (event) => {
  event.stopPropagation();
  const menu = document.getElementById('notifMenu');
  aturNotif(Boolean(menu && !menu.classList.contains('show')));
});
document.addEventListener('click', () => aturNotif(false));
pasangEvent('notifMenu', 'click', (event) => event.stopPropagation());
pasangEvent('notifClose', 'click', () => aturNotif(false));

pasangEvent('globalSearch', 'input', (event) => {
  window.searchQuery = event.target.value.trim().toLowerCase();
  if (typeof window.applyPageFilter === 'function') {
    window.applyPageFilter();
    return;
  }
  document.querySelectorAll('[data-search]').forEach((element) => {
    element.style.display = !window.searchQuery || element.textContent.toLowerCase().includes(window.searchQuery) ? '' : 'none';
  });
});

function perbaruiJamTopbar() {
  const elemen = document.getElementById('topbarClock');
  if (elemen) {
    elemen.innerHTML = '<i class="ri-time-line"></i> ' + jamSekarang() + ' WIB';
  }
}
perbaruiJamTopbar();
setInterval(perbaruiJamTopbar, 1000);

if (localStorage.getItem('cicay-dark') === 'true') document.body.classList.add('dark-mode');
