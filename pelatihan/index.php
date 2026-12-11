<?php
require __DIR__ . '/../includes/bootstrap.php';
$pdo = db();
$editId = (int)($_GET['edit'] ?? 0);

if (is_post()) {
    csrf_check();
    $aksi = post('aksi');
    if ($aksi === 'hapus') {
        try {
            $pdo->prepare('DELETE FROM pelatihan WHERE id = :id')->execute([':id' => (int)post('id')]);
            flash_set('success', 'Pelatihan dihapus.');
        } catch (PDOException $ex) {
            flash_set('danger', 'Pelatihan tidak bisa dihapus karena masih dipakai pada jadwal.');
        }
        redirect('pelatihan/index.php');
    }
    $nama = post('nama_pelatihan'); $desk = post('deskripsi'); $id = (int)post('id');
    if ($nama === '' || mb_strlen($nama) > 120 || mb_strlen($desk) > 255) {
        flash_set('danger', 'Nama pelatihan wajib diisi (maks. 120) dan deskripsi maks. 255 karakter.');
    } else {
        try {
            if ($aksi === 'ubah') {
                $pdo->prepare('UPDATE pelatihan SET nama_pelatihan=:n, deskripsi=:d WHERE id=:id')->execute([':n' => $nama, ':d' => $desk ?: null, ':id' => $id]);
                flash_set('success', 'Pelatihan diperbarui.');
            } else {
                $pdo->prepare('INSERT INTO pelatihan (nama_pelatihan, deskripsi) VALUES (:n, :d)')->execute([':n' => $nama, ':d' => $desk ?: null]);
                flash_set('success', 'Pelatihan ditambahkan.');
            }
        } catch (PDOException $ex) {
            flash_set('danger', 'Nama pelatihan sudah ada.');
        }
    }
    redirect('pelatihan/index.php');
}

$rows = $pdo->query('SELECT pl.*, (SELECT COUNT(*) FROM jadwal j WHERE j.pelatihan_id = pl.id) AS jml FROM pelatihan pl ORDER BY nama_pelatihan')->fetchAll();
$edit = null;
foreach ($rows as $r) { if ((int)$r['id'] === $editId) { $edit = $r; } }

$pageTitle = 'Data Pelatihan'; $active = 'pelatihan';
require __DIR__ . '/../includes/header.php';
?>
<div class="row g-3">
  <div class="col-lg-4">
    <div class="card"><div class="card-header"><?= $edit ? 'Edit' : 'Tambah' ?> Pelatihan</div><div class="card-body">
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="<?= $edit ? 'ubah' : 'tambah' ?>">
        <input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
        <div class="mb-3"><label class="form-label">Nama Pelatihan *</label>
          <input class="form-control" name="nama_pelatihan" maxlength="120" required value="<?= e($edit['nama_pelatihan'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Deskripsi</label>
          <textarea class="form-control" name="deskripsi" rows="3" maxlength="255"><?= e($edit['deskripsi'] ?? '') ?></textarea></div>
        <button class="btn btn-primary">Simpan</button>
        <?php if ($edit): ?><a class="btn btn-light" href="<?= url('pelatihan/index.php') ?>">Batal</a><?php endif; ?>
      </form>
    </div></div>
  </div>
  <div class="col-lg-8">
    <div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
      <thead><tr><th>Pelatihan</th><th>Deskripsi</th><th>Jadwal</th><th class="text-end">Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr><td class="fw-semibold"><?= e($r['nama_pelatihan']) ?></td><td><?= e($r['deskripsi'] ?? '-') ?></td>
        <td><span class="badge text-bg-primary"><?= (int)$r['jml'] ?></span></td>
        <td class="table-actions text-end">
          <a class="btn btn-sm btn-outline-secondary" href="<?= url('pelatihan/index.php?edit=' . $r['id']) ?>"><i class="bi bi-pencil"></i></a>
          <form class="d-inline" method="post" data-confirm="Hapus pelatihan ini?">
            <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
          </form></td></tr>
      <?php endforeach; if (!$rows): ?><tr><td colspan="4" class="text-center text-muted py-4">Belum ada pelatihan.</td></tr><?php endif; ?>
      </tbody></table></div></div>
  </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
