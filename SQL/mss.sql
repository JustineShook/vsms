-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 23, 2026 at 04:44 AM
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
-- Database: `internship_portal`
--
CREATE DATABASE IF NOT EXISTS `internship_portal` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `internship_portal`;

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_type` enum('Student','Company','Admin') NOT NULL,
  `user_id` int(11) NOT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_type`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 'Student', 0, 'Failed Login', 'Failed login attempt for SCC: SCC-11-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:07:35'),
(2, 'Student', 0, 'Failed Login', 'Failed login attempt for SCC: SCC-11-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:07:57'),
(3, 'Student', 0, 'Failed Login', 'Failed login attempt for SCC: SCC-11-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:08:01'),
(4, 'Admin', 1, 'Login', 'Admin logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:18:26'),
(5, 'Student', 1, 'Login', 'Student logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:20:10'),
(6, 'Student', 1, 'Logout', 'Student logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:29:08'),
(7, 'Admin', 1, 'Login', 'Admin logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:29:31'),
(8, 'Admin', 1, 'Added Student', 'Added student: SCC-11-0005', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:30:20'),
(9, 'Admin', 1, 'Logout', 'Admin logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:31:57'),
(10, 'Student', 1, 'Login', 'Student logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:34:20'),
(11, 'Student', 1, 'Profile Completed', 'Student completed profile setup', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:55:39'),
(12, 'Student', 1, 'Logout', 'Student logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:56:33'),
(13, 'Admin', 1, 'Login', 'Admin logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 04:57:23'),
(14, 'Admin', 1, 'Suspend Company', 'Suspended company ID: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 06:07:54'),
(15, 'Admin', 1, 'Activate Company', 'Activated company ID: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 06:07:58'),
(16, 'Admin', 1, 'Delete Company', 'Deleted company ID: 1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 06:08:15'),
(17, 'Admin', 1, 'Logout', 'Admin logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 06:20:58'),
(18, 'Student', 0, 'Failed Login', 'Failed login attempt for SCC: SCC-11-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 06:21:14'),
(19, 'Student', 1, 'Login', 'Student logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 06:21:19'),
(20, 'Student', 1, 'Logout', 'Student logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 06:21:55'),
(21, 'Company', 0, 'Failed Login', 'Failed login attempt for email: violoncompany@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 06:24:55'),
(22, 'Company', 2, 'Registration', 'Company registered: BURGER', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:25:57'),
(23, 'Admin', 1, 'Login', 'Admin logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:26:42'),
(24, 'Admin', 1, 'Verify Company', 'Verified company ID: 2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:26:47'),
(25, 'Admin', 1, 'Logout', 'Admin logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:26:49'),
(26, 'Company', 2, 'Login', 'Company logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:27:00'),
(27, 'Company', 2, 'Posted Internship', 'Posted internship: Software Dev', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:28:48'),
(28, 'Company', 2, 'Logout', 'Company logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:29:24'),
(29, 'Student', 0, 'Failed Login', 'Failed login attempt for SCC: SCC-11-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:29:34'),
(30, 'Student', 0, 'Failed Login', 'Failed login attempt for SCC: SCC-11-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:29:45'),
(31, 'Student', 0, 'Failed Login', 'Failed login attempt for SCC: SCC-11-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:29:56'),
(32, 'Student', 1, 'Login', 'Student logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:30:28'),
(33, 'Student', 1, 'Applied', 'Applied for internship: Software Dev', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:30:55'),
(34, 'Student', 1, 'Logout', 'Student logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:32:56'),
(35, 'Company', 3, 'Registration', 'Company registered: FIshing', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:35:04'),
(36, 'Company', 3, 'Login', 'Company logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:35:26'),
(37, 'Company', 3, 'Logout', 'Company logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:36:05'),
(38, 'Company', 2, 'Login', 'Company logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:36:15'),
(39, 'Company', 2, 'Logout', 'Company logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 07:43:05'),
(40, 'Company', 3, 'Login', 'Company logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:07:50'),
(41, 'Company', 3, 'Logout', 'Company logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:07:59'),
(42, 'Company', 2, 'Login', 'Company logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:08:17'),
(43, 'Company', 2, 'Logout', 'Company logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:10:01'),
(44, 'Student', 1, 'Login', 'Student logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:10:15'),
(45, 'Student', 1, 'Logout', 'Student logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:10:34'),
(46, 'Company', 2, 'Login', 'Company logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:10:44'),
(47, 'Company', 2, 'Logout', 'Company logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:11:33'),
(48, 'Student', 1, 'Login', 'Student logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:11:47'),
(49, 'Student', 1, 'Logout', 'Student logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:31:20'),
(50, 'Company', 3, 'Login', 'Company logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:31:32'),
(51, 'Company', 3, 'Login Blocked', 'Login attempted on pending account', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:31:32'),
(52, 'Company', 2, 'Login', 'Company logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:31:49'),
(53, 'Company', 2, 'Logout', 'Company logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', '2025-11-13 08:34:22'),
(54, 'Student', 1, 'Login', 'Student logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-13 13:18:52'),
(55, 'Company', 0, 'Failed Login', 'Failed login attempt for email: violoncompany@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-13 13:21:25'),
(56, 'Company', 2, 'Login', 'Company logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-13 13:21:42'),
(57, 'Admin', 1, 'Login', 'Admin logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-13 13:25:30'),
(58, 'Admin', 1, 'Logout', 'Admin logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-13 13:25:41'),
(59, 'Student', 0, 'Failed Login', 'Failed login attempt for SCC: SCC-11-0005', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-13 13:27:30'),
(60, 'Student', 0, 'Failed Login', 'Failed login attempt for SCC: SCC-11-0005', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-13 13:27:38'),
(61, 'Company', 2, 'Login', 'Company logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-13 13:30:04'),
(62, 'Admin', 1, 'Login', 'Admin logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-13 13:31:38'),
(63, 'Admin', 1, 'Added Student', 'Added student: SCC-11-0007', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', '2025-11-13 13:48:04');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('Super Admin','Admin','Moderator') DEFAULT 'Admin',
  `permissions` text DEFAULT NULL COMMENT 'JSON array of permissions',
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `full_name`, `role`, `permissions`, `status`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'admin', 'admin@internship.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'Super Admin', NULL, 'Active', '2025-11-12 21:21:56', '2025-11-12 21:21:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `internship_id` int(11) NOT NULL,
  `cover_letter` text DEFAULT NULL,
  `resume_path` varchar(255) DEFAULT NULL COMMENT 'Can override student default resume',
  `additional_documents` text DEFAULT NULL COMMENT 'JSON array of document paths',
  `status` enum('Pending','Reviewed','Shortlisted','Accepted','Rejected','Withdrawn') DEFAULT 'Pending',
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `reviewed_by` int(11) DEFAULT NULL COMMENT 'Company user who reviewed',
  `company_notes` text DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL,
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `student_id`, `internship_id`, `cover_letter`, `resume_path`, `additional_documents`, `status`, `reviewed_at`, `reviewed_by`, `company_notes`, `rejection_reason`, `applied_at`, `updated_at`) VALUES
(1, 1, 1, 'Hi i really want  to apply', 'uploads/resumes/691564cb37300_1763009739.pdf', NULL, 'Pending', NULL, NULL, NULL, NULL, '2025-11-13 07:30:55', '2025-11-13 07:30:55');

--
-- Triggers `applications`
--
DELIMITER $$
CREATE TRIGGER `after_application_accepted` AFTER UPDATE ON `applications` FOR EACH ROW BEGIN
    IF NEW.status = 'Accepted' AND OLD.status != 'Accepted' THEN
        UPDATE internships 
        SET slots_filled = slots_filled + 1
        WHERE id = NEW.internship_id;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `after_application_insert` AFTER INSERT ON `applications` FOR EACH ROW BEGIN
    UPDATE internships 
    SET applications_count = applications_count + 1
    WHERE id = NEW.internship_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `company_size` enum('1-10','11-50','51-200','201-500','500+') DEFAULT NULL,
  `description` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `status` enum('Pending','Active','Suspended','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `company_name`, `email`, `password`, `industry`, `company_size`, `description`, `website`, `location`, `logo_path`, `contact_person`, `contact_phone`, `is_verified`, `status`, `created_at`, `updated_at`, `last_login`) VALUES
(2, 'BURGER', 'violoncompany@gmail.com', '$2y$10$1dxVJpAIA3Ylcm1dwtPP9uzBXqovW1WNANmvnoA7cTKRzk7QzgkbC', 'Marketing', NULL, NULL, NULL, 'Minglanilla, Cebu', NULL, 'steven', '09081636690', 1, 'Active', '2025-11-13 00:25:57', '2025-11-13 07:26:47', NULL),
(3, 'FIshing', 'companyviolon@gmail.com', '$2y$10$qcwITftYcugIywsV0ECq1u1N.tOMZjQ9ogyegUN4fJisQDorQsaPG', 'Other', NULL, NULL, NULL, 'Minglanilla, Cebu', NULL, 'steven', '09081636690', 0, 'Pending', '2025-11-13 00:35:04', '2025-11-13 07:35:04', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `internships`
--

CREATE TABLE `internships` (
  `id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `requirements` text NOT NULL,
  `responsibilities` text DEFAULT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `job_type` enum('Full-time','Part-time','Remote','Hybrid') DEFAULT 'Full-time',
  `duration` varchar(50) DEFAULT NULL COMMENT 'e.g., 3 months, 6 months',
  `slots` int(11) DEFAULT 1,
  `slots_filled` int(11) DEFAULT 0,
  `salary_range` varchar(100) DEFAULT NULL COMMENT 'e.g., $500-$1000/month',
  `allowance` varchar(100) DEFAULT NULL,
  `benefits` text DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `work_schedule` varchar(100) DEFAULT NULL,
  `application_deadline` date DEFAULT NULL,
  `status` enum('Open','Closed','Draft') DEFAULT 'Open',
  `views` int(11) DEFAULT 0,
  `applications_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `posted_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `internships`
--

INSERT INTO `internships` (`id`, `company_id`, `title`, `description`, `requirements`, `responsibilities`, `industry`, `job_type`, `duration`, `slots`, `slots_filled`, `salary_range`, `allowance`, `benefits`, `location`, `work_schedule`, `application_deadline`, `status`, `views`, `applications_count`, `created_at`, `updated_at`, `posted_date`) VALUES
(1, 2, 'Software Dev', 'OHAHAH', 'OH YEAH', 'UHM', 'Marketing', 'Hybrid', '3 months', 2, 0, 'idj', 'sss', 'aasd', 'Minglanilla, Cebu', 'Mond fri to Sat', '2025-11-28', 'Open', 0, 2, '2025-11-13 07:28:48', '2025-11-13 07:30:55', '2025-11-13');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `recipient_type` enum('Student','Company') NOT NULL,
  `recipient_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('Application','Status Update','New Internship','System','Other') DEFAULT 'System',
  `reference_type` varchar(50) DEFAULT NULL COMMENT 'e.g., application, internship',
  `reference_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `recipient_type`, `recipient_id`, `title`, `message`, `type`, `reference_type`, `reference_id`, `is_read`, `read_at`, `created_at`) VALUES
(1, 'Student', 1, 'Profile Completed!', 'Welcome to the Internship Portal! You can now browse and apply for internship opportunities.', 'System', NULL, NULL, 0, NULL, '2025-11-13 04:55:39'),
(2, '', 1, 'New Company Registration', 'New company \'BURGER\' has registered and is pending approval.', '', 'Company', 2, 0, NULL, '2025-11-13 07:25:57'),
(3, 'Company', 2, 'New Application Received', 'A student has applied for your internship: Software Dev', 'Application', 'application', 1, 0, NULL, '2025-11-13 07:30:55'),
(4, '', 1, 'New Company Registration', 'New company \'FIshing\' has registered and is pending approval.', '', 'Company', 3, 0, NULL, '2025-11-13 07:35:04');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `scc_number` varchar(20) NOT NULL COMMENT 'Student ID format: SCC-11-0000',
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `year_level` int(11) DEFAULT NULL,
  `gpa` decimal(3,2) DEFAULT NULL,
  `skills` text DEFAULT NULL COMMENT 'JSON array of skills',
  `resume_path` varchar(255) DEFAULT NULL,
  `is_first_login` tinyint(1) DEFAULT 1,
  `profile_completed` tinyint(1) DEFAULT 0,
  `status` enum('Active','Inactive','Suspended') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `scc_number`, `password`, `first_name`, `last_name`, `email`, `phone`, `date_of_birth`, `gender`, `address`, `course`, `year_level`, `gpa`, `skills`, `resume_path`, `is_first_login`, `profile_completed`, `status`, `created_at`, `updated_at`, `last_login`) VALUES
(1, 'SCC-11-0001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Marc', 'Javeluna', 'marcstevenv@gmail.com', '09081636690', '2002-03-21', 'Male', 'asads', 'adsads', 3, NULL, 'dsaads', 'uploads/resumes/691564cb37300_1763009739.pdf', 0, 1, 'Active', '2025-11-12 21:21:56', '2025-11-13 04:55:39', NULL),
(2, 'SCC-11-0002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 'Active', '2025-11-12 21:21:56', '2025-11-12 21:21:56', NULL),
(3, 'SCC-11-0003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 'Active', '2025-11-12 21:21:56', '2025-11-12 21:21:56', NULL),
(4, 'SCC-11-0005', '$2y$10$XR2dDjWdsi.LGw9JTbx.0..V1QIYO0kk8T4z0NKq4J6MnRsNMAe8K', NULL, 'Javeluna', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 'Active', '2025-11-13 04:30:20', '2025-11-13 04:30:20', NULL),
(5, 'SCC-11-0007', '$2y$10$jRdUUgH.VUD7AYSTHE/6J.STG2nYkp3yRxCNRZpJBjNEDSA.2WoEW', NULL, 'Libios', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0, 'Active', '2025-11-13 13:48:04', '2025-11-13 13:48:04', NULL);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_active_internships`
-- (See below for the actual view)
--
CREATE TABLE `v_active_internships` (
`id` int(11)
,`company_id` int(11)
,`title` varchar(255)
,`description` text
,`requirements` text
,`responsibilities` text
,`industry` varchar(100)
,`job_type` enum('Full-time','Part-time','Remote','Hybrid')
,`duration` varchar(50)
,`slots` int(11)
,`slots_filled` int(11)
,`salary_range` varchar(100)
,`allowance` varchar(100)
,`benefits` text
,`location` varchar(255)
,`work_schedule` varchar(100)
,`application_deadline` date
,`status` enum('Open','Closed','Draft')
,`views` int(11)
,`applications_count` int(11)
,`created_at` timestamp
,`updated_at` timestamp
,`posted_date` date
,`company_name` varchar(255)
,`logo_path` varchar(255)
,`company_location` varchar(255)
,`available_slots` bigint(12)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_student_applications`
-- (See below for the actual view)
--
CREATE TABLE `v_student_applications` (
`id` int(11)
,`student_id` int(11)
,`internship_id` int(11)
,`cover_letter` text
,`resume_path` varchar(255)
,`additional_documents` text
,`status` enum('Pending','Reviewed','Shortlisted','Accepted','Rejected','Withdrawn')
,`reviewed_at` timestamp
,`reviewed_by` int(11)
,`company_notes` text
,`rejection_reason` text
,`applied_at` timestamp
,`updated_at` timestamp
,`scc_number` varchar(20)
,`student_first_name` varchar(100)
,`student_last_name` varchar(100)
,`student_email` varchar(255)
,`student_phone` varchar(20)
,`internship_title` varchar(255)
,`company_id` int(11)
,`company_name` varchar(255)
,`company_email` varchar(255)
);

-- --------------------------------------------------------

--
-- Structure for view `v_active_internships`
--
DROP TABLE IF EXISTS `v_active_internships`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_active_internships`  AS SELECT `i`.`id` AS `id`, `i`.`company_id` AS `company_id`, `i`.`title` AS `title`, `i`.`description` AS `description`, `i`.`requirements` AS `requirements`, `i`.`responsibilities` AS `responsibilities`, `i`.`industry` AS `industry`, `i`.`job_type` AS `job_type`, `i`.`duration` AS `duration`, `i`.`slots` AS `slots`, `i`.`slots_filled` AS `slots_filled`, `i`.`salary_range` AS `salary_range`, `i`.`allowance` AS `allowance`, `i`.`benefits` AS `benefits`, `i`.`location` AS `location`, `i`.`work_schedule` AS `work_schedule`, `i`.`application_deadline` AS `application_deadline`, `i`.`status` AS `status`, `i`.`views` AS `views`, `i`.`applications_count` AS `applications_count`, `i`.`created_at` AS `created_at`, `i`.`updated_at` AS `updated_at`, `i`.`posted_date` AS `posted_date`, `c`.`company_name` AS `company_name`, `c`.`logo_path` AS `logo_path`, `c`.`location` AS `company_location`, `i`.`slots`- `i`.`slots_filled` AS `available_slots` FROM (`internships` `i` join `companies` `c` on(`i`.`company_id` = `c`.`id`)) WHERE `i`.`status` = 'Open' AND (`i`.`application_deadline` is null OR `i`.`application_deadline` >= curdate()) AND `c`.`status` = 'Active' ;

-- --------------------------------------------------------

--
-- Structure for view `v_student_applications`
--
DROP TABLE IF EXISTS `v_student_applications`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_student_applications`  AS SELECT `a`.`id` AS `id`, `a`.`student_id` AS `student_id`, `a`.`internship_id` AS `internship_id`, `a`.`cover_letter` AS `cover_letter`, `a`.`resume_path` AS `resume_path`, `a`.`additional_documents` AS `additional_documents`, `a`.`status` AS `status`, `a`.`reviewed_at` AS `reviewed_at`, `a`.`reviewed_by` AS `reviewed_by`, `a`.`company_notes` AS `company_notes`, `a`.`rejection_reason` AS `rejection_reason`, `a`.`applied_at` AS `applied_at`, `a`.`updated_at` AS `updated_at`, `s`.`scc_number` AS `scc_number`, `s`.`first_name` AS `student_first_name`, `s`.`last_name` AS `student_last_name`, `s`.`email` AS `student_email`, `s`.`phone` AS `student_phone`, `i`.`title` AS `internship_title`, `i`.`company_id` AS `company_id`, `c`.`company_name` AS `company_name`, `c`.`email` AS `company_email` FROM (((`applications` `a` join `students` `s` on(`a`.`student_id` = `s`.`id`)) join `internships` `i` on(`a`.`internship_id` = `i`.`id`)) join `companies` `c` on(`i`.`company_id` = `c`.`id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_type`,`user_id`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_email` (`email`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_application` (`student_id`,`internship_id`),
  ADD KEY `idx_student` (`student_id`),
  ADD KEY `idx_internship` (`internship_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_applied_date` (`applied_at`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_verified` (`is_verified`);

--
-- Indexes for table `internships`
--
ALTER TABLE `internships`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_company` (`company_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_posted_date` (`posted_date`),
  ADD KEY `idx_deadline` (`application_deadline`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_recipient` (`recipient_type`,`recipient_id`),
  ADD KEY `idx_read` (`is_read`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `scc_number` (`scc_number`),
  ADD KEY `idx_scc_number` (`scc_number`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `internships`
--
ALTER TABLE `internships`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`internship_id`) REFERENCES `internships` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `internships`
--
ALTER TABLE `internships`
  ADD CONSTRAINT `internships_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`) ON DELETE CASCADE;
--
-- Database: `mechanic_service_system`
--
CREATE DATABASE IF NOT EXISTS `mechanic_service_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mechanic_service_system`;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `failed_attempts` int(11) DEFAULT 0,
  `last_failed_attempt` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `name`, `email`, `password`, `failed_attempts`, `last_failed_attempt`, `last_login`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'shok123', 'shane libios', 'justineshook123@gmail.com', '$2y$12$Ibf1xvO5jk0L4wJu4.L5ge3qa7zXdzrV1fHNwrgu3XMQs6bsmqNn.', 1, '2026-02-02 18:45:26', '2026-02-02 17:43:15', 1, '2026-02-02 09:42:53', '2026-02-02 10:45:26'),
(2, 'marivic', 'libios', 'libiosshane123@gmail.com', '$2y$12$01BTMJ4R.Wm/w48Gk4fIyOTkkqpuQx/5stxbXPoaMJLwvZiZxZsP6', 0, NULL, '2026-02-03 20:20:50', 1, '2026-02-02 10:46:46', '2026-02-03 12:20:50');

-- --------------------------------------------------------

--
-- Table structure for table `admin_login_logs`
--

CREATE TABLE `admin_login_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `status` enum('success','failed','registered') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_login_logs`
--

INSERT INTO `admin_login_logs` (`id`, `admin_id`, `ip_address`, `user_agent`, `status`, `created_at`) VALUES
(1, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'registered', '2026-02-02 09:42:53'),
(2, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'success', '2026-02-02 09:43:15'),
(3, 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'failed', '2026-02-02 10:45:26'),
(4, 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'registered', '2026-02-02 10:46:46'),
(5, 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'success', '2026-02-02 10:46:59'),
(6, 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'success', '2026-02-03 10:22:36'),
(7, 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'success', '2026-02-03 12:20:50');

-- --------------------------------------------------------

--
-- Table structure for table `mechanics`
--

CREATE TABLE `mechanics` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `skills` varchar(255) DEFAULT NULL,
  `rating` decimal(3,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mechanics`
--

INSERT INTO `mechanics` (`id`, `user_id`, `phone`, `address`, `experience_years`, `skills`, `rating`) VALUES
(1, 3, '09224238091', 'Sitio Long Dream, Bulacao', 5, 'maymoayo', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `mechanic_reviews`
--

CREATE TABLE `mechanic_reviews` (
  `id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `service_request_id` int(11) NOT NULL,
  `rating` tinyint(1) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `service_request_id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `service_request_id`, `mechanic_id`, `customer_id`, `rating`, `comment`, `created_at`) VALUES
(1, 48, 2, 1, 3, 'tankyou bro you \r\n', '2026-02-04 05:15:29'),
(2, 52, 3, 1, 3, 'ok ra sya', '2026-02-04 05:20:59'),
(3, 53, 3, 1, 5, 'recommended ni sya ayy!!!', '2026-02-04 05:22:35'),
(4, 54, 2, 1, 2, 'wayklaro dali2an kayu\r\n', '2026-02-04 05:32:07'),
(5, 57, 2, 1, 5, 'i like your work!!', '2026-02-04 08:29:47'),
(6, 56, 3, 1, 5, 'sdasd', '2026-02-04 08:52:33'),
(7, 58, 3, 1, 1, 'mechanic idiot\r\n', '2026-02-04 11:29:33');

-- --------------------------------------------------------

--
-- Table structure for table `service_requests`
--

CREATE TABLE `service_requests` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `mechanic_id` int(11) DEFAULT NULL,
  `vehicle_details` varchar(255) NOT NULL,
  `service_type` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('pending','in_progress','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `booking_type` enum('regular','emergency') NOT NULL DEFAULT 'regular',
  `scheduled_date` date DEFAULT NULL,
  `scheduled_time` time DEFAULT NULL,
  `is_urgent` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_requests`
--

INSERT INTO `service_requests` (`id`, `customer_id`, `mechanic_id`, `vehicle_details`, `service_type`, `description`, `status`, `created_at`, `booking_type`, `scheduled_date`, `scheduled_time`, `is_urgent`) VALUES
(1, 1, 2, 'Toyota corola', 'Engine Check', 'magtingug2 sya nya wala ko kabaw asa ang problem', 'completed', '2026-02-02 10:41:40', 'regular', NULL, NULL, 0),
(22, 1, NULL, 'toyota corola', 'Engine Check', 'naguba', 'cancelled', '2026-02-03 16:32:03', 'emergency', '0000-00-00', '00:00:00', 1),
(40, 1, 2, 'ads', 'Engine Check', 'dasdasd', 'cancelled', '2026-02-04 01:47:00', 'regular', '2026-02-06', '13:47:00', 0),
(41, 1, 2, 'asdasd', 'Engine Check', 'adasd', 'completed', '2026-02-04 01:48:55', 'emergency', '0000-00-00', '00:00:00', 1),
(42, 1, 2, 'asdasd', 'Oil Change', 'asdsad', 'completed', '2026-02-04 01:57:27', 'regular', '2026-02-05', '21:58:00', 0),
(43, 1, 3, 'NMAX', 'Engine Check', 'sadsad', 'completed', '2026-02-04 01:58:44', 'emergency', '0000-00-00', '00:00:00', 1),
(44, 1, 3, 'NMAX', 'Battery Replacement', 'wqwddsss', 'cancelled', '2026-02-04 02:29:05', 'regular', '2026-02-14', '22:29:00', 0),
(45, 1, 2, 'toyota corola', 'Engine Check', 'dasdasdadaw', 'completed', '2026-02-04 02:48:48', 'emergency', '0000-00-00', '00:00:00', 1),
(46, 1, NULL, 'asdasd', 'Engine Check', 'dasdsa', 'cancelled', '2026-02-04 03:13:46', 'emergency', '0000-00-00', '00:00:00', 1),
(47, 1, NULL, 'asd', 'Engine Check', 'ssda', 'cancelled', '2026-02-04 03:56:48', 'emergency', '0000-00-00', '00:00:00', 1),
(48, 1, 2, 'asdasd', 'Engine Check', 'sadaadww', 'completed', '2026-02-04 04:47:03', 'emergency', '0000-00-00', '00:00:00', 1),
(49, 1, 3, 'toyota corola', 'Battery Replacement', 'dasss', 'cancelled', '2026-02-04 04:49:26', 'regular', '2026-02-12', '14:49:00', 0),
(50, 1, 3, 'asdasd', 'Engine Check', 'ssfdddd', 'cancelled', '2026-02-04 04:52:08', 'emergency', '0000-00-00', '00:00:00', 1),
(51, 1, 3, 'sdsad', 'Engine Check', 'ambot ngano', 'cancelled', '2026-02-04 05:18:32', 'emergency', '0000-00-00', '00:00:00', 1),
(52, 1, 3, 'ssds', 'Engine Check', 'asdasd', 'completed', '2026-02-04 05:19:45', 'emergency', '0000-00-00', '00:00:00', 1),
(53, 1, 3, 'sdasd', 'Engine Check', 'ambot', 'completed', '2026-02-04 05:21:43', 'emergency', '0000-00-00', '00:00:00', 1),
(54, 1, 2, 'toyota corola', 'Oil Change', 'chins oyl ra boss', 'completed', '2026-02-04 05:24:10', 'regular', '2026-02-19', '13:25:00', 0),
(55, 1, NULL, 'sads', 'Engine Check', 'dasd', 'cancelled', '2026-02-04 07:32:37', 'emergency', '0000-00-00', '00:00:00', 1),
(56, 1, 3, 'NMAX', 'Engine Check', 'i dont know', 'completed', '2026-02-04 08:22:24', 'regular', '2026-02-19', '16:22:00', 0),
(57, 1, 2, 'toyota corola', 'Battery Replacement', 'fad', 'completed', '2026-02-04 08:24:50', 'emergency', '0000-00-00', '00:00:00', 1),
(58, 1, 3, 'NMAX', 'Oil Change', 'kuan nibuto', 'completed', '2026-02-04 11:27:30', 'emergency', '0000-00-00', '00:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role` enum('customer','mechanic') NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'customer', 'maykopisot', 'shok@gmail.com', '$2y$10$PfWLATQmQri.nB5lJB9an.ZWmM8QV/1uqsjbArsIMDLEm9gMzVvFC', '2026-02-02 10:21:37'),
(2, 'mechanic', 'sholok', 'sholok@gmail.com', '$2y$10$hX5nyxBiJ4ZvrldPEw2Nnun2V2CJFT/oWsKm27n1hZgAqr1YGO9yG', '2026-02-02 10:25:32'),
(3, 'mechanic', 'justene lou', 'shok123@gmail.com', '$2y$10$dK7rQI34wblB70TYuXELy..m2l3AAyTdqqLiqixWEH7RDaQVpQUj6', '2026-02-04 02:27:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_login_logs`
--
ALTER TABLE `admin_login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_admin_id` (`admin_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `mechanics`
--
ALTER TABLE `mechanics`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `mechanic_reviews`
--
ALTER TABLE `mechanic_reviews`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_request_id` (`service_request_id`),
  ADD KEY `mechanic_id` (`mechanic_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `mechanic_id` (`mechanic_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `admin_login_logs`
--
ALTER TABLE `admin_login_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `mechanics`
--
ALTER TABLE `mechanics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mechanic_reviews`
--
ALTER TABLE `mechanic_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_login_logs`
--
ALTER TABLE `admin_login_logs`
  ADD CONSTRAINT `admin_login_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mechanics`
--
ALTER TABLE `mechanics`
  ADD CONSTRAINT `mechanics_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`service_request_id`) REFERENCES `service_requests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`mechanic_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `ratings_ibfk_3` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD CONSTRAINT `service_requests_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `service_requests_ibfk_2` FOREIGN KEY (`mechanic_id`) REFERENCES `users` (`id`);
--
-- Database: `mss`
--
CREATE DATABASE IF NOT EXISTS `mss` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `mss`;

-- --------------------------------------------------------

--
-- Table structure for table `admin_logs`
--

CREATE TABLE `admin_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `action` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `complaint_text` text NOT NULL,
  `status` enum('pending','reviewing','resolved','rejected') DEFAULT 'pending',
  `admin_response` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `resolved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `user_id`, `full_name`, `phone`, `address`, `profile_photo`, `created_at`, `latitude`, `longitude`) VALUES
(1, 1, 'Justene Lou P. Libios', '09224238091', 'Sitio Long Dream, Bulacao', 'uploads/profile_photos/1770786454_09bffc47567bf9c5cf35908515331e6a.jpg', '2026-02-11 03:39:07', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customer_emergency_requests`
--

CREATE TABLE `customer_emergency_requests` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `assigned_mechanic_id` int(11) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `issue_description` text DEFAULT NULL,
  `service_type` enum('on-site','towing') NOT NULL DEFAULT 'on-site',
  `status` enum('pending','assigned','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `vehicle_id` int(11) DEFAULT NULL,
  `estimated_cost` decimal(10,2) DEFAULT NULL,
  `service_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_emergency_requests`
--

INSERT INTO `customer_emergency_requests` (`id`, `customer_id`, `assigned_mechanic_id`, `latitude`, `longitude`, `issue_description`, `service_type`, `status`, `created_at`, `vehicle_id`, `estimated_cost`, `service_name`) VALUES
(35, 1, 2, 10.27032100, 123.84542200, 'buga tunga sa dalan', 'on-site', 'assigned', '2026-03-06 06:00:03', NULL, NULL, NULL),
(36, 1, 2, 10.27115600, 123.84634500, 'buto ang ligid', 'on-site', 'assigned', '2026-03-08 10:44:21', NULL, NULL, NULL),
(37, 1, 2, 10.26911900, 123.84460700, 'Overheat', 'on-site', 'assigned', '2026-03-11 00:36:13', NULL, NULL, NULL),
(38, 1, 2, 10.27000000, 123.84000000, 'sadasdasd', 'on-site', 'assigned', '2026-03-15 10:10:30', NULL, NULL, NULL),
(39, 1, NULL, 10.27000000, 123.84000000, 'saba ang makina', 'on-site', 'pending', '2026-04-06 11:28:14', NULL, NULL, NULL),
(40, 1, NULL, 10.27000000, 123.84000000, 'sdsa', 'on-site', 'pending', '2026-04-21 02:57:40', NULL, NULL, NULL),
(41, 1, NULL, 10.27000000, 123.84000000, 'dasd', 'on-site', 'pending', '2026-04-23 01:44:27', 10, 150.00, 'Chain Adjustment');

-- --------------------------------------------------------

--
-- Table structure for table `customer_vehicles`
--

CREATE TABLE `customer_vehicles` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `vehicle_type` varchar(50) DEFAULT NULL,
  `brand` varchar(50) DEFAULT NULL,
  `model` varchar(50) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `plate_number` varchar(30) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_vehicles`
--

INSERT INTO `customer_vehicles` (`id`, `customer_id`, `vehicle_type`, `brand`, `model`, `year`, `plate_number`, `created_at`) VALUES
(8, 1, 'TRUCK', 'ISUZU', 'ELF', 0, 'GDN 9058', '2026-02-17 02:15:35'),
(10, 1, 'MOTORCYCLE', 'BMW', 'S1000rr', NULL, 'GMA 7777', '2026-03-06 05:22:22');

-- --------------------------------------------------------

--
-- Table structure for table `mechanics`
--

CREATE TABLE `mechanics` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `workshop_name` varchar(100) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `availability` enum('online','offline') DEFAULT 'offline',
  `verified` enum('yes','no') DEFAULT 'no',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mechanics`
--

INSERT INTO `mechanics` (`id`, `user_id`, `full_name`, `profile_photo`, `phone`, `workshop_name`, `experience_years`, `availability`, `verified`, `created_at`, `latitude`, `longitude`) VALUES
(1, 2, 'Ivan Villarino', NULL, '09278635731', 'VCS', 5, 'offline', 'yes', '2026-02-11 03:41:40', NULL, NULL),
(2, 3, 'Ivan B. Villarino', 'uploads/profile_photos/1772766017_57575308_295010658059030_914434361640615936_n.jpg', '09278635731', 'VCS', 6, 'online', 'yes', '2026-02-11 03:43:17', 10.27000000, 123.84000000);

-- --------------------------------------------------------

--
-- Table structure for table `mechanic_documents`
--

CREATE TABLE `mechanic_documents` (
  `id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `document_type` varchar(100) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mechanic_documents`
--

INSERT INTO `mechanic_documents` (`id`, `mechanic_id`, `document_type`, `file_path`, `uploaded_at`) VALUES
(1, 1, 'E1-Personal-Record.pdf', 'C:\\xampp\\htdocs\\VSMS\\auth/../uploads/mechanic_docs/1770781300_E1-Personal-Record.pdf', '2026-02-11 03:41:40'),
(2, 2, 'Circuit Breakers LAuri.pdf 12.pdf', 'C:\\xampp\\htdocs\\VSMS\\auth/../uploads/mechanic_docs/1770781397_Circuit Breakers LAuri.pdf 12.pdf', '2026-02-11 03:43:17');

-- --------------------------------------------------------

--
-- Table structure for table `mechanic_earnings`
--

CREATE TABLE `mechanic_earnings` (
  `id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `commission` decimal(10,2) DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mechanic_specialties`
--

CREATE TABLE `mechanic_specialties` (
  `id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `specialty_name` varchar(100) DEFAULT NULL,
  `type` enum('service','vehicle') DEFAULT 'service'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mechanic_specialties`
--

INSERT INTO `mechanic_specialties` (`id`, `mechanic_id`, `specialty_name`, `type`) VALUES
(1, 1, 'Engine Repair', 'service'),
(2, 1, 'Oil Change', 'service'),
(3, 1, 'Tire Service', 'service'),
(17, 2, 'Oil Change', 'service'),
(18, 2, 'Engine Repair', 'service'),
(19, 2, 'Tire Service', 'service'),
(20, 2, 'Brake Repair', 'service'),
(21, 2, 'Suspension Repair', 'service'),
(22, 2, 'Transmission Repair', 'service'),
(23, 2, 'Air Conditioning Repair', 'service'),
(24, 2, 'Chain Adjustment', 'service');

-- --------------------------------------------------------

--
-- Table structure for table `mechanic_vehicle_specialties`
--

CREATE TABLE `mechanic_vehicle_specialties` (
  `id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `vehicle_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mechanic_vehicle_specialties`
--

INSERT INTO `mechanic_vehicle_specialties` (`id`, `mechanic_id`, `vehicle_type`) VALUES
(1, 1, 'CAR'),
(2, 1, 'TRUCK'),
(9, 2, 'CAR'),
(10, 2, 'MOTORCYCLE');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `type` varchar(50) DEFAULT 'general'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`, `type`) VALUES
(33, 3, 'New service booking request received for Oil Change', 1, '2026-02-13 03:42:03', 'general'),
(34, 3, 'New service booking request received for General Maintenance', 1, '2026-02-17 02:04:29', 'general'),
(35, 1, 'Welcome! Your account is now active.', 1, '2026-02-17 02:42:14', 'general'),
(36, 1, 'You have a new service update.', 1, '2026-02-17 02:42:14', 'general'),
(37, 1, 'Your booking has been confirmed.', 1, '2026-02-17 02:42:14', 'general'),
(38, 1, 'You added a new vehicle: ISUZU FORWARD (GAM 8080).', 1, '2026-02-18 03:05:58', 'general'),
(39, 1, 'You removed vehicle: ISUZU FORWARD (GAM 8080).', 1, '2026-02-18 03:11:50', 'general'),
(40, 1, 'Your mechanic Ivan B. Villarino is on the way.', 1, '2026-02-18 03:42:07', 'service'),
(41, 1, 'Your mechanic Ivan B. Villarino has arrived at your location.', 1, '2026-02-18 03:42:21', 'service'),
(42, 1, 'Your service with Ivan B. Villarino has started.', 1, '2026-02-18 03:42:40', 'service'),
(43, 1, 'Your service with Ivan B. Villarino has been completed.', 1, '2026-02-18 03:42:56', 'service'),
(44, 1, 'Your emergency request has been accepted by Ivan B. Villarino.', 1, '2026-02-18 04:22:36', 'service'),
(45, 1, 'Your mechanic Ivan B. Villarino is on the way.', 1, '2026-02-18 04:22:50', 'service'),
(46, 1, 'Your mechanic Ivan B. Villarino has arrived at your location.', 1, '2026-02-18 04:23:04', 'service'),
(47, 1, 'Your service with Ivan B. Villarino has started.', 1, '2026-02-18 04:23:07', 'service'),
(48, 1, 'Your service with Ivan B. Villarino has been completed.', 1, '2026-02-18 04:23:10', 'service'),
(49, 3, 'New service booking request received for Oil Change', 1, '2026-02-18 04:24:16', 'general'),
(50, 1, 'Your booking has been accepted by Ivan B. Villarino.', 1, '2026-02-18 04:24:39', 'service'),
(51, 1, 'Your mechanic Ivan B. Villarino is on the way.', 1, '2026-02-18 04:25:19', 'service'),
(52, 1, 'Your mechanic Ivan B. Villarino has arrived at your location.', 1, '2026-02-18 04:25:22', 'service'),
(53, 1, 'Your service with Ivan B. Villarino has started.', 1, '2026-02-18 04:25:27', 'service'),
(54, 1, 'Your service with Ivan B. Villarino has been completed.', 1, '2026-02-18 04:25:29', 'service'),
(55, 1, 'Your emergency request has been accepted by Ivan B. Villarino.', 1, '2026-02-20 01:42:46', 'service'),
(56, 1, 'Your mechanic Ivan B. Villarino is on the way.', 1, '2026-02-20 01:43:53', 'service'),
(57, 1, 'Your mechanic Ivan B. Villarino has arrived at your location.', 1, '2026-02-20 01:44:17', 'service'),
(58, 1, 'Your service with Ivan B. Villarino has started.', 1, '2026-02-20 01:44:35', 'service'),
(59, 1, 'Your service with Ivan B. Villarino has been completed.', 1, '2026-02-20 01:45:15', 'service'),
(60, 3, 'New service booking request received for AC Service', 1, '2026-03-06 03:12:42', 'general'),
(61, 1, 'Your booking has been accepted by Ivan B. Villarino.', 1, '2026-03-06 03:17:59', 'service'),
(62, 1, 'Your emergency request has been accepted by Ivan B. Villarino.', 1, '2026-03-06 03:24:26', 'service'),
(63, 1, 'Your mechanic Ivan B. Villarino is on the way.', 1, '2026-03-06 03:25:05', 'service'),
(64, 1, 'Your mechanic Ivan B. Villarino is on the way.', 1, '2026-03-06 03:25:29', 'service'),
(65, 1, 'Your booking for Oil Change has been submitted.', 1, '2026-03-06 04:00:05', 'general'),
(66, 1, 'Your mechanic Ivan B. Villarino has arrived at your location.', 1, '2026-03-06 04:06:22', 'service'),
(67, 1, 'Your service with Ivan B. Villarino has started.', 1, '2026-03-06 04:06:29', 'service'),
(68, 1, 'Your service with Ivan B. Villarino has been completed.', 1, '2026-03-06 04:06:31', 'service'),
(69, 1, 'Your mechanic Ivan B. Villarino has arrived at your location.', 1, '2026-03-06 04:06:42', 'service'),
(70, 1, 'Your service with Ivan B. Villarino has started.', 1, '2026-03-06 04:06:44', 'service'),
(71, 1, 'Your service with Ivan B. Villarino has been completed.', 1, '2026-03-06 04:06:46', 'service'),
(72, 1, 'Your emergency request has been sent. A mechanic will contact you shortly.', 1, '2026-03-06 04:07:22', 'service'),
(73, 1, 'Your booking for Oil Change has been submitted.', 1, '2026-03-06 04:12:22', 'general'),
(74, 1, 'Your booking for Engine Repair has been submitted.', 1, '2026-03-06 05:01:26', 'general'),
(75, 1, 'Your booking for General Checkup has been submitted.', 1, '2026-03-06 05:03:33', 'general'),
(76, 1, 'Your booking for General Checkup has been submitted.', 1, '2026-03-06 05:18:39', 'general'),
(77, 1, 'Your booking for General Checkup has been submitted.', 1, '2026-03-06 05:19:20', 'general'),
(78, 1, 'You removed vehicle:  BMW s1000r ().', 1, '2026-03-06 05:21:42', 'general'),
(79, 1, 'You added a new vehicle: BMW S1000rr (GMA 7777).', 1, '2026-03-06 05:22:22', 'general'),
(80, 1, 'Your booking for General Checkup has been submitted.', 1, '2026-03-06 05:36:40', 'general'),
(81, 1, 'Your booking for General Checkup has been submitted.', 1, '2026-03-06 05:52:09', 'general'),
(82, 1, 'Your booking for General Checkup has been submitted.', 1, '2026-03-06 05:52:56', 'general'),
(83, 1, 'Your booking for General Checkup has been submitted.', 1, '2026-03-06 05:57:55', 'general'),
(84, 1, 'Your booking has been cancelled by the mechanic.', 1, '2026-03-06 05:58:09', 'service'),
(85, 1, 'Your booking has been cancelled by the mechanic.', 1, '2026-03-06 05:58:12', 'service'),
(86, 1, 'Your emergency request has been sent. A mechanic will contact you shortly.', 1, '2026-03-06 06:00:03', 'service'),
(87, 1, 'Your emergency request has been accepted by Ivan B. Villarino.', 1, '2026-03-06 06:00:38', 'service'),
(88, 1, 'Your mechanic Ivan B. Villarino is on the way.', 1, '2026-03-06 06:00:47', 'service'),
(89, 1, 'Your mechanic Ivan B. Villarino has arrived at your location.', 1, '2026-03-06 06:01:03', 'service'),
(90, 1, 'Your service with Ivan B. Villarino has started.', 1, '2026-03-06 06:01:24', 'service'),
(91, 1, 'Your service with Ivan B. Villarino has been completed.', 1, '2026-03-06 06:01:45', 'service'),
(92, 3, 'You received a 5-star review ★★★★★: \"salamt\"', 1, '2026-03-06 06:07:45', 'general'),
(93, 1, 'Your emergency request has been sent. A mechanic will contact you shortly.', 1, '2026-03-08 10:44:21', 'service'),
(94, 1, 'Your emergency request has been accepted by Ivan B. Villarino.', 1, '2026-03-08 10:46:23', 'service'),
(95, 1, 'Your mechanic Ivan B. Villarino is on the way.', 1, '2026-03-08 10:48:28', 'service'),
(96, 1, 'Your mechanic Ivan B. Villarino has arrived at your location.', 1, '2026-03-08 10:48:55', 'service'),
(97, 1, 'Your service with Ivan B. Villarino has started.', 1, '2026-03-08 10:49:05', 'service'),
(98, 1, 'Your service with Ivan B. Villarino has been completed.', 1, '2026-03-08 10:49:17', 'service'),
(99, 3, 'You received a 5-star review ★★★★★: \"salamt\"', 1, '2026-03-08 10:49:52', 'general'),
(100, 1, 'Your emergency request has been sent. A mechanic will contact you shortly.', 1, '2026-03-11 00:36:13', 'service'),
(101, 1, 'Your emergency request has been accepted by Ivan B. Villarino.', 1, '2026-03-11 00:37:12', 'service'),
(102, 3, 'Booking for Emergency Service has been cancelled by the customer. Reason: sadsad', 1, '2026-03-15 10:08:41', 'service'),
(103, 1, 'Your emergency request has been sent. A mechanic will contact you shortly.', 1, '2026-03-15 10:10:30', 'service'),
(104, 1, 'Your emergency request has been accepted by Ivan B. Villarino.', 1, '2026-03-15 10:25:36', 'service'),
(105, 3, 'Booking for Emergency Service has been cancelled by the customer. Reason: ayaw nalang boss', 1, '2026-03-15 10:26:07', 'service'),
(106, 1, 'Your booking for Tire Service has been submitted.', 1, '2026-03-22 10:00:55', 'general'),
(107, 3, 'New service booking request received for Tire Service', 1, '2026-03-22 10:00:55', 'general'),
(108, 1, 'Your booking for Tire Service has been submitted.', 1, '2026-03-22 10:00:55', 'general'),
(109, 3, 'New service booking request received for Tire Service', 1, '2026-03-22 10:00:55', 'general'),
(110, 3, 'Booking for Tire Service has been cancelled by the customer.', 1, '2026-04-06 10:10:08', 'service'),
(111, 3, 'Booking for Tire Service has been cancelled by the customer.', 1, '2026-04-06 10:10:11', 'service'),
(112, 1, 'Your booking for Engine Repair has been submitted.', 1, '2026-04-06 10:27:15', 'general'),
(113, 3, 'New service booking request received for Engine Repair', 1, '2026-04-06 10:27:15', 'general'),
(114, 1, 'Your emergency request has been sent. A mechanic will contact you shortly.', 1, '2026-04-06 11:28:14', 'service'),
(115, 1, 'Your booking has been cancelled by the mechanic.', 1, '2026-04-17 08:53:45', 'service'),
(116, 1, 'Your booking for Chain Adjustment has been submitted.', 1, '2026-04-20 11:12:08', 'general'),
(117, 3, 'New service booking request received for Chain Adjustment', 0, '2026-04-20 11:12:08', 'general'),
(118, 1, 'Your booking for Chain Adjustment has been submitted.', 1, '2026-04-20 11:52:15', 'general'),
(119, 3, 'New service booking request received for Chain Adjustment', 0, '2026-04-20 11:52:15', 'general'),
(120, 3, 'Booking for Chain Adjustment has been cancelled by the customer.', 0, '2026-04-20 11:52:27', 'service'),
(121, 3, 'Booking for Chain Adjustment has been cancelled by the customer.', 0, '2026-04-20 11:52:29', 'service'),
(122, 1, 'Your emergency request has been sent. A mechanic will contact you shortly.', 1, '2026-04-21 02:57:40', 'service'),
(123, 1, 'Your booking for Chain Adjustment has been submitted.', 1, '2026-04-22 11:41:29', 'general'),
(124, 3, 'New service booking request received for Chain Adjustment', 0, '2026-04-22 11:41:29', 'general'),
(125, 1, 'Your emergency request has been sent. A mechanic will contact you shortly.', 0, '2026-04-23 01:44:27', 'service'),
(126, 3, 'New emergency request nearby! Open your dashboard to respond.', 0, '2026-04-23 01:44:27', 'service');

-- --------------------------------------------------------

--
-- Table structure for table `platform_settings`
--

CREATE TABLE `platform_settings` (
  `id` int(11) NOT NULL,
  `commission_rate` decimal(5,2) DEFAULT 10.00,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `platform_settings`
--

INSERT INTO `platform_settings` (`id`, `commission_rate`, `updated_at`) VALUES
(1, 10.00, '2026-03-02 01:29:44');

-- --------------------------------------------------------

--
-- Table structure for table `ratings_reviews`
--

CREATE TABLE `ratings_reviews` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings_reviews`
--

INSERT INTO `ratings_reviews` (`id`, `booking_id`, `mechanic_id`, `customer_id`, `rating`, `review_text`, `created_at`) VALUES
(21, 65, 2, 1, 5, 'salamt', '2026-03-06 06:07:45'),
(22, 66, 2, 1, 5, 'salamt', '2026-03-08 10:49:52');

-- --------------------------------------------------------

--
-- Table structure for table `service_bookings`
--

CREATE TABLE `service_bookings` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `mechanic_id` int(11) DEFAULT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `service_type` varchar(100) DEFAULT NULL,
  `problem_description` text DEFAULT NULL,
  `status` enum('pending','accepted','on_the_way','arrived','in_progress','completed','awaiting_rating','rated','cancelled') DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `service_date` datetime DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_bookings`
--

INSERT INTO `service_bookings` (`id`, `customer_id`, `mechanic_id`, `vehicle_id`, `service_type`, `problem_description`, `status`, `admin_note`, `service_date`, `latitude`, `longitude`, `created_at`) VALUES
(62, 1, 2, 10, 'General Checkup', 'guba', 'cancelled', NULL, '2026-03-07 06:52:09', NULL, NULL, '2026-03-06 05:52:09'),
(63, 1, 2, 10, 'General Checkup', 'asdadasd', 'cancelled', NULL, '2026-03-26 13:53:00', NULL, NULL, '2026-03-06 05:52:56'),
(64, 1, NULL, 8, 'General Checkup', 'sdasd', 'cancelled', 'Cancelled by customer: ssss', '2026-03-25 16:57:00', NULL, NULL, '2026-03-06 05:57:55'),
(65, 1, 2, NULL, 'Emergency Service', 'buga tunga sa dalan', 'rated', NULL, '2026-03-06 14:00:38', 10.27032100, 123.84542200, '2026-03-06 06:00:38'),
(66, 1, 2, NULL, 'Emergency Service', 'buto ang ligid', 'rated', NULL, '2026-03-08 18:46:23', 10.27115600, 123.84634500, '2026-03-08 10:46:23'),
(67, 1, 2, NULL, 'Emergency Service', 'Overheat', 'cancelled', 'Cancelled by customer: sadsad', '2026-03-11 08:37:12', 10.26911900, 123.84460700, '2026-03-11 00:37:12'),
(68, 1, 2, NULL, 'Emergency Service', 'sadasdasd', 'cancelled', 'Cancelled by customer: ayaw nalang boss', '2026-03-15 18:25:36', 10.27000000, 123.84000000, '2026-03-15 10:25:36'),
(69, 1, 2, 8, 'Tire Service', 'gubaa', 'cancelled', 'Cancelled by customer.', '2026-03-31 17:48:00', 10.27000000, 123.84000000, '2026-03-22 10:00:55'),
(70, 1, 2, 8, 'Tire Service', 'gubaa', 'cancelled', 'Cancelled by customer.', '2026-03-31 17:48:00', 10.27000000, 123.84000000, '2026-03-22 10:00:55'),
(71, 1, 2, 10, 'Engine Repair', 'saba ang makina', 'cancelled', NULL, '2026-04-17 18:24:00', 10.27000000, 123.84000000, '2026-04-06 10:27:15'),
(72, 1, 2, NULL, 'Chain Adjustment', 'sdasd', 'cancelled', 'Cancelled by customer.', '2026-04-21 19:12:00', 10.31000000, 123.89000000, '2026-04-20 11:12:08'),
(73, 1, 2, NULL, 'Chain Adjustment', 'asdsad', 'cancelled', 'Cancelled by customer.', '2026-04-21 19:51:00', 10.31000000, 123.89000000, '2026-04-20 11:52:15'),
(74, 1, 2, NULL, 'Chain Adjustment', 'sfsdf', 'pending', NULL, '2026-04-23 19:41:00', 10.27000000, 123.84000000, '2026-04-22 11:41:29');

-- --------------------------------------------------------

--
-- Table structure for table `service_photos`
--

CREATE TABLE `service_photos` (
  `id` int(11) NOT NULL,
  `booking_id` int(11) NOT NULL,
  `photo_type` enum('before','after') DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_types`
--

CREATE TABLE `service_types` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_types`
--

INSERT INTO `service_types` (`id`, `service_name`) VALUES
(1, 'Oil Change'),
(2, 'Engine Repair'),
(3, 'Engine Diagnostics'),
(4, 'Tire Service'),
(5, 'Brake Repair'),
(6, 'Wheel Alignment'),
(7, 'Wheel Balancing'),
(8, 'Suspension Repair'),
(9, 'Clutch Repair'),
(10, 'Transmission Repair'),
(11, 'Radiator Repair'),
(12, 'Coolant Flush'),
(13, 'Air Conditioning Repair'),
(14, 'Electrical System Repair'),
(15, 'Lighting Repair'),
(16, 'Air Filter Replacement'),
(17, 'Spark Plug Replacement'),
(18, 'Fuel System Cleaning'),
(19, 'Fuel Pump Replacement'),
(20, 'Gear Oil Change'),
(21, 'Battery Replacement'),
(22, 'Chain Adjustment');

-- --------------------------------------------------------

--
-- Table structure for table `system_logs`
--

CREATE TABLE `system_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `action` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','mechanic','customer') NOT NULL,
  `status` enum('active','suspended','pending') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'shok@gmail.com', '$2y$10$p8bV/Y/lpwpjZcosxN5yxe2ux45UoCnRimTogGlBqO49Iun5luxuK', 'customer', 'active', '2026-02-11 03:39:07', '2026-02-11 03:39:07'),
(2, 'shok1@gmail.com', '$2y$10$rd65B/HVJvxRhBMyeuM1LOp5Z3arVP/XhhdrauWWvXeCB8YOYMZ5S', 'mechanic', 'active', '2026-02-11 03:41:40', '2026-03-06 05:41:04'),
(3, 'shok2@gmail.com', '$2y$10$TIEQ14aUOgEI25rDaeeKeOahof0xsw1XpEVezNIwImdQORpUGwPf.', 'mechanic', 'active', '2026-02-11 03:43:17', '2026-02-11 03:43:17'),
(4, 'shok123@gmail.com', '$2y$10$fulhBrafJ0TYyqALKU4wHe1RWzgmhjZoMdhrNnraxmZm624kMNEqi', 'admin', 'active', '2026-03-06 02:20:07', '2026-03-06 02:20:07'),
(5, 'shane@gmail.com', '$2y$10$QFlOMviTQs3K5qrDn6IMMOxQQCscLvs.fgXbzquY.IXOt89eJTo9G', 'admin', 'active', '2026-03-06 04:05:26', '2026-03-06 04:05:26');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_service_types`
--

CREATE TABLE `vehicle_service_types` (
  `id` int(11) NOT NULL,
  `vehicle_type` enum('CAR','MOTORCYCLE','TRUCK','VAN','BUS','SUV') DEFAULT NULL,
  `service_type_id` int(11) DEFAULT NULL,
  `base_price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle_service_types`
--

INSERT INTO `vehicle_service_types` (`id`, `vehicle_type`, `service_type_id`, `base_price`) VALUES
(1, 'CAR', 1, 500.00),
(2, 'CAR', 2, 3500.00),
(3, 'CAR', 3, 800.00),
(4, 'CAR', 4, 400.00),
(5, 'CAR', 5, 1200.00),
(6, 'CAR', 6, 700.00),
(7, 'CAR', 7, 600.00),
(8, 'CAR', 8, 2500.00),
(9, 'CAR', 9, 2000.00),
(10, 'CAR', 10, 4000.00),
(11, 'CAR', 11, 1500.00),
(12, 'CAR', 12, 600.00),
(13, 'CAR', 13, 1800.00),
(14, 'CAR', 14, 1500.00),
(15, 'CAR', 15, 500.00),
(16, 'CAR', 16, 300.00),
(17, 'CAR', 17, 400.00),
(18, 'CAR', 18, 800.00),
(19, 'CAR', 19, 2200.00),
(20, 'CAR', 21, 900.00),
(21, 'MOTORCYCLE', 1, 200.00),
(22, 'MOTORCYCLE', 2, 1500.00),
(23, 'MOTORCYCLE', 3, 400.00),
(24, 'MOTORCYCLE', 4, 200.00),
(25, 'MOTORCYCLE', 5, 500.00),
(26, 'MOTORCYCLE', 8, 1200.00),
(27, 'MOTORCYCLE', 9, 1000.00),
(28, 'MOTORCYCLE', 10, 2000.00),
(29, 'MOTORCYCLE', 14, 700.00),
(30, 'MOTORCYCLE', 15, 250.00),
(31, 'MOTORCYCLE', 16, 150.00),
(32, 'MOTORCYCLE', 17, 200.00),
(33, 'MOTORCYCLE', 19, 1200.00),
(34, 'MOTORCYCLE', 20, 400.00),
(35, 'MOTORCYCLE', 21, 500.00),
(36, 'MOTORCYCLE', 22, 150.00),
(37, 'TRUCK', 1, 1200.00),
(38, 'TRUCK', 2, 6000.00),
(39, 'TRUCK', 3, 1500.00),
(40, 'TRUCK', 4, 1000.00),
(41, 'TRUCK', 5, 2500.00),
(42, 'TRUCK', 6, 1500.00),
(43, 'TRUCK', 7, 1200.00),
(44, 'TRUCK', 8, 5000.00),
(45, 'TRUCK', 9, 4000.00),
(46, 'TRUCK', 10, 7000.00),
(47, 'TRUCK', 11, 3000.00),
(48, 'TRUCK', 12, 1200.00),
(49, 'TRUCK', 13, 3500.00),
(50, 'TRUCK', 14, 2500.00),
(51, 'TRUCK', 15, 800.00),
(52, 'TRUCK', 16, 600.00),
(53, 'TRUCK', 18, 1200.00),
(54, 'TRUCK', 19, 4000.00),
(55, 'TRUCK', 20, 1500.00),
(56, 'TRUCK', 21, 1500.00),
(57, 'VAN', 1, 700.00),
(58, 'VAN', 2, 4000.00),
(59, 'VAN', 3, 900.00),
(60, 'VAN', 4, 600.00),
(61, 'VAN', 5, 1500.00),
(62, 'VAN', 6, 900.00),
(63, 'VAN', 7, 800.00),
(64, 'VAN', 8, 3000.00),
(65, 'VAN', 9, 2500.00),
(66, 'VAN', 10, 5000.00),
(67, 'VAN', 11, 2000.00),
(68, 'VAN', 12, 800.00),
(69, 'VAN', 13, 2500.00),
(70, 'VAN', 14, 2000.00),
(71, 'VAN', 15, 600.00),
(72, 'VAN', 16, 400.00),
(73, 'VAN', 17, 500.00),
(74, 'VAN', 18, 1000.00),
(75, 'VAN', 19, 2800.00),
(76, 'VAN', 21, 1100.00),
(77, 'BUS', 1, 1500.00),
(78, 'BUS', 2, 8000.00),
(79, 'BUS', 3, 2000.00),
(80, 'BUS', 4, 1500.00),
(81, 'BUS', 5, 3500.00),
(82, 'BUS', 6, 2000.00),
(83, 'BUS', 7, 1800.00),
(84, 'BUS', 8, 6000.00),
(85, 'BUS', 10, 9000.00),
(86, 'BUS', 11, 4000.00),
(87, 'BUS', 12, 1500.00),
(88, 'BUS', 13, 5000.00),
(89, 'BUS', 14, 3500.00),
(90, 'BUS', 15, 1000.00),
(91, 'BUS', 16, 800.00),
(92, 'BUS', 18, 1500.00),
(93, 'BUS', 19, 5000.00),
(94, 'BUS', 20, 2000.00),
(95, 'BUS', 21, 2000.00),
(96, 'SUV', 1, 700.00),
(97, 'SUV', 2, 4500.00),
(98, 'SUV', 3, 1000.00),
(99, 'SUV', 4, 600.00),
(100, 'SUV', 5, 1800.00),
(101, 'SUV', 6, 1000.00),
(102, 'SUV', 7, 800.00),
(103, 'SUV', 8, 3500.00),
(104, 'SUV', 9, 2800.00),
(105, 'SUV', 10, 5500.00),
(106, 'SUV', 11, 2200.00),
(107, 'SUV', 12, 900.00),
(108, 'SUV', 13, 2800.00),
(109, 'SUV', 14, 2200.00),
(110, 'SUV', 15, 700.00),
(111, 'SUV', 16, 400.00),
(112, 'SUV', 17, 500.00),
(113, 'SUV', 18, 1000.00),
(114, 'SUV', 19, 3000.00),
(115, 'SUV', 20, 1200.00),
(116, 'SUV', 21, 1200.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `mechanic_id` (`mechanic_id`),
  ADD KEY `idx_complaint_status` (`status`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `customer_emergency_requests`
--
ALTER TABLE `customer_emergency_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `assigned_mechanic_id` (`assigned_mechanic_id`),
  ADD KEY `idx_emergency_status` (`status`),
  ADD KEY `fk_cer_vehicle` (`vehicle_id`);

--
-- Indexes for table `customer_vehicles`
--
ALTER TABLE `customer_vehicles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `mechanics`
--
ALTER TABLE `mechanics`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_mech_location` (`latitude`,`longitude`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `mechanic_documents`
--
ALTER TABLE `mechanic_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mechanic_id` (`mechanic_id`);

--
-- Indexes for table `mechanic_earnings`
--
ALTER TABLE `mechanic_earnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mechanic_id` (`mechanic_id`),
  ADD KEY `booking_id` (`booking_id`),
  ADD KEY `idx_earnings_created` (`created_at`);

--
-- Indexes for table `mechanic_specialties`
--
ALTER TABLE `mechanic_specialties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mechanic_id` (`mechanic_id`);

--
-- Indexes for table `mechanic_vehicle_specialties`
--
ALTER TABLE `mechanic_vehicle_specialties`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mechanic_id` (`mechanic_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `platform_settings`
--
ALTER TABLE `platform_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ratings_reviews`
--
ALTER TABLE `ratings_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_id` (`booking_id`,`customer_id`),
  ADD KEY `mechanic_id` (`mechanic_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `service_bookings`
--
ALTER TABLE `service_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_booking_location` (`latitude`,`longitude`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `mechanic_id` (`mechanic_id`),
  ADD KEY `vehicle_id` (`vehicle_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_booking_created` (`created_at`);

--
-- Indexes for table `service_photos`
--
ALTER TABLE `service_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Indexes for table `service_types`
--
ALTER TABLE `service_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vehicle_service_types`
--
ALTER TABLE `vehicle_service_types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_type_id` (`service_type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_logs`
--
ALTER TABLE `admin_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customer_emergency_requests`
--
ALTER TABLE `customer_emergency_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `customer_vehicles`
--
ALTER TABLE `customer_vehicles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `mechanics`
--
ALTER TABLE `mechanics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mechanic_documents`
--
ALTER TABLE `mechanic_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `mechanic_earnings`
--
ALTER TABLE `mechanic_earnings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mechanic_specialties`
--
ALTER TABLE `mechanic_specialties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `mechanic_vehicle_specialties`
--
ALTER TABLE `mechanic_vehicle_specialties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- AUTO_INCREMENT for table `platform_settings`
--
ALTER TABLE `platform_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ratings_reviews`
--
ALTER TABLE `ratings_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `service_bookings`
--
ALTER TABLE `service_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `service_photos`
--
ALTER TABLE `service_photos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service_types`
--
ALTER TABLE `service_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `system_logs`
--
ALTER TABLE `system_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `vehicle_service_types`
--
ALTER TABLE `vehicle_service_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_logs`
--
ALTER TABLE `admin_logs`
  ADD CONSTRAINT `admin_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `service_bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complaints_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `complaints_ibfk_3` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_emergency_requests`
--
ALTER TABLE `customer_emergency_requests`
  ADD CONSTRAINT `customer_emergency_requests_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `customer_emergency_requests_ibfk_2` FOREIGN KEY (`assigned_mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_cer_vehicle` FOREIGN KEY (`vehicle_id`) REFERENCES `customer_vehicles` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `customer_vehicles`
--
ALTER TABLE `customer_vehicles`
  ADD CONSTRAINT `customer_vehicles_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mechanics`
--
ALTER TABLE `mechanics`
  ADD CONSTRAINT `mechanics_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mechanic_documents`
--
ALTER TABLE `mechanic_documents`
  ADD CONSTRAINT `mechanic_documents_ibfk_1` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mechanic_earnings`
--
ALTER TABLE `mechanic_earnings`
  ADD CONSTRAINT `mechanic_earnings_ibfk_1` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `mechanic_earnings_ibfk_2` FOREIGN KEY (`booking_id`) REFERENCES `service_bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mechanic_specialties`
--
ALTER TABLE `mechanic_specialties`
  ADD CONSTRAINT `mechanic_specialties_ibfk_1` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mechanic_vehicle_specialties`
--
ALTER TABLE `mechanic_vehicle_specialties`
  ADD CONSTRAINT `mechanic_vehicle_specialties_ibfk_1` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings_reviews`
--
ALTER TABLE `ratings_reviews`
  ADD CONSTRAINT `ratings_reviews_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `service_bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_reviews_ibfk_2` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_reviews_ibfk_3` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `service_bookings`
--
ALTER TABLE `service_bookings`
  ADD CONSTRAINT `service_bookings_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_bookings_ibfk_2` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `service_bookings_ibfk_3` FOREIGN KEY (`vehicle_id`) REFERENCES `customer_vehicles` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `service_photos`
--
ALTER TABLE `service_photos`
  ADD CONSTRAINT `service_photos_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `service_bookings` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `system_logs`
--
ALTER TABLE `system_logs`
  ADD CONSTRAINT `system_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `vehicle_service_types`
--
ALTER TABLE `vehicle_service_types`
  ADD CONSTRAINT `vehicle_service_types_ibfk_1` FOREIGN KEY (`service_type_id`) REFERENCES `service_types` (`id`);
--
-- Database: `ocsms`
--
CREATE DATABASE IF NOT EXISTS `ocsms` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `ocsms`;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `technician_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `car_model` text NOT NULL,
  `services` varchar(100) NOT NULL,
  `appointment_date` datetime NOT NULL,
  `problem` text NOT NULL,
  `status` enum('pending','completed','','approved') NOT NULL,
  `create_at` int(11) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `technician_id`, `name`, `car_model`, `services`, `appointment_date`, `problem`, `status`, `create_at`) VALUES
(26, 0, 0, 'ivan', 'gtr', 'chang oil', '2025-11-12 20:58:20', 'sasa', 'pending', 2147483647),
(45, 0, 0, 'hiede', 'lamborgini', 'Air Conditioning Service', '2025-11-17 20:58:25', 'sasasas', 'pending', 2147483647),
(61, 0, 0, 'mike', 'bugatti', 'Brake Inspection', '2025-11-27 15:32:00', 'sadsad', '', 2147483647),
(63, 40, 0, 'jopia', 'bugatti', 'Brake Inspection', '2025-11-26 22:10:00', 'hsodhsaoibcasbcpasc', 'approved', 2147483647),
(64, 40, 0, 'izzy', 'lamborgini', 'Brake Inspection', '2025-11-12 14:21:00', 'guba ang brake', 'completed', 2147483647),
(65, 40, 0, 'jay', 'Ferrari', 'Tire Rotation', '2025-11-12 14:45:00', 'nibuto', 'completed', 2147483647),
(67, 41, 0, 'dada', 'dadad', 'Brake Inspection', '2025-12-05 14:48:00', 'adada', '', 2147483647),
(71, 40, NULL, 'sellar', 'lamborgini', 'Engine Tune-Up', '2025-11-12 17:57:00', 'siya', 'pending', 2147483647),
(72, 40, NULL, 'joyce', 'honda civic', 'Brake Inspection', '2025-11-12 18:01:00', 'sasa', 'pending', 2147483647),
(73, 40, NULL, 'sellarmylene', 'lamborgini', 'Engine Tune-Up', '2025-11-12 18:02:00', 'hiede', 'pending', 2147483647),
(74, 40, 1015, 'ericson', 'sad', 'Engine Tune-Up', '2025-11-12 19:21:00', 'ndanda', 'approved', 2147483647),
(75, 40, 1011, 'ivan', 'lamborgini', 'Brake Inspection', '2025-11-12 20:06:00', 'sas', 'completed', 2147483647),
(76, 54, NULL, 'sholok', 'Toyota Supra MK4', 'Full Service', '2026-02-03 19:25:00', 'Magtingog ang makina nya wa ko kabaw ngano.', '', 2147483647);

-- --------------------------------------------------------

--
-- Table structure for table `maintenance_reports`
--

CREATE TABLE `maintenance_reports` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `car_model` varchar(255) NOT NULL,
  `services` varchar(255) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `technician_id` int(11) DEFAULT NULL,
  `issues_faced` text DEFAULT NULL,
  `report_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `maintenance_reports`
--

INSERT INTO `maintenance_reports` (`id`, `name`, `car_model`, `services`, `appointment_id`, `technician_id`, `issues_faced`, `report_date`) VALUES
(6, 'jopia', 'bugatti', 'Brake Inspection', 63, 1014, 'sas', '2025-11-12 13:50:07'),
(7, 'izzy', 'lamborgini', 'Brake Inspection', 64, 1011, 'asd', '2025-11-12 14:32:28'),
(8, 'emman', 'lamborgini', 'Brake Inspection', 75, 1011, 'sasa', '2025-11-12 20:08:12');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `email`, `message`, `sent_at`) VALUES
(4, 'hiedeloub@gmail.com', 'hi boss, amping diha!', '2025-11-03 04:16:24'),
(5, 'natsumodz02@gmail.com', 'mag batak ka pa boi', '2025-11-03 04:29:09'),
(6, NULL, 'Hello sad, your appointment (ID: 43) has been approved.', '2025-11-07 01:57:01'),
(7, 'villarinoivan508@gmail.com', 'sasasasasas', '2025-11-07 02:47:52'),
(8, 'villarinoivan508@gmail.com', 'sasasasasasas', '2025-11-07 02:49:26'),
(9, 'villarinoivan508@gmail.com', 'sasasasasas', '2025-11-07 02:49:50'),
(10, 'villarinoivan90@gmail.com', 'Hello, customer\r\n\r\nyour appointment has been approved now blabla', '2025-11-11 13:49:35'),
(11, 'villarinoivan90@gmail.com', 'Hello, customer\r\n\r\nyour appointment has been approved now blabla', '2025-11-11 13:49:37'),
(12, 'villarinoivan90@gmail.com', 'Hello, customer\r\n\r\nyour appointment has been approved now blabla', '2025-11-11 13:49:40'),
(13, 'villarinoivan90@gmail.com', 'Your appointment has been approved now, thank you for trusting our shop1', '2025-11-11 13:51:28'),
(14, 'villarinoivan90@gmail.com', 'gahaha', '2025-11-11 13:52:59'),
(15, 'villarinoivan90@gmail.com', 'Thankyou for trusting our services', '2025-11-11 13:54:18'),
(16, 'marizrequinto@gmail.com', 'thankyou for trusting sblD', '2025-11-11 14:13:49'),
(17, 'mylenesellar13@gmail.com', 'hi my\r\n', '2025-11-12 09:53:09'),
(18, 'mylenesellar13@gmail.com', 'sasa', '2025-11-12 09:53:33'),
(19, 'villarinoivan508@gmail.com', '121', '2025-11-12 09:53:40'),
(20, 'mylenesellar13@gmail.com', 'hi my', '2025-11-12 09:54:13');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `method` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`id`, `appointment_id`, `amount`, `payment_date`, `method`) VALUES
(9, 26, 1400.00, '2025-11-02 00:14:31', 'GCash'),
(10, 26, 1000.00, '2025-11-02 00:34:02', 'GCash'),
(13, 45, 1000.00, '2025-11-08 01:52:27', 'Card'),
(14, 61, 1000.00, '2025-11-11 14:11:56', 'GCash'),
(15, 63, 1000.00, '2025-11-12 06:23:44', 'Cash'),
(16, 65, 500.00, '2025-11-12 06:46:04', 'GCash'),
(17, 61, 1000.00, '2025-11-12 06:48:22', 'GCash'),
(18, 67, 1000.00, '2025-11-12 06:48:58', 'GCash'),
(19, 45, 1400.00, '2025-11-12 06:55:55', 'Cash'),
(20, 64, 1000.00, '2025-11-12 06:58:51', 'Card'),
(21, 71, 1500.00, '2025-11-12 09:58:37', 'GCash'),
(22, 61, 1000.00, '2025-11-12 10:01:28', 'GCash'),
(23, 71, 1500.00, '2025-11-12 10:02:54', 'Card'),
(24, 67, 1000.00, '2025-11-12 11:22:17', 'GCash'),
(25, 61, 1000.00, '2025-11-12 12:06:52', 'GCash'),
(26, 76, 2500.00, '2026-02-01 11:27:12', 'GCash');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `service_name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `services` varchar(255) NOT NULL,
  `status` enum('Available','Unavailable','','') NOT NULL,
  `type` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `technicians`
--

CREATE TABLE `technicians` (
  `technician_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('Available','Busy') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `technicians`
--

INSERT INTO `technicians` (`technician_id`, `name`, `email`, `password`, `status`) VALUES
(1011, 'mike', 'mike@gmail.com', '$2y$10$d.eMK.9jYUSF/WS0fSIwROjkf1HHRLINKXMMKVknuUrsjAjqDyy/q', 'Busy'),
(1015, 'ivan', 'villarinoivan90@gmail.com', '$2y$10$ZHJa1O51bQiuH9fSOZxsiuiR.uGUYe4rL9eAHJ.RCPWJlcF7uC8WS', 'Busy'),
(1016, 'hiede', 'hiededb@gmail.com', '$2y$10$Z0I0vhj/.s62nh6WzUlM1.sxHQZG8tJQo0J2zTbHfznN88SnSOgzm', 'Available'),
(1017, 'Justene Lou P. Libios', 'libiosshane@gmail.com', '$2y$10$hgToykvY9lTLf.wiChS.W.AijjdAKV.5j0l96QxK.J77XBZuuBIBe', 'Available'),
(1018, 'dawda', 'justine@gmail.com', '$2y$10$Z0dSdoHngKuWrVv2CD9swObx43ZTogLFr3YUc/hz.W/YWwGDqLX7W', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullName` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `reset_code_expires` datetime(6) NOT NULL,
  `reset_code` varchar(6) NOT NULL,
  `type` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullName`, `email`, `contact`, `password`, `reset_code_expires`, `reset_code`, `type`, `user_id`) VALUES
(39, 'admin', 'admin@gmail.com', '09333203499', '$2y$10$YgZ/fAS5l1HEk0jY6qb.F.MEfXpQQ5.5K2OscUi6FulsQaNmOHzNW', '0000-00-00 00:00:00.000000', '', 'admin', 0),
(40, 'user', 'user@gmail.com', '09076219274', '$2y$10$yWj.oR9gsuByudkLdh7eA.hkMdjBzMeacpi9/fWR5LL4LcVtz1tSi', '0000-00-00 00:00:00.000000', '', 'customers', 0),
(41, 'frontdesk', 'frontdesk@gmail.com', '09765251788', '$2y$10$d4iKGTNy28WWpY10iAa99uAj14pP1S0Lsly.hvRdwAHjs0XLU4hOi', '0000-00-00 00:00:00.000000', '', 'front_desk', 0),
(54, 'shane libios', 'libiosshane123@gmail.com', '09123456789', '$2y$10$0NwnjbLloE4pTt4hZmmr/.cISGRrM6xpvhjJ8hlo8OYj5oeH75r2a', '0000-00-00 00:00:00.000000', '', 'customers', 0),
(55, 'shane libios', 'shane@gmail.com', '09123456789', '$2y$10$SjPSGvSzQd9ngOG9LpesG.fCUiXnu43BXS0HVVg1I9GW3FmfQvnhq', '0000-00-00 00:00:00.000000', '', 'customers', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `maintenance_reports`
--
ALTER TABLE `maintenance_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_report_appointment` (`appointment_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `technicians`
--
ALTER TABLE `technicians`
  ADD PRIMARY KEY (`technician_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `maintenance_reports`
--
ALTER TABLE `maintenance_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `technicians`
--
ALTER TABLE `technicians`
  MODIFY `technician_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1019;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;
--
-- Database: `phm`
--
CREATE DATABASE IF NOT EXISTS `phm` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `phm`;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` int(50) NOT NULL,
  `u_firstname` varchar(50) NOT NULL,
  `u_lastname` varchar(50) NOT NULL,
  `u_email` varchar(50) NOT NULL,
  `u_usertype` varchar(50) NOT NULL,
  `u_contact` varchar(50) NOT NULL,
  `u_username` varchar(50) NOT NULL,
  `u_password` varchar(50) NOT NULL,
  `u_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `u_firstname`, `u_lastname`, `u_email`, `u_usertype`, `u_contact`, `u_username`, `u_password`, `u_status`) VALUES
(14, 'shook', 'shook', 'shook', 'ADMIN', 'shook', 'shook', '8LqCUhSBGR9EE4pbjospaRvPy1K4JJB1psdx7MMGiKg=', 'ACTIVE'),
(15, 'kapoy', 'kapoy', 'kapoy', 'ADMIN', 'kapoy', 'kapoy', 'kapoykapoy', 'ACTIVE');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
--
-- Database: `phpmyadmin`
--
CREATE DATABASE IF NOT EXISTS `phpmyadmin` DEFAULT CHARACTER SET utf8 COLLATE utf8_bin;
USE `phpmyadmin`;

-- --------------------------------------------------------

--
-- Table structure for table `pma__bookmark`
--

CREATE TABLE `pma__bookmark` (
  `id` int(10) UNSIGNED NOT NULL,
  `dbase` varchar(255) NOT NULL DEFAULT '',
  `user` varchar(255) NOT NULL DEFAULT '',
  `label` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `query` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Bookmarks';

-- --------------------------------------------------------

--
-- Table structure for table `pma__central_columns`
--

CREATE TABLE `pma__central_columns` (
  `db_name` varchar(64) NOT NULL,
  `col_name` varchar(64) NOT NULL,
  `col_type` varchar(64) NOT NULL,
  `col_length` text DEFAULT NULL,
  `col_collation` varchar(64) NOT NULL,
  `col_isNull` tinyint(1) NOT NULL,
  `col_extra` varchar(255) DEFAULT '',
  `col_default` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Central list of columns';

-- --------------------------------------------------------

--
-- Table structure for table `pma__column_info`
--

CREATE TABLE `pma__column_info` (
  `id` int(5) UNSIGNED NOT NULL,
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `column_name` varchar(64) NOT NULL DEFAULT '',
  `comment` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `mimetype` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `transformation` varchar(255) NOT NULL DEFAULT '',
  `transformation_options` varchar(255) NOT NULL DEFAULT '',
  `input_transformation` varchar(255) NOT NULL DEFAULT '',
  `input_transformation_options` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Column information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__designer_settings`
--

CREATE TABLE `pma__designer_settings` (
  `username` varchar(64) NOT NULL,
  `settings_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Settings related to Designer';

-- --------------------------------------------------------

--
-- Table structure for table `pma__export_templates`
--

CREATE TABLE `pma__export_templates` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL,
  `export_type` varchar(10) NOT NULL,
  `template_name` varchar(64) NOT NULL,
  `template_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved export templates';

--
-- Dumping data for table `pma__export_templates`
--

INSERT INTO `pma__export_templates` (`id`, `username`, `export_type`, `template_name`, `template_data`) VALUES
(1, 'root', 'database', 'truckingtriprecords', '{\"quick_or_custom\":\"quick\",\"what\":\"sql\",\"structure_or_data_forced\":\"0\",\"table_select[]\":\"tbl_user\",\"table_structure[]\":\"tbl_user\",\"table_data[]\":\"tbl_user\",\"aliases_new\":\"\",\"output_format\":\"sendit\",\"filename_template\":\"@DATABASE@\",\"remember_template\":\"on\",\"charset\":\"utf-8\",\"compression\":\"none\",\"maxsize\":\"\",\"codegen_structure_or_data\":\"data\",\"codegen_format\":\"0\",\"csv_separator\":\",\",\"csv_enclosed\":\"\\\"\",\"csv_escaped\":\"\\\"\",\"csv_terminated\":\"AUTO\",\"csv_null\":\"NULL\",\"csv_columns\":\"something\",\"csv_structure_or_data\":\"data\",\"excel_null\":\"NULL\",\"excel_columns\":\"something\",\"excel_edition\":\"win\",\"excel_structure_or_data\":\"data\",\"json_structure_or_data\":\"data\",\"json_unicode\":\"something\",\"latex_caption\":\"something\",\"latex_structure_or_data\":\"structure_and_data\",\"latex_structure_caption\":\"Structure of table @TABLE@\",\"latex_structure_continued_caption\":\"Structure of table @TABLE@ (continued)\",\"latex_structure_label\":\"tab:@TABLE@-structure\",\"latex_relation\":\"something\",\"latex_comments\":\"something\",\"latex_mime\":\"something\",\"latex_columns\":\"something\",\"latex_data_caption\":\"Content of table @TABLE@\",\"latex_data_continued_caption\":\"Content of table @TABLE@ (continued)\",\"latex_data_label\":\"tab:@TABLE@-data\",\"latex_null\":\"\\\\textit{NULL}\",\"mediawiki_structure_or_data\":\"structure_and_data\",\"mediawiki_caption\":\"something\",\"mediawiki_headers\":\"something\",\"htmlword_structure_or_data\":\"structure_and_data\",\"htmlword_null\":\"NULL\",\"ods_null\":\"NULL\",\"ods_structure_or_data\":\"data\",\"odt_structure_or_data\":\"structure_and_data\",\"odt_relation\":\"something\",\"odt_comments\":\"something\",\"odt_mime\":\"something\",\"odt_columns\":\"something\",\"odt_null\":\"NULL\",\"pdf_report_title\":\"\",\"pdf_structure_or_data\":\"structure_and_data\",\"phparray_structure_or_data\":\"data\",\"sql_include_comments\":\"something\",\"sql_header_comment\":\"\",\"sql_use_transaction\":\"something\",\"sql_compatibility\":\"NONE\",\"sql_structure_or_data\":\"structure_and_data\",\"sql_create_table\":\"something\",\"sql_auto_increment\":\"something\",\"sql_create_view\":\"something\",\"sql_procedure_function\":\"something\",\"sql_create_trigger\":\"something\",\"sql_backquotes\":\"something\",\"sql_type\":\"INSERT\",\"sql_insert_syntax\":\"both\",\"sql_max_query_size\":\"50000\",\"sql_hex_for_binary\":\"something\",\"sql_utc_time\":\"something\",\"texytext_structure_or_data\":\"structure_and_data\",\"texytext_null\":\"NULL\",\"xml_structure_or_data\":\"data\",\"xml_export_events\":\"something\",\"xml_export_functions\":\"something\",\"xml_export_procedures\":\"something\",\"xml_export_tables\":\"something\",\"xml_export_triggers\":\"something\",\"xml_export_views\":\"something\",\"xml_export_contents\":\"something\",\"yaml_structure_or_data\":\"data\",\"\":null,\"lock_tables\":null,\"as_separate_files\":null,\"csv_removeCRLF\":null,\"excel_removeCRLF\":null,\"json_pretty_print\":null,\"htmlword_columns\":null,\"ods_columns\":null,\"sql_dates\":null,\"sql_relation\":null,\"sql_mime\":null,\"sql_disable_fk\":null,\"sql_views_as_tables\":null,\"sql_metadata\":null,\"sql_create_database\":null,\"sql_drop_table\":null,\"sql_if_not_exists\":null,\"sql_simple_view_export\":null,\"sql_view_current_user\":null,\"sql_or_replace_view\":null,\"sql_truncate\":null,\"sql_delayed\":null,\"sql_ignore\":null,\"texytext_columns\":null}'),
(2, 'root', 'table', 'adawd', '{\"quick_or_custom\":\"quick\",\"what\":\"sql\",\"allrows\":\"1\",\"aliases_new\":\"\",\"output_format\":\"sendit\",\"filename_template\":\"@TABLE@\",\"remember_template\":\"on\",\"charset\":\"utf-8\",\"compression\":\"none\",\"maxsize\":\"\",\"codegen_structure_or_data\":\"data\",\"codegen_format\":\"0\",\"csv_separator\":\",\",\"csv_enclosed\":\"\\\"\",\"csv_escaped\":\"\\\"\",\"csv_terminated\":\"AUTO\",\"csv_null\":\"NULL\",\"csv_columns\":\"something\",\"csv_structure_or_data\":\"data\",\"excel_null\":\"NULL\",\"excel_columns\":\"something\",\"excel_edition\":\"win\",\"excel_structure_or_data\":\"data\",\"json_structure_or_data\":\"data\",\"json_unicode\":\"something\",\"latex_caption\":\"something\",\"latex_structure_or_data\":\"structure_and_data\",\"latex_structure_caption\":\"Structure of table @TABLE@\",\"latex_structure_continued_caption\":\"Structure of table @TABLE@ (continued)\",\"latex_structure_label\":\"tab:@TABLE@-structure\",\"latex_relation\":\"something\",\"latex_comments\":\"something\",\"latex_mime\":\"something\",\"latex_columns\":\"something\",\"latex_data_caption\":\"Content of table @TABLE@\",\"latex_data_continued_caption\":\"Content of table @TABLE@ (continued)\",\"latex_data_label\":\"tab:@TABLE@-data\",\"latex_null\":\"\\\\textit{NULL}\",\"mediawiki_structure_or_data\":\"data\",\"mediawiki_caption\":\"something\",\"mediawiki_headers\":\"something\",\"htmlword_structure_or_data\":\"structure_and_data\",\"htmlword_null\":\"NULL\",\"ods_null\":\"NULL\",\"ods_structure_or_data\":\"data\",\"odt_structure_or_data\":\"structure_and_data\",\"odt_relation\":\"something\",\"odt_comments\":\"something\",\"odt_mime\":\"something\",\"odt_columns\":\"something\",\"odt_null\":\"NULL\",\"pdf_report_title\":\"\",\"pdf_structure_or_data\":\"data\",\"phparray_structure_or_data\":\"data\",\"sql_include_comments\":\"something\",\"sql_header_comment\":\"\",\"sql_use_transaction\":\"something\",\"sql_compatibility\":\"NONE\",\"sql_structure_or_data\":\"structure_and_data\",\"sql_create_table\":\"something\",\"sql_auto_increment\":\"something\",\"sql_create_view\":\"something\",\"sql_create_trigger\":\"something\",\"sql_backquotes\":\"something\",\"sql_type\":\"INSERT\",\"sql_insert_syntax\":\"both\",\"sql_max_query_size\":\"50000\",\"sql_hex_for_binary\":\"something\",\"sql_utc_time\":\"something\",\"texytext_structure_or_data\":\"structure_and_data\",\"texytext_null\":\"NULL\",\"xml_structure_or_data\":\"data\",\"xml_export_events\":\"something\",\"xml_export_functions\":\"something\",\"xml_export_procedures\":\"something\",\"xml_export_tables\":\"something\",\"xml_export_triggers\":\"something\",\"xml_export_views\":\"something\",\"xml_export_contents\":\"something\",\"yaml_structure_or_data\":\"data\",\"\":null,\"lock_tables\":null,\"csv_removeCRLF\":null,\"excel_removeCRLF\":null,\"json_pretty_print\":null,\"htmlword_columns\":null,\"ods_columns\":null,\"sql_dates\":null,\"sql_relation\":null,\"sql_mime\":null,\"sql_disable_fk\":null,\"sql_views_as_tables\":null,\"sql_metadata\":null,\"sql_drop_table\":null,\"sql_if_not_exists\":null,\"sql_simple_view_export\":null,\"sql_view_current_user\":null,\"sql_or_replace_view\":null,\"sql_procedure_function\":null,\"sql_truncate\":null,\"sql_delayed\":null,\"sql_ignore\":null,\"texytext_columns\":null}');

-- --------------------------------------------------------

--
-- Table structure for table `pma__favorite`
--

CREATE TABLE `pma__favorite` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Favorite tables';

-- --------------------------------------------------------

--
-- Table structure for table `pma__history`
--

CREATE TABLE `pma__history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db` varchar(64) NOT NULL DEFAULT '',
  `table` varchar(64) NOT NULL DEFAULT '',
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp(),
  `sqlquery` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='SQL history for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__navigationhiding`
--

CREATE TABLE `pma__navigationhiding` (
  `username` varchar(64) NOT NULL,
  `item_name` varchar(64) NOT NULL,
  `item_type` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Hidden items of navigation tree';

-- --------------------------------------------------------

--
-- Table structure for table `pma__pdf_pages`
--

CREATE TABLE `pma__pdf_pages` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `page_nr` int(10) UNSIGNED NOT NULL,
  `page_descr` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='PDF relation pages for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__recent`
--

CREATE TABLE `pma__recent` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Recently accessed tables';

--
-- Dumping data for table `pma__recent`
--

INSERT INTO `pma__recent` (`username`, `tables`) VALUES
('root', '[{\"db\":\"jhay_db\",\"table\":\"tbl_user\"},{\"db\":\"truckingtripsrecords\",\"table\":\"tbl_user\"},{\"db\":\"bakery\",\"table\":\"tbl_user\"},{\"db\":\"truckingtripsrecord123\",\"table\":\"tbl_user\"}]');

-- --------------------------------------------------------

--
-- Table structure for table `pma__relation`
--

CREATE TABLE `pma__relation` (
  `master_db` varchar(64) NOT NULL DEFAULT '',
  `master_table` varchar(64) NOT NULL DEFAULT '',
  `master_field` varchar(64) NOT NULL DEFAULT '',
  `foreign_db` varchar(64) NOT NULL DEFAULT '',
  `foreign_table` varchar(64) NOT NULL DEFAULT '',
  `foreign_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Relation table';

-- --------------------------------------------------------

--
-- Table structure for table `pma__savedsearches`
--

CREATE TABLE `pma__savedsearches` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `search_name` varchar(64) NOT NULL DEFAULT '',
  `search_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved searches';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_coords`
--

CREATE TABLE `pma__table_coords` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `pdf_page_number` int(11) NOT NULL DEFAULT 0,
  `x` float UNSIGNED NOT NULL DEFAULT 0,
  `y` float UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table coordinates for phpMyAdmin PDF output';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_info`
--

CREATE TABLE `pma__table_info` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `display_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_uiprefs`
--

CREATE TABLE `pma__table_uiprefs` (
  `username` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `prefs` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Tables'' UI preferences';

--
-- Dumping data for table `pma__table_uiprefs`
--

INSERT INTO `pma__table_uiprefs` (`username`, `db_name`, `table_name`, `prefs`, `last_update`) VALUES
('root', 'jhay_db', 'tbl_user', '{\"sorted_col\":\"`u_user` ASC\",\"CREATE_TIME\":\"2025-03-03 20:16:36\"}', '2025-03-03 12:39:23'),
('root', 'truckingtripsrecords', 'tbl_user', '{\"CREATE_TIME\":\"2025-02-28 10:52:55\",\"col_order\":[0,1,2,3,4,5,7,6],\"col_visib\":[1,1,1,1,1,1,1,1],\"sorted_col\":\"`tbl_user`.`u_username` ASC\"}', '2025-02-28 04:56:32');

-- --------------------------------------------------------

--
-- Table structure for table `pma__tracking`
--

CREATE TABLE `pma__tracking` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL,
  `schema_snapshot` text NOT NULL,
  `schema_sql` text DEFAULT NULL,
  `data_sql` longtext DEFAULT NULL,
  `tracking` set('UPDATE','REPLACE','INSERT','DELETE','TRUNCATE','CREATE DATABASE','ALTER DATABASE','DROP DATABASE','CREATE TABLE','ALTER TABLE','RENAME TABLE','DROP TABLE','CREATE INDEX','DROP INDEX','CREATE VIEW','ALTER VIEW','DROP VIEW') DEFAULT NULL,
  `tracking_active` int(1) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Database changes tracking for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__userconfig`
--

CREATE TABLE `pma__userconfig` (
  `username` varchar(64) NOT NULL,
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `config_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User preferences storage for phpMyAdmin';

--
-- Dumping data for table `pma__userconfig`
--

INSERT INTO `pma__userconfig` (`username`, `timevalue`, `config_data`) VALUES
('root', '2025-03-03 12:39:28', '{\"Console\\/Mode\":\"collapse\"}');

-- --------------------------------------------------------

--
-- Table structure for table `pma__usergroups`
--

CREATE TABLE `pma__usergroups` (
  `usergroup` varchar(64) NOT NULL,
  `tab` varchar(64) NOT NULL,
  `allowed` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User groups with configured menu items';

-- --------------------------------------------------------

--
-- Table structure for table `pma__users`
--

CREATE TABLE `pma__users` (
  `username` varchar(64) NOT NULL,
  `usergroup` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Users and their assignments to user groups';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pma__central_columns`
--
ALTER TABLE `pma__central_columns`
  ADD PRIMARY KEY (`db_name`,`col_name`);

--
-- Indexes for table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `db_name` (`db_name`,`table_name`,`column_name`);

--
-- Indexes for table `pma__designer_settings`
--
ALTER TABLE `pma__designer_settings`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_user_type_template` (`username`,`export_type`,`template_name`);

--
-- Indexes for table `pma__favorite`
--
ALTER TABLE `pma__favorite`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__history`
--
ALTER TABLE `pma__history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`,`db`,`table`,`timevalue`);

--
-- Indexes for table `pma__navigationhiding`
--
ALTER TABLE `pma__navigationhiding`
  ADD PRIMARY KEY (`username`,`item_name`,`item_type`,`db_name`,`table_name`);

--
-- Indexes for table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  ADD PRIMARY KEY (`page_nr`),
  ADD KEY `db_name` (`db_name`);

--
-- Indexes for table `pma__recent`
--
ALTER TABLE `pma__recent`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__relation`
--
ALTER TABLE `pma__relation`
  ADD PRIMARY KEY (`master_db`,`master_table`,`master_field`),
  ADD KEY `foreign_field` (`foreign_db`,`foreign_table`);

--
-- Indexes for table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_savedsearches_username_dbname` (`username`,`db_name`,`search_name`);

--
-- Indexes for table `pma__table_coords`
--
ALTER TABLE `pma__table_coords`
  ADD PRIMARY KEY (`db_name`,`table_name`,`pdf_page_number`);

--
-- Indexes for table `pma__table_info`
--
ALTER TABLE `pma__table_info`
  ADD PRIMARY KEY (`db_name`,`table_name`);

--
-- Indexes for table `pma__table_uiprefs`
--
ALTER TABLE `pma__table_uiprefs`
  ADD PRIMARY KEY (`username`,`db_name`,`table_name`);

--
-- Indexes for table `pma__tracking`
--
ALTER TABLE `pma__tracking`
  ADD PRIMARY KEY (`db_name`,`table_name`,`version`);

--
-- Indexes for table `pma__userconfig`
--
ALTER TABLE `pma__userconfig`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__usergroups`
--
ALTER TABLE `pma__usergroups`
  ADD PRIMARY KEY (`usergroup`,`tab`,`allowed`);

--
-- Indexes for table `pma__users`
--
ALTER TABLE `pma__users`
  ADD PRIMARY KEY (`username`,`usergroup`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pma__history`
--
ALTER TABLE `pma__history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  MODIFY `page_nr` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- Database: `sss_registration`
--
CREATE DATABASE IF NOT EXISTS `sss_registration` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sss_registration`;

-- --------------------------------------------------------

--
-- Table structure for table `beneficiaries`
--

CREATE TABLE `beneficiaries` (
  `id` int(11) NOT NULL,
  `registrant_id` int(11) NOT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `relationship` varchar(100) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `order_index` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `beneficiaries`
--

INSERT INTO `beneficiaries` (`id`, `registrant_id`, `last_name`, `first_name`, `middle_name`, `suffix`, `relationship`, `date_of_birth`, `order_index`, `created_at`, `updated_at`) VALUES
(2, 2, 'asd', 'asd', 'asd', 'asd', 'adsasd', '2026-01-27', 1, '2026-01-23 05:15:44', '2026-01-23 05:15:44');

-- --------------------------------------------------------

--
-- Table structure for table `children`
--

CREATE TABLE `children` (
  `id` int(11) NOT NULL,
  `registrant_id` int(11) NOT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `order_index` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `children`
--

INSERT INTO `children` (`id`, `registrant_id`, `last_name`, `first_name`, `middle_name`, `suffix`, `date_of_birth`, `order_index`, `created_at`, `updated_at`) VALUES
(2, 2, 'asd', 'asd', 'asd', 'asd', '2025-12-30', 1, '2026-01-23 05:15:44', '2026-01-23 05:15:44'),
(3, 3, 'das', '132123', 'asd', NULL, '2026-01-28', 1, '2026-01-23 13:43:57', '2026-01-23 13:43:57');

-- --------------------------------------------------------

--
-- Table structure for table `registrants`
--

CREATE TABLE `registrants` (
  `id` int(11) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `date_of_birth` date NOT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `civil_status` enum('Single','Married','Widowed','Legally Separated','Others') NOT NULL,
  `nationality` varchar(100) NOT NULL,
  `place_of_birth` varchar(255) NOT NULL,
  `same_address` tinyint(1) DEFAULT 0,
  `home_address` varchar(255) NOT NULL,
  `mobile_number` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mother_last_name` varchar(100) NOT NULL,
  `mother_first_name` varchar(100) NOT NULL,
  `mother_middle_name` varchar(100) NOT NULL,
  `father_last_name` varchar(100) NOT NULL,
  `father_first_name` varchar(100) NOT NULL,
  `father_middle_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrants`
--

INSERT INTO `registrants` (`id`, `last_name`, `first_name`, `middle_name`, `date_of_birth`, `sex`, `civil_status`, `nationality`, `place_of_birth`, `same_address`, `home_address`, `mobile_number`, `email`, `mother_last_name`, `mother_first_name`, `mother_middle_name`, `father_last_name`, `father_first_name`, `father_middle_name`, `created_at`, `updated_at`) VALUES
(2, 'dasd', 'asdasdas', 'd', '2026-01-14', 'Female', 'Married', 'adacad', 'dasdasdasdasdasd', 1, 'dasdasdasdasdasd', '09224238091', 'asd@gmail.com', 'dasd', 'asd', 'asd', 'ads', 'asd', 'ads', '2026-01-23 05:15:44', '2026-01-23 05:15:44'),
(3, 'libios', 'shane', 'dadad', '2025-12-30', 'Female', 'Single', 'adacad', 'dasdasd', 1, 'dasdasd', '09224238091', 'justineshook123@gmail.com', 'dasdasdasd', 'shane', 'dasdasdas', 'libios', 'shane', 'asdasdasd', '2026-01-23 13:43:57', '2026-01-23 13:43:57');

-- --------------------------------------------------------

--
-- Table structure for table `spouses`
--

CREATE TABLE `spouses` (
  `id` int(11) NOT NULL,
  `registrant_id` int(11) NOT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `spouses`
--

INSERT INTO `spouses` (`id`, `registrant_id`, `last_name`, `first_name`, `middle_name`, `suffix`, `date_of_birth`, `created_at`, `updated_at`) VALUES
(2, 2, 'dasd', 'asd', 'asd', 'asd', '2026-01-18', '2026-01-23 05:15:44', '2026-01-23 05:15:44'),
(3, 3, 'libios', 'das', 'dasdasd', NULL, '2026-01-21', '2026-01-23 13:43:57', '2026-01-23 13:43:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `beneficiaries`
--
ALTER TABLE `beneficiaries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_registrant` (`registrant_id`),
  ADD KEY `idx_order` (`registrant_id`,`order_index`);

--
-- Indexes for table `children`
--
ALTER TABLE `children`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_registrant` (`registrant_id`),
  ADD KEY `idx_order` (`registrant_id`,`order_index`);

--
-- Indexes for table `registrants`
--
ALTER TABLE `registrants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_mobile` (`mobile_number`),
  ADD KEY `idx_last_name` (`last_name`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `spouses`
--
ALTER TABLE `spouses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_registrant` (`registrant_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `beneficiaries`
--
ALTER TABLE `beneficiaries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `children`
--
ALTER TABLE `children`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `registrants`
--
ALTER TABLE `registrants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `spouses`
--
ALTER TABLE `spouses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `beneficiaries`
--
ALTER TABLE `beneficiaries`
  ADD CONSTRAINT `beneficiaries_ibfk_1` FOREIGN KEY (`registrant_id`) REFERENCES `registrants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `children`
--
ALTER TABLE `children`
  ADD CONSTRAINT `children_ibfk_1` FOREIGN KEY (`registrant_id`) REFERENCES `registrants` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `spouses`
--
ALTER TABLE `spouses`
  ADD CONSTRAINT `spouses_ibfk_1` FOREIGN KEY (`registrant_id`) REFERENCES `registrants` (`id`) ON DELETE CASCADE;
--
-- Database: `test`
--
CREATE DATABASE IF NOT EXISTS `test` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `test`;
--
-- Database: `truckingrecords`
--
CREATE DATABASE IF NOT EXISTS `truckingrecords` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `truckingrecords`;

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `license_number` varchar(50) NOT NULL,
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `first_name`, `last_name`, `phone`, `address`, `license_number`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Pedro', 'Reyes', '09171234567', '123 Mabini St, Manila', 'DLN-987654323', 'suspended', '2025-05-30 04:37:57', '2025-05-30 21:05:50');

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
(1, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2025_05_28_004000_create_roles_table', 1),
(5, '2025_05_28_004100_create_user_statuses_table', 1),
(6, '2025_05_28_004200_create_drivers_table', 1),
(7, '2025_05_28_004300_create_trucks_table', 1),
(8, '2025_05_28_004400_reate_users_table', 1),
(9, '2025_05_28_004500_create_trips_table', 1);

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 1004, 'auth_token', '3f9f09b29102a2dfd3c6e4e860c1122daab552e146cad656f5d0bff9f6a5bfa7', '[\"*\"]', NULL, NULL, '2025-05-30 04:29:40', '2025-05-30 04:29:40'),
(2, 'App\\Models\\User', 1004, 'auth_token', 'f7e6e0078c4d0e2d4f07c1f51ae88a8f849c5d9255d5e36657765469fcd4bc26', '[\"*\"]', '2025-05-30 21:47:24', NULL, '2025-05-30 04:30:41', '2025-05-30 21:47:24'),
(3, 'App\\Models\\User', 1004, 'auth_token', '6590f22f8187fa6c897e4eb41b2cbe619844e696e923bf8cf08067d527b34e32', '[\"*\"]', '2025-05-30 06:48:20', NULL, '2025-05-30 06:43:31', '2025-05-30 06:48:20'),
(4, 'App\\Models\\User', 1005, 'auth_token', '4b2f51209d8cc8a3bb19818d88b1e5354b79d1d601e3bd2d08922f39a2286dbd', '[\"*\"]', NULL, NULL, '2025-05-30 20:21:41', '2025-05-30 20:21:41'),
(5, 'App\\Models\\User', 1006, 'auth_token', '6f2e9a900244f1db650aff03f8a6bb9ec303f4d4c2efb44ddaa5337b9b373b42', '[\"*\"]', NULL, NULL, '2025-05-30 20:39:26', '2025-05-30 20:39:26'),
(6, 'App\\Models\\User', 1006, 'auth_token', '291884707be0458cebe31fb6d509a901527075d9f1394f8284fd2eb39b8d4dbb', '[\"*\"]', '2025-05-30 21:41:14', NULL, '2025-05-30 20:57:00', '2025-05-30 21:41:14');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'ADMIN', NULL, NULL),
(2, 'DISPATCHER', NULL, NULL),
(3, 'User', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `trips`
--

CREATE TABLE `trips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `driver_id` bigint(20) UNSIGNED NOT NULL,
  `truck_id` bigint(20) UNSIGNED NOT NULL,
  `origin` varchar(255) NOT NULL,
  `destination` varchar(255) NOT NULL,
  `departure_date` date NOT NULL,
  `arrival_date` date DEFAULT NULL,
  `distance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'scheduled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trips`
--

INSERT INTO `trips` (`id`, `user_id`, `driver_id`, `truck_id`, `origin`, `destination`, `departure_date`, `arrival_date`, `distance`, `status`, `created_at`, `updated_at`) VALUES
(1, 1004, 2, 1, 'Cebu', 'Davao', '2025-06-01', '2025-06-03', 950.50, 'scheduled', '2025-05-30 06:01:16', '2025-05-30 06:01:16'),
(2, 1004, 2, 2, 'Davao', 'Manila', '2025-06-01', '2025-06-03', 950.50, 'completed', '2025-05-30 06:04:13', '2025-05-30 06:06:03'),
(3, 1004, 2, 1, 'Cebu', 'Davao', '2025-06-01', '2025-06-03', 950.50, 'scheduled', '2025-05-30 06:15:02', '2025-05-30 06:15:02'),
(4, 1004, 2, 2, 'Cebu', 'Manila', '2025-06-01', '2025-06-03', 950.50, 'completed', '2025-05-30 06:18:00', '2025-05-30 06:18:00'),
(5, 1006, 2, 3, 'Cebu', 'Davao', '2025-06-01', '2025-06-03', 950.50, 'completed', '2025-05-30 21:41:14', '2025-05-30 21:47:24');

-- --------------------------------------------------------

--
-- Table structure for table `trucks`
--

CREATE TABLE `trucks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `truck_number` varchar(50) NOT NULL,
  `make` varchar(100) NOT NULL,
  `model` varchar(100) NOT NULL,
  `year` int(11) NOT NULL,
  `capacity` decimal(8,2) NOT NULL,
  `status` enum('available','in_use','maintenance','out_of_service') NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `trucks`
--

INSERT INTO `trucks` (`id`, `truck_number`, `make`, `model`, `year`, `capacity`, `status`, `created_at`, `updated_at`) VALUES
(1, 'TRK1234', 'Isuzu', 'F-Series', 2020, 15000.00, 'available', '2025-05-30 04:53:50', '2025-05-30 04:53:50'),
(2, 'TRK9223', 'Mitsubishi', 'Fuso Canter', 2022, 10000.00, 'out_of_service', '2025-05-30 04:55:00', '2025-05-30 05:03:58'),
(3, 'TRK9012', 'Mitsubishi', 'Fuso Canter', 2022, 9000.00, 'maintenance', '2025-05-30 04:55:50', '2025-05-30 21:31:06'),
(4, 'TRK-002', 'Hino', '300 Series', 2019, 8000.00, 'maintenance', '2025-05-30 21:15:01', '2025-05-30 21:15:01'),
(5, 'TRK-003', 'Fuso', 'Canter', 2021, 12000.00, 'available', '2025-05-30 21:15:56', '2025-05-30 21:15:56');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `user_status_id` bigint(20) UNSIGNED NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role_id`, `user_status_id`, `remember_token`, `created_at`, `updated_at`) VALUES
(1003, 'shok lo', 'just@gmail.com', '123123123', 3, 1, NULL, NULL, NULL),
(1004, 'Juan Dela Cruz', 'shok@gmail.com', '$2y$10$Kbe.r7Gf3s8gYSdyKZt0UOvMCWJ9owtDzGpJ6W0Ga9lP5y8eDRKGy', 3, 1, NULL, '2025-05-30 04:29:39', '2025-05-30 04:29:39'),
(1005, 'Sholo Kolo', 'juan@example.com', '$2y$10$4eR2K1aMbRjBF3DXoiX5V.TlxRlQ6ls/6Nd1RTgNUa1tu0Oe21N0W', 3, 1, NULL, '2025-05-30 20:21:40', '2025-05-30 20:21:40'),
(1006, 'Kawi Dora', 'Kawi@gmail.com', '$2y$10$EOmiudSUC/f0Kn08dSxgW.5JS2m7i6ABe6HFpetNsVEx47o26v8J2', 3, 1, NULL, '2025-05-30 20:39:26', '2025-05-30 20:39:26');

-- --------------------------------------------------------

--
-- Table structure for table `user_statuses`
--

CREATE TABLE `user_statuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_statuses`
--

INSERT INTO `user_statuses` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'ACTIVE', NULL, NULL),
(2, 'INACTIVE', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `drivers_license_number_unique` (`license_number`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indexes for table `trips`
--
ALTER TABLE `trips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trips_user_id_foreign` (`user_id`),
  ADD KEY `trips_driver_id_foreign` (`driver_id`),
  ADD KEY `trips_truck_id_foreign` (`truck_id`);

--
-- Indexes for table `trucks`
--
ALTER TABLE `trucks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `trucks_truck_number_unique` (`truck_number`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `users_user_status_id_foreign` (`user_status_id`);

--
-- Indexes for table `user_statuses`
--
ALTER TABLE `user_statuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_statuses_name_unique` (`name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `trips`
--
ALTER TABLE `trips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `trucks`
--
ALTER TABLE `trucks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1007;

--
-- AUTO_INCREMENT for table `user_statuses`
--
ALTER TABLE `user_statuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `trips`
--
ALTER TABLE `trips`
  ADD CONSTRAINT `trips_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trips_truck_id_foreign` FOREIGN KEY (`truck_id`) REFERENCES `trucks` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `trips_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_user_status_id_foreign` FOREIGN KEY (`user_status_id`) REFERENCES `user_statuses` (`id`) ON DELETE CASCADE;
--
-- Database: `truckingtripsrecords`
--
CREATE DATABASE IF NOT EXISTS `truckingtripsrecords` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `truckingtripsrecords`;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_driver`
--

CREATE TABLE `tbl_driver` (
  `driver_id` int(20) NOT NULL,
  `full_name` varchar(50) NOT NULL,
  `license_number` varchar(50) NOT NULL,
  `contact_number` varchar(12) NOT NULL,
  `driver_image` varchar(50) NOT NULL,
  `driver_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_driver`
--

INSERT INTO `tbl_driver` (`driver_id`, `full_name`, `license_number`, `contact_number`, `driver_image`, `driver_status`) VALUES
(1002, 'Kawi Dora', 'A0-33-253978', '09278635744', 'src/driverimage/Annotation 2026-03-15 200450.png', 'ACTIVE'),
(1018, 'Ashley Palicte', 'A0-55-789456', '09244238091', 'src/driverimage/Annotation 2026-03-15 200419.png', 'ACTIVE');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_trip`
--

CREATE TABLE `tbl_trip` (
  `trip_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `truck_id` int(11) NOT NULL,
  `u_id` int(20) NOT NULL,
  `description` varchar(50) NOT NULL,
  `weight` varchar(50) NOT NULL,
  `start_location` varchar(50) NOT NULL,
  `end_location` varchar(50) NOT NULL,
  `departure_date` varchar(50) NOT NULL,
  `arrival_date` varchar(50) NOT NULL,
  `distance` varchar(12) NOT NULL,
  `status` varchar(50) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_trip`
--

INSERT INTO `tbl_trip` (`trip_id`, `driver_id`, `truck_id`, `u_id`, `description`, `weight`, `start_location`, `end_location`, `departure_date`, `arrival_date`, `distance`, `status`, `timestamp`) VALUES
(1, 1002, 1001, 80, '', '3,000kg', 'Bulacao, Talisay City, Cebu', 'Inayagan, City of Naga, Cebu', '2025-05-09', '2025-05-09', 'basta layo', 'SUCCESSFUL', '2025-05-30 09:17:05'),
(5, 0, 0, 0, 'adad', 'ad', 'dad', 'adad', 'ada', 'da', 'dada', 'SUCCESSFUL', '2025-05-30 09:17:05'),
(6, 1018, 1002, 80, 'dad', 'adada', 'pardo', 'bato', '08-03-2026 14:30', '08-03-2026 14:30', 'dada', 'SUCCESSFUL', '2025-05-30 09:17:05'),
(7, 1002, 1002, 80, 'yehey', 'das', 'naga', 'bulacao', '08-03-2026 14:30', '08-03-2026 14:30', 'asdasd', 'SUCCESSFUL', '2025-05-30 09:17:05'),
(8, 1018, 1002, 80, 'dad', 'adada', 'ada', 'dada', '08-03-2026 14:30', '08-03-2026 14:30', 'dada', 'SUCCESSFUL', '2026-03-09 08:58:08'),
(9, 1018, 1002, 80, 'dad', 'adada', 'ada', 'dada', '08-03-2026 14:30', '08-03-2026 23:30', 'dada', 'SUCCESSFUL', '2026-03-09 08:58:46'),
(10, 1018, 1002, 80, 'dad', 'adada', 'ada', 'dada', '08-03-2026 14:30', '08-03-2026 23:30', 'dada', 'SUCCESSFUL', '2026-03-11 00:43:33'),
(11, 1018, 1002, 80, 'dadaana', 'adada', 'ada', 'dada', '08-03-2026 14:30', '08-03-2026 23:30', 'dada', 'SUCCESSFUL', '2026-03-11 00:46:06'),
(12, 1018, 1002, 80, 'dad', 'adada', 'adaaa', 'dada', '08-03-2026 14:30', '08-03-2026 23:30', 'dada', 'SUCCESSFUL', '2026-03-11 00:49:50'),
(13, 1002, 1003, 85, 'sabon', '31kg', 'mingla', 'tabunok', '08-03-2026 14:30', '08-03-2026 14:30', '30', 'PENDING', '2026-03-15 13:35:32');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_truck`
--

CREATE TABLE `tbl_truck` (
  `truck_id` int(20) NOT NULL,
  `plate_number` varchar(50) NOT NULL,
  `model` varchar(50) NOT NULL,
  `capacity` varchar(12) NOT NULL,
  `truck_image` varchar(50) NOT NULL,
  `truck_status` varchar(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_truck`
--

INSERT INTO `tbl_truck` (`truck_id`, `plate_number`, `model`, `capacity`, `truck_image`, `truck_status`) VALUES
(1001, 'GDN 9052', 'ELF', '8,000 kg', 'src/truckimage/Annotation 2026-03-15 200733.png', 'ACTIVE'),
(1002, 'GAM 1780', 'ELF', '4,800 kg', 'src/truckimage/Annotation 2026-03-15 200813.png', 'ACTIVE'),
(1003, 'GAM 8080', 'FORWARD', '10,500 kg', 'src/truckimage/Annotation 2026-03-15 200841.png', 'ACTIVE'),
(1006, 'GAM 1231', 'L300', '1,000 kg', 'src/truckimage/123123.jpg', 'ACTIVE');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `u_id` int(20) NOT NULL,
  `u_name` varchar(50) NOT NULL,
  `u_email` varchar(50) NOT NULL,
  `u_number` varchar(12) NOT NULL,
  `u_username` varchar(50) NOT NULL,
  `u_password` varchar(150) NOT NULL,
  `u_image` varchar(255) DEFAULT NULL,
  `u_status` varchar(50) NOT NULL,
  `u_type` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`u_id`, `u_name`, `u_email`, `u_number`, `u_username`, `u_password`, `u_image`, `u_status`, `u_type`) VALUES
(80, 'justinejustine', 'koki@gmail.com', '09224238091', 'justinejustine', 'epqTqT5POCS3vo+azUOJT3ayd25MM7u16xzxukvqrwE=', 'src/userimages/choy ng ako.jpg', 'ACTIVE', 'USER'),
(85, 'adadadsadasd', 'adsddw@gmail.com', '09123456788', 'Marivic143', 'epqTqT5POCS3vo+azUOJT3ayd25MM7u16xzxukvqrwE=', 'src/userimages/shane3.jpg', 'ACTIVE', 'ADMIN'),
(87, 'Shane Plaicte Libios', 'asdasda@gmail.com', '09224238091', 'cheche', 'epqTqT5POCS3vo+azUOJT3ayd25MM7u16xzxukvqrwE=', 'src/userimages/memo.jpg', 'ACTIVE', 'ADMIN'),
(88, 'shok', 'justine@gmail.com', '09224238091', 'shok', 'epqTqT5POCS3vo+azUOJT3ayd25MM7u16xzxukvqrwE=', 'src/userimages/a52bc2a5b800d9a2032f3fabb4d3a02b.jpg', 'ACTIVE', 'USER');

-- --------------------------------------------------------

--
-- Table structure for table `user_action_logs`
--

CREATE TABLE `user_action_logs` (
  `log_id` int(11) NOT NULL,
  `timestamp` datetime NOT NULL DEFAULT current_timestamp(),
  `u_id` int(100) NOT NULL,
  `user_fullname` varchar(100) NOT NULL,
  `action` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_action_logs`
--

INSERT INTO `user_action_logs` (`log_id`, `timestamp`, `u_id`, `user_fullname`, `action`) VALUES
(1, '2025-05-24 16:27:19', 80, 'justinejustine', 'Added a new driver: Cheche Libios'),
(2, '2025-05-24 18:05:11', 80, 'justinejustine', 'Updated driver: Jerry Gwapo'),
(3, '2025-05-24 18:07:34', 80, 'justinejustine', 'Updated driver: Jerry Gwapo'),
(4, '2025-05-25 10:57:01', 80, 'justinejustine', 'Added a new driver: Ashley Palicte'),
(6, '2025-05-25 11:03:00', 80, 'justinejustine', 'Deleted driver: Jerry Gwapo (ID: 1013)'),
(7, '2025-05-25 11:10:59', 80, 'justinejustine', 'Added a new driver: Ako Gaprogram'),
(8, '2025-05-25 11:11:35', 80, 'justinejustine', 'Updated driver: Ako Gaprogram'),
(9, '2025-05-25 11:12:14', 80, 'justinejustine', 'Updated driver: Ashley Palictes'),
(10, '2025-05-25 11:13:55', 80, 'justinejustine', 'Deleted driver: Ako Gaprogram (ID: 1019)'),
(11, '2025-05-25 11:30:43', 80, 'justinejustine', 'Admin Deleted a User Account successfully'),
(12, '2025-05-25 11:31:24', 80, 'justinejustine', 'Admin Deleted a User Account successfully'),
(13, '2025-05-25 11:32:47', 80, 'justinejustine', 'Added a new User: adawdawda'),
(14, '2025-05-25 11:34:28', 80, 'justinejustine', 'Added a new User: adawdasswww'),
(15, '2025-05-25 11:35:22', 80, 'justinejustine', 'Updated User: adawdasswww'),
(16, '2025-05-25 11:35:37', 80, 'justinejustine', 'Admin Deleted a User Account successfully'),
(17, '2025-05-25 11:37:46', 80, 'justinejustine', 'Admin Deleted a User Account successfully'),
(18, '2025-05-25 12:02:51', 80, 'justinejustine', 'Updated Truck: GDN 9056'),
(19, '2025-05-25 12:08:14', 80, 'justinejustine', 'Updated Truck: GDN 9056'),
(20, '2025-05-25 12:11:32', 80, 'justinejustine', 'Updated Truck: GAM 8080'),
(21, '2025-05-25 12:21:14', 80, 'justinejustine', 'Updated Truck: GAM 8080'),
(22, '2025-05-25 12:24:55', 80, 'justinejustine', 'Admin Updated a Truck successfully:: GAM 8080'),
(23, '2025-05-30 17:12:46', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(24, '2026-03-08 21:37:21', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(25, '2026-03-08 21:40:28', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(26, '2026-03-08 21:44:08', 85, 'adadadsadasd', 'User Log in successfully: adadadsadasd'),
(27, '2026-03-09 06:50:03', 85, 'adadadsadasd', 'User Log in successfully: adadadsadasd'),
(28, '2026-03-09 06:54:17', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(29, '2026-03-09 06:55:43', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(30, '2026-03-09 06:56:49', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(31, '2026-03-09 07:00:23', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(32, '2026-03-09 07:07:40', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(33, '2026-03-09 07:10:46', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(34, '2026-03-09 07:17:06', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(35, '2026-03-09 07:17:50', 87, 'cheche iro', 'Admin Updated a Truck successfully:: GAM 1780'),
(36, '2026-03-09 07:36:04', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(37, '2026-03-09 07:36:47', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(38, '2026-03-09 07:39:04', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(39, '2026-03-09 07:42:37', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(40, '2026-03-09 07:44:50', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(41, '2026-03-09 07:51:11', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(42, '2026-03-09 07:53:05', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(43, '2026-03-09 07:53:57', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(44, '2026-03-09 07:58:18', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(45, '2026-03-09 08:01:29', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(46, '2026-03-09 08:02:18', 80, 'justinejustine', 'User Log in successfully: justinejustine'),
(47, '2026-03-09 08:06:25', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(48, '2026-03-09 08:07:10', 85, 'adadadsadasd', 'User Log in successfully: adadadsadasd'),
(49, '2026-03-09 08:08:21', 85, 'adadadsadasd', 'User Log in successfully: adadadsadasd'),
(50, '2026-03-09 08:09:37', 85, 'adadadsadasd', 'User Log in successfully: adadadsadasd'),
(51, '2026-03-09 08:21:47', 85, 'adadadsadasd', 'User Log in successfully: adadadsadasd'),
(52, '2026-03-09 08:27:01', 85, 'adadadsadasd', 'User Log in successfully: adadadsadasd'),
(53, '2026-03-09 08:29:34', 85, 'adadadsadasd', 'User Log in successfully: adadadsadasd'),
(54, '2026-03-09 08:30:02', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(55, '2026-03-09 09:03:31', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(56, '2026-03-09 09:12:01', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(57, '2026-03-09 09:56:38', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(58, '2026-03-09 09:58:58', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(59, '2026-03-09 10:57:12', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(60, '2026-03-09 11:45:25', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(61, '2026-03-09 11:49:30', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(62, '2026-03-09 11:50:47', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(63, '2026-03-09 12:20:38', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(64, '2026-03-09 12:27:00', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(65, '2026-03-09 12:34:04', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(66, '2026-03-09 12:39:14', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(67, '2026-03-09 12:45:47', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(68, '2026-03-09 12:46:11', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(69, '2026-03-09 12:47:48', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(70, '2026-03-09 13:14:59', 87, 'cheche iro', 'User Log in successfully: cheche iro'),
(71, '2026-03-09 13:16:47', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(72, '2026-03-09 13:21:41', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(73, '2026-03-09 13:26:46', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(74, '2026-03-09 13:30:43', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(75, '2026-03-09 13:31:56', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(76, '2026-03-09 13:37:04', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(77, '2026-03-09 13:59:01', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(78, '2026-03-09 14:04:11', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(79, '2026-03-09 14:11:51', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(80, '2026-03-09 14:12:14', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(81, '2026-03-09 14:42:14', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(82, '2026-03-09 14:43:20', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(83, '2026-03-09 14:50:03', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(84, '2026-03-09 14:50:57', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(85, '2026-03-09 14:55:05', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(86, '2026-03-09 14:56:19', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(87, '2026-03-09 14:57:14', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(88, '2026-03-09 14:58:32', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(89, '2026-03-09 15:00:00', 87, 'Shane Libios', 'User Log in successfully: Shane Libios'),
(90, '2026-03-09 15:00:16', 87, 'Shane Libios', 'Updated User Account: Shane Plaicte Libios'),
(91, '2026-03-09 15:01:11', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(92, '2026-03-09 15:02:02', 87, 'Shane Plaicte Libios', 'Updated User Account: Shane Plaicte Libios'),
(93, '2026-03-09 15:03:13', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(94, '2026-03-09 15:04:01', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(95, '2026-03-09 15:05:38', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(96, '2026-03-09 15:07:14', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(97, '2026-03-09 15:21:50', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(98, '2026-03-09 15:29:47', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(99, '2026-03-09 15:30:58', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(100, '2026-03-09 15:34:57', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(101, '2026-03-09 15:35:24', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(102, '2026-03-09 15:35:57', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(103, '2026-03-09 15:41:28', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(104, '2026-03-09 15:42:00', 87, 'Shane Plaicte Libios', 'Updated User Account: Shane Plaicte Libios'),
(105, '2026-03-09 15:48:56', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(106, '2026-03-09 15:55:34', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(107, '2026-03-09 15:56:05', 87, 'Shane Plaicte Libios', 'Updated User Account: Shane Plaicte Libios'),
(108, '2026-03-09 15:56:17', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(109, '2026-03-09 15:57:39', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(110, '2026-03-09 15:58:11', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(111, '2026-03-09 16:02:18', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(112, '2026-03-09 16:02:53', 87, 'Shane Plaicte Libios', 'Updated User Account: Shane Plaicte Libios'),
(113, '2026-03-09 16:04:17', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(114, '2026-03-09 16:13:44', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(115, '2026-03-09 16:14:32', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(116, '2026-03-09 16:16:14', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(117, '2026-03-09 16:18:09', 87, 'Shane Plaicte Libios', 'Updated User Account: Shane Plaicte Libios'),
(118, '2026-03-09 16:18:41', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(119, '2026-03-09 16:19:30', 87, 'Shane Plaicte Libios', 'Admin Upadted a User Account successfully: shok'),
(120, '2026-03-09 16:20:19', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(121, '2026-03-09 16:20:40', 87, 'Shane Plaicte Libios', 'Admin Upadted a User Account successfully: shok'),
(122, '2026-03-09 16:20:52', 88, 'shok', 'User Log in successfully: shok'),
(123, '2026-03-09 16:22:56', 88, 'shok', 'User Log in successfully: shok'),
(124, '2026-03-09 16:23:12', 88, 'shok', 'User Log in successfully: shok'),
(125, '2026-03-09 16:23:41', 88, 'shok', 'User Log in successfully: shok'),
(126, '2026-03-09 16:26:55', 88, 'shok', 'User Log in successfully: shok'),
(127, '2026-03-09 16:30:47', 88, 'shok', 'User Log in successfully: shok'),
(128, '2026-03-09 16:35:10', 88, 'shok', 'User Log in successfully: shok'),
(129, '2026-03-09 16:36:12', 88, 'shok', 'User Log in successfully: shok'),
(130, '2026-03-09 16:38:55', 88, 'shok', 'User Log in successfully: shok'),
(131, '2026-03-09 16:40:17', 88, 'shok', 'User Log in successfully: shok'),
(132, '2026-03-09 16:42:33', 88, 'shok', 'User Log in successfully: shok'),
(133, '2026-03-09 16:43:48', 88, 'shok', 'User Log in successfully: shok'),
(134, '2026-03-09 16:44:20', 88, 'shok', 'User Log in successfully: shok'),
(135, '2026-03-09 16:49:16', 88, 'shok', 'User Log in successfully: shok'),
(136, '2026-03-09 16:49:19', 88, 'shok', 'Updated User Account: shok'),
(137, '2026-03-09 16:50:17', 88, 'shok', 'User Log in successfully: shok'),
(138, '2026-03-09 16:52:32', 88, 'shok', 'User Log in successfully: shok'),
(139, '2026-03-09 16:52:39', 88, 'shok', 'Updated User Account: shok'),
(140, '2026-03-09 16:53:20', 88, 'shok', 'User Log in successfully: shok'),
(141, '2026-03-09 16:56:05', 88, 'shok', 'User Log in successfully: shok'),
(142, '2026-03-09 16:58:08', 88, 'shok', 'Admin added a new Trip successfully'),
(143, '2026-03-09 16:58:46', 88, 'shok', 'Admin added a new Trip successfully'),
(144, '2026-03-11 08:40:42', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(145, '2026-03-11 08:41:53', 88, 'shok', 'User Log in successfully: shok'),
(146, '2026-03-11 08:42:40', 88, 'shok', 'User Log in successfully: shok'),
(147, '2026-03-11 08:43:33', 88, 'shok', 'Admin added a new Trip successfully'),
(148, '2026-03-11 08:45:46', 88, 'shok', 'User Log in successfully: shok'),
(149, '2026-03-11 08:46:06', 88, 'shok', 'Admin added a new Trip successfully'),
(150, '2026-03-11 08:47:56', 88, 'shok', 'User Log in successfully: shok'),
(151, '2026-03-11 08:49:50', 88, 'shok', 'Admin added a new Trip successfully'),
(152, '2026-03-15 19:54:33', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(153, '2026-03-15 19:55:28', 88, 'shok', 'User Log in successfully: shok'),
(154, '2026-03-15 19:55:58', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(155, '2026-03-15 19:58:04', 87, 'Shane Plaicte Libios', 'Admin Updated a Truck successfully:: GAM 8080'),
(156, '2026-03-15 20:09:35', 88, 'shok', 'User Log in successfully: shok'),
(157, '2026-03-15 20:11:22', 88, 'shok', 'User Log in successfully: shok'),
(158, '2026-03-15 20:12:14', 85, 'adadadsadasd', 'User Log in successfully: adadadsadasd'),
(159, '2026-03-15 20:13:10', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(160, '2026-03-15 20:14:33', 87, 'Shane Plaicte Libios', 'Admin Update a Driver successfully: Ashley Palicte'),
(161, '2026-03-15 20:15:03', 87, 'Shane Plaicte Libios', 'Admin Update a Driver successfully: Ashley Palicte'),
(162, '2026-03-15 20:21:42', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(163, '2026-03-15 20:22:06', 87, 'Shane Plaicte Libios', 'Admin Update a Driver successfully: Kawi Dora'),
(164, '2026-03-15 20:22:51', 87, 'Shane Plaicte Libios', 'Admin Update a Driver successfully: Kawi Dora'),
(165, '2026-03-15 20:23:24', 87, 'Shane Plaicte Libios', 'Admin Update a Driver successfully: Kawi Dora'),
(166, '2026-03-15 20:23:43', 87, 'Shane Plaicte Libios', 'Admin Update a Driver successfully: Ashley Palicte'),
(167, '2026-03-15 20:24:35', 87, 'Shane Plaicte Libios', 'Admin Updated a Truck successfully:: GDN 9052'),
(168, '2026-03-15 20:24:57', 87, 'Shane Plaicte Libios', 'Admin Updated a Truck successfully:: GAM 1780'),
(169, '2026-03-15 20:25:29', 87, 'Shane Plaicte Libios', 'Admin Updated a Truck successfully:: GAM 8080'),
(170, '2026-03-15 20:36:34', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(171, '2026-03-15 20:39:51', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(172, '2026-03-15 20:41:47', 88, 'shok', 'User Log in successfully: shok'),
(173, '2026-03-15 20:42:37', 88, 'shok', 'User Log in successfully: shok'),
(174, '2026-03-15 20:43:01', 88, 'shok', 'Admin Updated a Trip successfully:: dadaaaaaa'),
(175, '2026-03-15 20:43:17', 88, 'shok', 'Admin Updated a Trip successfully:: wakalog'),
(176, '2026-03-15 20:43:35', 88, 'shok', 'Admin Updated a Trip successfully:: dad'),
(177, '2026-03-15 20:43:58', 88, 'shok', 'Admin Updated a Trip successfully:: sdadas'),
(178, '2026-03-15 20:44:18', 88, 'shok', 'Admin Updated a Trip successfully:: wakalog'),
(179, '2026-03-15 20:48:02', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(180, '2026-03-15 20:48:44', 87, 'Shane Plaicte Libios', 'Admin Updated a Trip successfully:: wkalog'),
(181, '2026-03-15 20:49:33', 87, 'Shane Plaicte Libios', 'Admin Updated a Trip successfully:: skiringki'),
(182, '2026-03-15 20:50:29', 87, 'Shane Plaicte Libios', 'Admin Updated a Trip successfully:: sdadasaaaa'),
(183, '2026-03-15 20:50:52', 87, 'Shane Plaicte Libios', 'Admin Updated a Trip successfully:: dad'),
(184, '2026-03-15 20:51:54', 87, 'Shane Plaicte Libios', 'Admin Update a Driver successfully: Kawi Dora'),
(185, '2026-03-15 20:52:53', 87, 'Shane Plaicte Libios', 'Admin Updated a Trip successfully:: kamang brad'),
(186, '2026-03-15 21:07:50', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(187, '2026-03-15 21:08:37', 87, 'Shane Plaicte Libios', 'Admin Updated a Trip successfully:: hahay'),
(188, '2026-03-15 21:16:01', 88, 'shok', 'User Log in successfully: shok'),
(189, '2026-03-15 21:16:21', 88, 'shok', 'Admin Updated a Trip successfully:: sdadas'),
(190, '2026-03-15 21:18:12', 88, 'shok', 'User Log in successfully: shok'),
(191, '2026-03-15 21:19:10', 88, 'shok', 'Admin Updated a Trip successfully:: sdadas'),
(192, '2026-03-15 21:20:40', 88, 'shok', 'User Log in successfully: shok'),
(193, '2026-03-15 21:21:20', 88, 'shok', 'Admin Updated a Trip successfully:: sdadas'),
(194, '2026-03-15 21:22:52', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(195, '2026-03-15 21:23:08', 87, 'Shane Plaicte Libios', 'Admin Updated a Trip successfully:: sdadas'),
(196, '2026-03-15 21:27:03', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(197, '2026-03-15 21:27:33', 87, 'Shane Plaicte Libios', 'Admin Updated a Trip successfully:: sdadas'),
(198, '2026-03-15 21:27:56', 87, 'Shane Plaicte Libios', 'Admin Updated a Trip successfully:: sdadas'),
(199, '2026-03-15 21:30:06', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(200, '2026-03-15 21:30:52', 87, 'Shane Plaicte Libios', 'Admin Updated a Trip successfully:: yehey'),
(201, '2026-03-15 21:32:15', 88, 'shok', 'User Log in successfully: shok'),
(202, '2026-03-15 21:33:30', 88, 'shok', 'Admin Updated a Trip successfully:: dad'),
(203, '2026-03-15 21:34:15', 88, 'shok', 'User Log in successfully: shok'),
(204, '2026-03-15 21:35:32', 88, 'shok', 'Admin added a new Trip successfully'),
(205, '2026-03-15 21:36:23', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios'),
(206, '2026-04-08 21:01:17', 88, 'shok', 'User Log in successfully: shok'),
(207, '2026-04-08 21:35:59', 88, 'shok', 'User Log in successfully: shok'),
(208, '2026-04-08 21:51:00', 87, 'Shane Plaicte Libios', 'User Log in successfully: Shane Plaicte Libios');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_driver`
--
ALTER TABLE `tbl_driver`
  ADD PRIMARY KEY (`driver_id`);

--
-- Indexes for table `tbl_trip`
--
ALTER TABLE `tbl_trip`
  ADD PRIMARY KEY (`trip_id`),
  ADD KEY `uid` (`u_id`),
  ADD KEY `driverid` (`driver_id`),
  ADD KEY `truckid` (`truck_id`);

--
-- Indexes for table `tbl_truck`
--
ALTER TABLE `tbl_truck`
  ADD PRIMARY KEY (`truck_id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`u_id`);

--
-- Indexes for table `user_action_logs`
--
ALTER TABLE `user_action_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `idx_user_id` (`u_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_timestamp` (`timestamp`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_driver`
--
ALTER TABLE `tbl_driver`
  MODIFY `driver_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1020;

--
-- AUTO_INCREMENT for table `tbl_trip`
--
ALTER TABLE `tbl_trip`
  MODIFY `trip_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_truck`
--
ALTER TABLE `tbl_truck`
  MODIFY `truck_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1007;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `u_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `user_action_logs`
--
ALTER TABLE `user_action_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
