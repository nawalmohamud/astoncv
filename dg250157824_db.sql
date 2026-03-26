-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 26, 2026 at 02:46 PM
-- Server version: 8.0.45-0ubuntu0.22.04.1
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dg250157824_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cvs2`
--

CREATE TABLE `cvs2` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `keyprogramming` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `education` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `URLlinks` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cvs2`
--

INSERT INTO `cvs2` (`id`, `name`, `email`, `password`, `keyprogramming`, `profile`, `education`, `URLlinks`) VALUES
(1, 'Bob Smith', 'bob@gmail.com', '$2y$10$abcdefghijklmnopqrstuv', 'HTML', 'Front-end enthusiast who enjoys building clean and simple websites.', 'BSc Web Development, Aston University', 'https://github.com/bobsmith'),
(2, 'Nawal Ali', 'nawal@example.com', '$2y$10$abcdefghijklmnopqrstuv', 'Python', 'Data-focused developer with experience in automation and machine learning.', 'BSc Computer Science, Aston University', 'https://linkedin.com/in/nawal'),
(3, 'Sarah Johnson', 'sarah.j@example.com', '$2y$10$abcdefghijklmnopqrstuv', 'JavaScript', 'Full‑stack developer passionate about UI/UX and modern web frameworks.', 'MSc Software Engineering, University of Birmingham', 'https://github.com/sarahj'),
(4, 'Michael Lee', 'michael.lee@example.com', '$2y$10$abcdefghijklmnopqrstuv', 'Java', 'Backend engineer with experience in APIs, databases, and enterprise systems.', 'BEng Computer Engineering, University of Manchester', 'https://michaellee.dev'),
(5, 'Aisha Khan', 'aisha.khan@example.com', '$2y$10$abcdefghijklmnopqrstuv', 'C#', 'Aspiring software developer with strong interest in game development and .NET.', 'BSc Computer Science, Coventry University', 'https://github.com/aishakhan'),
(6, 'Tom Walker', 'tom.walker@example.com', '$2y$10$abcdefghijklmnopqrstuv', 'PHP', 'Web developer specialising in backend logic, authentication, and security.', 'BSc Information Technology, Aston University', 'https://tomwalker.dev'),
(7, 'Nawal M', 'nawalmohamud@gmail.com', '$2y$10$S9tTh6pUnCTRQatfK7k2s.bYkB031zclGqm3TIvV7jff3wpskR2/S', 'JavaScript', 'Passionate and detail-oriented software developer with a strong interest in web development and artificial intelligence. Experienced in building responsive web applications and working with modern JavaScript frameworks. Enjoys solving real-world problems through code and continuously learning new technologies.', 'BSc Computer Science- Aston University (2023-2026)', 'https://github.com/nawal');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cvs2`
--
ALTER TABLE `cvs2`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cvs2`
--
ALTER TABLE `cvs2`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
