-- MySQL dump 10.13  Distrib 8.0.43, for Linux (x86_64)
--
-- Host: localhost    Database: technopolis_hr
-- ------------------------------------------------------
-- Server version	8.0.43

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
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `batch_uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
INSERT INTO `activity_log` VALUES (1,'default','created','App\\Models\\User','created',1,NULL,NULL,'{\"attributes\": {\"name\": \"admin\", \"role\": \"admin\", \"email\": \"admin@technopolis.ru\", \"is_active\": true}}',NULL,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(2,'default','created','App\\Models\\User','created',2,NULL,NULL,'{\"attributes\": {\"name\": \"hr_mikron\", \"role\": \"hr\", \"email\": \"hr@mikron.ru\", \"is_active\": true}}',NULL,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(3,'default','created','App\\Models\\User','created',3,NULL,NULL,'{\"attributes\": {\"name\": \"hr_angstrem\", \"role\": \"hr\", \"email\": \"hr@angstrem.ru\", \"is_active\": true}}',NULL,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(4,'default','created','App\\Models\\User','created',4,NULL,NULL,'{\"attributes\": {\"name\": \"university_miet\", \"role\": \"university\", \"email\": \"career@miet.ru\", \"is_active\": true}}',NULL,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(5,'default','created','App\\Models\\User','created',5,NULL,NULL,'{\"attributes\": {\"name\": \"hr_tech_innovations\", \"role\": \"hr\", \"email\": \"hr@technopolis-innovations.ru\", \"is_active\": true}}',NULL,'2025-10-18 19:33:20','2025-10-18 19:33:20'),(6,'default','created','App\\Models\\User','created',6,NULL,NULL,'{\"attributes\": {\"name\": \"university_mgpu\", \"role\": \"university\", \"email\": \"career@mgpu.ru\", \"is_active\": true}}',NULL,'2025-10-18 19:33:20','2025-10-18 19:33:20'),(7,'default','Отправлено сообщение пользователю: Иванова Анна Петровна','App\\Models\\Message',NULL,2,'App\\Models\\User',4,'[]',NULL,'2025-10-18 19:42:43','2025-10-18 19:42:43'),(8,'default','Отправлено сообщение пользователю: Сидорова Мария Владимировна','App\\Models\\Message',NULL,3,'App\\Models\\User',2,'[]',NULL,'2025-10-18 19:47:33','2025-10-18 19:47:33'),(9,'default','Отправлено сообщение пользователю: Сидорова Мария Владимировна','App\\Models\\Message',NULL,4,'App\\Models\\User',2,'[]',NULL,'2025-10-18 19:48:23','2025-10-18 19:48:23'),(10,'default','Отправлено сообщение пользователю: Иванова Анна Петровна','App\\Models\\Message',NULL,5,'App\\Models\\User',4,'[]',NULL,'2025-10-18 19:49:15','2025-10-18 19:49:15'),(11,'default','Отправлено сообщение пользователю: Иванова Анна Петровна','App\\Models\\Message',NULL,6,'App\\Models\\User',4,'[]',NULL,'2025-10-18 19:49:23','2025-10-18 19:49:23'),(12,'default','Отправлено сообщение пользователю: Сидорова Мария Владимировна','App\\Models\\Message',NULL,7,'App\\Models\\User',2,'[]',NULL,'2025-10-18 19:50:12','2025-10-18 19:50:12'),(13,'default','Отправлено сообщение пользователю: Сидорова Мария Владимировна','App\\Models\\Message',NULL,8,'App\\Models\\User',2,'[]',NULL,'2025-10-18 19:50:13','2025-10-18 19:50:13'),(14,'default','Отправлено сообщение пользователю: Сидорова Мария Владимировна','App\\Models\\Message',NULL,9,'App\\Models\\User',2,'[]',NULL,'2025-10-18 19:50:15','2025-10-18 19:50:15'),(15,'default','Отправлено сообщение пользователю: Иванова Анна Петровна','App\\Models\\Message',NULL,10,'App\\Models\\User',4,'[]',NULL,'2025-10-18 19:57:29','2025-10-18 19:57:29'),(16,'default','Отправлено сообщение пользователю: Сидорова Мария Владимировна','App\\Models\\Message',NULL,11,'App\\Models\\User',2,'[]',NULL,'2025-10-18 19:57:34','2025-10-18 19:57:34'),(17,'default','Отправлено сообщение пользователю: Волков Алексей Николаевич','App\\Models\\Message',NULL,12,'App\\Models\\User',2,'[]',NULL,'2025-10-18 19:58:07','2025-10-18 19:58:07'),(18,'default','Одобрена компания: АО \"Московский завод электроники\"','App\\Models\\Company',NULL,4,'App\\Models\\User',1,'[]',NULL,'2025-10-18 20:02:32','2025-10-18 20:02:32'),(19,'default','Запрошен доступ к банку резюме для компании: ПАО \"Микрон\"','App\\Models\\ResumeBankAccessRequest',NULL,1,'App\\Models\\User',2,'[]',NULL,'2025-10-18 20:30:41','2025-10-18 20:30:41'),(20,'default','Обновлена вакансия: Инженер-разработчик микросхем','App\\Models\\Vacancy',NULL,1,'App\\Models\\User',2,'[]',NULL,'2025-10-18 21:35:02','2025-10-18 21:35:02'),(21,'default','Обновлена вакансия: Инженер-разработчик микросхем','App\\Models\\Vacancy',NULL,1,'App\\Models\\User',2,'[]',NULL,'2025-10-18 21:35:13','2025-10-18 21:35:13'),(22,'default','Одобрен доступ к банку резюме для компании: ПАО \"Микрон\"','App\\Models\\Company',NULL,1,'App\\Models\\User',1,'[]',NULL,'2025-10-18 21:39:22','2025-10-18 21:39:22'),(23,'default','created','App\\Models\\User','created',7,NULL,NULL,'{\"attributes\": {\"name\": \"applicant_test\", \"role\": \"applicant\", \"email\": \"applicant@example.com\", \"is_active\": true}}',NULL,'2025-10-18 22:06:54','2025-10-18 22:06:54'),(24,'default','Отклонена вакансия: Инженер-разработчик микросхем. Причина: d','App\\Models\\Vacancy',NULL,1,'App\\Models\\User',1,'[]',NULL,'2025-10-18 22:37:16','2025-10-18 22:37:16'),(25,'default','Создана вакансия: Питонист','App\\Models\\Vacancy',NULL,7,'App\\Models\\User',2,'[]',NULL,'2025-10-18 23:16:36','2025-10-18 23:16:36'),(26,'default','Отклонена вакансия: Питонист. Причина: мало платите','App\\Models\\Vacancy',NULL,7,'App\\Models\\User',1,'[]',NULL,'2025-10-18 23:18:00','2025-10-18 23:18:00'),(27,'default','Отправлено сообщение пользователю: Сидорова Мария Владимировна','App\\Models\\Message',NULL,13,'App\\Models\\User',2,'[]',NULL,'2025-10-18 23:22:11','2025-10-18 23:22:11'),(28,'default','Отправлено сообщение пользователю: Сидорова Мария Владимировна','App\\Models\\Message',NULL,14,'App\\Models\\User',2,'[]',NULL,'2025-10-18 23:22:26','2025-10-18 23:22:26'),(29,'default','Отправлено сообщение пользователю: Иванова Анна Петровна','App\\Models\\Message',NULL,15,'App\\Models\\User',4,'[]',NULL,'2025-10-18 23:22:41','2025-10-18 23:22:41'),(30,'default','Отправлено сообщение пользователю: Сидорова Мария Владимировна','App\\Models\\Message',NULL,16,'App\\Models\\User',2,'[]',NULL,'2025-10-18 23:22:52','2025-10-18 23:22:52'),(31,'default','Создана заявка на стажировку для компании: ПАО \"Микрон\"','App\\Models\\InternshipRequest',NULL,2,'App\\Models\\User',4,'[]',NULL,'2025-10-19 01:24:48','2025-10-19 01:24:48'),(32,'default','Создана заявка на стажировку для компании: ПАО \"Микрон\"','App\\Models\\InternshipRequest',NULL,3,'App\\Models\\User',4,'[]',NULL,'2025-10-19 01:34:51','2025-10-19 01:34:51'),(33,'default','Удалена заявка на стажировку для компании: ПАО \"Микрон\"',NULL,NULL,NULL,'App\\Models\\User',4,'[]',NULL,'2025-10-19 01:34:57','2025-10-19 01:34:57'),(34,'default','Обновлено фактическое количество студентов: 4 для направления Финансы','App\\Models\\InternshipRequestItem',NULL,2,'App\\Models\\User',2,'[]',NULL,'2025-10-19 01:37:30','2025-10-19 01:37:30'),(35,'default','Создана вакансия: Backend Senior PHP','App\\Models\\Vacancy',NULL,8,'App\\Models\\User',2,'[]',NULL,'2025-10-19 02:57:41','2025-10-19 02:57:41'),(36,'default','Одобрена вакансия: Backend Senior PHP','App\\Models\\Vacancy',NULL,8,'App\\Models\\User',1,'[]',NULL,'2025-10-19 02:57:52','2025-10-19 02:57:52');
/*!40000 ALTER TABLE `activity_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned DEFAULT NULL,
  `old_data` json DEFAULT NULL,
  `new_data` json DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_created_at_index` (`user_id`,`created_at`),
  KEY `activity_logs_model_type_model_id_index` (`model_type`,`model_id`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `applicants`
--

DROP TABLE IF EXISTS `applicants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `applicants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `applicants`
--

LOCK TABLES `applicants` WRITE;
/*!40000 ALTER TABLE `applicants` DISABLE KEYS */;
/*!40000 ALTER TABLE `applicants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `applications`
--

DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `resume_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vacancy_id` bigint unsigned NOT NULL,
  `status` enum('new','reviewed','accepted','rejected','archived') COLLATE utf8mb4_unicode_ci DEFAULT 'new',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `ai_procent` tinyint unsigned DEFAULT NULL,
  `processed_by` bigint unsigned DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `applications_vacancy_id_foreign` (`vacancy_id`),
  KEY `applications_processed_by_foreign` (`processed_by`),
  CONSTRAINT `applications_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `applications_vacancy_id_foreign` FOREIGN KEY (`vacancy_id`) REFERENCES `vacancies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `applications`
--

LOCK TABLES `applications` WRITE;
/*!40000 ALTER TABLE `applications` DISABLE KEYS */;
INSERT INTO `applications` VALUES (1,'Тимошев Рифат Наильевич','+7 (918) 722-50-56','romserenkov@gmail.com','resumes/EsFLc2Ti8D4zNYBE8tUJQuTneYxpyEqgVMmy2CGY.pdf',1,'accepted',NULL,NULL,1,'2025-10-18 21:06:35','2025-10-18 20:29:09','2025-10-18 21:06:35'),(2,'Тимошев Рифат Наильевич','+7 (999) 123-45-67','applicant@example.com',NULL,1,'accepted',NULL,NULL,2,'2025-10-18 22:11:30','2025-10-18 22:08:41','2025-10-18 22:11:30'),(3,'Тимошев Рифат Наильевич','+7 (999) 123-45-67','applicant@example.com',NULL,2,'rejected','мало опыта',NULL,2,'2025-10-18 22:13:42','2025-10-18 22:08:41','2025-10-18 22:13:42'),(4,'Тимошев Рифат Наильевич','+7 (999) 123-45-67','applicant@example.com',NULL,3,'reviewed',NULL,NULL,NULL,NULL,'2025-10-18 22:08:41','2025-10-18 22:08:41'),(5,'Тимошев Рифат Наильевич','+7 (999) 123-45-67','applicant@example.com',NULL,4,'rejected',NULL,NULL,NULL,NULL,'2025-10-18 22:08:41','2025-10-18 22:08:41'),(6,'Тимошев Рифат Наильевич','+7 (999) 123-45-67','applicant@example.com',NULL,5,'archived',NULL,NULL,NULL,NULL,'2025-10-18 22:08:41','2025-10-18 22:08:41'),(7,'Гранкина Алина Александровна','+79786649021','yourwenty@mail.ru','resumes/f6Ss8vdms5RsZ4Rx8eRsIAahpCjOpDhKcIs5dNNw.pdf',2,'accepted',NULL,NULL,2,'2025-10-18 23:14:16','2025-10-18 23:12:45','2025-10-18 23:14:16'),(8,'Гранкина Алина Александровна','+7 (918) 722-50-56','yourwenty@mail.ru','0',6,'new','коммуникабельность',NULL,NULL,NULL,'2025-10-19 02:54:01','2025-10-19 02:54:01'),(9,'Гранкина Алина Александровна','+7 (918) 722-50-55','yourwenty@mail.ru','0',8,'reviewed','коммуникабельность, скилловая',NULL,2,'2025-10-19 02:58:41','2025-10-19 02:58:26','2025-10-19 02:58:41');
/*!40000 ALTER TABLE `applications` ENABLE KEYS */;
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
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `companies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `inn` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `platform_id` bigint unsigned NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `companies_inn_unique` (`inn`),
  KEY `companies_platform_id_foreign` (`platform_id`),
  KEY `companies_approved_by_foreign` (`approved_by`),
  CONSTRAINT `companies_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `companies_platform_id_foreign` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `companies`
--

