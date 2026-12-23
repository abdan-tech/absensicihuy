<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Sistem Informasi Absensi dan Manajemen Karyawan PT Cihuy Bersama: pembagian peran, alur kerja, hak akses, dan cara menghubungi HRD." />
  <title>Sistem Absensi &amp; Manajemen Karyawan — PT Cihuy Bersama</title>
  <link rel="icon" href="icon.jpeg" type="image/x-icon" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@500;600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="transisi.css" />
  <script src="transisi.js" defer></script>
</head>
<body class="pub-body">
  <a class="pc-skip" href="#konten-utama">Lewati ke konten utama</a>

  <header class="pc-header" id="pcHeader">
    <div class="pc-container pc-header-inner">
      <a class="pc-brand" href="./" aria-label="PT Cihuy Bersama, ke beranda">
        <img src="icon.jpeg" alt="Logo PT Cihuy Bersama" width="40" height="40" />
        <span class="pc-brand-text"><strong>PT Cihuy Bersama</strong><small>Sistem Absensi Karyawan</small></span>
      </a>

      <nav class="pc-nav" id="pcNav" aria-label="Navigasi utama">
        <a href="#ringkasan">Ringkasan</a>
        <a href="#solusi">Solusi</a>
        <a href="#tim">Tim</a>
        <a href="#peran">Peran</a>
        <a href="#akses">Hak Akses</a>
        <a href="#analisis">Analisis</a>
        <a href="#faq">FAQ</a>
        <a class="pc-btn pc-btn--ghost" href="login"><i class="ri-login-box-line" aria-hidden="true"></i> Masuk</a>
        <button type="button" class="pc-btn pc-btn--primary" data-buka-kontak>Hubungi HRD</button>
      </nav>

      <button type="button" class="pc-nav-toggle" id="pcNavToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="pcNav">
        <i class="ri-menu-3-line" aria-hidden="true"></i>
      </button>
    </div>
  </header>

  <main id="konten-utama">
    <section class="pc-hero" id="ringkasan">
      <span class="pc-hero-glow pc-hero-glow--satu" aria-hidden="true"></span>
      <span class="pc-hero-glow pc-hero-glow--dua" aria-hidden="true"></span>
      <div class="pc-container pc-hero-grid">
        <div class="pc-hero-copy">
          <p class="pc-eyebrow"><i class="ri-sparkling-2-line" aria-hidden="true"></i> SISTEM INFORMASI ABSENSI</p>
          <h1>Hadir lebih rapi, <span>kinerja lebih terukur.</span></h1>
          <p class="pc-lead">Satu tempat untuk absen, izin, data karyawan, dan laporan kehadiran. Dirancang untuk HRD, manajer, dan karyawan dengan hak akses yang jelas.</p>
          <div class="pc-hero-actions">
            <button type="button" class="pc-btn pc-btn--primary pc-btn--besar" data-buka-kontak>
              <i class="ri-customer-service-2-line" aria-hidden="true"></i> Hubungi HRD
            </button>
            <a class="pc-btn pc-btn--outline pc-btn--besar" href="login">
              <i class="ri-login-box-line" aria-hidden="true"></i> Masuk aplikasi
            </a>
          </div>
          <p class="pc-hero-note">Belum punya akun atau lupa kata sandi? HRD siap membantu melalui tombol di atas.</p>
          <dl class="pc-hero-stats">
            <div><dt>7</dt><dd>menu utama</dd></div>
            <div><dt>4</dt><dd>peran akses</dd></div>
            <div><dt>100%</dt><dd>komunikasi AJAX</dd></div>
            <div><dt>1</dt><dd>database terpusat</dd></div>
          </dl>
        </div>

        <div class="pc-hero-visual" aria-hidden="true">
          <div class="pc-window pc-window--hero">
            <div class="pc-window-chrome"><span class="pc-dots"><i></i><i></i><i></i></span><span>dashboard/index</span></div>
            <div class="pc-window-body">
              <div class="pc-mock-side"><span class="pc-mock-brand"><i class="ri-team-line"></i> PT Cihuy</span><span class="on">Beranda</span><span>Absensi</span><span>Karyawan</span><span>Laporan</span></div>
              <div class="pc-mock-main">
                <div class="pc-mock-top"><span>Ringkasan hari ini</span><span class="pc-mock-pill">Admin</span></div>
                <div class="pc-mock-tiles"><span>Hadir<b>19</b></span><span>Terlambat<b>2</b></span><span>Izin<b>3</b></span></div>
                <div class="pc-mock-chart"><i style="height:38%"></i><i style="height:62%"></i><i style="height:48%"></i><i style="height:80%"></i><i style="height:70%"></i><i style="height:92%"></i><i style="height:66%"></i></div>
                <div class="pc-mock-list"><span><i class="ri-checkbox-circle-line"></i> Absen masuk tercatat</span><span><i class="ri-calendar-check-line"></i> Izin disetujui</span></div>
              </div>
            </div>
          </div>
          <div class="pc-float-card pc-float-card--satu"><i class="ri-time-line"></i><span><strong>Tepat waktu</strong><small>08.00 WIB</small></span></div>
          <div class="pc-float-card pc-float-card--dua"><i class="ri-file-list-3-line"></i><span><strong>Rekap otomatis</strong><small>Bulan berjalan</small></span></div>
        </div>
      </div>
    </section>

    <section class="pc-section" id="solusi">
      <div class="pc-container">
        <div class="pc-section-head pc-reveal">
          <span class="pc-section-num">01</span>
          <div><p class="pc-kicker">SOLUSI</p><h2>Dari masalah menjadi alur yang jelas</h2><p>Pencatatan manual digantikan satu alur kerja yang bisa dipantau dan dievaluasi.</p></div>
        </div>
        <div class="pc-grid pc-grid--4">
          <article class="pc-card pc-reveal"><span class="pc-card-icon pc-icon-red"><i class="ri-error-warning-line"></i></span><h3>Masalah</h3><p>Absen manual, keterlambatan tidak tercatat, izin sulit dipantau, dan rekap dibuat berulang.</p></article>
          <article class="pc-card pc-reveal"><span class="pc-card-icon pc-icon-teal"><i class="ri-lightbulb-line"></i></span><h3>Solusi</h3><p>Aplikasi terpusat untuk absen, izin, data karyawan, dan rekap kehadiran otomatis.</p></article>
          <article class="pc-card pc-reveal"><span class="pc-card-icon pc-icon-blue"><i class="ri-route-line"></i></span><h3>Alur kerja</h3><p>Login → halaman sesuai peran → AJAX ke API → MySQL → laporan siap dipakai.</p></article>
          <article class="pc-card pc-reveal"><span class="pc-card-icon pc-icon-amber"><i class="ri-shield-check-line"></i></span><h3>Akses aman</h3><p>Hak akses diperiksa dua kali: di halaman PHP dan di API sebelum data diproses.</p></article>
        </div>
      </div>
    </section>

    <section class="pc-section pc-section--tint" id="tim">
      <div class="pc-container">
        <div class="pc-section-head pc-reveal">
          <span class="pc-section-num">02</span>
          <div><p class="pc-kicker">TIM PENGEMBANG</p><h2>Pembagian peran dalam tim</h2><p>Lima posisi dengan tanggung jawab spesifik agar proses pengembangan tetap terarah.</p></div>
        </div>
        <div class="pc-grid pc-grid--3">
          <article class="pc-card pc-tim-card pc-reveal"><span class="pc-tim-icon"><i class="ri-calendar-schedule-line"></i></span><h3>Project Manager</h3><p class="pc-meta">Marchelino</p><p>Mengatur progres, jadwal, pembagian tugas, dan evaluasi hasil kerja tim.</p></article>
          <article class="pc-card pc-tim-card pc-reveal"><span class="pc-tim-icon"><i class="ri-search-eye-line"></i></span><h3>System Analyst</h3><p class="pc-meta">Muhammad Fawwaz</p><p>Menggali kebutuhan klien, memetakan aktor, ERD, flowchart, dan spesifikasi sistem.</p></article>
          <article class="pc-card pc-tim-card pc-reveal"><span class="pc-tim-icon"><i class="ri-palette-line"></i></span><h3>UI/UX Designer</h3><p class="pc-meta">Moch Bima &amp; Ananda</p><p>Menyiapkan layout, komponen, dan pengalaman pengguna sesuai peran.</p></article>
          <article class="pc-card pc-tim-card pc-reveal"><span class="pc-tim-icon"><i class="ri-code-s-slash-line"></i></span><h3>Frontend Developer</h3><p class="pc-meta">Abdan Budiman &amp; Erlangga</p><p>Membangun halaman, interaksi, dan komunikasi data asinkron dengan fetch.</p></article>
          <article class="pc-card pc-tim-card pc-reveal"><span class="pc-tim-icon"><i class="ri-database-2-line"></i></span><h3>Backend / Logic</h3><p class="pc-meta">Marchelino</p><p>Menetapkan aturan keterlambatan, status kehadiran, dan rekap absensi.</p></article>
        </div>
      </div>
    </section>

    <section class="pc-section" id="peran">
      <div class="pc-container">
        <div class="pc-section-head pc-reveal">
          <span class="pc-section-num">03</span>
          <div><p class="pc-kicker">DEMONSTRASI</p><h2>Empat peran, empat kebutuhan</h2><p>Akun demo di bawah bisa dipakai untuk mencoba alur sesuai tanggung jawab masing-masing.</p></div>
        </div>

        <div class="pc-tabs pc-reveal" role="tablist" aria-label="Pilih peran untuk melihat gambaran dashboard">
          <button type="button" class="pc-tab active" role="tab" id="tab-superadmin" data-role="superadmin" aria-selected="true" aria-controls="panel-superadmin"><i class="ri-user-star-line" aria-hidden="true"></i> Super Admin</button>
          <button type="button" class="pc-tab" role="tab" id="tab-hrd" data-role="hrd" aria-selected="false" aria-controls="panel-hrd"><i class="ri-shield-user-line" aria-hidden="true"></i> HRD</button>
          <button type="button" class="pc-tab" role="tab" id="tab-manager" data-role="manager" aria-selected="false" aria-controls="panel-manager"><i class="ri-team-line" aria-hidden="true"></i> Manager</button>
          <button type="button" class="pc-tab" role="tab" id="tab-karyawan" data-role="karyawan" aria-selected="false" aria-controls="panel-karyawan"><i class="ri-user-line" aria-hidden="true"></i> Karyawan</button>
        </div>

        <div class="pc-tab-panels" id="pcTabPanels">
          <div class="pc-tab-panel active" id="panel-superadmin" role="tabpanel" aria-labelledby="tab-superadmin">
            <div class="pc-panel-grid">
              <div class="pc-window" aria-hidden="true"><div class="pc-window-chrome"><span class="pc-dots"><i></i><i></i><i></i></span><span>dashboard/index</span></div><div class="pc-window-body"><div class="pc-mock-side"><span class="pc-mock-brand"><i class="ri-team-line"></i> PT Cihuy</span><span class="on">Beranda</span><span>Absensi</span><span>Karyawan</span><span>Laporan</span><span>Pengaturan</span></div><div class="pc-mock-main"><div class="pc-mock-top"><span>Akses penuh seluruh fitur</span><span class="pc-mock-pill">Super Admin</span></div><div class="pc-mock-tiles"><span>Hadir<b>19</b></span><span>Karyawan<b>8</b></span><span>Kehadiran<b>94%</b></span></div><div class="pc-mock-list"><span><i class="ri-shield-check-line"></i> Bebas dari kewajiban absen</span><span><i class="ri-check-line"></i> Semua menu &amp; aksi tersedia</span></div></div></div></div>
              <div class="pc-panel-info"><span class="pc-badge pc-badge--ungu">Super Admin</span><h3>Kendali penuh tanpa absen</h3><p>Memiliki seluruh hak akses, termasuk pengelolaan data dan laporan, namun dibebaskan dari absensi harian.</p><ul><li><i class="ri-check-line" aria-hidden="true"></i> Semua menu dan aksi dapat diakses</li><li><i class="ri-check-line" aria-hidden="true"></i> Tidak perlu absen masuk atau pulang</li><li><i class="ri-check-line" aria-hidden="true"></i> Tidak masuk dalam rekap kehadiran</li></ul><span class="pc-kredensial">Demo: superadmin / superadmin123</span></div>
            </div>
          </div>
          <div class="pc-tab-panel" id="panel-hrd" role="tabpanel" aria-labelledby="tab-hrd" hidden>
            <div class="pc-panel-grid">
              <div class="pc-window" aria-hidden="true"><div class="pc-window-chrome"><span class="pc-dots"><i></i><i></i><i></i></span><span>dashboard/index</span></div><div class="pc-window-body"><div class="pc-mock-side"><span class="pc-mock-brand"><i class="ri-team-line"></i> PT Cihuy</span><span class="on">Beranda</span><span>Absensi</span><span>Karyawan</span><span>Laporan</span><span>Pengaturan</span></div><div class="pc-mock-main"><div class="pc-mock-top"><span>STATUS KEHADIRAN HARI INI</span><span class="pc-mock-pill">Admin</span></div><div class="pc-mock-tiles"><span>Hadir<b>19</b></span><span>Terlambat<b>2</b></span><span>Karyawan<b>8</b></span></div><div class="pc-mock-list"><span><i class="ri-check-line"></i> Kelola karyawan &amp; absensi</span><span><i class="ri-check-line"></i> Setujui izin, unduh CSV</span></div></div></div></div>
              <div class="pc-panel-info"><span class="pc-badge pc-badge--merah">HRD</span><h3>Gambaran penuh perusahaan</h3><p>HRD menjaga data master dan memastikan seluruh transaksi kehadiran tercatat dengan benar.</p><ul><li><i class="ri-check-line" aria-hidden="true"></i> Tambah, ubah, hapus karyawan &amp; absensi</li><li><i class="ri-check-line" aria-hidden="true"></i> Setujui atau tolak pengajuan izin</li><li><i class="ri-check-line" aria-hidden="true"></i> Lihat rekap dan unduh laporan CSV</li></ul><span class="pc-kredensial">Demo: 2024004 / admin123</span></div>
            </div>
          </div>
          <div class="pc-tab-panel" id="panel-manager" role="tabpanel" aria-labelledby="tab-manager" hidden>
            <div class="pc-panel-grid">
              <div class="pc-window" aria-hidden="true"><div class="pc-window-chrome"><span class="pc-dots"><i></i><i></i><i></i></span><span>dashboard/index</span></div><div class="pc-window-body"><div class="pc-mock-side"><span class="pc-mock-brand"><i class="ri-team-line"></i> PT Cihuy</span><span class="on">Beranda</span><span>Absensi</span><span>Karyawan</span><span>Laporan</span><span>Pengaturan</span></div><div class="pc-mock-main"><div class="pc-mock-top"><span>Ringkasan tim</span><span class="pc-mock-pill">Manager</span></div><div class="pc-mock-tiles"><span>Hadir<b>18</b></span><span>Izin<b>2</b></span><span>Kehadiran<b>91%</b></span></div><div class="pc-mock-list"><span><i class="ri-check-line"></i> Lihat tim &amp; rekap</span><span><i class="ri-check-line"></i> Setujui pengajuan izin</span></div></div></div></div>
              <div class="pc-panel-info"><span class="pc-badge pc-badge--kuning">Manager</span><h3>Pantau tim tanpa ubah data</h3><p>Fokus pada pengawasan tim dan persetujuan izin. Data master tetap dapat dilihat.</p><ul><li><i class="ri-check-line" aria-hidden="true"></i> Lihat seluruh data karyawan &amp; absensi</li><li><i class="ri-check-line" aria-hidden="true"></i> Setujui atau tolak izin</li><li><i class="ri-close-line" aria-hidden="true"></i> Tidak dapat mengubah data karyawan</li></ul><span class="pc-kredensial">Demo: 2024003 / manager123</span></div>
            </div>
          </div>
          <div class="pc-tab-panel" id="panel-karyawan" role="tabpanel" aria-labelledby="tab-karyawan" hidden>
            <div class="pc-panel-grid">
              <div class="pc-window" aria-hidden="true"><div class="pc-window-chrome"><span class="pc-dots"><i></i><i></i><i></i></span><span>dashboard/index</span></div><div class="pc-window-body"><div class="pc-mock-side"><span class="pc-mock-brand"><i class="ri-team-line"></i> PT Cihuy</span><span class="on">Beranda</span><span>Absensi</span><span>Pengaturan</span></div><div class="pc-mock-main"><div class="pc-mock-top"><span>STATUS KEHADIRAN SAYA</span><span class="pc-mock-pill">Karyawan</span></div><div class="pc-mock-tiles"><span>Hadir<b>19</b></span><span>Terlambat<b>2</b></span><span>Kehadiran<b>88%</b></span></div><div class="pc-mock-list"><span><i class="ri-login-box-line"></i> Absen masuk &amp; pulang</span><span><i class="ri-calendar-line"></i> Ajukan izin</span></div></div></div></div>
              <div class="pc-panel-info"><span class="pc-badge pc-badge--hijau">Karyawan</span><h3>Hanya data pribadi</h3><p>Antarmuka disederhanakan menjadi kebutuhan pribadi: absen, riwayat, izin, dan pengaturan akun.</p><ul><li><i class="ri-check-line" aria-hidden="true"></i> Absen masuk dan pulang satu tombol</li><li><i class="ri-check-line" aria-hidden="true"></i> Riwayat dan izin milik sendiri</li><li><i class="ri-close-line" aria-hidden="true"></i> Data rekan kerja tidak ditampilkan</li></ul><span class="pc-kredensial">Demo: 2024001 / karyawan123</span></div>
            </div>
          </div>
        </div>

        <div class="pc-demo-strip pc-reveal">
          <div><i class="ri-play-circle-line" aria-hidden="true"></i><div><h3>Coba langsung saat demonstrasi</h3><p>Masuk → absen → ajukan izin → setujui → lihat laporan → keluar.</p></div></div>
          <a class="pc-btn pc-btn--outline" href="login">Buka halaman masuk <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
        </div>
      </div>
    </section>

    <section class="pc-section pc-section--tint" id="akses">
      <div class="pc-container">
        <div class="pc-section-head pc-reveal">
          <span class="pc-section-num">04</span>
          <div><p class="pc-kicker">HAK AKSES</p><h2>Ringkasan izin per peran</h2><p>Tanda centang berarti aksi tersedia; tanda silang berarti aksi tidak diberikan.</p></div>
        </div>
        <div class="pc-card pc-table-wrap pc-reveal">
          <div class="table-responsive">
            <table class="table pc-table mb-0">
              <caption class="visually-hidden">Matriks hak akses fitur untuk empat peran</caption>
              <thead><tr><th scope="col">FITUR</th><th scope="col" class="text-center">Super Admin</th><th scope="col" class="text-center">Admin</th><th scope="col" class="text-center">Manager</th><th scope="col" class="text-center">Karyawan</th></tr></thead>
              <tbody>
                <tr><th scope="row">Absen pribadi</th><td class="text-center"><span class="pc-tidak" aria-label="Tidak perlu"><i class="ri-minus-circle-line" aria-hidden="true"></i><span class="visually-hidden">Tidak perlu absen</span></span></td><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td></tr>
                <tr><th scope="row">Lihat data karyawan</th><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-tidak"><i class="ri-close-circle-line" aria-hidden="true"></i><span class="visually-hidden">Tidak</span></span></td></tr>
                <tr><th scope="row">Tambah/ubah/hapus karyawan</th><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-tidak"><i class="ri-close-circle-line" aria-hidden="true"></i><span class="visually-hidden">Tidak</span></span></td><td class="text-center"><span class="pc-tidak"><i class="ri-close-circle-line" aria-hidden="true"></i><span class="visually-hidden">Tidak</span></span></td></tr>
                <tr><th scope="row">Setujui pengajuan izin</th><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-tidak"><i class="ri-close-circle-line" aria-hidden="true"></i><span class="visually-hidden">Tidak</span></span></td></tr>
                <tr><th scope="row">Laporan &amp; unduh CSV</th><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-ada"><i class="ri-checkbox-circle-line" aria-hidden="true"></i><span class="visually-hidden">Ya</span></span></td><td class="text-center"><span class="pc-tidak"><i class="ri-close-circle-line" aria-hidden="true"></i><span class="visually-hidden">Tidak</span></span></td></tr>
              </tbody>
            </table>
          </div>
          <p class="pc-table-note"><i class="ri-information-line" aria-hidden="true"></i> Super Admin dibebaskan dari absensi sehingga tidak mengikuti rekap kehadiran.</p>
        </div>
      </div>
    </section>

    <section class="pc-section" id="analisis">
      <div class="pc-container">
        <div class="pc-section-head pc-reveal">
          <span class="pc-section-num">05</span>
          <div><p class="pc-kicker">ANALISIS SISTEM</p><h2>ERD &amp; flowchart</h2><p>Struktur data dan alur proses dari login hingga tampilnya informasi.</p></div>
        </div>
        <div class="pc-grid pc-grid--2">
          <article class="pc-card pc-diagram pc-reveal">
            <div class="pc-diagram-head"><div><h3>Entity Relationship Diagram</h3><p>Hubungan antar entitas sistem.</p></div><span class="pc-badge pc-badge--kuning"><i class="ri-search-eye-line" aria-hidden="true"></i> System Analyst</span></div>
            <div class="pc-diagram-scroll">
              <svg viewBox="0 0 760 470" role="img" aria-label="ERD: KARYAWAN berhubungan 1:N dengan ABSENSI dan IZIN, serta 1:1 dengan USER">
                <title>Entity Relationship Diagram Sistem Absensi</title>
                <g class="erd-rel"><path d="M260 120 H500" /><text x="380" y="112">1 : N</text><path d="M260 200 H360 V360 H500" /><text x="378" y="282">1 : N</text><path d="M150 254 V300" /><text x="168" y="282">1 : 1</text></g>
                <g><rect class="erd-box" x="40" y="40" width="220" height="214" rx="8" /><rect class="erd-head" x="40" y="40" width="220" height="34" rx="8" /><rect class="erd-head" x="40" y="62" width="220" height="12" /><text class="erd-title" x="150" y="63">KARYAWAN</text><text class="erd-attr" x="54" y="88">id (PK)</text><text class="erd-attr" x="54" y="105">nip</text><text class="erd-attr" x="54" y="122">nama</text><text class="erd-attr" x="54" y="139">divisi</text><text class="erd-attr" x="54" y="156">jabatan</text><text class="erd-attr" x="54" y="173">email</text><text class="erd-attr" x="54" y="190">tanggal_masuk</text><text class="erd-attr" x="54" y="207">status</text></g>
                <g><rect class="erd-box" x="500" y="30" width="220" height="214" rx="8" /><rect class="erd-head" x="500" y="30" width="220" height="34" rx="8" /><rect class="erd-head" x="500" y="52" width="220" height="12" /><text class="erd-title" x="610" y="53">ABSENSI</text><text class="erd-attr" x="514" y="78">id (PK)</text><text class="erd-attr" x="514" y="95">karyawan_id (FK)</text><text class="erd-attr" x="514" y="112">tanggal</text><text class="erd-attr" x="514" y="129">masuk</text><text class="erd-attr" x="514" y="146">pulang</text><text class="erd-attr" x="514" y="163">durasi</text><text class="erd-attr" x="514" y="180">keterlambatan_menit</text><text class="erd-attr" x="514" y="197">status</text><text class="erd-attr" x="514" y="214">lokasi</text></g>
                <g><rect class="erd-box" x="500" y="290" width="220" height="165" rx="8" /><rect class="erd-head" x="500" y="290" width="220" height="34" rx="8" /><rect class="erd-head" x="500" y="312" width="220" height="12" /><text class="erd-title" x="610" y="313">IZIN</text><text class="erd-attr" x="514" y="340">id (PK)</text><text class="erd-attr" x="514" y="359">karyawan_id (FK)</text><text class="erd-attr" x="514" y="378">jenis</text><text class="erd-attr" x="514" y="397">tanggal</text><text class="erd-attr" x="514" y="416">keterangan</text><text class="erd-attr" x="514" y="435">status</text></g>
                <g><rect class="erd-box" x="40" y="300" width="220" height="150" rx="8" /><rect class="erd-head" x="40" y="300" width="220" height="34" rx="8" /><rect class="erd-head" x="40" y="322" width="220" height="12" /><text class="erd-title" x="150" y="323">USER / AKUN</text><text class="erd-attr" x="54" y="350">id (PK)</text><text class="erd-attr" x="54" y="369">username</text><text class="erd-attr" x="54" y="388">password</text><text class="erd-attr" x="54" y="407">nama</text><text class="erd-attr" x="54" y="426">role</text></g>
              </svg>
            </div>
            <p class="pc-diagram-note"><i class="ri-information-line" aria-hidden="true"></i> KARYAWAN memiliki banyak ABSENSI dan IZIN; satu akun USER terhubung ke satu karyawan.</p>
          </article>

          <article class="pc-card pc-diagram pc-reveal">
            <div class="pc-diagram-head"><div><h3>Flowchart alur kerja</h3><p>Proses login hingga respons JSON.</p></div><span class="pc-badge pc-badge--kuning"><i class="ri-search-eye-line" aria-hidden="true"></i> System Analyst</span></div>
            <div class="pc-diagram-scroll">
              <svg viewBox="0 0 760 660" role="img" aria-label="Flowchart: mulai, login, validasi peran, pengecekan akses, halaman sesuai peran, AJAX ke api.php, algoritma dan data JSON, respons JSON ke antarmuka, selesai">
                <title>Flowchart Alur Kerja Sistem Absensi</title>
                <defs><marker id="pcFlowArrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse"><path d="M0 0 L10 5 L0 10 z" fill="#64748b" /></marker></defs>
                <g class="flow-line"><path d="M380 56 V78" marker-end="url(#pcFlowArrow)" /><path d="M380 126 V148" marker-end="url(#pcFlowArrow)" /><path d="M380 196 V216" marker-end="url(#pcFlowArrow)" /><path d="M475 260 H558" marker-end="url(#pcFlowArrow)" /><path d="M380 302 V326" marker-end="url(#pcFlowArrow)" /><path d="M380 374 V396" marker-end="url(#pcFlowArrow)" /><path d="M380 444 V466" marker-end="url(#pcFlowArrow)" /><path d="M380 514 V536" marker-end="url(#pcFlowArrow)" /><path d="M380 584 V606" marker-end="url(#pcFlowArrow)" /></g>
                <text class="flow-label" x="395" y="316">Ya</text><text class="flow-label" x="512" y="250">Tidak</text>
                <g class="flow-start"><ellipse cx="380" cy="34" rx="66" ry="20" /><text x="380" y="38">MULAI</text></g>
                <g class="flow-node"><rect x="290" y="80" width="180" height="44" rx="8" /><text x="380" y="107">Login: NIP &amp; kata sandi</text></g>
                <g class="flow-node"><rect x="290" y="150" width="180" height="44" rx="8" /><text x="380" y="177">Validasi &amp; sesi peran</text></g>
                <g class="flow-decision"><path d="M380 218 L475 260 L380 302 L285 260 Z" /><text x="380" y="264">Akses diizinkan?</text></g>
                <g class="flow-error"><rect x="560" y="238" width="170" height="44" rx="8" /><text x="645" y="265">403: akses ditolak</text></g>
                <g class="flow-node"><rect x="290" y="328" width="180" height="44" rx="8" /><text x="380" y="355">Halaman sesuai peran</text></g>
                <g class="flow-node"><rect x="290" y="398" width="180" height="44" rx="8" /><text x="380" y="425">AJAX → api.php</text></g>
                <g class="flow-node"><rect x="290" y="468" width="180" height="44" rx="8" /><text x="380" y="495">Algoritma &amp; data JSON</text></g>
                <g class="flow-node"><rect x="290" y="538" width="180" height="44" rx="8" /><text x="380" y="565">Respons JSON → UI</text></g>
                <g class="flow-end"><ellipse cx="380" cy="628" rx="66" ry="20" /><text x="380" y="632">SELESAI</text></g>
              </svg>
            </div>
            <p class="pc-diagram-note"><i class="ri-information-line" aria-hidden="true"></i> Pemeriksaan hak akses dilakukan di halaman PHP dan di API.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="pc-section pc-section--tint" id="teknologi">
      <div class="pc-container">
        <div class="pc-section-head pc-reveal">
          <span class="pc-section-num">06</span>
          <div><p class="pc-kicker">TEKNOLOGI</p><h2>Stack &amp; material desain</h2><p>Pustaka dan material visual yang dipakai agar tampilan konsisten di seluruh halaman.</p></div>
        </div>
        <div class="pc-grid pc-grid--2">
          <article class="pc-card pc-reveal"><h3><i class="ri-font-size-2" aria-hidden="true"></i> Tipografi</h3><p>Judul memakai <strong>Lexend</strong> dan teks tubuh <strong>Source Sans 3</strong>, pasangan yang menonjolkan keterbacaan untuk kebutuhan korporat.</p><div class="pc-specimen"><strong>Aa — Sistem Absensi</strong><span>Lexend 700 · Source Sans 3 400</span></div></article>
          <article class="pc-card pc-reveal"><h3><i class="ri-apps-line" aria-hidden="true"></i> Ikon</h3><p><strong>Remixicon</strong> dipakai sebagai satu keluarga ikon vektor. Ikon dekoratif disembunyikan dari pembaca layar; ikon yang menyampaikan status diberi teks pendamping.</p><div class="pc-chips"><span><i class="ri-team-line" aria-hidden="true"></i> Karyawan</span><span><i class="ri-time-line" aria-hidden="true"></i> Absensi</span><span><i class="ri-file-list-3-line" aria-hidden="true"></i> Laporan</span></div></article>
          <article class="pc-card pc-reveal"><h3><i class="ri-stack-line" aria-hidden="true"></i> Arsitektur</h3><p>PHP native dan MySQL di Laragon; komunikasi JSON melalui <code>api.php</code> dengan <code>fetch()</code>, tampilan Bootstrap 5.3 dan JavaScript vanilla.</p><div class="pc-chips"><span>PHP 8</span><span>MySQL 8</span><span>PDO</span><span>Bootstrap 5.3</span><span>JSON</span><span>Session</span></div></article>
          <article class="pc-card pc-reveal"><h3><i class="ri-palette-line" aria-hidden="true"></i> Palet warna</h3><p>Teal sebagai identitas brand dipadukan biru profesional. Pasangan teks dan latar dipilih dengan perhatian pada kontras minimal 4.5:1.</p><div class="pc-swatches"><span style="--swatch:#0f766e">Teal</span><span style="--swatch:#14b8a6">Sec</span><span style="--swatch:#0369a1">Accent</span><span style="--swatch:#f0fdfa">Canvas</span><span style="--swatch:#134e4a">Ink</span></div></article>
        </div>
      </div>
    </section>

    <section class="pc-section" id="faq">
      <div class="pc-container">
        <div class="pc-section-head pc-reveal">
          <span class="pc-section-num">07</span>
          <div><p class="pc-kicker">PERTANYAAN UMUM</p><h2>Hal yang sering ditanyakan</h2><p>Jawaban singkat sebelum Anda mencoba aplikasi atau menghubungi HRD.</p></div>
        </div>
        <div class="pc-faq pc-reveal">
          <details><summary>Bagaimana cara mendapatkan akun?</summary><p>Hubungi HRD melalui tombol “Hubungi HRD”. Sebutkan nama, NIP jika sudah ada, dan divisi Anda. HRD akan membuatkan akun dan memberi kata sandi awal.</p></details>
          <details><summary>Saya lupa kata sandi, apa yang harus dilakukan?</summary><p>Gunakan form kontak HRD dengan topik “Lupa kata sandi”. Untuk keamanan, HRD akan memverifikasi identitas sebelum mereset kata sandi.</p></details>
          <details><summary>Apakah karyawan bisa melihat absen rekan kerja?</summary><p>Tidak. Peran karyawan hanya melihat data sendiri. Manager, Admin, dan Super Admin melihat data sesuai hak aksesnya.</p></details>
          <details><summary>Apakah Super Admin wajib absen?</summary><p>Tidak. Super Admin memiliki akses penuh tetapi dibebaskan dari absensi dan tidak ikut masuk rekap kehadiran.</p></details>
          <details><summary>Kapan HRD merespons pesan?</summary><p>Pesan yang masuk akan dibaca pada jam kerja. Sertakan nomor telepon agar HRD dapat menghubungi Anda lebih cepat.</p></details>
        </div>
      </div>
    </section>

    <section class="pc-cta" id="kontak">
      <div class="pc-container pc-cta-inner pc-reveal">
        <div>
          <p class="pc-kicker">BUTUH BANTUAN?</p>
          <h2>Tidak punya akun atau mengalami kendala?</h2>
          <p>HRD siap membantu pembuatan akun, reset kata sandi, dan pertanyaan seputar absensi.</p>
        </div>
        <div class="pc-cta-actions">
          <button type="button" class="pc-btn pc-btn--putih pc-btn--besar" data-buka-kontak><i class="ri-send-plane-2-line" aria-hidden="true"></i> Kirim pesan ke HRD</button>
          <a class="pc-btn pc-btn--transparan pc-btn--besar" href="mailto:hrd@cihuybersama.co.id"><i class="ri-mail-line" aria-hidden="true"></i> Email HRD</a>
          <a class="pc-btn pc-btn--transparan pc-btn--besar" href="https://wa.me/6281210001004" target="_blank" rel="noopener noreferrer"><i class="ri-whatsapp-line" aria-hidden="true"></i> WhatsApp</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="pc-footer">
    <div class="pc-container pc-footer-inner">
      <div><strong>PT Cihuy Bersama</strong><span>Sistem Informasi Absensi dan Manajemen Karyawan</span></div>
      <div class="pc-footer-links"><a href="slides">Mode slide <i class="ri-slideshow-3-line" aria-hidden="true"></i></a><a href="login">Masuk aplikasi <i class="ri-arrow-right-line" aria-hidden="true"></i></a><button type="button" data-buka-kontak>Hubungi HRD</button></div>
      <small>&copy; <?= date('Y') ?> PT Cihuy Bersama</small>
    </div>
  </footer>

  <button class="pc-keatas" id="pcKeAtas" type="button" aria-label="Kembali ke atas"><i class="ri-arrow-up-line" aria-hidden="true"></i></button>

  <div class="pc-modal" id="kontakModal" role="dialog" aria-modal="true" aria-labelledby="kontakJudul" aria-hidden="true">
    <div class="pc-modal-backdrop" data-tutup-kontak></div>
    <div class="pc-modal-card" role="document">
      <button type="button" class="pc-modal-close" data-tutup-kontak aria-label="Tutup form kontak"><i class="ri-close-line" aria-hidden="true"></i></button>
      <div id="kontakFormWrapper">
        <span class="pc-modal-icon"><i class="ri-customer-service-2-line" aria-hidden="true"></i></span>
        <h2 id="kontakJudul">Hubungi HRD</h2>
        <p class="pc-modal-sub">Butuh akun, lupa kata sandi, atau ingin bertanya? Isi form ini dan HRD akan menghubungi Anda.</p>
        <div class="pc-error-summary" id="kontakError" role="alert" tabindex="-1" hidden>
          <strong>Mohon periksa kembali:</strong>
          <ul id="kontakErrorList"></ul>
          <p id="kontakErrorTeks" class="pc-error-teks"></p>
          <a href="mailto:hrd@cihuybersama.co.id">Atau kirim email langsung ke HRD</a>
        </div>
        <form id="kontakForm" novalidate>
          <div class="pc-field">
            <label for="kontakNama">Nama lengkap <span aria-hidden="true">*</span></label>
            <input type="text" id="kontakNama" name="nama" autocomplete="name" aria-describedby="kontakNamaError" placeholder="Contoh: Sinta Wulandari" required />
            <p class="pc-field-error" id="kontakNamaError"></p>
          </div>
          <div class="pc-field">
            <label for="kontakKontak">Email atau nomor telepon <span aria-hidden="true">*</span></label>
            <input type="text" id="kontakKontak" name="kontak" autocomplete="email" aria-describedby="kontakKontakError kontakKontakHint" placeholder="nama@email.com atau 0812..." required />
            <p class="pc-field-hint" id="kontakKontakHint">Pakai email atau nomor yang bisa dihubungi HRD.</p>
            <p class="pc-field-error" id="kontakKontakError"></p>
          </div>
          <div class="pc-field">
            <label for="kontakTopik">Topik <span aria-hidden="true">*</span></label>
            <select id="kontakTopik" name="topik" aria-describedby="kontakTopikError" required>
              <option value="">Pilih topik...</option>
              <option value="Butuh akun baru">Butuh akun baru</option>
              <option value="Lupa kata sandi">Lupa kata sandi</option>
              <option value="Bantuan absensi">Bantuan absensi</option>
              <option value="Lainnya">Lainnya</option>
            </select>
            <p class="pc-field-error" id="kontakTopikError"></p>
          </div>
          <div class="pc-field">
            <label for="kontakPesan">Pesan <span aria-hidden="true">*</span></label>
            <textarea id="kontakPesan" name="pesan" rows="4" aria-describedby="kontakPesanError" placeholder="Ceritakan kebutuhan Anda..." required></textarea>
            <p class="pc-field-error" id="kontakPesanError"></p>
          </div>
          <button type="submit" class="pc-btn pc-btn--primary pc-btn--blok" id="kontakKirim"><span>Kirim pesan</span></button>
          <p class="pc-form-note">Pesan disimpan ke sistem HRD. Anda juga bisa menghubungi langsung via email atau WhatsApp.</p>
        </form>
      </div>
      <div class="pc-sukses" id="kontakSukses" hidden>
        <span class="pc-sukses-icon"><i class="ri-check-line" aria-hidden="true"></i></span>
        <h2>Pesan terkirim</h2>
        <p>Terima kasih. HRD akan menghubungi Anda melalui kontak yang diberikan.</p>
        <button type="button" class="pc-btn pc-btn--primary" data-tutup-kontak>Selesai</button>
      </div>
    </div>
  </div>

  <script>
    const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const keAtas = document.getElementById('pcKeAtas');
    if (keAtas) {
      const perbaruiKeAtas = () => keAtas.classList.toggle('tampil', window.scrollY > 600);
      window.addEventListener('scroll', perbaruiKeAtas, { passive: true });
      perbaruiKeAtas();
      keAtas.addEventListener('click', () => window.scrollTo({ top: 0, behavior: kurangiGerak ? 'auto' : 'smooth' }));
    }

    const navToggle = document.getElementById('pcNavToggle');
    const navMenu = document.getElementById('pcNav');
    function tutupMenu() {
      if (!navMenu || !navToggle) return;
      navMenu.classList.remove('is-open');
      navToggle.setAttribute('aria-expanded', 'false');
      navToggle.setAttribute('aria-label', 'Buka menu navigasi');
      const ikon = navToggle.querySelector('i');
      if (ikon) ikon.className = 'ri-menu-3-line';
    }
    if (navToggle && navMenu) {
      navToggle.addEventListener('click', () => {
        const buka = !navMenu.classList.contains('is-open');
        navMenu.classList.toggle('is-open', buka);
        navToggle.setAttribute('aria-expanded', String(buka));
        navToggle.setAttribute('aria-label', buka ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        const ikon = navToggle.querySelector('i');
        if (ikon) ikon.className = buka ? 'ri-close-line' : 'ri-menu-3-line';
      });
      document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navMenu.classList.contains('is-open')) {
          tutupMenu();
          navToggle.focus();
        }
      });
    }

    document.querySelectorAll('a[href^="#"]').forEach((tautan) => {
      tautan.addEventListener('click', (event) => {
        const target = document.querySelector(tautan.getAttribute('href'));
        if (!target) return;
        event.preventDefault();
        target.scrollIntoView({ behavior: kurangiGerak ? 'auto' : 'smooth', block: 'start' });
        tutupMenu();
      });
    });

    const tabPeran = Array.from(document.querySelectorAll('.pc-tabs [role="tab"]'));
    function pilihPeran(tab) {
      tabPeran.forEach((item) => {
        const aktif = item === tab;
        item.classList.toggle('active', aktif);
        item.setAttribute('aria-selected', aktif ? 'true' : 'false');
        item.tabIndex = aktif ? 0 : -1;
      });
      document.querySelectorAll('.pc-tab-panel').forEach((panel) => {
        const aktif = panel.id === 'panel-' + tab.dataset.role;
        panel.classList.toggle('active', aktif);
        panel.hidden = !aktif;
      });
    }
    tabPeran.forEach((tab, indeks) => {
      tab.tabIndex = indeks === 0 ? 0 : -1;
      tab.addEventListener('click', () => pilihPeran(tab));
      tab.addEventListener('keydown', (event) => {
        let arah = 0;
        if (event.key === 'ArrowRight') arah = 1;
        else if (event.key === 'ArrowLeft') arah = -1;
        else if (event.key === 'Home') arah = -indeks;
        else if (event.key === 'End') arah = tabPeran.length - 1 - indeks;
        else return;
        event.preventDefault();
        const berikut = tabPeran[(indeks + arah + tabPeran.length) % tabPeran.length];
        berikut.focus();
        pilihPeran(berikut);
      });
    });

    if ('IntersectionObserver' in window && !kurangiGerak) {
      const pengamat = new IntersectionObserver((entri) => {
        entri.forEach((item) => {
          if (item.isIntersecting) {
            item.target.classList.add('tampil');
            pengamat.unobserve(item.target);
          }
        });
      }, { threshold: 0.12 });
      document.querySelectorAll('.pc-reveal').forEach((el) => pengamat.observe(el));
    } else {
      document.querySelectorAll('.pc-reveal').forEach((el) => el.classList.add('tampil'));
    }

    const modal = document.getElementById('kontakModal');
    const form = document.getElementById('kontakForm');
    const errorBox = document.getElementById('kontakError');
    const errorList = document.getElementById('kontakErrorList');
    const tombolKirim = document.getElementById('kontakKirim');
    let pembukaModal = null;

    function bukaModal(pemicu) {
      if (!modal) return;
      pembukaModal = pemicu || document.activeElement;
      const wrapper = document.getElementById('kontakFormWrapper');
      const sukses = document.getElementById('kontakSukses');
      if (wrapper) wrapper.hidden = false;
      if (sukses) sukses.hidden = true;
      bersihkanError();
      modal.classList.add('show');
      modal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('pc-modal-open');
      const pertama = document.getElementById('kontakNama');
      if (pertama) pertama.focus();
    }

    function tutupModal() {
      if (!modal || !modal.classList.contains('show')) return;
      modal.classList.remove('show');
      modal.setAttribute('aria-hidden', 'true');
      document.body.classList.remove('pc-modal-open');
      if (pembukaModal && typeof pembukaModal.focus === 'function') pembukaModal.focus();
    }

    document.querySelectorAll('[data-buka-kontak]').forEach((tombol) => {
      tombol.addEventListener('click', () => bukaModal(tombol));
    });
    document.querySelectorAll('[data-tutup-kontak]').forEach((tombol) => {
      tombol.addEventListener('click', tutupModal);
    });
    if (modal) {
      modal.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
          event.stopPropagation();
          tutupModal();
          return;
        }
        if (event.key !== 'Tab') return;
        const elemen = Array.from(modal.querySelectorAll('button:not([disabled]), input, select, textarea, a[href]')).filter((el) => el.offsetParent !== null);
        if (!elemen.length) return;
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

    const aturan = {
      kontakNama: (nilai) => nilai.trim().length >= 3 ? '' : 'Nama minimal 3 karakter.',
      kontakKontak: (nilai) => {
        const teks = nilai.trim();
        const email = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(teks);
        const telepon = /^(\+?62|0)[0-9\s-]{8,}$/.test(teks);
        return email || telepon ? '' : 'Isi email atau nomor telepon yang valid.';
      },
      kontakTopik: (nilai) => nilai !== '' ? '' : 'Pilih topik kebutuhan Anda.',
      kontakPesan: (nilai) => nilai.trim().length >= 10 ? '' : 'Pesan minimal 10 karakter.'
    };

    function validasiField(id) {
      const input = document.getElementById(id);
      const pesan = document.getElementById(id + 'Error');
      if (!input || !pesan) return '';
      const kesalahan = aturan[id](input.value);
      pesan.textContent = kesalahan;
      input.setAttribute('aria-invalid', kesalahan ? 'true' : 'false');
      input.classList.toggle('tidak-valid', Boolean(kesalahan));
      return kesalahan;
    }

    Object.keys(aturan).forEach((id) => {
      const input = document.getElementById(id);
      if (input) input.addEventListener('blur', () => validasiField(id));
    });

    function tampilkanError(daftar) {
      if (!errorBox || !errorList) return;
      errorList.innerHTML = '';
      daftar.forEach((item) => {
        const li = document.createElement('li');
        const tautan = document.createElement('a');
        tautan.href = '#' + item.id;
        tautan.textContent = item.pesan;
        tautan.addEventListener('click', (event) => {
          event.preventDefault();
          const field = document.getElementById(item.id);
          if (field) field.focus();
        });
        li.appendChild(tautan);
        errorList.appendChild(li);
      });
      errorBox.hidden = false;
      errorBox.focus();
    }

    function bersihkanError() {
      if (!errorBox) return;
      errorBox.hidden = true;
      if (errorList) errorList.innerHTML = '';
      const teks = document.getElementById('kontakErrorTeks');
      if (teks) teks.textContent = '';
      errorBox.querySelectorAll('a.pc-mailto').forEach((tautan) => tautan.remove());
    }

    function isiMailto(data) {
      const subjek = encodeURIComponent('[HRD] ' + data.topik + ' — ' + data.nama);
      const isi = encodeURIComponent('Nama: ' + data.nama + '\nKontak: ' + data.kontak + '\nTopik: ' + data.topik + '\n\n' + data.pesan);
      return 'mailto:hrd@cihuybersama.co.id?subject=' + subjek + '&body=' + isi;
    }

    if (form) {
      form.addEventListener('submit', async (event) => {
        event.preventDefault();
        bersihkanError();
        const daftar = [];
        Object.keys(aturan).forEach((id) => {
          const pesan = validasiField(id);
          if (pesan) daftar.push({ id, pesan });
        });
        if (daftar.length) {
          tampilkanError(daftar);
          return;
        }

        const data = {
          nama: document.getElementById('kontakNama').value.trim(),
          kontak: document.getElementById('kontakKontak').value.trim(),
          topik: document.getElementById('kontakTopik').value,
          pesan: document.getElementById('kontakPesan').value.trim()
        };

        if (tombolKirim) {
          tombolKirim.disabled = true;
          tombolKirim.classList.add('memuat');
          tombolKirim.querySelector('span').textContent = 'Mengirim...';
        }
        try {
          const respons = await fetch('api.php?action=kontak', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
          });
          const hasil = await respons.json();
          if (!respons.ok || !hasil.ok) throw new Error(hasil.message || 'Pesan gagal dikirim.');
          if (form.parentElement) form.parentElement.hidden = true;
          const sukses = document.getElementById('kontakSukses');
          if (sukses) {
            sukses.hidden = false;
            const fokus = sukses.querySelector('button');
            if (fokus) fokus.focus();
          }
          form.reset();
          Object.keys(aturan).forEach((id) => validasiField(id));
        } catch (error) {
          tampilkanError([{ id: 'kontakPesan', pesan: error.message }]);
          const teks = document.getElementById('kontakErrorTeks');
          if (teks) teks.textContent = 'Pesan gagal dikirim. Silakan coba lagi atau gunakan email yang sudah disiapkan:';
          const tautan = document.createElement('a');
          tautan.className = 'pc-mailto';
          tautan.href = isiMailto(data);
          tautan.textContent = 'Buka email dengan pesan yang sudah disiapkan';
          if (errorBox) errorBox.appendChild(tautan);
        } finally {
          if (tombolKirim) {
            tombolKirim.disabled = false;
            tombolKirim.classList.remove('memuat');
            tombolKirim.querySelector('span').textContent = 'Kirim pesan';
          }
        }
      });
    }
  </script>
</body>
</html>
