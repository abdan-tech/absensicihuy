<?php
declare(strict_types=1);
require __DIR__ . '/../auth.php';
requireLogin();
$bolehUbah = boleh('pengumuman.ubah');
$bolehHapus = boleh('pengumuman.hapus');
$kategoriList = ['Umum', 'HRD', 'Operasional', 'Teknologi', 'Keuangan', 'Kegiatan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pengumuman - PT Cihuy Bersama</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="../transisi.css" />
  <script src="../transisi.js" defer></script>
</head>
<body data-page="pengumuman">
  <div class="app">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <div class="main">
      <?php include __DIR__ . '/_topbar.php'; ?>

      <main class="content">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h2 class="page-title mb-1">Pengumuman</h2>
            <p class="page-subtitle mb-0">Informasi terbaru untuk seluruh karyawan PT Cihuy Bersama.</p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-history" id="refreshBtn"><i class="ri-refresh-line"></i> Muat ulang</button>
            <?php if ($bolehUbah): ?>
              <button class="btn btn-teal" id="tambahBtn"><i class="ri-add-line"></i> Tambah pengumuman</button>
            <?php endif; ?>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-blue"></div><div class="stat-body"><p class="stat-label">Total pengumuman</p><h4 id="statTotal">—</h4><span class="stat-note">Seluruh informasi</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-green"></div><div class="stat-body"><p class="stat-label">Bulan ini</p><h4 id="statBulanIni">—</h4><span class="stat-note">Diterbitkan baru-baru ini</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-yellow"></div><div class="stat-body"><p class="stat-label">Jumlah kategori</p><h4 id="statKategori">—</h4><span class="stat-note">Topik yang dibahas</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-blue"></div><div class="stat-body"><p class="stat-label">Pengumuman terbaru</p><h4 id="statTerbaru">—</h4><span class="stat-note">Tanggal publikasi</span></div></div></div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-xl-8">
            <section class="card panel h-100 sorotan-panel">
              <div class="panel-body">
                <h5 class="panel-title">Sorotan terbaru</h5>
                <div id="sorotanPengumuman">
                  <p class="text-muted small mb-0">Memuat pengumuman terbaru...</p>
                </div>
              </div>
            </section>
          </div>
          <div class="col-xl-4">
            <section class="card panel h-100">
              <div class="panel-body">
                <h5 class="panel-title">Jelajahi kategori</h5>
                <p class="panel-subtitle">Saring pengumuman berdasarkan topik.</p>
                <div class="category-list" id="kategoriCepat">
                  <button type="button" class="filter-tab active" data-kategori="">Semua</button>
                  <?php foreach ($kategoriList as $kategori): ?>
                    <button type="button" class="filter-tab" data-kategori="<?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') ?></button>
                  <?php endforeach; ?>
                </div>
                <div class="detail-divider"></div>
                <p class="text-muted small mb-0">Pengumuman membantu seluruh tim mendapatkan informasi yang sama secara cepat.</p>
              </div>
            </section>
          </div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-12">
            <section class="card panel">
              <div class="panel-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                  <div>
                    <h5 class="panel-title mb-0">Semua pengumuman</h5>
                    <p class="panel-subtitle mb-0">Diurutkan dari pengumuman terbaru.</p>
                  </div>
                  <div class="page-search">
                    <i class="ri-search-line" aria-hidden="true"></i>
                    <input type="search" id="tableSearch" placeholder="Cari judul atau isi pengumuman..." aria-label="Cari pengumuman" />
                  </div>
                </div>
                <div class="filter-tabs mb-3" id="kategoriFilters">
                  <button class="filter-tab active" data-kategori="">Semua</button>
                  <?php foreach ($kategoriList as $kategori): ?>
                    <button class="filter-tab" data-kategori="<?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') ?></button>
                  <?php endforeach; ?>
                </div>
                <div class="row g-3" id="daftarPengumuman">
                  <div class="col-12"><p class="text-muted small mb-0">Memuat pengumuman...</p></div>
                </div>
                <p class="empty-state text-center text-muted py-4 mb-0 d-none" id="pengumumanKosong">Tidak ada pengumuman yang cocok.</p>
                <div class="d-flex flex-wrap justify-content-between gap-2 mt-3">
                  <span class="text-muted small" id="tableInfo">Menampilkan 0 pengumuman</span>
                </div>
              </div>
            </section>
          </div>
        </div>

        <footer class="app-footer d-flex flex-wrap justify-content-between gap-2">
          <span id="footerPengumuman">Data diperbarui saat halaman dimuat.</span>
          <span>PT Cihuy Bersama &mdash; Sistem Absensi</span>
        </footer>
      </main>
    </div>
  </div>

  <?php if ($bolehUbah): ?>
  <div class="modal fade" id="pengumumanModal" tabindex="-1" aria-labelledby="pengumumanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <form id="pengumumanForm" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="pengumumanModalLabel">Tambah pengumuman</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="pengumumanJudul" class="form-label-custom">Judul pengumuman <span class="text-danger">*</span></label>
              <input type="text" class="form-control form-control-custom" id="pengumumanJudul" aria-describedby="pengumumanJudulError" placeholder="Contoh: Jadwal shift bulan ini" required />
              <div class="invalid-feedback" id="pengumumanJudulError"></div>
            </div>
            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label for="pengumumanKategori" class="form-label-custom">Kategori</label>
                <select class="form-select form-control-custom" id="pengumumanKategori">
                  <?php foreach ($kategoriList as $kategori): ?>
                    <option><?= htmlspecialchars($kategori, ENT_QUOTES, 'UTF-8') ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label for="pengumumanTanggal" class="form-label-custom">Tanggal <span class="text-danger">*</span></label>
                <input type="date" class="form-control form-control-custom" id="pengumumanTanggal" aria-describedby="pengumumanTanggalError" required />
                <div class="invalid-feedback" id="pengumumanTanggalError"></div>
              </div>
            </div>
            <div class="mb-0">
              <label for="pengumumanIsi" class="form-label-custom">Isi pengumuman <span class="text-danger">*</span></label>
              <textarea class="form-control form-control-custom" id="pengumumanIsi" rows="5" aria-describedby="pengumumanIsiError" placeholder="Tulis informasi yang ingin disampaikan..." required></textarea>
              <div class="invalid-feedback" id="pengumumanIsiError"></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-teal"><i class="ri-save-line"></i> Simpan pengumuman</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <div class="modal fade" id="detailPengumumanModal" tabindex="-1" aria-labelledby="detailPengumumanLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detailPengumumanLabel">Detail pengumuman</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <h5 class="mb-2" id="detailPengumumanJudul"></h5>
          <div class="d-flex flex-wrap gap-2 align-items-center mb-3" id="detailPengumumanMeta"></div>
          <p class="announcement-isi mb-0" id="detailPengumumanIsi"></p>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-teal" data-bs-dismiss="modal">Tutup</button></div>
      </div>
    </div>
  </div>

  <script>
    window.bolehUbahPengumuman = <?= $bolehUbah ? 'true' : 'false' ?>;
    window.bolehHapusPengumuman = <?= $bolehHapus ? 'true' : 'false' ?>;
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="shell.js"></script>
  <script>
    const fieldIds = ['pengumumanJudul', 'pengumumanTanggal', 'pengumumanIsi'];
    const ikonKategori = {
      Umum: 'ri-information-line',
      HRD: 'ri-team-line',
      Operasional: 'ri-settings-3-line',
      Teknologi: 'ri-code-line',
      Keuangan: 'ri-money-dollar-circle-line',
      Kegiatan: 'ri-calendar-event-line'
    };
    const warnaKategori = {
      Umum: 'bg-gray',
      HRD: 'bg-green',
      Operasional: 'bg-blue',
      Teknologi: 'bg-blue',
      Keuangan: 'bg-yellow',
      Kegiatan: 'bg-green'
    };
    let daftarPengumuman = [];
    let editId = null;

    function setError(id, pesan) {
      const input = document.getElementById(id);
      const elemenError = document.getElementById(id + 'Error');
      if (pesan) {
        input.classList.add('is-invalid');
        input.setAttribute('aria-invalid', 'true');
        elemenError.textContent = pesan;
      } else {
        input.classList.remove('is-invalid');
        input.removeAttribute('aria-invalid');
        elemenError.textContent = '';
      }
    }

    function validasiForm() {
      let valid = true;
      fieldIds.forEach((id) => {
        const nilai = document.getElementById(id).value.trim();
        let pesan = '';
        if (id === 'pengumumanJudul' && nilai.length < 5) pesan = 'Judul minimal 5 karakter.';
        if (id === 'pengumumanTanggal' && nilai === '') pesan = 'Tanggal wajib diisi.';
        if (id === 'pengumumanIsi' && nilai.length < 10) pesan = 'Isi pengumuman minimal 10 karakter.';
        setError(id, pesan);
        if (pesan) valid = false;
      });
      return valid;
    }

    fieldIds.forEach((id) => {
      const elemen = document.getElementById(id);
      if (elemen) elemen.addEventListener('blur', () => validasiForm());
    });

    function perbaruiStatistik() {
      const bulanIni = new Date().toISOString().slice(0, 7);
      const kategori = new Set(daftarPengumuman.map((item) => item.kategori));
      document.getElementById('statTotal').textContent = daftarPengumuman.length + ' pengumuman';
      document.getElementById('statBulanIni').textContent = daftarPengumuman.filter((item) => String(item.tanggal).startsWith(bulanIni)).length + ' pengumuman';
      document.getElementById('statKategori').textContent = kategori.size + ' kategori';
      document.getElementById('statTerbaru').textContent = daftarPengumuman.length ? formatTanggal(daftarPengumuman[0].tanggal) : '-';
    }

    function kartuPengumuman(item, indeks) {
      const kategori = escapeHtml(item.kategori || 'Umum');
      const warna = warnaKategori[item.kategori] || 'bg-gray';
      const ikon = ikonKategori[item.kategori] || 'ri-information-line';
      let aksi = `<button type="button" class="btn btn-link-teal btn-link-teal-text" data-aksi="detail" data-id="${item.id}">Baca selengkapnya</button>`;
      if (window.bolehUbahPengumuman) {
        aksi += `<button type="button" class="btn btn-icon-action" data-aksi="edit" data-id="${item.id}" aria-label="Ubah pengumuman" title="Ubah"><i class="ri-pencil-line"></i></button>`;
      }
      if (window.bolehHapusPengumuman) {
        aksi += `<button type="button" class="btn btn-icon-action btn-danger-action" data-aksi="hapus" data-id="${item.id}" aria-label="Hapus pengumuman" title="Hapus"><i class="ri-delete-bin-line"></i></button>`;
      }
      return `
      <div class="col-lg-6" data-kartu="${kategori}" data-search="${escapeHtml((item.judul + ' ' + item.isi + ' ' + item.kategori + ' ' + item.penulis).toLowerCase())}">
        <article class="event-card announcement-card h-100${indeks === 0 ? ' announcement-featured' : ''}">
          <div class="event-top">
            <span class="event-icon ${warna}"><i class="${ikon}"></i></span>
            <span class="pill pill-blue">${kategori}</span>
          </div>
          <h6 class="event-title">${escapeHtml(item.judul)}</h6>
          <p class="event-desc">${escapeHtml(item.isi)}</p>
          <div class="event-meta">
            <span><i class="ri-calendar-line"></i> ${formatTanggal(item.tanggal)}</span>
            <span><i class="ri-user-line"></i> ${escapeHtml(item.penulis || '-')}</span>
          </div>
          <div class="d-flex flex-wrap gap-2 align-items-center">${aksi}</div>
        </article>
      </div>`;
    }

    function renderSorotan() {
      const wadah = document.getElementById('sorotanPengumuman');
      if (!daftarPengumuman.length) {
        wadah.innerHTML = '<p class="text-muted small mb-0">Belum ada pengumuman yang diterbitkan.</p>';
        return;
      }
      const item = daftarPengumuman[0];
      const warna = warnaKategori[item.kategori] || 'bg-gray';
      const ikon = ikonKategori[item.kategori] || 'ri-information-line';
      wadah.innerHTML = `
        <div class="sorotan-item">
          <div class="d-flex align-items-start gap-3 mb-3">
            <span class="event-icon ${warna} announcement-icon"><i class="${ikon}"></i></span>
            <div class="flex-grow-1 sorotan-teks">
              <h6 class="event-title mb-1">${escapeHtml(item.judul)}</h6>
              <div class="event-meta mb-0">
                <span><i class="ri-calendar-line"></i> ${formatTanggal(item.tanggal)}</span>
                <span><i class="ri-user-line"></i> ${escapeHtml(item.penulis || '-')}</span>
                <span class="pill pill-blue">${escapeHtml(item.kategori || 'Umum')}</span>
              </div>
            </div>
          </div>
          <p class="event-desc sorotan-isi mb-3">${escapeHtml(item.isi)}</p>
          <div class="sorotan-aksi">
            <button type="button" class="btn btn-link-teal btn-link-teal-text" data-aksi="detail" data-id="${item.id}">Baca selengkapnya</button>
          </div>
        </div>`;
    }

    function renderPengumuman() {
      const wadah = document.getElementById('daftarPengumuman');
      perbaruiStatistik();
      renderSorotan();
      if (!daftarPengumuman.length) {
        wadah.innerHTML = '<div class="col-12"><p class="text-muted small mb-0">Belum ada pengumuman.</p></div>';
        return;
      }
      wadah.innerHTML = daftarPengumuman.map(kartuPengumuman).join('');
      applyPageFilter();
    }

    async function muatPengumuman() {
      const wadah = document.getElementById('daftarPengumuman');
      wadah.innerHTML = '<div class="col-12"><p class="text-muted small mb-0">Memuat pengumuman...</p></div>';
      try {
        const hasil = await apiRequest('pengumuman');
        daftarPengumuman = hasil.data;
        renderPengumuman();
        document.getElementById('footerPengumuman').textContent = 'Data diperbarui ' + new Date().toLocaleString('id-ID');
      } catch (error) {
        wadah.innerHTML = `<div class="col-12"><p class="empty-state text-center text-danger py-4 mb-0">${escapeHtml(error.message)}</p></div>`;
      }
    }

    function aturKategoriAktif(kategori) {
      document.querySelectorAll('#kategoriFilters .filter-tab, #kategoriCepat .filter-tab').forEach((tombol) => {
        tombol.classList.toggle('active', tombol.dataset.kategori === kategori);
      });
    }

    window.applyPageFilter = function () {
      document.getElementById('tableSearch').value = window.searchQuery || '';
      const aktif = document.querySelector('#kategoriFilters .filter-tab.active');
      const kategori = aktif ? aktif.dataset.kategori : '';
      const query = window.searchQuery || '';
      let terlihat = 0;
      document.querySelectorAll('#daftarPengumuman [data-kartu]').forEach((kartu) => {
        const cocok = (!kategori || kartu.dataset.kartu === kategori) && (!query || kartu.dataset.search.includes(query));
        kartu.style.display = cocok ? '' : 'none';
        if (cocok) terlihat++;
      });
      document.getElementById('pengumumanKosong').classList.toggle('d-none', terlihat > 0 || !daftarPengumuman.length);
      document.getElementById('tableInfo').textContent = `Menampilkan ${terlihat} pengumuman dari ${daftarPengumuman.length} yang tercatat.`;
    };

    document.querySelectorAll('#kategoriFilters .filter-tab, #kategoriCepat .filter-tab').forEach((tombol) => {
      tombol.addEventListener('click', () => {
        aturKategoriAktif(tombol.dataset.kategori);
        window.searchQuery = '';
        applyPageFilter();
      });
    });
    document.getElementById('tableSearch').addEventListener('input', (event) => {
      window.searchQuery = event.target.value.trim().toLowerCase();
      applyPageFilter();
    });
    document.getElementById('refreshBtn').addEventListener('click', () => window.location.reload());

    function bukaForm(item) {
      editId = item ? item.id : null;
      document.getElementById('pengumumanModalLabel').textContent = item ? 'Ubah pengumuman' : 'Tambah pengumuman';
      document.getElementById('pengumumanJudul').value = item ? item.judul : '';
      document.getElementById('pengumumanKategori').value = item ? item.kategori : 'Umum';
      document.getElementById('pengumumanTanggal').value = item ? item.tanggal : new Date().toISOString().slice(0, 10);
      document.getElementById('pengumumanIsi').value = item ? item.isi : '';
      fieldIds.forEach((id) => setError(id, ''));
      new bootstrap.Modal(document.getElementById('pengumumanModal')).show();
    }

    if (window.bolehUbahPengumuman) {
      document.getElementById('tambahBtn').addEventListener('click', () => bukaForm(null));

      document.getElementById('pengumumanForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!validasiForm()) return showToast('Periksa kembali form pengumuman.', 'error');
        const payload = {
          judul: document.getElementById('pengumumanJudul').value.trim(),
          kategori: document.getElementById('pengumumanKategori').value,
          tanggal: document.getElementById('pengumumanTanggal').value,
          isi: document.getElementById('pengumumanIsi').value.trim()
        };
        const tombol = event.target.querySelector('button[type="submit"]');
        tombol.disabled = true;
        try {
          const hasil = await apiRequest('pengumuman', editId === null
            ? { method: 'POST', body: payload }
            : { method: 'PUT', id: editId, body: payload });
          flashDanMuatUlang(hasil.message || 'Pengumuman berhasil disimpan.');
        } catch (error) {
          showToast(error.message, 'error');
        } finally {
          tombol.disabled = false;
        }
      });
    }

    document.addEventListener('click', async (event) => {
      const tombol = event.target.closest('[data-aksi]');
      if (!tombol) return;
      const id = Number(tombol.dataset.id);
      const item = daftarPengumuman.find((baris) => Number(baris.id) === id);
      if (!item) return;
      if (tombol.dataset.aksi === 'detail') {
        document.getElementById('detailPengumumanJudul').textContent = item.judul;
        document.getElementById('detailPengumumanMeta').innerHTML =
          `<span class="pill pill-blue">${escapeHtml(item.kategori || 'Umum')}</span>
           <span class="text-muted small"><i class="ri-calendar-line"></i> ${formatTanggal(item.tanggal)}</span>
           <span class="text-muted small"><i class="ri-user-line"></i> ${escapeHtml(item.penulis || '-')}</span>`;
        document.getElementById('detailPengumumanIsi').textContent = item.isi;
        new bootstrap.Modal(document.getElementById('detailPengumumanModal')).show();
        return;
      }
      if (tombol.dataset.aksi === 'edit') {
        bukaForm(item);
        return;
      }
      if (tombol.dataset.aksi === 'hapus') {
        if (!(await mintaKonfirmasi({
          judul: 'Hapus pengumuman?',
          deskripsi: 'Pengumuman "' + (item.judul || 'ini') + '" akan dihapus permanen.',
          teksTombol: 'Ya, hapus'
        }))) return;
        try {
          const hasil = await apiRequest('pengumuman', { method: 'DELETE', id });
          flashDanMuatUlang(hasil.message || 'Pengumuman berhasil dihapus.');
        } catch (error) {
          showToast(error.message, 'error');
        }
      }
    });

    muatPengumuman();
  </script>
</body>
</html>
