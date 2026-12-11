<?php
require __DIR__ . '/../includes/bootstrap.php';
if (!is_post()) { redirect('jadwal/index.php'); }
csrf_check();
$st = db()->prepare('DELETE FROM jadwal WHERE id = :id');
$st->execute([':id' => (int)($_POST['id'] ?? 0)]);
flash_set($st->rowCount() ? 'success' : 'danger', $st->rowCount() ? 'Jadwal berhasil dihapus.' : 'Jadwal tidak ditemukan.');
redirect('jadwal/index.php');
