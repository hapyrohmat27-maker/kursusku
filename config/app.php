<?php
// Konfigurasi aplikasi (aman di-commit).
define('APP_NAME', 'KursusKu');
date_default_timezone_set('Asia/Jakarta');

// BASE_URL dideteksi otomatis dari lokasi folder proyek terhadap DocumentRoot,
// sehingga tetap benar walau folder diganti nama atau terekstrak bersarang
// (mis. htdocs/kursusku/kursusku). Isi manual hanya jika deteksi gagal,
// contoh: $manualBaseUrl = '/kursusku';
$manualBaseUrl = '';

if ($manualBaseUrl !== '') {
    $base = '/' . trim($manualBaseUrl, '/');
} else {
    $root = str_replace('\\', '/', (string)realpath(dirname(__DIR__)));
    $doc  = rtrim(str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
    $base = ($doc !== '' && strncasecmp($root, $doc, strlen($doc)) === 0) ? substr($root, strlen($doc)) : '';
}
define('BASE_URL', rtrim($base, '/'));