LOCK TABLES `companies` WRITE;
/*!40000 ALTER TABLE `companies` DISABLE KEYS */;
INSERT INTO `companies` VALUES (1,'ПАО \"Микрон\"','7712014560','Ведущий российский производитель микроэлектроники и интегральных схем.',NULL,'Иванова Анна Петровна','+7 (495) 234-56-78','hr@mikron.ru','https://mikron.ru',1,'approved','2025-10-18 19:33:19',NULL,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(2,'АО \"Ангстрем\"','7712345678','Разработка и производство полупроводниковых приборов и интегральных схем.',NULL,'Петров Сергей Иванович','+7 (495) 345-67-89','hr@angstrem.ru','https://angstrem.ru',1,'approved','2025-10-18 19:33:19',NULL,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(3,'ООО \"Технополис Инновации\"','7713456789','Инновационная компания в области IT-решений и разработки ПО.',NULL,'Козлов Дмитрий Александрович','+7 (495) 456-78-90','info@technopolis-innovations.ru','https://technopolis-innovations.ru',1,'approved','2025-10-18 19:33:19',NULL,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(4,'АО \"Московский завод электроники\"','7714567890','Производство электронных компонентов и приборов.',NULL,'Смирнова Елена Васильевна','+7 (495) 567-89-01','hr@mze.ru','https://mze.ru',1,'approved',NULL,NULL,'2025-10-18 19:33:19','2025-10-18 20:02:32');
/*!40000 ALTER TABLE `companies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `company_settings`
--

DROP TABLE IF EXISTS `company_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` bigint unsigned NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `company_settings_company_id_key_unique` (`company_id`,`key`),
  CONSTRAINT `company_settings_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `company_settings`
--

LOCK TABLES `company_settings` WRITE;
/*!40000 ALTER TABLE `company_settings` DISABLE KEYS */;
/*!40000 ALTER TABLE `company_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employee_histories`
--

DROP TABLE IF EXISTS `employee_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employee_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_id` bigint unsigned NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `salary` decimal(10,2) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `employment_type` enum('full_time','part_time','contract','internship') COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `application_id` bigint unsigned DEFAULT NULL,
  `job_offer_id` bigint unsigned DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `employee_histories_application_id_foreign` (`application_id`),
  KEY `employee_histories_job_offer_id_foreign` (`job_offer_id`),
  KEY `employee_histories_created_by_foreign` (`created_by`),
  KEY `employee_histories_email_index` (`email`),
  KEY `employee_histories_company_id_email_index` (`company_id`,`email`),
  KEY `employee_histories_start_date_index` (`start_date`),
  KEY `employee_histories_end_date_index` (`end_date`),
  CONSTRAINT `employee_histories_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employee_histories_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `employee_histories_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employee_histories_job_offer_id_foreign` FOREIGN KEY (`job_offer_id`) REFERENCES `job_offers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employee_histories`
--

LOCK TABLES `employee_histories` WRITE;
/*!40000 ALTER TABLE `employee_histories` DISABLE KEYS */;
/*!40000 ALTER TABLE `employee_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employee_history`
--

DROP TABLE IF EXISTS `employee_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employee_history` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `company_id` bigint unsigned NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `salary` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `employment_type` enum('full_time','part_time','contract','internship') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'full_time',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `employee_history_company_id_foreign` (`company_id`),
  KEY `employee_history_created_by_foreign` (`created_by`),
  KEY `employee_history_full_name_company_id_index` (`full_name`,`company_id`),
  CONSTRAINT `employee_history_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `employee_history_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employee_history`
--

LOCK TABLES `employee_history` WRITE;
/*!40000 ALTER TABLE `employee_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `employee_history` ENABLE KEYS */;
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
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
-- Table structure for table `internship_applications`
--

DROP TABLE IF EXISTS `internship_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `internship_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `university_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `specialization_id` bigint unsigned NOT NULL,
  `company_id` bigint unsigned DEFAULT NULL,
  `students_count` int NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `students_data` json DEFAULT NULL,
  `excel_file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `processed_by` bigint unsigned DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `university_representative_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `internship_applications_specialization_id_foreign` (`specialization_id`),
  KEY `internship_applications_processed_by_foreign` (`processed_by`),
  KEY `internship_applications_university_representative_id_index` (`university_representative_id`),
  KEY `internship_applications_company_id_foreign` (`company_id`),
  CONSTRAINT `internship_applications_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `internship_applications_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `internship_applications_specialization_id_foreign` FOREIGN KEY (`specialization_id`) REFERENCES `specializations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `internship_applications_university_representative_id_foreign` FOREIGN KEY (`university_representative_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `internship_applications`
--

LOCK TABLES `internship_applications` WRITE;
/*!40000 ALTER TABLE `internship_applications` DISABLE KEYS */;
/*!40000 ALTER TABLE `internship_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `internship_request_items`
--

DROP TABLE IF EXISTS `internship_request_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `internship_request_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `internship_request_id` bigint unsigned NOT NULL,
  `specialization_id` bigint unsigned NOT NULL,
  `course` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `students_planned` int NOT NULL,
  `students_actual` int DEFAULT NULL,
  `reserved_company_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reserved_students_count` int DEFAULT NULL,
  `reserved_contact_person` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reserved_contact_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reserved_contact_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `internship_request_items_internship_request_id_index` (`internship_request_id`),
  KEY `internship_request_items_specialization_id_index` (`specialization_id`),
  CONSTRAINT `internship_request_items_internship_request_id_foreign` FOREIGN KEY (`internship_request_id`) REFERENCES `internship_requests` (`id`) ON DELETE CASCADE,
  CONSTRAINT `internship_request_items_specialization_id_foreign` FOREIGN KEY (`specialization_id`) REFERENCES `specializations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `internship_request_items`
--

LOCK TABLES `internship_request_items` WRITE;
/*!40000 ALTER TABLE `internship_request_items` DISABLE KEYS */;
INSERT INTO `internship_request_items` VALUES (2,3,11,'2 курс','2025-10-21','2025-11-04',5,4,NULL,NULL,NULL,NULL,NULL,'2025-10-19 01:34:51','2025-10-19 01:37:30');
/*!40000 ALTER TABLE `internship_request_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `internship_requests`
--

DROP TABLE IF EXISTS `internship_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `internship_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `university_id` bigint unsigned NOT NULL,
  `university_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company_id` bigint unsigned NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'approved',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `processed_by` bigint unsigned DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `internship_requests_processed_by_foreign` (`processed_by`),
  KEY `internship_requests_university_id_index` (`university_id`),
  KEY `internship_requests_company_id_index` (`company_id`),
  KEY `internship_requests_status_index` (`status`),
  CONSTRAINT `internship_requests_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `internship_requests_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `internship_requests_university_id_foreign` FOREIGN KEY (`university_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `internship_requests`
--

LOCK TABLES `internship_requests` WRITE;
/*!40000 ALTER TABLE `internship_requests` DISABLE KEYS */;
INSERT INTO `internship_requests` VALUES (3,4,'university_miet','university_miet','+7 (495) 456-78-90','career@miet.ru',1,'approved',NULL,NULL,NULL,'2025-10-19 01:34:51','2025-10-19 01:34:51');
/*!40000 ALTER TABLE `internship_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `internships`
--

DROP TABLE IF EXISTS `internships`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `internships` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `requirements` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `responsibilities` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `university_id` bigint unsigned NOT NULL,
  `specialization_id` bigint unsigned NOT NULL,
  `company_id` bigint unsigned DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_remote` tinyint(1) NOT NULL DEFAULT '0',
  `duration_months` int DEFAULT NULL,
  `stipend` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `processed_by` bigint unsigned DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `start_date` timestamp NULL DEFAULT NULL,
  `end_date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `internships_university_id_foreign` (`university_id`),
  KEY `internships_specialization_id_foreign` (`specialization_id`),
  KEY `internships_processed_by_foreign` (`processed_by`),
  KEY `internships_company_id_foreign` (`company_id`),
  CONSTRAINT `internships_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE SET NULL,
  CONSTRAINT `internships_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `internships_specialization_id_foreign` FOREIGN KEY (`specialization_id`) REFERENCES `specializations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `internships_university_id_foreign` FOREIGN KEY (`university_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `internships`
--

LOCK TABLES `internships` WRITE;
/*!40000 ALTER TABLE `internships` DISABLE KEYS */;
INSERT INTO `internships` VALUES (1,'Стажировка по веб-разработке','Стажировка для студентов, изучающих веб-разработку. Работа с современными технологиями.','Знание HTML, CSS, JavaScript. Базовые знания PHP или Python.','Разработка веб-приложений, работа с базами данных, тестирование.',4,1,1,'Москва',1,3,15000.00,'approved',NULL,NULL,NULL,'2025-11-18 23:45:50',NULL,'2025-10-18 23:45:50','2025-10-19 00:11:08'),(2,'Стажировка по мобильной разработке','Стажировка по разработке мобильных приложений на Android/iOS.','Знание Java/Kotlin или Swift. Опыт работы с Android Studio/Xcode.','Разработка мобильных приложений, работа с API, тестирование.',4,1,1,'Санкт-Петербург',0,6,20000.00,'approved',NULL,NULL,NULL,'2025-11-01 23:45:50',NULL,'2025-10-18 23:45:50','2025-10-19 00:11:08');
/*!40000 ALTER TABLE `internships` ENABLE KEYS */;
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
-- Table structure for table `job_offers`
--

DROP TABLE IF EXISTS `job_offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_offers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint unsigned NOT NULL,
  `salary_gross` decimal(10,2) NOT NULL,
  `cover_letter` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','sent','accepted','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `sent_at` timestamp NULL DEFAULT NULL,
  `responded_at` timestamp NULL DEFAULT NULL,
  `sent_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `job_offers_sent_by_foreign` (`sent_by`),
  KEY `job_offers_application_id_index` (`application_id`),
  KEY `job_offers_status_index` (`status`),
  KEY `job_offers_sent_at_index` (`sent_at`),
  CONSTRAINT `job_offers_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  CONSTRAINT `job_offers_sent_by_foreign` FOREIGN KEY (`sent_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_offers`
--

LOCK TABLES `job_offers` WRITE;
/*!40000 ALTER TABLE `job_offers` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_offers` ENABLE KEYS */;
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
  `attempts` tinyint unsigned NOT NULL,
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
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sender_id` bigint unsigned NOT NULL,
  `recipient_id` bigint unsigned NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `related_vacancy_id` bigint unsigned DEFAULT NULL,
  `related_application_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `messages_related_vacancy_id_foreign` (`related_vacancy_id`),
  KEY `messages_related_application_id_foreign` (`related_application_id`),
  KEY `messages_recipient_id_is_read_index` (`recipient_id`,`is_read`),
  KEY `messages_sender_id_recipient_id_index` (`sender_id`,`recipient_id`),
  KEY `messages_created_at_index` (`created_at`),
  CONSTRAINT `messages_recipient_id_foreign` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `messages_related_application_id_foreign` FOREIGN KEY (`related_application_id`) REFERENCES `applications` (`id`) ON DELETE SET NULL,
  CONSTRAINT `messages_related_vacancy_id_foreign` FOREIGN KEY (`related_vacancy_id`) REFERENCES `vacancies` (`id`) ON DELETE SET NULL,
  CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (1,2,1,'Тестовое сообщение','Это тестовое сообщение для проверки работы системы.',0,NULL,NULL,NULL,'2025-10-18 19:33:35','2025-10-18 19:33:35'),(2,4,2,NULL,'привет',1,'2025-10-18 19:43:53',NULL,NULL,'2025-10-18 19:42:43','2025-10-18 19:43:53'),(3,2,4,NULL,'привет',1,'2025-10-18 19:47:52',NULL,NULL,'2025-10-18 19:47:33','2025-10-18 19:47:52'),(4,2,4,NULL,'как дела',1,'2025-10-18 19:48:54',NULL,NULL,'2025-10-18 19:48:23','2025-10-18 19:48:54'),(5,4,2,NULL,'норм',1,'2025-10-18 19:49:18',NULL,NULL,'2025-10-18 19:49:15','2025-10-18 19:49:18'),(6,4,2,NULL,'у тебя как',1,'2025-10-18 19:49:28',NULL,NULL,'2025-10-18 19:49:23','2025-10-18 19:49:28'),(7,2,4,NULL,'та тоже все збс',1,'2025-10-18 19:50:17',NULL,NULL,'2025-10-18 19:50:12','2025-10-18 19:50:17'),(8,2,4,NULL,'слушай',1,'2025-10-18 19:50:17',NULL,NULL,'2025-10-18 19:50:13','2025-10-18 19:50:17'),(9,2,4,NULL,'а как быть',1,'2025-10-18 19:50:17',NULL,NULL,'2025-10-18 19:50:15','2025-10-18 19:50:17'),(10,4,2,NULL,'и что делать',1,'2025-10-18 19:57:29',NULL,NULL,'2025-10-18 19:57:28','2025-10-18 19:57:29'),(11,2,4,NULL,'хз',1,'2025-10-18 19:57:36',NULL,NULL,'2025-10-18 19:57:34','2025-10-18 19:57:36'),(12,2,6,NULL,'и',0,NULL,NULL,NULL,'2025-10-18 19:58:07','2025-10-18 19:58:07'),(13,2,4,NULL,'э',1,'2025-10-18 23:22:38',NULL,NULL,'2025-10-18 23:22:10','2025-10-18 23:22:38'),(14,2,4,NULL,'123',1,'2025-10-18 23:22:38',NULL,NULL,'2025-10-18 23:22:26','2025-10-18 23:22:38'),(15,4,2,NULL,'э',1,'2025-10-18 23:22:48',NULL,NULL,'2025-10-18 23:22:41','2025-10-18 23:22:48'),(16,2,4,NULL,'как дела',1,'2025-10-18 23:22:58',NULL,NULL,'2025-10-18 23:22:52','2025-10-18 23:22:58');
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_10_17_211452_create_platforms_table',1),(5,'2025_10_17_211457_create_companies_table',1),(6,'2025_10_17_211457_create_specializations_table',1),(7,'2025_10_17_211457_create_vacancies_table',1),(8,'2025_10_17_211458_create_applications_table',1),(9,'2025_10_17_211458_create_internship_applications_table',1),(10,'2025_10_17_211503_create_activity_logs_table',1),(11,'2025_10_17_211503_create_company_settings_table',1),(13,'2025_10_17_211610_add_company_id_to_users_table',1),(14,'2025_10_17_221743_create_personal_access_tokens_table',1),(15,'2025_10_17_232021_create_activity_log_table',1),(16,'2025_10_17_232022_add_event_column_to_activity_log_table',1),(17,'2025_10_17_232023_add_batch_uuid_column_to_activity_log_table',1),(18,'2025_10_17_232436_add_is_active_to_vacancies_table',1),(19,'2025_10_18_001700_add_university_representative_id_to_internship_applications_table',1),(20,'2025_10_18_002200_add_missing_columns_to_vacancies_table',1),(21,'2025_10_18_004319_create_applicants_table',1),(22,'2025_10_18_004351_update_applications_table_add_applicant_id',1),(23,'2025_10_18_005058_add_user_status_to_users_table',1),(24,'2025_10_18_010158_create_messages_table',1),(25,'2025_10_18_150907_add_resume_bank_access_to_companies_table',1),(26,'2025_10_18_150910_add_impersonation_fields_to_users_table',1),(27,'2025_10_18_153858_create_resume_bank_access_requests_table',1),(28,'2025_10_18_154308_fix_resume_bank_access_requests_table',1),(29,'2025_10_18_154341_create_resume_bank_access_requests_table_v2',1),(30,'2025_10_18_160040_add_archived_status_to_applications_table',1),(31,'2025_10_18_160859_make_resume_path_nullable_in_applications_table',1),(32,'2025_10_18_210000_add_fields_to_resume_bank_access_requests_table',2),(34,'2025_10_18_201854_create_job_offers_table',3),(35,'2025_10_18_203239_create_job_offers_table_v2',4),(36,'2025_10_18_210428_update_applications_status_enum',5),(37,'2025_10_18_210446_update_existing_application_statuses',6),(38,'2025_10_18_210520_fix_applications_status_enum_v2',7),(39,'2025_10_18_220600_add_applicant_role_to_users_table',8),(41,'2025_10_18_234206_create_internships_table',9),(42,'2025_10_18_234507_create_internships_table_v2',10),(45,'2025_10_19_000136_add_company_id_to_internships_table',11),(46,'2025_10_19_003514_add_company_id_to_internship_applications_table',12),(50,'2025_10_19_003929_create_employee_histories_table',13),(57,'2025_10_19_010312_create_internship_requests_table',14),(58,'2025_10_19_010318_create_internship_request_items_table',14),(59,'2025_10_19_000001_add_ai_procent_to_applications_table',15),(60,'2025_10_19_000002_add_ai_prompt_to_vacancies_table',15);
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
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `platforms`
--

DROP TABLE IF EXISTS `platforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `platforms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `platforms_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `platforms`
--

LOCK TABLES `platforms` WRITE;
/*!40000 ALTER TABLE `platforms` DISABLE KEYS */;
INSERT INTO `platforms` VALUES (1,'АЛАБУШЕВО','Площадка Алабушево - инновационный кластер',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(2,'ПЕЧАТНИКИ','Площадка Печатники - промышленная зона',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(3,'РУДНЕВО','Площадка Руднево - технопарк',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(4,'МИКРОН','Площадка Микрон - микроэлектроника',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(5,'АНГСТРЕМ','Площадка Ангстрем - микроэлектроника',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(6,'МИЭТ','Площадка МИЭТ - образовательный кластер',1,'2025-10-18 19:33:19','2025-10-18 19:33:19');
/*!40000 ALTER TABLE `platforms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resume_bank_access_requests`
--

DROP TABLE IF EXISTS `resume_bank_access_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resume_bank_access_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `company_id` bigint unsigned NOT NULL,
  `requested_by` bigint unsigned NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `processed_by` bigint unsigned DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `resume_bank_access_requests_requested_by_foreign` (`requested_by`),
  KEY `resume_bank_access_requests_processed_by_foreign` (`processed_by`),
  KEY `resume_bank_access_requests_company_id_status_index` (`company_id`,`status`),
  KEY `resume_bank_access_requests_status_index` (`status`),
  CONSTRAINT `resume_bank_access_requests_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `resume_bank_access_requests_processed_by_foreign` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `resume_bank_access_requests_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resume_bank_access_requests`
--

LOCK TABLES `resume_bank_access_requests` WRITE;
/*!40000 ALTER TABLE `resume_bank_access_requests` DISABLE KEYS */;
INSERT INTO `resume_bank_access_requests` VALUES (1,1,2,'approved',NULL,1,'2025-10-18 21:39:22','2025-10-18 20:30:41','2025-10-18 21:39:22');
/*!40000 ALTER TABLE `resume_bank_access_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resume_bank_access_requests_table_v2`
--

DROP TABLE IF EXISTS `resume_bank_access_requests_table_v2`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resume_bank_access_requests_table_v2` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resume_bank_access_requests_table_v2`
--

LOCK TABLES `resume_bank_access_requests_table_v2` WRITE;
/*!40000 ALTER TABLE `resume_bank_access_requests_table_v2` DISABLE KEYS */;
/*!40000 ALTER TABLE `resume_bank_access_requests_table_v2` ENABLE KEYS */;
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
-- Table structure for table `specializations`
--

DROP TABLE IF EXISTS `specializations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `specializations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `specializations_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specializations`
--

LOCK TABLES `specializations` WRITE;
/*!40000 ALTER TABLE `specializations` DISABLE KEYS */;
INSERT INTO `specializations` VALUES (1,'HR','Управление персоналом',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(2,'IT','Информационные технологии',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(3,'Административная работа','Административные должности',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(4,'Другое','Прочие специальности',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(5,'Логистика','Логистика и снабжение',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(6,'Маркетинг','Маркетинг и реклама',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(7,'Медицина','Медицинские специальности',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(8,'Микроэлектроника','Микроэлектроника и полупроводники',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(9,'Продажи','Продажи и клиентский сервис',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(10,'Производство','Производство и инженерия',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(11,'Финансы','Финансы и бухгалтерия',1,'2025-10-18 19:33:19','2025-10-18 19:33:19'),(12,'Юриспруденция','Юридические специальности',1,'2025-10-18 19:33:19','2025-10-18 19:33:19');
/*!40000 ALTER TABLE `specializations` ENABLE KEYS */;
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
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `company_id` bigint unsigned DEFAULT NULL,
  `role` enum('admin','hr','university','applicant') COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_company_id_foreign` (`company_id`),
  CONSTRAINT `users_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','admin@technopolis.ru',NULL,'$2y$12$cDogR7AWCiB5JFa7gjfh..YT5FGznojixDXnXBF4FoT8h8N/LTlMK',NULL,'2025-10-18 19:33:19','2025-10-18 19:33:19',NULL,'admin','Администратор Технополиса','+7 (495) 123-45-67',1),(2,'hr_mikron','hr@mikron.ru',NULL,'$2y$12$vcLdRKBLYzgviXZqQ9ed3.A.k3N9ThTuuiyWofe6aA.L5v5vqu6le',NULL,'2025-10-18 19:33:19','2025-10-18 19:33:19',1,'hr','Иванова Анна Петровна','+7 (495) 234-56-78',1),(3,'hr_angstrem','hr@angstrem.ru',NULL,'$2y$12$0It2zNYXBDxO2R7BTj2gF.Yr.mQqDTZU2kiR.KeMcPeRvOA28W.d.',NULL,'2025-10-18 19:33:19','2025-10-18 19:33:19',2,'hr','Петров Сергей Иванович','+7 (495) 345-67-89',1),(4,'university_miet','career@miet.ru',NULL,'$2y$12$Dzj.JjS/HALux2UqTqQdze/6wiIZ.2OHMSpIb0zDttLTyEARbm53a',NULL,'2025-10-18 19:33:19','2025-10-18 19:33:19',NULL,'university','Сидорова Мария Владимировна','+7 (495) 456-78-90',1),(5,'hr_tech_innovations','hr@technopolis-innovations.ru',NULL,'$2y$12$SKG3aFAnE/2encFCMgCQnOey.KRsgNlJ1cVhhTsreVvj/ZKW9b7RW',NULL,'2025-10-18 19:33:20','2025-10-18 19:33:20',3,'hr','Козлов Дмитрий Александрович','+7 (495) 456-78-90',1),(6,'university_mgpu','career@mgpu.ru',NULL,'$2y$12$As7upZKVRClIhi2/v8Jf..35HDpDoOURciDztECoXIdxt00dxDlCG',NULL,'2025-10-18 19:33:20','2025-10-18 19:33:20',NULL,'university','Волков Алексей Николаевич','+7 (495) 567-89-01',1),(7,'applicant_test','applicant@example.com',NULL,'$2y$12$MjiJc9x70x.FcbjlHNwT7eBE6rzQwOfQJzQu52VA.2Q0k.w0GYJrq',NULL,'2025-10-18 22:06:54','2025-10-18 22:06:54',NULL,'applicant','Тимошев Рифат Наильевич','+7 (999) 123-45-67',1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vacancies`
--

DROP TABLE IF EXISTS `vacancies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vacancies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `responsibilities` json DEFAULT NULL,
  `requirements` json DEFAULT NULL,
  `work_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `work_schedule` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `work_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `map_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `probation_period` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `salary_range` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `additional_info` text COLLATE utf8mb4_unicode_ci,
  `promo_text` text COLLATE utf8mb4_unicode_ci,
  `website_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ai_prompt` text COLLATE utf8mb4_unicode_ci,
  `company_id` bigint unsigned NOT NULL,
  `specialization_id` bigint unsigned NOT NULL,
  `platform_id` bigint unsigned NOT NULL,
  `status` enum('draft','pending','approved','rejected','published','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `auto_close_at` timestamp NULL DEFAULT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `salary_min` int unsigned DEFAULT NULL,
  `salary_max` int unsigned DEFAULT NULL,
  `employment_type` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `experience_level` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_remote` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `vacancies_company_id_foreign` (`company_id`),
  KEY `vacancies_specialization_id_foreign` (`specialization_id`),
  KEY `vacancies_platform_id_foreign` (`platform_id`),
  KEY `vacancies_approved_by_foreign` (`approved_by`),
  CONSTRAINT `vacancies_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `vacancies_company_id_foreign` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vacancies_platform_id_foreign` FOREIGN KEY (`platform_id`) REFERENCES `platforms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vacancies_specialization_id_foreign` FOREIGN KEY (`specialization_id`) REFERENCES `specializations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vacancies`
--

LOCK TABLES `vacancies` WRITE;
/*!40000 ALTER TABLE `vacancies` DISABLE KEYS */;
INSERT INTO `vacancies` VALUES (1,'Инженер-разработчик микросхем','Разработка и проектирование интегральных схем для различных применений. Работа с CAD-системами, моделирование и верификация проектов.','\"[\\\"\\\\u041f\\\\u0440\\\\u043e\\\\u0435\\\\u043a\\\\u0442\\\\u0438\\\\u0440\\\\u043e\\\\u0432\\\\u0430\\\\u043d\\\\u0438\\\\u0435 \\\\u043c\\\\u0438\\\\u043a\\\\u0440\\\\u043e\\\\u0441\\\\u0445\\\\u0435\\\\u043c\\\",\\\"\\\\u041c\\\\u043e\\\\u0434\\\\u0435\\\\u043b\\\\u0438\\\\u0440\\\\u043e\\\\u0432\\\\u0430\\\\u043d\\\\u0438\\\\u0435 \\\\u0438 \\\\u0432\\\\u0435\\\\u0440\\\\u0438\\\\u0444\\\\u0438\\\\u043a\\\\u0430\\\\u0446\\\\u0438\\\\u044f\\\",\\\"\\\\u0420\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u0430 \\\\u0441 \\\\u0442\\\\u0435\\\\u0445\\\\u043f\\\\u0440\\\\u043e\\\\u0446\\\\u0435\\\\u0441\\\\u0441\\\\u0430\\\\u043c\\\\u0438\\\",\\\"\\\\u0412\\\\u0437\\\\u0430\\\\u0438\\\\u043c\\\\u043e\\\\u0434\\\\u0435\\\\u0439\\\\u0441\\\\u0442\\\\u0432\\\\u0438\\\\u0435 \\\\u0441 \\\\u043f\\\\u0440\\\\u043e\\\\u0438\\\\u0437\\\\u0432\\\\u043e\\\\u0434\\\\u0441\\\\u0442\\\\u0432\\\\u0435\\\\u043d\\\\u043d\\\\u044b\\\\u043c\\\\u0438 \\\\u043f\\\\u043e\\\\u0434\\\\u0440\\\\u0430\\\\u0437\\\\u0434\\\\u0435\\\\u043b\\\\u0435\\\\u043d\\\\u0438\\\\u044f\\\\u043c\\\\u0438\\\"]\"','\"[\\\"\\\\u0412\\\\u044b\\\\u0441\\\\u0448\\\\u0435\\\\u0435 \\\\u0442\\\\u0435\\\\u0445\\\\u043d\\\\u0438\\\\u0447\\\\u0435\\\\u0441\\\\u043a\\\\u043e\\\\u0435 \\\\u043e\\\\u0431\\\\u0440\\\\u0430\\\\u0437\\\\u043e\\\\u0432\\\\u0430\\\\u043d\\\\u0438\\\\u0435 \\\\u0432 \\\\u043e\\\\u0431\\\\u043b\\\\u0430\\\\u0441\\\\u0442\\\\u0438 \\\\u044d\\\\u043b\\\\u0435\\\\u043a\\\\u0442\\\\u0440\\\\u043e\\\\u043d\\\\u0438\\\\u043a\\\\u0438 \\\\u0438\\\\u043b\\\\u0438 \\\\u043c\\\\u0438\\\\u043a\\\\u0440\\\\u043e\\\\u044d\\\\u043b\\\\u0435\\\\u043a\\\\u0442\\\\u0440\\\\u043e\\\\u043d\\\\u0438\\\\u043a\\\\u0438\\\",\\\"\\\\u041e\\\\u043f\\\\u044b\\\\u0442 \\\\u0440\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u044b \\\\u0441 CAD-\\\\u0441\\\\u0438\\\\u0441\\\\u0442\\\\u0435\\\\u043c\\\\u0430\\\\u043c\\\\u0438 (Cadence, Synopsys)\\\",\\\"\\\\u0417\\\\u043d\\\\u0430\\\\u043d\\\\u0438\\\\u0435 \\\\u044f\\\\u0437\\\\u044b\\\\u043a\\\\u043e\\\\u0432 \\\\u043f\\\\u0440\\\\u043e\\\\u0433\\\\u0440\\\\u0430\\\\u043c\\\\u043c\\\\u0438\\\\u0440\\\\u043e\\\\u0432\\\\u0430\\\\u043d\\\\u0438\\\\u044f VHDL\\\\/Verilog\\\"]\"',NULL,NULL,'Москва, Зеленоград',NULL,NULL,'80000-150000',NULL,NULL,NULL,NULL,NULL,1,8,1,'rejected','2025-10-13 19:33:20',NULL,NULL,'2025-10-18 19:33:20','2025-10-18 22:37:16',NULL,NULL,NULL,NULL,NULL,0),(2,'Стажер-инженер','Стажировка в области разработки полупроводниковых приборов. Изучение современных технологий и участие в реальных проектах.','\"[\\\"\\\\u0418\\\\u0437\\\\u0443\\\\u0447\\\\u0435\\\\u043d\\\\u0438\\\\u0435 \\\\u0442\\\\u0435\\\\u0445\\\\u043d\\\\u043e\\\\u043b\\\\u043e\\\\u0433\\\\u0438\\\\u0447\\\\u0435\\\\u0441\\\\u043a\\\\u0438\\\\u0445 \\\\u043f\\\\u0440\\\\u043e\\\\u0446\\\\u0435\\\\u0441\\\\u0441\\\\u043e\\\\u0432\\\",\\\"\\\\u041f\\\\u043e\\\\u043c\\\\u043e\\\\u0449\\\\u044c \\\\u0432 \\\\u043f\\\\u0440\\\\u043e\\\\u0435\\\\u043a\\\\u0442\\\\u0438\\\\u0440\\\\u043e\\\\u0432\\\\u0430\\\\u043d\\\\u0438\\\\u0438\\\",\\\"\\\\u041f\\\\u0440\\\\u043e\\\\u0432\\\\u0435\\\\u0434\\\\u0435\\\\u043d\\\\u0438\\\\u0435 \\\\u0438\\\\u0437\\\\u043c\\\\u0435\\\\u0440\\\\u0435\\\\u043d\\\\u0438\\\\u0439 \\\\u0438 \\\\u0442\\\\u0435\\\\u0441\\\\u0442\\\\u0438\\\\u0440\\\\u043e\\\\u0432\\\\u0430\\\\u043d\\\\u0438\\\\u044f\\\"]\"','\"[\\\"\\\\u0421\\\\u0442\\\\u0443\\\\u0434\\\\u0435\\\\u043d\\\\u0442 3-5 \\\\u043a\\\\u0443\\\\u0440\\\\u0441\\\\u0430 \\\\u0442\\\\u0435\\\\u0445\\\\u043d\\\\u0438\\\\u0447\\\\u0435\\\\u0441\\\\u043a\\\\u043e\\\\u0433\\\\u043e \\\\u0432\\\\u0443\\\\u0437\\\\u0430 \\\\u043f\\\\u043e \\\\u0441\\\\u043f\\\\u0435\\\\u0446\\\\u0438\\\\u0430\\\\u043b\\\\u044c\\\\u043d\\\\u043e\\\\u0441\\\\u0442\\\\u0438 \\\\\\\"\\\\u042d\\\\u043b\\\\u0435\\\\u043a\\\\u0442\\\\u0440\\\\u043e\\\\u043d\\\\u0438\\\\u043a\\\\u0430\\\\\\\" \\\\u0438\\\\u043b\\\\u0438 \\\\\\\"\\\\u041c\\\\u0438\\\\u043a\\\\u0440\\\\u043e\\\\u044d\\\\u043b\\\\u0435\\\\u043a\\\\u0442\\\\u0440\\\\u043e\\\\u043d\\\\u0438\\\\u043a\\\\u0430\\\\\\\"\\\",\\\"\\\\u0411\\\\u0430\\\\u0437\\\\u043e\\\\u0432\\\\u044b\\\\u0435 \\\\u0437\\\\u043d\\\\u0430\\\\u043d\\\\u0438\\\\u044f \\\\u0444\\\\u0438\\\\u0437\\\\u0438\\\\u043a\\\\u0438 \\\\u043f\\\\u043e\\\\u043b\\\\u0443\\\\u043f\\\\u0440\\\\u043e\\\\u0432\\\\u043e\\\\u0434\\\\u043d\\\\u0438\\\\u043a\\\\u043e\\\\u0432\\\"]\"',NULL,NULL,'Москва, Зеленоград',NULL,NULL,'25000',NULL,NULL,NULL,NULL,NULL,1,8,1,'published','2025-10-15 19:33:20',NULL,NULL,'2025-10-18 19:33:20','2025-10-18 19:33:20',NULL,NULL,NULL,NULL,NULL,0),(3,'Frontend разработчик','Разработка пользовательских интерфейсов для систем управления производством и контроля качества.','\"[\\\"\\\\u0420\\\\u0430\\\\u0437\\\\u0440\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u043a\\\\u0430 \\\\u043a\\\\u043e\\\\u043c\\\\u043f\\\\u043e\\\\u043d\\\\u0435\\\\u043d\\\\u0442\\\\u043e\\\\u0432 \\\\u0438\\\\u043d\\\\u0442\\\\u0435\\\\u0440\\\\u0444\\\\u0435\\\\u0439\\\\u0441\\\\u0430\\\",\\\"\\\\u0418\\\\u043d\\\\u0442\\\\u0435\\\\u0433\\\\u0440\\\\u0430\\\\u0446\\\\u0438\\\\u044f \\\\u0441 backend API\\\",\\\"\\\\u041e\\\\u043f\\\\u0442\\\\u0438\\\\u043c\\\\u0438\\\\u0437\\\\u0430\\\\u0446\\\\u0438\\\\u044f \\\\u043f\\\\u0440\\\\u043e\\\\u0438\\\\u0437\\\\u0432\\\\u043e\\\\u0434\\\\u0438\\\\u0442\\\\u0435\\\\u043b\\\\u044c\\\\u043d\\\\u043e\\\\u0441\\\\u0442\\\\u0438\\\",\\\"\\\\u0422\\\\u0435\\\\u0441\\\\u0442\\\\u0438\\\\u0440\\\\u043e\\\\u0432\\\\u0430\\\\u043d\\\\u0438\\\\u0435\\\"]\"','\"[\\\"\\\\u041e\\\\u043f\\\\u044b\\\\u0442 \\\\u0440\\\\u0430\\\\u0437\\\\u0440\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u043a\\\\u0438 \\\\u043d\\\\u0430 React\\\\/Vue.js\\\",\\\"\\\\u0417\\\\u043d\\\\u0430\\\\u043d\\\\u0438\\\\u0435 TypeScript\\\",\\\"\\\\u041e\\\\u043f\\\\u044b\\\\u0442 \\\\u0440\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u044b \\\\u0441 REST API\\\",\\\"\\\\u041f\\\\u043e\\\\u043d\\\\u0438\\\\u043c\\\\u0430\\\\u043d\\\\u0438\\\\u0435 \\\\u043f\\\\u0440\\\\u0438\\\\u043d\\\\u0446\\\\u0438\\\\u043f\\\\u043e\\\\u0432 UI\\\\/UX \\\\u0434\\\\u0438\\\\u0437\\\\u0430\\\\u0439\\\\u043d\\\\u0430\\\"]\"',NULL,NULL,'Москва, Зеленоград',NULL,NULL,'90000-180000',NULL,NULL,NULL,NULL,NULL,2,2,1,'published','2025-10-11 19:33:20',NULL,NULL,'2025-10-18 19:33:20','2025-10-18 19:33:20',NULL,NULL,NULL,NULL,NULL,0),(4,'Backend разработчик (Python)','Разработка серверной части систем управления производственными процессами и аналитики.','\"[\\\"\\\\u0420\\\\u0430\\\\u0437\\\\u0440\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u043a\\\\u0430 API\\\",\\\"\\\\u0420\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u0430 \\\\u0441 \\\\u0431\\\\u0430\\\\u0437\\\\u0430\\\\u043c\\\\u0438 \\\\u0434\\\\u0430\\\\u043d\\\\u043d\\\\u044b\\\\u0445\\\",\\\"\\\\u0418\\\\u043d\\\\u0442\\\\u0435\\\\u0433\\\\u0440\\\\u0430\\\\u0446\\\\u0438\\\\u044f \\\\u0441 \\\\u0432\\\\u043d\\\\u0435\\\\u0448\\\\u043d\\\\u0438\\\\u043c\\\\u0438 \\\\u0441\\\\u0438\\\\u0441\\\\u0442\\\\u0435\\\\u043c\\\\u0430\\\\u043c\\\\u0438\\\",\\\"\\\\u041e\\\\u043f\\\\u0442\\\\u0438\\\\u043c\\\\u0438\\\\u0437\\\\u0430\\\\u0446\\\\u0438\\\\u044f \\\\u043f\\\\u0440\\\\u043e\\\\u0438\\\\u0437\\\\u0432\\\\u043e\\\\u0434\\\\u0438\\\\u0442\\\\u0435\\\\u043b\\\\u044c\\\\u043d\\\\u043e\\\\u0441\\\\u0442\\\\u0438\\\"]\"','\"[\\\"\\\\u041e\\\\u043f\\\\u044b\\\\u0442 \\\\u0440\\\\u0430\\\\u0437\\\\u0440\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u043a\\\\u0438 \\\\u043d\\\\u0430 Python (Django\\\\/FastAPI)\\\",\\\"\\\\u0417\\\\u043d\\\\u0430\\\\u043d\\\\u0438\\\\u0435 PostgreSQL\\\",\\\"\\\\u041e\\\\u043f\\\\u044b\\\\u0442 \\\\u0440\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u044b \\\\u0441 Docker\\\",\\\"\\\\u041f\\\\u043e\\\\u043d\\\\u0438\\\\u043c\\\\u0430\\\\u043d\\\\u0438\\\\u0435 \\\\u043c\\\\u0438\\\\u043a\\\\u0440\\\\u043e\\\\u0441\\\\u0435\\\\u0440\\\\u0432\\\\u0438\\\\u0441\\\\u043d\\\\u043e\\\\u0439 \\\\u0430\\\\u0440\\\\u0445\\\\u0438\\\\u0442\\\\u0435\\\\u043a\\\\u0442\\\\u0443\\\\u0440\\\\u044b\\\"]\"',NULL,NULL,'Москва, Зеленоград',NULL,NULL,'100000-200000',NULL,NULL,NULL,NULL,NULL,2,2,1,'published','2025-10-08 19:33:20',NULL,NULL,'2025-10-18 19:33:20','2025-10-18 19:33:20',NULL,NULL,NULL,NULL,NULL,0),(5,'QA Engineer','Тестирование мобильных приложений и веб-платформ. Автоматизация тестирования и обеспечение качества продукта.','\"[\\\"\\\\u041d\\\\u0430\\\\u043f\\\\u0438\\\\u0441\\\\u0430\\\\u043d\\\\u0438\\\\u0435 \\\\u0442\\\\u0435\\\\u0441\\\\u0442-\\\\u043f\\\\u043b\\\\u0430\\\\u043d\\\\u043e\\\\u0432\\\",\\\"\\\\u041f\\\\u0440\\\\u043e\\\\u0432\\\\u0435\\\\u0434\\\\u0435\\\\u043d\\\\u0438\\\\u0435 \\\\u0442\\\\u0435\\\\u0441\\\\u0442\\\\u0438\\\\u0440\\\\u043e\\\\u0432\\\\u0430\\\\u043d\\\\u0438\\\\u044f\\\",\\\"\\\\u0421\\\\u043e\\\\u0437\\\\u0434\\\\u0430\\\\u043d\\\\u0438\\\\u0435 \\\\u0430\\\\u0432\\\\u0442\\\\u043e\\\\u0442\\\\u0435\\\\u0441\\\\u0442\\\\u043e\\\\u0432\\\",\\\"\\\\u0410\\\\u043d\\\\u0430\\\\u043b\\\\u0438\\\\u0437 \\\\u0431\\\\u0430\\\\u0433\\\\u043e\\\\u0432\\\"]\"','\"[\\\"\\\\u041e\\\\u043f\\\\u044b\\\\u0442 \\\\u0440\\\\u0443\\\\u0447\\\\u043d\\\\u043e\\\\u0433\\\\u043e \\\\u0438 \\\\u0430\\\\u0432\\\\u0442\\\\u043e\\\\u043c\\\\u0430\\\\u0442\\\\u0438\\\\u0437\\\\u0438\\\\u0440\\\\u043e\\\\u0432\\\\u0430\\\\u043d\\\\u043d\\\\u043e\\\\u0433\\\\u043e \\\\u0442\\\\u0435\\\\u0441\\\\u0442\\\\u0438\\\\u0440\\\\u043e\\\\u0432\\\\u0430\\\\u043d\\\\u0438\\\\u044f\\\",\\\"\\\\u0417\\\\u043d\\\\u0430\\\\u043d\\\\u0438\\\\u0435 Selenium, Postman\\\",\\\"\\\\u0411\\\\u0430\\\\u0437\\\\u043e\\\\u0432\\\\u044b\\\\u0435 \\\\u0437\\\\u043d\\\\u0430\\\\u043d\\\\u0438\\\\u044f \\\\u043f\\\\u0440\\\\u043e\\\\u0433\\\\u0440\\\\u0430\\\\u043c\\\\u043c\\\\u0438\\\\u0440\\\\u043e\\\\u0432\\\\u0430\\\\u043d\\\\u0438\\\\u044f\\\"]\"',NULL,NULL,'Москва',NULL,NULL,'70000-140000',NULL,NULL,NULL,NULL,NULL,3,2,1,'published','2025-10-16 19:33:20',NULL,NULL,'2025-10-18 19:33:20','2025-10-18 19:33:20',NULL,NULL,NULL,NULL,NULL,0),(6,'Стажер Frontend разработчик','Стажировка по разработке пользовательских интерфейсов. Изучение современных фреймворков и участие в проектах.','\"[\\\"\\\\u0418\\\\u0437\\\\u0443\\\\u0447\\\\u0435\\\\u043d\\\\u0438\\\\u0435 React\\\\/Vue.js\\\",\\\"\\\\u0420\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u0430 \\\\u0441 \\\\u0434\\\\u0438\\\\u0437\\\\u0430\\\\u0439\\\\u043d-\\\\u0441\\\\u0438\\\\u0441\\\\u0442\\\\u0435\\\\u043c\\\\u0430\\\\u043c\\\\u0438\\\",\\\"\\\\u041f\\\\u043e\\\\u043c\\\\u043e\\\\u0449\\\\u044c \\\\u0432 \\\\u0440\\\\u0430\\\\u0437\\\\u0440\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u043a\\\\u0435 \\\\u043a\\\\u043e\\\\u043c\\\\u043f\\\\u043e\\\\u043d\\\\u0435\\\\u043d\\\\u0442\\\\u043e\\\\u0432\\\"]\"','\"[\\\"\\\\u0411\\\\u0430\\\\u0437\\\\u043e\\\\u0432\\\\u044b\\\\u0435 \\\\u0437\\\\u043d\\\\u0430\\\\u043d\\\\u0438\\\\u044f HTML, CSS, JavaScript\\\",\\\"\\\\u041e\\\\u0431\\\\u0443\\\\u0447\\\\u0430\\\\u0435\\\\u043c\\\\u043e\\\\u0441\\\\u0442\\\\u044c \\\\u0438 \\\\u0436\\\\u0435\\\\u043b\\\\u0430\\\\u043d\\\\u0438\\\\u0435 \\\\u0440\\\\u0430\\\\u0437\\\\u0432\\\\u0438\\\\u0432\\\\u0430\\\\u0442\\\\u044c\\\\u0441\\\\u044f \\\\u0432 \\\\u043e\\\\u0431\\\\u043b\\\\u0430\\\\u0441\\\\u0442\\\\u0438 frontend \\\\u0440\\\\u0430\\\\u0437\\\\u0440\\\\u0430\\\\u0431\\\\u043e\\\\u0442\\\\u043a\\\\u0438\\\"]\"',NULL,NULL,'Москва',NULL,NULL,'30000',NULL,NULL,NULL,NULL,NULL,3,2,1,'published','2025-10-17 19:33:20',NULL,NULL,'2025-10-18 19:33:20','2025-10-18 19:33:20',NULL,NULL,NULL,NULL,NULL,0),(7,'Питонист','писать ии','\"ходить в офис\"','\"опыт 2+ лет\"',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,1,2,1,'rejected',NULL,NULL,NULL,'2025-10-18 23:16:36','2025-10-18 23:18:00',NULL,NULL,NULL,NULL,NULL,0),(8,'Backend Senior PHP','Вакансия для сильных PHP разработчиков','\"работа удаленно, 5/2\"','\"magento, kafka, mysql\"',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Ищем веб разработчика с опытом более 2 лет опыта который умеет писать интернет магазины',1,2,1,'published',NULL,NULL,NULL,'2025-10-19 02:57:41','2025-10-19 02:57:52',NULL,NULL,NULL,NULL,NULL,0);
/*!40000 ALTER TABLE `vacancies` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-10-19  3:02:13
