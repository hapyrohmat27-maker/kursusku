<?php
require __DIR__ . '/../includes/bootstrap.php';
$pdo = db();
$data = ['pelatihan_id' => 0, 'tanggal' => '', 'jam_mulai' => '', 'jam_selesai' => '', 'instruktur' => '', 'ruang' => ''];
$errors = [];
if (is_post()) {
    csrf_check();
    [$data, $errors] = validate_jadwal($pdo, $_POST);
    if (!$errors) {
        $st = $pdo->prepare('INSERT INTO jadwal (pelatihan_id, tanggal, jam_mulai, jam_selesai, instruktur, ruang)
                             VALUES (:p, :t, :m, :s, :i, :r)');
        $st->execute([':p' => $data['pelatihan_id'], ':t' => $data['tanggal'], ':m' => norm_time($data['jam_mulai']),
                      ':s' => norm_time($data['jam_selesai']), ':i' => $data['instruktur'], ':r' => $data['ruang'] ?: null]);
        flash_set('success', 'Jadwal berhasil ditambahkan. Daftarkan peserta melalui tombol "Kelola peserta".');
        redirect('jadwal/index.php');
    }
}
$pelatihanList = all_pelatihan($pdo);
$pageTitle = 'Tambah Jadwal'; $active = 'jadwal'; $submitLabel = 'Simpan';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../includes/footer.php';
