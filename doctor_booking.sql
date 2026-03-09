-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 09, 2026 at 10:46 AM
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
-- Database: `doctor_booking`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT 1,
  `patient_name` varchar(255) NOT NULL,
  `patient_phone` varchar(20) NOT NULL,
  `serial_number` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `status` enum('booked','cancelled','completed') DEFAULT 'booked',
  `vapi_call_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `doctor_id`, `patient_name`, `patient_phone`, `serial_number`, `appointment_date`, `status`, `vapi_call_id`, `created_at`) VALUES
(1, 1, 'রহিম উদ্দিন', '01711223344', 1, '2026-03-09', 'booked', NULL, '2026-03-09 05:19:33'),
(2, 1, 'করিম মিয়া', '01822334455', 2, '2026-03-09', 'booked', NULL, '2026-03-09 05:19:33'),
(3, 1, 'সালমা বেগম', '01933445566', 3, '2026-03-09', 'booked', NULL, '2026-03-09 05:19:33'),
(4, 1, 'Suha', '01521569362', 4, '2026-03-09', 'booked', '019cd1be-71a1-7ddc-bcb6-06153889abed', '2026-03-09 08:38:28');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `degree` varchar(255) DEFAULT 'MBBS',
  `specialty` varchar(255) DEFAULT 'General',
  `chamber` varchar(255) DEFAULT 'সকাল ১০টা – দুপুর ২টা',
  `location` varchar(255) DEFAULT 'ঢাকা',
  `call_number` varchar(30) DEFAULT '01700-000000',
  `photo` varchar(500) DEFAULT '',
  `active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`id`, `name`, `degree`, `specialty`, `chamber`, `location`, `call_number`, `photo`, `active`, `created_at`) VALUES
(1, 'ডাঃ মোহাম্মদ হাসান', 'MBBS, MD (Medicine)', 'মেডিসিন বিশেষজ্ঞ', 'সকাল ১০টা – দুপুর ২টা', 'মিরপুর, ঢাকা', '+1(531) 2130155', '', 1, '2026-03-09 05:17:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
