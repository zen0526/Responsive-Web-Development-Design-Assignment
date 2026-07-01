-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 30, 2026 at 04:24 PM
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
-- Database: `apu eco_ride`
--
CREATE DATABASE IF NOT EXISTS `apu eco_ride` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `apu eco_ride`;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `rides_id` int(11) NOT NULL,
  `passengers_id` int(11) NOT NULL,
  `bookings_seats_booked` int(11) NOT NULL,
  `booking_status` varchar(50) NOT NULL,
  `bookings_payment_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`rides_id`, `passengers_id`, `bookings_seats_booked`, `booking_status`, `bookings_payment_status`) VALUES
(37, 3, 2, 'Accepted', 'Paid'),
(37, 5, 1, 'Cancelled', 'Not Paid'),
(39, 5, 2, 'Accepted', 'Not Paid'),
(39, 1, 2, 'Rejected', 'Not Paid'),
(39, 2, 1, 'Cancelled', 'Not Paid'),
(42, 5, 2, 'Accepted', 'Not Paid'),
(42, 2, 1, 'Rejected', 'Not Paid'),
(42, 1, 1, 'Rejected', 'Not Paid'),
(42, 3, 1, 'Rejected', 'Not Paid'),
(43, 5, 1, 'Cancelled', 'Not Paid'),
(43, 3, 1, 'Rejected', 'Not Paid'),
(43, 2, 1, 'Accepted', 'Not Paid'),
(43, 1, 1, 'Accepted', 'Paid'),
(43, 4, 1, 'Cancelled', 'Not Paid'),
(43, 6, 2, 'Accepted', 'Paid'),
(44, 4, 3, 'Accepted', 'Paid'),
(44, 6, 2, 'Rejected', 'Not Paid'),
(44, 3, 1, 'Accepted', 'Not Paid'),
(45, 3, 1, 'Rejected', 'Not Paid'),
(45, 4, 1, 'Rejected', 'Not Paid'),
(46, 4, 1, 'Rejected', 'Not Paid'),
(47, 4, 3, 'Accepted', 'Not Paid'),
(47, 3, 1, 'Accepted', 'Paid'),
(47, 5, 1, 'Rejected', 'Not Paid'),
(48, 3, 2, 'Accepted', 'Not Paid'),
(48, 4, 2, 'Accepted', 'Not Paid'),
(49, 4, 1, 'Accepted', 'Not Paid'),
(49, 3, 1, 'Rejected', 'Not Paid'),
(50, 4, 1, 'Accepted', 'Paid'),
(50, 3, 2, 'Rejected', 'Not Paid'),
(51, 3, 1, 'Rejected', 'Not Paid'),
(52, 4, 2, 'Accepted', 'Paid'),
(52, 1, 2, 'Accepted', 'Not Paid'),
(52, 2, 1, 'Accepted', 'Paid'),
(54, 5, 2, 'Accepted', 'Paid'),
(54, 3, 1, 'Rejected', 'Not Paid'),
(54, 2, 2, 'Rejected', 'Not Paid'),
(55, 2, 2, 'Accepted', 'Not Paid'),
(55, 5, 3, 'Accepted', 'Not Paid'),
(55, 6, 1, 'Rejected', 'Not Paid'),
(56, 2, 1, 'Accepted', 'Paid'),
(56, 5, 2, 'Accepted', 'Paid'),
(57, 3, 2, 'Rejected', 'Not Paid'),
(57, 2, 1, 'Rejected', 'Not Paid');

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `cars_id` int(11) NOT NULL,
  `cars_model` varchar(50) NOT NULL,
  `cars_color` varchar(50) NOT NULL,
  `cars_plate_number` varchar(50) NOT NULL,
  `cars_max_p` int(11) NOT NULL,
  `cars_status` varchar(50) NOT NULL,
  `drivers_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`cars_id`, `cars_model`, `cars_color`, `cars_plate_number`, `cars_max_p`, `cars_status`, `drivers_id`) VALUES
