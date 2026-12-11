<?php
require __DIR__ . '/../includes/bootstrap.php';
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM peserta WHERE id = :id');
$st->execute([':id' => $id]);
$row = $st->fetch();
if (!$row) { flash_set('danger', 'Peserta tidak ditemukan.'); redirect('peserta/index.php'); }

$data = ['nama' => $row['nama'], 'email' => $row['email'], 'telepon' => $row['telepon'], 'alamat' => (string)$row['alamat']];
$errors = [];
if (is_post()) {
    csrf_check();
    [$data, $errors] = validate_peserta($pdo, $_POST, $id);
    if (!$errors) {
        $up = $pdo->prepare('UPDATE peserta SET nama=:nama, email=:email, telepon=:telepon, alamat=:alamat WHERE id=:id');
        $up->execute([':nama' => $data['nama'], ':email' => $data['email'], ':telepon' => $data['telepon'], ':alamat' => $data['alamat'] ?: null, ':id' => $id]);
        flash_set('success', 'Data peserta berhasil diperbarui.');
        redirect('peserta/index.php');
    }
}
$pageTitle = 'Edit Peserta'; $active = 'peserta'; $submitLabel = 'Simpan Perubahan';
require __DIR__ . '/../includes/header.php';
require __DIR__ . '/_form.php';
require __DIR__ . '/../includes/footer.php';
