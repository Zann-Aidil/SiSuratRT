# SI Surat Pengantar RT

Aplikasi web berbasis PHP 8 Native dan MySQL untuk pencatatan registrasi pelayanan surat pengantar warga tingkat RT/RW, mulai dari pengajuan surat domisili, usaha, tidak mampu, hingga pengantar kelahiran. Kode jenis surat pada database (`DOM`, `SKU`, `KTM`, `SKK`) diterjemahkan menjadi nama layanan, masa berlaku hari, tanggal kedaluwarsa, serta daftar berkas syarat yang perlu dibawa pemohon.

## Tumpukan Teknologi

- PHP 8.2 Native dengan ekstensi PDO MySQL
- MySQL 8.0 / MariaDB untuk tabel `permohonan_surat`
- HTML5 semantik, CSS3 responsif, dan Vanilla JavaScript
- Konfigurasi Apache `.htaccess` dan `Dockerfile`

## Struktur Tabel dan Modul

| Berkas / Tabel | Kegunaan |
| --- | --- |
| `permohonan_surat` | Menyimpan nomor registrasi otomatis, NIK 16 digit, nama pemohon, alamat blok, kode jenis surat, keperluan, status, catatan ketua RT, dan tanggal pengajuan |
| `includes/pola_kode_surat.php` | Menerjemahkan kode `DOM`, `SKU`, `KTM`, `SKK` menjadi nama layanan, masa berlaku hari, daftar berkas syarat, dan hitung tanggal kedaluwarsa |
| `index.php` | Buku registrasi surat dengan pencarian nama/NIK/nomor, saringan kode dan status, serta formulir pembaruan status atau hapus |
| `ajukan_surat.php` | Formulir pengajuan surat warga beserta validasi NIK 16 digit, penomoran registrasi otomatis, dan pratinjau syarat langsung |
| `ubah_status.php` | Pemroses POST untuk pembaruan status verifikasi ketua RT dan penghapusan entri |
| `cetak_pengantar.php` | Lembar surat pengantar siap cetak lengkap dengan kop RT/RW dan checklist berkas |

## Cara Menjalankan Lokal

1. Buat database di MySQL lalu impor berkas `database/skema_surat_rt.sql`.
2. Sesuaikan variabel lingkungan atau nilai bawaan koneksi pada `config/koneksi.php` (`SURAT_DB_HOST`, `SURAT_DB_NAME`, `SURAT_DB_USER`, `SURAT_DB_PASS`).
3. Jalankan server PHP bawaan dari direktori proyek:

```bash
php -S localhost:8000
```

4. Buka `http://localhost:8000` di peramban.

Jika memakai Docker, bangun citra lewat `docker build -t si-surat-rt .` lalu jalankan kontainer dengan variabel lingkungan koneksi MySQL yang sesuai.

## Lisensi

Proyek ini menggunakan [MIT License](LICENSE), hak cipta (c) 2026 Fauzan Aidil Luthfi.
