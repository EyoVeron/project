-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 12, 2025 at 10:00 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projecct`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_answers`
--

CREATE TABLE `tbl_answers` (
  `Qu_id` int(8) NOT NULL,
  `Correct` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_answers`
--

INSERT INTO `tbl_answers` (`Qu_id`, `Correct`) VALUES
(1, 'B'),
(2, 'B'),
(3, 'A'),
(4, 'B'),
(5, 'C'),
(6, 'A'),
(7, 'A'),
(8, 'B'),
(9, 'A'),
(10, 'A'),
(11, 'B'),
(12, 'A'),
(13, 'C'),
(14, 'A'),
(15, 'A'),
(16, 'A'),
(17, 'A'),
(18, 'A'),
(19, 'A'),
(20, 'A'),
(21, 'A'),
(22, 'B'),
(23, 'A'),
(24, 'B'),
(25, 'B'),
(26, 'A'),
(27, 'A'),
(28, 'C'),
(29, 'A'),
(30, 'C'),
(31, 'A'),
(32, 'A'),
(33, 'A'),
(34, 'A'),
(35, 'A'),
(36, 'D'),
(37, 'A'),
(38, 'B'),
(39, 'A'),
(40, 'B'),
(41, 'C'),
(42, 'B'),
(43, 'B'),
(44, 'B'),
(45, 'B'),
(46, 'A'),
(47, 'A'),
(48, 'C'),
(49, 'A'),
(50, 'C'),
(51, 'A'),
(52, 'A'),
(53, 'A'),
(54, 'A'),
(55, 'A'),
(56, 'D'),
(57, 'A'),
(58, 'B'),
(59, 'A'),
(60, 'B'),
(61, 'C'),
(62, 'B'),
(63, 'B');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_questions`
--

CREATE TABLE `tbl_questions` (
  `Qu_id` int(8) NOT NULL,
  `Questions` varchar(100) NOT NULL,
  `A` varchar(100) NOT NULL,
  `B` varchar(100) NOT NULL,
  `C` varchar(100) NOT NULL,
  `D` varchar(100) NOT NULL,
  `User_id` int(8) NOT NULL,
  `Sub_id` int(8) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_questions`
--

INSERT INTO `tbl_questions` (`Qu_id`, `Questions`, `A`, `B`, `C`, `D`, `User_id`, `Sub_id`) VALUES
(1, 'What is 2 + 2?', '3', '4', '5', '6', 1, 1),
(2, 'What is the chemical symbol for water?', 'O2', 'H2O', 'CO2', 'N2', 2, 2),
(3, 'Who was the first president of the United States?', 'George Washington', 'Abraham Lincoln', 'Thomas Jefferson', 'John Adams', 3, 3),
(4, 'What is 2 + 2?', '3', '4', '5', '6', 1, 1),
(5, 'What is 3 + 5?', '6', '7', '8', '9', 1, 1),
(6, 'What is 9 - 4?', '5', '6', '4', '3', 1, 1),
(7, 'What is 5 * 6?', '30', '25', '28', '35', 1, 1),
(8, 'What is 12 / 4?', '3', '2', '4', '6', 1, 1),
(9, 'What is 7 + 8?', '13', '14', '15', '12', 1, 1),
(10, 'What is 6 * 6?', '36', '30', '25', '40', 1, 1),
(11, 'What is 10 - 3?', '6', '7', '8', '5', 1, 1),
(12, 'What is 15 / 3?', '5', '4', '6', '3', 1, 1),
(13, 'What is 20 + 25?', '45', '40', '35', '30', 1, 1),
(14, 'What is 18 - 9?', '9', '7', '8', '6', 1, 1),
(15, 'What is 5 * 7?', '35', '30', '25', '40', 1, 1),
(16, 'What is 14 / 2?', '7', '6', '8', '9', 1, 1),
(17, 'What is 100 - 50?', '50', '55', '40', '60', 1, 1),
(18, 'What is 3 * 7?', '21', '20', '19', '22', 1, 1),
(19, 'What is 50 / 5?', '10', '12', '15', '20', 1, 1),
(20, 'What is 8 + 9?', '17', '15', '16', '18', 1, 1),
(21, 'What is 30 / 5?', '6', '5', '7', '8', 1, 1),
(22, 'What is 11 + 14?', '25', '24', '26', '23', 1, 1),
(23, 'What is 4 * 8?', '32', '30', '28', '34', 1, 1),
(24, 'What is the chemical symbol for water?', 'O2', 'H2O', 'CO2', 'N2', 1, 2),
(25, 'What is the primary gas in Earth\'s atmosphere?', 'Oxygen', 'Nitrogen', 'Carbon Dioxide', 'Hydrogen', 1, 2),
(26, 'What is the boiling point of water?', '100°C', '90°C', '80°C', '110°C', 1, 2),
(27, 'What is the chemical formula for methane?', 'CH4', 'C2H6', 'C3H8', 'C4H10', 1, 2),
(28, 'What is the process of photosynthesis?', 'Plant respiration', 'Energy production', 'Food production from sunlight', 'Water absorption', 1, 2),
(29, 'What is the chemical symbol for iron?', 'Fe', 'Ir', 'I', 'F', 1, 2),
(30, 'What is the gas used in balloons?', 'Oxygen', 'Hydrogen', 'Helium', 'Carbon Dioxide', 1, 2),
(31, 'What is the most abundant element in the Earth\'s crust?', 'Oxygen', 'Silicon', 'Iron', 'Magnesium', 1, 2),
(32, 'What is the atomic number of carbon?', '6', '7', '8', '5', 1, 2),
(33, 'What is the common name for sodium chloride?', 'Salt', 'Sugar', 'Baking Soda', 'Water', 1, 2),
(34, 'What is the pH of water?', '7', '6', '8', '5', 1, 2),
(35, 'What is the main function of the heart?', 'Pumps blood', 'Filters blood', 'Stores oxygen', 'Digests food', 1, 2),
(36, 'What is the closest planet to the sun?', 'Venus', 'Earth', 'Mars', 'Mercury', 1, 2),
(37, 'What is the process of turning water into steam?', 'Evaporation', 'Condensation', 'Melting', 'Freezing', 1, 2),
(38, 'What is the chemical formula for carbon dioxide?', 'CO', 'CO2', 'O2', 'H2O', 1, 2),
(39, 'What is the basic unit of matter?', 'Atoms', 'Molecules', 'Cells', 'Elements', 1, 2),
(40, 'What is the force that pulls objects towards the Earth?', 'Magnetism', 'Gravity', 'Friction', 'Pressure', 1, 2),
(41, 'What is the largest planet in our solar system?', 'Saturn', 'Earth', 'Jupiter', 'Mars', 1, 2),
(42, 'What is the study of living organisms?', 'Astronomy', 'Biology', 'Physics', 'Geography', 1, 2),
(43, 'What is the process by which plants make their food?', 'Respiration', 'Photosynthesis', 'Digestion', 'Reproduction', 1, 2),
(44, 'What is the chemical symbol for water?', 'O2', 'H2O', 'CO2', 'N2', 1, 2),
(45, 'What is the primary gas in Earth\'s atmosphere?', 'Oxygen', 'Nitrogen', 'Carbon Dioxide', 'Hydrogen', 1, 2),
(46, 'What is the boiling point of water?', '100°C', '90°C', '80°C', '110°C', 1, 2),
(47, 'What is the chemical formula for methane?', 'CH4', 'C2H6', 'C3H8', 'C4H10', 1, 2),
(48, 'What is the process of photosynthesis?', 'Plant respiration', 'Energy production', 'Food production from sunlight', 'Water absorption', 1, 2),
(49, 'What is the chemical symbol for iron?', 'Fe', 'Ir', 'I', 'F', 1, 2),
(50, 'What is the gas used in balloons?', 'Oxygen', 'Hydrogen', 'Helium', 'Carbon Dioxide', 1, 2),
(51, 'What is the most abundant element in the Earth\'s crust?', 'Oxygen', 'Silicon', 'Iron', 'Magnesium', 1, 2),
(52, 'What is the atomic number of carbon?', '6', '7', '8', '5', 1, 2),
(53, 'What is the common name for sodium chloride?', 'Salt', 'Sugar', 'Baking Soda', 'Water', 1, 2),
(54, 'What is the pH of water?', '7', '6', '8', '5', 1, 2),
(55, 'What is the main function of the heart?', 'Pumps blood', 'Filters blood', 'Stores oxygen', 'Digests food', 1, 2),
(56, 'What is the closest planet to the sun?', 'Venus', 'Earth', 'Mars', 'Mercury', 1, 2),
(57, 'What is the process of turning water into steam?', 'Evaporation', 'Condensation', 'Melting', 'Freezing', 1, 2),
(58, 'What is the chemical formula for carbon dioxide?', 'CO', 'CO2', 'O2', 'H2O', 1, 2),
(59, 'What is the basic unit of matter?', 'Atoms', 'Molecules', 'Cells', 'Elements', 1, 2),
(60, 'What is the force that pulls objects towards the Earth?', 'Magnetism', 'Gravity', 'Friction', 'Pressure', 1, 2),
(61, 'What is the largest planet in our solar system?', 'Saturn', 'Earth', 'Jupiter', 'Mars', 1, 2),
(62, 'What is the study of living organisms?', 'Astronomy', 'Biology', 'Physics', 'Geography', 1, 2),
(63, 'What is the process by which plants make their food?', 'Respiration', 'Photosynthesis', 'Digestion', 'Reproduction', 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_subject`
--

CREATE TABLE `tbl_subject` (
  `Sub_id` int(8) NOT NULL,
  `Sub_Name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_subject`
--

INSERT INTO `tbl_subject` (`Sub_id`, `Sub_Name`) VALUES
(1, 'Mathematics'),
(2, 'Science'),
(3, 'History'),
(4, 'Geography'),
(5, 'English Literature'),
(6, 'Physics'),
(7, 'Chemistry'),
(8, 'Biology'),
(9, 'Computer Science'),
(10, 'Art'),
(11, 'Music'),
(12, 'Philosophy'),
(13, 'Economics');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_users`
--

CREATE TABLE `tbl_users` (
  `User_id` int(8) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(20) NOT NULL,
  `age` int(5) NOT NULL,
  `telephone` int(10) NOT NULL,
  `email` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_users`
--

INSERT INTO `tbl_users` (`User_id`, `username`, `password`, `age`, `telephone`, `email`) VALUES
(1, 'EyoVeron', 'Jikol579', 22, 674182419, 'eyoveron31@gmail.com'),
(2, 'john_doe', 'password123', 25, 1234567890, 'john@example.com'),
(3, 'jane_smith', 'password456', 30, 2147483647, 'jane@example.com'),
(4, 'alice_jones', 'password789', 22, 2147483647, 'alice@example.com'),
(6, 'Enow Bless', '$2y$10$Gg0ERq/.zFjda', 33, 2147483647, 'eyoveron31@gmail.com'),
(7, 'ayuk', '$2y$10$2wm/VWet2f1Uu', 67, 6788999, 'eyoveron31@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_answers`
--
ALTER TABLE `tbl_answers`
  ADD PRIMARY KEY (`Qu_id`);

--
-- Indexes for table `tbl_questions`
--
ALTER TABLE `tbl_questions`
  ADD PRIMARY KEY (`Qu_id`,`User_id`,`Sub_id`);

--
-- Indexes for table `tbl_subject`
--
ALTER TABLE `tbl_subject`
  ADD PRIMARY KEY (`Sub_id`);

--
-- Indexes for table `tbl_users`
--
ALTER TABLE `tbl_users`
  ADD PRIMARY KEY (`User_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_answers`
--
ALTER TABLE `tbl_answers`
  MODIFY `Qu_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `tbl_questions`
--
ALTER TABLE `tbl_questions`
  MODIFY `Qu_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `tbl_subject`
--
ALTER TABLE `tbl_subject`
  MODIFY `Sub_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `tbl_users`
--
ALTER TABLE `tbl_users`
  MODIFY `User_id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
