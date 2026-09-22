<?php

declare(strict_types=1);

function terjemahkanKodeSurat(string $kodeJenis): array
{
    $kode = strtoupper(trim($kodeJenis));

    $kamusLayanan = [
        'DOM' => [
            'kode' => 'DOM',
            'nama_layanan' => 'Surat Keterangan Domisili',
            'kategori_ringkas' => 'Kependudukan',
            'masa_berlaku_hari' => 30,
            'berkas_syarat' => [
                'Fotokopi KTP pemohon',
                'Fotokopi Kartu Keluarga',
                'Surat pindah atau bukti sewa rumah bagi warga kontrak',
            ],
            'arahan_tindak_lanjut' => 'Bawa ke kantor kelurahan untuk penerbitan surat domisili resmi.',
        ],
        'SKU' => [
            'kode' => 'SKU',
            'nama_layanan' => 'Surat Keterangan Usaha',
            'kategori_ringkas' => 'Ekonomi Warga',
            'masa_berlaku_hari' => 90,
            'berkas_syarat' => [
                'Fotokopi KTP pemilik usaha',
                'Fotokopi Kartu Keluarga',
                'Foto tampak depan tempat usaha di lingkungan RT',
            ],
            'arahan_tindak_lanjut' => 'Lanjutkan pengesahan ke bagian ekonomi kelurahan atau bank penyalur mikro.',
        ],
        'KTM' => [
            'kode' => 'KTM',
            'nama_layanan' => 'Surat Keterangan Tidak Mampu',
            'kategori_ringkas' => 'Sosial dan Bantuan',
            'masa_berlaku_hari' => 14,
            'berkas_syarat' => [
                'Fotokopi KTP dan Kartu Keluarga',
                'Surat pengantar dari kepala keluarga',
                'Bukti keperluan sekolah atau layanan kesehatan',
            ],
            'arahan_tindak_lanjut' => 'Perlu verifikasi lapangan oleh sekretaris RT sebelum ditandatangani ketua.',
        ],
        'SKK' => [
            'kode' => 'SKK',
            'nama_layanan' => 'Surat Pengantar Kelahiran / Kependudukan',
            'kategori_ringkas' => 'Catatan Sipil',
            'masa_berlaku_hari' => 30,
            'berkas_syarat' => [
                'Surat keterangan lahir dari bidan atau rumah sakit',
                'Fotokopi KTP kedua orang tua',
                'Fotokopi Kartu Keluarga dan buku nikah',
            ],
            'arahan_tindak_lanjut' => 'Serahkan ke loket Dukcapil kecamatan atau kelurahan maksimal 60 hari sejak lahir.',
        ],
    ];

    if (isset($kamusLayanan[$kode])) {
        return $kamusLayanan[$kode];
    }

    return [
        'kode' => $kode !== '' ? $kode : 'UMM',
        'nama_layanan' => 'Surat Pengantar Umum',
        'kategori_ringkas' => 'Administrasi Umum',
        'masa_berlaku_hari' => 14,
        'berkas_syarat' => [
            'Fotokopi KTP pemohon',
            'Fotokopi Kartu Keluarga',
        ],
        'arahan_tindak_lanjut' => 'Konsultasikan tujuan surat dengan pengurus RT.',
    ];
}

function hitungTanggalKedaluwarsa(string $tanggalPengajuan, int $masaBerlakuHari): string
{
    $waktu = strtotime($tanggalPengajuan);
    if ($waktu === false) {
        return '-';
    }

    return date('Y-m-d', strtotime('+' . $masaBerlakuHari . ' days', $waktu));
}

function daftarSemuaPolaSurat(): array
{
    $hasil = [];
    foreach (['DOM', 'SKU', 'KTM', 'SKK'] as $kode) {
        $hasil[$kode] = terjemahkanKodeSurat($kode);
    }
    return $hasil;
}
