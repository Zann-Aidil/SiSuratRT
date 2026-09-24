<?php

declare(strict_types=1);

require_once __DIR__ . '/config/koneksi.php';

$daftarKodeSurat = [
    'DOM' => 'Surat Keterangan Domisili',
    'SKU' => 'Surat Keterangan Usaha',
    'KTM' => 'Surat Keterangan Tidak Mampu',
    'SKK' => 'Surat Pengantar Kelahiran / Kependudukan',
];

$galat = [];
$berhasil = false;
$nomorBaru = '';
$koneksiGagal = false;

$nilai = [
    'nik_pemohon' => trim($_POST['nik_pemohon'] ?? ''),
    'nama_pemohon' => trim($_POST['nama_pemohon'] ?? ''),
    'alamat_blok' => trim($_POST['alamat_blok'] ?? ''),
    'rt_rw' => trim($_POST['rt_rw'] ?? 'RT 04 / RW 02'),
    'kode_jenis' => strtoupper(trim($_POST['kode_jenis'] ?? 'DOM')),
    'keperluan' => trim($_POST['keperluan'] ?? ''),
    'tanggal_pengajuan' => trim($_POST['tanggal_pengajuan'] ?? date('Y-m-d')),
];

function angkaRomawiBulan(int $bulan): string
{
    $peta = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
        5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
        9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];
    return $peta[$bulan] ?? 'I';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!preg_match('/^\d{16}$/', $nilai['nik_pemohon'])) {
        $galat[] = 'NIK harus terdiri dari tepat 16 digit angka.';
    }
    if (mb_strlen($nilai['nama_pemohon']) < 3) {
        $galat[] = 'Nama pemohon minimal 3 karakter.';
    }
    if ($nilai['alamat_blok'] === '') {
        $galat[] = 'Alamat blok atau nomor rumah wajib diisi.';
    }
    if (!array_key_exists($nilai['kode_jenis'], $daftarKodeSurat)) {
        $galat[] = 'Kode jenis surat tidak valid.';
    }
    if (mb_strlen($nilai['keperluan']) < 5) {
        $galat[] = 'Keperluan pengajuan surat minimal 5 karakter.';
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai['tanggal_pengajuan'])) {
        $galat[] = 'Format tanggal pengajuan tidak valid.';
    }

    if (empty($galat)) {
        $pdo = ambilKoneksiDb();
        if ($pdo === null) {
            $koneksiGagal = true;
            $galat[] = 'Koneksi database MySQL belum aktif. Pastikan layanan database berjalan dan konfigurasi di config/koneksi.php sesuai.';
        } else {
            try {
                $stmtUrut = $pdo->query('SELECT COALESCE(MAX(id), 0) + 1 AS urut FROM permohonan_surat');
                $urut = (int) $stmtUrut->fetchColumn();
                $waktu = strtotime($nilai['tanggal_pengajuan']) ?: time();
                $bulanRomawi = angkaRomawiBulan((int) date('n', $waktu));
                $tahun = date('Y', $waktu);
                $nomorBaru = sprintf('%03d/%s/RT04/%s/%s', $urut, $nilai['kode_jenis'], $bulanRomawi, $tahun);

                $stmt = $pdo->prepare(
                    'INSERT INTO permohonan_surat (nomor_registrasi, nik_pemohon, nama_pemohon, alamat_blok, rt_rw, kode_jenis, keperluan, status_surat, tanggal_pengajuan)
                     VALUES (:nomor, :nik, :nama, :alamat, :rtrw, :kode, :keperluan, :status, :tanggal)'
                );
                $stmt->execute([
                    ':nomor' => $nomorBaru,
                    ':nik' => $nilai['nik_pemohon'],
                    ':nama' => $nilai['nama_pemohon'],
                    ':alamat' => $nilai['alamat_blok'],
                    ':rtrw' => $nilai['rt_rw'] !== '' ? $nilai['rt_rw'] : 'RT 04 / RW 02',
                    ':kode' => $nilai['kode_jenis'],
                    ':keperluan' => $nilai['keperluan'],
                    ':status' => 'Menunggu',
                    ':tanggal' => $nilai['tanggal_pengajuan'],
                ]);
                $berhasil = true;
            } catch (PDOException $e) {
                $galat[] = 'Gagal menyimpan permohonan ke database.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajukan Surat Pengantar | SI Surat RT 04</title>
  <link rel="stylesheet" href="assets/css/surat.css">
</head>
<body>
  <header class="kepala-halaman">
    <div class="wadah baris-kepala">
      <div class="identitas-rt">
        <span class="stempel-kode">RT 04 / RW 02</span>
        <div>
          <p class="nama-unit">Sekretariat Pelayanan Warga</p>
          <p class="sub-unit">Kelurahan Harjosari I, Medan Amplas</p>
        </div>
      </div>
      <nav aria-label="Navigasi utama">
        <ul class="daftar-nav">
          <li><a href="index.php">Buku Registrasi</a></li>
          <li><a href="ajukan_surat.php" aria-current="page">Ajukan Surat</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="wadah konten-utama">
    <section class="kepala-seksi">
      <h1>Formulir Pengajuan Surat Pengantar</h1>
      <p>Isi data KTP pemohon dan pilih kode layanan agar berkas syarat serta nomor registrasi tercatat otomatis.</p>
    </section>

    <?php if ($berhasil): ?>
      <div class="kotak-pesan pesan-sukses" role="status">
        <p>Permohonan surat berhasil dicatat dengan nomor registrasi <strong class="kode-mono"><?= htmlspecialchars($nomorBaru, ENT_QUOTES, 'UTF-8') ?></strong>.</p>
        <p class="tautan-lanjut"><a href="index.php">Kembali ke Buku Registrasi</a></p>
      </div>
    <?php endif; ?>

    <?php if (!empty($galat)): ?>
      <div class="kotak-pesan pesan-galat" role="alert">
        <p><strong>Periksa kembali isian formulir:</strong></p>
        <ul>
          <?php foreach ($galat as $pesan): ?>
            <li><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="tata-letak-formulir">
      <form method="post" action="ajukan_surat.php" class="kartu-formulir" novalidate>
        <div class="baris-kolom-dua">
          <div class="grup-isian">
            <label for="nik_pemohon">NIK Pemohon (16 digit)</label>
            <input
              type="text"
              id="nik_pemohon"
              name="nik_pemohon"
              maxlength="16"
              inputmode="numeric"
              pattern="\d{16}"
              required
              value="<?= htmlspecialchars($nilai['nik_pemohon'], ENT_QUOTES, 'UTF-8') ?>"
              placeholder="Contoh: 1271051408920003"
            >
          </div>
          <div class="grup-isian">
            <label for="nama_pemohon">Nama Lengkap Sesuai KTP</label>
            <input
              type="text"
              id="nama_pemohon"
              name="nama_pemohon"
              maxlength="100"
              required
              value="<?= htmlspecialchars($nilai['nama_pemohon'], ENT_QUOTES, 'UTF-8') ?>"
              placeholder="Contoh: Hendra Gunawan"
            >
          </div>
        </div>

        <div class="baris-kolom-dua">
          <div class="grup-isian">
            <label for="alamat_blok">Alamat Blok / Nomor Rumah</label>
            <input
              type="text"
              id="alamat_blok"
              name="alamat_blok"
              maxlength="80"
              required
              value="<?= htmlspecialchars($nilai['alamat_blok'], ENT_QUOTES, 'UTF-8') ?>"
              placeholder="Contoh: Blok A2 No. 11"
            >
          </div>
          <div class="grup-isian">
            <label for="rt_rw">Wilayah RT / RW</label>
            <input
              type="text"
              id="rt_rw"
              name="rt_rw"
              maxlength="25"
              value="<?= htmlspecialchars($nilai['rt_rw'], ENT_QUOTES, 'UTF-8') ?>"
            >
          </div>
        </div>

        <div class="baris-kolom-dua">
          <div class="grup-isian">
            <label for="kode_jenis">Kode Jenis Layanan Surat</label>
            <select id="kode_jenis" name="kode_jenis" required>
              <?php foreach ($daftarKodeSurat as $kode => $namaLayanan): ?>
                <option value="<?= $kode ?>" <?= $nilai['kode_jenis'] === $kode ? 'selected' : '' ?>>
                  <?= htmlspecialchars($kode . ' : ' . $namaLayanan, ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="grup-isian">
            <label for="tanggal_pengajuan">Tanggal Pengajuan</label>
            <input
              type="date"
              id="tanggal_pengajuan"
              name="tanggal_pengajuan"
              required
              value="<?= htmlspecialchars($nilai['tanggal_pengajuan'], ENT_QUOTES, 'UTF-8') ?>"
            >
          </div>
        </div>

        <div class="grup-isian">
          <label for="keperluan">Keperluan Pengurusan</label>
          <textarea
            id="keperluan"
            name="keperluan"
            rows="3"
            maxlength="200"
            required
            placeholder="Jelaskan instansi tujuan atau keperluan pengantar"
          ><?= htmlspecialchars($nilai['keperluan'], ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="aksi-formulir">
          <button type="submit" class="tombol-primer">Simpan Permohonan Surat</button>
          <a href="index.php" class="tombol-sekunder">Batal dan Kembali</a>
        </div>
      </form>

      <aside class="kartu-pratinjau" aria-labelledby="judul-pratinjau">
        <h2 id="judul-pratinjau">Pratinjau Syarat Berkas</h2>
        <p class="keterangan-pratinjau">Pilih kode jenis layanan untuk melihat berkas fisik yang perlu dibawa warga ke sekretariat RT.</p>
        <div id="pratinjau-syarat" class="isi-pratinjau" aria-live="polite">
          <p class="kode-layanan-aktif">DOM : Surat Keterangan Domisili</p>
          <p class="masa-berlaku-teks">Masa berlaku pengantar: 30 hari kalender</p>
          <ul class="daftar-syarat">
            <li>Fotokopi KTP pemohon</li>
            <li>Fotokopi Kartu Keluarga</li>
            <li>Surat pindah atau bukti sewa rumah bagi warga kontrak</li>
          </ul>
        </div>
      </aside>
    </div>
  </main>

  <footer class="kaki-halaman">
    <div class="wadah">
      <p>SI Surat Pengantar RT 04 / RW 02. Dikembangkan untuk pelayanan administrasi warga tingkat lingkungan.</p>
    </div>
  </footer>

  <script src="assets/js/surat.js" defer></script>
</body>
</html>
