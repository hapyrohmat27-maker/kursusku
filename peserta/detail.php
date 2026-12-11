<?php
require __DIR__ . '/../includes/bootstrap.php';
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM peserta WHERE id = :id');
$st->execute([':id' => $id]);
$p = $st->fetch();
if (!$p) { flash_set('danger', 'Peserta tidak ditemukan.'); redirect('peserta/index.php'); }

$st = $pdo->prepare('SELECT j.id, pl.nama_pelatihan, j.tanggal, j.jam_mulai, j.jam_selesai, j.instruktur, a.status
    FROM pendaftaran d JOIN jadwal j ON j.id = d.jadwal_id JOIN pelatihan pl ON pl.id = j.pelatihan_id
    LEFT JOIN absensi a ON a.pendaftaran_id = d.id
    WHERE d.peserta_id = :id ORDER BY j.tanggal DESC, j.jam_mulai');
$st->execute([':id' => $id]);
$sesi = $st->fetchAll();
$rekap = array_fill_keys(STATUS_ABSENSI, 0);
foreach ($sesi as $s) { if ($s['status']) { $rekap[$s['status']]++; } }

$pageTitle = 'Detail Peserta'; $active = 'peserta';
require __DIR__ . '/../includes/header.php';
?>
<div class="row g-3">
  <div class="col-lg-4">
    <div class="card"><div class="card-header">Profil</div><div class="card-body">
      <h5 class="mb-1"><?= e($p['nama']) ?></h5>
      <p class="text-muted small">Terdaftar sejak <?= tgl_indo($p['tanggal_daftar']) ?></p>
      <dl class="mb-3">
        <dt>Email</dt><dd><?= e($p['email']) ?></dd>
        <dt>Telepon</dt><dd><?= e($p['telepon']) ?></dd>
        <dt>Alamat</dt><dd><?= e($p['alamat'] ?: '-') ?></dd>
      </dl>
      <div class="d-flex gap-2 flex-wrap mb-3">
        <?php foreach ($rekap as $s => $n): ?><?= status_badge($s) ?> <span class="me-2"><?= $n ?></span><?php endforeach; ?>
      </div>
      <a class="btn btn-primary btn-sm" href="<?= url('peserta/edit.php?id=' . $p['id']) ?>"><i class="bi bi-pencil"></i> Edit</a>
      <a class="btn btn-light btn-sm" href="<?= url('peserta/index.php') ?>">Kembali</a>
    </div></div>
  </div>
  <div class="col-lg-8">
    <div class="card"><div class="card-header">Sesi yang Diikuti</div>
    <div class="table-responsive"><table class="table mb-0">
      <thead><tr><th>Pelatihan</th><th>Tanggal</th><th>Jam</th><th>Absensi</th></tr></thead>
      <tbody>
      <?php foreach ($sesi as $s): ?>
        <tr><td><?= e($s['nama_pelatihan']) ?><div class="small text-muted"><?= e($s['instruktur']) ?></div></td>
        <td><?= tgl_indo($s['tanggal']) ?></td><td><?= jam($s['jam_mulai']) ?>–<?= jam($s['jam_selesai']) ?></td>
        <td><?= $s['status'] ? status_badge($s['status']) : '<span class="text-muted small">Belum dicatat</span>' ?></td></tr>
      <?php endforeach; if (!$sesi): ?>
        <tr><td colspan="4" class="text-center text-muted py-4">Peserta belum terdaftar di sesi manapun.</td></tr>
      <?php endif; ?>
      </tbody></table></div></div>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
