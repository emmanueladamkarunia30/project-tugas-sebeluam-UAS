-- PKBM Global Lentera Kasih - database untuk Tugas Project Sebelum UAS (Laravel)
-- Cara pakai: phpMyAdmin > Import. Atau jalankan: php artisan migrate --seed
-- Login admin: admin@example.com / admin

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;
CREATE DATABASE IF NOT EXISTS `db_pkbm_glolenka` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_pkbm_glolenka`;

DROP TABLE IF EXISTS `galleries`;
DROP TABLE IF EXISTS `articles`;
DROP TABLE IF EXISTS `programs`;
DROP TABLE IF EXISTS `company_profiles`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` text,
  `role` varchar(20) NOT NULL DEFAULT 'editor',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `company_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `sambutan` text,
  `sejarah` text,
  `visi` text,
  `misi` text,
  `alamat` text,
  `email` varchar(255) DEFAULT NULL,
  `telepon` varchar(30) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `programs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(150) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `deskripsi` text,
  `durasi` varchar(100) DEFAULT NULL,
  `biaya` varchar(100) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(200) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `isi` longtext NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'terbit',
  `tanggal` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `galleries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(150) NOT NULL,
  `kategori` varchar(50) NOT NULL DEFAULT 'Kegiatan',
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`,`migration`,`batch`) VALUES
(1,'0001_01_01_000000_create_users_table',1),
(2,'2026_12_03_000001_create_company_profiles_table',1),
(3,'2026_12_03_000002_create_programs_table',1),
(4,'2026_12_03_000003_create_articles_table',1),
(5,'2026_12_03_000004_create_galleries_table',1);

INSERT INTO `users` (`id`,`name`,`username`,`email`,`role`,`is_active`,`password`,`created_at`,`updated_at`) VALUES
(1,'Admin PKBM','admin','admin@example.com','admin',1,'$2y$12$epgxPBF.T7VGRU.vrU71Z.0j6KR7JQ8Rd.p6rmZh.2IxZudTIqAQ2','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(2,'Editor PKBM','editor','editor@example.com','editor',1,'$2y$12$jsAjlu5OV/J5yDIffhuhnepwBsOSz0waj1X6U7tmmmk.EdpfN1y.m','2026-12-02 10:00:00','2026-12-02 10:00:00');

INSERT INTO `company_profiles` (`id`,`nama`,`tagline`,`sambutan`,`sejarah`,`visi`,`misi`,`alamat`,`email`,`telepon`,`logo`,`foto`,`created_at`,`updated_at`) VALUES
(1,'PKBM Global Lentera Kasih','Pendidikan kesetaraan untuk masyarakat Pamulang','Selamat datang di website PKBM Global Lentera Kasih, Pusat Kegiatan Belajar Masyarakat di Pamulang, Tangerang Selatan, yang menyelenggarakan pendidikan kesetaraan Paket A, Paket B, dan Paket C.','Belum diisi. Ubah melalui menu Profil Lembaga di halaman admin.','Belum diisi. Ubah melalui menu Profil Lembaga di halaman admin.','Belum diisi. Ubah melalui menu Profil Lembaga di halaman admin.','Perum Pamulang Permai 1 Blok A6 No. 8, Kelurahan Pamulang Barat, Kecamatan Pamulang, Kota Tangerang Selatan, Banten','pkbm.glolenkapamulang@gmail.com',NULL,'images/logo.png','images/profil-lembaga.jpeg','2026-12-02 10:00:00','2026-12-02 10:00:00');

INSERT INTO `programs` (`id`,`nama`,`kategori`,`deskripsi`,`created_at`,`updated_at`) VALUES
(1,'Paket A (setara SD)','Kesetaraan','Program pendidikan kesetaraan jenjang SD.','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(2,'Paket B (setara SMP)','Kesetaraan','Program pendidikan kesetaraan jenjang SMP.','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(3,'Paket C (setara SMA)','Kesetaraan','Program pendidikan kesetaraan jenjang SMA.','2026-12-02 10:00:00','2026-12-02 10:00:00');

INSERT INTO `articles` (`id`,`judul`,`kategori`,`isi`,`gambar`,`status`,`tanggal`,`created_at`,`updated_at`) VALUES
(1,'Kegiatan 1','Kegiatan','Deskripsi Kegiatan 1 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.','images/kegiatan-cabin-bnn-foto-bersama.jpeg','terbit','2026-11-12','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(2,'Kegiatan 2','Kegiatan','Deskripsi Kegiatan 2 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.','images/kegiatan-kunjungan-supermarket.jpeg','terbit','2026-11-10','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(3,'Kegiatan 3','Kegiatan','Deskripsi Kegiatan 3 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.','images/kegiatan-pelatihan-pencatatan-kas.jpeg','terbit','2026-11-05','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(4,'Kegiatan 4','Kegiatan','Deskripsi Kegiatan 4 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.','images/kegiatan-senam-luar-ruang.jpeg','terbit','2026-10-28','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(5,'Kegiatan 5','Kegiatan','Deskripsi Kegiatan 5 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.','images/kegiatan-kelas-menggambar.jpeg','terbit','2026-10-20','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(6,'Kegiatan 6','Kegiatan','Deskripsi Kegiatan 6 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.','images/kegiatan-ruang-komputer.jpeg','terbit','2026-10-12','2026-12-02 10:00:00','2026-12-02 10:00:00');

INSERT INTO `galleries` (`id`,`judul`,`kategori`,`gambar`,`created_at`,`updated_at`) VALUES
(1,'Kegiatan 1','Kegiatan','images/kegiatan-cabin-bnn-foto-bersama.jpeg','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(2,'Kegiatan 2','Kegiatan','images/kegiatan-cabin-character-building.jpeg','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(3,'Kegiatan 3','Kegiatan','images/kegiatan-foto-bersama-pakaian-adat.jpeg','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(4,'Kegiatan 4','Kegiatan','images/kegiatan-kunjungan-supermarket.jpeg','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(5,'Kegiatan 5','Kegiatan','images/kegiatan-pelatihan-pencatatan-kas.jpeg','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(6,'Kegiatan 6','Kegiatan','images/kegiatan-kelas-menggambar.jpeg','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(7,'Kegiatan 7','Fasilitas','images/kegiatan-ruang-komputer.jpeg','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(8,'Kegiatan 8','Ujian','images/kegiatan-ujian-kesetaraan.jpeg','2026-12-02 10:00:00','2026-12-02 10:00:00'),
(9,'Kegiatan 9','Kegiatan','images/kegiatan-senam-luar-ruang.jpeg','2026-12-02 10:00:00','2026-12-02 10:00:00');

SET FOREIGN_KEY_CHECKS=1;
