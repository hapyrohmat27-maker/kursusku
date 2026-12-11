<?php
declare(strict_types=1);
// Logika fitur Peserta (branch: feature-peserta)

/** @return array{0: array, 1: array} [data, errors] */
function validate_peserta(PDO $pdo, array $in, ?int $id = null): array
{
    $d = [
        'nama'    => trim((string)($in['nama'] ?? '')),
        'email'   => trim((string)($in['email'] ?? '')),
        'telepon' => trim((string)($in['telepon'] ?? '')),
        'alamat'  => trim((string)($in['alamat'] ?? '')),
    ];
    $e = [];
    if ($d['nama'] === '' || mb_strlen($d['nama']) > 100) { $e['nama'] = 'Nama wajib diisi (maks. 100 karakter).'; }
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 120) {
        $e['email'] = 'Format email tidak valid.';
    } else {
        $st = $pdo->prepare('SELECT COUNT(*) FROM peserta WHERE email = :email AND id <> :id');
        $st->execute([':email' => $d['email'], ':id' => $id ?? 0]);
        if ((int)$st->fetchColumn() > 0) { $e['email'] = 'Email sudah digunakan peserta lain.'; }
    }
    if (!preg_match('/^[0-9+\-\s]{8,20}$/', $d['telepon'])) { $e['telepon'] = 'Telepon 8-20 karakter (angka, +, -, spasi).'; }
    if (mb_strlen($d['alamat']) > 255) { $e['alamat'] = 'Alamat maksimal 255 karakter.'; }
    return [$d, $e];
}
