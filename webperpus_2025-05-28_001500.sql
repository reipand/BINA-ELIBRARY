-- Active: 1747411176265@@38.45.67.23@3306@bina
-- MySQL dump 10.13  Distrib 8.0.33, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: webperpus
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
-- Table structure for table `api_keys`
--

DROP TABLE IF EXISTS `api_keys`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `api_keys` (
  `key_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `api_key` varchar(64) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime DEFAULT NULL,
  `permissions` json DEFAULT NULL,
  PRIMARY KEY (`key_id`),
  UNIQUE KEY `api_key` (`api_key`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `api_keys_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `api_keys`
--

/*!40000 ALTER TABLE `api_keys` DISABLE KEYS */;
/*!40000 ALTER TABLE `api_keys` ENABLE KEYS */;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `log_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `action_type` varchar(50) NOT NULL,
  `target_entity` varchar(50) NOT NULL,
  `target_id` int DEFAULT NULL,
  `old_value` text,
  `new_value` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`log_id`),
  KEY `user_id` (`user_id`),
  KEY `idx_audit_action` (`action_type`),
  KEY `idx_audit_entity` (`target_entity`),
  CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `books` (
  `book_id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(100) NOT NULL,
  `isbn` varchar(30) DEFAULT NULL,
  `description` text,
  `category_id` int DEFAULT NULL,
  `price` decimal(10,2) DEFAULT '0.00',
  `stock` int DEFAULT '0',
  `library_stock` int DEFAULT '0',
  `cover_image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`book_id`),
  UNIQUE KEY `isbn` (`isbn`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `books`
--

/*!40000 ALTER TABLE `books` DISABLE KEYS */;
INSERT INTO `books` VALUES (1,'The Great Novel','John Doe','978-3-16-148410-0','A classic fiction book',1,25000.00,10,2,NULL,'2025-05-27 22:59:53'),(2,'PHP Programming','Jane Smith','978-1-23-456789-7','Learn PHP from scratch',3,50000.00,0,0,NULL,'2025-05-27 22:59:53'),(3,'Seporsi mie ayam sebelum mati','Brian Khrisna','978-602-05-3132-8','Ale, seorang pria berusia 37 tahun memiliki tinggi badan 189 cm dan berat 138 kg. Badannya bongsor, berkulit hitam, dan memiliki masalah dengan bau badan. Sejak kecil, Ale hidup di lingkungan keluarga yang tidak mendukungnya. Ia tak memiliki teman dekat dan menjadi korban perundungan di sekolahnya. Ale didiagnosis psikiaternya mengalami depresi akut. Bukannya Ale tidak peduli untuk memperbaiki dirinya sendiri, ia peduli. Ale telah berusaha mengatasi masalah-masalah yang timbul dari dirinya agar ia diterima di lingkungan pertemanan. Namun usahanya tidak pernah berhasil. Bahkan keluarganya pun tidak mendukungnya saat Ale membutuhkan sandaran dan dukungan.',1,36000.00,48,38,'../uploads/covers/6836cc56cbabf_Seporsi-Mie-Ayam-Sebelum-Mati-by-Brian-Khrisna.jpg','2025-05-28 14:14:23'),(4,'Yang Katanya Cemara','Vania Wilona','978-602-220-718-4','Bukan fiksi atau tidak didefinisikan',2,150000.00,98,50,'../uploads/covers/6836cce283a90_cemara.jpg','2025-05-28 15:44:18'),(5,'Laut Bercerita','Leila S. Chudori','9786024246945','Buku ini terdiri atas dua bagian. Bagian pertama mengambil sudut pandang seorang mahasiswa aktivis bernama Laut, menceritakan bagaimana Laut dan kawan-kawannya menyusun rencana, berpindah-pindah dalam pelarian, hingga tertangkap oleh pasukan rahasia. Sedangkan bagian kedua dikisahkan oleh Asmara, adik Laut. Bagian kedua mewakili perasaan keluarga korban penghilangan paksa, bagaimana pencarian mereka terhadap kerabat mereka yang tak pernah kembali.\r\n\r\nBuku ini ditulis sebagai bentuk tribute bagi para aktivis yang diculik, yang kembali, dan yang tak kembali dan keluarga yang terus menerus sampai sekarang mencari-cari jawaban.\r\n\r\nNovel ini merupakan perwujudan dalam bentuk fiksi bahwa kita sebagai bangsa Indonesia tidak boleh melupakan sejarah yang telah membentuk sekaligus menjadi tumpuan bangsa Ini. Novel ini juga mengajak pembaca menguak misteri-misteri bangsa ini yang mana tidak diajarkan di sekolah. Walaupun novel ini adalah fiksi, laut bercerita menunjukkan kepada pembaca bahwa negeri ini pernah memasuki masa pemerintahan yang kelam.\r\n\r\nSinopsis\r\nLaut Bercerita, novel terbaru Leila S. Chudori, bertutur tentang kisah keluarga yang kehilangan, sekumpulan sahabat yang merasakan kekosongan di dada, sekelompok orang yang gemar menyiksa dan lancar berkhianat, sejumlah keluarga yang mencari kejelasan makam anaknya, dan tentang cinta yang tak akan luntur.',1,161000.00,99,47,'../uploads/covers/6836d5cee8ba1_Laut Bercerita.jpg','2025-05-28 16:22:22');
/*!40000 ALTER TABLE `books` ENABLE KEYS */;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`category_id`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Fiction'),(2,'Non-Fiction'),(3,'Technology');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;

--
-- Table structure for table `fines`
--

DROP TABLE IF EXISTS `fines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fines` (
  `fine_id` int NOT NULL AUTO_INCREMENT,
  `loan_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `paid` tinyint(1) DEFAULT '0',
  `paid_date` datetime DEFAULT NULL,
  PRIMARY KEY (`fine_id`),
  KEY `loan_id` (`loan_id`),
  CONSTRAINT `fines_ibfk_1` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`loan_id`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fines`
--

/*!40000 ALTER TABLE `fines` DISABLE KEYS */;
/*!40000 ALTER TABLE `fines` ENABLE KEYS */;

--
-- Table structure for table `languages`
--

DROP TABLE IF EXISTS `languages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `languages` (
  `lang_code` varchar(5) NOT NULL,
  `lang_name` varchar(50) NOT NULL,
  `is_default` tinyint DEFAULT '0',
  PRIMARY KEY (`lang_code`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `languages`
--

/*!40000 ALTER TABLE `languages` DISABLE KEYS */;
INSERT INTO `languages` VALUES ('en','English',0),('id','Bahasa Indonesia',1);
/*!40000 ALTER TABLE `languages` ENABLE KEYS */;

--
-- Table structure for table `loans`
--

DROP TABLE IF EXISTS `loans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `loans` (
  `loan_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `book_id` int NOT NULL,
  `loan_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `due_date` datetime NOT NULL,
  `return_date` datetime DEFAULT NULL,
  `status` enum('ongoing','returned','late') DEFAULT 'ongoing',
  PRIMARY KEY (`loan_id`),
  KEY `user_id` (`user_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `loans`
--

/*!40000 ALTER TABLE `loans` DISABLE KEYS */;
INSERT INTO `loans` VALUES (1,20,1,'2025-05-28 10:32:14','2025-06-11 00:00:00',NULL,'ongoing'),(2,20,1,'2025-05-28 12:04:51','2025-06-11 00:00:00',NULL,'ongoing'),(3,20,1,'2025-05-28 12:04:54','2025-06-11 00:00:00',NULL,'ongoing'),(4,20,2,'2025-05-28 14:19:04','2025-06-11 00:00:00',NULL,'ongoing'),(5,20,2,'2025-05-28 14:27:16','2025-06-11 00:00:00',NULL,'ongoing'),(6,20,3,'2025-05-28 15:49:32','2025-06-11 00:00:00',NULL,'ongoing'),(7,20,3,'2025-05-28 15:49:34','2025-06-11 00:00:00',NULL,'ongoing'),(8,2,5,'2025-05-28 16:22:38','2025-06-11 00:00:00',NULL,'ongoing'),(9,2,5,'2025-05-28 16:22:41','2025-06-11 00:00:00',NULL,'ongoing'),(10,22,5,'2025-05-28 16:56:00','2025-06-11 00:00:00',NULL,'ongoing'),(11,2,2,'2025-05-28 16:58:28','2025-06-11 00:00:00',NULL,'ongoing');
/*!40000 ALTER TABLE `loans` ENABLE KEYS */;

--
-- Table structure for table `login_logs`
--

DROP TABLE IF EXISTS `login_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `login_logs` (
  `login_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `login_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `ip_address` varchar(45) DEFAULT NULL,
  `success` tinyint(1) DEFAULT '0',
  `failure_reason` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`login_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `login_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_logs`
--

/*!40000 ALTER TABLE `login_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `login_logs` ENABLE KEYS */;

--
-- Table structure for table `membership_tiers`
--

DROP TABLE IF EXISTS `membership_tiers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `membership_tiers` (
  `tier_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `min_points` int NOT NULL,
  `discount` decimal(5,2) NOT NULL,
  `benefits` text NOT NULL,
  PRIMARY KEY (`tier_id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `membership_tiers`
--

/*!40000 ALTER TABLE `membership_tiers` DISABLE KEYS */;
INSERT INTO `membership_tiers` VALUES (1,'Regular',0,0.00,'Akses dasar'),(2,'Silver',1000,5.00,'Diskon 5% + prioritas peminjaman'),(3,'Gold',5000,10.00,'Diskon 10% + free delivery'),(4,'Platinum',15000,15.00,'Diskon 15% + personal assistant'),(5,'Cystom',1,5.00,'Pinjam buku hingga 5 buku sekaligus\r\nPerpanjangan masa pinjam hingga 2x\r\nDiskon untuk pembelian buku\r\nNotifikasi buku baru\r\nAkses ruang baca khusus anggota');
/*!40000 ALTER TABLE `membership_tiers` ENABLE KEYS */;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `notification_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `message` text,
  `is_read` tinyint DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`notification_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,20,'Status pembelian #2 telah diperbarui menjadi selesai',0,'2025-05-28 15:34:04'),(2,20,'Pembelian #1 telah dibatalkan oleh admin.',0,'2025-05-28 15:34:10'),(3,20,'Status pembelian #3 telah diperbarui menjadi sedang diproses',0,'2025-05-28 15:34:14'),(4,20,'Status pembelian #4 telah diperbarui menjadi dibatalkan',0,'2025-05-28 16:31:10'),(5,22,'Status pembelian #5 telah diperbarui menjadi selesai',0,'2025-05-28 16:57:30');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `payment_id` int NOT NULL AUTO_INCREMENT,
  `order_id` varchar(30) NOT NULL,
  `user_id` int NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('pending','completed','failed','expired','refunded') NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) NOT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `expiry_time` datetime NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `verified_by` int DEFAULT NULL,
  `currency` char(3) NOT NULL DEFAULT 'IDR',
  `payment_date` datetime DEFAULT NULL,
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `order_id` (`order_id`),
  KEY `fk_payments_verified_by` (`verified_by`),
  KEY `idx_status` (`status`),
  KEY `idx_expiry` (`expiry_time`),
  KEY `idx_payment_method` (`payment_method`),
  KEY `idx_payment_user` (`user_id`),
  KEY `idx_payment_date` (`payment_date`),
  CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_payments_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `payments_chk_1` CHECK ((`amount` >= 0))
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'IGNORE_SPACE,ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `after_payment_verified` AFTER UPDATE ON `payments` FOR EACH ROW BEGIN

    IF OLD.status != NEW.status AND NEW.status = 'completed' THEN

        INSERT INTO notifications (user_id, message, is_read)

        VALUES (

            NEW.user_id,

            CONCAT('Pembayaran untuk order ', NEW.order_id, ' telah berhasil diverifikasi.'),

            0

        );

    END IF;

END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `purchase_items`
--

DROP TABLE IF EXISTS `purchase_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchase_items` (
  `item_id` int NOT NULL AUTO_INCREMENT,
  `purchase_id` int NOT NULL,
  `book_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`item_id`),
  KEY `purchase_id` (`purchase_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `purchase_items_ibfk_1` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`purchase_id`),
  CONSTRAINT `purchase_items_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_items`
--

/*!40000 ALTER TABLE `purchase_items` DISABLE KEYS */;
INSERT INTO `purchase_items` VALUES (2,2,3,1,36000.00),(3,3,2,1,49.99),(4,4,5,1,161000.00),(5,4,4,1,150000.00),(6,4,3,1,36000.00),(7,5,4,1,150000.00);
/*!40000 ALTER TABLE `purchase_items` ENABLE KEYS */;

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `purchases` (
  `purchase_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `purchase_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`purchase_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchases`
--

/*!40000 ALTER TABLE `purchases` DISABLE KEYS */;
INSERT INTO `purchases` VALUES (2,20,36000.00,'2025-05-28 14:24:13','completed',NULL),(3,20,49.99,'2025-05-28 14:27:33','processing',NULL),(4,20,347000.00,'2025-05-28 16:31:00','canceled',NULL),(5,22,150000.00,'2025-05-28 16:56:23','completed',NULL);
/*!40000 ALTER TABLE `purchases` ENABLE KEYS */;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `review_id` int NOT NULL AUTO_INCREMENT,
  `book_id` int NOT NULL,
  `user_id` int NOT NULL,
  `rating` int DEFAULT NULL,
  `comment` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`review_id`),
  KEY `book_id` (`book_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`),
  CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  CONSTRAINT `reviews_chk_1` CHECK (((`rating` >= 1) and (`rating` <= 5)))
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,1,20,5,'mantao','2025-05-28 12:05:00'),(2,4,20,5,'BAGUS BANBGET','2025-05-28 15:49:53');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;

--
-- Table structure for table `system_log`
--

DROP TABLE IF EXISTS `system_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `system_log` (
  `log_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `action_type` varchar(50) NOT NULL,
  `action_details` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`log_id`)
);
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_log`
--

/*!40000 ALTER TABLE `system_log` DISABLE KEYS */;
INSERT INTO `system_log` VALUES (1,20,'kepala Perpus','access_page','Accessed fine management page','::1','2025-05-28 15:05:10'),(2,20,'kepala Perpus','access_page','Accessed fine management page','::1','2025-05-28 15:08:09'),(3,20,'kepala Perpus','access_page','Accessed fine management page','::1','2025-05-28 15:13:40'),(4,20,'kepala Perpus','access_page','Accessed fine management page','::1','2025-05-28 15:19:31'),(5,20,'kepala Perpus','access_page','Accessed fine management page','::1','2025-05-28 16:36:41');
/*!40000 ALTER TABLE `system_log` ENABLE KEYS */;

--
-- Table structure for table `translations`
--

DROP TABLE IF EXISTS `translations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `translations` (
  `translation_id` int NOT NULL AUTO_INCREMENT,
  `lang_code` varchar(5) NOT NULL,
  `phrase_key` varchar(100) NOT NULL,
  `phrase_value` text NOT NULL,
  PRIMARY KEY (`translation_id`),
  UNIQUE KEY `unique_translation` (`lang_code`,`phrase_key`),
  CONSTRAINT `translations_ibfk_1` FOREIGN KEY (`lang_code`) REFERENCES `languages` (`lang_code`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `translations`
--

/*!40000 ALTER TABLE `translations` DISABLE KEYS */;
INSERT INTO `translations` VALUES (1,'id','welcome_message','Selamat datang di PerpusWeb'),(2,'id','login_button','Masuk'),(3,'id','register_button','Daftar'),(4,'id','dashboard_title','Dashboard'),(5,'id','book_list','Daftar Buku'),(6,'en','welcome_message','Welcome to PerpusWeb'),(7,'en','login_button','Login'),(8,'en','register_button','Register'),(9,'en','dashboard_title','Dashboard'),(10,'en','book_list','Book List'),(11,'id','personal_info','Informasi Pribadi'),(12,'id','full_name_label','Nama Lengkap'),(13,'id','email_label','Email'),(14,'id','current_password_label','Password Saat Ini'),(15,'id','password_hint','Isi hanya jika ingin mengubah password.'),(16,'id','new_password_label','Password Baru'),(17,'id','save_changes_button','Simpan Perubahan'),(18,'en','personal_info','Personal Information'),(19,'en','full_name_label','Full Name'),(20,'en','email_label','Email'),(21,'en','current_password_label','Current Password'),(22,'en','password_hint','Fill only if you want to change password.'),(23,'en','new_password_label','New Password'),(24,'en','save_changes_button','Save Changes'),(32,'id','save_no_changes_button','Simpan tidak Perubahan'),(33,'id','edit_profile_title','Edit Profile'),(34,'id','profile_subtitle','Manage Your Account'),(35,'id','library_books_title','Katalog Perpustakaan'),(42,'en','edit_profile_title','Edit Profil'),(45,'en','save_no_changes_button','save no changes'),(46,'en','library_books_title','Katalog library'),(58,'id','profile_no_changes','Tidak ada perubahan pada profil.'),(70,'en','profile_no_changes','Save No Changes'),(83,'id','hero_subtitle','Temukan buku favoritmu disini, pinjam dari perpustakaan atau beli koleksinya!'),(96,'en','hero_subtitle','Find your favorite books here, borrow from the library or buy the collection!'),(97,'id','feature_browse_title','Cari Buku'),(98,'id','feature_browse_desc','Temukan koleksi lengkap buku dan sumber daya perpustakaan.');
/*!40000 ALTER TABLE `translations` ENABLE KEYS */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `role` enum('user','staff','admin') DEFAULT 'user',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `last_login` datetime DEFAULT NULL,
  `membership_tier` int DEFAULT '1',
  `loyalty_points` int DEFAULT '0',
  `membership_expiry` date DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$E2bwH9h0.5O5Z0Q1XQZJZuYb8d7W8t7fB7jK3VYr6m1aN1vJ7W6O','admin@example.com','Admin Full Name','admin','active','2025-05-27 22:59:53',NULL,1,0,NULL),(2,'staff1','$2y$12$H1A/HFz5rRCssAuKnypMjeqcos8Xf1tSTr5Cd12nt6EfJS7NcFcTW','staff@example.com','Staff Member','staff','active','2025-05-27 22:59:53','2025-05-28 16:56:54',1,0,NULL),(3,'user1','$2y$10$E2bwH9h0.5O5Z0Q1XQZJZuYb8d7W8t7fB7jK3VYr6m1aN1vJ7W6O','user@example.com','Regular User','user','inactive','2025-05-27 22:59:53',NULL,1,0,NULL),(4,'Reisan','$2y$12$e47Yw31Ygq/N7UnQLUobj.cq.Klb6Dy.wfPx1JeHEwU1JTGINQ73S','reisanadrefagt@gmail.com','Reisan Adrefa','user','active','2025-05-27 23:17:43','2025-05-28 16:23:11',1,0,NULL),(15,'admin2','$2y$10$Z/FcN5mR7BfsjA7LqLIRF.Xi2LtV6kJHRz/.nTr6ZuolV9J/NIRny','admin2@example.com','Admin Satu','admin','active','2025-05-28 00:28:08',NULL,1,0,NULL),(16,'staff2','$2y$10$Z/FcN5mR7BfsjA7LqLIRF.Xi2LtV6kJHRz/.nTr6ZuolV9J/NIRny','staff2@example.com','Staff Pertama','staff','active','2025-05-28 00:28:08',NULL,1,0,NULL),(17,'user2','$2y$10$Z/FcN5mR7BfsjA7LqLIRF.Xi2LtV6kJHRz/.nTr6ZuolV9J/NIRny','user1@example.com','User One','user','active','2025-05-28 00:28:08',NULL,1,0,NULL),(18,'user3','$2y$10$Z/FcN5mR7BfsjA7LqLIRF.Xi2LtV6kJHRz/.nTr6ZuolV9J/NIRny','user2@example.com','User Two','user','active','2025-05-28 00:28:08',NULL,1,0,NULL),(19,'user4','$2y$10$Z/FcN5mR7BfsjA7LqLIRF.Xi2LtV6kJHRz/.nTr6ZuolV9J/NIRny','user3@example.com','User Three','user','inactive','2025-05-28 00:28:08',NULL,1,0,NULL),(20,'kaperpus','$2y$12$9K6MHbtrUG05BgfNPDPvw./1JeymvbuuZbcu.FZ6qhFiXYaLYaEmO','kaperpus@smkbi.com','kepala Perpus','admin','active','2025-05-28 09:15:48','2025-05-28 16:30:16',1,0,NULL),(21,'purwo','$2y$12$pyGMmUnE48IDx5b7V4jAWO6DHXS9BzRXl0TqH60m7TcvQ4uc3pSGS','pakpurwo@smkbi.com','pak Purwo','staff','active','2025-05-28 12:08:25','2025-05-28 12:08:37',1,0,NULL),(22,'azka','$2y$12$OMTkEc6Y8j1Rqr.vD00v3.WSVYWZet2Run9m6hknqeYcxul.kfj0O','azka@gmai.com','Azka Putra','user','active','2025-05-28 16:55:27','2025-05-28 16:55:37',1,0,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

--
-- Dumping routines for database 'webperpus'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-05-28 21:11:08
DROP TRIGGER after_payment_verified;
CREATE DEFINER=`bina`@`%` TRIGGER `after_payment_verified` AFTER UPDATE ON `payments` FOR EACH ROW BEGIN
    IF OLD.status != NEW.status AND NEW.status = 'completed' THEN
        INSERT INTO notifications (user_id, message, is_read)
        VALUES (
            NEW.user_id,
            CONCAT('Pembayaran untuk order ', NEW.order_id, ' telah berhasil diverifikasi.'),
            0
        );
    END IF;
END;