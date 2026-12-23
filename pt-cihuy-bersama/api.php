<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Content-Type-Options: nosniff');

if (!defined('JAM_MASUK_DEFAULT')) define('JAM_MASUK_DEFAULT', '08:00');
if (!defined('JAM_PULANG_DEFAULT')) define('JAM_PULANG_DEFAULT', '17:00');
define('FOTO_PROFIL_DIREKTORI', 'uploads/profil');
define('FOTO_PROFIL_MAKSIMAL', 2 * 1024 * 1024);
define('SURAT_SAKIT_DIREKTORI', 'uploads/surat-sakit');
define('SURAT_SAKIT_MAKSIMAL', 3 * 1024 * 1024);

require __DIR__ . '/auth.php';

function respond(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function success(array $data = [], string $message = ''): void
{
    $payload = ['ok' => true];
    if ($message !== '') {
        $payload['message'] = $message;
    }
    respond(array_merge($payload, $data));
}

function gagal(string $message, int $status = 400): void
{
    respond(['ok' => false, 'message' => $message], $status);
}

function timeToMinutes(string $jam): int
{
    $bagian = explode(':', $jam);
    return ((int)($bagian[0] ?? 0) * 60) + (int)($bagian[1] ?? 0);
}

function validTime(string $jam): bool
{
    return (bool)preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $jam);
}

function validDate(string $tanggal): bool
{
    if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $tanggal, $cocok)) {
        return false;
    }
    return checkdate((int)$cocok[2], (int)$cocok[3], (int)$cocok[1]);
}

function hitungKeterlambatan(string $masuk, string $jamMasuk = JAM_MASUK_DEFAULT): int
{
    if ($masuk === '' || !validTime($masuk)) {
        return 0;
    }
    $aktual = timeToMinutes($masuk);
    $standar = timeToMinutes($jamMasuk);
    if ($aktual <= $standar) {
        return 0;
    }
    return $aktual - $standar;
}

function tentukanStatusAbsen(string $masuk, int $keterlambatan, bool $izinDisetujui = false): string
{
    if ($izinDisetujui) {
        return 'Izin';
    }
    if ($masuk === '') {
        return 'Alpha';
    }
    if ($keterlambatan > 0) {
        return 'Terlambat';
    }
    return 'Hadir';
}

function hitungDurasi(string $masuk, string $pulang): int
{
    if ($masuk === '' || $pulang === '' || !validTime($masuk) || !validTime($pulang)) {
        return 0;
    }
    $durasi = timeToMinutes($pulang) - timeToMinutes($masuk);
    if ($durasi < 0) {
        return 0;
    }
    return $durasi;
}

function formatDurasi(int $menit): string
{
    if ($menit < 0) {
        return '-';
    }
    return intdiv($menit, 60) . 'j ' . ($menit % 60) . 'm';
}

function field(array $sumber, string $kunci, string $default = ''): string
{
    $nilai = $sumber[$kunci] ?? $default;
    return trim((string)$nilai);
}

function hapusFileFotoProfil(string $foto): void
{
    if ($foto === '' || preg_match('/^[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp|gif)$/', $foto) !== 1) {
        return;
    }
    $berkas = __DIR__ . '/' . FOTO_PROFIL_DIREKTORI . '/' . $foto;
    if (is_file($berkas)) {
        @unlink($berkas);
    }
}

function urlSuratSakit(string $surat): string
{
    if ($surat === '' || preg_match('/^[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp|gif|pdf)$/', $surat) !== 1) {
        return '';
    }
    return appBase() . '/' . SURAT_SAKIT_DIREKTORI . '/' . $surat;
}

function hapusFileSuratSakit(string $surat): void
{
    if ($surat === '' || preg_match('/^[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp|gif|pdf)$/', $surat) !== 1) {
        return;
    }
    $berkas = __DIR__ . '/' . SURAT_SAKIT_DIREKTORI . '/' . $surat;
    if (is_file($berkas)) {
        @unlink($berkas);
    }
}

function simpanSuratSakit(string $unggahan): string
{
    if (preg_match('#^data:(image/(jpeg|png|webp|gif)|application/pdf);base64,(.*)$#s', $unggahan, $cocok) !== 1) {
        gagal('Format surat sakit tidak dikenal. Gunakan JPG, PNG, WEBP, GIF, atau PDF.', 422);
    }
    $base64 = preg_replace('/\s+/', '', $cocok[2]);
    if ($base64 === '' || preg_match('/^[A-Za-z0-9+\/]+={0,2}$/', $base64) !== 1) {
        gagal('Data surat sakit tidak valid.', 422);
    }
    $bita = base64_decode($base64, true);
    if ($bita === false || $bita === '') {
        gagal('Data surat sakit tidak valid.', 422);
    }
    if (strlen($bita) > SURAT_SAKIT_MAKSIMAL) {
        gagal('Ukuran surat sakit maksimal 3 MB.', 422);
    }
    $ekstensi = [
        'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp',
        'image/gif' => 'gif', 'application/pdf' => 'pdf',
    ][$cocok[1]];
    $direktori = __DIR__ . '/' . SURAT_SAKIT_DIREKTORI;
    if (!is_dir($direktori) && !mkdir($direktori, 0775, true) && !is_dir($direktori)) {
        gagal('Folder unggahan belum bisa dibuat.', 500);
    }
    $nama = 'surat-' . date('YmdHis') . '-' . bin2hex(random_bytes(8)) . '.' . $ekstensi;
    $berkas = $direktori . DIRECTORY_SEPARATOR . $nama;
    if (file_put_contents($berkas, $bita) === false) {
        gagal('Surat sakit gagal disimpan.', 500);
    }
    @chmod($berkas, 0644);
    return $nama;
}

function petaFotoKaryawan(array $store): array
{
    $peta = [];
    foreach ($store['karyawan'] as $pegawai) {
        $peta[(int)$pegawai['id']] = urlFotoKaryawan((string)($pegawai['foto'] ?? ''));
    }
    return $peta;
}

function nipBerikutnya(): string
{
    $terbesar = 0;
    foreach (dbAll('SELECT nip FROM karyawan') as $baris) {
        $nip = (string)($baris['nip'] ?? '');
        if (preg_match('/^\d+$/', $nip) && (int)$nip > $terbesar) {
            $terbesar = (int)$nip;
        }
    }
    foreach (dbAll('SELECT username FROM users') as $baris) {
        $username = (string)($baris['username'] ?? '');
        if (preg_match('/^\d+$/', $username) && (int)$username > $terbesar) {
            $terbesar = (int)$username;
        }
    }
    $panjang = strlen((string)$terbesar);
    return str_pad((string)($terbesar + 1), $panjang, '0', STR_PAD_LEFT);
}

