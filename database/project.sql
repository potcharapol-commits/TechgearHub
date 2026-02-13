-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 13, 2026 at 07:16 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `accessories_details`
--

CREATE TABLE `accessories_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('active','ordered','abandoned') DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'ordered', '2025-10-20 15:52:25', '2025-10-31 00:44:24'),
(2, 3, 'ordered', '2025-10-30 19:51:24', '2025-10-31 01:59:17'),
(3, 1, 'ordered', '2025-10-31 00:46:34', '2025-10-31 00:46:37'),
(4, 3, 'ordered', '2025-10-31 02:05:23', '2025-10-31 02:10:20'),
(5, 3, 'ordered', '2025-10-31 02:11:49', '2025-10-31 02:11:52'),
(6, 3, 'ordered', '2025-10-31 02:12:15', '2025-10-31 03:44:53'),
(7, 3, 'ordered', '2025-10-31 03:45:39', '2025-10-31 03:45:59'),
(8, 3, 'ordered', '2025-10-31 03:53:30', '2025-10-31 03:53:41'),
(9, 3, 'ordered', '2025-10-31 03:53:53', '2025-10-31 03:54:18'),
(10, 3, 'active', '2025-10-31 03:58:14', '2025-10-31 03:58:14'),
(11, 1, 'active', '2025-10-31 14:43:08', '2025-10-31 14:43:08');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 347, 2, 110.00, '2025-10-20 15:52:25', '2025-10-20 17:00:47'),
(11, 1, 213, 1, 13790.00, '2025-10-30 18:49:01', '2025-10-30 18:49:01'),
(12, 1, 234, 1, 13490.00, '2025-10-30 18:49:01', '2025-10-30 18:49:01'),
(13, 1, 243, 1, 3990.00, '2025-10-30 18:49:01', '2025-10-30 18:49:01'),
(14, 1, 253, 1, 4490.00, '2025-10-30 18:49:01', '2025-10-30 18:49:01'),
(15, 1, 222, 1, 119990.00, '2025-10-30 18:49:01', '2025-10-30 18:49:01'),
(16, 1, 263, 1, 1690.00, '2025-10-30 18:49:01', '2025-10-30 18:49:01'),
(17, 1, 271, 1, 1390.00, '2025-10-30 18:49:01', '2025-10-30 18:49:01'),
(18, 1, 286, 1, 15390.00, '2025-10-30 18:49:01', '2025-10-30 18:49:01'),
(19, 1, 308, 1, 21400.00, '2025-10-30 18:49:01', '2025-10-30 18:49:01'),
(21, 2, 347, 1, 110.00, '2025-10-30 19:51:24', '2025-10-31 01:58:55'),
(22, 2, 375, 1, 8900.00, '2025-10-30 19:59:05', '2025-10-30 19:59:05'),
(23, 1, 375, 1, 8900.00, '2025-10-30 23:40:07', '2025-10-30 23:40:07'),
(24, 3, 213, 1, 13790.00, '2025-10-31 00:46:34', '2025-10-31 00:46:34'),
(25, 2, 213, 1, 13790.00, '2025-10-31 01:59:10', '2025-10-31 01:59:10'),
(26, 4, 222, 1, 119990.00, '2025-10-31 02:05:23', '2025-10-31 02:05:23'),
(27, 4, 213, 1, 13790.00, '2025-10-31 02:10:09', '2025-10-31 02:10:09'),
(28, 5, 308, 1, 21400.00, '2025-10-31 02:11:49', '2025-10-31 02:11:49'),
(29, 6, 336, 1, 990.00, '2025-10-31 02:12:15', '2025-10-31 02:12:15'),
(30, 6, 286, 1, 15390.00, '2025-10-31 02:12:22', '2025-10-31 02:12:22'),
(31, 6, 214, 1, 19990.00, '2025-10-31 02:12:38', '2025-10-31 02:12:38'),
(32, 6, 197, 1, 31990.00, '2025-10-31 02:12:46', '2025-10-31 02:12:46'),
(33, 6, 288, 1, 6190.00, '2025-10-31 02:13:56', '2025-10-31 02:13:56'),
(35, 6, 196, 1, 27990.00, '2025-10-31 02:22:51', '2025-10-31 02:22:51'),
(36, 6, 308, 1, 21400.00, '2025-10-31 02:58:10', '2025-10-31 02:58:10'),
(37, 7, 347, 1, 110.00, '2025-10-31 03:45:39', '2025-10-31 03:45:39'),
(38, 7, 207, 1, 8990.00, '2025-10-31 03:45:52', '2025-10-31 03:45:52');

-- --------------------------------------------------------

--
-- Table structure for table `case_details`
--

CREATE TABLE `case_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `form_factor` varchar(50) DEFAULT NULL,
  `mainboard_support` text DEFAULT NULL,
  `vga_support` varchar(50) DEFAULT NULL,
  `cpu_cooler_support` varchar(50) DEFAULT NULL,
  `power_supply_support` varchar(50) DEFAULT NULL,
  `front_io` text DEFAULT NULL,
  `expansion_slots` varchar(50) DEFAULT NULL,
  `drive_bays_support` varchar(100) DEFAULT NULL,
  `fan_installment` varchar(100) DEFAULT NULL,
  `fan_support` text DEFAULT NULL,
  `radiator_support` text DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `case_details`
--

INSERT INTO `case_details` (`product_id`, `brand`, `model`, `form_factor`, `mainboard_support`, `vga_support`, `cpu_cooler_support`, `power_supply_support`, `front_io`, `expansion_slots`, `drive_bays_support`, `fan_installment`, `fan_support`, `radiator_support`, `color`, `dimensions`, `weight`, `warranty`) VALUES
(268, 'GIGABYTE', 'C102', 'Mini-Tower', 'Mini-ITX, Micro-ATX', '410mm', '165mm', 'ATX PSU', '2 x USB-A, 1 x Audio Out / Mic-in', '5 Slots', '3.5\" x1, 2.5\" x2', '120mm x2 Fans', 'Front: 3 x 120mm or 2 x 140mm; Top: 3 x 120mm or 2 x 140mm; Side: 2 x 120mm; Rear: 1 x 120mm', 'Front: 360mm; Top: 360mm; Side: 240mm; Rear: 120mm', 'WHITE', '450 x 210 x 450 mm', '5.79 Kg', '1 Year'),
(269, 'iHAVECPU', 'R03', 'Mini-Tower', 'Mini-ITX, Micro-ATX', '330mm', '175mm', 'ATX, SFX, SFX-L', 'USB 3.0 Type-A (x1), USB 1.1 Type-A (x1), Speaker/Mic-in Combo (x1), Power, Reset', '4 Slots', '3.5\" x2, 2.5\" x1', '120mm x3 ARGB Fans', 'Front: 3 x 120mm; Top: 2 x 120mm or 2 x 140mm; Rear: 1 x 120mm', 'Top: 240mm, 280mm', 'WHITE', '365 x 200 x 395 mm', 'N/A', '1 Year'),
(270, 'iHAVECPU', 'OM01', 'Mini-Tower', 'Mini-ITX, Micro-ATX', '315mm', '180mm', 'ATX PSU', '1 x USB 3.0 Type-A, 1 x USB-A 1.0, 1 x Audio In & Out', '4 Slots', '3.5\" x1+1, 2.5\" x1', '3 x 120mm ARGB Fans', 'Top: 2 x 120mm or 2 x 140mm; Rear: 1 x 120mm; Bottom: 2 x 120mm', 'Top: 240mm; Rear: 120mm', 'BLACK', '218 x 330 x 380 mm', '3.5 kg', '1 Year'),
(271, 'SAMA', 'SAMA GZS', 'Mid-Tower', 'ATX, Mini-ITX, Micro-ATX', '330mm', '177mm', 'ATX PSU', '1 x USB-A 3.0, 2 x USB-A 2.0, 1 x Audio Out / Mic-in, 1 x Power Button, 1 x LED Button', '7 Slots', '3.5\" x2 , 2.5\" x2', '120mm x4 RGB Fans', 'Front : 3 x 120mm | Top : 2 x 120mm or 2 x 140mm | Rear : 1 x 120mm', 'Front : 120/240/280/360mm | Top : 240mm | Rear : 120mm', 'WHITE', '383 x 215 x 465 mm', '5.7 kg', '1 Year'),
(272, 'iHAVECPU', 'G390', 'Mini-Tower', 'Mini-ITX, Micro-ATX', '380mm', '165mm', 'ATX PSU', '1 x USB 3.0 Type-A Port, 1 x USB-A 1.0, 1 x Audio In & Out', '5 Slots', '3.5\" x1 , 2.5\" x2', '120mm x3 ARGB Fans', 'Top : 3 x 120mm | Side : 2 x 120mm | Rear : 1 x 120mm | Bottom : 3 x 120mm', 'Side : 240mm | Rear : 120mm', 'BLACK', '395 x 228 x 415 mm', '4.1 kg', '1 Year'),
(273, 'iHAVECPU', 'G390', 'Mini-Tower', 'Mini-ITX, Micro-ATX', '380mm', '165mm', 'ATX PSU', '1 x USB 3.0 Type-A Port, 1 x USB-A 1.0, 1 x Audio In & Out', '5 Slots', '3.5\" x1 , 2.5\" x2', '120mm x3 ARGB Fans', 'Top : 3 x 120mm | Side : 2 x 120mm | Rear : 1 x 120mm | Bottom : 3 x 120mm', 'Side : 240mm | Rear : 120mm', 'WHITE', '395 x 228 x 415 mm', '4.1 kg', '1 Year'),
(274, 'iHAVECPU', 'IHC 102', 'Mini-Tower', 'Mini-ITX, Micro-ATX', '305mm', '175mm', 'ATX', '1 x USB-A 3.0, 2 x USB-A, 1 x Audio In & Out', '4 Slots', '3.5\" x1, 2.5\" x1', '120mm x3 ARGB Fans', 'Front: 2 x 120mm or 2 x 140mm | Top: 2 x 120mm | Rear: 1 x 120mm', 'Front: 240mm | Top: 240mm | Rear: 120mm', 'BLACK', '358 x 218 x 403 mm', 'N/A', '1 Year'),
(275, 'iHAVECPU', 'IHC 102', 'Mini-Tower', 'Mini-ITX, Micro-ATX', '305mm', '175mm', 'ATX', '1 x USB-A 3.0, 2 x USB-A, 1 x Audio In & Out', '4 Slots', '3.5\" x1, 2.5\" x1', '120mm x3 ARGB Fans', 'Front: 2 x 120mm or 2 x 140mm | Top: 2 x 120mm | Rear: 1 x 120mm', 'Front: 240mm | Top: 240mm | Rear: 120mm', 'WHITE', '358 x 218 x 403 mm', 'N/A', '1 Year'),
(276, 'iHAVECPU', 'OA01', 'Mid-Tower', 'ATX, Mini-ITX, Micro-ATX', '315mm', '180mm', 'ATX PSU', '1 x USB 3.0 Type-A Port, 1 x USB-A 1.0, 1 x Audio In & Out', '7 Slots', '3.5\" x1+1 , 2.5\" x1', '120mm x3 ARGB Fans', 'Top: 2 x 120mm or 2 x 140mm | Rear: 1 x 120mm | Bottom: 2 x 120mm', 'Top: 240mm | Rear: 120mm', 'BLACK', '330 x 218 x 445 mm', '3.5 kg', '1 Year'),
(277, 'iHAVECPU', 'OA01', 'Mid-Tower', 'ATX, Mini-ITX, Micro-ATX', '315mm', '180mm', 'ATX PSU', '1 x USB 3.0 Type-A Port, 1 x USB-A 1.0, 1 x Audio In & Out', '7 Slots', '3.5\" x1+1 , 2.5\" x1', '120mm x3 ARGB Fans', 'Top: 2 x 120mm or 2 x 140mm | Rear: 1 x 120mm | Bottom: 2 x 120mm', 'Top: 240mm | Rear: 120mm', 'WHITE', '330 x 218 x 445 mm', '3.5 kg', '1 Year'),
(278, 'iHAVECPU', 'IHC R07 ARGB', 'Mini-Tower', 'Mini-ITX, Micro-ATX', '330mm', '175mm', 'ATX PSU', '1 x USB-A 3.0, 1 x USB-A 1.1, 1 x Audio In & Out', '4 Slots', '3.5\" x2, 2.5\" x1', '120mm x3 ARGB Fans', 'Top: 2 x 120mm or 2 x 140mm | Rear: 1 x 120mm | Bottom: 2 x 120mm', 'Top: 240,280mm | Rear: 120mm', 'BLACK', '365 x 220 x 395 mm', '4.0 kg', '1 Year');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Notebooks'),
(2, 'CPUs'),
(3, 'Graphics Cards'),
(4, 'Motherboards'),
(5, 'RAM'),
(6, 'Hard Drives and SSDs'),
(7, 'Power Supplies'),
(8, 'Cases'),
(9, 'Cooling Systems'),
(10, 'Monitors'),
(11, 'Keyboards'),
(12, 'Mouse'),
(13, 'Headsets'),
(14, 'Accessories'),
(15, 'Mousepads'),
(16, 'Gaming Chairs'),
(17, 'Gaming Tables'),
(18, 'Software');

-- --------------------------------------------------------

--
-- Table structure for table `cooling_details`
--

CREATE TABLE `cooling_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `cooler_model` varchar(100) DEFAULT NULL,
  `exterior_color` varchar(50) DEFAULT NULL,
  `cpu_socket` text DEFAULT NULL,
  `radiator_dimensions` varchar(100) DEFAULT NULL,
  `radiator_material` varchar(50) DEFAULT NULL,
  `block_material` varchar(50) DEFAULT NULL,
  `radiator_size` varchar(50) DEFAULT NULL,
  `fan_dimensions` varchar(50) DEFAULT NULL,
  `fan_quantity` varchar(50) DEFAULT NULL,
  `fan_led_type` varchar(50) DEFAULT NULL,
  `fan_speed` varchar(50) DEFAULT NULL,
  `fan_airflow` varchar(50) DEFAULT NULL,
  `fan_noise` varchar(50) DEFAULT NULL,
  `fan_connector` varchar(50) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `cooler_type` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cooling_details`
--

INSERT INTO `cooling_details` (`product_id`, `brand`, `cooler_model`, `exterior_color`, `cpu_socket`, `radiator_dimensions`, `radiator_material`, `block_material`, `radiator_size`, `fan_dimensions`, `fan_quantity`, `fan_led_type`, `fan_speed`, `fan_airflow`, `fan_noise`, `fan_connector`, `weight`, `cooler_type`, `warranty`) VALUES
(279, 'OCYPUS', 'GAMMA F12 ARGB REVERSE BLADE', 'N/A', 'N/A', '120 x 120 x 25 mm', 'N/A', 'N/A', 'N/A', '120mm', '1', 'ARGB', '800~1600 RPM±10%', '50 CFM', '31 dB(A)', '4-Pin (PWM), 3-Pin (ARGB)', 'N/A', 'PWM Fan', '3 Years'),
(280, 'AX', 'AX120 PWM', 'N/A', 'N/A', '120 x 120 x 25 mm', 'N/A', 'N/A', 'N/A', '120mm', '1', 'RGB', '800~1600 RPM±10%', '59 CFM', '27 dB(A)', '3-Pin (ARGB), 4-Pin (PWM)', 'N/A', 'PWM Fan', '3 Years'),
(281, 'RX', 'RX120 PWM', 'N/A', 'N/A', '120 x 120 x 25 mm', 'N/A', 'N/A', 'N/A', '120mm', '1', 'ARGB', '800~1600 RPM±10%', '59 CFM', '27 dB(A)', '3-Pin (ARGB), 4-Pin (PWM)', 'N/A', 'PWM Fan', '3 Years'),
(282, 'ID-COOLING', 'SE-214-XT PLUS', 'N/A', 'Intel LGA-1700, LGA-1200, LGA-1151, LGA-1150, LGA-1155, LGA-1156, LGA-1851; AMD AM4, AM5', '98 x 124 x 150 mm', '4 x Ф6mm Heatpipe + Direct Touch + Aluminum Fin', 'Aluminum', 'N/A', '120 x 120 x 25 mm', '2', 'N/A', '700~1800 RPM±10%', '76.16 CFM', '35.2 dB(A)', '4-Pin (PWM)', 'N/A', 'Air Cooler', '2 Years'),
(283, 'OCYPUS', 'DELTA A40 DUAL FAN', 'N/A', 'Intel LGA-1700, LGA-1200, LGA-115X, LGA-1851; AMD AM4, AM5', '95.5 x 125 x 156.7 mm', 'Ø6 mm×4 pcs', 'Aluminum', 'N/A', '120 x 120 x 25 mm', '2', 'N/A', '500~2000 RPM±10%', '73.0 CFM', '29 dB(A)', '4-Pin (PWM)', 'N/A', 'Air Cooler', '2 Years'),
(284, 'OCYPUS', 'DELTA A40 DUAL FAN', 'N/A', 'Intel LGA-1700, LGA-1200, LGA-115X, LGA-1851; AMD AM4, AM5', '95.5 x 125 x 156.7 mm', 'Ø6 mm×4 pcs', 'Aluminum', 'N/A', '120 x 120 x 25 mm', '2', 'N/A', '500~2000 RPM±10%', '73.0 CFM', '29 dB(A)', '4-Pin (PWM)', 'N/A', 'Air Cooler', '2 Years'),
(285, 'TRYX', 'PANORAMA ARGB 360', 'WHITE', 'AM4, AM5, LGA 1200, LGA 1700, LGA 1851, LGA 115x', '399.5 x 120 x 30 mm', 'Aluminum', 'Copper', '360 mm', '120 x 120 x 25 mm', '3', 'ARGB', '500~1850 RPM±10%', '66.09 CFM', '27.86 dBA', '4-Pin (PWM)', '2 kg', 'CPU Liquid Cooler', '6 Years'),
(286, 'ASUS', 'ROG RYUJIN III 360 ARGB EXTREME', 'WHITE', 'AM4, AM5, LGA 1200, LGA 1700, LGA 1851, LGA 115x', '399.5 x 120 x 30 mm', 'Aluminum', 'Copper', '360 mm', '120 x 120 x 30 mm', '3', 'ARGB', '0 - 2800 RPM +/- 10%', '89.73 CFM', '36 dB(A)', 'PWM/DC', 'N/A', 'CPU Liquid Cooler', '6 Years'),
(287, 'CORSAIR', 'NAUTILUS 360 RS LCD', 'BLACK', 'AM4, AM5, LGA 1700, LGA 1851', 'N/A', 'Aluminum', 'Copper', '360 mm', '120 x 120 x 25 mm', '3', 'N/A', '2100 RPM', '13.3 - 72.8 CFM', '10 - 36 dB(A)', '4-Pin (PWM)', '2.3 kg', 'CPU Liquid Cooler', '5 Years'),
(288, 'NZXT', 'RL-KR240-B2', 'BLACK', 'AM4, AM5, LGA 1200, LGA 1700, LGA 1851, LGA 115x', '281 x 120 x 27 mm', 'Aluminum', 'Copper + Plastic', '240 mm', '240 x 120 x 26 mm', '1', 'RGB', '500~2400 RPM', '75.05 CFM', '31.9 dBA', '8-pin for PWM & RGB', 'N/A', 'CPU Liquid Cooler', '6 Years');

-- --------------------------------------------------------

--
-- Table structure for table `cpu_details`
--

CREATE TABLE `cpu_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `series` varchar(100) DEFAULT NULL,
  `processor_number` varchar(100) DEFAULT NULL,
  `socket_type` varchar(50) DEFAULT NULL,
  `cores_threads` varchar(50) DEFAULT NULL,
  `base_frequency` varchar(50) DEFAULT NULL,
  `max_turbo_frequency` varchar(50) DEFAULT NULL,
  `l2_cache` varchar(50) DEFAULT NULL,
  `l3_cache` varchar(50) DEFAULT NULL,
  `graphics_models` varchar(50) DEFAULT NULL,
  `cpu_cooler` varchar(50) DEFAULT NULL,
  `default_tdp` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cpu_details`
--

INSERT INTO `cpu_details` (`product_id`, `brand`, `series`, `processor_number`, `socket_type`, `cores_threads`, `base_frequency`, `max_turbo_frequency`, `l2_cache`, `l3_cache`, `graphics_models`, `cpu_cooler`, `default_tdp`, `warranty`) VALUES
(15, 'AMD', 'RYZEN 5', '5500', 'AM4', '6 Cores, 12 Threads', '3.6GHz', '4.2GHz', '3MB', '16MB', 'ไม่มี', '', '65W', '3 Years'),
(186, 'INTEL', '12th Gen Intel® Core™ i5 Processor', 'CORE i5-12400F', 'LGA 1700', '6 (6P) Cores / 12 Threads', '2.5 GHz', '4.4 GHz', '7.5 MB', '18 MB', 'Discrete Graphics Card Required', 'Yes', '65W', '3 Years'),
(198, 'AMD', '5000 Series', 'Ryzen 5 5500', 'AM4', '6 Cores / 12 Threads', '3.6 GHz', '4.2 GHz', '3 MB', '16 MB', 'Discrete Graphics Card Required', 'Yes', '65W', '3 Years'),
(199, 'AMD', '5000 Series', 'Ryzen 5 5500', 'AM4', '6 Cores / 12 Threads', '3.6 GHz', '4.2 GHz', '3 MB', '16 MB', 'Discrete Graphics Card Required', 'Yes', '65W', '3 Years'),
(200, 'AMD', '5000 Series', 'Ryzen 5 5600', 'AM4', '6 Cores / 12 Threads', '3.5 GHz', '4.4 GHz', '3 MB', '32 MB', 'Discrete Graphics Card Required', 'Yes', '65W', '3 Years'),
(201, 'AMD', '5000 Series', 'Ryzen 5 5500GT', 'AM4', '6 Cores / 12 Threads', '3.6 GHz', '4.4 GHz', '3 MB', '16 MB', 'AMD Radeon™ Graphics', 'Yes', '65 Watt', '3 Years'),
(202, 'AMD', '8000 Series', 'Ryzen 5 8500G', 'AM5', '6 Cores / 12 Threads', '3.5 GHz', '5.0 GHz', '6 MB', '16 MB', 'AMD Radeon™ 740M', 'Yes', '65W', '3 Years'),
(203, 'INTEL', 'CORE ULTRA 5 Processors', 'ULTRA 5 225F', 'LGA 1851', '10 (6P+4E) Cores / 10 Threads', '3.3 GHz', '4.9 GHz', '22 MB', '20 MB Intel® Smart Cache', 'Intel® Ultra 5', 'N/A', '65W', '3 Years'),
(204, 'INTEL', 'CORE ULTRA 5 Processors', 'ULTRA 5 245KF', 'LGA 1851', '14 Core / 14 Threads', '4.2 GHz', '5.2 GHz', '26 MB', '24 MB Intel Smart Cache', 'N/A', 'No', '125W', '3 Years'),
(205, 'INTEL', '14th Gen Intel® Core™ i5 Processor', 'CORE i5-14500', 'LGA 1700', '14 (6P+8E) Cores / 20 Threads', '2.6 GHz', '5.0 GHz', '11.5 MB', '24 MB', 'Intel® UHD Graphics 770', 'Yes', '65W', '3 Years'),
(206, 'INTEL', '14th Gen Intel® Core™ i5 Processor', 'CORE i5-14500', 'LGA 1700', '14 (6P+8E) Cores / 20 Threads', '2.6 GHz', '5.0 GHz', '11.5 MB', '24 MB', 'Intel® UHD Graphics 770', 'Yes', '65W', '3 Years'),
(207, 'AMD', '9000 Series', 'Ryzen 5 9600X', 'AM5', '6 Cores / 12 Threads', '3.9 GHz', '5.4 GHz', '6 MB', '32 MB', 'AMD Radeon™ Graphics', 'No', '65W', '3 Years'),
(208, 'AMD', '7000 Series', 'Ryzen 7 7700X', 'AM5', '8 Cores / 16 Threads', '4.5 GHz', '5.4 GHz', '8 MB', '32 MB', 'AMD Radeon™ Graphics', 'No', '105W', '3 Years'),
(209, 'INTEL', '14th Gen Intel® Core™ i7 Processor', 'CORE i7-14700F', 'LGA 1700', '20 (8P+12E) Cores / 28 Threads', '2.4 GHz', '5.4 GHz', '28 MB', '33 MB Intel® Smart Cache', 'N/A', 'Yes', '65W', '3 Years'),
(210, 'AMD', '8000 Series', 'Ryzen 7 8700G', 'AM5', '8 Cores / 16 Threads', '4.2 GHz', '5.1 GHz', '8 MB', '16 MB', 'AMD Radeon™ 780M', 'Yes', '65W', '3 Years'),
(211, 'INTEL', 'CORE ULTRA 7 Processors', 'ULTRA 7 265K', 'LGA 1851', '20 Core / 20 Threads', '3.9 GHz', '5.5 GHz', '36 MB', '30 MB Intel Smart Cache', 'N/A', 'No', '125W', '3 Years'),
(212, 'AMD', '9000 Series', 'Ryzen 7 9700X', 'AM5', '8 Cores / 16 Threads', '3.8 GHz', '5.5 GHz', '8 MB', '32 MB', 'AMD Radeon™ Graphics', 'No', '65W', '3 Years'),
(213, 'AMD', 'AMD Ryzen 7000 Series', 'N/A', 'AM5', '8 Cores / 16 Threads', '4.2 GHz', '5.0 GHz', '8 MB', '96 MB', 'AMD Radeon™ Graphics', 'No', '120 Watt', '3 Years'),
(214, 'INTEL', 'CORE ULTRA 9 Processors', 'ULTRA 9 285K', 'LGA 1851', '24 Core / 24 Threads', '3.7 GHz', '5.7 GHz', '40 MB', '36 MB Intel Smart Cache', 'N/A', 'No', '125W', '3 Years');

