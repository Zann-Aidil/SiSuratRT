# Arah Desain Antarmuka: SI Surat RT

Dial: ENERGY 1 / RHYTHM 2 / MOTION 1

## Pembacaan Produk (Design Read)
Aplikasi ini digunakan oleh sekretaris dan ketua RT untuk mencatat pengajuan surat pengantar warga, memeriksa berkas persyaratan fisik, memperbarui status persetujuan, dan mencetak lembar pengantar resmi. Tampilan dirancang menyerupai buku registrasi sekretariat kelurahan yang bersih dan tenang agar nomor registrasi, NIK, serta status berkas mudah dipindai.

## Alasan Keputusan Visual (Satu Baris per Keputusan)
- Latar kertas hangat (`#FAF9F6`) dan permukaan kartu putih (`#FFFFFF`) mengurangi silau saat petugas memeriksa tabel pengajuan harian.
- Warna inti biru dongker administratif (`#1E3A5F`) menjadi identitas bilah navigasi, judul utama, dan tombol simpan primer dengan kontras di atas 9:1 terhadap teks putih.
- Warna aksen terakota (`#9A3412` di atas `#FFF3EB`) dipakai khusus untuk garis stempel kepala halaman, penanda antrean menunggu verifikasi, panel pratinjau syarat, dan cincin fokus papan ketik.
- Lencana status surat selalu menggabungkan teks eksplisit (`Menunggu`, `Disetujui`, `Selesai`, `Ditolak`) dan garis tepi agar tetap terbaca tanpa bergantung pada warna semata.
- Tipografi sistem sans-serif dipadukan dengan `ui-monospace` untuk nomor registrasi surat dan NIK 16 digit supaya tiap karakter angka jelas dibedakan.
- Komposisi mengikuti `RHYTHM 2`: halaman buku registrasi memakai pita tiga ringkas di atas tabel filter penuh, sedangkan halaman pengajuan memakai tata letak dua kolom asimetris 7:5 antara formulir warga dan pratinjau berkas syarat.
- Gerak dibatasi pada `MOTION 1` hanya lewat keadaan sorot tautan dan tombol tanpa animasi dekoratif.
