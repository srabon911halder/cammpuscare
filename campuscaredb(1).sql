-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 06:47 PM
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
-- Database: `campuscaredb`
--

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Furniture & Classroom', NULL, 1, '2026-12-08 13:14:17', '2026-12-08 13:14:17'),
(2, 'Electrical', NULL, 1, '2026-12-08 13:14:17', '2026-12-08 13:14:17'),
(3, 'Internet & Wi-Fi', NULL, 1, '2026-12-08 13:14:17', '2026-12-08 13:14:17'),
(4, 'Washroom & Cleaning', NULL, 1, '2026-12-08 13:14:17', '2026-12-08 13:14:17'),
(5, 'Doors & Windows', NULL, 1, '2026-12-08 13:14:17', '2026-12-08 13:14:17'),
(6, 'Plumbing', NULL, 1, '2026-12-08 13:14:17', '2026-12-08 13:14:17'),
(7, 'Laboratory Equipment', NULL, 1, '2026-12-08 13:14:17', '2026-12-08 13:14:17'),
(8, 'Other', NULL, 1, '2026-12-08 13:14:17', '2026-12-08 13:14:17');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `complaint_code` varchar(255) NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `assigned_to` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `location` varchar(180) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `completion_photo_path` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Assigned','In Progress','Resolved','Closed','Rejected') NOT NULL DEFAULT 'Pending',
  `priority` enum('Low','Normal','High','Urgent') NOT NULL DEFAULT 'Normal',
  `staff_remarks` text DEFAULT NULL,
  `completion_notes` text DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `complaint_code`, `student_id`, `category_id`, `assigned_to`, `title`, `description`, `location`, `photo_path`, `completion_photo_path`, `status`, `priority`, `staff_remarks`, `completion_notes`, `resolved_at`, `closed_at`, `created_at`, `updated_at`) VALUES
(1, 'CC-261208-6ZSNJ', 3, 2, 2, 'Broken ceiling fan in Room 302', 'The ceiling fan above the front-right row is making a loud grinding noise and wobbling dangerously when switched on.', 'Academic Building A, 3rd Floor, Room 302', 'complaints/B93E7u6QYc3MOxZxS9OXc9hgehHeMxJdOp80Gb3o.jpg', 'completions/hwtEGLgl7iMxzxx8CoT0hYkND4HbdgscEu6b7nxn.jpg', 'Resolved', 'High', 'Replaced capacitor, balanced blades, and tested fan at all speeds.', 'Replaced capacitor, balanced blades, and tested fan at all speeds.', '2026-12-08 13:46:10', NULL, '2026-12-08 13:25:40', '2026-12-08 13:46:10'),
(2, 'CC-261208-UGISG', 3, 3, NULL, 'Wi-Fi signal weak near library entrance', 'Students cannot stay connected to the campus Wi-Fi network near the main library lobby.', 'Central Library, Ground Floor', NULL, NULL, 'Rejected', 'Normal', 'Duplicate report; IT team already upgrading lobby router.', NULL, NULL, NULL, '2026-12-08 13:34:25', '2026-12-08 13:42:41');

-- --------------------------------------------------------

--
-- Table structure for table `complaint_status_histories`
--