-- --------------------------------------------------------

--
-- Table structure for table `gaming_chair_details`
--

CREATE TABLE `gaming_chair_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `material` varchar(50) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gaming_chair_details`
--

INSERT INTO `gaming_chair_details` (`product_id`, `brand`, `material`, `type`, `size`, `color`, `warranty`) VALUES
(359, 'NUBWO', 'Mesh', 'Ergonomic Chair', '', 'GRAY', '1 Year'),
(360, 'EGA', 'Memory foam, PU perforated, PU & Mesh fabric', 'Gaming Chair', '', 'BLACK', '1 Year'),
(361, 'EGA', 'Memory foam, PU perforated, PU & Mesh fabric', 'Gaming Chair', '', 'WHITE', '1 Year'),
(362, 'ERGOPIXEL', 'Mesh', 'Ergonomic Chair', 'L', 'WHITE', '3 Years'),
(363, 'ERGOPIXEL', 'Mesh', 'Ergonomic Chair', 'L', 'BLACK', '3 Years'),
(364, 'ANDA SEAT', 'PVC Leather', 'Gaming Chair', 'L', 'MAROON', '6 Years'),
(365, 'ANDA SEAT', 'PVC Leather', 'Gaming Chair', 'XL', 'BLACK', '6 Years'),
(366, 'ANDA SEAT', 'PVC Leather', 'Gaming Chair', 'XL', 'PURPLE', '6 Years'),
(367, 'ANDA SEAT', 'PVC Leather', 'Gaming Chair', 'M', 'BLACK', '6 Years'),
(368, 'ANDA SEAT', 'Mesh Fabric (Knitted with flannel)', 'Ergonomic Chair', 'L', 'GRAY', '5 Years'),
(369, 'EGA', 'N/A', 'Gaming Desk', 'N/A', 'BLACK', '1 Year'),
(370, 'EGA', 'N/A', 'Gaming Desk', 'N/A', 'BLACK', '1 Year'),
(371, 'EGA', 'N/A', 'Gaming Desk', 'N/A', 'BLACK', '1 Year'),
(372, 'EGA', 'N/A', 'Gaming Desk', 'N/A', 'BLACK', '1 Year'),
(373, 'EGA', 'N/A', 'Gaming Desk', 'N/A', 'BLACK', '1 Year'),
(374, 'EGA', 'N/A', 'Gaming Desk', 'N/A', 'BLACK', '1 Year'),
(375, 'EGA', 'N/A', 'Gaming Desk', 'N/A', 'BLACK', '1 Year'),
(376, 'EGA', 'N/A', 'Gaming Desk', 'N/A', 'BLACK', '1 Year'),
(377, 'EGA', 'N/A', 'Gaming Desk', 'N/A', 'BLACK', '1 Year');

-- --------------------------------------------------------

--
-- Table structure for table `gaming_table_details`
--

CREATE TABLE `gaming_table_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `material` varchar(100) DEFAULT NULL,
  `size` varchar(100) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `headset_details`
--

CREATE TABLE `headset_details` (
  `product_id` int(11) NOT NULL,
  `headset_brand` varchar(100) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `connector` varchar(50) DEFAULT NULL,
  `driver_unit` varchar(50) DEFAULT NULL,
  `frequency_response` varchar(100) DEFAULT NULL,
  `sensitivity` varchar(50) DEFAULT NULL,
  `input_impedance` varchar(50) DEFAULT NULL,
  `mic_sensitivity` varchar(50) DEFAULT NULL,
  `mic_impedance` varchar(50) DEFAULT NULL,
  `cord_length` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `headset_details`
--

INSERT INTO `headset_details` (`product_id`, `headset_brand`, `color`, `connector`, `driver_unit`, `frequency_response`, `sensitivity`, `input_impedance`, `mic_sensitivity`, `mic_impedance`, `cord_length`, `warranty`) VALUES
(337, 'KZ', 'CLEAR', '3.5 mm.', 'Super-Linear Dynamic Driver', '20Hz ~ 40000 Hz', '108 dB', '23 Ohms', '', '', '1.20 m.', '3 Months'),
(338, 'ONIKUMA', 'BLACK PINK', 'WIRED', '50mm.', '20 Hz - 20 kHz', '110 ± 3dB', '32 Ohms ±15%', '-38db ±3db', '≤ 2.2KΩ', '2.1 m.', '2 Years'),
(339, 'ONIKUMA', 'PINK', '', '10mm.', '20Hz ~ 20000 Hz', '105 ± 3 dB', '32 Ohms ±15%', '', '', '', '2 Years'),
(340, 'HYPER X', 'RED', '3.5 mm.', '', '20Hz ~ 20000Hz', '', '', '', '', '1.20 m.', '2 Years'),
(341, 'HYPER X', 'BLACK', 'WIRED', '50mm.', '10 Hz – 28 kHz', '97.5 dBSPL/mW at 1 kHz', '32 Ohms', '-40.5 dBV (1 V/Pa at 1 kHz)', '100 Hz – 15.6 kHz', '2 m', '2 Years'),
(342, 'LOGITECH G', 'BLACK', '3.5mm. / Adapter type C', '2 dynamic drivers: 5.8 mm + 9.2 mm', '20Hz ~ 20000 Hz', '101.6 ± 3 dB @ 1 kHz SPL', '24 Ohms', '-42 dB', '', '', '2 Years'),
(343, 'ASUS', 'BLACK', '3.5 mm.', '9.4 mm.', '20Hz ~ 40000 Hz', '', '32 Ohms', '-40dB (+/-3dB)', '50Hz ~ 10000Hz', '1.20 m.', '2 Years'),
(344, 'ONIKUMA', 'BLACK', 'WIRED / Wireless 2.4 GHz / Bluetooth 5.0', '50mm.', '20Hz ~ 20000 Hz', '117 dB', '32 Ohms ±15%', '', '', '', '2 Years'),
(345, 'HyperX', 'BLACK', 'WIRELESS / BLUETOOTH 5.3', '40mm.', '20 Hz - 20 kHz', '103 dBSPL/mW at 1kHz', '32 Ohms', '-16 ± 4 dB FS at 1kHz', '100 Hz – 10 kHz', '1.5 m', '2 Years'),
(346, 'LOGA', 'BLACK', 'WIRELESS / BLUETOOTH 5.3', '50mm.', '20Hz ~ 20000 Hz', '', '', '', '', '', '2 Years');

-- --------------------------------------------------------

--
-- Table structure for table `keyboard_details`
--

CREATE TABLE `keyboard_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `connectivity` varchar(50) DEFAULT NULL,
  `lighting` varchar(50) DEFAULT NULL,
  `localization` varchar(50) DEFAULT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `wired_wireless` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keyboard_details`
--

INSERT INTO `keyboard_details` (`product_id`, `brand`, `connectivity`, `lighting`, `localization`, `dimensions`, `weight`, `type`, `wired_wireless`, `warranty`) VALUES
(309, 'MOFII', 'WIRED', '', 'EN/TH', '445 x 136 x 35 mm', '0.65 kg', 'RUBBER DOME', 'WIRED', '1 Year'),
(310, 'FANTECH', 'USB', 'RGB', 'EN/TH', '455 x 150 x 30 mm', '0.5 kg', 'MEMBRANE', 'WIRED', '2 Years'),
(312, 'MOFII', 'WIRED', '', 'EN/TH', '445 x 136 x 35 mm', '0.65 kg', 'RUBBER DOME', 'WIRED', '1 Year'),
(313, 'ONIKUMA', 'USB 2.0 WIRED', 'RGB', 'EN/TH', '350 x 130 x 39.5 mm', '', 'MECHANICAL KEYBOARD', 'WIRED', '2 Years'),
(314, 'CORSAIR', 'WIRELESS / BLUETOOTH / WIRED', 'RGB', 'EN', '', '1.2 kg', 'MECHANICAL KEYBOARD', 'WIRELESS', '2 Years'),
(315, 'ASUS', 'WIRELESS / BLUETOOTH / WIRED', 'RGB', 'EN/TH', '326 x 136 x 40 mm', '1.2 kg', 'MECHANICAL KEYBOARD', 'WIRELESS', '2 Years'),
(316, 'ASUS', 'WIRELESS / BLUETOOTH / WIRED', 'RGB', 'EN/TH', '306 x 110 x 26.5 mm', '0.59 kg', 'MECHANICAL KEYBOARD', 'WIRELESS', '2 Years'),
(317, 'KZZI', 'WIRELESS / BLUETOOTH / WIRED', 'RGB', 'EN', '335.8 x 55.5 x 41.5 mm', '1 kg', 'MECHANICAL KEYBOARD', 'WIRELESS', '1 Year'),
(318, 'LOGITECH G', 'WIRELESS / BLUETOOTH', 'RGB', 'EN/TH', '368 x 150 x 22 mm', '0.880 kg', 'MECHANICAL KEYBOARD', 'WIRED', '2 Years'),
(319, 'LOGITECH G', 'WIRELESS / BLUETOOTH', 'RGB', 'EN/TH', '368 x 150 x 22 mm', '0.880 kg', 'MECHANICAL KEYBOARD', 'WIRED', '2 Years');

-- --------------------------------------------------------

--
-- Table structure for table `mainboard_details`
--

CREATE TABLE `mainboard_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `cpu_support` text DEFAULT NULL,
  `cpu_socket` varchar(50) DEFAULT NULL,
  `chipset` varchar(50) DEFAULT NULL,
  `memory_slots` varchar(50) DEFAULT NULL,
  `memory_type` varchar(50) DEFAULT NULL,
  `max_memory` varchar(50) DEFAULT NULL,
  `onboard_graphics` varchar(100) DEFAULT NULL,
  `onboard_audio_chipset` varchar(100) DEFAULT NULL,
  `audio_channels` varchar(50) DEFAULT NULL,
  `expansion_slots` text DEFAULT NULL,
  `storage` text DEFAULT NULL,
  `rear_panel_io` text DEFAULT NULL,
  `lan_chipset` varchar(100) DEFAULT NULL,
  `lan_speed` varchar(50) DEFAULT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `power_pin` varchar(50) DEFAULT NULL,
  `form_factor` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mainboard_details`
--

INSERT INTO `mainboard_details` (`product_id`, `brand`, `cpu_support`, `cpu_socket`, `chipset`, `memory_slots`, `memory_type`, `max_memory`, `onboard_graphics`, `onboard_audio_chipset`, `audio_channels`, `expansion_slots`, `storage`, `rear_panel_io`, `lan_chipset`, `lan_speed`, `dimensions`, `power_pin`, `form_factor`, `warranty`) VALUES
(225, 'ASROCK', 'AMD Ryzen 3000 G-Series, AMD Ryzen 3000 Series, AMD Ryzen 4000 G-Series, AMD Ryzen 5000 G-Series, AMD Ryzen 5000 Series', 'AM4', 'AMD A520', '2 x DIMM', 'DDR4', '64GB', 'Integrated Graphic on Processor', 'Realtek ALC887/897', '7.1 CH HD Audio', '1 x PCIe 3.0 x16 Slot, 1 x PCIe 3.0 x1 Slot', '4 x SATA3 6Gb/s port(s), 1 x M.2 Socket', '1 x PS/2 Keyboard/Mouse port, 1 x HDMI™ port, 4 x USB 3.2 Gen 1 ports, 2 x USB 2.0 ports, 1 x LAN port, 1 x D-Sub port, 3 x Audio jacks', 'Realtek RTL8111H', '10/100/1000 Mbps', '23.0 cm x 20.1 cm', '24+4 Pin', 'Micro-ATX', '3 Years'),
(226, 'MSI', 'AMD Ryzen 3000 G-Series, AMD Ryzen 3000 Series, AMD Ryzen 4000 Series, AMD Ryzen 5000 G-Series, AMD Ryzen 5000 Series', 'AM4', 'AMD A520', '2 x DIMM', 'DDR4', '64GB', 'Integrated Graphic on Processor', 'Realtek ALC892/ALC897 Codec', '7.1-Channel High Definition Audio', '1 x PCIe 3.0 x16 Slot, 1 x PCIe 3.0 x1 Slot', '4 x SATA3 6Gb/s port(s), 1 x M.2 Socket', '1 x PS/2 Keyboard/Mouse port, 1 x HDMI™ port, 4 x USB 3.2 Gen 1 ports, 2 x USB 2.0 ports, 1 x LAN port, 3 x Audio jacks, 1 x DVI-D port', 'Realtek RTL8111H', '10/100/1000 Mbps', '23.6 cm x 20.0 cm', '24+4 Pin', 'Micro-ATX', '3 Years'),
(227, 'ASUS', 'AMD Ryzen 3000 Series, AMD Ryzen 4000 G-Series, AMD Ryzen 4000 Series, AMD Ryzen 5000 G-Series, AMD Ryzen 5000 Series', 'AM4', 'AMD A520', '2 x DIMM', 'DDR4', '64GB', 'Integrated Graphics CPU (actual support depend on CPU)', 'Realtek RTL8111H', '7.1-Channel High Definition Audio', '1 x PCIe 3.0 x16 Slot, 2 x PCIe 3.0 x16 Slots', '4 x SATA3 6Gb/s port(s), 1 x M.2 Socket', '1 x PS/2 Keyboard/Mouse port, 1 x HDMI™ port, 4 x USB 3.2 Gen 1 ports, 2 x USB 2.0 ports, 1 x D-Sub port, 3 x Audio jacks, 1 x RJ-45 port', 'Realtek RTL8111H', '10/100/1000 Mbps', '22.6 cm x 22.6 cm', '24+8 Pin', 'Micro-ATX', '3 Years'),
(228, 'GIGABYTE', '12th Gen, 13th Gen, 14th Gen', 'LGA 1700', 'Intel® H610', '2 x DIMM', 'DDR4', '64GB', 'Requires a CPU With Integrated Graphics', 'Realtek Audio CODEC', '2/4/5.1/7.1-channel', '1 x PCIe 4.0 x16 Slot, 1 x PCIe 3.0 x1 Slot', '2 x SATA3 6Gb/s port(s), 1 x M.2 Socket', '2 x USB 3.2 Gen 1 ports, 4 x USB 2.0 ports', 'Realtek 1Gb Ethernet', '10/100/1000 Mbps', '22.6 cm x 18.8 cm', '24+8 Pin', 'Micro-ATX', '3 Years'),
(229, 'MSI', 'AMD Ryzen 9000 Series, AMD Ryzen 8000 Series, AMD Ryzen 7000 Series', 'AM5', 'AMD X870', '4 x DIMM', 'DDR5', '256GB', 'Requires a CPU With Integrated Graphics', 'Realtek ALC897', '7.1-Channel High Definition Audio', '1 x PCIe 4.0 x16 Slot, 1 x PCIe 5.0 x16 Slot, 2 x PCIe 3.0 x16 Slots', '4 x SATA3 6Gb/s port(s), 3 x M.2 Socket', '1 x HDMI™ port, 4 x USB 2.0 ports, 1 x LAN port, 3 x Audio jacks, 1 x Clear CMOS button, 2 x Antenna Ports, 1 x Flash BIOS button, 1 x USB 20Gbps Type-C, 2 x USB 10Gbps Type-A, 2 x USB 5Gbps Type-A, 1 x USB4 40Gbps Type-C', 'Realtek 8126VB 5G LAN', '100/1000/2500/5000 Mbps', '30.5 cm x 24.4 cm', '24+8+8 Pin', 'ATX', '3 Years'),
(230, 'GIGABYTE', 'CORE ULTRA', 'LGA 1851', 'Intel® Z890', '4 x DIMM', 'DDR5', '256GB', 'Requires a CPU With Integrated Graphics', 'Realtek Audio CODEC', '2/4/5.1/7.1-channel High Definition Audio', '1 x PCIe 5.0 x16 Slot, 2 x PCIe 4.0 x16 Slot', '4 x SATA3 6Gb/s port(s), 4 x M.2 Socket', '1 x DisplayPort, 4 x USB 2.0 ports, 2 x antenna connectors (2T2R), 3 x Audio jacks, 1 x RJ-45 port, 3 x USB 3.2 Gen 1 Type-A ports, 2 x USB 3.2 Gen 2 Type-A ports, 1 x USB4 40Gbps Type-C', 'Realtek 2.5GbE LAN', '100/1000/2500 Mbps', '30.5 cm x 24.4 cm', '24+8+8 Pin', 'ATX', '3 Years'),
(231, 'GIGABYTE', 'CORE ULTRA', 'LGA 1851', 'Intel® Z890', '4 x DIMM', 'DDR5', '256GB', 'Requires a CPU With Integrated Graphics', 'Realtek Audio Codec', '2/4/5.1/7.1-channel', '2 x PCIe 4.0 x16 Slot, 1 x PCIe 5.0 x8 slot', '4 x SATA3 6Gb/s port(s), 4 x M.2 Socket', '1 x DisplayPort, 4 x USB 2.0 ports, 2 x antenna connectors (2T2R), 2 x Audio jacks, 1 x Optical S/PDIF out, 1 x RJ-45 port, 3 x USB 3.2 Gen 1 Type-A ports, 2 x USB 3.2 Gen 2 Type-A ports, 1 x USB4 40Gbps Type-C', 'Realtek 2.5GbE LAN', '100/1000/2500 Mbps', '30.5 cm x 24.4 cm', '24+8+8 Pin', 'ATX', '3 Years'),
(232, 'MSI', 'CORE ULTRA', 'LGA 1851', 'Intel® Z890', '4 x DIMM', 'DDR5', '256GB', 'Requires a CPU With Integrated Graphics', 'Realtek ALC897 Codec', '7.1-Channel High Definition Audio', '1 x PCIe 5.0 x16 Slot, 2 x PCIe 4.0 x16 Slot, 1 x PCIe 4.0 x1 Slot', '4 x SATA3 6Gb/s port(s), 4 x M.2 Socket', '1 x DisplayPort, 1 x HDMI™ port, 4 x USB 2.0 ports, 3 x Audio jacks, 2 x Wi-Fi/Bluetooth, 1 x Flash BIOS button, 1 x PS/2 Keyboard/Mouse combo port, 2 x USB 3.2 Gen 1 5Gbps Type-A, 1 x USB 10Gbps Type-A, 1 x USB 10Gbps Type-C, 1 x Thunderbolt 4 (USB Type-C), 1 x 5G LAN', 'Realtek RTL8126', '100/1000/2500/5000 Mbps', '30.5 cm x 24.4 cm', '24+8+8 Pin', 'ATX', '3 Years'),
(233, 'GIGABYTE', 'CORE ULTRA', 'LGA 1851', 'Intel® Z890', '2 x DIMM', 'DDR5', '128GB', 'Requires a CPU With Integrated Graphics', 'Realtek Audio Codec', '2/4/5.1/7.1-channel', '1 x PCIe 5.0 x16 Slot', '2 x SATA3 6Gb/s port(s), 2 x M.2 Socket', '1 x DisplayPort, 1 x HDMI™ port, 2 x antenna connectors (2T2R), 2 x Audio jacks, 1 x Q-Flash Plus button, 1 x Optical S/PDIF out, 1 x RJ-45 port, 3 x USB 3.2 Gen 2 Type-A ports, 2 x USB 3.2 Gen 1 Type-A ports, 1 x Thunderbolt 4 (USB Type-C)', 'Realtek 2.5GbE LAN', '100/1000/2500 Mbps', '17.0 cm x 17.0 cm', '24+8 Pin', 'Mini-ITX', '3 Years'),
(234, 'ASUS', 'AMD Ryzen 9000 Series, AMD Ryzen 8000 Series, AMD Ryzen 7000 Series', 'AM5', 'AMD B850', '2 x DIMM', 'DDR5', '128GB', 'Requires a CPU With Integrated Graphics', 'ROG SupremeFX ALC4080', '7.1 Surround Sound High Definition Audio', '1 x PCIe 5.0 x16 Slot', '2 x SATA3 6Gb/s port(s), 2 x M.2 Socket', '1 x HDMI™ port, 2 x USB 2.0 ports, 1 x Optical S/PDIF Out connector, 3 x Audio jacks, 1 x Clear CMOS button, 1 x BIOS FlashBack button, 1 x Wi-Fi Module, 1 x Intel® 2.5Gb Ethernet port, 1 x FlexKey button, 1 x USB 20Gbps Type-C, 4 x USB 10Gbps Type-A, 1 x USB 10Gbps Type-C', 'Intel 2.5Gb Ethernet', '100/1000/2500 Mbps', '17.0 cm x 17.0 cm', '24+8 Pin', 'Mini-ITX', '3 Years');

-- --------------------------------------------------------

--
-- Table structure for table `monitor_details`
--

CREATE TABLE `monitor_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `display_size` varchar(50) DEFAULT NULL,
  `panel_size` varchar(50) DEFAULT NULL,
  `resolution` varchar(50) DEFAULT NULL,
  `resolution_type` varchar(50) DEFAULT NULL,
  `display_color` varchar(50) DEFAULT NULL,
  `display_viewing_area` varchar(100) DEFAULT NULL,
  `brightness` text DEFAULT NULL,
  `contrast_ratio` varchar(50) DEFAULT NULL,
  `response_time` varchar(50) DEFAULT NULL,
  `aspect_ratio` varchar(50) DEFAULT NULL,
  `refresh_rate` varchar(50) DEFAULT NULL,
  `screen_curvature` varchar(50) DEFAULT NULL,
  `pixel_pitch` varchar(50) DEFAULT NULL,
  `pixel_per_inch` varchar(50) DEFAULT NULL,
  `viewing_angle` text DEFAULT NULL,
  `color_gamut` text DEFAULT NULL,
  `color_accuracy` varchar(50) DEFAULT NULL,
  `hdr_support` text DEFAULT NULL,
  `adaptive_sync` varchar(50) DEFAULT NULL,
  `display_surface` varchar(50) DEFAULT NULL,
  `flicker_free` varchar(50) DEFAULT NULL,
  `low_blue_light` varchar(50) DEFAULT NULL,
  `connectivity` text DEFAULT NULL,
  `signal_frequency` text DEFAULT NULL,
  `built_in_speaker` varchar(100) DEFAULT NULL,
  `power_consumption` text DEFAULT NULL,
  `voltage` varchar(50) DEFAULT NULL,
  `mechanical` text DEFAULT NULL,
  `dimensions` text DEFAULT NULL,
  `weight` text DEFAULT NULL,
  `accessory_in_box` text DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `monitor_details`
--

