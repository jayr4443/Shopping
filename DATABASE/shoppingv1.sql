-- --------------------------------------------------------
-- Host:                         172.30.5.8
-- Server version:               11.4.8-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.6.0.6793
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for cbk_shopping
CREATE DATABASE IF NOT EXISTS `cbk_shopping` /*!40100 DEFAULT CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci */;
USE `cbk_shopping`;

-- Dumping structure for table cbk_shopping.items
CREATE TABLE IF NOT EXISTS `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `srp` decimal(10,2) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `added_type` varchar(50) NOT NULL DEFAULT 'manual',
  `added_by` varchar(50) NOT NULL DEFAULT 'Jhonel',
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Dumping data for table cbk_shopping.items: ~8 rows (approximately)
INSERT INTO `items` (`id`, `code`, `name`, `description`, `category`, `unit`, `price`, `srp`, `image_path`, `created_at`, `added_type`, `added_by`) VALUES
	(1, 'DL0001', 'CHUCKY', 'CHUCKY BRIDE OF CHUCKY 11 LIFE SIZE REPLICA  NECA  Free UK Shipping RE-STOCK DUE AUGUST', 'CHUCKY', 'pcs', 35000.00, 30000.00, '684b85343fad0_cropped.jpg', '2025-06-13 01:56:04', 'manual', 'Jhonel G. Batac'),
	(2, 'SR001', 'Stanley Rotary Hammer 26Mm 800W WBits', 'High-Performance 800W motor for powerful concrete drilling solutions from 6mm-16mm drill bits', 'Electronics', 'pcs', 8248.00, 8000.00, '684b85bc5e9e9_cropped.jpg', '2025-06-13 01:58:20', 'manual', 'Jhonel G. Batac'),
	(3, 'ITEM001', 'DRILL', 'TEST', 'TEST', 'TEST', 20000.00, 20000.00, '684b8928ae9df_cropped.jpg', '2025-06-13 02:12:56', 'manual', 'Jhonel G. Batac'),
	(4, 'CODE1', 'NAME1', 'DESC1', 'CAT', 'PCS', 100.00, 90.00, '684b8a25bdd49_cropped.jpg', '2025-06-13 02:16:31', 'manual', 'Jhonel G. Batac'),
	(5, 'CODE2', 'NAME2', 'DESC2', 'CAT2', 'PCS', 100.00, 90.00, NULL, '2025-06-13 02:16:31', 'Upload', 'Jhonel'),
	(6, 'CODE3', 'NAME3', 'DESC3', 'CAT3', 'PCS', 100.00, 90.00, NULL, '2025-06-13 02:16:31', 'Upload', 'Jhonel'),
	(7, 'CODE4', 'NAME4', 'DESC4', 'CAT4', 'PCS', 100.00, 90.00, NULL, '2025-06-13 02:16:31', 'Upload', 'Jhonel'),
	(8, 'CODE5', 'NAME5', 'DESC5', 'CAT5', 'PCS', 100.00, 90.00, NULL, '2025-06-13 02:16:31', 'Upload', 'Jhonel');

-- Dumping structure for table cbk_shopping.reservations
CREATE TABLE IF NOT EXISTS `reservations` (
  `reserve_no` int(11) NOT NULL AUTO_INCREMENT,
  `employee_id` int(11) NOT NULL DEFAULT 0,
  `contact_no` varchar(20) DEFAULT NULL,
  `reserved_date` date NOT NULL,
  `comment` varchar(250) NOT NULL DEFAULT '',
  `prepared_date` date DEFAULT NULL,
  `instruction_for_claim` text DEFAULT NULL,
  `closed_date` date DEFAULT NULL,
  `modified_by` varchar(50) DEFAULT NULL,
  `modified_date` datetime DEFAULT NULL,
  `payment_type` enum('Cash','Salary Deduction') NOT NULL,
  `terms` int(11) DEFAULT 1,
  `sub_total` decimal(10,2) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `remarks` text DEFAULT NULL,
  `progress` varchar(50) DEFAULT 'Reserved',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`reserve_no`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Dumping data for table cbk_shopping.reservations: ~10 rows (approximately)
INSERT INTO `reservations` (`reserve_no`, `employee_id`, `contact_no`, `reserved_date`, `comment`, `prepared_date`, `instruction_for_claim`, `closed_date`, `modified_by`, `modified_date`, `payment_type`, `terms`, `sub_total`, `status`, `remarks`, `progress`, `created_at`) VALUES
	(1, 1, '09505056570', '2025-06-13', '', '2025-06-13', 'at ACBK 9th floor', '2025-06-13', 'Jhonel G. Batac', '2025-06-13 10:09:38', 'Cash', 1, 38000.00, 'Completed', 'Claimed', 'Closed', '2025-06-13 02:05:29'),
	(2, 1, '09505056570', '2025-06-13', '', NULL, NULL, '2025-06-13', 'Jhonel G. Batac', '2025-06-13 10:22:21', 'Cash', 1, 30000.00, 'Canceled', 'WALA', 'Closed', '2025-06-13 02:19:20'),
	(3, 9, '09090099090909', '2025-06-16', '', '2025-06-16', 'Deliver to Binondo', '2025-06-16', 'Randy P. Merete', '2025-06-16 13:44:55', 'Cash', 1, 90.00, 'Completed', 'Deliver 6-7-25', 'Closed', '2025-06-16 05:41:21'),
	(4, 9, '09090099090909', '2025-06-16', '', '2025-06-16', 'Look for Randy Acbk 9th floor to claim the Item', '2025-06-16', 'Randy P. Merete', '2025-06-16 15:28:40', 'Cash', 1, 90.00, 'Completed', 'Already claim and paid', 'Closed', '2025-06-16 07:26:28'),
	(5, 4, '09198973937', '2025-06-17', '', '2025-06-17', 'test', '2025-06-17', 'Jhonel G. Batac', '2025-06-17 15:00:05', 'Cash', 1, 38248.00, 'Completed', 'test', 'Closed', '2025-06-17 06:55:22'),
	(6, 9, '09090099090909', '2025-06-20', '', NULL, NULL, NULL, NULL, '2025-06-20 10:18:10', 'Cash', 1, 90.00, 'Pending', NULL, 'Reserved', '2025-06-20 02:18:10'),
	(7, 1, '09505056570', '2025-07-30', '', NULL, NULL, NULL, NULL, '2025-07-30 08:03:40', 'Cash', 1, 30000.00, 'Pending', NULL, 'Reserved', '2025-07-30 00:03:40'),
	(8, 10, '011', '2026-02-18', 'test', NULL, NULL, NULL, NULL, '2026-02-18 14:47:01', 'Cash', 1, 30000.00, 'Pending', NULL, 'Reserved', '2026-02-18 06:47:01'),
	(9, 10, '011', '2026-02-18', '', '2026-02-18', 'TAMBO WAREHOUSE', '2026-02-18', 'Jhonel G. Batac', '2026-02-18 15:42:46', 'Cash', 1, 20100.00, 'Completed', 'COMPLETE', 'Closed', '2026-02-18 07:37:40'),
	(10, 11, '09435131447', '2026-02-18', '', NULL, NULL, NULL, NULL, '2026-02-18 15:52:40', 'Cash', 1, 20090.00, 'Pending', NULL, 'Reserved', '2026-02-18 07:52:40');

-- Dumping structure for table cbk_shopping.reservation_items
CREATE TABLE IF NOT EXISTS `reservation_items` (
  `reserve_item_id` int(11) NOT NULL AUTO_INCREMENT,
  `reserve_no` int(11) NOT NULL,
  `item_code` int(11) NOT NULL DEFAULT 0,
  `qty` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`reserve_item_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Dumping data for table cbk_shopping.reservation_items: ~14 rows (approximately)