CREATE TABLE `complaint_status_histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `complaint_id` bigint(20) UNSIGNED NOT NULL,
  `changed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `old_status` varchar(255) DEFAULT NULL,
  `new_status` varchar(255) NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaint_status_histories`
--

INSERT INTO `complaint_status_histories` (`id`, `complaint_id`, `changed_by`, `old_status`, `new_status`, `remarks`, `created_at`) VALUES
(1, 1, 3, NULL, 'Pending', 'Complaint submitted by student.', '2026-12-08 13:25:40'),
(2, 2, 3, NULL, 'Pending', 'Complaint submitted by student.', '2026-12-08 13:34:25'),
(3, 1, 1, 'Pending', 'Assigned', 'Assigned to Maintenance Staff (Priority: High).', '2026-12-08 13:41:27'),
(4, 2, 1, 'Pending', 'Rejected', 'Duplicate report; IT team already upgrading lobby router.', '2026-12-08 13:42:41'),
(5, 1, 2, 'Assigned', 'In Progress', 'Inspected the fan motor and ordered a replacement capacitor.', '2026-12-08 13:44:41'),
(6, 1, 2, 'In Progress', 'Resolved', 'Replaced capacitor, balanced blades, and tested fan at all speeds.', '2026-12-08 13:46:10');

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
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `complaint_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` varchar(1000) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000001_add_role_fields_to_users_table', 1),
(5, '2026_01_01_000002_create_categories_table', 1),
(6, '2026_01_01_000003_create_complaints_table', 1),
(7, '2026_01_01_000004_create_feedback_table', 1),
(8, '2026_01_01_000005_add_completion_photo_to_complaints_table', 1),
(9, '2026_01_01_000006_create_complaint_status_histories_table', 1),
(10, '2026_01_01_000007_create_notifications_table', 1),
(11, '2026_01_01_000008_add_is_active_to_users_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `type`, `notifiable_type`, `notifiable_id`, `data`, `read_at`, `created_at`, `updated_at`) VALUES
('0bba25ab-789d-488b-9bf5-444ed2d7b719', 'App\\Notifications\\ComplaintStatusUpdated', 'App\\Models\\User', 3, '{\"complaint_id\":1,\"complaint_code\":\"CC-261208-6ZSNJ\",\"title\":\"Broken ceiling fan in Room 302\",\"old_status\":\"In Progress\",\"new_status\":\"Resolved\",\"remarks\":\"Replaced capacitor, balanced blades, and tested fan at all speeds.\",\"message\":\"Your complaint CC-261208-6ZSNJ has been resolved! You can now submit feedback.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/complaints\\/1\"}', '2026-12-08 13:47:09', '2026-12-08 13:46:10', '2026-12-08 13:47:09'),
('205d78ea-3f20-40a2-8701-b036f5f1c6af', 'App\\Notifications\\ComplaintStatusUpdated', 'App\\Models\\User', 1, '{\"complaint_id\":1,\"complaint_code\":\"CC-261208-6ZSNJ\",\"title\":\"Broken ceiling fan in Room 302\",\"old_status\":null,\"new_status\":\"Pending\",\"remarks\":null,\"message\":\"New complaint CC-261208-6ZSNJ submitted by Demo Student.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/complaints\\/1\"}', NULL, '2026-12-08 13:25:40', '2026-12-08 13:25:40'),
('2fe1c6e2-da9b-4d15-94f2-4b85613d7904', 'App\\Notifications\\ComplaintStatusUpdated', 'App\\Models\\User', 3, '{\"complaint_id\":1,\"complaint_code\":\"CC-261208-6ZSNJ\",\"title\":\"Broken ceiling fan in Room 302\",\"old_status\":\"Pending\",\"new_status\":\"Assigned\",\"remarks\":\"Assigned to Maintenance Staff (Priority: High).\",\"message\":\"Your complaint CC-261208-6ZSNJ has been assigned to maintenance staff.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/complaints\\/1\"}', '2026-12-08 13:47:09', '2026-12-08 13:41:27', '2026-12-08 13:47:09'),
('89545e20-832a-4779-8ae7-baa15305b55a', 'App\\Notifications\\ComplaintStatusUpdated', 'App\\Models\\User', 2, '{\"complaint_id\":1,\"complaint_code\":\"CC-261208-6ZSNJ\",\"title\":\"Broken ceiling fan in Room 302\",\"old_status\":\"Pending\",\"new_status\":\"Assigned\",\"remarks\":\"Priority: High\",\"message\":\"New task assigned: CC-261208-6ZSNJ (Broken ceiling fan in Room 302).\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/complaints\\/1\"}', '2026-12-08 13:44:11', '2026-12-08 13:41:27', '2026-12-08 13:44:11'),
('ab5b88e9-fc14-4762-a9eb-863fb7ac4aae', 'App\\Notifications\\ComplaintStatusUpdated', 'App\\Models\\User', 3, '{\"complaint_id\":1,\"complaint_code\":\"CC-261208-6ZSNJ\",\"title\":\"Broken ceiling fan in Room 302\",\"old_status\":\"Assigned\",\"new_status\":\"In Progress\",\"remarks\":\"Inspected the fan motor and ordered a replacement capacitor.\",\"message\":\"Work is now in progress on your complaint CC-261208-6ZSNJ.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/complaints\\/1\"}', '2026-12-08 13:47:09', '2026-12-08 13:44:41', '2026-12-08 13:47:09'),
('ae561b75-a612-4e3f-8404-a32bf7163dbb', 'App\\Notifications\\ComplaintStatusUpdated', 'App\\Models\\User', 3, '{\"complaint_id\":2,\"complaint_code\":\"CC-261208-UGISG\",\"title\":\"Wi-Fi signal weak near library entrance\",\"old_status\":\"Pending\",\"new_status\":\"Rejected\",\"remarks\":\"Duplicate report; IT team already upgrading lobby router.\",\"message\":\"Your complaint CC-261208-UGISG was rejected.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/complaints\\/2\"}', '2026-12-08 13:47:09', '2026-12-08 13:42:41', '2026-12-08 13:47:09'),
('f6601c70-5fb2-4112-83c5-6d551dca3ed2', 'App\\Notifications\\ComplaintStatusUpdated', 'App\\Models\\User', 1, '{\"complaint_id\":2,\"complaint_code\":\"CC-261208-UGISG\",\"title\":\"Wi-Fi signal weak near library entrance\",\"old_status\":null,\"new_status\":\"Pending\",\"remarks\":null,\"message\":\"New complaint CC-261208-UGISG submitted by Demo Student.\",\"url\":\"http:\\/\\/127.0.0.1:8000\\/complaints\\/2\"}', NULL, '2026-12-08 13:34:25', '2026-12-08 13:34:25');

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
('0UEqcoc9rEFMBYVf1Np9MpLqzsGoHcZVGsHtSwNk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSlJmWGJReDBtNFl0eEI0SlJEYUdtRVQwQ2U0aTJKZDdPaW1MWVlIZiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1796759334),
('bf9Er5cslISC8mVUa1sATi2Dsss0CLqYg5yI3Cbh', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQkJJUUtxaUQySjlIWlp5NzB0S0dyUUFoeEVSNUN3Mm9aUmZVRG9ociI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796838102);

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
  `role` varchar(255) NOT NULL DEFAULT 'student',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `student_id` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`, `phone`, `student_id`) VALUES
