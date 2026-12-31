-- ============================================================================
-- Web Literasi Ceria (Laravel 13 + MySQL) — Skema Bahasa Indonesia (Sesuai PRD)
-- Database: literasi_ceria_web
-- Tabel Inti: sekolah, pengguna, kelas, materi_belajar, tugas_kelas,
--             riwayat_latihan, lencana, notifikasi
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `literasi_ceria_web`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `literasi_ceria_web`;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sekolah_id` bigint unsigned DEFAULT NULL,
  `guru_id` bigint unsigned DEFAULT NULL,
  `nama_kelas` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat_kelas` tinyint unsigned NOT NULL,
  `token_orang_tua` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kelas_token_orang_tua_unique` (`token_orang_tua`),
  KEY `kelas_sekolah_id_foreign` (`sekolah_id`),
  KEY `kelas_guru_id_foreign` (`guru_id`),
  KEY `kelas_tingkat_kelas_index` (`tingkat_kelas`),
  CONSTRAINT `kelas_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `kelas_sekolah_id_foreign` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolah` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `lencana`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lencana` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ikon` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '★',
  `jenis_syarat` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nilai_syarat` int unsigned NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `lencana_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `materi_belajar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `materi_belajar` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tingkat_kelas` tinyint unsigned NOT NULL DEFAULT '1',
  `kategori` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'huruf',
  `huruf` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `teks_materi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cara_baca` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contoh_kalimat` text COLLATE utf8mb4_unicode_ci,
  `urutan` smallint unsigned NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `materi_belajar_tingkat_kelas_index` (`tingkat_kelas`),
  KEY `materi_belajar_kategori_index` (`kategori`),
  KEY `materi_belajar_huruf_index` (`huruf`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifikasi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tugas_kelas_id` bigint unsigned DEFAULT NULL,
  `penerima` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'semua',
  `jenis` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tugas_baru',
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sudah_dibaca` tinyint(1) NOT NULL DEFAULT '0',
  `terkirim_fcm` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifikasi_tugas_kelas_id_foreign` (`tugas_kelas_id`),
  KEY `notifikasi_sudah_dibaca_index` (`sudah_dibaca`),
  CONSTRAINT `notifikasi_tugas_kelas_id_foreign` FOREIGN KEY (`tugas_kelas_id`) REFERENCES `tugas_kelas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sekolah_id` bigint unsigned DEFAULT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_sekolah` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peran` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'guru',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pengguna_email_unique` (`email`),
  KEY `pengguna_sekolah_id_foreign` (`sekolah_id`),
  CONSTRAINT `pengguna_sekolah_id_foreign` FOREIGN KEY (`sekolah_id`) REFERENCES `sekolah` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `riwayat_latihan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_latihan` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `materi_belajar_id` bigint unsigned DEFAULT NULL,
  `tugas_kelas_id` bigint unsigned DEFAULT NULL,
  `mode_belajar` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bebas',
  `tingkat_kelas` tinyint unsigned NOT NULL DEFAULT '1',
  `jenis_modul` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_game` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nilai_target` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban_siswa` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skor_kepercayaan` decimal(5,2) DEFAULT NULL,
  `apakah_benar` tinyint(1) NOT NULL DEFAULT '0',
  `bintang_didapat` tinyint unsigned NOT NULL DEFAULT '0',
  `pesan_umpan_balik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `waktu_latihan` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `riwayat_latihan_materi_belajar_id_foreign` (`materi_belajar_id`),
  KEY `riwayat_latihan_tugas_kelas_id_foreign` (`tugas_kelas_id`),
  KEY `riwayat_latihan_tingkat_kelas_index` (`tingkat_kelas`),
  KEY `riwayat_latihan_jenis_modul_index` (`jenis_modul`),
  KEY `riwayat_latihan_apakah_benar_index` (`apakah_benar`),
  KEY `riwayat_latihan_waktu_latihan_index` (`waktu_latihan`),
  CONSTRAINT `riwayat_latihan_materi_belajar_id_foreign` FOREIGN KEY (`materi_belajar_id`) REFERENCES `materi_belajar` (`id`) ON DELETE SET NULL,
  CONSTRAINT `riwayat_latihan_tugas_kelas_id_foreign` FOREIGN KEY (`tugas_kelas_id`) REFERENCES `tugas_kelas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sekolah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sekolah` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_sekolah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `npsn` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `tugas_kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tugas_kelas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kelas_id` bigint unsigned DEFAULT NULL,
  `guru_id` bigint unsigned DEFAULT NULL,
  `tingkat_kelas` tinyint unsigned NOT NULL DEFAULT '1',
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `huruf_target` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_modul` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'semua',
  `jumlah_target` tinyint unsigned NOT NULL DEFAULT '3',
  `jumlah_selesai` tinyint unsigned NOT NULL DEFAULT '0',
  `batas_waktu` date DEFAULT NULL,
  `status` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_dikerjakan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tugas_kelas_kelas_id_foreign` (`kelas_id`),
  KEY `tugas_kelas_guru_id_foreign` (`guru_id`),
  KEY `tugas_kelas_tingkat_kelas_index` (`tingkat_kelas`),
  KEY `tugas_kelas_status_index` (`status`),
  CONSTRAINT `tugas_kelas_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `pengguna` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tugas_kelas_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


-- ============================================================================
-- Data Awal (Sekolah, Guru, Kelas 1-6, 26 Materi A-Z, Tugas, 5 Lencana, Notifikasi)
-- ============================================================================


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_31_000001_create_kelas_table',1),(5,'2026_12_31_000002_create_materi_belajar_table',1),(6,'2026_12_31_000003_create_tugas_kelas_table',1),(7,'2026_12_31_000004_create_riwayat_latihan_table',1),(8,'2026_12_31_000005_create_lencana_table',1),(9,'2026_12_31_000006_create_notifikasi_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `sekolah` WRITE;
/*!40000 ALTER TABLE `sekolah` DISABLE KEYS */;
INSERT INTO `sekolah` VALUES (1,'SDN 1 Harapan Bangsa','20250001','Jl. Pendidikan No. 1, Sukabumi','2026-12-31 08:08:06','2026-12-31 08:08:06');
/*!40000 ALTER TABLE `sekolah` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES (1,1,'Ibu Sari Wijaya','SDN 1 Harapan Bangsa','guru','guru@literasiceria.sch.id',NULL,'$2y$12$9RnDe1uVRTD39gM0xt9L4.owHpdyxggdfPnQRFumYBdjb8mW8IQMq',NULL,'2026-12-31 08:08:06','2026-12-31 08:08:06');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES (1,1,1,'Kelas 1',1,'ORTU-LC-KELAS-1','2026-12-31 08:08:06','2026-12-31 08:08:06'),(2,1,1,'Kelas 2',2,'ORTU-LC-KELAS-2','2026-12-31 08:08:06','2026-12-31 08:08:06'),(3,1,1,'Kelas 3',3,'ORTU-LC-KELAS-3','2026-12-31 08:08:06','2026-12-31 08:08:06'),(4,1,1,'Kelas 4',4,'ORTU-LC-KELAS-4','2026-12-31 08:08:06','2026-12-31 08:08:06'),(5,1,1,'Kelas 5',5,'ORTU-LC-KELAS-5','2026-12-31 08:08:06','2026-12-31 08:08:06'),(6,1,1,'Kelas 6',6,'ORTU-LC-KELAS-6','2026-12-31 08:08:06','2026-12-31 08:08:06');
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `materi_belajar` WRITE;
/*!40000 ALTER TABLE `materi_belajar` DISABLE KEYS */;
INSERT INTO `materi_belajar` VALUES (1,1,'huruf','A','Huruf A — Apel','Apel','A - pel','Ani makan apel merah.',1,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(2,1,'huruf','B','Huruf B — Buku','Buku','Bu - ku','Budi baca buku baru.',2,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(3,1,'huruf','C','Huruf C — Ceri','Ceri','Ce - ri','Citra suka buah ceri.',3,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(4,1,'huruf','D','Huruf D — Dadu','Dadu','Da - du','Dimas main dadu kayu.',4,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(5,1,'huruf','E','Huruf E — Elang','Elang','E - lang','Elang terbang sangat tinggi.',5,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(6,1,'huruf','F','Huruf F — Foto','Foto','Fo - to','Fajar melihat foto kelas.',6,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(7,1,'huruf','G','Huruf G — Gajah','Gajah','Ga - jah','Gajah punya belalai panjang.',7,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(8,1,'huruf','H','Huruf H — Hujan','Hujan','Hu - jan','Hujan turun pada sore hari.',8,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(9,2,'suku_kata','I','Huruf I — Ikan','Ikan','I - kan','Ikan berenang di kolam.',9,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(10,2,'suku_kata','J','Huruf J — Jari','Jari','Ja - ri','Kita punya sepuluh jari.',10,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(11,2,'suku_kata','K','Huruf K — Kuda','Kuda','Ku - da','Kuda berlari di padang.',11,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(12,2,'suku_kata','L','Huruf L — Lampu','Lampu','Lam - pu','Lampu kelas menyala terang.',12,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(13,2,'suku_kata','M','Huruf M — Meja','Meja','Me - ja','Buku diletakkan di meja.',13,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(14,2,'suku_kata','N','Huruf N — Nanas','Nanas','Na - nas','Nanas rasanya manis segar.',14,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(15,3,'kata','O','Huruf O — Obat','Obat','O - bat','Minum obat agar cepat sehat.',15,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(16,3,'kata','P','Huruf P — Pena','Pena','Pe - na','Putri menulis dengan pena.',16,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(17,3,'kata','Q','Huruf Q — Quran','Quran','Qu - ran','Qori membaca dengan lancar.',17,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(18,3,'kata','R','Huruf R — Roda','Roda','Ro - da','Sepeda memiliki dua roda.',18,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(19,3,'kata','S','Huruf S — Susu','Susu','Su - su','Siti minum susu pagi ini.',19,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(20,4,'kata','T','Huruf T — Topi','Topi','To - pi','Tono memakai topi sekolah.',20,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(21,4,'kata','U','Huruf U — Ular','Ular','U - lar','Ular melata di rerumputan.',21,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(22,4,'kalimat','V','Huruf V — Vas','Vas','Vas','Ibu menaruh bunga di vas.',22,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(23,5,'kalimat','W','Huruf W — Wortel','Wortel','Wor - tel','Kelinci suka makan wortel.',23,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(24,5,'kalimat','X','Huruf X — Xilofon','Xilofon','Xi - lo - fon','Xilofon berbunyi merdu sekali.',24,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(25,6,'kalimat','Y','Huruf Y — Yoyo','Yoyo','Yo - yo','Yusuf bermain yoyo warna biru.',25,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(26,6,'kalimat','Z','Huruf Z — Zebra','Zebra','Ze - bra','Zebra memiliki belang hitam putih.',26,'2026-12-31 08:08:06','2026-12-31 08:08:06');
/*!40000 ALTER TABLE `materi_belajar` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `tugas_kelas` WRITE;
/*!40000 ALTER TABLE `tugas_kelas` DISABLE KEYS */;
INSERT INTO `tugas_kelas` VALUES (1,1,1,1,'Huruf b dan d','Latihan membedakan huruf b dan d lewat membaca, menulis, dan main game.','B,D','semua',3,1,'2027-01-05','belum_dikerjakan','2026-12-31 08:08:06','2026-12-31 08:08:41'),(2,3,1,3,'Membaca Kata & Kalimat','Baca 3 kata dasar dengan suara lantang lalu coba permainan susun kata.','B,K,S','membaca',3,0,'2027-01-07','belum_dikerjakan','2026-12-31 08:08:06','2026-12-31 08:08:06');
/*!40000 ALTER TABLE `tugas_kelas` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `lencana` WRITE;
/*!40000 ALTER TABLE `lencana` DISABLE KEYS */;
INSERT INTO `lencana` VALUES (1,'bintang_pertama','Bintang Pertama','Selesaikan latihan literasi pertamamu!','★','stars',1,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(2,'pembaca_hebat','Pembaca Hebat','Selesaikan 3 latihan Membaca & Mendengar dengan benar.','📖','membaca',3,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(3,'penulis_cilik','Penulis Cilik','Selesaikan 3 latihan Menulis huruf di layar.','✏️','menulis',3,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(4,'pintar_semua','Pintar Semua','Coba dan selesaikan ketiga modul (Membaca, Menulis, & Game).','🏆','all_modules',3,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(5,'pemain_hebat','Pemain Hebat','Selesaikan 3 sesi permainan di Main Game.','🎮','game',3,'2026-12-31 08:08:06','2026-12-31 08:08:06');
/*!40000 ALTER TABLE `lencana` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
INSERT INTO `notifikasi` VALUES (1,1,'semua','tugas_baru','📌 Tugas Baru dari Ibu Sari Wijaya','Ayo kerjakan latihan \"Huruf b dan d\" (0 dari 3) di Mode Kelas!',0,0,'2026-12-31 08:08:06','2026-12-31 08:08:06'),(2,2,'semua','pengingat','🌟 Misi Harian Menunggu','Kumpulkan 5 bintang hari ini dari Membaca, Menulis, atau Main Game!',0,0,'2026-12-31 08:08:06','2026-12-31 08:08:06');
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `riwayat_latihan` WRITE;
/*!40000 ALTER TABLE `riwayat_latihan` DISABLE KEYS */;
INSERT INTO `riwayat_latihan` VALUES (1,1,1,'kelas',1,'membaca',NULL,'A — Apel','A — Apel',NULL,1,1,'Hebat! Jawaban untuk \"A — Apel\" sudah tepat!','2026-12-31 08:08:40','2026-12-31 08:08:40','2026-12-31 08:08:40');
/*!40000 ALTER TABLE `riwayat_latihan` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

