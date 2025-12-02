-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 18, 2025 at 11:14 AM
-- Server version: 8.0.42-0ubuntu0.20.04.1
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cjieb`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `salon_id` int DEFAULT NULL,
  `service_id` int DEFAULT NULL,
  `appointment_time` datetime NOT NULL,
  `status` enum('scheduled','canceled','completed') COLLATE utf8mb4_general_ci DEFAULT 'scheduled',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `stylist_id` int NOT NULL,
  `canceled_at` datetime DEFAULT NULL,
  `cancellation_reason` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `user_id`, `salon_id`, `service_id`, `appointment_time`, `status`, `created_at`, `stylist_id`, `canceled_at`, `cancellation_reason`) VALUES
(60, 16, 3, NULL, '2025-06-25 12:00:00', 'canceled', '2025-06-16 12:47:20', 16, '2025-06-16 14:50:04', 'Otkazivanje oslobodjeno'),
(61, 16, 4, NULL, '2025-06-26 12:00:00', 'canceled', '2025-06-17 14:11:02', 17, '2025-06-18 09:50:45', 'Sorry'),
(63, 16, 8, NULL, '2025-06-28 12:00:00', 'scheduled', '2025-06-17 14:11:44', 21, NULL, NULL),
(64, 58, 4, NULL, '2025-06-26 12:00:00', 'canceled', '2025-06-18 01:44:22', 17, '2025-06-18 03:44:32', 'Zuriosam jako'),
(65, 59, 3, NULL, '2025-06-27 12:00:00', 'canceled', '2025-06-18 07:49:22', 15, '2025-06-18 09:49:56', 'Izvinjavam se'),
(66, 16, 3, NULL, '2025-06-19 12:00:00', 'canceled', '2025-06-18 08:42:16', 15, '2025-06-18 10:44:37', 'necu stici'),
(67, 16, 3, NULL, '2025-06-19 12:00:00', 'scheduled', '2025-06-18 08:43:36', 15, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `appointment_services`
--

CREATE TABLE `appointment_services` (
  `id` int NOT NULL,
  `appointment_id` int NOT NULL,
  `service_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment_services`
--

INSERT INTO `appointment_services` (`id`, `appointment_id`, `service_id`) VALUES
(18, 60, 1),
(19, 60, 3),
(20, 61, 14),
(21, 61, 15),
(24, 63, 22),
(25, 64, 14),
(26, 64, 15),
(27, 65, 1),
(28, 66, 4),
(29, 66, 5),
(30, 66, 6),
(31, 67, 1),
(32, 67, 3),
(33, 67, 4);

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `action_type` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `entity_type` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `entity_id` int DEFAULT NULL,
  `message` text COLLATE utf8mb4_general_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `role` varchar(20) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action_type`, `entity_type`, `entity_id`, `message`, `ip_address`, `user_agent`, `created_at`, `role`) VALUES
