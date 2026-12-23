<?php
declare(strict_types=1);

require __DIR__ . '/auth.php';

if (sudahLogin()) {
    redirectKe('dashboard/index');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="theme-color" content="#0F766E" />
  <meta name="description" content="Sistem absensi karyawan PT Cihuy Bersama: catat kehadiran, kelola data karyawan, ajukan izin, dan lihat laporan kehadiran dalam satu tempat." />
  <title>PT Cihuy Bersama — Sistem Absensi Karyawan</title>
  <link rel="icon" href="icon.jpeg" type="image/jpeg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link rel="stylesheet" href="transisi.css" />
  <script src="transisi.js" defer></script>
  <style>
    .landing-page {
      --brand: #0f766e;
      --brand-hover: #0b6f66;
      --brand-deep: #115e59;
      --brand-light: #f0fdfa;
      --ink: #0f172a;
      --muted: #475569;
      --line: #e2e8f0;
      --canvas: #f6f8f8;
      --white: #ffffff;
      --mint: #ccfbf1;
      --radius-lg: 24px;
      --radius-md: 16px;
      --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.06), 0 4px 12px rgba(15, 23, 42, 0.04);
      --shadow-lg: 0 24px 60px rgba(15, 23, 42, 0.16);
      --font: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
      font-family: var(--font);
      color: var(--ink);
      background: var(--white);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    .landing-page *, .landing-page *::before, .landing-page *::after { box-sizing: border-box; }
    .landing-page img { max-width: 100%; height: auto; }
    .landing-page a { text-decoration: none; }
    .landing-page button { font-family: inherit; }

    .skip-link {
      position: fixed;
      top: 8px;
      left: 8px;
      z-index: 2000;
      padding: 12px 18px;
      background: var(--ink);
      color: var(--white);
      border-radius: 10px;
      transform: translateY(-160%);
      transition: transform 160ms ease;
    }
    .skip-link:focus { transform: translateY(0); }

    .landing-page :focus-visible {
      outline: 3px solid #0f766e;
      outline-offset: 3px;
      border-radius: 6px;
    }

    .site-header {
      position: sticky;
      top: 0;
      z-index: 1000;
      background: rgba(255, 255, 255, 0.94);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--line);
    }
    .nav-wrap {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      min-height: 72px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
    }
    .brand {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      color: var(--ink);
      flex-shrink: 0;
    }
    .brand-mark {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      object-fit: contain;
      background: var(--white);
      border: 1px solid var(--line);
    }
    .brand-name { font-size: 0.95rem; font-weight: 800; line-height: 1.2; letter-spacing: -0.01em; }
    .brand-tag { display: block; font-size: 0.7rem; font-weight: 500; color: var(--muted); }

    .nav-links { display: flex; align-items: center; gap: 8px; }
    .nav-link {
      display: inline-flex;
      align-items: center;
      min-height: 44px;
      padding: 0 14px;
      border-radius: 10px;
      color: var(--muted);
      font-size: 0.9rem;
      font-weight: 600;
      transition: color 180ms ease, background-color 180ms ease;
    }
    .nav-link:hover { color: var(--brand); background: var(--brand-light); }
    .nav-toggle {
      display: none;
      align-items: center;
      justify-content: center;
      width: 44px;
      height: 44px;
      border: 1px solid var(--line);
      border-radius: 12px;
      background: var(--white);
      color: var(--ink);
      cursor: pointer;
    }
    .nav-toggle i { font-size: 1.3rem; }

    .button {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      min-height: 48px;
      padding: 0 24px;
      border-radius: 999px;
      font-size: 0.92rem;
      font-weight: 700;
      cursor: pointer;
      transition: background-color 180ms ease, color 180ms ease, border-color 180ms ease, transform 180ms ease, box-shadow 180ms ease;
    }
    .button:hover { transform: translateY(-2px); }
    .button:active { transform: translateY(0); }
    .button-primary { background: var(--brand); color: var(--white); border: 1px solid var(--brand); }
    .button-primary:hover { background: var(--brand-hover); color: var(--white); box-shadow: 0 10px 24px rgba(15, 118, 110, 0.22); }
    .button-light { background: var(--white); color: var(--brand-deep); border: 1px solid var(--white); }
    .button-light:hover { background: var(--mint); color: var(--brand-deep); }
    .button-ghost { background: transparent; color: var(--white); border: 1px solid rgba(255, 255, 255, 0.55); }
    .button-ghost:hover { background: rgba(255, 255, 255, 0.12); color: var(--white); }
    .button-outline { background: var(--white); color: var(--brand-deep); border: 1px solid var(--line); }
    .button-outline:hover { border-color: var(--brand); color: var(--brand); }
    .button i { font-size: 1.05rem; }

    section[id] { scroll-margin-top: 88px; }

    .hero {
      position: relative;
      overflow: hidden;
      color: var(--white);
      background:
        radial-gradient(circle at 85% 10%, rgba(45, 212, 191, 0.16), transparent 42%),
        radial-gradient(circle at 8% 92%, rgba(13, 148, 136, 0.22), transparent 40%),
        linear-gradient(135deg, #0b6f66 0%, #0f766e 52%, #115e59 100%);
    }
    .hero::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image: radial-gradient(rgba(255, 255, 255, 0.14) 1px, transparent 1px);
      background-size: 26px 26px;
      opacity: 0.4;
      pointer-events: none;
    }
    .hero-grid {
      position: relative;
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
      align-items: center;
      gap: 56px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 88px 24px 104px;
    }
    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin: 0 0 20px;
      font-size: 0.76rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--mint);
    }
    .eyebrow-dot { width: 8px; height: 8px; border-radius: 50%; background: #5eead4; box-shadow: 0 0 0 5px rgba(94, 234, 212, 0.16); }
    .hero h1 {
      margin: 0;
      font-size: clamp(2.4rem, 5.2vw, 3.85rem);
      font-weight: 800;
      line-height: 1.08;
      letter-spacing: -0.035em;
    }
    .hero h1 span { color: var(--mint); }
    .hero-lead {
      max-width: 560px;
      margin: 22px 0 0;
      font-size: 1rem;
      line-height: 1.75;
      color: #d9fbf5;
    }
    .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 32px; }
    .hero-points {
      display: flex;
      flex-wrap: wrap;
      gap: 12px 24px;
      margin: 30px 0 0;
      padding: 0;
      list-style: none;
    }
    .hero-points li { display: inline-flex; align-items: center; gap: 8px; font-size: 0.84rem; font-weight: 500; color: #d9fbf5; }
    .hero-points i { color: #5eead4; font-size: 1.05rem; }

    .hero-visual { position: relative; min-width: 0; }
    .mockup {
      position: relative;
      overflow: hidden;
      border-radius: var(--radius-lg);
      background: var(--white);
      border: 1px solid rgba(255, 255, 255, 0.3);
      box-shadow: var(--shadow-lg);
    }
    .mockup-bar {
      display: flex;
      align-items: center;
      gap: 7px;
      height: 38px;
      padding: 0 16px;
      background: #f1f5f9;
      border-bottom: 1px solid var(--line);
    }
    .mockup-bar span { width: 9px; height: 9px; border-radius: 50%; background: #cbd5e1; }
    .mockup-bar span:first-child { background: #f87171; }
    .mockup-bar span:nth-child(2) { background: #fbbf24; }
    .mockup-bar span:nth-child(3) { background: #34d399; }
    .mockup img { display: block; width: 100%; height: auto; }
    .float-card {
      position: absolute;
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 14px 18px;
      background: var(--white);
      color: var(--ink);
      border-radius: 14px;
      box-shadow: var(--shadow-lg);
    }
    .float-card .float-icon {
      display: grid;
      place-items: center;
      width: 38px;
      height: 38px;
      border-radius: 10px;
      font-size: 1.1rem;
    }
    .float-card .float-icon.green { background: #d1fae5; color: #047857; }
    .float-card .float-icon.amber { background: #fef3c7; color: #b45309; }
    .float-card strong { display: block; font-size: 1.05rem; line-height: 1.2; }
    .float-card small { display: block; font-size: 0.72rem; color: var(--muted); }
    .float-card-1 { top: 12%; right: -24px; }
    .float-card-2 { bottom: 8%; left: -28px; }

    .stats {
      border-bottom: 1px solid var(--line);
      background: var(--white);
    }
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 24px;
    }
    .stat-item { padding: 30px 18px; text-align: center; border-right: 1px solid var(--line); }
    .stat-item:last-child { border-right: 0; }
    .stat-number { display: block; font-size: 1.9rem; font-weight: 800; letter-spacing: -0.03em; color: var(--brand-deep); }
    .stat-label { display: block; margin-top: 4px; font-size: 0.82rem; color: var(--muted); }

    .section { padding: 88px 0; }
    .section-head { max-width: 720px; margin: 0 auto 44px; text-align: center; }
    .section-head .eyebrow { color: var(--brand); }
    .section-head .eyebrow-dot { background: var(--brand); box-shadow: 0 0 0 5px rgba(15, 118, 110, 0.12); }
    .section-head h2 { margin: 0; font-size: clamp(1.8rem, 3.2vw, 2.5rem); font-weight: 800; line-height: 1.2; letter-spacing: -0.03em; }
    .section-head p { margin: 16px 0 0; color: var(--muted); font-size: 0.98rem; }
    .container { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 24px; }

    .feature-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 20px; }
    .feature-card {
      padding: 30px;
      background: var(--white);
      border: 1px solid var(--line);
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-sm);
      transition: border-color 200ms ease, transform 200ms ease, box-shadow 200ms ease;
    }
    .feature-card:hover { transform: translateY(-4px); border-color: #99f6e4; box-shadow: 0 18px 36px rgba(15, 23, 42, 0.09); }
    .feature-icon {
      display: grid;
      place-items: center;
      width: 52px;
      height: 52px;
      margin-bottom: 20px;
      border-radius: 14px;
      background: var(--brand-light);
      color: var(--brand);
      font-size: 1.5rem;
    }
    .feature-card h3 { margin: 0 0 10px; font-size: 1.1rem; font-weight: 700; letter-spacing: -0.01em; }
    .feature-card p { margin: 0; font-size: 0.9rem; line-height: 1.7; color: var(--muted); }

    .roles-section { background: var(--brand-light); }
    .role-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; }
    .role-card {
      display: flex;
      flex-direction: column;
      padding: 28px;
      background: var(--white);
      border: 1px solid #ccfbf1;
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-sm);
    }
    .role-icon {
      display: grid;
      place-items: center;
      width: 46px;
      height: 46px;
      margin-bottom: 18px;
      border-radius: 12px;
      background: var(--brand);
      color: var(--white);
      font-size: 1.3rem;
    }
    .role-card h3 { margin: 0 0 6px; font-size: 1.1rem; font-weight: 700; }
    .role-card > p { margin: 0 0 18px; font-size: 0.88rem; color: var(--muted); }
    .role-list { margin: 0 0 20px; padding: 0; list-style: none; }
    .role-list li { display: flex; align-items: flex-start; gap: 9px; margin-bottom: 9px; font-size: 0.86rem; color: var(--ink); }
    .role-list i { flex: 0 0 auto; margin-top: 4px; color: var(--brand); font-size: 0.9rem; }
    .demo-akun {
      display: block;
      margin-top: auto;
      padding: 10px 12px;
      background: #f0fdfa;
      border: 1px dashed #99f6e4;
      border-radius: 10px;
      font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
      font-size: 0.75rem;
      color: var(--brand-deep);
      overflow-wrap: anywhere;
    }
    .role-note { margin: 26px 0 0; text-align: center; font-size: 0.88rem; color: var(--muted); }
    .role-note a { color: var(--brand); font-weight: 700; }
    .role-note a:hover { text-decoration: underline; }

    .cta-section { padding: 88px 24px; background: var(--white); }
    .cta-panel {
      position: relative;
      overflow: hidden;
      max-width: 1200px;
      margin: 0 auto;
      padding: 64px 40px;
      border-radius: 28px;
      text-align: center;
      color: var(--white);
      background: linear-gradient(135deg, #0b6f66, #0f766e 55%, #115e59);
    }
    .cta-panel::after {
      content: "";
      position: absolute;
      right: -60px;
      bottom: -120px;
      width: 320px;
      height: 320px;
      border: 1px solid rgba(255, 255, 255, 0.16);
      border-radius: 50%;
      pointer-events: none;
    }
    .cta-panel h2 { position: relative; margin: 0; font-size: clamp(1.8rem, 3.4vw, 2.5rem); font-weight: 800; letter-spacing: -0.03em; }
    .cta-panel p { position: relative; max-width: 620px; margin: 14px auto 30px; color: #d9fbf5; }
    .cta-actions { position: relative; display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }

    .site-footer { border-top: 1px solid var(--line); background: #fbfcfc; }
    .footer-inner {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      max-width: 1200px;
      margin: 0 auto;
      padding: 32px 24px;
    }
    .footer-brand { display: flex; align-items: center; gap: 12px; }
    .footer-brand img { width: 38px; height: 38px; border-radius: 10px; border: 1px solid var(--line); }
    .footer-brand strong { display: block; font-size: 0.9rem; }
    .footer-brand small { display: block; color: var(--muted); font-size: 0.75rem; }
    .footer-links { display: flex; flex-wrap: wrap; gap: 8px 22px; }
    .footer-links a { color: var(--muted); font-size: 0.85rem; font-weight: 600; }
    .footer-links a:hover { color: var(--brand); }
    .footer-copy { width: 100%; padding-top: 18px; border-top: 1px solid var(--line); color: var(--muted); font-size: 0.78rem; }

    .reveal { opacity: 0; transform: translateY(14px); transition: opacity 520ms ease, transform 520ms cubic-bezier(0.22, 1, 0.36, 1); }
    .reveal.is-visible { opacity: 1; transform: none; }

    @media (min-width: 1200px) {
      .feature-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }
    @media (max-width: 991.98px) {
      .hero-grid { grid-template-columns: 1fr; gap: 48px; padding: 68px 24px 80px; }
      .hero-lead { max-width: 640px; }
      .hero-visual { max-width: 720px; margin: 0 auto; width: 100%; }
      .float-card-1 { right: 0; }
      .float-card-2 { left: 0; }
      .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .stat-item:nth-child(2) { border-right: 0; }
      .stat-item:nth-child(-n+2) { border-bottom: 1px solid var(--line); }
      .role-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
      .nav-toggle { display: inline-flex; }
      .nav-links {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        display: none;
        flex-direction: column;
        align-items: stretch;
        gap: 4px;
        padding: 12px 24px 20px;
        background: var(--white);
        border-bottom: 1px solid var(--line);
        box-shadow: var(--shadow-sm);
      }
      .nav-links.is-open { display: flex; }
      .nav-link { min-height: 48px; }
      .nav-links .button { margin-top: 8px; width: 100%; }
    }
    @media (max-width: 640px) {
      .nav-wrap { padding: 0 16px; }
      .brand-name { font-size: 0.86rem; }
      .brand-tag { font-size: 0.66rem; }
      .hero-grid { padding: 56px 18px 72px; gap: 40px; }
      .hero-lead { font-size: 0.96rem; }
      .hero-actions .button { width: 100%; }
      .float-card { display: none; }
      .container, .stats-grid { padding-left: 18px; padding-right: 18px; }
      .section { padding: 64px 0; }
      .feature-grid, .role-grid { grid-template-columns: 1fr; }
      .cta-section { padding: 64px 18px; }
      .cta-panel { padding: 48px 22px; border-radius: 20px; }
      .cta-actions .button { width: 100%; }
      .footer-inner { padding: 28px 18px; }
    }
    .hero :focus-visible, .cta-panel :focus-visible { outline-color: #ffffff; outline-offset: 4px; }

    @media print {
      .landing-page .reveal { opacity: 1 !important; transform: none !important; }
      .site-header, .nav-toggle { position: static; }
    }
    @media (prefers-reduced-motion: reduce) {
      .landing-page *, .landing-page *::before, .landing-page *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
        scroll-behavior: auto !important;
      }
      .reveal { opacity: 1; transform: none; }
    }
  </style>
</head>
<body class="landing-page">
  <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

  <header class="site-header">
    <div class="nav-wrap">
      <a class="brand" href="./" aria-label="PT Cihuy Bersama, halaman utama">
        <img class="brand-mark" src="icon.jpeg" alt="" width="44" height="44" />
        <span class="brand-name">PT Cihuy Bersama<span class="brand-tag">Sistem absensi karyawan</span></span>
      </a>

      <button class="nav-toggle" id="navToggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="navMenu">
        <i class="ri-menu-2-line" aria-hidden="true"></i>
      </button>

      <nav class="nav-links" id="navMenu" aria-label="Navigasi utama">
        <a class="nav-link" href="#beranda">Beranda</a>
        <a class="nav-link" href="#fitur">Fitur</a>
        <a class="nav-link" href="#peran">Peran</a>
        <a class="nav-link" href="presentasi">Presentasi</a>
        <a class="button button-primary" href="login">Masuk sistem <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
      </nav>
    </div>
  </header>

  <main id="konten-utama">
    <section class="hero" id="beranda" aria-labelledby="heroJudul">
      <div class="hero-grid">
        <div class="hero-copy">
          <p class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span> Sistem absensi karyawan</p>
          <h1 id="heroJudul">Satu tempat untuk <span>kehadiran tim Anda.</span></h1>
          <p class="hero-lead">Catat absen masuk dan pulang, kelola data karyawan, ajukan izin, dan pantau laporan kehadiran PT Cihuy Bersama dalam satu sistem yang sederhana.</p>
          <div class="hero-actions">
            <a class="button button-light" href="login">Masuk ke sistem <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
            <a class="button button-ghost" href="presentasi">Lihat pembagian peran</a>
          </div>
          <ul class="hero-points">
            <li><i class="ri-checkbox-circle-line" aria-hidden="true"></i> Absen masuk &amp; pulang</li>
            <li><i class="ri-checkbox-circle-line" aria-hidden="true"></i> Izin dan cuti online</li>
            <li><i class="ri-checkbox-circle-line" aria-hidden="true"></i> Laporan real-time</li>
          </ul>
        </div>

        <div class="hero-visual" aria-label="Pratinjau tampilan dashboard sistem absensi">
          <div class="mockup">
            <div class="mockup-bar" aria-hidden="true"><span></span><span></span><span></span></div>
            <img src="design-figma/Dash - Laptop.png" alt="Tampilan dashboard beranda yang menampilkan status kehadiran, statistik, grafik kehadiran, dan daftar aktivitas karyawan" width="1440" height="1180" fetchpriority="high" decoding="async" />
          </div>
          <div class="float-card float-card-1" aria-hidden="true">
            <span class="float-icon green"><i class="ri-check-line"></i></span>
            <span><strong>94%</strong><small>Kehadiran bulan ini</small></span>
          </div>
          <div class="float-card float-card-2" aria-hidden="true">
            <span class="float-icon amber"><i class="ri-time-line"></i></span>
            <span><strong>2 kali</strong><small>Keterlambatan tercatat</small></span>
          </div>
        </div>
      </div>
    </section>

    <section class="stats" aria-label="Ringkasan sistem">
      <div class="stats-grid">
        <div class="stat-item"><span class="stat-number">3</span><span class="stat-label">Peran pengguna</span></div>
        <div class="stat-item"><span class="stat-number">4</span><span class="stat-label">Modul utama</span></div>
        <div class="stat-item"><span class="stat-number">1</span><span class="stat-label">Sistem terpadu</span></div>
        <div class="stat-item"><span class="stat-number">100%</span><span class="stat-label">Berbasis web</span></div>
      </div>
    </section>

    <section class="section" id="fitur" aria-labelledby="fiturJudul">
      <div class="container">
        <div class="section-head" data-reveal>
          <p class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span> Fitur utama</p>
          <h2 id="fiturJudul">Semua yang dibutuhkan untuk mengelola kehadiran</h2>
          <p>Dari pencatatan harian hingga laporan bulanan, setiap alur kerja tersedia dalam satu antarmuka yang konsisten.</p>
        </div>
        <div class="feature-grid">
          <article class="feature-card" data-reveal>
            <span class="feature-icon"><i class="ri-login-box-line" aria-hidden="true"></i></span>
            <h3>Absen masuk &amp; pulang</h3>
            <p>Karyawan mencatat kehadiran dengan satu tombol. Sistem menghitung keterlambatan dan durasi kerja secara otomatis.</p>
          </article>
          <article class="feature-card" data-reveal>
            <span class="feature-icon"><i class="ri-team-line" aria-hidden="true"></i></span>
            <h3>Data karyawan</h3>
            <p>HRD dapat menambah, memperbarui, dan menghapus data karyawan beserta riwayat kehadirannya.</p>
          </article>
          <article class="feature-card" data-reveal>
            <span class="feature-icon"><i class="ri-calendar-line" aria-hidden="true"></i></span>
            <h3>Izin &amp; cuti</h3>
            <p>Ajukan izin atau cuti secara online, lalu pantau status persetujuan dari manager dan HRD.</p>
          </article>
          <article class="feature-card" data-reveal>
            <span class="feature-icon"><i class="ri-bar-chart-line" aria-hidden="true"></i></span>
            <h3>Laporan kehadiran</h3>
            <p>Rekap bulanan menampilkan hadir, terlambat, izin, alpha, dan predikat kinerja setiap karyawan.</p>
          </article>
        </div>
      </div>
    </section>

    <section class="section roles-section" id="peran" aria-labelledby="peranJudul">
      <div class="container">
        <div class="section-head" data-reveal>
          <p class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span> Akses sesuai peran</p>
          <h2 id="peranJudul">Tiga peran, satu alur kerja yang jelas</h2>
          <p>Setiap pengguna melihat dan melakukan hanya apa yang menjadi tanggung jawabnya.</p>
        </div>
        <div class="role-grid">
          <article class="role-card" data-reveal>
            <span class="role-icon"><i class="ri-shield-user-line" aria-hidden="true"></i></span>
            <h3>HRD</h3>
            <p>Akses penuh untuk mengelola sistem dan tim.</p>
            <ul class="role-list">
              <li><i class="ri-check-line" aria-hidden="true"></i> Kelola seluruh data karyawan</li>
              <li><i class="ri-check-line" aria-hidden="true"></i> Tambah &amp; hapus absensi</li>
              <li><i class="ri-check-line" aria-hidden="true"></i> Lihat laporan &amp; setujui izin</li>
            </ul>
            <span class="demo-akun">Demo: 2024004 / admin123</span>
          </article>
          <article class="role-card" data-reveal>
            <span class="role-icon"><i class="ri-user-star-line" aria-hidden="true"></i></span>
            <h3>Manager</h3>
            <p>Pantau tim dan proses persetujuan izin.</p>
            <ul class="role-list">
              <li><i class="ri-check-line" aria-hidden="true"></i> Lihat data &amp; rekap tim</li>
              <li><i class="ri-check-line" aria-hidden="true"></i> Setujui atau tolak izin</li>
              <li><i class="ri-check-line" aria-hidden="true"></i> Akses laporan kehadiran</li>
            </ul>
            <span class="demo-akun">Demo: 2024003 / manager123</span>
          </article>
          <article class="role-card" data-reveal>
            <span class="role-icon"><i class="ri-user-line" aria-hidden="true"></i></span>
            <h3>Karyawan</h3>
            <p>Fokus pada kehadiran dan pengajuan pribadi.</p>
            <ul class="role-list">
              <li><i class="ri-check-line" aria-hidden="true"></i> Absen masuk &amp; pulang</li>
              <li><i class="ri-check-line" aria-hidden="true"></i> Lihat riwayat sendiri</li>
              <li><i class="ri-check-line" aria-hidden="true"></i> Ajukan izin &amp; cuti</li>
            </ul>
            <span class="demo-akun">Demo: 2024001 / karyawan123</span>
          </article>
        </div>
        <p class="role-note">Penjelasan lengkap skenario demonstrasi tersedia di <a href="presentasi">halaman presentasi</a>.</p>
      </div>
    </section>

    <section class="cta-section" aria-labelledby="ctaJudul">
      <div class="cta-panel" data-reveal>
        <h2 id="ctaJudul">Siap mencatat kehadiran tim?</h2>
        <p>Masuk menggunakan akun demo sesuai peran untuk mencoba alur absensi, pengajuan izin, dan laporan kehadiran.</p>
        <div class="cta-actions">
          <a class="button button-light" href="login">Masuk sekarang <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
          <a class="button button-ghost" href="presentasi">Pelajari alurnya</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-inner">
      <div class="footer-brand">
        <img src="icon.jpeg" alt="" width="38" height="38" />
        <span><strong>PT Cihuy Bersama</strong><small>Sistem absensi karyawan</small></span>
      </div>
      <nav class="footer-links" aria-label="Tautan kaki halaman">
        <a href="#beranda">Beranda</a>
        <a href="#fitur">Fitur</a>
        <a href="#peran">Peran</a>
        <a href="presentasi">Presentasi</a>
        <a href="login">Masuk</a>
      </nav>
      <p class="footer-copy">&copy; <?= date('Y') ?> PT Cihuy Bersama. Seluruh hak dilindungi.</p>
    </div>
  </footer>

  <script>
    (function () {
      const toggle = document.getElementById('navToggle');
      const menu = document.getElementById('navMenu');

      function tutupMenu() {
        menu.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka menu navigasi');
        toggle.querySelector('i').className = 'ri-menu-2-line';
      }

      toggle.addEventListener('click', function () {
        const buka = !menu.classList.contains('is-open');
        menu.classList.toggle('is-open', buka);
        toggle.setAttribute('aria-expanded', String(buka));
        toggle.setAttribute('aria-label', buka ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        toggle.querySelector('i').className = buka ? 'ri-close-line' : 'ri-menu-2-line';
      });

      menu.addEventListener('click', function (event) {
        if (event.target.closest('a')) tutupMenu();
      });

      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && menu.classList.contains('is-open')) {
          tutupMenu();
          toggle.focus();
        }
      });

      const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const elemen = Array.from(document.querySelectorAll('[data-reveal]'));
      if (!kurangiGerak && 'IntersectionObserver' in window) {
        elemen.forEach((el) => el.classList.add('reveal'));
        const pengamat = new IntersectionObserver(function (entri) {
          entri.forEach((item) => {
            if (item.isIntersecting) {
              item.target.classList.add('is-visible');
              pengamat.unobserve(item.target);
            }
          });
        }, { threshold: 0.12 });
        elemen.forEach((el, i) => {
          el.style.transitionDelay = Math.min(i, 6) * 45 + 'ms';
          pengamat.observe(el);
        });
      }
    })();
  </script>
</body>
</html>
