<?php
declare(strict_types=1);
// Logika fitur Absensi (branch: feature-absensi)

/** Peserta terdaftar pada satu jadwal beserta status absensinya (jika sudah ada). */
function peserta_jadwal(PDO $pdo, int $jadwalId): array
{
    $st = $pdo->prepare('SELECT d.id AS pendaftaran_id, p.id AS peserta_id, p.nama, a.status, a.catatan
                         FROM pendaftaran d
                         JOIN peserta p ON p.id = d.peserta_id
                         LEFT JOIN absensi a ON a.pendaftaran_id = d.id
                         WHERE d.jadwal_id = :j ORDER BY p.nama');
    $st->execute([':j' => $jadwalId]);
    return $st->fetchAll();
}
