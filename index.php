<?php

declare(strict_types=1);

require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/includes/pola_kode_surat.php';

$kataKunci = trim($_GET['cari'] ?? '');
$filterStatus = trim($_GET['status'] ?? '');
$filterKode = strtoupper(trim($_GET['kode'] ?? ''));
$pesanKode = trim($_GET['pesan'] ?? '');

$petaPesan = [
    'diperbarui' => ['jenis' => 'sukses', 'teks' => 'Status permohonan surat dan catatan ketua RT berhasil diperbarui.'],
    'terhapus' => ['jenis' => 'sukses', 'teks' => 'Catatan permohonan surat telah dihapus dari buku registrasi.'],
    'id_tidak_valid' => ['jenis' => 'galat', 'teks' => 'ID permohonan tidak valid.'],
    'status_tidak_valid' => ['jenis' => 'galat', 'teks' => 'Pilihan status surat tidak dikenali.'],
    'db_offline' => ['jenis' => 'galat', 'teks' => 'Koneksi database MySQL belum aktif.'],
    'gagal_simpan' => ['jenis' => 'galat', 'teks' => 'Terjadi galat saat memperbarui data di database.'],
];

$pdo = ambilKoneksiDb();
$dbTersambung = $pdo !== null;
$daftarSurat = [];
$ringkasan = [
    'total' => 0,
    'menunggu' => 0,
    'selesai' => 0,
];
$galatQuery = '';

if ($dbTersambung) {
    try {
        $sql = 'SELECT * FROM permohonan_surat WHERE 1=1';
        $params = [];

        if ($kataKunci !== '') {
            $sql .= ' AND (nama_pemohon LIKE :cari_nama OR nik_pemohon LIKE :cari_nik OR nomor_registrasi LIKE :cari_nomor)';
            $like = '%' . $kataKunci . '%';
            $params[':cari_nama'] = $like;
            $params[':cari_nik'] = $like;
            $params[':cari_nomor'] = $like;
        }

        if ($filterStatus !== '' && in_array($filterStatus, ['Menunggu', 'Disetujui', 'Selesai', 'Ditolak'], true)) {
            $sql .= ' AND status_surat = :status';
            $params[':status'] = $filterStatus;
        }

        if ($filterKode !== '' && in_array($filterKode, ['DOM', 'SKU', 'KTM', 'SKK'], true)) {
            $sql .= ' AND kode_jenis = :kode';
            $params[':kode'] = $filterKode;
        }

        $sql .= ' ORDER BY tanggal_pengajuan DESC, id DESC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $daftarSurat = $stmt->fetchAll();

        $semuaBaris = $pdo->query('SELECT status_surat FROM permohonan_surat')->fetchAll();
        $ringkasan['total'] = count($semuaBaris);
        foreach ($semuaBaris as $baris) {
            if ($baris['status_surat'] === 'Menunggu') {
                $ringkasan['menunggu']++;
            } elseif (in_array($baris['status_surat'], ['Disetujui', 'Selesai'], true)) {
                $ringkasan['selesai']++;
            }
        }
    } catch (PDOException $e) {
        $galatQuery = 'Tabel permohonan_surat belum tersedia. Impor berkas database/skema_surat_rt.sql terlebih dahulu.';
    }
}

