-- ============================================================================
-- Web Literasi Ceria (Laravel 13 + MySQL)
-- Database: literasi_ceria_web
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
DROP TABLE IF EXISTS `app_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `assignment_id` bigint unsigned DEFAULT NULL,
  `type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tugas_baru',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_notifications_assignment_id_foreign` (`assignment_id`),
  CONSTRAINT `app_notifications_assignment_id_foreign` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assignments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `teacher_id` bigint unsigned DEFAULT NULL,
  `grade_level` tinyint unsigned NOT NULL DEFAULT '1',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `target_letters` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `module_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'semua',
  `target_count` tinyint unsigned NOT NULL DEFAULT '3',
  `completed_count` tinyint unsigned NOT NULL DEFAULT '0',
  `due_date` date DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assignments_teacher_id_foreign` (`teacher_id`),
  CONSTRAINT `assignments_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `badges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `badges` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '★',
  `requirement_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `requirement_value` int unsigned NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `badges_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `learning_materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `learning_materials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `grade_level` tinyint unsigned NOT NULL DEFAULT '1',
  `category` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `letter` varchar(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phonetic_hint` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `example_sentence` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order_index` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `learning_materials_letter_index` (`letter`)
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
DROP TABLE IF EXISTS `practice_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `practice_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `learning_material_id` bigint unsigned DEFAULT NULL,
  `assignment_id` bigint unsigned DEFAULT NULL,
  `mode` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'bebas',
  `grade_level` tinyint unsigned NOT NULL DEFAULT '1',
  `module_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `game_type` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_value` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `submitted_value` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT '1',
  `stars_earned` tinyint unsigned NOT NULL DEFAULT '1',
  `feedback_message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `practiced_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `practice_logs_learning_material_id_foreign` (`learning_material_id`),
  KEY `practice_logs_assignment_id_foreign` (`assignment_id`),
  CONSTRAINT `practice_logs_assignment_id_foreign` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE SET NULL,
  CONSTRAINT `practice_logs_learning_material_id_foreign` FOREIGN KEY (`learning_material_id`) REFERENCES `learning_materials` (`id`) ON DELETE SET NULL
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
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `school_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'guru',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
-- Data Awal (Seeder + Contoh Progres)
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
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_31_000001_add_school_to_users_table',2),(5,'2026_12_31_000002_create_learning_materials_table',2),(6,'2026_12_31_000003_create_assignments_table',2),(7,'2026_12_31_000004_create_practice_logs_table',2),(8,'2026_12_31_000005_create_badges_table',2),(9,'2026_12_31_000006_create_app_notifications_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Ibu Sari Wijaya','SDN 1 Harapan Bangsa','guru','guru@literasiceria.sch.id',NULL,'$2y$12$thxfMAR1A2ympzD3KyC48O77aTq7N/YO3ayUzEpQ4qGdc6xfGbMxO',NULL,'2026-12-31 05:52:33','2026-12-31 05:52:33');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `learning_materials` WRITE;
/*!40000 ALTER TABLE `learning_materials` DISABLE KEYS */;
INSERT INTO `learning_materials` VALUES (1,1,'huruf','A','Huruf A — Apel','Apel','A - pel','Ani makan apel merah.',1,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(2,1,'huruf','B','Huruf B — Buku','Buku','Bu - ku','Budi baca buku baru.',2,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(3,1,'huruf','C','Huruf C — Ceri','Ceri','Ce - ri','Citra suka buah ceri.',3,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(4,1,'huruf','D','Huruf D — Dadu','Dadu','Da - du','Dimas main dadu kayu.',4,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(5,1,'huruf','E','Huruf E — Elang','Elang','E - lang','Elang terbang sangat tinggi.',5,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(6,1,'huruf','F','Huruf F — Foto','Foto','Fo - to','Fajar melihat foto kelas.',6,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(7,1,'huruf','G','Huruf G — Gajah','Gajah','Ga - jah','Gajah punya belalai panjang.',7,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(8,1,'huruf','H','Huruf H — Hujan','Hujan','Hu - jan','Hujan turun pada sore hari.',8,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(9,2,'suku_kata','I','Huruf I — Ikan','Ikan','I - kan','Ikan berenang di kolam.',9,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(10,2,'suku_kata','J','Huruf J — Jari','Jari','Ja - ri','Kita punya sepuluh jari.',10,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(11,2,'suku_kata','K','Huruf K — Kuda','Kuda','Ku - da','Kuda berlari di padang.',11,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(12,2,'suku_kata','L','Huruf L — Lampu','Lampu','Lam - pu','Lampu kelas menyala terang.',12,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(13,2,'suku_kata','M','Huruf M — Meja','Meja','Me - ja','Buku diletakkan di meja.',13,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(14,2,'suku_kata','N','Huruf N — Nanas','Nanas','Na - nas','Nanas rasanya manis segar.',14,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(15,3,'kata','O','Huruf O — Obat','Obat','O - bat','Minum obat agar cepat sehat.',15,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(16,3,'kata','P','Huruf P — Pena','Pena','Pe - na','Putri menulis dengan pena.',16,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(17,3,'kata','Q','Huruf Q — Quran','Quran','Qu - ran','Qori membaca dengan lancar.',17,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(18,3,'kata','R','Huruf R — Roda','Roda','Ro - da','Sepeda memiliki dua roda.',18,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(19,3,'kata','S','Huruf S — Susu','Susu','Su - su','Siti minum susu pagi ini.',19,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(20,4,'kata','T','Huruf T — Topi','Topi','To - pi','Tono memakai topi sekolah.',20,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(21,4,'kata','U','Huruf U — Ular','Ular','U - lar','Ular melata di rerumputan.',21,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(22,4,'kalimat','V','Huruf V — Vas','Vas','Vas','Ibu menaruh bunga di vas.',22,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(23,5,'kalimat','W','Huruf W — Wortel','Wortel','Wor - tel','Kelinci suka makan wortel.',23,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(24,5,'kalimat','X','Huruf X — Xilofon','Xilofon','Xi - lo - fon','Xilofon berbunyi merdu sekali.',24,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(25,6,'kalimat','Y','Huruf Y — Yoyo','Yoyo','Yo - yo','Yusuf bermain yoyo warna biru.',25,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(26,6,'kalimat','Z','Huruf Z — Zebra','Zebra','Ze - bra','Zebra memiliki belang hitam putih.',26,'2026-12-31 05:52:34','2026-12-31 05:52:34');
/*!40000 ALTER TABLE `learning_materials` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `assignments` WRITE;
/*!40000 ALTER TABLE `assignments` DISABLE KEYS */;
INSERT INTO `assignments` VALUES (1,1,1,'Huruf b dan d','Latihan membedakan huruf b dan d lewat membaca, menulis, dan main game.','B,D','semua',3,1,'2027-01-05','aktif','2026-12-31 05:52:34','2026-12-31 07:38:23'),(2,1,3,'Membaca Kata & Kalimat','Baca 3 kata dasar dengan suara lantang lalu coba permainan susun kata.','B,K,S','membaca',3,0,'2027-01-07','aktif','2026-12-31 05:52:34','2026-12-31 05:52:34');
/*!40000 ALTER TABLE `assignments` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `badges` WRITE;
/*!40000 ALTER TABLE `badges` DISABLE KEYS */;
INSERT INTO `badges` VALUES (1,'bintang_pertama','Bintang Pertama','Selesaikan latihan literasi pertamamu!','★','stars',1,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(2,'pembaca_hebat','Pembaca Hebat','Selesaikan 3 latihan Membaca & Mendengar dengan benar.','📖','membaca',3,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(3,'penulis_cilik','Penulis Cilik','Selesaikan 3 latihan Menulis huruf di layar.','✏️','menulis',3,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(4,'pintar_semua','Pintar Semua','Coba dan selesaikan ketiga modul (Membaca, Menulis, & Game).','🏆','all_modules',3,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(5,'pemain_hebat','Pemain Hebat','Selesaikan 3 sesi permainan di Main Game.','🎮','game',3,'2026-12-31 05:52:34','2026-12-31 05:52:34');
/*!40000 ALTER TABLE `badges` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `app_notifications` WRITE;
/*!40000 ALTER TABLE `app_notifications` DISABLE KEYS */;
INSERT INTO `app_notifications` VALUES (1,1,'tugas_baru','📌 Tugas Baru dari Ibu Sari Wijaya','Ayo kerjakan latihan \"Huruf b dan d\" (0 dari 3) di Mode Kelas!',0,'2026-12-31 05:52:34','2026-12-31 05:52:34'),(2,2,'pengingat','🌟 Misi Harian Menunggu','Kumpulkan 5 bintang hari ini dari Membaca, Menulis, atau Main Game!',0,'2026-12-31 05:52:34','2026-12-31 05:52:34');
/*!40000 ALTER TABLE `app_notifications` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `practice_logs` WRITE;
/*!40000 ALTER TABLE `practice_logs` DISABLE KEYS */;
INSERT INTO `practice_logs` VALUES (1,2,1,'kelas',1,'membaca',NULL,'B — Buku','B — Buku',1,1,'Hebat! Jawaban untuk \"B — Buku\" sudah tepat!','2026-12-31 07:38:23','2026-12-31 07:38:23','2026-12-31 07:38:23');
/*!40000 ALTER TABLE `practice_logs` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

