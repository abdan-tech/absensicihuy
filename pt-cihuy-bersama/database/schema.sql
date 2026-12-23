-- PT Cihuy Bersama - Sistem Absensi
-- Database: pt_cihuy_bersama (Laragon / MySQL 8)

CREATE DATABASE IF NOT EXISTS pt_cihuy_bersama
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE pt_cihuy_bersama;

CREATE TABLE IF NOT EXISTS karyawan (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nip VARCHAR(50) NOT NULL,
  nama VARCHAR(150) NOT NULL,
  divisi VARCHAR(100) NOT NULL DEFAULT 'Operasional',
  jabatan VARCHAR(100) NOT NULL DEFAULT 'Staff',
  email VARCHAR(150) NOT NULL DEFAULT '',
  telepon VARCHAR(50) NOT NULL DEFAULT '',
  foto VARCHAR(255) NOT NULL DEFAULT '',
  password VARCHAR(255) NOT NULL DEFAULT '',
  tanggal_masuk DATE NOT NULL,
  status ENUM('Aktif', 'Nonaktif') NOT NULL DEFAULT 'Aktif',
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_karyawan_nip (nip)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  karyawan_id INT UNSIGNED NOT NULL,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(150) NOT NULL,
  role ENUM('superadmin', 'hrd', 'manager', 'karyawan') NOT NULL DEFAULT 'karyawan',
  divisi VARCHAR(100) NOT NULL DEFAULT '',
  jabatan VARCHAR(100) NOT NULL DEFAULT '',
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username),
  KEY fk_users_karyawan (karyawan_id),
  CONSTRAINT fk_users_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS absensi (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  karyawan_id INT UNSIGNED NOT NULL,
  nama VARCHAR(150) NOT NULL DEFAULT '',
  tanggal DATE NOT NULL,
  masuk TIME NULL DEFAULT NULL,
  pulang TIME NULL DEFAULT NULL,
  durasi VARCHAR(20) NOT NULL DEFAULT '-',
  keterlambatan_menit INT NOT NULL DEFAULT 0,
  status ENUM('Hadir', 'Terlambat', 'Izin', 'Alpha') NOT NULL DEFAULT 'Hadir',
  lokasi VARCHAR(200) NOT NULL DEFAULT 'Head Office - Jakarta',
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_absensi_karyawan_tanggal (karyawan_id, tanggal),
  KEY fk_absensi_karyawan (karyawan_id),
  CONSTRAINT fk_absensi_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS izin (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  karyawan_id INT UNSIGNED NOT NULL,
  nama VARCHAR(150) NOT NULL DEFAULT '',
  jenis VARCHAR(100) NOT NULL,
  tanggal DATE NOT NULL,
  keterangan TEXT NOT NULL,
  status ENUM('Menunggu', 'Disetujui', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY fk_izin_karyawan (karyawan_id),
  CONSTRAINT fk_izin_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pengumuman (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  judul VARCHAR(200) NOT NULL,
  kategori VARCHAR(50) NOT NULL DEFAULT 'Umum',
  isi TEXT NOT NULL,
  penulis VARCHAR(150) NOT NULL DEFAULT '',
  tanggal DATE NOT NULL,
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_pengumuman_tanggal (tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kontak_hrd (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nama VARCHAR(150) NOT NULL,
  kontak VARCHAR(150) NOT NULL,
  topik VARCHAR(100) NOT NULL,
  pesan TEXT NOT NULL,
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_kontak_hrd_tanggal (dibuat_pada)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
