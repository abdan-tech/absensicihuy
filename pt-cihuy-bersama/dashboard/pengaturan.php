<?php
declare(strict_types=1);
require __DIR__ . '/../auth.php';
requireLogin();
$pesanMasuk = [];
$fotoSaya = fotoProfilSaya();
$bolehHapusPesan = boleh('kontak.hapus');
if (boleh('karyawan.lihat')) {
    $pesanMasuk = dbAll(
        "SELECT id, nama, kontak, topik, pesan, DATE_FORMAT(dibuat_pada, '%Y-%m-%d %H:%i') AS waktu
         FROM kontak_hrd ORDER BY id DESC LIMIT 5"
    );
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pengaturan  -  PT Cihuy Bersama</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="../transisi.css" />
  <script src="../transisi.js" defer></script>
</head>
<body data-page="pengaturan">
  <div class="app">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <div class="main">
      <?php include __DIR__ . '/_topbar.php'; ?>

      <main class="content">
        <div class="mb-3">
          <h2 class="page-title mb-1">Pengaturan</h2>
          <p class="page-subtitle mb-0">Kelola profil, preferensi, dan keamanan akun Anda.</p>
        </div>

        <div class="row g-3">
          <div class="col-lg-7">
            <section class="card panel mb-3">
              <div class="panel-body">
                <div class="d-flex align-items-center gap-3 mb-4">
                  <div class="avatar-upload">
                    <span class="avatar avatar-lg" id="avatarProfil">
                      <?php if ($fotoSaya !== ''): ?>
                        <img src="<?= htmlspecialchars($fotoSaya, ENT_QUOTES, 'UTF-8') ?>" alt="Foto profil <?= htmlspecialchars(currentNama(), ENT_QUOTES, 'UTF-8') ?>" />
                      <?php else: ?>
                        <?= htmlspecialchars(inisialNama(currentNama()), ENT_QUOTES, 'UTF-8') ?>
                      <?php endif; ?>
                    </span>
                    <label class="avatar-upload__camera" for="fotoProfilInput" title="Ubah foto profil"><i class="ri-camera-line"></i></label>
                    <input type="file" class="visually-hidden" id="fotoProfilInput" accept="image/jpeg,image/png,image/webp,image/gif" />
                  </div>
                  <div>
                    <h5 class="panel-title mb-0">Profil saya</h5>
                    <p class="panel-subtitle mb-1">Perbarui informasi pribadi Anda.</p>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                      <button type="button" class="btn btn-history" id="fotoUbahBtn"><i class="ri-image-edit-line"></i> Ubah foto</button>
                      <?php if ($fotoSaya !== ''): ?>
                        <button type="button" class="btn btn-history" id="fotoHapusBtn"><i class="ri-delete-bin-line text-danger"></i> Hapus foto</button>
                      <?php endif; ?>
                    </div>
                    <small class="text-muted d-block mt-1">JPG, PNG, WEBP, atau GIF &middot; maksimal 2 MB.</small>
                  </div>
                </div>
                <form id="profileForm" novalidate>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label for="profNama" class="form-label-custom">Nama lengkap <span class="text-danger">*</span></label>
                      <input type="text" class="form-control form-control-custom" id="profNama" value="<?= htmlspecialchars(currentNama(), ENT_QUOTES, 'UTF-8') ?>" required />
                    </div>
                    <div class="col-md-6">
                      <label for="profNip" class="form-label-custom">NIP / Username</label>
                      <input type="text" class="form-control form-control-custom" id="profNip" value="<?= htmlspecialchars((string)(currentUser()['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" disabled />
                    </div>
                    <div class="col-md-6">
                      <label for="profEmail" class="form-label-custom">Email</label>
                      <input type="email" class="form-control form-control-custom" id="profEmail" placeholder="nama@cihuybersama.co.id" />
                    </div>
                    <div class="col-md-6">
                      <label for="profTelepon" class="form-label-custom">Nomor telepon</label>
                      <input type="tel" class="form-control form-control-custom" id="profTelepon" placeholder="0812-xxxx-xxxx" />
                    </div>
                    <div class="col-md-6">
                      <label for="profDivisi" class="form-label-custom">Divisi</label>
                      <input type="text" class="form-control form-control-custom" value="<?= htmlspecialchars((string)(currentUser()['divisi'] ?? ' - '), ENT_QUOTES, 'UTF-8') ?>" disabled />
                    </div>
                    <div class="col-md-6">
                      <label for="profRole" class="form-label-custom">Peran akses</label>
                      <input type="text" class="form-control form-control-custom" id="profRole" value="<?= htmlspecialchars(labelRole(currentRole()), ENT_QUOTES, 'UTF-8') ?>" disabled />
                    </div>
                  </div>
                  <div class="mt-4 d-flex justify-content-end"><button type="submit" class="btn btn-teal"><i class="ri-save-line"></i> Simpan perubahan</button></div>
                </form>
              </div>
            </section>

            <section class="card panel">
              <div class="panel-body">
                <h5 class="panel-title">Keamanan akun</h5>
                <form id="passwordForm" novalidate>
                  <div class="row g-3">
                    <div class="col-md-6"><label for="passLama" class="form-label-custom">Kata sandi saat ini</label><input type="password" class="form-control form-control-custom" id="passLama" placeholder="Masukkan kata sandi lama" required /></div>
                    <div class="col-md-6"><label for="passBaru" class="form-label-custom">Kata sandi baru</label><input type="password" class="form-control form-control-custom" id="passBaru" placeholder="Minimal 8 karakter" minlength="8" required /></div>
                    <div class="col-12"><label for="passUlang" class="form-label-custom">Ulangi kata sandi baru</label><input type="password" class="form-control form-control-custom" id="passUlang" placeholder="Ulangi kata sandi baru" minlength="8" required></div>
                  </div>
                  <div class="mt-4 d-flex justify-content-end"><button type="submit" class="btn btn-dark-custom"><i class="ri-lock-line"></i> Ubah kata sandi</button></div>
                </form>
              </div>
            </section>
          </div>

          <div class="col-lg-5">
            <section class="card panel mb-3">
              <div class="panel-body">
                <h5 class="panel-title">Preferensi</h5>
                <div class="toggle-row">
                  <span class="toggle-icon bg-blue"><i class="ri-notification-3-line"></i></span>
                  <span class="toggle-info"><strong>Notifikasi</strong><small>Terima pengingat absen & event</small></span>
                  <div class="form-check form-switch"><input class="form-check-input preference-switch" type="checkbox" id="notifSwitch" checked aria-label="Notifikasi" /></div>
                </div>
                <div class="toggle-row">
                  <span class="toggle-icon bg-gray"><i class="ri-moon-line"></i></span>
                  <span class="toggle-info"><strong>Mode gelap</strong><small>Ubah tampilan aplikasi</small></span>
                  <div class="form-check form-switch"><input class="form-check-input preference-switch" type="checkbox" id="darkSwitch" aria-label="Mode gelap" /></div>
                </div>
                <div class="toggle-row">
                  <span class="toggle-icon bg-green"><i class="ri-translate-2"></i></span>
                  <span class="toggle-info"><strong>Bahasa</strong><small>Bahasa tampilan aplikasi</small></span>
                  <select class="form-select form-select-sm language-select" id="languageSelect" aria-label="Bahasa"><option>Indonesia</option><option>English</option></select>
                </div>
              </div>
            </section>

            <section class="card panel">
              <div class="panel-body">
                <h5 class="panel-title">Akun</h5>
                <ul class="mini-list list-unstyled mb-4">
                  <li>
                    <span class="toggle-icon bg-green"><i class="ri-shield-check-line"></i></span>
                    <span><strong>Peran akses</strong><small><?= htmlspecialchars(labelRole(currentRole()), ENT_QUOTES, 'UTF-8') ?></small></span>
                    <span class="pill pill-green">Aktif</span>
                  </li>
                  <li><span class="toggle-icon bg-blue"><i class="ri-calendar-line"></i></span><span><strong>Username</strong><small><?= htmlspecialchars((string)(currentUser()['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></small></span></li>
                </ul>
                <button type="button" class="btn btn-danger w-100 rounded-pill js-logout-trigger"><i class="ri-logout-box-line"></i> Keluar</button>
              </div>
            </section>

            <?php if (boleh('akun.kelola')): ?>
              <section class="card panel">
                <div class="panel-body">
                  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                    <h5 class="panel-title mb-0">Kelola kata sandi akun</h5>
                    <button type="button" class="btn btn-history" id="akunRefreshBtn"><i class="ri-refresh-line"></i> Muat ulang</button>
                  </div>
                  <p class="panel-subtitle">
                    <?php if (superAdmin()): ?>
                      Kata sandi lama tidak bisa dilihat karena disimpan sebagai hash. Reset akan menggantinya dengan kata sandi baru.
                    <?php else: ?>
                      HRD dapat mereset kata sandi akun karyawan. Kata sandi lama tidak bisa dilihat dan akan diganti dengan kata sandi baru.
                    <?php endif; ?>
                  </p>
                  <div class="table-responsive">
                    <table class="table data-table mb-0">
                      <thead><tr><th>AKUN</th><th>PERAN</th><th class="text-end">AKSI</th></tr></thead>
                      <tbody id="akunRows">
                        <tr><td colspan="3" class="text-center text-muted py-4">Memuat daftar akun...</td></tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </section>
            <?php endif; ?>

            <?php if (boleh('karyawan.lihat')): ?>
              <section class="card panel">
                <div class="panel-body">
                  <h5 class="panel-title">Pesan masuk dari HRD</h5>
                  <p class="panel-subtitle">Pertanyaan dari orang yang belum punya akun atau butuh bantuan.</p>
                  <?php if (!$pesanMasuk): ?>
                    <p class="text-muted small mb-0">Belum ada pesan masuk.</p>
                  <?php else: ?>
                    <ul class="pesan-hrd-list list-unstyled mb-0">
                      <?php foreach ($pesanMasuk as $pesan): ?>
                        <li>
                          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                              <strong><?= htmlspecialchars((string)$pesan['nama'], ENT_QUOTES, 'UTF-8') ?></strong>
                              <small class="text-muted"><?= htmlspecialchars((string)$pesan['waktu'], ENT_QUOTES, 'UTF-8') ?> WIB</small>
                            </div>
                            <?php if ($bolehHapusPesan): ?>
                              <button type="button" class="btn btn-icon-action btn-danger-action" data-hapus-pesan="<?= (int)$pesan['id'] ?>" data-nama="<?= htmlspecialchars((string)$pesan['nama'], ENT_QUOTES, 'UTF-8') ?>" aria-label="Hapus pesan dari <?= htmlspecialchars((string)$pesan['nama'], ENT_QUOTES, 'UTF-8') ?>" title="Hapus pesan"><i class="ri-delete-bin-line"></i></button>
                            <?php endif; ?>
                          </div>
                          <span class="pill pill-blue"><?= htmlspecialchars((string)$pesan['topik'], ENT_QUOTES, 'UTF-8') ?></span>
                          <small class="d-block mt-1">Kontak: <?= htmlspecialchars((string)$pesan['kontak'], ENT_QUOTES, 'UTF-8') ?></small>
                          <p class="mb-0 mt-1"><?= nl2br(htmlspecialchars((string)$pesan['pesan'], ENT_QUOTES, 'UTF-8')) ?></p>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  <?php endif; ?>
                </div>
              </section>
            <?php endif; ?>
          </div>
        </div>

        <footer class="app-footer d-flex flex-wrap justify-content-between gap-2">
          <span>Profil tersimpan di server; preferensi tampilan tersimpan di perangkat ini.</span>
          <span>PT Cihuy Bersama &mdash; Sistem Absensi</span>
        </footer>
      </main>
    </div>
  </div>

  <?php if (boleh('akun.kelola')): ?>
  <div class="modal fade" id="akunModal" tabindex="-1" aria-labelledby="akunModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form id="akunForm" novalidate>
          <div class="modal-header">
            <h5 class="modal-title" id="akunModalLabel">Reset kata sandi akun</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <input type="hidden" id="akunUserId" />
            <p class="text-muted small mb-3" id="akunInfo"></p>
            <label for="akunPasswordBaru" class="form-label-custom">Kata sandi baru <span class="text-danger">*</span></label>
            <div class="d-flex flex-wrap gap-2">
              <input type="text" class="form-control form-control-custom flex-grow-1" id="akunPasswordBaru" autocomplete="new-password" minlength="8" placeholder="Minimal 8 karakter" required />
              <button type="button" class="btn btn-history" id="akunGenerateBtn"><i class="ri-refresh-line"></i> Buat otomatis</button>
            </div>
            <small class="text-muted d-block mt-2">Kata sandi hanya ditampilkan sekali di sini. Simpan lalu sampaikan ke pemilik akun.</small>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-dark-custom" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-teal"><i class="ri-key-line"></i> Reset kata sandi</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="shell.js"></script>
  <script>
    window.bolehKelolaAkun = <?= boleh('akun.kelola') ? 'true' : 'false' ?>;

    async function muatProfil() {
      try {
        const hasil = await apiRequest('profil');
        document.getElementById('profEmail').value = hasil.data.email || '';
        document.getElementById('profTelepon').value = hasil.data.telepon || '';
      } catch (error) {
        showToast(error.message, 'error');
      }
    }

    const fotoInput = document.getElementById('fotoProfilInput');
    const fotoUbahBtn = document.getElementById('fotoUbahBtn');

    fotoUbahBtn.addEventListener('click', () => fotoInput.click());

    fotoInput.addEventListener('change', () => {
      const berkas = fotoInput.files[0];
      if (!berkas) return;
      const tipeDiizinkan = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
      if (!tipeDiizinkan.includes(berkas.type)) {
        showToast('Format foto harus JPG, PNG, WEBP, atau GIF.', 'error');
        fotoInput.value = '';
        return;
      }
      if (berkas.size > 2 * 1024 * 1024) {
        showToast('Ukuran foto maksimal 2 MB.', 'error');
        fotoInput.value = '';
        return;
      }
      const pembaca = new FileReader();
      pembaca.onload = async () => {
        fotoUbahBtn.disabled = true;
        try {
          const hasil = await apiRequest('profil_foto', { method: 'POST', body: { foto: String(pembaca.result) } });
          flashDanMuatUlang(hasil.message || 'Foto profil berhasil diperbarui.');
        } catch (error) {
          showToast(error.message, 'error');
          fotoUbahBtn.disabled = false;
        }
      };
      pembaca.onerror = () => showToast('Foto gagal dibaca.', 'error');
      pembaca.readAsDataURL(berkas);
    });

    const fotoHapusBtn = document.getElementById('fotoHapusBtn');
    if (fotoHapusBtn) {
      fotoHapusBtn.addEventListener('click', async () => {
        fotoHapusBtn.disabled = true;
        try {
          const hasil = await apiRequest('profil_foto', { method: 'DELETE' });
          flashDanMuatUlang(hasil.message || 'Foto profil berhasil dihapus.');
        } catch (error) {
          showToast(error.message, 'error');
          fotoHapusBtn.disabled = false;
        }
      });
    }

    document.getElementById('profileForm').addEventListener('submit', async (event) => {
      event.preventDefault();
      const nama = document.getElementById('profNama').value.trim();
      if (nama.length < 3) return showToast('Nama minimal 3 karakter.', 'error');
      const tombol = event.target.querySelector('button[type="submit"]');
      tombol.disabled = true;
      try {
        await apiRequest('profil', {
          method: 'PUT',
          body: {
            nama,
            email: document.getElementById('profEmail').value.trim(),
            telepon: document.getElementById('profTelepon').value.trim()
          }
        });
        flashDanMuatUlang('Perubahan profil berhasil disimpan.');
      } catch (error) {
        showToast(error.message, 'error');
      } finally {
        tombol.disabled = false;
      }
    });

    document.getElementById('passwordForm').addEventListener('submit', async (event) => {
      event.preventDefault();
      const baru = document.getElementById('passBaru').value;
      const ulang = document.getElementById('passUlang').value;
      if (baru !== ulang) return showToast('Kata sandi baru tidak cocok.', 'error');
      if (baru.length < 8) return showToast('Kata sandi baru minimal 8 karakter.', 'error');
      const tombol = event.target.querySelector('button[type="submit"]');
      tombol.disabled = true;
      try {
        await apiRequest('password', {
          method: 'PUT',
          body: { password_lama: document.getElementById('passLama').value, password_baru: baru }
        });
        flashDanMuatUlang('Kata sandi berhasil diubah.');
      } catch (error) {
        showToast(error.message, 'error');
      } finally {
        tombol.disabled = false;
      }
    });

    document.getElementById('notifSwitch').addEventListener('change', (event) => {
      showToast(event.target.checked ? 'Notifikasi diaktifkan.' : 'Notifikasi dinonaktifkan.', 'info');
    });

    if (localStorage.getItem('cicay-dark') === 'true') document.getElementById('darkSwitch').checked = true;

    document.getElementById('darkSwitch').addEventListener('change', (event) => {
      document.body.classList.toggle('dark-mode', event.target.checked);
      localStorage.setItem('cicay-dark', String(event.target.checked));
      showToast(event.target.checked ? 'Mode gelap diaktifkan.' : 'Mode terang diaktifkan.', 'info');
    });

    document.getElementById('languageSelect').addEventListener('change', (event) => {
      showToast('Bahasa diubah ke ' + event.target.value + '.', 'info');
    });

    if (window.bolehKelolaAkun) {
      const akunModal = new bootstrap.Modal(document.getElementById('akunModal'));
      const labelPeran = {
        superadmin: 'Super Admin',
        hrd: 'HRD',
        manager: 'Manager',
        karyawan: 'Karyawan'
      };

      async function muatAkun() {
        try {
          const hasil = await apiRequest('akun');
          const tbody = document.getElementById('akunRows');
          tbody.innerHTML = '';
          if (!hasil.data.length) {
            tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-4">Belum ada akun.</td></tr>';
            return;
          }
          hasil.data.forEach((akun) => {
            const tr = document.createElement('tr');
            const identitas = document.createElement('td');
            identitas.innerHTML = '<strong>' + escapeHtml(akun.username) + '</strong><br><small class="text-muted">' + escapeHtml(akun.nama) + '</small>';
            const peran = document.createElement('td');
            peran.innerHTML = '<span class="pill pill-blue">' + escapeHtml(labelPeran[akun.role] || akun.role) + '</span>';
            const aksi = document.createElement('td');
            aksi.className = 'text-end';
            const tombol = document.createElement('button');
            tombol.type = 'button';
            tombol.className = 'btn btn-history';
            tombol.dataset.userId = String(akun.id);
            tombol.dataset.username = akun.username;
            tombol.innerHTML = '<i class="ri-key-line"></i> Reset';
            aksi.appendChild(tombol);
            tr.append(identitas, peran, aksi);
            tbody.appendChild(tr);
          });
        } catch (error) {
          showToast(error.message, 'error');
        }
      }

      document.getElementById('akunRows').addEventListener('click', (event) => {
        const tombol = event.target.closest('button[data-user-id]');
        if (!tombol) return;
        document.getElementById('akunUserId').value = tombol.dataset.userId;
        document.getElementById('akunInfo').textContent = 'Akun: ' + tombol.dataset.username + '  -  kata sandi lama akan diganti.';
        document.getElementById('akunPasswordBaru').value = '';
        akunModal.show();
      });

      document.getElementById('akunRefreshBtn').addEventListener('click', muatAkun);

      document.getElementById('akunGenerateBtn').addEventListener('click', () => {
        const karakter = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$';
        const nilai = new Uint32Array(12);
        if (window.crypto && window.crypto.getRandomValues) {
          window.crypto.getRandomValues(nilai);
        } else {
          for (let i = 0; i < nilai.length; i += 1) nilai[i] = Math.floor(Math.random() * 4294967296);
        }
        document.getElementById('akunPasswordBaru').value = Array.from(nilai, (n) => karakter[n % karakter.length]).join('');
      });

      document.getElementById('akunForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        const passwordBaru = document.getElementById('akunPasswordBaru').value;
        if (passwordBaru.length < 8) return showToast('Kata sandi baru minimal 8 karakter.', 'error');
        const tombol = event.target.querySelector('button[type="submit"]');
        tombol.disabled = true;
        try {
          await apiRequest('akun', {
            method: 'PUT',
            body: {
              user_id: document.getElementById('akunUserId').value,
              password_baru: passwordBaru
            }
          });
          akunModal.hide();
          document.getElementById('akunForm').reset();
          showToast('Kata sandi akun berhasil direset.', 'success');
        } catch (error) {
          showToast(error.message, 'error');
        } finally {
          tombol.disabled = false;
        }
      });

      muatAkun();
    }

    muatProfil();

    const daftarPesan = document.querySelector('.pesan-hrd-list');
    if (daftarPesan) {
      daftarPesan.addEventListener('click', async (event) => {
        const tombol = event.target.closest('button[data-hapus-pesan]');
        if (!tombol) return;
        const nama = tombol.dataset.nama || 'pengirim ini';
        const yakin = await mintaKonfirmasi({
          judul: 'Hapus pesan?',
          deskripsi: 'Pesan dari ' + nama + ' akan dihapus permanen.',
          teksTombol: 'Ya, hapus'
        });
        if (!yakin) return;
        tombol.disabled = true;
        try {
          const hasil = await apiRequest('kontak', { method: 'DELETE', id: tombol.dataset.hapusPesan });
          flashDanMuatUlang(hasil.message || 'Pesan berhasil dihapus.');
        } catch (error) {
          showToast(error.message, 'error');
          tombol.disabled = false;
        }
      });
    }
  </script>
</body>
</html>
