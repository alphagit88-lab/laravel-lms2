/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.10-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: itexivzy_lms2
-- ------------------------------------------------------
-- Server version	11.4.10-MariaDB-cll-lve-log

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `categorys`
--

DROP TABLE IF EXISTS `categorys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorys` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file` varchar(300) DEFAULT NULL,
  `order_no` int(11) DEFAULT NULL,
  `channel_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorys`
--

LOCK TABLES `categorys` WRITE;
/*!40000 ALTER TABLE `categorys` DISABLE KEYS */;
/*!40000 ALTER TABLE `categorys` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `class_admissions`
--

DROP TABLE IF EXISTS `class_admissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `class_admissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tuition_class_id` int(11) NOT NULL,
  `user_id` bigint(11) unsigned NOT NULL,
  `approved` varchar(5) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `tuition_class_id` (`tuition_class_id`),
  CONSTRAINT `class_admissions_ibfk_1` FOREIGN KEY (`tuition_class_id`) REFERENCES `tuition_classs` (`id`),
  CONSTRAINT `class_admissions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `class_admissions`
--

LOCK TABLES `class_admissions` WRITE;
/*!40000 ALTER TABLE `class_admissions` DISABLE KEYS */;
INSERT INTO `class_admissions` (`id`, `tuition_class_id`, `user_id`, `approved`, `created_at`, `updated_at`) VALUES (1,44,140,'1','2025-02-15 07:22:02','2025-02-19 09:30:22');
/*!40000 ALTER TABLE `class_admissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `class_contents`
--

DROP TABLE IF EXISTS `class_contents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `class_contents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tuition_class_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `type` varchar(60) NOT NULL,
  `url` varchar(1000) DEFAULT NULL,
  `remark` varchar(600) DEFAULT NULL,
  `scheduled` varchar(5) DEFAULT NULL,
  `students_arr` varchar(1000) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tuition_class_id` (`tuition_class_id`),
  CONSTRAINT `class_contents_ibfk_1` FOREIGN KEY (`tuition_class_id`) REFERENCES `tuition_classs` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `class_contents`
--

LOCK TABLES `class_contents` WRITE;
/*!40000 ALTER TABLE `class_contents` DISABLE KEYS */;
INSERT INTO `class_contents` (`id`, `tuition_class_id`, `title`, `date`, `type`, `url`, `remark`, `scheduled`, `students_arr`, `created_at`, `updated_at`) VALUES (1,44,'Test title','2025-03-10','URL','//testURL',NULL,NULL,NULL,'2025-02-19 12:42:14','2025-02-19 12:42:14'),
(4,44,'Test 2','2025-03-10','PDF','/uploads/class-contents/44/workshop day notice 74.pdf',NULL,NULL,NULL,'2025-02-19 12:45:01','2025-02-19 12:45:01'),
(5,45,'sinhala lit','2025-03-08','URL','//sampleurl3',NULL,NULL,NULL,'2025-02-20 06:08:09','2025-02-20 06:08:09'),
(6,44,'test title','2025-03-08','URL','//testurl','test rem','1',NULL,'2025-03-08 08:11:01','2025-03-08 12:45:10');
/*!40000 ALTER TABLE `class_contents` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `exam_results`
--

DROP TABLE IF EXISTS `exam_results`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `exam_results` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tuition_class_id` int(11) NOT NULL,
  `user_id` bigint(11) unsigned NOT NULL,
  `year` varchar(20) NOT NULL,
  `term` varchar(60) DEFAULT NULL,
  `marks` varchar(20) DEFAULT NULL,
  `file` varchar(1000) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tuition_class_id` (`tuition_class_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `exam_results_ibfk_1` FOREIGN KEY (`tuition_class_id`) REFERENCES `tuition_classs` (`id`),
  CONSTRAINT `exam_results_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `exam_results`
--

LOCK TABLES `exam_results` WRITE;
/*!40000 ALTER TABLE `exam_results` DISABLE KEYS */;
INSERT INTO `exam_results` (`id`, `tuition_class_id`, `user_id`, `year`, `term`, `marks`, `file`, `created_at`, `updated_at`) VALUES (2,44,140,'2025','2','95','/uploads/exam-results/44/mountain-gac49d322f_12802.jpg','2025-03-12 12:20:45','2025-03-12 12:26:22');
/*!40000 ALTER TABLE `exam_results` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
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
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'2014_10_12_000000_create_users_table',1),
(2,'2014_10_12_100000_create_password_reset_tokens_table',1),
(3,'2014_10_12_100000_create_password_resets_table',1),
(4,'2019_08_19_000000_create_failed_jobs_table',1),
(5,'2019_12_14_000001_create_personal_access_tokens_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES ('fueldepot.ravi@gmail.com','$2y$10$90G1BFHuJS8h97AbAxkeBOFUjwy.8.NHI6qeUkCBOzDuc/ok7GfQW','2024-01-19 03:59:50'),
('shanmadusanka969@gmail.com','$2y$10$CQRTRkks7ofDu/xJbMNwg.r0ovkWNqlI5r4wKp.zDfVH2ancBGLym','2023-09-21 22:49:41'),
('udagedara1987@gmail.com','$2y$10$FONh8XFKNOKZExMtb.9/f.CVG.PCAx.BTe8Yh5fjDxwF5o6mai0o.','2023-10-31 00:52:50');
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES (1,'App\\Models\\User',1,'AppAuthToken','e38bdb354b944ca7e19e9724512e610256b8c81148589758a1ec3456b0846ed6','[\"*\"]','2024-04-26 11:02:49',NULL,'2024-04-26 11:01:34','2024-04-26 11:02:49'),
(2,'App\\Models\\User',18,'AppAuthToken','0fea28dda15dd83a0255ac7024cedb53a3a63cc67f32b442e726622b443c4e46','[\"*\"]','2024-05-03 15:30:58',NULL,'2024-05-03 15:14:34','2024-05-03 15:30:58');
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `site_name` varchar(60) NOT NULL,
  `site_logo_path` varchar(300) NOT NULL,
  `favicon_path` varchar(300) NOT NULL,
  `country_code` varchar(5) NOT NULL,
  `main_numbers` varchar(300) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stream_url` varchar(300) DEFAULT NULL,
  `time_slots` varchar(300) DEFAULT NULL,
  `audio` varchar(300) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` (`id`, `site_name`, `site_logo_path`, `favicon_path`, `country_code`, `main_numbers`, `created_at`, `updated_at`, `stream_url`, `time_slots`, `audio`) VALUES (1,'EDUX','logo.jpg','amts-fav.png','+1',NULL,'2023-10-26 00:38:47','2024-10-17 09:24:24',NULL,NULL,NULL);
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tuition_class_user`
--

