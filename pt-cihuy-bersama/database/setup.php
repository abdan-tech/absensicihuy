<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

$server = new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$sql = (string)file_get_contents(__DIR__ . '/schema.sql');
foreach (explode(';', $sql) as $pernyataan) {
    $pernyataan = trim($pernyataan);
    if ($pernyataan !== '') {
        $server->exec($pernyataan);
    }
}

require __DIR__ . '/../db.php';

function timeToMinutes(string $jam): int
{
    $bagian = explode(':', $jam);
    return ((int)($bagian[0] ?? 0) * 60) + (int)($bagian[1] ?? 0);
}

function hitungKeterlambatan(string $masuk, string $jamMasuk = '08:00'): int
{
    if ($masuk === '') {
        return 0;
    }
    $selisih = timeToMinutes($masuk) - timeToMinutes($jamMasuk);
    return $selisih > 0 ? $selisih : 0;
}

function hitungDurasi(string $masuk, string $pulang): int
{
    if ($masuk === '' || $pulang === '') {
        return 0;
    }
    $durasi = timeToMinutes($pulang) - timeToMinutes($masuk);
    return $durasi > 0 ? $durasi : 0;
}

function formatDurasi(int $menit): string
{
    return intdiv($menit, 60) . 'j ' . ($menit % 60) . 'm';
}

function tentukanStatusAbsen(string $masuk, int $keterlambatan, bool $izinDisetujui = false): string
{
    if ($izinDisetujui) {
        return 'Izin';
    }
    if ($masuk === '') {
        return 'Alpha';
    }
    return $keterlambatan > 0 ? 'Terlambat' : 'Hadir';
}

$ada = dbRow('SELECT COUNT(*) AS jumlah FROM karyawan');
if ($ada !== null && (int)$ada['jumlah'] > 0) {
    echo "Database pt_cihuy_bersama sudah berisi data. Tidak ada yang diubah.\n";
    exit;
}

$dataKaryawan = [
    ['2024001', 'Ari Rahman', 'Operasional', 'Staff Operasional', 'ari.rahman@cihuybersama.co.id', '0812-1000-1001', '2024-01-15'],
    ['2024002', 'Dewi Kartika', 'Produk', 'Product Lead', 'dewi.kartika@cihuybersama.co.id', '0812-1000-1002', '2023-08-10'],
    ['2024003', 'Rizky Saputra', 'Operasional', 'Supervisor Lapangan', 'rizky.saputra@cihuybersama.co.id', '0812-1000-1003', '2023-03-20'],
    ['2024004', 'Nadia Lestari', 'HRD', 'HR Officer', 'nadia.lestari@cihuybersama.co.id', '0812-1000-1004', '2024-02-01'],
    ['2024005', 'Budi Santoso', 'Teknologi', 'Web Developer', 'budi.santoso@cihuybersama.co.id', '0812-1000-1005', '2022-11-05'],
    ['2024006', 'Siti Aminah', 'Keuangan', 'Finance Staff', 'siti.aminah@cihuybersama.co.id', '0812-1000-1006', '2024-05-17'],
    ['2024007', 'Fajar Nugroho', 'Operasional', 'Driver', 'fajar.nugroho@cihuybersama.co.id', '0812-1000-1007', '2023-09-12'],
    ['2024008', 'Maya Sari', 'Produk', 'UI Designer', 'maya.sari@cihuybersama.co.id', '0812-1000-1008', '2024-07-22'],
];

$passwordAwal = [
    1 => 'karyawan123',
    3 => 'manager123',
    4 => 'admin123',
];

$stmtKaryawan = db()->prepare(
    'INSERT INTO karyawan (id, nip, nama, divisi, jabatan, email, telepon, password, tanggal_masuk, status)
     VALUES (:id, :nip, :nama, :divisi, :jabatan, :email, :telepon, :password, :tanggal_masuk, :status)'
);
foreach ($dataKaryawan as $indeks => $pegawai) {
    $stmtKaryawan->execute([
        'id' => $indeks + 1,
        'nip' => $pegawai[0],
        'nama' => $pegawai[1],
        'divisi' => $pegawai[2],
        'jabatan' => $pegawai[3],
        'email' => $pegawai[4],
        'telepon' => $pegawai[5],
        'password' => isset($passwordAwal[$indeks + 1]) ? password_hash($passwordAwal[$indeks + 1], PASSWORD_DEFAULT) : '',
        'tanggal_masuk' => $pegawai[6],
        'status' => 'Aktif',
    ]);
}

$stmtUser = db()->prepare(
    'INSERT INTO users (id, karyawan_id, username, password, nama, role, divisi, jabatan)
     VALUES (:id, :karyawan_id, :username, :password, :nama, :role, :divisi, :jabatan)'
);
$daftarUser = [
    [1, 4, '2024004', 'admin123', 'Nadia Lestari', 'hrd', 'HRD', 'HR Manager'],
    [2, 3, '2024003', 'manager123', 'Rizky Saputra', 'manager', 'Operasional', 'Supervisor Lapangan'],
    [3, 1, '2024001', 'karyawan123', 'Ari Rahman', 'karyawan', 'Operasional', 'Staff Operasional'],
];
foreach ($daftarUser as $pengguna) {
    $stmtUser->execute([
        'id' => $pengguna[0],
        'karyawan_id' => $pengguna[1],
        'username' => $pengguna[2],
        'password' => password_hash($pengguna[3], PASSWORD_DEFAULT),
        'nama' => $pengguna[4],
        'role' => $pengguna[5],
        'divisi' => $pengguna[6],
        'jabatan' => $pengguna[7],
    ]);
}

