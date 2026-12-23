<?php
$halamanSekarang = basename(parse_url($_SERVER['SCRIPT_NAME'] ?? '', PHP_URL_PATH), '.php');
$fotoSaya = fotoProfilSaya();
$menuNavigasi = [
    ['page' => 'index', 'href' => 'index', 'icon' => 'ri-home-5-line', 'label' => 'Beranda', 'peran' => ['hrd', 'manager', 'karyawan']],
    ['page' => 'absensi', 'href' => 'absensi', 'icon' => 'ri-time-line', 'label' => 'Absensi', 'peran' => ['hrd', 'manager', 'karyawan']],
    ['page' => 'cuti', 'href' => 'cuti', 'icon' => 'ri-calendar-check-line', 'label' => 'Cuti/Izin', 'peran' => ['hrd', 'manager', 'karyawan']],
    ['page' => 'pengumuman', 'href' => 'pengumuman', 'icon' => 'ri-megaphone-line', 'label' => 'Pengumuman', 'peran' => ['hrd', 'manager', 'karyawan']],
    ['page' => 'karyawan', 'href' => 'karyawan', 'icon' => 'ri-team-line', 'label' => 'Karyawan', 'peran' => ['hrd', 'manager']],
    ['page' => 'laporan', 'href' => 'laporan', 'icon' => 'ri-file-list-3-line', 'label' => 'Laporan', 'peran' => ['hrd', 'manager']],
    ['page' => 'pengaturan', 'href' => 'pengaturan', 'icon' => 'ri-settings-3-line', 'label' => 'Pengaturan', 'peran' => ['hrd', 'manager', 'karyawan']]
];
?>
<aside class="sidebar" id="sidebar">
  <div class="brand d-flex align-items-center gap-2">
    <span class="brand-mark"><img class="cihuyLogo" src="../icon.jpeg" alt="Logo PT Cihuy Bersama"></span>
    <span class="brand-text">
      <strong>PT Cihuy Bersama</strong>
      <small>Sistem absensi karyawan</small>
    </span>
    <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Tutup sidebar"><i class="ri-close-line"></i></button>
  </div>

  <p class="nav-label">MENU UTAMA</p>
  <nav class="nav flex-column gap-1">
    <?php foreach ($menuNavigasi as $item): ?>
      <?php if (!superAdmin() && !in_array(currentRole(), $item['peran'], true)) continue; ?>
      <a href="<?= $item['href'] ?>" class="nav-link-side<?= $halamanSekarang === $item['page'] ? ' active' : '' ?>">
        <i class="<?= $item['icon'] ?>"></i><span><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="sidebar-user">
    <span class="avatar">
      <?php if ($fotoSaya !== ''): ?>
        <img src="<?= htmlspecialchars($fotoSaya, ENT_QUOTES, 'UTF-8') ?>" alt="Foto profil <?= htmlspecialchars(currentNama(), ENT_QUOTES, 'UTF-8') ?>" />
      <?php else: ?>
        <?= htmlspecialchars(inisialNama(currentNama()), ENT_QUOTES, 'UTF-8') ?>
      <?php endif; ?>
    </span>
    <span class="sidebar-user-info">
      <strong><?= htmlspecialchars(currentNama(), ENT_QUOTES, 'UTF-8') ?></strong>
      <small><?= htmlspecialchars(labelRole(currentRole()), ENT_QUOTES, 'UTF-8') ?></small>
    </span>
  </div>

  <div class="help-card mt-auto">
    <span class="help-icon"><i class="ri-question-line"></i></span>
    <div>
      <strong>Butuh bantuan?</strong>
      <a href="#" id="helpLink">Hubungi tim kami</a>
    </div>
  </div>
</aside>
<div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>