function rekapAbsensi(array $absensi, array $izin, array $karyawan, string $bulan = ''): array
{
    $rekap = [];
    foreach ($karyawan as $pegawai) {
        $rekap[(int)$pegawai['id']] = [
            'karyawan_id' => (int)$pegawai['id'],
            'nama' => $pegawai['nama'],
            'divisi' => $pegawai['divisi'],
            'hadir' => 0,
            'terlambat' => 0,
            'izin' => 0,
            'alpha' => 0,
            'total_menit_terlambat' => 0
        ];
    }

    foreach ($absensi as $baris) {
        $id = (int)($baris['karyawan_id'] ?? 0);
        $tanggal = (string)($baris['tanggal'] ?? '');
        if (!isset($rekap[$id]) || ($bulan !== '' && substr($tanggal, 0, 7) !== $bulan)) {
            continue;
        }
        $status = (string)($baris['status'] ?? '');
        if ($status === 'Hadir') {
            $rekap[$id]['hadir']++;
        } elseif ($status === 'Terlambat') {
            $rekap[$id]['terlambat']++;
            $rekap[$id]['total_menit_terlambat'] += (int)($baris['keterlambatan_menit'] ?? 0);
        } elseif ($status === 'Izin') {
            $rekap[$id]['izin']++;
        } elseif ($status === 'Alpha') {
            $rekap[$id]['alpha']++;
        }
    }

    foreach ($izin as $baris) {
        $id = (int)($baris['karyawan_id'] ?? 0);
        $tanggal = (string)($baris['tanggal'] ?? '');
        if (!isset($rekap[$id]) || ($bulan !== '' && substr($tanggal, 0, 7) !== $bulan)) {
            continue;
        }
        if ((string)($baris['status'] ?? '') === 'Disetujui') {
            $rekap[$id]['izin']++;
        }
    }

    $hasil = [];
    foreach ($rekap as $baris) {
        $total = $baris['hadir'] + $baris['terlambat'] + $baris['izin'] + $baris['alpha'];
        $hadirEfektif = $baris['hadir'] + $baris['terlambat'];
        $persentase = $total > 0 ? (int)round($hadirEfektif / $total * 100) : 0;
        if ($persentase >= 90 && $baris['terlambat'] <= 2) {
            $predikat = 'Sangat baik';
        } elseif ($persentase >= 80) {
            $predikat = 'Baik';
        } else {
            $predikat = 'Perlu perhatian';
        }
        $baris['total_hari'] = $total;
        $baris['persentase'] = $persentase;
        $baris['predikat'] = $predikat;
        $hasil[] = $baris;
    }
    return $hasil;
}

function ringkasan(array $store, ?int $karyawanId = null): array
{
    $hariIni = date('Y-m-d');
    $bulanIni = date('Y-m');
    $fotoPerKaryawan = petaFotoKaryawan($store);
    $absensiHariIni = [];
    $riwayat = [];
    foreach ($store['absensi'] as $baris) {
        if ($karyawanId !== null && (int)($baris['karyawan_id'] ?? 0) !== $karyawanId) {
            continue;
        }
        $riwayat[] = $baris;
        if (($baris['tanggal'] ?? '') === $hariIni) {
            $baris['foto_url'] = $fotoPerKaryawan[(int)($baris['karyawan_id'] ?? 0)] ?? '';
            $absensiHariIni[] = $baris;
        }
    }

    $hadir = 0;
    $terlambat = 0;
    $izin = 0;
    $alpha = 0;
    foreach ($absensiHariIni as $baris) {
        if ($baris['status'] === 'Hadir') {
            $hadir++;
        } elseif ($baris['status'] === 'Terlambat') {
            $terlambat++;
        } elseif ($baris['status'] === 'Izin') {
            $izin++;
        } elseif ($baris['status'] === 'Alpha') {
            $alpha++;
        }
    }

    $idSuperAdmin = idKaryawanSuperAdmin();
    $karyawanRekap = array_values(array_filter($store['karyawan'], static function ($pegawai) use ($idSuperAdmin) {
        return (int)$pegawai['id'] !== $idSuperAdmin;
    }));
    $rekap = rekapAbsensi($store['absensi'], $store['izin'], $karyawanRekap, $bulanIni);
    if ($karyawanId !== null) {
        $rekap = array_values(array_filter($rekap, static function ($baris) use ($karyawanId) {
            return (int)$baris['karyawan_id'] === $karyawanId;
        }));
    }
    $totalHadir = 0;
    $totalTerlambat = 0;
    $totalPersentase = 0;
    foreach ($rekap as $baris) {
        $totalHadir += $baris['hadir'] + $baris['terlambat'];
        $totalTerlambat += $baris['terlambat'];
        $totalPersentase += $baris['persentase'];
    }
    $jumlahRekap = count($rekap);
    $rataPersentase = $jumlahRekap > 0 ? (int)round($totalPersentase / $jumlahRekap) : 0;

    $aktivitas = [];
    $absensiTerbaru = $riwayat;
    usort($absensiTerbaru, static function ($a, $b) {
        return strcmp((string)($b['tanggal'] ?? ''), (string)($a['tanggal'] ?? ''));
    });
    for ($i = 0; $i < min(4, count($absensiTerbaru)); $i++) {
        $baris = $absensiTerbaru[$i];
        $aktivitas[] = [
            'waktu' => $baris['tanggal'],
            'teks' => $baris['nama'] . ' - ' . $baris['status'] . ' (' . $baris['masuk'] . ')'
        ];
    }

    return [
        'today' => $hariIni,
        'nama_hari' => date('l, d F Y'),
        'total_karyawan' => count($karyawanRekap),
        'hadir_hari_ini' => $hadir,
        'terlambat_hari_ini' => $terlambat,
        'izin_hari_ini' => $izin,
        'alpha_hari_ini' => $alpha,
        'total_hadir_bulan_ini' => $totalHadir,
        'total_terlambat_bulan_ini' => $totalTerlambat,
        'persentase_kehadiran' => $rataPersentase,
        'absensi_hari_ini' => $absensiHariIni,
        'aktivitas' => $aktivitas
    ];
}

