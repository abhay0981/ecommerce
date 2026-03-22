-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 24, 2025 at 02:41 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_to_cart`
--

CREATE TABLE `add_to_cart` (
  `id` int(11) NOT NULL,
  `product_id` varchar(11) DEFAULT NULL,
  `qty` varchar(11) DEFAULT NULL,
  `user_id` varchar(11) DEFAULT NULL,
  `vendor_id` varchar(11) DEFAULT NULL,
  `added_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `product_variant_id` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_to_cart`
--

INSERT INTO `add_to_cart` (`id`, `product_id`, `qty`, `user_id`, `vendor_id`, `added_date`, `created_at`, `updated_at`, `product_variant_id`) VALUES
(8, '1', '1', '2', '2', '2025-11-10', '2025-11-10 05:33:14', '2025-11-10 05:33:14', '1');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `cat_name` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `cat_name`, `created_at`, `updated_at`) VALUES
(3, 'bag', '2025-10-30 08:17:24', '2025-10-30 08:17:24'),
(4, 'Bat', '2025-11-03 23:24:25', '2025-11-03 23:24:25');

-- --------------------------------------------------------

--
-- Table structure for table `delivery_person_details`
--

CREATE TABLE `delivery_person_details` (
  `id` int(11) NOT NULL,
  `user_id` varchar(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `company_name` varchar(50) DEFAULT NULL,
  `vehicle_no` varchar(11) DEFAULT NULL,
  `licence_no` varchar(11) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `admin_rating` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_person_details`
--

