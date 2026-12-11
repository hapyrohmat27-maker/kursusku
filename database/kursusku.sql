-- KursusKu - skema database + data contoh
-- Impor melalui phpMyAdmin: tab "Impor" -> pilih file ini -> Kirim.
CREATE DATABASE IF NOT EXISTS kursusku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kursusku;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS absensi, pendaftaran, jadwal, pelatihan, peserta;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE peserta (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  telepon VARCHAR(20) NOT NULL,
  alamat VARCHAR(255) NULL,
  tanggal_daftar DATE NOT NULL DEFAULT (CURRENT_DATE),
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_peserta_email (email)
) ENGINE=InnoDB;

CREATE TABLE pelatihan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_pelatihan VARCHAR(120) NOT NULL,
  deskripsi VARCHAR(255) NULL,
  UNIQUE KEY uq_pelatihan_nama (nama_pelatihan)
) ENGINE=InnoDB;

CREATE TABLE jadwal (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pelatihan_id INT UNSIGNED NOT NULL,
  tanggal DATE NOT NULL,
  jam_mulai TIME NOT NULL,
  jam_selesai TIME NOT NULL,
  instruktur VARCHAR(100) NOT NULL,
  ruang VARCHAR(60) NULL,
  KEY idx_jadwal_waktu (tanggal, jam_mulai, jam_selesai),
  CONSTRAINT fk_jadwal_pelatihan FOREIGN KEY (pelatihan_id) REFERENCES pelatihan(id)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_jadwal_jam CHECK (jam_selesai > jam_mulai)
) ENGINE=InnoDB;

-- Pendaftaran peserta ke sesi jadwal (dasar validasi bentrok)
CREATE TABLE pendaftaran (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  peserta_id INT UNSIGNED NOT NULL,
  jadwal_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_pendaftaran (peserta_id, jadwal_id),
  CONSTRAINT fk_pendaftaran_peserta FOREIGN KEY (peserta_id) REFERENCES peserta(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_pendaftaran_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE absensi (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pendaftaran_id INT UNSIGNED NOT NULL,
  status ENUM('Hadir','Izin','Tidak Hadir') NOT NULL,
  catatan VARCHAR(255) NULL,
  dicatat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_absensi_pendaftaran (pendaftaran_id),
  CONSTRAINT fk_absensi_pendaftaran FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ===== Data contoh =====
INSERT INTO peserta (nama, email, telepon, alamat, tanggal_daftar) VALUES
('Andi Prasetyo','andi@example.com','081234567890','Madiun','2026-11-20'),
('Siti Rahmawati','siti@example.com','082345678901','Ngawi','2026-11-22'),
('Budi Santoso','budi@example.com','083456789012','Magetan','2026-11-25'),
('Dewi Lestari','dewi@example.com','085678901234','Madiun','2026-12-01');

INSERT INTO pelatihan (nama_pelatihan, deskripsi) VALUES
('Web Development Dasar','HTML, CSS, JavaScript dan PHP dasar'),
('Desain Grafis','Dasar desain visual dan tipografi'),
('Bahasa Inggris Bisnis','Komunikasi profesional'),
('Microsoft Excel','Rumus, tabel pivot, dan analisis data');

INSERT INTO jadwal (pelatihan_id, tanggal, jam_mulai, jam_selesai, instruktur, ruang) VALUES
(1,'2026-12-14','09:00:00','11:00:00','Pak Rahmat','Lab 1'),
(2,'2026-12-14','13:00:00','15:00:00','Bu Maya','Studio A'),
(3,'2026-12-15','09:00:00','11:00:00','Bu Linda','Ruang 2'),
(4,'2026-12-15','10:00:00','12:00:00','Pak Dimas','Lab 2');

INSERT INTO pendaftaran (peserta_id, jadwal_id) VALUES (1,1),(2,1),(3,1),(1,2),(2,3),(4,3);

INSERT INTO absensi (pendaftaran_id, status, catatan) VALUES
(1,'Hadir',NULL),(2,'Hadir',NULL),(3,'Izin','Sakit'),(4,'Tidak Hadir',NULL);
