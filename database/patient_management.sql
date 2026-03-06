-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 12, 2025 at 05:26 PM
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
-- Database: `patient_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` bigint(11) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `visit_number` varchar(255) NOT NULL,
  `clinic` varchar(255) DEFAULT NULL,
  `dentist` varchar(255) NOT NULL,
  `time_slot` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `appointment_date`, `reason`, `visit_number`, `clinic`, `dentist`, `time_slot`, `status`) VALUES
(41, 12965293476, '2025-06-03', 'TETS TESTS', 'PUPCLINIC-20250603-6840110828985', '3', 'Sheena Rorales', '08:00 AM - 09:00 AM', 'pending'),
(42, 60965985375, '2025-06-05', 'UYYY!!!!!!', 'PUPCLINIC-20250605-6840118A7683F', '4', 'Sheena Rorales', '08:00 AM - 09:00 AM', 'pending'),
(43, 88908937444, '2025-06-03', 'TESTIES', 'PUPCLINIC-20250603-684140F1E1053', '3', 'Sheena Rorales', '08:00 AM - 09:00 AM', 'pending'),
(44, 95188661292, '2025-06-06', 'Non-Emergency / Dental Consultation & Treatment', 'PUPCLINIC-20250606-6842F062CB86C', '4', 'Sheena Rorales', '1:00 PM - 10:00 PM', 'pending'),
(45, 56242551167, '2025-06-06', 'Issuance of Clearance', 'PUPCLINIC-20250606-6842F09D391DB', '4', 'Sheena Rorales', '1:00 PM - 10:00 PM', 'pending'),
(46, 95188661292, '2025-06-24', 'Issuance of Clearance', 'PUPCLINIC-20250624-68454ADFA379F', '5', 'Ellena Batagching', '10:00 AM - 11:00 AM', 'pending'),
(47, 95188661292, '2025-06-12', 'test', 'PUPCLINIC-20250612-684A72D7E5610', '4', 'liza dentist', '09:00 AM - 10:00 AM', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `clinics`
--

CREATE TABLE `clinics` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `clinics`
--

INSERT INTO `clinics` (`id`, `name`) VALUES
(1, 'Office of the Chief Dental Services'),
(2, 'Mabini Clinic'),
(3, 'ITech/Cen'),
(4, 'College of Communication'),
(5, 'MH del Pilar'),
(6, 'PUP Taguig City'),
(7, 'PUP Quezon City'),
(8, 'PUP Sto. Tomas, Batangas'),
(9, 'PUP Maragondon, Cavite'),
(10, 'PUP Lopez, Quezon');

-- --------------------------------------------------------

--
-- Table structure for table `dentist`
--

CREATE TABLE `dentist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `dentists`
-- (See below for the actual view)
--
CREATE TABLE `dentists` (
`id` int(11)
,`username` varchar(50)
,`password` varchar(255)
,`role` enum('admin','receptionist','dentist','patient')
,`first_name` varchar(100)
,`last_name` varchar(100)
);

-- --------------------------------------------------------

--
-- Table structure for table `dentist_schedule`
--

CREATE TABLE `dentist_schedule` (
  `id` int(11) NOT NULL,
  `dentist_id` int(11) NOT NULL,
  `clinic` int(11) NOT NULL,
  `doctor_assigned` varchar(255) NOT NULL,
  `appointment_date` date NOT NULL,
  `time_slot` varchar(50) NOT NULL,
  `status` enum('available','booked','cancelled') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dentist_schedule`
--

INSERT INTO `dentist_schedule` (`id`, `dentist_id`, `clinic`, `doctor_assigned`, `appointment_date`, `time_slot`, `status`) VALUES
(13, 22512, 3, 'Sheena Rorales', '2025-06-03', '08:00 AM - 09:00 AM', 'available'),
(14, 22512, 4, 'Sheena Rorales', '2025-06-03', '01:00 PM - 02:00 PM', 'available'),
(15, 37493, 2, 'Ellena Batagching', '2025-06-03', '08:00 AM - 09:00 AM', 'available'),
(16, 37493, 5, 'Ellena Batagching', '2025-06-24', '10:00 AM - 11:00 AM', 'available'),
(17, 37493, 4, 'Ellena Batagching', '2025-06-04', '09:00 AM - 10:00 AM', 'available'),
(18, 22512, 1, 'Sheena Rorales', '2025-06-05', '08:00 AM - 09:00 AM', 'available'),
(19, 22512, 4, 'Sheena Rorales', '2025-06-20', '08:00 AM - 09:00 AM', 'available'),
(20, 22512, 4, 'Sheena Rorales', '2025-06-06', '09:00 AM - 10:00 AM', 'available'),
(21, 22512, 4, 'Sheena Rorales', '2025-06-06', '1:00 PM - 10:00 PM', 'available'),
(30, 52568, 4, 'liza dentist', '2025-06-12', '08:00 AM - 09:00 AM', 'available'),
(31, 52568, 4, 'liza dentist', '2025-06-12', '09:00 AM - 10:00 AM', 'available'),
(32, 52568, 4, 'liza dentist', '2025-06-12', '11:00 AM - 12:00 PM', 'available'),
(33, 52568, 4, 'liza dentist', '2025-06-12', '12:00 PM - 01:00 PM', 'available'),
(34, 52568, 4, 'liza dentist', '2025-06-12', '02:00 PM - 03:00 PM', 'available'),
(35, 52568, 4, 'liza dentist', '2025-06-12', '03:00 PM - 04:00 PM', 'available'),
(36, 52568, 4, 'liza dentist', '2025-06-12', '04:00 PM - 05:00 PM', 'available'),
(37, 52568, 7, 'liza dentist', '2025-06-19', '09:00 AM - 10:00 AM', 'available');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `generic_name` varchar(100) DEFAULT NULL,
  `brand_name` varchar(100) DEFAULT NULL,
  `dosage_strength` varchar(50) DEFAULT NULL,
  `dosage_form` varchar(50) DEFAULT NULL,
  `pharmacologic_category` varchar(100) DEFAULT NULL,
  `packaging` varchar(100) DEFAULT NULL,
  `available_stocks` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `generic_name`, `brand_name`, `dosage_strength`, `dosage_form`, `pharmacologic_category`, `packaging`, `available_stocks`) VALUES
