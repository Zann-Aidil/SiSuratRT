<?php

declare(strict_types=1);

require_once __DIR__ . '/config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$aksi = trim($_POST['aksi'] ?? 'ubah_status');
$statusBaru = trim($_POST['status_surat'] ?? '');
$catatanKetua = trim($_POST['catatan_ketua'] ?? '');

$statusDiizinkan = ['Menunggu', 'Disetujui', 'Selesai', 'Ditolak'];

if (!$id || $id <= 0) {
    header('Location: index.php?pesan=id_tidak_valid');
    exit;
}

$pdo = ambilKoneksiDb();
if ($pdo === null) {
    header('Location: index.php?pesan=db_offline');
    exit;
}

try {
    if ($aksi === 'hapus') {
        $stmt = $pdo->prepare('DELETE FROM permohonan_surat WHERE id = :id');
        $stmt->execute([':id' => $id]);
        header('Location: index.php?pesan=terhapus');
        exit;
    }

    if (!in_array($statusBaru, $statusDiizinkan, true)) {
        header('Location: index.php?pesan=status_tidak_valid');
        exit;
    }

    $stmt = $pdo->prepare(
        'UPDATE permohonan_surat SET status_surat = :status, catatan_ketua = :catatan WHERE id = :id'
    );
    $stmt->execute([
        ':status' => $statusBaru,
        ':catatan' => $catatanKetua !== '' ? mb_substr($catatanKetua, 0, 200) : null,
        ':id' => $id,
    ]);

    header('Location: index.php?pesan=diperbarui');
    exit;
} catch (PDOException $e) {
    header('Location: index.php?pesan=gagal_simpan');
    exit;
}