INSERT INTO `reservation_items` (`reserve_item_id`, `reserve_no`, `item_code`, `qty`, `price`) VALUES
	(1, 1, 2, 1, 8000.00),
	(2, 1, 1, 1, 30000.00),
	(3, 2, 1, 1, 30000.00),
	(4, 3, 4, 1, 90.00),
	(5, 4, 4, 1, 90.00),
	(6, 5, 2, 1, 8248.00),
	(7, 5, 1, 1, 30000.00),
	(8, 6, 4, 1, 90.00),
	(9, 7, 1, 1, 30000.00),
	(10, 8, 1, 1, 30000.00),
	(11, 9, 4, 1, 100.00),
	(12, 9, 3, 1, 20000.00),
	(13, 10, 4, 1, 90.00),
	(14, 10, 3, 1, 20000.00);

-- Dumping structure for table cbk_shopping.stocks
CREATE TABLE IF NOT EXISTS `stocks` (
  `stock_id` int(11) NOT NULL AUTO_INCREMENT,
  `item_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `stock_date` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`stock_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Dumping data for table cbk_shopping.stocks: ~9 rows (approximately)
INSERT INTO `stocks` (`stock_id`, `item_id`, `quantity`, `stock_date`) VALUES
	(1, 1, 1, '2025-06-13 10:03:56'),
	(2, 2, 1, '2025-06-13 10:04:01'),
	(3, 3, 2, '2025-06-13 10:13:20'),
	(4, 2, 2, '2025-06-13 10:13:24'),
	(5, 1, 2, '2025-06-13 10:13:29'),
	(6, 4, 2, '2025-06-13 10:17:24'),
	(7, 1, 1, '2025-06-13 00:00:00'),
	(8, 4, 12, '2025-06-17 14:58:23'),
	(9, 1, 1, '2026-02-18 14:45:26');

-- Dumping structure for table cbk_shopping.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employee_no` varchar(20) DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `display_name` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `level` varchar(50) DEFAULT 'User',
  `status` varchar(20) DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `employee_no` (`employee_no`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Dumping data for table cbk_shopping.users: ~11 rows (approximately)
INSERT INTO `users` (`id`, `employee_no`, `username`, `display_name`, `email`, `department`, `telephone`, `level`, `status`, `created_at`, `updated_at`) VALUES
	(1, 'HBI00183', 'jgbatac', 'Jhonel G. Batac', 'jhonel.batac@cobankiat.com.ph', '', '09505056570', 'Admin', 'active', '2025-04-25 03:48:12', '2025-07-30 00:03:40'),
	(2, '12345', 'jgrolloque', 'Joshua G. Rolloque', 'joshua.rolloque@cobankiat.com.ph', '', '567890', 'User', 'active', '2025-05-02 09:00:35', '2025-05-07 09:07:34'),
	(3, 'hbi00206', 'dasacapano', 'Darryl Joe A. Sacapaño', 'darryl.sacapano@cobankiat.com.ph', '', '09978460001', 'User', 'active', '2025-05-03 00:49:39', '2025-05-03 01:21:20'),
	(4, 'HBI00201', 'enlajom', 'Evan Gad N. Lajom', 'evan.lajom@cobankiat.com.ph', '', '09198973937', 'User', 'active', '2025-05-05 01:10:13', '2025-06-17 06:55:22'),
	(5, '1', 'pcsolis', 'Princess C. Solis', 'princess.solis@cobankiat.com.ph', '', '2002', 'User', 'active', '2025-05-05 01:22:08', '2025-05-28 06:47:27'),
	(6, NULL, 'sclemente', 'Soriel Clemente III', 'soriel.clemente@cobankiat.com.ph', '', '', 'User', 'active', '2025-05-05 05:09:47', '2025-05-05 05:09:47'),
	(7, NULL, 'jpgaquit', 'John Paolo Gaquit', 'pao.gaquit@cobankiat.com.ph', '', '', 'User', 'active', '2025-05-28 08:04:59', '2025-05-28 08:04:59'),
	(8, NULL, 'rfbiore', 'Reymarck F. Biore', 'reymarck.biore@cobankiat.com.ph', '', '', 'User', 'active', '2025-05-29 00:06:00', '2025-05-29 00:06:00'),
	(9, 'HBI00275', 'rpmerete', 'Randy P. Merete', 'randy.merete@cobankiat.com.ph', '', '09090099090909', 'Admin', 'active', '2025-06-03 07:54:58', '2025-06-20 02:18:41'),
	(10, '011', 'jhonel.batac', 'Jhonel G. Batac', 'jhonel.batac@cobankiat.com.ph', '', '011', 'Admin', 'active', '2026-02-18 06:03:49', '2026-02-18 07:37:40'),
	(11, 'MC110078', 'chrissa.malabanan', 'Chrissa P. Malabanan', 'chrissa.malabanan@mayapacbk.com', '', '09435131447', 'Admin', 'active', '2026-02-18 07:50:00', '2026-02-18 07:53:22');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
