-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 05, 2025 at 04:32 PM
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
-- Database: `library_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `published_year` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `category`, `published_year`, `stock`) VALUES
(1, 'Introduction to PHP', 'John Doe', 'Programming', 2020, 5),
(2, 'Mastering MySQL', 'Jane Smith', 'Database', 2019, 3),
(3, 'HTML & CSS Design', 'Alice Johnson', 'Web Design', 2021, 4),
(4, 'Learning JavaScript', 'Robert Brown', 'Programming', 2022, 6),
(5, 'Python for Beginners', 'Mary Green', 'Programming', 2023, 7);

-- --------------------------------------------------------

--
-- Table structure for table `borrowed_books`
--

CREATE TABLE `borrowed_books` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `book_id` int(11) NOT NULL,
  `borrow_date` datetime DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrowed_books`
--

INSERT INTO `borrowed_books` (`id`, `user_id`, `name`, `book_id`, `borrow_date`, `phone`, `email`, `department`) VALUES
(1, 3, 'imena', 1, '2025-11-06 00:38:38', '078225674', 'rogerniyomanzi@gmail.com', 'ICT'),
(2, 3, NULL, 1, '2025-11-06 00:41:32', '072883922', 'kellyimena32@gmail.com', 'ICT'),
(3, 3, NULL, 2, '2025-11-06 00:49:04', '073848374', 'iranzi@gmail.com', 'ICT'),
(4, 3, NULL, 2, '2025-11-06 00:49:30', '073848374', 'iranzi@gmail.com', 'ICT'),
(5, 3, NULL, 2, '2025-11-06 00:50:17', '073848374', 'iranzi@gmail.com', 'ICT'),
(6, 3, NULL, 2, '2025-11-06 00:51:42', '07839943', 'rogerniyomanzi@gmail.com', 'ICT'),
(7, 3, NULL, 3, '2025-11-06 00:54:41', '07838493', 'i@gmail.com', 'electrical');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, '', 'kelyyimena32@gmail.com', '$2y$10$yiBV9oilWdRmF8czxkSY2ObBrIg.DVOCkg0s8ae4bXNjaO67nG80C'),
(2, 'imena kelluy', 'rogerniyomanzi@gmail.com', '$2y$10$OHo.3a.MdBybVh.EfWrJnejnSuR/AhID/y1VH2vICF2e5sMeKXAiW'),
(3, 'imena', 'kellyimena32@gmail.com', '$2y$10$1IZgfJFAmrT7zmdIlEkgkeBkBOHEPAw/y9cWGRCwWz9qfTsMDutEK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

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
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrowed_books`
--
ALTER TABLE `borrowed_books`
  ADD CONSTRAINT `borrowed_books_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `borrowed_books_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