(1, 'Honda Civic', 'White', 'TDE1345', 2, 'Active', 1),
(4, 'Honda Civic', 'Black', 'VKL2004', 4, 'Active', 2),
(5, 'Toyota Vios', 'White', 'GTE1463', 5, 'Active', 5),
(6, 'Toyota Alphard', 'Red', 'PNM7007', 7, 'Active', 6),
(7, 'Proton Saga', 'Brown', 'FGH1134', 4, 'Active', 4);

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `drivers_id` int(11) NOT NULL,
  `drivers_name` varchar(50) NOT NULL,
  `drivers_email` varchar(50) NOT NULL,
  `drivers_password` varchar(50) NOT NULL,
  `drivers_phonenumber` varchar(50) NOT NULL,
  `drivers_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`drivers_id`, `drivers_name`, `drivers_email`, `drivers_password`, `drivers_phonenumber`, `drivers_status`) VALUES
(1, 'Jackson Wang', 'jacksonwang123@gmail.com', 'password123', '0123456789', 'Banned'),
(2, 'Tom Lee', 'tomlee123@gmail.com', 'password12', '123456789012345', 'Active'),
(3, 'Jack Lee', 'lohwenbin1234@gmail.com', 'jacklee123', '01234567890', 'Active'),
(4, 'Dickson Lai', 'dicksonlai123@gmail.com', 'password123', '01234567890', 'Active'),
(5, 'Anson Tan', 'ansontan@gmail.com', 'password123', '0123456781', 'Active'),
(6, 'Jason Lee', 'jasonlee12@gmail.com', 'password123', '01234567866', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `passengers`
--

CREATE TABLE `passengers` (
  `passengers_id` int(11) NOT NULL,
  `passengers_name` varchar(50) NOT NULL,
  `passengers_email` varchar(50) NOT NULL,
  `passengers_password` varchar(50) NOT NULL,
  `passengers_phonenumber` varchar(50) NOT NULL,
  `passengers_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `passengers`
--

INSERT INTO `passengers` (`passengers_id`, `passengers_name`, `passengers_email`, `passengers_password`, `passengers_phonenumber`, `passengers_status`) VALUES
(1, 'Bob Tan', 'bobtan67@gmail.com', 'password123', '0126761234', 'Active'),
(2, 'Alice Lim', 'alicelim12@gmail.com', 'password123', '0124567890', 'Active'),
(3, 'Mike', 'mike123@gmail.com', 'password123', '0124578909', 'Active'),
(4, 'Jake', 'jake@gmail.com', 'password123', '0124578900', 'Active'),
(5, 'Ken Heng', 'kenheng123@gmail.com', 'password123', '1546798097', 'Active'),
(6, 'Ali Bu', 'alibu11@gmail.com', 'password123', '01234567811', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `reviews_id` int(11) NOT NULL,
  `reviews_rating` int(11) NOT NULL,
  `reviews_comment` text NOT NULL,
  `rides_id` int(11) NOT NULL,
  `passengers_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`reviews_id`, `reviews_rating`, `reviews_comment`, `rides_id`, `passengers_id`) VALUES
(1, 1, 'Noob driver!', 37, 5),
(2, 4, 'Good', 37, 3),
(3, 4, 'The ride was great, but i forgot to pay.', 39, 5),
(4, 5, 'Super good ride!', 42, 5),
(5, 2, 'Fair...', 43, 6),
(7, 4, 'Great Ride', 47, 4),
(8, 5, 'Excellent Ride!!', 47, 3),
(9, 2, 'Meh...', 48, 3),
(10, 4, 'Good Ride...', 48, 4),
(11, 1, 'I had a poor experience!', 50, 4),
(12, 4, 'Great Ride', 55, 5),
(13, 3, 'Good Ride!', 52, 2),
(14, 5, 'Excellent Ride sir', 55, 2);

-- --------------------------------------------------------

--
-- Table structure for table `rides`
--

CREATE TABLE `rides` (
  `rides_id` int(11) NOT NULL,
  `rides_pickup_location` varchar(100) NOT NULL,
  `rides_destination` varchar(100) NOT NULL,
  `rides_date` date NOT NULL,
  `rides_time` time NOT NULL,
  `rides_available_seats` int(11) NOT NULL,
  `rides_status` varchar(50) NOT NULL,
  `rides_price_perseat` decimal(8,2) NOT NULL,
  `rides_highway_fee` decimal(8,2) NOT NULL,
  `drivers_id` int(11) NOT NULL,
  `cars_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rides`
--

INSERT INTO `rides` (`rides_id`, `rides_pickup_location`, `rides_destination`, `rides_date`, `rides_time`, `rides_available_seats`, `rides_status`, `rides_price_perseat`, `rides_highway_fee`, `drivers_id`, `cars_id`) VALUES
(37, 'IOI City Mall', 'BMC Mall', '2026-03-29', '18:25:00', 4, 'Completed', 4.00, 0.81, 5, 5),
(38, 'Monkey Canopy', 'TRX', '2026-03-30', '16:57:00', 4, 'Cancelled', 0.00, 0.00, 5, 5),
(39, 'IOI City Mall', 'BMC Mall', '2026-03-30', '00:37:00', 3, 'Completed', 6.00, 6.99, 5, 5),
(40, 'KLCC', 'KL Tower', '2026-03-30', '00:51:00', 4, 'Ongoing', 0.00, 0.00, 5, 5),
(41, 'IOI City Mall', 'BMC Mall', '2026-03-30', '03:24:00', 4, 'Ongoing', 6.00, 7.00, 5, 5),
(42, 'AH Bookstore', 'BMC Mall', '2026-03-30', '18:37:00', 5, 'Completed', 2.00, 1.50, 5, 5),
(43, 'TM Square', 'BMC Mall', '2026-03-30', '18:49:00', 4, 'Completed', 0.00, 2.00, 2, 4),
(44, 'IOI City Mall', 'AY Shop', '2026-03-30', '19:02:00', 4, 'Cancelled', 1.00, 7.52, 2, 4),
(45, '1 Utama', 'TRX', '2026-03-30', '19:23:00', 4, 'Cancelled', 2.00, 3.00, 2, 4),
(46, 'Monkey Canopy', 'TRX', '2026-03-30', '19:45:00', 4, 'Cancelled', 2.00, 1.00, 2, 4),
(47, 'Zoo Negara', 'BMC Mall', '2026-03-30', '19:52:00', 4, 'Completed', 1.00, 2.88, 2, 4),
(48, 'Canopy A', 'TRX', '2026-03-30', '20:01:00', 4, 'Completed', 1.00, 5.00, 2, 4),
(49, 'IOI Puchong', 'AT Shop', '2026-03-30', '20:02:00', 4, 'Cancelled', 6.00, 7.00, 2, 4),
(50, 'CL 2', 'Testing Site 2', '2026-03-30', '20:08:00', 4, 'Completed', 2.00, 2.00, 2, 4),
(51, 'Test A', 'BMC Mall', '2026-03-30', '20:19:00', 4, 'Cancelled', 2.00, 2.00, 2, 4),
(52, 'MC 7', 'TRX', '2026-03-30', '20:32:00', 7, 'Completed', 4.00, 2.80, 6, 6),
(53, 'KLCC', 'Penang', '2026-03-30', '20:38:00', 6, 'Cancelled', 30.00, 10.00, 6, 6),
(54, 'CC1', 'BMC Mall', '2026-03-30', '20:41:00', 3, 'Cancelled', 0.00, 0.00, 6, 6),
(55, 'CC2', 'TRX', '2026-03-30', '20:42:00', 7, 'Completed', 0.00, 3.35, 6, 6),
(56, 'C67', 'YH Shop', '2026-03-30', '20:49:00', 4, 'Completed', 1.00, 2.31, 4, 7),
(57, 'C99', 'BMC Mall', '2026-03-30', '21:00:00', 3, 'Cancelled', 0.00, 0.00, 5, 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD KEY `rides_id` (`rides_id`),
  ADD KEY `passengers_id` (`passengers_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`cars_id`),
  ADD UNIQUE KEY `drivers_id` (`drivers_id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`drivers_id`);

--
-- Indexes for table `passengers`
--
ALTER TABLE `passengers`
  ADD PRIMARY KEY (`passengers_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`reviews_id`),
  ADD KEY `rides_id` (`rides_id`) USING BTREE,
  ADD KEY `passengers_id` (`passengers_id`) USING BTREE;

