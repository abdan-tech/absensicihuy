<?php
$peranSekarang = currentRole();
$fotoSaya = fotoProfilSaya();
$warnaPeran = ['superadmin' => 'role-superadmin', 'hrd' => 'role-hrd', 'manager' => 'role-manager', 'karyawan' => 'role-karyawan'];

$notifikasi = [];
$ikonKategori = [
    'HRD' => 'ri-shield-user-line text-primary',
    'Operasional' => 'ri-calendar-event-line text-primary',
    'Teknologi' => 'ri-code-line text-primary',
    'Keuangan' => 'ri-money-dollar-circle-line text-primary',
    'Kegiatan' => 'ri-calendar-line text-primary'
];
foreach (array_slice(dataPengumuman(), 0, 3) as $pengumuman) {
    $notifikasi[] = [
        'ikon' => $ikonKategori[(string)$pengumuman['kategori']] ?? 'ri-file-list-3-line text-primary',
        'teks' => (string)$pengumuman['judul'],
        'detail' => (string)$pengumuman['kategori'] . ' · ' . tanggalPendek((string)$pengumuman['tanggal'])
    ];
}

$izinSql = "SELECT nama, jenis, tanggal, status FROM izin WHERE status IN ('Disetujui', 'Ditolak')";
$izinParams = [];
if ($peranSekarang === 'karyawan') {
    $izinSql .= ' AND karyawan_id = :karyawan_id';
    $izinParams['karyawan_id'] = currentKaryawanId();
}
$izinSql .= ' ORDER BY id DESC LIMIT 5';
foreach (array_slice(dbAll($izinSql, $izinParams), 0, 5 - count($notifikasi)) as $izin) {
    $disetujui = (string)$izin['status'] === 'Disetujui';
    $notifikasi[] = [
        'ikon' => $disetujui ? 'ri-checkbox-circle-line text-success' : 'ri-close-circle-line text-danger',
        'teks' => (string)$izin['nama'] . '  -  ' . (string)$izin['jenis'] . ($disetujui ? ' disetujui' : ' ditolak'),
        'detail' => tanggalPendek((string)$izin['tanggal'])
    ];
}
?>
<header class="topbar" id="topbar">
  <div class="d-flex align-items-center gap-3">
    <button class="btn menu-btn d-lg-none" id="menuToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"><i class="ri-menu-line"></i></button>
    <button class="btn menu-btn sidebar-open" id="sidebarOpen" aria-label="Buka sidebar"><i class="ri-menu-line"></i></button>
    <span class="role-badge <?= $warnaPeran[$peranSekarang] ?? 'role-karyawan' ?>">
      <i class="ri-shield-user-line"></i> <?= htmlspecialchars(labelRole($peranSekarang), ENT_QUOTES, 'UTF-8') ?>
    </span>
    <span class="topbar-clock" id="topbarClock" aria-label="Waktu saat ini"><i class="ri-time-line"></i> <?= date('H:i:s') ?> WIB</span>
  </div>
  <div class="d-flex align-items-center gap-2 gap-md-3">
    <div class="search-box">
      <i class="ri-search-line" aria-hidden="true"></i>
      <input type="search" id="globalSearch" placeholder="Cari sesuatu di sini..." aria-label="Cari" />
    </div>
    <div class="position-relative">
      <button class="icon-btn position-relative" id="notifBtn" aria-label="Notifikasi" aria-expanded="false" aria-controls="notifMenu">
        <i class="ri-notification-3-line"></i><span class="notif-dot"<?= $notifikasi ? '' : ' hidden' ?>></span>
      </button>
      <div class="notif-menu" id="notifMenu">
        <div class="notif-menu__header">
          <strong>Notifikasi</strong>
          <button type="button" class="notif-menu__close" id="notifClose" aria-label="Tutup notifikasi"><i class="ri-close-line"></i></button>
        </div>
        <div id="notifDaftar" aria-live="polite">
          <?php if (!$notifikasi): ?>
            <p><i class="ri-information-line text-muted"></i><span>Belum ada notifikasi.</span></p>
          <?php else: ?>
            <?php foreach ($notifikasi as $notif): ?>
              <p>
                <i class="<?= htmlspecialchars($notif['ikon'], ENT_QUOTES, 'UTF-8') ?>"></i>
                <span><?= htmlspecialchars($notif['teks'], ENT_QUOTES, 'UTF-8') ?><small class="d-block text-muted"><?= htmlspecialchars($notif['detail'], ENT_QUOTES, 'UTF-8') ?></small></span>
              </p>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <span class="avatar" title="<?= htmlspecialchars(currentNama(), ENT_QUOTES, 'UTF-8') ?>">
      <?php if ($fotoSaya !== ''): ?>
        <img src="<?= htmlspecialchars($fotoSaya, ENT_QUOTES, 'UTF-8') ?>" alt="Foto profil <?= htmlspecialchars(currentNama(), ENT_QUOTES, 'UTF-8') ?>" />
      <?php else: ?>
        <?= htmlspecialchars(inisialNama(currentNama()), ENT_QUOTES, 'UTF-8') ?>
      <?php endif; ?>
    </span>
    <button type="button" class="icon-btn js-logout-trigger" aria-label="Keluar" title="Keluar"><i class="ri-logout-box-line"></i></button>
  </div>
