-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 15, 2025 at 03:54 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `medigo`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`, `profile`) VALUES
(1, 'jobe', 'zobia37@icloud.com', '8cb2237d0679ca88db6464eac60da96345513964', '');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `product_id` varchar(20) NOT NULL,
  `price` varchar(10) NOT NULL,
  `qty` varchar(2) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `price`, `qty`) VALUES
('NVclpLsD4mY6xUuMZGKD', '3l45bN9l1wDjewVkz59o', 'BLTtlhOgq1cuz7plh4Ia', '9', '1'),
('R8COJEcY3YNVT8nBy90P', 'UAVjN46f0bvXSKquej8S', 'BLTtlhOgq1cuz7plh4Ia', '9', '1'),
('fj6D0aqL7ms1xNucXHR7', 'UAVjN46f0bvXSKquej8S', 'jo35YMmBWpvbCMB65UdA', '8', '1'),
('4ev3hnt1QzAMFihEZRIi', 'UAVjN46f0bvXSKquej8S', 'aSBHDzG26iXurm6cfoNv', '8', '1'),
('UmDKT4NTCIYUozycLtgx', 'UAVjN46f0bvXSKquej8S', 'g5DLcNHmtHvq3DtJYsCb', '6', '1'),
('LjUkgrrPA1Wd2hJoezln', 'UAVjN46f0bvXSKquej8S', 'kun96OpQed6Eww6M1URo', '5', '1'),
('R5Qi4uXlNOIHfemHjwrk', 'UAVjN46f0bvXSKquej8S', 'wrJTrzoHsuEwr7hGi3R6', '2', '1'),
('e71WxN5CB5RLJWmvnxqX', 'UAVjN46f0bvXSKquej8S', 'bEvIK2PvwOqY4l8nuPTZ', '1', '1'),
('Geu9etcxtgO02PhYLc86', '3l45bN9l1wDjewVkz59o', 'jo35YMmBWpvbCMB65UdA', '8', '1'),
('8TYq3GCbv8Wq22QYtlRS', 'YuGr6VrmW5zWBbCPPKNw', 'BLTtlhOgq1cuz7plh4Ia', '9', '1');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` varchar(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `user_id`, `name`, `email`, `subject`, `message`) VALUES
('0', '0', 'mahi', 'mahinazir@gmail.com', 'shop', 'good'),
('Lm7uFQVcX3czwG0yX5p0', 'UAVjN46f0bvXSKquej8S', 'mahi', 'mahinazir@gmail.com', 'maths,science', 'kk');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` varchar(20) NOT NULL,
  `user_id` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `number` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(200) NOT NULL,
  `address_type` varchar(10) NOT NULL,
  `method` varchar(50) NOT NULL,
  `product_id` varchar(20) NOT NULL,
  `price` varchar(10) NOT NULL,
  `qty` varchar(2) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) NOT NULL DEFAULT 'in progress',
  `payment_status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `product_detail` varchar(500) NOT NULL,
  `status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `product_detail`, `status`) VALUES
('BLTtlhOgq1cuz7plh4Ia', 'Covonia Dry and Tickly Cough Syrup', '9', 'covonia dry and tickly cough linctus - 150ml .jpg.webp', 'Covonia Tickly Cough Syrup provides soothing relief for dry, irritating coughs. Its non-drowsy formula coats the throat to calm the tickle and ease discomfort, making it ideal for daytime use. Suitable for adults and children over 12, always follow the dosage instructions for effective relief.\r\n', 'active'),
('jo35YMmBWpvbCMB65UdA', 'Gaviscon Double action - mint flavour chewable tablets - 48 tablets ', '8', 'Gaviscon double action - Mint Flavour Chewable Tablets - 48 tablets  .jpg', 'Gaviscon Double Action Mint Flavour Chewable Tablets (48-pack) offer fast and effective dual relief from heartburn and indigestion. Each tablet contains 250mg sodium alginate, 106.5mg sodium bicarbonate, and 187.5mg calcium carbonate. ', 'active'),
('aSBHDzG26iXurm6cfoNv', 'Nurofen 200mg tablets - 16 tablets', '8', 'Nurofen 200mg tablets - 16 tablets.jpg', 'Nurofen 200mg contains ibuprofen, a trusted anti-inflammatory and pain reliever that effectively reduces headaches, muscle aches, period pain, and fever. Fast-acting and gentle on the stomach when taken with food, it&#39;s suitable for everyday pain relief. Always follow the recommended dosage for safe use.\r\n', 'active'),
('g5DLcNHmtHvq3DtJYsCb', 'Piriteze tablets', '6', 'Piriteze Hayfever and Allergy Tablets - 10mg - 14 tabs.jpg', 'jow', 'active'),
('kun96OpQed6Eww6M1URo', 'rennie chewable tablets - spearmint flavour ', '5', 'Rennie - Spearmint Flavour - 36 Chewable Tablets.jpeg', 'Rennie tablets provide fast, effective relief from heartburn, indigestion, and acid reflux. With active ingredients that neutralize stomach acid, they work quickly and come in pleasant mint flavors. Suitable for adults and safe to use during pregnancy when taken as directed.\r\n', 'active'),
('wrJTrzoHsuEwr7hGi3R6', 'Ibuprofen 400mg - 48 tablets', '2', 'Ibuprofen - 400mg - 48 tablets.jpg', 'Ibuprofen is a powerful anti-inflammatory and pain reliever commonly used for headaches, muscle pain, arthritis, and menstrual cramps. It also helps reduce fever and swelling. Effective and fast-acting, it&#39;s ideal for managing everyday aches. Use as directed to avoid stomach irritation or other side effects.\r\n', 'active'),
('bEvIK2PvwOqY4l8nuPTZ', 'paracetamol 500mg -  16 tablets', '1', 'Paracetamol - 500mg - 16 tablets.jpeg', 'Paracetamol is a widely used pain reliever and fever reducer, suitable for treating headaches, muscle aches, colds, and mild to moderate pain. Gentle on the stomach and fast-acting, it&#39;s a trusted choice for everyday relief. Always follow dosage instructions to avoid the risk of liver damage.\r\n', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_type` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `user_type`) VALUES,
('YuGr6VrmW5zWBbCPPKNw', 'zobi', 'zobia37@gmail.com', 'Zobia37!', 'user'),
('3l45bN9l1wDjewVkz59o', 'sana chaudhary', 'sana@gmail.com', 'sana25', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` varchar(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`, `price`) VALUES
('S89lNCFb6BOKPqVWw2BQ', '', 'jo35YMmBWpvbCMB65UdA', '8');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
