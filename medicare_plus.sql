-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2025 at 06:23 AM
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
-- Database: `medicare_plus`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('Pending','Confirmed','Completed','Cancelled') DEFAULT 'Pending',
  `service_type` varchar(100) DEFAULT NULL,
  `consultation_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `booking_notes` text DEFAULT NULL,
  `booked_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `status`, `service_type`, `consultation_charge`, `booking_notes`, `booked_at`) VALUES
(1, 28, 20, '2025-11-25', '14:30:00', 'Completed', 'General Consultation', 4600.00, 'Tooth Ache', '2025-11-15 07:17:45'),
(2, 28, 26, '2025-11-26', '16:29:00', 'Confirmed', 'Annual Wellness Exam	', 5300.00, 'Annual Checkup', '2025-11-15 07:19:27'),
(3, 36, 4, '2025-12-09', '11:50:00', 'Completed', 'Paediatric Check-up', 5500.00, 'Administer Vaccinations', '2025-11-15 07:25:14'),
(4, 37, 12, '2025-11-26', '07:20:00', 'Completed', 'X-Ray Imaging	', 5200.00, 'Persistent pain in lower back', '2025-11-15 07:28:17'),
(5, 38, 7, '2025-11-17', '15:20:00', 'Confirmed', 'Physiotherapy Session	', 6200.00, 'sudden foot pain', '2025-11-15 07:30:39'),
(6, 39, 16, '2026-01-12', '18:26:00', 'Pending', 'Incision and Drainage (I&D)	', 5100.00, 'Specific Request', '2025-11-15 07:38:49'),
(7, 40, 14, '2025-12-03', '14:12:00', 'Completed', 'Mental Health Counselling	', 4700.00, 'Mental Health', '2025-11-15 07:39:43'),
(8, 41, 27, '2026-01-06', '17:30:00', 'Pending', 'Full Blood Count (FBC)	', 3900.00, 'Follow-up Care', '2025-11-15 07:42:18'),
(9, 42, 1, '2025-12-03', '12:30:00', 'Confirmed', 'Cardiology Consultation	', 6500.00, 'Annual physical check-up', '2025-11-15 07:43:22'),
(10, 43, 23, '2025-11-15', '16:18:00', 'Pending', 'General Consultation', 4500.00, 'persistent fever and cough', '2025-11-15 07:44:44'),
(11, 44, 18, '2025-11-26', '18:21:00', 'Pending', 'Dermatology Review	', 4800.00, 'Follow Up', '2025-11-15 07:45:47'),
(12, 36, 1, '2025-11-16', '18:30:00', 'Pending', 'Cardiology Consultation	', 6500.00, 'Chest pain', '2025-11-15 10:59:57'),
(13, 37, 1, '2025-11-15', '12:30:00', 'Completed', 'Cardiology Consultation	', 6500.00, 'high blood pressure', '2025-11-15 11:01:40'),
(14, 38, 1, '2025-11-15', '15:36:00', 'Pending', 'Cardiology Consultation	', 6500.00, 'palpitations', '2025-11-15 11:06:23'),
(15, 39, 2, '2025-11-26', '09:30:00', 'Completed', 'Cardiology Consultation	', 4500.00, 'heart disease risk assessment.', '2025-11-15 11:56:35'),
(16, 40, 2, '2025-11-17', '18:30:00', 'Pending', 'Cardiology Consultation	', 4500.00, 'Chest pain', '2025-11-15 11:58:51'),
(17, 41, 2, '2025-11-25', '07:30:00', 'Confirmed', 'Cardiology Consultation	', 3900.00, 'palpitations', '2025-11-15 12:02:31'),
(18, 43, 2, '2025-12-03', '18:47:00', 'Pending', 'Cardiology Consultation	', 4500.00, 'shortness of breath', '2025-11-15 12:15:22'),
(19, 44, 3, '2025-11-26', '16:56:00', 'Confirmed', 'Cardiology Consultation	', 5800.00, 'shortness of breath', '2025-11-15 12:26:58'),
(20, 45, 3, '2025-11-20', '07:01:00', 'Pending', 'Cardiology Consultation	', 5800.00, 'palpitations', '2025-11-15 12:28:40'),
(21, 46, 3, '2025-12-04', '17:00:00', 'Completed', 'Cardiology Consultation	', 5800.00, 'shortness of breath', '2025-11-15 12:29:56'),
(22, 42, 4, '2025-11-25', '08:05:00', 'Confirmed', 'Paediatric Check-up', 5500.00, 'routine vaccination', '2025-11-15 12:32:46'),
(23, 39, 4, '2025-12-04', '17:04:00', 'Pending', 'Paediatric Check-up', 5500.00, 'Well-child visi', '2025-11-15 12:34:49'),
(24, 46, 5, '2025-12-03', '17:06:00', 'Completed', 'Paediatric Check-up', 4200.00, 'developmental delay concerns', '2025-11-15 12:36:42'),
(25, 38, 5, '2025-11-17', '17:07:00', 'Pending', 'Paediatric Check-up', 4200.00, 'check-up for a sick child/infant.', '2025-11-15 12:37:33'),
(26, 44, 5, '2025-11-20', '17:08:00', 'Confirmed', 'Paediatric Check-up', 4200.00, '	\r\ncheck-up for a sick child/infant.', '2025-11-15 12:38:51'),
(27, 28, 6, '2025-11-28', '17:10:00', 'Pending', 'Paediatric Check-up', 4800.00, 'routine vaccination', '2025-11-15 12:41:12'),
(28, 41, 6, '2025-11-16', '17:15:00', 'Confirmed', 'Paediatric Check-up', 4800.00, 'routine vaccination', '2025-11-15 12:42:03'),
(29, 43, 6, '2025-11-24', '21:12:00', 'Completed', 'Paediatric Check-up', 4800.00, 'Well-child visit', '2025-11-15 12:42:57'),
(30, 40, 7, '2025-12-02', '17:28:00', 'Pending', 'Physiotherapy Session	', 6200.00, 'Rehabilitation after an injury', '2025-11-15 12:54:10'),
(31, 45, 7, '2025-11-27', '17:24:00', 'Completed', 'Physiotherapy Session	', 6200.00, 'chronic joint/muscle pain management', '2025-11-15 12:54:59'),
(32, 37, 8, '2025-12-05', '17:27:00', 'Confirmed', 'Physiotherapy Session	', 5100.00, 'chronic joint/muscle pain management', '2025-11-15 12:57:49'),
(33, 36, 8, '2025-11-18', '17:28:00', 'Completed', 'Physiotherapy Session	', 5100.00, 'recovery from surgery', '2025-11-15 12:59:04'),
(34, 42, 8, '2025-12-02', '17:29:00', 'Pending', 'Physiotherapy Session	', 5100.00, 'recovery from surgery', '2025-11-15 13:00:04'),
(35, 39, 9, '2025-11-25', '17:31:00', 'Confirmed', 'Physiotherapy Session	', 4300.00, 'Rehabilitation after an injury', '2025-11-15 13:02:06'),
(36, 44, 9, '2025-12-06', '17:32:00', 'Pending', 'Physiotherapy Session	', 4300.00, 'Rehabilitation after an injury', '2025-11-15 13:02:48'),
(37, 41, 9, '2025-12-01', '17:33:00', 'Completed', 'Physiotherapy Session	', 4300.00, 'Rehabilitation after an injury', '2025-11-15 13:03:32'),
(38, 42, 10, '2025-12-04', '17:36:00', 'Pending', 'X-Ray Imaging	', 4900.00, 'Suspected bone fracture', '2025-11-15 13:06:46'),
(39, 39, 10, '2025-11-27', '17:37:00', 'Completed', 'X-Ray Imaging	', 4900.00, 'persistent cough', '2025-11-15 13:07:55'),
(40, 40, 10, '2025-11-18', '22:40:00', 'Confirmed', 'X-Ray Imaging	', 4900.00, 'post-trauma evaluation', '2025-11-15 13:08:46'),
(41, 44, 11, '2025-12-04', '17:41:00', 'Confirmed', 'X-Ray Imaging	', 4000.00, 'post-trauma evaluation', '2025-11-15 13:11:18'),
(42, 41, 11, '2025-11-28', '09:42:00', 'Pending', 'Ultrasound Scan	', 4000.00, 'regular checkup', '2025-11-15 13:12:48'),
(43, 45, 11, '2025-12-04', '17:43:00', 'Completed', 'X-Ray Imaging	', 4000.00, 'post-trauma evaluation', '2025-11-15 13:13:35'),
(44, 28, 12, '2025-12-04', '17:47:00', 'Confirmed', 'Ultrasound Scan	', 5200.00, 'Checking organ health', '2025-11-15 13:17:30'),
(45, 43, 12, '2025-11-25', '10:48:00', 'Pending', 'X-Ray Imaging	', 5200.00, 'Suspected bone fracture', '2025-11-15 13:18:39'),
(46, 37, 13, '2025-11-17', '19:52:00', 'Pending', 'General Consultation', 6300.00, 'Follow Up', '2025-11-15 13:21:56'),
(47, 38, 13, '2025-11-26', '17:52:00', 'Confirmed', 'Specialist Referral', 6300.00, 'Regular Checkup', '2025-11-15 13:23:03'),
(48, 36, 13, '2025-12-03', '17:53:00', 'Completed', 'Specialist Referral', 6300.00, 'Procedure required', '2025-11-15 13:24:03'),
(49, 41, 14, '2025-11-27', '17:56:00', 'Pending', 'Specialist Referral', 4700.00, 'Procedure required', '2025-11-15 13:26:34'),
(50, 45, 14, '2025-11-25', '17:57:00', 'Confirmed', 'Specialist Referral', 4700.00, 'Procedure required', '2025-11-15 13:27:22'),
(51, 46, 15, '2025-11-18', '17:59:00', 'Pending', 'General Consultation', 4400.00, 'Follow-up', '2025-11-15 13:29:55'),
(52, 28, 15, '2025-12-03', '18:00:00', 'Completed', 'Specialist Referral', 4400.00, 'Procedure required', '2025-11-15 13:30:42'),
(53, 43, 15, '2025-11-21', '08:00:00', 'Confirmed', 'General Consultation', 4400.00, 'follow-up', '2025-11-15 13:31:48');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `qualifications` text DEFAULT NULL,
  `consultation_charge` decimal(10,2) DEFAULT NULL,
  `availability_schedule` text DEFAULT NULL,
  `image_filename` varchar(255) DEFAULT 'doctor-placeholder.jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `specialization`, `experience_years`, `qualifications`, `consultation_charge`, `availability_schedule`, `image_filename`) VALUES