--
-- Indexes for table `rides`
--
ALTER TABLE `rides`
  ADD PRIMARY KEY (`rides_id`),
  ADD KEY `drivers_id` (`drivers_id`) USING BTREE,
  ADD KEY `cars_id` (`cars_id`) USING BTREE;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `cars_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `drivers_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `passengers`
--
ALTER TABLE `passengers`
  MODIFY `passengers_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `reviews_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `rides`
--
ALTER TABLE `rides`
  MODIFY `rides_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `passengers_id` FOREIGN KEY (`passengers_id`) REFERENCES `passengers` (`passengers_id`),
  ADD CONSTRAINT `rides_id` FOREIGN KEY (`rides_id`) REFERENCES `rides` (`rides_id`);

--
-- Constraints for table `cars`
--
ALTER TABLE `cars`
  ADD CONSTRAINT `drivers_id` FOREIGN KEY (`drivers_id`) REFERENCES `drivers` (`drivers_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`rides_id`) REFERENCES `rides` (`rides_id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`passengers_id`) REFERENCES `passengers` (`passengers_id`);

--
-- Constraints for table `rides`
--
ALTER TABLE `rides`
  ADD CONSTRAINT `cars_id` FOREIGN KEY (`cars_id`) REFERENCES `cars` (`cars_id`),
  ADD CONSTRAINT `drivers-id` FOREIGN KEY (`drivers_id`) REFERENCES `drivers` (`drivers_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
