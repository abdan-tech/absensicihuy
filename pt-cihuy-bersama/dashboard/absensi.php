<?php
declare(strict_types=1);
require __DIR__ . '/../auth.php';
requireLogin();

$namaHari = [
  'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
  'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
][date('l')] ?? date('l');
$namaBulan = [
  1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
  7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
][(int)date('m')] ?? date('F');
$labelTanggal = $namaHari . ', ' . date('d') . ' ' . $namaBulan . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Absensi - PT Cihuy Bersama</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="../transisi.css" />
  <script src="../transisi.js" defer></script>
</head>
<body data-page="absensi">
  <div class="app">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <div class="main">
      <?php include __DIR__ . '/_topbar.php'; ?>

      <main class="content">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h2 class="page-title mb-1">Absensi</h2>
            <p class="page-subtitle mb-0" id="tanggalHariIni"><?= htmlspecialchars($labelTanggal, ENT_QUOTES, 'UTF-8') ?> - Shift pagi 08.00 sampai 17.00</p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <?php if (boleh('absensi.ubah')): ?>
              <button class="btn btn-history" data-bs-toggle="modal" data-bs-target="#absensiModal"><i class="ri-add-line"></i> Tambah absensi</button>
            <?php endif; ?>
            <button class="btn btn-teal" data-bs-toggle="modal" data-bs-target="#izinModal"><i class="ri-add-line"></i> Ajukan izin</button>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-xl-8">
            <section class="hero-card clock-card">
              <div class="hero-deco" aria-hidden="true">
                <svg viewBox="0 0 200 200" fill="none">
                  <circle cx="100" cy="100" r="70" stroke="white" stroke-width="1" opacity=".08" />
                  <circle cx="100" cy="100" r="48" stroke="white" stroke-width="1" opacity=".08" />
                  <path d="M100 8v18M100 174v18M8 100h18M174 100h18" stroke="white" stroke-width="2" stroke-linecap="round" opacity=".18" />
                </svg>
              </div>
              <p class="hero-label">WAKTU SEKARANG</p>
              <h3 class="hero-title clock-time" id="liveClock">--:--:--</h3>
              <p class="hero-location"><i class="ri-map-pin-line"></i> Head Office - Jakarta</p>
              <div class="clock-status" id="clockStatus">
                <span class="clock-status-info"><?= superAdmin() ? 'Tidak perlu clock in' : 'Belum clock in' ?></span>
              </div>
              <?php if (superAdmin()): ?>
                <p class="hero-note mt-2 mb-0"><i class="ri-shield-user-line"></i> Super admin dibebaskan dari absensi, namun tetap dapat mengelola seluruh data.</p>
              <?php else: ?>
                <div class="d-flex flex-wrap gap-2 hero-actions">
                  <button class="btn btn-teal" id="clockIn"><i class="ri-login-box-line"></i> Absen Masuk</button>
                  <button class="btn btn-dark-custom" id="clockOut"><i class="ri-logout-box-line"></i> Absen Pulang</button>
                </div>
              <?php endif; ?>
            </section>
          </div>
          <div class="col-xl-4">
            <section class="card panel h-100">
              <div class="panel-body">
                <h5 class="panel-title">Ringkasan <?= currentRole() === 'karyawan' ? 'saya' : 'hari ini' ?></h5>
                <div class="summary-grid">
                  <div><span>Hadir</span><strong id="summaryHadir">—</strong></div>
                  <div><span>Terlambat</span><strong id="summaryTerlambat">—</strong></div>
                  <div><span>Izin</span><strong id="summaryIzin">—</strong></div>
                  <div><span>Rata-rata jam</span><strong id="summaryDurasi">—</strong></div>
                </div>
              </div>
            </section>
          </div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-xl-12">
            <section class="card panel h-full">
              <div class="panel-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                  <h5 class="panel-title mb-0">Riwayat absensi <?= currentRole() === 'karyawan' ? 'saya' : '' ?></h5>
                  <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="filter-tabs" id="absenFilters">
                      <button class="filter-tab active" data-filter="semua">Semua</button>
                      <button class="filter-tab" data-filter="hadir">Hadir</button>
                      <button class="filter-tab" data-filter="terlambat">Terlambat</button>
                      <button class="filter-tab" data-filter="izin">Izin</button>
                    </div>
                    <label class="text-muted small mb-0" for="filterTanggalAbsen">Tanggal</label>
                    <input type="date" class="form-control form-control-custom filter-select" id="filterTanggalAbsen" value="<?= date('Y-m-d') ?>" aria-label="Pilih hari riwayat absensi" />
                    <button type="button" class="filter-tab d-none" id="resetTanggalAbsen" title="Kembali ke hari ini"><i class="ri-calendar-check-line"></i> Hari ini</button>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table data-table absen-table mb-0">
                    <thead>
                      <tr>
                        <?php if (boleh('absensi.lihat_semua')): ?><th class="absen-nama-col">KARYAWAN</th><?php endif; ?>
                        <th>TANGGAL</th><th>MASUK</th><th>PULANG</th><th>DURASI</th><th>TELAT</th><th>STATUS</th><th class="text-end">AKSI</th>
                      </tr>
                    </thead>
                    <tbody id="absenRows">
                      <tr><td colspan="<?= boleh('absensi.lihat_semua') ? 8 : 7 ?>" class="text-center text-muted py-4">Memuat riwayat absensi...</td></tr>
                    </tbody>
                  </table>
                  <p class="empty-state text-center text-muted py-4 d-none">Tidak ada data yang cocok.</p>
                </div>
              </div>
            </section>
          </div>

          <div class="col-xl-12">
            <section class="card panel h-100">
              <div class="panel-body d-flex flex-column">
                <h5 class="panel-title">Pengajuan izin</h5>
                <div class="table-responsive">
                  <table class="table data-table mb-0">
                    <thead><tr><th>JENIS</th><th>TANGGAL</th><th>SURAT</th><th>STATUS</th><?php if (boleh('izin.setujui')): ?><th class="text-end">AKSI</th><?php endif; ?></tr></thead>
                    <tbody id="izinRows">
                      <tr><td colspan="<?= boleh('izin.setujui') ? 5 : 4 ?>" class="text-center text-muted py-4">Memuat pengajuan izin...</td></tr>
                    </tbody>
                  </table>
                </div>
                <p class="text-muted small mt-auto mb-0">Ajukan izin baru melalui tombol di atas.</p>
              </div>
            </section>
          </div>
        </div>

        <footer class="app-footer d-flex flex-wrap justify-content-between gap-2">
          <span id="footerAbsensi">Data diperbarui saat halaman dimuat.</span>
          <span>PT Cihuy Bersama - Sistem Absensi</span>
        </footer>
      </main>
    </div>
  </div>

  <?php if (boleh('absensi.ubah')): ?>
  <div class="modal fade" id="absensiModal" tabindex="-1" aria-labelledby="absensiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="absensiForm" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="absensiModalLabel">Tambah absensi manual</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="absensiKaryawan" class="form-label-custom">Karyawan</label>
              <select class="form-select form-control-custom" id="absensiKaryawan" required></select>
            </div>
            <div class="mb-3">
              <label for="absensiTanggal" class="form-label-custom">Tanggal</label>
              <input type="date" class="form-control form-control-custom" id="absensiTanggal" required />
            </div>
            <div class="row g-3">
              <div class="col-6"><label for="absensiMasuk" class="form-label-custom">Jam masuk</label><input type="time" class="form-control form-control-custom" id="absensiMasuk" required /></div>
              <div class="col-6"><label for="absensiPulang" class="form-label-custom">Jam pulang</label><input type="time" class="form-control form-control-custom" id="absensiPulang" /></div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-teal">Simpan absensi</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <div class="modal fade" id="izinModal" tabindex="-1" aria-labelledby="izinModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="izinModalLabel">Ajukan izin</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form id="izinForm" novalidate>
          <div class="modal-body">
            <div class="mb-3">
              <label for="izinJenis" class="form-label-custom">Jenis izin <span class="text-danger">*</span></label>
              <select class="form-select form-control-custom" id="izinJenis" aria-describedby="izinJenisError" required>
                <option value="">Pilih jenis izin</option>
                <option>Cuti tahunan</option><option>Izin sakit</option><option>Izin keperluan</option>
              </select>
              <div class="invalid-feedback" id="izinJenisError"></div>
            </div>
            <div class="mb-3">
              <label for="izinTanggal" class="form-label-custom">Tanggal <span class="text-danger">*</span></label>
              <input type="date" class="form-control form-control-custom" id="izinTanggal" aria-describedby="izinTanggalError" required />
              <div class="invalid-feedback" id="izinTanggalError"></div>
            </div>
            <div class="mb-3">
              <label for="izinKeterangan" class="form-label-custom">Keterangan <span class="text-danger">*</span></label>
              <textarea class="form-control form-control-custom" id="izinKeterangan" rows="3" placeholder="Tulis alasan izin..." aria-describedby="izinKeteranganError" required></textarea>
              <div class="invalid-feedback" id="izinKeteranganError"></div>
            </div>
            <div class="mb-0 d-none" id="izinSuratGrup">
              <label for="izinSurat" class="form-label-custom">Surat sakit <span class="text-muted small">(opsional)</span></label>
              <input type="file" class="form-control form-control-custom" id="izinSurat" accept="image/jpeg,image/png,image/webp,image/gif,application/pdf" />
              <p class="text-muted small mt-1 mb-0">Unggah surat keterangan dokter bila ada. Format JPG, PNG, WEBP, GIF, atau PDF (maks. 3 MB).</p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-teal">Kirim pengajuan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detailModalLabel">Detail absensi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="detail-row"><span class="detail-label">Karyawan</span><span class="detail-value" id="detailNama"></span></div>
          <div class="detail-row"><span class="detail-label">Tanggal</span><span class="detail-value" id="detailTanggal"></span></div>
          <div class="detail-row"><span class="detail-label">Masuk</span><span class="detail-value" id="detailMasuk"></span></div>
          <div class="detail-row"><span class="detail-label">Pulang</span><span class="detail-value" id="detailPulang"></span></div>
          <div class="detail-row"><span class="detail-label">Durasi</span><span class="detail-value" id="detailDurasi"></span></div>
          <div class="detail-row"><span class="detail-label">Keterlambatan</span><span class="detail-value" id="detailTelat"></span></div>
          <div class="detail-row"><span class="detail-label">Lokasi</span><span class="detail-value" id="detailLokasi"></span></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-teal" data-bs-dismiss="modal">Tutup</button></div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="belumJamAbsenModal" tabindex="-1" aria-labelledby="belumJamAbsenLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="belumJamAbsenLabel">Absen belum dibuka</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body text-center py-4">
          <div class="modal-notice-icon"><i class="ri-time-line"></i></div>
          <p class="fw-semibold mb-1">Absen masuk hanya dibuka pukul <span id="jamMasukModal">08.00 WIB</span></p>
          <p class="text-muted small mb-0" id="waktuSekarangModal">Saat ini belum saatnya absen masuk.</p>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-teal" data-bs-dismiss="modal">Mengerti</button></div>
      </div>
    </div>
  </div>

  <script>
    window.roleSaya = <?= json_encode(currentRole()) ?>;
    window.jamMasuk = <?= json_encode(JAM_MASUK_DEFAULT) ?>;
    window.karyawanSayaId = <?= currentKaryawanId() ?>;
    window.lihatSemua = <?= boleh('absensi.lihat_semua') ? 'true' : 'false' ?>;
    window.bolehHapusAbsen = <?= boleh('absensi.ubah') ? 'true' : 'false' ?>;
    window.bolehSetujuiIzin = <?= boleh('izin.setujui') ? 'true' : 'false' ?>;
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="shell.js"></script>
  <script>
    const clockEl = document.getElementById('liveClock');
    const statusEl = document.getElementById('clockStatus');
    const tombolMasuk = document.getElementById('clockIn');
    const tombolPulang = document.getElementById('clockOut');
    const izinIds = ['izinJenis', 'izinTanggal', 'izinKeterangan'];
    const filterTanggalAbsen = document.getElementById('filterTanggalAbsen');
    const resetTanggalAbsen = document.getElementById('resetTanggalAbsen');
    const tanggalHariIni = filterTanggalAbsen.value;
    let dataAbsen = [];
    let dataIzin = [];
    let absenHariIni = null;

    function jamWIB() {
      const sekarang = new Date(Date.now() + 7 * 60 * 60 * 1000);
      return [sekarang.getUTCHours(), sekarang.getUTCMinutes(), sekarang.getUTCSeconds()]
        .map((bagian) => String(bagian).padStart(2, '0'))
        .join(':');
    }

    function jamHHMM() {
      return jamWIB().slice(0, 5);
    }

    function tampilkanModalBelumJam() {
      const modal = document.getElementById('belumJamAbsenModal');
      if (!modal) return showToast('Absen masuk baru dibuka pukul ' + window.jamMasuk + ' WIB.', 'error');
      document.getElementById('jamMasukModal').textContent = window.jamMasuk.replace(':', '.') + ' WIB';
      document.getElementById('waktuSekarangModal').textContent = 'Saat ini pukul ' + jamWIB() + ' WIB. Silakan absen saat jam masuk tiba.';
      try {
        new bootstrap.Modal(modal).show();
      } catch (error) {
        showToast('Absen masuk baru dibuka pukul ' + window.jamMasuk + ' WIB.', 'error');
      }
    }

    function perbaruiJam() {
      clockEl.textContent = jamWIB() + ' WIB';
      if (window.roleSaya !== 'superadmin' && !absenHariIni) perbaruiStatusClock();
    }
    perbaruiJam();
    setInterval(perbaruiJam, 1000);

    function durasiKeMenit(teks) {
      const cocok = /^(\d+)j\s*(\d+)m$/.exec(teks || '');
      return cocok ? Number(cocok[1]) * 60 + Number(cocok[2]) : 0;
    }

    function formatTelat(menit) {
      if (menit < 60) return menit + ' menit';
      const jam = Math.floor(menit / 60);
      const sisa = menit % 60;
      return sisa > 0 ? jam + 'j ' + sisa + 'm' : jam + ' jam';
    }

    function aturStatus(teks, items) {
      statusEl.innerHTML = '';
      const info = document.createElement('span');
      info.className = 'clock-status-info';
      info.textContent = teks;
      statusEl.appendChild(info);
      if (!items.length) return;
      const baris = document.createElement('div');
      baris.className = 'clock-chip-row';
      items.forEach((item) => {
        const chip = document.createElement('span');
        chip.className = 'clock-chip' + (item.kelas ? ' ' + item.kelas : '');
        const ikon = document.createElement('i');
        ikon.className = item.ikon;
        const teksChip = document.createElement('span');
        teksChip.textContent = item.teks;
        chip.append(ikon, teksChip);
        baris.appendChild(chip);
      });
      statusEl.appendChild(baris);
    }

    function perbaruiStatusClock() {
      if (window.roleSaya === 'superadmin') {
        aturStatus('Tidak perlu clock in', []);
        return;
      }
      if (!absenHariIni) {
        const belumSaatnya = jamHHMM() < window.jamMasuk;
        if (belumSaatnya) {
          aturStatus('Absen masuk belum dibuka', [{ ikon: 'ri-time-line', teks: 'Dibuka pukul ' + window.jamMasuk + ' WIB' }]);
          tombolMasuk.classList.add('absen-locked');
          tombolMasuk.title = 'Dibuka pukul ' + window.jamMasuk + ' WIB';
        } else {
          aturStatus('Belum clock in', []);
          tombolMasuk.classList.remove('absen-locked');
          tombolMasuk.removeAttribute('title');
        }
        tombolMasuk.disabled = false;
        tombolPulang.disabled = true;
        return;
      }
      tombolMasuk.classList.remove('absen-locked');
      const telat = absenHariIni.keterlambatan_menit;
      const items = [{ ikon: 'ri-login-box-line', teks: 'Clock in ' + absenHariIni.masuk }];
      if (absenHariIni.pulang) {
        items.push({ ikon: 'ri-logout-box-line', teks: 'Pulang ' + absenHariIni.pulang });
      }
      if (telat > 0) {
        items.push({ ikon: 'ri-time-line', teks: 'Terlambat ' + formatTelat(telat), kelas: 'is-late' });
      } else {
        items.push({ ikon: 'ri-checkbox-circle-line', teks: 'Tepat waktu', kelas: 'is-ontime' });
      }
      aturStatus(absenHariIni.pulang ? 'Absen hari ini selesai' : 'Sudah clock in', items);
      tombolMasuk.disabled = true;
      tombolPulang.disabled = Boolean(absenHariIni.pulang);
    }

    async function muatRingkasan() {
      try {
        const hasil = await apiRequest('summary');
        const data = hasil.data;
        document.getElementById('tanggalHariIni').textContent =
          new Date(data.today + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' }) +
          ' - Shift pagi 08.00 sampai 17.00';
        document.getElementById('summaryHadir').textContent = data.hadir_hari_ini;
        document.getElementById('summaryTerlambat').textContent = data.terlambat_hari_ini;
        document.getElementById('summaryIzin').textContent = data.izin_hari_ini;
        document.getElementById('footerAbsensi').textContent = 'Data diperbarui ' + new Date().toLocaleString('id-ID');
        absenHariIni = data.absensi_hari_ini.find((item) => Number(item.karyawan_id) === window.karyawanSayaId) || null;
        perbaruiStatusClock();
      } catch (error) {
        showToast(error.message, 'error');
      }
    }

    function formatHariLengkap(iso) {
      if (!iso) return 'Tanggal tidak diketahui';
      const tanggal = new Date(iso + 'T00:00:00');
      if (Number.isNaN(tanggal.getTime())) return iso;
      return tanggal.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
    }

    function renderAbsen() {
      const tbody = document.getElementById('absenRows');
      const colspan = window.lihatSemua ? 8 : 7;
      const tanggal = filterTanggalAbsen.value;
      if (!dataAbsen.length) {
        tbody.innerHTML = `<tr><td colspan="${colspan}"><p class="empty-state text-center text-muted py-4 mb-0">Belum ada data absensi pada ${escapeHtml(formatHariLengkap(tanggal))}.</p></td></tr>`;
        return;
      }
      const judulGrup = `<tr class="absen-group-row" data-grup-tanggal="${escapeHtml(tanggal)}">
        <td colspan="${colspan}"><span class="absen-group-label"><i class="ri-calendar-line"></i><strong>${escapeHtml(formatHariLengkap(tanggal))}</strong></span><span class="absen-group-count">${dataAbsen.length} data</span></td>
      </tr>`;
      const baris = dataAbsen.map((absen) => {
        const namaCell = window.lihatSemua ? `<td class="absen-nama-col">${escapeHtml(absen.nama)}</td>` : '';
        const hapusBtn = window.bolehHapusAbsen
          ? `<button type="button" class="btn btn-icon-action btn-danger-action" data-aksi="hapus" data-id="${absen.id}" aria-label="Hapus absensi ${formatTanggal(absen.tanggal)}" title="Hapus"><i class="ri-delete-bin-line"></i></button>`
          : '';
        return `
        <tr data-id="${absen.id}" data-tanggal="${escapeHtml(tanggal)}" data-status="${escapeHtml(String(absen.status).toLowerCase())}">
          ${namaCell}
          <td>${formatTanggal(absen.tanggal)}</td>
          <td>${escapeHtml(absen.masuk || '-')}</td>
          <td>${escapeHtml(absen.pulang || '-')}</td>
          <td>${escapeHtml(absen.durasi || '-')}</td>
          <td>${absen.keterlambatan_menit > 0 ? '<span class="pill pill-yellow">' + absen.keterlambatan_menit + ' mnt</span>' : '<span class="text-muted">-</span>'}</td>
          <td>${pillStatus(absen.status)}</td>
          <td class="text-end"><div class="btn-action-group">
            <button type="button" class="btn btn-link-teal btn-link-teal-text btn-detail" data-aksi="detail" data-id="${absen.id}">Detail</button>
            ${hapusBtn}
          </div></td>
        </tr>`;
      }).join('');
      tbody.innerHTML = judulGrup + baris;
    }

    async function muatAbsensi() {
      const tbody = document.getElementById('absenRows');
      tbody.innerHTML = `<tr><td colspan="${window.lihatSemua ? 8 : 7}" class="text-center text-muted py-4">Memuat riwayat absensi...</td></tr>`;
      try {
        const hasil = await apiRequest('absensi', { params: { tanggal: filterTanggalAbsen.value } });
        dataAbsen = hasil.data;
        let totalMenit = 0;
        let jumlah = 0;
        dataAbsen.forEach((absen) => {
          const menit = durasiKeMenit(absen.durasi);
          if (menit > 0) { totalMenit += menit; jumlah++; }
        });
        const rata = jumlah > 0 ? Math.round(totalMenit / jumlah) : 0;
        document.getElementById('summaryDurasi').textContent = rata > 0 ? Math.floor(rata / 60) + 'j ' + (rata % 60) + 'm' : '-';
        renderAbsen();
        applyPageFilter();
      } catch (error) {
        tbody.innerHTML = `<tr><td colspan="${window.lihatSemua ? 8 : 7}"><p class="empty-state text-center text-danger py-4 mb-0">${escapeHtml(error.message)}</p></td></tr>`;
      }
    }

    function renderIzin() {
      const tbody = document.getElementById('izinRows');
      const colspan = window.bolehSetujuiIzin ? 5 : 4;
      if (!dataIzin.length) {
        tbody.innerHTML = `<tr><td colspan="${colspan}" class="text-center text-muted py-4">Belum ada pengajuan izin.</td></tr>`;
        return;
      }
      tbody.innerHTML = dataIzin.slice(0, 6).map((izin) => {
        const aksi = window.bolehSetujuiIzin
          ? (izin.status === 'Menunggu'
            ? `<td class="text-end"><div class="btn-action-group">
                <button type="button" class="btn btn-link-teal btn-link-teal-text" data-izin-aksi="Disetujui" data-id="${izin.id}">Setujui</button>
                <button type="button" class="btn btn-link-teal btn-link-teal-text text-danger" data-izin-aksi="Ditolak" data-id="${izin.id}">Tolak</button>
              </div></td>`
            : '<td></td>')
          : '';
        const surat = izin.surat_sakit_url
          ? `<a href="${escapeHtml(izin.surat_sakit_url)}" target="_blank" rel="noopener" title="Lihat surat sakit"><i class="ri-file-text-line"></i> Lihat</a>`
          : '<span class="text-muted">-</span>';
        return `<tr data-search>
          <td>${escapeHtml(izin.jenis)}</td>
          <td>${formatTanggal(izin.tanggal)}</td>
          <td>${surat}</td>
          <td>${pillStatus(izin.status)}</td>
          ${aksi}
        </tr>`;
      }).join('');
    }

    async function muatIzin() {
      try {
        const hasil = await apiRequest('izin');
        dataIzin = hasil.data;
        renderIzin();
      } catch (error) {
        showToast(error.message, 'error');
      }
    }

    async function lakukanAbsen(jenis) {
      if (jenis === 'masuk' && jamHHMM() < window.jamMasuk) {
        tampilkanModalBelumJam();
        perbaruiStatusClock();
        return;
      }
      const tombol = jenis === 'masuk' ? tombolMasuk : tombolPulang;
      tombol.disabled = true;
      try {
        const hasil = await apiRequest('clock', { method: 'POST', body: { jenis } });
        flashDanMuatUlang(hasil.message);
      } catch (error) {
        showToast(error.message, 'error');
      } finally {
        perbaruiStatusClock();
      }
    }

    if (tombolMasuk) tombolMasuk.addEventListener('click', () => lakukanAbsen('masuk'));
    if (tombolPulang) tombolPulang.addEventListener('click', () => lakukanAbsen('pulang'));

    window.applyPageFilter = function () {
      const filter = document.querySelector('#absenFilters .filter-tab.active').dataset.filter;
      const query = window.searchQuery || '';
      let terlihat = 0;
      document.querySelectorAll('#absenRows tr[data-grup-tanggal]').forEach((grup) => {
        let grupTerlihat = 0;
        let baris = grup.nextElementSibling;
        while (baris && baris.dataset.id) {
          const cocokFilter = filter === 'semua' || baris.dataset.status === filter;
          const teksHari = formatHariLengkap(baris.dataset.tanggal).toLowerCase();
          const cocokQuery = !query || baris.textContent.toLowerCase().includes(query) || teksHari.includes(query);
          const tampil = cocokFilter && cocokQuery;
          baris.style.display = tampil ? '' : 'none';
          if (tampil) { terlihat++; grupTerlihat++; }
          baris = baris.nextElementSibling;
        }
        grup.style.display = grupTerlihat > 0 ? '' : 'none';
      });
      const kosong = document.querySelector('#absenRows').closest('.table-responsive').parentElement.querySelector('.empty-state');
      if (kosong) kosong.classList.toggle('d-none', terlihat > 0);
    };

    document.querySelectorAll('#absenFilters .filter-tab').forEach((button) => {
      button.addEventListener('click', () => {
        document.querySelectorAll('#absenFilters .filter-tab').forEach((item) => item.classList.remove('active'));
        button.classList.add('active');
        applyPageFilter();
      });
    });

    filterTanggalAbsen.addEventListener('change', () => {
      resetTanggalAbsen.classList.toggle('d-none', filterTanggalAbsen.value === tanggalHariIni);
      muatAbsensi();
    });
    resetTanggalAbsen.addEventListener('click', () => {
      filterTanggalAbsen.value = tanggalHariIni;
      resetTanggalAbsen.classList.add('d-none');
      muatAbsensi();
    });

    document.getElementById('absenRows').addEventListener('click', async (event) => {
      const tombol = event.target.closest('button[data-aksi]');
      if (!tombol) return;
      const id = Number(tombol.dataset.id);
      const absen = dataAbsen.find((item) => Number(item.id) === id);
      if (tombol.dataset.aksi === 'detail' && absen) {
        document.getElementById('detailNama').textContent = absen.nama || '-';
        document.getElementById('detailTanggal').textContent = formatTanggal(absen.tanggal);
        document.getElementById('detailMasuk').textContent = absen.masuk || '-';
        document.getElementById('detailPulang').textContent = absen.pulang || '-';
        document.getElementById('detailDurasi').textContent = absen.durasi || '-';
        document.getElementById('detailTelat').textContent = absen.keterlambatan_menit > 0 ? absen.keterlambatan_menit + ' menit' : 'Tidak ada';
        document.getElementById('detailLokasi').textContent = absen.lokasi || '-';
        new bootstrap.Modal(document.getElementById('detailModal')).show();
      } else if (tombol.dataset.aksi === 'hapus') {
        if (!(await mintaKonfirmasi({
          judul: 'Hapus data absensi?',
          deskripsi: 'Data absensi ' + (absen ? formatTanggal(absen.tanggal) : 'ini') + ' akan dihapus permanen.',
          teksTombol: 'Ya, hapus'
        }))) return;
        try {
          await apiRequest('absensi', { method: 'DELETE', id });
          flashDanMuatUlang('Data absensi berhasil dihapus.');
        } catch (error) {
          showToast(error.message, 'error');
        }
      }
    });

    document.getElementById('izinRows').addEventListener('click', async (event) => {
      const tombol = event.target.closest('button[data-izin-aksi]');
      if (!tombol) return;
      try {
        await apiRequest('izin', { method: 'PUT', id: Number(tombol.dataset.id), body: { status: tombol.dataset.izinAksi } });
        flashDanMuatUlang('Status pengajuan izin diperbarui.');
      } catch (error) {
        showToast(error.message, 'error');
      }
    });

    function setIzinError(id, pesan) {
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

    function validasiIzin() {
      let valid = true;
      izinIds.forEach((id) => {
        const nilai = document.getElementById(id).value.trim();
        let pesan = '';
        if (id === 'izinJenis' && nilai === '') pesan = 'Pilih jenis izin.';
        if (id === 'izinTanggal' && nilai === '') pesan = 'Tanggal wajib diisi.';
        if (id === 'izinKeterangan' && nilai.length < 5) pesan = 'Keterangan minimal 5 karakter.';
        setIzinError(id, pesan);
        if (pesan) valid = false;
      });
      return valid;
    }

    izinIds.forEach((id) => {
      document.getElementById(id).addEventListener('blur', () => {
        const nilai = document.getElementById(id).value.trim();
        if (id === 'izinKeterangan') setIzinError(id, nilai.length > 0 && nilai.length < 5 ? 'Keterangan minimal 5 karakter.' : '');
        else setIzinError(id, nilai === '' ? 'Field ini wajib diisi.' : '');
      });
    });

    const izinJenis = document.getElementById('izinJenis');
    const izinSurat = document.getElementById('izinSurat');
    const izinSuratGrup = document.getElementById('izinSuratGrup');

    function perbaruiGrupSurat() {
      izinSuratGrup.classList.toggle('d-none', izinJenis.value !== 'Izin sakit');
    }
    izinJenis.addEventListener('change', perbaruiGrupSurat);
    perbaruiGrupSurat();

    function bacaSuratSakit() {
      if (izinJenis.value !== 'Izin sakit' || izinSurat.files.length === 0) return Promise.resolve('');
      const berkas = izinSurat.files[0];
      const tipeDiterima = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'application/pdf'];
      if (!tipeDiterima.includes(berkas.type)) throw new Error('Format surat sakit harus JPG, PNG, WEBP, GIF, atau PDF.');
      if (berkas.size > 3 * 1024 * 1024) throw new Error('Ukuran surat sakit maksimal 3 MB.');
      return new Promise((resolve, reject) => {
        const pembaca = new FileReader();
        pembaca.onload = () => resolve(String(pembaca.result));
        pembaca.onerror = () => reject(new Error('Surat sakit gagal dibaca.'));
        pembaca.readAsDataURL(berkas);
      });
    }

    document.getElementById('izinModal').addEventListener('hidden.bs.modal', () => {
      izinSurat.value = '';
    });

    document.getElementById('izinForm').addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!validasiIzin()) return showToast('Periksa kembali form pengajuan izin.', 'error');
      const payload = {
        jenis: izinJenis.value,
        tanggal: document.getElementById('izinTanggal').value,
        keterangan: document.getElementById('izinKeterangan').value.trim()
      };
      const tombol = event.target.querySelector('button[type="submit"]');
      tombol.disabled = true;
      try {
        payload.surat_sakit = await bacaSuratSakit();
        await apiRequest('izin', { method: 'POST', body: payload });
        flashDanMuatUlang('Pengajuan izin berhasil dikirim.');
      } catch (error) {
        showToast(error.message, 'error');
      } finally {
        tombol.disabled = false;
      }
    });

    if (window.bolehHapusAbsen) {
      async function muatPilihanKaryawan() {
        try {
          const hasil = await apiRequest('karyawan');
          document.getElementById('absensiKaryawan').innerHTML = hasil.data
            .filter((pegawai) => pegawai.status === 'Aktif')
            .map((pegawai) => `<option value="${pegawai.id}">${escapeHtml(pegawai.nama)} - ${escapeHtml(pegawai.nip)}</option>`)
            .join('');
        } catch (error) {
          showToast(error.message, 'error');
        }
      }
      document.getElementById('absensiForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        const payload = {
          karyawan_id: Number(document.getElementById('absensiKaryawan').value),
          tanggal: document.getElementById('absensiTanggal').value,
          masuk: document.getElementById('absensiMasuk').value,
          pulang: document.getElementById('absensiPulang').value
        };
        if (!payload.karyawan_id || !payload.tanggal || !payload.masuk) return showToast('Lengkapi karyawan, tanggal, dan jam masuk.', 'error');
        const tombol = event.target.querySelector('button[type="submit"]');
        tombol.disabled = true;
        try {
          await apiRequest('absensi', { method: 'POST', body: payload });
          flashDanMuatUlang('Absensi berhasil disimpan.');
        } catch (error) {
          showToast(error.message, 'error');
        } finally {
          tombol.disabled = false;
        }
      });
      muatPilihanKaryawan();
    }

    muatRingkasan();
    muatAbsensi();
    muatIzin();

    if (window.roleSaya !== 'superadmin' && jamHHMM() < window.jamMasuk) tampilkanModalBelumJam();
  </script>
</body>
</html>
