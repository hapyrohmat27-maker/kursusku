# KursusKu – Sistem Informasi Manajemen Kursus dan Pelatihan
Tugas praktikum Manajemen Konfigurasi dan Version Control – Studi Kasus 19.
Stack: PHP Native (PDO), MySQL/MariaDB, HTML5, CSS3, JavaScript, Bootstrap 5 (CDN).

## Menjalankan di XAMPP
1. Salin folder `kursusku` ke `C:\xampp\htdocs\kursusku`.
2. Start **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin` → tab **Impor** → pilih `database/kursusku.sql` → **Kirim**.
4. Salin `config/database.example.php` menjadi `config/database.php` (default XAMPP: user `root`, password kosong).
5. Buka `http://localhost/kursusku/`. Alamat folder dideteksi otomatis (lihat `config/app.php`).

> Bootstrap & Bootstrap Icons dimuat dari CDN, sehingga perlu koneksi internet saat membuka aplikasi.

## Struktur folder
```
kursusku/
├── index.php                 Dashboard
├── config/   app.php, database.example.php, (database.php → di-ignore Git)
├── database/ kursusku.sql
├── includes/ bootstrap, db, functions, header, footer
│             peserta.php | jadwal.php | absensi.php   (logika per fitur)
├── peserta/  index, create, edit, detail, delete, _form
├── pelatihan/index
├── jadwal/   index, create, edit, delete, peserta (pendaftaran + cek bentrok), _form
├── absensi/  index (riwayat), catat
└── assets/   css/style.css, js/app.js
```

## Aturan validasi bentrok
Peserta didaftarkan ke sesi lewat **Jadwal → Kelola peserta**. Server (PHP + PDO) menolak jika pada tanggal yang sama
`jam_mulai_baru < jam_selesai_lama` DAN `jam_selesai_baru > jam_mulai_lama`. Sesi yang hanya bersentuhan
(selesai 11:00, mulai 11:00) tidak dianggap bentrok. Pengecekan juga dilakukan saat waktu jadwal diedit.

## Alur Git yang disarankan
```
git init && git add . && git commit -m "chore: struktur dasar, skema DB, dashboard"
git branch -M main
git checkout -b feature-peserta   # peserta/*, includes/peserta.php
git checkout -b feature-jadwal    # jadwal/*, pelatihan/*, includes/jadwal.php
git checkout -b feature-absensi   # absensi/*, includes/absensi.php
```
Setiap fitur berada di folder + file `includes/` sendiri sehingga merge antar-branch minim konflik.
## Fitur Aplikasi

- Dashboard ringkasan data
- Manajemen peserta
- Manajemen pelatihan
- Penjadwalan dengan validasi jadwal bentrok
- Absensi peserta

## Teknologi

- PHP Native
- MySQL
- XAMPP (Apache dan MySQL)