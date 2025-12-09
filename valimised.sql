-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2025 at 11:12 AM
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
-- Database: `roman`
--

-- --------------------------------------------------------

--
-- Table structure for table `valimised`
--

CREATE TABLE `valimised` (
  `id` int(11) NOT NULL,
  `president` varchar(50) DEFAULT NULL,
  `pilt` text DEFAULT NULL,
  `lisamisaeg` date DEFAULT NULL,
  `kommentaarid` text DEFAULT NULL,
  `punktid` int(11) DEFAULT 0,
  `avalik` bit(11) DEFAULT b'0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `valimised`
--

INSERT INTO `valimised` (`id`, `president`, `pilt`, `lisamisaeg`, `kommentaarid`, `punktid`, `avalik`) VALUES
(1, 'Donald Trump', 'https://encrypted-tbn1.gstatic.com/licensed-image?q=tbn:ANd9GcTu-GSY_bXjggu92Go8I0Od4bEoIE-RnSuaCRmN5xcL4lfSDQI169Wyg5hK0VegSLUJjpqlG47veDZ33C0', '2025-12-09', 'Donald J Trump', 0, b'00000000001'),
(2, 'Roman Z', NULL, '2025-12-10', 'test', 1, b'00000000000'),
(3, 'Mark Jurgen', 'https://media.discordapp.net/attachments/1278724817834610872/1447849521735536640/IMG_9958.jpg?ex=69391e71&is=6937ccf1&hm=2e32bbd5ed17b35f847642a1da56379d263ff2376c6bcfc529e1b03d2241edf5&=&format=webp&width=656&height=875', '2025-12-09', 'Cool dude', 0, b'00000000001'),
(269, 'Крош', 'https://cdn.27.ua/799/11/92/70034_5.jpeg', '2025-12-09', NULL, 43, b'00000000001');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `valimised`
--
ALTER TABLE `valimised`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `president` (`president`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `valimised`
--
ALTER TABLE `valimised`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=273;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
