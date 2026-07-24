-- MySQL dump 10.13  Distrib 9.4.0, for macos14.7 (x86_64)
--
-- Host: localhost    Database: sql_kepoin
-- ------------------------------------------------------
-- Server version	9.4.0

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
-- Table structure for table `input_pelanggaran`
--

DROP TABLE IF EXISTS `input_pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `input_pelanggaran` (
  `id` int NOT NULL AUTO_INCREMENT,
  `waktu` datetime NOT NULL,
  `siswa` int NOT NULL,
  `kelas` int NOT NULL,
  `pelanggaran` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=583 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `input_pelanggaran`
--

LOCK TABLES `input_pelanggaran` WRITE;
/*!40000 ALTER TABLE `input_pelanggaran` DISABLE KEYS */;
INSERT INTO `input_pelanggaran` VALUES (11,'2024-07-23 08:53:00',57,5,13),(12,'2024-07-23 08:54:00',45,4,13),(17,'2024-07-23 09:12:00',65,6,7),(21,'2024-07-24 07:38:00',65,6,7),(28,'2024-07-25 08:20:00',61,6,32),(32,'2024-07-25 08:26:00',50,5,7),(33,'2024-07-25 07:00:00',60,6,7),(36,'2024-02-05 07:00:00',47,4,7),(37,'2024-07-25 07:00:00',45,4,7),(38,'2004-02-05 07:00:00',42,4,7),(39,'2024-07-25 07:00:00',65,6,7),(45,'2024-07-25 07:00:00',54,5,7),(49,'2024-07-26 07:00:00',61,6,32),(68,'2024-07-27 07:05:00',42,4,7),(69,'2024-07-27 07:00:00',50,5,7),(74,'2024-07-29 07:05:00',72,6,7),(75,'2024-07-29 07:05:00',65,6,7),(77,'2024-07-29 07:05:00',54,5,7),(78,'2024-07-29 07:05:00',50,5,7),(80,'2024-07-29 07:04:00',42,4,7),(81,'2024-07-29 07:00:00',77,4,10),(86,'2024-07-29 07:05:00',45,4,7),(91,'2024-07-30 07:05:00',65,6,7),(97,'2024-07-30 07:00:00',36,4,31),(99,'2024-07-31 07:05:00',65,6,7),(103,'2024-07-31 08:07:00',50,5,32),(104,'2024-07-31 07:00:00',59,5,32),(106,'2024-07-31 07:00:00',42,4,7),(108,'2024-07-31 07:00:00',45,4,7),(109,'2024-07-31 07:00:00',59,5,7),(116,'2024-07-31 07:00:00',59,5,13),(117,'2024-08-01 07:00:00',57,5,13),(120,'2024-08-01 07:00:00',42,4,7),(125,'2024-08-01 07:00:00',65,6,7),(127,'2024-08-05 07:15:00',45,4,7),(128,'2024-08-05 07:00:00',65,6,7),(129,'2024-08-05 07:05:00',66,6,7),(134,'2024-08-05 07:00:00',59,5,7),(137,'2024-08-06 07:00:00',37,4,32),(138,'2024-08-06 07:00:00',59,5,32),(139,'2024-08-06 07:00:00',46,4,10),(140,'2024-08-06 07:00:00',50,5,7),(141,'2024-08-06 07:00:00',65,6,12),(146,'2024-08-06 07:00:00',45,4,7),(148,'2024-08-06 07:00:00',64,6,7),(149,'2024-08-07 07:00:00',61,6,32),(150,'2024-08-07 07:00:00',40,4,32),(151,'2024-08-07 07:00:00',59,5,32),(153,'2024-08-07 07:00:00',39,4,7),(155,'2024-08-07 07:00:00',54,5,7),(156,'2024-08-07 07:00:00',65,6,7),(159,'2024-08-08 07:00:00',59,5,13),(163,'2024-08-12 07:15:00',65,6,7),(171,'2024-08-12 07:05:00',64,6,7),(173,'2024-08-19 07:00:00',37,4,32),(174,'2024-08-19 07:05:00',64,6,7),(178,'2024-08-19 07:15:00',65,6,7),(181,'2024-08-21 08:00:00',73,6,33),(182,'2024-08-21 08:00:00',37,4,33),(183,'2024-08-21 07:15:00',65,6,7),(186,'2024-08-28 07:15:00',65,6,7),(187,'2024-08-30 07:15:00',65,6,7),(189,'2024-09-03 07:00:00',65,6,7),(192,'2024-09-04 07:00:00',46,4,7),(194,'2024-09-05 07:00:00',42,4,7),(202,'2024-09-23 07:15:00',65,6,7),(204,'2024-10-02 07:30:00',65,6,7),(205,'2024-10-04 07:05:00',65,6,7),(208,'2024-10-11 07:00:00',42,4,7),(213,'2024-08-08 07:00:00',65,6,34),(214,'2024-08-26 07:00:00',65,6,34),(215,'2024-10-15 07:00:00',65,6,34),(223,'2024-10-23 07:05:00',65,6,7),(224,'2024-10-23 07:05:00',42,4,7),(228,'2024-10-21 07:00:00',54,5,7),(236,'2024-10-21 07:00:00',47,4,7),(240,'2024-10-24 07:00:00',46,4,7),(241,'2024-10-24 07:00:00',42,4,7),(242,'2024-10-24 06:55:00',52,5,14),(243,'2024-10-24 06:55:00',73,6,14),(244,'2024-10-24 06:55:00',37,4,14),(245,'2024-10-24 06:55:00',45,4,13),(246,'2024-10-24 06:55:00',60,6,13),(249,'2024-10-23 07:00:00',68,6,7),(255,'2024-11-08 07:06:00',65,6,7),(258,'2024-11-20 07:32:00',65,6,7),(263,'2024-12-02 07:05:00',65,6,7),(265,'2024-12-03 07:06:00',65,6,7),(270,'2024-12-04 07:04:00',65,6,7),(276,'2024-12-09 07:02:00',65,6,7),(277,'2024-12-02 07:00:00',59,5,32),(278,'2024-11-21 07:00:00',59,5,32),(279,'2024-12-04 07:00:00',59,5,32),(280,'2024-12-05 07:00:00',59,5,32),(281,'2024-12-09 07:00:00',59,5,32),(282,'2024-11-25 07:00:00',59,5,32),(285,'2024-12-06 07:05:00',65,6,12),(290,'2024-11-21 07:00:00',50,5,32),(291,'2024-11-27 07:00:00',50,5,13),(292,'2024-12-05 07:00:00',50,5,13),(293,'2024-12-03 07:01:00',50,5,7),(294,'2024-11-30 07:00:00',50,5,32),(295,'2024-11-23 08:00:00',50,5,32),(303,'2025-01-17 07:00:00',37,4,32),(304,'2025-01-17 07:00:00',40,4,32),(315,'2025-01-17 07:05:00',64,6,7),(316,'2025-01-17 07:05:00',70,6,7),(317,'2025-01-16 07:05:00',52,5,31),(318,'2025-01-16 07:05:00',65,6,31),(320,'2025-01-18 07:05:00',44,4,7),(321,'2025-01-18 07:05:00',73,6,7),(324,'2025-01-18 07:05:00',70,6,7),(325,'2025-01-18 07:05:00',60,6,7),(326,'2025-01-18 07:05:00',63,6,7),(327,'2025-01-18 07:05:00',77,4,7),(328,'2025-01-18 07:05:00',47,4,7),(329,'2025-01-18 07:05:00',59,5,7),(330,'2025-01-18 07:05:00',57,5,7),(331,'2025-01-18 07:05:00',46,4,7),(332,'2025-01-18 07:05:00',54,5,7),(333,'2025-01-18 07:05:00',67,6,7),(334,'2025-01-18 07:05:00',66,6,7),(335,'2025-01-18 07:05:00',37,4,32),(336,'2025-01-18 07:05:00',49,5,32),(341,'2025-01-20 07:05:00',65,6,7),(343,'2025-01-20 07:05:00',47,4,7),(344,'2025-01-20 07:05:00',46,4,7),(345,'2025-01-20 07:05:00',59,5,10),(346,'2025-01-20 07:00:00',50,5,7),(347,'2025-02-04 07:00:00',67,6,32),(348,'2025-02-04 07:00:00',65,6,7),(349,'2025-02-04 07:06:00',83,4,7),(350,'2025-02-04 07:06:00',83,4,10),(351,'2025-02-04 07:06:00',65,6,10),(352,'2025-02-04 07:06:00',65,6,12),(353,'2025-02-04 07:00:00',58,5,32),(354,'2025-02-04 07:00:00',50,5,13),(358,'2025-02-04 07:01:00',42,4,7),(359,'2025-02-03 07:05:00',42,4,7),(361,'2025-02-04 07:00:00',59,5,32),(368,'2025-02-11 07:00:00',83,4,31),(369,'2025-02-11 07:00:00',57,5,13),(373,'2025-02-17 07:05:00',65,6,7),(375,'2025-02-17 06:45:00',84,4,10),(378,'2025-02-17 07:00:00',40,4,12),(379,'2025-02-17 07:00:00',37,4,32),(380,'2025-02-17 07:00:00',52,5,32),(381,'2025-02-17 07:00:00',73,6,32),(382,'2025-02-17 07:00:00',77,4,32),(383,'2025-02-17 07:00:00',66,6,32),(388,'2025-02-18 07:00:00',65,6,10),(390,'2025-02-18 07:00:00',77,4,10),(391,'2025-02-18 07:00:00',54,5,32),(392,'2025-02-18 07:00:00',57,5,13),(393,'2025-02-18 07:00:00',47,4,31),(396,'2025-02-18 07:00:00',45,4,13),(400,'2025-02-18 07:00:00',50,5,13),(402,'2025-02-19 07:06:00',65,6,7),(405,'2025-02-19 07:00:00',52,5,32),(407,'2025-02-19 07:00:00',73,6,32),(408,'2025-02-19 07:00:00',44,4,32),(409,'2025-02-19 07:00:00',40,4,13),(410,'2025-02-19 07:00:00',54,5,13),(411,'2025-02-19 07:00:00',59,5,13),(413,'2025-02-20 07:00:00',52,5,32),(414,'2025-02-20 07:00:00',61,6,32),(415,'2025-02-20 07:00:00',62,6,32),(416,'2025-02-20 07:00:00',45,4,13),(417,'2025-02-20 07:00:00',57,5,13),(423,'2025-02-20 07:00:00',59,5,13),(427,'2025-04-17 07:00:00',66,6,12),(428,'2025-04-17 07:00:00',52,5,12),(429,'2025-04-22 07:00:00',57,5,13),(430,'2025-04-22 07:00:00',54,5,13),(431,'2025-04-22 07:00:00',44,4,13),(432,'2025-02-13 07:01:00',42,4,7),(433,'2025-02-15 07:11:00',43,4,7),(434,'2025-02-14 07:01:00',83,4,7),(435,'2025-02-22 07:01:00',83,4,7),(459,'2025-04-29 07:00:00',59,5,13),(460,'2025-04-29 07:00:00',83,4,31),(461,'2025-04-29 07:00:00',64,6,10),(462,'2025-04-29 07:00:00',54,5,13),(463,'2025-04-29 07:00:00',57,5,13),(464,'2025-04-29 06:07:00',61,6,32),(465,'2025-04-29 07:00:00',65,6,12),(466,'2025-04-29 07:00:00',52,5,13),(474,'2025-04-22 07:00:00',84,4,10),(475,'2025-04-22 07:00:00',83,4,31),(476,'2025-04-22 07:00:00',77,4,31),(477,'2025-02-15 07:06:00',61,6,7),(478,'2025-02-11 07:06:00',65,6,7),(479,'2025-12-02 07:07:00',65,6,7),(480,'2025-02-04 07:05:00',65,6,7),(481,'2025-02-02 07:06:00',64,6,7),(482,'2025-12-02 07:05:00',59,5,7),(483,'2025-05-02 07:00:00',59,5,13),(484,'2025-05-02 07:00:00',45,4,13),(485,'2025-05-02 07:00:00',46,4,32),(486,'2025-05-02 07:00:00',65,6,12),(487,'2025-05-06 07:00:00',73,6,13),(488,'2025-05-06 07:00:00',37,4,13),(489,'2025-05-06 07:00:00',40,4,13),(490,'2025-05-06 07:00:00',40,4,35),(491,'2025-05-06 07:00:00',77,4,31),(492,'2025-05-06 07:00:00',83,4,10),(493,'2025-05-06 07:00:00',54,5,13),(494,'2025-05-06 07:00:00',83,4,31),(495,'2025-05-07 07:01:00',42,4,7),(496,'2025-05-07 07:01:00',65,6,7),(497,'2025-05-08 07:01:00',65,6,7),(498,'2025-05-08 07:02:00',64,6,7),(499,'2025-05-08 07:02:00',42,4,7),(500,'2025-05-08 07:00:00',77,4,31),(501,'2025-05-08 07:01:00',65,6,12),(502,'2025-05-08 07:00:00',73,6,13),(503,'2025-05-08 07:00:00',37,4,13),(504,'2025-05-08 07:00:00',44,4,13),(506,'2025-05-08 07:00:00',66,6,32),(507,'2025-05-08 07:00:00',61,6,7),(508,'2025-05-08 07:00:00',46,4,7),(509,'2025-05-08 07:00:00',83,4,21),(510,'2025-05-08 07:00:00',47,4,7),(511,'2025-05-08 07:00:00',72,6,7),(512,'2025-05-08 07:00:00',46,4,12),(513,'2025-05-09 07:00:00',63,6,32),(514,'2025-05-09 07:00:00',52,5,32),(515,'2025-05-09 07:00:00',66,6,32),(516,'2025-05-09 07:00:00',46,4,32),(517,'2025-05-09 07:00:00',41,4,32),(518,'2025-05-13 07:00:00',58,5,13),(519,'2025-05-13 07:00:00',73,6,13),(520,'2025-05-13 07:00:00',37,4,13),(521,'2025-05-13 07:00:00',41,4,31),(522,'2025-05-13 07:00:00',67,6,10),(523,'2025-05-13 07:00:00',67,6,31),(524,'2025-05-13 07:00:00',77,4,31),(525,'2025-05-13 07:00:00',52,5,13),(526,'2025-05-13 07:00:00',65,6,31),(527,'2025-05-10 07:00:00',54,5,13),(528,'2025-05-10 07:00:00',66,6,32),(529,'2025-05-10 07:00:00',67,6,36),(530,'2025-05-10 07:00:00',41,4,36),(531,'2025-05-10 07:00:00',84,4,36),(532,'2025-05-10 07:00:00',83,4,36),(533,'2025-05-10 07:00:00',64,6,32),(534,'2025-05-10 07:00:00',46,4,32),(535,'2025-05-14 07:02:00',42,4,7),(536,'2025-05-14 07:00:00',65,6,7),(537,'2025-05-14 07:02:00',64,6,7),(538,'2025-05-14 07:00:00',45,4,13),(539,'2025-05-14 07:00:00',37,4,13),(540,'2025-05-14 07:00:00',40,4,13),(541,'2025-05-14 07:00:00',73,6,13),(542,'2025-05-15 07:03:00',65,6,7),(543,'2025-05-15 07:00:00',83,4,7),(544,'2025-05-15 07:00:00',50,5,7),(545,'2025-05-15 07:00:00',61,6,32),(546,'2025-05-15 07:00:00',37,4,13),(547,'2025-05-15 07:00:00',54,5,31),(548,'2025-05-15 07:00:00',77,4,31),(549,'2025-05-15 07:00:00',83,4,31),(550,'2025-05-15 07:00:00',73,6,13),(551,'2025-05-16 07:00:00',54,5,13),(552,'2025-05-16 07:00:00',52,5,13),(553,'2025-05-16 07:00:00',53,5,13),(554,'2025-05-16 07:00:00',57,5,13),(555,'2025-05-16 07:00:00',59,5,13),(556,'2025-05-16 07:02:00',42,4,7),(557,'2025-05-16 07:01:00',64,6,7),(558,'2025-05-16 07:00:00',45,4,13),(559,'2025-05-16 07:00:00',37,4,13),(560,'2025-05-16 07:00:00',40,4,13),(561,'2025-05-19 07:03:00',64,6,7),(562,'2025-05-19 07:00:00',61,6,32),(563,'2025-05-19 07:00:00',83,4,31),(564,'2025-05-19 07:00:00',77,4,32),(565,'2025-05-19 07:00:00',62,6,32),(566,'2025-05-19 07:00:00',36,4,13),(567,'2025-05-19 07:00:00',57,5,13),(568,'2025-05-19 07:00:00',52,5,13),(569,'2025-05-19 07:00:00',44,4,13),(570,'2025-05-17 07:00:00',77,4,12),(571,'2025-05-17 07:00:00',66,6,32),(572,'2025-05-17 07:03:00',42,4,7),(573,'2025-05-20 07:06:00',65,6,7),(574,'2025-05-20 07:03:00',42,4,7),(575,'2025-05-20 07:00:00',62,6,32),(576,'2025-05-20 07:00:00',47,4,31),(577,'2025-05-20 07:00:00',50,5,32),(578,'2025-05-20 07:00:00',52,5,13),(579,'2025-05-30 07:05:00',42,4,7),(580,'2025-05-30 07:06:00',64,6,7),(581,'2025-05-30 07:00:00',46,4,36);
/*!40000 ALTER TABLE `input_pelanggaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `input_prestasi`
--

