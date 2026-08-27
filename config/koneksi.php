<?php

declare(strict_types=1);

function ambilKoneksiDb(): ?PDO
{
    static $pdo = null;
    static $sudahDicoba = false;

    if ($sudahDicoba) {
        return $pdo;
    }
    $sudahDicoba = true;

    $host = getenv('SURAT_DB_HOST') ?: '127.0.0.1';
    $db = getenv('SURAT_DB_NAME') ?: 'db_surat_rt';
    $user = getenv('SURAT_DB_USER') ?: 'root';
    $pass = getenv('SURAT_DB_PASS') ?: '';

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $db);

    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        $pdo = null;
    }

    return $pdo;
}