(1, 'Paracetamol', 'Cipro', '100mg/5ml', 'Tablet', 'Antihistamine', 'Blister pack of 10', 32),
(2, 'Paracetamol', 'Advil', '500mg', 'Tablet', 'Analgesic', 'Box of 20', 285),
(3, 'Cetirizine', 'Tylenol', '10mg', 'Capsule', 'Antihistamine', 'Bottle of 60ml', 215),
(4, 'Cetirizine', 'Zyrtec', '250mg', 'Injection', 'Antihistamine', 'Blister pack of 10', 170),
(5, 'Cetirizine', 'Amoxil', '100mg/5ml', 'Injection', 'Antibiotic', 'Vial of 10ml', 3),
(6, 'Cetirizine', 'Amoxil', '500mg', 'Tablet', 'Anti-inflammatory', 'Box of 100', 236),
(7, 'Paracetamol', 'Zyrtec', '500mg', 'Suspension', 'Antibiotic', 'Box of 20', 83),
(8, 'Paracetamol', 'Advil', '250mg', 'Syrup', 'Antihistamine', 'Box of 20', 76),
(9, 'Cetirizine', 'Zyrtec', '10mg', 'Tablet', 'Antihistamine', 'Blister pack of 10', 498),
(10, 'Paracetamol', 'Advil', '5mg', 'Suspension', 'Antibiotic', 'Box of 100', 46),
(11, 'Cetirizine', 'Advil', '100mg/5ml', 'Syrup', 'Analgesic', 'Box of 100', 416),
(12, 'Amoxicillin', 'Zyrtec', '10mg', 'Injection', 'Analgesic', 'Box of 20', 253),
(13, 'Ibuprofen', 'Tylenol', '100mg/5ml', 'Syrup', 'Antibiotic', 'Box of 20', 157),
(14, 'Amoxicillin', 'Cipro', '500mg', 'Syrup', 'Antihistamine', 'Box of 20', 472),
(15, 'Amoxicillin', 'Amoxil', '100mg/5ml', 'Capsule', 'Anti-inflammatory', 'Blister pack of 10', 317),
(16, 'Paracetamol', 'Zyrtec', '5mg', 'Suspension', 'Antihistamine', 'Blister pack of 10', 3),
(17, 'Ibuprofen', 'Advil', '250mg', 'Tablet', 'Antihistamine', 'Bottle of 60ml', 314),
(18, 'Ibuprofen', 'Cipro', '10mg', 'Capsule', 'Anti-inflammatory', 'Box of 100', 396),
(19, 'Ibuprofen', 'Tylenol', '500mg', 'Capsule', 'Antihistamine', 'Vial of 10ml', 73),
(20, 'Cetirizine', 'Cipro', '5mg', 'Capsule', 'Antipyretic', 'Bottle of 60ml', 90),
(21, 'Paracetamol', 'Tylenol', '500mg', 'Injection', 'Antipyretic', 'Box of 100', 185),
(22, 'Cetirizine', 'Zyrtec', '500mg', 'Capsule', 'Antibiotic', 'Bottle of 60ml', 161),
(23, 'Amoxicillin', 'Advil', '10mg', 'Syrup', 'Antipyretic', 'Vial of 10ml', 379),
(24, 'Cetirizine', 'Tylenol', '500mg', 'Tablet', 'Analgesic', 'Bottle of 60ml', 263),
(25, 'Ibuprofen', 'Amoxil', '500mg', 'Suspension', 'Analgesic', 'Box of 20', 395),
(26, 'Amoxicillin', 'Amoxil', '100mg/5ml', 'Injection', 'Analgesic', 'Bottle of 60ml', 307),
(27, 'Ciprofloxacin', 'Tylenol', '5mg', 'Capsule', 'Antihistamine', 'Box of 100', 197),
(28, 'Cetirizine', 'Advil', '100mg/5ml', 'Suspension', 'Antihistamine', 'Box of 20', 1),
(29, 'Amoxicillin', 'Cipro', '100mg/5ml', 'Suspension', 'Antipyretic', 'Bottle of 60ml', 317),
(30, 'Cetirizine', 'Cipro', '500mg', 'Tablet', 'Analgesic', 'Box of 100', 371),
(31, 'Cetirizine', 'Amoxil', '10mg', 'Tablet', 'Antipyretic', 'Bottle of 60ml', 299),
(32, 'Cetirizine', 'Zyrtec', '250mg', 'Tablet', 'Antipyretic', 'Box of 20', 246),
(33, 'Amoxicillin', 'Cipro', '500mg', 'Injection', 'Antipyretic', 'Box of 20', 140),
(34, 'Amoxicillin', 'Zyrtec', '10mg', 'Syrup', 'Antipyretic', 'Blister pack of 10', 272),
(35, 'Ibuprofen', 'Tylenol', '100mg/5ml', 'Syrup', 'Antipyretic', 'Bottle of 60ml', 380),
(36, 'Ibuprofen', 'Amoxil', '100mg/5ml', 'Syrup', 'Antipyretic', 'Blister pack of 10', 66),
(37, 'Ciprofloxacin', 'Amoxil', '500mg', 'Suspension', 'Analgesic', 'Vial of 10ml', 121),
(38, 'Paracetamol', 'Cipro', '250mg', 'Tablet', 'Anti-inflammatory', 'Bottle of 60ml', 149),
(39, 'Ibuprofen', 'Amoxil', '500mg', 'Injection', 'Antibiotic', 'Box of 100', 342),
(40, 'Ibuprofen', 'Advil', '250mg', 'Capsule', 'Antibiotic', 'Bottle of 60ml', 288),
(41, 'Amoxicillin', 'Tylenol', '5mg', 'Injection', 'Anti-inflammatory', 'Vial of 10ml', 166),
(42, 'Amoxicillin', 'Zyrtec', '100mg/5ml', 'Suspension', 'Antibiotic', 'Bottle of 60ml', 332),
(43, 'Paracetamol', 'Cipro', '500mg', 'Capsule', 'Analgesic', 'Box of 20', 297),
(44, 'Cetirizine', 'Tylenol', '100mg/5ml', 'Syrup', 'Anti-inflammatory', 'Box of 100', 226),
(45, 'Ciprofloxacin', 'Zyrtec', '5mg', 'Suspension', 'Antibiotic', 'Box of 20', 98),
(46, 'Paracetamol', 'Tylenol', '10mg', 'Injection', 'Antipyretic', 'Blister pack of 10', 374),
(47, 'Paracetamol', 'Amoxil', '10mg', 'Tablet', 'Anti-inflammatory', 'Blister pack of 10', 369),
(48, 'Cetirizine', 'Cipro', '250mg', 'Capsule', 'Analgesic', 'Vial of 10ml', 17),
(49, 'Ibuprofen', 'Cipro', '5mg', 'Suspension', 'Antibiotic', 'Box of 100', 11),
(50, 'Amoxicillin', 'Tylenol', '100mg/5ml', 'Injection', 'Analgesic', 'Bottle of 60ml', 294),
(51, 'Amoxicillin', 'Tylenol', '500mg', 'Syrup', 'Anti-inflammatory', 'Box of 20', 336),
(52, 'Ibuprofen', 'Advil', '250mg', 'Syrup', 'Anti-inflammatory', 'Vial of 10ml', 233),
(53, 'Ibuprofen', 'Zyrtec', '5mg', 'Syrup', 'Antihistamine', 'Box of 20', 143),
(54, 'Ciprofloxacin', 'Advil', '250mg', 'Capsule', 'Antipyretic', 'Box of 100', 417),
(55, 'Ibuprofen', 'Tylenol', '500mg', 'Capsule', 'Analgesic', 'Box of 100', 257),
(56, 'Ciprofloxacin', 'Cipro', '10mg', 'Syrup', 'Antibiotic', 'Bottle of 60ml', 339),
(57, 'Cetirizine', 'Tylenol', '10mg', 'Syrup', 'Antihistamine', 'Box of 20', 28),
(58, 'Ciprofloxacin', 'Advil', '250mg', 'Tablet', 'Anti-inflammatory', 'Box of 100', 98),
(59, 'Paracetamol', 'Advil', '250mg', 'Capsule', 'Anti-inflammatory', 'Box of 20', 321),
(60, 'Ibuprofen', 'Amoxil', '100mg/5ml', 'Injection', 'Analgesic', 'Vial of 10ml', 238),
(61, 'Ibuprofen', 'Amoxil', '100mg/5ml', 'Syrup', 'Analgesic', 'Vial of 10ml', 228),
(62, 'Ibuprofen', 'Amoxil', '250mg', 'Suspension', 'Analgesic', 'Blister pack of 10', 471),
(63, 'Ciprofloxacin', 'Advil', '500mg', 'Injection', 'Anti-inflammatory', 'Box of 20', 487),
(64, 'Cetirizine', 'Advil', '100mg/5ml', 'Capsule', 'Antibiotic', 'Box of 20', 409),
(65, 'Cetirizine', 'Tylenol', '250mg', 'Syrup', 'Anti-inflammatory', 'Bottle of 60ml', 199),
(66, 'Amoxicillin', 'Zyrtec', '10mg', 'Injection', 'Anti-inflammatory', 'Vial of 10ml', 440),
(67, 'Cetirizine', 'Amoxil', '500mg', 'Suspension', 'Antipyretic', 'Box of 20', 345),
(68, 'Ciprofloxacin', 'Amoxil', '100mg/5ml', 'Syrup', 'Antihistamine', 'Vial of 10ml', 246),
(69, 'Ibuprofen', 'Zyrtec', '10mg', 'Capsule', 'Analgesic', 'Box of 20', 103),
(70, 'Cetirizine', 'Cipro', '500mg', 'Syrup', 'Anti-inflammatory', 'Blister pack of 10', 266),
(71, 'Amoxicillin', 'Advil', '10mg', 'Suspension', 'Anti-inflammatory', 'Bottle of 60ml', 116),
(72, 'Ibuprofen', 'Cipro', '10mg', 'Capsule', 'Antipyretic', 'Blister pack of 10', 129),
(73, 'Cetirizine', 'Advil', '100mg/5ml', 'Injection', 'Anti-inflammatory', 'Blister pack of 10', 113),
(74, 'Cetirizine', 'Amoxil', '5mg', 'Suspension', 'Antibiotic', 'Blister pack of 10', 406),
(75, 'Amoxicillin', 'Cipro', '10mg', 'Injection', 'Analgesic', 'Blister pack of 10', 225),
(76, 'Cetirizine', 'Tylenol', '5mg', 'Suspension', 'Analgesic', 'Box of 100', 10),
(77, 'Cetirizine', 'Cipro', '5mg', 'Injection', 'Anti-inflammatory', 'Box of 20', 391),
(78, 'Paracetamol', 'Amoxil', '10mg', 'Tablet', 'Antipyretic', 'Box of 100', 29),
(79, 'Paracetamol', 'Zyrtec', '10mg', 'Capsule', 'Anti-inflammatory', 'Box of 100', 386),
(80, 'Ciprofloxacin', 'Cipro', '250mg', 'Syrup', 'Antipyretic', 'Bottle of 60ml', 94),
(81, 'Cetirizine', 'Zyrtec', '100mg/5ml', 'Capsule', 'Antibiotic', 'Box of 20', 484),
(82, 'Cetirizine', 'Advil', '500mg', 'Suspension', 'Antihistamine', 'Box of 100', 344),
(83, 'Paracetamol', 'Amoxil', '250mg', 'Injection', 'Antihistamine', 'Bottle of 60ml', 288),
(84, 'Ciprofloxacin', 'Zyrtec', '250mg', 'Injection', 'Anti-inflammatory', 'Box of 20', 476),
(85, 'Amoxicillin', 'Cipro', '5mg', 'Suspension', 'Antibiotic', 'Box of 20', 379),
(86, 'Ibuprofen', 'Cipro', '250mg', 'Injection', 'Antibiotic', 'Box of 20', 283),
(87, 'Paracetamol', 'Tylenol', '5mg', 'Tablet', 'Antihistamine', 'Box of 20', 425),
(88, 'Cetirizine', 'Tylenol', '250mg', 'Injection', 'Anti-inflammatory', 'Vial of 10ml', 307),
(89, 'Ciprofloxacin', 'Cipro', '100mg/5ml', 'Suspension', 'Anti-inflammatory', 'Blister pack of 10', 381),
(90, 'Paracetamol', 'Zyrtec', '100mg/5ml', 'Suspension', 'Antibiotic', 'Box of 20', 457),
(91, 'Cetirizine', 'Advil', '250mg', 'Syrup', 'Antibiotic', 'Bottle of 60ml', 250),
(92, 'Paracetamol', 'Amoxil', '100mg/5ml', 'Tablet', 'Antibiotic', 'Bottle of 60ml', 113),
(93, 'Paracetamol', 'Cipro', '5mg', 'Tablet', 'Antihistamine', 'Bottle of 60ml', 375),
(94, 'Cetirizine', 'Zyrtec', '10mg', 'Tablet', 'Antipyretic', 'Blister pack of 10', 254),
(95, 'Ibuprofen', 'Advil', '10mg', 'Tablet', 'Antihistamine', 'Vial of 10ml', 247),
(96, 'Paracetamol', 'Cipro', '250mg', 'Capsule', 'Antihistamine', 'Box of 100', 376),
(97, 'Cetirizine', 'Advil', '10mg', 'Capsule', 'Anti-inflammatory', 'Blister pack of 10', 217),
(98, 'Cetirizine', 'Zyrtec', '250mg', 'Capsule', 'Antipyretic', 'Blister pack of 10', 481),
(99, 'Ibuprofen', 'Advil', '250mg', 'Syrup', 'Anti-inflammatory', 'Bottle of 60ml', 137),
(100, 'Cetirizine', 'Cipro', '5mg', 'Suspension', 'Anti-inflammatory', 'Box of 20', 183),
(101, 'Amoxicillin', 'Cipro', '10mg', 'Injection', 'Analgesic', 'Vial of 10ml', 86),
(102, 'Ibuprofen', 'Zyrtec', '500mg', 'Suspension', 'Analgesic', 'Vial of 10ml', 188),
(103, 'Ciprofloxacin', 'Advil', '250mg', 'Suspension', 'Antibiotic', 'Bottle of 60ml', 442),
(104, 'Paracetamol', 'Cipro', '5mg', 'Tablet', 'Analgesic', 'Vial of 10ml', 300),
(105, 'Cetirizine', 'Cipro', '500mg', 'Capsule', 'Anti-inflammatory', 'Bottle of 60ml', 17),
(106, 'Amoxicillin', 'Amoxil', '5mg', 'Suspension', 'Antibiotic', 'Box of 20', 433),
(107, 'Paracetamol', 'Zyrtec', '500mg', 'Suspension', 'Antihistamine', 'Box of 20', 209),
(108, 'Paracetamol', 'Tylenol', '500mg', 'Syrup', 'Antihistamine', 'Box of 20', 395),
(109, 'Cetirizine', 'Amoxil', '100mg/5ml', 'Syrup', 'Analgesic', 'Blister pack of 10', 181),
(110, 'Amoxicillin', 'Cipro', '5mg', 'Suspension', 'Antibiotic', 'Box of 100', 310),
(111, 'Paracetamol', 'Zyrtec', '500mg', 'Injection', 'Antihistamine', 'Blister pack of 10', 243),
(112, 'Amoxicillin', 'Advil', '250mg', 'Injection', 'Antipyretic', 'Blister pack of 10', 455),
(113, 'Ibuprofen', 'Zyrtec', '100mg/5ml', 'Injection', 'Antipyretic', 'Box of 100', 244),
(114, 'Ibuprofen', 'Amoxil', '250mg', 'Syrup', 'Antihistamine', 'Vial of 10ml', 427),
(115, 'Amoxicillin', 'Tylenol', '10mg', 'Capsule', 'Antihistamine', 'Box of 20', 182),
(116, 'Paracetamol', 'Amoxil', '500mg', 'Capsule', 'Antihistamine', 'Box of 20', 165),
(117, 'Amoxicillin', 'Amoxil', '100mg/5ml', 'Tablet', 'Anti-inflammatory', 'Blister pack of 10', 194),
(118, 'Paracetamol', 'Zyrtec', '5mg', 'Injection', 'Antipyretic', 'Blister pack of 10', 243),
(119, 'Cetirizine', 'Amoxil', '5mg', 'Suspension', 'Anti-inflammatory', 'Bottle of 60ml', 270),
(120, 'Paracetamol', 'Amoxil', '10mg', 'Tablet', 'Anti-inflammatory', 'Bottle of 60ml', 469),
(121, 'Amoxicillin', 'Advil', '5mg', 'Capsule', 'Analgesic', 'Box of 100', 204),
(122, 'Cetirizine', 'Advil', '100mg/5ml', 'Syrup', 'Antibiotic', 'Box of 100', 234),
(123, 'Cetirizine', 'Advil', '500mg', 'Syrup', 'Anti-inflammatory', 'Bottle of 60ml', 302),
(124, 'Ciprofloxacin', 'Cipro', '10mg', 'Suspension', 'Antipyretic', 'Vial of 10ml', 327),
(125, 'Paracetamol', 'Amoxil', '100mg/5ml', 'Suspension', 'Anti-inflammatory', 'Bottle of 60ml', 202),
(126, 'Amoxicillin', 'Amoxil', '10mg', 'Syrup', 'Antibiotic', 'Blister pack of 10', 270),
(127, 'Cetirizine', 'Advil', '250mg', 'Suspension', 'Antibiotic', 'Bottle of 60ml', 390),
(128, 'Ibuprofen', 'Advil', '250mg', 'Tablet', 'Antibiotic', 'Blister pack of 10', 432),
(129, 'Cetirizine', 'Amoxil', '500mg', 'Capsule', 'Antipyretic', 'Vial of 10ml', 408),
(130, 'Ibuprofen', 'Amoxil', '10mg', 'Injection', 'Antipyretic', 'Blister pack of 10', 475),
(131, 'Ibuprofen', 'Advil', '5mg', 'Syrup', 'Antihistamine', 'Vial of 10ml', 378),
(132, 'Amoxicillin', 'Zyrtec', '5mg', 'Capsule', 'Analgesic', 'Bottle of 60ml', 261),
(133, 'Cetirizine', 'Amoxil', '5mg', 'Capsule', 'Anti-inflammatory', 'Blister pack of 10', 32),
(134, 'Ibuprofen', 'Zyrtec', '500mg', 'Capsule', 'Antibiotic', 'Box of 100', 389),
(135, 'Paracetamol', 'Amoxil', '10mg', 'Tablet', 'Analgesic', 'Box of 100', 464),
(136, 'Ciprofloxacin', 'Zyrtec', '250mg', 'Injection', 'Antipyretic', 'Blister pack of 10', 415),
(137, 'Paracetamol', 'Advil', '10mg', 'Capsule', 'Antibiotic', 'Blister pack of 10', 140),
(138, 'Paracetamol', 'Zyrtec', '10mg', 'Syrup', 'Antibiotic', 'Vial of 10ml', 141),
(139, 'Cetirizine', 'Amoxil', '500mg', 'Capsule', 'Antihistamine', 'Box of 100', 237),
(140, 'Amoxicillin', 'Amoxil', '500mg', 'Capsule', 'Antipyretic', 'Box of 20', 177),
(141, 'Ciprofloxacin', 'Cipro', '500mg', 'Capsule', 'Anti-inflammatory', 'Box of 20', 185),
(142, 'Ciprofloxacin', 'Advil', '10mg', 'Injection', 'Antipyretic', 'Blister pack of 10', 420),
(143, 'Ibuprofen', 'Cipro', '500mg', 'Capsule', 'Antihistamine', 'Bottle of 60ml', 436),
(144, 'Cetirizine', 'Advil', '10mg', 'Tablet', 'Anti-inflammatory', 'Box of 20', 449),
(145, 'Amoxicillin', 'Zyrtec', '10mg', 'Suspension', 'Anti-inflammatory', 'Box of 20', 460),
(146, 'Cetirizine', 'Amoxil', '500mg', 'Suspension', 'Anti-inflammatory', 'Box of 20', 234),
(147, 'Amoxicillin', 'Tylenol', '100mg/5ml', 'Tablet', 'Anti-inflammatory', 'Box of 20', 373),
(148, 'Cetirizine', 'Tylenol', '500mg', 'Tablet', 'Antipyretic', 'Box of 20', 452),
(149, 'Cetirizine', 'Advil', '250mg', 'Injection', 'Anti-inflammatory', 'Blister pack of 10', 269),
(150, 'Ibuprofen', 'Cipro', '100mg/5ml', 'Suspension', 'Analgesic', 'Vial of 10ml', 185),
(151, 'Ciprofloxacin', 'Cipro', '500mg', 'Suspension', 'Antibiotic', 'Box of 20', 397),
(152, 'Ciprofloxacin', 'Amoxil', '500mg', 'Tablet', 'Antihistamine', 'Vial of 10ml', 499),
(153, 'Paracetamol', 'Zyrtec', '100mg/5ml', 'Syrup', 'Antipyretic', 'Box of 20', 301),
(154, 'Amoxicillin', 'Advil', '5mg', 'Syrup', 'Anti-inflammatory', 'Box of 20', 162),
(155, 'Amoxicillin', 'Zyrtec', '250mg', 'Tablet', 'Antihistamine', 'Bottle of 60ml', 230),
(156, 'Ibuprofen', 'Cipro', '100mg/5ml', 'Suspension', 'Antipyretic', 'Bottle of 60ml', 402),
(157, 'Ciprofloxacin', 'Zyrtec', '250mg', 'Syrup', 'Antipyretic', 'Vial of 10ml', 488),
(158, 'Ibuprofen', 'Amoxil', '500mg', 'Capsule', 'Antihistamine', 'Bottle of 60ml', 67),
(159, 'Ciprofloxacin', 'Zyrtec', '10mg', 'Suspension', 'Antipyretic', 'Bottle of 60ml', 84),
(160, 'Ibuprofen', 'Cipro', '10mg', 'Capsule', 'Analgesic', 'Vial of 10ml', 326),
(161, 'Ciprofloxacin', 'Advil', '5mg', 'Tablet', 'Analgesic', 'Box of 100', 248),
(162, 'Amoxicillin', 'Tylenol', '10mg', 'Capsule', 'Antibiotic', 'Box of 100', 131),
(163, 'Paracetamol', 'Zyrtec', '500mg', 'Suspension', 'Antipyretic', 'Box of 20', 122),
(164, 'Cetirizine', 'Zyrtec', '250mg', 'Injection', 'Anti-inflammatory', 'Box of 100', 57),
(165, 'Ciprofloxacin', 'Cipro', '10mg', 'Capsule', 'Analgesic', 'Vial of 10ml', 201),
(166, 'Paracetamol', 'Amoxil', '250mg', 'Injection', 'Anti-inflammatory', 'Blister pack of 10', 176),
(167, 'Cetirizine', 'Tylenol', '500mg', 'Syrup', 'Antibiotic', 'Blister pack of 10', 466),
(168, 'Ciprofloxacin', 'Cipro', '5mg', 'Tablet', 'Anti-inflammatory', 'Blister pack of 10', 494),
(169, 'Amoxicillin', 'Advil', '250mg', 'Tablet', 'Analgesic', 'Box of 100', 273),
(170, 'Cetirizine', 'Amoxil', '10mg', 'Syrup', 'Antibiotic', 'Box of 100', 165),
(171, 'Paracetamol', 'Zyrtec', '5mg', 'Injection', 'Anti-inflammatory', 'Vial of 10ml', 330),
(172, 'Amoxicillin', 'Cipro', '250mg', 'Syrup', 'Antibiotic', 'Blister pack of 10', 315),
(173, 'Paracetamol', 'Tylenol', '5mg', 'Suspension', 'Analgesic', 'Bottle of 60ml', 44),
(174, 'Amoxicillin', 'Zyrtec', '100mg/5ml', 'Capsule', 'Analgesic', 'Box of 20', 188),
(175, 'Ibuprofen', 'Amoxil', '100mg/5ml', 'Suspension', 'Antihistamine', 'Vial of 10ml', 330),
(176, 'Paracetamol', 'Tylenol', '100mg/5ml', 'Injection', 'Analgesic', 'Vial of 10ml', 71),
(177, 'Cetirizine', 'Advil', '500mg', 'Capsule', 'Analgesic', 'Box of 20', 469),
(178, 'Cetirizine', 'Advil', '100mg/5ml', 'Tablet', 'Antihistamine', 'Bottle of 60ml', 98),
(179, 'Ciprofloxacin', 'Tylenol', '10mg', 'Injection', 'Antibiotic', 'Vial of 10ml', 204),
(180, 'Paracetamol', 'Cipro', '500mg', 'Syrup', 'Antipyretic', 'Blister pack of 10', 400),
(181, 'Cetirizine', 'Cipro', '10mg', 'Syrup', 'Antipyretic', 'Box of 100', 100),
(182, 'Cetirizine', 'Zyrtec', '500mg', 'Capsule', 'Analgesic', 'Box of 20', 432),
(183, 'Amoxicillin', 'Tylenol', '100mg/5ml', 'Suspension', 'Anti-inflammatory', 'Bottle of 60ml', 495),
(184, 'Paracetamol', 'Advil', '500mg', 'Tablet', 'Antihistamine', 'Box of 20', 110),
(185, 'Cetirizine', 'Tylenol', '500mg', 'Syrup', 'Analgesic', 'Bottle of 60ml', 164),
(186, 'Ciprofloxacin', 'Zyrtec', '5mg', 'Suspension', 'Antipyretic', 'Box of 20', 355),
(187, 'Ibuprofen', 'Tylenol', '500mg', 'Suspension', 'Antipyretic', 'Vial of 10ml', 206),
(188, 'Cetirizine', 'Tylenol', '5mg', 'Tablet', 'Antipyretic', 'Box of 20', 169),
(189, 'Paracetamol', 'Advil', '250mg', 'Syrup', 'Antibiotic', 'Bottle of 60ml', 133),
(190, 'Ibuprofen', 'Zyrtec', '100mg/5ml', 'Tablet', 'Antihistamine', 'Bottle of 60ml', 404),
(191, 'Amoxicillin', 'Zyrtec', '5mg', 'Injection', 'Antibiotic', 'Box of 100', 308),
(192, 'Cetirizine', 'Advil', '100mg/5ml', 'Tablet', 'Antihistamine', 'Bottle of 60ml', 30),
(193, 'Amoxicillin', 'Amoxil', '250mg', 'Syrup', 'Antipyretic', 'Box of 20', 91),
(194, 'Paracetamol', 'Cipro', '10mg', 'Tablet', 'Antibiotic', 'Vial of 10ml', 187),
(195, 'Cetirizine', 'Cipro', '5mg', 'Suspension', 'Analgesic', 'Box of 20', 472),
(196, 'Ciprofloxacin', 'Cipro', '250mg', 'Tablet', 'Antipyretic', 'Bottle of 60ml', 463),
(197, 'Ibuprofen', 'Tylenol', '250mg', 'Capsule', 'Antipyretic', 'Blister pack of 10', 390),
(198, 'Ciprofloxacin', 'Advil', '5mg', 'Syrup', 'Analgesic', 'Vial of 10ml', 399),
(199, 'Cetirizine', 'Tylenol', '10mg', 'Syrup', 'Analgesic', 'Bottle of 60ml', 136),
(200, 'Ciprofloxacin', 'Cipro', '100mg/5ml', 'Syrup', 'Antibiotic', 'Bottle of 60ml', 75),
(201, 'Paracetamol', 'Tylenol', '500mg', 'Capsule', 'Antihistamine', 'Vial of 10ml', 257),
(202, 'Amoxicillin', 'Advil', '100mg/5ml', 'Syrup', 'Antibiotic', 'Box of 20', 161),
(203, 'Ciprofloxacin', 'Cipro', '500mg', 'Syrup', 'Analgesic', 'Box of 100', 424),
(204, 'Amoxicillin', 'Tylenol', '250mg', 'Injection', 'Anti-inflammatory', 'Bottle of 60ml', 405),
(205, 'Cetirizine', 'Amoxil', '250mg', 'Syrup', 'Antipyretic', 'Box of 100', 61),
(206, 'Paracetamol', 'Cipro', '500mg', 'Suspension', 'Analgesic', 'Box of 100', 145),
(207, 'Amoxicillin', 'Advil', '10mg', 'Capsule', 'Analgesic', 'Bottle of 60ml', 114),
(208, 'Ibuprofen', 'Amoxil', '250mg', 'Syrup', 'Anti-inflammatory', 'Box of 100', 74),
(209, 'Ibuprofen', 'Amoxil', '250mg', 'Suspension', 'Analgesic', 'Blister pack of 10', 278),
(210, 'Amoxicillin', 'Tylenol', '250mg', 'Injection', 'Antihistamine', 'Blister pack of 10', 404),
(211, 'Ciprofloxacin', 'Cipro', '100mg/5ml', 'Syrup', 'Antibiotic', 'Bottle of 60ml', 172),
(212, 'Ciprofloxacin', 'Amoxil', '500mg', 'Syrup', 'Anti-inflammatory', 'Bottle of 60ml', 191),
(213, 'Amoxicillin', 'Zyrtec', '500mg', 'Injection', 'Anti-inflammatory', 'Bottle of 60ml', 428),
(214, 'Paracetamol', 'Cipro', '500mg', 'Capsule', 'Antibiotic', 'Blister pack of 10', 489),
(215, 'Cetirizine', 'Zyrtec', '100mg/5ml', 'Suspension', 'Antipyretic', 'Blister pack of 10', 265),
(216, 'Ibuprofen', 'Advil', '250mg', 'Injection', 'Antipyretic', 'Vial of 10ml', 376),
(217, 'Amoxicillin', 'Amoxil', '250mg', 'Injection', 'Analgesic', 'Box of 20', 30),
(218, 'Ibuprofen', 'Zyrtec', '500mg', 'Syrup', 'Analgesic', 'Box of 100', 322),
(219, 'Amoxicillin', 'Cipro', '500mg', 'Suspension', 'Antihistamine', 'Vial of 10ml', 127),
(220, 'Amoxicillin', 'Amoxil', '250mg', 'Tablet', 'Antibiotic', 'Box of 20', 95),
(221, 'Ciprofloxacin', 'Tylenol', '10mg', 'Suspension', 'Analgesic', 'Vial of 10ml', 259),
(222, 'Amoxicillin', 'Advil', '10mg', 'Capsule', 'Antibiotic', 'Bottle of 60ml', 178),
(223, 'Paracetamol', 'Advil', '100mg/5ml', 'Capsule', 'Antibiotic', 'Vial of 10ml', 280),
(224, 'Ciprofloxacin', 'Cipro', '5mg', 'Syrup', 'Antipyretic', 'Vial of 10ml', 14),
(225, 'Cetirizine', 'Amoxil', '500mg', 'Syrup', 'Antibiotic', 'Box of 100', 140),
(226, 'Amoxicillin', 'Advil', '100mg/5ml', 'Tablet', 'Analgesic', 'Vial of 10ml', 426),
(227, 'Ibuprofen', 'Amoxil', '500mg', 'Tablet', 'Antibiotic', 'Bottle of 60ml', 6),
(228, 'Ciprofloxacin', 'Tylenol', '10mg', 'Capsule', 'Antibiotic', 'Blister pack of 10', 309),
(229, 'Amoxicillin', 'Cipro', '5mg', 'Tablet', 'Antipyretic', 'Blister pack of 10', 202),
(230, 'Ciprofloxacin', 'Amoxil', '100mg/5ml', 'Syrup', 'Anti-inflammatory', 'Vial of 10ml', 397),
(231, 'Paracetamol', 'Advil', '5mg', 'Suspension', 'Analgesic', 'Box of 100', 4),
(232, 'Ibuprofen', 'Cipro', '100mg/5ml', 'Suspension', 'Antibiotic', 'Box of 100', 5),
(233, 'Amoxicillin', 'Advil', '500mg', 'Syrup', 'Antipyretic', 'Box of 100', 239),
(234, 'Paracetamol', 'Zyrtec', '500mg', 'Injection', 'Anti-inflammatory', 'Box of 20', 197),
(235, 'Ciprofloxacin', 'Zyrtec', '5mg', 'Suspension', 'Antibiotic', 'Blister pack of 10', 273),
(236, 'Ciprofloxacin', 'Cipro', '500mg', 'Tablet', 'Analgesic', 'Vial of 10ml', 493),
(237, 'Ibuprofen', 'Cipro', '10mg', 'Capsule', 'Anti-inflammatory', 'Box of 100', 133),
(238, 'Amoxicillin', 'Zyrtec', '5mg', 'Tablet', 'Anti-inflammatory', 'Vial of 10ml', 498),
(239, 'Cetirizine', 'Amoxil', '5mg', 'Capsule', 'Antihistamine', 'Bottle of 60ml', 339),
(240, 'Cetirizine', 'Tylenol', '5mg', 'Capsule', 'Antibiotic', 'Box of 20', 147),
(241, 'Cetirizine', 'Zyrtec', '10mg', 'Syrup', 'Anti-inflammatory', 'Bottle of 60ml', 72),
(242, 'Paracetamol', 'Tylenol', '100mg/5ml', 'Capsule', 'Antipyretic', 'Box of 20', 296),
(243, 'Ibuprofen', 'Amoxil', '10mg', 'Suspension', 'Analgesic', 'Bottle of 60ml', 363),
(244, 'Cetirizine', 'Zyrtec', '100mg/5ml', 'Injection', 'Antibiotic', 'Box of 20', 473),
(245, 'Ibuprofen', 'Amoxil', '5mg', 'Suspension', 'Analgesic', 'Vial of 10ml', 220),
(246, 'Ciprofloxacin', 'Tylenol', '250mg', 'Capsule', 'Antipyretic', 'Bottle of 60ml', 355),
(247, 'Amoxicillin', 'Cipro', '500mg', 'Suspension', 'Antibiotic', 'Box of 20', 199),
(248, 'Ibuprofen', 'Advil', '100mg/5ml', 'Suspension', 'Analgesic', 'Blister pack of 10', 228),
(249, 'Cetirizine', 'Cipro', '5mg', 'Tablet', 'Antibiotic', 'Box of 20', 37),
(250, 'Ibuprofen', 'Advil', '10mg', 'Capsule', 'Antihistamine', 'Vial of 10ml', 323),
(251, 'Ciprofloxacin', 'Advil', '100mg/5ml', 'Suspension', 'Antipyretic', 'Blister pack of 10', 363),
(252, 'Amoxicillin', 'Tylenol', '500mg', 'Injection', 'Antibiotic', 'Blister pack of 10', 434),
(253, 'Amoxicillin', 'Cipro', '100mg/5ml', 'Tablet', 'Analgesic', 'Box of 100', 164),
(254, 'Ciprofloxacin', 'Tylenol', '10mg', 'Capsule', 'Analgesic', 'Bottle of 60ml', 183),
(255, 'Cetirizine', 'Advil', '5mg', 'Syrup', 'Antipyretic', 'Box of 20', 191),
(256, 'Paracetamol', 'Amoxil', '5mg', 'Tablet', 'Antibiotic', 'Blister pack of 10', 140),
(257, 'Amoxicillin', 'Advil', '500mg', 'Injection', 'Antibiotic', 'Box of 100', 327),
(258, 'Ciprofloxacin', 'Amoxil', '250mg', 'Tablet', 'Antibiotic', 'Vial of 10ml', 318),
(259, 'Ciprofloxacin', 'Zyrtec', '10mg', 'Syrup', 'Anti-inflammatory', 'Vial of 10ml', 404),
(260, 'Ciprofloxacin', 'Tylenol', '100mg/5ml', 'Suspension', 'Antihistamine', 'Blister pack of 10', 352),
(261, 'Ibuprofen', 'Zyrtec', '250mg', 'Suspension', 'Anti-inflammatory', 'Box of 100', 482),
(262, 'Cetirizine', 'Cipro', '100mg/5ml', 'Suspension', 'Antibiotic', 'Box of 20', 170),
(263, 'Ciprofloxacin', 'Advil', '250mg', 'Injection', 'Analgesic', 'Box of 20', 291),
(264, 'Paracetamol', 'Zyrtec', '500mg', 'Tablet', 'Antipyretic', 'Box of 20', 427),
(265, 'Amoxicillin', 'Cipro', '500mg', 'Injection', 'Antihistamine', 'Box of 20', 4),
(266, 'Ciprofloxacin', 'Amoxil', '100mg/5ml', 'Syrup', 'Antihistamine', 'Blister pack of 10', 225),
(267, 'Cetirizine', 'Cipro', '250mg', 'Tablet', 'Antibiotic', 'Bottle of 60ml', 464),
(268, 'Paracetamol', 'Zyrtec', '10mg', 'Injection', 'Antihistamine', 'Blister pack of 10', 142),
(269, 'Ibuprofen', 'Zyrtec', '250mg', 'Capsule', 'Antibiotic', 'Bottle of 60ml', 79),
(270, 'Ibuprofen', 'Amoxil', '100mg/5ml', 'Suspension', 'Antihistamine', 'Box of 100', 64),
(271, 'Cetirizine', 'Cipro', '10mg', 'Syrup', 'Antibiotic', 'Box of 20', 33),
(272, 'Ciprofloxacin', 'Cipro', '100mg/5ml', 'Capsule', 'Antihistamine', 'Vial of 10ml', 9),
(273, 'Ciprofloxacin', 'Amoxil', '10mg', 'Syrup', 'Antihistamine', 'Vial of 10ml', 29),
(274, 'Amoxicillin', 'Tylenol', '5mg', 'Syrup', 'Antibiotic', 'Vial of 10ml', 417),
(275, 'Cetirizine', 'Amoxil', '250mg', 'Tablet', 'Antipyretic', 'Box of 100', 215),
(276, 'Amoxicillin', 'Tylenol', '10mg', 'Injection', 'Antibiotic', 'Box of 20', 243),
(277, 'Ibuprofen', 'Zyrtec', '500mg', 'Capsule', 'Analgesic', 'Bottle of 60ml', 440),
(278, 'Amoxicillin', 'Amoxil', '500mg', 'Injection', 'Antihistamine', 'Bottle of 60ml', 374),
(279, 'Cetirizine', 'Amoxil', '10mg', 'Capsule', 'Antihistamine', 'Box of 20', 225),
(280, 'Ibuprofen', 'Tylenol', '500mg', 'Injection', 'Antipyretic', 'Vial of 10ml', 421),
(281, 'Ibuprofen', 'Amoxil', '250mg', 'Suspension', 'Anti-inflammatory', 'Bottle of 60ml', 122),
(282, 'Amoxicillin', 'Cipro', '100mg/5ml', 'Tablet', 'Analgesic', 'Vial of 10ml', 254),
(283, 'Cetirizine', 'Advil', '100mg/5ml', 'Injection', 'Analgesic', 'Vial of 10ml', 386),
(284, 'Paracetamol', 'Amoxil', '500mg', 'Syrup', 'Antibiotic', 'Blister pack of 10', 277),
(285, 'Paracetamol', 'Zyrtec', '100mg/5ml', 'Tablet', 'Antipyretic', 'Bottle of 60ml', 18),
(286, 'Ciprofloxacin', 'Advil', '100mg/5ml', 'Injection', 'Antibiotic', 'Blister pack of 10', 496),
(287, 'Cetirizine', 'Zyrtec', '500mg', 'Tablet', 'Analgesic', 'Vial of 10ml', 214),
(288, 'Paracetamol', 'Zyrtec', '5mg', 'Syrup', 'Analgesic', 'Box of 20', 330),
(289, 'Paracetamol', 'Cipro', '500mg', 'Suspension', 'Anti-inflammatory', 'Box of 100', 82),
(290, 'Ibuprofen', 'Cipro', '500mg', 'Injection', 'Analgesic', 'Bottle of 60ml', 490),
(291, 'Paracetamol', 'Cipro', '250mg', 'Capsule', 'Anti-inflammatory', 'Box of 100', 478),
(292, 'Cetirizine', 'Advil', '5mg', 'Tablet', 'Anti-inflammatory', 'Blister pack of 10', 255),
(293, 'Cetirizine', 'Amoxil', '100mg/5ml', 'Syrup', 'Antibiotic', 'Box of 20', 242),
(294, 'Ciprofloxacin', 'Tylenol', '5mg', 'Syrup', 'Anti-inflammatory', 'Blister pack of 10', 239),
(295, 'Ibuprofen', 'Cipro', '5mg', 'Tablet', 'Analgesic', 'Box of 100', 223),
(296, 'Ibuprofen', 'Amoxil', '5mg', 'Capsule', 'Analgesic', 'Vial of 10ml', 485),
(297, 'Ibuprofen', 'Advil', '5mg', 'Injection', 'Anti-inflammatory', 'Blister pack of 10', 453),
(298, 'Amoxicillin', 'Amoxil', '10mg', 'Capsule', 'Antihistamine', 'Bottle of 60ml', 64),
(299, 'Ibuprofen', 'Amoxil', '100mg/5ml', 'Suspension', 'Analgesic', 'Box of 100', 287),
(300, 'Cetirizine', 'Cipro', '5mg', 'Capsule', 'Antihistamine', 'Blister pack of 10', 220),
(301, 'Ciprofloxacin', 'Advil', '250mg', 'Syrup', 'Analgesic', 'Bottle of 60ml', 226),
(302, 'Paracetamol', 'Cipro', '5mg', 'Injection', 'Antibiotic', 'Box of 20', 220),
(303, 'Ciprofloxacin', 'Cipro', '5mg', 'Tablet', 'Antibiotic', 'Blister pack of 10', 145),
(304, 'Cetirizine', 'Cipro', '100mg/5ml', 'Injection', 'Analgesic', 'Bottle of 60ml', 449),
(305, 'Paracetamol', 'Amoxil', '100mg/5ml', 'Capsule', 'Antihistamine', 'Box of 20', 484),
(306, 'Cetirizine', 'Advil', '250mg', 'Injection', 'Analgesic', 'Blister pack of 10', 262),
(307, 'Ciprofloxacin', 'Advil', '100mg/5ml', 'Syrup', 'Antibiotic', 'Box of 100', 217),
(308, 'Ibuprofen', 'Cipro', '250mg', 'Injection', 'Antipyretic', 'Box of 100', 75),
(309, 'Ciprofloxacin', 'Zyrtec', '5mg', 'Suspension', 'Antihistamine', 'Blister pack of 10', 326),
(310, 'Paracetamol', 'Tylenol', '100mg/5ml', 'Syrup', 'Analgesic', 'Blister pack of 10', 228),
(311, 'Ciprofloxacin', 'Tylenol', '500mg', 'Injection', 'Antipyretic', 'Blister pack of 10', 209),
(312, 'Ciprofloxacin', 'Amoxil', '250mg', 'Capsule', 'Analgesic', 'Bottle of 60ml', 328),
(313, 'Ibuprofen', 'Advil', '5mg', 'Suspension', 'Antibiotic', 'Blister pack of 10', 268),
(314, 'Ibuprofen', 'Advil', '250mg', 'Injection', 'Antihistamine', 'Blister pack of 10', 418),
(315, 'Amoxicillin', 'Amoxil', '100mg/5ml', 'Capsule', 'Anti-inflammatory', 'Bottle of 60ml', 393),
(316, 'Amoxicillin', 'Tylenol', '10mg', 'Injection', 'Antipyretic', 'Vial of 10ml', 264),
(317, 'Ibuprofen', 'Zyrtec', '500mg', 'Injection', 'Antipyretic', 'Box of 100', 455),
(318, 'Amoxicillin', 'Amoxil', '5mg', 'Tablet', 'Anti-inflammatory', 'Vial of 10ml', 407),
(319, 'Ibuprofen', 'Tylenol', '100mg/5ml', 'Syrup', 'Antipyretic', 'Vial of 10ml', 359),
(320, 'Ibuprofen', 'Amoxil', '500mg', 'Syrup', 'Analgesic', 'Box of 100', 67),
(321, 'Amoxicillin', 'Advil', '500mg', 'Tablet', 'Antihistamine', 'Blister pack of 10', 65),
(322, 'Ciprofloxacin', 'Cipro', '5mg', 'Syrup', 'Anti-inflammatory', 'Bottle of 60ml', 122),
(323, 'Cetirizine', 'Tylenol', '250mg', 'Syrup', 'Anti-inflammatory', 'Vial of 10ml', 431),
(324, 'Paracetamol', 'Amoxil', '100mg/5ml', 'Tablet', 'Anti-inflammatory', 'Bottle of 60ml', 269),
(325, 'Ibuprofen', 'Cipro', '5mg', 'Injection', 'Antihistamine', 'Box of 100', 470),
(326, 'Ibuprofen', 'Cipro', '5mg', 'Tablet', 'Antibiotic', 'Vial of 10ml', 279),
(327, 'Paracetamol', 'Amoxil', '500mg', 'Syrup', 'Antibiotic', 'Box of 20', 154),
(328, 'Ibuprofen', 'Cipro', '100mg/5ml', 'Capsule', 'Antibiotic', 'Box of 20', 374),
(329, 'Ciprofloxacin', 'Cipro', '10mg', 'Injection', 'Antibiotic', 'Blister pack of 10', 112),
(330, 'Ibuprofen', 'Cipro', '10mg', 'Injection', 'Antihistamine', 'Vial of 10ml', 53),
(331, 'Cetirizine', 'Zyrtec', '5mg', 'Tablet', 'Antipyretic', 'Box of 20', 48),
(332, 'Cetirizine', 'Cipro', '500mg', 'Tablet', 'Analgesic', 'Box of 20', 386),
(333, 'Cetirizine', 'Amoxil', '500mg', 'Tablet', 'Antihistamine', 'Box of 100', 258),
(334, 'Ciprofloxacin', 'Cipro', '100mg/5ml', 'Capsule', 'Antipyretic', 'Vial of 10ml', 109),
(335, 'Cetirizine', 'Tylenol', '500mg', 'Syrup', 'Analgesic', 'Box of 100', 359),
(336, 'Amoxicillin', 'Advil', '500mg', 'Injection', 'Antihistamine', 'Blister pack of 10', 458),
(337, 'Amoxicillin', 'Amoxil', '500mg', 'Suspension', 'Antipyretic', 'Box of 20', 201),
(338, 'Ibuprofen', 'Cipro', '250mg', 'Suspension', 'Antihistamine', 'Bottle of 60ml', 304),
(339, 'Cetirizine', 'Cipro', '100mg/5ml', 'Suspension', 'Antipyretic', 'Vial of 10ml', 454),
(340, 'Amoxicillin', 'Advil', '250mg', 'Tablet', 'Anti-inflammatory', 'Box of 20', 22),
(341, 'Ibuprofen', 'Advil', '5mg', 'Injection', 'Anti-inflammatory', 'Bottle of 60ml', 213),
(342, 'Cetirizine', 'Cipro', '500mg', 'Capsule', 'Antibiotic', 'Bottle of 60ml', 105),
(343, 'Ciprofloxacin', 'Cipro', '5mg', 'Capsule', 'Antihistamine', 'Vial of 10ml', 258),
(344, 'Amoxicillin', 'Zyrtec', '5mg', 'Suspension', 'Analgesic', 'Blister pack of 10', 50),
(345, 'Cetirizine', 'Cipro', '500mg', 'Syrup', 'Analgesic', 'Vial of 10ml', 17),
(346, 'Ciprofloxacin', 'Amoxil', '100mg/5ml', 'Suspension', 'Antipyretic', 'Vial of 10ml', 8),
(347, 'Paracetamol', 'Amoxil', '250mg', 'Tablet', 'Analgesic', 'Vial of 10ml', 92),
(348, 'Amoxicillin', 'Amoxil', '500mg', 'Suspension', 'Anti-inflammatory', 'Blister pack of 10', 197),
(349, 'Paracetamol', 'Advil', '5mg', 'Syrup', 'Anti-inflammatory', 'Bottle of 60ml', 55),
(350, 'Paracetamol', 'Advil', '500mg', 'Syrup', 'Anti-inflammatory', 'Box of 20', 139),
(351, 'Ciprofloxacin', 'Cipro', '500mg', 'Suspension', 'Anti-inflammatory', 'Vial of 10ml', 247),
(352, 'Paracetamol', 'Zyrtec', '10mg', 'Capsule', 'Anti-inflammatory', 'Bottle of 60ml', 470),
(353, 'Ibuprofen', 'Advil', '500mg', 'Injection', 'Antibiotic', 'Blister pack of 10', 239),
(354, 'Amoxicillin', 'Amoxil', '100mg/5ml', 'Capsule', 'Analgesic', 'Box of 100', 239),
(355, 'Cetirizine', 'Amoxil', '500mg', 'Syrup', 'Anti-inflammatory', 'Blister pack of 10', 372),
(356, 'Paracetamol', 'Tylenol', '10mg', 'Suspension', 'Antibiotic', 'Vial of 10ml', 37),
(357, 'Cetirizine', 'Cipro', '100mg/5ml', 'Injection', 'Antipyretic', 'Box of 20', 42),
(358, 'Cetirizine', 'Tylenol', '250mg', 'Suspension', 'Antipyretic', 'Bottle of 60ml', 256),
(359, 'Amoxicillin', 'Zyrtec', '250mg', 'Suspension', 'Antibiotic', 'Vial of 10ml', 232),
(360, 'Cetirizine', 'Cipro', '5mg', 'Syrup', 'Antihistamine', 'Box of 20', 464),
(361, 'Ibuprofen', 'Tylenol', '250mg', 'Tablet', 'Antibiotic', 'Box of 100', 325),
(362, 'Paracetamol', 'Amoxil', '250mg', 'Capsule', 'Antipyretic', 'Bottle of 60ml', 225),
(363, 'Amoxicillin', 'Zyrtec', '250mg', 'Injection', 'Anti-inflammatory', 'Box of 20', 32),
(364, 'Cetirizine', 'Zyrtec', '5mg', 'Suspension', 'Antibiotic', 'Vial of 10ml', 170),
(365, 'Paracetamol', 'Tylenol', '5mg', 'Injection', 'Antibiotic', 'Blister pack of 10', 292),
(366, 'Ibuprofen', 'Tylenol', '5mg', 'Capsule', 'Anti-inflammatory', 'Blister pack of 10', 313),
(367, 'Amoxicillin', 'Advil', '10mg', 'Capsule', 'Anti-inflammatory', 'Box of 20', 359),
(368, 'Paracetamol', 'Zyrtec', '100mg/5ml', 'Syrup', 'Antihistamine', 'Box of 20', 17),
(369, 'Ibuprofen', 'Amoxil', '500mg', 'Injection', 'Antipyretic', 'Box of 20', 425),
(370, 'Ibuprofen', 'Zyrtec', '100mg/5ml', 'Syrup', 'Antipyretic', 'Blister pack of 10', 330),
(371, 'Ciprofloxacin', 'Cipro', '5mg', 'Suspension', 'Antipyretic', 'Box of 20', 6),
(372, 'Ibuprofen', 'Zyrtec', '10mg', 'Injection', 'Antipyretic', 'Box of 20', 39),
(373, 'Ciprofloxacin', 'Zyrtec', '500mg', 'Capsule', 'Antibiotic', 'Blister pack of 10', 12),
(374, 'Paracetamol', 'Cipro', '250mg', 'Injection', 'Antihistamine', 'Blister pack of 10', 280),
(375, 'Paracetamol', 'Cipro', '500mg', 'Suspension', 'Analgesic', 'Blister pack of 10', 242),
(376, 'Paracetamol', 'Cipro', '10mg', 'Injection', 'Analgesic', 'Bottle of 60ml', 167),
(377, 'Amoxicillin', 'Cipro', '5mg', 'Suspension', 'Analgesic', 'Blister pack of 10', 83),
(378, 'Ibuprofen', 'Advil', '250mg', 'Capsule', 'Antibiotic', 'Box of 20', 361),
(379, 'Paracetamol', 'Zyrtec', '10mg', 'Suspension', 'Anti-inflammatory', 'Box of 100', 301),
(380, 'Paracetamol', 'Cipro', '5mg', 'Suspension', 'Antipyretic', 'Box of 20', 461),
(381, 'Ciprofloxacin', 'Zyrtec', '100mg/5ml', 'Suspension', 'Antibiotic', 'Vial of 10ml', 293),
(382, 'Cetirizine', 'Advil', '10mg', 'Injection', 'Antibiotic', 'Bottle of 60ml', 76),
(383, 'Ciprofloxacin', 'Advil', '100mg/5ml', 'Injection', 'Antipyretic', 'Box of 100', 498),
(384, 'Cetirizine', 'Cipro', '100mg/5ml', 'Capsule', 'Antipyretic', 'Vial of 10ml', 221),
(385, 'Cetirizine', 'Tylenol', '5mg', 'Suspension', 'Analgesic', 'Bottle of 60ml', 207),
(386, 'Cetirizine', 'Advil', '100mg/5ml', 'Injection', 'Antipyretic', 'Blister pack of 10', 422),
(387, 'Amoxicillin', 'Zyrtec', '10mg', 'Capsule', 'Antihistamine', 'Box of 100', 217),
(388, 'Ciprofloxacin', 'Amoxil', '250mg', 'Tablet', 'Analgesic', 'Vial of 10ml', 329),
(389, 'Cetirizine', 'Tylenol', '500mg', 'Syrup', 'Antihistamine', 'Box of 100', 478),
(390, 'Paracetamol', 'Cipro', '500mg', 'Injection', 'Antihistamine', 'Box of 20', 299),
(391, 'Ciprofloxacin', 'Tylenol', '250mg', 'Capsule', 'Analgesic', 'Bottle of 60ml', 43),
(392, 'Ciprofloxacin', 'Advil', '250mg', 'Injection', 'Anti-inflammatory', 'Box of 100', 330),
(393, 'Cetirizine', 'Advil', '10mg', 'Capsule', 'Antibiotic', 'Box of 100', 61),
(394, 'Paracetamol', 'Zyrtec', '5mg', 'Tablet', 'Analgesic', 'Box of 20', 237),
(395, 'Cetirizine', 'Cipro', '100mg/5ml', 'Injection', 'Anti-inflammatory', 'Box of 20', 381),
(396, 'Cetirizine', 'Cipro', '250mg', 'Injection', 'Antibiotic', 'Bottle of 60ml', 493),
(397, 'Ciprofloxacin', 'Cipro', '100mg/5ml', 'Capsule', 'Antibiotic', 'Box of 100', 318),
(398, 'Ciprofloxacin', 'Zyrtec', '250mg', 'Capsule', 'Analgesic', 'Box of 20', 139),
(399, 'Ciprofloxacin', 'Advil', '500mg', 'Injection', 'Analgesic', 'Box of 20', 285),
(400, 'Amoxicillin', 'Advil', '250mg', 'Capsule', 'Antibiotic', 'Blister pack of 10', 477),
(401, 'Ibuprofen', 'Cipro', '5mg', 'Capsule', 'Anti-inflammatory', 'Blister pack of 10', 203),
(402, 'Cetirizine', 'Cipro', '500mg', 'Injection', 'Anti-inflammatory', 'Box of 100', 254),
(403, 'Paracetamol', 'Tylenol', '100mg/5ml', 'Syrup', 'Antibiotic', 'Vial of 10ml', 497),
(404, 'Amoxicillin', 'Amoxil', '100mg/5ml', 'Syrup', 'Analgesic', 'Blister pack of 10', 192),
(405, 'Ciprofloxacin', 'Amoxil', '500mg', 'Tablet', 'Antipyretic', 'Bottle of 60ml', 255),
(406, 'Amoxicillin', 'Cipro', '500mg', 'Suspension', 'Antibiotic', 'Box of 100', 280),
(407, 'Ibuprofen', 'Cipro', '500mg', 'Suspension', 'Anti-inflammatory', 'Bottle of 60ml', 31),
(408, 'Ibuprofen', 'Tylenol', '10mg', 'Capsule', 'Antipyretic', 'Box of 20', 386),
(409, 'Cetirizine', 'Advil', '100mg/5ml', 'Syrup', 'Antipyretic', 'Vial of 10ml', 325),
(410, 'Ciprofloxacin', 'Zyrtec', '500mg', 'Syrup', 'Antibiotic', 'Box of 20', 276),
(411, 'Paracetamol', 'Cipro', '250mg', 'Injection', 'Antipyretic', 'Vial of 10ml', 396),
(412, 'Ibuprofen', 'Zyrtec', '10mg', 'Syrup', 'Anti-inflammatory', 'Box of 100', 208),
(413, 'Ibuprofen', 'Amoxil', '5mg', 'Suspension', 'Anti-inflammatory', 'Box of 100', 428),
(414, 'Amoxicillin', 'Tylenol', '100mg/5ml', 'Capsule', 'Anti-inflammatory', 'Bottle of 60ml', 68),
(415, 'Ibuprofen', 'Cipro', '10mg', 'Injection', 'Antibiotic', 'Box of 100', 103),
(416, 'Paracetamol', 'Cipro', '100mg/5ml', 'Capsule', 'Antibiotic', 'Vial of 10ml', 393),
(417, 'Amoxicillin', 'Amoxil', '500mg', 'Tablet', 'Analgesic', 'Box of 100', 192),
(418, 'Ciprofloxacin', 'Advil', '5mg', 'Capsule', 'Antibiotic', 'Vial of 10ml', 261),
(419, 'Cetirizine', 'Zyrtec', '10mg', 'Tablet', 'Analgesic', 'Blister pack of 10', 269),
(420, 'Amoxicillin', 'Advil', '250mg', 'Suspension', 'Antibiotic', 'Box of 20', 250),
(421, 'Cetirizine', 'Zyrtec', '5mg', 'Syrup', 'Anti-inflammatory', 'Box of 20', 380),
(422, 'Paracetamol', 'Amoxil', '500mg', 'Tablet', 'Antipyretic', 'Box of 100', 372),
(423, 'Ibuprofen', 'Advil', '100mg/5ml', 'Capsule', 'Antipyretic', 'Box of 20', 418),
(424, 'Cetirizine', 'Advil', '10mg', 'Syrup', 'Antihistamine', 'Bottle of 60ml', 49),
(425, 'Amoxicillin', 'Amoxil', '10mg', 'Suspension', 'Antibiotic', 'Blister pack of 10', 256),
(426, 'Ibuprofen', 'Amoxil', '100mg/5ml', 'Suspension', 'Antipyretic', 'Bottle of 60ml', 480),
(427, 'Paracetamol', 'Amoxil', '250mg', 'Syrup', 'Analgesic', 'Bottle of 60ml', 217),
(428, 'Ciprofloxacin', 'Advil', '100mg/5ml', 'Tablet', 'Antipyretic', 'Box of 100', 399),
(429, 'Cetirizine', 'Tylenol', '5mg', 'Capsule', 'Antipyretic', 'Box of 100', 126),
(430, 'Cetirizine', 'Zyrtec', '5mg', 'Syrup', 'Antibiotic', 'Vial of 10ml', 21),
(431, 'Amoxicillin', 'Zyrtec', '10mg', 'Injection', 'Antipyretic', 'Blister pack of 10', 467),
(432, 'Amoxicillin', 'Zyrtec', '5mg', 'Capsule', 'Antihistamine', 'Vial of 10ml', 41),
(433, 'Cetirizine', 'Zyrtec', '250mg', 'Syrup', 'Antihistamine', 'Box of 20', 370),
(434, 'Ciprofloxacin', 'Zyrtec', '250mg', 'Tablet', 'Antipyretic', 'Blister pack of 10', 267),
(435, 'Amoxicillin', 'Tylenol', '100mg/5ml', 'Tablet', 'Analgesic', 'Box of 20', 123),
(436, 'Ciprofloxacin', 'Zyrtec', '10mg', 'Syrup', 'Anti-inflammatory', 'Vial of 10ml', 178),
(437, 'Paracetamol', 'Tylenol', '10mg', 'Capsule', 'Anti-inflammatory', 'Box of 100', 481),
(438, 'Amoxicillin', 'Tylenol', '10mg', 'Tablet', 'Antipyretic', 'Vial of 10ml', 70),
(439, 'Paracetamol', 'Amoxil', '500mg', 'Suspension', 'Anti-inflammatory', 'Vial of 10ml', 113),
(440, 'Amoxicillin', 'Advil', '10mg', 'Capsule', 'Antipyretic', 'Vial of 10ml', 332),
(441, 'Ibuprofen', 'Zyrtec', '500mg', 'Capsule', 'Antibiotic', 'Box of 100', 297),
(442, 'Paracetamol', 'Zyrtec', '500mg', 'Tablet', 'Antihistamine', 'Box of 100', 343),
(443, 'Amoxicillin', 'Advil', '100mg/5ml', 'Injection', 'Antipyretic', 'Bottle of 60ml', 343),
(444, 'Amoxicillin', 'Tylenol', '10mg', 'Syrup', 'Anti-inflammatory', 'Box of 100', 11),
(445, 'Paracetamol', 'Zyrtec', '500mg', 'Suspension', 'Antibiotic', 'Blister pack of 10', 472),
(446, 'Ibuprofen', 'Advil', '5mg', 'Syrup', 'Antibiotic', 'Blister pack of 10', 220),
(447, 'Ciprofloxacin', 'Amoxil', '10mg', 'Suspension', 'Anti-inflammatory', 'Bottle of 60ml', 291),
(448, 'Ciprofloxacin', 'Amoxil', '100mg/5ml', 'Syrup', 'Anti-inflammatory', 'Box of 100', 256),
(449, 'Ibuprofen', 'Zyrtec', '5mg', 'Injection', 'Anti-inflammatory', 'Blister pack of 10', 50),
(450, 'Amoxicillin', 'Cipro', '500mg', 'Injection', 'Antibiotic', 'Vial of 10ml', 465),
(451, 'Paracetamol', 'Advil', '10mg', 'Syrup', 'Analgesic', 'Bottle of 60ml', 414),
(452, 'Paracetamol', 'Amoxil', '10mg', 'Syrup', 'Antibiotic', 'Bottle of 60ml', 13),
(453, 'Ibuprofen', 'Advil', '5mg', 'Tablet', 'Antihistamine', 'Blister pack of 10', 493),
(454, 'Paracetamol', 'Zyrtec', '250mg', 'Syrup', 'Anti-inflammatory', 'Blister pack of 10', 468),
(455, 'Ibuprofen', 'Cipro', '10mg', 'Tablet', 'Anti-inflammatory', 'Vial of 10ml', 412),
(456, 'Amoxicillin', 'Zyrtec', '10mg', 'Syrup', 'Antihistamine', 'Vial of 10ml', 247),
(457, 'Cetirizine', 'Cipro', '100mg/5ml', 'Injection', 'Antipyretic', 'Blister pack of 10', 220),
(458, 'Amoxicillin', 'Advil', '500mg', 'Tablet', 'Antipyretic', 'Box of 20', 499),
(459, 'Cetirizine', 'Zyrtec', '5mg', 'Tablet', 'Antibiotic', 'Bottle of 60ml', 471),
(460, 'Ciprofloxacin', 'Advil', '10mg', 'Syrup', 'Antipyretic', 'Vial of 10ml', 159),
(461, 'Ibuprofen', 'Cipro', '10mg', 'Capsule', 'Antihistamine', 'Bottle of 60ml', 139),
(462, 'Cetirizine', 'Cipro', '500mg', 'Syrup', 'Antihistamine', 'Bottle of 60ml', 371),
(463, 'Ciprofloxacin', 'Advil', '5mg', 'Tablet', 'Anti-inflammatory', 'Vial of 10ml', 381),
(464, 'Ibuprofen', 'Amoxil', '10mg', 'Suspension', 'Analgesic', 'Vial of 10ml', 313),
(465, 'Amoxicillin', 'Cipro', '100mg/5ml', 'Injection', 'Analgesic', 'Box of 100', 276),
(466, 'Ciprofloxacin', 'Tylenol', '5mg', 'Suspension', 'Antipyretic', 'Bottle of 60ml', 472),
(467, 'Amoxicillin', 'Tylenol', '10mg', 'Capsule', 'Analgesic', 'Box of 100', 81),
(468, 'Ibuprofen', 'Tylenol', '100mg/5ml', 'Tablet', 'Antihistamine', 'Vial of 10ml', 223),
(469, 'Cetirizine', 'Cipro', '100mg/5ml', 'Capsule', 'Anti-inflammatory', 'Box of 20', 307),
(470, 'Amoxicillin', 'Cipro', '100mg/5ml', 'Tablet', 'Anti-inflammatory', 'Vial of 10ml', 75),
(471, 'Ibuprofen', 'Cipro', '100mg/5ml', 'Suspension', 'Antipyretic', 'Box of 100', 209),
(472, 'Ibuprofen', 'Advil', '10mg', 'Tablet', 'Anti-inflammatory', 'Box of 20', 33),
(473, 'Ibuprofen', 'Advil', '10mg', 'Suspension', 'Antibiotic', 'Box of 20', 30),
(474, 'Ciprofloxacin', 'Advil', '500mg', 'Suspension', 'Anti-inflammatory', 'Vial of 10ml', 404),
(475, 'Cetirizine', 'Amoxil', '500mg', 'Syrup', 'Anti-inflammatory', 'Blister pack of 10', 33),
(476, 'Ibuprofen', 'Tylenol', '100mg/5ml', 'Injection', 'Analgesic', 'Vial of 10ml', 455),
(477, 'Ibuprofen', 'Tylenol', '5mg', 'Syrup', 'Antihistamine', 'Blister pack of 10', 336),
(478, 'Amoxicillin', 'Tylenol', '500mg', 'Suspension', 'Antipyretic', 'Box of 20', 372),
(479, 'Amoxicillin', 'Cipro', '10mg', 'Syrup', 'Analgesic', 'Box of 100', 496),
(480, 'Cetirizine', 'Advil', '5mg', 'Tablet', 'Antihistamine', 'Vial of 10ml', 42),
(481, 'Amoxicillin', 'Tylenol', '100mg/5ml', 'Injection', 'Antibiotic', 'Blister pack of 10', 261),
(482, 'Ibuprofen', 'Cipro', '100mg/5ml', 'Injection', 'Antihistamine', 'Bottle of 60ml', 418),
(483, 'Ciprofloxacin', 'Tylenol', '250mg', 'Capsule', 'Analgesic', 'Box of 20', 383),
(484, 'Cetirizine', 'Zyrtec', '250mg', 'Syrup', 'Antihistamine', 'Bottle of 60ml', 461),
(485, 'Amoxicillin', 'Cipro', '10mg', 'Syrup', 'Antipyretic', 'Vial of 10ml', 404),
(486, 'Cetirizine', 'Advil', '250mg', 'Capsule', 'Analgesic', 'Vial of 10ml', 495),
(487, 'Ibuprofen', 'Tylenol', '100mg/5ml', 'Syrup', 'Analgesic', 'Bottle of 60ml', 320),
(488, 'Paracetamol', 'Advil', '5mg', 'Suspension', 'Antihistamine', 'Box of 100', 111),
(489, 'Ciprofloxacin', 'Cipro', '250mg', 'Capsule', 'Analgesic', 'Vial of 10ml', 438),
(490, 'Ibuprofen', 'Advil', '500mg', 'Syrup', 'Antibiotic', 'Box of 20', 371),
(491, 'Paracetamol', 'Advil', '100mg/5ml', 'Tablet', 'Analgesic', 'Box of 100', 404),
(492, 'Cetirizine', 'Amoxil', '100mg/5ml', 'Capsule', 'Antipyretic', 'Blister pack of 10', 361),
(493, 'Amoxicillin', 'Advil', '5mg', 'Suspension', 'Analgesic', 'Blister pack of 10', 239),
(494, 'Ibuprofen', 'Advil', '500mg', 'Injection', 'Antibiotic', 'Bottle of 60ml', 315),
(495, 'Amoxicillin', 'Cipro', '10mg', 'Tablet', 'Antihistamine', 'Box of 20', 420),
(496, 'Cetirizine', 'Advil', '5mg', 'Capsule', 'Antihistamine', 'Box of 20', 310),
(497, 'Amoxicillin', 'Amoxil', '10mg', 'Injection', 'Antipyretic', 'Box of 20', 284),
(498, 'Ibuprofen', 'Tylenol', '5mg', 'Syrup', 'Anti-inflammatory', 'Vial of 10ml', 29),
(499, 'Ciprofloxacin', 'Advil', '250mg', 'Capsule', 'Antihistamine', 'Bottle of 60ml', 379),
(500, 'Paracetamol', 'Zyrtec', '10mg', 'Capsule', 'Anti-inflammatory', 'Blister pack of 10', 368);