function simpanAbsensi(array $data): array
{
    $karyawanId = (int)$data['karyawan_id'];
    $tanggal = (string)$data['tanggal'];
    $ada = dbRow(
        'SELECT id FROM absensi WHERE karyawan_id = :karyawan_id AND tanggal = :tanggal',
        ['karyawan_id' => $karyawanId, 'tanggal' => $tanggal]
    );
    $nilai = [
        'karyawan_id' => $karyawanId,
        'nama' => (string)($data['nama'] ?? ''),
        'tanggal' => $tanggal,
        'masuk' => $data['masuk'] !== '' ? $data['masuk'] . ':00' : null,
        'pulang' => $data['pulang'] !== '' ? $data['pulang'] . ':00' : null,
        'durasi' => $data['durasi'],
        'keterlambatan_menit' => (int)$data['keterlambatan_menit'],
        'status' => $data['status'],
        'lokasi' => $data['lokasi']
    ];
    if ($ada !== null) {
        dbRun(
            'UPDATE absensi SET nama = :nama, masuk = :masuk, pulang = :pulang, durasi = :durasi,
                    keterlambatan_menit = :keterlambatan_menit, status = :status, lokasi = :lokasi
             WHERE id = :id',
            [
                'nama' => $nilai['nama'],
                'masuk' => $nilai['masuk'],
                'pulang' => $nilai['pulang'],
                'durasi' => $nilai['durasi'],
                'keterlambatan_menit' => $nilai['keterlambatan_menit'],
                'status' => $nilai['status'],
                'lokasi' => $nilai['lokasi'],
                'id' => (int)$ada['id'],
            ]
        );
    } else {
        dbInsert(
            'INSERT INTO absensi (karyawan_id, nama, tanggal, masuk, pulang, durasi, keterlambatan_menit, status, lokasi)
             VALUES (:karyawan_id, :nama, :tanggal, :masuk, :pulang, :durasi, :keterlambatan_menit, :status, :lokasi)',
            $nilai
        );
    }
    $hasil = dataAbsensi($karyawanId, $tanggal);
    return $hasil[0] ?? [];
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$action = (string)($_GET['action'] ?? 'summary');
$rawBody = (string)file_get_contents('php://input');
$body = json_decode($rawBody, true);
if (!is_array($body)) {
    $body = $_POST;
}

if ($action === 'kontak' && $method === 'POST') {
    $nama = field($body, 'nama');
    $kontak = field($body, 'kontak');
    $topik = field($body, 'topik');
    $pesan = field($body, 'pesan');
    $topikDiizinkan = ['Butuh akun baru', 'Lupa kata sandi', 'Bantuan absensi', 'Lainnya'];

    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 150) {
        gagal('Nama harus antara 3 sampai 150 karakter.', 422);
    }
    if (mb_strlen($kontak) < 5 || mb_strlen($kontak) > 150) {
        gagal('Email atau nomor telepon tidak valid.', 422);
    }
    if (!in_array($topik, $topikDiizinkan, true)) {
        gagal('Topik tidak dikenal.', 422);
    }
    if (mb_strlen($pesan) < 10 || mb_strlen($pesan) > 1000) {
        gagal('Pesan harus antara 10 sampai 1000 karakter.', 422);
    }

    $terakhir = (int)($_SESSION['kontak_terakhir'] ?? 0);
    if ($terakhir > 0 && time() - $terakhir < 10) {
        gagal('Tunggu beberapa detik sebelum mengirim pesan lagi.', 429);
    }

    pastikanTabelKontak();
    dbInsert(
        'INSERT INTO kontak_hrd (nama, kontak, topik, pesan) VALUES (:nama, :kontak, :topik, :pesan)',
        ['nama' => $nama, 'kontak' => $kontak, 'topik' => $topik, 'pesan' => $pesan]
    );
    $_SESSION['kontak_terakhir'] = time();
    success([], 'Pesan terkirim. HRD akan menghubungi Anda.');
}

if (!sudahLogin()) {
    gagal('Sesi berakhir. Silakan masuk kembali.', 401);
}
$peran = currentRole();
$karyawanSaya = currentKaryawanId();
$store = dataStore();

