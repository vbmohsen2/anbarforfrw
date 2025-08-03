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

-- Dumping data for table anbar.users: ~2 rows (approximately)
INSERT INTO `users` (`id`, `username`, `name`, `position`, `email`, `usertype_id`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'm', 'asdasd', 'Prof.', 'stanford16@example.org', 6, '2023-12-15 08:23:17', '$2y$12$wIjsvYjBAwT2MkeTDpFAuuw8qCp6LC/3KGgP1ff4ash8GUm2E2b3i', '7wuErKbydUTCEhuK5sedpKjDbTpZ5lFAscO91VKGJED4hswt9H0OG7BetERx', '2023-12-15 08:23:17', '2023-12-15 08:23:17'),
	(4, 'resid', 'موسی شیرعلیزاده', 'Prof.', 'stanford216@example.org', 4, '2023-12-15 08:23:17', '$2y$12$wIjsvYjBAwT2MkeTDpFAuuw8qCp6LC/3KGgP1ff4ash8GUm2E2b3i', '7Xku4a6hpdi7MA3l08AbUFDncBcUSkHaMzW33N67nV3FDwabxirxQYOmdZEO', '2023-12-15 08:23:17', '2023-12-15 08:23:17');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