-- --------------------------------------------------------

--
-- Table structure for table `medical_forms`
--

CREATE TABLE `medical_forms` (
  `id` int(11) NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `gum_treatment` text DEFAULT NULL,
  `difficult_extraction` text DEFAULT NULL,
  `extraction_when` text DEFAULT NULL,
  `bleeding_after_extraction` text DEFAULT NULL,
  `dentures` text DEFAULT NULL,
  `placement_date` text DEFAULT NULL,
  `orthodontic` text DEFAULT NULL,
  `ortho_completion_date` text DEFAULT NULL,
  `additional_concerns` text DEFAULT NULL,
  `good_health` varchar(10) DEFAULT NULL,
  `health_details` text DEFAULT NULL,
  `last_exam` varchar(100) DEFAULT NULL,
  `illness_treatment` text DEFAULT NULL,
  `hospitalized` varchar(10) DEFAULT NULL,
  `hospital_details` text DEFAULT NULL,
  `allergy_medicines` text DEFAULT NULL,
  `allergy_foods` text DEFAULT NULL,
  `allergy_others` text DEFAULT NULL,
  `medication` text DEFAULT NULL,
  `pregnant` varchar(10) DEFAULT NULL,
  `nursing` varchar(10) DEFAULT NULL,
  `birth_control` varchar(10) DEFAULT NULL,
  `tobacco` varchar(10) DEFAULT NULL,
  `tobacco_day` varchar(50) DEFAULT NULL,
  `tobacco_week` varchar(50) DEFAULT NULL,
  `additional_info` text DEFAULT NULL,
  `emergency_contact` varchar(100) DEFAULT NULL,
  `relation_to_patient` varchar(100) DEFAULT NULL,
  `emergency_number` varchar(20) DEFAULT NULL,
  `signature` varchar(255) DEFAULT NULL,
  `patient_contact` varchar(20) DEFAULT NULL,
  `conditions` text DEFAULT NULL,
  `aches` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_forms`
--

INSERT INTO `medical_forms` (`id`, `patient_id`, `gum_treatment`, `difficult_extraction`, `extraction_when`, `bleeding_after_extraction`, `dentures`, `placement_date`, `orthodontic`, `ortho_completion_date`, `additional_concerns`, `good_health`, `health_details`, `last_exam`, `illness_treatment`, `hospitalized`, `hospital_details`, `allergy_medicines`, `allergy_foods`, `allergy_others`, `medication`, `pregnant`, `nursing`, `birth_control`, `tobacco`, `tobacco_day`, `tobacco_week`, `additional_info`, `emergency_contact`, `relation_to_patient`, `emergency_number`, `signature`, `patient_contact`, `conditions`, `aches`) VALUES
(1, 24441578739, 'yes', 'sfd', 'sfddfsadf', 'asdsad', 'asdasd', 'asdasdas', 'adsads', 'asdasd', 'asdasdasda', 'Yes', '', 'asdasd', 'asdasd', 'asdasda', 'asdasd', 'asdasd', 'adasd', 'asdasd', 'adsad', 'Yes', 'Yes', 'Yes', 'No', 'asdsadsa', '', 'fdsfsfsdfsd', 'sadasdsa', 'asdas23123', '123123', '12312321', '123123123', '[\"ALCOHOL OR CHEMICAL DEPENDENCY\",\"ARTHRITIS\\/ RHEUMATISM\",\"ARTIFICIAL JOINTS OR VALVES\",\"ASTHMA\"]', '[\"Earaches\",\"Neck Aches\"]'),
(2, 43920340537, 'dfdsfdsfds', 'sdfdsfdsf', 'fdsfdsfsd', 'f23435345', '3543534', '34543534', '345rtrgtert', 'fcvggfdgdf', 'dfgdfgdfg43543', 'Yes', '', 'werwerew', 'wrewrw', 'werwer', 'werwer', 'wrewrwe', 'werewrwe', 'wrwerw', 'werwer', 'Yes', 'Yes', NULL, 'Yes', 'wreewrewr', '', 'werewrew', 'wrewrew', 'rewrew', 'werwerwer', '4535435', '35345345345', '[\"AID \\/ HIV\",\"ALCOHOL OR CHEMICAL DEPENDENCY\",\"ARTIFICIAL JOINTS OR VALVES\"]', '[\"Earaches\",\"Neck Aches\"]'),
(3, 56242551167, 'test', 'test', 'test', 'test', 'test', '', 'test', '', 'test', NULL, '', '', '', 'test', '', 'test', 'test', 'test', 'test', NULL, NULL, NULL, NULL, '', '', 'test', 'test', 'test', 'test', 'test', '', '[\"DIABETES\",\"EATING DISORDERS\",\"EPILEPSY\\/ SEIZURES\"]', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `id` bigint(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact` varchar(100) DEFAULT NULL,
  `patient_number` varchar(50) DEFAULT NULL,
  `patient_type` varchar(50) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`id`, `name`, `contact`, `patient_number`, `patient_type`, `course`) VALUES
