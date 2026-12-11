<?php
// SALIN file ini menjadi config/database.php lalu isi sesuai lingkungan Anda.
// File database.php sudah masuk .gitignore sehingga tidak ikut ter-commit.
return [
    'host'    => getenv('DB_HOST') ?: 'localhost',
    'port'    => (int)(getenv('DB_PORT') ?: 3306),
    'dbname'  => getenv('DB_NAME') ?: 'kursusku',
    'user'    => getenv('DB_USER') ?: 'root',
    'pass'    => getenv('DB_PASS') ?: '',   // default XAMPP: kosong
    'charset' => 'utf8mb4',
];
