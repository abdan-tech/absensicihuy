<?php
declare(strict_types=1);
require __DIR__ . '/../auth.php';
requireRole(['hrd', 'manager']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Laporan — PT Cihuy Bersama</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="../transisi.css" />
  <script src="../transisi.js" defer></script>
</head>
<body data-page="laporan">
  <div class="app">
    <?php include __DIR__ . '/_sidebar.php'; ?>
    <div class="main">
      <?php include __DIR__ . '/_topbar.php'; ?>

      <main class="content">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h2 class="page-title mb-1">Laporan</h2>
            <p class="page-subtitle mb-0">Ringkasan kehadiran dan performa kehadiran tim.</p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <select class="form-select form-control-custom month-select" id="monthSelect" aria-label="Pilih bulan"></select>
            <button class="btn btn-teal" id="downloadBtn"><i class="ri-download-2-line"></i> Unduh CSV</button>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-blue"></div><div class="stat-body"><p class="stat-label">Total hadir</p><h4 id="statHadir">—</h4><span class="stat-note">Hadir + terlambat</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-yellow"></div><div class="stat-body"><p class="stat-label">Terlambat</p><h4 id="statTerlambat">—</h4><span class="stat-note">Seluruh karyawan</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-green"></div><div class="stat-body"><p class="stat-label">Total izin</p><h4 id="statIzin">—</h4><span class="stat-note">Izin disetujui</span></div></div></div>
          <div class="col-6 col-xl-3"><div class="card panel stat-card"><div class="stat-bar bar-blue"></div><div class="stat-body"><p class="stat-label">Rata-rata hadir</p><h4 id="statPersentase">—</h4><span class="stat-note">Target 90%</span></div></div></div>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-xl-7">
            <section class="card panel h-100">
              <div class="panel-body">
                <div class="d-flex justify-content-between align-items-center gap-2">
                  <div>
                    <h5 class="panel-title">Kehadiran per karyawan</h5>
                    <p class="panel-subtitle">Persentase kehadiran pada periode terpilih</p>
                  </div>
                  <span class="pill pill-green" id="periodPill">—</span>
                </div>
                <div class="report-bars" id="reportBars"></div>
              </div>
            </section>
          </div>

          <div class="col-xl-5">
            <section class="card panel h-100">
              <div class="panel-body">
                <h5 class="panel-title">Rekap per karyawan</h5>
                <div class="table-responsive">
                  <table class="table data-table mb-0">
                    <thead><tr><th>NAMA</th><th>DIVISI</th><th>HADIR</th><th>TELAT</th><th>PERSENTASE</th><th>PREDIKAT</th><th class="text-end">AKSI</th></tr></thead>
                    <tbody id="rekapRows">
                      <tr><td colspan="7" class="text-center text-muted py-4">Memuat rekap...</td></tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>
          </div>
        </div>

        <footer class="app-footer d-flex flex-wrap justify-content-between gap-2">
          <span id="footerLaporan">Laporan diperbarui saat halaman dimuat.</span>
          <span>PT Cihuy Bersama &mdash; Sistem Absensi</span>
        </footer>
      </main>
    </div>
  </div>

  <div class="modal fade" id="rekapModal" tabindex="-1" aria-labelledby="rekapModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="rekapModalLabel">Detail rekap kehadiran</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <div class="detail-row"><span class="detail-label">Nama</span><span class="detail-value" id="rekapNama"></span></div>
          <div class="detail-row"><span class="detail-label">Divisi</span><span class="detail-value" id="rekapDivisi"></span></div>
          <div class="detail-row"><span class="detail-label">Periode</span><span class="detail-value" id="rekapPeriode"></span></div>
          <div class="detail-row"><span class="detail-label">Hadir</span><span class="detail-value" id="rekapHadir"></span></div>
          <div class="detail-row"><span class="detail-label">Terlambat</span><span class="detail-value" id="rekapTerlambat"></span></div>
          <div class="detail-row"><span class="detail-label">Total keterlambatan</span><span class="detail-value" id="rekapMenit"></span></div>
          <div class="detail-row"><span class="detail-label">Persentase</span><span class="detail-value" id="rekapPersentase"></span></div>
          <div class="detail-row"><span class="detail-label">Predikat</span><span class="detail-value" id="rekapStatus"></span></div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-teal" data-bs-dismiss="modal">Tutup</button></div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="shell.js"></script>
  <script>
    let dataRekap = [];

    function isiPilihanBulan() {
      const pilihan = document.getElementById('monthSelect');
      const sekarang = new Date();
      for (let i = 0; i < 3; i++) {
        const tanggal = new Date(sekarang.getFullYear(), sekarang.getMonth() - i, 1);
        const nilai = tanggal.getFullYear() + '-' + String(tanggal.getMonth() + 1).padStart(2, '0');
        const opsi = document.createElement('option');
        opsi.value = nilai;
        opsi.textContent = tanggal.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
        pilihan.appendChild(opsi);
      }
    }

    function labelPeriode(nilai) {
      const [tahun, bulan] = nilai.split('-').map(Number);
      return new Date(tahun, bulan - 1, 1).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
    }

    function renderGrafik() {
      const wadah = document.getElementById('reportBars');
      if (!dataRekap.length) {
        wadah.innerHTML = '<p class="text-muted small mb-0">Tidak ada data untuk periode ini.</p>';
        return;
      }
      wadah.innerHTML = dataRekap.map((baris, indeks) => `
        <div class="report-bar">
          <div class="bar-fill${indeks === 0 ? ' active' : ''}" style="height:${Math.max(baris.persentase, 2)}%"></div>
          <span class="bar-value">${baris.persentase}%</span>
          <span class="bar-label">${escapeHtml(inisial(baris.nama))}</span>
        </div>`).join('');
    }

    function renderTabel() {
      const tbody = document.getElementById('rekapRows');
      if (!dataRekap.length) {
        tbody.innerHTML = '<tr><td colspan="7"><p class="empty-state text-center text-muted py-4 mb-0">Tidak ada rekap untuk periode ini.</p></td></tr>';
        return;
      }
      tbody.innerHTML = dataRekap.map((baris) => {
        const kelasPredikat = baris.predikat === 'Perlu perhatian' ? 'pill-yellow' : 'pill-green';
        return `
        <tr data-search>
          <td>${escapeHtml(baris.nama)}</td>
          <td>${escapeHtml(baris.divisi)}</td>
          <td>${baris.hadir} hari</td>
          <td>${baris.terlambat} kali</td>
          <td>${baris.persentase}%</td>
          <td><span class="pill ${kelasPredikat}">${escapeHtml(baris.predikat)}</span></td>
          <td class="text-end"><button type="button" class="btn btn-link-teal btn-link-teal-text btn-rekap" data-id="${baris.karyawan_id}">Lihat</button></td>
        </tr>`;
      }).join('');
      applyPageFilter();
    }

    async function muatRekap() {
      const bulan = document.getElementById('monthSelect').value;
      const tbody = document.getElementById('rekapRows');
      tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Memuat rekap...</td></tr>';
      try {
        const hasil = await apiRequest('rekap', { params: { bulan } });
        dataRekap = hasil.data;
        document.getElementById('periodPill').textContent = labelPeriode(bulan);
        let totalIzin = 0;
        let totalPersentase = 0;
        dataRekap.forEach((baris) => {
          totalIzin += baris.izin;
          totalPersentase += baris.persentase;
        });
        const rata = dataRekap.length ? Math.round(totalPersentase / dataRekap.length) : 0;
        document.getElementById('statHadir').textContent = hasil.total_hadir + ' hari';
        document.getElementById('statTerlambat').textContent = hasil.total_terlambat + ' kali';
        document.getElementById('statIzin').textContent = totalIzin + ' hari';
        document.getElementById('statPersentase').textContent = rata + '%';
        document.getElementById('footerLaporan').textContent = 'Laporan diperbarui ' + new Date().toLocaleString('id-ID');
        renderGrafik();
        renderTabel();
      } catch (error) {
        tbody.innerHTML = `<tr><td colspan="7"><p class="empty-state text-center text-danger py-4 mb-0">${escapeHtml(error.message)}</p></td></tr>`;
      }
    }

    window.applyPageFilter = function () {
      const query = window.searchQuery || '';
      document.querySelectorAll('#rekapRows tr[data-search]').forEach((baris) => {
        baris.style.display = !query || baris.textContent.toLowerCase().includes(query) ? '' : 'none';
      });
    };

    document.getElementById('monthSelect').addEventListener('change', () => {
      muatRekap();
      showToast('Periode laporan diperbarui.', 'info');
    });

    document.getElementById('rekapRows').addEventListener('click', (event) => {
      const tombol = event.target.closest('.btn-rekap');
      if (!tombol) return;
      const baris = dataRekap.find((item) => Number(item.karyawan_id) === Number(tombol.dataset.id));
      if (!baris) return;
      document.getElementById('rekapNama').textContent = baris.nama;
      document.getElementById('rekapDivisi').textContent = baris.divisi;
      document.getElementById('rekapPeriode').textContent = labelPeriode(document.getElementById('monthSelect').value);
      document.getElementById('rekapHadir').textContent = baris.hadir + ' hari';
      document.getElementById('rekapTerlambat').textContent = baris.terlambat + ' kali';
      document.getElementById('rekapMenit').textContent = baris.total_menit_terlambat + ' menit';
      document.getElementById('rekapPersentase').textContent = baris.persentase + '%';
      document.getElementById('rekapStatus').textContent = baris.predikat;
      new bootstrap.Modal(document.getElementById('rekapModal')).show();
    });

    document.getElementById('downloadBtn').addEventListener('click', () => {
      const periode = document.getElementById('monthSelect').value;
      const baris = [['Nama', 'Divisi', 'Hadir', 'Terlambat', 'Izin', 'Persentase', 'Predikat']];
      dataRekap.forEach((item) => {
        baris.push([item.nama, item.divisi, item.hadir, item.terlambat, item.izin, item.persentase + '%', item.predikat]);
      });
      const csv = '\uFEFF' + baris.map((barisCsv) => barisCsv.map((sel) => '"' + String(sel).replace(/"/g, '""') + '"').join(',')).join('\n');
      const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8;' }));
      const tautan = document.createElement('a');
      tautan.href = url;
      tautan.download = 'laporan-absensi-' + periode + '.csv';
      tautan.click();
      URL.revokeObjectURL(url);
      showToast('Laporan ' + labelPeriode(periode) + ' berhasil diunduh.');
    });

    isiPilihanBulan();
    muatRekap();
  </script>
</body>
</html>
