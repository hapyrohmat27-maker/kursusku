<?php /* Partial form jadwal. Variabel: $data, $errors, $submitLabel, $pelatihanList */ ?>
<div class="card" style="max-width:720px"><div class="card-body">
<?php if (!empty($errors['_bentrok'])): ?>
  <div class="alert alert-danger"><i class="bi bi-exclamation-triangle"></i> <?= e($errors['_bentrok']) ?></div>
<?php endif; ?>
<form method="post" novalidate>
  <?= csrf_field() ?>
  <div class="mb-3">
    <label class="form-label" for="pelatihan_id">Nama Pelatihan *</label>
    <select class="form-select<?= inv($errors, 'pelatihan_id') ?>" id="pelatihan_id" name="pelatihan_id" required>
      <option value="">-- Pilih pelatihan --</option>
      <?php foreach ($pelatihanList as $pl): ?>
        <option value="<?= $pl['id'] ?>" <?= (int)$data['pelatihan_id'] === (int)$pl['id'] ? 'selected' : '' ?>><?= e($pl['nama_pelatihan']) ?></option>
      <?php endforeach; ?>
    </select>
    <?= err($errors, 'pelatihan_id') ?>
  </div>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label" for="tanggal">Tanggal *</label>
      <input class="form-control<?= inv($errors, 'tanggal') ?>" type="date" id="tanggal" name="tanggal" value="<?= e($data['tanggal']) ?>" required>
      <?= err($errors, 'tanggal') ?>
    </div>
    <div class="col-6 col-md-4 mb-3">
      <label class="form-label" for="jam_mulai">Jam Mulai *</label>
      <input class="form-control<?= inv($errors, 'jam_mulai') ?>" type="time" id="jam_mulai" name="jam_mulai" value="<?= e(substr($data['jam_mulai'], 0, 5)) ?>" required>
      <?= err($errors, 'jam_mulai') ?>
    </div>
    <div class="col-6 col-md-4 mb-3">
      <label class="form-label" for="jam_selesai">Jam Selesai *</label>
      <input class="form-control<?= inv($errors, 'jam_selesai') ?>" type="time" id="jam_selesai" name="jam_selesai" value="<?= e(substr($data['jam_selesai'], 0, 5)) ?>" required>
      <?= err($errors, 'jam_selesai') ?>
    </div>
  </div>
  <div class="row">
    <div class="col-md-7 mb-3">
      <label class="form-label" for="instruktur">Instruktur *</label>
      <input class="form-control<?= inv($errors, 'instruktur') ?>" id="instruktur" name="instruktur" maxlength="100" value="<?= e($data['instruktur']) ?>" required>
      <?= err($errors, 'instruktur') ?>
    </div>
    <div class="col-md-5 mb-3">
      <label class="form-label" for="ruang">Ruang</label>
      <input class="form-control<?= inv($errors, 'ruang') ?>" id="ruang" name="ruang" maxlength="60" value="<?= e($data['ruang']) ?>">
      <?= err($errors, 'ruang') ?>
    </div>
  </div>
  <button class="btn btn-primary"><i class="bi bi-check-lg"></i> <?= e($submitLabel) ?></button>
  <a class="btn btn-light" href="<?= url('jadwal/index.php') ?>">Batal</a>
</form>
</div></div>
