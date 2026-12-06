-- Sistem Informasi Penggajian Karyawan - jalankan via phpMyAdmin (tab Import / SQL)
CREATE DATABASE IF NOT EXISTS db_penggajian CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_penggajian;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS karyawan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nik VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  jabatan VARCHAR(60) NOT NULL,
  tgl_masuk DATE NOT NULL,
  gaji_pokok DECIMAL(12,0) NOT NULL DEFAULT 0,
  tunj_jabatan DECIMAL(12,0) NOT NULL DEFAULT 0,
  uang_makan DECIMAL(12,0) NOT NULL DEFAULT 0 COMMENT 'per hari hadir',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Snapshot data karyawan disimpan agar riwayat tetap utuh walau karyawan dihapus
CREATE TABLE IF NOT EXISTS penggajian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  karyawan_id INT NULL,
  nik VARCHAR(20) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  jabatan VARCHAR(60) NOT NULL,
  periode CHAR(7) NOT NULL COMMENT 'YYYY-MM',
  hari_hadir INT NOT NULL,
  hari_absen INT NOT NULL,
  jam_lembur DECIMAL(5,1) NOT NULL DEFAULT 0,
  gaji_pokok DECIMAL(12,0) NOT NULL,
  tunj_jabatan DECIMAL(12,0) NOT NULL,
  uang_makan DECIMAL(12,0) NOT NULL,
  lembur DECIMAL(12,0) NOT NULL,
  bruto DECIMAL(12,0) NOT NULL,
  pot_bpjs_kes DECIMAL(12,0) NOT NULL,
  pot_jht DECIMAL(12,0) NOT NULL,
  pot_absen DECIMAL(12,0) NOT NULL,
  pot_pph DECIMAL(12,0) NOT NULL,
  total_potongan DECIMAL(12,0) NOT NULL,
  gaji_bersih DECIMAL(12,0) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_karyawan_periode (karyawan_id, periode),  -- cegah penggajian ganda
  CONSTRAINT fk_gaji_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO karyawan (nik, nama, jabatan, tgl_masuk, gaji_pokok, tunj_jabatan, uang_makan) VALUES
('K001','Budi Santoso','Manajer Operasional','2021-03-01',9000000,2000000,40000),
('K002','Siti Rahmawati','Staf Keuangan','2022-07-15',6000000,750000,35000),
('K003','Andi Pratama','Staf IT','2023-01-10',6500000,1000000,35000),
('K004','Dewi Lestari','Staf HRD','2022-11-01',5500000,500000,30000),
('K005','Rudi Hartono','Supervisor Gudang','2021-09-20',5000000,500000,30000),
('K006','Maya Sari','Customer Service','2024-02-05',4200000,250000,25000);
-- Akun admin (admin / admin123) dibuat otomatis oleh login.php saat pertama kali dibuka.

-- Absensi harian (hadir/izin/sakit/alpha + jam lembur); dipakai untuk mengisi gaji otomatis
CREATE TABLE IF NOT EXISTS absensi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  karyawan_id INT NOT NULL,
  tanggal DATE NOT NULL,
  status ENUM('hadir','izin','sakit','alpha') NOT NULL DEFAULT 'hadir',
  jam_lembur DECIMAL(4,1) NOT NULL DEFAULT 0,
  UNIQUE KEY uq_absen (karyawan_id, tanggal),
  CONSTRAINT fk_absen_karyawan FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE CASCADE
) ENGINE=InnoDB;
