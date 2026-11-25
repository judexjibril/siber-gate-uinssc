-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: parkir_kampus
-- ------------------------------------------------------
-- Server version	8.4.3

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

--
-- Table structure for table `cache`
--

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

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('parkir-anpr-kampus-cache-latest_gate_signal','a:9:{s:10:\"trigger_id\";s:41:\"gate_5cddaeea-962e-47e7-8a5e-675d8fc901a2\";s:7:\"command\";s:4:\"OPEN\";s:4:\"nama\";s:36:\"Muhammad Jibril Judex Facti Aliyudin\";s:7:\"nim_nip\";s:10:\"2388010051\";s:15:\"jenis_kendaraan\";s:5:\"Motor\";s:4:\"arah\";s:6:\"KELUAR\";s:10:\"plat_nomor\";s:9:\"E 5678 SS\";s:12:\"triggered_at\";s:19:\"2026-11-26 03:12:08\";s:9:\"timestamp\";i:1795637528;}',1795637588),('parkir-anpr-kampus-cache-scan_cooldown_2388010051','i:1795637528;',1795637538);
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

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

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `counter_calibrations`
--

DROP TABLE IF EXISTS `counter_calibrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `counter_calibrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `jenis_kendaraan` enum('motor','mobil') COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_count` int unsigned NOT NULL,
  `new_count` int unsigned NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `counter_calibrations_user_id_foreign` (`user_id`),
  CONSTRAINT `counter_calibrations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `counter_calibrations`
--

