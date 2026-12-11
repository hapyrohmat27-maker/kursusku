<?php
require __DIR__ . '/includes/bootstrap.php';
$pdo = db();
$jmlPeserta   = (int)$pdo->query('SELECT COUNT(*) FROM peserta')->fetchColumn();
$jmlPelatihan = (int)$pdo->query('SELECT COUNT(*) FROM pelatihan')->fetchColumn();
$jmlJadwal    = (int)$pdo->query('SELECT COUNT(*) FROM jadwal')->fetchColumn();

$stat = array_fill_keys(STATUS_ABSENSI, 0);
foreach ($pdo->query('SELECT status, COUNT(*) n FROM absensi GROUP BY status') as $r) { $stat[$r['status']] = (int)$r['n']; }
$totalAbsen = array_sum($stat);

$st = $pdo->prepare('SELECT j.id, pl.nama_pelatihan, j.tanggal, j.jam_mulai, j.jam_selesai, j.instruktur,
        (SELECT COUNT(*) FROM pendaftaran d WHERE d.jadwal_id = j.id) AS jml
    FROM jadwal j JOIN pelatihan pl ON pl.id = j.pelatihan_id
    WHERE j.tanggal >= :hari ORDER BY j.tanggal, j.jam_mulai LIMIT 5');
$st->execute([':hari' => date('Y-m-d')]);
$mendatang = $st->fetchAll();

$pageTitle = 'Dashboard'; $active = 'dashboard';
require __DIR__ . '/includes/header.php';
$cards = [
    ['Peserta', $jmlPeserta, 'bi-people'],
    ['Pelatihan', $jmlPelatihan, 'bi-journal-bookmark'],
    ['Jadwal', $jmlJadwal, 'bi-calendar-event'],
    ['Catatan Absensi', $totalAbsen, 'bi-clipboard-check'],
];
$warna = ['Hadir' => 'success', 'Izin' => 'warning', 'Tidak Hadir' => 'danger'];
?>
<div class="row g-3 mb-4">
  <?php foreach ($cards as [$label, $num, $icon]): ?>
  <div class="col-6 col-xl-3">
    <div class="card"><div class="card-body stat">
      <div class="icon"><i class="bi <?= $icon ?>"></i></div>
      <div><div class="num"><?= $num ?></div><div class="text-muted small"><?= $label ?></div></div>
    </div></div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header">Statistik Kehadiran</div>
      <div class="card-body">
        <?php if ($totalAbsen === 0): ?>
          <p class="text-muted mb-0">Belum ada data absensi.</p>
        <?php else: foreach ($stat as $s => $n): $pct = round($n / $totalAbsen * 100, 1); ?>
          <div class="d-flex justify-content-between small mb-1"><span><?= e($s) ?></span><span><?= $n ?> (<?= $pct ?>%)</span></div>
          <div class="progress mb-3" style="height:10px"><div class="progress-bar bg-<?= $warna[$s] ?>" style="width:<?= $pct ?>%"></div></div>
        <?php endforeach; endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header">Jadwal Mendatang</div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead><tr><th>Pelatihan</th><th>Tanggal</th><th>Jam</th><th>Peserta</th></tr></thead>
          <tbody>
          <?php foreach ($mendatang as $j): ?>
            <tr>
              <td><?= e($j['nama_pelatihan']) ?><div class="small text-muted"><?= e($j['instruktur']) ?></div></td>
              <td><?= tgl_indo($j['tanggal']) ?></td>
              <td><?= jam($j['jam_mulai']) ?>–<?= jam($j['jam_selesai']) ?></td>
              <td><?= (int)$j['jml'] ?></td>
            </tr>
          <?php endforeach; if (!$mendatang): ?>
            <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada jadwal mendatang.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
