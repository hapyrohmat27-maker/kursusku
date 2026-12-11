<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_post()) { redirect('peserta/index.php'); }
csrf_check();
$st = db()->prepare('DELETE FROM peserta WHERE id = :id');
$st->execute([':id' => (int)($_POST['id'] ?? 0)]);
flash_set($st->rowCount() ? 'success' : 'danger', $st->rowCount() ? 'Peserta berhasil dihapus.' : 'Peserta tidak ditemukan.');
redirect('peserta/index.php');