INSERT INTO `delivery_person_details` (`id`, `user_id`, `username`, `company_name`, `vehicle_no`, `licence_no`, `address`, `created_at`, `updated_at`, `admin_rating`) VALUES
(2, '1', 'rocket', 'Rookers', 'CG20520', 'abc123', 'Raipur', '2025-10-29 00:41:38', '2025-10-29 00:41:38', NULL),
(3, '6', 'driver1', 'Driver', 'CG20l680', '895614', 'Raipur', '2025-11-10 06:36:29', '2025-11-10 06:36:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `enquiry`
--

CREATE TABLE `enquiry` (
  `id` int(11) NOT NULL,
  `user_id` varchar(11) DEFAULT NULL,
  `product_id` varchar(11) DEFAULT NULL,
  `order_id` varchar(11) DEFAULT NULL,
  `status` varchar(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_table`
--

CREATE TABLE `order_table` (
  `id` int(11) NOT NULL,
  `order_id` varchar(11) DEFAULT NULL,
  `price` varchar(11) DEFAULT NULL,
  `dis_price` varchar(11) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `delivery_satus` int(11) DEFAULT NULL,
  `partner_id` int(11) DEFAULT NULL,
  `status` varchar(11) DEFAULT NULL,
  `rating` varchar(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_table`
--

INSERT INTO `order_table` (`id`, `order_id`, `price`, `dis_price`, `address`, `delivery_satus`, `partner_id`, `status`, `rating`, `created_at`, `updated_at`) VALUES
(1, 'ORDQPBWZN', '3955', '3955', 'Taking them all', NULL, NULL, 'Pending', '', '2025-11-08 07:36:41', '2025-11-08 07:36:41'),
(2, 'ORD8XCAGM', '899', '899', 'All bats for last', NULL, NULL, 'Pending', '', '2025-11-08 07:42:17', '2025-11-08 07:42:17'),
(3, 'ORD8XCAGM', '955', '955', 'All bats for last', NULL, NULL, 'Pending', '', '2025-11-08 07:42:17', '2025-11-08 07:42:17');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `vendor_id` varchar(11) DEFAULT NULL,
  `product_name` varchar(50) DEFAULT NULL,
  `cat_id` varchar(11) DEFAULT NULL,
  `sub_cat_id` varchar(11) DEFAULT NULL,
  `variant` longtext DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `price` longtext DEFAULT NULL,
  `dis_price` longtext DEFAULT NULL,
  `image` longtext DEFAULT NULL,
  `add_ons` longtext DEFAULT NULL,
  `free_delivery` varchar(1) NOT NULL DEFAULT '0',
  `admin_rating` varchar(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` int(1) NOT NULL DEFAULT 1,
  `expiry_at` date DEFAULT NULL,
  `variant_id` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `vendor_id`, `product_name`, `cat_id`, `sub_cat_id`, `variant`, `description`, `price`, `dis_price`, `image`, `add_ons`, `free_delivery`, `admin_rating`, `created_at`, `updated_at`, `is_active`, `expiry_at`, `variant_id`) VALUES
(1, '2', 'new', '4', '1', '[\"new\"]', 'chat new addition on the new day', '[\"100\"]', '[\"10\"]', '1762337881_690b245902cbe.png', 'chat, new chat, go to the landing page', '0', '0', '2025-11-05 04:48:01', '2025-11-05 05:34:15', 1, NULL, '[\"1\"]'),
(2, '2', 'bat', '4', '1', '[\"mrf\",\"kookabura\",\"sg\"]', 'Premiun quality bats', '[\"1000\",\"955\",\"899\"]', '[\"50\",\"5\",\"0\"]', '1762416694_690c5836549d0.jfif', 'nothing', '0', '0', '2025-11-06 02:41:34', '2025-11-06 02:41:34', 1, NULL, '[\"1\",\"2\",\"3\"]');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('9WXyzQVEggX5MqhkYbRtNhRSxeXyz2Sm3QK0GRbp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo3OntzOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czozMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2Rhc2hib2FyZCI7czo1OiJyb3V0ZSI7czo5OiJkYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjY6Il90b2tlbiI7czo0MDoibWJWQTRXUzA4QmZzYzNLU3F5U29SMXBEeVp6a2ZnZVI3WWxvU0hlRyI7czo3OiJ1c2VyX2lkIjtpOjY7czo5OiJ1c2VyX25hbWUiO3M6NzoiZHJpdmVyMSI7czo1OiJlbWFpbCI7czoxNjoiZHJpdmVyQGdtYWlsLmNvbSI7czo0OiJyb2xlIjtpOjQ7fQ==', 1762780665),
('bdHrsiO0EzGy6GaiABfP1jbECkdFnl158SXqYTq4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoieTZxR2ZqV2E1Mjd4NHA1Smh2N3V2b0JEQjJQQjlnd3FxVmdRWTc4aSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo3OiJ1c2VyX2lkIjtpOjY7czo5OiJ1c2VyX25hbWUiO3M6NzoiZHJpdmVyMSI7czo1OiJlbWFpbCI7czoxNjoiZHJpdmVyQGdtYWlsLmNvbSI7czo0OiJyb2xlIjtpOjQ7fQ==', 1763732564),
('JiRwuZytBPsswxl4VgVSD2jn7HKsVconFfafR0kp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiSURMOFhIaHhZUkZIRUdaaE5uUzZSSlEwME1ScExDS2IySmkzUGhSUyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo3OiJ1c2VyX2lkIjtpOjY7czo5OiJ1c2VyX25hbWUiO3M6NzoiZHJpdmVyMSI7czo1OiJlbWFpbCI7czoxNjoiZHJpdmVyQGdtYWlsLmNvbSI7czo0OiJyb2xlIjtpOjQ7fQ==', 1762844768);

-- --------------------------------------------------------

--
-- Table structure for table `sub_category`
--

CREATE TABLE `sub_category` (
  `id` int(11) NOT NULL,
  `cat_id` varchar(20) DEFAULT NULL,
  `sub_cat_name` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sub_category`
--

INSERT INTO `sub_category` (`id`, `cat_id`, `sub_cat_name`, `created_at`, `updated_at`) VALUES
(1, '4', 'PAN', '2025-10-25 08:30:17', '2025-11-03 23:26:41'),
(2, '3', 'skybag', '2025-11-03 05:52:23', '2025-11-03 05:52:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` int(10) DEFAULT NULL,
  `mobile` varchar(11) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `mobile`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', NULL, '$2y$12$npWJq0vWsFcr.Y0CKZvc7e5a.K5ZcvO12PeoChRT3j3pMq7IPsKJu', 1, NULL, NULL, '2025-10-27 07:28:34', NULL),
(2, 'last', 'last@gmail.com', NULL, '$2y$12$CaRnOf5Esqd/rjvtzSluMePgo8.B0.Rcjo.EpBqlNaDuSfAMcwEYy', 2, NULL, NULL, '2025-10-30 01:16:09', '2025-10-30 01:16:09'),
(3, 'testing', 't@gmail.com', NULL, '$2y$12$VAiTHqoq2khfYruBgOqhIu84exqi8V6ucGad79Lvoc0NeWvr3.KS2', 2, NULL, NULL, '2025-10-30 01:17:30', '2025-10-30 01:17:30'),
(4, 'enter', 'e@gmail.com', NULL, '$2y$12$Kh.zOY3hrDgLCKOVBbromOkWhf5Skr0J4eKgN0hCUK3XxmFe7fRIy', 3, NULL, NULL, '2025-11-06 07:22:47', '2025-11-06 07:22:47'),
(5, 'deekesh', 'deek@gmail.com', NULL, '$2y$12$CNofrFX0.oItpCKCcOhU7OAd93nLP7fCSkQ/jQ8Jb.YGh2zVLtWbC', 3, NULL, NULL, '2025-11-06 07:26:57', '2025-11-06 07:26:57'),
(6, 'driver1', 'driver@gmail.com', NULL, '$2y$12$pDYPW/Bliq0owM1bzLbrROBv2mJ3sPlwQUTAUb2wdbl6Vdaw8CVBS', 4, NULL, NULL, '2025-11-10 06:36:29', '2025-11-10 06:36:29');

-- --------------------------------------------------------

--
-- Table structure for table `user_details`
--

CREATE TABLE `user_details` (
  `id` int(11) NOT NULL,
  `user_id` varchar(11) DEFAULT NULL,
  `username` varchar(11) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `city` varchar(11) DEFAULT NULL,
  `pincode` varchar(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_details`
--

INSERT INTO `user_details` (`id`, `user_id`, `username`, `address`, `state`, `city`, `pincode`, `created_at`, `updated_at`) VALUES
(1, '5', 'deekesh', 'dsfdsfds', 'chhattishgarh', 'Raipur', '492001', '2025-11-06 07:26:58', '2025-11-06 07:26:58');

-- --------------------------------------------------------

--
-- Table structure for table `vendor_detail`
--

CREATE TABLE `vendor_detail` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `shop_name` varchar(50) DEFAULT NULL,
  `gst` varchar(15) DEFAULT NULL,
  `pan` int(11) DEFAULT NULL,
  `address` longtext DEFAULT NULL,
  `state` varchar(15) DEFAULT NULL,
  `city` varchar(15) DEFAULT NULL,
  `pincode` varchar(6) DEFAULT NULL,
  `is_verified` int(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_featured` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vendor_detail`
--

INSERT INTO `vendor_detail` (`id`, `user_id`, `username`, `shop_name`, `gst`, `pan`, `address`, `state`, `city`, `pincode`, `is_verified`, `created_at`, `updated_at`, `is_featured`) VALUES
(1, 1, 'dees', 'Desktopone', 'CG1010', 12345, 'Raipur', NULL, NULL, NULL, 1, '2025-10-28 07:07:33', '2025-10-30 00:43:44', NULL),
(3, 1, 'lara', 'Test Shop', 'asdas123', 2343, 'Raipur', 'chhattishgarh', 'Raipur', '492001', 0, '2025-10-30 00:27:03', '2025-10-30 00:27:03', NULL),
(4, 2, 'last', 'Last Shop', 'dfaswe23', 235566, 'Raipur', 'chhattishgarh', 'Raipur', '492001', 0, '2025-10-30 01:16:09', '2025-10-30 01:16:09', NULL),
(5, 3, 'testing', 'Test Shop', 'res4546', 234568, 'Raipur', 'chhattishgarh', 'Raipur', '492001', 0, '2025-10-30 01:17:30', '2025-10-30 01:17:30', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_to_cart`
--
ALTER TABLE `add_to_cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `delivery_person_details`
--
ALTER TABLE `delivery_person_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `enquiry`
--
ALTER TABLE `enquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_table`
--
ALTER TABLE `order_table`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sub_category`
--
ALTER TABLE `sub_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_details`
--
ALTER TABLE `user_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vendor_detail`
--
ALTER TABLE `vendor_detail`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_to_cart`
--
ALTER TABLE `add_to_cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `delivery_person_details`
--
ALTER TABLE `delivery_person_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `enquiry`
--
ALTER TABLE `enquiry`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_table`
--
ALTER TABLE `order_table`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sub_category`
--
ALTER TABLE `sub_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `user_details`
--
ALTER TABLE `user_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vendor_detail`
--
ALTER TABLE `vendor_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
