-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 14, 2026 at 02:09 PM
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
-- Database: `car_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `phone`, `password`) VALUES
(1, 'Dhruv Gaidhane', 'admin@wheelix.com', '1234567890', '$2y$10$tKgPAbwawPYQlfz/xHNBN.33Cp0/SmkBpVHDU6aSGbwMqhdPrsHdq');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `car_id` int(11) DEFAULT NULL,
  `pickup_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `payment_status` varchar(30) DEFAULT 'Pending',
  `payment_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `car_id`, `pickup_date`, `return_date`, `total_amount`, `status`, `payment_status`, `payment_id`) VALUES
(25, 18, 1, '2026-12-14', '2026-12-15', 1550.00, 'Approved', 'Success', 'DEMO6B1F7F1996A56'),
(26, 22, 1, '2026-12-20', '2026-12-22', 3100.00, 'Rejected', 'Success', 'DEMO6B1F7FBADB42E'),
(27, 18, 1, '2026-12-16', '2026-12-17', 1550.00, 'Approved', 'Success', 'DEMOC912DBC3A594991C'),
(28, 18, 7, '2026-12-22', '2026-12-23', 2200.00, 'Pending', 'Success', 'DEMO5B0312D66BF92A66');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` int(11) NOT NULL,
  `car_name` varchar(100) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Available',
  `location` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `car_name`, `brand`, `price_per_day`, `image`, `status`, `location`) VALUES
(1, 'Honda City', 'Honda', 1550.00, 'honda city.jpeg', 'Available', 'Pune'),
(3, 'Tata Nexon', 'Tata', 2500.00, NULL, 'Available', 'Goa'),
(4, 'Swift', 'Maruti Suzuki', 1500.00, NULL, 'Available', 'Pune'),
(5, 'Baleno', 'Maruti Suzuki', 1800.00, NULL, 'Available', 'Pune'),
(6, 'Dzire', 'Maruti Suzuki', 2000.00, NULL, 'Available', 'Nagpur'),
(7, 'Hyundai i20', 'Hyundai', 2200.00, NULL, 'Available', 'Mumbai'),
(8, 'Honda Amaze', 'Honda', 3000.00, NULL, 'Available', 'Pune'),
(9, 'Tata Punch', 'Tata', 2500.00, NULL, 'Available', 'Nagpur'),
(10, 'Kia Seltos', 'Kia', 3500.00, NULL, 'Available', 'Mumbai'),
(11, 'Toyota Innova Crysta', 'Toyota', 4500.00, NULL, 'Available', 'Pune'),
(12, 'Toyota Fortuner', 'Toyota', 7000.00, NULL, 'Available', 'Delhi'),
(13, 'Mahindra Scorpio', 'Mahindra', 3500.00, NULL, 'Available', 'Nagpur');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`) VALUES
(10, 'Bhumi Gaidhane', 'bhumigaidhane@gmail.com', '$2y$10$OzMjWwnuhE0vNXg9q2YkMOQQwAz0ZpkWZIocgdskIy/31ejX0WWxG', NULL),
(18, 'siya gora', 'siya@gmail.com', '$2y$10$Cbx9S4zkudFf6tlE1tmftumy1walp40iJVg7Yflk8hLOETpJO8L/u', NULL),
(22, 'miya nene', 'nene@gmail.com', '$2y$10$liwvHoHdOuLiVFrBFiN/juyCIZXPcACwZuvOZWu3BlFDwwpLgrrsO', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `car_id` (`car_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