(12965293476, 'Baron, Christian Paul Acaso', '0922919757509', '34352-342', 'External - Student', 'College of Architecture and Fine Arts'),
(13848804580, 'Elorde, Fancose Fagioli', '0943243554', '234234324', 'External - Dependents', 'College of Architecture and Fine Arts'),
(24441578739, 'Abhie Lacxerna', '08965-453046', '334-3454-34', 'External - Student', 'MassCom Theater'),
(34378287530, 'Sample, Sample Sample', '09765453453', '675674564', 'External - Student', 'College of Communications'),
(43920340537, 'Taberna, Dada Athnoying', '4524352323636234', '564574575435', 'External - Dependents', 'College of Architecture and Fine Arts'),
(56242551167, 'franco', '09111232443', '111234', 'Internal - Faculty', 'College of Engineering'),
(60965985375, 'Suman, Alexa ', '3423342342', '111234423', 'Internal - Administrative', 'College of Architecture and Fine Arts'),
(86800723103, 'Gonzales, Cristina Evaponda', '3435225', '111111', 'Internal - Faculty', 'College of Engineering'),
(88908937444, 'Carol Elorza', '454354356556', '34342356', 'External - Student', 'Graduate School'),
(95188661292, 'castro, liza B', '093425232', 'PUP 76843525476', 'External - Dependents', 'Graduate School');

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `visit_number` varchar(255) DEFAULT NULL,
  `dentist` varchar(255) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `clinic` varchar(255) DEFAULT NULL,
  `signature_path` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'active',
  `laboratory` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `patient_id`, `visit_number`, `dentist`, `appointment_date`, `clinic`, `signature_path`, `status`, `laboratory`) VALUES
