<?php
declare(strict_types=1);
require __DIR__ . '/../auth.php';
requireRole(['hrd', 'manager']);
$bolehUbah = boleh('karyawan.ubah');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Karyawan - PT Cihuy Bersama</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="../transisi.css" />
  <script src="../transisi.js" defer></script>
</head>
<body data-page="karyawan">
  <div class="app">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <div class="main">
      <?php include __DIR__ . '/_topbar.php'; ?>

      <main class="content">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h2 class="page-title mb-1">Data Karyawan</h2>
            <p class="page-subtitle mb-0">
              <?= $bolehUbah ? 'Kelola data karyawan, divisi, status keaktifan, dan kata sandi.' : 'Lihat data karyawan, divisi, dan status keaktifan (mode hanya baca).' ?>
            </p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-history" id="refreshBtn"><i class="ri-refresh-line"></i> Muat ulang</button>
            <?php if ($bolehUbah): ?>
              <button class="btn btn-teal" id="tambahBtn"><i class="ri-add-line"></i> Tambah karyawan</button>
            <?php endif; ?>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-blue"></div><div class="stat-body"><p class="stat-label">Total karyawan</p><h4 id="statTotal">—</h4><span class="stat-note">Terdaftar dalam sistem</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-green"></div><div class="stat-body"><p class="stat-label">Status aktif</p><h4 id="statAktif">—</h4><span class="stat-note">Siap menjalankan shift</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-yellow"></div><div class="stat-body"><p class="stat-label">Jumlah divisi</p><h4 id="statDivisi">—</h4><span class="stat-note">Unit kerja terdaftar</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-blue"></div><div class="stat-body"><p class="stat-label">Rata-rata kehadiran</p><h4 id="statKehadiran">—</h4><span class="stat-note">Rekap bulan berjalan</span></div></div></div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-12">
            <section class="card panel">
              <div class="panel-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                  <h5 class="panel-title mb-0">Daftar karyawan</h5>
                  <div class="d-flex flex-wrap gap-2 align-items-center">
                    <div class="page-search">
                      <i class="ri-search-line" aria-hidden="true"></i>
                      <input type="search" id="tableSearch" placeholder="Cari nama atau NIP..." aria-label="Cari karyawan" />
                    </div>
                    <select class="form-select form-control-custom filter-select" id="divisiFilter" aria-label="Filter divisi">
                      <option value="">Semua divisi</option>
                      <option>Operasional</option><option>Produk</option><option>HRD</option><option>Teknologi</option><option>Keuangan</option>
                    </select>
                    <select class="form-select form-control-custom filter-select" id="statusFilter" aria-label="Filter status">
                      <option value="">Semua status</option><option>Aktif</option><option>Nonaktif</option>
                    </select>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table data-table mb-0">
                    <thead>
                      <tr>
                        <th>KARYAWAN</th><th>DIVISI</th><th>JABATAN</th><th>KONTAK</th><th>MASUK</th><th>STATUS</th>
                        <?php if ($bolehUbah): ?><th class="text-end">AKSI</th><?php endif; ?>
                      </tr>
                    </thead>
                    <tbody id="karyawanRows">
                      <tr><td colspan="<?= $bolehUbah ? 7 : 6 ?>" class="text-center text-muted py-4">Memuat data karyawan...</td></tr>
                    </tbody>
                  </table>
                </div>
                <div class="d-flex flex-wrap justify-content-between gap-2 mt-3">
                  <span class="text-muted small" id="tableInfo">Menampilkan 0 karyawan</span>
                  <span class="text-muted small"><i class="ri-cloud-line"></i> Data dimuat melalui AJAX &amp; JSON</span>
                </div>
              </div>
            </section>
          </div>
        </div>

        <footer class="app-footer d-flex flex-wrap justify-content-between gap-2">
          <span>Data karyawan tersimpan di server dalam format JSON.</span>
          <span>PT Cihuy Bersama &mdash; Sistem Absensi</span>
        </footer>
      </main>
    </div>
  </div>

  <?php if ($bolehUbah): ?>
  <div class="modal fade" id="karyawanModal" tabindex="-1" aria-labelledby="karyawanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <form id="karyawanForm" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="karyawanModalLabel">Tambah karyawan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label for="karyawanNip" class="form-label-custom">NIP karyawan <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-custom" id="karyawanNip" aria-describedby="karyawanNipError" placeholder="Contoh: 2024009" required />
                <small class="text-muted d-block mt-1">Diisi otomatis secara urut saat menambah karyawan.</small>
                <div class="invalid-feedback" id="karyawanNipError"></div>
              </div>
              <div class="col-md-6">
                <label for="karyawanNama" class="form-label-custom">Nama lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-custom" id="karyawanNama" aria-describedby="karyawanNamaError" placeholder="Nama karyawan" required />
                <div class="invalid-feedback" id="karyawanNamaError"></div>
              </div>
              <div class="col-md-6">
                <label for="karyawanDivisi" class="form-label-custom">Divisi</label>
                <select class="form-select form-control-custom" id="karyawanDivisi">
                  <option>Operasional</option><option>Produk</option><option>HRD</option><option>Teknologi</option><option>Keuangan</option>
                </select>
              </div>
              <div class="col-md-6">
                <label for="karyawanJabatan" class="form-label-custom">Jabatan</label>
                <input type="text" class="form-control form-control-custom" id="karyawanJabatan" placeholder="Contoh: Staff Operasional" />
              </div>
              <div class="col-md-6">
                <label for="karyawanEmail" class="form-label-custom">Email</label>
                <input type="email" class="form-control form-control-custom" id="karyawanEmail" aria-describedby="karyawanEmailError" placeholder="nama@cihuybersama.co.id" />
                <div class="invalid-feedback" id="karyawanEmailError"></div>
              </div>
              <div class="col-md-6">
                <label for="karyawanTelepon" class="form-label-custom">Nomor telepon</label>
                <input type="tel" class="form-control form-control-custom" id="karyawanTelepon" placeholder="0812-xxxx-xxxx" />
              </div>
              <div class="col-md-6">
                <label for="karyawanTanggalMasuk" class="form-label-custom">Tanggal masuk <span class="text-danger">*</span></label>
                <input type="date" class="form-control form-control-custom" id="karyawanTanggalMasuk" aria-describedby="karyawanTanggalMasukError" required />
                <div class="invalid-feedback" id="karyawanTanggalMasukError"></div>
              </div>
              <div class="col-md-6">
                <label for="karyawanStatus" class="form-label-custom">Status</label>
                <select class="form-select form-control-custom" id="karyawanStatus"><option>Aktif</option><option>Nonaktif</option></select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-teal" id="simpanBtn"><i class="ri-save-line"></i> Simpan data</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="passwordKaryawanForm" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="passwordModalLabel">Atur kata sandi karyawan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="passwordKaryawanId" />
            <p class="text-muted small mb-3" id="passwordKaryawanInfo"></p>
            <label for="passwordKaryawanBaru" class="form-label-custom">Kata sandi baru <span class="text-danger">*</span></label>
            <div class="d-flex flex-wrap gap-2">
              <input type="text" class="form-control form-control-custom flex-grow-1" id="passwordKaryawanBaru" autocomplete="new-password" minlength="8" placeholder="Minimal 8 karakter" required />
              <button type="button" class="btn btn-history" id="passwordKaryawanGenerate"><i class="ri-refresh-line"></i> Buat otomatis</button>
            </div>
            <small class="text-muted d-block mt-2">Kata sandi disimpan sebagai hash di tabel karyawan dan disinkronkan ke akun login. Jika karyawan belum punya akun, akun akan dibuat dengan username = NIP. Simpan lalu sampaikan ke karyawan.</small>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-teal" id="passwordKaryawanSimpan"><i class="ri-key-line"></i> Simpan kata sandi</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php endif; ?>

  <script>window.bolehUbahKaryawan = <?= $bolehUbah ? 'true' : 'false' ?>;</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="shell.js"></script>
  <script>
    const modalKaryawan = window.bolehUbahKaryawan ? new bootstrap.Modal(document.getElementById('karyawanModal')) : null;
    const modalPassword = window.bolehUbahKaryawan ? new bootstrap.Modal(document.getElementById('passwordModal')) : null;
    const inputIds = ['karyawanNip', 'karyawanNama', 'karyawanEmail', 'karyawanTanggalMasuk'];
    let editId = null;
    let hapusId = null;
    let timerCari;
    let totalKaryawan = 0;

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

    function bersihkanError() {
      inputIds.forEach((id) => setError(id, ''));
    }

    function validasiField(id) {
      const nilai = document.getElementById(id).value.trim();
      if (id === 'karyawanNip') setError(id, nilai === '' ? 'NIP wajib diisi.' : '');
      if (id === 'karyawanNama') setError(id, nilai.length < 3 ? 'Nama minimal 3 karakter.' : '');
      if (id === 'karyawanEmail') setError(id, nilai !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(nilai) ? 'Format email tidak valid.' : '');
      if (id === 'karyawanTanggalMasuk') setError(id, nilai === '' ? 'Tanggal masuk wajib diisi.' : '');
    }

    function validasiForm() {
      inputIds.forEach(validasiField);
      return inputIds.every((id) => !document.getElementById(id).classList.contains('is-invalid'));
    }

    async function muatKaryawan() {
      const tbody = document.getElementById('karyawanRows');
      const colspan = window.bolehUbahKaryawan ? 7 : 6;
      tbody.innerHTML = `<tr><td colspan="${colspan}" class="text-center text-muted py-4">Memuat data...</td></tr>`;
      try {
        const hasil = await apiRequest('karyawan', {
          params: {
            q: document.getElementById('tableSearch').value.trim(),
            divisi: document.getElementById('divisiFilter').value,
            status: document.getElementById('statusFilter').value
          }
        });
        if (!hasil.data.length) {
          tbody.innerHTML = `<tr><td colspan="${colspan}"><p class="empty-state text-center text-muted py-4 mb-0">Tidak ada karyawan yang cocok dengan pencarian.</p></td></tr>`;
        } else {
          tbody.innerHTML = hasil.data.map((pegawai) => {
            const aksi = window.bolehUbahKaryawan
              ? `<td class="text-end"><div class="btn-action-group">
                  <button type="button" class="btn btn-icon-action" data-aksi="password" data-id="${pegawai.id}" aria-label="Atur kata sandi ${escapeHtml(pegawai.nama)}" title="Atur kata sandi"><i class="ri-key-line"></i></button>
                  <button type="button" class="btn btn-icon-action" data-aksi="edit" data-id="${pegawai.id}" aria-label="Ubah data ${escapeHtml(pegawai.nama)}" title="Ubah"><i class="ri-pencil-line"></i></button>
                  <button type="button" class="btn btn-icon-action btn-danger-action" data-aksi="hapus" data-id="${pegawai.id}" aria-label="Hapus data ${escapeHtml(pegawai.nama)}" title="Hapus"><i class="ri-delete-bin-line"></i></button>
                </div></td>`
              : '';
            return `
            <tr>
              <td><div class="d-flex align-items-center gap-2">
                ${avatarTabel(pegawai.nama, pegawai.foto_url)}
                <span class="team-info"><strong>${escapeHtml(pegawai.nama)}</strong><small>${escapeHtml(pegawai.nip)}${pegawai.punya_password ? ' &middot; kata sandi aktif' : ' &middot; belum ada kata sandi'}</small></span>
              </div></td>
              <td>${escapeHtml(pegawai.divisi)}</td>
              <td>${escapeHtml(pegawai.jabatan || '-')}</td>
              <td><span class="d-block">${escapeHtml(pegawai.email || '-')}</span><small class="text-muted">${escapeHtml(pegawai.telepon || '-')}</small></td>
              <td>${formatTanggal(pegawai.tanggal_masuk)}</td>
              <td>${pillStatus(pegawai.status)}</td>
              ${aksi}
            </tr>`;
          }).join('');
        }
        window.daftarKaryawanSaatIni = hasil.data;
        window.nipBerikutnya = hasil.nip_berikutnya || window.nipBerikutnya || '';
        document.getElementById('tableInfo').textContent = `Menampilkan ${hasil.data.length} karyawan dari ${totalKaryawan} yang terdaftar.`;
      } catch (error) {
        tbody.innerHTML = `<tr><td colspan="${colspan}"><p class="empty-state text-center text-danger py-4 mb-0">${escapeHtml(error.message)}</p></td></tr>`;
      }
    }

    async function muatStatistik() {
      try {
        const [semua, ringkasan] = await Promise.all([apiRequest('karyawan'), apiRequest('summary')]);
        totalKaryawan = semua.total;
        let aktif = 0;
        const divisi = new Set();
        semua.data.forEach((pegawai) => {
          if (pegawai.status === 'Aktif') aktif++;
          if (pegawai.divisi) divisi.add(pegawai.divisi);
        });
        document.getElementById('statTotal').textContent = semua.total + ' orang';
        document.getElementById('statAktif').textContent = aktif + ' orang';
        document.getElementById('statDivisi').textContent = divisi.size + ' divisi';
        document.getElementById('statKehadiran').textContent = ringkasan.data.persentase_kehadiran + '%';
      } catch (error) {
        showToast(error.message, 'error');
      }
    }

    function nipOtomatis() {
      if (window.nipBerikutnya) return window.nipBerikutnya;
      const daftar = window.daftarKaryawanSaatIni || [];
      const terbesar = daftar.reduce((maks, pegawai) => {
        const nip = String(pegawai.nip || '');
        return /^\d+$/.test(nip) ? Math.max(maks, Number(nip)) : maks;
      }, 0);
      return terbesar > 0 ? String(terbesar + 1) : '';
    }

    function bukaForm(pegawai) {
      editId = pegawai ? pegawai.id : null;
      document.getElementById('karyawanModalLabel').textContent = pegawai ? 'Ubah data karyawan' : 'Tambah karyawan';
      document.getElementById('karyawanNip').value = pegawai ? pegawai.nip : nipOtomatis();
      document.getElementById('karyawanNama').value = pegawai ? pegawai.nama : '';
      document.getElementById('karyawanDivisi').value = pegawai ? pegawai.divisi : 'Operasional';
      document.getElementById('karyawanJabatan').value = pegawai ? pegawai.jabatan : '';
      document.getElementById('karyawanEmail').value = pegawai ? pegawai.email : '';
      document.getElementById('karyawanTelepon').value = pegawai ? pegawai.telepon : '';
      document.getElementById('karyawanTanggalMasuk').value = pegawai ? pegawai.tanggal_masuk : new Date().toISOString().slice(0, 10);
      document.getElementById('karyawanStatus').value = pegawai ? pegawai.status : 'Aktif';
      bersihkanError();
      modalKaryawan.show();
    }

    function bukaFormPassword(pegawai) {
      document.getElementById('passwordKaryawanId').value = String(pegawai.id);
      document.getElementById('passwordKaryawanInfo').textContent = pegawai.nama + ' (' + pegawai.nip + ') - kata sandi lama akan diganti.';
      document.getElementById('passwordKaryawanBaru').value = '';
      modalPassword.show();
    }

    function passwordOtomatis() {
      const karakter = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$';
      const nilai = new Uint32Array(12);
      if (window.crypto && window.crypto.getRandomValues) {
        window.crypto.getRandomValues(nilai);
      } else {
        for (let i = 0; i < nilai.length; i += 1) nilai[i] = Math.floor(Math.random() * 4294967296);
      }
      document.getElementById('passwordKaryawanBaru').value = Array.from(nilai, (n) => karakter[n % karakter.length]).join('');
    }

    const tombolTambah = document.getElementById('tambahBtn');
    if (tombolTambah) tombolTambah.addEventListener('click', () => bukaForm(null));
    document.getElementById('refreshBtn').addEventListener('click', () => window.location.reload());

    if (window.bolehUbahKaryawan) {
      inputIds.forEach((id) => document.getElementById(id).addEventListener('blur', () => validasiField(id)));

      document.getElementById('karyawanRows').addEventListener('click', async (event) => {
        const tombol = event.target.closest('button[data-aksi]');
        if (!tombol) return;
        const id = Number(tombol.dataset.id);
        const pegawai = (window.daftarKaryawanSaatIni || []).find((item) => Number(item.id) === id);
        if (tombol.dataset.aksi === 'edit') {
          if (pegawai) bukaForm(pegawai);
          return;
        }
        if (tombol.dataset.aksi === 'password') {
          if (pegawai) bukaFormPassword(pegawai);
          return;
        }
        hapusId = id;
        const nama = pegawai ? pegawai.nama : 'karyawan ini';
        if (!(await mintaKonfirmasi({
          judul: 'Hapus data karyawan?',
          deskripsi: 'Data ' + nama + ' dan riwayat absensinya akan dihapus permanen.',
          teksTombol: 'Ya, hapus'
        }))) return;
        try {
          await apiRequest('karyawan', { method: 'DELETE', id: hapusId });
          flashDanMuatUlang('Data karyawan berhasil dihapus.');
        } catch (error) {
          showToast(error.message, 'error');
        }
      });

      document.getElementById('karyawanForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!validasiForm()) return showToast('Periksa kembali field yang ditandai.', 'error');
        const payload = {
          nip: document.getElementById('karyawanNip').value.trim(),
          nama: document.getElementById('karyawanNama').value.trim(),
          divisi: document.getElementById('karyawanDivisi').value,
          jabatan: document.getElementById('karyawanJabatan').value.trim(),
          email: document.getElementById('karyawanEmail').value.trim(),
          telepon: document.getElementById('karyawanTelepon').value.trim(),
          tanggal_masuk: document.getElementById('karyawanTanggalMasuk').value,
          status: document.getElementById('karyawanStatus').value
        };
        const tombol = document.getElementById('simpanBtn');
        tombol.disabled = true;
        try {
          if (editId !== null) {
            await apiRequest('karyawan', { method: 'PUT', id: editId, body: payload });
            flashDanMuatUlang('Data karyawan berhasil diperbarui.');
          } else {
            await apiRequest('karyawan', { method: 'POST', body: payload });
            flashDanMuatUlang('Karyawan baru berhasil ditambahkan.');
          }
        } catch (error) {
          showToast(error.message, 'error');
        } finally {
          tombol.disabled = false;
        }
      });

      document.getElementById('passwordKaryawanGenerate').addEventListener('click', passwordOtomatis);

      document.getElementById('passwordKaryawanForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        const passwordBaru = document.getElementById('passwordKaryawanBaru').value;
        if (passwordBaru.length < 8) return showToast('Kata sandi baru minimal 8 karakter.', 'error');
        const tombol = document.getElementById('passwordKaryawanSimpan');
        tombol.disabled = true;
        try {
          await apiRequest('karyawan_password', {
            method: 'PUT',
            body: {
              karyawan_id: document.getElementById('passwordKaryawanId').value,
              password_baru: passwordBaru
            }
          });
          modalPassword.hide();
          document.getElementById('passwordKaryawanForm').reset();
          showToast('Kata sandi karyawan berhasil diatur.', 'success');
          muatKaryawan();
        } catch (error) {
          showToast(error.message, 'error');
        } finally {
          tombol.disabled = false;
        }
      });

    }

    document.getElementById('tableSearch').addEventListener('input', () => {
      clearTimeout(timerCari);
      timerCari = setTimeout(muatKaryawan, 250);
    });
    document.getElementById('divisiFilter').addEventListener('change', muatKaryawan);
    document.getElementById('statusFilter').addEventListener('change', muatKaryawan);

    window.applyPageFilter = function () {
      document.getElementById('tableSearch').value = window.searchQuery || '';
      muatKaryawan();
    };

    muatKaryawan();
    muatStatistik();
  </script>
</body>
</html>
