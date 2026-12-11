<?php
declare(strict_types=1);
// Logika fitur Jadwal + validasi bentrok (branch: feature-jadwal)

/**
 * Cari sesi lain milik peserta yang waktunya tumpang-tindih.
 * Dua sesi bentrok jika tanggal sama DAN mulai_baru < selesai_lama DAN selesai_baru > mulai_lama.
 * (Sesi yang hanya "bersentuhan", mis. selesai 11:00 dan mulai 11:00, TIDAK dianggap bentrok.)
 */
function find_conflict(PDO $pdo, int $pesertaId, string $tanggal, string $mulai, string $selesai, ?int $excludeJadwalId = null): ?array
{
    $sql = 'SELECT j.id, pl.nama_pelatihan, j.tanggal, j.jam_mulai, j.jam_selesai
            FROM pendaftaran d
            JOIN jadwal j ON j.id = d.jadwal_id
            JOIN pelatihan pl ON pl.id = j.pelatihan_id
            WHERE d.peserta_id = :pid AND j.tanggal = :tgl
              AND j.jam_mulai < :selesai AND j.jam_selesai > :mulai';
    $p = [':pid' => $pesertaId, ':tgl' => $tanggal, ':selesai' => norm_time($selesai), ':mulai' => norm_time($mulai)];
    if ($excludeJadwalId !== null) {
        $sql .= ' AND j.id <> :ex';
        $p[':ex'] = $excludeJadwalId;
    }
    $st = $pdo->prepare($sql . ' LIMIT 1');
    $st->execute($p);
    return $st->fetch() ?: null;
}

function conflict_message(string $namaPeserta, array $c): string
{
    return sprintf('Jadwal bentrok! %s sudah terdaftar pada sesi "%s" tanggal %s pukul %s–%s.',
        $namaPeserta, $c['nama_pelatihan'], tgl_indo($c['tanggal']), jam($c['jam_mulai']), jam($c['jam_selesai']));
}

/** @return array{0: array, 1: array} [data, errors] */
function validate_jadwal(PDO $pdo, array $in): array
{
    $d = [
        'pelatihan_id' => (int)($in['pelatihan_id'] ?? 0),
        'tanggal'      => trim((string)($in['tanggal'] ?? '')),
        'jam_mulai'    => trim((string)($in['jam_mulai'] ?? '')),
        'jam_selesai'  => trim((string)($in['jam_selesai'] ?? '')),
        'instruktur'   => trim((string)($in['instruktur'] ?? '')),
        'ruang'        => trim((string)($in['ruang'] ?? '')),
    ];
    $e = [];
    $st = $pdo->prepare('SELECT COUNT(*) FROM pelatihan WHERE id = :id');
    $st->execute([':id' => $d['pelatihan_id']]);
    if ((int)$st->fetchColumn() === 0) { $e['pelatihan_id'] = 'Pilih pelatihan yang valid.'; }
    if (!valid_date($d['tanggal'])) { $e['tanggal'] = 'Tanggal tidak valid.'; }
    if (!valid_time($d['jam_mulai'])) { $e['jam_mulai'] = 'Jam mulai tidak valid.'; }
    if (!valid_time($d['jam_selesai'])) { $e['jam_selesai'] = 'Jam selesai tidak valid.'; }
    if (!isset($e['jam_mulai']) && !isset($e['jam_selesai'])
        && norm_time($d['jam_selesai']) <= norm_time($d['jam_mulai'])) {
        $e['jam_selesai'] = 'Jam selesai harus lebih besar dari jam mulai.';
    }
    if ($d['instruktur'] === '' || mb_strlen($d['instruktur']) > 100) { $e['instruktur'] = 'Instruktur wajib diisi (maks. 100 karakter).'; }
    if (mb_strlen($d['ruang']) > 60) { $e['ruang'] = 'Ruang maksimal 60 karakter.'; }
    return [$d, $e];
}

function all_pelatihan(PDO $pdo): array
{
    return $pdo->query('SELECT id, nama_pelatihan FROM pelatihan ORDER BY nama_pelatihan')->fetchAll();
}