INSERT INTO `monitor_details` (`product_id`, `brand`, `display_size`, `panel_size`, `resolution`, `resolution_type`, `display_color`, `display_viewing_area`, `brightness`, `contrast_ratio`, `response_time`, `aspect_ratio`, `refresh_rate`, `screen_curvature`, `pixel_pitch`, `pixel_per_inch`, `viewing_angle`, `color_gamut`, `color_accuracy`, `hdr_support`, `adaptive_sync`, `display_surface`, `flicker_free`, `low_blue_light`, `connectivity`, `signal_frequency`, `built_in_speaker`, `power_consumption`, `voltage`, `mechanical`, `dimensions`, `weight`, `accessory_in_box`, `warranty`) VALUES
(293, 'LENOVO', '22\"', '21.5\" IPS', '1920 x 1080', 'FHD', '16.7 Million 8 bits', '476.1 x 267.8 mm', '250 cd/m²', '1300:1', '4ms (GtG at Extreme), 6ms (Typical GTG)', '16:9', '100Hz', 'Flat screen', '0.248 x 0.248 mm', '102', '178° (H) / 178° (V)', 'sRGB : 99%', '', '', '', 'Anti-Glare', '', 'Yes', '1 x HDMI 1.4, 1 x VGA', '', '', 'Consumption (typical) : 10.5 Watt, Consumption (max) : 20 Watt', '', 'VESA Mount : 100x100mm, Tilt : -5° ~ +22°', '489.3 x 379.4 x 174 mm', 'Net 2.5 kg / With stand 2.8 kg / With packaging 4.1 kg', '1 x HDMI Cable', '3 Years'),
(298, 'MSI', '25\"', '24.5\" IPS', '1920 x 1080', 'FHD', '16.7 Million', '543.744 x 302.616 (mm)', '250 cd/m²', '1500 : 1', '1ms (MPRT) / 4ms (GtG)', '16 : 9', '120Hz', 'Flat screen', '0.2832 x 0.2802 mm', '', '178° (H) / 178° (V)', 'sRGB : 99% (CIE1976)', '', '', 'Adaptive-Sync', 'Anti-Glare', 'Yes', 'Yes', '1 x HDMI 1.4b, 1 x VGA', 'HDMI : 1920 x 1080 @120Hz, VGA : 1920 x 1080 @60Hz', '', 'Input Voltage : 100-240 V / 50/60Hz', '', 'VESA Mount : 100x100mm, Tilt : -5° ~ +20°', '557.2 x 413.9 x 192 mm', '2.84 kg / 5.54 kg', '', '3 Years'),
(300, 'DAHUA', '25\"', '24.5\" IPS', '1920 x 1080', 'FHD', '16.7 Million', '543.744 x 302.616 (mm)', '300 cd/m² (Typ.)', '1500 : 1', '1ms (MPRT)', '16 : 9', '144Hz', 'Flat screen', '0.2832 x 0.2802 mm', '', '178° (H) / 178° (V)', 'NTSC : 85% (Typ), sRGB : 99%', '', 'HDR10', '', 'Haze 25%, 3H', '', 'Yes', '1 x HDMI 2.0, 1 x DisplayPort 1.4, 1 x Audio Out', '', '', 'Consumption (max) : 23.8 Watt, Consumption (typical) : 19 Watt, Power Standby Mode : <0.5 Watt, Power Supply : 12VDC 2.5A, Power Type : External Power Adaptor', '', 'VESA Mount : 100x100mm, Tilt : -5° ~ +20°', '557.7 x 330.6 x 58.1 mm', 'Net Weight : 2.9 kg, Gross Weight : 3.90 kg', '1 x HDMI Cable, Setup Guide / User manual, Power adapter', '3 Years'),
(301, 'LG', '24\"', '23.8\" IPS', '1920 x 1080', 'FHD', '16.7 Million', '', '250 cd/m² (Typ.), 220 cd/m² (Min)', '1500 : 1 (Typ.), 1050 : 1 (Min.)', '5ms (GtG at Faster)', '16 : 9', '120Hz', 'Flat screen', '0.2745 x 0.2745 mm', '', '178° (H) / 178° (V)', 'sRGB : 99% (Typ), sRGB : 95% (Min) (CIE1931)', '', 'HDR10', 'Adaptive-Sync', '', 'Yes', 'Yes', '1 x HDMI, 1 x VGA, 1 x Headphone jack', '', '', 'Consumption (Sleep Mode) : <0.5 Watt, Consumption (DC Off) : <0.3 Watt, Power Input : 100-240 V ~ 50/60Hz, Power Type : External Power Adaptor', '', 'VESA Mount : 100x100mm, Tilt : -5° ~ +20°', '539.2 x 417.6 x 220 mm', 'Net Weight without stand : 2.3 kg, Net Weight with stand : 3.2 kg, Weight with Packaging : 4.4 kg', '1 x HDMI Cable, 1 x VGA Cable', '3 Years'),
(302, 'VIEWSONIC', '16\"', '15.6\"', '1920 x 1080', 'FHD (Full HD)', '16.7 Million 8 bits (6bits+FRC)', '', '250 cd/m² (Typ.)', '1000 : 1 (Typ.), 50 Million : 1 (DCR)', '7ms (Typical GTG)', '16 : 9', '60Hz', 'Flat screen', '0.179 x 0.179 mm', '', '178° (H) / 178° (V)', 'NTSC : 45% size (Typ), sRGB : 64% size (Typ)', '', '', '', 'Anti-Glare, 3H Hard Coating', 'Yes', 'Yes Software solution', '1 x HDMI 1.4, 1 x USB-C 3.2 DisplayPort Alt Mode power charger 65 Watt, 1 x USB-C POWER INPUT, 1 x 3.5mm Audio Out', 'HDMI : 15~82KHz (H) / 50~75Hz (V), Type-C : 24~82KHz (H) / 50~75Hz (V)', '2 x 1 Watt Speakers', 'Eco Mode (Conserve) : 6 Watt, Eco Mode (Optimized) : 6.5 Watt, Consumption (typical) : 7 Watt, Consumption (max) : 8.5 Watt, Power Supply : External (Optional), Stand-by : 0.5 Watt', '', 'Tilt : 20º ~ 45º', '357.8 x 210.5 x 13.9 mm', 'Net : 0.7 kg, Net Weight without stand : 0.7 kg, Gross : 1.5 kg', '1 x Quick Start Guide, 1 x USB Type-C Cable Male-Male, 1 x Sleeve case', '3 Years'),
(303, 'VIEWSONIC', '24\"', '23.8\" IPS', '1920 x 1080', 'FHD', '16.7 Million 8 bits (6bits+FRC)', '', '400 cd/m² (Typ.)', '50 Million : 1 (DCR), 1500 : 1 (Typ.)', '1ms (MPRT)', '16 : 9', '144Hz', 'Flat screen', '0.275 x 0.275 mm', '', '178° (H) / 178° (V)', 'NTSC : 80% (Typ), sRGB : 114% (Typ)', '', '', '', 'Anti-Glare 3H Hard Coating', 'Yes', 'Yes', '1 x HDMI 1.4, 1 x VGA, DC Socket', 'RGB Analog : 24 ~ 86KHz (H) / 48~75Hz (V), HDMI : 30~182KHz (H) / 48 ~ 144Hz (V)', '', 'Consumption (max) : 24 Watt, Consumption (typical) : 21 Watt, Eco Mode (Conserve) : 13W, Eco Mode (Optimized) : 17 Watt, Stand-by : 0.5 Watt, Power Supply : External Power Adaptor', 'AC 100-240V', 'VESA Mount : 100x100mm, Tilt : -5° ~ +20°', '542.18 x 419.07 x 189.2 mm', 'Net Weight without stand : 2.5 kg, Net Weight with stand : 2.8 kg, Weight with Packaging : 4.0 kg', '1 x HDMI Cable, 1 x AC/DC Adapter, 1 x Quick Start Guide, 1 x Power plug or 2', '3 Years'),
(304, 'AOC', '27\"', '27\" IPS', '1920 x 1080', 'FHD', '16.7 Million', '', '300 cd/m²', '20 Million : 1 (DCR), 1500 : 1', '0.5ms (MPRT) / 4ms (GtG)', '16 : 9', '144Hz', 'Flat screen', '0.3114 mm', '81.59', '178° (H) / 178° (V)', 'sRGB : 128.4% (CIE1976), DCI-P3 : 95.5% (CIE1976), Adobe RGB : 91.5% (CIE1976)', '', 'HDR10', 'Adaptive-Sync', 'Anti-Glare, 3H hardness', 'Yes', 'Yes', '1 x HDMI 1.4, 1 x DisplayPort 1.4, 1 x Headphone jack', '30 ~ 160KHz (H) / 48 ~ 144Hz (V)', '', '', '', 'VESA Mount : 100x100mm, Tilt : -5° ~ +23°', '616 x 447.4 x 205.6 mm.', 'Net Weight without stand : 2.8 kg, Net Weight with stand : 3.11 kg, Gross Weight : 5.4 kg', '1 x HDMI Cable, 1 x Power cable', '3 Years'),
(305, 'DAHUA', '24.5\"', '25\"', '1920 x 1080', 'FHD', '16.7 Million', '', '300 nits', '1000 : 1', '0.5ms (MPRT)', '16 : 9', '180Hz', 'Flat screen', '', '', '178° (H) / 178° (V)', 'sRGB : 100%, NTSC : 85%', '', '', '', '', 'Yes', 'Yes', '1 x HDMI, 1 x DisplayPort, 1 x 3.5mm Audio Out', '', '', '36 Watt', '', '', '', '2.9 kg', '', '3 Years'),
(306, 'MSI', '24\"', '24.1\" Rapid TN', '1920 x 1080', 'FHD', '1.07 Billion 10 bits (8bits+FRC)', '535.68 x 298.08 mm', '350 cd/m² (SDR), 500 cd/m² (HDR Peak)', '1000 : 1 (Typ.), 100 Million : 1 (DCR)', '0.1ms (GtG at Min)', '16 : 9', '600Hz', 'Flat screen', '0.279 (H) x 0.276 (V)', '', '170° (H) / 160° (V)', 'Adobe RGB : 89%, DCI-P3 : 93%, sRGB : 119%', '', 'VESA DisplayHDR™ 400', 'Adaptive-Sync', 'Anti-Glare', 'Yes', 'Yes', '2 x HDMI 2.1, 1 x DisplayPort 1.4a (HBR3), 1 x USB-C (DP alt.) w/ 98W PD, 1 x Headphone jack, 3 x USB-A 2.0, 1 x USB-B 2.0', '153.85~663KHz (H) / 60~600Hz (V)', '', 'Power Input : 100-240 V 50/60Hz', '', 'Kensington Lock : Yes, VESA Mount : 100x100mm, Height Adjustment : 0~130mm, Tilt : -5° ~ +20°, Swivel : -30° ~30°, Pivot : -90° ~ +90°', '560.1 x 521.7 x 227.9 mm', 'Net Weight : 6.9 kg, Gross Weight : 9.8 kg', '1 x HDMI Cable, 1 x Quick Start Guide, 1 x USB Type-C Cable, 1 x DisplayPort Cable, 1 x Power cord, 2 x Stand Screw, 4 x VESA Wall Mount Screw, 1 x USB Type-B to A Cable', '3 Years'),
(307, 'GIGABYTE', '27\"', '27\" WOLED', '2560 x 1440', '2K QHD', '1.07 Billion 10 bits', '586.75 x 330.05 mm', '335 cd/m² (Typ, SDR APL 100%), 1500 cd/m² (Typ, HDR APL 1.5%)', '1.5 Million :: 1', '0.03ms (GtG)', '16 : 9', '280Hz', 'Flat screen', '0.2292 x 0.2292 mm', '', '178° (H) / 178° (V)', 'DCI-P3 : 99.5%, BT 2020 : 84%', 'Delta E< 2', 'VESA DisplayHDR™ 500 True Black', 'NVIDIA® G-SYNC® Compatible', 'Anti-Reflection', 'Yes', 'Yes', '2 x HDMI 2.1, 1 x DisplayPort 1.4, 1 x USB-C Upstream port Alternate Mode with Power Delivery up to 18 Watt, 2 x USB-A 3.2 Downstream port, 1 x USB-B 3.2 Upstream port, 1 x Earphone Jack', '', '2 x 5 Watt Speakers', 'Power Consumption : 35 Watt, Power Saving Mode : <0.5 Watt, Power Off Mode : <0.3 Watt, Power Type : Power Adapter', 'AC 100-240V ~ 50/60Hz', 'Kensington Lock : Yes, VESA Mount : 100x100mm, Height Adjustment : 130mm, Tilt : -5° ~ +21°, Swivel : +15° ~ -15°, Pivot : -0°~+90°', '604.4 x 526.5 x 187.5 mm', 'Net Weight without stand : 4.05 kg, Net Weight with stand : 6.0 kg, Gross Weight : 8.75 kg', '1 x HDMI Cable, 1 x Quick Start Guide, 1 x DisplayPort Cable, Warranty Card, 1 x Power cable, Color pre-calibration report, 1 x USB Cable', '3 Years'),
(308, 'BENQ', '24.1\"', '24.1\" TN', '1920 x 1080', 'FHD', '', '', '320 cd/m²', '1000 : 1', '', '16 : 9', '400Hz', 'Flat screen', '0.28 x 0.28 mm', '', '', '', '', '', 'Adaptive-Sync', '', 'Yes', 'Yes', '3 x HDMI 2.0, 1 x DisplayPort 1.4, 1 x 3.5mm Audio Out', '', '', '65 Watt', '', '', '576 x 517~362 x 209 mm', '5.8 Kg', '', '3 Years');

-- --------------------------------------------------------

--
-- Table structure for table `mousepad_details`
--

CREATE TABLE `mousepad_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `size` varchar(50) DEFAULT NULL,
  `material` varchar(100) DEFAULT NULL,
  `thickness` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mouse_details`
--

CREATE TABLE `mouse_details` (
  `product_id` int(11) NOT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `click_life_span` varchar(50) DEFAULT NULL,
  `scroll_wheel` varchar(50) DEFAULT NULL,
  `number_of_buttons` varchar(50) DEFAULT NULL,
  `battery_life` varchar(50) DEFAULT NULL,
  `interface` varchar(100) DEFAULT NULL,
  `sensor_resolution` varchar(50) DEFAULT NULL,
  `sensor_technology` varchar(100) DEFAULT NULL,
  `wireless_technology` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mouse_details`
--

INSERT INTO `mouse_details` (`product_id`, `dimensions`, `click_life_span`, `scroll_wheel`, `number_of_buttons`, `battery_life`, `interface`, `sensor_resolution`, `sensor_technology`, `wireless_technology`, `color`, `warranty`, `brand`) VALUES
(327, '62 x 94 x 36 mm', '', 'Yes', '3 buttons', '3-6 Months', 'USB 2.0', '1000 DPI', 'Mosart H383', 'Wireless 2.4G', 'PINK', '1 Year', 'MOFII'),
(328, '6.2 x 9.9 x 4.0 cm', '', 'Yes', '4 buttons', '3-6 Months', 'USB 2.0', '800 / 1,200 / 1,600 DPI', 'Mosart H383', 'Wireless 2.4G', 'PINK', '1 Year', 'MOFII'),
(329, '104.7 x 66.5 x 38 mm', '', 'Yes', '3 buttons', '1 x AA', '2.4GHz Wireless', '1000 DPI', 'Optical sensor', 'Wireless 2.4G', 'PINK', '1 Year', 'MOFII'),
(330, '', '20 MILLION', 'Yes', '7 buttons', 'None', 'USB', '3,600 DPI', '', 'USB', 'BLACK', '2 Years', 'ONIKUMA'),
(331, '123 x 67 x 44 mm', '5 MILLION', 'Yes', '5 buttons', 'Up to 85 Hours', '2.4GHz Wireless', '800-2,000 DPI', 'Optical sensor', 'Wireless 2.4G', 'BLACK', '1 Year', 'FANTECH'),
(332, '39.8 x 67.2 x 119.7 mm', '', 'Yes', '6 buttons', 'Up to 90 hours at 1 kHz polling', '2.4GHz WIRELESS & WIRED', '26,000 DPI', 'HyperX 26K', 'Wireless 2.4G Bluetooth 5.0', 'BLACK', '2 Years', 'HyperX'),
(333, '128 x 68 x 44 mm', '90 MILLION', 'Yes', '5 buttons', 'None', 'USB / WIRELESS / WIRED', '30,000 DPI', 'Focus Pro 30K Optical Sensor', 'Razer HyperSpeed Wireless', 'WHITE', '2 Years', 'RAZER'),
(334, '126 x 68 x 44 mm', '100 MILLION', 'Yes', '7 buttons', '400mAh 2x', 'USB receiver', '26,000 - 30,000 DPI', 'PIXART PAW3950', 'Wireless 2.4G / USB / BLUETOOTH', 'RED', '2 Years', 'AULA'),
(335, '61.2 x 118.4 x 38.6 mm', '', 'Yes', '5 buttons', '95 hours', 'WIRELESS / USB Type-C', '100 – 44,000 DPI', 'HERO 2', 'WIRELESS', 'WHITE', '2 Years', 'LOGITECH'),
(336, '116.6 x 62.15 x 38.2 mm', '10 MILLION', 'Yes', '6 buttons', '250 hours', 'WIRELESS', '200 – 12,000 DPI', 'HERO', 'WIRELESS', 'WHITE', '2 Years', 'LOGITECH'),
(350, '780 x 300 x 3 mm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'FANTECH'),
(351, '900 x 300 x 3 mm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'FANTECH'),
(352, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DW'),
(353, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'DW'),
(354, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'RAZER'),
(355, '450 x 400 x 6 mm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'STEELSERIES'),
(356, '900 x 400 x 4 mm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LOGA'),
(357, '85 x 40 cm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'LOGA'),
(358, '900 x 400 x 4 mm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'EGA');

-- --------------------------------------------------------

--
-- Table structure for table `notebook_details`
--

CREATE TABLE `notebook_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `model` varchar(100) DEFAULT NULL,
  `processors` varchar(255) DEFAULT NULL,
  `processor_speed` varchar(255) DEFAULT NULL,
  `video_graphics` varchar(255) DEFAULT NULL,
  `screen_size` varchar(50) DEFAULT NULL,
  `display` varchar(255) DEFAULT NULL,
  `memory` varchar(100) DEFAULT NULL,
  `memory_slots` varchar(50) DEFAULT NULL,
  `max_memory` varchar(50) DEFAULT NULL,
  `storage` varchar(100) DEFAULT NULL,
  `operating_system` varchar(100) DEFAULT NULL,
  `camera` varchar(100) DEFAULT NULL,
  `optical_drive` varchar(50) DEFAULT NULL,
  `connection_port` text DEFAULT NULL,
  `wifi_bluetooth` varchar(100) DEFAULT NULL,
  `battery` varchar(100) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notebook_details`
--

INSERT INTO `notebook_details` (`product_id`, `brand`, `model`, `processors`, `processor_speed`, `video_graphics`, `screen_size`, `display`, `memory`, `memory_slots`, `max_memory`, `storage`, `operating_system`, `camera`, `optical_drive`, `connection_port`, `wifi_bluetooth`, `battery`, `color`, `dimensions`, `weight`, `warranty`) VALUES
(1, 'MSI', 'THIN 15 B13U', 'Intel® Core™ i5-13420H Processors (13th Gen)', '2.1GHz up to 4.6GHz, 12MB Intel Smart Cache', 'NVIDIA® GeForce RTX™ 3050 Laptop GPU 4GB GDDR6', '15.6\"', 'FHD (1920 x 1080) IPS, 144Hz, 45% NTSC', '16GB (8GB x2) DDR4 3200MHz', NULL, '64GB DDR4 3200MHz', '512GB PCIe® NVMe™ M.2 SSD', 'Windows 11 Home + Office Home & Student 2024', 'HD type (30fps@720p)', 'No', '1 x HDMI™ port, 3 x USB 3.2 Gen 1 Type-A ports, 1 x Headphone-out, 1 x Mic-in, 1 x RJ45 LAN port, 1 x USB 3.2 Gen 1 Type-C port', 'Wi-Fi 6E (802.11ax)+Bluetooth 5.3', '3-Cell Battery, 52.4WHr', 'Cosmos Gray', '359 x 254 x 21.7 mm.', '1.86 kg', '2 Years'),
(21, 'ASUS', 'VIVOBOOK GO 15 X1504GA-NJ322W', 'Intel Core i3-N305', 'Up to 3.8GHz', 'Intel UHD Graphics', '15.6\"', 'FHD (1920x1080) Anti-Glare', '8GB DDR4', '1', '16GB', '512GB SSD PCIe', 'Windows 11 Home', 'HD 720p', 'None', 'USB-C, USB-A, HDMI, Audio Jack', 'Wi-Fi 6E, Bluetooth 5.3', '3-cell Li-ion, 42Wh', 'Cool Silver', '32.54 x 21.36 x 1.79 cm', '1.63 kg', '2 Years'),
(187, 'ACER', 'ASPIRE 7', 'Intel® Core™ i5-12450H (12th Gen)', '2.0GHz up to 4.4GHz, 12MB Intel Smart Cache', 'NVIDIA® GeForce RTX™ 3050 Laptop GPU 6GB GDDR6', '15.6\"', 'FHD (1920x1080), 16:9, IPS, 144Hz, Acer ComfyView™ LED backlit TFT LCD', '16GB DDR4 SO-DIMM', '1', '16GB', '512GB PCIe® 4.0 NVMe™ M.2 SSD', 'Windows 11 Home', 'HD camera 720p HD audio / video recording', 'No', '1 x HDMI port, 1 x USB 3.2 Gen 1, 1 x USB 2.0, 1 x Mini DisplayPort, 1 x 3.5mm combo jack, 1 x microSD card reader, 2 x USB Type-C', 'Wi-Fi 6 (802.11ax) + Bluetooth 5.1', '4-Cell, Battery 54.8WHr', 'BLACK', '359.5 x 238 x 22.7 mm', '1.99 kg', '3 Years'),
(188, 'ACER', 'NITRO LITE16', 'Intel® Core™ i5-13420H (13th Gen)', '2.1 GHz (12MB Cache, up to 4.6 GHz, 8 cores, 12 Threads)', 'NVIDIA® GeForce RTX™ 2050 Laptop GPU 4GB GDDR6', '16\"', 'WUXGA (1920x1200), 16:10, IPS 165Hz, NTSC 45%', '16GB DDR5', '1x DDR5 Slot', '16GB', '512GB PCIe® 4.0 NVMe™ M.2 SSD', 'Windows 11 Home', 'Acer Webcam', 'No', '1 x HDMI port, 2 x USB 3.2 Gen 1 Type-A, 1 x RJ45 LAN, 1 x Headphone, 1 x USB 3.2 Gen 2 10Gbps Type-C', 'Wi-Fi 6 (802.11ax 2x2) + Bluetooth 5.0', '3-Cell Li-ion 53WHrs', 'PEARL WHITE', '362.2 x 248.47 x 22.9 mm', '1.95 kg', '3 Years'),
(189, 'MSI', 'THIN 15 B13U', 'Intel® Core™ i5-13420H (13th Gen)', '2.1GHz up to 4.6GHz, 12MB Intel Smart Cache', 'NVIDIA® GeForce RTX™ 3050 Laptop GPU 4GB GDDR6', '15.6\"', 'FHD (1920 x 1080) IPS, 144Hz, 45% NTSC', '16GB (8GB x2) DDR4 3200MHz', '2x DDR4 Slots', '64GB', '512GB PCIe® NVMe™ M.2 SSD', 'Windows 11 Home', 'HD type (30fps@720p)', 'No', '1 x HDMI port, 3 x USB 3.2 Gen 1 Type-A, 1 x Headphone-out, 1 x Mic-in, 1 x RJ45 LAN, 1 x USB 3.2 Gen 1 Type-C', 'Wi-Fi 6E (802.11ax) + Bluetooth 5.3', '3-Cell Battery, 52.4WHr', 'Cosmos Gray', '359 x 254 x 21.7 mm', '1.86 kg', '2 Years'),
(190, 'LENOVO', 'LOQ 15ARP9', 'AMD Ryzen 5 7235HS', '3.2GHz up to 4.5GHz, 2MB L2 Cache / 8MB L3 Cache', 'NVIDIA® GeForce RTX™ 3050 Laptop GPU 6GB GDDR6', '15.6\"', 'FHD (1920x1080) IPS 300nits Anti-glare, 100% sRGB, 144Hz, G-SYNC', '12GB (12GB x1) DDR5 4800MHz SO-DIMM', '2x DDR5 SO-DIMM Slots dual-channel capable', '32GB DDR5 4800MHz', '512GB PCIe® 4.0 x4 NVMe™ M.2 2242 SSD', 'Windows 11 Home', 'HD 720p with E-shutter', 'No', '1 x RJ-45 port, 3 x USB 3.2 Gen 1 5Gbps Type-A, 1 x HDMI 2.1 up to 8K/60Hz, 1 x Headphone/mic combo (3.5mm), 1 x Power connector, 1 x USB 3.2 Gen 2 10Gbps Type-C with Lenovo PD 140W & DisplayPort 1.4', 'Wi-Fi 6 11ax, 2x2 + BT5.2', '60WHr (Integrated)', 'Luna Grey', '359.86 x 258.7 x 21.9 - 23.9 mm', '2.37 kg', '2 Years'),
(191, 'ACER', 'NITRO LITE16', 'Intel® Core™ i5-13420H (13th Gen)', '2.1GHz up to 4.6GHz, 12MB Intel Smart Cache', 'NVIDIA® GeForce RTX™ 3050 Laptop GPU 6GB GDDR6', '16\"', 'WUXGA (1920x1200), IPS, 165Hz, 45% NTSC color gamut', '16GB (8GB x2 DDR5, 8GB Onboard + 8GB SO-DIMM)', '1x DDR5 Slot + 8GB Onboard', '16GB', '512GB PCIe® 4.0 NVMe™ M.2 SSD', 'Windows 11 Home', '2M FHD webcam + privacy shutter', 'No', '1 x HDMI port, 2 x USB 3.2 Gen 1 (1 with power-off USB charging), 1 x RJ-45, 1 x Headphone, 1 x USB 3.2 Gen 2 10Gbps Type-C (Thunderbolt™ 4 / USB charging)', 'Wi-Fi 6 (802.11ax) + Bluetooth 5.0', '3-Cell Li-ion 53WHrs', 'Shale Black', '362.2 x 248.47 x 22.9 mm', '1.95 kg', '3 Years'),
(192, 'ACER', 'NITRO V 15 ANV15-41-R488', 'AMD Ryzen™ 5 6600H', '3.3GHz up to 4.5GHz, 3MB L2 Cache / 16MB L3 Cache', 'NVIDIA® GeForce RTX™ 3050 Laptop GPU 6GB GDDR6', '15.6\"', 'FHD (1920x1080), IPS, 165Hz, 100% sRGB', '32GB (16GB x2) DDR5 5200MHz SO-DIMM', '2x Slots', '32GB', '512GB PCIe® 4.0 NVMe™ M.2 SSD', 'Windows 11 Home', 'Acer Webcam', 'No', '3 x USB 3.2 Gen 1 Type-A, 1 x Headphone/microphone combo (3.5mm), 1 x RJ45 LAN, 1 x HDMI 2.1, 1 x USB4 40Gbps Type-C', 'Wi-Fi 6 (802.11ax) + Bluetooth 5.1', '4-Cell', 'Obsidian Black', '363.2 x 238.7 x 23.6 mm', '2.10 kg', '3 Years'),
(193, 'ASUS', 'A15 FA506NCR-HN007W', 'AMD Ryzen™ 7 7435HS', '3.1GHz (20MB Cache, up to 4.5 GHz, 8 cores, 16 Threads)', 'NVIDIA® GeForce RTX™ 3050 Laptop GPU 4GB GDDR6', '15.6\"', 'FHD (1920x1080) 16:9, IPS, 144Hz, anti-glare, 62.5% sRGB, 47.34% Adobe Adaptive-Sync', '8GB (8GB x1) DDR5 5600MHz', '2x DDR5 SO-DIMM Slots', '64GB DDR5 4800MHz', '512GB PCIe® 4.0 NVMe™ M.2 SSD', 'Windows 11 Home', '720p HD camera, Built-in array microphone', 'No', '1 x RJ-45, 3 x USB 3.2 Gen 1 Type-A, 1 x USB 3.2 Gen 2 Type-C, 1 x 3.5mm Combo Audio Jack, 1 x Power connector, 1 x HDMI 2.1', 'Wi-Fi 6 (802.11ax) + Bluetooth 5.3', '3-Cell Li-ion 48WHrs, 3S1P', 'Graphite Black', '359 x 256 x 22.8 ~ 24.5 mm', '2.30 kg', '2 Years'),
(194, 'HP', 'VICTUS 15', 'Intel® Core™ i5-13420H (13th Gen)', '2.1GHz up to 4.6GHz, 12MB Intel Smart Cache', 'NVIDIA® GeForce RTX™ 4050 Laptop GPU 6GB GDDR6', '15.6\"', 'FHD (1920x1080), IPS, 144Hz, micro-edge, anti-glare, 300nits, 62.5% sRGB', '16GB (16GB x1) DDR4', '2x Slots DDR4', '16GB', '512GB PCIe® NVMe™ M.2 SSD', 'Windows 11 Home', 'HP Wide Vision 720p HD camera with temporal noise reduction and integrated dual array digital microp', 'No', '1 x RJ-45, 1 x AC smart pin, 1 x USB Type-C 5Gbps, 2 x USB Type-A 5Gbps, 1 x HDMI 2.1, 1 x Headphone/Microphone Combo', 'Wi-Fi 6E (802.11ax) + Bluetooth 5.3', '4-Cell Battery, 70WHr', 'Mica Silver', '357.9 x 255 x 23.5 mm', '2.29 kg', '2 Years'),
(195, 'GIGABYTE', 'A16 CMHH2TH893SH', 'Intel® Core™ i5-13420H (13th Gen)', '2.1GHz up to 4.6GHz, 12MB Intel Smart Cache', 'NVIDIA® GeForce RTX™ 4050 Laptop GPU 6GB GDDR6', '16\"', 'WUXGA (1920x1200), 16:10, 165Hz IPS (NTSC 45% / sRGB 72%)', '16GB (16GB x1) DDR5 5200MHz SO-DIMM', '2x DDR5 Slots', 'Up to 64GB DDR5 5200MHz', '512GB PCIe® NVMe™ M.2 SSD', 'Windows 11 Home', 'HD (720p) Webcam, Build-in array Microphone', 'No', '1 x USB 2.0, 1 x RJ-45, 2 x USB 3.2 Gen 1 Type-A, 1 x USB 3.2 Gen 1 Type-C, 1 x 3.5mm Combo Audio Jack, 1 x DC-in, 1 x HDMI 2.1', 'Wi-Fi 6E (802.11ax) + Bluetooth 5.2', '4-Cell Li-ion Battery, 76WHrs, 4S1P', 'ABYSSAL BLACK', '358.3 x 262.5 x 19.4 ~ 22.9 mm', '2.20 kg', '2 Years'),
(196, 'ASUS', 'VIVOBOOK 16 V3607VU-RP596W', 'Intel Core i5-210H', '2.2GHz, up to 4.8GHz, 12MB Intel Smart Cache', 'NVIDIA® GeForce RTX™ 4050 Laptop GPU 6GB GDDR6', '16\"', 'WUXGA (1920x1200), 16:10 aspect ratio, LED Backlit, 144Hz, 300nits, Anti-glare, 45% NTSC', '16GB DDR5 SO-DIMM', '2x DDR5 SO-DIMM Slots', '16GB', '512GB PCIe® NVMe™ M.2 SSD', 'Windows 11 Home', '1080p FHD camera with privacy shutter', 'No', '2 x USB 3.2 Gen 1 Type-A, 1 x USB 3.2 Gen 1 Type-C (DisplayPort), 1 x HDMI 2.1 FRL, 1 x 3.5mm Combo Audio Jack, 1 x DC-in', 'Wi-Fi 6 (802.11ax) + Bluetooth 5.3', '63WHrs, 3S1P, 3-cell Li-ion', 'MATTE BLACK', '357 x 250 x 22 mm', '1.95 kg', '2 Years'),
(197, 'MSI', 'CYBORG 15', 'Intel Core i5-210H', '2.2GHz, up to 4.8GHz, 12MB Intel Smart Cache', 'NVIDIA GeForce RTX 5050 8GB GDDR7', '15.6\"', 'FHD (1920 x 1080), 144Hz, 45% NTSC, IPS-Level', '16GB (8GB x2) DDR5', '2x Slots', '96GB', '512GB PCIe® 4.0 NVMe™ M.2 SSD', 'Windows 11 Home + Office Home & Student 2024', 'HD type (30fps@720p)', 'No', '1 x RJ-45, 1 x USB 3.2 Gen 2 Type-C (USB3.2 Gen2 / DisplayPort / Power Delivery 3.0), 2 x USB 3.2 Gen 2 Type-A, 1 x Mic-in/Headphone-out Combo, 1 x HDMI (4K @ 60Hz), 1 x DC-in', 'Wi-Fi 6E (802.11ax) + Bluetooth 5.3', '4-Cell, 55.2Whr Battery', 'Translucent Black', '359.3 x 245.25 x 22.15-23.15 mm', '2.10 kg', '2 Years');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `status` enum('pending','processing','shipped','completed','cancelled') DEFAULT 'pending',
  `shipping_firstname` varchar(100) NOT NULL,
  `shipping_lastname` varchar(100) NOT NULL,
  `shipping_phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `shipping_city` varchar(100) NOT NULL,
  `shipping_province` varchar(100) NOT NULL,
  `shipping_postal_code` varchar(10) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `cart_id`, `total_price`, `payment_method`, `status`, `shipping_firstname`, `shipping_lastname`, `shipping_phone`, `shipping_address`, `shipping_city`, `shipping_province`, `shipping_postal_code`, `created_at`) VALUES
