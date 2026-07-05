-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 10, 2025 at 11:39 AM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `grocery_list`
--

-- --------------------------------------------------------

--
-- Table structure for table `grocery_items`
--

DROP TABLE IF EXISTS `grocery_items`;
CREATE TABLE IF NOT EXISTS `grocery_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `item_name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `other_category` varchar(255) DEFAULT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `availability` enum('In Stock','Out of Stock') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `list_id` int DEFAULT NULL,
  `in_stock` tinyint(1) DEFAULT '1',
  `group_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `list_id` (`list_id`)
) ENGINE=MyISAM AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `grocery_items`
--

INSERT INTO `grocery_items` (`id`, `item_name`, `category`, `other_category`, `quantity`, `price`, `image`, `availability`, `created_at`, `list_id`, `in_stock`, `group_id`) VALUES
(85, 'Bok Choy', 'fruits', '', 33, 234.00, 'uploads/1744282083_1744281462_1744281234_image1.jpg', 'Out of Stock', '2025-04-10 10:24:52', NULL, 1, 0),
(7, 'Potatoooo', 'vegetables', 'Broccolkaka', 7, 800.00, 'uploads/1744199039_image1.jpg', 'Out of Stock', '2025-03-05 10:50:08', NULL, 1, 0),
(11, 'Bok Choy', 'fruits', '', 22, 45.00, 'uploads/1744199022_1741326147_image3.jpg', 'Out of Stock', '2025-03-06 10:21:55', NULL, NULL, 0),
(42, ' fruits extraaa', 'fruits', ' fruits extra', 33, 123.00, 'uploads/1744199050_1741769603_0006409_salted-pistachio-round-khara-pista.jpeg', 'Out of Stock', '2025-03-07 09:42:21', NULL, 1, 0),
(79, 'Potato1', 'vegetables', '', 33, 222.00, 'uploads/1744199566_top-view-bok-choy-vegetable-600nw-2201229719.webp', 'Out of Stock', '2025-04-09 11:44:55', NULL, 1, 0),
(82, 'Potato', 'fruits', '', 44, 323.00, 'uploads/1744278605_1741600218_snacks.jpg', 'Out of Stock', '2025-04-10 09:49:53', NULL, 1, 0),
(87, 'Potato', 'vegetables', '', 333, 22.00, 'uploads/1744282066_1744282053_image1.jpg', 'Out of Stock', '2025-04-10 10:47:33', NULL, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `groups`
--

DROP TABLE IF EXISTS `groups`;
CREATE TABLE IF NOT EXISTS `groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `groups`
--

INSERT INTO `groups` (`id`, `name`, `created_at`) VALUES
(11, 'Friend', 2),
(10, 'yaseen khan', 2),
(4, 'izaz khan', 3),
(9, 'work', 4),
(8, 'Friends', 2),
(13, 'pic groups', 2);

-- --------------------------------------------------------

--
-- Table structure for table `group_members`
--

DROP TABLE IF EXISTS `group_members`;
CREATE TABLE IF NOT EXISTS `group_members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `group_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `group_id` (`group_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `group_members`
--

INSERT INTO `group_members` (`id`, `group_id`, `user_id`) VALUES
(1, 4, 2),
(24, 2, 4),
(3, 4, 4),
(4, 4, 2),
(5, 1, 4),
(7, 2, 10),
(15, 2, 2),
(10, 10, 4),
(11, 12, 4);

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
CREATE TABLE IF NOT EXISTS `items` (
  `item_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `quantity` int NOT NULL,
  `date_added` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`item_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`item_id`, `user_id`, `item_name`, `quantity`, `date_added`) VALUES
(1, 1, ' fruits', 1, '2025-04-08 09:48:29'),
(2, 1, ' fruits extraaa', 33, '2025-04-08 10:00:03'),
(3, 1, ' fruits', 33, '2025-04-10 11:00:50'),
(4, 1, ' fruits', 44, '2025-04-10 11:07:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(4, 'Izaz Uddin', 'izazuddin47@gmail.com', '$2y$10$2GuYscW/.RxGN6PRdR95Q.1MOJUsoWZNoM.Vc8D3mMJp.3gM2mGNm'),
(2, 'azhar khan', 'azhar@gmail.com', '$2y$10$aHRQyPJAvwutqWHYs0fDfejUD9iZb0r9amoPAOZunOaVpfzUKC6ni'),
(3, 'talha khan', 'talha@gmail.com', '$2y$10$tyTXtbcgGNHRwhkzcPyL/.oOV8paZ6bk0kTSMbFhGMD7wZ6hxWyP.'),
(5, 'maaz khan', 'maaz@gmail.com', '$2y$10$LK5SLsbRxBSIyLfRZx4Hq.IcLNfTABFU4HU5/xcF0/Z6GpJ.AKBWW');

-- --------------------------------------------------------

--
-- Table structure for table `user_groups`
--

DROP TABLE IF EXISTS `user_groups`;
CREATE TABLE IF NOT EXISTS `user_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `group_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `group_id` (`group_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