</header>

<div class="dialog-custom" id="logoutModal" role="dialog" aria-modal="true" aria-labelledby="logoutModalTitle" aria-hidden="true">
  <div class="dialog-custom__backdrop" data-dialog-close></div>
  <div class="dialog-custom__card" role="document">
    <button type="button" class="dialog-custom__close" data-dialog-close aria-label="Tutup"><i class="ri-close-line"></i></button>
    <span class="dialog-custom__icon"><i class="ri-logout-box-r-line"></i></span>
    <h5 class="dialog-custom__title" id="logoutModalTitle">Keluar dari akun?</h5>
    <p class="dialog-custom__desc">Sesi Anda akan berakhir dan Anda perlu masuk kembali untuk melanjutkan.</p>
    <div class="dialog-custom__actions">
      <button type="button" class="dialog-custom__btn dialog-custom__btn--batal" data-dialog-close>Batal</button>
      <a href="../logout" class="dialog-custom__btn dialog-custom__btn--utama">Ya, keluar</a>
    </div>
  </div>
</div>

<div class="dialog-custom" id="konfirmasiModal" role="dialog" aria-modal="true" aria-labelledby="konfirmasiJudul" aria-hidden="true">
  <div class="dialog-custom__backdrop" data-dialog-close></div>
  <div class="dialog-custom__card" role="document">
    <button type="button" class="dialog-custom__close" data-dialog-close aria-label="Tutup"><i class="ri-close-line"></i></button>
    <span class="dialog-custom__icon"><i class="ri-delete-bin-line"></i></span>
    <h5 class="dialog-custom__title" id="konfirmasiJudul">Hapus data?</h5>
    <p class="dialog-custom__desc" data-konfirmasi-deskripsi>Data ini akan dihapus permanen.</p>
    <div class="dialog-custom__actions">
      <button type="button" class="dialog-custom__btn dialog-custom__btn--batal" data-dialog-close>Batal</button>
      <button type="button" class="dialog-custom__btn dialog-custom__btn--utama" data-konfirmasi-lanjut>Ya, hapus</button>
    </div>
  </div>
</div>

<div class="dialog-custom dialog-sukses" id="suksesModal" role="dialog" aria-modal="true" aria-labelledby="suksesJudul" aria-hidden="true">
  <div class="dialog-custom__backdrop" data-dialog-close></div>
  <div class="dialog-custom__card" role="document">
    <button type="button" class="dialog-custom__close" data-dialog-close aria-label="Tutup"><i class="ri-close-line"></i></button>
    <span class="dialog-sukses__icon"><i class="ri-check-line" aria-hidden="true"></i></span>
    <h5 class="dialog-custom__title" id="suksesJudul">Berhasil!</h5>
    <p class="dialog-custom__desc" id="suksesPesan">Data berhasil disimpan.</p>
    <div class="dialog-custom__actions">
      <button type="button" class="dialog-custom__btn dialog-sukses__btn" data-dialog-close>Mengerti</button>
    </div>
  </div>
</div>
