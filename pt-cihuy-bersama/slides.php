<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#0f766e" />
  <meta name="description" content="Presentasi slide dokumentasi proyek Sistem Absensi Karyawan PT Cihuy Bersama: arsitektur, modul, hak akses, database, API, dan tim pengembang." />
  <title>Dokumentasi Proyek - Sistem Absensi Karyawan PT Cihuy Bersama</title>
  <link rel="icon" href="icon.jpeg" type="image/jpeg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="slides.css" />
  <script src="slides.js" defer></script>
</head>
<body class="deck-body">
  <a class="deck-skip" href="#slide-1">Lewati ke slide pertama</a>

  <div class="deck-shell">
    <header class="deck-bar">
      <a class="deck-brand" href="./" aria-label="Ke beranda PT Cihuy Bersama">
        <img src="icon.jpeg" alt="" width="34" height="34" />
        <span><strong>PT Cihuy Bersama</strong><small>Dokumentasi Proyek</small></span>
      </a>
      <p class="deck-bar-meta">Sistem Absensi Karyawan <span aria-hidden="true">·</span> Versi 1.0</p>
      <div class="deck-bar-actions">
        <button type="button" class="deck-icon-btn" id="deckGridBtn" aria-label="Tampilkan semua slide" aria-expanded="false" aria-controls="deckOverview" title="Semua slide (G)"><i class="ri-grid-line" aria-hidden="true"></i></button>
        <button type="button" class="deck-icon-btn" id="deckPrintBtn" aria-label="Cetak semua slide" title="Cetak slide"><i class="ri-printer-line" aria-hidden="true"></i></button>
        <button type="button" class="deck-icon-btn" id="deckFsBtn" aria-label="Masuk layar penuh" title="Layar penuh (F)"><i class="ri-fullscreen-line" aria-hidden="true"></i></button>
        <a class="deck-text-btn" href="presentasi.php">Halaman presentasi</a>
      </div>
    </header>

    <div class="deck-viewport" id="deckViewport">
      <div class="deck-stage" id="deckStage">

        <section class="slide slide--dark slide--cover is-active" id="slide-1" data-title="Sampul" role="group" aria-roledescription="slide" aria-label="Slide 1 dari 17: Sampul">
          <div class="slide-inner">
            <span class="cover-glow cover-glow--a" aria-hidden="true"></span>
            <span class="cover-glow cover-glow--b" aria-hidden="true"></span>
            <div class="cover-top">
              <span class="cover-logo"><img src="icon.jpeg" alt="Logo PT Cihuy Bersama" /></span>
              <p class="cover-eyebrow"><i class="ri-sparkling-2-line" aria-hidden="true"></i> DOKUMENTASI PROYEK · VERSI 1.0</p>
            </div>
            <div class="cover-main">
              <h1>Sistem Absensi<br /><span>Karyawan</span></h1>
              <p class="cover-company">PT Cihuy Bersama</p>
              <p class="cover-lead">Satu aplikasi web untuk kehadiran, data karyawan, pengajuan izin, dan laporan - dengan hak akses yang jelas untuk setiap peran.</p>
            </div>
            <div class="cover-stats">
              <div><strong>7</strong><span>modul utama</span></div>
              <div><strong>4</strong><span>tingkat peran</span></div>
              <div><strong>10</strong><span>endpoint API</span></div>
              <div><strong>6</strong><span>tabel database</span></div>
            </div>
            <p class="cover-foot">Desember 2026 <span aria-hidden="true">·</span> Laragon, PHP 8, MySQL 8 <span aria-hidden="true">·</span> Tekan <kbd>→</kbd> untuk memulai</p>
          </div>
        </section>

        <section class="slide" id="slide-2" data-title="Daftar Isi" role="group" aria-roledescription="slide" aria-label="Slide 2 dari 17: Daftar Isi">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">02</span> AGENDA</p>
              <h2 class="slide-title">Isi presentasi</h2>
              <p class="slide-sub">Dua belas topik dari latar belakang hingga tim pengembang.</p>
            </div>
            <div class="slide-body">
              <ol class="agenda-grid">
                <li><span>01</span><strong>Pendahuluan</strong><small>Latar belakang, tujuan, ruang lingkup</small></li>
                <li><span>02</span><strong>Gambaran sistem</strong><small>Bagian sistem dan alur kerja</small></li>
                <li><span>03</span><strong>Arsitektur</strong><small>Teknologi dan identitas visual</small></li>
                <li><span>04</span><strong>Struktur proyek</strong><small>Peta berkas dan folder</small></li>
                <li><span>05</span><strong>Instalasi</strong><small>Konfigurasi Laragon dan database</small></li>
                <li><span>06</span><strong>Akun &amp; akses</strong><small>Peran dan pemetaan hak</small></li>
                <li><span>07</span><strong>Panduan</strong><small>Penggunaan tiap modul</small></li>
                <li><span>08</span><strong>Database</strong><small>Enam tabel dan relasinya</small></li>
                <li><span>09</span><strong>API JSON</strong><small>Endpoint dan metode</small></li>
                <li><span>10</span><strong>Aturan bisnis</strong><small>Jam kerja dan penilaian</small></li>
                <li><span>11</span><strong>Catatan teknis</strong><small>Keamanan dan pengembangan</small></li>
                <li><span>12</span><strong>Tim</strong><small>Lima peran pengembang</small></li>
              </ol>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek PT Cihuy Bersama v1.0</p>
          </div>
        </section>

        <section class="slide" id="slide-3" data-title="Pendahuluan" role="group" aria-roledescription="slide" aria-label="Slide 3 dari 17: Pendahuluan">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">03</span> PENDAHULUAN</p>
              <h2 class="slide-title">Latar belakang &amp; tujuan</h2>
              <p class="slide-sub">Dari pencatatan tersebar menjadi satu tempat terpusat yang bisa dipantau.</p>
            </div>
            <div class="slide-body s-two-col">
              <div class="s-panel">
                <h3><i class="ri-file-text-line" aria-hidden="true"></i> Latar belakang</h3>
                <p>PT Cihuy Bersama membutuhkan satu tempat terpusat untuk mencatat kehadiran karyawan, mengelola data pegawai, memproses pengajuan izin, dan menyajikan laporan kehadiran. Sistem dibangun sebagai aplikasi web agar seluruh proses dapat diakses melalui browser tanpa instalasi tambahan.</p>
                <div class="s-callout"><i class="ri-information-line" aria-hidden="true"></i><span><strong>Ruang lingkup:</strong> gambaran sistem, teknologi, struktur proyek, instalasi, akun demo, panduan modul, database, API, aturan bisnis, dan tim pengembang. Lingkungan pengembangan: Laragon pada Windows dengan PHP 8.</span></div>
              </div>
              <div class="s-panel">
                <h3><i class="ri-checkbox-circle-line" aria-hidden="true"></i> Tujuan sistem</h3>
                <ul class="s-list s-list--check">
                  <li>Mencatat absen masuk dan pulang harian beserta waktu dan status kehadiran.</li>
                  <li>Menyediakan data master karyawan dan akun login dengan empat level peran.</li>
                  <li>Mengelola pengajuan cuti atau izin beserta alur persetujuan.</li>
                  <li>Menyajikan rekap kehadiran bulanan dan mengunduhnya dalam berkas CSV.</li>
                  <li>Menyediakan halaman publik untuk presentasi proyek dan pesan ke HRD.</li>
                </ul>
              </div>
            </div>
            <p class="slide-foot">Bahasa antarmuka: Bahasa Indonesia</p>
          </div>
        </section>

        <section class="slide" id="slide-4" data-title="Gambaran Sistem" role="group" aria-roledescription="slide" aria-label="Slide 4 dari 17: Gambaran Sistem">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">04</span> GAMBARAN UMUM</p>
              <h2 class="slide-title">Tiga bagian, satu alur kerja</h2>
              <p class="slide-sub">Seluruh perubahan data dari dashboard dikirim ke satu berkas API berbasis JSON.</p>
            </div>
            <div class="slide-body">
              <div class="pillar-row">
                <div class="pillar"><span class="pillar-icon"><i class="ri-pages-line" aria-hidden="true"></i></span><strong>Halaman publik</strong><small>Landing page dan presentasi, termasuk formulir kontak HRD.</small></div>
                <div class="pillar"><span class="pillar-icon"><i class="ri-lock-line" aria-hidden="true"></i></span><strong>Autentikasi</strong><small>Login, sesi peran, dan pembatasan akses sejak awal.</small></div>
                <div class="pillar"><span class="pillar-icon"><i class="ri-dashboard-3-line" aria-hidden="true"></i></span><strong>Dashboard</strong><small>Tujuh modul operasional dengan satu endpoint data.</small></div>
              </div>
              <p class="flow-caption">Alur kerja umum</p>
              <ol class="flow-row">
                <li><span>1</span><strong>Login</strong><small>NIP/username &amp; kata sandi</small></li>
                <li><span>2</span><strong>Catat kehadiran</strong><small>Absen masuk &amp; pulang</small></li>
                <li><span>3</span><strong>Ajukan izin</strong><small>Admin/manager menyetujui</small></li>
                <li><span>4</span><strong>Lihat rekap</strong><small>Pilih bulan, unduh CSV</small></li>
                <li><span>5</span><strong>Simpan &amp; tampil</strong><small>API JSON ke antarmuka</small></li>
              </ol>
              <p class="s-note"><i class="ri-information-line" aria-hidden="true"></i> Pesan dari formulir kontak tersimpan di tabel <code>kontak_hrd</code> dan dibaca melalui menu Pengaturan oleh pengguna dengan hak <code>karyawan.lihat</code>.</p>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 2</p>
          </div>
        </section>

        <section class="slide" id="slide-5" data-title="Modul Utama" role="group" aria-roledescription="slide" aria-label="Slide 5 dari 17: Modul Utama">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">05</span> MODUL</p>
              <h2 class="slide-title">Tujuh modul dashboard + satu halaman publik</h2>
              <p class="slide-sub">Setiap modul memiliki fungsi utama dan berkas tersendiri.</p>
            </div>
            <div class="slide-body">
              <div class="module-grid">
                <article><i class="ri-home-5-line" aria-hidden="true"></i><strong>Beranda</strong><small>Ringkasan hari ini, grafik 7 hari, absen cepat</small><code>dashboard/index.php</code></article>
                <article><i class="ri-calendar-check-line" aria-hidden="true"></i><strong>Absensi</strong><small>Absen masuk/pulang, riwayat, absen manual</small><code>dashboard/absensi.php</code></article>
                <article><i class="ri-calendar-2-line" aria-hidden="true"></i><strong>Cuti / Izin</strong><small>Pengajuan, persetujuan, riwayat izin</small><code>dashboard/cuti.php</code></article>
                <article><i class="ri-team-line" aria-hidden="true"></i><strong>Karyawan</strong><small>Data master, tambah/ubah/hapus, filter</small><code>dashboard/karyawan.php</code></article>
                <article><i class="ri-file-list-3-line" aria-hidden="true"></i><strong>Laporan</strong><small>Rekap bulanan, grafik, unduh CSV</small><code>dashboard/laporan.php</code></article>
                <article><i class="ri-megaphone-line" aria-hidden="true"></i><strong>Pengumuman</strong><small>Papan pengumuman, kategori, pencarian, CRUD</small><code>dashboard/pengumuman.php</code></article>
                <article><i class="ri-settings-3-line" aria-hidden="true"></i><strong>Pengaturan</strong><small>Profil, kata sandi, preferensi, pesan HRD</small><code>dashboard/pengaturan.php</code></article>
                <article><i class="ri-slideshow-3-line" aria-hidden="true"></i><strong>Presentasi</strong><small>Solusi, peran, ERD, flowchart, kontak HRD</small><code>presentasi.php</code></article>
              </div>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 2.1</p>
          </div>
        </section>

        <section class="slide" id="slide-6" data-title="Arsitektur" role="group" aria-roledescription="slide" aria-label="Slide 6 dari 17: Arsitektur">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">06</span> ARSITEKTUR</p>
              <h2 class="slide-title">Teknologi &amp; material desain</h2>
              <p class="slide-sub">Halaman PHP dirender di server; satu endpoint JSON untuk operasi data.</p>
            </div>
            <div class="slide-body s-two-col">
              <div class="s-panel">
                <h3><i class="ri-stack-line" aria-hidden="true"></i> Lapisan sistem</h3>
                <ul class="layer-list">
                  <li><strong>Antarmuka</strong><span>Bootstrap 5.3.3 · Remixicon 4.3.0</span></li>
                  <li><strong>Tipografi</strong><span>Inter · Lexend · Source Sans 3</span></li>
                  <li><strong>Sisi klien</strong><span>JavaScript vanilla + fetch()</span></li>
                  <li><strong>Sisi server</strong><span>PHP 8 strict_types · PDO · session</span></li>
                  <li><strong>Database</strong><span>MySQL 8 / MariaDB · utf8mb4</span></li>
                  <li><strong>Web server</strong><span>Laragon (Apache) · mod_rewrite</span></li>
                </ul>
                <p class="s-code">fetch() → apiRequest() → api.php → JSON / CSV</p>
              </div>
              <div class="s-panel">
                <h3><i class="ri-palette-line" aria-hidden="true"></i> Identitas visual</h3>
                <div class="swatch-row">
                  <div><span style="--sw:#0f766e"></span><strong>Teal</strong><small>#0F766E</small></div>
                  <div><span style="--sw:#14b8a6"></span><strong>Sekunder</strong><small>#14B8A6</small></div>
                  <div><span style="--sw:#0369a1"></span><strong>Aksen</strong><small>#0369A1</small></div>
                  <div><span style="--sw:#f0fdfa"></span><strong>Kanvas</strong><small>#F0FDFA</small></div>
                  <div><span style="--sw:#134e4a"></span><strong>Teks</strong><small>#134E4A</small></div>
                </div>
                <div class="chip-cloud"><span>PHP 8</span><span>MySQL 8</span><span>PDO</span><span>Bootstrap 5.3</span><span>JSON</span><span>Session</span><span>CSV</span></div>
                <div class="s-callout"><i class="ri-shield-check-line" aria-hidden="true"></i><span>Validasi, otorisasi, dan logika bisnis terpusat di <code>api.php</code>.</span></div>
              </div>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 3</p>
          </div>
        </section>

        <section class="slide" id="slide-7" data-title="Struktur Proyek" role="group" aria-roledescription="slide" aria-label="Slide 7 dari 17: Struktur Proyek">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">07</span> STRUKTUR PROYEK</p>
              <h2 class="slide-title">Peta berkas &amp; folder</h2>
              <p class="slide-sub">Lokasi proyek: <code>C:\laragon\www\pt-cihuy-bersama</code></p>
            </div>
            <div class="slide-body">
              <div class="tree-grid">
                <div class="tree-card">
                  <h3><i class="ri-folder-line" aria-hidden="true"></i> Akar proyek</h3>
                  <ul class="s-tree">
                    <li><code>index.php</code><span>Halaman utama</span></li>
                    <li><code>login.php</code>, <code>logout.php</code><span>Masuk &amp; keluar</span></li>
                    <li><code>presentasi.php</code><span>Presentasi &amp; kontak HRD</span></li>
                    <li><code>auth.php</code>, <code>db.php</code><span>Sesi, hak akses, koneksi</span></li>
                    <li><code>api.php</code><span>Seluruh endpoint JSON</span></li>
                    <li><code>style.css</code>, <code>transisi.*</code><span>Gaya &amp; animasi</span></li>
                  </ul>
                </div>
                <div class="tree-card">
                  <h3><i class="ri-folder-3-line" aria-hidden="true"></i> Folder</h3>
                  <ul class="s-tree">
                    <li><code>dashboard/</code><span>7 halaman, shell, sidebar, aset</span></li>
                    <li><code>database/</code><span><code>schema.sql</code>, <code>setup.php</code></span></li>
                    <li><code>data/</code><span>Tidak dipakai untuk penyimpanan aplikasi</span></li>
                    <li><code>design-figma/</code><span>3 berkas Figma &amp; tangkapan layar</span></li>
                  </ul>
                  <div class="s-callout"><i class="ri-image-line" aria-hidden="true"></i><span>Aset merek: <code>logo.png</code>, <code>logo cb 2.png</code>, <code>icon.jpeg</code>.</span></div>
                </div>
              </div>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 4</p>
          </div>
        </section>

        <section class="slide" id="slide-8" data-title="Instalasi" role="group" aria-roledescription="slide" aria-label="Slide 8 dari 17: Instalasi">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">08</span> INSTALASI</p>
              <h2 class="slide-title">Konfigurasi &amp; langkah awal</h2>
              <p class="slide-sub">Tujuh langkah dari layanan Laragon hingga akun demo.</p>
            </div>
            <div class="slide-body">
              <ol class="install-grid">
                <li><span>1</span><strong>Aktifkan Laragon</strong><small>Apache dan MySQL/MariaDB dengan PHP 8.</small></li>
                <li><span>2</span><strong>Tempatkan proyek</strong><small>Di folder <code>www</code> Laragon.</small></li>
                <li><span>3</span><strong>Buat database</strong><small>Import <code>schema.sql</code> atau lewat <code>setup.php</code>.</small></li>
                <li><span>4</span><strong>Jalankan setup</strong><small>Buka <code>/database/setup.php</code> satu kali.</small></li>
                <li><span>5</span><strong>Sesuaikan koneksi</strong><small><code>DB_HOST</code>, <code>DB_NAME</code>, <code>DB_USER</code> di <code>db.php</code>.</small></li>
                <li><span>6</span><strong>Buka aplikasi</strong><small>Akses <code>/</code> lalu masuk dengan akun demo.</small></li>
                <li><span>7</span><strong>Super Admin otomatis</strong><small>Dibuat saat halaman pertama dimuat.</small></li>
              </ol>
              <div class="note-band"><i class="ri-information-line" aria-hidden="true"></i><span><strong>Catatan operasional:</strong> aktifkan mod_rewrite · zona waktu Asia/Jakarta · tabel <code>pengumuman</code> dan <code>kontak_hrd</code> dibuat otomatis · ulangi data dengan menghapus database lalu menjalankan <code>setup.php</code>.</span></div>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 5</p>
          </div>
        </section>

        <section class="slide" id="slide-9" data-title="Akun Demo" role="group" aria-roledescription="slide" aria-label="Slide 9 dari 17: Akun Demo">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">09</span> AKUN DEMO</p>
              <h2 class="slide-title">Empat peran untuk demonstrasi</h2>
              <p class="slide-sub">Super Admin dibebaskan dari absensi harian dan tidak masuk rekap kehadiran.</p>
            </div>
            <div class="slide-body">
              <div class="role-grid">
                <article class="role-card role-card--ungu"><span class="role-icon"><i class="ri-user-star-line" aria-hidden="true"></i></span><h3>Super Admin</h3><p>Akses penuh seluruh menu dan aksi; tanpa absensi; di luar rekap.</p><code>superadmin / superadmin123</code></article>
                <article class="role-card role-card--merah"><span class="role-icon"><i class="ri-shield-user-line" aria-hidden="true"></i></span><h3>HRD</h3><p>Kelola karyawan dan absensi, setujui izin, lihat rekap, unduh CSV.</p><code>2024004 / admin123</code></article>
                <article class="role-card role-card--kuning"><span class="role-icon"><i class="ri-team-line" aria-hidden="true"></i></span><h3>Manager</h3><p>Lihat karyawan dan absensi tim, setujui izin; tanpa mengubah data.</p><code>2024003 / manager123</code></article>
                <article class="role-card role-card--hijau"><span class="role-icon"><i class="ri-user-line" aria-hidden="true"></i></span><h3>Karyawan</h3><p>Absen pribadi, riwayat dan izin sendiri, pengaturan akun.</p><code>2024001 / karyawan123</code></article>
              </div>
              <p class="s-note"><i class="ri-key-2-line" aria-hidden="true"></i> Halaman <code>karyawan.php</code> dan <code>laporan.php</code> hanya dapat dibuka HRD dan manager. Karyawan tidak melihat kedua menu tersebut pada sidebar.</p>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 6</p>
          </div>
        </section>

        <section class="slide" id="slide-10" data-title="Hak Akses" role="group" aria-roledescription="slide" aria-label="Slide 10 dari 17: Hak Akses">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">10</span> HAK AKSES</p>
              <h2 class="slide-title">Pemetaan izin per peran</h2>
              <p class="slide-sub">Centang berarti aksi tersedia; silang berarti aksi tidak diberikan.</p>
            </div>
            <div class="slide-body">
              <table class="s-table">
                <caption class="deck-sr">Matriks hak akses fitur untuk empat peran</caption>
                <thead><tr><th scope="col">HAK</th><th scope="col">Super Admin</th><th scope="col">Admin</th><th scope="col">Manager</th><th scope="col">Karyawan</th></tr></thead>
                <tbody>
                  <tr><th scope="row">karyawan.lihat</th><td class="ok">Ya</td><td class="ok">Ya</td><td class="ok">Ya</td><td class="no">—</td></tr>
                  <tr><th scope="row">karyawan.ubah</th><td class="ok">Ya</td><td class="ok">Ya</td><td class="no">—</td><td class="no">—</td></tr>
                  <tr><th scope="row">absensi.lihat_semua</th><td class="ok">Ya</td><td class="ok">Ya</td><td class="ok">Ya</td><td class="no">—</td></tr>
                  <tr><th scope="row">absensi.ubah</th><td class="ok">Ya</td><td class="ok">Ya</td><td class="no">—</td><td class="no">—</td></tr>
                  <tr><th scope="row">izin.setujui</th><td class="ok">Ya</td><td class="ok">Ya</td><td class="ok">Ya</td><td class="no">—</td></tr>
                  <tr><th scope="row">izin.hapus</th><td class="ok">Ya</td><td class="ok">Ya</td><td class="no">—</td><td class="no">—</td></tr>
                  <tr><th scope="row">pengumuman.ubah</th><td class="ok">Ya</td><td class="ok">Ya</td><td class="ok">Ya</td><td class="no">—</td></tr>
                  <tr><th scope="row">pengumuman.hapus</th><td class="ok">Ya</td><td class="ok">Ya</td><td class="no">—</td><td class="no">—</td></tr>
                  <tr><th scope="row">laporan.lihat</th><td class="ok">Ya</td><td class="ok">Ya</td><td class="ok">Ya</td><td class="no">—</td></tr>
                  <tr><th scope="row">pengaturan.lihat</th><td class="ok">Ya</td><td class="ok">Ya</td><td class="ok">Ya</td><td class="ok">Ya</td></tr>
                </tbody>
              </table>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 6.1</p>
          </div>
        </section>

        <section class="slide" id="slide-11" data-title="Panduan" role="group" aria-roledescription="slide" aria-label="Slide 11 dari 17: Panduan">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">11</span> PANDUAN</p>
              <h2 class="slide-title">Penggunaan tiap modul</h2>
              <p class="slide-sub">Ringkasan singkat sebelum mencoba langsung di aplikasi.</p>
            </div>
            <div class="slide-body">
              <div class="guide-grid">
                <article><i class="ri-pages-line" aria-hidden="true"></i><strong>Halaman publik</strong><small>Landing dan presentasi; form kontak memvalidasi nama, kontak, topik, pesan, dengan jeda 10 detik per sesi.</small></article>
                <article><i class="ri-home-5-line" aria-hidden="true"></i><strong>Beranda</strong><small>Tombol absen masuk/pulang, kartu data saya, grafik 7 hari, linimasa, dan daftar tim.</small></article>
                <article><i class="ri-calendar-check-line" aria-hidden="true"></i><strong>Absensi</strong><small>Jam hidup WIB, ringkasan, riwayat; HRD menambah absen manual dan menyetujui izin.</small></article>
                <article><i class="ri-calendar-2-line" aria-hidden="true"></i><strong>Cuti / Izin</strong><small>Cuti tahunan, cuti khusus, izin sakit, izin keperluan; cari dan filter status serta jenis.</small></article>
                <article><i class="ri-team-line" aria-hidden="true"></i><strong>Karyawan</strong><small>NIP, nama, divisi, jabatan, email, telepon, tanggal masuk, status; manager mode hanya lihat.</small></article>
                <article><i class="ri-file-list-3-line" aria-hidden="true"></i><strong>Laporan</strong><small>Pilih bulan, lihat rekap dan predikat dengan target 90%, unduh CSV.</small></article>
                <article><i class="ri-megaphone-line" aria-hidden="true"></i><strong>Pengumuman</strong><small>Enam kategori; HRD dan manager membuat serta mengubah, HRD menghapus.</small></article>
                <article><i class="ri-settings-3-line" aria-hidden="true"></i><strong>Pengaturan</strong><small>Profil, kata sandi minimal 8 karakter, preferensi di localStorage, kotak masuk pesan HRD.</small></article>
              </div>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 7</p>
          </div>
        </section>

        <section class="slide" id="slide-12" data-title="Database" role="group" aria-roledescription="slide" aria-label="Slide 12 dari 17: Database">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">12</span> DATABASE</p>
              <h2 class="slide-title">Enam tabel &amp; relasinya</h2>
              <p class="slide-sub">Database <code>pt_cihuy_bersama</code>, utf8mb4, seluruh tabel InnoDB.</p>
            </div>
            <div class="slide-body">
              <div class="db-grid">
                <article><i class="ri-table-line" aria-hidden="true"></i><strong>karyawan</strong><small>id, nip (UNIQUE), nama, divisi, jabatan, email, telepon, tanggal_masuk, status</small></article>
                <article><i class="ri-table-2" aria-hidden="true"></i><strong>users</strong><small>id, karyawan_id (FK), username (UNIQUE), password (hash), nama, role, divisi, jabatan</small></article>
                <article><i class="ri-calendar-check-line" aria-hidden="true"></i><strong>absensi</strong><small>id, karyawan_id (FK), nama, tanggal, masuk, pulang, durasi, keterlambatan_menit, status, lokasi</small></article>
                <article><i class="ri-file-copy-line" aria-hidden="true"></i><strong>izin</strong><small>id, karyawan_id (FK), nama, jenis, tanggal, keterangan, status</small></article>
                <article><i class="ri-megaphone-line" aria-hidden="true"></i><strong>pengumuman</strong><small>id, judul, kategori, isi, penulis, tanggal, dibuat_pada</small></article>
                <article><i class="ri-mail-send-line" aria-hidden="true"></i><strong>kontak_hrd</strong><small>id, nama, kontak, topik, pesan, dibuat_pada</small></article>
              </div>
              <div class="relation-band">
                <div><strong>karyawan</strong><span>1 : N</span><strong>absensi</strong></div>
                <div><strong>karyawan</strong><span>1 : N</span><strong>izin</strong></div>
                <div><strong>karyawan</strong><span>1 : 1</span><strong>users</strong></div>
              </div>
              <p class="s-note"><i class="ri-information-line" aria-hidden="true"></i> Foreign key <code>karyawan_id</code> memakai <code>ON DELETE CASCADE</code>. Status absensi: Hadir, Terlambat, Izin, Alpha. Status izin: Menunggu, Disetujui, Ditolak.</p>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 8</p>
          </div>
        </section>

        <section class="slide" id="slide-13" data-title="API JSON" role="group" aria-roledescription="slide" aria-label="Slide 13 dari 17: API JSON">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">13</span> ANTARMUKA API</p>
              <h2 class="slide-title">Sepuluh endpoint JSON</h2>
              <p class="slide-sub">Permintaan ke <code>api.php?action=nama_action</code> dengan GET, POST, PUT, atau DELETE.</p>
            </div>
            <div class="slide-body">
              <table class="s-table s-table--api">
                <caption class="deck-sr">Daftar action API beserta metode, akses, dan fungsi</caption>
                <thead><tr><th scope="col">ACTION</th><th scope="col">METODE</th><th scope="col">AKSES</th><th scope="col">FUNGSI</th></tr></thead>
                <tbody>
                  <tr><th scope="row">kontak</th><td>POST / GET</td><td>Publik / karyawan.lihat</td><td>Kirim pesan ke HRD atau baca pesan terakhir</td></tr>
                  <tr><th scope="row">summary</th><td>GET</td><td>Login</td><td>Ringkasan kehadiran hari ini, bulan ini, aktivitas</td></tr>
                  <tr><th scope="row">karyawan</th><td>GET/POST/PUT/DELETE</td><td>karyawan.lihat / ubah</td><td>CRUD data karyawan beserta filter</td></tr>
                  <tr><th scope="row">absensi</th><td>GET/POST/DELETE</td><td>Login / absensi.ubah</td><td>Riwayat, tambah, dan hapus absensi</td></tr>
                  <tr><th scope="row">clock</th><td>POST</td><td>Karyawan (non-Super Admin)</td><td>Absen masuk/pulang dengan penjagaan duplikat</td></tr>
                  <tr><th scope="row">izin</th><td>GET/POST/PUT/DELETE</td><td>Login / izin.setujui / hapus</td><td>Pengajuan, persetujuan, penghapusan izin</td></tr>
                  <tr><th scope="row">pengumuman</th><td>GET/POST/PUT/DELETE</td><td>Login / pengumuman.ubah / hapus</td><td>CRUD pengumuman</td></tr>
                  <tr><th scope="row">rekap</th><td>GET</td><td>laporan.lihat</td><td>Rekap bulanan per karyawan (bulan=YYYY-MM)</td></tr>
                  <tr><th scope="row">profil</th><td>GET / PUT</td><td>Login</td><td>Baca dan ubah profil sendiri</td></tr>
                  <tr><th scope="row">profil_foto</th><td>POST / DELETE</td><td>Login</td><td>Unggah atau hapus foto profil sendiri (maks. 2 MB)</td></tr>
                  <tr><th scope="row">password</th><td>PUT</td><td>Login</td><td>Ubah kata sandi dengan verifikasi kata sandi lama</td></tr>
                </tbody>
              </table>
              <p class="s-note"><i class="ri-code-line" aria-hidden="true"></i> Sukses: <code>{"ok": true, ...}</code> · Gagal: <code>{"ok": false, "message": "..."}</code> · Status: 400, 401, 403, 404, 405, 409, 422, 429.</p>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 9</p>
          </div>
        </section>

        <section class="slide" id="slide-14" data-title="Aturan Bisnis" role="group" aria-roledescription="slide" aria-label="Slide 14 dari 17: Aturan Bisnis">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">14</span> ATURAN BISNIS</p>
              <h2 class="slide-title">Aturan yang dijalankan sistem</h2>
              <p class="slide-sub">Logika keterlambatan, status, dan pembatasan data berada di server.</p>
            </div>
            <div class="slide-body">
              <div class="rule-grid">
                <article><i class="ri-time-line" aria-hidden="true"></i><strong>Jam kerja</strong><small>Masuk 08:00 dan pulang 17:00.</small></article>
                <article><i class="ri-timer-line" aria-hidden="true"></i><strong>Keterlambatan</strong><small>Dihitung dalam menit dari selisih waktu masuk.</small></article>
                <article><i class="ri-list-check-2" aria-hidden="true"></i><strong>Status kehadiran</strong><small>Hadir, Terlambat, Izin, atau Alpha.</small></article>
                <article><i class="ri-percent-line" aria-hidden="true"></i><strong>Persentase hadir</strong><small>(Hadir + Terlambat) ÷ total hari × 100, dibulatkan.</small></article>
                <article><i class="ri-award-line" aria-hidden="true"></i><strong>Predikat</strong><small>Sangat baik ≥ 90% &amp; terlambat ≤ 2; Baik ≥ 80%; selainnya perlu perhatian.</small></article>
                <article><i class="ri-line-chart-line" aria-hidden="true"></i><strong>Target tim</strong><small>Rata-rata kehadiran dibandingkan target 90%.</small></article>
                <article><i class="ri-file-copy-2-line" aria-hidden="true"></i><strong>Absen ganda</strong><small>Satu baris per karyawan per tanggal; pulang setelah masuk.</small></article>
                <article><i class="ri-user-unfollow-line" aria-hidden="true"></i><strong>Pengecualian</strong><small>Super Admin tidak clock-in/out dan tidak ikut rekap.</small></article>
                <article><i class="ri-lock-line" aria-hidden="true"></i><strong>Pembatasan data</strong><small>Karyawan hanya melihat data sendiri; HRD dan manager sesuai hak.</small></article>
              </div>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 10</p>
          </div>
        </section>

        <section class="slide" id="slide-15" data-title="Catatan Teknis" role="group" aria-roledescription="slide" aria-label="Slide 15 dari 17: Catatan Teknis">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">15</span> CATATAN TEKNIS</p>
              <h2 class="slide-title">Keamanan &amp; pengembangan</h2>
              <p class="slide-sub">Aspek yang dijaga saat implementasi dan arah pengembangan lanjutan.</p>
            </div>
            <div class="slide-body s-two-col">
              <div class="s-panel">
                <h3><i class="ri-shield-check-line" aria-hidden="true"></i> Aspek keamanan</h3>
                <ul class="s-list s-list--check">
                  <li>Kata sandi disimpan dengan password_hash() dan diverifikasi password_verify()</code>.</li>
                  <li>ID sesi diperbarui dengan <code>session_regenerate_id(true)</code> setelah login.</li>
                  <li>Setiap halaman dan endpoint memeriksa login serta hak akses.</li>
                  <li>Seluruh query memakai prepared statement PDO; input divalidasi.</li>
                  <li>Respons API mengirim header JSON, <code>no-store</code>, dan <code>nosniff</code>.</li>
                </ul>
              </div>
              <div class="s-panel">
                <h3><i class="ri-tools-line" aria-hidden="true"></i> Penyimpanan &amp; lanjutan</h3>
                <ul class="s-list">
                  <li><strong>Data:</strong> MySQL; folder <code>data/</code> tidak dipakai sebagai penyimpanan aplikasi.</li>
                  <li><strong>Ekspor:</strong> laporan tersedia dalam format CSV.</li>
                  <li><strong>Desain:</strong> tiga berkas Figma dan tangkapan layar di <code>design-figma/</code>.</li>
                  <li><strong>Lanjutan:</strong> ekspor Word/PDF, daftar isi otomatis, preferensi bahasa di database, pengujian otomatis API.</li>
                </ul>
                <div class="s-callout"><i class="ri-information-line" aria-hidden="true"></i><span>Beberapa teks antarmuka menyebut JSON sebagai penyimpanan; implementasinya memakai database.</span></div>
              </div>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 11</p>
          </div>
        </section>

        <section class="slide" id="slide-16" data-title="Tim Pengembang" role="group" aria-roledescription="slide" aria-label="Slide 16 dari 17: Tim Pengembang">
          <div class="slide-inner">
            <div class="slide-head">
              <p class="slide-eyebrow"><span class="slide-num">16</span> TIM</p>
              <h2 class="slide-title">Pembagian peran tim</h2>
              <p class="slide-sub">Lima posisi dengan tanggung jawab spesifik agar proses tetap terarah.</p>
            </div>
            <div class="slide-body">
              <div class="team-grid">
                <article><span class="team-icon"><i class="ri-calendar-schedule-line" aria-hidden="true"></i></span><strong>Project Manager</strong><em>Marchelino</em><small>Mengatur progres, jadwal, pembagian tugas, dan evaluasi hasil kerja tim.</small></article>
                <article><span class="team-icon"><i class="ri-search-eye-line" aria-hidden="true"></i></span><strong>System Analyst</strong><em>Muhammad Fawwaz</em><small>Menggali kebutuhan, memetakan aktor, ERD, flowchart, dan spesifikasi sistem.</small></article>
                <article><span class="team-icon"><i class="ri-palette-line" aria-hidden="true"></i></span><strong>UI/UX Designer</strong><em>Moch Bima &amp; Ananda</em><small>Menyiapkan layout, komponen, dan pengalaman pengguna sesuai peran.</small></article>
                <article><span class="team-icon"><i class="ri-code-s-slash-line" aria-hidden="true"></i></span><strong>Frontend Developer</strong><em>Abdan Budiman &amp; Erlangga</em><small>Membangun halaman, interaksi, dan komunikasi data asinkron dengan fetch.</small></article>
                <article><span class="team-icon"><i class="ri-database-2-line" aria-hidden="true"></i></span><strong>Backend / Logic</strong><em>Marchelino</em><small>Menetapkan aturan keterlambatan, status kehadiran, dan rekap absensi.</small></article>
              </div>
            </div>
            <p class="slide-foot">Sumber: Dokumentasi Proyek, bagian 12</p>
          </div>
        </section>

        <section class="slide slide--dark slide--end" id="slide-17" data-title="Penutup" role="group" aria-roledescription="slide" aria-label="Slide 17 dari 17: Penutup">
          <div class="slide-inner">
            <span class="cover-glow cover-glow--c" aria-hidden="true"></span>
            <p class="cover-eyebrow"><i class="ri-checkbox-circle-line" aria-hidden="true"></i> AKHIR PRESENTASI</p>
            <h2>Terima kasih.</h2>
            <p class="end-lead">Sistem absensi karyawan PT Cihuy Bersama siap digunakan untuk mencatat kehadiran, mengelola izin, dan menyajikan laporan.</p>
            <div class="end-links">
              <a href="presentasi.php"><i class="ri-slideshow-3-line" aria-hidden="true"></i> Halaman presentasi</a>
              <a href="login"><i class="ri-login-box-line" aria-hidden="true"></i> Masuk aplikasi</a>
              <a href="./"><i class="ri-home-5-line" aria-hidden="true"></i> Beranda</a>
            </div>
            <p class="cover-foot">Dokumentasi Proyek v1.0 <span aria-hidden="true">·</span> Desember 2026 <span aria-hidden="true">·</span> http://localhost/pt-cihuy-bersama/</p>
          </div>
        </section>

      </div>
    </div>

    <footer class="deck-controls">
      <button type="button" class="deck-nav" id="deckPrev"><i class="ri-arrow-left-line" aria-hidden="true"></i> Sebelumnya</button>
      <div class="deck-center">
        <span class="deck-count" id="deckCount">1 / 17</span>
        <div class="deck-progress" id="deckProgress" role="progressbar" aria-label="Progres presentasi" aria-valuemin="1" aria-valuemax="17" aria-valuenow="1"><span id="deckProgressFill"></span></div>
        <span class="deck-hint">Gunakan <kbd>←</kbd> <kbd>→</kbd> untuk berpindah</span>
      </div>
      <button type="button" class="deck-nav" id="deckNext">Berikutnya <i class="ri-arrow-right-line" aria-hidden="true"></i></button>
    </footer>
  </div>

  <p class="deck-sr" id="deckAnnouncer" aria-live="polite"></p>

  <div class="deck-overview" id="deckOverview" hidden>
    <div class="overview-head">
      <h2>Semua slide</h2>
      <button type="button" class="deck-icon-btn" id="deckOverviewClose" aria-label="Tutup tampilan semua slide"><i class="ri-close-line" aria-hidden="true"></i></button>
    </div>
    <div class="overview-grid" id="overviewGrid"></div>
  </div>
</body>
</html>
