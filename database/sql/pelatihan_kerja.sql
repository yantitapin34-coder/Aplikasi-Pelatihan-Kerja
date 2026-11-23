-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: pelatihan_kerja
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
-- Table structure for table `alumnis`
--

DROP TABLE IF EXISTS `alumnis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alumnis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `peserta_pelatihan_id` bigint unsigned NOT NULL,
  `peserta_id` bigint unsigned NOT NULL,
  `pelatihan_id` bigint unsigned NOT NULL,
  `nomor_sertifikat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_ijazah` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lulus` date NOT NULL,
  `nilai_akhir` decimal(5,2) NOT NULL DEFAULT '0.00',
  `predikat` enum('Sangat Memuaskan','Memuaskan','Cukup') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Cukup',
  `tahun_lulus` smallint unsigned NOT NULL,
  `status_alumni` enum('Belum Bekerja','Proses Penempatan','Terpenempatan','Bekerja Mandiri') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Belum Bekerja',
  `no_hp_aktif` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_aktif` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat_domisili` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `alumnis_peserta_pelatihan_id_unique` (`peserta_pelatihan_id`),
  UNIQUE KEY `alumnis_nomor_sertifikat_unique` (`nomor_sertifikat`),
  UNIQUE KEY `alumnis_nomor_ijazah_unique` (`nomor_ijazah`),
  KEY `alumnis_peserta_id_foreign` (`peserta_id`),
  KEY `alumnis_pelatihan_id_foreign` (`pelatihan_id`),
  CONSTRAINT `alumnis_pelatihan_id_foreign` FOREIGN KEY (`pelatihan_id`) REFERENCES `pelatihans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `alumnis_peserta_id_foreign` FOREIGN KEY (`peserta_id`) REFERENCES `pesertas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `alumnis_peserta_pelatihan_id_foreign` FOREIGN KEY (`peserta_pelatihan_id`) REFERENCES `peserta_pelatihans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `alumnis`
--

LOCK TABLES `alumnis` WRITE;
/*!40000 ALTER TABLE `alumnis` DISABLE KEYS */;
INSERT INTO `alumnis` VALUES (1,1,2,1,'SR-DBT-01-2026-0001','SK-DBT-01-00001','2026-08-14',90.40,'Sangat Memuaskan',2026,'Terpenempatan','082151100002','ahmad-hairani@mail.com','Jl. Trans Kalimantan Km 15 No. 8, Kel. Marampiau, Kec. Candi Laras Selatan, Tapin, Kalimantan Selatan','2026-11-03 23:54:35','2026-11-03 23:54:35'),(2,3,3,3,'SR-EXC-01-2026-0002','SK-EXC-01-00002','2026-09-25',86.40,'Memuaskan',2026,'Terpenempatan','082151100003','randi-afrijal-maulana@mail.com','Jl. Raya Bungur No. 21, Kel. Linuh, Kec. Bungur, Tapin, Kalimantan Selatan','2026-11-03 23:54:35','2026-11-03 23:54:35'),(3,4,1,4,'SR-SAS-01-2026-0003','SK-SAS-01-00003','2026-06-26',90.80,'Sangat Memuaskan',2026,'Proses Penempatan','082151100001','ety-sri-rahayu@mail.com','Jl. Padat Karya No. 12, Kel. Shabah, Kec. Bungur, Tapin, Kalimantan Selatan','2026-11-03 23:54:35','2026-11-03 23:54:35');
/*!40000 ALTER TABLE `alumnis` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Table structure for table `hasil_tests`
--

DROP TABLE IF EXISTS `hasil_tests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hasil_tests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pendaftaran_id` bigint unsigned NOT NULL,
  `nomor_ujian` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_ujian` date NOT NULL,
  `nilai_tulis` decimal(5,2) NOT NULL DEFAULT '0.00',
  `nilai_praktik` decimal(5,2) NOT NULL DEFAULT '0.00',
  `nilai_akhir` decimal(5,2) NOT NULL DEFAULT '0.00',
  `batas_lulus` tinyint unsigned NOT NULL DEFAULT '70',
  `status` enum('Lulus','Tidak Lulus') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Tidak Lulus',
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hasil_tests_pendaftaran_id_unique` (`pendaftaran_id`),
  UNIQUE KEY `hasil_tests_nomor_ujian_unique` (`nomor_ujian`),
  CONSTRAINT `hasil_tests_pendaftaran_id_foreign` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftarans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hasil_tests`
