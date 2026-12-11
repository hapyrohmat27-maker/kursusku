<?php
declare(strict_types=1);

/** Koneksi PDO (singleton). Kredensial dibaca dari config/database.php. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $file = __DIR__ . '/../config/database.php';
    if (!is_file($file)) {
        exit('File config/database.php belum ada. Salin dari config/database.example.php.');
    }
    $c = require $file;
    $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['dbname']};charset={$c['charset']}";
    try {
        $pdo = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        exit('Koneksi database gagal. Pastikan MySQL aktif, database "kursusku" sudah diimpor, dan config/database.php benar.');
    }
    return $pdo;
}
