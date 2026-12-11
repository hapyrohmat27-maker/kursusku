<?php
require __DIR__ . '/../includes/bootstrap.php';
$pdo = db();
$fJadwal = (int)($_GET['jadwal_id'] ?? 0);
$fStatus = $_GET['status'] ?? '';
$fDari   = $_GET['dari'] ?? '';
$fSampai = $_GET['sampai'] ?? '';

$where = []; $p = [];
if ($fJadwal) { $where[] = 'j.id = :jid'; $p[':jid'] = $fJadwal; }
if (in_array($fStatus, STATUS_ABSENSI, true)) { $where[] = 'a.status = :st'; $p[':st'] = $fStatus; }
if (valid_date($fDari))   { $where[] = 'j.tanggal >= :dari';   $p[':dari'] = $fDari; }
if (valid_date($fSampai)) { $where[] = 'j.tanggal <= :sampai'; $p[':sampai'] = $fSampai; }

$sql = 'SELECT a.status, a.catatan, a.dicatat_pada, pe.nama, pl.nama_pelatihan, j.id AS jadwal_id, j.tanggal, j.jam_mulai, j.jam_selesai
    FROM absensi a
    JOIN pendaftaran d ON d.id = a.pendaftaran_id
    JOIN peserta pe ON pe.id = d.peserta_id
    JOIN jadwal j ON j.id = d.jadwal_id
    JOIN pelatihan pl ON pl.id = j.pelatihan_id'
    . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
    . ' ORDER BY j.tanggal DESC, j.jam_mulai, pe.nama';
$st = $pdo->prepare($sql);
$st->execute($p);
$rows = $st->fetchAll();

$jadwalList = $pdo->query('SELECT j.id, pl.nama_pelatihan, j.tanggal FROM jadwal j JOIN pelatihan pl ON pl.id = j.pelatihan_id ORDER BY j.tanggal DESC')->fetchAll();
$pageTitle = 'Riwayat Absensi'; $active = 'absensi';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-actions">
  <form class="row g-2 flex-grow-1" method="get">
    <div class="col-md-3"><select class="form-select" name="jadwal_id">
      <option value="">Semua sesi</option>
      <?php foreach ($jadwalList as $jl): ?><option value="<?= $jl['id'] ?>" <?= $fJadwal === (int)$jl['id'] ? 'selected' : '' ?>><?= e($jl['nama_pelatihan']) ?> (<?= tgl_indo($jl['tanggal']) ?>)</option><?php endforeach; ?>
    </select></div>
    <div class="col-md-2"><select class="form-select" name="status">
      <option value="">Semua status</option>
      <?php foreach (STATUS_ABSENSI as $s): ?><option <?= $fStatus === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
    </select></div>
    <div class="col-6 col-md-2"><input class="form-control" type="date" name="dari" value="<?= e($fDari) ?>" title="Dari tanggal"></div>
    <div class="col-6 col-md-2"><input class="form-control" type="date" name="sampai" value="<?= e($fSampai) ?>" title="Sampai tanggal"></div>
    <div class="col-md-3"><button class="btn btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
      <a class="btn btn-light" href="<?= url('absensi/index.php') ?>">Reset</a></div>
  </form>
  <a class="btn btn-primary align-self-start" href="<?= url('absensi/catat.php') ?>"><i class="bi bi-plus-lg"></i> Catat Absensi</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
  <thead><tr><th>Tanggal</th><th>Pelatihan</th><th>Jam</th><th>Peserta</th><th>Status</th><th>Catatan</th><th>Dicatat</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= tgl_indo($r['tanggal']) ?></td>
    <td><a class="text-decoration-none" href="<?= url('absensi/catat.php?jadwal_id=' . $r['jadwal_id']) ?>"><?= e($r['nama_pelatihan']) ?></a></td>
    <td><?= jam($r['jam_mulai']) ?>–<?= jam($r['jam_selesai']) ?></td>
    <td class="fw-semibold"><?= e($r['nama']) ?></td>
    <td><?= status_badge($r['status']) ?></td>
    <td><?= e($r['catatan'] ?? '-') ?></td>
    <td class="small text-muted"><?= e(date('d/m/Y H:i', strtotime($r['dicatat_pada']))) ?></td></tr>
  <?php endforeach; if (!$rows): ?>
    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada riwayat absensi.</td></tr>
  <?php endif; ?>
  </tbody></table></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
