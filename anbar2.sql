-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for anbar
CREATE DATABASE IF NOT EXISTS `anbar` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `anbar`;

-- Dumping structure for table anbar.drafts
CREATE TABLE IF NOT EXISTS `drafts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kala_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `request_number` double(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `drafts_kala_id_foreign` (`kala_id`),
  KEY `drafts_user_id_foreign` (`user_id`),
  CONSTRAINT `drafts_kala_id_foreign` FOREIGN KEY (`kala_id`) REFERENCES `kalas` (`id`),
  CONSTRAINT `drafts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.drafts: ~2 rows (approximately)
INSERT INTO `drafts` (`id`, `kala_id`, `user_id`, `request_number`, `created_at`, `updated_at`) VALUES
	(24, 1012809, 4, 10.00, '2024-01-28 16:36:06', '2024-01-28 16:36:06');

-- Dumping structure for table anbar.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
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

-- Dumping data for table anbar.failed_jobs: ~0 rows (approximately)

-- Dumping structure for table anbar.kalas
CREATE TABLE IF NOT EXISTS `kalas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kalatype_id` bigint unsigned NOT NULL,
  `price` bigint NOT NULL,
  `inventory` double(8,2) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1012879 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.kalas: ~73 rows (approximately)
INSERT INTO `kalas` (`id`, `name`, `kalatype_id`, `price`, `inventory`, `created_at`, `updated_at`) VALUES
	(1012802, 'واسکازين', 6, 0, 0.00, NULL, NULL),
	(1012803, 'لاستيک 750/16/16', 4, 0, 2.00, NULL, NULL),
	(1012804, 'لاستيک 700/16', 4, 0, 2.00, NULL, NULL),
	(1012805, 'روغن موتور 50', 6, 0, 120.00, NULL, '2024-01-26 05:33:08'),
	(1012806, 'روغن موتور 40-5', 6, 0, 275.00, NULL, '2024-01-27 13:12:30'),
	(1012807, 'روغن موتور 30-5', 6, 0, 152.00, NULL, '2024-01-26 04:11:19'),
	(1012808, 'تنور گازي', 1, 0, 16.00, NULL, '2024-01-27 13:12:30'),
	(1012809, 'روغن موتور 1540', 6, 544578, 30.54, NULL, '2024-02-02 05:45:34'),
	(1012810, 'لاستيک پژو 185/65/14', 4, 78787, 55.00, NULL, '2024-01-26 05:33:08'),
	(1012811, 'کارتريج 32', 1, 0, 3.00, NULL, NULL),
	(1012812, 'کارتريج 30', 1, 0, 3.00, NULL, NULL),
	(1012813, 'کارتريج 49', 1, 0, 9.00, NULL, NULL),
	(1012814, 'ضد يخ 4 6ي', 1, 0, 16.00, NULL, NULL),
	(1012815, 'جا چسبي', 1, 0, 19.00, NULL, NULL),
	(1012816, 'ميخ سنجاق کوب', 2, 0, 323.00, NULL, NULL),
	(1012817, 'زونکن فلزي', 1, 0, 10.00, NULL, NULL),
	(1012818, 'گلس تبلت', 1, 0, 3.00, NULL, NULL),
	(1012819, 'گارد محافظ تبلت', 1, 0, 3.00, NULL, NULL),
	(1012820, 'لاستيک 245/70/16', 4, 0, 4.00, NULL, NULL),
	(1012821, 'لاستيک 265/65/17', 4, 0, 20.00, NULL, NULL),
	(1012822, 'لاستيک 215/75/15', 4, 0, 8.00, NULL, NULL),
	(1012823, 'درب ضد سرقت', 1, 0, 2.00, NULL, NULL),
	(1012824, 'فيلتر هواکش مزدا', 1, 0, 4.00, NULL, NULL),
	(1012825, 'فيلتر هواکش سمند', 1, 0, 6.00, NULL, NULL),
	(1012826, 'فيلتر روغن تويوتا', 1, 0, 23.00, NULL, NULL),
	(1012827, 'فيلتر هواکش سوزوکي', 1, 0, 3.00, NULL, NULL),
	(1012828, 'کارتريج 79', 1, 0, 18.00, NULL, NULL),
	(1012829, 'سر باطري', 1, 0, 2.00, NULL, NULL),
	(1012830, 'روغن موتور 2050', 6, 0, 911.00, NULL, NULL),
	(1012831, 'نوار چسب شيشه اي', 1, 0, 241.00, NULL, NULL),
	(1012832, 'فيلتر هواي نيسان', 1, 0, 13.00, NULL, NULL),
	(1012833, 'فيلتر هواي تويوتا', 1, 0, 23.00, NULL, NULL),
	(1012834, 'شيشه شوي 3 6ي', 1, 0, 503.00, NULL, NULL),
	(1012835, 'روغن موتور فوتون', 6, 0, 9.00, NULL, NULL),
	(1012836, 'فيلتر هواي سمند', 1, 0, 21.00, NULL, NULL),
	(1012837, 'فيلتر روغن سمند', 1, 0, 23.00, NULL, NULL),
	(1012838, 'فيلتر گازوئيل فوتون', 1, 0, 12.00, NULL, NULL),
	(1012839, 'فيلتر هواي فوتون', 1, 0, 11.00, NULL, NULL),
	(1012840, 'فيلتر روغن مزدا', 1, 8778, 57.00, NULL, '2024-01-25 16:23:07'),
	(1012841, 'فيلتر هواي مزدا', 1, 454554, 54.00, NULL, '2024-01-25 16:23:07'),
	(1012842, 'کابين سوزوکي', 1, 0, 4.00, NULL, NULL),
	(1012843, 'فيلتر روغن نيسان', 1, 0, 13.00, NULL, NULL),
	(1012844, 'لاستيک 185/65/15', 4, 0, 36.00, NULL, NULL),
	(1012845, 'روغن موتور 1040', 6, 0, 437.00, NULL, NULL),
	(1012846, 'فيلتر روغن فوتون', 1, 0, 7.00, NULL, NULL),
	(1012847, 'دنده 3', 1, 0, 1.00, NULL, NULL),
	(1012848, 'وب کم', 1, 0, 4.00, NULL, NULL),
	(1012849, 'روتر', 1, 0, 1.00, NULL, '2024-01-26 04:13:15'),
	(1012850, 'افتامات دينام', 1, 0, 1.00, NULL, NULL),
	(1012851, 'کارتيريج 2015', 1, 0, 2.00, NULL, NULL),
	(1012852, 'فيلتر هوا', 1, 0, 1.00, NULL, NULL),
	(1012853, 'لامپ خودرو', 1, 0, 2.00, NULL, NULL),
	(1012854, 'ميخ کوب', 1, 0, 25.00, NULL, NULL),
	(1012855, 'پرده پايه دار', 1, 0, 1.00, NULL, NULL),
	(1012856, 'طبق بالا', 1, 0, 4.00, NULL, NULL),
	(1012857, 'نوار تيوب', 1, 0, 4.00, NULL, NULL),
	(1012858, 'کپسول گاز', 1, 0, 113.00, NULL, NULL),
	(1012859, 'زونکن5 ', 1, 0, 185.00, NULL, NULL),
	(1012860, 'تيوب', 1, 0, 4.00, NULL, NULL),
	(1012861, 'کارتريج ليزري', 1, 0, 1.00, NULL, NULL),
	(1012862, 'کارتريج 725', 1, 0, 14.00, NULL, NULL),
	(1012863, 'مدادhb', 1, 0, 42.00, NULL, NULL),
	(1012864, 'جاي سوزن ته گرد', 1, 0, 30.00, NULL, NULL),
	(1012865, 'کارتريج83', 1, 0, 15.00, NULL, NULL),
	(1012866, 'کارتريج53', 1, 0, 15.00, NULL, NULL),
	(1012867, 'کارتريج 1200', 1, 0, 1.00, NULL, NULL),
	(1012868, 'لاستيک قامه', 1, 0, 2.00, NULL, NULL),
	(1012869, 'فلاکس چاي', 1, 0, 1.00, NULL, NULL),
	(1012870, 'مانيتور', 1, 0, 3.00, NULL, NULL),
	(1012871, 'فيلتر هوا سوزوکي', 1, 0, 35.00, NULL, NULL),
	(1012872, 'فيلتر روغن سوزوکي', 1, 0, 21.00, NULL, NULL),
	(1012873, 'کارتريج 05', 1, 0, 1.00, NULL, NULL),
	(1012874, 'پرينتر  تک کاره 12آ', 12, 0, 1.00, NULL, NULL),
	(1012875, 'صابون', 1, 0, 0.00, '2024-01-31 11:47:09', '2024-01-31 11:47:09'),
	(1012876, 'حولی', 1, 0, 0.00, '2024-01-31 11:52:28', '2024-01-31 11:52:28'),
	(1012877, 'صابون 2', 16, 0, 0.00, '2024-01-31 11:58:08', '2024-01-31 11:58:08'),
	(1012878, 'gh', 5, 0, 0.00, '2024-02-09 06:37:00', '2024-02-09 06:37:00');

