<?php /* Partial form peserta. Variabel: $data, $errors, $submitLabel */ ?>
<div class="card" style="max-width:720px"><div class="card-body">
<form method="post" novalidate>
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label" for="nama">Nama Lengkap *</label>
    <input class="form-control<?= inv($errors, 'nama') ?>" id="nama" name="nama" maxlength="100" value="<?= e($data['nama']) ?>" required>
    <?= err($errors, 'nama') ?>
  </div>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label" for="email">Email *</label>
      <input class="form-control<?= inv($errors, 'email') ?>" type="email" id="email" name="email" maxlength="120" value="<?= e($data['email']) ?>" required>
      <?= err($errors, 'email') ?>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label" for="telepon">Telepon *</label>
      <input class="form-control<?= inv($errors, 'telepon') ?>" id="telepon" name="telepon" maxlength="20" value="<?= e($data['telepon']) ?>" required>
      <?= err($errors, 'telepon') ?>
    </div>
  </div>
  <div class="mb-4">
    <label class="form-label" for="alamat">Alamat</label>
    <textarea class="form-control<?= inv($errors, 'alamat') ?>" id="alamat" name="alamat" rows="3" maxlength="255"><?= e($data['alamat']) ?></textarea>
    <?= err($errors, 'alamat') ?>
  </div>
  <button class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= e($submitLabel) ?></button>
  <a class="btn btn-light" href="<?= url('peserta/index.php') ?>">Batal</a>
</form>
</div></div>
