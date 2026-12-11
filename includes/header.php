<?php
// Variabel yang diharapkan: $pageTitle (string), $active (string)
$active = $active ?? '';
$menu = [
    'dashboard' => ['index.php', 'bi-speedometer2', 'Dashboard'],
    'peserta'   => ['peserta/index.php', 'bi-people', 'Peserta'],
    'pelatihan' => ['pelatihan/index.php', 'bi-journal-bookmark', 'Pelatihan'],
    'jadwal'    => ['jadwal/index.php', 'bi-calendar-event', 'Jadwal'],
    'absensi'   => ['absensi/index.php', 'bi-clipboard-check', 'Absensi'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Halaman') ?> | <?= APP_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body>
<div class="app">
  <aside class="sidebar" id="sidebar">
    <div class="brand"><i class="bi bi-mortarboard-fill"></i> <?= APP_NAME ?></div>
    <nav class="nav flex-column">
      <?php foreach ($menu as $key => [$href, $icon, $label]): ?>
        <a class="nav-link <?= $active === $key ? 'active' : '' ?>" href="<?= url($href) ?>">
          <i class="bi <?= $icon ?>"></i> <?= $label ?>
        </a>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar-foot">Sistem Informasi Manajemen Kursus &amp; Pelatihan</div>
  </aside>
  <div class="main">
    <header class="topbar">
      <button class="btn btn-light d-lg-none" id="toggleSidebar" type="button" aria-label="Menu"><i class="bi bi-list"></i></button>
      <h1 class="h5 mb-0"><?= e($pageTitle ?? '') ?></h1>
      <span class="ms-auto text-muted small d-none d-sm-inline"><i class="bi bi-calendar3"></i> <?= tgl_indo(date('Y-m-d')) ?></span>
    </header>
    <main class="content">
      <?php foreach (flash_get() as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show" role="alert">
          <?= e($f['msg']) ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
      <?php endforeach; ?>