-- Dumping structure for table anbar.kalatypes
CREATE TABLE IF NOT EXISTS `kalatypes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.kalatypes: ~26 rows (approximately)
INSERT INTO `kalatypes` (`id`, `type`, `created_at`, `updated_at`) VALUES
	(1, 'عدد', NULL, NULL),
	(2, 'بسته', NULL, NULL),
	(3, 'کیلو', NULL, NULL),
	(4, 'حلقه', NULL, NULL),
	(5, 'کارتن', NULL, NULL),
	(6, 'لیتر', NULL, NULL),
	(7, 'متر', NULL, NULL),
	(8, 'تخته', NULL, NULL),
	(9, 'جلد', NULL, NULL),
	(10, 'برگ', NULL, NULL),
	(11, 'دست', NULL, NULL),
	(12, 'دستگاه', NULL, NULL),
	(13, 'رول', NULL, NULL),
	(14, 'کیسه', NULL, NULL),
	(15, 'شاخه', NULL, NULL),
	(16, 'قوطی', NULL, NULL),
	(17, 'قالب', NULL, NULL),
	(18, 'کلاف', NULL, NULL),
	(19, 'جفت', NULL, NULL),
	(20, 'حلب', NULL, NULL),
	(21, 'ورق', NULL, NULL),
	(22, 'سرویس', NULL, NULL),
	(23, 'سری', NULL, NULL),
	(24, 'جعبه', NULL, NULL),
	(25, 'اصله', NULL, NULL),
	(26, 'بلوک', NULL, NULL);

-- Dumping structure for table anbar.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.migrations: ~0 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2023_11_17_123848_create_kalas_table', 1),
	(6, '2023_11_17_142439_create_usertypes_table', 1),
	(7, '2023_11_17_182836_create_kalatypes_table', 1),
	(8, '2023_12_03_165928_create_drafts_table', 1),
	(9, '2023_12_18_133540_create_receipts_table', 1),
	(10, '2023_12_18_154452_create_receipt_drafts_table', 1),
	(11, '2023_12_19_145742_create_resids_table', 1),
	(12, '2023_12_28_123134_create_requests_table', 1),
	(13, '2023_12_28_123919_create_requestkalas_table', 1),
	(14, '2024_01_02_151257_create_orders_table', 1),
	(15, '2024_01_02_151324_create_order_havales_table', 1),
	(16, '2024_01_02_152406_create_order_drafts_table', 1);

-- Dumping structure for table anbar.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `asker` int NOT NULL,
  `delivery` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `request_id` bigint DEFAULT NULL,
  `is_moaven` tinyint(1) NOT NULL DEFAULT '0',
  `is_zihesab` tinyint(1) NOT NULL DEFAULT '0',
  `moaven_id` int DEFAULT NULL,
  `zihesab_id` int DEFAULT NULL,
  `iszihesab_checked` tinyint(1) NOT NULL DEFAULT '0',
  `ismoaven_checked` tinyint(1) NOT NULL DEFAULT '0',
  `is_archived` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1009 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.orders: ~9 rows (approximately)
INSERT INTO `orders` (`id`, `user_id`, `asker`, `delivery`, `request_id`, `is_moaven`, `is_zihesab`, `moaven_id`, `zihesab_id`, `iszihesab_checked`, `ismoaven_checked`, `is_archived`, `created_at`, `updated_at`) VALUES
	(1000, 112, 112, 'محسن علی محمید', NULL, 1, 1, 101, 102, 1, 1, 0, '2024-01-25 16:33:00', '2024-01-26 04:14:20'),
	(1001, 112, 4, 'شسی', NULL, 1, 1, 101, 102, 1, 1, 1, '2024-01-25 16:33:46', '2024-02-10 09:14:12'),
	(1002, 112, 4, 'شسی', NULL, 1, 1, 101, 102, 1, 1, 0, '2024-01-26 05:31:45', '2024-01-26 05:33:08'),
	(1003, 112, 4, 'موسی زاده', NULL, 0, 0, NULL, NULL, 1, 0, 0, '2024-01-26 06:35:12', '2024-01-26 08:13:16'),
	(1004, 112, 101, 'شسیشس', 1001, 0, 1, NULL, 102, 1, 1, 1, '2024-01-26 06:40:04', '2024-01-26 08:22:56'),
	(1005, 112, 4, 'حاجی', NULL, 0, 0, NULL, NULL, 0, 0, 0, '2024-01-26 15:39:42', '2024-01-26 15:39:42'),
	(1006, 112, 101, 'خدایی', 1001, 0, 0, NULL, NULL, 0, 0, 0, '2024-01-26 16:17:28', '2024-01-26 16:17:28'),
	(1007, 112, 4, 'الله وردی', 1002, 0, 0, NULL, NULL, 1, 0, 1, '2024-01-26 16:20:25', '2024-01-27 13:07:41'),
	(1008, 112, 1, 'فلانی', 1007, 1, 1, 101, 102, 1, 1, 1, '2024-01-27 13:10:21', '2024-01-29 10:10:47');

-- Dumping structure for table anbar.order_drafts
CREATE TABLE IF NOT EXISTS `order_drafts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kala_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `asker` int NOT NULL,
  `delivery` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `request_id` bigint DEFAULT NULL,
  `numbers` double(10,2) unsigned NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` double(12,2) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_drafts_kala_id_foreign` (`kala_id`),
  KEY `order_drafts_user_id_foreign` (`user_id`),
  CONSTRAINT `order_drafts_kala_id_foreign` FOREIGN KEY (`kala_id`) REFERENCES `kalas` (`id`),
  CONSTRAINT `order_drafts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1036 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.order_drafts: ~0 rows (approximately)

-- Dumping structure for table anbar.order_havales
CREATE TABLE IF NOT EXISTS `order_havales` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `orders_id` bigint unsigned NOT NULL,
  `kala_id` bigint unsigned NOT NULL,
  `numbers` double(10,2) unsigned NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` double(12,2) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_havales_orders_id_foreign` (`orders_id`),
  KEY `order_havales_kala_id_foreign` (`kala_id`),
  CONSTRAINT `order_havales_kala_id_foreign` FOREIGN KEY (`kala_id`) REFERENCES `kalas` (`id`),
  CONSTRAINT `order_havales_orders_id_foreign` FOREIGN KEY (`orders_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1029 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.order_havales: ~29 rows (approximately)
