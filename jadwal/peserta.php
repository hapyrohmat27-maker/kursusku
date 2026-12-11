<?php
require __DIR__ . '/../includes/bootstrap.php';
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT j.*, pl.nama_pelatihan FROM jadwal j JOIN pelatihan pl ON pl.id = j.pelatihan_id WHERE j.id = :id');
$st->execute([':id' => $id]);
$j = $st->fetch();
if (!$j) { flash_set('danger', 'Jadwal tidak ditemukan.'); redirect('jadwal/index.php'); }

if (is_post()) {
    csrf_check();
    if (post('aksi') === 'hapus') {
        $pdo->prepare('DELETE FROM pendaftaran WHERE id = :d AND jadwal_id = :j')->execute([':d' => (int)post('pendaftaran_id'), ':j' => $id]);
        flash_set('success', 'Peserta dikeluarkan dari sesi.');
        redirect('jadwal/peserta.php?id=' . $id);
    }

    // Tambah peserta: VALIDASI BENTROK DI SERVER
    $pid = (int)post('peserta_id');
    try {
        $pdo->beginTransaction();
        // Kunci baris peserta agar dua pendaftaran bersamaan tidak lolos bersamaan.
        $q = $pdo->prepare('SELECT id, nama FROM peserta WHERE id = :id FOR UPDATE');
        $q->execute([':id' => $pid]);
        $peserta = $q->fetch();
        if (!$peserta) {
            $pdo->rollBack();
            flash_set('danger', 'Peserta tidak valid.');
        } else {
            $dup = $pdo->prepare('SELECT COUNT(*) FROM pendaftaran WHERE peserta_id = :p AND jadwal_id = :j');
            $dup->execute([':p' => $pid, ':j' => $id]);
            if ((int)$dup->fetchColumn() > 0) {
                $pdo->rollBack();
                flash_set('warning', $peserta['nama'] . ' sudah terdaftar pada sesi ini.');
            } elseif ($c = find_conflict($pdo, $pid, $j['tanggal'], $j['jam_mulai'], $j['jam_selesai'], $id)) {
                $pdo->rollBack();
                flash_set('danger', conflict_message($peserta['nama'], $c));
            } else {
                $pdo->prepare('INSERT INTO pendaftaran (peserta_id, jadwal_id) VALUES (:p, :j)')->execute([':p' => $pid, ':j' => $id]);
                $pdo->commit();
                flash_set('success', $peserta['nama'] . ' berhasil didaftarkan.');
            }
        }
    } catch (PDOException $ex) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        flash_set('danger', 'Terjadi kesalahan database saat mendaftarkan peserta.');
    }
    redirect('jadwal/peserta.php?id=' . $id);
}

$terdaftar = peserta_jadwal($pdo, $id);
$sq = $pdo->prepare('SELECT id, nama FROM peserta WHERE id NOT IN (SELECT peserta_id FROM pendaftaran WHERE jadwal_id = :j) ORDER BY nama');
$sq->execute([':j' => $id]);
$tersedia = $sq->fetchAll();

$pageTitle = 'Peserta Sesi'; $active = 'jadwal';
require __DIR__ . '/../includes/header.php';
?>
<div class="card mb-3"><div class="card-body">
  <h5 class="mb-1"><?= e($j['nama_pelatihan']) ?></h5>
  <div class="text-muted"><i class="bi bi-calendar-event"></i> <?= tgl_indo($j['tanggal']) ?> &nbsp;
    <i class="bi bi-clock"></i> <?= jam($j['jam_mulai']) ?>–<?= jam($j['jam_selesai']) ?> &nbsp;
    <i class="bi bi-person-badge"></i> <?= e($j['instruktur']) ?></div>
</div></div>
<div class="row g-3">
  <div class="col-lg-4">
    <div class="card"><div class="card-header">Daftarkan Peserta</div><div class="card-body">
      <form method="post">
        <?= csrf_field() ?>
        <select class="form-select mb-3" name="peserta_id" required>
          <option value="">-- Pilih peserta --</option>
          <?php foreach ($tersedia as $p): ?><option value="<?= $p['id'] ?>"><?= e($p['nama']) ?></option><?php endforeach; ?>
        </select>
        <button class="btn btn-primary w-100"><i class="bi bi-person-plus"></i> Daftarkan</button>
      </form>
      <p class="small text-muted mt-3 mb-0">Sistem menolak pendaftaran jika peserta sudah mengikuti sesi lain yang waktunya tumpang-tindih pada tanggal yang sama.</p>
    </div></div>
  </div>
  <div class="col-lg-8">
    <div class="card"><div class="card-header">Peserta Terdaftar (<?= count($terdaftar) ?>)</div>
    <div class="table-responsive"><table class="table mb-0">
      <thead><tr><th>Nama</th><th>Absensi</th><th class="text-end">Aksi</th></tr></thead><tbody>
      <?php foreach ($terdaftar as $t): ?>
        <tr><td><?= e($t['nama']) ?></td>
        <td><?= $t['status'] ? status_badge($t['status']) : '<span class="text-muted small">Belum dicatat</span>' ?></td>
        <td class="text-end"><form class="d-inline" method="post" data-confirm="Keluarkan peserta dari sesi ini?">
          <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="pendaftaran_id" value="<?= $t['pendaftaran_id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i></button></form></td></tr>
      <?php endforeach; if (!$terdaftar): ?><tr><td colspan="3" class="text-center text-muted py-4">Belum ada peserta.</td></tr><?php endif; ?>
      </tbody></table></div></div>
    <a class="btn btn-light mt-3" href="<?= url('jadwal/index.php') ?>">Kembali</a>
    <a class="btn btn-success mt-3" href="<?= url('absensi/catat.php?jadwal_id=' . $id) ?>"><i class="bi bi-clipboard-check"></i> Catat Absensi</a>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
