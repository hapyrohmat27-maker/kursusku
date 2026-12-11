<?php
require __DIR__ . '/../includes/bootstrap.php';
$pdo = db();
$rows = $pdo->query('SELECT j.*, pl.nama_pelatihan,
    (SELECT COUNT(*) FROM pendaftaran d WHERE d.jadwal_id = j.id) AS jml
    FROM jadwal j JOIN pelatihan pl ON pl.id = j.pelatihan_id
    ORDER BY j.tanggal DESC, j.jam_mulai')->fetchAll();
$pageTitle = 'Jadwal Pelatihan'; $active = 'jadwal';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-actions">
  <div></div>
  <a class="btn btn-primary" href="<?= url('jadwal/create.php') ?>"><i class="bi bi-plus-lg"></i> Tambah Jadwal</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
  <thead><tr><th>Pelatihan</th><th>Tanggal</th><th>Jam</th><th>Instruktur</th><th>Ruang</th><th>Peserta</th><th class="text-end">Aksi</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td class="fw-semibold"><?= e($r['nama_pelatihan']) ?></td>
      <td><?= tgl_indo($r['tanggal']) ?></td>
      <td><?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?></td>
      <td><?= e($r['instruktur']) ?></td>
      <td><?= e($r['ruang'] ?? '-') ?></td>
      <td><span class="badge text-bg-primary"><?= (int)$r['jml'] ?></span></td>
      <td class="table-actions text-end">
        <a class="btn btn-sm btn-outline-primary" title="Kelola peserta" href="<?= url('jadwal/peserta.php?id=' . $r['id']) ?>"><i class="bi bi-person-plus"></i></a>
        <a class="btn btn-sm btn-outline-success" title="Catat absensi" href="<?= url('absensi/catat.php?jadwal_id=' . $r['id']) ?>"><i class="bi bi-clipboard-check"></i></a>
        <a class="btn btn-sm btn-outline-secondary" title="Edit" href="<?= url('jadwal/edit.php?id=' . $r['id']) ?>"><i class="bi bi-pencil"></i></a>
        <form class="d-inline" method="post" action="<?= url('jadwal/delete.php') ?>" data-confirm="Hapus jadwal ini? Pendaftaran dan absensinya ikut terhapus.">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
  <?php endforeach; if (!$rows): ?>
    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada jadwal.</td></tr>
  <?php endif; ?>
  </tbody>
</table></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