INSERT INTO `order_havales` (`id`, `orders_id`, `kala_id`, `numbers`, `description`, `price`, `created_at`, `updated_at`) VALUES
	(1000, 1000, 1012806, 5.00, NULL, 0.00, '2024-01-25 16:33:00', '2024-01-25 16:33:00'),
	(1001, 1000, 1012809, 10.00, NULL, 0.00, '2024-01-25 16:33:00', '2024-01-25 16:33:00'),
	(1002, 1000, 1012849, 4.00, NULL, 0.00, '2024-01-25 16:33:00', '2024-01-25 16:33:00'),
	(1003, 1001, 1012810, 40.00, 'یسشبشسی', 78787.00, '2024-01-25 16:33:46', '2024-01-25 16:35:06'),
	(1004, 1002, 1012805, 80.00, NULL, 0.00, '2024-01-26 05:31:45', '2024-01-26 05:33:08'),
	(1005, 1002, 1012809, 900.00, NULL, 0.00, '2024-01-26 05:31:45', '2024-01-26 05:31:45'),
	(1006, 1002, 1012810, 5.00, NULL, 78787.00, '2024-01-26 05:31:45', '2024-01-26 05:31:45'),
	(1007, 1003, 1012807, 5.00, NULL, 0.00, '2024-01-26 06:35:12', '2024-01-26 06:35:12'),
	(1008, 1003, 1012810, 55.00, NULL, 78787.00, '2024-01-26 06:35:12', '2024-01-26 06:35:12'),
	(1009, 1003, 1012855, 1.00, NULL, 0.00, '2024-01-26 06:35:12', '2024-01-26 06:35:12'),
	(1010, 1004, 1012807, 2.00, NULL, 0.00, '2024-01-26 06:40:04', '2024-01-26 06:40:04'),
	(1011, 1004, 1012828, 10.00, NULL, 0.00, '2024-01-26 06:40:04', '2024-01-26 06:40:04'),
	(1012, 1004, 1012868, 1.00, NULL, 0.00, '2024-01-26 06:40:04', '2024-01-26 06:40:04'),
	(1013, 1004, 1012865, 10.00, NULL, 0.00, '2024-01-26 06:40:04', '2024-01-26 06:40:04'),
	(1014, 1005, 1012845, 3.00, 'سیبسیبسیب یسبشس ی', 0.00, '2024-01-26 15:39:42', '2024-01-26 15:39:42'),
	(1015, 1005, 1012868, 1.00, 'شسیشسی شسیشسیشسی', 0.00, '2024-01-26 15:39:42', '2024-01-26 15:39:42'),
	(1016, 1006, 1012807, 2.00, NULL, 0.00, '2024-01-26 16:17:28', '2024-01-26 16:17:28'),
	(1017, 1006, 1012828, 10.00, NULL, 0.00, '2024-01-26 16:17:28', '2024-01-26 16:17:28'),
	(1018, 1006, 1012868, 1.00, NULL, 0.00, '2024-01-26 16:17:28', '2024-01-26 16:17:28'),
	(1019, 1006, 1012865, 10.00, NULL, 0.00, '2024-01-26 16:17:28', '2024-01-26 16:17:28'),
	(1020, 1007, 1012807, 5.00, NULL, 0.00, '2024-01-26 16:20:25', '2024-01-26 16:20:25'),
	(1021, 1007, 1012810, 55.00, NULL, 78787.00, '2024-01-26 16:20:25', '2024-01-26 16:20:25'),
	(1022, 1007, 1012855, 1.00, NULL, 0.00, '2024-01-26 16:20:25', '2024-01-26 16:20:25'),
	(1023, 1008, 1012806, 10.00, NULL, 0.00, '2024-01-27 13:10:21', '2024-01-27 13:10:21'),
	(1024, 1008, 1012808, 2.00, NULL, 0.00, '2024-01-27 13:10:21', '2024-01-27 13:10:21'),
	(1025, 1006, 1012803, 5.00, NULL, 0.00, '2024-02-10 10:34:32', '2024-02-10 10:34:32'),
	(1027, 1006, 1012853, 4.00, NULL, 0.00, '2024-02-10 10:34:59', '2024-02-10 10:34:59');

