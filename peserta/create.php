<?php
require __DIR__ . '/../includes/bootstrap.php';
$pdo = db();
$data = ['nama' => '', 'email' => '', 'telepon' => '', 'alamat' => ''];
$errors = [];
if (is_post()) {
    csrf_check();
    [$data, $errors] = validate_peserta($pdo, $_POST);
    if (!$errors) {
        $st = $pdo->prepare('INSERT INTO peserta (nama, email, telepon, alamat) VALUES (:nama, :email, :telepon, :alamat)');
        $st->execute([':nama' => $data['nama'], ':email' => $data['email'], ':telepon' => $data['telepon'], ':alamat' => $data['alamat'] ?: null]);
        flash_set('success', 'Peserta berhasil ditambahkan.');
        redirect('peserta/index.php');
    }
}
$pageTitle = 'Tambah Peserta'; $active = 'peserta'; $submitLabel = 'Simpan';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../includes/footer.php';