--

LOCK TABLES `hasil_tests` WRITE;
/*!40000 ALTER TABLE `hasil_tests` DISABLE KEYS */;
INSERT INTO `hasil_tests` VALUES (1,1,'TK-2026-0001','2026-04-07',88.00,92.00,90.40,70,'Lulus','Dinyatakan lulus seleksi kompetensi','2026-11-03 23:54:35','2026-11-03 23:54:35'),(2,2,'TK-2026-0002','2026-09-08',76.00,82.00,79.60,70,'Lulus','Dinyatakan lulus seleksi kompetensi','2026-11-03 23:54:35','2026-11-03 23:54:35'),(3,3,'TK-2026-0003','2026-05-12',84.00,88.00,86.40,70,'Lulus','Dinyatakan lulus seleksi kompetensi','2026-11-03 23:54:35','2026-11-03 23:54:35'),(4,4,'TK-2026-0004','2026-03-03',92.00,90.00,90.80,70,'Lulus','Dinyatakan lulus seleksi kompetensi','2026-11-03 23:54:35','2026-11-03 23:54:35'),(5,6,'TK-2026-0005','2026-08-04',80.00,84.00,82.40,70,'Lulus','Dinyatakan lulus seleksi kompetensi','2026-11-03 23:54:35','2026-11-03 23:54:35'),(6,7,'TK-2026-0006','2026-10-06',78.00,74.00,75.60,70,'Lulus','Dinyatakan lulus seleksi kompetensi','2026-11-03 23:54:35','2026-11-03 23:54:35'),(7,8,'TK-2026-0007','2026-04-07',62.00,58.00,59.60,70,'Tidak Lulus','Belum mencapai batas nilai kelulusan','2026-11-03 23:54:35','2026-11-03 23:54:35');
/*!40000 ALTER TABLE `hasil_tests` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_12_000100_create_pelatihans_table',1),(5,'2026_10_12_000110_create_pesertas_table',1),(6,'2026_10_12_000200_create_pendaftarans_table',1),(7,'2026_10_12_000210_create_pendaftaran_berkases_table',1),(8,'2026_10_12_000300_create_hasil_tests_table',1),(9,'2026_10_12_000400_create_peserta_pelatihans_table',1),(10,'2026_10_12_000500_create_alumnis_table',1),(11,'2026_10_12_000600_create_penempatans_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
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
-- Table structure for table `pelatihans`
--

DROP TABLE IF EXISTS `pelatihans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pelatihans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_pelatihan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_pelatihan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kejuruan` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bidang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instruktur` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jam_pelatihan` int unsigned NOT NULL DEFAULT '40',
  `kuota` int unsigned NOT NULL DEFAULT '20',
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `lokasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `status` enum('Rencana','Pelaksanaan','Selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Rencana',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pelatihans_kode_pelatihan_unique` (`kode_pelatihan`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelatihans`
--

LOCK TABLES `pelatihans` WRITE;
/*!40000 ALTER TABLE `pelatihans` DISABLE KEYS */;
INSERT INTO `pelatihans` VALUES (1,'DBT-01','Mengemudi Dam Truck Tronton Ban 10 (Angkatan I)','dam_truck','Operator Alat Berat','Slamet Riyadi',240,16,'2026-04-06','2026-08-14','Balai Desa Pamatang, Kec. Binuang','Teori dan praktik mengemudi dam truck tronton ban 10: pemeriksaan unit, manuver muatan, keselamatan kerja, dan etika berlalu lintas di jalan umum.','Selesai','2026-11-03 23:54:33','2026-11-03 23:54:33'),(2,'DBT-02','Mengemudi Dam Truck Tronton Ban 10 (Angkatan II)','dam_truck','Operator Alat Berat','Slamet Riyadi',240,16,'2026-09-07','2027-01-29','Balai Desa Bangkal, Kec. Bakarangan','Angkatan lanjutan dengan bobot praktik lebih besar, termasuk penguasaan medan kerja tambang dan proyek infrastruktur.','Pelaksanaan','2026-11-03 23:54:33','2026-11-03 23:54:33'),(3,'EXC-01','Pengoperasian Excavator Dasar','excavator','Operator Alat Berat','Ahmad Maulana, S.T',200,16,'2026-05-11','2026-09-25','Balai Desa Lok Tamang, Kec. Lokpaikat','Pengenalan komponen excavator, teknik menggali, meratakan, memuat material, perawatan harian, dan standar K3 operator alat berat.','Selesai','2026-11-03 23:54:33','2026-11-03 23:54:33'),(4,'SAS-01','Kriya Sasirangan Khas Kalimantan Selatan','sasirangan','Kriya Tekstil & Menjahit','Lia Anggraini, S.Pd',160,16,'2026-03-02','2026-06-26','Balai Desa Sambi, Kec. Tapin Tengah','Teknik jelujur (kunci) khas sasirangan, pewarnaan, motif tradisional Kalsel, sampai menjadi kain lembaran dan produk jadi seperti baju dan tas.','Selesai','2026-11-03 23:54:33','2026-11-03 23:54:33'),(5,'KTC-01','Tata Rias Wajah & Perawatan Kecantikan','kecantikan','Tata Rias & Salon','Rina Wati, A.Md',150,16,'2026-08-03','2026-12-18','Balai Desa Waru, Kec. Salam Babaris','Perawatan wajah dan kulit, tata rias sehari-hari hingga acara resmi, hairdo dasar, serta pelayanan pelanggan di salon.','Pelaksanaan','2026-11-03 23:54:33','2026-11-03 23:54:33'),(6,'BKT-01','Perakitan Buket Bunga & Hampers','buket','Kriya Bunga & Hiasan','Dewi Anggraini',120,16,'2026-10-05','2027-01-22','Balai Desa Baringin, Kec. Piani','Merangkai bunga segar dan artificial, memilih bahan pembungkus, mengemas buket serta hampers siap jual untuk acara dan oleh-oleh khas Tapin.','Pelaksanaan','2026-11-03 23:54:33','2026-11-03 23:54:33'),(7,'SAS-02','Kriya Sasirangan Khas Kalimantan Selatan (Angkatan II)','sasirangan','Kriya Tekstil & Menjahit','Lia Anggraini, S.Pd',160,16,'2026-11-16','2027-03-26','Balai Desa Kedawitan, Kec. Candi Laras Selatan','Angkatan kedua dengan tambahan materi pewarnaan alami dan pemasaran produk sasirangan secara daring.','Rencana','2026-11-03 23:54:33','2026-11-03 23:54:33');
/*!40000 ALTER TABLE `pelatihans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pendaftaran_berkases`
--

DROP TABLE IF EXISTS `pendaftaran_berkases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pendaftaran_berkases` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pendaftaran_id` bigint unsigned NOT NULL,
  `jenis` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_file` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ukuran` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pendaftaran_berkases_pendaftaran_id_jenis_unique` (`pendaftaran_id`,`jenis`),
  CONSTRAINT `pendaftaran_berkases_pendaftaran_id_foreign` FOREIGN KEY (`pendaftaran_id`) REFERENCES `pendaftarans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pendaftaran_berkases`
--

LOCK TABLES `pendaftaran_berkases` WRITE;
/*!40000 ALTER TABLE `pendaftaran_berkases` DISABLE KEYS */;
INSERT INTO `pendaftaran_berkases` VALUES (1,1,'ktp','ahmad-hairani-ktp.png','pendaftaran/1/ktp-r71NaPKt.png',3560,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(2,1,'kk','ahmad-hairani-kk.png','pendaftaran/1/kk-U5pZJGcG.png',3684,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(3,1,'ijazah','ahmad-hairani-ijazah.png','pendaftaran/1/ijazah-m1MacwH2.png',3704,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(4,1,'ak1','ahmad-hairani-ak1.png','pendaftaran/1/ak1-7DCGTVFE.png',3762,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(5,1,'pas_foto','ahmad-hairani-pas-foto.png','pendaftaran/1/pas-foto-UGLNje11.png',3614,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(6,1,'surat_sehat','ahmad-hairani-surat-sehat.png','pendaftaran/1/surat-sehat-CiciEEyJ.png',3594,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(7,1,'sim_b2','ahmad-hairani-sim-b2.png','pendaftaran/1/sim-b2-TGBPWfXc.png',3676,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(8,2,'ktp','ahmad-hairani-ktp.png','pendaftaran/2/ktp-3tQadWks.png',3560,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(9,2,'kk','ahmad-hairani-kk.png','pendaftaran/2/kk-YKEXkPjb.png',3684,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(10,2,'ijazah','ahmad-hairani-ijazah.png','pendaftaran/2/ijazah-TAI79W3v.png',3704,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(11,2,'ak1','ahmad-hairani-ak1.png','pendaftaran/2/ak1-9rVzdBMf.png',3762,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(12,2,'pas_foto','ahmad-hairani-pas-foto.png','pendaftaran/2/pas-foto-0f4U346s.png',3614,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(13,2,'surat_sehat','ahmad-hairani-surat-sehat.png','pendaftaran/2/surat-sehat-ouEgGfay.png',3594,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(14,2,'sim_b2','ahmad-hairani-sim-b2.png','pendaftaran/2/sim-b2-uGibpJlE.png',3676,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(15,3,'ktp','randi-afrijal-maulana-ktp.png','pendaftaran/3/ktp-BQcm3LIO.png',3674,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(16,3,'kk','randi-afrijal-maulana-kk.png','pendaftaran/3/kk-7NCoBb3p.png',3797,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(17,3,'ijazah','randi-afrijal-maulana-ijazah.png','pendaftaran/3/ijazah-nIQmZNs1.png',3816,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(18,3,'ak1','randi-afrijal-maulana-ak1.png','pendaftaran/3/ak1-RO7c9axd.png',3874,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(19,3,'pas_foto','randi-afrijal-maulana-pas-foto.png','pendaftaran/3/pas-foto-pE8rHgFJ.png',3728,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(20,3,'surat_sehat','randi-afrijal-maulana-surat-sehat.png','pendaftaran/3/surat-sehat-TdEJ2CwU.png',3708,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(21,3,'skck','randi-afrijal-maulana-skck.png','pendaftaran/3/skck-YioFshqD.png',3922,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(22,4,'ktp','ety-sri-rahayu-ktp.png','pendaftaran/4/ktp-Wl1q8nvD.png',3585,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(23,4,'kk','ety-sri-rahayu-kk.png','pendaftaran/4/kk-KVwuNEA3.png',3712,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(24,4,'ijazah','ety-sri-rahayu-ijazah.png','pendaftaran/4/ijazah-EOEqmNAo.png',3731,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(25,4,'ak1','ety-sri-rahayu-ak1.png','pendaftaran/4/ak1-YzlYEHBp.png',3789,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(26,4,'pas_foto','ety-sri-rahayu-pas-foto.png','pendaftaran/4/pas-foto-CTyKPYvL.png',3638,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(27,4,'izin_ortu','ety-sri-rahayu-izin-ortu.png','pendaftaran/4/izin-ortu-kUvZwWFG.png',3739,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(28,5,'ktp','ety-sri-rahayu-ktp.png','pendaftaran/5/ktp-j5CnPsGx.png',3585,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(29,5,'kk','ety-sri-rahayu-kk.png','pendaftaran/5/kk-NXmNB2BV.png',3712,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(30,5,'ijazah','ety-sri-rahayu-ijazah.png','pendaftaran/5/ijazah-gfsclY5u.png',3731,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(31,5,'ak1','ety-sri-rahayu-ak1.png','pendaftaran/5/ak1-fJt5TGT9.png',3789,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(32,5,'pas_foto','ety-sri-rahayu-pas-foto.png','pendaftaran/5/pas-foto-w79X3Hgn.png',3638,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(33,5,'izin_ortu','ety-sri-rahayu-izin-ortu.png','pendaftaran/5/izin-ortu-lIEefXkD.png',3739,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(34,6,'ktp','eni-wahyuni-ktp.png','pendaftaran/6/ktp-lih48XnM.png',3527,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(35,6,'kk','eni-wahyuni-kk.png','pendaftaran/6/kk-orBnb4jj.png',3652,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(36,6,'ijazah','eni-wahyuni-ijazah.png','pendaftaran/6/ijazah-FTYQr8Tx.png',3671,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(37,6,'ak1','eni-wahyuni-ak1.png','pendaftaran/6/ak1-hPjHQ2cJ.png',3730,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(38,6,'pas_foto','eni-wahyuni-pas-foto.png','pendaftaran/6/pas-foto-WadU2wQ1.png',3582,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(39,6,'surat_sehat','eni-wahyuni-surat-sehat.png','pendaftaran/6/surat-sehat-4hofGk3L.png',3561,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(40,6,'izin_ortu','eni-wahyuni-izin-ortu.png','pendaftaran/6/izin-ortu-Bm6BqJyF.png',3681,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(41,7,'ktp','nadiatul-ikrimah-ktp.png','pendaftaran/7/ktp-6Nczn6X3.png',3610,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(42,7,'kk','nadiatul-ikrimah-kk.png','pendaftaran/7/kk-Ndkewyoq.png',3734,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(43,7,'ijazah','nadiatul-ikrimah-ijazah.png','pendaftaran/7/ijazah-585cETan.png',3754,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(44,7,'ak1','nadiatul-ikrimah-ak1.png','pendaftaran/7/ak1-zIxB0agR.png',3814,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(45,7,'pas_foto','nadiatul-ikrimah-pas-foto.png','pendaftaran/7/pas-foto-NuYBLe7u.png',3666,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(46,7,'izin_ortu','nadiatul-ikrimah-izin-ortu.png','pendaftaran/7/izin-ortu-y0ngLhSF.png',3763,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(47,7,'portofolio','nadiatul-ikrimah-portofolio.png','pendaftaran/7/portofolio-G83bIpho.png',3674,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(48,8,'ktp','eni-wahyuni-ktp.png','pendaftaran/8/ktp-C2fZypoI.png',3527,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(49,8,'kk','eni-wahyuni-kk.png','pendaftaran/8/kk-bmYa27xw.png',3652,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(50,8,'ijazah','eni-wahyuni-ijazah.png','pendaftaran/8/ijazah-i6tbzC1k.png',3671,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(51,8,'ak1','eni-wahyuni-ak1.png','pendaftaran/8/ak1-8EmMrMFz.png',3730,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(52,8,'pas_foto','eni-wahyuni-pas-foto.png','pendaftaran/8/pas-foto-yiV4jDMB.png',3582,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(53,8,'surat_sehat','eni-wahyuni-surat-sehat.png','pendaftaran/8/surat-sehat-h6yOU4RF.png',3561,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(54,8,'sim_b2','eni-wahyuni-sim-b2.png','pendaftaran/8/sim-b2-lLXxEGg0.png',3641,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(55,9,'ktp','nadiatul-ikrimah-ktp.png','pendaftaran/9/ktp-eKd3mVBK.png',3610,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(56,9,'kk','nadiatul-ikrimah-kk.png','pendaftaran/9/kk-Ojq1sEYa.png',3734,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(57,9,'ijazah','nadiatul-ikrimah-ijazah.png','pendaftaran/9/ijazah-hAUiBQUT.png',3754,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(58,9,'ak1','nadiatul-ikrimah-ak1.png','pendaftaran/9/ak1-VJ1C6AaE.png',3814,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(59,9,'pas_foto','nadiatul-ikrimah-pas-foto.png','pendaftaran/9/pas-foto-0SlzHNnh.png',3666,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(60,9,'surat_sehat','nadiatul-ikrimah-surat-sehat.png','pendaftaran/9/surat-sehat-qORxE1vF.png',3645,'2026-11-03 23:54:36','2026-11-03 23:54:36'),(61,9,'sim_b2','nadiatul-ikrimah-sim-b2.png','pendaftaran/9/sim-b2-gw3oF0SI.png',3727,'2026-11-03 23:54:36','2026-11-03 23:54:36');
/*!40000 ALTER TABLE `pendaftaran_berkases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pendaftarans`
--

DROP TABLE IF EXISTS `pendaftarans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pendaftarans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_pendaftaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `peserta_id` bigint unsigned NOT NULL,
  `pelatihan_id` bigint unsigned NOT NULL,
  `tanggal_daftar` date NOT NULL,
  `status` enum('Disetujui','Ditolak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Disetujui',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pendaftarans_peserta_id_pelatihan_id_unique` (`peserta_id`,`pelatihan_id`),
  UNIQUE KEY `pendaftarans_nomor_pendaftaran_unique` (`nomor_pendaftaran`),
  KEY `pendaftarans_pelatihan_id_foreign` (`pelatihan_id`),
  CONSTRAINT `pendaftarans_pelatihan_id_foreign` FOREIGN KEY (`pelatihan_id`) REFERENCES `pelatihans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `pendaftarans_peserta_id_foreign` FOREIGN KEY (`peserta_id`) REFERENCES `pesertas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pendaftarans`
--

LOCK TABLES `pendaftarans` WRITE;
/*!40000 ALTER TABLE `pendaftarans` DISABLE KEYS */;
INSERT INTO `pendaftarans` VALUES (1,'PK-202604-0001',2,1,'2026-03-16','Disetujui','Berkas lengkap, peserta lolos seleksi administrasi.','2026-11-03 23:54:35','2026-11-03 23:54:35'),(2,'PK-202609-0002',2,2,'2026-08-17','Disetujui','Berkas lengkap, peserta lolos seleksi administrasi.','2026-11-03 23:54:35','2026-11-03 23:54:35'),(3,'PK-202605-0003',3,3,'2026-04-20','Disetujui','Berkas lengkap, peserta lolos seleksi administrasi.','2026-11-03 23:54:35','2026-11-03 23:54:35'),(4,'PK-202603-0004',1,4,'2026-02-09','Disetujui','Berkas lengkap, peserta lolos seleksi administrasi.','2026-11-03 23:54:35','2026-11-03 23:54:35'),(5,'PK-202611-0005',1,7,'2026-10-26','Disetujui','Berkas lengkap, peserta lolos seleksi administrasi.','2026-11-03 23:54:35','2026-11-03 23:54:35'),(6,'PK-202608-0006',4,5,'2026-07-13','Disetujui','Berkas lengkap, peserta lolos seleksi administrasi.','2026-11-03 23:54:35','2026-11-03 23:54:35'),(7,'PK-202610-0007',5,6,'2026-09-14','Disetujui','Berkas lengkap, peserta lolos seleksi administrasi.','2026-11-03 23:54:35','2026-11-03 23:54:35'),(8,'PK-202604-0008',4,1,'2026-03-16','Disetujui','Berkas lengkap, peserta lolos seleksi administrasi.','2026-11-03 23:54:35','2026-11-03 23:54:35'),(9,'PK-202604-0009',5,1,'2026-03-16','Ditolak','NIK pada formulir tidak cocok dengan KTP yang dilampirkan, silakan daftar ulang.','2026-11-03 23:54:35','2026-11-03 23:54:35');
/*!40000 ALTER TABLE `pendaftarans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penempatans`
--

DROP TABLE IF EXISTS `penempatans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penempatans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_penempatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alumni_id` bigint unsigned NOT NULL,
  `peserta_id` bigint unsigned NOT NULL,
  `nama_perusahaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi_kerja` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_penempatan` date NOT NULL,
  `tanggal_akhir_kontrak` date DEFAULT NULL,
  `skema` enum('Kontrak','Tetap','Magang Berbayar','Outsourcing') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Kontrak',
  `status` enum('Diproses','Ditempatkan','Bekerja','Selesai Kontrak') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Diproses',
  `penanggung_jawab` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penempatans_nomor_penempatan_unique` (`nomor_penempatan`),
  KEY `penempatans_alumni_id_foreign` (`alumni_id`),
  KEY `penempatans_peserta_id_foreign` (`peserta_id`),
  CONSTRAINT `penempatans_alumni_id_foreign` FOREIGN KEY (`alumni_id`) REFERENCES `alumnis` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penempatans_peserta_id_foreign` FOREIGN KEY (`peserta_id`) REFERENCES `pesertas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penempatans`
--

LOCK TABLES `penempatans` WRITE;
/*!40000 ALTER TABLE `penempatans` DISABLE KEYS */;
INSERT INTO `penempatans` VALUES (1,'TP-2026-0001',1,2,'CV Karya Alta Konstruksi','Pengemudi Dump Truck','Rantau, Kalimantan Selatan','2026-08-28','2027-08-14','Tetap','Bekerja','Petugas Penempatan Kerja','Ditempatkan melalui MoU antara Disnaker Kabupaten Tapin dan dunia usaha.','2026-11-03 23:54:35','2026-11-03 23:54:35'),(2,'TP-2026-0002',2,3,'PT Tambang Banua Sejahtera','Operator Excavator','Rantau, Kalimantan Selatan','2026-10-09','2027-09-25','Kontrak','Ditempatkan','Petugas Penempatan Kerja','Ditempatkan melalui MoU antara Disnaker Kabupaten Tapin dan dunia usaha.','2026-11-03 23:54:35','2026-11-03 23:54:35'),(3,'TP-2026-0003',3,1,'Kelompok Sasirangan Mawar Banci','Pengrajin Sasirangan','Rantau, Kalimantan Selatan','2026-07-10','2027-06-26','Kontrak','Diproses','Petugas Penempatan Kerja','Menunggu pencocokan berkas dengan perusahaan pasangan.','2026-11-03 23:54:35','2026-11-03 23:54:35');
/*!40000 ALTER TABLE `penempatans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `peserta_pelatihans`
--

DROP TABLE IF EXISTS `peserta_pelatihans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `peserta_pelatihans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nomor_induk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hasil_test_id` bigint unsigned NOT NULL,
  `pelatihan_id` bigint unsigned NOT NULL,
  `peserta_id` bigint unsigned NOT NULL,
  `rombel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_masuk` date NOT NULL,
  `kehadiran` decimal(5,2) NOT NULL DEFAULT '0.00',
  `status` enum('Aktif','Selesai','Keluar') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `peserta_pelatihans_nomor_induk_unique` (`nomor_induk`),
  UNIQUE KEY `peserta_pelatihans_hasil_test_id_unique` (`hasil_test_id`),
  KEY `peserta_pelatihans_pelatihan_id_foreign` (`pelatihan_id`),
  KEY `peserta_pelatihans_peserta_id_foreign` (`peserta_id`),
  CONSTRAINT `peserta_pelatihans_hasil_test_id_foreign` FOREIGN KEY (`hasil_test_id`) REFERENCES `hasil_tests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `peserta_pelatihans_pelatihan_id_foreign` FOREIGN KEY (`pelatihan_id`) REFERENCES `pelatihans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `peserta_pelatihans_peserta_id_foreign` FOREIGN KEY (`peserta_id`) REFERENCES `pesertas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `peserta_pelatihans`
--

LOCK TABLES `peserta_pelatihans` WRITE;
/*!40000 ALTER TABLE `peserta_pelatihans` DISABLE KEYS */;
INSERT INTO `peserta_pelatihans` VALUES (1,'DBT-01-001',1,1,2,'A','2026-04-06',96.00,'Selesai','Menyelesaikan seluruh materi dan proyek akhir','2026-11-03 23:54:35','2026-11-03 23:54:35'),(2,'DBT-02-001',2,2,2,'A','2026-09-07',82.00,'Aktif',NULL,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(3,'EXC-01-001',3,3,3,'A','2026-05-11',96.00,'Selesai','Menyelesaikan seluruh materi dan proyek akhir','2026-11-03 23:54:35','2026-11-03 23:54:35'),(4,'SAS-01-001',4,4,1,'A','2026-03-02',96.00,'Selesai','Menyelesaikan seluruh materi dan proyek akhir','2026-11-03 23:54:35','2026-11-03 23:54:35'),(5,'KTC-01-001',5,5,4,'A','2026-08-03',82.00,'Aktif',NULL,'2026-11-03 23:54:35','2026-11-03 23:54:35'),(6,'BKT-01-001',6,6,5,'A','2026-10-05',82.00,'Aktif',NULL,'2026-11-03 23:54:35','2026-11-03 23:54:35');
/*!40000 ALTER TABLE `peserta_pelatihans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pesertas`
--

DROP TABLE IF EXISTS `pesertas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pesertas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `pendidikan_terakhir` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `program_studi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `kelurahan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kecamatan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kota` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provinsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pesertas_user_id_unique` (`user_id`),
  UNIQUE KEY `pesertas_nik_unique` (`nik`),
  CONSTRAINT `pesertas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pesertas`
--

LOCK TABLES `pesertas` WRITE;
/*!40000 ALTER TABLE `pesertas` DISABLE KEYS */;
INSERT INTO `pesertas` VALUES (1,3,'6305021403980001','Ety Sri Rahayu','Rantau','1998-03-14','P','SMK','Tata Busana','082151100001','Jl. Padat Karya No. 12','Shabah','Bungur','Tapin','Kalimantan Selatan','2026-11-03 23:54:33','2026-11-03 23:54:33'),(2,4,'6305052201950002','Ahmad Hairani','Rantau','1995-01-22','L','SMA','IPA','082151100002','Jl. Trans Kalimantan Km 15 No. 8','Marampiau','Candi Laras Selatan','Tapin','Kalimantan Selatan','2026-11-03 23:54:34','2026-11-03 23:54:34'),(3,5,'6305021708000003','Randi Afrijal Maulana','Bungur','2000-08-17','L','SMK','Teknik Kendaraan Ringan','082151100003','Jl. Raya Bungur No. 21','Linuh','Bungur','Tapin','Kalimantan Selatan','2026-11-03 23:54:34','2026-11-03 23:54:34'),(4,6,'6305011106010004','Eni Wahyuni','Rantau','2001-06-11','P','SMK','Tata Kecantikan','082151100004','Jl. A. Yani Km 2 No. 30','Banua Hanyar','Tapin Utara','Tapin','Kalimantan Selatan','2026-11-03 23:54:34','2026-11-03 23:54:34'),(5,7,'6305012702030005','Nadiatul Ikrimah','Margasari','2003-02-27','P','SMK','Bisnis Daring dan Pemasaran','082151100005','Jl. Pasar Baru No. 4','Lumbu Raya','Tapin Utara','Tapin','Kalimantan Selatan','2026-11-03 23:54:35','2026-11-03 23:54:35');
/*!40000 ALTER TABLE `pesertas` ENABLE KEYS */;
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
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','peserta') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'peserta',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Ayanti','ayanti@disnaker.go.id',NULL,'$2y$12$H7dD2ZQ2LBnjv/mCIOVM9eU9HS3tcSTVgsx6We71ztmiNqNqx5Kky','admin',NULL,'2026-11-03 23:54:33','2026-11-03 23:54:33'),(2,'Petugas Penempatan Kerja','operator@disnaker.go.id',NULL,'$2y$12$29cmU3N2MyyamR4Xb/FENOUM/FTcN57wtCM0IbeOPhBfTpzPikqhC','admin',NULL,'2026-11-03 23:54:33','2026-11-03 23:54:33'),(3,'Ety Sri Rahayu','ety-sri-rahayu@mail.com',NULL,'$2y$12$zgTfPnXo.qQn5NyJgBCn6eRVvi3BXKoB0t5e0KMUvJDm.km7XN3pG','peserta',NULL,'2026-11-03 23:54:33','2026-11-03 23:54:33'),(4,'Ahmad Hairani','ahmad-hairani@mail.com',NULL,'$2y$12$yFAf7QED1BlDL1JEjtEjguJvVQlAbHcJ9JdJdGsUDdIR8mvMTnTA2','peserta',NULL,'2026-11-03 23:54:34','2026-11-03 23:54:34'),(5,'Randi Afrijal Maulana','randi-afrijal-maulana@mail.com',NULL,'$2y$12$4jkg7DwKb5qPrTV612t7D.i2hIYsSwwa3z8xolIw6h9CcABphdMS.','peserta',NULL,'2026-11-03 23:54:34','2026-11-03 23:54:34'),(6,'Eni Wahyuni','eni-wahyuni@mail.com',NULL,'$2y$12$7wf3..pjQMZ4Ee1vnsGr5OIvqHeCtyAsNQAGt1jxWpPhVjBXRZvPC','peserta',NULL,'2026-11-03 23:54:34','2026-11-03 23:54:34'),(7,'Nadiatul Ikrimah','nadiatul-ikrimah@mail.com',NULL,'$2y$12$jiyB0DamQ9HA3iI0YGm4N.sMZK.HfOsrDZRlqTg2Z4tzjY2/nMFA6','peserta',NULL,'2026-11-03 23:54:35','2026-11-03 23:54:35');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-04 15:55:11
