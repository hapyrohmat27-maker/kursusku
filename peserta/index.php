<?php
require __DIR__ . '/../includes/bootstrap.php';
$pdo = db();
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT p.*, (SELECT COUNT(*) FROM pendaftaran d WHERE d.peserta_id = p.id) AS jml FROM peserta p';
$params = [];
if ($q !== '') {
    $sql .= ' WHERE p.nama LIKE :q1 OR p.email LIKE :q2 OR p.telepon LIKE :q3';
    $like = '%' . $q . '%';
    $params = [':q1' => $like, ':q2' => $like, ':q3' => $like];
}
$st = $pdo->prepare($sql . ' ORDER BY p.nama');
$st->execute($params);
$rows = $st->fetchAll();

$pageTitle = 'Data Peserta'; $active = 'peserta';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-actions">
  <form class="d-flex gap-2" method="get">
    <input class="form-control" type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama / email / telepon">
    <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
  </form>
  <a class="btn btn-primary" href="<?= url('peserta/create.php') ?>"><i class="bi bi-plus-lg"></i> Tambah Peserta</a>
</div>
<div class="card"><div class="table-responsive">
<table class="table table-hover mb-0">
  <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Sesi</th><th>Terdaftar</th><th class="text-end">Aksi</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $i => $r): ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td class="fw-semibold"><?= e($r['nama']) ?></td>
      <td><?= e($r['email']) ?></td>
      <td><?= e($r['telepon']) ?></td>
      <td><span class="badge text-bg-primary"><?= (int)$r['jml'] ?></span></td>
      <td><?= tgl_indo($r['tanggal_daftar']) ?></td>
      <td class="table-actions text-end">
        <a class="btn btn-sm btn-outline-primary" title="Detail" href="<?= url('peserta/detail.php?id=' . $r['id']) ?>"><i class="bi bi-eye"></i></a>
        <a class="btn btn-sm btn-outline-secondary" title="Edit" href="<?= url('peserta/edit.php?id=' . $r['id']) ?>"><i class="bi bi-pencil"></i></a>
        <form class="d-inline" method="post" action="<?= url('peserta/delete.php') ?>" data-confirm="Hapus peserta &quot;<?= e($r['nama']) ?>&quot;? Data pendaftaran dan absensinya ikut terhapus.">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>">
          <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
  <?php endforeach; if (!$rows): ?>
    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data peserta.</td></tr>
  <?php endif; ?>
  </tbody>
</table></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
