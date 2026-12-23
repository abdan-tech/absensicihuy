<?php
declare(strict_types=1);
require __DIR__ . '/../auth.php';
requireLogin();

$storeSekarang = bacaStore();
$absenSayaHariIni = null;
foreach ($storeSekarang['absensi'] ?? [] as $baris) {
    if (($baris['tanggal'] ?? '') === date('Y-m-d') && (int)($baris['karyawan_id'] ?? 0) === currentKaryawanId()) {
        $absenSayaHariIni = $baris;
        break;
    }
}
$jamAwal = date('H:i:s') . ' WIB';
if ($absenSayaHariIni) {
    $statusAwal = $absenSayaHariIni['pulang'] ? 'Absen hari ini selesai' : 'Sudah absen masuk';
    $telatAwal = (int)($absenSayaHariIni['keterlambatan_menit'] ?? 0);
    $rincianAwal = [];
    if (!empty($absenSayaHariIni['masuk'])) {
        $rincianAwal[] = 'Masuk ' . $absenSayaHariIni['masuk'];
    }
    if (!empty($absenSayaHariIni['pulang'])) {
        $rincianAwal[] = 'Pulang ' . $absenSayaHariIni['pulang'];
    }
    $rincianAwal[] = $telatAwal > 0 ? 'Terlambat ' . $telatAwal . ' menit' : 'Tepat waktu';
    $keteranganAwal = implode(' • ', $rincianAwal);
} else {
    $statusAwal = 'Belum absen masuk';
    $keteranganAwal = '';
}
if (superAdmin()) {
    $statusAwal = 'Tidak perlu absen';
    $keteranganAwal = 'Super admin dibebaskan dari absensi harian.';
}
$namaHari = [
    'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
][date('l')] ?? date('l');
$namaBulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
    7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
][(int)date('m')] ?? date('F');
$tanggalAwal = $namaHari . ', ' . date('d') . ' ' . $namaBulan . ' ' . date('Y') . ' - Shift pagi 08.00 sampai 17.00';

