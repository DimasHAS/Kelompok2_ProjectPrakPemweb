-- ============================================================
-- MIGRATION: Upgrade db_musang ke versi baru (jalankan sekali)
-- ============================================================
-- Jalankan query ini di phpMyAdmin jika database SUDAH ADA
-- dan tidak ingin kehilangan data lama.
--
-- JIKA DATABASE MASIH BARU / MAU RESET, cukup import ulang
-- file sql/db_musang.sql dari awal.
-- ============================================================

USE `db_musang`;

-- 1. Tambah kolom role ke tabel users
ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `role` ENUM('user','admin') NOT NULL DEFAULT 'user'
  AFTER `password`;

-- 2. Set user pertama (id=1) sebagai admin
UPDATE `users` SET `role` = 'admin' WHERE `id_user` = 1;

-- 3. Tambah kolom id_user ke tabel musang (nullable dulu supaya data lama tidak error)
ALTER TABLE `musang`
  ADD COLUMN IF NOT EXISTS `id_user` INT(11) NULL
  AFTER `id_musang`;

-- 4. Isi id_user = 1 (admin) untuk data lama yang belum punya pemilik
UPDATE `musang` SET `id_user` = 1 WHERE `id_user` IS NULL;

-- 5. Set kolom id_user menjadi NOT NULL dan tambah foreign key
ALTER TABLE `musang`
  MODIFY `id_user` INT(11) NOT NULL;

ALTER TABLE `musang`
  ADD CONSTRAINT `fk_musang_user`
  FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

-- 6. Buat tabel keranjang
CREATE TABLE IF NOT EXISTS `keranjang` (
  `id_keranjang` INT(11) NOT NULL AUTO_INCREMENT,
  `id_user`      INT(11) NOT NULL,
  `id_musang`    INT(11) NOT NULL,
  `created_at`   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_keranjang`),
  UNIQUE KEY `uq_keranjang` (`id_user`, `id_musang`),
  CONSTRAINT `fk_keranjang_user`   FOREIGN KEY (`id_user`)   REFERENCES `users`  (`id_user`)   ON DELETE CASCADE,
  CONSTRAINT `fk_keranjang_musang` FOREIGN KEY (`id_musang`) REFERENCES `musang` (`id_musang`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 7. Buat tabel pesanan
CREATE TABLE IF NOT EXISTS `pesanan` (
  `id_pesanan`            INT(11) NOT NULL AUTO_INCREMENT,
  `id_user`               INT(11) NOT NULL,
  `id_musang`             INT(11) NULL,
  `harga_saat_beli`       INT(11) NOT NULL,
  `nama_musang_saat_beli` VARCHAR(100) NOT NULL,
  `created_at`            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pesanan`),
  CONSTRAINT `fk_pesanan_user`   FOREIGN KEY (`id_user`)   REFERENCES `users`  (`id_user`)   ON DELETE CASCADE,
  CONSTRAINT `fk_pesanan_musang` FOREIGN KEY (`id_musang`) REFERENCES `musang` (`id_musang`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