(56, 15, 'CANCEL_APPOINTMENT', 'appointment', 73, 'User je otkazao termin sa ID-jem 73. Razlog: asd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 15:11:19', 'user'),
(57, 15, 'CANCEL_APPOINTMENT', 'appointment', 74, 'User je otkazao termin sa ID-jem 74. Razlog: zx', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 15:15:55', 'user'),
(58, 5, 'CANCEL_APPOINTMENT', 'appointment', 78, 'Salon sa ID-jem 5 je otkazao termin ID 78. Razlog: asd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 15:31:07', 'salon'),
(59, 15, 'ADD_APPOINTMENT', 'appointment', 80, 'User je zakazao termin ID 80 za datum 2025-06-18 12:00.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:00:21', 'user'),
(60, 15, 'CANCEL_APPOINTMENT', 'appointment', 80, 'User je otkazao termin sa ID-jem 80. Razlog: asd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:01:25', 'user'),
(61, 15, 'UPDATE_PROFILE', 'user', 15, 'User je ažurirao podatke profila (ID korisnika: 15).', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:03:30', 'user'),
(62, 16, 'UPDATE_PROFILE', 'user', 16, 'User je ažurirao podatke profila (ID korisnika: 16).', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:04:36', 'user'),
(63, 15, 'FORGOT_PASSWORD_REQUEST', 'user', 15, 'Korisnik je zatražio reset lozinke.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:07:50', 'Korisnik'),
(64, 15, 'FORGOT_PASSWORD_REQUEST', 'user', 15, 'Korisnik je zatražio reset lozinke.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:07:55', 'Korisnik'),
(65, 23, 'CANCEL_APPOINTMENT', 'appointment', 77, 'Admin je otkazao termin sa ID-jem 77. Razlog: asd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:09:47', 'admin'),
(66, 23, 'ADD_OWNER', 'user', 47, 'Admin dodao vlasnika: noviii@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:11:54', 'admin'),
(67, 23, 'ADD_SALON', 'salon', 12, 'Salon \'audit\' dodat', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:18:24', 'admin'),
(68, 23, 'EDIT_SALON', 'salon', 12, 'Salon ID 12 izmenjen', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:21:33', 'admin'),
(69, 23, 'TOGGLE_SALON', 'salon', 12, 'Salon ID 12 deaktiviran', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:22:11', 'admin'),
(70, 23, 'TOGGLE_SALON', 'salon', 12, 'Salon ID 12 aktiviran', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:22:16', 'admin'),
(71, 23, 'DELETE_SALON', 'salon', 12, 'Salon \'audit\' obrisan od strane admina.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:22:20', 'admin'),
(72, 23, 'ADD_SALON', 'salon', 13, 'Salon \'audit\' dodat', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:22:38', 'admin'),
(73, 23, 'ADD_SALON', 'salon', 14, 'Salon \'Proba\' dodat', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:24:17', 'admin'),
(74, 23, 'DELETE_SALON', 'salon', 13, 'Salon \'audit\' obrisan od strane admina.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:24:55', 'admin'),
(75, 23, 'DELETE_SALON', 'salon', 14, 'Salon \'Proba\' obrisan od strane admina.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:24:57', 'admin'),
(76, 23, 'ADD_SALON', 'salon', 15, 'Salon \'audit\' dodat', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:25:04', 'admin'),
(77, 23, 'ASSIGN_SALON', 'salon', 15, 'Dodeljen salon ID 15 vlasniku ID 46', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:25:32', 'admin'),
(78, 23, 'ADD_SERVICE', 'service', 22, 'Admin dodao uslugu \'Proba\' (ID: 22, cena: 123, trajanje: 12 min) u salon ID: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:26:44', 'admin'),
(79, 23, 'DELETE_SERVICE', 'service', 22, 'Admin obrisao uslugu \'Proba\' (ID: 22) iz salona ID: 3', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:26:52', 'admin'),
(80, 23, 'DISABLE_OWNER_LOGIN', 'user', 47, 'Admin je onemogućio pristup vlasniku sa ID: 47', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:30:05', 'admin'),
(81, 23, 'ENABLE_OWNER_LOGIN', 'user', 47, 'Admin je omogućio pristup vlasniku sa ID: 47', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:30:12', 'admin'),
(82, 23, 'ENABLE_OWNER_LOGIN', 'user', 47, 'Admin je omogućio pristup vlasniku sa ID: 47', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:30:20', 'admin'),
(83, 23, 'ENABLE_OWNER_LOGIN', 'user', 47, 'Admin je omogućio pristup vlasniku sa ID: 47', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:32:19', 'admin'),
(84, 23, 'DISABLE_OWNER_LOGIN', 'user', 47, 'Admin je onemogućio pristup vlasniku sa ID: 47', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:32:23', 'admin'),
(85, 23, 'ENABLE_OWNER_LOGIN', 'user', 47, 'Admin je omogućio pristup vlasniku sa ID: 47', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 16:32:46', 'admin'),
(86, 23, 'UPDATE_PROFILE', 'user', 23, 'Admin je ažurirao podatke profila (ID korisnika: 23).', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 18:04:31', 'admin'),
(87, 12, 'ADD_SERVICE', 'service', 24, 'Vlasnik je dodao novu uslugu: Proba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 18:16:57', 'owner'),
(88, 12, 'UPDATE_SERVICE', 'service', 24, 'Vlasnik je ažurirao uslugu: Proba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 18:17:14', 'owner'),
(89, 12, 'DELETE_SERVICE', 'service', 24, 'Vlasnik je obrisao uslugu: Proba', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 18:17:22', 'owner'),
(90, 15, 'ADD_APPOINTMENT', 'appointment', 81, 'User je zakazao termin ID 81 za datum 2025-06-25 12:00.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 18:19:11', 'user'),
(91, 15, 'ADD_APPOINTMENT', 'appointment', 82, 'User je zakazao termin ID 82 za datum 2025-07-25 12:00.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 18:19:29', 'user'),
(92, 5, 'CANCEL_APPOINTMENT', 'appointment', 81, 'Owner je otkazao termin ID 81. Razlog: asd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 18:19:50', 'owner'),
(93, 23, 'DELETE_SALON', 'salon', 15, 'Salon \'audit\' obrisan od strane admina.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 19:39:27', 'admin'),
(94, 23, 'ADD_OWNER', 'user', 48, 'Admin dodao vlasnika: DuskoKrtola@gmail.com', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:34:11', 'admin'),
(95, 23, 'ADD_SALON', 'salon', 16, 'Salon \'Proba\' dodat', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:34:53', 'admin'),
(96, 23, 'ASSIGN_SALON', 'salon', 16, 'Dodeljen salon ID 16 vlasniku ID 48', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:35:03', 'admin'),
(97, 23, 'ADD_SERVICE', 'service', 25, 'Admin dodao uslugu \'Proba\' (ID: 25, cena: 123, trajanje: 12 min) u salon ID: 16', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:35:19', 'admin'),
(98, 23, 'DELETE_SERVICE', 'service', 25, 'Admin obrisao uslugu \'Proba\' (ID: 25) iz salona ID: 16', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:35:31', 'admin'),
(99, 23, 'ASSIGN_STYLIST', 'user', NULL, 'Korisnik \'Nepoznat\' je dodeljen kao frizer salonu \'Nepoznat\' i dodat u tabelu stylist.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:42:45', 'admin'),
(100, 23, 'ASSIGN_STYLIST', 'user', NULL, 'Korisnik \'Nepoznat\' je dodeljen kao frizer salonu \'Nepoznat\' i dodat u tabelu stylist.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:43:19', 'admin'),
(101, 23, 'ASSIGN_STYLIST', 'user', 18, 'Korisnik \'csaba@gmail.com\' je dodeljen kao frizer salonu \'Proba\' i dodat u tabelu stylist.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:47:10', 'admin'),
(102, 23, 'ASSIGN_STYLIST', 'user', 13, 'Korisnik \'svetlana@gmail.com\' je dodeljen kao frizer salonu \'Proba\' i dodat u tabelu stylist.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:47:25', 'admin'),
(103, 23, 'DISABLE_OWNER_LOGIN', 'user', 48, 'Admin je onemogućio pristup vlasniku sa ID: 48', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:48:05', 'admin'),
(104, 23, 'ENABLE_OWNER_LOGIN', 'user', 48, 'Admin je omogućio pristup vlasniku sa ID: 48', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:48:31', 'admin'),
(106, 23, 'UPDATE_PROFILE', 'user', 23, 'Admin je ažurirao podatke profila (ID korisnika: 23).', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:49:04', 'admin'),
(107, 23, 'FORGOT_PASSWORD_REQUEST', 'user', 23, 'Korisnik je zatražio reset lozinke.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:49:53', 'guest'),
(108, 15, 'ADD_APPOINTMENT', 'appointment', 83, 'User je zakazao termin ID 83 za datum 2025-06-18 12:00.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:51:32', 'user'),
(109, 15, 'ADD_APPOINTMENT', 'appointment', 84, 'User je zakazao termin ID 84 za datum 2025-06-25 12:00.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:51:44', 'user'),
(110, 15, 'ADD_APPOINTMENT', 'appointment', 85, 'User je zakazao termin ID 85 za datum 2025-06-28 12:00.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:51:58', 'user'),
(111, 15, 'ADD_APPOINTMENT', 'appointment', 86, 'User je zakazao termin ID 86 za datum 2025-06-21 12:00.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:52:09', 'user'),
(112, 15, 'CANCEL_APPOINTMENT', 'appointment', 83, 'User je otkazao termin sa ID-jem 83. Razlog: asd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:52:50', 'user'),
(113, 15, 'UPDATE_PROFILE', 'user', 15, 'User je ažurirao podatke profila (ID korisnika: 15).', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:53:04', 'user'),
(117, 5, 'CANCEL_APPOINTMENT', 'appointment', 86, 'Owner je otkazao termin ID 86. Razlog: asd', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:54:47', 'owner'),
(118, 12, 'UPDATE_PROFILE', 'user', 12, 'Owner je ažurirao podatke profila (ID korisnika: 12).', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-17 21:57:32', 'owner'),
(119, 23, 'UPDATE_PROFILE', 'user', 23, 'Admin je ažurirao podatke profila (ID korisnika: 23).', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 00:44:19', 'admin'),
(120, 23, 'FORGOT_PASSWORD_REQUEST', 'user', 23, 'Korisnik je zatražio reset lozinke.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 01:04:33', 'guest'),
(121, 23, 'FORGOT_PASSWORD_REQUEST', 'user', 23, 'Korisnik je zatražio reset lozinke.', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 01:21:59', 'guest'),
(122, 23, 'FORGOT_PASSWORD_REQUEST', 'user', 23, 'Korisnik je zatražio reset lozinke.', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 01:39:11', 'guest'),
(123, 58, 'ADD_APPOINTMENT', 'appointment', 64, 'User je zakazao termin ID 64 za datum 2025-06-26 12:00.', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 01:44:22', 'user'),
(124, 58, 'CANCEL_APPOINTMENT', 'appointment', 64, 'User je otkazao termin sa ID-jem 64. Razlog: Zuriosam jako', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 01:44:32', 'user'),
(125, 23, 'FORGOT_PASSWORD_REQUEST', 'user', 23, 'Korisnik je zatražio reset lozinke.', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 02:15:51', 'guest'),
(126, 59, 'ADD_APPOINTMENT', 'appointment', 65, 'User je zakazao termin ID 65 za datum 2025-06-27 12:00.', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:49:22', 'user'),
(127, 59, 'CANCEL_APPOINTMENT', 'appointment', 65, 'User je otkazao termin sa ID-jem 65. Razlog: Izvinjavam se', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:49:56', 'user'),
(128, 59, 'UPDATE_PROFILE', 'user', 59, 'User je ažurirao podatke profila (ID korisnika: 59).', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:50:14', 'user'),
(129, 23, 'CANCEL_APPOINTMENT', 'appointment', 61, 'Admin je otkazao termin sa ID-jem 61. Razlog: Sorry', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:50:45', 'admin'),
(130, 23, 'DISABLE_OWNER_LOGIN', 'user', 54, 'Admin je onemogućio pristup vlasniku sa ID: 54', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:51:05', 'admin'),
(131, 23, 'ENABLE_OWNER_LOGIN', 'user', 54, 'Admin je omogućio pristup vlasniku sa ID: 54', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:51:26', 'admin'),
(132, 23, 'ADD_SALON', 'salon', 9, 'Salon \'aaa\' dodat', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:56:27', 'admin'),
(133, 23, 'ADD_SALON', 'salon', 10, 'Salon \'aa\' dodat', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:57:59', 'admin'),
(134, 23, 'DELETE_SALON', 'salon', 10, 'Salon \'aa\' obrisan od strane admina.', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:58:10', 'admin'),
(135, 23, 'DELETE_SALON', 'salon', 9, 'Salon \'aaa\' obrisan od strane admina.', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:58:13', 'admin'),
(136, 23, 'TOGGLE_SALON', 'salon', 8, 'Salon ID 8 deaktiviran', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:58:14', 'admin'),
(137, 23, 'TOGGLE_SALON', 'salon', 8, 'Salon ID 8 aktiviran', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:58:22', 'admin'),
(138, 23, 'ADD_OWNER', 'user', 60, 'Admin dodao vlasnika: vlasnikNekiKontas@nesto.com', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 07:58:48', 'admin'),
(139, 23, 'ADD_SALON', 'salon', 11, 'Salon \'aaa\' dodat', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:02:36', 'admin'),
(140, 23, 'ASSIGN_SALON', 'salon', 11, 'Dodeljen salon ID 11 vlasniku ID 60', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:02:44', 'admin'),
(141, 23, 'ADD_SERVICE', 'service', 23, 'Admin dodao uslugu \'Farbanje kose\' (ID: 23, cena: 7000, trajanje: 180 min) u salon ID: 4', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:04:57', 'admin'),
(142, 23, 'DELETE_SERVICE', 'service', 16, 'Admin obrisao uslugu \'Feniranje\' (ID: 16) iz salona ID: 4', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:05:11', 'admin'),
(143, 23, 'ASSIGN_STYLIST', 'user', 56, 'Korisnik \'magyar@gmail.com\' je dodeljen kao frizer salonu \'aaa\' i dodat u tabelu stylist.', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:07:50', 'admin'),
(144, 23, 'ASSIGN_STYLIST', 'user', 57, 'Korisnik \'testverify@gmail.com\' je dodeljen kao frizer salonu \'aaa\' i dodat u tabelu stylist.', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:10:15', 'admin'),
(145, 23, 'ASSIGN_STYLIST', 'user', 64, 'Korisnik \'testuser4@gmail.com\' je dodeljen kao frizer salonu \'aaa\' i dodat u tabelu stylist.', '89.147.90.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:13:52', 'admin'),
(146, 16, 'ADD_APPOINTMENT', 'appointment', 66, 'User je zakazao termin ID 66 za datum 2025-06-19 12:00.', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:42:16', 'user'),
(147, 16, 'ADD_APPOINTMENT', 'appointment', 67, 'User je zakazao termin ID 67 za datum 2025-06-19 12:00.', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:43:36', 'user'),
(148, 16, 'CANCEL_APPOINTMENT', 'appointment', 66, 'User je otkazao termin sa ID-jem 66. Razlog: necu stici', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:44:37', 'user'),
(149, 16, 'UPDATE_PROFILE', 'user', 16, 'User je ažurirao podatke profila (ID korisnika: 16).', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:47:06', 'user'),
(150, 23, 'ADD_OWNER', 'user', 66, 'Admin dodao vlasnika: vlasnikneki@nesto.com', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:53:42', 'admin'),
(151, 23, 'ADD_SALON', 'salon', 12, 'Salon \'Salon\' dodat', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:55:13', 'admin'),
(152, 23, 'ASSIGN_SALON', 'salon', 12, 'Dodeljen salon ID 12 vlasniku ID 66', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:55:29', 'admin'),
(153, 23, 'TOGGLE_SALON', 'salon', 3, 'Salon ID 3 deaktiviran', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:56:09', 'admin'),
(154, 23, 'TOGGLE_SALON', 'salon', 3, 'Salon ID 3 aktiviran', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 08:56:20', 'admin'),
(155, 23, 'DELETE_SALON', 'salon', 11, 'Salon \'aaa\' obrisan od strane admina.', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 09:00:32', 'admin'),
(156, 23, 'ADD_SERVICE', 'service', 24, 'Admin dodao uslugu \'Brijanje\' (ID: 24, cena: 300, trajanje: 10 min) u salon ID: 4', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 09:01:56', 'admin'),
(157, 23, 'DELETE_SERVICE', 'service', 24, 'Admin obrisao uslugu \'Brijanje\' (ID: 24) iz salona ID: 4', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 09:02:00', 'admin'),
(158, 23, 'ASSIGN_STYLIST', 'user', 65, 'Korisnik \'novi@nesto.com\' je dodeljen kao frizer salonu \'Salon\' i dodat u tabelu stylist.', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 09:04:31', 'admin'),
(159, 23, 'FORGOT_PASSWORD_REQUEST', 'user', 23, 'Korisnik je zatražio reset lozinke.', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 09:06:13', 'guest'),
(160, 12, 'UPDATE_SERVICE', 'service', 20, 'Vlasnik je ažurirao uslugu: Depilacija', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 09:07:29', 'owner'),
(161, 12, 'ADD_SERVICE', 'service', 25, 'Vlasnik je dodao novu uslugu: Brijanje', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 09:07:46', 'owner'),
(162, 12, 'DELETE_SERVICE', 'service', 25, 'Vlasnik je obrisao uslugu: Brijanje', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 09:07:58', 'owner'),
(163, 5, 'CANCEL_APPOINTMENT', 'appointment', 62, 'Owner je otkazao termin ID 62. Razlog: asd', '212.200.65.241', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', '2025-06-18 09:08:52', 'owner');

-- --------------------------------------------------------

--
-- Table structure for table `email_verifications`
--

CREATE TABLE `email_verifications` (
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `email_verifications`
--

INSERT INTO `email_verifications` (`email`, `token`, `created_at`) VALUES
('banana@gmail.com', 'e4161f833c6127cdd98df4c64eaac78f45b2009353d64c3410e64f17c30e8da0', '2025-06-09 18:44:57'),
('kocka@gmail.com', '806fca3006becabe6ea68e8b9011b52be5455d10da80c2bb3e5ed21f90662691', '2025-06-09 18:41:24'),
('nekiUser@gmail.com', 'f8766cf2bd950895043ffe0cbf66cd810d5141c9463a1a040ef5afec58f9877f', '2025-06-18 03:34:21'),
('opusteno@gmail.com', '3ebad574d724590f8f56498d24e9e155c45d8d1e14e566ef912e5b4ec0eb7de4', '2025-06-09 18:49:16'),
('peki@gmail.com', '68bd7ab6a9f014b71580b43a74c9d0d32c1a98e7444535e4067aded7f6aea04a', '2025-06-09 18:39:18'),
('petar@gmail.com', 'ade560e2c8ba2e77995d4abb50ef93b17a76678dadeed95f4c726bd94ffea4b3', '2025-06-09 18:37:33'),
('petarrr@gmail.com', 'bdcc7a69946811d9abeb11b3d79f4aa2e09acd182edbdf7076858ce81e78b9fb', '2025-06-09 18:39:44'),
('testverify@gmail.com', 'e3722d1df1f5ccb37b97ef5550928ec39c16eb8ec9c77865502d2cfdcaa21e29', '2025-06-18 03:41:31');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `created_at`) VALUES
(1, 'aleksandar.cokic04@gmail.com', '3ef0358e677f4eab18017744bf0197c3', '2025-06-04 17:39:57'),
(2, 'aleksandar.cokic04@gmail.com', '6d97a611a18e0dd334c35529d6eab283', '2025-06-04 17:40:26'),
(3, 'aleksandar.cokic04@gmail.com', '6a309796cd7ac87fe413c404a7a88c97c73147de61c1dd9443f5a4e02e1f8b7c', '2025-06-04 17:42:44'),
(7, 'aleksandar.cokic04@gmail.com', '9f681e3980971118f500023f101f1802d74826f8fb101cf4b970ab0996d912e0', '2025-06-17 14:14:27'),
(10, 'adminprvi@gmail.com', '80ba74238eb2bb47f8710dca7ba22f4e3f915010ecbe949bdbe6250187d33ae0', '2025-06-18 01:04:31'),
(11, 'adminprvi@gmail.com', '522040a9890fba7073743c0ca46048b444e9ce227bcc0beaad55dfd1d4f533e1', '2025-06-18 01:21:57'),
(12, 'adminprvi@gmail.com', '5752116cf976bdc8f0b1b0789e128013f28562a244e35caa0b503b2d563d026e', '2025-06-18 01:39:08');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int NOT NULL,
  `stylist_id` int NOT NULL,
  `user_id` int NOT NULL,
  `rating` int NOT NULL,
  `comment` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `salons`
--

CREATE TABLE `salons` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `owner_id` int DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `type` set('Satiranje','Feniranje','Farbanje','Musko sisanje','Zensko sisanje','Frizura') COLLATE utf8mb4_general_ci NOT NULL,
  `sex` enum('Muski','Zenski','Oba') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `salons`
--

INSERT INTO `salons` (`id`, `name`, `address`, `phone`, `owner_id`, `is_active`, `created_at`, `type`, `sex`, `city`) VALUES
(3, 'Carolija', 'Lazar Lazarevic 23', '235234', 11, 1, '2024-12-16 17:26:28', 'Satiranje,Farbanje,Musko sisanje', 'Muski', 'Subotica'),
(4, 'Kockica', 'Adresa 21', '2342344', 22, 1, '2024-12-16 17:26:51', 'Satiranje,Farbanje,Zensko sisanje,Frizura', 'Muski', 'Backa Topola'),
(5, 'Aura', 'Zuriosam 34', '1241243', 12, 1, '2025-06-07 14:45:44', 'Farbanje,Musko sisanje,Zensko sisanje', 'Muski', 'Lovcenac'),
(8, 'ProbaSalon', 'Adresa Neka 33', '523412', 54, 1, '2025-06-16 12:28:24', 'Satiranje', 'Zenski', 'Pozarevac'),
(12, 'Salon', 'Adresa 33', '53234', 66, 1, '2025-06-18 08:55:13', 'Satiranje', 'Muski', 'Novi Sad');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int NOT NULL,
  `salon_id` int DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `salon_id`, `name`, `price`, `duration`, `created_at`) VALUES
(1, 3, 'Musko sisanje', 700.00, 30, '2024-12-16 18:04:11'),
(3, 3, 'Satiranje', 4000.00, 120, '2025-06-06 16:34:08'),
(4, 3, 'Musko farbanje', 3000.00, 60, '2025-06-06 16:35:03'),
(5, 3, 'Skracivanje brade', 400.00, 10, '2025-06-06 16:35:24'),
(6, 3, 'Pranje kose', 200.00, 6, '2025-06-06 16:35:48'),
(7, 3, 'Brijanje', 200.00, 15, '2025-06-06 17:56:14'),
(10, 5, 'Zensko farbanje', 6000.00, 60, '2025-06-07 14:48:31'),
(11, 5, 'Zensko satiranje', 4000.00, 120, '2025-06-07 14:59:25'),
(12, 5, 'Skracivanje brade', 400.00, 15, '2025-06-07 18:13:23'),
(13, 5, 'Musko sisanje', 800.00, 30, '2025-06-07 18:13:23'),
(14, 4, 'Zensko sisanje', 1200.00, 40, '2025-06-07 18:14:10'),
(15, 4, 'Pranje kose', 300.00, 5, '2025-06-07 18:14:10'),
(17, 4, 'Skracivanje brade', 300.00, 10, '2025-06-07 18:14:59'),
(18, 5, 'Pranje kose', 200.00, 10, '2025-06-07 20:09:39'),
(19, 5, 'Cupanje obrva', 400.00, 20, '2025-06-07 20:22:20'),
(20, 5, 'Depilacija', 450.00, 10, '2025-06-07 20:22:40'),
(21, 8, 'Cupanje obrva', 300.00, 15, '2025-06-16 12:51:21'),
(22, 8, 'Musko sisanje', 800.00, 30, '2025-06-16 12:51:32'),
(23, 4, 'Farbanje kose', 7000.00, 180, '2025-06-18 08:04:57');

-- --------------------------------------------------------

--
-- Table structure for table `stylists`
--

CREATE TABLE `stylists` (
  `id` int NOT NULL,
  `salon_id` int NOT NULL,
  `user_id` int NOT NULL,
  `first_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `specialization` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `working_hours` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `experience_years` float DEFAULT NULL,
  `review` text COLLATE utf8mb4_general_ci,
  `is_active` tinyint(1) DEFAULT '1',
  `total_rating` float DEFAULT '0',
  `rating_count` int DEFAULT '0',
  `image` text COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stylists`
--

INSERT INTO `stylists` (`id`, `salon_id`, `user_id`, `first_name`, `last_name`, `specialization`, `working_hours`, `experience_years`, `review`, `is_active`, `total_rating`, `rating_count`, `image`) VALUES
(15, 3, 43, 'Svetlana', 'Mandic', 'Musko sisanje', '08:00-16:00', 3, '', 1, 3, 1, ''),
(16, 3, 44, 'Tibor', 'Nagy', 'Musko farbanje', '10:00-18:00', 5, '', 1, 5, 1, ''),
(17, 4, 45, 'Milos', 'Obrenovic', 'Zensko sisanje', '08:00-16:00', 2, '', 1, 4, 1, ''),
(18, 5, 46, 'Julije', 'Cezar', 'Musko brijanje', '08:00-16:00', 5, '', 1, 0, 0, ''),
(19, 4, 47, 'Akos', 'Kubickovic', 'Zensko farbanje', '10:00-18:00', 7, '', 1, 1, 1, ''),
(20, 4, 49, 'Petar', 'Puaca', 'Zensko satiranje', '08:00-16:00', 2, '', 1, 4, 1, ''),
(21, 8, 50, 'Nebojsa', 'Peic', 'Musko sisanje', '08:00-16:00', 3, '', 1, 0, 0, ''),
(22, 8, 51, 'Milena', 'Jozic', 'Zensko farbanje', '10:00-16:00', 5, '', 1, 0, 0, ''),
(23, 5, 52, 'Sofija', 'Nikolic', 'Musko sisanje', '08:00-16:00', 8, '', 1, 0, 0, ''),
(27, 12, 65, 'Novi', 'User', 'Bojenje', '10:00-16:00', 3, 'Nesto', 1, 4, 1, 'uploads/stylists/stylist_6852811fce9f53.54067648.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `stylist_ratings`
--

CREATE TABLE `stylist_ratings` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `stylist_id` int NOT NULL,
  `rating` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stylist_ratings`
--

INSERT INTO `stylist_ratings` (`id`, `user_id`, `stylist_id`, `rating`) VALUES
(1, 15, 6, 5),
(2, 23, 15, 3),
(3, 23, 16, 5),
(4, 23, 17, 4),
(5, 23, 19, 1),
(6, 23, 20, 4),
(7, 23, 24, 4),
(8, 23, 25, 5),
(9, 23, 26, 1),
(10, 63, 26, 5),
(11, 16, 24, 5),
(12, 23, 27, 4);

-- --------------------------------------------------------

--
-- Table structure for table `terms_of_service`
--

CREATE TABLE `terms_of_service` (
  `id` int NOT NULL,
  `content` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `first_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('guest','user','owner','admin','stylist') COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `can_login` tinyint(1) NOT NULL DEFAULT '1',
  `is_verified` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `first_name`, `last_name`, `phone`, `role`, `is_active`, `created_at`, `can_login`, `is_verified`) VALUES
(11, 'zoran@gmail.com', '$2y$10$iGRchrzah688hTiI34HL0.s/FES/m6Pw1mrpAyI9mFHPCxSZsAUI2', 'Zoran', 'Pedro', '0616161611', 'owner', 1, '2025-06-06 16:59:47', 1, 1),
(12, 'smekericaowner@gmail.com', '$2y$10$UIoMOQ.Mf3JslQOki4nyMOOVu3wFlukbd5b3Df.niGSxI/XKiPorm', 'Smeker', 'Owner', '04123124213', 'owner', 1, '2025-06-07 14:41:38', 1, 1),
(16, 'aleksandar.cokic04@gmail.com', '$2y$10$DYojPqixou.hraUOcsiee.yST05RNiJWZpNfencdB9Mwc8szOX/8u', 'Aleksandar', 'Cokic', '0641891290', 'user', 1, '2025-06-07 16:53:26', 1, 1),
(22, 'ownertreci@gmail.com', '$2y$10$Rlu9hIymeZP8mIktcmGUfuaguMlAbXRyq2LzUee9ymUj/KXr.ckVa', 'Owner', 'Treci', '5234234', 'owner', 1, '2025-06-07 18:10:00', 1, 1),
(23, 'adminprvi@gmail.com', '$2y$10$HqS1LlFXjsAdFRGAPR7de.dcH/Yq9KrzacDcoyeUZaKfASmC.mPGi', 'Adminnn', 'Prvirrr', '52412312', 'admin', 1, '2025-06-08 17:30:03', 1, 1),
(24, 'vlasnik@gmail.com', '$2y$10$cCqO5eIpSplNztZb5tFqi.TA/CeJsd6EueuuBkhAXpY8C2Y2Hgfl2', 'Admin', 'Drugi', '412312', 'owner', 1, '2025-06-08 17:42:30', 1, 1),
(43, 'svetlana@gmail.com', '$2y$10$MAno2MGEI148mv0kyk48qOrTI4OiJ7t1ZaKnnQdvCoQP6gwnfOrPi', 'Svetlana', 'Mandic', '52342123', 'stylist', 1, '2025-06-16 12:07:42', 1, 1),
(44, 'tibor@gmail.com', '$2y$10$8/kCTjEPQQ8g8B8hTBkrk.lcLEFp1HTwjCtrrrnYzHiJMEL.F2avG', 'Tibor', 'Nagy', '4123123', 'stylist', 1, '2025-06-16 12:08:11', 1, 1),
(45, 'milos@gmail.com', '$2y$10$Ta3hij5jjaqGRScS3RWo3eYv9Ng8mptdZguq5uU4edUi06tVgtj7K', 'Milos', 'Obrenovic', '4123123', 'stylist', 1, '2025-06-16 12:08:49', 1, 1),
(46, 'julije@gmail.com', '$2y$10$fHooTCaF3b0p69x9MS4Gzeb2hPNMRB8hkatnfyHOF6cJvpL0BZRGG', 'Julije', 'Cezar', '4123123', 'stylist', 1, '2025-06-16 12:09:35', 1, 1),
(47, 'akos@gmail.com', '$2y$10$PV9tcqV/d3HWpp72LQ5mH.P4IkkYv2QhVmHj6o9Tma8lUsfzIxboS', 'Akos', 'Kubickovic', '4123123', 'stylist', 1, '2025-06-16 12:09:53', 1, 1),
(49, 'petarpuaca@gmail.com', '$2y$10$bp5uYZdmlgrpPctWGfad/Omnia96IiSRjdhFxauyJlHVY/AvmCaH2', 'Petar', 'Puaca', '4231231', 'stylist', 1, '2025-06-16 12:11:04', 1, 1),
(50, 'nebojsa@gmail.com', '$2y$10$cGAS5b6pmYLkef1QFWgxY.5qq53wDhf1abSF2crNS7fo3pW4DrSPy', 'Nebojsa', 'Peic', '5412312', 'stylist', 1, '2025-06-16 12:12:17', 1, 1),
(51, 'milena@gmail.com', '$2y$10$3DihjIhDgp0CPlJIlbMqbeAoDw/ADitznymCHLsX0VHOBKrF6Rz4u', 'Milena', 'Jozic', '5123123', 'stylist', 1, '2025-06-16 12:12:50', 1, 1),
(52, 'sofija@gmail.com', '$2y$10$ZcSD.VKeSeC76XjKRXhYVu3unbiWCM/vIVJvuwHfd/yUHh2DInncu', 'Sofija', 'Nikolic', '4512312', 'stylist', 1, '2025-06-16 12:13:19', 1, 1),
(54, 'vlasnikproba@gmail.com', '$2y$10$Gf2gHA6XZgmvzrHUwRNRqOqM1YwnqrBI2tdDzePGNvJ5wkxa3TNJS', 'Vlasnik', 'Proba', '4124123', 'owner', 1, '2025-06-16 12:27:22', 1, 1),
(55, 'nekiUser@gmail.com', '$2y$10$z8LwK7.iLxO7onLa3mzvX.3WC3VNZt8fKE/lFhE3Dc1IMrdy5otyy', 'Neki', 'User', '4123123', 'stylist', 1, '2025-06-18 01:34:21', 1, 0),
(56, 'magyar@gmail.com', '$2y$10$9Zpa6R2d3chdVnOLlP8CKeXLYEPgGZwDYJY7h81NNflTOpl/EA.dG', 'neki', 'user', '4123123', 'stylist', 1, '2025-06-18 01:39:41', 1, 1),
(57, 'testverify@gmail.com', '$2y$10$Chq9l/Iu1DXEHFD99mw9Zum8IvUfMztKXZr2dQOrdNxKB46wZLYlu', 'test', 'veiryf', '41242', 'stylist', 1, '2025-06-18 01:41:31', 1, 0),
(58, 'marko@kosara.com', '$2y$10$QQzniypf60a24cjAbQS34OWBr2LLhUQym2AxTG9emoLjJlfC.CefG', 'Marko', 'Zurio', '4124214', 'stylist', 1, '2025-06-18 01:43:49', 1, 1),
(59, 'Nesto@gmail.com', '$2y$10$TFTEHr0hDkQn7f0gwzysce.UR3bkBDiAN/m6qEZgjlQm7o3CslNFK', 'Nekoopo', 'ovde', '412424', 'stylist', 1, '2025-06-18 07:48:31', 1, 1),
(60, 'vlasnikNekiKontas@nesto.com', '$2y$10$nRBw2EcyGdzO3elw9z1ZC.G3ppIWCkI5AE3OOXlyp8.2mhUNjGpuS', 'Obican', 'Vlasnik', '412412', 'owner', 1, '2025-06-18 07:58:48', 1, 1),
(61, 'testuser1@gmail.com', '$2y$10$t3SxZLNM5yOpCaYDIbShM.6AGstHbT2MJxNjGCHvRnVgM8ypdBqE6', 'Nikola', 'Milic', '5234234', 'user', 1, '2025-06-18 08:11:08', 1, 1),
(62, 'testuser2@gmail.com', '$2y$10$OV.0P.6rigIMN90YmMJEteWS/lJe.gmbt4q5Y1HrqyKlhcG26Mgiq', 'Nebojsa', 'Jozic', '412423', 'user', 1, '2025-06-18 08:11:36', 1, 1),
(63, 'testuser3@gmail.com', '$2y$10$bqcc2wwEG8qCDbu2VQliTuniMVXFbg8.fzIbVSdfNybxsWbPESeXC', 'Andjela', 'Juric', '4124123123', 'user', 1, '2025-06-18 08:12:05', 1, 1),
(64, 'testuser4@gmail.com', '$2y$10$23i3nKVmrom4oIlCy1Wzq.k2e6oyMquwDDjoyocEvg08WXfC6KOba', 'Dario', 'Monic', '5234234', 'stylist', 1, '2025-06-18 08:12:26', 1, 1),
(65, 'novi@nesto.com', '$2y$10$wr/MgcpiWg3SKB/hyxdKAOboHo8vr23tHIVj7ijDAk7Ju3Z.Zhsje', 'Novi', 'User', '523423', 'stylist', 1, '2025-06-18 08:49:49', 1, 1),
(66, 'vlasnikneki@nesto.com', '$2y$10$qTP5lYpxHYUH98IB7E5M/OxNqKQboZ6YmYiI1E.MTIXWtzZrYDRri', 'Vlasnik', 'Neki', '423523', 'owner', 1, '2025-06-18 08:53:42', 1, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `salon_id` (`salon_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `appointments_ibfk_4` (`stylist_id`);

--
-- Indexes for table `appointment_services`
--
ALTER TABLE `appointment_services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_id` (`appointment_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_verifications`
--
ALTER TABLE `email_verifications`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stylist_id` (`stylist_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `salons`
--
ALTER TABLE `salons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salon_id` (`salon_id`);

--
-- Indexes for table `stylists`
--
ALTER TABLE `stylists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_salon` (`salon_id`);

--
-- Indexes for table `stylist_ratings`
--
ALTER TABLE `stylist_ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_userID` (`user_id`),
  ADD KEY `FK_StylistID` (`stylist_id`);

--
-- Indexes for table `terms_of_service`
--
ALTER TABLE `terms_of_service`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `appointment_services`
--
ALTER TABLE `appointment_services`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=164;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `salons`
--
ALTER TABLE `salons`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `stylists`
--
ALTER TABLE `stylists`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `stylist_ratings`
--
ALTER TABLE `stylist_ratings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `terms_of_service`
--
ALTER TABLE `terms_of_service`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`salon_id`) REFERENCES `salons` (`id`),
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`),
  ADD CONSTRAINT `appointments_ibfk_4` FOREIGN KEY (`stylist_id`) REFERENCES `stylists` (`id`);

--
-- Constraints for table `appointment_services`
--
ALTER TABLE `appointment_services`
  ADD CONSTRAINT `appointment_services_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointment_services_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`stylist_id`) REFERENCES `stylists` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `salons`
--
ALTER TABLE `salons`
  ADD CONSTRAINT `salons_ibfk_1` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `services_ibfk_1` FOREIGN KEY (`salon_id`) REFERENCES `salons` (`id`);

--
-- Constraints for table `stylists`
--
ALTER TABLE `stylists`
  ADD CONSTRAINT `fk_salon` FOREIGN KEY (`salon_id`) REFERENCES `salons` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT,
  ADD CONSTRAINT `stylists_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
