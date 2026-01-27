-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: 192.168.222.56    Database: inlislite_new
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Table structure for table `agama`
--

DROP TABLE IF EXISTS `agama`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `agama` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `agama_createby` (`CreateBy`),
  KEY `agama_updateby` (`UpdateBy`),
  KEY `agama_kii` (`KIILastUploadDate`),
  KEY `agama_createdate` (`CreateDate`),
  KEY `agama_updatedate` (`UpdateDate`),
  CONSTRAINT `agama_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `agama_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `app_installed`
--

DROP TABLE IF EXISTS `app_installed`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_installed` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `ActivationCode` varchar(255) NOT NULL,
  `PerpustakaanName` text,
  `CreateDate` datetime NOT NULL,
  `CreateTerminal` varchar(100) NOT NULL,
  `Type` varchar(100) NOT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `UNIQUE` (`ActivationCode`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `applications`
--

DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `applications` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(100) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `URL` varchar(255) DEFAULT NULL,
  `WhenDownMessageError` varchar(255) DEFAULT NULL,
  `IsPublish` bit(1) DEFAULT b'1',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `applications_createby` (`CreateBy`),
  KEY `applications_updateby` (`UpdateBy`),
  CONSTRAINT `applications_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `applications_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `auth_assignment`
--

DROP TABLE IF EXISTS `auth_assignment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_assignment` (
  `item_name` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_id` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `updated_at` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`item_name`,`user_id`),
  KEY `auth_assignment_createby` (`CreateBy`),
  KEY `auth_assignment_updateby` (`UpdateBy`),
  CONSTRAINT `auth_assignment_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `auth_assignment_ibfk_1` FOREIGN KEY (`item_name`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `auth_assignment_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `auth_data`
--

DROP TABLE IF EXISTS `auth_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_data` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Auth_Header_ID` int NOT NULL,
  `Tag` varchar(3) NOT NULL,
  `Indicator1` char(1) DEFAULT NULL,
  `Indicator2` char(1) DEFAULT NULL,
  `Value` varchar(700) DEFAULT NULL,
  `DataItem` varchar(700) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `auth_data_auth_header` (`Auth_Header_ID`),
  KEY `auth_data_createby` (`CreateBy`),
  KEY `auth_data_updateby` (`UpdateBy`),
  KEY `auth_data_IDX1` (`Auth_Header_ID`,`Tag`) USING BTREE,
  KEY `auth_data_IDX2` (`Tag`,`Value`) USING BTREE,
  KEY `auth_data_IDX3` (`Tag`,`DataItem`),
  KEY `auth_data_IDX4` (`Value`),
  CONSTRAINT `auth_data_auth_header` FOREIGN KEY (`Auth_Header_ID`) REFERENCES `auth_header` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `auth_data_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `auth_data_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `auth_header`
--

DROP TABLE IF EXISTS `auth_header`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_header` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Worksheet_id` int NOT NULL,
  `Auth_ID` varchar(20) NOT NULL,
  `MARC_LOC` text,
  `ISTILAH_DIGUNAKAN` text,
  `ISTILAH_TDK_DIGUNAKAN` text,
  `ISTILAH_TERKAIT` text,
  `TANGGALPEMBAHASAN` varchar(45) DEFAULT NULL,
  `QUARANTINEDBY` int DEFAULT NULL,
  `QUARANTINEDDATE` datetime DEFAULT NULL,
  `QUARANTINEDTERMINAL` varchar(100) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `auth_header_id` (`Auth_ID`),
  KEY `auth_header_worksheet_id` (`Worksheet_id`),
  KEY `auth_header_createby` (`CreateBy`),
  KEY `auth_header_updateby` (`UpdateBy`),
  KEY `auth_header_authid` (`Auth_ID`),
  CONSTRAINT `auth_header_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `auth_header_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `auth_header_worksheet_id` FOREIGN KEY (`Worksheet_id`) REFERENCES `worksheets` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `auth_item`
--

DROP TABLE IF EXISTS `auth_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_item` (
  `name` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` int NOT NULL,
  `description` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `rule_name` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `data` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `updated_at` varchar(45) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`name`),
  KEY `rule_name` (`rule_name`),
  KEY `idx-auth_item-type` (`type`),
  KEY `auth_item_createby` (`CreateBy`),
  KEY `auth_item_updateby` (`UpdateBy`),
  CONSTRAINT `auth_item_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `auth_item_ibfk_1` FOREIGN KEY (`rule_name`) REFERENCES `auth_rule` (`name`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `auth_item_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `auth_item_child`
--