LOCK TABLES `counter_calibrations` WRITE;
/*!40000 ALTER TABLE `counter_calibrations` DISABLE KEYS */;
/*!40000 ALTER TABLE `counter_calibrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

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

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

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

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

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

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_25_000001_create_parking_quotas_table',1),(5,'2026_10_25_000002_create_vehicles_table',1),(6,'2026_10_25_000003_create_parking_logs_table',1),(7,'2026_10_25_000004_create_counter_calibrations_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parking_logs`
--

DROP TABLE IF EXISTS `parking_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parking_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `civitas_id` bigint unsigned DEFAULT NULL,
  `vehicle_id` bigint unsigned DEFAULT NULL,
  `nama_pengendara` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `plat_nomor` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_kendaraan` enum('motor','mobil') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'motor',
  `tipe_pengguna` enum('civitas','tamu') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'civitas',
  `waktu_masuk` datetime NOT NULL,
  `waktu_keluar` datetime DEFAULT NULL,
  `status` enum('IN','OUT') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IN',
  `manual_override_by` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parking_logs_civitas_id_foreign` (`civitas_id`),
  KEY `parking_logs_vehicle_id_foreign` (`vehicle_id`),
  KEY `parking_logs_manual_override_by_foreign` (`manual_override_by`),
  KEY `parking_logs_plat_nomor_index` (`plat_nomor`),
  KEY `parking_logs_tipe_pengguna_index` (`tipe_pengguna`),
  KEY `parking_logs_waktu_masuk_index` (`waktu_masuk`),
  KEY `parking_logs_waktu_keluar_index` (`waktu_keluar`),
  KEY `parking_logs_status_index` (`status`),
  CONSTRAINT `parking_logs_civitas_id_foreign` FOREIGN KEY (`civitas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `parking_logs_manual_override_by_foreign` FOREIGN KEY (`manual_override_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `parking_logs_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parking_logs`
--

LOCK TABLES `parking_logs` WRITE;
/*!40000 ALTER TABLE `parking_logs` DISABLE KEYS */;
INSERT INTO `parking_logs` VALUES (1,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-16 11:51:09','2026-11-16 12:45:50','OUT',NULL,'Akses Scan QR KTM Digital','2026-11-16 05:36:09','2026-11-16 05:45:50'),(2,NULL,NULL,'Drs. H. Mulyadi (Tamu Rektorat)','B 9988 TM','mobil','tamu','2026-11-16 10:36:09',NULL,'IN',2,'Undangan Rapat Rektorat Gedung A','2026-11-16 05:36:09','2026-11-16 05:36:09'),(3,4,3,'Dr. Hendra, M.Kom','D 8888 ABC','mobil','civitas','2026-11-16 07:36:09','2026-11-16 11:36:09','OUT',NULL,'Scan QR Digital Dosen','2026-11-16 05:36:09','2026-11-16 05:36:09'),(4,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-16 12:45:59','2026-11-16 12:55:13','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-16 05:45:59','2026-11-16 05:55:13'),(5,NULL,NULL,'Tamu Rektorat - Prof. Budi','B 1945 RI','mobil','tamu','2026-11-16 12:46:38',NULL,'IN',2,'Kunjungan Kerjasama','2026-11-16 05:46:38','2026-11-16 05:46:38'),(6,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-16 12:55:40','2026-11-16 13:16:20','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-16 05:55:40','2026-11-16 06:16:20'),(7,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-16 13:16:30','2026-11-16 14:17:25','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-16 06:16:30','2026-11-16 07:17:25'),(8,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-16 14:17:47','2026-11-16 14:18:47','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-16 07:17:47','2026-11-16 07:18:47'),(9,6,5,'Muhamad Mahbub','E 3455 PCA','mobil','civitas','2026-11-16 14:23:53','2026-11-16 14:24:17','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-16 07:23:53','2026-11-16 07:24:17'),(10,6,5,'Muhamad Mahbub','E 3455 PCA','mobil','civitas','2026-11-16 14:24:53','2026-11-16 14:26:38','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-16 07:24:53','2026-11-16 07:26:38'),(11,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-23 15:03:05','2026-11-23 15:03:24','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-23 08:03:05','2026-11-23 08:03:24'),(12,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-23 15:04:40','2026-11-23 17:40:32','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-23 08:04:40','2026-11-23 10:40:32'),(13,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-23 17:40:54','2026-11-23 17:42:33','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-23 10:40:54','2026-11-23 10:42:33'),(14,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-23 17:42:52','2026-11-23 18:25:31','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-23 10:42:52','2026-11-23 11:25:31'),(15,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-23 20:17:52','2026-11-25 10:08:04','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-23 13:17:52','2026-11-25 03:08:04'),(16,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-25 10:08:37','2026-11-26 03:11:30','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-25 03:08:37','2026-11-25 20:11:30'),(17,3,1,'Muhammad Jibril Judex Facti Aliyudin','E 5678 SS','motor','civitas','2026-11-26 03:11:35','2026-11-26 03:12:08','OUT',NULL,'Akses Scan QR KTM/ID Digital','2026-11-25 20:11:35','2026-11-25 20:12:08');
/*!40000 ALTER TABLE `parking_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parking_quotas`
--

DROP TABLE IF EXISTS `parking_quotas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parking_quotas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_area` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Area Parkir Kampus UINSSC',
  `kapasitas_motor` int unsigned NOT NULL DEFAULT '150',
  `terisi_motor` int unsigned NOT NULL DEFAULT '0',
  `kapasitas_mobil` int unsigned NOT NULL DEFAULT '40',
  `terisi_mobil` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parking_quotas`
--

LOCK TABLES `parking_quotas` WRITE;
/*!40000 ALTER TABLE `parking_quotas` DISABLE KEYS */;
INSERT INTO `parking_quotas` VALUES (1,'Area Parkir Kampus UINSSC',150,0,40,2,1,'2026-11-16 05:36:09','2026-11-25 20:12:08');
/*!40000 ALTER TABLE `parking_quotas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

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

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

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

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('aTB35vYsG87Xjm3hhkFOOAwd3hd4NNoHaA8eI3qx',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9444','eyJfdG9rZW4iOiIxTWtMNEF0RkRxYk5EQUVHQVQ1YlhRQXNac0dobXhvQnRXTk1lREczIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMVwvcGFya2lyLWthbXB1c1wvcHVibGljXC9zbG90cyIsInJvdXRlIjoicHVibGljLnNsb3RzIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795631210),('Hoyi7ixTGYYz9ia77o4T5u0kGbjIQWu5C0f2eZFh',NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJQWjNsMHpwdzNNV3JBdnN5Mk1hN2tYOFRhSDRxQ0c2OFl1Mm1MQm9CIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0XC9wYXJraXIta2FtcHVzXC9wdWJsaWMiLCJyb3V0ZSI6ImhvbWUifX0=',1795637584),('ikkijRQNsl5uUIFaPO5az8Cmmc1J3MXr5Kuz9eme',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJWVHZWd2docFNqeVV5bDRZM3ByN2tOaGx3dDNhc01MYkY2WGNXM0IyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMVwvcGFya2lyLWthbXB1c1wvcHVibGljIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795631245),('o4VRm5DpovVoGty94t4a4jZ7rJ0aHrWLqhBqrNow',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9444','eyJfdG9rZW4iOiI4T2NlS3psbm1vVXpxTUFOcWVOdVBmVFJueFhtdDNFOWVKOGt1YzVVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMVwvcGFya2lyLWthbXB1c1wvcHVibGljIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795631209),('slsxh4yxrXaOXm8RjVwAIPhgfI8uWCeZXbXKM6zB',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT; Windows NT 10.0; en-US) WindowsPowerShell/5.1.26100.9444','eyJfdG9rZW4iOiJteTN6ZDZnRmdVZnVkUnV6SHNUS2pxSTRWMk91aENROHRLaENLOW11IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMVwvcGFya2lyLWthbXB1c1wvcHVibGljXC9yZWdpc3Rlci12ZWhpY2xlIiwicm91dGUiOiJwdWJsaWMucmVnaXN0ZXJfdmVoaWNsZV9hbGlhcyJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1795631210),('trdDsV5HyuSnosOmCF6IPqAJXsO6pCzsRQUidevR',1,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiIxajAyb0djNHNIRXB6aW4xdDRMZ0JKOVl6VmZVUnZuNTlVWThMSjFQIiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0XC9wYXJraXIta2FtcHVzXC9wdWJsaWNcL2xvZ3MiLCJyb3V0ZSI6ImxvZ3MuaW5kZXgifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiZDMwYzEzZjY3NTQ1MmIxZWE1MDM0NmVkMjhiY2EzNzBiMjVjMTJiY2NlOTcxZWJiNzFiZmJiNjU2N2E2ZWY5NCJ9',1795632411),('v5A5jeRwbxkXKgzXdskjLPxphcVEG7NEuMcUpLeX',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ1MUh2VExvQWVEWXdhMUFyRnNqNUpJQzR1STd3cE9OS0V1SW1YWlJ2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMVwvcGFya2lyLWthbXB1c1wvcHVibGljIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1795631262);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nim_nip` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'NIM Mahasiswa atau NIP Dosen/Staff',
  `nama_lengkap` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','security','mahasiswa','dosen','staff') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mahasiswa',
  `is_verified` tinyint(1) NOT NULL DEFAULT '1',
  `phone_number` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_nim_nip_unique` (`nim_nip`),
  KEY `users_nim_nip_index` (`nim_nip`),
  KEY `users_role_index` (`role`),
  KEY `users_is_verified_index` (`is_verified`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'ADM-001','Administrator Kampus','Administrator Kampus','admin@uinssc.ac.id','$2y$12$bcsB1b19illRbSeOD176v.xPtaO8ZfBgokVwKsng.DCiletauX7uy','admin',1,'081234567890',NULL,NULL,'2026-11-16 05:36:08','2026-11-16 05:36:08'),(2,'SEC-002','Petugas Gerbang Utama','Petugas Gerbang Utama','security@uinssc.ac.id','$2y$12$hc7lddMpAHapurMPlsDun.sR7FDjEt5vk9vYPq92CyyPIYwQvzuYi','security',1,'081298765432',NULL,NULL,'2026-11-16 05:36:08','2026-11-16 05:36:08'),(3,'2388010051','Muhammad Jibril Judex Facti Aliyudin','Muhammad Jibril Judex Facti Aliyudin','2388010051@student.uinssc.ac.id','$2y$12$.itwLyyFpYAtx9VXRPm/KOwv9mkDPtc3iwXhulTVRDyE.nHPhXJxK','mahasiswa',1,'082111223344',NULL,NULL,'2026-11-16 05:36:08','2026-11-23 11:18:13'),(4,'198501102010121001','Dr. Hendra, M.Kom','Dr. Hendra, M.Kom','hendra@uinssc.ac.id','$2y$12$U51YfJ8ltEvnpoEh6RP88u9oQDqn.L11h0rqfiBA5QalFxKnvsjMm','dosen',1,'081333444555',NULL,NULL,'2026-11-16 05:36:08','2026-11-16 05:36:08'),(5,'199003152015041002','Siti Rahmawati, S.Kom','Siti Rahmawati, S.Kom','staff@uinssc.ac.id','$2y$12$LfqfD4Dl.DE4./ckRN0WIeePI3i.cs64F5OPy6MK9L8FljKSwFc.O','staff',1,'081777888999',NULL,NULL,'2026-11-16 05:36:09','2026-11-16 05:36:09'),(6,'2388010014','Muhamad Mahbub','Muhamad Mahbub','mahbub@uinssc.ac.id','$2y$12$FofbWj3JNSDy/PJWI09AieVxUh2G4.Q2v8IhDBZYrXzm94ScwXK32','mahasiswa',1,'0812135678910',NULL,NULL,'2026-11-16 07:22:26','2026-11-16 07:22:26'),(7,'2388010023','Dicky Dermawan','Dicky Dermawan','dicky@uinssc.ac.id','$2y$12$IlpDI5uwi8VomnEYst.znerRY7iv8RmiEfyRIrot3OuVhBgPze0aC','mahasiswa',1,'0812135678899',NULL,NULL,'2026-11-23 09:58:37','2026-11-23 10:01:55'),(8,'2388099777','Civitas 2388099777','Civitas 2388099777','2388099777@student.uinssc.ac.id','$2y$12$8sA6bOPkck0DDKR4m7hxhuZ/.z2kjm1EWgYhdGX6fY6IxLtMTyA/O','mahasiswa',1,NULL,NULL,NULL,'2026-11-23 11:19:41','2026-11-23 11:19:41');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicles`
--

DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `civitas_id` bigint unsigned NOT NULL,
  `plat_nomor` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: B 1234 XYZ',
  `jenis_kendaraan` enum('motor','mobil') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'motor',
  `brand_model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Merk/Tipe misal Vario 160 / Avanza',
  `color` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Kendaraan utama untuk auto-gate QR',
  `verification_status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vehicles_civitas_id_foreign` (`civitas_id`),
  KEY `vehicles_jenis_kendaraan_index` (`jenis_kendaraan`),
  KEY `vehicles_is_primary_index` (`is_primary`),
  KEY `vehicles_plat_nomor_index` (`plat_nomor`),
  CONSTRAINT `vehicles_civitas_id_foreign` FOREIGN KEY (`civitas_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicles`
--

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;
INSERT INTO `vehicles` VALUES (1,3,'E 5678 SS','motor','Honda Vario 160','Hitam',1,'approved','2026-11-16 05:36:09','2026-11-16 05:36:09'),(2,3,'B 1234 XYZ','mobil','Honda HR-V','Putih',0,'approved','2026-11-16 05:36:09','2026-11-16 05:36:09'),(3,4,'D 8888 ABC','mobil','Toyota Innova Zenix','Silver',1,'approved','2026-11-16 05:36:09','2026-11-16 05:36:09'),(4,5,'E 1290 XY','motor','Yamaha Fazzio','Tosca',1,'approved','2026-11-16 05:36:09','2026-11-16 05:36:09'),(5,6,'E 3455 PCA','mobil','KONIGSEG','HITAM',1,'approved','2026-11-16 07:22:26','2026-11-16 07:22:26'),(6,7,'E 2133 KT','motor','Vespa','Hijau',1,'approved','2026-11-23 09:58:37','2026-11-23 10:01:55');
/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'parkir_kampus'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-26  3:20:12