$izinAwal = [];
foreach ($storeSekarang['izin'] ?? [] as $izinItem) {
    if (currentRole() === 'karyawan' && (int)($izinItem['karyawan_id'] ?? 0) !== currentKaryawanId()) {
        continue;
    }
    $izinAwal[] = $izinItem;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Beranda - PT Cihuy Bersama</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="../transisi.css" />
  <script src="../transisi.js" defer></script>
</head>
<body data-page="index">
  <div class="app">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <div class="main">
      <?php include __DIR__ . '/_topbar.php'; ?>

      <main class="content overflow-auto no-scrollbar">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h2 class="page-title mb-1" id="sapaan">Selamat datang</h2>
            <p class="page-subtitle mb-0" id="tanggalBeranda"><?= htmlspecialchars($tanggalAwal, ENT_QUOTES, 'UTF-8') ?></p>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-xl-8 col-lg-7">
            <section class="hero-card">
              <div class="hero-deco" aria-hidden="true">
                <svg viewBox="0 0 200 200" fill="none">
                  <circle cx="100" cy="100" r="70" stroke="white" stroke-width="1" opacity=".08" />
                  <circle cx="100" cy="100" r="48" stroke="white" stroke-width="1" opacity=".08" />
                  <path d="M100 8v18M100 174v18M8 100h18M174 100h18" stroke="white" stroke-width="2" stroke-linecap="round" opacity=".18" />
                  <path d="M36 36l12 12M152 152l12 12M164 36l-12 12M48 152l-12 12" stroke="white" stroke-width="2" stroke-linecap="round" opacity=".18" />
                </svg>
              </div>
              <p class="hero-label"><?= superAdmin() ? 'AKSES SUPER ADMIN' : 'STATUS KEHADIRAN HARI INI' ?></p>
              <h3 class="hero-title" id="statusBeranda"><?= htmlspecialchars($statusAwal, ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="hero-time" id="jamBeranda"><?= htmlspecialchars($jamAwal, ENT_QUOTES, 'UTF-8') ?></p>
              <p class="hero-location"><i class="ri-map-pin-line"></i> Lokasi: Kantor / Lapangan</p>
              <?php if (superAdmin()): ?>
                <p class="hero-note mb-0"><i class="ri-shield-user-line"></i> Akses penuh seluruh fitur, tanpa kewajiban absen.</p>
              <?php else: ?>
                <div class="d-flex flex-wrap gap-2 hero-actions">
                  <button class="btn btn-teal" id="btnMasuk"><i class="ri-login-box-line"></i> Absen Masuk</button>
                  <button class="btn btn-dark-custom" id="btnPulang"><i class="ri-logout-box-line"></i> Absen Pulang</button>
                </div>
              <?php endif; ?>
              <p class="hero-location mt-2" id="keteranganBeranda"><?= htmlspecialchars($keteranganAwal, ENT_QUOTES, 'UTF-8') ?></p>
            </section>
          </div>

          <div class="col-xl-4 col-lg-5">
            <section class="card panel h-100">
              <div class="panel-body">
                <h5 class="panel-title">Data Saya</h5>
                <div class="detail-row"><span class="detail-label">Nama</span><span class="detail-value"><?= htmlspecialchars(currentNama(), ENT_QUOTES, 'UTF-8') ?></span></div>
                <div class="detail-row"><span class="detail-label">Divisi</span><span class="detail-value"><?= htmlspecialchars((string)(currentUser()['divisi'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></span></div>
                <div class="detail-row"><span class="detail-label">Jabatan</span><span class="detail-value"><?= htmlspecialchars((string)(currentUser()['jabatan'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></span></div>
                <div class="detail-row"><span class="detail-label">Peran</span><span class="pill pill-green"><?= htmlspecialchars(labelRole(currentRole()), ENT_QUOTES, 'UTF-8') ?></span></div>
              </div>
            </section>
          </div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-6 col-xl-3">
            <div class="card panel stat-card"><div class="stat-bar bar-blue"></div><div class="stat-body">
              <p class="stat-label">Hadir bulan ini</p><h4 id="statHadirBeranda">—</h4><span class="stat-note">Hadir + terlambat</span>
            </div></div>
          </div>
          <div class="col-6 col-xl-3">
            <div class="card panel stat-card"><div class="stat-bar bar-yellow"></div><div class="stat-body">
              <p class="stat-label">Terlambat</p><h4 id="statTerlambatBeranda">—</h4><span class="stat-note">Bulan berjalan</span>
            </div></div>
          </div>
          <div class="col-6 col-xl-3">
            <div class="card panel stat-card"><div class="stat-bar bar-green"></div><div class="stat-body">
              <?php if (currentRole() === 'karyawan'): ?>
                <p class="stat-label">Kehadiran saya</p><h4 id="statKaryawanBeranda">—</h4><span class="stat-note">Persentase pribadi</span>
              <?php else: ?>
                <p class="stat-label">Total karyawan</p><h4 id="statKaryawanBeranda">—</h4><span class="stat-note">Terdaftar dalam sistem</span>
              <?php endif; ?>
            </div></div>
          </div>
          <div class="col-6 col-xl-3">
            <div class="card panel stat-card"><div class="stat-bar bar-blue"></div><div class="stat-body">
              <p class="stat-label">Persentase kehadiran</p><h4 id="statPersentaseBeranda">—</h4><span class="stat-note">Target 90%</span>
            </div></div>
          </div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-xl-8">
            <section class="card panel chart-panel h-100">
              <div class="panel-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                  <div>
                    <h5 class="panel-title">Kolaborasi 7 hari terakhir</h5>
                    <p class="panel-subtitle">Persentase kehadiran harian tim</p>
                  </div>
                  <div class="day-filters d-flex gap-1 flex-wrap" id="dayFilters">
                    <button class="day-filter active" data-index="0">Senin</button>
                    <button class="day-filter" data-index="1">Selasa</button>
                    <button class="day-filter" data-index="2">Rabu</button>
                    <button class="day-filter" data-index="3">Kamis</button>
                    <button class="day-filter" data-index="4">Jumat</button>
                    <button class="day-filter" data-index="5">Sabtu</button>
                  </div>
                </div>
                <div class="chart-wrap">
                  <svg viewBox="0 0 640 190" preserveAspectRatio="none" role="img" aria-label="Grafik kehadiran 7 hari terakhir">
                    <line x1="45" y1="25" x2="630" y2="25" class="grid-line" />
                    <line x1="45" y1="80" x2="630" y2="80" class="grid-line" />
                    <line x1="45" y1="135" x2="630" y2="135" class="grid-line" />
                    <text x="12" y="29" class="axis-text">100</text>
                    <text x="12" y="84" class="axis-text">90</text>
                    <text x="12" y="139" class="axis-text">80</text>
                    <polyline id="chartLine" class="chart-line" points="" />
                    <g id="chartDots"></g>
                    <g id="chartLabels"></g>
                  </svg>
                </div>
              </div>
            </section>
          </div>

          <div class="col-xl-4">
            <section class="card panel h-100">
              <div class="panel-body">
                <h5 class="panel-title">Absen hari ini</h5>
                <div class="legend d-flex flex-wrap gap-3">
                  <span><i class="dot dot-green"></i> Hadir</span>
                  <span><i class="dot dot-yellow"></i> Izin</span>
                  <span><i class="dot dot-red"></i> Sakit</span>
                  <span><i class="dot dot-gray"></i> &alpha; (Alpha)</span>
                </div>
                <ul class="people-list list-unstyled mb-0" id="peopleList"></ul>
              </div>
            </section>
          </div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-lg-6">
            <section class="card panel h-100">
              <div class="panel-body">
                <h5 class="panel-title">Aktivitas terbaru</h5>
                <ul class="timeline list-unstyled mb-0" id="activityList"></ul>
              </div>
            </section>
          </div>

          <div class="col-lg-6 d-flex flex-column gap-3">
            <section class="card panel">
              <div class="panel-body">
                <h5 class="panel-title">Catatan izin</h5>
                <div class="table-responsive">
                  <table class="table leave-table mb-0">
                    <thead><tr><th>JENIS</th><th>TANGGAL</th><th>STATUS</th></tr></thead>
                    <tbody id="catatanIzin">
                      <?php if (!$izinAwal): ?>
                        <tr><td colspan="3" class="text-center text-muted py-3">Belum ada pengajuan izin.</td></tr>
                      <?php else: ?>
                        <?php foreach (array_slice($izinAwal, -4) as $izinItem): ?>
                          <tr>
                            <td><?= htmlspecialchars((string)($izinItem['jenis'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars(tanggalPendek((string)($izinItem['tanggal'] ?? '')), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="pill <?= kelasPill((string)($izinItem['status'] ?? '')) ?>"><?= htmlspecialchars((string)($izinItem['status'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></span></td>
                          </tr>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>

            <?php if (currentRole() !== 'karyawan'): ?>
            <section class="card panel">
              <div class="panel-body">
                <h5 class="panel-title">Tim saya</h5>
                <ul class="team-list list-unstyled mb-0" id="teamList"></ul>
              </div>
            </section>
            <?php endif; ?>
          </div>
        </div>

        <footer class="app-footer d-flex flex-wrap justify-content-between gap-2">
          <span id="footerTime">Belum diperbarui</span>
          <span>PT Cihuy Bersama &mdash; Sistem Absensi</span>
        </footer>
      </main>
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
    window.namaSaya = <?= json_encode(currentNama()) ?>;
    window.karyawanSayaId = <?= currentKaryawanId() ?>;
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="shell.js"></script>
  <script src="script.js"></script>
</body>
</html>
