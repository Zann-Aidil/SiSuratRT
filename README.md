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