(1, 'CampusCare Admin', 'admin@campuscare.test', NULL, '$2y$12$glDK5.PfBXQtEMp0EceBlOggL2WtgkE1vdcxLYTcizsCwuW4TaSLS', 'admin', 1, NULL, '2026-12-08 13:14:17', '2026-12-08 13:14:17', NULL, NULL),
(2, 'Maintenance Staff', 'staff@campuscare.test', NULL, '$2y$12$KO7ZSIXU6SiWlyVtLppAUeR4bPXS6nVLG4BLsGTkzKNBc5ZTjhop.', 'staff', 1, NULL, '2026-12-08 13:14:18', '2026-12-08 13:14:18', NULL, NULL),
(3, 'Demo Student', 'student@campuscare.test', NULL, '$2y$12$FbLsXypwAYxphe6TQMCXD.a85g47f1QubeTH8KUMiISI9vLqOzIka', 'student', 1, NULL, '2026-12-08 13:14:18', '2026-12-08 13:14:18', NULL, 'STU-1001'),
(4, 'Karim Hasan', 'karim.staff@campuscare.test', NULL, '$2y$12$D.2LDQz3sm3hTYroZbTI7OdbBSMQH302ZhUGIULjvbkPwFfx2jFHm', 'staff', 1, NULL, '2026-12-08 13:37:08', '2026-12-08 13:38:17', '01711000222', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `complaints_complaint_code_unique` (`complaint_code`),
  ADD KEY `complaints_student_id_foreign` (`student_id`),
  ADD KEY `complaints_category_id_foreign` (`category_id`),
  ADD KEY `complaints_status_created_at_index` (`status`,`created_at`),
  ADD KEY `complaints_assigned_to_status_index` (`assigned_to`,`status`);

--
-- Indexes for table `complaint_status_histories`
--
ALTER TABLE `complaint_status_histories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `complaint_status_histories_changed_by_foreign` (`changed_by`),
  ADD KEY `complaint_status_histories_complaint_id_created_at_index` (`complaint_id`,`created_at`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `feedback_complaint_id_unique` (`complaint_id`),
  ADD KEY `feedback_student_id_foreign` (`student_id`);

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
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_student_id_unique` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `complaint_status_histories`
--
ALTER TABLE `complaint_status_histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_assigned_to_foreign` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `complaints_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `complaints_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaint_status_histories`
--
ALTER TABLE `complaint_status_histories`
  ADD CONSTRAINT `complaint_status_histories_changed_by_foreign` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `complaint_status_histories_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
