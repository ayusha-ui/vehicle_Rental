-- phpMyAdmin SQL Dump
-- version 5.2.3-1.el10_2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 02, 2026 at 03:15 PM
-- Server version: 10.11.15-MariaDB
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a240226`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `vehicle_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `vehicle_id`, `user_id`, `customer_name`, `start_date`, `end_date`, `total_price`, `created_at`) VALUES
(1, 22, 3, 'ayusha', '2026-02-02', '2026-02-07', 6000.00, '2026-02-02 14:43:33'),
(2, 21, 2, 'Charlie', '2026-02-02', '2026-02-05', 4800.00, '2026-02-02 14:47:28'),
(3, 12, 2, 'Charlieee', '2026-02-02', '2026-02-03', 3000.00, '2026-02-02 14:48:00'),
(4, 3, 3, 'ayusha', '2026-02-02', '2026-02-11', 65000.00, '2026-02-02 15:00:20'),
(5, 4, 1, 'admin', '2026-02-02', '2026-02-06', 27500.00, '2026-02-02 15:09:50');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `address`, `phone`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$6HE2k3OClWRQy5zrWAlDpO/b5pIUlSgnHKZHPuyrjTGYWCwA.V5jy', 'admin', NULL, NULL),
(2, 'Charlie', 'ch@gmail.com', '$2y$10$ixPNxLIgUFbEB/do1HXuIOnOkm9kwl2kSI9JLy49ugv8HUCz2gwMm', 'customer', 'Urlabari', '0099988'),
(3, 'ayusha', 'ayusha@gmail.com', '$2y$10$me6WlC/2ILOFT751BPCEyemwbdLKTwQMAl7KdZaEtn5Gmii6V2MZi', 'customer', 'naxal', '974613'),
(4, 'Rew', 'nirdeshkhadka@gmail.com', '$2y$10$cXU/Hs0X8iB3OPaKR7dy3.xumiNmMUYs8Sy/uyLRJM3KgLJWn9pMG', 'customer', 'lalala', '98440000000'),
(5, 'ram', 'ram@gmail.com', '$2y$10$MBkQK9BeNqoX1eaykA7/HurQp.772K0GbR9gOcpekqM4mhu6ofrKW', 'customer', 'ktm', '9876543210'),
(6, 'aayy', 'aayy@gmail.com', '$2y$10$1OYSH/dMWDtlEJwvh.ogQeffxoeSwiwVUMzBmAWz9sx1V1c0OBT.q', 'customer', 'jiri', '79846513'),
(7, 'she', 'she@gmail.com', '$2y$10$jqEWZMigcPgnLf/LEVFb3ePSx/0/T1kU4dZUICYfASGiRhNnCzazS', 'customer', 'nagar', '7945174');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `type` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `price_per_day` decimal(10,2) DEFAULT NULL,
  `status` enum('available','unavailable') DEFAULT NULL,
  `number_plate` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `name`, `type`, `color`, `price_per_day`, `status`, `number_plate`) VALUES
(3, 'Honda City', 'Car', 'Black', 6500.00, 'unavailable', 'BA-3-CHA-3456'),
(4, 'Suzuki Dzire', 'Car', 'Silver', 5500.00, 'unavailable', 'BA-4-CHA-4567'),
(5, 'Kia Seltos', 'Car', 'Blue', 8000.00, 'available', 'BA-5-CHA-5678'),
(6, 'Tesla Model 3 (EV)', 'Car', 'Red', 14000.00, 'available', 'EV-CHA-0001'),
(7, 'Yamaha R15', 'Bike', 'Blue', 2500.00, 'available', 'BA-10-PA-1111'),
(8, 'Bajaj Pulsar NS200', 'Bike', 'Black', 2200.00, 'available', 'BA-10-PA-2222'),
(9, 'KTM Duke 200', 'Bike', 'Orange', 3000.00, 'available', 'BA-10-PA-3333'),
(10, 'Royal Enfield Classic 350', 'Bike', 'Brown', 3200.00, 'available', 'BA-10-PA-4444'),
(11, 'Harley Davidson Street 750', 'Bike', 'Black', 8500.00, 'unavailable', 'BA-10-PA-5555'),
(12, 'Honda Dio', 'Scooter', 'Red', 1500.00, 'unavailable', 'BA-10-SA-6666'),
(14, 'Suzuki Access 125', 'Scooter', 'White', 1700.00, 'available', 'BA-10-SA-8888'),
(15, 'Ola S1 Pro (EV)', 'Scooter', 'White', 2000.00, 'available', 'EV-SA-0002'),
(16, 'Ather 450X (EV)', 'Scooter', 'Green', 2200.00, 'available', 'EV-SA-0003'),
(17, 'Tata Ace', 'Truck', 'White', 7000.00, 'available', 'BA-4-KHA-9999'),
(18, 'Mahindra Bolero Pickup', 'Truck', 'White', 8500.00, 'available', 'BA-4-KHA-8888'),
(19, 'Isuzu D-Max', 'Truck', 'Silver', 10000.00, 'unavailable', 'BA-4-KHA-7777'),
(20, 'Chevrolet Silverado', 'Van', 'Black', 12000.00, 'available', 'BA-4-KHA-6666'),
(21, 'TVS Ntroq 125', 'Scooter', 'blue', 1200.00, 'unavailable', '7986451'),
(22, 'Vespa', 'Scooter', 'White', 1000.00, 'unavailable', '9786453');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicle_id` (`vehicle_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `facility_db`
--
ALTER TABLE `facility_db`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contact_email` (`contact_email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `number_plate` (`number_plate`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `facility_db`
--
ALTER TABLE `facility_db`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