DROP TABLE IF EXISTS `tuition_class_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tuition_class_user` (
  `tuition_class_id` int(11) NOT NULL,
  `user_id` bigint(11) unsigned NOT NULL,
  KEY `user_id` (`user_id`),
  KEY `tuition_class` (`tuition_class_id`),
  CONSTRAINT `tuition_class_user_ibfk_1` FOREIGN KEY (`tuition_class_id`) REFERENCES `tuition_classs` (`id`),
  CONSTRAINT `tuition_class_user_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tuition_class_user`
--

LOCK TABLES `tuition_class_user` WRITE;
/*!40000 ALTER TABLE `tuition_class_user` DISABLE KEYS */;
INSERT INTO `tuition_class_user` (`tuition_class_id`, `user_id`) VALUES (44,140),
(44,141),
(45,140),
(45,141);
/*!40000 ALTER TABLE `tuition_class_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tuition_classs`
--

DROP TABLE IF EXISTS `tuition_classs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tuition_classs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grade` varchar(60) DEFAULT NULL,
  `medium` varchar(60) DEFAULT NULL,
  `color` varchar(60) DEFAULT NULL,
  `day` varchar(30) DEFAULT NULL,
  `start_time` varchar(20) DEFAULT NULL,
  `user_id` bigint(11) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `tuition_classs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tuition_classs`
--

LOCK TABLES `tuition_classs` WRITE;
/*!40000 ALTER TABLE `tuition_classs` DISABLE KEYS */;
INSERT INTO `tuition_classs` (`id`, `subject`, `grade`, `medium`, `color`, `day`, `start_time`, `user_id`, `created_at`, `updated_at`) VALUES (44,'English','2','English','#ba1c1c','Sunday','15:00',142,'2025-02-15 06:45:22','2025-04-05 15:01:45'),
(45,'Sinhala','4','English','#372499','Wednesday','15:30',142,'2025-02-20 06:04:06','2025-04-05 06:20:59'),
(46,'Science','3','English','#000000','Sunday','09:00',142,'2025-04-05 02:35:21','2025-04-05 06:21:08');
/*!40000 ALTER TABLE `tuition_classs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_metas`
--

DROP TABLE IF EXISTS `user_metas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_metas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` bigint(11) unsigned DEFAULT NULL,
  `grade` varchar(30) DEFAULT NULL,
  `school` varchar(60) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `medium` varchar(60) DEFAULT NULL,
  `guardian` varchar(60) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_metas`
--

LOCK TABLES `user_metas` WRITE;
/*!40000 ALTER TABLE `user_metas` DISABLE KEYS */;
INSERT INTO `user_metas` (`id`, `user_id`, `grade`, `school`, `birthday`, `medium`, `guardian`, `created_at`, `updated_at`) VALUES (1,140,'2','School','2017-02-11','English','test','2025-02-10 23:49:45','2025-04-04 06:04:43'),
(2,141,'11','tst schl','2008-06-11',NULL,'tst grd','2025-02-10 23:56:51','2025-02-10 23:56:51'),
(3,143,'3',NULL,'2014-02-05','English',NULL,'2025-04-04 04:33:41','2025-04-04 04:39:28');
/*!40000 ALTER TABLE `user_metas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `prof_pic` varchar(600) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` int(11) NOT NULL,
  `google_id` varchar(100) DEFAULT NULL,
  `switch_as` int(10) unsigned DEFAULT NULL,
  `deleted` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `google_id` (`google_id`)
) ENGINE=InnoDB AUTO_INCREMENT=144 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `name`, `email`, `phone`, `email_verified_at`, `password`, `prof_pic`, `remember_token`, `created_at`, `updated_at`, `role`, `google_id`, `switch_as`, `deleted`) VALUES (1,'Super Admin','admin@email.com','+112345678',NULL,'$2y$10$ensX2e9lT5/SxTsaURBAj.waaWaWJzxuTg.cEyxnz9f.bA6cQItIG',NULL,'yTBpllKsowbbtZ0772QJ5EGC4fdvExiPfN9xkKEz6YsrsbWrZRackkkcrKl1','2023-09-04 05:38:14','2024-10-29 20:34:12',1,NULL,NULL,NULL),
(140,'Myaan','student1@email.com','123456789',NULL,'$2y$10$ensX2e9lT5/SxTsaURBAj.waaWaWJzxuTg.cEyxnz9f.bA6cQItIG','/uploads/prof-pics/140png','9baWG9yTZoFpAzpdXPik0VZJobu97PP2GwyYhVtJdM0DsN8DK383KuL01fdP','2025-01-13 17:26:50','2025-04-04 06:18:13',5,NULL,NULL,NULL),
(141,'test stud2','student2@email.com','123456789',NULL,'$2y$10$ensX2e9lT5/SxTsaURBAj.waaWaWJzxuTg.cEyxnz9f.bA6cQItIG',NULL,NULL,'2025-02-10 23:56:51','2025-02-10 23:56:51',5,NULL,NULL,NULL),
(142,'Tuition master 1','tmaster1@email.com','123987654',NULL,'$2y$10$ensX2e9lT5/SxTsaURBAj.waaWaWJzxuTg.cEyxnz9f.bA6cQItIG',NULL,NULL,'2025-02-11 00:02:13','2025-02-11 00:02:13',3,NULL,NULL,NULL),
(143,'Ea Dea','eadea999@gmail.com','12345678',NULL,'$2y$10$17aFHOn9/iNL4ibNvkRujelTK2rLQqE7oCIpH4a2GYn6WT6RQ/ynm',NULL,NULL,'2025-04-04 04:03:48','2025-04-05 01:42:54',5,'103703692239733756794',NULL,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'itexivzy_lms2'
--

--
-- Dumping routines for database 'itexivzy_lms2'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-06-18  7:40:57
