const chartLine = document.getElementById('chartLine');
const chartDots = document.getElementById('chartDots');
const chartLabels = document.getElementById('chartLabels');
const SVG_NS = 'http://www.w3.org/2000/svg';

const chartData = [
  [98, 91, 100, 86, 94, 99, 93],
  [97, 93, 96, 88, 95, 100, 92],
  [99, 90, 98, 85, 92, 97, 94],
  [96, 92, 99, 89, 96, 98, 91],
  [98, 94, 97, 87, 93, 100, 95],
  [100, 95, 98, 90, 97, 99, 96]
];

const dayNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
const xPositions = [60, 154, 248, 342, 436, 530, 620];

function renderChart(values) {
  if (!chartLine || !chartDots || !chartLabels) return;
  const points = values.map((value, i) => `${xPositions[i]},${25 + (100 - value) * 5.5}`);
  chartLine.setAttribute('points', points.join(' '));

  chartDots.replaceChildren();
  chartLabels.replaceChildren();

  values.forEach((value, i) => {
    const y = 25 + (100 - value) * 5.5;

    const circle = document.createElementNS(SVG_NS, 'circle');
    circle.setAttribute('cx', xPositions[i]);
    circle.setAttribute('cy', y);
    circle.setAttribute('r', 4);
    circle.setAttribute('class', 'chart-dot');
    chartDots.appendChild(circle);

    const label = document.createElementNS(SVG_NS, 'text');
    label.setAttribute('x', xPositions[i]);
    label.setAttribute('y', 175);
    label.setAttribute('class', 'chart-xlabel');
    label.textContent = dayNames[i];
    chartLabels.appendChild(label);
  });
}

renderChart(chartData[0]);

document.querySelectorAll('.day-filter').forEach((button) => {
  button.addEventListener('click', () => {
    document.querySelectorAll('.day-filter').forEach((item) => item.classList.remove('active'));
    button.classList.add('active');
    renderChart(chartData[Number(button.dataset.index)]);
  });
});

const heroTitle = document.getElementById('statusBeranda');
const tombolMasuk = document.getElementById('btnMasuk');
const tombolPulang = document.getElementById('btnPulang');
const superAdmin = window.roleSaya === 'superadmin';
let absenSaya = null;

const ikonStatus = {
  Hadir: ['bg-green', 'ri-check-line'],
  Terlambat: ['bg-yellow', 'ri-time-line'],
  Izin: ['bg-blue', 'ri-calendar-line'],
  Sakit: ['bg-red', 'ri-heart-pulse-line'],
  Alpha: ['bg-gray', 'ri-close-line']
};

function jamHHMM() {
  const sekarang = new Date();
  return String(sekarang.getHours()).padStart(2, '0') + ':' + String(sekarang.getMinutes()).padStart(2, '0');
}

function tampilkanModalBelumJam() {
  const modal = document.getElementById('belumJamAbsenModal');
  if (!modal) return showToast('Absen masuk baru dibuka pukul ' + window.jamMasuk + ' WIB.', 'error');
  document.getElementById('jamMasukModal').textContent = window.jamMasuk.replace(':', '.') + ' WIB';
  document.getElementById('waktuSekarangModal').textContent = 'Saat ini pukul ' + jamSekarang() + ' WIB. Silakan absen saat jam masuk tiba.';
  try {
    new bootstrap.Modal(modal).show();
  } catch (error) {
    showToast('Absen masuk baru dibuka pukul ' + window.jamMasuk + ' WIB.', 'error');
  }
}

function perbaruiJamBeranda() {
  const elemen = document.getElementById('jamBeranda');
  if (elemen) elemen.textContent = jamSekarang() + ' WIB';
  if (!superAdmin && !absenSaya) perbaruiHero();
}
perbaruiJamBeranda();
setInterval(perbaruiJamBeranda, 1000);

function perbaruiHero() {
  if (superAdmin) {
    heroTitle.textContent = 'Tidak perlu absen';
    document.getElementById('keteranganBeranda').textContent = 'Super admin dibebaskan dari absensi harian.';
    return;
  }
  if (!absenSaya) {
    const belumSaatnya = jamHHMM() < window.jamMasuk;
    heroTitle.textContent = belumSaatnya ? 'Absen masuk belum dibuka' : 'Belum absen masuk';
    document.getElementById('keteranganBeranda').textContent = belumSaatnya ? 'Dibuka pukul ' + window.jamMasuk + ' WIB' : '';
    if (tombolMasuk) {
      tombolMasuk.disabled = false;
      tombolMasuk.classList.toggle('absen-locked', belumSaatnya);
      tombolMasuk.title = belumSaatnya ? 'Dibuka pukul ' + window.jamMasuk + ' WIB' : '';
    }
    if (tombolPulang) tombolPulang.disabled = true;
    return;
  }
  if (tombolMasuk) tombolMasuk.classList.remove('absen-locked');
  const telat = absenSaya.keterlambatan_menit;
  const rincian = [];
  if (absenSaya.masuk) rincian.push('Masuk ' + absenSaya.masuk);
  if (absenSaya.pulang) rincian.push('Pulang ' + absenSaya.pulang);
  rincian.push(telat > 0 ? 'Terlambat ' + telat + ' menit' : 'Tepat waktu');
  heroTitle.textContent = absenSaya.pulang ? 'Absen hari ini selesai' : 'Sudah absen masuk';
  document.getElementById('keteranganBeranda').textContent = rincian.join(' • ');
  if (tombolMasuk) tombolMasuk.disabled = true;
  if (tombolPulang) tombolPulang.disabled = Boolean(absenSaya.pulang);
}