DROP TABLE IF EXISTS `input_prestasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `input_prestasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `waktu` datetime NOT NULL,
  `siswa` int NOT NULL,
  `kelas` int NOT NULL,
  `prestasi` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `input_prestasi`
--

LOCK TABLES `input_prestasi` WRITE;
/*!40000 ALTER TABLE `input_prestasi` DISABLE KEYS */;
INSERT INTO `input_prestasi` VALUES (6,'2024-06-20 00:04:00',52,5,7),(7,'2024-08-17 07:00:00',52,5,10),(9,'2024-08-17 07:00:00',49,5,10),(10,'2024-08-17 07:00:00',55,5,10),(11,'2024-08-17 07:00:00',51,5,10),(12,'2024-08-17 07:00:00',68,6,10),(13,'2024-08-17 07:00:00',72,6,10),(14,'2024-08-17 07:00:00',71,6,10),(15,'2024-08-17 07:00:00',61,6,10),(16,'2024-08-17 07:00:00',60,6,10),(17,'2024-08-17 07:00:00',70,6,10),(18,'2024-08-17 07:00:00',66,6,10),(19,'2024-08-17 07:00:00',67,6,10),(20,'2024-08-17 07:00:00',63,6,10),(47,'2024-10-12 07:00:00',65,6,12),(67,'2024-10-13 08:00:00',52,5,14),(68,'2024-10-13 08:00:00',54,5,14),(74,'2024-11-09 00:00:00',52,5,18),(80,'2024-08-17 07:00:00',80,6,10),(81,'2024-08-22 07:00:00',54,5,26),(82,'2025-04-26 07:00:00',72,6,27),(83,'2025-04-26 07:00:00',51,5,28),(84,'2025-04-26 07:00:00',83,4,28),(85,'2025-04-26 07:00:00',68,6,29),(86,'2025-04-26 08:00:00',54,5,30),(87,'2025-04-26 08:00:00',67,6,33),(88,'2025-04-26 08:00:00',60,6,32),(89,'2025-04-26 08:00:00',73,6,32);
/*!40000 ALTER TABLE `input_prestasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jurusan`
--

DROP TABLE IF EXISTS `jurusan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jurusan` (
  `jurusan_id` int NOT NULL AUTO_INCREMENT,
  `jurusan_nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`jurusan_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jurusan`
--

LOCK TABLES `jurusan` WRITE;
/*!40000 ALTER TABLE `jurusan` DISABLE KEYS */;
INSERT INTO `jurusan` VALUES (5,'IPA'),(6,'IPS'),(11,'UMUM');
/*!40000 ALTER TABLE `jurusan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas` (
  `kelas_id` int NOT NULL AUTO_INCREMENT,
  `kelas_nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `kelas_jurusan` int NOT NULL,
  `kelas_ta` int NOT NULL,
  PRIMARY KEY (`kelas_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES (4,'X ',11,3),(5,'XI-1 ',5,3),(6,'XI-2 ',6,3),(7,'XII IPA ',5,3),(8,'XII IPS ',6,3),(9,'X ',11,4),(10,'XI ',11,4),(11,'XII ',5,4),(12,'XII ',6,1),(13,'XII ',6,4);
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kelas_siswa`
--

DROP TABLE IF EXISTS `kelas_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas_siswa` (
  `ks_id` int NOT NULL AUTO_INCREMENT,
  `ks_siswa` int NOT NULL,
  `ks_kelas` int NOT NULL,
  PRIMARY KEY (`ks_id`)
) ENGINE=InnoDB AUTO_INCREMENT=150 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas_siswa`
--

LOCK TABLES `kelas_siswa` WRITE;
/*!40000 ALTER TABLE `kelas_siswa` DISABLE KEYS */;
INSERT INTO `kelas_siswa` VALUES (23,36,4),(24,39,4),(25,40,4),(26,45,4),(27,46,4),(28,44,4),(29,42,4),(30,41,4),(31,37,4),(32,37,4),(33,37,4),(34,47,4),(35,43,4),(36,59,5),(37,58,5),(38,57,5),(39,56,5),(40,55,5),(41,54,5),(42,53,5),(43,51,5),(44,52,5),(45,50,5),(46,49,5),(48,73,6),(49,72,6),(50,71,6),(51,70,6),(52,69,6),(53,68,6),(54,67,6),(55,66,6),(56,65,6),(57,64,6),(58,63,6),(59,62,6),(60,61,6),(61,60,6),(83,77,4),(86,80,6),(87,83,4),(90,84,4),(91,63,13),(92,69,13),(93,72,13),(94,65,13),(95,73,13),(96,80,13),(97,71,13),(98,70,13),(99,68,13),(100,67,13),(101,66,13),(102,64,13),(103,62,13),(104,61,13),(105,60,13),(106,59,11),(107,58,11),(108,57,11),(109,56,11),(110,55,11),(111,54,11),(112,53,11),(113,52,11),(114,51,11),(115,50,11),(116,49,11),(117,84,10),(118,83,10),(119,77,10),(120,47,10),(121,46,10),(122,45,10),(123,44,10),(124,43,10),(125,42,10),(126,41,10),(127,40,10),(128,39,10),(129,37,10),(130,36,10),(131,94,9),(132,93,9),(133,93,9),(134,92,9),(135,91,9),(136,88,9),(137,85,9),(138,89,9),(139,90,9),(140,86,9),(141,87,9),(142,95,9);
/*!40000 ALTER TABLE `kelas_siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pelanggaran`
--

DROP TABLE IF EXISTS `pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pelanggaran` (
  `pelanggaran_id` int NOT NULL AUTO_INCREMENT,
  `pelanggaran_nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pelanggaran_point` int NOT NULL,
  PRIMARY KEY (`pelanggaran_id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pelanggaran`
--

LOCK TABLES `pelanggaran` WRITE;
/*!40000 ALTER TABLE `pelanggaran` DISABLE KEYS */;
INSERT INTO `pelanggaran` VALUES (1,'Merokok',20),(2,'Narkoba',80),(4,'Bolos Sekolah',5),(5,'Mencuri',10),(6,'Membawa Senjata Tajam Ke Sekolah',20),(7,'Terlambat Datang Ke Sekolah',2),(8,'Tauran',50),(9,'Berseragam tapi tidak rapi',1),(10,'Tidak memakai atribut sekolah (dasi)',1),(11,'Tidak memakai atribut sekolah (ikat pinggang)',1),(12,'Tidak memakai atribut sekolah (kaos kaki)',1),(13,'Tidak memakai atribut sekolah (iket)',1),(14,'Tidak memakai atribut sekolah (memakai kerudung tidak dari lembaga)',1),(15,'bedge belum terpasang ',1),(16,'iket  tidak dipakai ',1),(17,'Mengenakan sepatu selain warna hitam polos',1),(18,'Berambut panjang (bagi pria)',1),(19,'Rambut dicat dengan warna selain hitam',1),(20,'Berpindah pindah tempat duduk waktu pelajaran, kecuali ada perintah dari guru di kelas ',1),(21,'Terlambat masuk kelas ',1),(22,'Membuang sampah tidak pada tempatnya,',1),(23,'Makan dan minum di kelas pada saat KBM',2),(25,'Tidak mengikuti kegiatan keagamaan atau kegiatan sekolah yang lainnya /kegiatan ekstra ',2),(26,'Mengganggu kelas lain',2),(27,'Keluar kelas tanpa izin ',2),(28,'Berada di kantin, kopsis, perpustakaan, UKS pada saat KBM berlangsung tanpa izin',2),(29,'Membeli makanan / minuman pada saat KBM berlangsung',2),(30,'Keluar sekolah tanpa izin sebelum sekolah usai',3),(31,'Tidak memakai jas Almamater',1),(32,'kaos kaki tidak sesuai',1),(33,'membawa make up ke Madrasah (kaca, lipstik, Lipthin, lipgloss)',5),(34,'Tidak masuk tanpa ada keterangan (ALPA)',2),(35,'berangkat sekolah memakai sandal (tidak ada keterangan)',2),(36,'Tidak memakai atribut sekolah (Hasduk)',1);
/*!40000 ALTER TABLE `pelanggaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengaturan_raport`
--

DROP TABLE IF EXISTS `pengaturan_raport`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengaturan_raport` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_madrasah` varchar(255) NOT NULL,
  `alamat_madrasah` text NOT NULL,
  `kota` varchar(100) NOT NULL,
  `nama_kepala` varchar(255) NOT NULL,
  `nip_kepala` varchar(50) NOT NULL,
  `nama_waka` varchar(255) NOT NULL,
  `nip_waka` varchar(50) NOT NULL,
  `judul_raport` varchar(255) NOT NULL,
  `sub_judul` varchar(255) NOT NULL,
  `logo_url` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengaturan_raport`
--

LOCK TABLES `pengaturan_raport` WRITE;
/*!40000 ALTER TABLE `pengaturan_raport` DISABLE KEYS */;
INSERT INTO `pengaturan_raport` VALUES (1,'Madrasah Aliyah YASMU','Jl. Kyai Sahlan I No. 24 Manyarejo','Gresik','Nur Ismawati, S.Pd.','-','Nurul Faridah, S.Pd','-','LAPORAN PRESTASI DAN PELANGGARAN SISWA','Sistem E-Point Siswa','gambar/sistem/logo.png','2025-09-15 05:55:02','2025-09-15 05:55:02');
/*!40000 ALTER TABLE `pengaturan_raport` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prestasi`
--

DROP TABLE IF EXISTS `prestasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `prestasi` (
  `prestasi_id` int NOT NULL AUTO_INCREMENT,
  `prestasi_nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `prestasi_point` int NOT NULL,
  PRIMARY KEY (`prestasi_id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prestasi`
--

LOCK TABLES `prestasi` WRITE;
/*!40000 ALTER TABLE `prestasi` DISABLE KEYS */;
INSERT INTO `prestasi` VALUES (2,'Juara Perlombaan Tingkat Desa',10),(3,'Juara Perlombaan Tingkat Nasional',30),(4,'Juara Perlombaan Melukis',15),(6,'Perlombaan Melukis Tingkat Nasional',40),(7,'Juara 1 KSM Kabupaten (Kompetensi SAINS MAdrasah) Mapel Kimia',50),(8,'Porseni',50),(10,'Partisipasi Mengikuti Upacara 17 Agustus ',3),(11,'Partisipasi mengikuti Pelatihan dari Luar Madrasah ',3),(12,'Partisipasi mengikuti lomba (Kompetisi PPKn UNESA 2024)',10),(13,'Peserta Mengikuti Sosialisasi dengan BNN (Badan Nakotika Nasional) dan UNESA ',2),(14,'Peserta mengikuti MLC (Math and Logic Cometition) Unair ',4),(15,'Partisipasi mengikuti Pelatihan AI dari PGN Saka ',2),(16,'Mengikuti Olimpiade Sains Jawa Timur (OSJT) Matematika Tahun 2024 (Medali Perak) ',35),(17,'Mengikuti Olimpiade Sains Jawa Timur (OSJT) Bhs. Inggris Tahun 2024 (Medali Perak)',35),(18,'Mengikuti Olimpiade Sains Jawa Timur (OSJT) Kimia Tahun 2024 (Medali Perunggu)',25),(19,'Mengikuti Olimpiade Sains Jawa Timur (OSJT) Geografi Tahun 2024 (Medali Perak)',35),(20,'Mengikuti Olimpiade Sains Jawa Timur (OSJT) Geografi Tahun 2024 (Medali Perunggu)',25),(21,'Mengikuti Olimpiade Sains Jawa Timur (OSJT) Matematika Tahun 2024 (Medali Perunggu)',25),(22,'olimpiade Online PPKn (National The Best Student Competition) / Medali Perak',35),(23,'Kompetisi Cerdas Sains Bidang Kimia 2024 Tingkat Nasional / Medali Emas ',45),(24,'Partisipasi KSM Kabupaten (Kompetensi SAINS MAdrasah) Mapel Geografi',10),(25,'Partisipasi KSM Kabupaten (Kompetensi SAINS MAdrasah) Mapel Fisika',10),(26,'Partisipasi KSM Kabupaten (Kompetensi SAINS MAdrasah) Mapel Biologi',10),(27,'partisipasi mengikuti Porseni Bidang (Catur)',5),(28,'partisipasi mengikuti Porseni Bidang (Pencak Silat)',5),(29,'partisipasi mengikuti Porseni Bidang (Pidato Bahasa Inggris)',5),(30,'partisipasi mengikuti Porseni Bidang (Menyanyi',5),(31,'partisipasi mengikuti Porseni Bidang (catur)',5),(32,'partisipasi mengikuti Porseni Bidang (Badminton Ganda Putri)',5),(33,'partisipasi mengikuti Porseni Bidang (Tunggal Putra)',5);
/*!40000 ALTER TABLE `prestasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `siswa`
--

DROP TABLE IF EXISTS `siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `siswa` (
  `siswa_id` int NOT NULL AUTO_INCREMENT,
  `siswa_nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `siswa_nis` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `siswa_jurusan` int NOT NULL,
  `siswa_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `siswa_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`siswa_id`)
) ENGINE=InnoDB AUTO_INCREMENT=103 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `siswa`
--

LOCK TABLES `siswa` WRITE;
/*!40000 ALTER TABLE `siswa` DISABLE KEYS */;
INSERT INTO `siswa` VALUES (36,'AINIYAH MAGHFIROTUL F. ','131235250024240002',11,'aktif','74be16979710d4c4e7c6647856088456'),(37,'DEWI ZUHRIYYATUL HIDAYAH ','131235250024240006',11,'aktif','74be16979710d4c4e7c6647856088456'),(39,'DEVITRI PRIHATINI  ','131235250024240004',11,'aktif','74be16979710d4c4e7c6647856088456'),(40,'FAIRUZ SYIFAUZ ZUHARIYAH  ','131235250024240010',11,'aktif','74be16979710d4c4e7c6647856088456'),(41,'MUHAMMAD FACHRI ','131235250024240007',11,'aktif','74be16979710d4c4e7c6647856088456'),(42,'MUHAMMAD FAHEL FADLAN ','131235250024240008',11,'aktif','74be16979710d4c4e7c6647856088456'),(43,'RIEMA EKA SAFITRI ','131235250024240003',11,'aktif','74be16979710d4c4e7c6647856088456'),(44,'RUBAI THOTAL ABADIYAH YAAROBBI ','131235250024240005',11,'aktif','74be16979710d4c4e7c6647856088456'),(45,'TAZQIYAH QOTRUN NADA ','131235250024240011',11,'aktif','74be16979710d4c4e7c6647856088456'),(46,'WAHYU ADHE PRASETYA ','131235250024240001',11,'aktif','74be16979710d4c4e7c6647856088456'),(47,'ZAHRUL ABIDIN ','131235250024240009',11,'aktif','74be16979710d4c4e7c6647856088456'),(49,'AMALIA FEBRIANI ','131235250024230002',5,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(50,'BALQIS HAYYUN NAJWA ','131235250024230020',5,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(51,'DENISHA PUTRI LESTARI ','131235250024230012',5,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(52,'DEVIA RAHMAWATI ','131235250024230007',5,'aktif','74be16979710d4c4e7c6647856088456'),(53,'DINDA NOVI AULIA ','131235250024230017',5,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(54,'JAZILUN NIKMAH ','131235250024230019',5,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(55,'KHALWATUL LAILI ','131235250024230003',5,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(56,'KHORIDATUL IFADAH ','131235250024230008',5,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(57,'NANDA WIHDA KUMALA ','131235250024230011',5,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(58,'NAZILATUL FADHILAH ','131235250024230005',5,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(59,'NOVI PERMATA SARI ','131235250024230026',5,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(60,'FAKHRIYAH MAULIDAH ','131235250024230013',6,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(61,'IRMA NURAINI ','131235250024230014',6,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(62,'JIHAN ANGGRAINI MAULIDINA ','131235250024230006',6,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(63,'MERSI HARRIRA BARATA ','131235250024230010',6,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(64,'MOH. ALI HAIDAR ','131235250024230029',6,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(65,'MUHAMMAD FATKHUR ROHMAN ','131235250024230025',6,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(66,'MUHAMMAD RAFLI SALMAN ROHBANA ','131235250024230009',6,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(67,'MUHAMMAD RIZQI ABU DZARRIN ','131235250024230016',6,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(68,'NAKAZUKI KURNIA RAMADHAN ','131235250024230024',6,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(69,'NAZWA AULIYA ','131235250024230001',6,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(70,'NUR AINI ','131235250024230021',6,'aktif','74be16979710d4c4e7c6647856088456'),(71,'NUR LAILI MAULIDA ','131235250024230004',6,'aktif','74be16979710d4c4e7c6647856088456'),(72,'RIZKY ALFIAN YAHYA ','131235250024240012',6,'aktif','74be16979710d4c4e7c6647856088456'),(73,'RAHAYU SURYANINGSIH ','131235250024240013',6,'aktif','74be16979710d4c4e7c6647856088456'),(77,'MUHAMMAD FACHRI ','131235250024240007',11,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(80,'LAILATUS SA`ADAH ','131235250024230023',6,'aktif','74be16979710d4c4e7c6647856088456'),(83,'Muhammad Luqmanul Hakim ','131235250024240042',11,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(84,'MUHAMMAD SAYYID KABIR ASYSYAFI`I ','131235250024240014',11,'aktif','81dc9bdb52d04dc20036dbd8313ed055'),(85,'ALIFAH RAMADHANIA NUR KHOFIFAH ','131235250024250004',11,'aktif','74be16979710d4c4e7c6647856088456'),(86,'ALISAH AZIZAH FITRONI ','131235250024250002',11,'aktif','74be16979710d4c4e7c6647856088456'),(87,'ASTI HAFIDHOH  ','131235250024250001',11,'aktif','e10adc3949ba59abbe56e057f20f883e'),(88,'ELIANA LIVIA PUTRI ','131235250024250005',11,'aktif','e10adc3949ba59abbe56e057f20f883e'),(89,'ELSARIFA ANGGRAENY  ','131235250024250006',11,'aktif','e10adc3949ba59abbe56e057f20f883e'),(90,'MOH. ILHAM ZULFIKAR R. ','131235250024250008',11,'aktif','e10adc3949ba59abbe56e057f20f883e'),(91,'MOH. ISHOMUL YAQIN ','131235250024250011',11,'aktif','e10adc3949ba59abbe56e057f20f883e'),(92,'RIZKA RAHMAH SUFYAN ','131235250024250009',11,'aktif','e10adc3949ba59abbe56e057f20f883e'),(93,'SELMA NEYSA KARAMY ','131235250024250003',11,'aktif','e10adc3949ba59abbe56e057f20f883e'),(94,'ZAHRINA ZUHALUL JANNAH ','131235250024250007',11,'aktif','e10adc3949ba59abbe56e057f20f883e'),(95,'NUR AISYAH SALSABILA ','131235250024250012',11,'aktif','e10adc3949ba59abbe56e057f20f883e');
/*!40000 ALTER TABLE `siswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ta`
--

DROP TABLE IF EXISTS `ta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ta` (
  `ta_id` int NOT NULL AUTO_INCREMENT,
  `ta_nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `ta_status` int NOT NULL,
  PRIMARY KEY (`ta_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ta`
--

LOCK TABLES `ta` WRITE;
/*!40000 ALTER TABLE `ta` DISABLE KEYS */;
INSERT INTO `ta` VALUES (1,'2023/2024',0),(2,'2022/2023',0),(3,'2024/2025 ',0),(4,'2025/2026 ',1);
/*!40000 ALTER TABLE `ta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `user_nama` varchar(100) NOT NULL,
  `user_username` varchar(100) NOT NULL,
  `user_password` varchar(100) NOT NULL,
  `user_foto` varchar(100) DEFAULT NULL,
  `user_level` varchar(20) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'MA YASMU','admin','0192023a7bbd73250516f069df18b500','261751583_SMALISTA.png','administrator');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'sql_kepoin'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-09-15 13:25:47
