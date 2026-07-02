-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 02, 2026 at 10:06 AM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 5.6.40

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test_formdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `formdata`
--

CREATE TABLE `formdata` (
  `id` int(11) NOT NULL,
  `unique_id` int(11) DEFAULT NULL,
  `sales` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `compamy_2` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `brand` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prod_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `number_of_takes` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `borad_cast_start` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `broadcast_time` date DEFAULT NULL,
  `date_kr_broadcast` date DEFAULT NULL,
  `time_kr_broadcast` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `broadcast_area` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `additional_elements` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `integration` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `breif_text` text COLLATE utf8mb4_unicode_ci,
  `online_integration` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_person_mail` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uki_invoice` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_person_production` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `APs_phone` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contact_person_avilibility` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `element_length` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `add_elements2` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `speaker_request` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `oton_integration` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `decision` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `online_form` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weeks_duration` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `show_entry` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `formdata`
--

INSERT INTO `formdata` (`id`, `unique_id`, `sales`, `phone`, `email`, `compamy_2`, `brand`, `product_type`, `prod_label`, `number_of_takes`, `borad_cast_start`, `broadcast_time`, `date_kr_broadcast`, `time_kr_broadcast`, `broadcast_area`, `additional_elements`, `integration`, `breif_text`, `online_integration`, `contact_person_mail`, `uki_invoice`, `contact_person_production`, `APs_phone`, `position`, `contact_person_avilibility`, `gender`, `url`, `element_length`, `add_elements2`, `speaker_request`, `oton_integration`, `decision`, `online_form`, `weeks_duration`, `notes`, `created_at`, `show_entry`) VALUES
(3, 587847, 'Ipsa dolorem laboru', '+1 (403) 865-2402', 'dev.freelance365@gmail.com', 'Dolor repudiandae as', 'At occaecat in eos ', 'Talk Show', 'Officiis ad minus no', '178', '6', '1970-02-07', '1998-04-18', '-', 'Rerum neque beatae v', 'Ut et laudantium cu', 'keine O-Töne', 'Enim Nam exercitatio', 'Nein', 'vunifosa@mailinator.com', 'Quod officia autem a', 'Atque voluptates qui', '+1 (415) 757-5501', 'Exercitationem commo', 'Mollit aperiam enim ', 'Ipsam aut aut eius u', 'Tempor vel odit ut q', 'Maiores quisquam dol', '', 'redaktionell anmutend', '-', 'Teilnahme Sales am Briefing', 'Consectetur expedit', 'Officia provident m', 'Et ut sit rerum lib', '2026-07-02 08:02:43', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `formdata`
--
ALTER TABLE `formdata`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `formdata`
--
ALTER TABLE `formdata`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