async function muatBeranda() {
  try {
    const hasil = await apiRequest('summary');
    const data = hasil.data;
    const jam = new Date().getHours();
    const sapaan = jam < 11 ? 'Selamat pagi' : jam < 15 ? 'Selamat siang' : jam < 18 ? 'Selamat sore' : 'Selamat malam';
    const nama = window.namaSaya || 'Karyawan';
    document.getElementById('sapaan').textContent = sapaan + ', ' + nama;
    document.getElementById('tanggalBeranda').textContent =
      new Date(data.today + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' }) +
      ' - Shift pagi 08.00 sampai 17.00';
    document.getElementById('statHadirBeranda').textContent = data.total_hadir_bulan_ini + ' hari';
    document.getElementById('statTerlambatBeranda').textContent = data.total_terlambat_bulan_ini + ' kali';
    document.getElementById('statKaryawanBeranda').textContent = window.roleSaya === 'karyawan'
      ? data.persentase_kehadiran + '%'
      : data.total_karyawan + ' orang';
    document.getElementById('statPersentaseBeranda').textContent = data.persentase_kehadiran + '%';

    const daftar = data.absensi_hari_ini;
    document.getElementById('peopleList').innerHTML = daftar.length ? daftar.map((absen) => {
      const gaya = ikonStatus[absen.status] || ikonStatus.Alpha;
      return `<li><span class="person-icon ${gaya[0]}"><i class="${gaya[1]}"></i></span><span class="person-name">${escapeHtml(absen.nama)}</span>${pillStatus(absen.status)}</li>`;
    }).join('') : '<li class="text-muted small">Belum ada absensi tercatat hari ini.</li>';

    const warna = ['bg-green', 'bg-blue', 'bg-yellow', 'bg-gray'];
    document.getElementById('activityList').innerHTML = data.aktivitas.length ? data.aktivitas.map((item, i) =>
      `<li><span class="tl-dot ${warna[i % warna.length]}"></span><span class="tl-time">${escapeHtml(item.waktu)}</span><span class="tl-text">${escapeHtml(item.teks)}</span></li>`
    ).join('') : '<li class="text-muted small">Belum ada aktivitas terbaru.</li>';

    const tim = document.getElementById('teamList');
    if (tim) {
      tim.innerHTML = daftar.slice(0, 4).map((absen) =>
        `<li>${avatarTabel(absen.nama, absen.foto_url)}<span class="team-info"><strong>${escapeHtml(absen.nama)}</strong><small>${escapeHtml(absen.masuk)}</small></span>${pillStatus(absen.status)}</li>`
      ).join('') || '<li class="text-muted small">Belum ada anggota tim yang absen.</li>';
    }

    document.getElementById('footerTime').textContent = 'Diperbarui ' + new Date().toLocaleString('id-ID');
    absenSaya = daftar.find((item) => Number(item.karyawan_id) === window.karyawanSayaId) || null;
    perbaruiHero();
  } catch (error) {
    showToast(error.message, 'error');
  }
}

async function muatCatatanIzin() {
  try {
    const hasil = await apiRequest('izin');
    const badan = document.getElementById('catatanIzin');
    const daftar = hasil.data.slice(0, 4);
    badan.innerHTML = daftar.length
      ? daftar.map((izin) => `<tr><td>${escapeHtml(izin.jenis)}</td><td>${formatTanggal(izin.tanggal)}</td><td>${pillStatus(izin.status)}</td></tr>`).join('')
      : '<tr><td colspan="3" class="text-center text-muted py-3">Belum ada pengajuan izin.</td></tr>';
  } catch (error) {
    showToast(error.message, 'error');
  }
}

async function aksiAbsen(jenis) {
  if (jenis === 'masuk' && jamHHMM() < window.jamMasuk) {
    tampilkanModalBelumJam();
    perbaruiHero();
    return;
  }
  const tombol = jenis === 'masuk' ? tombolMasuk : tombolPulang;
  tombol.disabled = true;
  try {
    const hasil = await apiRequest('clock', { method: 'POST', body: { jenis } });
    flashDanMuatUlang(hasil.message);
  } catch (error) {
    showToast(error.message, 'error');
    perbaruiHero();
  }
}

if (tombolMasuk) tombolMasuk.addEventListener('click', () => aksiAbsen('masuk'));
if (tombolPulang) tombolPulang.addEventListener('click', () => aksiAbsen('pulang'));
muatBeranda();
muatCatatanIzin();
if (!superAdmin && jamHHMM() < window.jamMasuk) tampilkanModalBelumJam();
