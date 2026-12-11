document.addEventListener('DOMContentLoaded', function () {
  // Toggle sidebar (mobile)
  var sb = document.getElementById('sidebar'), tg = document.getElementById('toggleSidebar');
  if (tg) tg.addEventListener('click', function () { sb.classList.toggle('open'); });
  document.addEventListener('click', function (e) {
    if (sb && sb.classList.contains('open') && !sb.contains(e.target) && !tg.contains(e.target)) sb.classList.remove('open');
  });

  // Konfirmasi sebelum submit (hapus, dll.)
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
  });

  // Validasi ringan di browser (validasi utama tetap di server/PHP)
  var mulai = document.getElementById('jam_mulai'), selesai = document.getElementById('jam_selesai');
  if (mulai && selesai) {
    var cek = function () {
      selesai.setCustomValidity(mulai.value && selesai.value && selesai.value <= mulai.value
        ? 'Jam selesai harus lebih besar dari jam mulai.' : '');
    };
    mulai.addEventListener('input', cek); selesai.addEventListener('input', cek);
  }

  // Absensi: tandai semua
  document.querySelectorAll('[data-mark-all]').forEach(function (b) {
    b.addEventListener('click', function () {
      document.querySelectorAll('input[type=radio][value="' + b.dataset.markAll + '"]').forEach(function (r) { r.checked = true; });
    });
  });
});