-- Dumping structure for table anbar.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.password_reset_tokens: ~0 rows (approximately)

-- Dumping structure for table anbar.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.personal_access_tokens: ~0 rows (approximately)

-- Dumping structure for table anbar.receipts
CREATE TABLE IF NOT EXISTS `receipts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `delivery` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_moaven` tinyint(1) NOT NULL DEFAULT '0',
  `is_zihesab` tinyint(1) NOT NULL DEFAULT '0',
  `moaven_id` int NOT NULL,
  `zihesab_id` int NOT NULL,
  `iszihesab_checked` tinyint(1) NOT NULL DEFAULT '0',
  `ismoaven_checked` tinyint(1) NOT NULL DEFAULT '0',
  `is_archived` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `receipts_user_id_foreign` (`user_id`),
  CONSTRAINT `receipts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1022 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.receipts: ~9 rows (approximately)
INSERT INTO `receipts` (`id`, `user_id`, `delivery`, `is_moaven`, `is_zihesab`, `moaven_id`, `zihesab_id`, `iszihesab_checked`, `ismoaven_checked`, `is_archived`, `created_at`, `updated_at`) VALUES
	(1012, 1, 'قدرتی', 1, 0, 101, 0, 0, 0, 0, '2023-12-21 05:42:34', '2023-12-21 05:42:34'),
	(1014, 1, 'قدرتی', 1, 1, 118, 102, 0, 1, 0, '2023-12-21 05:45:02', '2024-02-02 05:45:34'),
	(1015, 1, 'قدرتی', 1, 1, 101, 102, 0, 0, 1, '2023-12-23 13:34:46', '2024-01-29 09:33:33'),
	(1016, 4, 'قدرتی', 1, 1, 101, 102, 0, 1, 1, '2023-12-24 15:59:10', '2024-01-25 16:22:53'),
	(1017, 4, 'قدرتی', 1, 1, 101, 102, 1, 1, 1, '2023-12-26 15:42:14', '2024-01-26 04:11:23'),
	(1018, 4, 'سف اله قدرتی', 1, 1, 101, 102, 1, 1, 1, '2024-01-25 16:10:41', '2024-01-29 10:20:45'),
	(1019, 4, 'قدرتی2', 0, 0, 0, 0, 0, 0, 1, '2024-01-26 15:32:06', '2024-01-26 15:32:18'),
	(1020, 4, 'سیق', 0, 0, 0, 0, 0, 0, 0, '2024-01-27 09:15:14', '2024-01-27 09:15:14'),
	(1021, 4, 'fdgdfg', 0, 0, 0, 0, 0, 0, 0, '2024-02-09 04:47:54', '2024-02-09 04:47:54');

-- Dumping structure for table anbar.receipt_drafts
CREATE TABLE IF NOT EXISTS `receipt_drafts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kala_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `delivery` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `numbers` double(10,2) unsigned NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` double(12,2) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `receipt_drafts_kala_id_foreign` (`kala_id`),
  KEY `receipt_drafts_user_id_foreign` (`user_id`),
  CONSTRAINT `receipt_drafts_kala_id_foreign` FOREIGN KEY (`kala_id`) REFERENCES `kalas` (`id`),
  CONSTRAINT `receipt_drafts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1010 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.receipt_drafts: ~0 rows (approximately)
