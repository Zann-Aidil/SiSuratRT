CREATE DATABASE IF NOT EXISTS db_surat_rt
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE db_surat_rt;

CREATE TABLE IF NOT EXISTS permohonan_surat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nomor_registrasi VARCHAR(40) NOT NULL UNIQUE,
  nik_pemohon CHAR(16) NOT NULL,
  nama_pemohon VARCHAR(100) NOT NULL,
  alamat_blok VARCHAR(80) NOT NULL,
  rt_rw VARCHAR(25) NOT NULL DEFAULT 'RT 04 / RW 02',
  kode_jenis VARCHAR(10) NOT NULL,
  keperluan VARCHAR(200) NOT NULL,
  status_surat ENUM('Menunggu', 'Disetujui', 'Selesai', 'Ditolak') NOT NULL DEFAULT 'Menunggu',
  catatan_ketua VARCHAR(200) DEFAULT NULL,
  tanggal_pengajuan DATE NOT NULL,
  dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
