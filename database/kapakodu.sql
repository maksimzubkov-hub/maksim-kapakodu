-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: kapakodu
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
-- Table structure for table `liigid`
--

DROP TABLE IF EXISTS `liigid`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `liigid` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nimetus` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nimetus` (`nimetus`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `liigid`
--

LOCK TABLES `liigid` WRITE;
/*!40000 ALTER TABLE `liigid` DISABLE KEYS */;
INSERT INTO `liigid` VALUES (2,'Kass'),(1,'Koer'),(3,'Küülik');
/*!40000 ALTER TABLE `liigid` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `loomad`
--

DROP TABLE IF EXISTS `loomad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `loomad` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `liik_id` int unsigned NOT NULL,
  `toug_id` int unsigned NOT NULL,
  `tootaja_id` int unsigned NOT NULL,
  `nimi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sugu` enum('isane','emane') COLLATE utf8mb4_unicode_ci NOT NULL,
  `vanus` int unsigned NOT NULL,
  `sunnikuupaev` date DEFAULT NULL,
  `suurus` enum('väike','keskmine','suur') COLLATE utf8mb4_unicode_ci NOT NULL,
  `varvus` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `asukoht` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `luhikirjeldus` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kirjeldus` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `pilt` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `staatus` enum('saadaval','broneeritud','hoolduses') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'saadaval',
  `steriliseeritud` tinyint(1) NOT NULL DEFAULT '0',
  `kiibistatud` tinyint(1) NOT NULL DEFAULT '0',
  `lisatud` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_loomad_liik` (`liik_id`),
  KEY `fk_loomad_toug` (`toug_id`),
  KEY `fk_loomad_tootaja` (`tootaja_id`),
  CONSTRAINT `fk_loomad_liik` FOREIGN KEY (`liik_id`) REFERENCES `liigid` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_loomad_tootaja` FOREIGN KEY (`tootaja_id`) REFERENCES `tootajad` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_loomad_toug` FOREIGN KEY (`toug_id`) REFERENCES `toud` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loomad`
--

LOCK TABLES `loomad` WRITE;
/*!40000 ALTER TABLE `loomad` DISABLE KEYS */;
INSERT INTO `loomad` VALUES (3,1,4,3,'Rex','isane',2,'2023-05-12','keskmine','Kuldne','Tallinn','Sõbralik koer','Energiat täis ja armastab jalutuskäike.','rex.png','broneeritud',1,1,'2026-07-01'),(4,2,6,4,'Mimi','emane',6,'2020-08-14','väike','Hall-valge','Tartu','Rahulik kass','Väga sõbralik ning naudib inimese seltskonda.','mimi.png','saadaval',1,1,'2026-07-02'),(5,1,3,1,'Bruno','isane',5,'2021-01-22','suur','Pruun','Pärnu','Valvekoer','Rahulik ja ustav perekoer.','default.png','broneeritud',1,1,'2026-07-03'),(6,1,2,2,'Bella','emane',1,'2025-02-18','keskmine','Must','Haapsalu','Mänguhimuline','Noor ja aktiivne koer.','default.png','saadaval',0,1,'2026-07-04'),(7,2,5,3,'Miisu','emane',4,'2022-06-30','väike','Triibuline','Viljandi','Uudishimulik kass','Armastab ronida ja mängida.','default.png','broneeritud',1,1,'2026-07-05'),(8,2,5,4,'Nurr','isane',3,'2023-03-10','väike','Hall','Rakvere','Vaikne kass','Sobib rahulikku koju.','default.png','hoolduses',1,0,'2026-07-06'),(9,1,1,1,'Musti','isane',3,'2022-04-01','keskmine','Pruun-must','Tallinn','Rõõmsameelne','Naudib pikki jalutuskäike.','musti.png','saadaval',1,1,'2026-07-07'),(10,1,1,2,'Lotte','emane',7,'2019-09-19','keskmine','Beež','Narva','Rahulik','Väga sõbralik vanem koer.','default.png','saadaval',1,1,'2026-07-08'),(11,2,5,3,'Pätu','isane',2,'2024-02-11','väike','Must','Jõhvi','Mänguline','Armastab pallidega mängida.','default.png','saadaval',0,1,'2026-07-09'),(12,3,8,4,'Kribu','emane',1,'2025-01-15','väike','Valge','Tallinn','Armas küülik','Harjunud inimestega.','default.png','saadaval',0,0,'2026-07-10'),(13,1,3,1,'Roki','isane',8,'2018-07-07','suur','Must','Tartu','Kogenud sõber','Rahulik ja kuulekas.','default.png','hoolduses',1,1,'2026-07-11'),(14,2,7,2,'Lumi','emane',5,'2021-12-24','väike','Valge','Pärnu','Hellik','Naudib pai tegemist.','default.png','saadaval',1,1,'2026-07-12'),(15,1,2,3,'Marta','emane',4,'2022-10-09','keskmine','Pruun','Rapla','Sõbralik','Sobib lastega perre.','default.png','broneeritud',1,1,'2026-07-13'),(16,2,7,4,'Simba','isane',2,'2024-01-08','väike','Oranž','Valga','Julge','Väga uudishimulik kass.','default.png','saadaval',1,0,'2026-07-14'),(17,1,3,1,'Bobby','isane',6,'2020-05-03','suur','Must-valge','Võru','Truu kaaslane','Armastab õues joosta.','default.png','hoolduses',1,1,'2026-07-15'),(18,2,5,2,'Kiisu','emane',1,'2025-03-14','väike','Kilpkonn','Paide','Noor kass','Õpib alles maailma tundma.','default.png','saadaval',0,1,'2026-07-16'),(19,1,1,3,'Rufi','isane',2,'2023-08-18','keskmine','Hall','Kuressaare','Aktiivne','Sobib sportlikule perele.','default.png','saadaval',0,1,'2026-07-17'),(20,1,1,4,'Muri','emane',9,'2017-11-11','suur','Must','Tallinn','Rahulik','Vajab rahulikku kodu.','default.png','hoolduses',1,1,'2026-07-18'),(21,2,5,1,'Triibu','isane',7,'2019-04-20','väike','Triibuline','Põlva','Tasane','Meeldib aknal istuda.','triibik.png','broneeritud',1,1,'2026-07-19'),(22,2,5,2,'Sipsik','emane',3,'2023-06-06','väike','Must-valge','Keila','Seltskondlik','Naudib mängimist ja tähelepanu.','default.png','saadaval',1,1,'2026-07-20'),(34,2,5,1,'fefw','isane',12,'2026-12-08','väike','feafaafd','adffad','fsaref','dfadfe','default.png','saadaval',0,0,'2026-12-10');
/*!40000 ALTER TABLE `loomad` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu`
--

DROP TABLE IF EXISTS `menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nimetus` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ikoon` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jarjekord` int NOT NULL DEFAULT '0',
  `aktiivne` tinyint(1) NOT NULL DEFAULT '1',
  `loodud` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu`
--

LOCK TABLES `menu` WRITE;
/*!40000 ALTER TABLE `menu` DISABLE KEYS */;
INSERT INTO `menu` VALUES (1,'Avaleht','index.php','house',1,1,'2026-12-10 21:37:47'),(2,'Kõik loomad','all_animals.php','paw',2,1,'2026-12-10 21:37:47'),(3,'Kontakt','contact.php','envelope',3,1,'2026-12-10 21:37:47');
/*!40000 ALTER TABLE `menu` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paringud`
--

DROP TABLE IF EXISTS `paringud`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paringud` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `loom_id` int unsigned DEFAULT NULL,
  `nimi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `teema` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sonum` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `staatus` enum('uus','menetluses','lopetatud') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'uus',
  `lisatud` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_paringud_loom` (`loom_id`),
  CONSTRAINT `fk_paringud_loom` FOREIGN KEY (`loom_id`) REFERENCES `loomad` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paringud`
--

LOCK TABLES `paringud` WRITE;
/*!40000 ALTER TABLE `paringud` DISABLE KEYS */;
INSERT INTO `paringud` VALUES (1,3,'Karl Kask','karl@example.com','Looma adopteerimine','Soovin tulla Rexiga tutvuma.','uus','2026-12-10 23:41:18'),(2,5,'Mari Mets','mari@example.com','Looma adopteerimine','Kas Bruno on veel saadaval?','menetluses','2026-12-10 23:41:18'),(3,NULL,'Jaan Saar','jaan@example.com','Vabatahtlik töö','Soovin nädalavahetustel vabatahtlikuna aidata.','uus','2026-12-10 23:41:18'),(4,NULL,'MAKSIM','MAKSIM@GMAIL.COM','Looma adopteerimine','TERE tERER EREREREREERE','uus','2026-12-10 23:42:33');
/*!40000 ALTER TABLE `paringud` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tootajad`
--

DROP TABLE IF EXISTS `tootajad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tootajad` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nimi` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefon` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `parool` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `roll` enum('admin','töötaja') COLLATE utf8mb4_unicode_ci NOT NULL,
  `lisatud` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tootajad`
--

LOCK TABLES `tootajad` WRITE;
/*!40000 ALTER TABLE `tootajad` DISABLE KEYS */;
INSERT INTO `tootajad` VALUES (1,'Maksim Zubkov','maksim@kapakodu.ee','55510001','$2y$10$KuoRbbxb0qvfYyauZi1cJOs49.hesrgWEtis8SSfbPi2stW6nrQTq','admin','2026-12-10 23:18:03'),(2,'Mari Maasikas','mari@kapakodu.ee','55510002','salasona','töötaja','2026-12-10 23:18:03'),(3,'Jaan Tamm','jaan@kapakodu.ee','55510003','salasona','töötaja','2026-12-10 23:18:03'),(4,'Kati Kask','kati@kapakodu.ee','55510004','salasona','töötaja','2026-12-10 23:18:03');
/*!40000 ALTER TABLE `tootajad` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `toud`
--

DROP TABLE IF EXISTS `toud`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `toud` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `liik_id` int unsigned NOT NULL,
  `nimetus` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_toud_liik` (`liik_id`),
  CONSTRAINT `fk_toud_liik` FOREIGN KEY (`liik_id`) REFERENCES `liigid` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `toud`
--

LOCK TABLES `toud` WRITE;
/*!40000 ALTER TABLE `toud` DISABLE KEYS */;
INSERT INTO `toud` VALUES (1,1,'Segavereline'),(2,1,'Labrador'),(3,1,'Saksa lambakoer'),(4,1,'Kuldne retriiver'),(5,2,'Kodukass'),(6,2,'Briti lühikarvaline'),(7,2,'Maine Coon'),(8,3,'Kääbusküülik'),(9,3,'Hermeliinküülik');
/*!40000 ALTER TABLE `toud` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-11  0:05:28
