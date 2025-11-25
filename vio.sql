-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2025 at 05:07 PM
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
-- Database: `vio`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity`
--

CREATE TABLE `activity` (
  `id` int(10) UNSIGNED NOT NULL,
  `aid` varchar(300) DEFAULT NULL,
  `description` varchar(300) DEFAULT NULL,
  `date` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity`
--

INSERT INTO `activity` (`id`, `aid`, `description`, `date`) VALUES
(3, '1', 'Insert New Teacher', '2025-11-02 10:11:29'),
(4, '1', 'Edit Profile Details', '2025-11-02 10:13:12'),
(5, '1', 'Insert New Teacher', '2025-11-02 10:15:28'),
(6, '1', 'Insert New Student', '2025-11-02 10:38:57'),
(7, '1', 'Insert New Violation', '2025-11-02 10:57:44'),
(8, '1', 'Edit Violation', '2025-11-02 11:40:54'),
(9, '1', 'Edit Violation', '2025-11-02 11:41:03'),
(10, '1', 'Insert New Violation', '2025-11-02 11:41:20'),
(11, '1', 'Edit Violation', '2025-11-02 11:41:25'),
(12, '1', 'Edit Student Details', '2025-11-12 09:33:08'),
(13, '1', 'Edit Student Details', '2025-11-12 09:33:24'),
(14, '1', 'Insert New Record', '2025-11-12 09:37:20'),
(15, '1', 'Delete Record', '2025-11-12 10:11:48'),
(16, '1', 'Edit Violation', '2025-11-12 13:34:34'),
(17, '1', 'Edit Violation', '2025-11-12 13:34:38'),
(18, '1', 'Insert New Violation', '2025-11-12 13:52:57'),
(19, '1', 'Insert New Violation', '2025-11-12 13:53:03'),
(20, '1', 'Insert New Record', '2025-11-12 14:10:35'),
(21, '1', 'Insert New Record', '2025-11-12 14:10:35'),
(22, '1', 'Insert New Record', '2025-11-12 14:10:35'),
(23, '1', 'Insert New Record', '2025-11-12 14:10:35'),
(24, '1', 'Insert New Record', '2025-11-12 14:10:35'),
(25, '1', 'Delete Record', '2025-11-12 14:10:46'),
(26, '1', 'Insert New Record', '2025-11-12 14:11:01'),
(27, '1', 'Insert New Record', '2025-11-12 14:11:01'),
(28, '1', 'Insert New Record', '2025-11-12 14:11:01'),
(29, '1', 'Insert New Record', '2025-11-12 14:11:01'),
(30, '1', 'Delete Record', '2025-11-12 14:35:40'),
(31, '1', 'Insert New Record', '2025-11-12 14:35:56'),
(32, '1', 'Insert New Record', '2025-11-12 14:35:56'),
(33, '1', 'Insert New Record', '2025-11-12 14:35:56'),
(34, '1', 'Insert New Record', '2025-11-12 14:35:56'),
(35, '1', 'Insert New Record', '2025-11-12 14:37:08'),
(36, '1', 'Insert New Record', '2025-11-12 14:37:08'),
(37, '1', 'Insert New Record', '2025-11-12 14:37:08'),
(38, '1', 'Insert New Record', '2025-11-12 14:37:08'),
(39, '1', 'Insert New Record', '2025-11-12 15:03:37'),
(40, '1', 'Insert New Record', '2025-11-12 15:05:21'),
(41, '1', 'Edit Student Details', '2025-11-12 18:08:29'),
(42, '1', 'Edit Student Details', '2025-11-12 18:08:36'),
(43, '1', 'Edit Student Details', '2025-11-12 18:08:42'),
(44, '1', 'Insert New Record', '2025-11-13 02:13:53'),
(45, '1', 'Insert New Record', '2025-11-13 02:13:53'),
(46, '1', 'Insert New Record', '2025-11-13 02:13:53'),
(47, '1', 'Insert New Record', '2025-11-13 02:13:53'),
(48, '1', 'Edit Violation', '2025-11-13 10:48:02'),
(49, '1', 'Edit Violation', '2025-11-13 10:48:10'),
(50, '1', 'Edit Violation', '2025-11-13 10:48:31'),
(51, '1', 'Edit Violation', '2025-11-13 10:48:43'),
(52, '1', 'Insert New Record', '2025-11-14 17:06:12'),
(53, '1', 'Insert New Record', '2025-11-14 17:06:12'),
(54, '1', 'Insert New Record', '2025-11-14 17:06:12'),
(55, '1', 'Update Record', '2025-11-14 18:54:48'),
(56, '1', 'Update Record', '2025-11-14 19:03:32'),
(57, '1', 'Update Record', '2025-11-14 20:30:05'),
(58, '1', 'Update Record', '2025-11-14 20:35:55'),
(59, '1', 'Update Record', '2025-11-14 20:37:46'),
(60, '1', 'Update Record', '2025-11-14 20:38:05'),
(61, '1', 'Update Record', '2025-11-14 20:38:42'),
(62, '1', 'Insert New Record', '2025-11-14 20:48:16'),
(63, '1', 'Insert New Record', '2025-11-14 20:48:16'),
(64, '1', 'Insert New Record', '2025-11-14 20:48:16'),
(65, '1', 'Insert New Record', '2025-11-14 20:48:58'),
(66, '1', 'Insert New Record', '2025-11-14 20:48:58'),
(67, '1', 'Insert New Record', '2025-11-14 20:48:58'),
(68, '1', 'Insert New Record', '2025-11-14 20:51:17'),
(69, '1', 'Insert New Record', '2025-11-14 20:53:00'),
(70, '1', 'Insert New Record', '2025-11-14 20:57:25'),
(71, '1', 'Insert New Record', '2025-11-14 20:57:57'),
(72, '1', 'Insert New Record', '2025-11-14 20:58:53'),
(73, '1', 'Insert New Record', '2025-11-14 20:59:39'),
(74, '1', 'Insert New Record', '2025-11-14 21:05:16'),
(75, '1', 'Insert New Record', '2025-11-14 21:11:23'),
(76, '1', 'Insert New Record', '2025-11-14 21:18:45'),
(77, '1', 'Insert New Record', '2025-11-14 21:20:22'),
(78, '1', 'Insert New Record', '2025-11-14 21:25:37'),
(79, '1', 'Insert New Record', '2025-11-14 21:26:15'),
(80, '1', 'Insert New Record', '2025-11-14 22:54:24'),
(81, '1', 'Edit Student Details', '2025-11-17 21:50:54'),
(82, '1', 'Edit Student Details', '2025-11-17 21:53:13'),
(83, '1', 'Insert New Student', '2025-11-17 21:57:29'),
(84, '1', 'Insert New Student', '2025-11-17 22:07:09'),
(85, '1', 'Delete Record', '2025-11-17 22:09:40'),
(86, '1', 'Insert New Record', '2025-11-17 22:11:46'),
(87, '1', 'Insert New Record', '2025-11-17 22:11:46'),
(88, '1', 'Insert New Record', '2025-11-17 22:11:46'),
(89, '1', 'Insert New Student', '2025-11-17 22:19:01'),
(90, '1', 'Edit Teacher Details', '2025-11-17 22:19:34'),
(91, '1', 'Edit Profile Details', '2025-11-17 22:20:34'),
(92, '1', 'Insert New Record', '2025-11-17 22:21:08'),
(93, '1', 'Insert New Record', '2025-11-17 22:21:08'),
(94, '1', 'Insert New Record', '2025-11-17 22:21:08'),
(95, '1', 'Insert New Record', '2025-11-17 22:21:08'),
(96, '1', 'Insert New Record', '2025-11-17 22:21:08'),
(97, '1', 'Insert New Record', '2025-11-17 22:21:08'),
(98, '1', 'Insert New Record', '2025-11-17 22:21:08'),
(99, '1', 'Insert New Record', '2025-11-17 22:21:08'),
(100, '1', 'Insert New Record', '2025-11-17 22:21:08'),
(101, '1', 'Edit Student Details', '2025-11-17 22:38:40');

