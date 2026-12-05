CREATE DATABASE IF NOT EXISTS futsalbook_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE futsalbook_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pembayaran;
DROP TABLE IF EXISTS pemesanan;
DROP TABLE IF EXISTS lapangan;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id_user INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE lapangan (
  id_lapangan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_lapangan VARCHAR(50) NOT NULL,
  harga_per_jam INT UNSIGNED NOT NULL,
  deskripsi TEXT NOT NULL,
  foto VARCHAR(255) NOT NULL DEFAULT 'lapangan-default.svg',
  status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB;

CREATE TABLE pemesanan (
  id_pemesanan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_user INT UNSIGNED NOT NULL,
  id_lapangan INT UNSIGNED NOT NULL,
  tanggal_main DATE NOT NULL,
  jam_mulai TIME NOT NULL,
  jam_selesai TIME NOT NULL,
  total_harga INT UNSIGNED NOT NULL,
  status_pemesanan ENUM('dikonfirmasi','dibatalkan','selesai') NOT NULL DEFAULT 'dikonfirmasi',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pemesanan_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_pemesanan_lapangan FOREIGN KEY (id_lapangan) REFERENCES lapangan(id_lapangan) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_lapangan_tanggal (id_lapangan, tanggal_main),
  INDEX idx_status (status_pemesanan)
) ENGINE=InnoDB;

CREATE TABLE pembayaran (
  id_pembayaran INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_pemesanan INT UNSIGNED NOT NULL UNIQUE,
  metode VARCHAR(30) NOT NULL DEFAULT 'Tunai di lokasi',
  jumlah_bayar INT UNSIGNED NOT NULL,
  status_pembayaran ENUM('belum_bayar','lunas') NOT NULL DEFAULT 'belum_bayar',
  tanggal_bayar DATETIME NULL,
  CONSTRAINT fk_pembayaran_pemesanan FOREIGN KEY (id_pemesanan) REFERENCES pemesanan(id_pemesanan) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (nama,username,email,password,no_hp,role) VALUES
('Administrator','admin123','admin@futsalbook.test','$2y$10$EFtEOwjk4PkbpgmqgYe8KuXXmLFnLEER60PuFAW0nYLNX0ppv3G4y','081200000001','admin'),
('Budi Santoso',NULL,'budi@futsalbook.test','$2y$10$GjsO1/5MuN4c3.X0tXPDp.xIE0baE6T0.WmMiNKyu37cO14RjbnZa','081200000002','customer'),
('Siti Aminah',NULL,'siti@futsalbook.test','$2y$10$GjsO1/5MuN4c3.X0tXPDp.xIE0baE6T0.WmMiNKyu37cO14RjbnZa','081200000003','customer'),
('Rizky Pratama',NULL,'rizky@futsalbook.test','$2y$10$GjsO1/5MuN4c3.X0tXPDp.xIE0baE6T0.WmMiNKyu37cO14RjbnZa','081200000004','customer');

INSERT INTO lapangan (nama_lapangan,harga_per_jam,deskripsi,foto,status) VALUES
('Reguler',100000,'Lapangan futsal reguler dengan rumput sintetis dan pencahayaan terang.','luxury.png','aktif'),
('Indoor Arena',150000,'Lapangan indoor luas dengan rumput sintetis dan area bermain nyaman.','indoor-arena.png','aktif'),
('Luxury',300000,'Arena premium dengan rumput sintetis berkualitas dan fasilitas eksklusif.','reguler.png','aktif');

INSERT INTO pemesanan (id_user,id_lapangan,tanggal_main,jam_mulai,jam_selesai,total_harga,status_pemesanan) VALUES
(2,1,CURDATE(),'16:00:00','17:00:00',100000,'dikonfirmasi'),
(3,2,CURDATE(),'18:00:00','19:00:00',150000,'dikonfirmasi'),
(4,3,DATE_ADD(CURDATE(),INTERVAL 1 DAY),'20:00:00','21:00:00',300000,'dikonfirmasi');

INSERT INTO pembayaran (id_pemesanan,metode,jumlah_bayar,status_pembayaran,tanggal_bayar) VALUES
(1,'Tunai di lokasi',100000,'lunas',NOW()),
(2,'Tunai di lokasi',150000,'belum_bayar',NULL),
(3,'Tunai di lokasi',300000,'lunas',NOW());