(24, 88908937444, 'V-20250603-003', 'Sheena Rorales', '2025-06-03', '3', 'uploads/sig_6836ad9fc0b00_1. Rabies Vaccine COPP.png', 'completed', NULL),
(25, 12965293476, 'V-20250603-004', 'Sheena Rorales', '2025-06-03', '3', 'uploads/sig_6836ad9fc0b00_1. Rabies Vaccine COPP.png', 'completed', NULL),
(26, 12965293476, 'V-20250603-004', 'Ellena Batagching', '2025-06-03', 'Mabini Clinic', 'uploads/sig_6836ad9fc0b00_1. Rabies Vaccine COPP.png', 'active', NULL),
(27, 95188661292, 'PUPCLINIC-20250606-6842F062CB86C', 'Sheena Rorales', '2025-06-06', 'College of Communication', 'uploads/sig_6836ad9fc0b00_1. Rabies Vaccine COPP.png', 'completed', NULL),
(29, 95188661292, 'PUPCLINIC-20250624-68454ADFA379F', 'Ellena Batagching', '2025-06-24', 'MH del Pilar', 'uploads/sig_6836ad9fc0b00_1. Rabies Vaccine COPP.png', 'active', 'TEST'),
(30, 88908937444, 'PUPCLINIC-20250603-684140F1E1053', 'Sheena Rorales', '2025-06-03', 'ITech/Cen', 'uploads/sig_6836ad9fc0b00_1. Rabies Vaccine COPP.png', 'active', 'sdsfsdfsdfsdfsdf');