(1, 'Cardiology	', 25, 'MD (Cardiology), FRCP (London), FCCP	', 6500.00, 'Tue, Thu (4pm - 7pm)', 'nimal.jpg'),
(2, 'Cardiology	', 12, 'MBBS (Colombo), MD (Internal Med), FACC	', 4500.00, 'Mon, Wed, Fri (9am - 12pm)', 'suren.jpeg'),
(3, 'Cardiology	', 18, 'MD (Cardiology), Specialist Cert. in Electrophysiology	', 5800.00, 'Tue, Sat (10am - 2pm)', 'shani.jpeg'),
(4, 'Pediatrics	', 22, 'MBBS, MD (Paediatrics), DCH, FAAP	', 5500.00, 'Mon, Wed (3pm - 6pm)', 'anjali.png'),
(5, 'Pediatrics	', 10, 'MD (Paediatrics), Board Certified in Neonatology	', 4200.00, 'Tue, Thu, Sat (8am - 11am)', 'chamara.jpeg'),
(6, 'Pediatrics	', 15, 'DCH, Post-Grad Dip. in Child Psychology	', 4800.00, 'Fri, Sun (1pm - 4pm)', 'sanuja.png'),
(7, 'Orthopedic Surgery	', 20, 'MBBS, MS (Ortho), Fellowship in Joint Replacement Surgery	', 6200.00, 'Wed, Fri (5pm - 8pm)', 'kevin.jpg'),
(8, 'Orthopedic Surgery	', 14, 'MS (Orthopaedics), Dip. Sports Medicine	', 5100.00, 'Mon, Thu (2pm - 5pm)', 'asela.jpeg'),
(9, 'Orthopedic Surgery	', 8, 'MD, Cert. in Arthroscopic Surgery	', 4300.00, 'Tue, Sat (9am - 12pm)', 'harshani.jpeg'),
(10, 'Radiology	', 17, 'MBBS, DMRD, FRCR (UK)	', 4900.00, 'Mon, Wed, Fri (8am - 10am)', 'priya.jpeg'),
(11, 'Radiology	', 11, 'MD (Radiology), Specialist in Neuro-Imaging	', 4000.00, 'Tue, Thu (1pm - 3pm)', 'samantha.jpeg'),
(12, 'Radiology	', 19, 'DMRD, Consultant Radiologist	', 5200.00, 'Sun (8am - 12pm)', 'dinesh.png'),
(13, 'Neurology	', 21, 'MD (Neurology), PhD, Fellowship in Epilepsy	', 6300.00, 'Mon, Thu (6pm - 8pm)', 'sanjeewa.jpg'),
(14, 'Neurology	', 13, 'MBBS, Post-Grad Dip. in Clinical Neurology	', 4700.00, 'Wed, Sat (11am - 1pm)', 'amila.jpeg'),
(15, 'Neurology	', 9, 'MD (Internal Med), Cert. in Movement Disorders	', 4400.00, 'Tue, Fri (2pm - 4pm)', 'thilini.jpeg'),
(16, 'Dermatology	', 16, 'MBBS, DVD, FACD	', 5100.00, 'Wed (10am - 1pm), Sat (3pm - 6pm)', 'iresha.jpg'),
(17, 'Dermatology	', 10, 'MD (Dermatology), Cert. in Cosmetic Procedures	', 4200.00, 'Mon, Fri (4pm - 6pm)', 'suranga.jpeg'),
(18, 'Dermatology	', 14, 'DVD, Consultant Dermatologist	', 4800.00, 'Tue, Thu (9am - 11am)', 'nisansala.png'),
(19, 'Dental Care	', 18, 'BDS, MS (Oral & Maxillofacial Surgery)	', 4900.00, 'Tue, Thu (11am - 2pm)', 'amal.jpg'),
(20, 'Dental Care	', 15, 'BDS, FRCS	', 4600.00, 'Mon, Wed, Fri (2pm - 5pm)', 'ruwan.jpeg'),
(21, 'Dental Care	', 11, 'BDS, Cert. in Orthodontics and Esthetic Dentistry	', 4100.00, 'Sat, Sun (9am - 1pm)', 'dilini.jpg'),
(22, 'ENT Clinic	', 19, 'MBBS, MS (ENT), FRCS (ENT)	', 5400.00, 'Mon, Thu (7am - 9am)', 'susan.jpeg'),
(23, 'ENT Clinic	', 13, 'MD (ENT), Specialist in Cochlear Implants	', 4500.00, 'Tue, Fri (4pm - 7pm)', 'jeevan.jpeg'),
(24, 'ENT Clinic	', 9, 'MS (ENT), Dip. Pediatric Otorhinolaryngology	', 4000.00, 'Wed, Sat (10am - 12pm)', 'samanthi.jpeg'),
(25, 'Wellness & Family	', 16, 'MBBS, MD (Family Medicine), Dip. in Nutrition	', 4800.00, 'Tue, Thu (10am - 1pm)', 'ruvini.jpeg'),
(26, 'Wellness & Family	', 23, 'MD (Geriatrics), Consultant in Preventative Medicine	', 5300.00, 'Mon, Fri (8am - 11am)', 'manel.jpeg'),
(27, 'Wellness & Family	', 7, 'MBBS, Cert. in Sports Medicine	', 3900.00, 'Wed, Sat (3pm - 6pm)', 'supun.jpeg'),
(30, 'General Surgery	', 24, 'MBBS, MS (Surgery), FACS	', 6400.00, 'Tue, Thu (6pm - 8pm)', 'kamal.jpeg'),
(31, 'General Surgery	', 15, 'MS (General Surgery), Specialist in Laparoscopic Surgery	', 5200.00, 'Wed, Fri (9am - 12pm)', 'mahesh.jpeg'),
(32, 'General Surgery	', 10, 'MD (Surgery), Post-Grad Dip. in Trauma Care	', 4500.00, 'Sat, Sun (1pm - 5pm)', 'nilmini.jpg'),
(33, 'Obstetrics	', 21, 'MBBS, MD (OBGYN), FRCOG	', 6100.00, 'Mon, Fri (1pm - 4pm)', 'anusha.jpg'),
(34, 'Obstetrics	', 14, 'MD (OBGYN), Cert. in Fetal Medicine	', 5000.00, 'Tue, Thu (10am - 1pm)', 'rohan.jpg'),
(35, 'Obstetrics', 10, 'MBBS, Dip. in Family Planning', 4300.00, 'Wed, Sat (4pm - 6pm)', 'samadhi.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `medical_reports`
--

CREATE TABLE `medical_reports` (
  `report_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `uploader_id` int(11) NOT NULL,
  `report_title` varchar(100) DEFAULT NULL,
  `report_type` enum('Lab Test','Prescription','Summary') NOT NULL,
  `report_date` date DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medical_reports`
--

INSERT INTO `medical_reports` (`report_id`, `patient_id`, `doctor_id`, `uploader_id`, `report_title`, `report_type`, `report_date`, `file_path`) VALUES
(1, 37, 8, 8, 'General Consultation Summary', 'Summary', '2025-11-16', 'reports/37_8_1763257745.pdf'),
(2, 38, 13, 13, 'General Consultation Summary', 'Summary', '2025-11-16', 'reports/38_13_1763258709.pdf'),
(3, 36, 4, 4, 'General Consultation Summary', 'Summary', '2025-11-16', 'reports/36_4_1763259662.pdf'),
(4, 39, 16, 16, 'General Consultation Summary', 'Lab Test', '2025-11-16', 'reports/39_16_1763259980.pdf'),
(6, 40, 2, 2, 'General Consultation Summary', 'Lab Test', '2025-11-16', 'reports/40_2_1763260113.pdf'),
(7, 41, 27, 27, 'General Consultation Summary', 'Lab Test', '2025-11-16', 'reports/41_27_1763260177.pdf'),
(8, 28, 12, 12, 'General Consultation Summary', 'Lab Test', '2025-11-16', 'reports/28_12_1763260218.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `sender_id` int(11) DEFAULT NULL,
  `receiver_id` int(11) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message_content` text NOT NULL,
  `sent_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `name`, `email`, `sender_id`, `receiver_id`, `subject`, `message_content`, `sent_timestamp`, `is_read`) VALUES
(1, 'Lochini Attanayake', 'lochini.attanayake496@gmail.com', 1, 1, 'Billing Inquiry for Visit on 25/11/2025', 'I received a bill for my visit on  that seems incorrect. I was expecting a co-pay of [3600]. Please review and clarify the charges.', '2025-11-15 12:49:25', 0),
(2, 'Kavishka Manohara', 'kavishka.manohara@gmail.com', 1, 1, 'Appointment Confirmation Request', 'I booked an appointment for tomorrow . Can you please confirm the booking and send the exact location/link?', '2025-11-15 12:50:46', 0),
(3, 'Gayathri Madhushani', 'gayathri.madhu@gmail.com', 1, 1, 'Issue with Patient Portal Login', 'I am unable to log in to my patient dashboard/portal. I tried resetting my password, but the email never arrived', '2025-11-15 12:51:28', 0),
(4, 'Inoka Wanigasekara', 'inoka.wanigasekara@gmail.com', 1, 1, 'Feedback on Doctor', 'I wanted to provide positive feedback for Dr.Nimal following my consultation yesterday. They were extremely thorough and helpfu', '2025-11-15 12:53:23', 0),
(5, 'Sajani Himasha', 'sajani.hima@gmail.com', 1, 1, 'Request to Cancel Appointment', 'Please cancel my upcoming appointment scheduled for tomorrow  with Dr.Anjali. Thank you.', '2025-11-15 12:54:42', 0);

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `rating_id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `rating` decimal(2,1) DEFAULT NULL CHECK (`rating` between 1.0 and 5.0),
  `feedback_text` text DEFAULT NULL,
  `rating_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`rating_id`, `appointment_id`, `patient_id`, `doctor_id`, `rating`, `feedback_text`, `rating_date`) VALUES
(1, 1, 28, 20, 4.0, '', '2025-11-15 05:10:52'),
(2, 4, 37, 12, 5.0, 'The doctor clearly explained my diagnosis and treatment options', '2025-11-15 08:06:50'),
(3, 13, 37, 1, 4.0, 'Answered all my questions in a way that was easy to understand', '2025-11-15 08:07:53'),
(4, 3, 36, 4, 5.0, 'Great listener; I felt heard and my concerns were addressed thoroughly.', '2025-11-15 08:08:41'),
(5, 48, 36, 13, 4.0, 'Very knowledgeable and provided excellent, compassionate care.', '2025-11-15 08:09:05'),
(6, 33, 36, 8, 4.0, 'Exceptional bedside manner and attention to detai', '2025-11-15 08:10:34'),
(7, 39, 39, 10, 5.0, 'The appointment started right on time—very efficient process', '2025-11-15 08:11:43'),
(8, 15, 39, 2, 5.0, 'Wait time was minimal, and the consultation was quick but comprehensive', '2025-11-15 08:12:04'),
(9, 7, 40, 14, 5.0, 'The treatment plan worked perfectly and resolved my issue quickly', '2025-11-15 08:12:33'),
(10, 37, 41, 9, 5.0, 'I highly recommend Dr. [Doctor\'s Last Name]; I trust their judgment completely', '2025-11-15 08:13:25'),
(11, 43, 45, 11, 4.0, 'A true expert in their field; I felt confident in the care received', '2025-11-15 08:14:06'),
(12, 31, 45, 7, 5.0, 'The treatment plan worked perfectly and resolved my issue quickly.', '2025-11-15 08:14:28'),
(13, 52, 28, 15, 5.0, 'The treatment plan worked perfectly and resolved my issue quickly.', '2025-11-15 08:15:14');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `name`, `category`, `description`) VALUES
(1, 'General Consultation', 'General Practice', 'Initial check-up for common ailments, diagnosis, and non-specialist health advice.'),
(2, 'Specialist Referral', 'General Practice', 'Appointment dedicated to discussing and processing a referral to a specific medical specialist.'),
(3, 'Paediatric Check-up', 'Specialist', 'Routine medical examination and developmental assessment for children and infants.'),
(4, 'Cardiology Consultation	', 'Specialist	', 'Diagnostic consultation for heart conditions, including rhythm disorders and hypertension management.'),
(5, 'Dermatology Review	', 'Specialist	', 'Examination, diagnosis, and treatment planning for skin, hair, and nail conditions.'),
(6, 'Full Blood Count (FBC)	', 'Lab Test	', 'Comprehensive blood test to evaluate red cells, white cells, and platelets.'),
(7, 'Lipid Panel (Cholesterol Test)	', 'Lab Test	', 'Blood test to measure cholesterol and triglycerides, assessing cardiovascular risk.'),
(8, 'X-Ray Imaging	', 'Diagnostic	', 'Non-invasive procedure using radiation to visualize bones and internal structures.'),
(9, 'Physiotherapy Session	', 'Rehabilitation	', 'Therapeutic sessions focused on restoring mobility and function through exercise and manual therapy.'),
(10, 'Vaccination / Immunization	Preventative	Administration of routine or travel-related vaccines (e.g., ', 'Preventative	', 'Administration of routine or travel-related vaccines (e.g., Flu, Tetanus).'),
(11, 'Ultrasound Scan	', 'Diagnostic	', 'Imaging procedure used to view internal body structures, organs, and blood flow using sound waves.'),
(12, 'Incision and Drainage (I&D)	', 'Minor Procedure	', 'A minor surgical procedure to release pus or fluid from an abscess or collection under the skin.'),
(13, 'Mental Health Counselling	', 'Therapy/Mental Health	', 'A scheduled one-on-one session with a certified counsellor for psychological support.'),
(14, 'Annual Wellness Exam	', 'Preventative	', 'Comprehensive yearly physical and health risk assessment for healthy adults.'),
(15, 'ECG/EKG (Electrocardiogram)	', 'Diagnostic	', 'A test that records the electrical activity of the heart to check for heart problems.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','doctor','patient') NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `dob`, `address`, `role`, `contact_number`, `registration_date`) VALUES
(1, 'Nimal Jayasinghe', 'nimal.jayasinghe@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1999-05-12', 'Kandy', 'doctor', '0723334553', '2025-11-10 05:31:48'),
(2, 'Suren Kumara', 'suren.kumara@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1973-12-30', 'Pilimathalawa', 'doctor', '0723456701', '2025-11-07 13:47:02'),
(3, 'Shani Fernando', 'shani.fernando@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1982-02-11', 'Mawanella', 'doctor', '0771546378', '2025-11-07 13:47:02'),
(4, 'Anjali Silva', 'anjali.silva@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1984-01-28', 'Galle', 'doctor', '0779384901', '2025-11-07 13:47:02'),
(5, 'Chamara Perera', 'chamara.perera@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1979-09-13', 'Panadura', 'doctor', '0765365489', '2025-11-07 13:47:02'),
(6, 'Sanuja Dissanayake', 'sanuja.dissanayake@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1979-06-07', 'Jaffna', 'doctor', '0774536478', '2025-11-07 13:47:02'),
(7, 'Kevin Dias', 'kevin.dias@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1963-08-08', 'Medirigiriya', 'doctor', '0726474891', '2025-11-07 13:47:02'),
(8, 'Asela Rathnayake', 'asela.rathnayake@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1974-03-24', 'Kurunagala', 'doctor', '0775364891', '2025-11-07 13:47:02'),
(9, 'Harshani Alwis', 'harshani.alwis@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1980-10-30', 'Digana', 'doctor', '0775363848', '2025-11-07 13:47:02'),
(10, 'Priya Perera', 'priya.perera@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1972-04-17', 'Mathale', 'doctor', '0776354712', '2025-11-07 13:47:02'),
(11, 'Samantha Jayasiri', 'samantha.jayasiri@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1981-02-01', 'Kandy', 'doctor', '0765384838', '2025-11-07 13:49:36'),
(12, 'Dinesh Liyanage', 'dinesh.liyanega@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1973-04-21', 'Katugasthota', 'doctor', '0775364737', '2025-11-07 13:49:36'),
(13, 'Sanjeewa Fernando', 'sanjeewa.fernando@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1984-01-26', 'Gurudeniya', 'doctor', '0776289943', '2025-11-07 13:52:53'),
(14, 'Amila Vithanage', 'amila.vithanage@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1976-11-24', 'Mathara', 'doctor', '0718326446', '2025-11-07 13:52:53'),
(15, 'Thilini Rajapaksa', 'thilini.rajapaksa@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1987-09-12', 'Mapanawathura', 'doctor', '0769748591', '2025-11-07 13:52:53'),
(16, 'Iresha Wijesinghe', 'iresha.wijesinghe@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1983-11-11', 'Galle', 'doctor', '0776384990', '2025-11-07 13:56:18'),
(17, 'Suranga Bandara', 'suranga.bandara@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1985-05-15', 'Colombo', 'doctor', '0778366657', '2025-11-07 13:56:18'),
(18, 'Nisansala Hewage', 'nisansala.hewage@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1978-11-28', 'Kandy', 'doctor', '0779827653', '2025-11-07 13:56:18'),
(19, 'Amal Perera', 'amal.perera@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1990-01-03', 'Galle', 'doctor', '0715379090', '2025-11-07 13:59:53'),
(20, 'Ruwan Ekanayake', 'ruwan.ekanayake@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1967-08-20', 'Jaffna', 'doctor', '0765999374', '2025-11-07 13:59:53'),
(21, 'Dilani Senaviratne', 'dilani.senaviratne@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1982-04-12', 'Negombo', 'doctor', '0776992735', '2025-11-07 13:59:53'),
(22, 'Susan Fernando', 'susan.fernando@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1975-09-01', 'Anuradhapura', 'doctor', '0779384030', '2025-11-10 03:27:03'),
(23, 'Jeevan Hettiarachchi', 'jeevan.hettiarachchi@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1993-02-22', 'Batticaloa', 'doctor', '0715367471', '2025-11-10 03:27:03'),
(24, 'Samanthi Karunaratne', 'samanthi.karunaratne@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1988-12-07', 'Nuwara Eliya', 'doctor', '0764283641', '2025-11-10 03:27:03'),
(25, 'Ruvani Dias', 'ruvani.dias@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1972-06-19', 'Matara', 'doctor', '0775439483', '2025-11-10 03:30:27'),
(26, 'Manel Wimalasuriya', 'manel.wimalasuriya@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1972-10-10', 'Negambo', 'doctor', '0764273839', '2025-11-10 03:30:27'),
(27, 'Supun Kalubowila', 'supun.kalubowila@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1989-08-10', 'Colombo', 'doctor', '0720987047', '2025-11-10 03:30:27'),
(28, 'Lochini Attanayake', 'lochini.attanayake496@gmail.com', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '2007-05-24', '43/2, Walala, Manikhinna', 'patient', '0767244885', '2025-11-10 05:01:29'),
(29, 'Admin', 'admin@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1972-06-19', 'Colombo', 'admin', '0767837432', '2025-11-10 10:50:36'),
(30, 'Kamal Siriwardana', 'kamal.siriwardana@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1982-11-14', 'Mathale', 'doctor', '0778347534', '2025-11-11 11:03:21'),
(31, 'Mahesh Attanayake', 'mahesh.attanayake@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1991-06-25', 'Mawanella', '', '0721353436', '2025-11-11 11:03:21'),
(32, 'Nilmini Pathirana', 'nilmini.pathirana@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1978-01-01', 'Pilimathalawa', 'doctor', '0757263532', '2025-11-11 11:03:21'),
(33, 'Anusha Jayawardena', 'anusha.jayawardena@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1975-04-01', 'Nuwara Eliya', 'doctor', '0772734629', '2025-11-11 11:03:21'),
(34, 'Rohan Desilva', 'rohan.desilva@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1991-05-24', 'Kandy', 'doctor', '0721782732', '2025-11-11 11:03:21'),
(35, 'Samadhii Liyanarachchi', 'samadhi.liyanarachchi@medicare.lk', '$2y$10$x7oOorrAwgjSv4Qj2IZka.QCPrCARd5dFGa6G7gZIP77lxvqgFKdC', '1990-09-28', 'Manikhinna', 'doctor', '0718923793', '2025-11-11 11:03:21'),
(36, 'Gayathri Madhushani', 'gayathri.madhu@gmail.com', '$2y$10$xCahJnPB1GxRi9r/n7kLzOUzlY/cnYkMQUDrhaj3ODjf5UfGNy.0K', '2003-02-25', 'Polonnaruwa', 'patient', '0786644771', '2025-11-14 13:19:43'),
(37, 'Kavishka Manohara', 'kavishka.manohara@gmail.com', '$2y$10$EzVYQFMSC4GAOQYU/pyzXuviztuTEkr2qZYSPgIKEhVvQgj390yZe', '2004-07-19', 'Pilimathalawa', 'patient', '0719836551', '2025-11-14 13:33:27'),
(38, 'Nimnaka Dhanasekara', 'nimnaka.dhanasekara@gmail.com', '$2y$10$UCOH3.OMLR.7URUO.2lCG.q9TySKNjc8tNVenmOpAATycMiyZfEJ.', '2003-08-20', 'Mawanalla', 'patient', '0713434728', '2025-11-14 13:42:58'),
(39, 'Sajani Himasha', 'sajani.hima@gmail.com', '$2y$10$qv4uLypANhTf7LsWkGsUEeHbDrSQ/qPG6W1AICij.NTAYk5Nbxkry', '2004-06-08', 'Nawalapitiya', 'patient', '0776238845', '2025-11-14 13:46:05'),
(40, 'Nipuna Dharshana', 'nipuna.dharshana@gmail.com', '$2y$10$Eu/0fPSSOjLcfkVxhfd4leGnC5F1aEich30XU1WHf2wnjTTm12xta', '2004-11-16', 'Badulla', 'patient', '0779346464', '2025-11-14 13:47:37'),
(41, 'Nirasha Attanayake', 'nirasha.attanayake@gmail.com', '$2y$10$pdQeRViC/aoqgXPXqGam0eLknZcS7HjppPRCp9RfEB8LYzXJgN4kG', '2003-11-23', 'Manikhinna', 'patient', '0772364966', '2025-11-14 13:51:47'),
(42, 'Inoka Wanigasekara', 'inoka.wanigasekara@gmail.com', '$2y$10$psr5XEpoQ/qzvsxWobs/a.u6gJnwZwVIAVoyrCnUicNL7TMNhrKZi', '1979-02-06', 'Katugasthota', 'patient', '0773666462', '2025-11-14 13:54:19'),
(43, 'Dharshana Bandara ', 'dharshana.bandara@gmail.com', '$2y$10$f6rDy2HS//J58csIwPpFbuC8XFQZfo5wXdAApWojOxjULJl0tl2.K', '1988-06-29', 'Jaffna', 'patient', '0751723663', '2025-11-14 14:07:45'),
(44, 'Milinda Narangoda', 'milinda.narangoda@gmail.com', '$2y$10$6tX83U6pxUs3cVT6JsZ.i.gDe1zrqVGlZo.rqvNrAQhaj8JW0e8oG', '2010-08-10', 'Mathale', 'patient', '0778234523', '2025-11-14 14:13:57'),
(45, 'Kasun Desilva', 'kasun.desilva@gmail.com', '$2y$10$ZeFEvW5wxg0O7Ft9jhZAY.VLHbV.FAXer7ugYXqHXVnjsUKAV64Yi', '1987-11-03', 'Colombo', 'patient', '0778367485', '2025-11-15 11:23:53'),
(46, 'Monath Arosha Bandara', 'monath.arosha@gmail.com', '$2y$10$MczcJBZ/xjTiSFOHQqYmuuqDfv.qAm4qKjx2I1LTh2QM2ya4YE3vC', '2011-04-30', 'Kandy', 'patient', '0768257814', '2025-11-15 11:25:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `fk_appointments_patient` (`patient_id`),
  ADD KEY `appointments_ibfk_2` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`);

--
-- Indexes for table `medical_reports`
--
ALTER TABLE `medical_reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `medical_reports_ibfk_1` (`patient_id`),
  ADD KEY `medical_reports_ibfk_2` (`doctor_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`rating_id`),
  ADD UNIQUE KEY `appointment_id` (`appointment_id`),
  ADD KEY `ratings_ibfk_3` (`doctor_id`),
  ADD KEY `ratings_ibfk_2` (`patient_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `medical_reports`
--
ALTER TABLE `medical_reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_appointments_patient` FOREIGN KEY (`patient_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `medical_reports`
--
ALTER TABLE `medical_reports`
  ADD CONSTRAINT `medical_reports_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `medical_reports_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_3` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
