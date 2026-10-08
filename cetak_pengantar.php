<?php

declare(strict_types=1);

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/includes/pola_kode_surat.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$pdo = ambilKoneksiDb();
$surat = null;
$galat = '';

if (!$id || $id <= 0) {
    $galat = 'Parameter ID surat tidak valid.';
} elseif ($pdo === null) {
    $galat = 'Koneksi database MySQL belum aktif.';
} else {
    $stmt = $pdo->prepare('SELECT * FROM permohonan_surat WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $surat = $stmt->fetch() ?: null;
    if ($surat === null) {
        $galat = 'Data permohonan surat tidak ditemukan.';
    }
}

$pola = $surat ? terjemahkanKodeSurat((string) $surat['kode_jenis']) : null;
$berlakuSampai = ($surat && $pola)
    ? hitungTanggalKedaluwarsa((string) $surat['tanggal_pengajuan'], (int) $pola['masa_berlaku_hari'])
    : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cetak Surat Pengantar | SI Surat RT 04</title>
  <link rel="stylesheet" href="assets/css/surat.css">
</head>
<body>
  <header class="kepala-halaman tanpa-cetak">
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
          <li><a href="ajukan_surat.php">Ajukan Surat</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="wadah konten-utama">
    <?php if ($galat !== ''): ?>
      <section class="kotak-pesan pesan-galat" role="alert">
        <h1>Surat Tidak Dapat Ditampilkan</h1>
        <p><?= htmlspecialchars($galat, ENT_QUOTES, 'UTF-8') ?></p>
        <p><a href="index.php" class="tombol-sekunder">Kembali ke Buku Registrasi</a></p>
      </section>
    <?php else: ?>
      <div class="bilah-aksi-cetak tanpa-cetak">
        <h1>Pratinjau Lembar Surat Pengantar</h1>
        <div class="aksi-formulir">
          <button type="button" id="tombol-cetak" class="tombol-primer">Cetak Lembar Pengantar</button>
          <a href="index.php" class="tombol-sekunder">Kembali ke Daftar</a>
        </div>
      </div>

      <article class="lembar-surat">
        <div class="kop-surat">
          <p class="kop-baris-1">RUKUN TETANGGA 04 / RUKUN WARGA 02</p>
          <p class="kop-baris-2">KELURAHAN HARJOSARI I, KECAMATAN MEDAN AMPLAS</p>
          <p class="kop-baris-3">Sekretariat: Pos Warga Blok A1, Kota Medan</p>
        </div>

        <div class="judul-surat-cetak">
          <h2>SURAT PENGANTAR WARGA</h2>
          <p class="kode-mono">Nomor: <?= htmlspecialchars((string) $surat['nomor_registrasi'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <p class="pembuka-surat">
          Yang bertanda tangan di bawah ini, Ketua <?= htmlspecialchars((string) $surat['rt_rw'], ENT_QUOTES, 'UTF-8') ?> Kelurahan Harjosari I, menerangkan bahwa warga dengan identitas berikut benar berdomisili di lingkungan kami:
        </p>

        <table class="tabel-identitas-cetak">
          <tbody>
            <tr>
              <th scope="row">Nama Lengkap</th>
              <td><?= htmlspecialchars((string) $surat['nama_pemohon'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
              <th scope="row">NIK</th>
              <td class="kode-mono"><?= htmlspecialchars((string) $surat['nik_pemohon'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
              <th scope="row">Alamat Rumah</th>
              <td><?= htmlspecialchars((string) $surat['alamat_blok'], ENT_QUOTES, 'UTF-8') ?>, <?= htmlspecialchars((string) $surat['rt_rw'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
              <th scope="row">Jenis Layanan</th>
              <td><?= htmlspecialchars($pola['nama_layanan'] . ' (' . $pola['kode'] . ')', ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
              <th scope="row">Keperluan</th>
              <td><?= htmlspecialchars((string) $surat['keperluan'], ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
              <th scope="row">Masa Berlaku</th>
              <td><?= (int) $pola['masa_berlaku_hari'] ?> hari sejak <?= htmlspecialchars((string) $surat['tanggal_pengajuan'], ENT_QUOTES, 'UTF-8') ?> (hingga <?= htmlspecialchars($berlakuSampai, ENT_QUOTES, 'UTF-8') ?>)</td>
            </tr>
          </tbody>
        </table>

        <div class="kotak-syarat-cetak">
          <h3>Checklist Berkas Pendukung (<?= htmlspecialchars($pola['kategori_ringkas'], ENT_QUOTES, 'UTF-8') ?>)</h3>
          <ul>
            <?php foreach ($pola['berkas_syarat'] as $item): ?>
              <li><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
          </ul>
          <p class="arahan-cetak">Arahan tindak lanjut: <?= htmlspecialchars($pola['arahan_tindak_lanjut'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <div class="blok-tanda-tangan">
          <div class="kolom-ttd">
            <p>Medan, <?= htmlspecialchars((string) $surat['tanggal_pengajuan'], ENT_QUOTES, 'UTF-8') ?></p>
            <p>Ketua <?= htmlspecialchars((string) $surat['rt_rw'], ENT_QUOTES, 'UTF-8') ?></p>
            <div class="ruang-ttd"></div>
            <p>(........................................)</p>
          </div>
        </div>
      </article>
    <?php endif; ?>
  </main>

  <footer class="kaki-halaman tanpa-cetak">
    <div class="wadah">
      <p>SI Surat Pengantar RT 04 / RW 02. Dikembangkan untuk pelayanan administrasi warga tingkat lingkungan.</p>
    </div>
  </footer>

  <script src="assets/js/surat.js" defer></script>
</body>
</html>
