<?php
declare(strict_types=1);
require __DIR__ . '/../auth.php';
requireLogin();
$bolehSetujui = boleh('izin.setujui');
$bolehHapus = boleh('izin.hapus');
$lihatSemua = currentRole() !== 'karyawan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cuti/Izin — PT Cihuy Bersama</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="../transisi.css" />
  <script src="../transisi.js" defer></script>
</head>
<body data-page="cuti">
  <div class="app">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <div class="main">
      <?php include __DIR__ . '/_topbar.php'; ?>

      <main class="content">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h2 class="page-title mb-1">Cuti &amp; Izin</h2>
            <p class="page-subtitle mb-0">Ajukan cuti atau izin dan pantau status persetujuan.</p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-history" id="refreshBtn"><i class="ri-refresh-line"></i> Muat ulang</button>
            <button class="btn btn-teal" data-bs-toggle="modal" data-bs-target="#cutiModal"><i class="ri-add-line"></i> Ajukan cuti/izin</button>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-blue"></div><div class="stat-body"><p class="stat-label">Total pengajuan</p><h4 id="statTotal">—</h4><span class="stat-note">Seluruh pengajuan</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-yellow"></div><div class="stat-body"><p class="stat-label">Menunggu</p><h4 id="statMenunggu">—</h4><span class="stat-note">Perlu ditindaklanjuti</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-green"></div><div class="stat-body"><p class="stat-label">Disetujui</p><h4 id="statDisetujui">—</h4><span class="stat-note">Siap digunakan</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-blue"></div><div class="stat-body"><p class="stat-label">Ditolak</p><h4 id="statDitolak">—</h4><span class="stat-note">Tidak disetujui</span></div></div></div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-12">
            <section class="card panel">
              <div class="panel-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                  <div>
                    <h5 class="panel-title mb-0">Daftar pengajuan <?= $lihatSemua ? 'karyawan' : 'saya' ?></h5>
                    <p class="panel-subtitle mb-0">Status diperbarui oleh manager atau HRD.</p>
                  </div>
                  <div class="d-flex flex-wrap gap-2 align-items-center">
                    <div class="page-search">
                      <i class="ri-search-line" aria-hidden="true"></i>
                      <input type="search" id="tableSearch" placeholder="Cari jenis atau keterangan..." aria-label="Cari pengajuan" />
                    </div>
                    <select class="form-select form-control-custom filter-select" id="jenisFilter" aria-label="Filter jenis">
                      <option value="">Semua jenis</option>
                      <option>Cuti tahunan</option><option>Cuti khusus</option><option>Izin sakit</option><option>Izin keperluan</option>
                    </select>
                  </div>
                </div>
                <div class="filter-tabs mb-3" id="statusFilters">
                  <button class="filter-tab active" data-filter="semua">Semua</button>
                  <button class="filter-tab" data-filter="menunggu">Menunggu</button>
                  <button class="filter-tab" data-filter="disetujui">Disetujui</button>
                  <button class="filter-tab" data-filter="ditolak">Ditolak</button>
                </div>
                <div class="table-responsive">
                  <table class="table data-table mb-0">
                    <thead>
                      <tr>
                        <?php if ($lihatSemua): ?><th>KARYAWAN</th><?php endif; ?>
                        <th>JENIS</th><th>TANGGAL</th><th>SURAT</th><th>KETERANGAN</th><th>STATUS</th><th class="text-end">AKSI</th>
                      </tr>
                    </thead>
                    <tbody id="cutiRows">
                      <tr><td colspan="<?= $lihatSemua ? 7 : 6 ?>" class="text-center text-muted py-4">Memuat pengajuan...</td></tr>
                    </tbody>
                  </table>
                  <p class="empty-state text-center text-muted py-4 d-none" id="cutiKosong">Tidak ada pengajuan yang cocok.</p>
                </div>
                <div class="d-flex flex-wrap justify-content-between gap-2 mt-3">
                  <span class="text-muted small" id="tableInfo">Menampilkan 0 pengajuan</span>
                </div>
              </div>
            </section>
          </div>
        </div>

        <footer class="app-footer d-flex flex-wrap justify-content-between gap-2">
          <span id="footerCuti">Data diperbarui saat halaman dimuat.</span>
          <span>PT Cihuy Bersama. Sistem Absensi</span>
        </footer>
      </main>
    </div>
  </div>

  <div class="modal fade" id="cutiModal" tabindex="-1" aria-labelledby="cutiModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="cutiModalLabel">Ajukan cuti/izin</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <form id="cutiForm" novalidate>
          <div class="modal-body">
            <div class="mb-3">
              <label for="cutiJenis" class="form-label-custom">Jenis pengajuan <span class="text-danger">*</span></label>
              <select class="form-select form-control-custom" id="cutiJenis" aria-describedby="cutiJenisError" required>
                <option value="">Pilih jenis pengajuan</option>
                <option>Cuti tahunan</option><option>Cuti khusus</option><option>Izin sakit</option><option>Izin keperluan</option>
              </select>
              <div class="invalid-feedback" id="cutiJenisError"></div>
            </div>
            <div class="mb-3">
              <label for="cutiTanggal" class="form-label-custom">Tanggal <span class="text-danger">*</span></label>
              <input type="date" class="form-control form-control-custom" id="cutiTanggal" aria-describedby="cutiTanggalError" required />
              <div class="invalid-feedback" id="cutiTanggalError"></div>
            </div>
            <div class="mb-3">
              <label for="cutiKeterangan" class="form-label-custom">Keterangan <span class="text-danger">*</span></label>
              <textarea class="form-control form-control-custom" id="cutiKeterangan" rows="3" placeholder="Tulis alasan cuti atau izin..." aria-describedby="cutiKeteranganError" required></textarea>
              <div class="invalid-feedback" id="cutiKeteranganError"></div>
            </div>
            <div class="mb-0 d-none" id="cutiSuratGrup">
              <label for="cutiSurat" class="form-label-custom">Surat sakit <span class="text-muted small">(opsional)</span></label>
              <input type="file" class="form-control form-control-custom" id="cutiSurat" accept="image/jpeg,image/png,image/webp,image/gif,application/pdf" />
              <p class="text-muted small mt-1 mb-0">Unggah surat keterangan dokter bila ada. Format JPG, PNG, WEBP, GIF, atau PDF (maks. 3 MB).</p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-teal"><i class="ri-send-plane-line"></i> Kirim pengajuan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="detailCutiModal" tabindex="-1" aria-labelledby="detailCutiLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="detailCutiLabel">Detail pengajuan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="detail-row"><span class="detail-label">Nama</span><span class="detail-value" id="detailCutiNama"></span></div>
          <div class="detail-row"><span class="detail-label">Jenis</span><span class="detail-value" id="detailCutiJenis"></span></div>
          <div class="detail-row"><span class="detail-label">Tanggal</span><span class="detail-value" id="detailCutiTanggal"></span></div>
          <div class="detail-row"><span class="detail-label">Status</span><span class="detail-value" id="detailCutiStatus"></span></div>
          <div class="detail-row"><span class="detail-label">Surat sakit</span><span class="detail-value" id="detailCutiSurat"></span></div>
          <div class="detail-row"><span class="detail-label">Keterangan</span><span class="detail-value" id="detailCutiKeterangan"></span></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-teal" data-bs-dismiss="modal">Tutup</button></div>
      </div>
    </div>
  </div>

  <script>
    window.bolehSetujuiIzin = <?= $bolehSetujui ? 'true' : 'false' ?>;
    window.bolehHapusIzin = <?= $bolehHapus ? 'true' : 'false' ?>;
    window.colspanCuti = <?= $lihatSemua ? 7 : 6 ?>;
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="shell.js"></script>
  <script>
    const fieldIds = ['cutiJenis', 'cutiTanggal', 'cutiKeterangan'];
    let daftarCuti = [];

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

    function validasiForm() {
      let valid = true;
      fieldIds.forEach((id) => {
        const nilai = document.getElementById(id).value.trim();
        let pesan = '';
        if (id === 'cutiJenis' && nilai === '') pesan = 'Pilih jenis pengajuan.';
        if (id === 'cutiTanggal' && nilai === '') pesan = 'Tanggal wajib diisi.';
        if (id === 'cutiKeterangan' && nilai.length < 5) pesan = 'Keterangan minimal 5 karakter.';
        setError(id, pesan);
        if (pesan) valid = false;
      });
      return valid;
    }

    fieldIds.forEach((id) => {
      document.getElementById(id).addEventListener('blur', () => {
        const nilai = document.getElementById(id).value.trim();
        if (id === 'cutiKeterangan') setError(id, nilai.length > 0 && nilai.length < 5 ? 'Keterangan minimal 5 karakter.' : '');
        else setError(id, nilai === '' ? 'Field ini wajib diisi.' : '');
      });
    });

    function perbaruiStatistik() {
      const hitung = (status) => daftarCuti.filter((item) => item.status === status).length;
      document.getElementById('statTotal').textContent = daftarCuti.length + ' pengajuan';
      document.getElementById('statMenunggu').textContent = hitung('Menunggu') + ' pengajuan';
      document.getElementById('statDisetujui').textContent = hitung('Disetujui') + ' pengajuan';
      document.getElementById('statDitolak').textContent = hitung('Ditolak') + ' pengajuan';
    }

    function renderCuti() {
      const tbody = document.getElementById('cutiRows');
      if (!daftarCuti.length) {
        tbody.innerHTML = `<tr><td colspan="${window.colspanCuti}"><p class="empty-state text-center text-muted py-4 mb-0">Belum ada pengajuan cuti atau izin.</p></td></tr>`;
        return;
      }
      tbody.innerHTML = daftarCuti.map((item) => {
        const nama = window.bolehSetujuiIzin
          ? `<td><div class="d-flex align-items-center gap-2">
                ${avatarTabel(item.nama, item.foto_url)}
               <span class="team-info"><strong>${escapeHtml(item.nama)}</strong></span>
             </div></td>`
          : '';
        let aksi = `<button type="button" class="btn btn-link-teal" data-aksi="detail" data-id="${item.id}"><i class="ri-eye-line"></i></button>`;
        if (window.bolehSetujuiIzin && item.status === 'Menunggu') {
          aksi += `
            <button type="button" class="btn btn-link-teal" data-aksi="setujui" data-id="${item.id}" data-status="Disetujui"><i class="ri-check-line"></i></button>
            <button type="button" class="btn btn-link-teal text-danger" data-aksi="setujui" data-id="${item.id}" data-status="Ditolak"><i class="ri-close-line"></i></button>`;
        }
        if (window.bolehHapusIzin) {
          aksi += `<button type="button" class="btn btn-icon-action btn-danger-action" data-aksi="hapus" data-id="${item.id}" aria-label="Hapus pengajuan" title="Hapus"><i class="ri-delete-bin-line"></i></button>`;
        }
        const surat = item.surat_sakit_url
          ? `<a href="${escapeHtml(item.surat_sakit_url)}" target="_blank" rel="noopener" title="Lihat surat sakit"><i class="ri-file-text-line"></i> Lihat</a>`
          : '<span class="text-muted">-</span>';
        return `
        <tr data-search="${escapeHtml((item.jenis + ' ' + item.keterangan + ' ' + item.nama).toLowerCase())}"
            data-status="${escapeHtml(String(item.status).toLowerCase())}"
            data-jenis="${escapeHtml(item.jenis)}">
          ${nama}
          <td><span class="pill pill-blue">${escapeHtml(item.jenis)}</span></td>
          <td>${formatTanggal(item.tanggal)}</td>
          <td>${surat}</td>
          <td class="text-truncate" style="max-width:220px">${escapeHtml(item.keterangan)}</td>
          <td>${pillStatus(item.status)}</td>
          <td class="text-end"><div class="btn-action-group">${aksi}</div></td>
        </tr>`;
      }).join('');
      applyPageFilter();
    }

    async function muatCuti() {
      const tbody = document.getElementById('cutiRows');
      tbody.innerHTML = `<tr><td colspan="${window.colspanCuti}" class="text-center text-muted py-4">Memuat pengajuan...</td></tr>`;
      try {
        const hasil = await apiRequest('izin');
        daftarCuti = hasil.data;
        perbaruiStatistik();
        renderCuti();
        document.getElementById('footerCuti').textContent = 'Data diperbarui ' + new Date().toLocaleString('id-ID');
      } catch (error) {
        tbody.innerHTML = `<tr><td colspan="${window.colspanCuti}"><p class="empty-state text-center text-danger py-4 mb-0">${escapeHtml(error.message)}</p></td></tr>`;
      }
    }

    window.applyPageFilter = function () {
      document.getElementById('tableSearch').value = window.searchQuery || '';
      const filter = document.querySelector('#statusFilters .filter-tab.active').dataset.filter;
      const query = window.searchQuery || '';
      const jenis = document.getElementById('jenisFilter').value;
      let terlihat = 0;
      document.querySelectorAll('#cutiRows tr[data-status]').forEach((baris) => {
        const cocok = (filter === 'semua' || baris.dataset.status === filter)
          && (!jenis || baris.dataset.jenis === jenis)
          && (!query || baris.dataset.search.includes(query));
        baris.style.display = cocok ? '' : 'none';
        if (cocok) terlihat++;
      });
      document.getElementById('cutiKosong').classList.toggle('d-none', terlihat > 0 || !daftarCuti.length);
      document.getElementById('tableInfo').textContent = `Menampilkan ${terlihat} pengajuan dari ${daftarCuti.length} yang tercatat.`;
    };

    document.querySelectorAll('#statusFilters .filter-tab').forEach((tombol) => {
      tombol.addEventListener('click', () => {
        document.querySelectorAll('#statusFilters .filter-tab').forEach((item) => item.classList.remove('active'));
        tombol.classList.add('active');
        applyPageFilter();
      });
    });
    document.getElementById('tableSearch').addEventListener('input', (event) => {
      window.searchQuery = event.target.value.trim().toLowerCase();
      applyPageFilter();
    });
    document.getElementById('jenisFilter').addEventListener('change', applyPageFilter);
    document.getElementById('refreshBtn').addEventListener('click', () => window.location.reload());

    document.getElementById('cutiRows').addEventListener('click', async (event) => {
      const tombol = event.target.closest('button[data-aksi]');
      if (!tombol) return;
      const id = Number(tombol.dataset.id);
      const item = daftarCuti.find((baris) => Number(baris.id) === id);
      if (!item) return;
      if (tombol.dataset.aksi === 'detail') {
        document.getElementById('detailCutiNama').textContent = item.nama || '-';
        document.getElementById('detailCutiJenis').textContent = item.jenis || '-';
        document.getElementById('detailCutiTanggal').textContent = formatTanggal(item.tanggal);
        document.getElementById('detailCutiStatus').innerHTML = pillStatus(item.status);
        document.getElementById('detailCutiSurat').innerHTML = item.surat_sakit_url
          ? '<a href="' + escapeHtml(item.surat_sakit_url) + '" target="_blank" rel="noopener"><i class="ri-file-text-line"></i> Lihat surat</a>'
          : '<span class="text-muted">Tidak ada</span>';
        document.getElementById('detailCutiKeterangan').textContent = item.keterangan || '-';
        new bootstrap.Modal(document.getElementById('detailCutiModal')).show();
        return;
      }
      if (tombol.dataset.aksi === 'setujui') {
        tombol.disabled = true;
        try {
          const hasil = await apiRequest('izin', { method: 'PUT', id, body: { status: tombol.dataset.status } });
          flashDanMuatUlang(hasil.message || 'Status pengajuan diperbarui.');
        } catch (error) {
          showToast(error.message, 'error');
          tombol.disabled = false;
        }
        return;
      }
      if (tombol.dataset.aksi === 'hapus') {
        if (!(await mintaKonfirmasi({
          judul: 'Hapus pengajuan?',
          deskripsi: 'Pengajuan ' + (item.jenis || 'cuti/izin') + ' dari ' + (item.nama || 'karyawan ini') + ' akan dihapus permanen.',
          teksTombol: 'Ya, hapus'
        }))) return;
        try {
          const hasil = await apiRequest('izin', { method: 'DELETE', id });
          flashDanMuatUlang(hasil.message || 'Pengajuan dihapus.');
        } catch (error) {
          showToast(error.message, 'error');
        }
      }
    });

    const cutiJenis = document.getElementById('cutiJenis');
    const cutiSurat = document.getElementById('cutiSurat');
    const cutiSuratGrup = document.getElementById('cutiSuratGrup');

    function perbaruiGrupSuratCuti() {
      cutiSuratGrup.classList.toggle('d-none', cutiJenis.value !== 'Izin sakit');
    }
    cutiJenis.addEventListener('change', perbaruiGrupSuratCuti);
    perbaruiGrupSuratCuti();

    function bacaSuratSakitCuti() {
      if (cutiJenis.value !== 'Izin sakit' || cutiSurat.files.length === 0) return Promise.resolve('');
      const berkas = cutiSurat.files[0];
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

    document.getElementById('cutiModal').addEventListener('hidden.bs.modal', () => {
      cutiSurat.value = '';
    });

    document.getElementById('cutiForm').addEventListener('submit', async (event) => {
      event.preventDefault();
      if (!validasiForm()) return showToast('Periksa kembali form pengajuan.', 'error');
      const payload = {
        jenis: cutiJenis.value,
        tanggal: document.getElementById('cutiTanggal').value,
        keterangan: document.getElementById('cutiKeterangan').value.trim()
      };
      const tombol = event.target.querySelector('button[type="submit"]');
      tombol.disabled = true;
      try {
        payload.surat_sakit = await bacaSuratSakitCuti();
        const hasil = await apiRequest('izin', { method: 'POST', body: payload });
        flashDanMuatUlang(hasil.message || 'Pengajuan berhasil dikirim.');
      } catch (error) {
        showToast(error.message, 'error');
      } finally {
        tombol.disabled = false;
      }
    });

    muatCuti();
  </script>
</body>
</html>
