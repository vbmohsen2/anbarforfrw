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

-- Dumping data for table anbar.drafts: ~2 rows (approximately)
INSERT INTO `drafts` (`id`, `kala_id`, `user_id`, `kala_name`, `request_number`, `created_at`, `updated_at`) VALUES
	(14, 1012804, 1, 'لاستيک 700/16', 999999.99, '2023-12-21 10:28:51', '2023-12-21 10:28:51'),
	(15, 1012805, 1, 'روغن موتور 50', 234234.00, '2023-12-21 10:29:02', '2023-12-21 10:29:02');

-- Dumping data for table anbar.failed_jobs: ~0 rows (approximately)

-- Dumping data for table anbar.kalas: ~73 rows (approximately)
INSERT INTO `kalas` (`id`, `name`, `kalatype_id`, `price`, `inventory`, `created_at`, `updated_at`) VALUES
	(1012802, 'واسکازين', 6, 0, 16.00, NULL, NULL),
	(1012803, 'لاستيک 750/16/16', 4, 0, 2.00, NULL, NULL),
	(1012804, 'لاستيک 700/16', 4, 0, 2.00, NULL, NULL),
	(1012805, 'روغن موتور 50', 6, 0, 200.00, NULL, NULL),
	(1012806, 'روغن موتور 40-5', 6, 0, 290.00, NULL, NULL),
	(1012807, 'روغن موتور 30-5', 6, 0, 145.00, NULL, NULL),
	(1012808, 'تنور گازي', 1, 0, 18.00, NULL, NULL),
	(1012809, 'روغن موتور 1540', 6, 0, 935.00, NULL, NULL),
	(1012810, 'لاستيک پژو 185/65/14', 4, 0, 6.00, NULL, NULL),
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
	(1012840, 'فيلتر روغن مزدا', 1, 0, 12.00, NULL, NULL),
	(1012841, 'فيلتر هواي مزدا', 1, 0, 9.00, NULL, NULL),
	(1012842, 'کابين سوزوکي', 1, 0, 4.00, NULL, NULL),
	(1012843, 'فيلتر روغن نيسان', 1, 0, 13.00, NULL, NULL),
	(1012844, 'لاستيک 185/65/15', 4, 0, 36.00, NULL, NULL),
	(1012845, 'روغن موتور 1040', 6, 0, 437.00, NULL, NULL),
	(1012846, 'فيلتر روغن فوتون', 1, 0, 7.00, NULL, NULL),
	(1012847, 'دنده 3', 1, 0, 1.00, NULL, NULL),
	(1012848, 'وب کم', 1, 0, 4.00, NULL, NULL),
	(1012849, 'روتر', 1, 0, 5.00, NULL, NULL),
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
	(1012874, 'پرينتر  تک کاره 12آ', 12, 0, 1.00, NULL, NULL);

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

-- Dumping data for table anbar.migrations: ~12 rows (approximately)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2023_11_17_123848_create_kalas_table', 1),
	(6, '2023_11_17_123919_create_requestkalas_table', 1),
	(7, '2023_11_17_142439_create_usertypes_table', 1),
	(8, '2023_11_17_182836_create_kalatypes_table', 1),
	(9, '2023_12_03_165928_create_drafts_table', 1),
	(10, '2023_12_18_133540_create_receipts_table', 1),
	(11, '2023_12_17_145742_create_resid_drafts_table', 1),
	(12, '2023_12_17_145742_create_resids_table', 1),
	(16, '2023_12_18_154452_create_receipt_drafts_table', 1),
	(19, '2023_12_28_123134_create_requests_table', 2);

-- Dumping data for table anbar.password_reset_tokens: ~0 rows (approximately)

-- Dumping data for table anbar.personal_access_tokens: ~0 rows (approximately)

-- Dumping data for table anbar.receipts: ~4 rows (approximately)
INSERT INTO `receipts` (`id`, `user_id`, `delivery`, `is_moaven`, `is_zihesab`, `created_at`, `updated_at`, `moaven_id`, `zihesab_id`) VALUES
	(1012, 1, 'قدرتی', 1, 0, '2023-12-21 05:42:34', '2023-12-21 05:42:34', 101, 0),
	(1014, 1, 'قدرتی', 0, 1, '2023-12-21 05:45:02', '2023-12-21 05:45:02', 101, 102),
	(1015, 1, 'قدرتی', 1, 1, '2023-12-23 13:34:46', '2023-12-23 13:34:46', 101, 102),
	(1016, 4, 'قدرتی', 1, 1, '2023-12-24 15:59:10', '2023-12-24 15:59:10', 101, 102),
	(1017, 4, 'قدرتی', 0, 0, '2023-12-26 15:42:14', '2023-12-26 15:42:14', 0, 0);

-- Dumping data for table anbar.receipt_drafts: ~0 rows (approximately)

-- Dumping data for table anbar.requests: ~0 rows (approximately)

-- Dumping data for table anbar.resids: ~23 rows (approximately)
INSERT INTO `resids` (`id`, `Receipt_id`, `kala_id`, `numbers`, `description`, `price`, `created_at`, `updated_at`) VALUES
	(21, 1012, 1012804, 1.00, NULL, 987456.00, '2023-12-21 05:42:34', '2023-12-21 05:42:34'),
	(23, 1014, 1012809, 5.54, 'بلیب324سبasdsad', 544578.00, '2023-12-21 05:45:02', '2023-12-21 05:45:02'),
	(33, 1015, 1012802, 277.00, 'dfg777', 15000007.00, '2023-12-23 13:34:46', '2023-12-23 13:57:23'),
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
	(55, 1017, 1012807, 6.00, NULL, 0.00, '2023-12-26 15:42:14', '2023-12-26 15:42:14');

-- Dumping data for table anbar.users: ~2 rows (approximately)
INSERT INTO `users` (`id`, `username`, `name`, `position`, `email`, `usertype_id`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'm', 'asdasd', 'Prof.', 'stanford16@example.org', 6, '2023-12-15 08:23:17', '$2y$12$wIjsvYjBAwT2MkeTDpFAuuw8qCp6LC/3KGgP1ff4ash8GUm2E2b3i', '7wuErKbydUTCEhuK5sedpKjDbTpZ5lFAscO91VKGJED4hswt9H0OG7BetERx', '2023-12-15 08:23:17', '2023-12-15 08:23:17'),
	(4, 'resid', 'موسی شیرعلیزاده', 'Prof.', 'stanford216@example.org', 4, '2023-12-15 08:23:17', '$2y$12$wIjsvYjBAwT2MkeTDpFAuuw8qCp6LC/3KGgP1ff4ash8GUm2E2b3i', '7Xku4a6hpdi7MA3l08AbUFDncBcUSkHaMzW33N67nV3FDwabxirxQYOmdZEO', '2023-12-15 08:23:17', '2023-12-15 08:23:17');

-- Dumping data for table anbar.usertypes: ~4 rows (approximately)
INSERT INTO `usertypes` (`id`, `type`, `created_at`, `updated_at`) VALUES
	(1, 'admin', '2023-12-15 08:22:08', '2023-12-15 08:22:08'),
	(2, '', '2023-12-15 08:22:49', '2023-12-15 08:22:49'),
	(3, '', '2023-12-15 08:23:17', '2023-12-15 08:23:17'),
	(4, 'انباردار', NULL, NULL),
	(6, 'کاربر عادی', NULL, NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