DROP TABLE IF EXISTS `auth_item_child`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_item_child` (
  `parent` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `child` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`parent`,`child`),
  KEY `child` (`child`),
  KEY `auth_item_child_createby` (`CreateBy`),
  KEY `auth_item_child_updateby` (`UpdateBy`),
  CONSTRAINT `auth_item_child_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `auth_item_child_ibfk_1` FOREIGN KEY (`parent`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `auth_item_child_ibfk_2` FOREIGN KEY (`child`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `auth_item_child_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `auth_rule`
--

DROP TABLE IF EXISTS `auth_rule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `auth_rule` (
  `name` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `data` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`name`),
  KEY `auth_rule_createby` (`CreateBy`),
  KEY `auth_rule_updateby` (`UpdateBy`),
  CONSTRAINT `auth_rule_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `auth_rule_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `bacaditempat`
--

DROP TABLE IF EXISTS `bacaditempat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bacaditempat` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `NoPengunjung` varchar(50) DEFAULT NULL,
  `collection_id` double NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `Member_id` double DEFAULT NULL,
  `Location_Id` int DEFAULT NULL,
  `Is_return` enum('0','1') DEFAULT '0',
  PRIMARY KEY (`ID`),
  KEY `BacaDitempat_NoPengujung` (`NoPengunjung`),
  KEY `bacaditempat_createby` (`CreateBy`),
  KEY `bacaditempat_updateby` (`UpdateBy`),
  KEY `bacaditempat_collections` (`collection_id`),
  KEY `bacaditempat_locations` (`Location_Id`),
  KEY `bacaditempat_Noanggota` (`Member_id`) USING BTREE,
  CONSTRAINT `bacaditempat_collections` FOREIGN KEY (`collection_id`) REFERENCES `collections` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `bacaditempat_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `bacaditempat_locations` FOREIGN KEY (`Location_Id`) REFERENCES `locations` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `bacaditempat_members` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `bacaditempat_locations`
--

DROP TABLE IF EXISTS `bacaditempat_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bacaditempat_locations` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `IP_PC` varchar(100) NOT NULL,
  `Location_ID` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `FK_logincheckpoint_locations` (`Location_ID`),
  KEY `checkpoint_locations_createby` (`CreateBy`),
  KEY `checkpoint_locations_updateby` (`UpdateBy`),
  KEY `bacaditempat_locations_ip` (`IP_PC`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `backup`
--

DROP TABLE IF EXISTS `backup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `backup` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `BackupType` varchar(20) NOT NULL,
  `FileName` varchar(255) NOT NULL,
  `FileSize` varchar(100) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `backup_createby` (`CreateBy`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `bibidavailable`
--

DROP TABLE IF EXISTS `bibidavailable`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bibidavailable` (
  `BIBID` varchar(50) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`BIBID`),
  UNIQUE KEY `BIBID_UNIQUE` (`BIBID`),
  KEY `bibidavailable_createby` (`CreateBy`),
  KEY `bibidavailable_updateby` (`UpdateBy`),
  CONSTRAINT `bibidavailable_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `bibidavailable_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `bookinglogs`
--

DROP TABLE IF EXISTS `bookinglogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookinglogs` (
  `memberId` varchar(50) DEFAULT NULL,
  `collectionId` double DEFAULT NULL,
  `bookingDate` datetime DEFAULT NULL,
  `bookingExpired` datetime DEFAULT NULL,
  KEY `fk_bookinglogs_memberId_idx` (`memberId`),
  CONSTRAINT `fk_bookinglogs_memberId` FOREIGN KEY (`memberId`) REFERENCES `members` (`MemberNo`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `bookmark`
--

DROP TABLE IF EXISTS `bookmark`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `bookmark` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `Sesi` text NOT NULL,
  `Value` text NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `bookmark_createby` (`CreateBy`),
  KEY `bookmark_updateby` (`UpdateBy`),
  CONSTRAINT `bookmark_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `bookmark_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `branchs`
--

DROP TABLE IF EXISTS `branchs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `branchs` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(50) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `branchs_createby` (`CreateBy`),
  KEY `branchs_updateby` (`UpdateBy`),
  KEY `branchs_code` (`Code`),
  CONSTRAINT `branchs_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `branchs_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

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
-- Table structure for table `cardformats`
--

DROP TABLE IF EXISTS `cardformats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cardformats` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) NOT NULL,
  `Width` int DEFAULT '400',
  `Height` int DEFAULT '400',
  `FontName` varchar(30) DEFAULT 'Verdana',
  `FontSize` int DEFAULT '12',
  `FormatTeks` text,
  `FormatTeksNoAuthor` text,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `cardformats_createby` (`CreateBy`),
  KEY `cardformats_updateby` (`UpdateBy`),
  CONSTRAINT `cardformats_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `cardformats_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `catalog_ruas`
--

DROP TABLE IF EXISTS `catalog_ruas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `catalog_ruas` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `CatalogId` double NOT NULL,
  `Tag` varchar(3) NOT NULL,
  `Indicator1` char(1) DEFAULT NULL,
  `Indicator2` char(1) DEFAULT NULL,
  `Value` text,
  `Sequence` int NOT NULL DEFAULT '0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `catalog_ruas_catalogs_idx` (`CatalogId`),
  KEY `catalog_ruas_createby_idx` (`CreateBy`),
  KEY `catalog_ruas_tag` (`Tag`),
  KEY `catalog_ruas_IDX1` (`CatalogId`,`Tag`,`Value`(767)),
  KEY `catalog_ruas_updateby_idx` (`UpdateBy`),
  CONSTRAINT `catalog_ruas_catalogs` FOREIGN KEY (`CatalogId`) REFERENCES `catalogs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `catalog_ruas_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `catalog_ruas_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=746656 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `catalog_subruas`
--

DROP TABLE IF EXISTS `catalog_subruas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `catalog_subruas` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `RuasID` double NOT NULL,
  `SubRuas` varchar(10) DEFAULT NULL,
  `Value` text,
  `Sequence` int NOT NULL DEFAULT '0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `SubRuas` (`SubRuas`),
  KEY `RuasID_SubRuas` (`RuasID`,`SubRuas`),
  KEY `Catalog_Subruas_Value` (`Value`(767)),
  KEY `catalog_subruas_createby` (`CreateBy`),
  KEY `catalog_subruas_updateby` (`UpdateBy`),
  CONSTRAINT `catalog_subruas_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `catalog_subruas_ruas` FOREIGN KEY (`RuasID`) REFERENCES `catalog_ruas` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `catalog_subruas_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=870125 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `catalogfiles`
--

DROP TABLE IF EXISTS `catalogfiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `catalogfiles` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Catalog_id` double NOT NULL,
  `FileURL` varchar(255) DEFAULT NULL,
  `FileFlash` varchar(255) DEFAULT NULL,
  `IsPublish` tinyint DEFAULT '1',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `IsFromMember` bit(1) DEFAULT b'0',
  `Member_id` double DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `catalogfiles_catalog` (`Catalog_id`),
  KEY `catalogfiles_createby` (`CreateBy`),
  KEY `catalogfiles_updateby` (`UpdateBy`),
  KEY `catalogfiles_fileurl` (`FileURL`),
  KEY `catalogfiles_fileflash` (`FileFlash`),
  KEY `catalogfiles_ispublish` (`IsPublish`),
  KEY `catalogfiles_member_idx` (`Member_id`),
  CONSTRAINT `catalogfiles_catalog` FOREIGN KEY (`Catalog_id`) REFERENCES `catalogs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `catalogfiles_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `catalogfiles_member` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `catalogfiles_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `catalogs`
--

DROP TABLE IF EXISTS `catalogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `catalogs` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `ControlNumber` varchar(50) NOT NULL,
  `BIBID` varchar(50) NOT NULL,
  `Title` varchar(700) NOT NULL,
  `Author` varchar(700) DEFAULT NULL,
  `Edition` varchar(255) DEFAULT NULL,
  `Publisher` varchar(255) DEFAULT NULL,
  `PublishLocation` varchar(255) DEFAULT NULL,
  `PublishYear` varchar(255) DEFAULT NULL,
  `Publikasi` varchar(700) DEFAULT NULL,
  `Subject` varchar(700) DEFAULT NULL,
  `PhysicalDescription` varchar(255) DEFAULT NULL,
  `ISBN` varchar(700) DEFAULT NULL,
  `CallNumber` varchar(700) DEFAULT NULL,
  `Note` text,
  `Languages` varchar(255) DEFAULT NULL,
  `DeweyNo` varchar(255) DEFAULT NULL,
  `ApproveDateOPAC` datetime DEFAULT NULL,
  `IsOPAC` tinyint DEFAULT '1',
  `IsBNI` bit(1) DEFAULT b'1',
  `IsKIN` bit(1) DEFAULT b'1',
  `IsRDA` bit(1) DEFAULT b'0',
  `CoverURL` varchar(255) DEFAULT NULL,
  `Branch_id` int DEFAULT NULL,
  `Worksheet_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `MARC_LOC` text,
  `PRESERVASI_ID` varchar(20) DEFAULT NULL,
  `QUARANTINEDBY` int DEFAULT NULL,
  `QUARANTINEDDATE` datetime DEFAULT NULL,
  `QUARANTINEDTERMINAL` varchar(100) DEFAULT NULL,
  `Member_id` double DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `catalogs_BIBID` (`BIBID`),
  KEY `catalogs_createby` (`CreateBy`),
  KEY `catalogs_updateby` (`UpdateBy`),
  KEY `catalogs_author` (`Author`),
  KEY `catalogs_edition` (`Edition`),
  KEY `catalogs_publisher` (`Publisher`),
  KEY `catalogs_publishlocation` (`PublishLocation`),
  KEY `catalogs_publishyear` (`PublishYear`),
  KEY `catalogs_subject` (`Subject`),
  KEY `catalogs_physicaldesc` (`PhysicalDescription`),
  KEY `catalogs_isbn` (`ISBN`),
  KEY `catalogs_callnumber` (`CallNumber`),
  KEY `catalogs_deweyno` (`DeweyNo`),
  KEY `catalogs_languages` (`Languages`),
  KEY `catalogs_quarantinedby` (`QUARANTINEDBY`),
  KEY `catalogs_createdate` (`CreateDate`),
  KEY `catalogs_isopac` (`IsOPAC`),
  KEY `catalogs_Worksheet_id` (`Worksheet_id`),
  KEY `catalogs_Branch_id` (`Branch_id`),
  KEY `catalogs_member_idx` (`Member_id`),
  KEY `catalogs_controlnumber` (`ControlNumber`),
  KEY `catalogs_kii` (`KIILastUploadDate`),
  KEY `catalogs_updatedate` (`UpdateDate`),
  KEY `catalogs_title` (`Title`),
  KEY `catalogs_publikasi` (`Publikasi`),
  CONSTRAINT `catalogs_branch` FOREIGN KEY (`Branch_id`) REFERENCES `branchs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `catalogs_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `catalogs_member` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `catalogs_quarantinedby` FOREIGN KEY (`QUARANTINEDBY`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `catalogs_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `catalogs_worksheet` FOREIGN KEY (`Worksheet_id`) REFERENCES `worksheets` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23415 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `catalogstaging`
--

DROP TABLE IF EXISTS `catalogstaging`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `catalogstaging` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Title` varchar(700) NOT NULL,
  `Author` varchar(700) DEFAULT NULL,
  `Publishment` varchar(255) DEFAULT NULL,
  `Edition` varchar(255) DEFAULT NULL,
  `MARC_LOC` text,
  `Worksheet_id` int DEFAULT '1',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `catalogstaging_createby` (`CreateBy`),
  KEY `catalogstaging_updateby` (`UpdateBy`),
  CONSTRAINT `catalogstaging_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `catalogstaging_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `checkpoint_locations`
--

DROP TABLE IF EXISTS `checkpoint_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `checkpoint_locations` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `IP_PC` varchar(100) NOT NULL,
  `Location_ID` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `IP_PC` (`IP_PC`),
  KEY `FK_logincheckpoint_locations` (`Location_ID`),
  KEY `checkpoint_locations_createby` (`CreateBy`),
  KEY `checkpoint_locations_updateby` (`UpdateBy`),
  CONSTRAINT `checkpoint_locations_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `checkpoint_locations_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_logincheckpoint_locations` FOREIGN KEY (`Location_ID`) REFERENCES `locations` (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectioncategorys`
--

DROP TABLE IF EXISTS `collectioncategorys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectioncategorys` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(50) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `collectioncategorys_createby` (`CreateBy`),
  KEY `collectioncategorys_updateby` (`UpdateBy`),
  KEY `collectioncategorys_kii` (`KIILastUploadDate`),
  KEY `collectioncategorys_createdate` (`CreateDate`),
  KEY `collectioncategorys_updatedate` (`UpdateDate`),
  CONSTRAINT `collectioncategorys_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectioncategorys_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectioncategorysdefault`
--

DROP TABLE IF EXISTS `collectioncategorysdefault`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectioncategorysdefault` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `CollectionCategory_id` int DEFAULT NULL,
  `JenisAnggota_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `collectioncategorysdefault_category` (`CollectionCategory_id`),
  KEY `collectioncategorysdefault_jenis_anggota` (`JenisAnggota_id`),
  KEY `collectioncategorysdefault_createby` (`CreateBy`),
  KEY `collectioncategorysdefault_updateby` (`UpdateBy`),
  CONSTRAINT `collectioncategorysdefault_category` FOREIGN KEY (`CollectionCategory_id`) REFERENCES `collectioncategorys` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collectioncategorysdefault_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectioncategorysdefault_jenis_anggota` FOREIGN KEY (`JenisAnggota_id`) REFERENCES `jenis_anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collectioncategorysdefault_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectioncategorysloanhari`
--

DROP TABLE IF EXISTS `collectioncategorysloanhari`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectioncategorysloanhari` (
  `DataID` int NOT NULL AUTO_INCREMENT,
  `Category_id` int DEFAULT NULL,
  `Peminjaman_hari_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`DataID`),
  KEY `collectioncategorysloanhari_category_id` (`Category_id`),
  KEY `collectioncategorysloanhari_peminjaman_hari_id` (`Peminjaman_hari_id`),
  KEY `collectioncategorysloanhari_createby` (`CreateBy`),
  KEY `collectioncategorysloanhari_updateby` (`UpdateBy`),
  CONSTRAINT `collectioncategorysloanhari_category_id` FOREIGN KEY (`Category_id`) REFERENCES `collectioncategorys` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collectioncategorysloanhari_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectioncategorysloanhari_peminjaman_hari_id` FOREIGN KEY (`Peminjaman_hari_id`) REFERENCES `peraturan_peminjaman_hari` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collectioncategorysloanhari_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectionloanextends`
--

DROP TABLE IF EXISTS `collectionloanextends`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectionloanextends` (
  `id` int NOT NULL AUTO_INCREMENT,
  `CollectionLoan_id` varchar(255) NOT NULL,
  `CollectionLoanItem_id` double NOT NULL,
  `Collection_id` double NOT NULL,
  `Member_id` double NOT NULL,
  `DateExtend` datetime NOT NULL,
  `DueDateExtend` datetime NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `collectionloanextends_colloan_idx` (`CollectionLoan_id`),
  KEY `collectionloanextends_colloanitem_idx` (`CollectionLoanItem_id`),
  KEY `collectionloanextends_col_idx` (`Collection_id`),
  KEY `collectionloanextends_member_idx` (`Member_id`),
  KEY `collectionloanextends_createby_idx` (`CreateBy`),
  KEY `collectionloanextends_updateby_idx` (`UpdateBy`),
  CONSTRAINT `collectionloanextends_col` FOREIGN KEY (`Collection_id`) REFERENCES `collections` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collectionloanextends_colloan` FOREIGN KEY (`CollectionLoan_id`) REFERENCES `collectionloans` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collectionloanextends_colloanitem` FOREIGN KEY (`CollectionLoanItem_id`) REFERENCES `collectionloanitems` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collectionloanextends_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectionloanextends_member` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collectionloanextends_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1977 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectionloanitems`
--

DROP TABLE IF EXISTS `collectionloanitems`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectionloanitems` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `CollectionLoan_id` varchar(255) NOT NULL,
  `LoanDate` datetime DEFAULT NULL,
  `DueDate` datetime DEFAULT NULL,
  `ActualReturn` datetime DEFAULT NULL,
  `LateDays` int DEFAULT NULL,
  `LoanStatus` varchar(50) DEFAULT NULL,
  `Collection_id` double NOT NULL,
  `member_id` double NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `collectionloanitems_members` (`member_id`),
  KEY `collectionloanitems_LoanDate` (`LoanDate`),
  KEY `collectionloanitems_LoanStatus` (`LoanStatus`),
  KEY `collectionloanitems_createby` (`CreateBy`),
  KEY `collectionloanitems_updateby` (`UpdateBy`),
  KEY `collectionloanitems_collections` (`Collection_id`),
  KEY `collectionloanitems_collectionloans` (`CollectionLoan_id`),
  KEY `collectionloanitems_duedate` (`DueDate`),
  KEY `collectionloanitems_actualreturn` (`ActualReturn`),
  KEY `collectionloanitems_idx1` (`LoanDate`,`member_id`),
  CONSTRAINT `collectionloanitems_col` FOREIGN KEY (`Collection_id`) REFERENCES `collections` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collectionloanitems_colloan` FOREIGN KEY (`CollectionLoan_id`) REFERENCES `collectionloans` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collectionloanitems_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectionloanitems_members` FOREIGN KEY (`member_id`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collectionloanitems_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14194 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectionloans`
--

DROP TABLE IF EXISTS `collectionloans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectionloans` (
  `ID` varchar(255) NOT NULL,
  `CollectionCount` int DEFAULT '0',
  `LateCount` int DEFAULT '0',
  `ExtendCount` int DEFAULT '0',
  `LoanCount` int DEFAULT '0',
  `ReturnCount` int DEFAULT '0',
  `Member_id` double NOT NULL,
  `Branch_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  `LocationLibrary_id` int DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `Member_id` (`Member_id`),
  KEY `Branch_id` (`Branch_id`),
  KEY `collectionloans_createby` (`CreateBy`),
  KEY `collectionloans_updateby` (`UpdateBy`),
  KEY `FK_collectionloans_location_library` (`LocationLibrary_id`),
  CONSTRAINT `collectionloans_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectionloans_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_collectionloans_location_library` FOREIGN KEY (`LocationLibrary_id`) REFERENCES `location_library` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FKA5D300395DD8E7A8` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FKA5D300396ADC8006` FOREIGN KEY (`Branch_id`) REFERENCES `branchs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectionlocations`
--

DROP TABLE IF EXISTS `collectionlocations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectionlocations` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(50) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `collectionlocations_createby` (`CreateBy`),
  KEY `collectionlocations_updateby` (`UpdateBy`),
  CONSTRAINT `collectionlocations_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectionlocations_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectionmedias`
--

DROP TABLE IF EXISTS `collectionmedias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectionmedias` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(50) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Worksheet_id` int DEFAULT NULL,
  `KodeBahanPustaka` varchar(100) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `collectionmedias_worksheet` (`Worksheet_id`),
  KEY `collectionmedias_createby` (`CreateBy`),
  KEY `collectionmedias_updateby` (`UpdateBy`),
  KEY `collectionmedias_kii` (`KIILastUploadDate`),
  KEY `collectionmedias_createdate` (`CreateDate`),
  KEY `collectionmedias_updatedate` (`UpdateDate`),
  CONSTRAINT `collectionmedias_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectionmedias_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectionmedias_worksheet` FOREIGN KEY (`Worksheet_id`) REFERENCES `worksheets` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectionrules`
--

DROP TABLE IF EXISTS `collectionrules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectionrules` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(50) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `collectionrules_createby` (`CreateBy`),
  KEY `collectionrules_updateby` (`UpdateBy`),
  KEY `collectionrules_kii` (`KIILastUploadDate`),
  KEY `collectionrules_createdate` (`CreateDate`),
  KEY `collectionrules_updatedate` (`UpdateDate`),
  CONSTRAINT `collectionrules_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectionrules_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectionrulesitems`
--

DROP TABLE IF EXISTS `collectionrulesitems`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectionrulesitems` (
  `CollectionRules_id` int NOT NULL,
  `StartDay` int NOT NULL,
  `EndDay` int NOT NULL,
  `SuspendDays` int DEFAULT '0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  KEY `CollectionRules_id` (`CollectionRules_id`),
  KEY `collectionrulesitems_createby` (`CreateBy`),
  KEY `collectionrulesitems_updateby` (`UpdateBy`),
  CONSTRAINT `collectionrulesitems_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectionrulesitems_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FKA288C9A1451A301A` FOREIGN KEY (`CollectionRules_id`) REFERENCES `collectionrules` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collections`
--

DROP TABLE IF EXISTS `collections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collections` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `NomorBarcode` varchar(50) NOT NULL,
  `NoInduk` varchar(50) DEFAULT NULL,
  `Currency` varchar(30) DEFAULT NULL,
  `RFID` varchar(50) DEFAULT NULL,
  `Price` decimal(10,0) DEFAULT NULL,
  `PriceType` varchar(45) DEFAULT NULL,
  `TanggalPengadaan` datetime DEFAULT NULL,
  `CallNumber` varchar(255) DEFAULT NULL,
  `Branch_id` int DEFAULT NULL,
  `Catalog_id` double DEFAULT NULL,
  `Partner_id` int DEFAULT NULL,
  `Location_id` int DEFAULT NULL,
  `Rule_id` int DEFAULT NULL,
  `Category_id` int DEFAULT NULL,
  `Media_id` int DEFAULT NULL,
  `Source_id` int DEFAULT NULL,
  `Status_id` int DEFAULT '9',
  `Location_Library_id` int DEFAULT NULL,
  `Keterangan_Sumber` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `IsVerified` bit(1) DEFAULT b'0',
  `QUARANTINEDBY` int DEFAULT NULL,
  `QUARANTINEDDATE` date DEFAULT NULL,
  `QUARANTINEDTERMINAL` varchar(100) DEFAULT NULL,
  `ISREFERENSI` bit(1) DEFAULT b'0',
  `EDISISERIAL` varchar(255) DEFAULT NULL,
  `NOJILID` int DEFAULT NULL,
  `TANGGAL_TERBIT_EDISI_SERIAL` date DEFAULT NULL,
  `BAHAN_SERTAAN` varchar(255) DEFAULT NULL,
  `KETERANGAN_LAIN` varchar(255) DEFAULT NULL,
  `TGLENTRYJILID` date DEFAULT NULL,
  `IDJILID` varchar(20) DEFAULT NULL,
  `NOMORPANGGILJILID` varchar(100) DEFAULT NULL,
  `ISOPAC` tinyint DEFAULT '1',
  `JILIDCREATEBY` int DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  `BookingMemberID` varchar(50) DEFAULT NULL,
  `BookingExpiredDate` datetime DEFAULT NULL,
  `IsDeposit` int DEFAULT NULL,
  `NomorDeposit` varchar(21) DEFAULT NULL,
  `ThnTerbitDeposit` int DEFAULT NULL,
  `deposit_ws_ID` int DEFAULT NULL,
  `deposit_kode_wilayah_ID` int DEFAULT NULL,
  `Nomor_Regis` varchar(11) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `collections_NomorBarcode` (`NomorBarcode`),
  KEY `Branch_id` (`Branch_id`),
  KEY `Catalog_id` (`Catalog_id`),
  KEY `Partner_id` (`Partner_id`),
  KEY `Location_id` (`Location_id`),
  KEY `Rule_id` (`Rule_id`),
  KEY `Category_id` (`Category_id`),
  KEY `Media_id` (`Media_id`),
  KEY `Source_id` (`Source_id`),
  KEY `collections_callnumber` (`CallNumber`),
  KEY `collections_status` (`Status_id`),
  KEY `collections_createby` (`CreateBy`),
  KEY `collections_updateby` (`UpdateBy`),
  KEY `collections_quarantinedby` (`QUARANTINEDBY`),
  KEY `collections_jilidcreateby` (`JILIDCREATEBY`),
  KEY `collections_idjilid` (`IDJILID`),
  KEY `collections_currency` (`Currency`) USING BTREE,
  KEY `collections_NoInduk` (`NoInduk`) USING BTREE,
  KEY `collections_edisiserial` (`EDISISERIAL`),
  KEY `collections_nopanggiljilid` (`NOMORPANGGILJILID`),
  KEY `collections_jilid1` (`IDJILID`,`NOMORPANGGILJILID`,`Catalog_id`),
  KEY `collections_tglentryjilid` (`TGLENTRYJILID`),
  KEY `collections_tanggalpengadaan` (`TanggalPengadaan`),
  KEY `collections_rfid` (`RFID`),
  KEY `collections_location_library_idx` (`Location_Library_id`),
  KEY `collections_kii` (`KIILastUploadDate`),
  KEY `collections_createdate` (`CreateDate`),
  KEY `collections_updatedate` (`UpdateDate`),
  KEY `collections_deposit_ws_ID` (`deposit_ws_ID`),
  KEY `collection_deposit_kode_wilayah_ID` (`deposit_kode_wilayah_ID`),
  CONSTRAINT `collection_deposit_kode_wilayah_ID` FOREIGN KEY (`deposit_kode_wilayah_ID`) REFERENCES `deposit_kode_wilayah` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collections_branch` FOREIGN KEY (`Branch_id`) REFERENCES `branchs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collections_catalog` FOREIGN KEY (`Catalog_id`) REFERENCES `catalogs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collections_category` FOREIGN KEY (`Category_id`) REFERENCES `collectioncategorys` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `collections_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collections_currency` FOREIGN KEY (`Currency`) REFERENCES `currency` (`Currency`) ON UPDATE CASCADE,
  CONSTRAINT `collections_deposit_ws_ID` FOREIGN KEY (`deposit_ws_ID`) REFERENCES `deposit_ws` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collections_jilidcreateby` FOREIGN KEY (`JILIDCREATEBY`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collections_location` FOREIGN KEY (`Location_id`) REFERENCES `locations` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `collections_location_library` FOREIGN KEY (`Location_Library_id`) REFERENCES `location_library` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `collections_media` FOREIGN KEY (`Media_id`) REFERENCES `collectionmedias` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `collections_partner` FOREIGN KEY (`Partner_id`) REFERENCES `partners` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `collections_quarantinedby` FOREIGN KEY (`QUARANTINEDBY`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collections_rule` FOREIGN KEY (`Rule_id`) REFERENCES `collectionrules` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collections_source` FOREIGN KEY (`Source_id`) REFERENCES `collectionsources` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collections_status` FOREIGN KEY (`Status_id`) REFERENCES `collectionstatus` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `collections_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=50453 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectionsources`
--

DROP TABLE IF EXISTS `collectionsources`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectionsources` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(50) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `collectionsources_createby` (`CreateBy`),
  KEY `collectionsources_updateby` (`UpdateBy`),
  KEY `collectionsources_kii` (`KIILastUploadDate`),
  KEY `collectionsources_createdate` (`CreateDate`),
  KEY `collectionsources_updatedate` (`UpdateDate`),
  CONSTRAINT `collectionsources_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectionsources_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `collectionstatus`
--

DROP TABLE IF EXISTS `collectionstatus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `collectionstatus` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(50) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `collectionstatus_createby` (`CreateBy`),
  KEY `collectionstatus_updateby` (`UpdateBy`),
  KEY `collectionstatus_kii` (`KIILastUploadDate`),
  KEY `collectionstatus_createdate` (`CreateDate`),
  KEY `collectionstatus_updatedate` (`UpdateDate`),
  CONSTRAINT `collectionstatus_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `collectionstatus_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `colloclib`
--

DROP TABLE IF EXISTS `colloclib`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `colloclib` (
  `Col_id` double NOT NULL,
  `LocLib_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  KEY `Col_id` (`Col_id`),
  KEY `LocLib_id` (`LocLib_id`),
  KEY `colloclib_createby` (`CreateBy`),
  KEY `colloclib_updateby` (`UpdateBy`),
  CONSTRAINT `colloclib_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `colloclib_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_colloclib_col` FOREIGN KEY (`Col_id`) REFERENCES `collections` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_colloclib_loclib` FOREIGN KEY (`LocLib_id`) REFERENCES `location_library` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `currency`
--

DROP TABLE IF EXISTS `currency`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `currency` (
  `Currency` varchar(20) NOT NULL,
  `Description` varchar(200) NOT NULL,
  `Sort_ID` int DEFAULT '999',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`Currency`),
  UNIQUE KEY `CURRENCY_UNIQUE` (`Currency`),
  KEY `currency_createby` (`CreateBy`),
  KEY `currency_updateby` (`UpdateBy`),
  KEY `currency_kii` (`KIILastUploadDate`),
  KEY `currency_createdate` (`CreateDate`),
  KEY `currency_updatedate` (`UpdateDate`),
  KEY `currency_sortno` (`Sort_ID`),
  CONSTRAINT `currency_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `currency_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `daemons`
--

DROP TABLE IF EXISTS `daemons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `daemons` (
  `Start` text NOT NULL,
  `Info` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `departments` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(50) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `IsActive` bit(1) DEFAULT b'1',
  `ParentID` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Code` (`Code`),
  KEY `ParentID` (`ParentID`),
  KEY `departments_createby` (`CreateBy`),
  KEY `departments_updateby` (`UpdateBy`),
  KEY `departments_kii` (`KIILastUploadDate`),
  KEY `departments_createdate` (`CreateDate`),
  KEY `departments_updatedate` (`UpdateDate`),
  CONSTRAINT `departments_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `departments_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FKFE0DEFC7922003A1` FOREIGN KEY (`ParentID`) REFERENCES `departments` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `deposit_group_ws`
--

DROP TABLE IF EXISTS `deposit_group_ws`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `deposit_group_ws` (
  `id_group` int NOT NULL AUTO_INCREMENT,
  `group_name` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(50) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_group`),
  KEY `deposit_group_ws_createby` (`CreateBy`),
  KEY `deposit_group_ws_updateby` (`UpdateBy`),
  CONSTRAINT `deposit_group_ws_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `deposit_group_ws_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `deposit_kelompok_penerbit`
--

DROP TABLE IF EXISTS `deposit_kelompok_penerbit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `deposit_kelompok_penerbit` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(111) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `deposit_kelompok_penerbit_createby` (`CreateBy`),
  CONSTRAINT `deposit_kelompok_penerbit_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `deposit_kode_wilayah`
--

DROP TABLE IF EXISTS `deposit_kode_wilayah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `deposit_kode_wilayah` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `nama_wilayah` varchar(255) DEFAULT NULL,
  `kode_wilayah` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(50) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `deposit_kode_wilayah_createby` (`CreateBy`),
  KEY `deposit_kode_wilayah_updateby` (`UpdateBy`),
  CONSTRAINT `deposit_kode_wilayah_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `deposit_kode_wilayah_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `deposit_taksiran_harga`
--

DROP TABLE IF EXISTS `deposit_taksiran_harga`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `deposit_taksiran_harga` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `ID_collections` double DEFAULT NULL,
  `cover` varchar(65) DEFAULT NULL,
  `muka_buku` varchar(65) DEFAULT NULL,
  `hard_cover` varchar(65) DEFAULT NULL,
  `penjilidan` varchar(65) DEFAULT NULL,
  `jumlah_halaman` int DEFAULT NULL,
  `jenis_kertas_buku` varchar(25) DEFAULT NULL,
  `ukuran_buku` varchar(6) DEFAULT NULL,
  `kondisi_buku` varchar(10) DEFAULT NULL,
  `kondisi_usang` varchar(25) DEFAULT NULL,
  `full_color` varchar(9) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `colections_id` (`ID_collections`),
  CONSTRAINT `colections_id` FOREIGN KEY (`ID_collections`) REFERENCES `collections` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `deposit_ws`
--

DROP TABLE IF EXISTS `deposit_ws`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `deposit_ws` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `jenis_penerbit` varchar(55) CHARACTER SET latin1 COLLATE latin1_spanish_ci DEFAULT NULL,
  `id_group_deposit_group_ws` int DEFAULT NULL,
  `id_deposit_kelompok_penerbit_ws` int DEFAULT NULL,
  `nama_penerbit` varchar(55) CHARACTER SET latin1 COLLATE latin1_spanish_ci DEFAULT NULL,
  `alamat1` varchar(65) CHARACTER SET latin1 COLLATE latin1_spanish_ci DEFAULT NULL,
  `alamat2` varchar(65) CHARACTER SET latin1 COLLATE latin1_spanish_ci DEFAULT NULL,
  `alamat3` varchar(65) CHARACTER SET latin1 COLLATE latin1_spanish_ci DEFAULT NULL,
  `kabupaten` varchar(65) CHARACTER SET latin1 COLLATE latin1_spanish_ci DEFAULT NULL,
  `ID_deposit_kode_wilayah` int DEFAULT NULL,
  `kode_pos` int DEFAULT NULL,
  `no_telp1` int DEFAULT NULL,
  `no_telp2` int DEFAULT NULL,
  `no_telp3` int DEFAULT NULL,
  `no_fax` int DEFAULT NULL,
  `email` char(30) CHARACTER SET latin1 COLLATE latin1_spanish_ci DEFAULT NULL,
  `contact_person` char(50) CHARACTER SET latin1 COLLATE latin1_spanish_ci DEFAULT NULL,
  `no_contact` int DEFAULT NULL,
  `koleksi_per_tahun` int DEFAULT NULL,
  `keterangan` varchar(50) CHARACTER SET latin1 COLLATE latin1_spanish_ci DEFAULT NULL,
  `status` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `(id_group)group-ws` (`id_group_deposit_group_ws`),
  KEY `(ID)deposit_kode_wilayah` (`ID_deposit_kode_wilayah`),
  KEY `(ID)deposit_kelompok_penerbit` (`id_deposit_kelompok_penerbit_ws`),
  CONSTRAINT `(ID)deposit_kelompok_penerbit` FOREIGN KEY (`id_deposit_kelompok_penerbit_ws`) REFERENCES `deposit_kelompok_penerbit` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `(ID)deposit_kode_wilayah` FOREIGN KEY (`ID_deposit_kode_wilayah`) REFERENCES `deposit_kode_wilayah` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `(id_group)group-ws` FOREIGN KEY (`id_group_deposit_group_ws`) REFERENCES `deposit_group_ws` (`id_group`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `djkn_data`
--

DROP TABLE IF EXISTS `djkn_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `djkn_data` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Collection_id` double DEFAULT NULL,
  `Cover` varchar(100) DEFAULT NULL,
  `Finishing_Cover` varchar(100) DEFAULT NULL,
  `Finishing_HardCover` varchar(100) DEFAULT NULL,
  `Binding` varchar(100) DEFAULT NULL,
  `Total_Page` varchar(20) DEFAULT NULL,
  `Paper_Type` varchar(100) DEFAULT NULL,
  `Book_Size` varchar(100) DEFAULT NULL,
  `Condition_Book` varchar(100) DEFAULT NULL,
  `Conditions_Outdated` varchar(100) DEFAULT NULL,
  `FULL_COLOR` varchar(100) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(45) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `djkn_data_createby_idx` (`CreateBy`),
  KEY `djkn_data_updateby_idx` (`UpdateBy`),
  KEY `djkn_data_collection_idx` (`Collection_id`),
  CONSTRAINT `djkn_data_collection` FOREIGN KEY (`Collection_id`) REFERENCES `collections` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `djkn_data_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `djkn_data_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `favorite`
--

DROP TABLE IF EXISTS `favorite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `favorite` (
  `id` double NOT NULL AUTO_INCREMENT,
  `Catalog_Id` double DEFAULT NULL,
  `Member_Id` varchar(50) DEFAULT NULL,
  `Createdate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_Catalog` (`Catalog_Id`),
  KEY `FK_members` (`Member_Id`),
  CONSTRAINT `FK_Catalog` FOREIGN KEY (`Catalog_Id`) REFERENCES `catalogs` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FK_members` FOREIGN KEY (`Member_Id`) REFERENCES `members` (`MemberNo`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `fielddatas`
--

DROP TABLE IF EXISTS `fielddatas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fielddatas` (
  `Field_id` int NOT NULL,
  `Code` varchar(10) NOT NULL DEFAULT '',
  `Name` varchar(255) NOT NULL,
  `Delimiter` varchar(5) DEFAULT NULL,
  `SortNo` int DEFAULT '99',
  `Repeatable` bit(1) DEFAULT b'0',
  `IsShow` bit(1) DEFAULT b'1',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`Field_id`,`Code`),
  KEY `fielddatas_delimiter` (`Delimiter`),
  KEY `fielddatas_createby` (`CreateBy`),
  KEY `fielddatas_updateby` (`UpdateBy`),
  KEY `fielddatas_fieldid` (`Field_id`),
  KEY `fielddatas_code` (`Code`),
  CONSTRAINT `fielddatas_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fielddatas_fieldid` FOREIGN KEY (`Field_id`) REFERENCES `fields` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fielddatas_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `fieldgroups`
--

DROP TABLE IF EXISTS `fieldgroups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fieldgroups` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(20) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `fieldgroups_createby` (`CreateBy`),
  KEY `fieldgroups_updateby` (`UpdateBy`),
  CONSTRAINT `fieldgroups_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fieldgroups_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `fieldindicator1s`
--

DROP TABLE IF EXISTS `fieldindicator1s`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fieldindicator1s` (
  `Field_id` int NOT NULL,
  `Code` varchar(10) NOT NULL DEFAULT '',
  `Name` varchar(255) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`Field_id`,`Code`),
  KEY `Field_id` (`Field_id`),
  KEY `fieldindicator1s_createby` (`CreateBy`),
  KEY `fieldindicator1s_updateby` (`UpdateBy`),
  CONSTRAINT `fieldindicator1s_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fieldindicator1s_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FKBC43AFA166DFF9B4` FOREIGN KEY (`Field_id`) REFERENCES `fields` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `fieldindicator2s`
--

DROP TABLE IF EXISTS `fieldindicator2s`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fieldindicator2s` (
  `Field_id` int NOT NULL,
  `Code` varchar(10) NOT NULL DEFAULT '',
  `Name` varchar(255) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`Field_id`,`Code`),
  KEY `Field_id` (`Field_id`),
  KEY `fieldindicator2s_createby` (`CreateBy`),
  KEY `fieldindicator2s_updateby` (`UpdateBy`),
  CONSTRAINT `fieldindicator2s_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fieldindicator2s_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `FKBC43AFA066DFF9B4` FOREIGN KEY (`Field_id`) REFERENCES `fields` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `fields`
--

DROP TABLE IF EXISTS `fields`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fields` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Tag` varchar(3) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Fixed` bit(1) DEFAULT NULL,
  `Enabled` bit(1) DEFAULT NULL,
  `Length` int DEFAULT NULL,
  `Repeatable` bit(1) DEFAULT NULL,
  `Mandatory` bit(1) DEFAULT NULL,
  `IsCustomable` bit(1) DEFAULT NULL,
  `Format_id` int NOT NULL,
  `Group_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `DEFAULTSUBTAG` varchar(12) DEFAULT 'a',
  `ISSUBSERIAL` bit(1) DEFAULT b'0',
  PRIMARY KEY (`ID`),
  UNIQUE KEY `UQ_Tag` (`Tag`,`Format_id`),
  KEY `Format_id` (`Format_id`),
  KEY `Group_id` (`Group_id`),
  KEY `fields_createby` (`CreateBy`),
  KEY `fields_updateby` (`UpdateBy`),
  CONSTRAINT `fields_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fields_fieldgroup` FOREIGN KEY (`Group_id`) REFERENCES `fieldgroups` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fields_format` FOREIGN KEY (`Format_id`) REFERENCES `formats` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fields_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=143 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `formats`
--

DROP TABLE IF EXISTS `formats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `formats` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(10) NOT NULL,
  `Name` varchar(20) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `formats_createby` (`CreateBy`),
  KEY `formats_updateby` (`UpdateBy`),
  CONSTRAINT `formats_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `formats_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `forms`
--

DROP TABLE IF EXISTS `forms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `forms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `forms_created_by_foreign` (`created_by`),
  KEY `forms_updated_by_foreign` (`updated_by`),
  CONSTRAINT `forms_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`ID`),
  CONSTRAINT `forms_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `gammu`
--

DROP TABLE IF EXISTS `gammu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gammu` (
  `Version` int NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `groupguesses`
--

DROP TABLE IF EXISTS `groupguesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `groupguesses` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `NamaKetua` varchar(255) NOT NULL,
  `NomerTelponKetua` varchar(20) DEFAULT NULL,
  `AsalInstansi` varchar(255) NOT NULL,
  `AlamatInstansi` varchar(255) NOT NULL,
  `CountPersonel` int DEFAULT NULL,
  `CountPNS` int DEFAULT NULL,
  `CountPSwasta` int DEFAULT NULL,
  `CountPeneliti` int DEFAULT NULL,
  `CountGuru` int DEFAULT NULL,
  `CountDosen` int DEFAULT NULL,
  `CountPensiunan` int DEFAULT NULL,
  `CountTNI` int DEFAULT NULL,
  `CountWiraswasta` int DEFAULT NULL,
  `CountPelajar` int DEFAULT NULL,
  `CountMahasiswa` int DEFAULT NULL,
  `CountLainnya` int DEFAULT NULL,
  `CountSD` int DEFAULT NULL,
  `CountSMP` int DEFAULT NULL,
  `CountSMA` int DEFAULT NULL,
  `CountD1` int DEFAULT NULL,
  `CountD2` int DEFAULT NULL,
  `CountD3` int DEFAULT NULL,
  `CountS1` int DEFAULT NULL,
  `CountS2` int DEFAULT NULL,
  `CountS3` int DEFAULT NULL,
  `CountLaki` int DEFAULT NULL,
  `CountPerempuan` int DEFAULT NULL,
  `TujuanKunjungan_ID` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `LocationLoans_ID` int DEFAULT NULL,
  `Location_ID` int DEFAULT NULL,
  `TeleponInstansi` varchar(20) DEFAULT NULL,
  `EmailInstansi` varchar(255) DEFAULT NULL,
  `Information` varchar(255) DEFAULT NULL,
  `NoPengunjung` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `groupguesses_locations` (`Location_ID`),
  KEY `groupguesses_tujuankunjungan_fk` (`TujuanKunjungan_ID`),
  KEY `groupguesses_createby` (`CreateBy`),
  KEY `groupguesses_updateby` (`UpdateBy`),
  KEY `groupguesses_loclib_idx` (`LocationLoans_ID`),
  CONSTRAINT `groupguesses_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `groupguesses_locations` FOREIGN KEY (`Location_ID`) REFERENCES `locations` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `groupguesses_loclib` FOREIGN KEY (`LocationLoans_ID`) REFERENCES `location_library` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `groupguesses_tujuankunjungan_fk` FOREIGN KEY (`TujuanKunjungan_ID`) REFERENCES `tujuan_kunjungan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `groupguesses_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=278 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `historydata`
--

DROP TABLE IF EXISTS `historydata`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `historydata` (
  `ID` bigint NOT NULL AUTO_INCREMENT,
  `Action` varchar(10) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `TableName` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `IDRef` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `Note` text CHARACTER SET latin1 COLLATE latin1_general_ci,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `Member_id` double DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `historydata_createby` (`CreateBy`),
  KEY `historydata_updateby` (`UpdateBy`),
  KEY `historydata_IDX1` (`TableName`,`IDRef`,`Action`),
  KEY `historydata_IDX2` (`TableName`,`Action`,`CreateBy`,`CreateDate`),
  KEY `historydata_createdate` (`CreateDate`),
  KEY `historydata_member_idx` (`Member_id`),
  CONSTRAINT `historydata_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `historydata_member` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `historydata_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12934 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `holidays`
--

DROP TABLE IF EXISTS `holidays`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `holidays` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Dates` datetime NOT NULL,
  `Names` varchar(255) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `holidays_createby` (`CreateBy`),
  KEY `holidays_updateby` (`UpdateBy`),
  CONSTRAINT `holidays_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `holidays_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `inbox`
--

DROP TABLE IF EXISTS `inbox`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inbox` (
  `UpdatedInDB` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `ReceivingDateTime` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `Text` text NOT NULL,
  `SenderNumber` varchar(20) NOT NULL DEFAULT '',
  `Coding` enum('Default_No_Compression','Unicode_No_Compression','8bit','Default_Compression','Unicode_Compression') NOT NULL DEFAULT 'Default_No_Compression',
  `UDH` text NOT NULL,
  `SMSCNumber` varchar(20) NOT NULL DEFAULT '',
  `Class` int NOT NULL DEFAULT '-1',
  `TextDecoded` text NOT NULL,
  `ID` int unsigned NOT NULL AUTO_INCREMENT,
  `RecipientID` text NOT NULL,
  `Processed` enum('false','true') NOT NULL DEFAULT 'false',
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb3 */ ;
/*!50003 SET character_set_results = utf8mb3 */ ;
/*!50003 SET collation_connection  = utf8mb3_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `inbox_timestamp` BEFORE INSERT ON `inbox` FOR EACH ROW BEGIN
    IF NEW.ReceivingDateTime = '0000-00-00 00:00:00' THEN
        SET NEW.ReceivingDateTime = CURRENT_TIMESTAMP();
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `jenis_anggota`
--

DROP TABLE IF EXISTS `jenis_anggota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_anggota` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jenisanggota` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `MasaBerlakuAnggota` int DEFAULT '365',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `BiayaPendaftaran` decimal(10,0) DEFAULT '0',
  `BiayaPerpanjangan` decimal(10,0) DEFAULT '0',
  `UploadDokumenKeanggotaanOnline` bit(1) DEFAULT b'0',
  `MaxPinjamKoleksi` int DEFAULT '1000',
  `MaxLoanDays` int DEFAULT '0',
  `DendaType` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Konstan',
  `DendaTenorJumlah` double DEFAULT '0',
  `DendaTenorSatuan` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Hari',
  `DendaPerTenor` decimal(10,0) DEFAULT '0',
  `DendaTenorMultiply` int DEFAULT '1',
  `SuspendMember` bit(1) DEFAULT b'0',
  `WarningLoanDueDay` int DEFAULT '0',
  `SuspendType` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Konstan',
  `SuspendTenorJumlah` double DEFAULT '0',
  `SuspendTenorSatuan` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Hari',
  `DaySuspend` int DEFAULT '0',
  `SuspendTenorMultiply` int DEFAULT '1',
  `DayPerpanjang` int DEFAULT '0',
  `CountPerpanjang` int DEFAULT '0',
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jenis_anggota_createby` (`CreateBy`),
  KEY `jenis_anggota_updateby` (`UpdateBy`),
  KEY `jenis_anggota_kii` (`KIILastUploadDate`),
  KEY `jenis_anggota_createdate` (`CreateDate`),
  KEY `jenis_anggota_updatedate` (`UpdateDate`),
  CONSTRAINT `jenis_anggota_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `jenis_anggota_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jenis_denda`
--

DROP TABLE IF EXISTS `jenis_denda`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_denda` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(50) NOT NULL,
  `Name` varchar(50) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `jenis_denda_createby` (`CreateBy`),
  KEY `jenis_denda_updateby` (`UpdateBy`),
  CONSTRAINT `jenis_denda_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `jenis_denda_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jenis_kelamin`
--

DROP TABLE IF EXISTS `jenis_kelamin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_kelamin` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(20) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `jenis_kelamin_createby` (`CreateBy`),
  KEY `jenis_kelamin_updateby` (`UpdateBy`),
  CONSTRAINT `jenis_kelamin_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `jenis_kelamin_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jenis_pelanggaran`
--

DROP TABLE IF EXISTS `jenis_pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_pelanggaran` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `JenisPelanggaran` varchar(50) NOT NULL,
  `Keterangan` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `jenis_pelanggaran_createby` (`CreateBy`),
  KEY `jenis_pelanggaran_updateby` (`UpdateBy`),
  CONSTRAINT `jenis_pelanggaran_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `jenis_pelanggaran_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jenis_permohonan`
--

DROP TABLE IF EXISTS `jenis_permohonan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_permohonan` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(50) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `jenis_permohonan_createby` (`CreateBy`),
  KEY `jenis_permohonan_updateby` (`UpdateBy`),
  CONSTRAINT `jenis_permohonan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `jenis_permohonan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `jenis_perpustakaan`
--

DROP TABLE IF EXISTS `jenis_perpustakaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_perpustakaan` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(50) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `jenis_perpustakaan_createby` (`CreateBy`),
  KEY `jenis_perpustakaan_updateby` (`UpdateBy`),
  CONSTRAINT `jenis_perpustakaan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `jenis_perpustakaan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `judul_koleksi`
--

DROP TABLE IF EXISTS `judul_koleksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `judul_koleksi` (
  `no` int NOT NULL,
  `judul_pernyataan` varchar(255) NOT NULL,
  `ed_cet` varchar(100) DEFAULT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `penerbit` varchar(255) DEFAULT NULL,
  `tahun` int DEFAULT NULL,
  `no_induk` varchar(100) DEFAULT NULL,
  `no_class` varchar(50) DEFAULT NULL,
  `no_panggil` varchar(50) DEFAULT NULL,
  `pengarang` varchar(255) DEFAULT NULL,
  `kolasi` text,
  `catatan` varchar(255) DEFAULT NULL,
  `bibliografi` varchar(255) DEFAULT NULL,
  `indeks` varchar(255) DEFAULT NULL,
  `isbn` varchar(100) DEFAULT NULL,
  `subjek1` varchar(255) DEFAULT NULL,
  `subjek2` varchar(255) DEFAULT NULL,
  `subjek3` varchar(255) DEFAULT NULL,
  `subjek4` varchar(255) DEFAULT NULL,
  `tet1` varchar(255) DEFAULT NULL,
  `tet2` varchar(255) DEFAULT NULL,
  `tet3` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  KEY `judul_koleksi_createby` (`CreateBy`),
  KEY `judul_koleksi_updateby` (`UpdateBy`),
  CONSTRAINT `judul_koleksi_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `judul_koleksi_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `kabupaten`
--

DROP TABLE IF EXISTS `kabupaten`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kabupaten` (
  `ID` int unsigned NOT NULL AUTO_INCREMENT,
  `NamaKab` varchar(50) NOT NULL,
  `PropinsiID` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `kabupaten_nama` (`NamaKab`),
  KEY `kabupaten_propinsi` (`PropinsiID`),
  KEY `kabupaten_createby` (`CreateBy`),
  KEY `kabupaten_updateby` (`UpdateBy`),
  CONSTRAINT `kabupaten_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `kabupaten_propinsi` FOREIGN KEY (`PropinsiID`) REFERENCES `propinsi` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `kabupaten_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=499 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `kata_sandang`
--

DROP TABLE IF EXISTS `kata_sandang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kata_sandang` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Tag` varchar(3) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `JumlahKarakter` int DEFAULT '1',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `kata_sandang_tag` (`Tag`),
  KEY `kata_sandang_name` (`Name`),
  KEY `kata_sandang_createby` (`CreateBy`),
  KEY `kata_sandang_updateby` (`UpdateBy`),
  CONSTRAINT `kata_sandang_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `kata_sandang_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `kelas_siswa`
--

DROP TABLE IF EXISTS `kelas_siswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas_siswa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `namakelassiswa` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kelas_siswa_createby` (`CreateBy`),
  KEY `kelas_siswa_updateby` (`UpdateBy`),
  KEY `kelas_siswa_kii` (`KIILastUploadDate`),
  KEY `kelas_siswa_createdate` (`CreateDate`),
  KEY `kelas_siswa_updatedate` (`UpdateDate`),
  CONSTRAINT `kelas_siswa_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `kelas_siswa_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `kelompok_pelanggaran`
--

DROP TABLE IF EXISTS `kelompok_pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelompok_pelanggaran` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(50) NOT NULL,
  `Jumlah` int DEFAULT '0' COMMENT 'JumlahPelanggaran',
  `Warna` varchar(50) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `SuspendMember` tinyint unsigned DEFAULT '0',
  PRIMARY KEY (`ID`),
  KEY `kelompok_pelanggaran_createby` (`CreateBy`),
  KEY `kelompok_pelanggaran_updateby` (`UpdateBy`),
  CONSTRAINT `kelompok_pelanggaran_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `kelompok_pelanggaran_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `keranjang_anggota`
--

DROP TABLE IF EXISTS `keranjang_anggota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keranjang_anggota` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Member_id` double NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `keranjang_anggota_createby` (`CreateBy`),
  KEY `keranjang_anggota_updateby` (`UpdateBy`),
  KEY `keranjang_anggota_createdate` (`CreateDate`),
  KEY `keranjang_anggota_updatedate` (`UpdateDate`),
  KEY `keranjang_anggota_member_idx` (`Member_id`),
  CONSTRAINT `keranjang_anggota_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `keranjang_anggota_members` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `keranjang_anggota_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `keranjang_katalog`
--

DROP TABLE IF EXISTS `keranjang_katalog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keranjang_katalog` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Catalog_id` double NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `keranjang_katalog_createby` (`CreateBy`),
  KEY `keranjang_katalog_updateby` (`UpdateBy`),
  KEY `keranjang_katalog_createdate` (`CreateDate`),
  KEY `keranjang_katalog_updatedate` (`UpdateDate`),
  KEY `keranjang_katalog_catalog_idx` (`Catalog_id`),
  CONSTRAINT `keranjang_katalog_catalogs` FOREIGN KEY (`Catalog_id`) REFERENCES `catalogs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `keranjang_katalog_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `keranjang_katalog_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `keranjang_koleksi`
--

DROP TABLE IF EXISTS `keranjang_koleksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keranjang_koleksi` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Collection_id` double NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `keranjang_koleksi_createby` (`CreateBy`),
  KEY `keranjang_koleksi_updateby` (`UpdateBy`),
  KEY `keranjang_koleksi_createdate` (`CreateDate`),
  KEY `keranjang_koleksi_updatedate` (`UpdateDate`),
  KEY `keranjang_koleksi_collection_idx` (`Collection_id`),
  CONSTRAINT `keranjang_koleksi_collection` FOREIGN KEY (`Collection_id`) REFERENCES `collections` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `keranjang_koleksi_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `keranjang_koleksi_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `kriteria_koleksi`
--

DROP TABLE IF EXISTS `kriteria_koleksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kriteria_koleksi` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `jns_kriteria` varchar(255) NOT NULL,
  `catalog_id` double DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `alamat_image` varchar(500) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `PublishYear` varchar(25) DEFAULT NULL,
  `Jumlah` int DEFAULT NULL,
  `worksheet_name` varchar(100) DEFAULT NULL,
  `isLKD` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `kriteria_koleksi_idx1` (`catalog_id`),
  KEY `kriteria_koleksi_createby_idx` (`CreateBy`),
  KEY `kriteria_koleksi_updateby_idx` (`UpdateBy`),
  CONSTRAINT `kriteria_koleksi_catalogby` FOREIGN KEY (`catalog_id`) REFERENCES `catalogs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `kriteria_koleksi_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `kriteria_koleksi_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `letter`
--

DROP TABLE IF EXISTS `letter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `letter` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `TYPE_OF_DELIVERY` varchar(21) DEFAULT NULL,
  `LETTER_DATE` date DEFAULT NULL,
  `LETTER_NUMBER` varchar(35) DEFAULT NULL,
  `ACCEPT_DATE` date DEFAULT NULL,
  `SENDER` varchar(155) DEFAULT NULL,
  `PHONE` int DEFAULT NULL,
  `INTENDED_TO` varchar(155) DEFAULT NULL,
  `IS_PRINTED` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateTerminal` varchar(111) DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateTerminal` varchar(111) DEFAULT NULL,
  `PUBLISHER_ID` int DEFAULT NULL,
  `LETTER_NUMBER_UT` varchar(45) DEFAULT NULL,
  `IS_SENDEDEMAIL` int DEFAULT NULL,
  `IS_NOTE` int DEFAULT NULL,
  `LANG` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `(ID)deposit_ws` (`PUBLISHER_ID`),
  KEY `letter_createby` (`CreateBy`),
  KEY `letter_updateby` (`UpdateBy`),
  CONSTRAINT `(ID)deposit_ws` FOREIGN KEY (`PUBLISHER_ID`) REFERENCES `deposit_ws` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `letter_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `letter_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `letter_detail`
--

DROP TABLE IF EXISTS `letter_detail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `letter_detail` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `SUB_TYPE_COLLECTION` int DEFAULT NULL,
  `TITLE` varchar(255) DEFAULT NULL,
  `QUANTITY` int DEFAULT NULL,
  `COPY` int DEFAULT NULL,
  `PRICE` varchar(100) DEFAULT NULL,
  `LETTER_ID` int DEFAULT NULL,
  `COLLECTION_TYPE_ID` int DEFAULT NULL,
  `REMARK` varchar(255) DEFAULT NULL,
  `AUTHOR` varchar(155) DEFAULT NULL,
  `PUBLISHER` varchar(50) DEFAULT NULL,
  `PUBLISHER_ADDRESS` varchar(255) DEFAULT NULL,
  `ISBN` varchar(25) DEFAULT NULL,
  `PUBLISH_YEAR` varchar(15) DEFAULT NULL,
  `PUBLISHER_CITY` varchar(25) DEFAULT NULL,
  `ISBN_STATUS` varchar(55) DEFAULT NULL,
  `KD_PENERBIT_DTL` varchar(25) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `(ID)letter` (`LETTER_ID`),
  KEY `(ID)collectiomedias` (`SUB_TYPE_COLLECTION`),
  CONSTRAINT `(ID)collectiomedias` FOREIGN KEY (`SUB_TYPE_COLLECTION`) REFERENCES `collectionmedias` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `(ID)letter` FOREIGN KEY (`LETTER_ID`) REFERENCES `letter` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `library`
--

DROP TABLE IF EXISTS `library`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `library` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `NAME` varchar(50) NOT NULL,
  `URL` varchar(255) DEFAULT NULL,
  `PORT` varchar(10) DEFAULT NULL,
  `DATABASENAME` varchar(50) DEFAULT NULL,
  `RECORDSYNTAX` varchar(20) DEFAULT NULL,
  `FULLNAME` varchar(255) DEFAULT NULL,
  `PROTOCOL` varchar(45) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `library_createby` (`CreateBy`),
  KEY `library_updateby` (`UpdateBy`),
  CONSTRAINT `library_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `library_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `librarysearchcriteria`
--

DROP TABLE IF EXISTS `librarysearchcriteria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `librarysearchcriteria` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `LIBRARYID` int NOT NULL,
  `CRITERIANAME` varchar(50) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `librarysearchcriteria_library` (`LIBRARYID`),
  KEY `librarysearchcriteria_createby` (`CreateBy`),
  KEY `librarysearchcriteria_updateby` (`UpdateBy`),
  CONSTRAINT `librarysearchcriteria_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `librarysearchcriteria_library` FOREIGN KEY (`LIBRARYID`) REFERENCES `library` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `librarysearchcriteria_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `location_library`
--

DROP TABLE IF EXISTS `location_library`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `location_library` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(50) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `location_library_createby` (`CreateBy`),
  KEY `location_library_updateby` (`UpdateBy`),
  KEY `location_library_kii` (`KIILastUploadDate`),
  KEY `location_library_createdate` (`CreateDate`),
  KEY `location_library_updatedate` (`UpdateDate`),
  CONSTRAINT `location_library_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `location_library_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `location_library_default`
--

DROP TABLE IF EXISTS `location_library_default`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `location_library_default` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Location_Library_id` int DEFAULT NULL,
  `JenisAnggota_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTeminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `location_library_default_loc` (`Location_Library_id`),
  KEY `location_library_default_jenis_anggota` (`JenisAnggota_id`),
  KEY `location_library_default_createby` (`CreateBy`),
  KEY `location_library_default_updateby` (`UpdateBy`),
  CONSTRAINT `location_library_default_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `location_library_default_jenis_anggota` FOREIGN KEY (`JenisAnggota_id`) REFERENCES `jenis_anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `location_library_default_loc` FOREIGN KEY (`Location_Library_id`) REFERENCES `location_library` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `location_library_default_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `locations`
--

DROP TABLE IF EXISTS `locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `locations` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(20) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `ISPUSTELING` bit(1) DEFAULT b'0',
  `UrlLogo` varchar(100) DEFAULT NULL,
  `IsPrintBarcode` bit(1) DEFAULT b'0',
  `IsGenerateVisitorNumber` bit(1) DEFAULT b'0',
  `IsInformationSought` bit(1) DEFAULT b'0',
  `IsVisitsDestination` bit(1) DEFAULT b'0',
  `LocationLibrary_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `locations_createby` (`CreateBy`),
  KEY `locations_updateby` (`UpdateBy`),
  KEY `locations_kii` (`KIILastUploadDate`),
  KEY `locations_createdate` (`CreateDate`),
  KEY `locations_updatedate` (`UpdateDate`),
  KEY `locations_loclib_idx` (`LocationLibrary_id`),
  CONSTRAINT `locations_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `locations_loclib` FOREIGN KEY (`LocationLibrary_id`) REFERENCES `location_library` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `locations_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=491 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `lockers`
--

DROP TABLE IF EXISTS `lockers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lockers` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `No_pinjaman` varchar(255) NOT NULL,
  `no_member` varchar(45) DEFAULT NULL,
  `no_identitas` varchar(50) DEFAULT NULL,
  `jenis_jaminan` varchar(20) DEFAULT NULL,
  `id_jamin_idt` int DEFAULT NULL,
  `id_jamin_uang` int DEFAULT NULL,
  `loker_id` int DEFAULT NULL,
  `tanggal_pinjam` datetime DEFAULT NULL,
  `tanggal_kembali` datetime DEFAULT NULL,
  `id_pelanggaran_locker` int DEFAULT NULL,
  `denda` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `fk_lockers_master_loker_idx` (`loker_id`),
  KEY `lockers_createby_idx` (`CreateBy`),
  KEY `lockers_jenisidentitas_idx` (`id_jamin_idt`),
  KEY `lockers_jenisjaminan` (`jenis_jaminan`),
  KEY `lockers_noidentitas` (`no_identitas`),
  KEY `lockers_nopinjama` (`No_pinjaman`),
  KEY `lockers_pelanggaran_idx` (`id_pelanggaran_locker`),
  KEY `lockers_tglkembali` (`tanggal_kembali`),
  KEY `lockers_tglpinjam` (`tanggal_pinjam`),
  KEY `lockers_uangjaminan_idx` (`id_jamin_uang`),
  KEY `lockers_updateby_idx` (`UpdateBy`),
  CONSTRAINT `fk_lockers_master_loker` FOREIGN KEY (`loker_id`) REFERENCES `master_loker` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `lockers_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `lockers_jenisidentitas` FOREIGN KEY (`id_jamin_idt`) REFERENCES `master_jenis_identitas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `lockers_pelanggaran` FOREIGN KEY (`id_pelanggaran_locker`) REFERENCES `master_pelanggaran_locker` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `lockers_uangjaminan` FOREIGN KEY (`id_jamin_uang`) REFERENCES `master_uang_jaminan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `lockers_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `logsdownload`
--

DROP TABLE IF EXISTS `logsdownload`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logsdownload` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `User_id` varchar(50) DEFAULT NULL,
  `ip` varchar(15) DEFAULT NULL,
  `catalogfilesID` int DEFAULT NULL,
  `isLKD` tinyint(1) DEFAULT '0',
  `waktu` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_logsDownload_1_idx` (`User_id`),
  KEY `fk_logsDownload_catalogfiles_idx` (`catalogfilesID`),
  CONSTRAINT `fk_logsDownload_catalogfiles` FOREIGN KEY (`catalogfilesID`) REFERENCES `catalogfiles` (`ID`) ON DELETE SET NULL,
  CONSTRAINT `fk_logsDownload_userid` FOREIGN KEY (`User_id`) REFERENCES `members` (`MemberNo`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `logsdownload_article`
--

DROP TABLE IF EXISTS `logsdownload_article`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `logsdownload_article` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `User_id` varchar(50) DEFAULT NULL,
  `ip` varchar(15) DEFAULT NULL,
  `articlefilesID` int DEFAULT NULL,
  `waktu` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_logsDownload_u_idx` (`User_id`),
  KEY `fk_logsDownload_articlefiles_idx` (`articlefilesID`),
  CONSTRAINT `fk_logsDownload_articlefiles` FOREIGN KEY (`articlefilesID`) REFERENCES `serial_articlefiles` (`ID`) ON DELETE SET NULL,
  CONSTRAINT `fk_logsDownload_memberid` FOREIGN KEY (`User_id`) REFERENCES `members` (`MemberNo`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `mailserver`
--

DROP TABLE IF EXISTS `mailserver`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mailserver` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Modul` varchar(50) NOT NULL,
  `Host` varchar(50) NOT NULL,
  `Port` int NOT NULL,
  `CredentialMail` varchar(50) NOT NULL,
  `CredentialPassword` varchar(50) NOT NULL,
  `EnableSsl` bit(1) DEFAULT b'1',
  `MailFrom` varchar(50) NOT NULL,
  `MailDisplayName` varchar(50) NOT NULL,
  `IsActive` bit(1) DEFAULT b'1',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `mailserver_createby` (`CreateBy`),
  KEY `mailserver_updateby` (`UpdateBy`),
  CONSTRAINT `mailserver_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `mailserver_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `masa_berlaku_anggota`
--

DROP TABLE IF EXISTS `masa_berlaku_anggota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `masa_berlaku_anggota` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jumlah` int NOT NULL,
  `satuan` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `masa_berlaku_anggota_createby` (`CreateBy`),
  KEY `masa_berlaku_anggota_updateby` (`UpdateBy`),
  KEY `masa_berlaku_anggota_kii` (`KIILastUploadDate`),
  KEY `masa_berlaku_anggota_createdate` (`CreateDate`),
  KEY `masa_berlaku_anggota_updatedate` (`UpdateDate`),
  CONSTRAINT `masa_berlaku_anggota_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `masa_berlaku_anggota_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_counter_barcode`
--

DROP TABLE IF EXISTS `master_counter_barcode`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_counter_barcode` (
  `tahun` year DEFAULT NULL,
  `value` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_djkn`
--

DROP TABLE IF EXISTS `master_djkn`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_djkn` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Option_id` varchar(20) DEFAULT NULL,
  `Option_Name` varchar(100) DEFAULT NULL,
  `Value` varchar(100) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(45) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `master_djkn_createby_idx` (`CreateBy`),
  KEY `master_djkn_updateby_idx` (`UpdateBy`),
  KEY `master_djkn_option` (`Option_id`),
  CONSTRAINT `master_djkn_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_djkn_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_edisi_serial`
--

DROP TABLE IF EXISTS `master_edisi_serial`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_edisi_serial` (
  `id` double NOT NULL AUTO_INCREMENT,
  `tgl_edisi_serial` date DEFAULT NULL,
  `no_edisi_serial` varchar(111) DEFAULT NULL,
  `Catalog_id` double DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique` (`no_edisi_serial`),
  KEY `edisiSerial_catalog` (`Catalog_id`),
  CONSTRAINT `edisiSerial_catalog` FOREIGN KEY (`Catalog_id`) REFERENCES `catalogs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_fakultas`
--

DROP TABLE IF EXISTS `master_fakultas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_fakultas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Nama` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_fakultas_createby` (`CreateBy`),
  KEY `master_fakultas_updateby` (`UpdateBy`),
  KEY `master_fakultas_createdate` (`CreateDate`),
  KEY `master_fakultas_updatedate` (`UpdateDate`),
  KEY `master_fakultas_kii` (`KIILastUploadDate`),
  CONSTRAINT `master_fakultas_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_fakultas_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_jam_buka`
--

DROP TABLE IF EXISTS `master_jam_buka`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_jam_buka` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `hari` varchar(50) DEFAULT '0',
  `jam_buka` time DEFAULT '00:00:00',
  `jam_tutup` time DEFAULT '00:00:00',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_jenis_identitas`
--

DROP TABLE IF EXISTS `master_jenis_identitas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_jenis_identitas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Nama` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `IsNIK` bit(1) DEFAULT b'0',
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_jenis_identitas_createby` (`CreateBy`),
  KEY `master_jenis_identitas_updateby` (`UpdateBy`),
  CONSTRAINT `master_jenis_identitas_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_jenis_identitas_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_jenjang_pendidikan`
--

DROP TABLE IF EXISTS `master_jenjang_pendidikan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_jenjang_pendidikan` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `jenjang_pendidikan` varchar(255) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` date DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `masjer_jenjang_pendidikan_create_by` (`CreateBy`),
  KEY `masjer_jenjang_pendidikan_create_date` (`CreateDate`),
  KEY `masjer_jenjang_pendidikan_update_by` (`UpdateBy`),
  KEY `masjer_jenjang_pendidikan_update_date` (`UpdateDate`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_jurusan`
--

DROP TABLE IF EXISTS `master_jurusan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_jurusan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_fakultas` int DEFAULT NULL,
  `Nama` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_jurusan_fakultas` (`id_fakultas`),
  KEY `master_jurusan_createby` (`CreateBy`),
  KEY `master_jurusan_updateby` (`UpdateBy`),
  KEY `master_jurusan_kii` (`KIILastUploadDate`),
  KEY `master_jurusan_createdate` (`CreateDate`),
  KEY `master_jurusan_updatedate` (`UpdateDate`),
  CONSTRAINT `master_jurusan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_jurusan_fakultas` FOREIGN KEY (`id_fakultas`) REFERENCES `master_fakultas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `master_jurusan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_kelas_besar`
--

DROP TABLE IF EXISTS `master_kelas_besar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_kelas_besar` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `kdKelas` varchar(3) NOT NULL,
  `namakelas` varchar(255) NOT NULL,
  `warna` varchar(50) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `master_kelas_besar_createby` (`CreateBy`),
  KEY `master_kelas_besar_updateby` (`UpdateBy`),
  CONSTRAINT `master_kelas_besar_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_kelas_besar_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_kependudukan`
--

DROP TABLE IF EXISTS `master_kependudukan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_kependudukan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nomorkk` varchar(50) DEFAULT NULL,
  `nik` varchar(50) NOT NULL,
  `namalengkap` varchar(100) NOT NULL,
  `nama_ibu` varchar(100) DEFAULT NULL,
  `al1` varchar(255) DEFAULT NULL,
  `rt` varchar(50) DEFAULT NULL,
  `rw` varchar(50) DEFAULT NULL,
  `kodekec` varchar(50) DEFAULT NULL,
  `kodekel` varchar(50) DEFAULT NULL,
  `nama_kec` varchar(100) DEFAULT NULL,
  `nama_kel` varchar(100) DEFAULT NULL,
  `nama_kab` varchar(100) DEFAULT NULL,
  `nama_prov` varchar(100) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `lhrtempat` varchar(50) DEFAULT NULL,
  `lhrtanggal` varchar(50) DEFAULT NULL,
  `ttl` varchar(50) DEFAULT NULL,
  `umur` varchar(50) DEFAULT NULL,
  `jk` int DEFAULT NULL,
  `jenis` varchar(50) DEFAULT NULL,
  `status` int DEFAULT NULL,
  `sts` varchar(50) DEFAULT NULL COMMENT 'Status Kawin',
  `hub` varchar(50) DEFAULT NULL,
  `agama` int DEFAULT NULL,
  `agm` varchar(50) DEFAULT NULL,
  `pendidikan` varchar(50) DEFAULT NULL,
  `pekerjaan` varchar(50) DEFAULT NULL,
  `klain_fisik` varchar(50) DEFAULT NULL,
  `aktalhr` varchar(50) DEFAULT NULL,
  `aktakawin` varchar(50) DEFAULT NULL,
  `aktacerai` varchar(50) DEFAULT NULL,
  `nocacat` varchar(50) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_kependudukan_createby` (`CreateBy`),
  KEY `master_kependudukan_updateby` (`UpdateBy`),
  KEY `master_kependudukan_nik` (`nik`),
  CONSTRAINT `master_kependudukan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_kependudukan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_loker`
--

DROP TABLE IF EXISTS `master_loker`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_loker` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `No` varchar(255) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `locations_id` int DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `master_loker_createby_idx` (`CreateBy`),
  KEY `master_loker_location_idx` (`locations_id`),
  KEY `master_loker_updateby_idx` (`UpdateBy`),
  CONSTRAINT `master_loker_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_loker_locations` FOREIGN KEY (`locations_id`) REFERENCES `locations` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `master_loker_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_pekerjaan`
--

DROP TABLE IF EXISTS `master_pekerjaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_pekerjaan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Pekerjaan` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_pekerjaan_createby` (`CreateBy`),
  KEY `master_pekerjaan_updateby` (`UpdateBy`),
  CONSTRAINT `master_pekerjaan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_pekerjaan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_pelanggaran_locker`
--

DROP TABLE IF EXISTS `master_pelanggaran_locker`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_pelanggaran_locker` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `jenis_pelanggaran` varchar(50) DEFAULT NULL,
  `denda` decimal(10,0) DEFAULT NULL,
  `deskripsi` text,
  `CreateBy` varchar(100) DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` varchar(100) DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_pendidikan`
--

DROP TABLE IF EXISTS `master_pendidikan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_pendidikan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Nama` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_pendidikan_createby` (`CreateBy`),
  KEY `master_pendidikan_updateby` (`UpdateBy`),
  CONSTRAINT `master_pendidikan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_pendidikan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_program_studi`
--

DROP TABLE IF EXISTS `master_program_studi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_program_studi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_jurusan` int DEFAULT NULL,
  `Nama` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_program_studi_createby` (`CreateBy`),
  KEY `master_program_studi_updateby` (`UpdateBy`),
  KEY `master_program_studi_kii` (`KIILastUploadDate`),
  KEY `master_program_studi_jurusan_idx` (`id_jurusan`),
  CONSTRAINT `master_program_studi_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_program_studi_jurusan` FOREIGN KEY (`id_jurusan`) REFERENCES `master_jurusan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `master_program_studi_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_range_umur`
--

DROP TABLE IF EXISTS `master_range_umur`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_range_umur` (
  `id` int NOT NULL AUTO_INCREMENT,
  `umur1` int NOT NULL,
  `umur2` int NOT NULL,
  `Keterangan` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `NoUrut` int DEFAULT '99',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_range_umur_createby` (`CreateBy`),
  KEY `master_range_umur_updateby` (`UpdateBy`),
  CONSTRAINT `master_range_umur_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_range_umur_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_status_perkawinan`
--

DROP TABLE IF EXISTS `master_status_perkawinan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_status_perkawinan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Nama` varchar(30) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `master_status_perkawinan_createby` (`CreateBy`),
  KEY `master_status_perkawinan_updateby` (`UpdateBy`),
  CONSTRAINT `master_status_perkawinan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `master_status_perkawinan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `master_uang_jaminan`
--

DROP TABLE IF EXISTS `master_uang_jaminan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `master_uang_jaminan` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `No` varchar(255) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `CreateBy` varchar(100) DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` varchar(100) DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `member_fields`
--

DROP TABLE IF EXISTS `member_fields`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `member_fields` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `mandatory` bit(1) DEFAULT b'0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `member_fields_mandatory` (`mandatory`),
  KEY `member_fields_createby` (`CreateBy`),
  KEY `member_fields_updateby` (`UpdateBy`),
  CONSTRAINT `member_fields_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `member_fields_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `member_perpanjangan`
--

DROP TABLE IF EXISTS `member_perpanjangan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `member_perpanjangan` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `Member_id` double DEFAULT NULL,
  `Tanggal` datetime NOT NULL,
  `Biaya` decimal(10,0) DEFAULT '0',
  `IsLunas` bit(1) DEFAULT b'0',
  `Keterangan` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `member_perpanjangan_member` (`Member_id`),
  KEY `member_perpanjangan_createby` (`CreateBy`),
  KEY `member_perpanjangan_updateby` (`UpdateBy`),
  KEY `member_perpanjangan_createdate` (`CreateDate`),
  KEY `member_perpanjangan_tanggal` (`Tanggal`),
  CONSTRAINT `member_perpanjangan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `member_perpanjangan_member` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `member_perpanjangan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=126 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `memberguesses`
--

DROP TABLE IF EXISTS `memberguesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `memberguesses` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `NoAnggota` varchar(50) DEFAULT NULL,
  `Nama` varchar(100) NOT NULL,
  `Status_id` int DEFAULT NULL,
  `MasaBerlaku_id` int DEFAULT NULL,
  `Profesi_id` int DEFAULT NULL,
  `PendidikanTerakhir_id` int DEFAULT NULL,
  `JenisKelamin_id` int DEFAULT NULL,
  `Alamat` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `Deskripsi` varchar(255) DEFAULT NULL,
  `LOCATIONLOANS_ID` int DEFAULT NULL,
  `Location_Id` int DEFAULT NULL,
  `TujuanKunjungan_Id` int DEFAULT NULL,
  `Information` varchar(255) DEFAULT NULL,
  `NoPengunjung` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `memberguesses_locationloans` (`LOCATIONLOANS_ID`),
  KEY `memberguesses_location_id` (`Location_Id`),
  KEY `memberguesses_TujuanKunjungan_Id` (`TujuanKunjungan_Id`),
  KEY `Membergueeses_NoPengunjung` (`NoPengunjung`),
  KEY `memberguesses_status` (`Status_id`),
  KEY `memberguesses_pekerjaan` (`Profesi_id`),
  KEY `memberguesses_pendidikan` (`PendidikanTerakhir_id`),
  KEY `memberguesses_jeniskelamin` (`JenisKelamin_id`),
  KEY `memberguesses_masaberlaku` (`MasaBerlaku_id`),
  KEY `memberguesses_createby` (`CreateBy`),
  KEY `memberguesses_updateby` (`UpdateBy`),
  KEY `memberguesses_nama` (`Nama`),
  KEY `memberguesses_createdate` (`CreateDate`),
  KEY `memberguesses_noanggota` (`NoAnggota`),
  CONSTRAINT `memberguesses_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `memberguesses_jeniskelamin` FOREIGN KEY (`JenisKelamin_id`) REFERENCES `jenis_kelamin` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `memberguesses_location_id` FOREIGN KEY (`Location_Id`) REFERENCES `locations` (`ID`),
  CONSTRAINT `memberguesses_locationloans` FOREIGN KEY (`LOCATIONLOANS_ID`) REFERENCES `location_library` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `memberguesses_masaberlaku` FOREIGN KEY (`MasaBerlaku_id`) REFERENCES `masa_berlaku_anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `memberguesses_pekerjaan` FOREIGN KEY (`Profesi_id`) REFERENCES `master_pekerjaan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `memberguesses_pendidikan` FOREIGN KEY (`PendidikanTerakhir_id`) REFERENCES `master_pendidikan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `memberguesses_status` FOREIGN KEY (`Status_id`) REFERENCES `status_anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `memberguesses_TujuanKunjungan_Id` FOREIGN KEY (`TujuanKunjungan_Id`) REFERENCES `tujuan_kunjungan` (`ID`),
  CONSTRAINT `memberguesses_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=86945 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `memberloanauthorizecategory`
--

DROP TABLE IF EXISTS `memberloanauthorizecategory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `memberloanauthorizecategory` (
  `DataID` bigint NOT NULL AUTO_INCREMENT,
  `Member_id` double NOT NULL,
  `CategoryLoan_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`DataID`),
  KEY `CategoryLoan_id` (`CategoryLoan_id`),
  KEY `Member_id` (`Member_id`),
  KEY `memberloanauthorizecategory_createby` (`CreateBy`),
  KEY `memberloanauthorizecategory_updateby` (`UpdateBy`),
  CONSTRAINT `FKCB16B2E75DD8E7A8` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FKCB16B2E7A5EDFBF6` FOREIGN KEY (`CategoryLoan_id`) REFERENCES `collectioncategorys` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `memberloanauthorizecategory_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `memberloanauthorizecategory_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=45726 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `memberloanauthorizelocation`
--

DROP TABLE IF EXISTS `memberloanauthorizelocation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `memberloanauthorizelocation` (
  `DataID` bigint NOT NULL AUTO_INCREMENT,
  `Member_id` double NOT NULL,
  `LocationLoan_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`DataID`),
  KEY `memberloanauthorizelocation_createby` (`CreateBy`),
  KEY `memberloanauthorizelocation_updateby` (`UpdateBy`),
  KEY `memberloanauthorizelocation_loc_idx` (`LocationLoan_id`),
  KEY `memberloanauthorizelocation_member_idx` (`Member_id`),
  CONSTRAINT `memberloanauthorizelocation_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `memberloanauthorizelocation_loc` FOREIGN KEY (`LocationLoan_id`) REFERENCES `location_library` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `memberloanauthorizelocation_member` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `memberloanauthorizelocation_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19622 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `memberrules`
--

DROP TABLE IF EXISTS `memberrules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `memberrules` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `NameCategory` varchar(50) NOT NULL,
  `Contents` text,
  `isPublish` bit(1) DEFAULT b'1',
  `SortNum` int DEFAULT '0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `memberrules_createby` (`CreateBy`),
  KEY `memberrules_updateby` (`UpdateBy`),
  CONSTRAINT `memberrules_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `memberrules_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `members`
--

DROP TABLE IF EXISTS `members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `members` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `MemberNo` varchar(50) NOT NULL,
  `Fullname` varchar(255) NOT NULL,
  `PlaceOfBirth` varchar(255) DEFAULT NULL,
  `DateOfBirth` datetime DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `AddressNow` varchar(255) DEFAULT NULL,
  `Phone` varchar(100) DEFAULT NULL,
  `InstitutionName` varchar(255) DEFAULT NULL,
  `InstitutionAddress` varchar(255) DEFAULT NULL,
  `InstitutionPhone` varchar(255) DEFAULT NULL,
  `IdentityType_id` int DEFAULT NULL,
  `IdentityNo` varchar(100) DEFAULT NULL,
  `EducationLevel_id` int DEFAULT NULL,
  `Sex_id` int DEFAULT NULL,
  `MaritalStatus_id` int DEFAULT NULL,
  `Job_id` int DEFAULT NULL,
  `RegisterDate` datetime DEFAULT NULL,
  `EndDate` datetime DEFAULT NULL,
  `MotherMaidenName` varchar(100) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `JenisPermohonan_id` int DEFAULT NULL,
  `JenisAnggota_id` int DEFAULT NULL,
  `StatusAnggota_id` int DEFAULT NULL,
  `LoanReturnLateCount` int DEFAULT '0',
  `Branch_id` int DEFAULT NULL,
  `PhotoUrl` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `NoHp` varchar(100) DEFAULT NULL,
  `NamaDarurat` varchar(100) DEFAULT NULL,
  `TelpDarurat` varchar(100) DEFAULT NULL,
  `AlamatDarurat` varchar(255) DEFAULT NULL,
  `StatusHubunganDarurat` varchar(100) DEFAULT NULL,
  `City` varchar(255) DEFAULT NULL,
  `Province` varchar(255) DEFAULT NULL,
  `CityNow` varchar(255) DEFAULT NULL,
  `ProvinceNow` varchar(255) DEFAULT NULL,
  `Kecamatan` varchar(100) DEFAULT NULL,
  `Kelurahan` varchar(100) DEFAULT NULL,
  `RT` varchar(50) DEFAULT NULL,
  `RW` varchar(50) DEFAULT NULL,
  `KecamatanNow` varchar(100) DEFAULT NULL,
  `KelurahanNow` varchar(100) DEFAULT NULL,
  `RTNow` varchar(50) DEFAULT NULL,
  `RWNow` varchar(50) DEFAULT NULL,
  `Kelas_id` int DEFAULT NULL,
  `TahunAjaran` varchar(50) DEFAULT NULL,
  `Agama_id` int DEFAULT NULL,
  `Fakultas_id` int DEFAULT NULL,
  `Jurusan_id` int DEFAULT NULL,
  `ProgramStudi_id` int DEFAULT NULL,
  `JenjangPendidikan_id` int DEFAULT NULL,
  `UnitKerja_id` int DEFAULT NULL,
  `KeteranganLain` varchar(255) DEFAULT NULL,
  `IsLunasBiayaPendaftaran` bit(1) DEFAULT b'0',
  `BiayaPendaftaran` decimal(10,0) DEFAULT '0',
  `TanggalBebasPustaka` datetime DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `Branch_id` (`Branch_id`),
  KEY `MemberNo` (`MemberNo`),
  KEY `member_job` (`Job_id`),
  KEY `member_sex` (`Sex_id`),
  KEY `member_agama` (`Agama_id`),
  KEY `member_unit_kerja` (`UnitKerja_id`),
  KEY `members_status_perkawinan` (`MaritalStatus_id`),
  KEY `members_jenispermohonan` (`JenisPermohonan_id`),
  KEY `members_statusanggota` (`StatusAnggota_id`),
  KEY `members_education` (`EducationLevel_id`),
  KEY `members_jenis_anggota` (`JenisAnggota_id`),
  KEY `members_identitytype` (`IdentityType_id`),
  KEY `members_kelassiswa` (`Kelas_id`),
  KEY `members_fakultas` (`Fakultas_id`),
  KEY `members_jurusan` (`Jurusan_id`),
  KEY `members_createby` (`CreateBy`),
  KEY `members_updateby` (`UpdateBy`),
  KEY `members_dateofbirth` (`DateOfBirth`),
  KEY `members_createdate` (`CreateDate`),
  KEY `members_updatedate` (`UpdateDate`),
  KEY `members_kii` (`KIILastUploadDate`),
  KEY `members_registerdate` (`RegisterDate`),
  KEY `members_programstudi_idx` (`ProgramStudi_id`),
  KEY `members_jenjang_pendidikan` (`JenjangPendidikan_id`),
  CONSTRAINT `FK418999036ADC8006` FOREIGN KEY (`Branch_id`) REFERENCES `branchs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `member_agama` FOREIGN KEY (`Agama_id`) REFERENCES `agama` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `member_job` FOREIGN KEY (`Job_id`) REFERENCES `master_pekerjaan` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `member_sex` FOREIGN KEY (`Sex_id`) REFERENCES `jenis_kelamin` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `member_unit_kerja` FOREIGN KEY (`UnitKerja_id`) REFERENCES `departments` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `members_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `members_education` FOREIGN KEY (`EducationLevel_id`) REFERENCES `master_pendidikan` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `members_fakultas` FOREIGN KEY (`Fakultas_id`) REFERENCES `master_fakultas` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `members_identitytype` FOREIGN KEY (`IdentityType_id`) REFERENCES `master_jenis_identitas` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `members_jenis_anggota` FOREIGN KEY (`JenisAnggota_id`) REFERENCES `jenis_anggota` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `members_jenispermohonan` FOREIGN KEY (`JenisPermohonan_id`) REFERENCES `jenis_permohonan` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `members_jenjang_pendidikan` FOREIGN KEY (`JenjangPendidikan_id`) REFERENCES `master_jenjang_pendidikan` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `members_jurusan` FOREIGN KEY (`Jurusan_id`) REFERENCES `master_jurusan` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `members_kelassiswa` FOREIGN KEY (`Kelas_id`) REFERENCES `kelas_siswa` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `members_programstudi` FOREIGN KEY (`ProgramStudi_id`) REFERENCES `master_program_studi` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `members_status_perkawinan` FOREIGN KEY (`MaritalStatus_id`) REFERENCES `master_status_perkawinan` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `members_statusanggota` FOREIGN KEY (`StatusAnggota_id`) REFERENCES `status_anggota` (`id`) ON UPDATE CASCADE,
  CONSTRAINT `members_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11769 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `members_form`
--

DROP TABLE IF EXISTS `members_form`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `members_form` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Member_Field_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `Jenis_Perpustakaan_id` int DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `members_form_field` (`Member_Field_id`),
  KEY `members_form_perpus` (`Jenis_Perpustakaan_id`),
  KEY `members_form_createby` (`CreateBy`),
  KEY `members_form_updateby` (`UpdateBy`),
  CONSTRAINT `members_form_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `members_form_field` FOREIGN KEY (`Member_Field_id`) REFERENCES `member_fields` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_form_perpus` FOREIGN KEY (`Jenis_Perpustakaan_id`) REFERENCES `jenis_perpustakaan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_form_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1193 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `members_form_list`
--

DROP TABLE IF EXISTS `members_form_list`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `members_form_list` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Member_Field_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `Jenis_Perpustakaan_id` int DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `members_form_list_field` (`Member_Field_id`),
  KEY `members_form_list_perpus` (`Jenis_Perpustakaan_id`),
  KEY `members_form_list_createby` (`CreateBy`),
  KEY `members_form_list_updateby` (`UpdateBy`),
  CONSTRAINT `members_form_list_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `members_form_list_field` FOREIGN KEY (`Member_Field_id`) REFERENCES `member_fields` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_form_list_perpus` FOREIGN KEY (`Jenis_Perpustakaan_id`) REFERENCES `jenis_perpustakaan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_form_list_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=195 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `members_info_form`
--

DROP TABLE IF EXISTS `members_info_form`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `members_info_form` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Member_Field_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `Jenis_Perpustakaan_id` int DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `members_info_form_field` (`Member_Field_id`),
  KEY `members_info_form_perpus` (`Jenis_Perpustakaan_id`),
  KEY `members_info_form_createby` (`CreateBy`),
  KEY `members_info_form_updateby` (`UpdateBy`),
  CONSTRAINT `members_info_form_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `members_info_form_field` FOREIGN KEY (`Member_Field_id`) REFERENCES `member_fields` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_info_form_perpus` FOREIGN KEY (`Jenis_Perpustakaan_id`) REFERENCES `jenis_perpustakaan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_info_form_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=107 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `members_loan_form`
--

DROP TABLE IF EXISTS `members_loan_form`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `members_loan_form` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Member_Field_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `Jenis_Perpustakaan_id` int DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `members_loan_form_field` (`Member_Field_id`),
  KEY `members_loan_form_perpus` (`Jenis_Perpustakaan_id`),
  KEY `members_loan_form_createby` (`CreateBy`),
  KEY `members_loan_form_updateby` (`UpdateBy`),
  CONSTRAINT `members_loan_form_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `members_loan_form_field` FOREIGN KEY (`Member_Field_id`) REFERENCES `member_fields` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_loan_form_perpus` FOREIGN KEY (`Jenis_Perpustakaan_id`) REFERENCES `jenis_perpustakaan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_loan_form_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=94 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `members_loanreturn_form`
--

DROP TABLE IF EXISTS `members_loanreturn_form`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `members_loanreturn_form` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Member_Field_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `Jenis_Perpustakaan_id` int DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `members_loanreturn_form_field` (`Member_Field_id`),
  KEY `members_loanreturn_form_perpus` (`Jenis_Perpustakaan_id`),
  KEY `members_loanreturn_form_createby` (`CreateBy`),
  KEY `members_loanreturn_form_updateby` (`UpdateBy`),
  CONSTRAINT `members_loanreturn_form_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `members_loanreturn_form_field` FOREIGN KEY (`Member_Field_id`) REFERENCES `member_fields` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_loanreturn_form_perpus` FOREIGN KEY (`Jenis_Perpustakaan_id`) REFERENCES `jenis_perpustakaan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_loanreturn_form_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `members_online_form`
--

DROP TABLE IF EXISTS `members_online_form`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `members_online_form` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Member_Field_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `Jenis_Perpustakaan_id` int DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `members_online_form_field` (`Member_Field_id`),
  KEY `members_online_form_perpus` (`Jenis_Perpustakaan_id`),
  KEY `members_online_form_createby` (`CreateBy`),
  KEY `members_online_form_updateby` (`UpdateBy`),
  CONSTRAINT `members_online_form_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `members_online_form_field` FOREIGN KEY (`Member_Field_id`) REFERENCES `member_fields` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_online_form_perpus` FOREIGN KEY (`Jenis_Perpustakaan_id`) REFERENCES `jenis_perpustakaan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_online_form_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=558 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `members_online_form_edit`
--

DROP TABLE IF EXISTS `members_online_form_edit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `members_online_form_edit` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Member_Field_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `Jenis_Perpustakaan_id` int DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `members_online_form_edit_field` (`Member_Field_id`),
  KEY `members_online_form_edit_perpus` (`Jenis_Perpustakaan_id`),
  KEY `members_online_form_edit_createby` (`CreateBy`),
  KEY `members_online_form_edit_updateby` (`UpdateBy`),
  CONSTRAINT `members_online_form_edit_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `members_online_form_edit_field` FOREIGN KEY (`Member_Field_id`) REFERENCES `member_fields` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_online_form_edit_perpus` FOREIGN KEY (`Jenis_Perpustakaan_id`) REFERENCES `jenis_perpustakaan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `members_online_form_edit_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=94 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `membersonline`
--

DROP TABLE IF EXISTS `membersonline`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `membersonline` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `NoAnggota` varchar(50) DEFAULT NULL,
  `NickName` varchar(100) DEFAULT NULL,
  `Password` varchar(100) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `BranchId` int DEFAULT NULL,
  `LocationLoanId` int DEFAULT NULL,
  `Status` varchar(100) DEFAULT NULL,
  `Activation_Code` varchar(100) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `auth_key` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `BranchId` (`BranchId`),
  KEY `LocationLoanId` (`LocationLoanId`),
  KEY `NoAnggota` (`NoAnggota`),
  KEY `membersonline_createby` (`CreateBy`),
  KEY `membersonline_updateby` (`UpdateBy`),
  CONSTRAINT `FK_branch` FOREIGN KEY (`BranchId`) REFERENCES `branchs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_locationloan` FOREIGN KEY (`LocationLoanId`) REFERENCES `location_library` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `membersonline_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `membersonline_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=764 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `menu`
--

DROP TABLE IF EXISTS `menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(128) NOT NULL,
  `parent` int DEFAULT NULL,
  `route` varchar(256) DEFAULT NULL,
  `order` int DEFAULT NULL,
  `data` text,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parent` (`parent`),
  KEY `menu_createby` (`CreateBy`),
  KEY `menu_updateby` (`UpdateBy`),
  CONSTRAINT `menu_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`parent`) REFERENCES `menu` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `menu_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=236 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `migration`
--

DROP TABLE IF EXISTS `migration`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migration` (
  `version` varchar(180) NOT NULL,
  `apply_time` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  PRIMARY KEY (`version`),
  KEY `migration_createby` (`CreateBy`),
  KEY `migration_updateby` (`UpdateBy`),
  CONSTRAINT `migration_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `migration_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `modelhistory`
--

DROP TABLE IF EXISTS `modelhistory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `modelhistory` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `date` datetime NOT NULL,
  `table` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `field_name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `field_id` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `old_value` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `new_value` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `type` smallint NOT NULL,
  `user_id` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-table` (`table`),
  KEY `idx-field_name` (`field_name`),
  KEY `idx-type` (`type`),
  KEY `idx-user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2335560 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `modules`
--

DROP TABLE IF EXISTS `modules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `modules` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) NOT NULL,
  `URL` varchar(255) DEFAULT NULL,
  `SortNo` int DEFAULT '0',
  `IsPublish` bit(1) DEFAULT b'1',
  `ClassName` varchar(50) DEFAULT NULL,
  `IsHeader` bit(1) DEFAULT b'0',
  `ModuleLevel` int DEFAULT NULL,
  `Application_id` int NOT NULL,
  `ParentID` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `Application_id` (`Application_id`),
  KEY `ParentID` (`ParentID`),
  KEY `modules_url` (`URL`),
  KEY `modules_IsPublish` (`IsPublish`),
  KEY `modules_name` (`Name`),
  KEY `modules_isheader` (`IsHeader`),
  KEY `modules_classname` (`ClassName`),
  KEY `modules_sortno` (`SortNo`),
  KEY `modules_moduleslevel` (`ModuleLevel`),
  KEY `modules_createby` (`CreateBy`),
  KEY `modules_updateby` (`UpdateBy`),
  CONSTRAINT `FK578D5FF54CBDA5AE` FOREIGN KEY (`Application_id`) REFERENCES `applications` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK578D5FF550C48F63` FOREIGN KEY (`ParentID`) REFERENCES `modules` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `modules_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `modules_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=357 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `notif_sms_gateway`
--

DROP TABLE IF EXISTS `notif_sms_gateway`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notif_sms_gateway` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `member_id` int NOT NULL,
  `number_HP` int NOT NULL,
  `collectionloanitem_id` int DEFAULT NULL,
  `send_message_text` text,
  `criteria_message` varchar(20) DEFAULT NULL,
  `send_date` datetime DEFAULT NULL,
  `send_status` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `notif_sms_gateway_hist`
--

DROP TABLE IF EXISTS `notif_sms_gateway_hist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notif_sms_gateway_hist` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `member_id` int NOT NULL,
  `number_HP` int NOT NULL,
  `collectionloanitem_id` int DEFAULT NULL,
  `send_message_text` text,
  `criteria_message` varchar(20) DEFAULT NULL,
  `send_date` datetime DEFAULT NULL,
  `send_status` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `opac_counter`
--

DROP TABLE IF EXISTS `opac_counter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `opac_counter` (
  `hit_id` int NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(30) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `region_name` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `lat` varchar(100) DEFAULT NULL,
  `long` varchar(100) DEFAULT NULL,
  `create_at` datetime DEFAULT NULL,
  `update_at` datetime DEFAULT NULL,
  PRIMARY KEY (`hit_id`)
) ENGINE=MyISAM AUTO_INCREMENT=353 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `opacfields`
--

DROP TABLE IF EXISTS `opacfields`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `opacfields` (
  `ID` decimal(10,0) NOT NULL,
  `TAG` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `NAME` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `Column4` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `Column5` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `Column6` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `Column7` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `Column8` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `Column9` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `Column10` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `Column11` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `Column12` varchar(255) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `opacfields_createby` (`CreateBy`),
  KEY `opacfields_updateby` (`UpdateBy`),
  CONSTRAINT `opacfields_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `opacfields_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `opaclogs`
--

DROP TABLE IF EXISTS `opaclogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `opaclogs` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `User_id` varchar(50) DEFAULT NULL,
  `ip` varchar(15) DEFAULT NULL,
  `jenis_pencarian` text,
  `keyword` text,
  `jenis_bahan` varchar(50) DEFAULT NULL,
  `waktu` datetime DEFAULT NULL,
  `url` text,
  `isLKD` tinyint DEFAULT '0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `Target_Pembaca` varchar(50) DEFAULT NULL,
  `Bahasa` varchar(50) DEFAULT NULL,
  `Bentuk_Karya` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `opaclogs_userid` (`User_id`),
  KEY `opaclogs_createby_idx` (`CreateBy`),
  KEY `opaclogs_updateby_idx` (`UpdateBy`),
  CONSTRAINT `opaclogs_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`),
  CONSTRAINT `opaclogs_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`),
  CONSTRAINT `opaclogs_userid` FOREIGN KEY (`User_id`) REFERENCES `members` (`MemberNo`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=32240790 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `opaclogs_keyword`
--

DROP TABLE IF EXISTS `opaclogs_keyword`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `opaclogs_keyword` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `OpaclogsId` int NOT NULL,
  `Field` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci DEFAULT NULL,
  `Keyword` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
  PRIMARY KEY (`Id`),
  KEY `opaclogs_keyword_field_idx` (`Field`),
  KEY `opaclogs_keyword_opaclogsid_idx` (`OpaclogsId`),
  KEY `opaclogs_keyword_keyword_idx` (`Keyword`(240)),
  CONSTRAINT `opaclogs_keyword_opaclogsid` FOREIGN KEY (`OpaclogsId`) REFERENCES `opaclogs` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=41227753 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `outbox`
--

DROP TABLE IF EXISTS `outbox`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `outbox` (
  `UpdatedInDB` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `InsertIntoDB` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `SendingDateTime` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `SendBefore` time NOT NULL DEFAULT '23:59:59',
  `SendAfter` time NOT NULL DEFAULT '00:00:00',
  `Text` text,
  `DestinationNumber` varchar(20) NOT NULL DEFAULT '',
  `Coding` enum('Default_No_Compression','Unicode_No_Compression','8bit','Default_Compression','Unicode_Compression') NOT NULL DEFAULT 'Default_No_Compression',
  `UDH` text,
  `Class` int DEFAULT '-1',
  `TextDecoded` text NOT NULL,
  `ID` int unsigned NOT NULL AUTO_INCREMENT,
  `MultiPart` enum('false','true') DEFAULT 'false',
  `RelativeValidity` int DEFAULT '-1',
  `SenderID` varchar(255) DEFAULT NULL,
  `SendingTimeOut` timestamp NULL DEFAULT '0000-00-00 00:00:00',
  `DeliveryReport` enum('default','yes','no') DEFAULT 'default',
  `CreatorID` text NOT NULL,
  PRIMARY KEY (`ID`),
  KEY `outbox_date` (`SendingDateTime`,`SendingTimeOut`),
  KEY `outbox_sender` (`SenderID`)
) ENGINE=MyISAM AUTO_INCREMENT=8584 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb3 */ ;
/*!50003 SET character_set_results = utf8mb3 */ ;
/*!50003 SET collation_connection  = utf8mb3_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `outbox_timestamp` BEFORE INSERT ON `outbox` FOR EACH ROW BEGIN
    IF NEW.InsertIntoDB = '0000-00-00 00:00:00' THEN
        SET NEW.InsertIntoDB = CURRENT_TIMESTAMP();
    END IF;
    IF NEW.SendingDateTime = '0000-00-00 00:00:00' THEN
        SET NEW.SendingDateTime = CURRENT_TIMESTAMP();
    END IF;
    IF NEW.SendingTimeOut = '0000-00-00 00:00:00' THEN
        SET NEW.SendingTimeOut = CURRENT_TIMESTAMP();
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `outbox_multipart`
--

DROP TABLE IF EXISTS `outbox_multipart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `outbox_multipart` (
  `Text` text,
  `Coding` enum('Default_No_Compression','Unicode_No_Compression','8bit','Default_Compression','Unicode_Compression') NOT NULL DEFAULT 'Default_No_Compression',
  `UDH` text,
  `Class` int DEFAULT '-1',
  `TextDecoded` text,
  `ID` int unsigned NOT NULL DEFAULT '0',
  `SequencePosition` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`ID`,`SequencePosition`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `partners`
--

DROP TABLE IF EXISTS `partners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `partners` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Phone` varchar(100) DEFAULT NULL,
  `Fax` varchar(100) DEFAULT NULL,
  `Province` varchar(255) DEFAULT NULL,
  `City` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `Partners_Name` (`Name`),
  KEY `partners_createby` (`CreateBy`),
  KEY `partners_updateby` (`UpdateBy`),
  KEY `partners_kii` (`KIILastUploadDate`),
  KEY `partners_createdate` (`CreateDate`),
  KEY `partners_updatedate` (`UpdateDate`),
  CONSTRAINT `partners_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `partners_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1107 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pbk`
--

DROP TABLE IF EXISTS `pbk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pbk` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `GroupID` int NOT NULL DEFAULT '-1',
  `Name` text NOT NULL,
  `Number` text NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pbk_groups`
--

DROP TABLE IF EXISTS `pbk_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pbk_groups` (
  `Name` text NOT NULL,
  `ID` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`ID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pelanggaran`
--

DROP TABLE IF EXISTS `pelanggaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pelanggaran` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `CollectionLoan_id` varchar(255) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `CollectionLoanItem_id` double DEFAULT NULL,
  `JenisPelanggaran_id` int DEFAULT NULL,
  `JenisDenda_id` int DEFAULT NULL,
  `JumlahDenda` decimal(10,0) DEFAULT '0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `JumlahSuspend` int DEFAULT '0',
  `Paid` bit(1) DEFAULT b'0',
  `Member_id` double DEFAULT NULL,
  `Collection_id` double DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `Pelanggaran_JumlahDenda` (`JumlahDenda`),
  KEY `pelanggaran_cli` (`CollectionLoanItem_id`),
  KEY `Pelanggaran_JenisPelanggaran` (`JenisPelanggaran_id`),
  KEY `Pelanggaran_JenisDenda` (`JenisDenda_id`),
  KEY `pelanggaran_createby` (`CreateBy`),
  KEY `pelanggaran_updateby` (`UpdateBy`),
  KEY `pelanggaran_collectionloan` (`CollectionLoan_id`),
  KEY `pelanggaran_member` (`Member_id`),
  KEY `pelanggaran_collection` (`Collection_id`),
  CONSTRAINT `pelanggaran_cli` FOREIGN KEY (`CollectionLoanItem_id`) REFERENCES `collectionloanitems` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pelanggaran_collection` FOREIGN KEY (`Collection_id`) REFERENCES `collections` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pelanggaran_collectionloan` FOREIGN KEY (`CollectionLoan_id`) REFERENCES `collectionloans` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pelanggaran_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `pelanggaran_jenisdenda` FOREIGN KEY (`JenisDenda_id`) REFERENCES `jenis_denda` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pelanggaran_jenispelanggaran` FOREIGN KEY (`JenisPelanggaran_id`) REFERENCES `jenis_pelanggaran` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pelanggaran_member` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `pelanggaran_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2316 DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `penduduk`
--

DROP TABLE IF EXISTS `penduduk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `penduduk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Nik` varchar(16) DEFAULT NULL,
  `Nama` varchar(255) DEFAULT NULL,
  `Tempat_Lahir` varchar(100) DEFAULT NULL,
  `Provinsi` varchar(50) DEFAULT NULL,
  `Kabupaten_Kota` varchar(100) DEFAULT NULL,
  `Kecamatan` varchar(100) DEFAULT NULL,
  `Kelurahan_desa` varchar(100) DEFAULT NULL,
  `TPS` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pengiriman`
--

DROP TABLE IF EXISTS `pengiriman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengiriman` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `JudulKiriman` text NOT NULL,
  `PenanggungJawab` varchar(100) NOT NULL,
  `NipPenanggungJawab` varchar(50) DEFAULT NULL,
  `FromDate` date DEFAULT NULL,
  `ToDate` date DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `pengiriman_createby` (`CreateBy`),
  KEY `pengiriman_updateby` (`UpdateBy`),
  CONSTRAINT `pengiriman_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `pengiriman_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pengiriman_koleksi`
--

DROP TABLE IF EXISTS `pengiriman_koleksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengiriman_koleksi` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Collection_id` double DEFAULT NULL,
  `BIBID` varchar(50) DEFAULT NULL,
  `JUDUL` varchar(4000) DEFAULT NULL,
  `TAHUNTERBIT` varchar(20) DEFAULT NULL,
  `CALLNUMBER` varchar(255) DEFAULT NULL,
  `NOBARCODE` varchar(100) DEFAULT NULL,
  `NOINDUK` varchar(255) DEFAULT NULL,
  `QUANTITY` int DEFAULT NULL,
  `TANGGALKIRIM` date DEFAULT NULL,
  `PengirimanID` int DEFAULT NULL,
  `IsCheck` bit(1) NOT NULL DEFAULT b'0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(50) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `pengirimankoleksi_createby` (`CreateBy`),
  KEY `pengirimankoleksi_updateby` (`UpdateBy`),
  KEY `pengiriman_cetak_id` (`PengirimanID`),
  KEY `pengirimankoleksi_collectionid` (`Collection_id`),
  CONSTRAINT `pengiriman_cetak_id` FOREIGN KEY (`PengirimanID`) REFERENCES `pengiriman` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `pengirimankoleksi_collectionid` FOREIGN KEY (`Collection_id`) REFERENCES `collections` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `pengirimankoleksi_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `pengirimankoleksi_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `peraturan_peminjaman_hari`
--

DROP TABLE IF EXISTS `peraturan_peminjaman_hari`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `peraturan_peminjaman_hari` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `DayIndex` int DEFAULT '0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `MaxPinjamKoleksi` int DEFAULT '0',
  `MaxLoanDays` int DEFAULT '0',
  `DendaType` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Konstan',
  `DendaTenorJumlah` double DEFAULT '0',
  `DendaTenorSatuan` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Hari',
  `DendaPerTenor` decimal(10,0) DEFAULT NULL,
  `DendaTenorMultiply` int DEFAULT NULL,
  `SuspendMember` bit(1) DEFAULT b'0',
  `WarningLoanDueDay` int DEFAULT '0',
  `SuspendType` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Konstan',
  `SuspendTenorJumlah` double DEFAULT '0',
  `SuspendTenorSatuan` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Hari',
  `DaySuspend` int DEFAULT '0',
  `SuspendTenorMultiply` int DEFAULT '1',
  `DayPerpanjang` int DEFAULT '0',
  `CountPerpanjang` int DEFAULT '0',
  PRIMARY KEY (`ID`),
  KEY `pp_hari_createby` (`CreateBy`),
  KEY `pp_hari_updateby` (`UpdateBy`),
  KEY `pp_hari_createdate` (`CreateDate`),
  KEY `pp_hari_updatedate` (`UpdateDate`),
  CONSTRAINT `pp_hari_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `pp_hari_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `peraturan_peminjaman_tanggal`
--

DROP TABLE IF EXISTS `peraturan_peminjaman_tanggal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `peraturan_peminjaman_tanggal` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `TanggalAwal` datetime DEFAULT NULL,
  `TanggalAkhir` datetime DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `MaxPinjamKoleksi` int DEFAULT '0',
  `MaxLoanDays` int DEFAULT '0',
  `DendaType` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Konstan',
  `DendaTenorJumlah` double DEFAULT '0',
  `DendaTenorSatuan` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Hari',
  `DendaPerTenor` decimal(10,0) DEFAULT NULL,
  `DendaTenorMultiply` int DEFAULT NULL,
  `SuspendMember` bit(1) DEFAULT b'0',
  `WarningLoanDueDay` int DEFAULT '0',
  `SuspendType` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Konstan',
  `SuspendTenorJumlah` double DEFAULT '0',
  `SuspendTenorSatuan` varchar(45) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT 'Hari',
  `DaySuspend` int DEFAULT '0',
  `SuspendTenorMultiply` int DEFAULT '1',
  `DayPerpanjang` int DEFAULT '0',
  `CountPerpanjang` int DEFAULT '0',
  PRIMARY KEY (`ID`),
  KEY `pp_tanggal_createby` (`CreateBy`),
  KEY `pp_tanggal_updateby` (`UpdateBy`),
  KEY `pp_tanggal_createdate` (`CreateDate`),
  KEY `pp_tanggal_updatedate` (`UpdateDate`),
  KEY `pp_tanggalawal` (`TanggalAwal`),
  KEY `pp_tanggalakhir` (`TanggalAkhir`),
  CONSTRAINT `pp_tanggal_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `pp_tanggal_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `phones`
--

DROP TABLE IF EXISTS `phones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `phones` (
  `ID` text NOT NULL,
  `UpdatedInDB` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `InsertIntoDB` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `TimeOut` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `Send` enum('yes','no') NOT NULL DEFAULT 'no',
  `Receive` enum('yes','no') NOT NULL DEFAULT 'no',
  `IMEI` varchar(35) NOT NULL,
  `Client` text NOT NULL,
  `Battery` int NOT NULL DEFAULT '-1',
  `Signal` int NOT NULL DEFAULT '-1',
  `Sent` int NOT NULL DEFAULT '0',
  `Received` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`IMEI`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb3 */ ;
/*!50003 SET character_set_results = utf8mb3 */ ;
/*!50003 SET collation_connection  = utf8mb3_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `phones_timestamp` BEFORE INSERT ON `phones` FOR EACH ROW BEGIN
    IF NEW.InsertIntoDB = '0000-00-00 00:00:00' THEN
        SET NEW.InsertIntoDB = CURRENT_TIMESTAMP();
    END IF;
    IF NEW.TimeOut = '0000-00-00 00:00:00' THEN
        SET NEW.TimeOut = CURRENT_TIMESTAMP();
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `propinsi`
--

DROP TABLE IF EXISTS `propinsi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `propinsi` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `NamaPropinsi` varchar(50) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `propinsi_nama` (`NamaPropinsi`),
  KEY `propinsi_createby` (`CreateBy`),
  KEY `propinsi_updateby` (`UpdateBy`),
  CONSTRAINT `propinsi_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `propinsi_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `publishers`
--

DROP TABLE IF EXISTS `publishers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `publishers` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `publishers_createby` (`CreateBy`),
  KEY `publishers_updateby` (`UpdateBy`),
  CONSTRAINT `publishers_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `publishers_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `quarantined_auth_data`
--

DROP TABLE IF EXISTS `quarantined_auth_data`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quarantined_auth_data` (
  `ID` int NOT NULL,
  `Auth_Header_ID` int NOT NULL,
  `Tag` varchar(3) NOT NULL,
  `Indicator1` char(1) DEFAULT NULL,
  `Indicator2` char(1) DEFAULT NULL,
  `Value` text,
  `DataItem` text,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `quarantined_auth_data_auth_header` (`Auth_Header_ID`),
  KEY `quarantined_auth_data_ID` (`ID`),
  KEY `quarantined_auth_data_createby` (`CreateBy`),
  KEY `quarantined_auth_data_updateby` (`UpdateBy`),
  CONSTRAINT `quarantined_auth_data_auth_header` FOREIGN KEY (`Auth_Header_ID`) REFERENCES `quarantined_auth_header` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `quarantined_auth_data_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `quarantined_auth_data_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `quarantined_auth_header`
--

DROP TABLE IF EXISTS `quarantined_auth_header`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quarantined_auth_header` (
  `ID` int NOT NULL,
  `Worksheet_id` int DEFAULT NULL,
  `Auth_ID` varchar(20) DEFAULT NULL,
  `MARC_LOC` text,
  `ISTILAH_DIGUNAKAN` text,
  `ISTILAH_TDK_DIGUNAKAN` text,
  `ISTILAH_TERKAIT` text,
  `TANGGALPEMBAHASAN` varchar(45) DEFAULT NULL,
  `QUARANTINEDBY` int DEFAULT NULL,
  `QUARANTINEDDATE` datetime DEFAULT NULL,
  `QUARANTINEDTERMINAL` varchar(100) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `quarantined_auth_header_ID` (`ID`),
  KEY `quarantined_auth_header_createby` (`CreateBy`),
  KEY `quarantined_auth_header_updateby` (`UpdateBy`),
  CONSTRAINT `quarantined_auth_header_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `quarantined_auth_header_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `quarantined_catalog_ruas`
--

DROP TABLE IF EXISTS `quarantined_catalog_ruas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quarantined_catalog_ruas` (
  `ID` double NOT NULL,
  `CatalogId` double NOT NULL,
  `Tag` varchar(3) NOT NULL,
  `Indicator1` char(1) DEFAULT NULL,
  `Indicator2` char(1) DEFAULT NULL,
  `Value` text,
  `Sequence` int DEFAULT '0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `quarantined_catalog_ruas_catalogs` (`CatalogId`),
  KEY `quarantined_catalog_ruas_ID` (`ID`),
  KEY `quarantined_catalog_ruas_createby` (`CreateBy`),
  KEY `quarantined_catalog_ruas_updateby` (`UpdateBy`),
  CONSTRAINT `quarantined_catalog_ruas_catalogs` FOREIGN KEY (`CatalogId`) REFERENCES `quarantined_catalogs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `quarantined_catalog_ruas_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `quarantined_catalog_ruas_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `quarantined_catalog_subruas`
--

DROP TABLE IF EXISTS `quarantined_catalog_subruas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quarantined_catalog_subruas` (
  `ID` double NOT NULL,
  `RuasID` double NOT NULL,
  `SubRuas` varchar(10) DEFAULT NULL,
  `Value` text,
  `Sequence` int NOT NULL DEFAULT '0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `quarantined_catalog_subruas_ruas` (`RuasID`),
  KEY `quarantined_catalog_subruas_createby` (`CreateBy`),
  KEY `quarantined_catalog_subruas_updateby` (`UpdateBy`),
  CONSTRAINT `quarantined_catalog_subruas_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `quarantined_catalog_subruas_ruas` FOREIGN KEY (`RuasID`) REFERENCES `quarantined_catalog_ruas` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `quarantined_catalog_subruas_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `quarantined_catalogs`
--

DROP TABLE IF EXISTS `quarantined_catalogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quarantined_catalogs` (
  `ID` double NOT NULL,
  `ControlNumber` varchar(50) NOT NULL,
  `BIBID` varchar(50) NOT NULL,
  `Title` varchar(700) NOT NULL,
  `Author` varchar(700) DEFAULT NULL,
  `Edition` varchar(255) DEFAULT NULL,
  `Publisher` varchar(255) DEFAULT NULL,
  `PublishLocation` varchar(255) DEFAULT NULL,
  `PublishYear` varchar(255) DEFAULT NULL,
  `Publikasi` varchar(700) DEFAULT NULL,
  `Subject` varchar(700) DEFAULT NULL,
  `PhysicalDescription` varchar(255) DEFAULT NULL,
  `ISBN` varchar(700) DEFAULT NULL,
  `CallNumber` varchar(700) DEFAULT NULL,
  `Note` text,
  `Languages` varchar(255) DEFAULT NULL,
  `DeweyNo` varchar(255) DEFAULT NULL,
  `ApproveDateOPAC` datetime DEFAULT NULL,
  `IsOPAC` tinyint DEFAULT '0',
  `IsBNI` bit(1) DEFAULT b'0',
  `IsKIN` bit(1) DEFAULT b'0',
  `IsRDA` bit(1) DEFAULT b'0',
  `CoverURL` varchar(255) DEFAULT NULL,
  `Branch_id` int DEFAULT NULL,
  `Worksheet_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `MARC_LOC` text,
  `PRESERVASI_ID` varchar(20) DEFAULT NULL,
  `QUARANTINEDBY` int DEFAULT NULL,
  `QUARANTINEDDATE` datetime DEFAULT NULL,
  `QUARANTINEDTERMINAL` varchar(100) DEFAULT NULL,
  `Member_id` double DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `quarantined_catalogs_ID` (`ID`),
  KEY `quarantined_catalogs_createby` (`CreateBy`),
  KEY `quarantined_catalogs_updateby` (`UpdateBy`),
  KEY `quarantined_catalogs_member_idx` (`Member_id`),
  KEY `quarantined_catalogs_qby_idx` (`QUARANTINEDBY`),
  CONSTRAINT `quarantined_catalogs_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `quarantined_catalogs_member` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `quarantined_catalogs_qby` FOREIGN KEY (`QUARANTINEDBY`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `quarantined_catalogs_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `quarantined_collections`
--

DROP TABLE IF EXISTS `quarantined_collections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quarantined_collections` (
  `ID` double NOT NULL,
  `NomorBarcode` varchar(50) DEFAULT NULL,
  `NoInduk` varchar(50) DEFAULT NULL,
  `Currency` varchar(30) DEFAULT NULL,
  `RFID` varchar(50) DEFAULT NULL,
  `Price` decimal(10,0) DEFAULT NULL,
  `PriceType` varchar(45) DEFAULT NULL,
  `TanggalPengadaan` datetime DEFAULT NULL,
  `CallNumber` varchar(255) DEFAULT NULL,
  `Branch_id` int DEFAULT NULL,
  `Catalog_id` double DEFAULT NULL,
  `Partner_id` int DEFAULT NULL,
  `Location_id` int DEFAULT NULL,
  `Rule_id` int DEFAULT NULL,
  `Category_id` int DEFAULT NULL,
  `Media_id` int DEFAULT NULL,
  `Source_id` int DEFAULT NULL,
  `Status_id` int DEFAULT '9',
  `Location_Library_id` int DEFAULT NULL,
  `Keterangan_Sumber` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `IsVerified` bit(1) DEFAULT b'0',
  `QUARANTINEDBY` int DEFAULT NULL,
  `QUARANTINEDDATE` date DEFAULT NULL,
  `QUARANTINEDTERMINAL` varchar(100) DEFAULT NULL,
  `ISREFERENSI` bit(1) DEFAULT b'0',
  `EDISISERIAL` varchar(255) DEFAULT NULL,
  `NOJILID` int DEFAULT NULL,
  `TANGGAL_TERBIT_EDISI_SERIAL` date DEFAULT NULL,
  `BAHAN_SERTAAN` varchar(255) DEFAULT NULL,
  `KETERANGAN_LAIN` varchar(255) DEFAULT NULL,
  `TGLENTRYJILID` date DEFAULT NULL,
  `IDJILID` varchar(20) DEFAULT NULL,
  `NOMORPANGGILJILID` varchar(100) DEFAULT NULL,
  `ISOPAC` tinyint DEFAULT '1',
  `JILIDCREATEBY` int DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  `BookingMemberID` varchar(50) DEFAULT NULL,
  `BookingExpiredDate` date DEFAULT NULL,
  `IsDeposit` int DEFAULT NULL,
  `NomorDeposit` varchar(21) DEFAULT NULL,
  `ThnTerbitDeposit` int DEFAULT NULL,
  `deposit_ws_ID` int DEFAULT NULL,
  `deposit_kode_wilayah_ID` int DEFAULT NULL,
  `Nomor_Regis` varchar(11) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `quarantined_collections_ID` (`ID`),
  KEY `quarantined_collections_createby` (`CreateBy`),
  KEY `quarantined_collections_updateby` (`UpdateBy`),
  KEY `quarantined_collections_qby_idx` (`QUARANTINEDBY`),
  CONSTRAINT `quarantined_collections_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `quarantined_collections_qby` FOREIGN KEY (`QUARANTINEDBY`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `quarantined_collections_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `quarantined_pengiriman`
--

DROP TABLE IF EXISTS `quarantined_pengiriman`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quarantined_pengiriman` (
  `ID` int unsigned NOT NULL,
  `TanggalKirim` date NOT NULL,
  `Collection_ID` double NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `quarantined_pengiriman_ID` (`ID`),
  KEY `quarantined_pengiriman_createby` (`CreateBy`),
  KEY `quarantined_pengiriman_updateby` (`UpdateBy`),
  CONSTRAINT `quarantined_pengiriman_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `quarantined_pengiriman_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `readinlocation`
--

DROP TABLE IF EXISTS `readinlocation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `readinlocation` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `MemberNo` varchar(50) DEFAULT NULL,
  `Nama` varchar(100) NOT NULL,
  `Status` varchar(50) DEFAULT NULL,
  `Profesi` varchar(50) DEFAULT NULL,
  `Pendidikan` varchar(50) DEFAULT NULL,
  `JenisKelamin` varchar(50) DEFAULT NULL,
  `Alamat` varchar(255) DEFAULT NULL,
  `TypeIdCard` varchar(50) DEFAULT NULL,
  `NoIdCard` varchar(50) DEFAULT NULL,
  `NoBarcode` varchar(50) DEFAULT NULL,
  `Title` text NOT NULL,
  `Author` text,
  `Publisher` varchar(255) DEFAULT NULL,
  `ControlNumber` varchar(50) DEFAULT NULL,
  `LocationId` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `readinlocation_location` (`LocationId`),
  KEY `readinlocation_createby` (`CreateBy`),
  KEY `readinlocation_updateby` (`UpdateBy`),
  CONSTRAINT `readinlocation_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `readinlocation_location` FOREIGN KEY (`LocationId`) REFERENCES `locations` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `readinlocation_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `refferenceitems`
--

DROP TABLE IF EXISTS `refferenceitems`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `refferenceitems` (
  `RefferenceItemsID` int NOT NULL AUTO_INCREMENT,
  `Refference_id` int NOT NULL,
  `Code` varchar(10) DEFAULT NULL,
  `Name` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`RefferenceItemsID`),
  KEY `Refference_id` (`Refference_id`),
  KEY `refferenceitems_code` (`Code`),
  KEY `refferenceitems_createby` (`CreateBy`),
  KEY `refferenceitems_updateby` (`UpdateBy`),
  CONSTRAINT `FKFCF3C0CBEACE6BC0` FOREIGN KEY (`Refference_id`) REFERENCES `refferences` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `refferenceitems_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `refferenceitems_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1429 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `refferences`
--

DROP TABLE IF EXISTS `refferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `refferences` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(255) NOT NULL,
  `Format_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `refferences_format` (`Format_id`),
  KEY `refferences_createby` (`CreateBy`),
  KEY `refferences_updateby` (`UpdateBy`),
  CONSTRAINT `refferences_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `refferences_format` FOREIGN KEY (`Format_id`) REFERENCES `formats` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `refferences_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=153 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `requestcatalog`
--

DROP TABLE IF EXISTS `requestcatalog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `requestcatalog` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Type` varchar(50) DEFAULT NULL,
  `Title` varchar(255) NOT NULL,
  `Subject` varchar(255) DEFAULT NULL,
  `Author` varchar(255) DEFAULT NULL,
  `PublishLocation` varchar(255) DEFAULT NULL,
  `PublishYear` varchar(50) DEFAULT NULL,
  `Publisher` varchar(50) DEFAULT NULL,
  `Comments` text,
  `MemberID` double DEFAULT NULL,
  `CallNumber` varchar(50) DEFAULT NULL,
  `ControlNumber` varchar(50) DEFAULT NULL,
  `DateRequest` datetime DEFAULT NULL,
  `Status` varchar(20) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `WorksheetID` int DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `requestcatalog_createby` (`CreateBy`),
  KEY `requestcatalog_updateby` (`UpdateBy`),
  KEY `requestcatalog_daterequest` (`DateRequest`),
  KEY `requestcatalog_member_idx` (`MemberID`),
  KEY `requestcatalog_Title` (`Title`),
  KEY `requestcatalog_PublishLocation` (`PublishLocation`),
  KEY `requestcatalog_PublishYear` (`PublishYear`),
  KEY `requestcatalog_Publisher` (`Publisher`),
  CONSTRAINT `requestcatalog_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `requestcatalog_member` FOREIGN KEY (`MemberID`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `requestcatalog_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `rfid_temp`
--

DROP TABLE IF EXISTS `rfid_temp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rfid_temp` (
  `rfid_no` varchar(50) DEFAULT NULL,
  `ip` varchar(50) DEFAULT NULL,
  `status_alarm` varchar(50) DEFAULT NULL COMMENT 'diset null jika dari service rfid lalu jika dari website.',
  `serial_number` varchar(50) DEFAULT NULL,
  `item_type` varchar(45) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  KEY `rfid_temp_createby` (`CreateBy`),
  KEY `rfid_temp_updateby` (`UpdateBy`),
  KEY `rfid_temp_ip` (`ip`),
  KEY `rfid_temp_rfidno` (`rfid_no`),
  KEY `rfid_temp_statusalarm` (`status_alarm`),
  KEY `rfid_temp_serialnumber` (`serial_number`),
  KEY `rfid_temp_itemtype` (`item_type`),
  CONSTRAINT `rfid_temp_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `rfid_temp_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `rolemodule`
--

DROP TABLE IF EXISTS `rolemodule`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rolemodule` (
  `Role_id` int NOT NULL,
  `IsView` bit(1) DEFAULT b'0',
  `IsAdd` bit(1) DEFAULT b'0',
  `IsEdit` bit(1) DEFAULT b'0',
  `IsDelete` bit(1) DEFAULT b'0',
  `IsPrint` bit(1) DEFAULT b'0',
  `Module_id` int NOT NULL DEFAULT '0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`Role_id`,`Module_id`),
  KEY `Module_id` (`Module_id`),
  KEY `Role_id` (`Role_id`),
  KEY `rolemodule_isview` (`IsView`),
  KEY `rolemodule_isadd` (`IsAdd`),
  KEY `rolemodule_isedit` (`IsEdit`),
  KEY `rolemodule_createby` (`CreateBy`),
  KEY `rolemodule_updateby` (`UpdateBy`),
  CONSTRAINT `FK4533E5AE26BAF3EC` FOREIGN KEY (`Module_id`) REFERENCES `modules` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK4533E5AED86F6C52` FOREIGN KEY (`Role_id`) REFERENCES `roles` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `rolemodule_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `rolemodule_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(50) NOT NULL,
  `Name` varchar(255) NOT NULL,
  `IsActive` bit(1) DEFAULT b'1',
  `Application_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `Application_id` (`Application_id`),
  KEY `roles_createby` (`CreateBy`),
  KEY `roles_updateby` (`UpdateBy`),
  KEY `roles_kii` (`KIILastUploadDate`),
  KEY `roles_createdate` (`CreateDate`),
  KEY `roles_updatedate` (`UpdateDate`),
  CONSTRAINT `FK5F7A48334CBDA5AE` FOREIGN KEY (`Application_id`) REFERENCES `applications` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `roles_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `roles_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `route`
--

DROP TABLE IF EXISTS `route`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `route` (
  `name` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '',
  `alias` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `type` varchar(64) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` smallint NOT NULL DEFAULT '1',
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sentitems`
--

DROP TABLE IF EXISTS `sentitems`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sentitems` (
  `UpdatedInDB` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `InsertIntoDB` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `SendingDateTime` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `DeliveryDateTime` timestamp NULL DEFAULT NULL,
  `Text` text NOT NULL,
  `DestinationNumber` varchar(20) NOT NULL DEFAULT '',
  `Coding` enum('Default_No_Compression','Unicode_No_Compression','8bit','Default_Compression','Unicode_Compression') NOT NULL DEFAULT 'Default_No_Compression',
  `UDH` text NOT NULL,
  `SMSCNumber` varchar(20) NOT NULL DEFAULT '',
  `Class` int NOT NULL DEFAULT '-1',
  `TextDecoded` text NOT NULL,
  `ID` int unsigned NOT NULL DEFAULT '0',
  `SenderID` varchar(255) NOT NULL,
  `SequencePosition` int NOT NULL DEFAULT '1',
  `Status` enum('SendingOK','SendingOKNoReport','SendingError','DeliveryOK','DeliveryFailed','DeliveryPending','DeliveryUnknown','Error') NOT NULL DEFAULT 'SendingOK',
  `StatusError` int NOT NULL DEFAULT '-1',
  `TPMR` int NOT NULL DEFAULT '-1',
  `RelativeValidity` int NOT NULL DEFAULT '-1',
  `CreatorID` text NOT NULL,
  `CollectionLoanItem_id` double DEFAULT NULL,
  PRIMARY KEY (`ID`,`SequencePosition`),
  KEY `sentitems_date` (`DeliveryDateTime`),
  KEY `sentitems_tpmr` (`TPMR`),
  KEY `sentitems_dest` (`DestinationNumber`),
  KEY `sentitems_sender` (`SenderID`),
  KEY `sentitems_cli_idx` (`CollectionLoanItem_id`),
  CONSTRAINT `sentitems_cli` FOREIGN KEY (`CollectionLoanItem_id`) REFERENCES `collectionloanitems` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb3 */ ;
/*!50003 SET character_set_results = utf8mb3 */ ;
/*!50003 SET collation_connection  = utf8mb3_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `sentitems_timestamp` BEFORE INSERT ON `sentitems` FOR EACH ROW BEGIN
    IF NEW.InsertIntoDB = '0000-00-00 00:00:00' THEN
        SET NEW.InsertIntoDB = CURRENT_TIMESTAMP();
    END IF;
    IF NEW.SendingDateTime = '0000-00-00 00:00:00' THEN
        SET NEW.SendingDateTime = CURRENT_TIMESTAMP();
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `serial_articlefiles`
--

DROP TABLE IF EXISTS `serial_articlefiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `serial_articlefiles` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Articles_id` double NOT NULL,
  `FileURL` varchar(255) DEFAULT NULL,
  `FileFlash` varchar(255) DEFAULT NULL,
  `sizeFile` varchar(255) DEFAULT NULL,
  `IsPublish` tinyint DEFAULT '1',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `IsFromMember` bit(1) DEFAULT b'0',
  `Member_id` double DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `Articles_id` (`Articles_id`),
  CONSTRAINT `serial_articlefiles_ibfk_1` FOREIGN KEY (`Articles_id`) REFERENCES `serial_articles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `serial_articles`
--

DROP TABLE IF EXISTS `serial_articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `serial_articles` (
  `id` double NOT NULL AUTO_INCREMENT,
  `Article_type` varchar(255) DEFAULT NULL,
  `Title` varchar(700) NOT NULL,
  `Content` text,
  `Creator` varchar(700) DEFAULT NULL,
  `Contributor` varchar(700) DEFAULT NULL,
  `StartPage` int DEFAULT NULL,
  `Pages` int DEFAULT NULL,
  `Subject` varchar(700) DEFAULT NULL,
  `DDC` varchar(255) DEFAULT NULL,
  `Call_Number` varchar(255) DEFAULT NULL,
  `EDISISERIAL` varchar(255) DEFAULT NULL,
  `TANGGAL_TERBIT_EDISI_SERIAL` date DEFAULT NULL,
  `Catalog_id` double DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `ISOPAC` bit(1) DEFAULT b'0',
  `Abstract` text,
  PRIMARY KEY (`id`),
  KEY `idx_title` (`Title`),
  KEY `articles_catalog` (`Catalog_id`),
  KEY `articles_createby` (`CreateBy`),
  KEY `articles_updateby` (`UpdateBy`),
  CONSTRAINT `articles_catalog` FOREIGN KEY (`Catalog_id`) REFERENCES `catalogs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `articles_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `articles_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `serial_articles_repeatable`
--

DROP TABLE IF EXISTS `serial_articles_repeatable`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `serial_articles_repeatable` (
  `ID` bigint NOT NULL AUTO_INCREMENT,
  `serial_article_ID` double NOT NULL,
  `article_field` varchar(50) DEFAULT NULL,
  `value` varchar(111) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `SERIAL_ARTICLE_ID` (`serial_article_ID`),
  KEY `CREATE_USER` (`CreateBy`),
  KEY `UPDATE_USER` (`UpdateBy`),
  CONSTRAINT `CREATE_USER` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `SERIAL_ARTICLE_ID` FOREIGN KEY (`serial_article_ID`) REFERENCES `serial_articles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `UPDATE_USER` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `session`
--

DROP TABLE IF EXISTS `session`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `session` (
  `id` char(40) NOT NULL,
  `expire` int DEFAULT NULL,
  `data` blob,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `settingcatalogdetail`
--

DROP TABLE IF EXISTS `settingcatalogdetail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settingcatalogdetail` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Field_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `settingcatalogdetail_Field` (`Field_id`),
  KEY `settingcatalogdetail_createby` (`CreateBy`),
  KEY `settingcatalogdetail_updateby` (`UpdateBy`),
  CONSTRAINT `settingcatalogdetail_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `settingcatalogdetail_Field` FOREIGN KEY (`Field_id`) REFERENCES `fields` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `settingcatalogdetail_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=256 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `settingparameters`
--

DROP TABLE IF EXISTS `settingparameters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settingparameters` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(50) NOT NULL,
  `Value` text,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `settingparameters_name` (`Name`),
  KEY `settingparameters_createby` (`CreateBy`),
  KEY `settingparameters_updateby` (`UpdateBy`),
  CONSTRAINT `settingparameters_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `settingparameters_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=126 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `smslogs`
--

DROP TABLE IF EXISTS `smslogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `smslogs` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `recieverID` double DEFAULT NULL,
  `phoneNumber` varchar(20) DEFAULT NULL,
  `Text` text,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `recieverID_IDX` (`recieverID`),
  KEY `phoneNumber_IDX` (`phoneNumber`),
  KEY `updateby` (`CreateBy`),
  KEY `createby` (`UpdateBy`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `status_anggota`
--

DROP TABLE IF EXISTS `status_anggota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `status_anggota` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Nama` varchar(30) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `status_anggota_createby` (`CreateBy`),
  KEY `status_anggota_updateby` (`UpdateBy`),
  CONSTRAINT `status_anggota_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `status_anggota_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `stockopname`
--

DROP TABLE IF EXISTS `stockopname`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stockopname` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `ProjectName` varchar(100) NOT NULL,
  `TglMulai` datetime DEFAULT NULL,
  `Tahun` int NOT NULL,
  `Koordinator` varchar(100) NOT NULL,
  `Keterangan` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `stockopname_createby` (`CreateBy`),
  KEY `stockopname_updateby` (`UpdateBy`),
  CONSTRAINT `stockopname_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `stockopname_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=171 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `stockopnamedetail`
--

DROP TABLE IF EXISTS `stockopnamedetail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stockopnamedetail` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `StockOpnameID` int NOT NULL,
  `CollectionID` double NOT NULL,
  `PrevLocationID` int DEFAULT NULL,
  `CurrentLocationID` int DEFAULT NULL,
  `PrevStatusID` int DEFAULT NULL,
  `CurrentStatusID` int DEFAULT NULL,
  `PrevCollectionRuleID` int DEFAULT NULL,
  `CurrentCollectionRuleID` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `stockopnamedetail_stockopname` (`StockOpnameID`),
  KEY `stockopnamedetail_collection` (`CollectionID`),
  KEY `stockopnamedetail_location1` (`PrevLocationID`),
  KEY `stockopnamedetail_location2` (`CurrentLocationID`),
  KEY `stockopnamedetail_collectionrule1` (`PrevCollectionRuleID`),
  KEY `stockopnamedetail_collectionrule2` (`CurrentCollectionRuleID`),
  KEY `stockopnamedetail_colstatus1` (`PrevStatusID`),
  KEY `stockopnamedetail_colstatus2` (`CurrentStatusID`),
  KEY `stockopnamedetail_createby` (`CreateBy`),
  KEY `stockopnamedetail_updateby` (`UpdateBy`),
  CONSTRAINT `stockopnamedetail_collection` FOREIGN KEY (`CollectionID`) REFERENCES `collections` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `stockopnamedetail_collectionrule1` FOREIGN KEY (`PrevCollectionRuleID`) REFERENCES `collectionrules` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `stockopnamedetail_collectionrule2` FOREIGN KEY (`CurrentCollectionRuleID`) REFERENCES `collectionrules` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `stockopnamedetail_colstatus1` FOREIGN KEY (`PrevStatusID`) REFERENCES `collectionstatus` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `stockopnamedetail_colstatus2` FOREIGN KEY (`CurrentStatusID`) REFERENCES `collectionstatus` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `stockopnamedetail_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `stockopnamedetail_location1` FOREIGN KEY (`PrevLocationID`) REFERENCES `locations` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `stockopnamedetail_location2` FOREIGN KEY (`CurrentLocationID`) REFERENCES `locations` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `stockopnamedetail_stockopname` FOREIGN KEY (`StockOpnameID`) REFERENCES `stockopname` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `stockopnamedetail_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=33625 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sumbangan`
--

DROP TABLE IF EXISTS `sumbangan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sumbangan` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Member_id` double DEFAULT NULL,
  `Jumlah` decimal(10,0) DEFAULT '0',
  `Keterangan` varchar(45) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `sumbangan_member` (`Member_id`),
  KEY `sumbangan_createby` (`CreateBy`),
  KEY `sumbangan_updateby` (`UpdateBy`),
  KEY `sumbangan_createdate` (`CreateDate`),
  CONSTRAINT `sumbangan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `sumbangan_member` FOREIGN KEY (`Member_id`) REFERENCES `members` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `sumbangan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sumbangan_koleksi`
--

DROP TABLE IF EXISTS `sumbangan_koleksi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sumbangan_koleksi` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Sumbangan_id` int DEFAULT NULL,
  `Collection_id` double DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `sumbangan_koleksi_collection_idx` (`Collection_id`),
  KEY `sumbangan_koleksi_sumbangan_idx` (`Sumbangan_id`) USING BTREE,
  KEY `sumbangan_koleksi_createby` (`CreateBy`),
  KEY `sumbangan_koleksi_updateby` (`UpdateBy`),
  CONSTRAINT `sumbangan_koleksi_collection` FOREIGN KEY (`Collection_id`) REFERENCES `collections` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `sumbangan_koleksi_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `sumbangan_koleksi_sumbangan` FOREIGN KEY (`Sumbangan_id`) REFERENCES `sumbangan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `sumbangan_koleksi_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `survey`
--

DROP TABLE IF EXISTS `survey`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `survey` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `NamaSurvey` varchar(200) NOT NULL,
  `TanggalMulai` datetime NOT NULL,
  `TanggalSelesai` datetime NOT NULL,
  `IsActive` bit(1) DEFAULT b'0',
  `NomorUrut` int DEFAULT '99',
  `TargetSurvey` int DEFAULT '0' COMMENT '0: Semua, 1: Anggota',
  `HasilSurveyShow` int DEFAULT '0' COMMENT '0: Back Office dan Modul Survey, 1: Back Office',
  `RedaksiAwal` text,
  `RedaksiAkhir` text,
  `Keterangan` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `survey_createby_idx` (`CreateBy`),
  KEY `survey_updateby_idx` (`UpdateBy`),
  CONSTRAINT `survey_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `survey_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `survey_activities`
--

DROP TABLE IF EXISTS `survey_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `survey_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `response_id` bigint unsigned NOT NULL,
  `jumlah_peserta_kegiatan` int DEFAULT NULL,
  `jumlah_pemustaka_luring_daring` int DEFAULT NULL,
  `jumlah_pemustaka_fasilitas_tik` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `survey_activities_response_id_foreign` (`response_id`),
  KEY `survey_activities_created_by_foreign` (`created_by`),
  KEY `survey_activities_updated_by_foreign` (`updated_by`),
  CONSTRAINT `survey_activities_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`ID`),
  CONSTRAINT `survey_activities_response_id_foreign` FOREIGN KEY (`response_id`) REFERENCES `survey_responses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `survey_activities_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `survey_increments`
--

DROP TABLE IF EXISTS `survey_increments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `survey_increments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `response_id` bigint unsigned NOT NULL,
  `penambahan_judul_tercetak` int DEFAULT NULL,
  `penambahan_eksemplar_tercetak` int DEFAULT NULL,
  `penambahan_judul_digital` int DEFAULT NULL,
  `penambahan_eksemplar_digital` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `survey_increments_response_id_foreign` (`response_id`),
  KEY `survey_increments_created_by_foreign` (`created_by`),
  KEY `survey_increments_updated_by_foreign` (`updated_by`),
  CONSTRAINT `survey_increments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`ID`),
  CONSTRAINT `survey_increments_response_id_foreign` FOREIGN KEY (`response_id`) REFERENCES `survey_responses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `survey_increments_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `survey_isian`
--

DROP TABLE IF EXISTS `survey_isian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `survey_isian` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Survey_Pertanyaan_id` int DEFAULT NULL,
  `Sesi` varchar(255) DEFAULT NULL,
  `MemberNo` varchar(50) DEFAULT NULL,
  `Isian` text,
  PRIMARY KEY (`ID`),
  KEY `survey_isian_pertanyaan_idx` (`Survey_Pertanyaan_id`),
  KEY `survey_isian_sesi` (`Sesi`),
  CONSTRAINT `survey_isian_pertanyaan` FOREIGN KEY (`Survey_Pertanyaan_id`) REFERENCES `survey_pertanyaan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `survey_pertanyaan`
--

DROP TABLE IF EXISTS `survey_pertanyaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `survey_pertanyaan` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Survey_id` int DEFAULT NULL,
  `Pertanyaan` text NOT NULL,
  `JenisPertanyaan` varchar(20) DEFAULT 'Pilihan' COMMENT 'Pilihan/isian',
  `Orientation` varchar(20) DEFAULT 'Vertikal' COMMENT 'Vertikal/Horisontal',
  `IsMandatory` bit(1) DEFAULT b'1',
  `IsCanMultipleAnswer` bit(1) DEFAULT b'0',
  `NoUrut` int DEFAULT '1',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `survey_pertanyaan_survey_idx` (`Survey_id`),
  KEY `survey_pertanyaan_createby_idx` (`CreateBy`),
  KEY `survey_pertanyaan_updateby_idx` (`UpdateBy`),
  KEY `survey_pertanyaan_nourut` (`NoUrut`),
  KEY `survey_pertanyaan_jenis` (`JenisPertanyaan`),
  CONSTRAINT `survey_pertanyaan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `survey_pertanyaan_survey` FOREIGN KEY (`Survey_id`) REFERENCES `survey` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `survey_pertanyaan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `survey_pilihan`
--

DROP TABLE IF EXISTS `survey_pilihan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `survey_pilihan` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Survey_Pertanyaan_id` int DEFAULT NULL,
  `Pilihan` text NOT NULL,
  `ChoosenCount` int DEFAULT '0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `survey_pilihan_survey_pertanyaan_idx` (`Survey_Pertanyaan_id`),
  KEY `survey_pilihan_createby_idx` (`CreateBy`),
  KEY `survey_pilihan_updateby_idx` (`UpdateBy`),
  CONSTRAINT `survey_pilihan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `survey_pilihan_survey_pertanyaan` FOREIGN KEY (`Survey_Pertanyaan_id`) REFERENCES `survey_pertanyaan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `survey_pilihan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `survey_pilihan_sesi`
--

DROP TABLE IF EXISTS `survey_pilihan_sesi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `survey_pilihan_sesi` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Survey_Pilihan_id` int DEFAULT NULL,
  `MemberNo` varchar(50) DEFAULT NULL,
  `Sesi` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `survey_pilihan_sesi_pilihan_idx` (`Survey_Pilihan_id`),
  KEY `survey_pilihan_sesi` (`Sesi`),
  CONSTRAINT `survey_pilihan_sesi_pilihan` FOREIGN KEY (`Survey_Pilihan_id`) REFERENCES `survey_pilihan` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `survey_responses`
--

DROP TABLE IF EXISTS `survey_responses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `survey_responses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `survey_id` bigint unsigned NOT NULL,
  `location_library_id` int NOT NULL,
  `is_submitted` tinyint(1) NOT NULL DEFAULT '0',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `survey_responses_survey_id_location_library_id_unique` (`survey_id`,`location_library_id`),
  KEY `survey_responses_location_library_id_foreign` (`location_library_id`),
  CONSTRAINT `survey_responses_location_library_id_foreign` FOREIGN KEY (`location_library_id`) REFERENCES `location_library` (`ID`),
  CONSTRAINT `survey_responses_survey_id_foreign` FOREIGN KEY (`survey_id`) REFERENCES `surveys` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `survey_usages`
--

DROP TABLE IF EXISTS `survey_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `survey_usages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `response_id` bigint unsigned NOT NULL,
  `judul_tercetak_dimanfaatkan` int DEFAULT NULL,
  `eksemplar_tercetak_dimanfaatkan` int DEFAULT NULL,
  `judul_digital_dimanfaatkan` int DEFAULT NULL,
  `eksemplar_digital_dimanfaatkan` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `survey_usages_response_id_foreign` (`response_id`),
  KEY `survey_usages_created_by_foreign` (`created_by`),
  KEY `survey_usages_updated_by_foreign` (`updated_by`),
  CONSTRAINT `survey_usages_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`ID`),
  CONSTRAINT `survey_usages_response_id_foreign` FOREIGN KEY (`response_id`) REFERENCES `survey_responses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `survey_usages_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `surveys`
--

DROP TABLE IF EXISTS `surveys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `surveys` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `form_id` bigint unsigned NOT NULL,
  `frequency_code` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `open_date` date DEFAULT NULL,
  `close_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `surveys_form_id_foreign` (`form_id`),
  KEY `surveys_created_by_foreign` (`created_by`),
  KEY `surveys_updated_by_foreign` (`updated_by`),
  CONSTRAINT `surveys_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`ID`),
  CONSTRAINT `surveys_form_id_foreign` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`),
  CONSTRAINT `surveys_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tempnoinduk`
--

DROP TABLE IF EXISTS `tempnoinduk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tempnoinduk` (
  `ID` double NOT NULL AUTO_INCREMENT,
  `NoInduk` varchar(50) NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `tempnoinduk_createby` (`CreateBy`),
  KEY `tempnoinduk_updateby` (`UpdateBy`),
  CONSTRAINT `tempnoinduk_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `tempnoinduk_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2090 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tujuan_kunjungan`
--

DROP TABLE IF EXISTS `tujuan_kunjungan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tujuan_kunjungan` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Code` varchar(100) NOT NULL,
  `TujuanKunjungan` varchar(255) NOT NULL,
  `Member` tinyint(1) DEFAULT NULL,
  `NonMember` tinyint(1) DEFAULT NULL,
  `Rombongan` tinyint(1) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Code` (`Code`),
  KEY `tujuan_kunjungan_createby` (`CreateBy`),
  KEY `tujuan_kunjungan_updateby` (`UpdateBy`),
  CONSTRAINT `tujuan_kunjungan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `tujuan_kunjungan_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `auth_key` varchar(32) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `password_reset_token` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `status` smallint NOT NULL DEFAULT '10',
  `created_at` int NOT NULL,
  `updated_at` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `password_reset_token` (`password_reset_token`),
  KEY `user_createby` (`CreateBy`),
  KEY `user` (`UpdateBy`),
  CONSTRAINT `user` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `user_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `userloclibforcol`
--

DROP TABLE IF EXISTS `userloclibforcol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `userloclibforcol` (
  `User_id` int NOT NULL,
  `LocLib_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  KEY `User_id` (`User_id`),
  KEY `LocLib_id` (`LocLib_id`),
  KEY `userloclibforcol_createby` (`CreateBy`),
  KEY `userloclibforcol_updateby` (`UpdateBy`),
  CONSTRAINT `FK_userloclibforcol_loclib` FOREIGN KEY (`LocLib_id`) REFERENCES `location_library` (`ID`) ON UPDATE CASCADE,
  CONSTRAINT `FK_userloclibforcol_user` FOREIGN KEY (`User_id`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `userloclibforcol_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `userloclibforcol_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `userloclibforloan`
--

DROP TABLE IF EXISTS `userloclibforloan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `userloclibforloan` (
  `User_id` int NOT NULL,
  `LocLib_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  KEY `User_id` (`User_id`),
  KEY `LocLib_id` (`LocLib_id`),
  KEY `userloclibforloan_createby` (`CreateBy`),
  KEY `userloclibforloan` (`UpdateBy`),
  CONSTRAINT `FK_userloclibforloan_loclib` FOREIGN KEY (`LocLib_id`) REFERENCES `location_library` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_userloclibforloan_user` FOREIGN KEY (`User_id`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `userloclibforloan` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `userloclibforloan_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `userlogs`
--

DROP TABLE IF EXISTS `userlogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `userlogs` (
  `User_id` int NOT NULL,
  `Name` varchar(255) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  KEY `User_id` (`User_id`),
  KEY `userlogs_createby` (`CreateBy`),
  KEY `userlogs` (`UpdateBy`),
  CONSTRAINT `FKF49AED76753825B6` FOREIGN KEY (`User_id`) REFERENCES `users` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `userlogs` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `userlogs_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `auth_key` varchar(32) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `status` smallint DEFAULT NULL,
  `PhotoUrl` varchar(255) DEFAULT NULL,
  `Fullname` varchar(255) NOT NULL,
  `EmailAddress` varchar(255) DEFAULT NULL,
  `IsActive` bit(1) DEFAULT b'1',
  `SesID` varchar(255) DEFAULT NULL,
  `MaxDateSesID` datetime DEFAULT NULL,
  `ActivationCode` varchar(255) DEFAULT NULL,
  `LoginAttemp` int DEFAULT NULL,
  `LastSubmtLogin` datetime DEFAULT NULL,
  `LastSuccess` datetime DEFAULT NULL,
  `Department_id` int DEFAULT NULL,
  `Branch_id` int DEFAULT NULL,
  `Role_id` int NOT NULL,
  `IsCanResetUserPassword` bit(1) DEFAULT b'0',
  `IsCanResetMemberPassword` bit(1) DEFAULT b'0',
  `IsAdvanceEntryCatalog` bit(1) DEFAULT b'0',
  `IsAdvanceEntryCollection` bit(1) DEFAULT b'0',
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `created_at` int DEFAULT NULL,
  `updated_at` int DEFAULT NULL,
  `KIILastUploadDate` datetime DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `Department_id` (`Department_id`),
  KEY `Branch_id` (`Branch_id`),
  KEY `Role_id` (`Role_id`),
  KEY `Users_Password` (`password`),
  KEY `users_createby` (`CreateBy`),
  KEY `users_updateby` (`UpdateBy`),
  KEY `users_kii` (`KIILastUploadDate`),
  KEY `Users_UserName` (`username`),
  KEY `users_createdate` (`CreateDate`),
  KEY `users_updatedate` (`UpdateDate`),
  KEY `users_IsActive` (`IsActive`),
  CONSTRAINT `FK617D3C3A6ADC8006` FOREIGN KEY (`Branch_id`) REFERENCES `branchs` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK617D3C3AA5775E88` FOREIGN KEY (`Department_id`) REFERENCES `departments` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK617D3C3AD86F6C52` FOREIGN KEY (`Role_id`) REFERENCES `roles` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `users` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `users_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=127 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `worksheetfielditems`
--

DROP TABLE IF EXISTS `worksheetfielditems`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `worksheetfielditems` (
  `WorksheetField_id` int NOT NULL,
  `Name` varchar(255) NOT NULL,
  `RefferenceMode` varchar(20) NOT NULL,
  `StartPosition` int DEFAULT NULL,
  `Length` int DEFAULT NULL,
  `DefaultValue` varchar(255) DEFAULT NULL,
  `IdemTag` varchar(255) DEFAULT NULL,
  `IdemStartPosition` int DEFAULT NULL,
  `Refference_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  KEY `Refference_id` (`Refference_id`),
  KEY `WorksheetField_id` (`WorksheetField_id`),
  KEY `WFItems_StartPosition` (`StartPosition`),
  KEY `worksheetfielditems_createby` (`CreateBy`),
  KEY `worksheetfielditems_updateby` (`UpdateBy`),
  CONSTRAINT `FKB9A428D2352BBDA2` FOREIGN KEY (`WorksheetField_id`) REFERENCES `worksheetfields` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FKB9A428D2EACE6BC0` FOREIGN KEY (`Refference_id`) REFERENCES `refferences` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `worksheetfielditems_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `worksheetfielditems_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `worksheetfields`
--

DROP TABLE IF EXISTS `worksheetfields`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `worksheetfields` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Field_id` int DEFAULT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `Worksheet_id` int DEFAULT NULL,
  `IsAkuisisi` bit(1) DEFAULT b'0',
  `ISDEPOSIT` bit(1) DEFAULT b'0',
  `ISDETAILKOLEKSI_PENGOLAHAN` bit(1) DEFAULT b'0',
  `ISDETAILKOLEKSI_AKUISISI` bit(1) DEFAULT b'0',
  PRIMARY KEY (`ID`),
  KEY `Field_id` (`Field_id`),
  KEY `Worksheet_id` (`Worksheet_id`),
  KEY `worksheetfields_createby` (`CreateBy`),
  KEY `worksheetfields_updateby` (`UpdateBy`),
  CONSTRAINT `FK1471BB4B66DFF9B4` FOREIGN KEY (`Field_id`) REFERENCES `fields` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK1471BB4BFEC5D3CC` FOREIGN KEY (`Worksheet_id`) REFERENCES `worksheets` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `worksheetfields_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `worksheetfields_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1245 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `worksheets`
--

DROP TABLE IF EXISTS `worksheets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `worksheets` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) NOT NULL,
  `Format_id` int NOT NULL,
  `CreateBy` int DEFAULT NULL,
  `CreateDate` datetime DEFAULT NULL,
  `CreateTerminal` varchar(100) DEFAULT NULL,
  `UpdateBy` int DEFAULT NULL,
  `UpdateDate` datetime DEFAULT NULL,
  `UpdateTerminal` varchar(100) DEFAULT NULL,
  `NoUrut` int DEFAULT '99',
  `DEPOSITFORMAT_CODE` varchar(5) DEFAULT NULL,
  `ISSERIAL` tinyint(1) DEFAULT '0',
  `ISMUSIK` bit(1) DEFAULT b'0',
  `ISKARTOGRAFI` bit(1) DEFAULT b'0',
  `IsBerisiArtikel` bit(1) DEFAULT b'0',
  `CODE` varchar(10) NOT NULL,
  `Keterangan` varchar(255) DEFAULT NULL,
  `MaxPinjamKoleksi` int DEFAULT '0',
  `MaxLoanDays` int DEFAULT '0',
  `DendaType` varchar(45) DEFAULT 'Konstan',
  `DendaTenorJumlah` decimal(10,0) DEFAULT '0',
  `DendaTenorSatuan` varchar(45) DEFAULT 'Hari',
  `DendaPerTenor` decimal(10,0) DEFAULT '0',
  `DendaTenorMultiply` int DEFAULT '1',
  `SuspendMember` bit(1) DEFAULT b'0',
  `WarningLoanDueDay` int DEFAULT '0',
  `SuspendType` varchar(45) DEFAULT 'Konstan',
  `SuspendTenorJumlah` double DEFAULT '0',
  `SuspendTenorSatuan` varchar(45) DEFAULT 'Hari',
  `DaySuspend` int DEFAULT '0',
  `SuspendTenorMultiply` int DEFAULT '1',
  `DayPerpanjang` int DEFAULT '0',
  `CountPerpanjang` int DEFAULT '0',
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Name` (`Name`),
  KEY `Format_id` (`Format_id`),
  KEY `worksheets_createby` (`CreateBy`),
  KEY `worksheets_updateby` (`UpdateBy`),
  CONSTRAINT `FK3800D37D5B024CA8` FOREIGN KEY (`Format_id`) REFERENCES `formats` (`ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `worksheets_createby` FOREIGN KEY (`CreateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `worksheets_updateby` FOREIGN KEY (`UpdateBy`) REFERENCES `users` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping routines for database 'inlislite_new'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-21  9:14:17