$daftarPola = daftarSemuaPolaSurat();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buku Registrasi Surat Pengantar | SI Surat RT 04</title>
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
          <li><a href="index.php" aria-current="page">Buku Registrasi</a></li>
          <li><a href="ajukan_surat.php">Ajukan Surat</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="wadah konten-utama">
    <section class="kepala-seksi baris-judul-aksi">
      <div>
        <h1>Buku Registrasi Pelayanan Surat RT</h1>
        <p>Pantau pengajuan surat pengantar warga, verifikasi kelengkapan berkas, dan cetak lembar pengantar resmi.</p>
      </div>
      <a href="ajukan_surat.php" class="tombol-primer">Catat Pengajuan Baru</a>
    </section>

    <?php if ($pesanKode !== '' && isset($petaPesan[$pesanKode])): ?>
      <?php $info = $petaPesan[$pesanKode]; ?>
      <div class="kotak-pesan <?= $info['jenis'] === 'sukses' ? 'pesan-sukses' : 'pesan-galat' ?>" role="status">
        <p><?= htmlspecialchars($info['teks'], ENT_QUOTES, 'UTF-8') ?></p>
      </div>
    <?php endif; ?>

    <?php if (!$dbTersambung): ?>
      <section class="kotak-pesan pesan-galat" role="alert" aria-live="polite">
        <h2>Database MySQL Belum Terhubung</h2>
        <p>Aplikasi belum dapat membaca tabel <code>permohonan_surat</code>. Pastikan MySQL berjalan, impor <code>database/skema_surat_rt.sql</code>, lalu muat ulang halaman ini.</p>
      </section>
    <?php elseif ($galatQuery !== ''): ?>
      <section class="kotak-pesan pesan-galat" role="alert">
        <h2>Skema Tabel Belum Siap</h2>
        <p><?= htmlspecialchars($galatQuery, ENT_QUOTES, 'UTF-8') ?></p>
      </section>
    <?php else: ?>
      <section class="pita-ringkasan" aria-label="Ringkasan registrasi surat">
        <article class="kartu-angka">
          <p class="label-angka">Total Permohonan Tercatat</p>
          <p class="nilai-angka"><?= $ringkasan['total'] ?></p>
        </article>
        <article class="kartu-angka kartu-tunggu">
          <p class="label-angka">Menunggu Verifikasi Ketua RT</p>
          <p class="nilai-angka"><?= $ringkasan['menunggu'] ?></p>
        </article>
        <article class="kartu-angka">
          <p class="label-angka">Disetujui dan Selesai</p>
          <p class="nilai-angka"><?= $ringkasan['selesai'] ?></p>
        </article>
      </section>

      <section class="kartu-filter" aria-label="Saring registrasi surat">
        <form method="get" action="index.php" class="formulir-filter">
          <div class="grup-isian">
            <label for="cari">Cari Nama, NIK, atau Nomor Surat</label>
            <input
              type="search"
              id="cari"
              name="cari"
              value="<?= htmlspecialchars($kataKunci, ENT_QUOTES, 'UTF-8') ?>"
              placeholder="Contoh: Hendra atau DOM"
            >
          </div>
          <div class="grup-isian">
            <label for="kode">Jenis Layanan</label>
            <select id="kode" name="kode">
              <option value="">Semua Kode Layanan</option>
              <?php foreach ($daftarPola as $kode => $detail): ?>
                <option value="<?= $kode ?>" <?= $filterKode === $kode ? 'selected' : '' ?>>
                  <?= htmlspecialchars($kode . ' : ' . $detail['nama_layanan'], ENT_QUOTES, 'UTF-8') ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="grup-isian">
            <label for="status">Status Berkas</label>
            <select id="status" name="status">
              <option value="">Semua Status</option>
              <?php foreach (['Menunggu', 'Disetujui', 'Selesai', 'Ditolak'] as $st): ?>
                <option value="<?= $st ?>" <?= $filterStatus === $st ? 'selected' : '' ?>>
                  <?= $st ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="aksi-filter">
            <button type="submit" class="tombol-primer">Terapkan Saringan</button>
            <?php if ($kataKunci !== '' || $filterStatus !== '' || $filterKode !== ''): ?>
              <a href="index.php" class="tombol-sekunder">Reset</a>
            <?php endif; ?>
          </div>
        </form>
      </section>

      <section class="kartu-tabel" aria-label="Daftar permohonan surat">
        <?php if (empty($daftarSurat)): ?>
          <div class="keadaan-kosong">
            <h2>Belum Ada Data Permohonan Surat</h2>
            <p>Tidak ditemukan permohonan surat yang sesuai dengan kriteria pencarian saat ini.</p>
            <a href="ajukan_surat.php" class="tombol-primer">Buat Permohonan Pertama</a>
          </div>
        <?php else: ?>
          <div class="pembungkus-tabel">
            <table>
              <thead>
                <tr>
                  <th scope="col">Nomor & Tanggal</th>
                  <th scope="col">Pemohon</th>
                  <th scope="col">Terjemahan Layanan</th>
                  <th scope="col">Keperluan & Berkas</th>
                  <th scope="col">Status & Tindakan</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($daftarSurat as $row): ?>
                  <?php
                    $pola = terjemahkanKodeSurat((string) $row['kode_jenis']);
                    $kedaluwarsa = hitungTanggalKedaluwarsa((string) $row['tanggal_pengajuan'], (int) $pola['masa_berlaku_hari']);
                    $kelasStatus = match ($row['status_surat']) {
                        'Selesai' => 'lencana-selesai',
                        'Disetujui' => 'lencana-setuju',
                        'Ditolak' => 'lencana-tolak',
                        default => 'lencana-tunggu',
                    };
                  ?>
                  <tr>
                    <td>
                      <p class="kode-mono nomor-reg"><?= htmlspecialchars((string) $row['nomor_registrasi'], ENT_QUOTES, 'UTF-8') ?></p>
                      <p class="teks-redup">Diajukan: <?= htmlspecialchars((string) $row['tanggal_pengajuan'], ENT_QUOTES, 'UTF-8') ?></p>
                      <p class="teks-redup">Berlaku s.d: <?= htmlspecialchars($kedaluwarsa, ENT_QUOTES, 'UTF-8') ?></p>
                    </td>
                    <td>
                      <p class="nama-warga"><?= htmlspecialchars((string) $row['nama_pemohon'], ENT_QUOTES, 'UTF-8') ?></p>
                      <p class="kode-mono teks-redup">NIK: <?= htmlspecialchars((string) $row['nik_pemohon'], ENT_QUOTES, 'UTF-8') ?></p>
                      <p class="teks-redup"><?= htmlspecialchars((string) $row['alamat_blok'], ENT_QUOTES, 'UTF-8') ?></p>
                    </td>
                    <td>
                      <span class="kode-layanan-chip"><?= htmlspecialchars($pola['kode'], ENT_QUOTES, 'UTF-8') ?></span>
                      <p class="nama-layanan"><?= htmlspecialchars($pola['nama_layanan'], ENT_QUOTES, 'UTF-8') ?></p>
                      <p class="teks-redup"><?= htmlspecialchars($pola['kategori_ringkas'], ENT_QUOTES, 'UTF-8') ?> (<?= (int) $pola['masa_berlaku_hari'] ?> hari)</p>
                    </td>
                    <td>
                      <p><?= htmlspecialchars((string) $row['keperluan'], ENT_QUOTES, 'UTF-8') ?></p>
                      <details class="lipatan-syarat">
                        <summary>Lihat <?= count($pola['berkas_syarat']) ?> berkas syarat</summary>
                        <ul>
                          <?php foreach ($pola['berkas_syarat'] as $syarat): ?>
                            <li><?= htmlspecialchars($syarat, ENT_QUOTES, 'UTF-8') ?></li>
                          <?php endforeach; ?>
                        </ul>
                      </details>
                    </td>
                    <td>
                      <span class="lencana-status <?= $kelasStatus ?>">
                        <?= htmlspecialchars((string) $row['status_surat'], ENT_QUOTES, 'UTF-8') ?>
                      </span>
                      <?php if (!empty($row['catatan_ketua'])): ?>
                        <p class="catatan-ketua"><?= htmlspecialchars((string) $row['catatan_ketua'], ENT_QUOTES, 'UTF-8') ?></p>
                      <?php endif; ?>

                      <form method="post" action="ubah_status.php" class="formulir-status-baris">
                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                        <label for="status_<?= (int) $row['id'] ?>" class="sr-only">Ubah status untuk <?= htmlspecialchars((string) $row['nama_pemohon'], ENT_QUOTES, 'UTF-8') ?></label>
                        <select id="status_<?= (int) $row['id'] ?>" name="status_surat">
                          <?php foreach (['Menunggu', 'Disetujui', 'Selesai', 'Ditolak'] as $opsi): ?>
                            <option value="<?= $opsi ?>" <?= $row['status_surat'] === $opsi ? 'selected' : '' ?>>
                              <?= $opsi ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                        <label for="catatan_<?= (int) $row['id'] ?>" class="sr-only">Catatan ketua RT</label>
                        <input
                          type="text"
                          id="catatan_<?= (int) $row['id'] ?>"
                          name="catatan_ketua"
                          value="<?= htmlspecialchars((string) ($row['catatan_ketua'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                          placeholder="Catatan verifikasi"
                        >
                        <div class="baris-tombol-kecil">
                          <button type="submit" name="aksi" value="ubah_status" class="tombol-kecil">Simpan</button>
                          <a href="cetak_pengantar.php?id=<?= (int) $row['id'] ?>" class="tautan-cetak">Cetak</a>
                          <button
                            type="submit"
                            name="aksi"
                            value="hapus"
                            class="tombol-hapus-kecil"
                            data-konfirmasi-hapus="<?= htmlspecialchars((string) $row['nomor_registrasi'], ENT_QUOTES, 'UTF-8') ?>"
                          >Hapus</button>
                        </div>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </section>
    <?php endif; ?>
  </main>

  <footer class="kaki-halaman">
    <div class="wadah">
      <p>SI Surat Pengantar RT 04 / RW 02. Dikembangkan untuk pelayanan administrasi warga tingkat lingkungan.</p>
    </div>
  </footer>

  <script src="assets/js/surat.js" defer></script>
</body>
</html>
