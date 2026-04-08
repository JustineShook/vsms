-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 07, 2026 at 04:59 AM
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
-- Database: `mss`
--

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
  `status` enum('pending','assigned','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_emergency_requests`
--

INSERT INTO `customer_emergency_requests` (`id`, `customer_id`, `assigned_mechanic_id`, `latitude`, `longitude`, `issue_description`, `status`, `created_at`) VALUES
(35, 1, 2, 10.27032100, 123.84542200, 'buga tunga sa dalan', 'assigned', '2026-03-06 06:00:03'),
(36, 1, 2, 10.27115600, 123.84634500, 'buto ang ligid', 'assigned', '2026-03-08 10:44:21'),
(37, 1, 2, 10.26911900, 123.84460700, 'Overheat', 'assigned', '2026-03-11 00:36:13'),
(38, 1, 2, 10.27000000, 123.84000000, 'sadasdasd', 'assigned', '2026-03-15 10:10:30'),
(39, 1, NULL, 10.27000000, 123.84000000, 'saba ang makina', 'pending', '2026-04-06 11:28:14');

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
(7, 2, 'Engine Repair', 'service'),
(8, 2, 'Oil Change', 'service'),
(9, 2, 'AC Service', 'service');

-- --------------------------------------------------------

--
-- Table structure for table `mechanic_vehicle_specialties`
--

CREATE TABLE `mechanic_vehicle_specialties` (
  `id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `vehicle_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(114, 1, 'Your emergency request has been sent. A mechanic will contact you shortly.', 1, '2026-04-06 11:28:14', 'service');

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
(71, 1, 2, 10, 'Engine Repair', 'saba ang makina', 'pending', NULL, '2026-04-17 18:24:00', 10.27000000, 123.84000000, '2026-04-06 10:27:15');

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
  ADD KEY `idx_emergency_status` (`status`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `mechanic_vehicle_specialties`
--
ALTER TABLE `mechanic_vehicle_specialties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `service_photos`
--
ALTER TABLE `service_photos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
  ADD CONSTRAINT `customer_emergency_requests_ibfk_2` FOREIGN KEY (`assigned_mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE SET NULL;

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
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