-- --------------------------------------------------------

--
-- Table structure for table `prescription_items`
--

CREATE TABLE `prescription_items` (
  `id` int(11) NOT NULL,
  `prescription_id` int(11) NOT NULL,
  `medication` varchar(255) NOT NULL,
  `dosage` varchar(255) DEFAULT NULL,
  `instructions` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescription_items`
--

INSERT INTO `prescription_items` (`id`, `prescription_id`, `medication`, `dosage`, `instructions`) VALUES
(34, 24, 'Amoxicillin', '500 mg 3x/day', ''),
(35, 24, 'Ibuprofen', '400 mg every 6 hours', ''),
(36, 25, 'Amoxicillin', '500 mg 3x/day', ''),
(37, 25, 'Ibuprofen', '400 mg every 6 hours', ''),
(38, 25, 'Ibuprofen', '400 mg every 6 hours', ''),
(39, 26, 'Ibuprofen', '400 mg every 6 hours', ''),
(40, 26, 'Paracetamol', '500 mg every 4–6 hours', ''),
(49, 27, 'floufaxcicin', '3x a day for two weeks', NULL),
(50, 27, 'Ibuprofen', '400 mg every 6 hours', NULL),
(51, 27, 'Cranial X-ray', '-NA', NULL),
(56, 29, 'Cetirizine (Amoxil)', '2x  a day', ''),
(57, 30, 'Paracetamol (Tylenol)', 'rerewr', '');

-- --------------------------------------------------------

--
-- Table structure for table `treatments`
--

CREATE TABLE `treatments` (
  `id` int(11) NOT NULL,
  `patient_id` bigint(11) DEFAULT NULL,
  `treatment_details` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `appointment_id` varchar(255) DEFAULT NULL,
  `visit_id` varchar(50) DEFAULT NULL,
  `dentist` varchar(255) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `clinic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `treatments`
--

INSERT INTO `treatments` (`id`, `patient_id`, `treatment_details`, `status`, `appointment_id`, `visit_id`, `dentist`, `appointment_date`, `clinic`) VALUES
(44, 12965293476, NULL, 'completed', NULL, 'V-20250603-006', 'Sheena Rorales', '2025-06-03', '4'),
(46, 88908937444, NULL, 'pending', NULL, 'PUPCLINIC-20250603-684140F1E1053', 'Sheena Rorales', '2025-06-03', 'ITech/Cen'),
(47, 60965985375, NULL, 'pending', NULL, 'PUPCLINIC-20250605-6840118A7683F', 'Sheena Rorales', '2025-06-05', 'College of Communication'),
(48, 95188661292, NULL, 'pending', NULL, 'PUPCLINIC-20250606-6842F062CB86C', 'Sheena Rorales', '2025-06-06', 'College of Communication'),
(49, 95188661292, NULL, 'pending', NULL, 'PUPCLINIC-20250624-68454ADFA379F', 'Ellena Batagching', '2025-06-24', 'MH del Pilar');

-- --------------------------------------------------------

--
-- Table structure for table `treatment_teeth`
--

CREATE TABLE `treatment_teeth` (
  `id` int(11) NOT NULL,
  `treatment_id` int(11) NOT NULL,
  `tooth_number` varchar(5) NOT NULL,
  `condition_code` varchar(10) NOT NULL,
  `procedure_code` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `treatment_teeth`
--

INSERT INTO `treatment_teeth` (`id`, `treatment_id`, `tooth_number`, `condition_code`, `procedure_code`) VALUES
(1860, 44, '54', 'D', 'AB'),
(1861, 44, '14', 'M', 'A'),
(1862, 44, '44', 'D', ''),
(1863, 44, '82', 'D', ''),
(1870, 46, '55', 'D', ''),
(1871, 46, '54', 'D', ''),
(1872, 46, '23', 'D', 'A'),
(1873, 46, '33', 'D', ''),
(1874, 46, '83', 'M', 'Cm'),
(1875, 47, '55', 'F', ''),
(1876, 47, '54', 'M', ''),
(1877, 47, '53', 'D', ''),
(1884, 48, '55', 'D', ''),
(1885, 48, '54', 'F', '√'),
(1886, 48, '53', 'D', ''),
(1887, 48, '52', 'D', 'A'),
(1888, 48, '51', 'D', ''),
(1889, 48, '47', 'I', ''),
(1890, 49, '55', 'D', 'A'),
(1891, 49, '54', 'D', 'A');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','receptionist','dentist','patient') NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `first_name`, `last_name`) VALUES
(1, 'admin', 'admin123', 'admin', NULL, NULL),
(2, '34352-342', '0922919757509', 'patient', 'Christian', 'Baron'),
(3, '334-3454-34', '08965-453046', 'patient', 'Abhie', 'Lacxerna'),
(4, '34342356', '454354356556', 'patient', 'Carol', 'Elorza'),
(22512, 'Sheena', 'den123', 'dentist', 'Sheena', 'Rorales'),
(37493, 'ella', 'den1234', 'dentist', 'Ellena', 'Batagching'),
(52568, 'liza', '1', 'dentist', 'liza', 'dentist'),
(54553, 'martin', 'rep123', 'receptionist', 'Martin', 'Gonzales'),
(54554, '564574575435', '4524352323636234', 'patient', 'Dada', 'Taberna'),
(54555, '111234', '09111232443', 'patient', 'franco', 'franco'),
(54556, '111234423', '3423342342', 'patient', 'Alexa', 'Suman'),
(54558, '111111', '3435225', 'patient', 'Cristina', 'Gonzales'),
(54559, '234234324', '0943243554', 'patient', 'Fancose', 'Elorde'),
(54560, '768435254', '093425232', 'patient', 'liza', 'castro'),
(54561, '76843525476', '093425232', 'patient', 'liza', 'castro'),
(54562, 'PUP 76843525476', '093425232', 'patient', 'liza', 'castro'),
(54563, '675674564', '09765453453', 'patient', 'Sample', 'Sample');

-- --------------------------------------------------------

--
-- Structure for view `dentists`
--
DROP TABLE IF EXISTS `dentists`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `dentists`  AS SELECT `users`.`id` AS `id`, `users`.`username` AS `username`, `users`.`password` AS `password`, `users`.`role` AS `role`, `users`.`first_name` AS `first_name`, `users`.`last_name` AS `last_name` FROM `users` WHERE `users`.`role` = 'dentist' ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `visit_number` (`visit_number`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `clinics`
--
ALTER TABLE `clinics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `dentist`
--
ALTER TABLE `dentist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `dentist_schedule`
--
ALTER TABLE `dentist_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_dentist_id` (`dentist_id`),
  ADD KEY `idx_clinic` (`clinic`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medical_forms`
--
ALTER TABLE `medical_forms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patient_number` (`patient_number`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `prescription_items`
--
ALTER TABLE `prescription_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `prescription_id` (`prescription_id`);

--
-- Indexes for table `treatments`
--
ALTER TABLE `treatments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `treatment_teeth`
--
ALTER TABLE `treatment_teeth`
  ADD PRIMARY KEY (`id`),
  ADD KEY `treatment_id` (`treatment_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `clinics`
--
ALTER TABLE `clinics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `dentist`
--
ALTER TABLE `dentist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dentist_schedule`
--
ALTER TABLE `dentist_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=501;

--
-- AUTO_INCREMENT for table `medical_forms`
--
ALTER TABLE `medical_forms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95188661293;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `prescription_items`
--
ALTER TABLE `prescription_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `treatments`
--
ALTER TABLE `treatments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `treatment_teeth`
--
ALTER TABLE `treatment_teeth`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1892;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54564;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `dentist`
--
ALTER TABLE `dentist`
  ADD CONSTRAINT `dentist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `dentist_schedule`
--
ALTER TABLE `dentist_schedule`
  ADD CONSTRAINT `fk_dentist_schedule_clinic` FOREIGN KEY (`clinic`) REFERENCES `clinics` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `medical_forms`
--
ALTER TABLE `medical_forms`
  ADD CONSTRAINT `medical_forms_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `prescription_items`
--
ALTER TABLE `prescription_items`
  ADD CONSTRAINT `prescription_items_ibfk_1` FOREIGN KEY (`prescription_id`) REFERENCES `prescriptions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `treatment_teeth`
--
ALTER TABLE `treatment_teeth`
  ADD CONSTRAINT `treatment_teeth_ibfk_1` FOREIGN KEY (`treatment_id`) REFERENCES `treatments` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
