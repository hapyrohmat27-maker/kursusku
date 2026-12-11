<?php
require __DIR__ . '/../includes/bootstrap.php';
$pdo = db();
$jadwalId = (int)($_GET['jadwal_id'] ?? $_POST['jadwal_id'] ?? 0);

// Langkah 1: pilih jadwal
if ($jadwalId === 0) {
    $rows = $pdo->query('SELECT j.id, pl.nama_pelatihan, j.tanggal, j.jam_mulai, j.jam_selesai
        FROM jadwal j JOIN pelatihan pl ON pl.id = j.pelatihan_id ORDER BY j.tanggal DESC, j.jam_mulai')->fetchAll();
    $pageTitle = 'Catat Absensi'; $active = 'absensi';
    require __DIR__ . '/../includes/header.php';
    ?>
    <div class="card"><div class="card-header">Pilih Sesi Pelatihan</div><div class="list-group list-group-flush">
    <?php foreach ($rows as $r): ?>
      <a class="list-group-item list-group-item-action" href="<?= url('absensi/catat.php?jadwal_id=' . $r['id']) ?>">
        <strong><?= e($r['nama_pelatihan']) ?></strong> &middot; <?= tgl_indo($r['tanggal']) ?> &middot; <?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?>
      </a>
    <?php endforeach; if (!$rows): ?><div class="list-group-item text-muted">Belum ada jadwal.</div><?php endif; ?>
    </div></div>
    <?php
    require __DIR__ . '/../includes/footer.php';
    exit;
}

$st = $pdo->prepare('SELECT j.*, pl.nama_pelatihan FROM jadwal j JOIN pelatihan pl ON pl.id = j.pelatihan_id WHERE j.id = :id');
$st->execute([':id' => $jadwalId]);
$j = $st->fetch();
if (!$j) { flash_set('danger', 'Jadwal tidak ditemukan.'); redirect('absensi/catat.php'); }

$peserta = peserta_jadwal($pdo, $jadwalId);

if (is_post()) {
    csrf_check();
    $valid = array_column($peserta, 'pendaftaran_id');
    $status = $_POST['status'] ?? [];
    $catatan = $_POST['catatan'] ?? [];
    $simpan = 0;
    $up = $pdo->prepare('INSERT INTO absensi (pendaftaran_id, status, catatan) VALUES (:p, :s, :c)
        ON DUPLICATE KEY UPDATE status = VALUES(status), catatan = VALUES(catatan), dicatat_pada = CURRENT_TIMESTAMP');
    $pdo->beginTransaction();
    foreach ($status as $pid => $s) {
        $pid = (int)$pid;
        if (!in_array($pid, $valid, true) || !in_array($s, STATUS_ABSENSI, true)) { continue; }
        $c = mb_substr(trim((string)($catatan[$pid] ?? '')), 0, 255);
        $up->execute([':p' => $pid, ':s' => $s, ':c' => $c ?: null]);
        $simpan++;
    }
    $pdo->commit();
    flash_set('success', "Absensi tersimpan untuk $simpan peserta.");
    redirect('absensi/catat.php?jadwal_id=' . $jadwalId);
}

$pageTitle = 'Catat Absensi'; $active = 'absensi';
require __DIR__ . '/../includes/header.php';
?>
<div class="card mb-3"><div class="card-body">
  <h5 class="mb-1"><?= e($j['nama_pelatihan']) ?></h5>
  <div class="text-muted"><?= tgl_indo($j['tanggal']) ?> &middot; <?= jam($j['jam_mulai']) ?>–<?= jam($j['jam_selesai']) ?> &middot; <?= e($j['instruktur']) ?></div>
</div></div>
<?php if (!$peserta): ?>
  <div class="alert alert-info">Belum ada peserta terdaftar. <a href="<?= url('jadwal/peserta.php?id=' . $jadwalId) ?>">Daftarkan peserta</a> terlebih dahulu.</div>
<?php else: ?>
<form method="post">
  <?= csrf_field() ?><input type="hidden" name="jadwal_id" value="<?= $jadwalId ?>">
  <div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Peserta</th><?php foreach (STATUS_ABSENSI as $s): ?><th class="text-center"><?= e($s) ?></th><?php endforeach; ?><th>Catatan</th></tr></thead>
    <tbody>
    <?php foreach ($peserta as $p): $pid = $p['pendaftaran_id']; ?>
      <tr><td class="fw-semibold"><?= e($p['nama']) ?></td>
      <?php foreach (STATUS_ABSENSI as $s): ?>
        <td class="text-center"><input class="form-check-input" type="radio" name="status[<?= $pid ?>]" value="<?= e($s) ?>" <?= ($p['status'] ?? 'Hadir') === $s ? 'checked' : '' ?>></td>
      <?php endforeach; ?>
      <td><input class="form-control form-control-sm" name="catatan[<?= $pid ?>]" maxlength="255" value="<?= e($p['catatan']) ?>"></td></tr>
    <?php endforeach; ?>
    </tbody></table></div></div>
  <div class="mt-3 d-flex flex-wrap gap-2">
    <button class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan Absensi</button>
    <button class="btn btn-outline-secondary" type="button" data-mark-all="Hadir">Tandai semua Hadir</button>
    <a class="btn btn-light" href="<?= url('absensi/index.php') ?>">Riwayat</a>
  </div>
</form>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