switch ($action) {
    case 'kontak':
        if ($method === 'GET') {
            if (!boleh('karyawan.lihat')) {
                gagal('Anda tidak memiliki akses untuk melihat pesan HRD.', 403);
            }
            $batas = min(50, max(1, (int)($_GET['batas'] ?? 10)));
            $daftarPesan = dbAll(
                "SELECT id, nama, kontak, topik, pesan, DATE_FORMAT(dibuat_pada, '%Y-%m-%d %H:%i') AS waktu
                 FROM kontak_hrd ORDER BY id DESC LIMIT " . $batas
            );
            success(['data' => $daftarPesan]);
        }
        if ($method === 'DELETE') {
            if (!boleh('kontak.hapus')) {
                gagal('Anda tidak memiliki akses untuk menghapus pesan HRD.', 403);
            }
            $id = (int)($_GET['id'] ?? 0);
            if ($id <= 0 || dbRun('DELETE FROM kontak_hrd WHERE id = :id', ['id' => $id]) === 0) {
                gagal('Pesan tidak ditemukan.', 404);
            }
            success([], 'Pesan berhasil dihapus.');
        }
        gagal('Metode tidak didukung.', 405);
        break;

    case 'summary':
        if ($method !== 'GET') {
            gagal('Metode tidak didukung.', 405);
        }
        success(['data' => ringkasan($store, $peran === 'karyawan' ? $karyawanSaya : null)]);
        break;

    case 'karyawan':
        if (!boleh($method === 'GET' ? 'karyawan.lihat' : 'karyawan.ubah')) {
            gagal('Anda tidak memiliki akses untuk data karyawan.', 403);
        }
        if ($method === 'GET') {
            $cari = strtolower((string)($_GET['q'] ?? ''));
            $divisi = (string)($_GET['divisi'] ?? '');
            $status = (string)($_GET['status'] ?? '');
            $hasil = [];
            foreach ($store['karyawan'] as $pegawai) {
                $teks = strtolower(implode(' ', array_map('strval', $pegawai)));
                if ($cari !== '' && !str_contains($teks, $cari)) {
                    continue;
                }
                if ($divisi !== '' && ($pegawai['divisi'] ?? '') !== $divisi) {
                    continue;
                }
                if ($status !== '' && ($pegawai['status'] ?? '') !== $status) {
                    continue;
                }
                $pegawai['foto_url'] = urlFotoKaryawan((string)$pegawai['foto']);
                $hasil[] = $pegawai;
            }
            success(['data' => $hasil, 'total' => count($hasil), 'nip_berikutnya' => nipBerikutnya()]);
        }
        if ($method === 'POST') {
            $nama = field($body, 'nama');
            $nip = field($body, 'nip');
            $divisi = field($body, 'divisi');
            $jabatan = field($body, 'jabatan');
            $email = field($body, 'email');
            $telepon = field($body, 'telepon');
            $tanggalMasuk = field($body, 'tanggal_masuk', date('Y-m-d'));
            $status = field($body, 'status', 'Aktif');

            if (strlen($nama) < 3) {
                gagal('Nama karyawan minimal 3 karakter.', 422);
            }
            if ($nip === '') {
                gagal('NIP wajib diisi.', 422);
            }
            if (!validDate($tanggalMasuk)) {
                gagal('Tanggal masuk tidak valid.', 422);
            }
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                gagal('Format email tidak valid.', 422);
            }
            foreach ($store['karyawan'] as $pegawai) {
                if (($pegawai['nip'] ?? '') === $nip) {
                    gagal('NIP ' . $nip . ' sudah digunakan karyawan lain.', 422);
                }
            }
            if (dbRow('SELECT id FROM users WHERE username = :username', ['username' => $nip]) !== null) {
                gagal('NIP ' . $nip . ' sudah digunakan sebagai akun.', 422);
            }

            $status = in_array($status, ['Aktif', 'Nonaktif'], true) ? $status : 'Aktif';
            $divisi = $divisi === '' ? 'Operasional' : $divisi;
            $jabatan = $jabatan === '' ? 'Staff' : $jabatan;
            $id = dbInsert(
                'INSERT INTO karyawan (nip, nama, divisi, jabatan, email, telepon, tanggal_masuk, status)
                 VALUES (:nip, :nama, :divisi, :jabatan, :email, :telepon, :tanggal_masuk, :status)',
                [
                    'nip' => $nip,
                    'nama' => $nama,
                    'divisi' => $divisi,
                    'jabatan' => $jabatan,
                    'email' => $email,
                    'telepon' => $telepon,
                    'tanggal_masuk' => $tanggalMasuk,
                    'status' => $status,
                ]
            );
            success([
                'data' => [
                    'id' => $id,
                    'nip' => $nip,
                    'nama' => $nama,
                    'divisi' => $divisi,
                    'jabatan' => $jabatan,
                    'email' => $email,
                    'telepon' => $telepon,
                    'tanggal_masuk' => $tanggalMasuk,
                    'status' => $status,
                ]
            ], 'Karyawan berhasil ditambahkan.');
        }
        if ($method === 'PUT') {
            $id = (int)($_GET['id'] ?? 0);
            $pegawaiLama = cariKaryawan($id);
            if ($pegawaiLama === null) {
                gagal('Karyawan tidak ditemukan.', 404);
            }

            $nama = field($body, 'nama', (string)$pegawaiLama['nama']);
            $nip = field($body, 'nip', (string)$pegawaiLama['nip']);
            $divisi = field($body, 'divisi', (string)$pegawaiLama['divisi']);
            $jabatan = field($body, 'jabatan', (string)$pegawaiLama['jabatan']);
            $email = field($body, 'email', (string)$pegawaiLama['email']);
            $telepon = field($body, 'telepon', (string)$pegawaiLama['telepon']);
            $tanggalMasuk = field($body, 'tanggal_masuk', (string)$pegawaiLama['tanggal_masuk']);
            $status = field($body, 'status', (string)$pegawaiLama['status']);

            if (strlen($nama) < 3) {
                gagal('Nama karyawan minimal 3 karakter.', 422);
            }
            if ($nip === '') {
                gagal('NIP wajib diisi.', 422);
            }
            if (!validDate($tanggalMasuk)) {
                gagal('Tanggal masuk tidak valid.', 422);
            }
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                gagal('Format email tidak valid.', 422);
            }
            foreach ($store['karyawan'] as $pegawai) {
                if (($pegawai['nip'] ?? '') === $nip && (int)$pegawai['id'] !== $id) {
                    gagal('NIP ' . $nip . ' sudah digunakan karyawan lain.', 422);
                }
            }
            if ($nip !== (string)$pegawaiLama['nip'] && dbRow(
                'SELECT id FROM users WHERE username = :username AND karyawan_id <> :karyawan_id',
                ['username' => $nip, 'karyawan_id' => $id]
            ) !== null) {
                gagal('NIP ' . $nip . ' sudah digunakan sebagai username akun lain.', 422);
            }

            $status = in_array($status, ['Aktif', 'Nonaktif'], true) ? $status : 'Aktif';
            dbRun(
                'UPDATE karyawan SET nip = :nip, nama = :nama, divisi = :divisi, jabatan = :jabatan,
                        email = :email, telepon = :telepon, tanggal_masuk = :tanggal_masuk, status = :status
                 WHERE id = :id',
                [
                    'nip' => $nip,
                    'nama' => $nama,
                    'divisi' => $divisi,
                    'jabatan' => $jabatan,
                    'email' => $email,
                    'telepon' => $telepon,
                    'tanggal_masuk' => $tanggalMasuk,
                    'status' => $status,
                    'id' => $id,
                ]
            );
            dbRun(
                'UPDATE users SET
                        username = CASE WHEN username = :username_lama THEN :username_baru ELSE username END,
                        nama = :nama, divisi = :divisi, jabatan = :jabatan
                 WHERE karyawan_id = :id',
                [
                    'username_lama' => (string)$pegawaiLama['nip'],
                    'username_baru' => $nip,
                    'nama' => $nama,
                    'divisi' => $divisi,
                    'jabatan' => $jabatan,
                    'id' => $id,
                ]
            );
            success([
                'data' => [
                    'id' => $id,
                    'nip' => $nip,
                    'nama' => $nama,
                    'divisi' => $divisi,
                    'jabatan' => $jabatan,
                    'email' => $email,
                    'telepon' => $telepon,
                    'tanggal_masuk' => $tanggalMasuk,
                    'status' => $status,
                ]
            ], 'Data karyawan diperbarui.');
        }
        if ($method === 'DELETE') {
            $id = (int)($_GET['id'] ?? 0);
            if (dbRun('DELETE FROM karyawan WHERE id = :id', ['id' => $id]) === 0) {
                gagal('Karyawan tidak ditemukan.', 404);
            }
            success([], 'Karyawan beserta riwayatnya dihapus.');
        }
        gagal('Metode tidak didukung.', 405);
        break;

    case 'karyawan_password':
        if (!boleh('karyawan.ubah')) {
            gagal('Anda tidak memiliki akses untuk mengatur kata sandi karyawan.', 403);
        }
        if ($method !== 'PUT') {
            gagal('Metode tidak didukung.', 405);
        }
        $karyawanId = (int)field($body, 'karyawan_id');
        $passwordBaru = field($body, 'password_baru');
        if ($karyawanId <= 0) {
            gagal('Karyawan tidak valid.', 422);
        }
        if (strlen($passwordBaru) < 8) {
            gagal('Kata sandi baru minimal 8 karakter.', 422);
        }
        $pegawai = cariKaryawan($karyawanId);
        if ($pegawai === null) {
            gagal('Karyawan tidak ditemukan.', 404);
        }
        $username = (string)$pegawai['nip'];
        $punyaAkun = dbRow('SELECT id FROM users WHERE karyawan_id = :karyawan_id LIMIT 1', ['karyawan_id' => $karyawanId]) !== null;
        if (!$punyaAkun && dbRow('SELECT id FROM users WHERE username = :username', ['username' => $username]) !== null) {
            gagal('Username ' . $username . ' sudah digunakan akun lain.', 422);
        }
        if (!simpanPasswordKaryawan($karyawanId, $passwordBaru)) {
            gagal('Kata sandi gagal disimpan.', 500);
        }
        success([], 'Kata sandi ' . $pegawai['nama'] . ' berhasil diatur. Username: ' . $username . '.');
        break;

    case 'absensi':
        if ($method === 'POST' && !boleh('absensi.ubah')) {
            gagal('Anda tidak memiliki akses untuk menambah absensi.', 403);
        }
        if ($method === 'DELETE' && !boleh('absensi.ubah')) {
            gagal('Anda tidak memiliki akses untuk menghapus absensi.', 403);
        }
        if ($method === 'GET') {
            $cari = strtolower((string)($_GET['q'] ?? ''));
            $status = (string)($_GET['status'] ?? '');
            $tanggalDiminta = (string)($_GET['tanggal'] ?? '');
            $tanggal = validDate($tanggalDiminta) ? $tanggalDiminta : '';
            $hasil = [];
            foreach ($store['absensi'] as $baris) {
                if ($peran === 'karyawan' && (int)($baris['karyawan_id'] ?? 0) !== $karyawanSaya) {
                    continue;
                }
                if ($tanggal !== '' && ($baris['tanggal'] ?? '') !== $tanggal) {
                    continue;
                }
                if ($cari !== '' && !str_contains(strtolower(implode(' ', array_map('strval', $baris))), $cari)) {
                    continue;
                }
                if ($status !== '' && ($baris['status'] ?? '') !== $status) {
                    continue;
                }
                $hasil[] = $baris;
            }
            usort($hasil, static function ($a, $b) {
                return strcmp((string)($b['tanggal'] ?? ''), (string)($a['tanggal'] ?? ''));
            });
            success(['data' => array_slice($hasil, 0, 100), 'total' => count($hasil)]);
        }
        if ($method === 'POST') {
            $karyawanId = (int)field($body, 'karyawan_id');
            $pegawai = cariKaryawan($karyawanId);
            if ($pegawai === null) {
                gagal('Karyawan tidak ditemukan.', 404);
            }
            $tanggal = field($body, 'tanggal', date('Y-m-d'));
            $masuk = field($body, 'masuk', date('H:i'));
            $pulang = field($body, 'pulang');
            if (!validDate($tanggal)) {
                gagal('Tanggal tidak valid.', 422);
            }
            if (!validTime($masuk)) {
                gagal('Jam masuk tidak valid.', 422);
            }
            if ($pulang !== '' && !validTime($pulang)) {
                gagal('Jam pulang tidak valid.', 422);
            }

            $izinDisetujui = false;
            foreach ($store['izin'] as $item) {
                if ((int)($item['karyawan_id'] ?? 0) === $karyawanId && ($item['tanggal'] ?? '') === $tanggal && ($item['status'] ?? '') === 'Disetujui') {
                    $izinDisetujui = true;
                    break;
                }
            }
            $keterlambatan = hitungKeterlambatan($masuk);
            $baru = simpanAbsensi([
                'karyawan_id' => $karyawanId,
                'nama' => $pegawai['nama'],
                'tanggal' => $tanggal,
                'masuk' => $masuk,
                'pulang' => $pulang,
                'durasi' => formatDurasi(hitungDurasi($masuk, $pulang)),
                'keterlambatan_menit' => $keterlambatan,
                'status' => tentukanStatusAbsen($masuk, $keterlambatan, $izinDisetujui),
                'lokasi' => field($body, 'lokasi', 'Head Office - Jakarta'),
            ]);
            success(['data' => $baru], 'Absensi berhasil disimpan.');
        }
        if ($method === 'DELETE') {
            $id = (int)($_GET['id'] ?? 0);
            if (dbRun('DELETE FROM absensi WHERE id = :id', ['id' => $id]) === 0) {
                gagal('Data absensi tidak ditemukan.', 404);
            }
            success([], 'Data absensi dihapus.');
        }
        gagal('Metode tidak didukung.', 405);
        break;

    case 'clock':
        if (superAdmin()) {
            gagal('Super admin tidak perlu melakukan absensi.', 403);
        }
        if ($method !== 'POST') {
            gagal('Metode tidak didukung.', 405);
        }
        $jenis = field($body, 'jenis');
        $pegawai = cariKaryawan($karyawanSaya);
        if ($pegawai === null) {
            gagal('Karyawan tidak ditemukan.', 404);
        }
        $hariIni = date('Y-m-d');
        $jamSekarang = date('H:i');
        $barisHariIni = null;
        foreach ($store['absensi'] as $baris) {
            if ((int)($baris['karyawan_id'] ?? 0) === $karyawanSaya && ($baris['tanggal'] ?? '') === $hariIni) {
                $barisHariIni = $baris;
                break;
            }
        }
        if ($jenis === 'masuk') {
            if ($jamSekarang < JAM_MASUK_DEFAULT) {
                gagal('Absen masuk belum dibuka. Silakan absen mulai pukul ' . JAM_MASUK_DEFAULT . ' WIB.', 403);
            }
            if ($barisHariIni !== null) {
                gagal('Anda sudah melakukan absen masuk hari ini.', 409);
            }
            $keterlambatan = hitungKeterlambatan($jamSekarang);
            $baru = simpanAbsensi([
                'karyawan_id' => $karyawanSaya,
                'nama' => $pegawai['nama'],
                'tanggal' => $hariIni,
                'masuk' => $jamSekarang,
                'pulang' => '',
                'durasi' => '-',
                'keterlambatan_menit' => $keterlambatan,
                'status' => tentukanStatusAbsen($jamSekarang, $keterlambatan),
                'lokasi' => 'Head Office - Jakarta',
            ]);
            success(['data' => $baru], $keterlambatan > 0 ? 'Absen masuk tercatat. Terlambat ' . $keterlambatan . ' menit.' : 'Absen masuk berhasil dicatat.');
        }
        if ($jenis === 'pulang') {
            if ($barisHariIni === null) {
                gagal('Lakukan absen masuk terlebih dahulu.', 409);
            }
            if (($barisHariIni['pulang'] ?? '') !== '') {
                gagal('Anda sudah melakukan absen pulang hari ini.', 409);
            }
            $masuk = (string)$barisHariIni['masuk'];
            $baru = simpanAbsensi([
                'karyawan_id' => $karyawanSaya,
                'nama' => $barisHariIni['nama'],
                'tanggal' => $hariIni,
                'masuk' => $masuk,
                'pulang' => $jamSekarang,
                'durasi' => formatDurasi(hitungDurasi($masuk, $jamSekarang)),
                'keterlambatan_menit' => (int)($barisHariIni['keterlambatan_menit'] ?? 0),
                'status' => (string)$barisHariIni['status'],
                'lokasi' => (string)($barisHariIni['lokasi'] ?? 'Head Office - Jakarta'),
            ]);
            success(['data' => $baru], 'Absen pulang berhasil dicatat. Durasi ' . $baru['durasi'] . '.');
        }
        gagal('Jenis absensi tidak dikenal.', 422);
        break;

    case 'izin':
        if ($method === 'GET') {
            $hasil = $store['izin'];
            if ($peran === 'karyawan') {
                $hasil = array_values(array_filter($hasil, static function ($a) use ($karyawanSaya) {
                    return (int)($a['karyawan_id'] ?? 0) === $karyawanSaya;
                }));
            }
            usort($hasil, static function ($a, $b) {
                return strcmp((string)($b['tanggal'] ?? ''), (string)($a['tanggal'] ?? ''));
            });
            $fotoPerKaryawan = petaFotoKaryawan($store);
            foreach ($hasil as &$izin) {
                $izin['foto_url'] = $fotoPerKaryawan[(int)($izin['karyawan_id'] ?? 0)] ?? '';
                $izin['surat_sakit_url'] = urlSuratSakit((string)($izin['surat_sakit'] ?? ''));
            }
            unset($izin);
            success(['data' => $hasil, 'total' => count($hasil)]);
        }
        if ($method === 'POST') {
            $pegawai = cariKaryawan($karyawanSaya);
            if ($pegawai === null) {
                gagal('Karyawan tidak ditemukan.', 404);
            }
            $jenis = field($body, 'jenis');
            $tanggal = field($body, 'tanggal');
            $keterangan = field($body, 'keterangan');
            if ($jenis === '' || !validDate($tanggal)) {
                gagal('Jenis dan tanggal izin wajib diisi dengan benar.', 422);
            }
            if (strlen($keterangan) < 5) {
                gagal('Keterangan izin minimal 5 karakter.', 422);
            }
            $suratSakit = '';
            if ($jenis === 'Izin sakit' && field($body, 'surat_sakit') !== '') {
                $suratSakit = simpanSuratSakit(field($body, 'surat_sakit'));
            }
            $id = dbInsert(
                'INSERT INTO izin (karyawan_id, nama, jenis, tanggal, keterangan, surat_sakit, status)
                 VALUES (:karyawan_id, :nama, :jenis, :tanggal, :keterangan, :surat_sakit, :status)',
                [
                    'karyawan_id' => $karyawanSaya,
                    'nama' => $pegawai['nama'],
                    'jenis' => $jenis,
                    'tanggal' => $tanggal,
                    'keterangan' => $keterangan,
                    'surat_sakit' => $suratSakit,
                    'status' => 'Menunggu',
                ]
            );
            success([
                'data' => [
                    'id' => $id,
                    'karyawan_id' => $karyawanSaya,
                    'nama' => $pegawai['nama'],
                    'jenis' => $jenis,
                    'tanggal' => $tanggal,
                    'keterangan' => $keterangan,
                    'surat_sakit' => $suratSakit,
                    'surat_sakit_url' => urlSuratSakit($suratSakit),
                    'status' => 'Menunggu',
                ]
            ], 'Pengajuan izin berhasil dikirim.');
        }
        if ($method === 'PUT') {
            if (!boleh('izin.setujui')) {
                gagal('Anda tidak memiliki akses untuk menyetujui izin.', 403);
            }
            $id = (int)($_GET['id'] ?? 0);
            $status = field($body, 'status');
            if (!in_array($status, ['Disetujui', 'Ditolak'], true)) {
                gagal('Status tidak valid.', 422);
            }
            if (dbRun('UPDATE izin SET status = :status WHERE id = :id', ['status' => $status, 'id' => $id]) === 0) {
                $ada = dbRow('SELECT id FROM izin WHERE id = :id', ['id' => $id]);
                if ($ada === null) {
                    gagal('Pengajuan izin tidak ditemukan.', 404);
                }
            }
            success([], 'Status pengajuan izin diperbarui.');
        }
        if ($method === 'DELETE') {
            if (!boleh('izin.hapus')) {
                gagal('Anda tidak memiliki akses untuk menghapus pengajuan izin.', 403);
            }
            $id = (int)($_GET['id'] ?? 0);
            $lama = dbRow('SELECT surat_sakit FROM izin WHERE id = :id', ['id' => $id]);
            if ($lama === null) {
                gagal('Pengajuan izin tidak ditemukan.', 404);
            }
            dbRun('DELETE FROM izin WHERE id = :id', ['id' => $id]);
            hapusFileSuratSakit((string)($lama['surat_sakit'] ?? ''));
            success([], 'Pengajuan izin dihapus.');
        }
        gagal('Metode tidak didukung.', 405);
        break;

    case 'pengumuman':
        if ($method === 'GET') {
            $cari = strtolower((string)($_GET['q'] ?? ''));
            $kategori = (string)($_GET['kategori'] ?? '');
            $hasil = [];
            foreach ($store['pengumuman'] as $item) {
                if ($cari !== '' && !str_contains(strtolower(implode(' ', array_map('strval', $item))), $cari)) {
                    continue;
                }
                if ($kategori !== '' && ($item['kategori'] ?? '') !== $kategori) {
                    continue;
                }
                $hasil[] = $item;
            }
            success(['data' => $hasil, 'total' => count($hasil)]);
        }
        if ($method === 'POST' || $method === 'PUT') {
            if (!boleh('pengumuman.ubah')) {
                gagal('Anda tidak memiliki akses untuk mengelola pengumuman.', 403);
            }
            $lama = null;
            if ($method === 'PUT') {
                $id = (int)($_GET['id'] ?? 0);
                foreach ($store['pengumuman'] as $item) {
                    if ((int)$item['id'] === $id) {
                        $lama = $item;
                        break;
                    }
                }
                if ($lama === null) {
                    gagal('Pengumuman tidak ditemukan.', 404);
                }
            }
            $judul = field($body, 'judul', $lama !== null ? (string)$lama['judul'] : '');
            $isi = field($body, 'isi', $lama !== null ? (string)$lama['isi'] : '');
            $tanggal = field($body, 'tanggal', $lama !== null ? (string)$lama['tanggal'] : date('Y-m-d'));
            $kategori = field($body, 'kategori', $lama !== null ? (string)$lama['kategori'] : 'Umum');
            if (strlen($judul) < 5) {
                gagal('Judul pengumuman minimal 5 karakter.', 422);
            }
            if (strlen($isi) < 10) {
                gagal('Isi pengumuman minimal 10 karakter.', 422);
            }
            if (!validDate($tanggal)) {
                gagal('Tanggal pengumuman tidak valid.', 422);
            }
            $kategori = in_array($kategori, ['Umum', 'HRD', 'Operasional', 'Teknologi', 'Keuangan', 'Kegiatan'], true) ? $kategori : 'Umum';
            $nilai = [
                'judul' => $judul,
                'kategori' => $kategori,
                'isi' => $isi,
                'penulis' => $lama !== null ? (string)$lama['penulis'] : currentNama(),
                'tanggal' => $tanggal,
            ];
            if ($method === 'POST') {
                $nilai['id'] = dbInsert(
                    'INSERT INTO pengumuman (judul, kategori, isi, penulis, tanggal)
                     VALUES (:judul, :kategori, :isi, :penulis, :tanggal)',
                    $nilai
                );
                success(['data' => $nilai], 'Pengumuman berhasil diterbitkan.');
            }
            dbRun(
                'UPDATE pengumuman SET judul = :judul, kategori = :kategori, isi = :isi, tanggal = :tanggal
                 WHERE id = :id',
                ['judul' => $judul, 'kategori' => $kategori, 'isi' => $isi, 'tanggal' => $tanggal, 'id' => $id]
            );
            $nilai['id'] = $id;
            success(['data' => $nilai], 'Pengumuman berhasil diperbarui.');
        }
        if ($method === 'DELETE') {
            if (!boleh('pengumuman.hapus')) {
                gagal('Anda tidak memiliki akses untuk menghapus pengumuman.', 403);
            }
            $id = (int)($_GET['id'] ?? 0);
            if (dbRun('DELETE FROM pengumuman WHERE id = :id', ['id' => $id]) === 0) {
                gagal('Pengumuman tidak ditemukan.', 404);
            }
            success([], 'Pengumuman berhasil dihapus.');
        }
        gagal('Metode tidak didukung.', 405);
        break;

    case 'rekap':
        if (!boleh('laporan.lihat')) {
            gagal('Anda tidak memiliki akses untuk melihat laporan.', 403);
        }
        if ($method !== 'GET') {
            gagal('Metode tidak didukung.', 405);
        }
        $bulan = (string)($_GET['bulan'] ?? date('Y-m'));
        $idSuperAdmin = idKaryawanSuperAdmin();
        $karyawanRekap = array_values(array_filter($store['karyawan'], static function ($pegawai) use ($idSuperAdmin) {
            return (int)$pegawai['id'] !== $idSuperAdmin;
        }));
        $hasil = rekapAbsensi($store['absensi'], $store['izin'], $karyawanRekap, $bulan);
        $totalHadir = 0;
        $totalTerlambat = 0;
        foreach ($hasil as $baris) {
            $totalHadir += $baris['hadir'] + $baris['terlambat'];
            $totalTerlambat += $baris['terlambat'];
        }
        success([
            'data' => $hasil,
            'bulan' => $bulan,
            'total_hadir' => $totalHadir,
            'total_terlambat' => $totalTerlambat,
            'jumlah_karyawan' => count($hasil)
        ]);
        break;

    case 'akun':
        if (!boleh('akun.kelola')) {
            gagal('Anda tidak memiliki akses untuk mengelola akun.', 403);
        }
        $kelolaSemua = superAdmin();
        $akunSaya = (int)(currentUser()['id'] ?? 0);
        if ($method === 'GET') {
            $sql = 'SELECT id, username, nama, role, divisi FROM users';
            $params = [];
            if (!$kelolaSemua) {
                $sql .= ' WHERE role = :role AND id <> :id';
                $params['role'] = 'karyawan';
                $params['id'] = $akunSaya;
            }
            $sql .= ' ORDER BY id ASC';
            $daftar = dbAll($sql, $params);
            foreach ($daftar as &$akun) {
                $akun['id'] = (int)$akun['id'];
            }
            unset($akun);
            success(['data' => $daftar]);
        }
        if ($method === 'PUT') {
            $akunId = (int)field($body, 'user_id');
            $passwordBaru = field($body, 'password_baru');
            if ($akunId <= 0) {
                gagal('Akun tidak valid.', 422);
            }
            if (strlen($passwordBaru) < 8) {
                gagal('Kata sandi baru minimal 8 karakter.', 422);
            }
            $akun = dbRow('SELECT id, username, role, karyawan_id FROM users WHERE id = :id', ['id' => $akunId]);
            if ($akun === null) {
                gagal('Akun tidak ditemukan.', 404);
            }
            if (!$kelolaSemua && ((string)$akun['role'] !== 'karyawan' || (int)$akun['id'] === $akunSaya)) {
                gagal('HRD hanya dapat mereset kata sandi akun karyawan.', 403);
            }
            if ((int)$akun['karyawan_id'] > 0) {
                if (!simpanPasswordKaryawan((int)$akun['karyawan_id'], $passwordBaru)) {
                    gagal('Karyawan terkait tidak ditemukan.', 404);
                }
            } else {
                dbRun(
                    'UPDATE users SET password = :password WHERE id = :id',
                    ['password' => password_hash($passwordBaru, PASSWORD_DEFAULT), 'id' => $akunId]
                );
            }
            success([], 'Kata sandi akun ' . $akun['username'] . ' berhasil direset.');
        }
        gagal('Metode tidak didukung.', 405);
        break;

    case 'password':
        if ($method !== 'PUT') {
            gagal('Metode tidak didukung.', 405);
        }
        $lama = field($body, 'password_lama');
        $baru = field($body, 'password_baru');
        if (strlen($baru) < 8) {
            gagal('Kata sandi baru minimal 8 karakter.', 422);
        }
        $usernameSaya = (string)(currentUser()['username'] ?? '');
        $pengguna = dbRow('SELECT password FROM users WHERE username = :username', ['username' => $usernameSaya]);
        if ($pengguna === null || !password_verify($lama, (string)$pengguna['password'])) {
            gagal('Kata sandi saat ini tidak benar.', 422);
        }
        $hash = password_hash($baru, PASSWORD_DEFAULT);
        dbRun(
            'UPDATE users SET password = :password WHERE username = :username',
            ['password' => $hash, 'username' => $usernameSaya]
        );
        if (currentKaryawanId() > 0) {
            dbRun(
                'UPDATE karyawan SET password = :password WHERE id = :id',
                ['password' => $hash, 'id' => currentKaryawanId()]
            );
        }
        success([], 'Kata sandi berhasil diubah.');
        break;

    case 'profil':
        $indeks = -1;
        foreach ($store['karyawan'] as $i => $pegawai) {
            if ((int)$pegawai['id'] === $karyawanSaya) {
                $indeks = $i;
                break;
            }
        }
        if ($indeks < 0) {
            gagal('Profil karyawan tidak ditemukan.', 404);
        }
        if ($method === 'GET') {
            $profil = $store['karyawan'][$indeks];
            $profil['foto_url'] = urlFotoKaryawan((string)$profil['foto']);
            success(['data' => $profil]);
        }
        if ($method === 'PUT') {
            $nama = field($body, 'nama', (string)$store['karyawan'][$indeks]['nama']);
            $email = field($body, 'email', (string)$store['karyawan'][$indeks]['email']);
            $telepon = field($body, 'telepon', (string)$store['karyawan'][$indeks]['telepon']);
            if (strlen($nama) < 3) {
                gagal('Nama minimal 3 karakter.', 422);
            }
            if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
                gagal('Format email tidak valid.', 422);
            }
            dbRun(
                'UPDATE karyawan SET nama = :nama, email = :email, telepon = :telepon WHERE id = :id',
                ['nama' => $nama, 'email' => $email, 'telepon' => $telepon, 'id' => $karyawanSaya]
            );
            dbRun(
                'UPDATE users SET nama = :nama WHERE karyawan_id = :karyawan_id',
                ['nama' => $nama, 'karyawan_id' => $karyawanSaya]
            );
            $_SESSION['user']['nama'] = $nama;
            success([
                'data' => [
                    'id' => $karyawanSaya,
                    'nama' => $nama,
                    'email' => $email,
                    'telepon' => $telepon,
                ]
            ], 'Profil berhasil diperbarui.');
        }
        gagal('Metode tidak didukung.', 405);
        break;

    case 'profil_foto':
        if ($karyawanSaya <= 0 || cariKaryawan($karyawanSaya) === null) {
            gagal('Profil karyawan tidak ditemukan.', 404);
        }
        if ($method === 'POST') {
            $unggahan = field($body, 'foto');
            if (preg_match('/^data:image\/(jpeg|png|webp|gif);base64,(.*)$/s', $unggahan, $cocok) !== 1) {
                gagal('Format foto tidak dikenal. Gunakan JPG, PNG, WEBP, atau GIF.', 422);
            }
            $base64 = preg_replace('/\s+/', '', $cocok[2]);
            if ($base64 === '' || preg_match('/^[A-Za-z0-9+\/]+={0,2}$/', $base64) !== 1) {
                gagal('Data foto tidak valid.', 422);
            }
            $bita = base64_decode($base64, true);
            if ($bita === false || $bita === '') {
                gagal('Data foto tidak valid.', 422);
            }
            if (strlen($bita) > FOTO_PROFIL_MAKSIMAL) {
                gagal('Ukuran foto maksimal 2 MB.', 422);
            }
            $jenis = 'image/' . $cocok[1];
            $info = @getimagesizefromstring($bita);
            if ($info === false || ($info['mime'] ?? '') !== $jenis) {
                gagal('File bukan gambar yang valid.', 422);
            }
            $ekstensi = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$jenis];
            $direktori = __DIR__ . '/' . FOTO_PROFIL_DIREKTORI;
            if (!is_dir($direktori) && !mkdir($direktori, 0775, true) && !is_dir($direktori)) {
                gagal('Folder unggahan belum bisa dibuat.', 500);
            }
            $nama = 'karyawan-' . $karyawanSaya . '-' . bin2hex(random_bytes(8)) . '.' . $ekstensi;
            $berkas = $direktori . DIRECTORY_SEPARATOR . $nama;
            if (file_put_contents($berkas, $bita) === false) {
                gagal('Foto gagal disimpan.', 500);
            }
            @chmod($berkas, 0644);
            $fotoLama = namaFotoKaryawan($karyawanSaya);
            dbRun('UPDATE karyawan SET foto = :foto WHERE id = :id', ['foto' => $nama, 'id' => $karyawanSaya]);
            if ($fotoLama !== '') {
                hapusFileFotoProfil($fotoLama);
            }
            success(['data' => ['foto' => urlFotoKaryawan($nama)]], 'Foto profil berhasil diperbarui.');
        }
        if ($method === 'DELETE') {
            $fotoLama = namaFotoKaryawan($karyawanSaya);
            dbRun("UPDATE karyawan SET foto = '' WHERE id = :id", ['id' => $karyawanSaya]);
            hapusFileFotoProfil($fotoLama);
            success([], 'Foto profil berhasil dihapus.');
        }
        gagal('Metode tidak didukung.', 405);
        break;

    default:
        gagal('Aksi tidak dikenal.', 404);
}
