<?php
declare(strict_types=1);
require __DIR__ . '/auth.php';

$error = '';
$username = '';

if (sudahLogin()) {
    redirectKe('dashboard/index');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $pengguna = dbRow(
        'SELECT id, username, password, nama, role, karyawan_id, divisi, jabatan FROM users WHERE username = :username',
        ['username' => $username]
    );

    if ($username === '' || $password === '') {
        $error = 'NIP/username dan kata sandi wajib diisi.';
    } elseif ($pengguna === null || !password_verify($password, (string)($pengguna['password'] ?? ''))) {
        $error = 'NIP/username atau kata sandi tidak benar.';
    } else {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$pengguna['id'],
            'username' => (string)$pengguna['username'],
            'nama' => (string)$pengguna['nama'],
            'role' => (string)$pengguna['role'],
            'karyawan_id' => (int)$pengguna['karyawan_id'],
            'divisi' => (string)($pengguna['divisi'] ?? ''),
            'jabatan' => (string)($pengguna['jabatan'] ?? '')
        ];
        redirectKe('dashboard/index');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk - Sistem Absensi PT Cihuy Bersama</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" href="icon.jpeg" type="image/x-icon">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="transisi.css">
  <script src="transisi.js" defer></script>
</head>
<body>
  <div class="container-fluid p-0">
    <div class="row g-0">
      <div class="col-md-6 left-panel d-flex flex-column justify-content-between">
        <div class="d-flex align-items-center gap-3">
          <div class="logo-placeholder-left">
            <img src="icon.jpeg" alt="Logo PT Cihuy Bersama" style="width: 100%; height: 100%; object-fit: contain; border-radius: 20px;">
          </div>
          <div>
            <h1 class="brand-title">PT Cihuy Bersama</h1>
            <span class="brand-subtitle d-block">Sistem absensi karyawan</span>
          </div>
        </div>

        <div class="my-4">
          <h2 class="hero-heading mb-3">SISTEM ABSENSI<br>KARYAWAN</h2>
          <p class="hero-desc mb-0">Catat kehadiran, kelola data karyawan, dan ajukan izin sesuai hak akses peran Anda.</p>
        </div>

        <div class="left-footer">Sistem Absensi Karyawan &mdash; Login peran</div>

        <svg class="clock-watermark" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <g stroke="#ffffff" stroke-width="3" stroke-linecap="round">
            <line x1="100" y1="10" x2="100" y2="28" />
            <line x1="100" y1="172" x2="100" y2="190" />
            <line x1="100" y1="100" x2="28" y2="100" />
            <line x1="172" y1="100" x2="190" y2="100" />
            <line x1="36.4" y1="36.4" x2="49.1" y2="49.1" />
            <line x1="150.9" y1="150.9" x2="163.6" y2="163.6" />
            <line x1="163.6" y1="36.4" x2="150.9" y2="49.1" />
            <line x1="49.1" y1="150.9" x2="36.4" y2="163.6" />
          </g>
        </svg>
      </div>

      <div class="col-md-6 right-panel d-flex align-items-center justify-content-center">
        <div class="login-box">
          <div class="logo-placeholder-right">
            <img src="icon.jpeg" alt="Logo PT Cihuy Bersama" style="width: 100%; height: 100%; object-fit: contain;">
          </div>

          <div class="text-center mb-4">
            <h2 class="form-title mb-1">Selamat datang kembali</h2>
            <p class="form-subtitle mb-0">Masukkan NIP/username dan kata sandi Anda.</p>
          </div>

          <form method="post" action="" novalidate>
            <div class="mb-3">
              <label for="username" class="form-label-custom text-uppercase">NIP / USERNAME</label>
              <input type="text" class="form-control input-custom" id="username" name="username" value="<?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>" placeholder="Contoh: 2024001" autocomplete="username" required />
            </div>

            <div class="mb-3">
              <label for="kataSandi" class="form-label-custom">Kata sandi</label>
              <div class="password-wrapper">
                <input type="password" class="form-control input-custom" id="kataSandi" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required />
                <button type="button" class="btn-toggle-pass" id="togglePassword">Tampilkan</button>
              </div>
            </div>

            <?php if ($error !== ''): ?>
              <div class="alert alert-danger py-2 small" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <button type="submit" class="btn btn-submit-teal mb-3">Masuk</button>

            <p class="text-center help-text mb-0">Belum punya akun? <a class="link-teal" data-buka-kontak>Hubungi HRD</a></p>
          </form>

          <!-- <div class="demo-panel mt-4">
            <p class="demo-title mb-2"><i class="ri-shield-user-line"></i> AKUN DEMO PERAN</p>
            <button type="button" class="demo-akun" data-username="2024004" data-password="admin123">
              <span class="demo-badge badge-admin">HRD</span>
              <span class="demo-detail"><strong>2024004 / admin123</strong><small>HRD &mdash; akses penuh karyawan, absensi, laporan.</small></span>
            </button>
            <button type="button" class="demo-akun" data-username="2024003" data-password="manager123">
              <span class="demo-badge badge-manager">Manager</span>
              <span class="demo-detail"><strong>2024003 / manager123</strong><small>Lihat tim &amp; rekap, setujui izin (tanpa hapus data).</small></span>
            </button>
            <button type="button" class="demo-akun" data-username="2024001" data-password="karyawan123">
              <span class="demo-badge badge-karyawan">Karyawan</span>
              <span class="demo-detail"><strong>2024001 / karyawan123</strong><small>Absen pribadi, riwayat sendiri, pengajuan izin.</small></span>
            </button>
          </div> -->

          <!-- <p class="text-center mt-3 mb-0"><a href="presentasi" class="link-teal">Lihat pembagian peran &amp; skenario demonstrasi</a></p> -->
        </div>
      </div>
    </div>
  </div>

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
          <!-- <p class="pc-form-note">Pesan disimpan ke sistem HRD. Anda juga bisa menghubungi langsung via email atau WhatsApp.</p> -->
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('kataSandi');

    togglePassword.addEventListener('click', function () {
      const isPassword = passwordInput.getAttribute('type') === 'password';
      passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
      this.textContent = isPassword ? 'Sembunyikan' : 'Tampilkan';
    });

    document.querySelectorAll('.demo-akun').forEach((tombol) => {
      tombol.addEventListener('click', () => {
        document.getElementById('username').value = tombol.dataset.username;
        passwordInput.value = tombol.dataset.password;
        document.getElementById('username').focus();
      });
    });
  </script>

  <script>
    (() => {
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
        tombol.addEventListener('click', (event) => {
          event.preventDefault();
          bukaModal(tombol);
        });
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
    })();
  </script>
</body>
</html>