(1, 1, 1, 204740.00, 'bank_transfer', 'completed', 'cxmooncm', 'zzz', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 00:44:24'),
(2, 1, 3, 13790.00, 'bank_transfer', 'pending', 'cxmooncm', 'zzz', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 00:46:37'),
(3, 3, 2, 22800.00, 'bank_transfer', 'pending', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 01:59:17'),
(4, 3, 4, 133780.00, 'bank_transfer', 'pending', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 02:10:20'),
(5, 3, 5, 21400.00, 'bank_transfer', 'pending', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 02:11:52'),
(6, 3, 6, 123940.00, 'bank_transfer', 'pending', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 03:44:53'),
(7, 3, 7, 9100.00, 'bank_transfer', 'pending', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 03:45:59'),
(8, 3, 8, 32980.00, 'bank_transfer', 'pending', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 03:53:41'),
(9, 3, 9, 1380.00, 'bank_transfer', 'cancelled', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 03:54:18'),
(10, 1, 11, 500.00, 'bank_transfer', 'pending', 'cxmooncm', 'zzz', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 14:43:45'),
(11, 1, 11, 990.00, 'bank_transfer', 'pending', 'cxmooncm', 'zzz', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 14:47:31'),
(12, 1, 11, 65660.00, 'bank_transfer', 'pending', 'cxmooncm', 'zzz', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 15:14:19'),
(13, 1, 11, 31990.00, 'bank_transfer', 'pending', 'cxmooncm', 'zzz', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 15:19:03'),
(14, 3, 10, 197920.00, 'bank_transfer', 'pending', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 15:52:35'),
(15, 3, 10, 16820.00, 'bank_transfer', 'pending', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 16:01:11'),
(16, 3, 10, 31990.00, 'bank_transfer', 'pending', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 16:07:47'),
(17, 3, 10, 30960.00, 'bank_transfer', 'shipped', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-10-31 16:16:45'),
(18, 3, 10, 151980.00, 'bank_transfer', 'pending', 'gg', 'ez', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2025-11-03 21:11:48'),
(19, 1, 11, 99999999.99, 'bank_transfer', 'pending', 'cxmooncm', 'zzz', '0898274255', 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', '2026-02-01 21:17:44');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL COMMENT 'Price at time of purchase'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 347, 2, 110.00),
(2, 1, 213, 1, 13790.00),
(3, 1, 234, 1, 13490.00),
(4, 1, 243, 1, 3990.00),
(5, 1, 253, 1, 4490.00),
(6, 1, 222, 1, 119990.00),
(7, 1, 263, 1, 1690.00),
(8, 1, 271, 1, 1390.00),
(9, 1, 286, 1, 15390.00),
(10, 1, 308, 1, 21400.00),
(11, 1, 375, 1, 8900.00),
(12, 2, 213, 1, 13790.00),
(13, 3, 347, 1, 110.00),
(14, 3, 375, 1, 8900.00),
(15, 3, 213, 1, 13790.00),
(16, 4, 222, 1, 119990.00),
(17, 4, 213, 1, 13790.00),
(18, 5, 308, 1, 21400.00),
(19, 6, 336, 1, 990.00),
(20, 6, 286, 1, 15390.00),
(21, 6, 214, 1, 19990.00),
(22, 6, 197, 1, 31990.00),
(23, 6, 288, 1, 6190.00),
(24, 6, 196, 1, 27990.00),
(25, 6, 308, 1, 21400.00),
(26, 7, 347, 1, 110.00),
(27, 7, 207, 1, 8990.00),
(28, 8, 197, 1, 31990.00),
(29, 8, 336, 1, 990.00),
(30, 9, 336, 1, 990.00),
(31, 9, 331, 1, 390.00),
(32, 10, 347, 1, 110.00),
(33, 10, 331, 1, 390.00),
(34, 11, 336, 1, 990.00),
(35, 12, 197, 1, 31990.00),
(36, 12, 199, 1, 2490.00),
(37, 12, 293, 1, 2450.00),
(38, 12, 225, 1, 1490.00),
(39, 12, 237, 1, 1590.00),
(40, 12, 288, 1, 6190.00),
(41, 12, 221, 1, 9490.00),
(42, 12, 254, 1, 4790.00),
(43, 12, 267, 1, 3690.00),
(44, 12, 272, 1, 1490.00),
(45, 13, 197, 1, 31990.00),
(46, 14, 213, 1, 13790.00),
(47, 14, 234, 1, 13490.00),
(48, 14, 244, 1, 3990.00),
(49, 14, 286, 1, 15390.00),
(50, 14, 254, 1, 4790.00),
(51, 14, 222, 1, 119990.00),
(52, 14, 267, 1, 3690.00),
(53, 14, 271, 1, 1390.00),
(54, 14, 308, 1, 21400.00),
(55, 15, 199, 1, 2490.00),
(56, 15, 226, 1, 1490.00),
(57, 15, 238, 1, 1590.00),
(58, 15, 282, 1, 890.00),
(59, 15, 249, 1, 2090.00),
(60, 15, 216, 1, 5790.00),
(61, 15, 256, 1, 1190.00),
(62, 15, 270, 1, 1290.00),
(63, 16, 197, 1, 31990.00),
(64, 17, 331, 1, 390.00),
(65, 17, 206, 1, 8290.00),
(66, 17, 228, 1, 1790.00),
(67, 17, 239, 1, 1590.00),
(68, 17, 251, 1, 2290.00),
(69, 17, 256, 1, 1190.00),
(70, 17, 271, 1, 1390.00),
(71, 17, 288, 1, 6190.00),
(72, 17, 215, 1, 4790.00),
(73, 17, 303, 1, 3050.00),
(74, 18, 197, 1, 31990.00),
(75, 18, 222, 1, 119990.00),
(76, 19, 378, 1, 99999999.99);

--
-- Triggers `order_items`
--
DELIMITER $$
CREATE TRIGGER `tr_after_order_item_insert` AFTER INSERT ON `order_items` FOR EACH ROW BEGIN
    UPDATE products
    SET stock_quantity = stock_quantity - NEW.quantity
    WHERE product_id = NEW.product_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `power_supply_details`
--

CREATE TABLE `power_supply_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `energy_efficient` varchar(50) DEFAULT NULL,
  `modular` varchar(50) DEFAULT NULL,
  `continuous_power_w` varchar(50) DEFAULT NULL,
  `psu_form_factor` varchar(50) DEFAULT NULL,
  `input_current` varchar(50) DEFAULT NULL,
  `input_frequency` varchar(50) DEFAULT NULL,
  `mb_connector` varchar(50) DEFAULT NULL,
  `cpu_connector` varchar(50) DEFAULT NULL,
  `pcie_connector` varchar(50) DEFAULT NULL,
  `sata_connector` varchar(50) DEFAULT NULL,
  `fan_size` varchar(50) DEFAULT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `power_supply_details`
--

INSERT INTO `power_supply_details` (`product_id`, `brand`, `energy_efficient`, `modular`, `continuous_power_w`, `psu_form_factor`, `input_current`, `input_frequency`, `mb_connector`, `cpu_connector`, `pcie_connector`, `sata_connector`, `fan_size`, `dimensions`, `weight`, `warranty`) VALUES
(255, 'AEROCOOL', '80 PLUS WHITE', 'Non Modular', '600 Watt', 'ATX', '4.5 A', '47-63Hz', '1 x 20+4-pin', '2 x 4+4-pin', '2 x 6+2-pin', '4', '120 mm', '150 x 140 x 86 mm', '1.28 KG', '3 Years'),
(256, 'AZZA', '80 PLUS BRONZE', 'Non Modular', '550 Watt', 'ATX', '', '47-63Hz', '1 x 20+4-pin', '1 x 4+4-Pin', '2 x 6+2-pin', '5', '', '', '', '3 Years'),
(257, 'FSP', '80 PLUS WHITE', 'Non Modular', '600 Watt', 'ATX', '4.5 A', '50-60Hz', '1 x 24-pin', '1 x 4+4-Pin', '2 x 6+2-pin', '6', '120 mm', '140 x 150 x 86 mm', '', '3 Years'),
(261, 'GIGABYTE', '80 PLUS SILVER', 'Non Modular', '550 Watt', 'ATX', '6.3 A', '50-60Hz', '1 x 20+4-pin', '1 x 4+4-Pin', '2 x 6+2-pin', '5', '120 mm', '140 x 150 x 86 mm', 'N/A', '3 Years'),
(262, 'MSI', '80 PLUS BRONZE', 'Non Modular', '650 Watt', 'ATX', '10 A', '50-60Hz', '1 x 20+4-pin', '1 x 4+4-Pin', '2 x 6+2-pin', '5', '120 mm', '140 x 150 x 86 mm', '1.7 Kg', '5 Years'),
(263, 'THERMALTAKE', '80 PLUS BRONZE', 'Non Modular', '650 Watt', 'ATX', '12 A', '50-60Hz', '1 x 24-pin', '1 x 4+4-Pin', '2 x 6+2-pin', '6', '120 mm', '150 x 140 x 86 mm', 'N/A', '5 Years'),
(264, 'CORSAIR', '80 PLUS BRONZE', 'Non Modular', '650 Watt', 'ATX', '10A-5A', '47-63Hz', '1 x 24-pin', '1 x 4+4-Pin', '1 x 6+2-pin', '3', '120 mm', '150 x 125 x 86 mm', '2.37 Kg', '5 Years'),
(265, 'GIGABYTE', '80 PLUS SILVER', 'Non Modular', '650 Watt', 'ATX', '6.3 A', '50-60Hz', '1 x 20+4-pin', '2 x 4+4-pin', '2 x 6+2-pin', '5', '120 mm', '140 x 150 x 86 mm', 'N/A', '3 Years'),
(266, 'MSI', '80 PLUS BRONZE', 'N/A', '650 Watt', 'ATX', 'N/A', '50-60Hz', '1 x 20+4-pin', '2 x 4+4-pin', '2 x 6+2-pin', '5', '120 mm', '150 x 140 x 86 mm', 'N/A', '3 Years'),
(267, 'CORSAIR', '80 PLUS GOLD', 'Fully Modular', '850 Watt', 'ATX', '10A-5A', '47-63Hz', '1 x 24-pin', '2 x 4+4-pin', '1 x 12+4-pin, 3 x 6+2-pin', '6', '120 mm', '140 x 150 x 86 mm', '2.96 Kg', '7 Years');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `brand` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `price`, `stock_quantity`, `category_id`, `brand`) VALUES
(187, 'NOTEBOOK (โน้ตบุ๊ค) ACER ASPIRE 7 A715-59G-54H5 (BLACK)', 20990.00, 10, 1, NULL),
(188, 'NOTEBOOK (โน้ตบุ๊ค) ACER NITRO LITE16 NL16-71G-56RJ (PEARL WHITE)', 20990.00, 10, 1, NULL),
(189, 'NOTEBOOK (โน้ตบุ๊ค) MSI THIN 15 B13UC-3266TH (COSMOS GRAY) ', 21990.00, 10, 1, NULL),
(190, 'NOTEBOOK (โน้ตบุ๊ค) LENOVO LOQ 15ARP9 83JC003QTA (LUNA GREY)', 22490.00, 10, 1, NULL),
(191, 'NOTEBOOK (โน้ตบุ๊ค) ACER NITRO LITE 16 NL16-71G-59HM (SHALE BLACK)', 23990.00, 10, 1, NULL),
(192, 'NOTEBOOK (โน้ตบุ๊ค) ACER NITRO V 15 ANV15-41-R488 (OBSIDIAN BLACK)', 24490.00, 10, 1, NULL),
(193, 'NOTEBOOK (โน้ตบุ๊ค) ASUS TUF GAMING A15 FA506NCR-HN007W (GRAPHITE BLACK)', 24990.00, 10, 1, NULL),
(194, 'NOTEBOOK (โน้ตบุ๊ค) HP VICTUS 15-FA2714TX (MICA SILVER)', 26990.00, 10, 1, NULL),
(195, 'NOTEBOOK (โน้ตบุ๊ค) GIGABYTE A16 CMHH2TH893SH i5-13420H', 25990.00, 10, 1, NULL),
(196, 'NOTEBOOK (โน้ตบุ๊ค) ASUS VIVOBOOK 16 V3607VU-RP596W (MATTE BLACK)', 27990.00, 9, 1, NULL),
(197, 'NOTEBOOK (โน้ตบุ๊ค) MSI CYBORG 15 B2RWEKG-057TH (TRANSLUCENT BLACK)', 31990.00, 3, 1, NULL),
(199, 'CPU (ซีพียู) AMD AM4 RYZEN 5 5500 3.6GHz 6C 12T', 2490.00, 8, 2, NULL),
(200, 'CPU (ซีพียู) AMD AM4 RYZEN 5 5600 3.5GHz 6C 12T', 2990.00, 10, 2, NULL),
(201, 'CPU (ซีพียู) AMD AM4 RYZEN 5 5500GT 3.6GHz 6C 12T', 3690.00, 10, 2, NULL),
(202, 'CPU (ซีพียู) AMD AM5 RYZEN 5 8500G 3.5GHz 6C 12T', 5390.00, 10, 2, NULL),
(203, 'CPU (ซีพียู) INTEL 1851 CORE ULTRA 5 225F 3.3GHz 10C 10T', 5990.00, 10, 2, NULL),
(204, 'CPU (ซีพียู) INTEL 1851 CORE ULTRA 5 245KF 3.6GHz 14C 14T', 7790.00, 10, 2, NULL),
(206, 'CPU (ซีพียู) INTEL 1700 CORE I5-14500 5.0GHz 14C 20T', 8290.00, 9, 2, NULL),
(207, 'CPU (ซีพียู) AMD AM5 RYZEN 5 9600X 3.9GHz 6C 12T', 8990.00, 9, 2, NULL),
(208, 'CPU (ซีพียู) AMD AM5 RYZEN 7 7700X 4.5 GHz 8C 16T', 9990.00, 10, 2, NULL),
(209, 'CPU (ซีพียู) INTEL 1700 CORE I7-14700F 5.4GHz 20C 28T', 9990.00, 10, 2, NULL),
(210, 'CPU (ซีพียู) AMD AM5 RYZEN 7 8700G 4.2GHz 8C 16T', 9990.00, 10, 2, NULL),
(211, 'CPU (ซีพียู) INTEL 1851 CORE ULTRA 7 265K 3.3GHz 20C 20T', 10490.00, 10, 2, NULL),
(212, 'CPU (ซีพียู) AMD AM5 RYZEN 7 9700X 3.8GHz 8C 16T', 11990.00, 10, 2, NULL),
(213, 'CPU (ซีพียู) AMD AM5 RYZEN 7 7800X3D 4.2 GHz 8C 16T', 13790.00, 5, 2, NULL),
(214, 'CPU (ซีพียู) INTEL 1851 CORE ULTRA 9 285K 3.2GHz 24C 24T', 19990.00, 9, 2, NULL),
(215, 'VGA(การ์ดจอ) POWERCOLOR FIGHTER RADEON RX 6500 XT - 4GB GDDR6 V3 (AXRX 6500XT 4GBD6-DHV3)', 4790.00, 9, 3, NULL),
(216, 'VGA(การ์ดจอ) MSI GEFORCE RTX 3050 VENTUS 2X 6G OC - 6GB GDDR6', 5790.00, 9, 3, NULL),
(217, 'VGA(การ์ดจอ) XFX SPEEDSTER SWFT210 RADEON RX 7600 CORE - 8GB GDDR6 (RX-76PSWFTFY)', 8290.00, 10, 3, NULL),
(218, 'VGA(การ์ดจอ) ASUS DUAL RADEON RX 7600 O8G-EVO - 8GB GDDR6', 8790.00, 10, 3, NULL),
(219, 'VGA(การ์ดจอ) PALIT GEFORCE RTX 5050 STORMX - 8GB GDDR6 (NE65050019P1-GB2070F)', 8890.00, 10, 3, NULL),
(220, 'VGA(การ์ดจอ) COLORFUL GEFORCE RTX 5050 BATTLE AX DUO - 8GB GDDR6', 9290.00, 10, 3, NULL),
(221, 'VGA(การ์ดจอ) COLORFUL IGAME GEFORCE RTX 5050 ULTRA W DUO OC - 8GB GDDR6', 9490.00, 9, 3, NULL),
(222, 'VGA(การ์ดจอ) MSI GEFORCE RTX 5090 SUPRIM LIQUID SOC - 32GB GDDR7', 119990.00, 5, 3, NULL),
(223, 'VGA(การ์ดจอ) INNO3D GEFORCE RTX 5080 ICHILL FROSTBITE - 16GB GDDR7 (C50803-16D7X-1760FB)', 52990.00, 10, 3, NULL),
(224, 'VGA(การ์ดจอ) INNO3D GEFORCE RTX 5070 X3 OC - 12GB GDDR7 (N50703-12D7X-195064L)', 22490.00, 10, 3, NULL),
(225, 'MAINBOARD (เมนบอร์ด)(AM4) ASROCK A520M-HVS', 1490.00, 9, 4, NULL),
(226, 'MAINBOARD (เมนบอร์ด)(AM4) MSI A520M-A-PRO', 1490.00, 9, 4, NULL),
(227, 'MAINBOARD (เมนบอร์ด)(AM4) ASUS PRIME A520M-K', 1600.00, 10, 4, NULL),
(228, 'MAINBOARD (เมนบอร์ด)(1700) GIGABYTE H610M K DDR4 (REV.2.0)', 1790.00, 9, 4, NULL),
(229, 'MAINBOARD (เมนบอร์ด)(AM5) MSI PRO X870-P WIFI', 7990.00, 10, 4, NULL),
(230, 'MAINBOARD (เมนบอร์ด)(1851) GIGABYTE Z890 EAGLE WIFI7 (REV 1.1)', 7990.00, 10, 4, NULL),
(231, 'MAINBOARD (เมนบอร์ด)(1851) GIGABYTE Z890 GAMING X WIFI7 (REV 1.1)', 8290.00, 10, 4, NULL),
(232, 'MAINBOARD (เมนบอร์ด)(1851) MSI PRO Z890-P WIFI', 8490.00, 10, 4, NULL),
(233, 'MAINBOARD (เมนบอร์ด)(1851) GIGABYTE Z890I AORUS ULTRA (REV 1.0)', 12960.00, 10, 4, NULL),
(234, 'MAINBOARD (เมนบอร์ด)(AM5) ASUS ROG STRIX B850-I-GAMING-WIFI', 13490.00, 8, 4, NULL),
(235, 'RAM NOTEBOOK (แรมโน้ตบุ๊ค) ADATA 8GB 3200MHz DDR4 (AD4S32008G22-SGN)', 799.00, 10, 5, NULL),
(236, 'RAM NOTEBOOK (แรมโน้ตบุ๊ค) ADATA 8GB (8x1) DDR5 5600MHz (AD5S56008G-S)', 1090.00, 10, 5, NULL),
(237, 'RAM (แรม) GeIL ORION PHANTOM GAMING 16GB (8x2) DDR4 3200MHz GRAY (GAOG416GB3200C16BDC)', 1590.00, 9, 5, NULL),
(238, 'RAM (แรม) HIKSEMI ARMOR 16GB (8x2) DDR4 3200Mhz BLACK (HSC416U32D3)', 1590.00, 9, 5, NULL),
(239, 'RAM (แรม) KLEVV BOLT X 16GB (8X2) DDR4 3200MHz (KD48GU880-32A160U)', 1590.00, 9, 5, NULL),
(240, 'RAM NOTEBOOK (แรมโน้ตบุ๊ค) LEXAR 16GB (16x1) DDR4 3200MHz (LD4AS016G-B3200GSST)', 1590.00, 10, 5, NULL),
(241, 'RAM (แรม) HIKSEMI FUTURE RGB 32GB (16x2) DDR5 5600Mhz (WHITE)(HSC532U56F5)', 3990.00, 10, 5, NULL),
(242, 'RAM (แรม) KINGSTON FURY BEAST 32GB (16x2) DDR5 5600MHz WHITE (KF556C40BWK2-32)', 3490.00, 10, 5, NULL),
(243, 'RAM (แรม) KLEVV BOLT V 32GB (16x2) DDR5 6000MHz (PURE WHITE)(KD5AGUA80-60B280I)', 3990.00, 9, 5, NULL),
(244, 'RAM (แรม) KLEVV BOLT V 32GB (16x2) DDR5 6000MHz (CHARCOAL GREY)(KD5AGUA80-60B280H)', 3990.00, 9, 5, NULL),
(245, 'M.2 (เอสเอสดี) LEXAR x iHAVECPU NM620 256GB PCIe/NVMe GEN3x4 (LNM620X256G-RNNBG)', 770.00, 10, 6, NULL),
(246, 'M.2 (เอสเอสดี) WD BLUE SN5000 500GB PCIe/NVMe GEN4 (WDS500G4B0E-00CNZ0)', 1390.00, 10, 6, NULL),
(247, 'M.2 (เอสเอสดี) LEXAR NQ780 512GB PCIe/NVMe GEN4x4 (LNQ780X512G-RNNG)', 1590.00, 10, 6, NULL),
(248, 'SSD (เอสเอสดี) ADATA SU650 1TB (ASU650SS-1TT-R)', 1990.00, 10, 6, NULL),
(249, 'M.2 (เอสเอสดี) KINGSTON NV3 1TB PCIe 4/NVMe M.2 2280 (SNV3S/1000G)', 2090.00, 9, 6, NULL),
(250, 'M.2 (เอสเอสดี) WD BLUE SN5000 1TB PCIe/NVMe GEN4 (WDS100T4B0E)', 2190.00, 10, 6, NULL),
(251, 'M.2 (เอสเอสดี) LEXAR NQ780 1TB PCIe/NVMe GEN4x4 (LNQ780XT001T- RNNG)', 2290.00, 9, 6, NULL),
(252, 'M.2 (เอสเอสดี) KINGSTON NV3 2TB PCIe 4/NVMe M.2 2280 (SNV3S/2000G)', 4490.00, 10, 6, NULL),
(253, 'M.2 (เอสเอสดี) WD BLUE SN5000 2TB PCIe/NVMe GEN4x4 (WDS200T4B0E)', 4490.00, 9, 6, NULL),
(254, 'M.2 (เอสเอสดี) LEXAR NQ790 2TB PCIe/NVMe GEN4x4 (LNQ790X002T-RNNNG)', 4790.00, 8, 6, NULL),
(255, 'PSU (อุปกรณ์จ่ายไฟ) AEROCOOL UNITED POWER 600W (80+WHITE)', 1190.00, 10, 7, NULL),
(256, 'PSU (อุปกรณ์จ่ายไฟ) AZZA PSAZ 550W (80+BRONZE)', 1190.00, 8, 7, NULL),
(257, 'PSU (อุปกรณ์จ่ายไฟ) FSP HV+ 600W (80+WHITE)', 1190.00, 10, 7, NULL),
(261, 'PSU (อุปกรณ์จ่ายไฟ) GIGABYTE GP-P550SS ICE 550W (80+SILVER) WHITE', 1390.00, 10, 7, NULL),
(262, 'PSU (อุปกรณ์จ่ายไฟ) MSI MAG A650BN 650W (80+BRONZE)', 1650.00, 10, 7, NULL),
(263, 'PSU (อุปกรณ์จ่ายไฟ) THERMALTAKE SMART BX1 650W (80+BRONZE)', 1690.00, 9, 7, NULL),
(264, 'PSU (อุปกรณ์จ่ายไฟ) CORSAIR CX650 650W (80+BRONZE)', 1750.00, 10, 7, NULL),
(265, 'PSU (อุปกรณ์จ่ายไฟ) GIGABYTE GP-P650SS 650W (80+SILVER)', 1790.00, 10, 7, NULL),
(266, 'PSU (อุปกรณ์จ่ายไฟ) MSI MAG A650BNL 650W (80+BRONZE) WHITE', 1990.00, 10, 7, NULL),
(267, 'PSU (อุปกรณ์จ่ายไฟ) CORSAIR RM850E WHITE - 850W (80+GOLD) (CP-9020293-NA)', 3690.00, 8, 7, NULL),
(268, 'CASE (เคส) GIGABYTE C102 GLASS ICE (WHITE)(mATX)', 1290.00, 10, 8, NULL),
(269, 'CASE (เคส) iHAVECPU IHC R03 (WHITE)(mATX)', 1290.00, 10, 8, NULL),
(270, 'CASE (เคส) iHAVECPU OM01 (BLACK)(mATX)', 1290.00, 9, 8, NULL),
(271, 'CASE (เคส) SAMA GZS WHITE (ATX)', 1390.00, 7, 8, NULL),
(272, 'CASE (เคส) iHAVECPU G390 V2 (BLACK)(mATX', 1490.00, 9, 8, NULL),
(274, 'CASE (เคส) iHAVECPU IHC 102 WOOD (BLACK)(mATX)', 1490.00, 10, 8, NULL),
(275, 'CASE (เคส) iHAVECPU IHC 102 WOOD (WHITE)(mATX)', 1490.00, 10, 8, NULL),
(276, 'CASE (เคส) iHAVECPU OA01 (BLACK)(ATX)', 1490.00, 10, 8, NULL),
(277, 'CASE (เคส) iHAVECPU OA01 (WHITE)(ATX)', 1490.00, 10, 8, NULL),
(278, 'CASE (เคส) iHAVECPU IHC R07 ARGB (BLACK)(mATX', 1490.00, 10, 8, NULL),
(279, 'FAN (พัดลม) OCYPUS GAMMA F12 ARGB REVERSE BLADE (WHITE)', 290.00, 10, 9, NULL),
(280, 'FAN (พัดลม) MONTECH AX120 PWM WHITE', 390.00, 10, 9, NULL),
(281, 'FAN (พัดลม) MONTECH RX120 PWM WHITE', 390.00, 10, 9, NULL),
(282, 'AIR COOLER (ซิงค์ลม) ID-COOLING SE-214-XT-PLUS', 890.00, 9, 9, NULL),
(283, 'AIR COOLER (ซิงค์ลม) OCYPUS x iHAVECPU DELTA A40 DUAL FAN (WHITE)', 890.00, 10, 9, NULL),
(284, 'AIR COOLER (ซิงค์ลม) OCYPUS x iHAVECPU DELTA A40 DUAL FAN (BLACK)', 890.00, 10, 9, NULL),
(285, 'LIQUID COOLER (ชุดน้ำปิด) TRYX PANORAMA 360 ARGB WHITE', 13990.00, 10, 9, NULL),
(286, 'LIQUID COOLER (ชุดน้ำปิด) ASUS ROG RYUJIN III 360 ARGB EXTREME WHITE EDITION', 15390.00, 7, 9, NULL),
(287, 'LIQUID COOLER (ชุดน้ำปิด) CORSAIR NAUTILUS 360 RS LCD BLACK (CW-9061033-WW)', 4990.00, 10, 9, NULL),
(288, 'LIQUID COOLER (ชุดน้ำปิด) NZXT KRAKEN PLUS 240 RGB BLACK : RL-KR240-B2', 6190.00, 7, 9, NULL),
(289, 'MICROSOFT OFFICE (ไมโครซอฟท์ออฟฟิศ) M365 FAMILY (FPP)', 2690.00, 10, 18, NULL),
(290, 'MICROSOFT OFFICE (ไมโครซอฟท์ออฟฟิศ) OFFICE HOME 2024 ENGLISH APAC EM MEDIALESS', 3390.00, 10, 18, NULL),
(291, 'WINDOWS 11 HOME (ENG / 64 BIT / FPP / USB / HAJ-00090)', 4890.00, 10, 18, NULL),
(292, 'WINDOWS 11 PRO (ENG / 64 BIT / FPP / USB / HAV-00163)', 7390.00, 10, 18, NULL),
(293, 'MONITOR (จอมอนิเตอร์) LENOVO L22-4E - 21.5 IPS FHD 100Hz', 2450.00, 9, 10, NULL),
(298, 'MONITOR (จอมอนิเตอร์) MSI PRO MP251L E2 - 24.5 IPS FHD 120Hz', 2450.00, 10, 10, NULL),
(300, 'MONITOR (จอมอนิเตอร์) DAHUA LM25-B221B - 24.5 IPS FHD 144Hz', 2790.00, 10, 10, NULL),
(301, 'MONITOR (จอมอนิเตอร์) LG 24U411A-B - 23.8 IPS FHD 120Hz', 2890.00, 10, 10, NULL),
(302, 'PORTABLE MONITOR (จอมอนิเตอร์พกพา) VIEWSONIC VA1650 - 15.6 IPS FHD 60Hz', 2990.00, 10, 10, NULL),
(303, 'MONITOR (จอมอนิเตอร์) VIEWSONIC VA24G1-H - 23.8 IPS FHD 144Hz', 3050.00, 9, 10, NULL),
(304, 'MONITOR (จอมอนิเตอร์) AOC 27B36X/67 - 27 IPS FHD 144Hz', 3290.00, 10, 10, NULL),
(305, 'MONITOR (จอมอนิเตอร์) DAHUA DHI-LM25-E231B - 24.5 IPS FHD 180Hz', 3350.00, 10, 10, NULL),
(306, 'MONITOR (จอมอนิเตอร์) MSI MPG 242R X60N- 24.1 Rapid TN FHD 600Hz', 19900.00, 10, 10, NULL),
(307, 'MONITOR (จอมอนิเตอร์) GIGABYTE AORUS MO27Q28G - 27 OLED 2K 280Hz', 19900.00, 10, 10, NULL),
(308, 'MONITOR (จอมอนิเตอร์) BENQ ZOWIE XL2566X+ 24.1 TN FHD 400Hz', 21400.00, 6, 10, NULL),
(309, 'KEYBOARD (คีย์บอร์ด) MOFII SWEET K WIRED RETRO KEYBOARD (OFFWHITE)', 310.00, 10, 11, NULL),
(310, 'KEYBOARD (คีย์บอร์ด) FANTECH K514', 250.00, 10, 11, NULL),
(312, 'KEYBOARD (คีย์บอร์ด) MOFII SWEET K WIRED RETRO KEYBOARD (LIPMILKTEA)', 390.00, 10, 11, NULL),
(313, 'KEYBOARD (คีย์บอร์ด) ONIKUMA HARU LITE (RED SWITCH MINI RGB) (BLACK)', 790.00, 10, 11, NULL),
(315, 'KEYBOARD (คีย์บอร์ด) ASUS ROG AZOTH (WHITE) (BLUE SWITCH) (TH) ', 4590.00, 10, 11, NULL),
(316, 'KEYBOARD (คีย์บอร์ด) ASUS ROG FALCHION RX (ASUS ROG RX BLUE SWITCH)', 4790.00, 10, 11, NULL),
(317, 'KEYBOARD (คีย์บอร์ด) KZZI K75 PRO+ KNIGHT GRAY (ETERNITY TACTILE SWITCH)', 3290.00, 10, 11, NULL),
(318, 'KEYBOARD (คีย์บอร์ด) LOGITECH G515 LIGHTSPEED TKL (WHITE) (TACTILE SWITCH)', 4290.00, 10, 11, NULL),
(319, 'KEYBOARD (คีย์บอร์ด) LOGITECH G515 LIGHTSPEED TKL (BLACK) (TACTILE SWITCH)', 4290.00, 10, 11, NULL),
(327, 'MOUSE (เมาส์) MOFII RABBIT 2.4G WIRELESS MOUSE (PINK)', 250.00, 10, 12, NULL),
(328, 'MOUSE (เมาส์) MOFII MOMO 2.4G WIRELESS MOUSE (PINK)', 230.00, 10, 12, NULL),
(329, 'MOUSE (เมาส์) MOFII COCO 2.4G WIRELESS WITH SILENT MOUSE (PINK)', 220.00, 10, 12, NULL),
(330, 'MOUSE (เมาส์) ONIKUMA OKAMI WIRED GAMING MOUSE : BLACK', 290.00, 10, 12, NULL),
(331, 'MOUSE (เมาส์) FANTECH WG9 KANATA WIRELESS (BLACK)', 390.00, 7, 12, NULL),
(332, 'MOUSE (เมาส์) HyperX PULSEFIRE SAGA PRO WIRELESS - BLACK (A2PB2AA', 3190.00, 10, 12, NULL),
(333, 'MOUSE (เมาส์) RAZER DEATHADDER V3 PRO WHITE', 3990.00, 10, 12, NULL),
(334, 'MOUSE (เมาส์) AULA SC900 MAX WIRELESS GAMING MOUSE (RED)', 2090.00, 10, 12, NULL),
(335, 'MOUSE (เมาส์) LOGITECH G PRO-X SUPERLIGHT 2C - (WHITE)', 4290.00, 10, 12, NULL),
(336, 'MOUSE (เมาส์) LOGITECH G304 LIGHTSPEED WIRELESS (WHITE)', 990.00, 6, 12, NULL),
(337, 'HEADSET (หูฟัง) KZ EDX PRO X MIC (CLEAR)', 290.00, 10, 13, 'KZ'),
(338, 'HEADSET (หูฟัง) ONIKUMA X30 GAMING HEADPHONE RGB 3.5MM (BLACK) ', 590.00, 10, 13, 'ONIKUMA'),
(339, 'HEADSET (หูฟัง) ONIKUMA T302 KUKU & NINI TWS EARPHONE (PINK) ', 790.00, 10, 13, 'ONIKUMA'),
(340, 'HyperX CLOUD EARBUDS II - RED (705L8AA)', 990.00, 10, 13, 'HYPER X'),
(341, 'HEADSET (หูฟัง) HyperX CLOUD STINGER 2 BLACK (519T1AA)', 1290.00, 10, 13, 'HYPER X'),
(342, 'HEADSET (หูฟัง) LOGITECH G333 BUFFY [INEAR] BLACK', 1090.00, 10, 13, 'LOGITECH G'),
(343, 'HEADSET (หูฟัง) ASUS ROG CETRA II CORE', 890.00, 10, 13, 'ASUS'),
(344, 'HEADSET (หูฟัง) ONIKUMA GT802 BLUETOOTH 2.4G WIRED 3 MODE HEADPHONE (BLACK)', 1190.00, 10, 13, 'ONIKUMA'),
(345, 'HEADSET (หูฟัง) HyperX CLOUD JET DUAL WIRELESS BLACK (AJ0T1AA)', 1790.00, 10, 13, 'HyperX'),
(346, 'HEADSET (หูฟัง) LOGA PHOTON WIRELESS HEADSETS : MESH EDITION (BLACK)', 2490.00, 10, 13, 'LOGA'),
(347, 'LAN CABLE (สายแลน) UGREEN LAN CAT 6 UTP LAN CABLE 3M (BLACK) (20161-BOX)', 110.00, 5, 14, 'UGREEN'),
(349, 'MOUSE PAD (แผ่นรองเมาส์) FANTECH MP78 (78 X 30 X 0.4CM)', 180.00, 10, 15, 'FANTECH'),
(351, 'MOUSE PAD (แผ่นรองเมาส์) FANTECH VIGIL MP902 (900 X 300 X 3MM)', 180.00, 1, 15, 'FANTECH'),
(352, 'MOUSE PAD (แผ่นรองเมาส์) DW CLASSIC 2', 690.00, 10, 15, 'DW'),
(353, 'MOUSE PAD (แผ่นรองเมาส์) DW SAMURAI BLACK', 790.00, 10, 15, 'DW'),
(354, 'MOUSE PAD (แผ่นรองเมาส์) RAZER GOLIATHUS CHROMA SOFT (MEDIUM)', 1090.00, 10, 15, 'RAZER'),
(355, 'MOUSE PAD (แผ่นรองเมาส์) STEELSERIES QCK HEAVY (SIZE L) (450 x 400 x 6mm)', 1090.00, 10, 15, 'STEELSERIES'),
(356, 'MOUSE PAD (แผ่นรองเมาส์) LOGA X SUNTUR : NEVER LOST ANY GAME, EXCEPT YOUS : MOUSEPAD BOX SET', 1890.00, 10, 15, 'LOGA'),
(357, 'MOUSE PAD (แผ่นรองเมาส์) LOGA FROZEN COLLECTION (WARM-HEARTED FIELD)', 990.00, 10, 15, 'LOGA'),
(358, 'MOUSE PAD (แผ่นรองเมาส์) EGA X JJK MOUSE MAT AGB-MM1 (ALL STAR GOOD&BAD) (90X40)', 690.00, 10, 15, 'EGA'),
(359, 'GAMING CHAIR (เก้าอี้เกมมิ่ง) NUBWO ERGONOMIC SERIES NXRG05 (GRAY)', 3990.00, 10, 16, 'NUBWO'),
(360, 'GAMING CHAIR (เก้าอี้เกมมิ่ง) EGA TYPE G9 (BLACK)', 4990.00, 10, 16, 'EGA'),
(361, 'GAMING CHAIR (เก้าอี้เกมมิ่ง) EGA TYPE G9 (WHITE)', 4990.00, 10, 16, 'EGA'),
(362, 'GAMING CHAIR (เก้าอี้เกมมิ่ง) ERGOPIXEL GAMING VIRTUOSO SOLIDA (WHITE) (EP-OC0004)', 5900.00, 10, 16, 'ERGOPIXEL'),
(363, 'GAMING CHAIR (เก้าอี้เกมมิ่ง) ERGOPIXEL GAMING VIRTUOSO SOLIDA (BLACK) (EP-OC0003)', 5900.00, 10, 16, 'ERGOPIXEL'),
(364, 'GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT KAISER 4 6D SERIES SIZE L (AD12YDDC-L-20-A-P3) (MAROON)', 17900.00, 10, 16, 'ANDA SEAT'),
(365, 'GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT KAISER 4 6D SERIES SIZE XL (AD12YDDC-XLL-20-B-P3) (BLACK)', 18900.00, 10, 16, 'ANDA SEAT'),
(366, 'GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT KAISER 4 6D SERIES SIZE XL (AD12YDDC-XLL-20-V-P3) (PURPLE)', 18900.00, 10, 16, 'ANDA SEAT'),
(367, 'GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT JUNGLE 2 SIZE M (AD5T-03-B-PVF) (BLACK)', 8900.00, 10, 16, 'ANDA SEAT'),
(368, 'GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT X-AIR MEGA ERGONOMIC MESH (AD-WY-01-GGF) (GRAY)', 11900.00, 10, 16, 'ANDA SEAT'),
(369, 'GAMING DESK (โต๊ะเกมมิ่ง) EGA TYPE GD12 (BLACK) (1Y)', 2900.00, 10, 17, 'EGA'),
(370, 'GAMING DESK (โต๊ะเกมมิ่ง) NUBWO X NXGD994 HEIGHT ADJUSTABLE TABLE (DARK WOOD)', 4490.00, 10, 17, 'EGA'),
(371, 'GAMING DESK (โต๊ะเกมมิ่ง) NUBWO X NXGD994 HEIGHT ADJUSTABLE TABLE (LIGHT WOOD)', 4490.00, 10, 17, 'EGA'),
(372, 'GAMING DESK (โต๊ะเกมมิ่ง) NUBWO X NXGD994 HEIGHT ADJUSTABLE TABLE (SUPER BLACK)', 4490.00, 10, 17, 'EGA'),
(373, 'GAMING DESK (โต๊ะเกมมิ่ง) NUBWO NXGD-800 RGB SPECTRUM', 4490.00, 10, 17, 'EGA'),
(374, 'GAMING DESK (โต๊ะเกมมิ่ง) ERGOPIXEL ALTURA VALORE ADJUSTABLE GAMING DESK 1.4M (GD-0008 WHITE)', 8900.00, 10, 17, 'EGA'),
(375, ' GAMING DESK (โต๊ะเกมมิ่ง) ERGOPIXEL ADJUSTABLE GAMING DESK 1.4M (BLACK) (GD-0009-BK)', 8900.00, 8, 17, 'EGA'),
(376, 'GAMING DESK (โต๊ะเกมมิ่ง) ANDA SEAT SHADOW WARRIOR (AD-D-DD1-1600L-02-B) (BLACK)', 16900.00, 10, 17, 'EGA'),
(378, 'ไอผัดอ้วน', 99999999.99, -1, 14, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `image_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`image_id`, `product_id`, `image_url`) VALUES
(1, 1, 'img/notebook/NOTEBOOK (โน้ตบุ๊ค) MSI THIN 15 B13VE-2638TH (COSMOS GRAY) i7-13620H RTX 4050 6 GB.jpg'),
(2, 21, 'img/notebook/ASUS VIVOBOOK GO 15 X1504GA-NJ322W (MIXED BLACK).jpg'),
(5, 15, 'img/CPU (ซีพียู) AMD AM4 RYZEN 5 5500 3.6GHz 6C 12T.jpg'),
(6, 16, 'uploads/VGA(การ์ดจอ) COLORFUL GEFORCE RTX 3050 NB DUO - 6GB GDDR6.jpg'),
(7, 17, 'uploads/RAM NOTEBOOK (แรมโน้ตบุ๊ค) ADATA 8GB 3200MHz DDR4 (AD4S32008G22-SGN).png'),
(8, 24, 'img/uploads/1758740352_NOTEBOOK (โน้ตบุ๊ค) LENOVO LOQ 15IAX9E 83LK002MTA (LUNA GREY).jpg'),
(9, 25, 'img/uploads/1758740446_NOTEBOOK (โน้ตบุ๊ค) ACER ASPIRE 7 A715-59G-54H5 (BLACK).jpg'),
(10, 26, 'img/uploads/1758740469_NOTEBOOK (โน้ตบุ๊ค) ACER NITRO LITE16 NL16-71G-56RJ (PEARL WHITE).jpg'),
(11, 27, 'img/uploads/1758740534_NOTEBOOK (โน้ตบุ๊ค) LENOVO LOQ 15ARP9 83JC003QTA (LUNA GREY).jpg'),
(12, 28, 'img/uploads/1758740839_NOTEBOOK (โน้ตบุ๊ค) ASUS VIVOBOOK 16X V3605VC-RP515W (INDIE BLACK).jpg'),
(13, 29, 'img/uploads/1758740872_NOTEBOOK (โน้ตบุ๊ค) ACER NITRO LITE16 NL16-71G-56RJ (PEARL WHITE).jpg'),
(14, 30, 'img/uploads/1758740895_NOTEBOOK (โน้ตบุ๊ค) MSI THIN 15 B13UC-2415TH (COSMOS GRAY).jpg'),
(15, 31, 'img/uploads/1758740920_NOTEBOOK (โน้ตบุ๊ค) ACER ASPIRE 7 A715-59G-54H5 (BLACK).jpg'),
(16, 32, 'img/uploads/1758740987_CPU (ซีพียู) INTEL 1700 CORE I7-14700F 5.4GHz 20C 28T.jpg'),
(17, 33, 'img/uploads/1758741006_CPU (ซีพียู) INTEL 1700 CORE I7-14700K 3.4GHz 20C 28T.jpg'),
(18, 34, 'img/uploads/1758741028_CPU (ซีพียู) AMD AM5 RYZEN 7 9800X3D 4.7GHz 8C 16T.jpg'),
(19, 35, 'img/uploads/1758741075_CPU (ซีพียู) AMD AM5 RYZEN 5 7600 3.8 GHz 6C 12T.jpg'),
(20, 36, 'img/uploads/1758741104_CPU (ซีพียู) AMD AM5 RYZEN 5 8500G 3.5GHz 6C 12T.jpg'),
(21, 37, 'img/uploads/1758741129_CPU (ซีพียู) INTEL 1700 CORE I5-14400F 4.7GHz 10C 16T.jpg'),
(22, 38, 'img/uploads/1758741149_CPU (ซีพียู) AMD AM4 RYZEN 5 5500GT 3.6GHz 6C 12T.jpg'),
(23, 39, 'img/uploads/1758741168_CPU (ซีพียู) INTEL 1700 CORE I5-12400F 2.5GHz 6C 12T.jpg'),
(24, 40, 'img/uploads/1758741206_CPU (ซีพียู) AMD AM4 RYZEN 5 5600 3.5GHz 6C 12T.jpg'),
(25, 41, 'img/uploads/1758741224_CPU (ซีพียู) AMD AM4 RYZEN 5 5500GT 3.6GHz 6C 12T.jpg'),
(26, 42, 'img/uploads/1758984361_VGA(การ์ดจอ) GIGABYTE GEFORCE RTX 3050 WINDFORCE OC V2 6G - 6GB GDDR6 (GV-N3050WF2OCV2-6GD).jpg'),
(27, 43, 'img/uploads/1758984396_VGA(การ์ดจอ) COLORFUL GEFORCE RTX 3050 6G V4-V - 6GB GDDR6.jpg'),
(28, 44, 'img/uploads/1758984417_VGA(การ์ดจอ) COLORFUL IGAME GEFORCE RTX 5050 ULTRA W DUO OC - 8GB GDDR6.jpg'),
(29, 45, 'img/uploads/1758984447_VGA(การ์ดจอ) ASUS DUAL GEFORCE RTX 5050 OC EDITION - 8GB GDDR6 (DUAL-RTX5050-O8G).jpg'),
(30, 46, 'img/uploads/1758984498_VGA(การ์ดจอ) ZOTAC GAMING GEFORCE RTX 5060 SOLO - 8GB GDDR7 (ZT-B50600G-10L).jpg'),
(31, 47, 'img/uploads/1758984528_VGA(การ์ดจอ) PALIT GEFORCE RTX 5060 OC WHITE - 8GB GDDR7 (NE75060U19P1-GB2063M).jpg'),
(32, 48, 'img/uploads/1758984553_VGA(การ์ดจอ) GIGABYTE RADEON RX 9060 XT GAMING OC - 16GB GDDR6 (GV-R9060XTGAMING OC-16GD).jpg'),
(33, 49, 'img/uploads/1758984573_VGA(การ์ดจอ) GIGABYTE GEFORCE RTX 5060 TI WINDFORCE OC 8G - 8GB GDDR7 (GV-N506TWF2OC-8GD).jpg'),
(34, 50, 'img/uploads/1758984614_VGA(การ์ดจอ) XFX SWIFT RADEON RX 9060 XT OC TRIPLE FAN - 16GB GDDR6 (RX-96TS316B7).jpg'),
(35, 51, 'img/uploads/1758984635_VGA(การ์ดจอ) ASUS TUF GAMING GEFORCE RTX 5090 - 32GB GDDR7 (TUF-RTX5090-32G-GAMING).jpg'),
(36, 52, 'img/uploads/1758984757_MAINBOARD (เมนบอร์ด)(AM4) GIGABYTE A520M K V2 (REV.1.1).jpg'),
(37, 53, 'img/uploads/1758984778_MAINBOARD (เมนบอร์ด)(1700) GIGABYTE H610M K V2 DDR5 (REV.1.0).jpg'),
(38, 54, 'img/uploads/1758984803_MAINBOARD (เมนบอร์ด)(AM5) ASUS PRIME A620M-K.png'),
(39, 55, 'img/uploads/1758984836_MAINBOARD (เมนบอร์ด)(AM5) MSI PRO B650M-P.jpg'),
(40, 56, 'img/uploads/1758984858_MAINBOARD (เมนบอร์ด)(1700) GIGABYTE B760M AORUS ELITE AX DDR4 (REV.1.1).jpg'),
(41, 57, 'img/uploads/1758984880_MAINBOARD (เมนบอร์ด)(1700) ASROCK B760M PRO RS DDR5.png'),
(42, 58, 'img/uploads/1758984896_MAINBOARD (เมนบอร์ด)(AM5) COLORFUL BATTLE-AX B650M-PLUS WIFI V15.jpg'),
(43, 59, 'img/uploads/1758984917_MAINBOARD (เมนบอร์ด)(AM5) ASUS B650M-AYW WIFI.jpg'),
(44, 60, 'img/uploads/1758984939_MAINBOARD (เมนบอร์ด)(1851) GIGABYTE Z890 AORUS ELITE WIFI7 ICE (REV 1.1).jpg'),
(45, 61, 'img/uploads/1758984963_MAINBOARD (เมนบอร์ด)(AM5) MSI MEG X870E GODLIKE.jpg'),
(46, 62, 'img/uploads/1758985145_RAM NOTEBOOK (แรมโน้ตบุ๊ค) ADATA 8GB (8x1) DDR5 5600MHz (AD5S56008G-S) (LT).jpg'),
(47, 63, 'img/uploads/1758985165_RAM (แรม) HIKSEMI ARMOR 16GB (8x2) DDR4 3200Mhz BLACK (HSC416U32D3) (LT).jpg'),
(48, 64, 'img/uploads/1758985338_RAM (แรม) HIKSEMI FUTURE RGB 32GB (16x2) DDR5 5600Mhz (BLACK)(HSC532U56C5) (LT).jpg'),
(49, 65, 'img/uploads/1758985361_RAM (แรม) CORSAIR VENGEANCE RGB 32GB (16x2) DDR5 5600MHz BLACK (CMH32GX5M2B5600C40K).png'),
(50, 66, 'img/uploads/1758985395_RAM (แรม) CORSAIR VENGEANCE RGB 32GB (16x2) DDR5 5600MHz WHITE (CMH32GX5M2B5600C40W).png'),
(51, 67, 'img/uploads/1758985419_RAM (แรม) PREDATOR VESTA II RGB 32GB (16x2) DDR5 6000Mhz BLACK (BL.9BWWR.378) (LT).jpg'),
(52, 68, 'img/uploads/1758985435_RAM (แรม) KINGSTON FURY BEAST RGB EXPO 32GB (16x2) DDR5 6400MHz WHITE (KF564C32BWEAK2-32) (LT).jpg'),
(53, 69, 'img/uploads/1758985451_RAM (แรม) KLEVV CRAS V RGB 64GB (32x2) DDR5 6400MHz WHITE (KD5BGUA80-64A320J) (LT).jpg'),
(54, 70, 'img/uploads/1758985466_RAM (แรม) KINGSTON FURY BEAST RGB EXPO 64GB (32x2) DDR5 6400MHz BLACK (KF564C32BBEAK2-64) (LT).jpg'),
(55, 71, 'img/uploads/1758985482_RAM (แรม) KINGSTON FURY RENEGADE RGB 64GB (32x2) DDR5 6400MHz BLACK-SILVER (INTEL XMP) (KF564C32RSAK2-64) (LT).jpg'),
(56, 72, 'img/uploads/1758985686_M.2 (เอสเอสดี) LEXAR x iHAVECPU NM620 256GB.png'),
(57, 73, 'img/uploads/1758985710_SSD (เอสเอสดี) DAHUA C800A 512GB (DHI-SSD-C800AS512G).jpg'),
(58, 74, 'img/uploads/1758985741_M.2 (เอสเอสดี) KINGSTON NV3 500GB PCIe.jpg'),
(59, 75, 'img/uploads/1758985772_M.2 (เอสเอสดี) WD BLUE SN5000 500GB.jpg'),
(60, 76, 'img/uploads/1758985807_M.2 (เอสเอสดี) LEXAR NQ790 2TB PCIe.jpg'),
(61, 77, 'img/uploads/1758985890_M.2 (เอสเอสดี) LEXAR NQ780 1TB PCIe.jpg'),
(62, 78, 'img/uploads/1758985931_M.2 (เอสเอสดี) LEXAR NQ780 512GB PCIe.jpg'),
(63, 79, 'img/uploads/1758985986_M.2 (เอสเอสดี) KINGSTON NV3 1TB PCIe 4.jpg'),
(64, 80, 'img/uploads/1758986000_HDD (ฮาร์ดดิสก์) WD BLUE 7200RPM SATA3 2TB (WD20EZBX-00AYRA0).jpg'),
(65, 81, 'img/uploads/1758986027_M.2 (เอสเอสดี) LEXAR NQ790 500GB PCIe.jpg'),
(66, 82, 'img/uploads/1758986116_PSU (อุปกรณ์จ่ายไฟ) AEROCOOL UNITED POWER 600W (80+WHITE).jpg'),
(67, 83, 'img/uploads/1758986139_PSU (อุปกรณ์จ่ายไฟ) AZZA PSAZ 550W (80+BRONZE).png'),
(68, 84, 'img/uploads/1758986176_PSU (อุปกรณ์จ่ายไฟ) GIGABYTE GP-P550SS ICE 550W (80+SILVER) WHITE.jpg'),
(69, 85, 'img/uploads/1758986194_PSU (อุปกรณ์จ่ายไฟ) THERMALTAKE SMART BX1 650W (80+BRONZE).jpg'),
(70, 86, 'img/uploads/1758986211_PSU (อุปกรณ์จ่ายไฟ) CORSAIR CX650 650W (80+BRONZE).jpg'),
(71, 87, 'img/uploads/1758986246_PSU (อุปกรณ์จ่ายไฟ) MSI MAG A650BNL 650W (80+BRONZE) WHITE.jpg'),
(72, 88, 'img/uploads/1758986263_PSU (อุปกรณ์จ่ายไฟ) CORSAIR RM850E WHITE - 850W (80+GOLD) (CP-9020293-NA).jpg'),
(73, 89, 'img/uploads/1758986278_PSU (อุปกรณ์จ่ายไฟ) THERMALRIGHT SGFX850 WHITE - 850W (80+ GOLD).jpg'),
(74, 90, 'img/uploads/1758986297_PSU (อุปกรณ์จ่ายไฟ) MSI MEG Ai1600T PCIE5 - 1600W (80+TITANIUM).jpg'),
(75, 91, 'img/uploads/1758986316_PSU (อุปกรณ์จ่ายไฟ) ASUS TUF GAMING 1000G WHITE EDITION - 1000W (80+ GOLD).jpg'),
(76, 92, 'img/uploads/1758986411_CASE (เคส) GIGABYTE C102 GLASS (BLACK)(mATX).jpg'),
(77, 93, 'img/uploads/1758986429_CASE (เคส) GIGABYTE C102 GLASS ICE (WHITE)(mATX) (.jpg'),
(78, 94, 'img/uploads/1758986445_CASE (เคส) iHAVECPU OM01 (BLACK)(mATX).jpg'),
(79, 95, 'img/uploads/1758986467_CASE (เคส) iHAVECPU OM01 (WHITE)(mATX).jpg'),
(80, 96, 'img/uploads/1758986489_CASE (เคส) DEEPCOOL CH160 (BLACK)(MINI-ITX).jpg'),
(81, 97, 'img/uploads/1758986507_CASE (เคส) iHAVECPU CRYSTAL Z6M (WHITE)(mATX).jpg'),
(82, 98, 'img/uploads/1758986526_CASE (เคส) THERMALTAKE VIEW 270 TG REVERSED ARGB (BLACK)(E-ATX).jpg'),
(83, 99, 'img/uploads/1758986543_CASE (เคส) MSI MAG PANO 110R PZ (WHITE)(ATX).jpg'),
(84, 100, 'img/uploads/1758986558_CASE (เคส) CORSAIR 3500X ARGB TEMPERED GLASS (BLACK)(E-ATX).jpg'),
(85, 101, 'img/uploads/1758986573_CASE (เคส) MONTECH SKY TWO (BLACK).jpg'),
(86, 102, 'img/uploads/1758986629_SILICONE (ซิลิโคน) ARCTIC THERMAL MX-6 2G.jpg'),
(87, 103, 'img/uploads/1758986646_FAN (พัดลม) MONTECH AX120 PWM WHITE.jpg'),
(88, 104, 'img/uploads/1758986668_FAN (พัดลม) COOLER MASTER SICKLEFLOW EDGE 120 ARGB WHITE.jpg'),
(89, 105, 'img/uploads/1758986689_AIR COOLER (ซิงค์ลม) ID-COOLING SE-214-XT-PLUS.jpg'),
(90, 106, 'img/uploads/1758986705_LIQUID COOLER (ชุดน้ำปิด) ASUS ROG RYUJIN III 360 ARGB EXTREME WHITE EDITION.jpg'),
(91, 107, 'img/uploads/1758986720_LIQUID COOLER (ชุดน้ำปิด) ID-COOLING SL240 WHITE.jpg'),
(92, 108, 'img/uploads/1758986755_LIQUID COOLER (ชุดน้ำปิด) THERMALRIGHT TR-FROZEN WARFRAME 240 ARGB BLACK.jpg'),
(93, 109, 'img/uploads/1758986770_AIR COOLER (ซิงค์ลม) DEEPCOOL ASSASSIN IV BLACK.jpg'),
(94, 110, 'img/uploads/1758986789_LIQUID COOLER (ชุดน้ำปิด) CORSAIR NAUTILUS 240 RS LCD WHITE (CW-9061032-WW).jpg'),
(95, 111, 'img/uploads/1758986804_LIQUID COOLER (ชุดน้ำปิด) ID-COOLING SL360 BLACK.jpg'),
(96, 112, 'img/uploads/1758986872_MONITOR (จอมอนิเตอร์) VIEWSONIC VA220-H - 21.5 VA FHD 100Hz.jpg'),
(97, 113, 'img/uploads/1758986894_MONITOR (จอมอนิเตอร์) LG ULTRAGEAR 24GS50F-B - 23.7 VA FHD 180Hz.jpg'),
(98, 114, 'img/uploads/1758986912_MONITOR (จอมอนิเตอร์) DAHUA LM25-E231BN - 24.5 IPS FHD 200Hz.jpg'),
(99, 115, 'img/uploads/1758986935_MONITOR (จอมอนิเตอร์) ACER NITRO VG270 P6BMIPX - 27 IPS FHD 144Hz.jpg'),
(100, 116, 'img/uploads/1758986949_MONITOR (จอมอนิเตอร์) ACER NITRO VG240Y X1BMIIPX - 23.8 IPS FHD 200Hz(OC).jpg'),
(101, 117, 'img/uploads/1758986965_MONITOR (จอมอนิเตอร์) MSI MPG 322URX QD-OLED - 31.5 4K 240Hz.jpg'),
(102, 118, 'img/uploads/1758986982_MONITOR (จอมอนิเตอร์) BENQ ZOWIE XL2586X+ - 24.5 TN DYAC FHD 600Hz.jpg'),
(103, 119, 'img/uploads/1758987012_MONITOR (จอมอนิเตอร์) LG ULTRAGEAR 27GS75Q-B - 27 IPS 2K 180Hz.jpg'),
(104, 120, 'img/uploads/1758987029_MONITOR (จอมอนิเตอร์) BENQ MOBIUZ EX251 - 24.5 IPS FHD 220Hz.jpg'),
(105, 121, 'img/uploads/1758987048_MONITOR (จอมอนิเตอร์) AOC Q27G40XMN - 27 FAST VA QD-MiniLED 2K 180Hz.jpg'),
(106, 122, 'img/uploads/1758987264_MOUSE (เมาส์) LOGITECH G PRO-X SUPERLIGHT 2 - (BLACK).jpg'),
(107, 123, 'img/uploads/1758987279_MOUSE (เมาส์) LOGITECH G PRO-X SUPERLIGHT 2 - (WHITE).jpg'),
(108, 124, 'img/uploads/1758987293_MOUSE (เมาส์) RAZER DEATHADDER V3 PRO WHITE.jpg'),
(109, 125, 'img/uploads/1758987317_MOUSE (เมาส์) RAZER VIPER V2 PRO WHITE.jpg'),
(110, 126, 'img/uploads/1758987333_MOUSE (เมาส์) CORSAIR SABRE V2 PRO ULTRALIGHT(WHITE) (CH-931G001-WW).jpg'),
(111, 127, 'img/uploads/1758987415_MOUSE (เมาส์) CORSAIR SABRE V2 PRO ULTRALIGHT(WHITE) (CH-931G001-WW).jpg'),
(112, 128, 'img/uploads/1758987450_MOUSE (เมาส์) LOGA xHITSCANxPRINTSTREAM.jpg'),
(113, 129, 'img/uploads/1758987469_MOUSE (เมาส์) LOGITECH G PRO 2 LIGHTSPEED (BLACK).jpg'),
(114, 130, 'img/uploads/1758987488_MOUSE (เมาส์) HyperX PULSEFIRE SAGA PRO WIRELESS - BLACK (A2PB2AA).jpg'),
(115, 131, 'img/uploads/1758987504_MOUSE (เมาส์) SARU X NHD HAM MXB1 4K LIGHTWEIGHT (WHITE).jpg'),
(116, 132, 'img/uploads/1758987520_MOUSE (เมาส์) AULA SC900 MAX WIRELESS GAMING MOUSE (RED).jpg'),
(117, 133, 'img/uploads/1758987616_GAMING CHAIR (เก้าอี้เกมมิ่ง) ERGOPIXEL GAMING VIRTUOSO SOLIDA (WHITE) (EP-OC0004).jpg'),
(118, 134, 'img/uploads/1758987636_GAMING CHAIR (เก้าอี้เกมมิ่ง) ERGOPIXEL GAMING VIRTUOSO SOLIDA (BLACK) (EP-OC0003).jpg'),
(119, 135, 'img/uploads/1758987660_GAMING CHAIR (เก้าอี้เกมมิ่ง) ONEX GX3 (BLACK) (ONEX-GX3-BK).jpg'),
(120, 136, 'img/uploads/1758987676_GAMING CHAIR (เก้าอี้เกมมิ่ง) ERGOPIXEL GAMING VIRTUOSO COMFORT (BLACK) (OC-0002).jpg'),
(121, 137, 'img/uploads/1758987693_GAMING CHAIR (เก้าอี้เกมมิ่ง) ONEX GX3 (BLUE) (ONEX-GX3-BL).jpg'),
(122, 138, 'img/uploads/1758987709_GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT JUNGLE 2 SIZE M (AD5T-03-B-PVF) (BLACK).jpg'),
(123, 139, 'img/uploads/1758987731_GAMING CHAIR (เก้าอี้เกมมิ่ง) ERGOPIXEL GAMING VIRTUOSO RIPOSO (BLACK) (EP-OC0005).jpg'),
(124, 140, 'img/uploads/1758987754_GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT X-AIR MEGA ERGONOMIC MESH (AD-WY-01-BBB) (BLACK).jpg'),
(125, 141, 'img/uploads/1758987776_GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT X-AIR MEGA ERGONOMIC MESH (AD-WY-01-GGF) (GRAY).jpg'),
(126, 142, 'img/uploads/1758987805_GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT PHANTOM 3 SIZE XL.jpg'),
(127, 143, 'img/uploads/1758987839_GAMING DESK (โต๊ะเกมมิ่ง) ERGOPIXEL ALTURA VALORE ADJUSTABLE GAMING DESK 1.4M (GD-0008 WHITE).jpg'),
(128, 144, 'img/uploads/1758987856_GAMING DESK (โต๊ะเกมมิ่ง) ERGOPIXEL ADJUSTABLE GAMING DESK 1.4M (BLACK) (GD-0009-BK).jpg'),
(129, 145, 'img/uploads/1758987873_GAMING DESK (โต๊ะเกมมิ่ง) ANDA SEAT SHADOW WARRIOR (AD-D-DD1-1600L-02-B) (BLACK).jpg'),
(130, 146, 'img/uploads/1758987926_MOUSE FEET(เม้าส์ฟีท) PULSAR SUPERGLIDE FOR XLITE WIRELESS (PXWSGR).jpg'),
(131, 147, 'img/uploads/1758987943_LAN CABLE (สายแลน) VENTION FLAT CAT.6 UTP PATCH CABLE 3M.jpg'),
(132, 148, 'img/uploads/1758987959_FLASH DRIVE (แฟลชไดร์ฟ) SANDISK CRUZER BLADE (SDCZ50-032G-B35) 32GB.jpg'),
(133, 149, 'img/uploads/1758987976_BT USB ADAPTER (ยูเอสบีบลูทูธ) NETWORK TP-LINK UB500 BLUETOOTH 5.3.png'),
(134, 150, 'img/uploads/1758987991_CHARGER CABLE (สายชาร์จ) PROMATE USB-C TO USB-C POWERLINK-CC120 1.2 METER (WHITE).jpg'),
(135, 151, 'img/uploads/1758988006_USB HUB (ยูเอสบีฮับ) VENTION 4-PORT USB 3.0 HUB WITH POWER SUPPLY (BLACK) (CHLBB-SCB).jpg'),
(136, 152, 'img/uploads/1758988023_SPEAKER (ลำโพงบลูทูธ) MARSHALL STANMORE III BLUETOOTH BLACK.jpg'),
(137, 153, 'img/uploads/1758988037_PEAKER (ลำโพงบลูทูธ) JBL FLIP7 (BLUE) (JBLFLIP7BLU).jpg'),
(138, 154, 'img/uploads/1758988052_MONITOR ARM (ขายึดจอคอม) ERGONOZ EGN-TRAZERV2-D.jpg'),
(139, 155, 'img/uploads/1758988082_UPS (อุปกรณ์สำรองไฟ) ZIRCON UPS PI 2000.jpg'),
(140, 156, 'img/uploads/1758988207_KEYBOARD (คีย์บอร์ด) HyperX ALLOY RISE 75 WIRELESS (TH).jpg'),
(141, 157, 'img/uploads/1758988222_KEYBOARD (คีย์บอร์ด) ROCCAT VULCAN TKL AIMO TH (RED SWITCH).jpg'),
(142, 158, 'img/uploads/1758988245_KEYBOARD (คีย์บอร์ด) AKKO 5087B PLUS BLACK&GOLD (AKKO CS SILVER).png'),
(143, 159, 'img/uploads/1758988269_KEYBOARD (คีย์บอร์ด) KZZI K75 PRO ARCADE GAMES (ETERNITY TACTILE SWITCH).png'),
(144, 160, 'img/uploads/1758988289_KEYBOARD (คีย์บอร์ด) ROYAL KLUDGE RK L75 TRI-MODE WIRELESS KNIGHT NIGHT (TACTILE BEIGE SWITCH).jpg'),
(145, 161, 'img/uploads/1758988329_KEYBOARD (คีย์บอร์ด) CORSAIR K70 CORE RGB (BLACK) (MLX RED LINEAR SWITCH).jpg'),
(146, 162, 'img/uploads/1758988338_KEYBOARD (คีย์บอร์ด) CORSAIR K70 CORE RGB (BLACK) (MLX RED LINEAR SWITCH).jpg'),
(147, 163, 'img/uploads/1758988346_KEYBOARD (คีย์บอร์ด) AULA HERO 84 HE SIDE PRINTED (GRADIENT PURPLE) JADE KING MAGNETIC SWITCH (EN).jpg'),
(148, 164, 'img/uploads/1758988367_KEYBOARD (คีย์บอร์ด) AULA F75 MAX.jpg'),
(149, 165, 'img/uploads/1758988387_KEYBOARD (คีย์บอร์ด) AULA F75 MAX (GRADIENT GRAY) 3IN1 WIRELESS [REAPER SWITCH].jpg'),
(150, 166, 'img/uploads/1758988414_KEYBOARD (คีย์บอร์ด) AULA F75 MAX1.jpg'),
(151, 20, 'img/uploads/1758988471_MONITOR (จอมอนิเตอร์) LENOVO LEGION R27S - 27 IPS FHD 144Hz.jpg'),
(152, 167, 'img/uploads/1758988602_HEADSET (หูฟัง) KZ EDX PRO X MIC (BLUE).jpg'),
(153, 168, 'img/uploads/1758988619_HEADSET (หูฟัง) STEELSERIES ARCTIS 7P+ WIRELESS (BLACK).jpg'),
(154, 169, 'img/uploads/1758988673_HEADSET (หูฟัง) HyperX CLOUD III S WIRELESS.jpg'),
(155, 170, 'img/uploads/1758988711_HEADSET (หูฟัง) STEELSERIES ARCTIS NOVA 5 WIRELESS (WHITE).jpg'),
(156, 171, 'img/uploads/1758988742_HEADSET (หูฟัง) LOGITECH G522 LIGHTSPEED WIRELESS BLACK.jpg'),
(157, 172, 'img/uploads/1758988758_HEADSET (หูฟัง) HyperX CLOUD III WHITE (BS7C1AA).jpg'),
(158, 173, 'img/uploads/1758988775_HEADSET (หูฟัง) HyperX CLOUD ALPHA RED.jpg'),
(159, 174, 'img/uploads/1758988807_HEADSET (หูฟัง) HyperX CLOUD III WHITE.jpg'),
(160, 175, 'img/uploads/1758988829_HEADSET (หูฟัง) HyperX CLOUD III RED.png'),
(161, 176, 'img/uploads/1758988847_HEADSET (หูฟัง) HyperX CLOUD III BLACK.png'),
(162, 177, 'img/uploads/1758988917_MICROSOFT OFFICE (ไมโครซอฟท์ออฟฟิศ) M365 FAMILY (FPP).jpg'),
(163, 178, 'img/uploads/1758988943_MICROSOFT OFFICE (ไมโครซอฟท์ออฟฟิศ) OFFICE HOME 2024 ENGLISH APAC EM MEDIALESS.jpg'),
(164, 179, 'img/uploads/1758988970_WINDOWS 11 HOME.jpg'),
(165, 180, 'img/uploads/1758989001_WINDOWS 11 PRO.jpg'),
(166, 181, 'img/uploads/1758989053_MOUSE PAD (แผ่นรองเมาส์) STEELSERIES QCK PERFORMANCE BALANCE (SIZE L) (490 x 420 x 3.5mm).jpg'),
(167, 182, 'img/uploads/1758989074_MOUSE PAD (แผ่นรองเมาส์) STEELSERIES QCK PERFORMANCE SPEED (SIZE L) (490 x 420 x 3.5mm).jpg'),
(171, 186, 'img/uploads/1759682332_CPU (ซีพียู) INTEL 1700 CORE I5-12400F 2.5GHz 6C 12T.jpg'),
(172, 187, 'img/uploads/1760449337_NOTEBOOK (โน้ตบุ๊ค) ACER ASPIRE 7 A715-59G-54H5 (BLACK).jpg'),
(173, 188, 'img/uploads/1760449380_NOTEBOOK (โน้ตบุ๊ค) ACER NITRO LITE16 NL16-71G-56RJ (PEARL WHITE).jpg'),
(174, 189, 'img/uploads/1760449436_NOTEBOOK (โน้ตบุ๊ค) MSI THIN 15 B13UC-3266TH (COSMOS GRAY).jpg'),
(175, 190, 'img/uploads/1760449504_NOTEBOOK (โน้ตบุ๊ค) LENOVO LOQ 15ARP9 83JC003QTA (LUNA GREY).jpg'),
(176, 191, 'img/uploads/1760449621_NOTEBOOK (โน้ตบุ๊ค) ACER NITRO LITE 16 NL16-71G-59HM (SHALE BLACK).jpg'),
(177, 192, 'img/uploads/1760449676_NOTEBOOK (โน้ตบุ๊ค) ACER NITRO V 15 ANV15-41-R488 (OBSIDIAN BLACK).jpg'),
(178, 193, 'img/uploads/1760449739_NOTEBOOK (โน้ตบุ๊ค) ASUS TUF GAMING A15 FA506NCR-HN007W (GRAPHITE BLACK).jpg'),
(179, 194, 'img/uploads/1760449823_NOTEBOOK (โน้ตบุ๊ค) HP VICTUS 15-FA2714TX (MICA SILVER).jpg'),
(180, 195, 'img/uploads/1760449880_NOTEBOOK (โน้ตบุ๊ค) GIGABYTE A16 CMHH2TH893SH i5-13420H.jpg'),
(181, 196, 'img/uploads/1760449992_NOTEBOOK (โน้ตบุ๊ค) ASUS VIVOBOOK 16 V3607VU-RP596W (MATTE BLACK).jpg'),
(182, 197, 'img/uploads/1760450057_NOTEBOOK (โน้ตบุ๊ค) MSI CYBORG 15 B2RWEKG-057TH (TRANSLUCENT BLACK).jpg'),
(184, 199, 'img/uploads/1760450290_CPU (ซีพียู) AMD AM4 RYZEN 5 5500 3.6GHz 6C 12T.jpg'),
(185, 200, 'img/uploads/1760450353_CPU (ซีพียู) AMD AM4 RYZEN 5 5600 3.5GHz 6C 12T.jpg'),
(186, 201, 'img/uploads/1760450393_CPU (ซีพียู) AMD AM4 RYZEN 5 5500GT 3.6GHz 6C 12T.jpg'),
(187, 202, 'img/uploads/1760450441_CPU (ซีพียู) AMD AM5 RYZEN 5 8500G 3.5GHz 6C 12T.jpg'),
(188, 203, 'img/uploads/1760450495_CPU (ซีพียู) INTEL 1851 CORE ULTRA 5 225F 3.3GHz 10C 10T.jpg'),
(189, 204, 'img/uploads/1760450544_CPU (ซีพียู) INTEL 1851 CORE ULTRA 5 245KF 3.6GHz 14C 14T.jpg'),
(190, 205, 'img/uploads/1760450593_CPU (ซีพียู) INTEL 1851 CORE ULTRA 5 225F 3.3GHz 10C 10T.jpg'),
(191, 206, 'img/uploads/1760450672_CPU (ซีพียู) INTEL 1700 CORE I5-14500 5.0GHz 14C 20T.jpg'),
(192, 207, 'img/uploads/1760450734_CPU (ซีพียู) AMD AM5 RYZEN 5 9600X 3.9GHz 6C 12T.jpg'),
(193, 208, 'img/uploads/1760450801_CPU (ซีพียู) AMD AM5 RYZEN 7 7700X 4.5 GHz 8C 16T.jpg'),
(194, 209, 'img/uploads/1760450848_CPU (ซีพียู) INTEL 1700 CORE I7-14700F 5.4GHz 20C 28T.jpg'),
(195, 210, 'img/uploads/1760450903_CPU (ซีพียู) AMD AM5 RYZEN 7 8700G 4.2GHz 8C 16T.jpg'),
(196, 211, 'img/uploads/1760450959_CPU (ซีพียู) INTEL 1851 CORE ULTRA 7 265K 3.3GHz 20C 20T.jpg'),
(197, 212, 'img/uploads/1760451001_CPU (ซีพียู) AMD AM5 RYZEN 7 9700X 3.8GHz 8C 16T.jpg'),
(198, 213, 'img/uploads/1760451062_CPU (ซีพียู) AMD AM5 RYZEN 7 7800X3D 4.2 GHz 8C 16T.jpg'),
(199, 214, 'img/uploads/1760451117_CPU (ซีพียู) INTEL 1851 CORE ULTRA 9 285K 3.2GHz 24C 24T.jpg'),
(200, 215, 'img/uploads/1760451210_VGA(การ์ดจอ) POWERCOLOR FIGHTER RADEON RX 6500 XT - 4GB GDDR6 V3 (AXRX 6500XT 4GBD6-DHV3).jpg'),
(201, 216, 'img/uploads/1760451267_VGA(การ์ดจอ) MSI GEFORCE RTX 3050 VENTUS 2X 6G OC - 6GB GDDR6.jpg'),
(202, 217, 'img/uploads/1760451333_VGA(การ์ดจอ) XFX SPEEDSTER SWFT210 RADEON RX 7600 CORE - 8GB GDDR6 (RX-76PSWFTFY).jpg'),
(203, 218, 'img/uploads/1760451382_VGA(การ์ดจอ) ASUS DUAL RADEON RX 7600 O8G-EVO - 8GB GDDR6.jpg'),
(204, 219, 'img/uploads/1760451424_VGA(การ์ดจอ) PALIT GEFORCE RTX 5050 STORMX - 8GB GDDR6 (NE65050019P1-GB2070F).jpg'),
(205, 220, 'img/uploads/1760451479_VGA(การ์ดจอ) COLORFUL GEFORCE RTX 5050 BATTLE AX DUO - 8GB GDDR6.jpg'),
(206, 221, 'img/uploads/1760451631_VGA(การ์ดจอ) COLORFUL IGAME GEFORCE RTX 5050 ULTRA W DUO OC - 8GB GDDR6.jpg'),
(207, 222, 'img/uploads/1760451701_VGA(การ์ดจอ) MSI GEFORCE RTX 5090 SUPRIM LIQUID SOC - 32GB GDDR7.jpg'),
(208, 223, 'img/uploads/1760451782_VGA(การ์ดจอ) INNO3D GEFORCE RTX 5080 ICHILL FROSTBITE - 16GB GDDR7 (C50803-16D7X-1760FB).jpg'),
(209, 224, 'img/uploads/1760451836_VGA(การ์ดจอ) INNO3D GEFORCE RTX 5070 X3 OC - 12GB GDDR7 (N50703-12D7X-195064L).jpg'),
(210, 225, 'img/uploads/1760451925_MAINBOARD (เมนบอร์ด)(AM4) ASROCK A520M-HVS.jpg'),
(211, 226, 'img/uploads/1760451981_MAINBOARD (เมนบอร์ด)(AM4) MSI A520M-A-PRO.jpg'),
(212, 227, 'img/uploads/1760452064_MAINBOARD (เมนบอร์ด)(AM4) ASUS PRIME A520M-K.jpg'),
(213, 228, 'img/uploads/1760452135_MAINBOARD (เมนบอร์ด)(1700) GIGABYTE H610M K DDR4 (REV.2.0).jpg'),
(214, 229, 'img/uploads/1760452221_MAINBOARD (เมนบอร์ด)(AM5) MSI PRO X870-P WIFI.jpg'),
(215, 230, 'img/uploads/1760452281_MAINBOARD (เมนบอร์ด)(1851) GIGABYTE Z890 EAGLE WIFI7 (REV 1.1).jpg'),
(216, 231, 'img/uploads/1760452337_MAINBOARD (เมนบอร์ด)(1851) GIGABYTE Z890 GAMING X WIFI7 (REV 1.1).jpg'),
(217, 232, 'img/uploads/1760452386_MAINBOARD (เมนบอร์ด)(1851) MSI PRO Z890-P WIFI.jpg'),
(218, 233, 'img/uploads/1760452450_MAINBOARD (เมนบอร์ด)(1851) GIGABYTE Z890I AORUS ULTRA (REV 1.0).jpg'),
(219, 234, 'img/uploads/1760452496_MAINBOARD (เมนบอร์ด)(AM5) ASUS ROG STRIX B850-I-GAMING-WIFI.jpg'),
(220, 235, 'img/uploads/1760452602_RAM NOTEBOOK (แรมโน้ตบุ๊ค) ADATA 8GB 3200MHz DDR4 (AD4S32008G22-SGN).png'),
(221, 236, 'img/uploads/1760452661_RAM NOTEBOOK (แรมโน้ตบุ๊ค) ADATA 8GB (8x1) DDR5 5600MHz (AD5S56008G-S).jpg'),
(222, 237, 'img/uploads/1760452720_RAM (แรม) GeIL ORION PHANTOM GAMING 16GB (8x2) DDR4 3200MHz GRAY (GAOG416GB3200C16BDC).jpg'),
(223, 238, 'img/uploads/1760452784_RAM (แรม) HIKSEMI ARMOR 16GB (8x2) DDR4 3200Mhz BLACK (HSC416U32D3.jpg'),
(224, 239, 'img/uploads/1760452845_RAM (แรม) KLEVV BOLT X 16GB (8X2) DDR4 3200MHz (KD48GU880-32A160U).jpg'),
(225, 240, 'img/uploads/1760452887_RAM NOTEBOOK (แรมโน้ตบุ๊ค) LEXAR 16GB (16x1) DDR4 3200MHz (LD4AS016G-B3200GSST).jpg'),
(226, 241, 'img/uploads/1760452939_RAM (แรม) HIKSEMI FUTURE RGB 32GB (16x2) DDR5 5600Mhz (WHITE)(HSC532U56F5).jpg'),
(227, 242, 'img/uploads/1760452983_RAM (แรม) KINGSTON FURY BEAST 32GB (16x2) DDR5 5600MHz WHITE (KF556C40BWK2-32).png'),
(228, 243, 'img/uploads/1760453076_RAM (แรม) KLEVV BOLT V 32GB (16x2) DDR5 6000MHz (PURE WHITE)(KD5AGUA80-60B280I).jpg'),
(229, 244, 'img/uploads/1760453097_RAM (แรม) KLEVV BOLT V 32GB (16x2) DDR5 6000MHz (CHARCOAL GREY)(KD5AGUA80-60B280H).jpg'),
(230, 245, 'img/uploads/1760453223_M.2 (เอสเอสดี) LEXAR x iHAVECPU NM620 256GB PCIe.png'),
(231, 246, 'img/uploads/1760453270_M.2 (เอสเอสดี) WD BLUE SN5000 500GB PCIe.jpg'),
(232, 247, 'img/uploads/1760453331_M.2 (เอสเอสดี) LEXAR NQ780 512GB PCIe.jpg'),
(233, 248, 'img/uploads/1760453382_SSD (เอสเอสดี) ADATA SU650 1TB (ASU650SS-1TT-R).jpg'),
(234, 249, 'img/uploads/1760453451_M.2 (เอสเอสดี) KINGSTON NV3 1TB PCIe 4.jpg'),
(235, 250, 'img/uploads/1760453514_M.2 (เอสเอสดี) WD BLUE SN5000 1TB PCIe.jpg'),
(236, 251, 'img/uploads/1760453581_M.2 (เอสเอสดี) LEXAR NQ780 1TB PCIe.jpg'),
(237, 252, 'img/uploads/1760453643_M.2 (เอสเอสดี) KINGSTON NV3 2TB PCIe 4.jpg'),
(238, 253, 'img/uploads/1760453705_M.2 (เอสเอสดี) WD BLUE SN5000 2TB PCIe.jpg'),
(239, 254, 'img/uploads/1760453762_M.2 (เอสเอสดี) LEXAR NQ790 2TB PCIe.jpg'),
(240, 255, 'img/uploads/1760453855_PSU (อุปกรณ์จ่ายไฟ) AEROCOOL UNITED POWER 600W (80+WHITE).jpg'),
(241, 256, 'img/uploads/1760453912_PSU (อุปกรณ์จ่ายไฟ) AZZA PSAZ 550W (80+BRONZE).png'),
(242, 257, 'img/uploads/1760453971_PSU (อุปกรณ์จ่ายไฟ) FSP HV+ 600W (80+WHITE).jpg'),
(246, 261, 'img/uploads/1760454196_PSU (อุปกรณ์จ่ายไฟ) GIGABYTE GP-P550SS ICE 550W (80+SILVER) WHITE.jpg'),
(247, 262, 'img/uploads/1760454273_PSU (อุปกรณ์จ่ายไฟ) MSI MAG A650BN 650W (80+BRONZE).jpg'),
(248, 263, 'img/uploads/1760454319_PSU (อุปกรณ์จ่ายไฟ) THERMALTAKE SMART BX1 650W (80+BRONZE).jpg'),
(249, 264, 'img/uploads/1760454364_PSU (อุปกรณ์จ่ายไฟ) CORSAIR CX650 650W (80+BRONZE).jpg'),
(250, 265, 'img/uploads/1760454426_PSU (อุปกรณ์จ่ายไฟ) GIGABYTE GP-P650SS 650W (80+SILVER).jpg'),
(251, 266, 'img/uploads/1760454510_PSU (อุปกรณ์จ่ายไฟ) MSI MAG A650BNL 650W (80+BRONZE) WHITE.jpg'),
(252, 267, 'img/uploads/1760454556_PSU (อุปกรณ์จ่ายไฟ) CORSAIR RM850E WHITE - 850W (80+GOLD) (CP-9020293-NA).jpg'),
(253, 268, 'img/uploads/1760454643_CASE (เคส) GIGABYTE C102 GLASS ICE (WHITE)(mATX).jpg'),
(254, 269, 'img/uploads/1760454705_CASE (เคส) iHAVECPU IHC R03 (WHITE)(mATX).jpg'),
(255, 270, 'img/uploads/1760454759_CASE (เคส) iHAVECPU OM01 (BLACK)(mATX).jpg'),
(256, 271, 'img/uploads/1760454898_CASE (เคส) SAMA GZS WHITE (ATX).jpg'),
(257, 272, 'img/uploads/1760455016_CASE (เคส) iHAVECPU G390 V2 (BLACK)(mATX.jpg'),
(259, 274, 'img/uploads/1760455254_CASE (เคส) iHAVECPU IHC 102 WOOD (BLACK)(mATX).jpg'),
(260, 275, 'img/uploads/1760455315_CASE (เคส) iHAVECPU IHC 102 WOOD (WHITE)(mATX).jpg'),
(261, 276, 'img/uploads/1760455394_CASE (เคส) iHAVECPU OA01 (BLACK)(ATX).jpg'),
(262, 277, 'img/uploads/1760455436_CASE (เคส) iHAVECPU OA01 (WHITE)(ATX).jpg'),
(263, 278, 'img/uploads/1760455483_CASE (เคส) iHAVECPU IHC R07 ARGB (BLACK)(mATX.jpg'),
(264, 279, 'img/uploads/1760455690_FAN (พัดลม) OCYPUS GAMMA F12 ARGB REVERSE BLADE (WHITE).jpg'),
(265, 280, 'img/uploads/1760455763_FAN (พัดลม) MONTECH AX120 PWM WHITE.jpg'),
(266, 281, 'img/uploads/1760455829_FAN (พัดลม) MONTECH RX120 PWM WHITE.jpg'),
(267, 282, 'img/uploads/1760455895_AIR COOLER (ซิงค์ลม) ID-COOLING SE-214-XT-PLUS.jpg'),
(268, 283, 'img/uploads/1760455947_AIR COOLER (ซิงค์ลม) OCYPUS x iHAVECPU DELTA A40 DUAL FAN (WHITE).jpg'),
(269, 284, 'img/uploads/1760455997_AIR COOLER (ซิงค์ลม) OCYPUS x iHAVECPU DELTA A40 DUAL FAN (BLACK).jpg'),
(270, 285, 'img/uploads/1760456075_LIQUID COOLER (ชุดน้ำปิด) TRYX PANORAMA 360 ARGB WHITE.jpg'),
(271, 286, 'img/uploads/1760456155_LIQUID COOLER (ชุดน้ำปิด) ASUS ROG RYUJIN III 360 ARGB EXTREME WHITE EDITION.jpg'),
(272, 287, 'img/uploads/1760456210_LIQUID COOLER (ชุดน้ำปิด) CORSAIR NAUTILUS 360 RS LCD BLACK (CW-9061033-WW).jpg'),
(273, 288, 'img/uploads/1760456274_LIQUID COOLER (ชุดน้ำปิด) NZXT KRAKEN PLUS 240 RGB BLACK.jpg'),
(274, 289, 'img/uploads/1760456408_MICROSOFT OFFICE (ไมโครซอฟท์ออฟฟิศ) M365 FAMILY (FPP).jpg'),
(275, 290, 'img/uploads/1760456439_MICROSOFT OFFICE (ไมโครซอฟท์ออฟฟิศ) OFFICE HOME 2024 ENGLISH APAC EM MEDIALESS.jpg'),
(276, 291, 'img/uploads/1760456481_WINDOWS 11 HOME.jpg'),
(277, 292, 'img/uploads/1760456534_WINDOWS 11 PRO.jpg'),
(278, 293, 'img/uploads/1760513447_MONITOR (จอมอนิเตอร์) LENOVO L22-4E - 21.5 IPS FHD 100Hz.jpg'),
(282, 298, 'img/uploads/1760513912_MONITOR (จอมอนิเตอร์) MSI PRO MP251L E2 - 24.5 IPS FHD 120Hz.jpg'),
(284, 300, 'img/uploads/1760514154_MONITOR (จอมอนิเตอร์) DAHUA LM25-B221B - 24.5 IPS FHD 144Hz.jpg'),
(285, 301, 'img/uploads/1760514236_MONITOR (จอมอนิเตอร์) LG 24U411A-B - 23.8 IPS FHD 120Hz.jpg'),
(286, 302, 'img/uploads/1760514362_PORTABLE MONITOR (จอมอนิเตอร์พกพา) VIEWSONIC VA1650 - 15.6 IPS FHD 60Hz.jpg'),
(287, 303, 'img/uploads/1760514462_MONITOR (จอมอนิเตอร์) VIEWSONIC VA24G1-H - 23.8 IPS FHD 144Hz.jpg'),
(288, 304, 'img/uploads/1760514570_MONITOR (จอมอนิเตอร์) AOC 27B36X.jpg'),
(289, 305, 'img/uploads/1760514707_MONITOR (จอมอนิเตอร์) DAHUA DHI-LM25-E231B - 24.5 IPS FHD 180Hz.jpg'),
(290, 306, 'img/uploads/1760514843_MONITOR (จอมอนิเตอร์) MSI MPG 242R X60N- 24.1 Rapid TN FHD 600Hz.jpg'),
(291, 307, 'img/uploads/1760514960_MONITOR (จอมอนิเตอร์) GIGABYTE AORUS MO27Q28G - 27 OLED 2K 280Hz.jpg'),
(292, 308, 'img/uploads/1760515021_MONITOR (จอมอนิเตอร์) BENQ ZOWIE XL2566X+ 24.1 TN FHD 400Hz.jpg'),
(293, 309, 'img/uploads/1760515103_KEYBOARD (คีย์บอร์ด) MOFII SWEET K WIRED RETRO KEYBOARD (OFFWHITE).jpg'),
(294, 310, 'img/uploads/1760515170_KEYBOARD (คีย์บอร์ด) FANTECH K514.jpg'),
(296, 312, 'img/uploads/1760515284_KEYBOARD (คีย์บอร์ด) MOFII SWEET K WIRED RETRO KEYBOARD (LIPMILKTEA).jpg'),
(297, 313, 'img/uploads/1760515371_KEYBOARD (คีย์บอร์ด) ONIKUMA HARU LITE (RED SWITCH MINI RGB) (BLACK).jpg'),
(298, 314, 'img/uploads/1760515636_KEYBOARD (คีย์บอร์ด) CORSAIR K65 PLUS WIRELESS 75%.jpg'),
(299, 315, 'img/uploads/1760515499_KEYBOARD (คีย์บอร์ด) ASUS ROG AZOTH (WHITE) (BLUE SWITCH) (TH).jpg'),
(300, 316, 'img/uploads/1760515671_KEYBOARD (คีย์บอร์ด) ASUS ROG FALCHION RX (ASUS ROG RX BLUE SWITCH).jpg'),
(301, 317, 'img/uploads/1760515737_KEYBOARD (คีย์บอร์ด) KZZI K75 PRO+ KNIGHT GRAY (ETERNITY TACTILE SWITCH).png'),
(302, 318, 'img/uploads/1760515781_KEYBOARD (คีย์บอร์ด) LOGITECH G515 LIGHTSPEED TKL (WHITE) (TACTILE SWITCH).jpg'),
(303, 319, 'img/uploads/1760515805_KEYBOARD (คีย์บอร์ด) LOGITECH G515 LIGHTSPEED TKL (BLACK) (TACTILE SWITCH).jpg'),
(310, 327, 'img/uploads/1760519329_MOUSE (เมาส์) MOFII RABBIT 2.4G WIRELESS MOUSE (PINK).jpg'),
(311, 328, 'img/uploads/1760519384_MOUSE (เมาส์) MOFII MOMO 2.4G WIRELESS MOUSE (PINK).jpg'),
(312, 329, 'img/uploads/1760519410_MOUSE (เมาส์) MOFII COCO 2.4G WIRELESS WITH SILENT MOUSE (PINK).jpg'),
(313, 330, 'img/uploads/1760519434_MOUSE (เมาส์) ONIKUMA OKAMI WIRED GAMING MOUSE.jpg'),
(314, 331, 'img/uploads/1760519448_MOUSE (เมาส์) FANTECH WG9 KANATA WIRELESS (BLACK).jpg'),
(315, 332, 'img/uploads/1760519594_MOUSE (เมาส์) HyperX PULSEFIRE SAGA PRO WIRELESS - BLACK (A2PB2AA.jpg'),
(316, 333, 'img/uploads/1760519658_MOUSE (เมาส์) RAZER DEATHADDER V3 PRO WHITE.jpg'),
(317, 334, 'img/uploads/1760519713_MOUSE (เมาส์) AULA SC900 MAX WIRELESS GAMING MOUSE (RED).jpg'),
(318, 335, 'img/uploads/1760519739_MOUSE (เมาส์) LOGITECH G PRO-X SUPERLIGHT 2C - (WHITE).jpg'),
(319, 336, 'img/uploads/1760519805_MOUSE (เมาส์) LOGITECH G304 LIGHTSPEED WIRELESS (WHITE).jpg'),
(320, 337, 'img/uploads/1760519947_HEADSET (หูฟัง) KZ EDX PRO X MIC (CLEAR).jpg'),
(321, 338, 'img/uploads/1760520004_HEADSET (หูฟัง) ONIKUMA X30 GAMING HEADPHONE RGB 3.5MM (BLACK).jpg'),
(322, 339, 'img/uploads/1760520042_HEADSET (หูฟัง) ONIKUMA T302 KUKU & NINI TWS EARPHONE (PINK).jpg'),
(323, 340, 'img/uploads/1760520121_HyperX CLOUD EARBUDS II - RED (705L8AA).png'),
(324, 341, 'img/uploads/1760520170_HEADSET (หูฟัง) HyperX CLOUD STINGER 2 BLACK (519T1AA).jpg'),
(325, 342, 'img/uploads/1760520238_HEADSET (หูฟัง) LOGITECH G333 BUFFY [INEAR] BLACK.jpg'),
(326, 343, 'img/uploads/1760520302_HEADSET (หูฟัง) ASUS ROG CETRA II CORE.jpg'),
(327, 344, 'img/uploads/1760520351_HEADSET (หูฟัง) ONIKUMA GT802 BLUETOOTH 2.4G WIRED 3 MODE HEADPHONE (BLACK).jpg'),
(328, 345, 'img/uploads/1760520412_HEADSET (หูฟัง) HyperX CLOUD JET DUAL WIRELESS BLACK (AJ0T1AA).jpg'),
(329, 346, 'img/uploads/1760520462_HEADSET (หูฟัง) LOGA PHOTON WIRELESS HEADSETS.jpg'),
(330, 347, 'img/uploads/1760520579_LAN CABLE (สายแลน) UGREEN LAN CAT 6 UTP LAN CABLE 3M (BLACK) (20161-BOX).jpg'),
(332, 349, 'img/uploads/1760520799_MOUSE PAD (แผ่นรองเมาส์) FANTECH MP78 (78 X 30 X 0.4CM).jpg'),
(334, 351, 'img/uploads/1760520970_MOUSE PAD (แผ่นรองเมาส์) FANTECH VIGIL MP902 (900 X 300 X 3MM).jpg'),
(335, 352, 'img/uploads/1760521017_MOUSE PAD (แผ่นรองเมาส์) DW CLASSIC 2.jpg'),
(336, 353, 'img/uploads/1760521062_MOUSE PAD (แผ่นรองเมาส์) DW SAMURAI BLACK.jpg'),
(337, 354, 'img/uploads/1760521104_MOUSE PAD (แผ่นรองเมาส์) RAZER GOLIATHUS CHROMA SOFT (MEDIUM).png'),
(338, 355, 'img/uploads/1760521141_MOUSE PAD (แผ่นรองเมาส์) STEELSERIES QCK HEAVY (SIZE L) (450 x 400 x 6mm).jpg'),
(339, 356, 'img/uploads/1760521180_MOUSE PAD (แผ่นรองเมาส์) LOGA X SUNTUR.png'),
(340, 357, 'img/uploads/1760521222_MOUSE PAD (แผ่นรองเมาส์) LOGA FROZEN COLLECTION (WARM-HEARTED FIELD).jpg'),
(341, 358, 'img/uploads/1760521264_MOUSE PAD (แผ่นรองเมาส์) EGA X JJK MOUSE MAT AGB-MM1 (ALL STAR GOOD&BAD) (90X40).jpg'),
(342, 359, 'img/uploads/1760521360_[BY ORDER] GAMING CHAIR (เก้าอี้เกมมิ่ง) NUBWO ERGONOMIC SERIES NXRG05 (GRAY).jpg'),
(343, 360, 'img/uploads/1760521430_GAMING CHAIR (เก้าอี้เกมมิ่ง) EGA TYPE G9 (BLACK).jpg'),
(344, 361, 'img/uploads/1760521483_GAMING CHAIR (เก้าอี้เกมมิ่ง) EGA TYPE G9 (WHITE).jpg'),
(345, 362, 'img/uploads/1760521528_GAMING CHAIR (เก้าอี้เกมมิ่ง) ERGOPIXEL GAMING VIRTUOSO SOLIDA (WHITE) (EP-OC0004).jpg'),
(346, 363, 'img/uploads/1760521571_GAMING CHAIR (เก้าอี้เกมมิ่ง) ERGOPIXEL GAMING VIRTUOSO SOLIDA (BLACK) (EP-OC0003).jpg'),
(347, 364, 'img/uploads/1760521642_GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT KAISER 4 6D SERIES SIZE L (AD12YDDC-L-20-A-P3) (MAROON).jpg'),
(348, 365, 'img/uploads/1760521693_GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT KAISER 4 6D SERIES SIZE XL (AD12YDDC-XLL-20-B-P3) (BLACK).jpg'),
(349, 366, 'img/uploads/1760521736_GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT KAISER 4 6D SERIES SIZE XL (AD12YDDC-XLL-20-V-P3) (PURPLE).jpg'),
(350, 367, 'img/uploads/1760521808_GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT JUNGLE 2 SIZE M (AD5T-03-B-PVF) (BLACK).jpg'),
(351, 368, 'img/uploads/1760521840_GAMING CHAIR (เก้าอี้เกมมิ่ง) ANDA SEAT X-AIR MEGA ERGONOMIC MESH (AD-WY-01-GGF) (GRAY).jpg'),
(352, 369, 'img/uploads/1760521966_GAMING DESK (โต๊ะเกมมิ่ง) EGA TYPE GD12 (BLACK) (1Y).jpg'),
(353, 370, 'img/uploads/1760522025_GAMING DESK (โต๊ะเกมมิ่ง) NUBWO X NXGD994 HEIGHT ADJUSTABLE TABLE (DARK WOOD).jpg'),
(354, 371, 'img/uploads/1760522039_GAMING DESK (โต๊ะเกมมิ่ง) NUBWO X NXGD994 HEIGHT ADJUSTABLE TABLE (LIGHT WOOD).jpg'),
(355, 372, 'img/uploads/1760522054_GAMING DESK (โต๊ะเกมมิ่ง) NUBWO X NXGD994 HEIGHT ADJUSTABLE TABLE (SUPER BLACK).jpg'),
(356, 373, 'img/uploads/1760522077_GAMING DESK (โต๊ะเกมมิ่ง) NUBWO NXGD-800 RGB SPECTRUM.jpg'),
(357, 374, 'img/uploads/1760522091_GAMING DESK (โต๊ะเกมมิ่ง) ERGOPIXEL ALTURA VALORE ADJUSTABLE GAMING DESK 1.4M (GD-0008 WHITE).jpg'),
(358, 375, 'img/uploads/1760522106_GAMING DESK (โต๊ะเกมมิ่ง) ERGOPIXEL ADJUSTABLE GAMING DESK 1.4M (BLACK) (GD-0009-BK).jpg'),
(359, 376, 'img/uploads/1760522118_GAMING DESK (โต๊ะเกมมิ่ง) ANDA SEAT SHADOW WARRIOR (AD-D-DD1-1600L-02-B) (BLACK).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `ram_details`
--

CREATE TABLE `ram_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `memory_series` varchar(100) DEFAULT NULL,
  `memory_capacity` varchar(50) DEFAULT NULL,
  `memory_type` varchar(50) DEFAULT NULL,
  `spd_voltage` varchar(50) DEFAULT NULL,
  `memory_color` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ram_details`
--

INSERT INTO `ram_details` (`product_id`, `brand`, `memory_series`, `memory_capacity`, `memory_type`, `spd_voltage`, `memory_color`, `warranty`) VALUES
(17, 'ADATA', 'AD5S48008G-S', '8GB', 'DDR5', '', '', 'ตลอดอายุการใช้งาน'),
(235, 'ADATA', 'AD4S32008G22-SGN', '8GB (8GBx1)', 'DDR4', '1.2 V', 'GREEN', 'Lifetime'),
(236, 'ADATA', 'N/A', '8GB (8GBx1)', 'DDR5', 'N/A', 'BLACK', 'Lifetime'),
(237, 'GEIL', 'ORION', '16GB (2x8GB)', 'DDR4', '1.20-1.35 V', 'GRAY', 'Lifetime'),
(238, 'HIKSEMI', 'ARMOR', '16GB (2x8GB)', 'DDR4', '1.25 V', 'BLACK', 'Lifetime'),
(239, 'KLEVV', 'BOLT X', '16GB (2x8GB)', 'DDR4', '1.35 V', 'BLACK', 'Lifetime'),
(240, 'LEXAR', 'N/A', '16GB (16GBx1)', 'DDR4', '1.2 V', 'BLACK', 'Lifetime'),
(241, 'HIKSEMI', 'FUTURE RGB', '32GB (2x16GB)', 'DDR5', 'N/A', 'WHITE', 'Lifetime'),
(242, 'KINGSTON', 'FURY BEAST', '32GB (16GBx2)', 'DDR5', '1.25 V', 'WHITE', 'Lifetime'),
(243, 'KLEVV', 'BOLT V', '32GB (2x16GB)', 'DDR5', '1.4 V', 'PURE WHITE', 'Lifetime'),
(244, 'KLEVV', 'BOLT V', '32GB (2x16GB)', 'DDR5', '1.4 V', 'CHARCOAL GREY', 'Lifetime');

-- --------------------------------------------------------

--
-- Table structure for table `software_details`
--

CREATE TABLE `software_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `software_details`
--

INSERT INTO `software_details` (`product_id`, `brand`) VALUES
(289, 'MICROSOFT'),
(290, 'MICROSOFT'),
(291, 'MICROSOFT'),
(292, 'MICROSOFT'),
(347, 'UGREEN'),
(348, 'VENTION'),
(349, 'FANTECH');

-- --------------------------------------------------------

--
-- Table structure for table `spec_templates`
--

CREATE TABLE `spec_templates` (
  `id` int(11) NOT NULL,
  `template_name` varchar(255) NOT NULL,
  `use_case` varchar(50) NOT NULL COMMENT 'เช่น gaming, work, creative',
  `budget` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `spec_templates`
--

INSERT INTO `spec_templates` (`id`, `template_name`, `use_case`, `budget`, `is_active`) VALUES
(1, 'สเปคทำงานทั่วไป (AMD)', 'work', 15000, 1),
(2, 'สเปคเล่นเกม (เริ่มต้น)', 'gaming', 27000, 1),
(3, 'สเปคทำงานกราฟิก/ตัดต่อ (เริ่มต้น)', 'creative', 42000, 1),
(4, 'สเปคเล่นเกม (กลาง)', 'gaming', 55000, 1),
(5, 'สเปคทำงานออฟฟิศ (Intel)', 'work', 18000, 1),
(6, 'สเปคทำงาน/เล่นเกม (สูง)', 'creative', 95000, 1),
(7, 'สเปคทำงาน (Intel i5)', 'work', 22000, 1),
(8, 'สเปคเล่นเกม (Intel เริ่มต้น)', 'gaming', 35000, 1),
(9, 'สเปคทำงาน Creative (AMD R7)', 'creative', 80000, 1),
(10, 'สเปคเล่นเกม (High-End Intel)', 'gaming', 115000, 1);

-- --------------------------------------------------------

--
-- Table structure for table `spec_template_parts`
--

CREATE TABLE `spec_template_parts` (
  `id` int(11) NOT NULL,
  `template_id` int(11) NOT NULL,
  `component_key` varchar(50) NOT NULL COMMENT 'เช่น cpu, mainboard, ram',
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `spec_template_parts`
--

INSERT INTO `spec_template_parts` (`id`, `template_id`, `component_key`, `product_id`) VALUES
(199, 2, 'cpu', 200),
(200, 2, 'mainboard', 226),
(201, 2, 'ram', 238),
(202, 2, 'cooler', 282),
(203, 2, 'storage', 249),
(204, 2, 'gpu', 216),
(205, 2, 'psu', 256),
(206, 2, 'case', 270),
(207, 3, 'cpu', 206),
(208, 3, 'mainboard', 228),
(209, 3, 'ram', 239),
(210, 3, 'cooler', 283),
(211, 3, 'storage', 250),
(212, 3, 'gpu', 219),
(213, 3, 'psu', 262),
(214, 3, 'case', 271),
(215, 4, 'cpu', 207),
(216, 4, 'mainboard', 229),
(217, 4, 'ram', 243),
(218, 4, 'cooler', 287),
(219, 4, 'storage', 250),
(220, 4, 'gpu', 224),
(221, 4, 'psu', 263),
(222, 4, 'case', 271),
(223, 5, 'cpu', 206),
(224, 5, 'mainboard', 228),
(225, 5, 'ram', 237),
(226, 5, 'storage', 247),
(227, 5, 'psu', 257),
(228, 5, 'case', 270),
(229, 6, 'cpu', 212),
(230, 6, 'mainboard', 229),
(231, 6, 'ram', 243),
(232, 6, 'cooler', 288),
(233, 6, 'storage', 253),
(234, 6, 'gpu', 223),
(235, 6, 'psu', 267),
(236, 6, 'case', 271),
(237, 7, 'cpu', 206),
(238, 7, 'mainboard', 228),
(239, 7, 'ram', 239),
(240, 7, 'storage', 251),
(241, 7, 'psu', 256),
(242, 7, 'case', 271),
(243, 8, 'cpu', 202),
(244, 8, 'mainboard', 228),
(245, 8, 'ram', 238),
(246, 8, 'storage', 249),
(247, 8, 'gpu', 217),
(248, 8, 'psu', 256),
(249, 8, 'case', 270),
(250, 9, 'cpu', 212),
(251, 9, 'mainboard', 229),
(252, 9, 'ram', 243),
(253, 9, 'cooler', 288),
(254, 9, 'storage', 254),
(255, 9, 'gpu', 224),
(256, 9, 'psu', 267),
(257, 9, 'case', 271),
(258, 10, 'cpu', 211),
(259, 10, 'mainboard', 231),
(260, 10, 'ram', 243),
(261, 10, 'cooler', 286),
(262, 10, 'storage', 254),
(263, 10, 'gpu', 223),
(264, 10, 'psu', 267),
(265, 10, 'case', 277),
(272, 1, 'cpu', 201),
(273, 1, 'mainboard', 225),
(274, 1, 'ram', 238),
(275, 1, 'storage', 247),
(276, 1, 'psu', 255),
(277, 1, 'case', 269);

-- --------------------------------------------------------

--
-- Table structure for table `storage_details`
--

CREATE TABLE `storage_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `form_factor` varchar(50) DEFAULT NULL,
  `capacity` varchar(50) DEFAULT NULL,
  `interface` varchar(50) DEFAULT NULL,
  `read_speed` varchar(50) DEFAULT NULL,
  `write_speed` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `storage_details`
--

INSERT INTO `storage_details` (`product_id`, `brand`, `form_factor`, `capacity`, `interface`, `read_speed`, `write_speed`, `warranty`) VALUES
(245, 'sample', 'M.2 2280', '256GB', 'PCI Express 3.0', '3,500 MB/s', '1,300 MB/s', '5 Years'),
(246, 'WD', 'M.2 2280', '500GB', 'PCI Express 4.0', '5,000 MB/s', '4,000 MB/s', '5 Years'),
(247, 'LEXAR', 'M.2 2280', '512GB', 'PCI Express 4.0', '5000 MB/s', '2,500 MB/s', '5 Years'),
(248, 'ADATA', '2.5-Inch', '1TB', 'SATA Rev. 3.0 (6Gb/s)', '520 MB/s', '450 MB/s', '3 Years'),
(249, 'KINGSTON', 'M.2 2280', '1TB', 'PCI Express 4.0', '6,000 MB/s', '4,000 MB/s', '5 Years'),
(250, 'WD', 'M.2 2280', '1TB', 'PCI Express 4.0', '5,150 MB/s', '4,900 MB/s', '5 Years'),
(251, 'LEXAR', 'M.2 2280', '1TB', 'PCI Express 4.0', '6,500 MB/s', '2,500 MB/s', '5 Years'),
(252, 'KINGSTON', 'M.2 2280', '2TB', 'PCI Express 4.0', '6,000 MB/s', '5,000 MB/s', '5 Years'),
(253, 'WD', 'M.2 2280', '2TB', 'PCI Express 4.0', '5,000 MB/s', '4,000 MB/s', '5 Years'),
(254, 'LEXAR', 'M.2 2280', '2TB', 'PCI Express 4.0', '7,000 MB/s', '6,000 MB/s', '5 Years');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `birthday` date DEFAULT NULL,
  `gender` varchar(15) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `country` varchar(100) DEFAULT 'Thailand',
  `role` varchar(15) DEFAULT 'customer',
  `status` varchar(15) DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `phone`, `email`, `password`, `birthday`, `gender`, `profile_image`, `address`, `city`, `province`, `postal_code`, `country`, `role`, `status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'cxmooncm', 'zzz', '0898274255', 'dekem555@gmail.com', '$2y$10$tzN.b/6oyZEpMyLDhNyhceqeTf8YgZkVm34f4Gp75u3vCiek4l8ou', '2004-01-12', NULL, NULL, 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', 'Thailand', 'admin', 'active', NULL, '2025-09-12 05:46:04', '2026-02-01 21:13:53'),
(2, 'อิษฎา', 'คำยม', '0869825545', 'zeemonnoxiczz@gmail.com', '$2y$10$m.MnkJBGE810Kqi9hjWflOFXEr8sS3RW3sWK1UV.ZNDgsO8S3BTHe', '2003-08-21', NULL, NULL, NULL, NULL, NULL, NULL, 'Thailand', 'customer', 'active', NULL, '2025-09-12 13:12:54', '2025-09-12 13:12:54'),
(3, 'gg', 'ez', '0898274255', 'potcharapol.t@ku.th', '$2y$10$MsO.BvBgns4Qa3GwkPTZwuuhRTowq2Jt0vCZEGmxWuX/jyfD0T/YW', '2001-11-11', NULL, NULL, 'เลขที่ 182/26 ห้อง2105 ตึก2 หมู่ที่ 8 เดอะรูม\r\nตำบลทุ่งสุขลา อำเภอศรีราชา จังหวัดชลบุรี 20230', 'อำเภอศรีราชา', 'ชลบุรี', '20230', 'Thailand', 'customer', 'active', NULL, '2025-10-30 18:55:21', '2025-11-04 11:56:42'),
(4, 'ตาพจ', 'นะจ๊ธ', '0898274255', 'satanists6666@gmail.com', '$2y$10$lJBqVlgxXmmkD2xhNxcSO.cIvvAImsJaPkbekGI.dsoK6qgcpqf9S', '2002-02-22', NULL, NULL, NULL, NULL, NULL, NULL, 'Thailand', 'customer', 'active', NULL, '2025-10-31 15:21:08', '2025-10-31 15:21:08');

--
-- Triggers `users`
--
DELIMITER $$
CREATE TRIGGER `tr_after_user_insert_create_cart` AFTER INSERT ON `users` FOR EACH ROW BEGIN
    /* (โค้ดนี้จะทำงานหลังจากที่มีการแก้ไข enum และ timestamp เป็น DATETIME แล้ว) */
    INSERT INTO carts (user_id, status, created_at, updated_at)
    VALUES (NEW.id, 'active', NOW(), NOW());
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `vga_details`
--

CREATE TABLE `vga_details` (
  `product_id` int(11) NOT NULL,
  `brand` varchar(100) DEFAULT NULL,
  `gpu_series` varchar(100) DEFAULT NULL,
  `gpu_model` varchar(100) DEFAULT NULL,
  `memory_size` varchar(50) DEFAULT NULL,
  `memory_type` varchar(50) DEFAULT NULL,
  `cuda_cores` varchar(50) DEFAULT NULL,
  `memory_interface` varchar(50) DEFAULT NULL,
  `boost_clock` varchar(50) DEFAULT NULL,
  `base_clock` varchar(50) DEFAULT NULL,
  `interface` varchar(100) DEFAULT NULL,
  `memory_clock` varchar(50) DEFAULT NULL,
  `hdmi_port` varchar(50) DEFAULT NULL,
  `display_port` varchar(50) DEFAULT NULL,
  `cooler_fan` varchar(50) DEFAULT NULL,
  `power_requirement` varchar(50) DEFAULT NULL,
  `power_connectors` varchar(50) DEFAULT NULL,
  `dimensions` varchar(100) DEFAULT NULL,
  `power_range` varchar(50) DEFAULT NULL,
  `warranty` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vga_details`
--

INSERT INTO `vga_details` (`product_id`, `brand`, `gpu_series`, `gpu_model`, `memory_size`, `memory_type`, `cuda_cores`, `memory_interface`, `boost_clock`, `base_clock`, `interface`, `memory_clock`, `hdmi_port`, `display_port`, `cooler_fan`, `power_requirement`, `power_connectors`, `dimensions`, `power_range`, `warranty`) VALUES
(16, 'MSI', 'GeForce RTX 30 Series', 'RTX 3050', '6GB', 'GDDR6', '2304', '96-bit', '1470 MHz', '', '', '14 Gbps', '1', '3', '', '', '8-pin x 1', '189 x 108 x 42 mm', '', '3 Years'),
(215, 'POWER COLOR', 'AMD Radeon™ RX 6000 Series', 'Radeon™ RX 6500 XT', '4GB', 'GDDR6', '1024', '64-bit', '2815 MHz (OC mode)', 'N/A', 'PCI Express 4.0 x4', '18.0 Gbps', '1 x HDMI 2.1', '1 x DisplayPort™ 1.4', 'Single Fan', '400 Watt', '1 x 6-pin', '192 x 127 x 42 mm', 'N/A', '3 Years'),
(216, 'MSI', 'GeForce RTX™ 30 Series', 'GeForce RTX™ 3050', '6 GB', 'GDDR6', '2304', '96-bit', 'N/A', '1492 MHz', 'PCI Express 4.0 x16', '14.0 Gbps', '2 x HDMI 2.1', '1 x DisplayPort™ 1.4a', '2 Fans', '300W', 'N/A', '189 x 109 x 42 mm', '300W', '3 Years'),
(217, 'XFX', 'AMD Radeon™ RX 7000 Series', 'Radeon™ RX 7600', '8GB', 'GDDR6', '2048', '128-bit', '2655 MHz', '1875 MHz', 'PCI Express 4.0', '18.0 Gbps', '1 x HDMI 2.1', '3 x DisplayPort™ 2.1', 'Single Fan', '550 Watt', '1 x 8-pin', '241 x 131 x 41 mm', '550W', '3 Years'),
(218, 'ASUS', 'AMD Radeon™ RX 7000 Series', 'Radeon™ RX 7600', '8GB', 'GDDR6', '2048', '128-bit', '2715 MHz (OC mode) / 2695 MHz', 'N/A', 'PCI Express 4.0', '18.0 Gbps', '1 x HDMI 2.1', '3 x DisplayPort™ 1.4a', 'Single Fan', '550 Watt', '1 x 8-pin', '229 x 123 x 49 mm', '550W', '3 Years'),
(219, 'PALIT', 'NVIDIA GeForce RTX™ 50 Series', 'GeForce® RTX 5050', '8GB', 'GDDR6', '2560', '128-bit', '2572 MHz', 'N/A', 'PCI-E 5.0', '20.0 Gbps', '1 x HDMI 2.1b', '3 x DisplayPort™ 2.1b', 'Single Fan', '550 Watt', '1 x 8-pin', '169.9 x 118 x 39.8 mm', '550W', '3 Years'),
(220, 'COLORFUL', 'NVIDIA GeForce RTX™ 50 Series', 'GeForce® RTX 5050', '8GB', 'GDDR6', '2560', '128-bit', '2572 MHz', '2317 MHz', 'PCI Express® Gen 5', '20.0 Gbps', '1 x HDMI 2.1b', '3 x DisplayPort™ 2.1b', 'Single Fan', '550 Watt', '1 x 8-pin', '231 x 120 x 49 mm', '550W', '3 Years'),
(221, 'COLORFUL', 'NVIDIA GeForce RTX™ 50 Series', 'GeForce® RTX 5050', '8GB', 'GDDR6', '2560', '128-bit', '2647 MHz (One-Key OC) / 2572 MHz', '2317 MHz', 'PCI Express® Gen 5', '20.0 Gbps', '1 x HDMI 2.1b', '3 x DisplayPort™ 2.1b', 'Single Fan', '550 Watt', '1 x 8-pin', '231 x 120 x 49 mm', '550W', '3 Years'),
(222, 'MSI', 'NVIDIA GeForce RTX™ 50 Series', 'GeForce® RTX 5090', '32GB', 'GDDR7', '21760', '512-bit', 'Gaming Mode: 2565 MHz / 2580 MHz, Silent Mode: 251', 'N/A', 'PCI Express® Gen 5', '28 Gbps', '1 x HDMI 2.1b', '3 x DisplayPort™ v2.1b', 'Triple Fan', '1000 Watt', '1 x 16-pin', '280 x 148 x 51 mm', '1000W', '3 Years'),
(223, 'INNO3D', 'NVIDIA GeForce RTX™ 50 Series', 'GeForce® RTX 5080', '16GB', 'GDDR7', '10752', '256-bit', '2715 MHz', '2295 MHz', 'PCI Express® Gen 5', '30 Gbps', '1 x HDMI 2.1b', '3 x DisplayPort™ 2.1b', 'Triple Fan', '850 Watt', '3 x 8-pin', '160 x 140 x 31 mm', '850W', '3 Years'),
(224, 'INNO3D', 'NVIDIA GeForce RTX™ 50 Series', 'GeForce® RTX 5070', '12GB', 'GDDR7', '6144', '192-bit', '2542 MHz', '2325 MHz', 'PCI Express® Gen 5', '28 Gbps', '1 x HDMI 2.1b', '3 x DisplayPort™ 2.1b', 'Dual Fan', '650 Watt', '2 x 8-pin PCIe connector', '300 x 116 x 41 mm', '650W', '3 Years');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_completed_orders_summary`
-- (See below for the actual view)
--
CREATE TABLE `v_completed_orders_summary` (
`order_id` int(11)
,`order_date` datetime
,`total_price` decimal(10,2)
,`user_id` int(11)
,`customer_name` varchar(201)
,`customer_email` varchar(255)
,`shipping_address` text
,`shipping_province` varchar(100)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_product_list`
-- (See below for the actual view)
--
CREATE TABLE `v_product_list` (
`product_id` int(11)
,`product_name` varchar(255)
,`price` decimal(10,2)
,`stock_quantity` int(11)
,`category_name` varchar(100)
,`image_url` varchar(255)
);

-- --------------------------------------------------------

--
-- Structure for view `v_completed_orders_summary`
--
DROP TABLE IF EXISTS `v_completed_orders_summary`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_completed_orders_summary`  AS SELECT `o`.`id` AS `order_id`, `o`.`created_at` AS `order_date`, `o`.`total_price` AS `total_price`, `u`.`id` AS `user_id`, concat(`u`.`firstname`,' ',`u`.`lastname`) AS `customer_name`, `u`.`email` AS `customer_email`, `o`.`shipping_address` AS `shipping_address`, `o`.`shipping_province` AS `shipping_province` FROM (`orders` `o` join `users` `u` on(`o`.`user_id` = `u`.`id`)) WHERE `o`.`status` = 'completed' ;

-- --------------------------------------------------------

--
-- Structure for view `v_product_list`
--
DROP TABLE IF EXISTS `v_product_list`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_product_list`  AS SELECT `p`.`product_id` AS `product_id`, `p`.`product_name` AS `product_name`, `p`.`price` AS `price`, `p`.`stock_quantity` AS `stock_quantity`, `c`.`category_name` AS `category_name`, (select `pi`.`image_url` from `product_images` `pi` where `pi`.`product_id` = `p`.`product_id` limit 1) AS `image_url` FROM (`products` `p` join `categories` `c` on(`p`.`category_id` = `c`.`category_id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accessories_details`
--
ALTER TABLE `accessories_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_id` (`cart_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `case_details`
--
ALTER TABLE `case_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `cooling_details`
--
ALTER TABLE `cooling_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `cpu_details`
--
ALTER TABLE `cpu_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `gaming_chair_details`
--
ALTER TABLE `gaming_chair_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `gaming_table_details`
--
ALTER TABLE `gaming_table_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `headset_details`
--
ALTER TABLE `headset_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `keyboard_details`
--
ALTER TABLE `keyboard_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `mainboard_details`
--
ALTER TABLE `mainboard_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `monitor_details`
--
ALTER TABLE `monitor_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `mousepad_details`
--
ALTER TABLE `mousepad_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `mouse_details`
--
ALTER TABLE `mouse_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `notebook_details`
--
ALTER TABLE `notebook_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `cart_id` (`cart_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_index` (`email`);

--
-- Indexes for table `power_supply_details`
--
ALTER TABLE `power_supply_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `ram_details`
--
ALTER TABLE `ram_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `software_details`
--
ALTER TABLE `software_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `spec_templates`
--
ALTER TABLE `spec_templates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `spec_template_parts`
--
ALTER TABLE `spec_template_parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `template_id` (`template_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `storage_details`
--
ALTER TABLE `storage_details`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vga_details`
--
ALTER TABLE `vga_details`
  ADD PRIMARY KEY (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=379;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=361;

--
-- AUTO_INCREMENT for table `spec_templates`
--
ALTER TABLE `spec_templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `spec_template_parts`
--
ALTER TABLE `spec_template_parts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=278;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `accessories_details`
--
ALTER TABLE `accessories_details`
  ADD CONSTRAINT `accessories_details_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `cooling_details`
--
ALTER TABLE `cooling_details`
  ADD CONSTRAINT `cooling_details_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_3` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);

--
-- Constraints for table `spec_template_parts`
--
ALTER TABLE `spec_template_parts`
  ADD CONSTRAINT `spec_template_parts_ibfk_1` FOREIGN KEY (`template_id`) REFERENCES `spec_templates` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `spec_template_parts_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
