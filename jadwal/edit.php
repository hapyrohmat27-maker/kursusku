<?php
require __DIR__ . '/../includes/bootstrap.php';
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM jadwal WHERE id = :id');
$st->execute([':id' => $id]);
$row = $st->fetch();
if (!$row) { flash_set('danger', 'Jadwal tidak ditemukan.'); redirect('jadwal/index.php'); }

$data = $row;
$errors = [];
if (is_post()) {
    csrf_check();
    [$data, $errors] = validate_jadwal($pdo, $_POST);
    if (!$errors) {
        // Validasi bentrok (server-side): peserta yang sudah terdaftar di jadwal ini
        // tidak boleh jadi bentrok setelah waktu diubah.
        $pst = $pdo->prepare('SELECT p.id, p.nama FROM pendaftaran d JOIN peserta p ON p.id = d.peserta_id WHERE d.jadwal_id = :j');
        $pst->execute([':j' => $id]);
        $msgs = [];
        foreach ($pst->fetchAll() as $p) {
            $c = find_conflict($pdo, (int)$p['id'], $data['tanggal'], $data['jam_mulai'], $data['jam_selesai'], $id);
            if ($c) { $msgs[] = conflict_message($p['nama'], $c); }
        }
        if ($msgs) {
            $errors['_bentrok'] = 'Perubahan waktu ditolak. ' . implode(' ', $msgs);
        } else {
            $up = $pdo->prepare('UPDATE jadwal SET pelatihan_id=:p, tanggal=:t, jam_mulai=:m, jam_selesai=:s, instruktur=:i, ruang=:r WHERE id=:id');
            $up->execute([':p' => $data['pelatihan_id'], ':t' => $data['tanggal'], ':m' => norm_time($data['jam_mulai']),
                          ':s' => norm_time($data['jam_selesai']), ':i' => $data['instruktur'], ':r' => $data['ruang'] ?: null, ':id' => $id]);
            flash_set('success', 'Jadwal berhasil diperbarui.');
            redirect('jadwal/index.php');
        }
    }
}
$data['ruang'] = (string)($data['ruang'] ?? '');
$pelatihanList = all_pelatihan($pdo);
$pageTitle = 'Edit Jadwal'; $active = 'jadwal'; $submitLabel = 'Simpan Perubahan';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../includes/footer.php';
