<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const PERAN_SUPER_ADMIN = 'superadmin';

if (!defined('JAM_MASUK_DEFAULT')) define('JAM_MASUK_DEFAULT', '08:00');
if (!defined('JAM_PULANG_DEFAULT')) define('JAM_PULANG_DEFAULT', '17:00');

const HAK_AKSES = [
    'karyawan.lihat' => ['superadmin', 'hrd', 'manager'],
    'karyawan.ubah' => ['superadmin', 'hrd'],
    'akun.kelola' => ['superadmin', 'hrd'],
    'absensi.lihat_semua' => ['superadmin', 'hrd', 'manager'],
    'absensi.ubah' => ['superadmin', 'hrd'],
    'izin.setujui' => ['superadmin', 'hrd', 'manager'],
    'izin.hapus' => ['superadmin', 'hrd'],
    'pengumuman.ubah' => ['superadmin', 'hrd', 'manager'],
    'pengumuman.hapus' => ['superadmin', 'hrd'],
    'kontak.hapus' => ['superadmin', 'hrd', 'manager'],
    'laporan.lihat' => ['superadmin', 'hrd', 'manager'],
    'pengaturan.lihat' => ['superadmin', 'hrd', 'manager', 'karyawan']
];

function appBase(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $direktori = rtrim(str_replace('\\', '/', dirname($script)), '/');
    if (substr($direktori, -10) === '/dashboard') {
        $direktori = substr($direktori, 0, -10);
    }
    return $direktori;
}

function redirectKe(string $path): void
{
    header('Location: ' . appBase() . '/' . ltrim($path, '/'));
    exit;
}

function currentUser(): ?array
{
    return $_SESSION['user'] ?? null;
}

function currentRole(): string
{
    return (string)(currentUser()['role'] ?? '');
}

function currentKaryawanId(): int
{
    return (int)(currentUser()['karyawan_id'] ?? 0);
}

function currentNama(): string
{
    $karyawanId = currentKaryawanId();
    if ($karyawanId > 0) {
        $pegawai = cariKaryawan($karyawanId);
        if ($pegawai !== null && (string)$pegawai['nama'] !== '') {
            return (string)$pegawai['nama'];
        }
    }
    return (string)(currentUser()['nama'] ?? '');
}

function sudahLogin(): bool
{
    return currentUser() !== null;
}

function superAdmin(): bool
{
    return currentRole() === PERAN_SUPER_ADMIN;
}

function boleh(string $kunci): bool
{
    return superAdmin() || in_array(currentRole(), HAK_AKSES[$kunci] ?? [], true);
}

function requireLogin(): void
{
    if (!sudahLogin()) {
        redirectKe('login');
    }
}

function requireRole(array $peran): void
{
    requireLogin();
    if (!superAdmin() && !in_array(currentRole(), $peran, true)) {
        redirectKe('dashboard/index');
    }
}

function fotoProfilSaya(): string
{
    return urlFotoKaryawan(namaFotoKaryawan(currentKaryawanId()));
}

function inisialNama(string $nama): string
{
    $bagian = preg_split('/\s+/', trim($nama)) ?: [];
    $depan = array_slice($bagian, 0, 2);
    return strtoupper(implode('', array_map(static function ($kata) {
        return $kata === '' ? '' : mb_substr($kata, 0, 1);
    }, $depan)));
}

require __DIR__ . '/db.php';

pastikanSuperAdmin();
pastikanKolomPasswordKaryawan();
pastikanKolomFotoKaryawan();
pastikanKolomSuratSakit();
pastikanTabelKontak();

function idKaryawanSuperAdmin(): int
{
    $baris = dbRow("SELECT karyawan_id FROM users WHERE role = 'superadmin' LIMIT 1");
    return $baris === null ? 0 : (int)$baris['karyawan_id'];
}

function bacaStore(): array
{
    return dataStore();
}

function tanggalPendek(string $iso): string
{
    if ($iso === '') {
        return '-';
    }
    $waktu = strtotime($iso);
    if ($waktu === false) {
        return $iso;
    }
    $bulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
    ];
    return date('d', $waktu) . ' ' . $bulan[(int)date('m', $waktu)] . ' ' . date('Y', $waktu);
}

function kelasPill(string $status): string
{
    return [
        'Hadir' => 'pill-green',
        'Terlambat' => 'pill-yellow',
        'Izin' => 'pill-blue',
        'Sakit' => 'pill-red',
        'Alpha' => 'pill-gray',
        'Aktif' => 'pill-green',
        'Nonaktif' => 'pill-gray',
        'Disetujui' => 'pill-green',
        'Menunggu' => 'pill-yellow',
        'Ditolak' => 'pill-red'
    ][$status] ?? 'pill-gray';
}

function labelRole(string $role): string
{
    return [
        'superadmin' => 'Super Admin',
        'hrd' => 'HRD',
        'manager' => 'Manager',
        'karyawan' => 'Karyawan'
    ][$role] ?? $role;
}