INSERT INTO `receipt_drafts` (`id`, `kala_id`, `user_id`, `delivery`, `numbers`, `description`, `price`, `created_at`, `updated_at`) VALUES
	(1009, 1012810, 4, 'قدرتی', 5.00, NULL, 12.00, '2024-02-09 05:10:59', '2024-02-09 05:10:59');

-- Dumping structure for table anbar.requestkalas
CREATE TABLE IF NOT EXISTS `requestkalas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_id` bigint unsigned NOT NULL,
  `kala_id` bigint unsigned NOT NULL,
  `request_number` double(8,2) NOT NULL,
  `accepted_number` double(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `requestkalas_request_id_foreign` (`request_id`),
  KEY `requestkalas_kala_id_foreign` (`kala_id`),
  CONSTRAINT `requestkalas_kala_id_foreign` FOREIGN KEY (`kala_id`) REFERENCES `kalas` (`id`),
  CONSTRAINT `requestkalas_request_id_foreign` FOREIGN KEY (`request_id`) REFERENCES `requests` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1024 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.requestkalas: ~20 rows (approximately)
INSERT INTO `requestkalas` (`id`, `request_id`, `kala_id`, `request_number`, `accepted_number`, `created_at`, `updated_at`) VALUES
	(1000, 1000, 1012803, 5.00, 5.00, '2024-01-25 15:59:40', '2024-01-25 16:07:42'),
	(1001, 1000, 1012807, 10.00, 10.00, '2024-01-25 15:59:40', '2024-01-25 16:07:42'),
	(1002, 1000, 1012809, 1.00, 2.00, '2024-01-25 15:59:40', '2024-01-25 16:07:42'),
	(1003, 1001, 1012807, 10.00, 2.00, '2024-01-26 04:25:25', '2024-01-26 04:25:42'),
	(1004, 1001, 1012828, 10.00, 10.00, '2024-01-26 04:25:25', '2024-01-26 04:25:42'),
	(1005, 1001, 1012868, 1.00, 1.00, '2024-01-26 04:25:25', '2024-01-26 04:25:42'),
	(1006, 1001, 1012865, 1.00, 10.00, '2024-01-26 04:25:25', '2024-01-26 04:25:42'),
	(1007, 1002, 1012807, 2000.00, 5.00, '2024-01-26 04:33:32', '2024-01-26 04:35:35'),
	(1008, 1002, 1012810, 55.00, 55.00, '2024-01-26 04:33:32', '2024-01-26 04:35:35'),
	(1009, 1002, 1012855, 8000.00, 1.00, '2024-01-26 04:33:32', '2024-01-26 04:35:35'),
	(1010, 1003, 1012807, 80.00, NULL, '2024-01-26 04:38:52', '2024-01-26 04:38:52'),
	(1011, 1003, 1012810, 50000.00, NULL, '2024-01-26 04:38:52', '2024-01-26 04:38:52'),
	(1012, 1003, 1012811, 22000.00, NULL, '2024-01-26 04:38:52', '2024-01-26 04:38:52'),
	(1013, 1004, 1012806, 300.00, 200.00, '2024-01-26 05:36:53', '2024-01-26 05:51:46'),
	(1014, 1005, 1012805, 5.00, 5.00, '2024-01-26 15:27:49', '2024-01-27 13:11:31'),
	(1015, 1005, 1012810, 5.00, 5.00, '2024-01-26 15:27:49', '2024-01-27 13:11:31'),
	(1016, 1005, 1012827, 1.00, 1.00, '2024-01-26 15:27:49', '2024-01-27 13:11:31'),
	(1017, 1005, 1012864, 20.00, 20.00, '2024-01-26 15:27:49', '2024-01-27 13:11:31'),
	(1018, 1006, 1012837, 5.00, 5.00, '2024-01-27 09:11:14', '2024-01-27 13:07:05'),
	(1019, 1006, 1012839, 20.00, 8.00, '2024-01-27 09:11:14', '2024-01-27 13:07:05'),
	(1021, 1007, 1012806, 10.00, 10.00, '2024-01-27 09:18:27', '2024-01-27 13:03:05'),
	(1022, 1007, 1012808, 2.00, 2.00, '2024-01-27 09:18:27', '2024-01-27 13:03:05'),
	(1023, 1008, 1012873, 5.00, NULL, '2024-01-28 16:36:59', '2024-01-28 16:36:59');

-- Dumping structure for table anbar.requests
CREATE TABLE IF NOT EXISTS `requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `is_moaven` tinyint(1) NOT NULL DEFAULT '0',
  `is_zihesab` tinyint(1) NOT NULL DEFAULT '0',
  `moaven_id` int NOT NULL,
  `zihesab_id` int NOT NULL,
  `iszihesab_checked` tinyint(1) NOT NULL DEFAULT '0',
  `ismoaven_checked` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `requests_user_id_foreign` (`user_id`),
  CONSTRAINT `requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1009 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.requests: ~9 rows (approximately)
INSERT INTO `requests` (`id`, `user_id`, `is_moaven`, `is_zihesab`, `moaven_id`, `zihesab_id`, `iszihesab_checked`, `ismoaven_checked`, `created_at`, `updated_at`) VALUES
	(1000, 1, 1, 1, 1, 101, 1, 1, '2024-01-25 15:59:40', '2024-01-26 04:35:25'),
	(1001, 101, 1, 1, 102, 102, 1, 1, '2024-01-26 04:25:25', '2024-01-26 04:35:19'),
	(1002, 4, 1, 1, 102, 102, 1, 1, '2024-01-26 04:33:32', '2024-01-26 04:38:06'),
	(1003, 1, 0, 0, 0, 0, 1, 0, '2024-01-26 04:38:52', '2024-01-26 05:34:05'),
	(1004, 102, 0, 1, 102, 102, 1, 1, '2024-01-26 05:36:53', '2024-01-26 05:52:03'),
	(1005, 1, 0, 1, 0, 102, 1, 0, '2024-01-26 15:27:49', '2024-01-27 13:11:31'),
	(1006, 1, 0, 1, 0, 102, 1, 1, '2024-01-27 09:11:14', '2024-01-27 13:12:18'),
	(1007, 1, 1, 1, 102, 102, 1, 1, '2024-01-27 09:18:27', '2024-01-27 13:09:21'),
	(1008, 101, 0, 0, 0, 0, 0, 0, '2024-01-28 16:36:59', '2024-01-28 16:36:59');

-- Dumping structure for table anbar.resids
CREATE TABLE IF NOT EXISTS `resids` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `Receipt_id` bigint unsigned NOT NULL,
  `kala_id` bigint unsigned NOT NULL,
  `numbers` double(10,2) unsigned NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` double(12,2) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `resids_receipt_id_foreign` (`Receipt_id`),
  KEY `resids_kala_id_foreign` (`kala_id`),
  CONSTRAINT `resids_kala_id_foreign` FOREIGN KEY (`kala_id`) REFERENCES `kalas` (`id`),
  CONSTRAINT `resids_receipt_id_foreign` FOREIGN KEY (`Receipt_id`) REFERENCES `receipts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1022 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.resids: ~38 rows (approximately)
INSERT INTO `resids` (`id`, `Receipt_id`, `kala_id`, `numbers`, `description`, `price`, `created_at`, `updated_at`) VALUES
	(21, 1012, 1012804, 1.00, NULL, 987456.00, '2023-12-21 05:42:34', '2023-12-21 05:42:34'),
	(23, 1014, 1012809, 5.54, 'بلیب324سبasdsad', 544578.00, '2023-12-21 05:45:02', '2023-12-21 05:45:02'),
	(33, 1015, 1012802, 0.00, 'dfg777', 456.00, '2023-12-23 13:34:46', '2024-02-09 05:26:47'),
	(34, 1015, 1012803, 100.00, 'jydd', 1500100.00, '2023-12-23 13:34:46', '2023-12-23 13:58:09'),
	(35, 1015, 1012808, 2.00, 'یسبسیب', 100000100.00, '2023-12-23 13:34:46', '2023-12-23 13:58:09'),
	(36, 1015, 1012847, 11.00, 'یسب', 300000000.00, '2023-12-23 13:34:46', '2023-12-23 13:58:09'),
	(37, 1015, 1012848, 11.00, 'سیب', 10000001.00, '2023-12-23 13:34:46', '2023-12-23 13:58:09'),
	(38, 1015, 1012851, 111.00, 'سیب', 5000001.00, '2023-12-23 13:34:46', '2023-12-23 13:58:09'),
	(39, 1015, 1012873, 2.00, 'سیبسیب', 50000000.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(40, 1015, 1012868, 5.00, 'سیبسیب', 850000.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(41, 1015, 1012865, 5.00, NULL, 15000000.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(42, 1015, 1012863, 100.00, NULL, 1000000.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(43, 1015, 1012870, 1.00, 'یسبسیب', 50000000.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(44, 1015, 1012836, 3.00, NULL, 15000000.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(45, 1015, 1012805, 1.00, NULL, 1584111.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(46, 1015, 1012806, 4.00, NULL, 452147.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(47, 1015, 1012809, 3.00, NULL, 4522245.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(48, 1015, 1012810, 4.00, NULL, 5465464.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(49, 1015, 1012811, 45.00, NULL, 4564678.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(50, 1015, 1012813, 78.00, NULL, 4546456.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(51, 1015, 1012814, 45645.00, NULL, 5678.00, '2023-12-23 13:34:46', '2023-12-23 13:34:46'),
	(52, 1015, 1012816, 5234.00, 'gfdg', 123.00, '2023-12-23 13:34:46', '2023-12-26 09:08:27'),
	(53, 1015, 1012807, 54614.00, 'شسنتیمنسشیمنتشسیمنتشمنس\r\nسشی\r\nسشی\r\nسشیشس\r\nیی تمنشتس یمن شیس شسی', 5441.00, '2023-12-23 13:34:46', '2023-12-26 09:08:27'),
	(54, 1016, 1012803, 5.00, NULL, 132432.00, '2023-12-24 15:59:10', '2023-12-24 15:59:10'),
	(55, 1017, 1012807, 6.00, NULL, 0.00, '2023-12-26 15:42:14', '2023-12-26 15:42:14'),
	(1000, 1018, 1012807, 1.00, NULL, 478.00, '2024-01-25 16:10:41', '2024-01-25 16:10:41'),
	(1001, 1018, 1012810, 45.00, NULL, 78787.00, '2024-01-25 16:10:41', '2024-01-25 16:10:41'),
	(1002, 1018, 1012840, 45.00, NULL, 8778.00, '2024-01-25 16:10:41', '2024-01-25 16:10:41'),
	(1003, 1018, 1012841, 45.00, NULL, 454554.00, '2024-01-25 16:10:41', '2024-01-25 16:10:41'),
	(1004, 1019, 1012805, 2.00, 'تحویل فلانی شود', 85074.00, '2024-01-26 15:32:06', '2024-01-26 15:32:06'),
	(1005, 1019, 1012836, 5.00, 'خوب نبود ایراد داشت', 100000.00, '2024-01-26 15:32:06', '2024-01-26 15:32:06'),
	(1007, 1020, 1012807, 2.00, NULL, 457577.00, '2024-01-27 09:15:14', '2024-01-27 09:15:14'),
	(1010, 1021, 1012805, 5.00, NULL, 8796754.00, '2024-02-09 05:44:19', '2024-02-09 05:44:19'),
	(1014, 1021, 1012802, 5.00, NULL, 5478754.00, '2024-02-09 05:54:00', '2024-02-09 05:54:00'),
	(1015, 1021, 1012810, 2.00, NULL, 546578.00, '2024-02-09 05:55:52', '2024-02-09 05:55:52'),
	(1016, 1021, 1012811, 5.00, NULL, 484897.00, '2024-02-09 05:57:29', '2024-02-09 05:57:29'),
	(1017, 1021, 1012812, 2.00, NULL, 452417.00, '2024-02-09 06:32:19', '2024-02-09 06:32:19'),
	(1018, 1021, 1012878, 0.00, NULL, 4.00, '2024-02-09 06:37:16', '2024-02-09 06:37:16'),
	(1019, 1021, 1012803, 0.00, NULL, 45.00, '2024-02-09 06:39:11', '2024-02-09 06:39:11'),
	(1020, 1021, 1012817, 0.00, NULL, 457.00, '2024-02-09 06:39:27', '2024-02-09 06:39:27'),
	(1021, 1021, 1012815, 5.00, NULL, 478941.00, '2024-02-10 09:10:07', '2024-02-10 09:10:07');

-- Dumping structure for table anbar.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `usertype_id` bigint unsigned NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=124 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.users: ~15 rows (approximately)
INSERT INTO `users` (`id`, `username`, `name`, `position`, `email`, `usertype_id`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `is_active`) VALUES
	(1, 'm', 'asdasd', 'Prof.', 'stanford16@example.org', 6, '2023-12-15 08:23:17', '$2y$12$wIjsvYjBAwT2MkeTDpFAuuw8qCp6LC/3KGgP1ff4ash8GUm2E2b3i', 'sCl7Pi2kCLLjWQwjq9yVjWirz97mh1WFPejMmBD4H5pUbTQoqFaoysNGCQFS', '2023-12-15 08:23:17', '2023-12-15 08:23:17', 1),
	(4, 'resid', 'موسی شیرعلیزاده', 'Prof.', 'stanford216@example.org', 4, '2023-12-15 08:23:17', '$2y$12$wIjsvYjBAwT2MkeTDpFAuuw8qCp6LC/3KGgP1ff4ash8GUm2E2b3i', 'V6JpXqiGCfjqLDZfZ5eKBmaMFkz3gpZBOMY9N9imgMkfZk6HI5EDB9qSYJ2A', '2023-12-15 08:23:17', '2023-12-15 08:23:17', 1),
	(101, 'taf', 'علی تفرجی2ss', 'معاون', 'stanford2216@example.org22sd', 2, '2023-12-15 08:23:17', '$2y$12$wIjsvYjBAwT2MkeTDpFAuuw8qCp6LC/3KGgP1ff4ash8GUm2E2b3i', 'A3GKlK8zWFtPXOjatPFjW6ywAiLVPnlB6BZK9V4amSjMbSz8uL2j7qWxwpnw', '2023-12-15 08:23:17', '2024-02-08 12:03:17', 1),
	(102, 'mod', 'حسین مدبرزاده', 'ذیحساب', 'stanford22162@example.org', 3, '2023-12-15 08:23:17', '$2y$12$wIjsvYjBAwT2MkeTDpFAuuw8qCp6LC/3KGgP1ff4ash8GUm2E2b3i', 'hJt2AcMUFJb0IYdFppUEVvCMrbWGelhXCZHvd3mL7BtXUEFs3sEkXTzjw9Zk', '2023-12-15 08:23:17', '2024-02-12 15:44:05', 0),
	(112, 'hav', 'محدث', 'اموال', 'stanford22216@example.org', 5, '2023-12-15 08:23:17', '$2y$12$wIjsvYjBAwT2MkeTDpFAuuw8qCp6LC/3KGgP1ff4ash8GUm2E2b3i', 'O1duAjT5fKLnHktIpsNXTvKdlv5xh7oHwJGgYOJWBTLbmpminXnZINoFTwhb', '2023-12-15 08:23:17', '2023-12-15 08:23:17', 1),
	(114, 'admin', 'محسن علیمحمدی', 'ادمین', 'stanf2222ord216@example.org', 1, '2023-12-15 08:23:17', '$2y$12$wIjsvYjBAwT2MkeTDpFAuuw8qCp6LC/3KGgP1ff4ash8GUm2E2b3i', '8Y0oW0vjpwX6B3Eohf0tlq6EyaQYGzIC7ZbkunJ6Dz3VVEca9PkD9BLUEiTa', '2023-12-15 08:23:17', '2024-02-12 13:07:32', 1),
	(115, 'hel', 'انباردار2', 'انباردار', 'gfdjk@gmail.com', 4, NULL, '$2y$12$15EfHm4uT0uGNkdvNQCWcueeSDXGmbEZBy9DhK7XfGZ1JXEiGiOy2', NULL, '2024-02-02 05:31:04', '2024-02-12 15:45:10', 1),
	(116, 'mohi', 'محسن 2', 'مهندسی', 'gfdjk@gmsail.com', 4, NULL, '$2y$12$wIjsvYjBAwT2MkeTDpFAuuw8qCp6LC/3KGgP1ff4ash8GUm2E2b3i', NULL, '2024-02-02 05:36:05', '2024-02-12 11:56:25', 0),
	(117, 'محسن', 'علی محمدی', 'فناوری', 'vb.moh2sen2@gmail.com', 6, NULL, '$2y$12$FpGSHlkGbNN9EmQe3Ajo.eJCNhWiA6khOHK0.mpo/ZtymCUgVstsS', NULL, '2024-02-02 05:43:13', '2024-02-02 05:43:13', 0),
	(118, 'موسی', 'قاسم موسی زداده', 'رئیس فناوری', 'vb.moh2se22n2@gmail.com', 2, NULL, '$2y$12$MiaoOYxLyCpJX7CmelRS3OUr9WR.wb5XUaXGb2Z9O5LkupSpaLySu', NULL, '2024-02-02 05:44:56', '2024-02-02 05:44:56', 0),
	(119, 'dsf', 'dsf', 'fdg', 'glover.gloria@hotmail.com', 6, NULL, '$2y$12$xKN99lh2Gmom2888FKTvCOVdNYnECixKIZZ.0pymEBhcub5Ez.NIG', NULL, '2024-02-05 09:36:06', '2024-02-05 09:36:06', 0),
	(120, 'yyy', 'gfhgf', 'jhkh', 'mattie.morar@ohara.com', 2, NULL, '$2y$12$8XGIJyIePJ2qgG/FCOqsZeyQy0iIo3w5b2czU41a2VqWJ9qoNQV/m', NULL, '2024-02-05 09:37:02', '2024-02-05 09:37:02', 0),
	(121, 'tytr', 'try', '5464', 'conroy.dennis@lockman.net', 6, NULL, '$2y$12$FO2fwhbOqt9O2cHxgI8crO9dYhb1fe/iw6vVRs7P/UJxQegYGcy1.', NULL, '2024-02-05 09:43:08', '2024-02-05 09:43:08', 0),
	(122, 'tytrty', 'try', '5464', 'conrotyy.dennis@lockman.net', 6, NULL, '$2y$12$0QlAcWEtqpABkrWNP0qD8.ItgzU9FonQutru7lpBAVZt7ZKy2rGu.', NULL, '2024-02-05 09:45:31', '2024-02-05 09:45:31', 0),
	(123, 'sdf', 'dsf', 'erte', 'uriel.reichel@yahoo.com', 6, NULL, '$2y$12$qANqa6zbEFLeX2FDct3wROMbUkfOOeBFMnpknjjek8B8cPkHfL2TO', NULL, '2024-02-07 11:46:55', '2024-02-07 11:46:55', 0);

-- Dumping structure for table anbar.usertypes
CREATE TABLE IF NOT EXISTS `usertypes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table anbar.usertypes: ~6 rows (approximately)
INSERT INTO `usertypes` (`id`, `type`, `created_at`, `updated_at`) VALUES
	(1, 'admin', '2023-12-15 08:22:08', '2023-12-15 08:22:08'),
	(2, 'مقام مجاز', '2023-12-15 08:22:49', '2023-12-15 08:22:49'),
	(3, 'ذیحساب', '2023-12-15 08:23:17', '2023-12-15 08:23:17'),
	(4, 'انباردار', NULL, NULL),
	(5, 'اموال دار', NULL, NULL),
	(6, 'کاربر ثبت درخواست', NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
