-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2026 at 09:43 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ulangan`
--

-- --------------------------------------------------------

--
-- Table structure for table `xyz`
--

CREATE TABLE `xyz` (
  `no` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `website` varchar(100) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `comment` text DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `xyz`
--

INSERT INTO `xyz` (`no`, `nama`, `email`, `website`, `gender`, `comment`, `file`) VALUES
(1, 'ziww', 'theonlyzzy@gmail.com', 'https://google.com', 'Laki-laki', 'untitled', '1795956663_download__11_.jpg'),
(2, 'nrwna', 'ziww@gmail.com', 'google.com', 'Laki-laki', 'untitled', '1795957020_download (11).jpg'),
(3, 'pikrul', 'pikrulnibos@gmail.com', 'google.com', 'Laki-laki', 'p', '1795958116_RobloxScreenShot20261127_172612496.png'),
(4, 'dimas', 'dimasukin@gmail.com', 'google.com', 'Laki-laki', 'pe', '1796005051_Screenshot 2026-11-29 211904.png'),
(5, 'Banyu Prawira10', 'banyuprawira3@gmail.com', 'Google', 'Laki-laki', 'P', '1796026664_Screenshot_20261130_145857.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `xyz`
--
ALTER TABLE `xyz`
  ADD PRIMARY KEY (`no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `xyz`
--
ALTER TABLE `xyz`
  MODIFY `no` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
