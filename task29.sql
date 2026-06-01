-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 21, 2023 at 03:56 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `task29`
--

-- --------------------------------------------------------

--
-- Table structure for table `about`
--

CREATE TABLE `about` (
  `id` int(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `about_statement` varchar(250) NOT NULL,
  `experience_year` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about`
--

INSERT INTO `about` (`id`, `email`, `about_statement`, `experience_year`) VALUES
(1, 'hire@colorlib.com', 'You can’t use up creativity. The more you use, the more you have in your signifant mind.\r\n', '05');

-- --------------------------------------------------------

--
-- Table structure for table `achivment`
--

CREATE TABLE `achivment` (
  `id` int(100) NOT NULL,
  `image` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `date` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `achivment`
--

INSERT INTO `achivment` (`id`, `image`, `title`, `date`) VALUES
(1, 'brand1.png', 'BEHANCE AWARD\n', 'PRIZE 2019'),
(2, 'brand2.png', 'BEHANCE AWARD', 'PRIZE 2019'),
(3, 'brand3.png', 'BEHANCE AWARD', 'PRIZE 2019'),
(4, 'brand4.png', 'BEHANCE AWARD', 'PRIZE 2019'),
(5, 'brand1.png', 'BEHANCE AWARD', 'PRIZE 2019'),
(6, 'brand3.png', 'BEHANCE AWARD', 'PRIZE 2019');

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `id` int(250) NOT NULL,
  `image` varchar(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `description` varchar(250) NOT NULL,
  `major` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`id`, `image`, `name`, `description`, `major`) VALUES
(1, 'Homepage_testi.png', 'Jessya Inn', 'Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis por incididunt ut labore et dolore mas.\r\n', 'Chif Photographer'),
(2, 'Homepage_testi.png', 'Jessya Inn', 'Consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis por incididunt ut labore et dolore mas.\r\n', 'Chif Photographer');

-- --------------------------------------------------------

--
-- Table structure for table `contact_info`
--

CREATE TABLE `contact_info` (
  `id` int(250) NOT NULL,
  `address` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `phone_number` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_info`
--

INSERT INTO `contact_info` (`id`, `address`, `email`, `phone_number`) VALUES
(1, 'Buttonwood, California.\r\n', '+1 253 565 2365', 'support@colorlib.com');

-- --------------------------------------------------------

--
-- Table structure for table `footer_socailmedia`
--

CREATE TABLE `footer_socailmedia` (
  `id` int(250) NOT NULL,
  `facebook` varchar(250) NOT NULL,
  `instagram` varchar(250) NOT NULL,
  `twitter` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `footer_socailmedia`
--

INSERT INTO `footer_socailmedia` (`id`, `facebook`, `instagram`, `twitter`) VALUES
(1, 'https://www.facebook.com/sai4ull', '#', '#');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(250) NOT NULL,
  `image` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `description` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image`, `title`, `description`) VALUES
(1, 'gallery1.png', 'The Last man', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n'),
(2, 'gallery2.png', 'The Last man', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n'),
(3, 'gallery3.png', 'The Last man', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n'),
(4, 'gallery4.png', 'The Last man', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n'),
(5, 'gallery5.png', 'The Last man', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n'),
(6, 'gallery6.png', 'The Last man', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `header`
--

CREATE TABLE `header` (
  `id` int(250) NOT NULL,
  `website_logo` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `header`
--

INSERT INTO `header` (`id`, `website_logo`) VALUES
(1, 'logo.png');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(250) NOT NULL,
  `image` varchar(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `description` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `image`, `title`, `description`) VALUES
(1, 'blog01.png', 'Creative Photography', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n'),
(2, 'blog02.png', 'Wedding Photography', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n'),
(3, 'blog03.png', 'Nature Photography', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n'),
(4, 'blog03.png', 'Nature Photography', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n'),
(5, 'blog02.png', 'Wedding Photography', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n'),
(6, 'blog01.png', 'Creative Photography', 'Duis aute irure dolor in reprehenderit in voluptate velit.\r\n\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(250) NOT NULL,
  `title` varchar(250) NOT NULL,
  `sub_title` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id`, `title`, `sub_title`) VALUES
(1, 'Creative Photographey', 'Photography Make us happy Take a shot.'),
(2, 'Creative Photographey', 'Photography Make us happy Take a shot.');

-- --------------------------------------------------------

--
-- Table structure for table `user_message`
--

CREATE TABLE `user_message` (
  `id` int(250) NOT NULL,
  `full_name` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `subject` varchar(250) NOT NULL,
  `message` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_message`
--

INSERT INTO `user_message` (`id`, `full_name`, `email`, `subject`, `message`) VALUES
(1, 'Hadeel Khaled', 'hadeel@gmail.com', 'photo ', 'I like all');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `achivment`
--
ALTER TABLE `achivment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_info`
--
ALTER TABLE `contact_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer_socailmedia`
--
ALTER TABLE `footer_socailmedia`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `header`
--
ALTER TABLE `header`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_message`
--
ALTER TABLE `user_message`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about`
--
ALTER TABLE `about`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `achivment`
--
ALTER TABLE `achivment`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_info`
--
ALTER TABLE `contact_info`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `footer_socailmedia`
--
ALTER TABLE `footer_socailmedia`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `header`
--
ALTER TABLE `header`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `user_message`
--
ALTER TABLE `user_message`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
