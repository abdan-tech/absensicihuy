<?php
declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;
const DB_NAME = 'pt_cihuy_bersama';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function dbAll(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function dbRow(string $sql, array $params = []): ?array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $baris = $stmt->fetch();
    return $baris === false ? null : $baris;
}

function dbRun(string $sql, array $params = []): int
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

function dbInsert(string $sql, array $params = []): int
{
    dbRun($sql, $params);
    return (int)db()->lastInsertId();
}

function jamPendek(?string $jam): string
{
    if ($jam === null || $jam === '') {
        return '';
    }
    return substr($jam, 0, 5);
}

function dataKaryawan(?int $id = null): array
{
    $sql = 'SELECT id, nip, nama, divisi, jabatan, email, telepon, foto,
                    (password IS NOT NULL AND password <> \'\') AS punya_password,
                    DATE_FORMAT(tanggal_masuk, \'%Y-%m-%d\') AS tanggal_masuk, status
            FROM karyawan';
    $params = [];
    if ($id !== null) {
        $sql .= ' WHERE id = :id';
        $params['id'] = $id;
    }
    $sql .= ' ORDER BY id ASC';
    $hasil = [];
    foreach (dbAll($sql, $params) as $baris) {
        $baris['id'] = (int)$baris['id'];
        $baris['punya_password'] = (bool)$baris['punya_password'];
        $hasil[] = $baris;
    }
    return $hasil;
}

function cariKaryawan(int $id): ?array
{
    $hasil = dataKaryawan($id);
    return $hasil[0] ?? null;
}

function dataAbsensi(?int $karyawanId = null, ?string $tanggal = null): array
{
    $sql = 'SELECT a.id, a.karyawan_id, COALESCE(k.nama, a.nama) AS nama,
                   DATE_FORMAT(a.tanggal, \'%Y-%m-%d\') AS tanggal,
                   a.masuk, a.pulang, a.durasi, a.keterlambatan_menit, a.status, a.lokasi
            FROM absensi a LEFT JOIN karyawan k ON k.id = a.karyawan_id';
    $where = [];
    $params = [];
    if ($karyawanId !== null) {
        $where[] = 'a.karyawan_id = :karyawan_id';
        $params['karyawan_id'] = $karyawanId;
    }
    if ($tanggal !== null) {
        $where[] = 'a.tanggal = :tanggal';
        $params['tanggal'] = $tanggal;
    }
    if ($where !== []) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY a.tanggal DESC, a.id DESC';
    $hasil = [];
    foreach (dbAll($sql, $params) as $baris) {
        $baris['id'] = (int)$baris['id'];
        $baris['karyawan_id'] = (int)$baris['karyawan_id'];
        $baris['keterlambatan_menit'] = (int)$baris['keterlambatan_menit'];
        $baris['masuk'] = jamPendek($baris['masuk']);
        $baris['pulang'] = jamPendek($baris['pulang']);
        $hasil[] = $baris;
    }
    return $hasil;
}

function dataIzin(?int $karyawanId = null): array
{
    $sql = 'SELECT i.id, i.karyawan_id, COALESCE(k.nama, i.nama) AS nama, i.jenis,
                    DATE_FORMAT(i.tanggal, \'%Y-%m-%d\') AS tanggal, i.keterangan, i.status,
                    i.surat_sakit
            FROM izin i LEFT JOIN karyawan k ON k.id = i.karyawan_id';
    $params = [];
    if ($karyawanId !== null) {
        $sql .= ' WHERE i.karyawan_id = :karyawan_id';
        $params['karyawan_id'] = $karyawanId;
    }
    $sql .= ' ORDER BY i.tanggal DESC, i.id DESC';
    $hasil = [];
    foreach (dbAll($sql, $params) as $baris) {
        $baris['id'] = (int)$baris['id'];
        $baris['karyawan_id'] = (int)$baris['karyawan_id'];
        $hasil[] = $baris;
    }
    return $hasil;
}

function pastikanTabelPengumuman(): void
{
    static $dibuat = false;
    if ($dibuat) {
        return;
    }
    dbRun('CREATE TABLE IF NOT EXISTS pengumuman (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        judul VARCHAR(200) NOT NULL,
        kategori VARCHAR(50) NOT NULL DEFAULT \'Umum\',
        isi TEXT NOT NULL,
        penulis VARCHAR(150) NOT NULL DEFAULT \'\',
        tanggal DATE NOT NULL,
        dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_pengumuman_tanggal (tanggal)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    $dibuat = true;
}

function dataPengumuman(): array
{
    pastikanTabelPengumuman();
    $sql = 'SELECT id, judul, kategori, isi, penulis,
                   DATE_FORMAT(tanggal, \'%Y-%m-%d\') AS tanggal
            FROM pengumuman ORDER BY tanggal DESC, id DESC';
    $hasil = [];
    foreach (dbAll($sql) as $baris) {
        $baris['id'] = (int)$baris['id'];
        $hasil[] = $baris;
    }
    return $hasil;
}

function dataUsers(): array
{
    $hasil = [];
    foreach (dbAll('SELECT id, karyawan_id, username, password, nama, role, divisi, jabatan FROM users ORDER BY id ASC') as $baris) {
        $baris['id'] = (int)$baris['id'];
        $baris['karyawan_id'] = (int)$baris['karyawan_id'];
        $hasil[] = $baris;
    }
    return $hasil;
}

function pastikanKolomPasswordKaryawan(): void
{
    static $siap = false;
    if ($siap) {
        return;
    }
    $siap = true;

    $kolom = dbRow("SHOW COLUMNS FROM karyawan LIKE 'password'");
    if ($kolom === null) {
        dbRun("ALTER TABLE karyawan ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT '' AFTER telepon");
    }
    dbRun(
        'UPDATE karyawan k INNER JOIN users u ON u.karyawan_id = k.id
         SET k.password = u.password
         WHERE (k.password IS NULL OR k.password = \'\') AND u.password IS NOT NULL AND u.password <> \'\''
    );
}

function pastikanKolomFotoKaryawan(): void
{
    static $siap = false;
    if ($siap) {
        return;
    }
    $siap = true;

    $kolom = dbRow("SHOW COLUMNS FROM karyawan LIKE 'foto'");
    if ($kolom === null) {
        dbRun("ALTER TABLE karyawan ADD COLUMN foto VARCHAR(255) NOT NULL DEFAULT '' AFTER telepon");
    }
}

function pastikanKolomSuratSakit(): void
{
    static $siap = false;
    if ($siap) {
        return;
    }
    $siap = true;

    $kolom = dbRow("SHOW COLUMNS FROM izin LIKE 'surat_sakit'");
    if ($kolom === null) {
        dbRun("ALTER TABLE izin ADD COLUMN surat_sakit VARCHAR(255) NOT NULL DEFAULT '' AFTER keterangan");
    }
}

function namaFotoKaryawan(int $karyawanId): string
{
    if ($karyawanId <= 0) {
        return '';
    }
    $baris = dbRow('SELECT foto FROM karyawan WHERE id = :id', ['id' => $karyawanId]);
    return $baris === null ? '' : (string)($baris['foto'] ?? '');
}

function urlFotoKaryawan(string $foto): string
{
    if ($foto === '' || preg_match('/^[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp|gif)$/', $foto) !== 1) {
        return '';
    }
    return appBase() . '/uploads/profil/' . $foto;
}

function simpanPasswordKaryawan(int $karyawanId, string $passwordBaru): bool
{
    $pegawai = cariKaryawan($karyawanId);
    if ($pegawai === null) {
        return false;
    }

    $hash = password_hash($passwordBaru, PASSWORD_DEFAULT);
    dbRun(
        'UPDATE karyawan SET password = :password WHERE id = :id',
        ['password' => $hash, 'id' => $karyawanId]
    );

    $pengguna = dbRow(
        'SELECT id FROM users WHERE karyawan_id = :karyawan_id ORDER BY id ASC LIMIT 1',
        ['karyawan_id' => $karyawanId]
    );
    if ($pengguna !== null) {
        dbRun(
            'UPDATE users SET password = :password WHERE karyawan_id = :karyawan_id',
            ['password' => $hash, 'karyawan_id' => $karyawanId]
        );
        return true;
    }

    $username = (string)$pegawai['nip'];
    if ($username === '' || dbRow('SELECT id FROM users WHERE username = :username', ['username' => $username]) !== null) {
        return false;
    }
    dbInsert(
        'INSERT INTO users (karyawan_id, username, password, nama, role, divisi, jabatan)
         VALUES (:karyawan_id, :username, :password, :nama, :role, :divisi, :jabatan)',
        [
            'karyawan_id' => $karyawanId,
            'username' => $username,
            'password' => $hash,
            'nama' => (string)$pegawai['nama'],
            'role' => 'karyawan',
            'divisi' => (string)$pegawai['divisi'],
            'jabatan' => (string)$pegawai['jabatan'],
        ]
    );
    return true;
}

function pastikanSuperAdmin(): void
{
    static $siap = false;
    if ($siap) {
        return;
    }
    $siap = true;

    $kolom = dbRow("SHOW COLUMNS FROM users LIKE 'role'");
    $tipe = strtolower((string)($kolom['Type'] ?? $kolom['type'] ?? ''));
    if ($kolom === null || !str_contains($tipe, 'superadmin') || !str_contains($tipe, "'hrd'")) {
        if (str_contains($tipe, "'admin'")) {
            dbRun("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'admin', 'hrd', 'manager', 'karyawan') NOT NULL DEFAULT 'karyawan'");
            dbRun("UPDATE users SET role = 'hrd' WHERE role = 'admin'");
        }
        dbRun("ALTER TABLE users MODIFY COLUMN role ENUM('superadmin', 'hrd', 'manager', 'karyawan') NOT NULL DEFAULT 'karyawan'");
    }

    $ada = dbRow("SELECT id FROM users WHERE role = 'superadmin' OR username = 'superadmin' LIMIT 1");
    if ($ada !== null) {
        return;
    }

    $nip = '9000001';
    $pegawai = dbRow('SELECT id FROM karyawan WHERE nip = :nip', ['nip' => $nip]);
    if ($pegawai === null) {
        $karyawanId = dbInsert(
            'INSERT INTO karyawan (nip, nama, divisi, jabatan, email, telepon, tanggal_masuk, status)
             VALUES (:nip, :nama, :divisi, :jabatan, :email, :telepon, :tanggal_masuk, :status)',
            [
                'nip' => $nip,
                'nama' => 'Super Admin',
                'divisi' => 'Sistem',
                'jabatan' => 'Super Administrator',
                'email' => '',
                'telepon' => '',
                'tanggal_masuk' => date('Y-m-d'),
                'status' => 'Aktif',
            ]
        );
    } else {
        $karyawanId = (int)$pegawai['id'];
    }

    dbInsert(
        'INSERT INTO users (karyawan_id, username, password, nama, role, divisi, jabatan)
         VALUES (:karyawan_id, :username, :password, :nama, :role, :divisi, :jabatan)',
        [
            'karyawan_id' => $karyawanId,
            'username' => 'superadmin',
            'password' => password_hash('superadmin123', PASSWORD_DEFAULT),
            'nama' => 'Super Admin',
            'role' => 'superadmin',
            'divisi' => 'Sistem',
            'jabatan' => 'Super Administrator',
        ]
    );
}

function pastikanTabelKontak(): void
{
    static $dibuat = false;
    if ($dibuat) {
        return;
    }
    dbRun('CREATE TABLE IF NOT EXISTS kontak_hrd (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        nama VARCHAR(150) NOT NULL,
        kontak VARCHAR(150) NOT NULL,
        topik VARCHAR(100) NOT NULL,
        pesan TEXT NOT NULL,
        dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY idx_kontak_hrd_tanggal (dibuat_pada)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    $dibuat = true;
}

function dataStore(): array
{
    return [
        'karyawan' => dataKaryawan(),
        'absensi' => dataAbsensi(),
        'izin' => dataIzin(),
        'pengumuman' => dataPengumuman(),
        'users' => dataUsers(),
    ];
}