-- --------------------------------------------------------

--
-- Table structure for table `record`
--

CREATE TABLE `record` (
  `id` int(10) UNSIGNED NOT NULL,
  `status` varchar(300) DEFAULT NULL,
  `vid` varchar(300) DEFAULT NULL,
  `date` varchar(300) DEFAULT NULL,
  `sid` varchar(300) DEFAULT NULL,
  `aid` varchar(300) DEFAULT NULL,
  `type` varchar(300) DEFAULT NULL,
  `lat` varchar(300) DEFAULT NULL,
  `lng` varchar(300) DEFAULT NULL,
  `proof` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `record`
--

INSERT INTO `record` (`id`, `status`, `vid`, `date`, `sid`, `aid`, `type`, `lat`, `lng`, `proof`) VALUES
(43, 'Pending', '4', '2025-11-14 16:18:28', '6', NULL, NULL, '', '', NULL),
(48, 'Pending', '4', '2025-11-14 17:15:25', '6', NULL, NULL, '', '', NULL),
(49, 'Pending', '1', '2025-11-14 18:16:21', '6', NULL, NULL, '', '', NULL),
(64, 'Pending', '4', '2025-11-14 21:05:16', '5', '1', NULL, '', '', NULL),
(65, 'Pending', '1', '2025-11-14 21:11:23', '1', '1', NULL, '', '', NULL),
(66, 'Pending', '3', '2025-11-14 21:18:45', '4', '1', NULL, '', '', NULL),
(67, 'Pending', '1', '2025-11-14 21:20:22', '1', '1', NULL, '15.2063068', '120.6803693', NULL),
(68, 'Pending', '1', '2025-11-14 21:25:37', '6', '1', NULL, '15.2063068', '120.6803693', NULL),
(69, 'Pending', '3', '2025-11-14 21:26:15', '6', '1', NULL, '15.2063068', '120.6803693', NULL),
(70, 'Pending', '4', '2025-11-14 22:54:24', '6', '1', NULL, '', '', NULL),
(71, 'Pending', '6', '2025-11-17 22:11:46', '8', '1', NULL, '', '', NULL),
(72, 'Pending', '31', '2025-11-17 22:11:46', '8', '1', NULL, '', '', NULL),
(73, 'Pending', '62', '2025-11-17 22:11:46', '8', '1', NULL, '', '', NULL),
(81, 'Pending', '59', '2025-11-17 22:21:08', '9', '1', NULL, '', '', NULL),
(82, 'Pending', '60', '2025-11-17 22:21:08', '9', '1', NULL, '', '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `id` int(10) UNSIGNED NOT NULL,
  `sid` varchar(300) DEFAULT NULL,
  `type` varchar(300) DEFAULT NULL,
  `date` varchar(300) DEFAULT NULL,
  `comment` varchar(300) DEFAULT NULL,
  `status` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`id`, `sid`, `type`, `date`, `comment`, `status`) VALUES
(6, '8', 'Parents Needed', '2025-11-17T22:21', 'test', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `id` int(10) UNSIGNED NOT NULL,
  `fname` varchar(300) DEFAULT NULL,
  `lname` varchar(300) DEFAULT NULL,
  `gender` varchar(300) DEFAULT NULL,
  `contact` varchar(300) DEFAULT NULL,
  `image` varchar(300) DEFAULT NULL,
  `guardian` varchar(300) DEFAULT NULL,
  `guardiancontact` varchar(300) DEFAULT NULL,
  `email` varchar(300) DEFAULT NULL,
  `password` varchar(300) DEFAULT NULL,
  `code` varchar(300) DEFAULT NULL,
  `token` varchar(300) DEFAULT NULL,
  `address` varchar(300) DEFAULT NULL,
  `lrn` varchar(300) DEFAULT NULL,
  `grade` varchar(300) DEFAULT NULL,
  `section` varchar(300) DEFAULT NULL,
  `academicyear` varchar(300) DEFAULT NULL,
  `mname` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`id`, `fname`, `lname`, `gender`, `contact`, `image`, `guardian`, `guardiancontact`, `email`, `password`, `code`, `token`, `address`, `lrn`, `grade`, `section`, `academicyear`, `mname`) VALUES
(8, 'Edcel', 'Besa', 'Male', NULL, 'image/default.jpg', 'motherbesa', '639542882919', 'edcelbesa123@gmail.com', '6e557cc3', NULL, NULL, NULL, '22-0000-000', 'Grade 7', 'Love', '2025-2026', 'B.'),
(9, 'Ber Andrei', 'Carpio', 'Male', NULL, 'image/default.jpg', 'guardianname1', '639669165414', 'andreicarpio11@gmail.com', 'ae3f4bf8', NULL, NULL, NULL, '22-0962-208', 'Grade 8', 'Section 9', '2025-2026', 'S.');

-- --------------------------------------------------------

--
-- Table structure for table `teacher`
--

CREATE TABLE `teacher` (
  `id` int(10) UNSIGNED NOT NULL,
  `fname` varchar(300) DEFAULT NULL,
  `lname` varchar(300) DEFAULT NULL,
  `email` varchar(300) DEFAULT NULL,
  `password` varchar(300) DEFAULT NULL,
  `position` varchar(300) DEFAULT NULL,
  `image` varchar(300) DEFAULT NULL,
  `code` varchar(300) DEFAULT NULL,
  `token` varchar(300) DEFAULT NULL,
  `mname` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teacher`
--

INSERT INTO `teacher` (`id`, `fname`, `lname`, `email`, `password`, `position`, `image`, `code`, `token`, `mname`) VALUES
(1, 'Viotrack', 'Admin', 'admin@gmail.com', 'admin', 'Admin', 'image/17112025102034default.jpg', NULL, '6c9806751f66246e14aaa23f590f6b7c80084e147f0a31d50f3276114ec3312f', ''),
(2, 'zxc', 'zxc', 'zxc@gmail.com', 'zxc', 'Teacher', 'image/02112025101130317912472_628645422392286_5259517367003296004_n.jpg', NULL, NULL, 'zxc'),
(3, 'Teacher', '1', 'xxx@gmail.com', 'xxx', 'Teacher', 'image/17112025101934teacher.png', NULL, NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `violation`
--a

CREATE TABLE `violation` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(300) DEFAULT NULL,
  `description` varchar(1000) DEFAULT NULL,
  `type` varchar(300) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `violation`
--

INSERT INTO `violation` (`id`, `title`, `description`, `type`) VALUES
(5, 'Uniform not worn or worn improperly', 'Student did not follow the proper uniform guidelines.', 'Minor'),
(6, 'School ID not worn properly', 'Student failed to wear or display their ID as required.', 'Minor'),
(7, 'Playing non-educational games', 'Student used devices to play games unrelated to schoolwork.', 'Minor'),
(8, 'Sleeping during class or activities', 'Student was caught sleeping during lessons or activities.', 'Minor'),
(9, 'Borrowing or lending money', 'Student engaged in borrowing or lending money on campus.', 'Minor'),
(10, 'Loitering or shouting in hallways', 'Student caused disturbance by roaming or shouting in hallways.', 'Minor'),
(11, 'Leaving classroom messy', 'Student did not clean up their area or left trash behind.', 'Minor'),
(12, 'Use of mobile gadgets without permission', 'Student used a mobile device without teacher authorization.', 'Minor'),
(13, 'Excessive jewelry or inappropriate appearance', 'Student wore accessories not allowed by the dress code.', 'Minor'),
(14, 'Wearing inappropriate clothing', 'Student wore attire that is not allowed in school.', 'Minor'),
(15, 'Using vulgar language', 'Student used inappropriate or offensive language.', 'Minor'),
(16, 'Minor bullying or teasing', 'Student engaged in light bullying, teasing, or mockery.', 'Minor'),
(17, 'Fighting or causing disturbances', 'Student caused minor physical or verbal disturbances.', 'Minor'),
(18, 'Horseplay inside classroom', 'Student participated in rough or playful actions inside class.', 'Minor'),
(19, 'Making inappropriate jokes', 'Student shared jokes that were inappropriate or offensive.', 'Minor'),
(20, 'Not completing clearance requirements', 'Student failed to accomplish clearance tasks on time.', 'Minor'),
(21, 'Taking food without consent', 'Student took food items without permission from the owner.', 'Minor'),
(22, 'Not joining required school activities', 'Student refused to join mandatory school events.', 'Minor'),
(23, 'Chewing gum or spitting in public', 'Student chewed gum or spat in prohibited areas.', 'Minor'),
(24, 'Buying food during class hours', 'Student left class or bought food when not allowed.', 'Minor'),
(25, 'Using school properties without permission', 'Student used school equipment without approval.', 'Minor'),
(26, 'Forging parent\'s signature', 'Student wrote a fake parent or guardian signature.', 'Minor'),
(27, 'Misbehavior in the canteen', 'Student acted disruptively in the school canteen.', 'Minor'),
(28, 'Disturbing class sessions', 'Student interrupted or distracted ongoing classes.', 'Minor'),
(29, 'Unauthorized playing in the gym', 'Student used the gym facilities without permission.', 'Minor'),
(30, 'Cheating or academic dishonesty', 'Student engaged in cheating or dishonest academic practices.', 'Serious'),
(31, 'Plagiarism', 'Student submitted work copied from others without credit.', 'Serious'),
(32, 'Rough or dangerous play', 'Student engaged in actions that could harm others.', 'Serious'),
(33, 'Lying or misleading statements', 'Student intentionally gave false or misleading information.', 'Serious'),
(34, 'Possession of smoking items', 'Student possessed cigarettes, vapes, or related items.', 'Serious'),
(35, 'Vulgar or malicious acts', 'Student committed vulgar or offensive acts towards others.', 'Serious'),
(36, 'Bribery or dishonest acts', 'Student attempted to bribe or engage in dishonest conduct.', 'Serious'),
(37, 'Theft or aiding theft', 'Student stole or helped others steal property.', 'Serious'),
(38, 'Gambling or unauthorized collection', 'Student participated in gambling or unapproved fundraising.', 'Serious'),
(39, 'Not delivering official communications', 'Student failed to deliver important school notices.', 'Serious'),
(40, 'Rude behavior to visitors or parents', 'Student acted disrespectfully toward guests or parents.', 'Serious'),
(41, 'Disrespect to school authorities', 'Student disobeyed or disrespected teachers or staff.', 'Serious'),
(42, 'Use of vulgar language repeatedly', 'Student repeatedly used offensive or vulgar language.', 'Serious'),
(43, 'Causing chaos during events', 'Student created disorder during school programs.', 'Serious'),
(44, 'Disrespect during flag ceremonies', 'Student behaved improperly during the flag ceremony.', 'Serious'),
(45, 'Property damage from mischief', 'Student caused damage to school property due to misbehavior.', 'Serious'),
(46, 'Skipping class / truancy', 'Student was absent from class without valid reason.', 'Serious'),
(47, 'Entering/exiting without permission', 'Student entered or left the campus without authorization.', 'Serious'),
(48, 'Public display of affection', 'Student engaged in PDA on school grounds.', 'Serious'),
(49, 'Minor vandalism', 'Student committed small-scale vandalism.', 'Serious'),
(50, 'Posting unauthorized notices', 'Student posted materials on bulletin boards without approval.', 'Serious'),
(51, 'Posting offensive content online', 'Student posted inappropriate or harmful content online.', 'Serious'),
(52, 'Removing school announcements', 'Student removed or tampered with posted school announcements.', 'Serious'),
(53, 'Gang-like behavior', 'Student displayed behavior associated with gangs.', 'Serious'),
(54, 'Cyberbullying', 'Student bullied or harassed others online.', 'Serious'),
(55, 'Gross misconduct', 'Student engaged in unacceptable or highly improper behavior.', 'Serious'),
(56, 'Forgery or document tampering', 'Student altered or falsified official documents.', 'Major'),
(57, 'Using fake receipts or forms', 'Student used forged receipts or falsified school forms.', 'Major'),
(58, 'Major vandalism', 'Student caused significant damage to school property.', 'Major'),
(59, 'Physical assault', 'Student physically harmed another student or staff.', 'Major'),
(60, 'Stealing school or class funds', 'Student stole money belonging to the school or class.', 'Major'),
(61, 'Extortion or blackmail', 'Student attempted to extort or blackmail another individual.', 'Major'),
(62, 'Immoral or scandalous behavior', 'Student engaged in highly inappropriate behavior.', 'Major'),
(63, 'Possessing pornography', 'Student possessed explicit or pornographic material.', 'Major'),
(64, 'Criminal charges or conviction', 'Student is involved in criminal activity.', 'Major'),
(65, 'Harassment of students/staff', 'Student harassed or intimidated others on campus.', 'Major'),
(66, 'Causing injury requiring hospitalization', 'Student caused injuries that required medical treatment.', 'Major'),
(67, 'Sexual harassment', 'Student committed acts of sexual harassment or misconduct.', 'Major'),
(68, 'Lewd or immoral acts', 'Student participated in obscene or indecent behavior.', 'Major'),
(69, 'Inappropriate social media use', 'Student posted harmful or inappropriate content online.', 'Major'),
(70, 'Leaking confidential school info', 'Student disclosed confidential school information.', 'Major'),
(71, 'Misusing school logo or name', 'Student used the school logo/name without authorization.', 'Major'),
(72, 'Bribing school officials', 'Student attempted to bribe school staff or personnel.', 'Major'),
(73, 'Drinking alcohol in school', 'Student consumed or possessed alcohol on school grounds.', 'Major'),
(74, 'Drug-related activities', 'Student possessed or used illegal drugs.', 'Major'),
(75, 'Bringing deadly weapons', 'Student brought dangerous weapons into school.', 'Major'),
(76, 'Joining fraternities/sororities', 'Student participated in prohibited fraternity or sorority groups.', 'Major');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity`
--
ALTER TABLE `activity`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `record`
--
ALTER TABLE `record`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacher`
--
ALTER TABLE `teacher`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `violation`
--
ALTER TABLE `violation`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity`
--
ALTER TABLE `activity`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=102;

--
-- AUTO_INCREMENT for table `record`
--
ALTER TABLE `record`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `teacher`
--
ALTER TABLE `teacher`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `violation`
--
ALTER TABLE `violation`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