$stmtAbsen = db()->prepare(
    'INSERT INTO absensi (karyawan_id, nama, tanggal, masuk, pulang, durasi, keterlambatan_menit, status, lokasi)
     VALUES (:karyawan_id, :nama, :tanggal, :masuk, :pulang, :durasi, :keterlambatan_menit, :status, :lokasi)'
);
$stmtIzin = db()->prepare(
    'INSERT INTO izin (karyawan_id, nama, jenis, tanggal, keterangan, status)
     VALUES (:karyawan_id, :nama, :jenis, :tanggal, :keterangan, :status)'
);

$hariIni = new DateTimeImmutable('today');
$polaMenit = [-4, 2, -2, -1, 12, 47, 0, 5];
$idAbsensi = 1;

for ($mundur = 11; $mundur >= 0; $mundur--) {
    $tanggalObj = $hariIni->modify('-' . $mundur . ' day');
    if ((int)$tanggalObj->format('N') > 5) {
        continue;
    }
    $tanggal = $tanggalObj->format('Y-m-d');
    foreach ($dataKaryawan as $indeks => $pegawai) {
        if ($mundur === 0 && $indeks === 0) {
            continue;
        }
        if (($indeks * 3 + $mundur * 5) % 17 === 0) {
            $stmtIzin->execute([
                'karyawan_id' => $indeks + 1,
                'nama' => $pegawai[1],
                'jenis' => 'Izin sakit',
                'tanggal' => $tanggal,
                'keterangan' => 'Tidak masuk kerja karena kondisi kesehatan.',
                'status' => 'Disetujui',
            ]);
            continue;
        }
        $selisih = $polaMenit[($indeks + $mundur) % count($polaMenit)];
        $masuk = gmdate('H:i', (timeToMinutes('08:00') + $selisih) * 60);
        $pulang = gmdate('H:i', (timeToMinutes('17:00') + (($indeks + $mundur) % 7 - 3) * 4) * 60);
        $keterlambatan = hitungKeterlambatan($masuk);
        $stmtAbsen->execute([
            'karyawan_id' => $indeks + 1,
            'nama' => $pegawai[1],
            'tanggal' => $tanggal,
            'masuk' => $masuk . ':00',
            'pulang' => $pulang . ':00',
            'durasi' => formatDurasi(hitungDurasi($masuk, $pulang)),
            'keterlambatan_menit' => $keterlambatan,
            'status' => tentukanStatusAbsen($masuk, $keterlambatan),
            'lokasi' => 'Head Office - Jakarta',
        ]);
        $idAbsensi++;
    }
}

$stmtIzin->execute([
    'karyawan_id' => 1,
    'nama' => 'Ari Rahman',
    'jenis' => 'Cuti tahunan',
    'tanggal' => $hariIni->modify('+2 day')->format('Y-m-d'),
    'keterangan' => 'Keperluan keluarga.',
    'status' => 'Menunggu',
]);

$stmtPengumuman = db()->prepare(
    'INSERT INTO pengumuman (judul, kategori, isi, penulis, tanggal)
     VALUES (:judul, :kategori, :isi, :penulis, :tanggal)'
);
$dataPengumuman = [
    ['Jadwal shift bulan ini telah dibagikan', 'Operasional', 'Jadwal shift baru berlaku mulai minggu depan. Silakan cek jadwal masing-masing dan konfirmasi kepada supervisor apabila ada bentrok.', 'Nadia Lestari', $hariIni->format('Y-m-d')],
    ['Pengingat absen masuk pukul 08.00', 'HRD', 'Seluruh karyawan diwajibkan melakukan absen masuk maksimal pukul 08.00 WIB. Keterlambatan akan tercatat otomatis pada laporan kehadiran.', 'Nadia Lestari', $hariIni->modify('-1 day')->format('Y-m-d')],
    ['Rapat evaluasi kinerja tim', 'Kegiatan', 'Rapat evaluasi kinerja diadakan pada Jumat pukul 15.00 WIB di ruang meeting utama. Mohon kehadiran seluruh anggota tim.', 'Rizky Saputra', $hariIni->modify('-3 day')->format('Y-m-d')],
];
foreach ($dataPengumuman as $pengumuman) {
    $stmtPengumuman->execute([
        'judul' => $pengumuman[0],
        'kategori' => $pengumuman[1],
        'isi' => $pengumuman[2],
        'penulis' => $pengumuman[3],
        'tanggal' => $pengumuman[4],
    ]);
}

echo "Database pt_cihuy_bersama berhasil dibuat dan diisi data.\n";
echo "Karyawan: " . count($dataKaryawan) . ", Absensi: " . ($idAbsensi - 1) . ", Users: " . count($daftarUser) . "\n";
