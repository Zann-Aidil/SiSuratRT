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

INSERT INTO permohonan_surat (
  nomor_registrasi,
  nik_pemohon,
  nama_pemohon,
  alamat_blok,
  rt_rw,
  kode_jenis,
  keperluan,
  status_surat,
  catatan_ketua,
  tanggal_pengajuan
) VALUES
  ('001/DOM/RT04/X/2026', '1271051408920003', 'Hendra Gunawan', 'Blok A2 No. 11', 'RT 04 / RW 02', 'DOM', 'Pendaftaran sekolah dasar negeri anak', 'Selesai', 'Berkas fotokopi KK sudah diverifikasi', '2026-10-03'),
  ('002/SKU/RT04/X/2026', '1271055203880007', 'Siti Aminah', 'Blok B1 No. 04', 'RT 04 / RW 02', 'SKU', 'Pengajuan modal mikro warung sembako', 'Disetujui', 'Lokasi usaha berada di depan rumah', '2026-10-08'),
  ('003/KTM/RT04/X/2026', '1271052107790002', 'Dedi Kurniawan', 'Blok C3 No. 19', 'RT 04 / RW 02', 'KTM', 'Pengurusan keringanan biaya berobat puskesmas', 'Menunggu', NULL, '2026-10-12'),
  ('004/SKK/RT04/X/2026', '1271056611850004', 'Nurhayati Lubis', 'Blok A4 No. 08', 'RT 04 / RW 02', 'SKK', 'Pengantar pengurusan akta kelahiran anak kedua', 'Disetujui', 'Surat keterangan bidan telah dilampirkan', '2026-10-14'),
  ('005/DOM/RT04/X/2026', '1271050904950001', 'Bambang Wijaya', 'Blok D1 No. 02', 'RT 04 / RW 02', 'DOM', 'Perubahan alamat domisili untuk pembukaan rekening', 'Menunggu', NULL, '2026-10-18');
