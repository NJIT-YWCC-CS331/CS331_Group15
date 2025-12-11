-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2025 at 05:48 AM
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
-- Database: `termproject`
--
CREATE DATABASE IF NOT EXISTS `termproject` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `termproject`;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `Admin_ID` int(11) NOT NULL,
  `Username` varchar(50) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT IGNORE INTO `admin` (`Admin_ID`, `Username`, `Password`) VALUES
(1, 'manager', '$2y$10$nI8GzHOtbsAHyYUYftsceeFQK5zJBNhhsES1gEGd3tW/wmTTIWTj2');

-- --------------------------------------------------------

--
-- Table structure for table `aircraft`
--

CREATE TABLE `aircraft` (
  `Aircraft_ID` int(11) NOT NULL,
  `Model` varchar(50) DEFAULT NULL,
  `Manufacturer` varchar(50) DEFAULT NULL,
  `Capacity` int(11) DEFAULT NULL,
  `Airline_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aircraft`
--

INSERT IGNORE INTO `aircraft` (`Aircraft_ID`, `Model`, `Manufacturer`, `Capacity`, `Airline_ID`) VALUES
(1, 'Boeing 747', 'Boeing', 400, 101),
(2, 'Airbus A320', 'Airbus', 150, 102),
(3, 'Airbus A350', 'Airbus', 300, 103),
(4, 'Boeing 747', 'Boeing', 400, 104),
(5, 'Airbus A321', 'Airbus', 170, 105);

-- --------------------------------------------------------

--
-- Table structure for table `airline`
--

CREATE TABLE `airline` (
  `Airline_ID` int(11) NOT NULL,
  `Name` varchar(100) DEFAULT NULL,
  `Country` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `airline`
--

INSERT IGNORE INTO `airline` (`Airline_ID`, `Name`, `Country`) VALUES
(101, 'Delta Airlines', 'USA'),
(102, 'British Airways', 'UK'),
(103, 'Qatar Airways', 'Qatar'),
(104, 'Lufthansa', 'Germany'),
(105, 'Air India', 'India');

-- --------------------------------------------------------

--
-- Table structure for table `airport`
--

CREATE TABLE `airport` (
  `Airport_ID` int(11) NOT NULL,
  `Airport_Code` varchar(10) DEFAULT NULL,
  `City` varchar(50) DEFAULT NULL,
  `Country` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `airport`
--

INSERT IGNORE INTO `airport` (`Airport_ID`, `Airport_Code`, `City`, `Country`) VALUES
(1, 'JFK', 'New York', 'USA'),
(2, 'LHR', 'London', 'UK'),
(3, 'LAX', 'Los Angeles', 'USA'),
(4, 'DOH', 'Doha', 'Qatar'),
(5, 'FRA', 'Frankfurt', 'Germany'),
(6, 'DEL', 'Delhi', 'India');

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `Employee_ID` int(11) NOT NULL,
  `Name` varchar(100) DEFAULT NULL,
  `Position` varchar(50) DEFAULT NULL,
  `Salary` decimal(10,2) DEFAULT NULL,
  `Airline_ID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT IGNORE INTO `employee` (`Employee_ID`, `Name`, `Position`, `Salary`, `Airline_ID`) VALUES
(501, 'James Wu', 'Pilot', 150000.00, 101),
(502, 'Sara Lee', 'Flight Attendant', 60000.00, 101),
(503, 'Michael Tan', 'Pilot', 155000.00, 102),
(504, 'Emily Tran', 'Flight Attendant', 58000.00, 103),
(505, 'Raj Patel', 'Engineer', 70000.00, 105);

-- --------------------------------------------------------

--
-- Table structure for table `flight`
--

CREATE TABLE `flight` (
  `Flight_ID` int(11) NOT NULL,
  `Flight_Number` varchar(20) DEFAULT NULL,
  `Airline_ID` int(11) DEFAULT NULL,
  `Aircraft_ID` int(11) DEFAULT NULL,
  `Departure_Airport` int(11) DEFAULT NULL,
  `Arrival_Airport` int(11) DEFAULT NULL,
  `Departure_Time` datetime DEFAULT NULL,
  `Arrival_Time` datetime DEFAULT NULL,
  `Duration_Minutes` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flight`
--

INSERT IGNORE INTO `flight` (`Flight_ID`, `Flight_Number`, `Airline_ID`, `Aircraft_ID`, `Departure_Airport`, `Arrival_Airport`, `Departure_Time`, `Arrival_Time`, `Duration_Minutes`) VALUES
(1001, 'DL100', 101, 1, 1, 2, '2025-12-01 08:00:00', '2025-12-01 20:00:00', 420),
(1002, 'BA200', 102, 2, 3, 1, '2025-12-02 09:00:00', '2025-12-02 15:00:00', 300),
(1003, 'QA333', 103, 3, 4, 5, '2025-12-05 10:00:00', '2025-12-05 16:00:00', 360),
(1004, 'LH555', 104, 4, 5, 4, '2025-12-06 12:00:00', '2025-12-06 18:00:00', 360),
(1005, 'AI777', 105, 5, 6, 1, '2025-12-10 05:00:00', '2025-12-10 19:00:00', 840);

-- --------------------------------------------------------

--
-- Table structure for table `flight_staff`
--

CREATE TABLE `flight_staff` (
  `FlightStaff_ID` int(11) NOT NULL,
  `Flight_ID` int(11) DEFAULT NULL,
  `Employee_ID` int(11) DEFAULT NULL,
  `Role_On_Flight` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flight_staff`
--

INSERT IGNORE INTO `flight_staff` (`FlightStaff_ID`, `Flight_ID`, `Employee_ID`, `Role_On_Flight`) VALUES
(1, 1001, 501, 'Pilot'),
(2, 1001, 502, 'Head Attendant'),
(3, 1002, 503, 'Pilot'),
(4, 1001, 501, 'Pilot'),
(5, 1001, 502, 'Head Attendant'),
(6, 1002, 503, 'Pilot'),
(7, 1001, 501, 'Pilot'),
(8, 1001, 502, 'Head Attendant'),
(9, 1002, 503, 'Pilot');

-- --------------------------------------------------------

--
-- Table structure for table `passenger`
--

CREATE TABLE `passenger` (
  `Passenger_ID` int(11) NOT NULL,
  `Full_Name` varchar(100) DEFAULT NULL,
  `Email` varchar(100) DEFAULT NULL,
  `Date_of_Birth` date DEFAULT NULL,
  `Nationality` varchar(50) DEFAULT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `passenger`
--

INSERT IGNORE INTO `passenger` (`Passenger_ID`, `Full_Name`, `Email`, `Date_of_Birth`, `Nationality`, `Phone`, `Password`) VALUES
(1, 'John Doe', 'john@example.com', '2000-01-01', 'Canadian', '2224446666', '$2y$10$fmkljvh2d/6HTrVFfGnMwOQedXx1qfJxuwV8XX7Lpgf1mtkaSYA9y'),
(2, 'Jane Doe', 'jane@example.com', '1980-02-02', 'American', '1113335555', '$2y$10$XUcxV987rc8y5rYAebkRVuGTPzL0DzpMHiqR4yY8wLTsRjJ31krF6');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `Payment_ID` int(11) NOT NULL,
  `Ticket_ID` int(11) DEFAULT NULL,
  `Payment_Date` date DEFAULT NULL,
  `Method` varchar(20) DEFAULT NULL,
  `Amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT IGNORE INTO `payment` (`Payment_ID`, `Ticket_ID`, `Payment_Date`, `Method`, `Amount`) VALUES
(1, 1, '2025-12-11', 'Credit Card', 150.00),
(2, 2, '2025-12-11', 'Credit Card', 150.00),
(3, 3, '2025-12-11', 'Credit Card', 150.00);

-- --------------------------------------------------------

--
-- Table structure for table `ticket`
--

CREATE TABLE `ticket` (
  `Ticket_ID` int(11) NOT NULL,
  `Passenger_ID` int(11) DEFAULT NULL,
  `Flight_ID` int(11) DEFAULT NULL,
  `Booking_Date` date DEFAULT NULL,
  `Travel_Class` varchar(20) DEFAULT NULL,
  `Seat_Number` varchar(10) DEFAULT NULL,
  `Status` varchar(20) DEFAULT 'Confirmed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticket`
--

INSERT IGNORE INTO `ticket` (`Ticket_ID`, `Passenger_ID`, `Flight_ID`, `Booking_Date`, `Travel_Class`, `Seat_Number`, `Status`) VALUES
(1, 1, 1001, '2025-12-11', 'Economy', '14B', 'Cancelled'),
(2, 1, 1005, '2025-12-11', 'Economy', '12A', 'Confirmed'),
(3, 2, 1002, '2025-12-11', 'Economy', '12A', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_change`
--

CREATE TABLE `ticket_change` (
  `Change_ID` int(11) NOT NULL,
  `Ticket_ID` int(11) DEFAULT NULL,
  `Change_Date` date DEFAULT NULL,
  `Change_Type` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticket_change`
--

INSERT IGNORE INTO `ticket_change` (`Change_ID`, `Ticket_ID`, `Change_Date`, `Change_Type`) VALUES
(1, 1, '2025-12-11', 'Seat Change (14B)'),
(2, 1, '2025-12-11', 'Cancellation');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`Admin_ID`),
  ADD UNIQUE KEY `Username` (`Username`);

--
-- Indexes for table `aircraft`
--
ALTER TABLE `aircraft`
  ADD PRIMARY KEY (`Aircraft_ID`),
  ADD KEY `Airline_ID` (`Airline_ID`);

--
-- Indexes for table `airline`
--
ALTER TABLE `airline`
  ADD PRIMARY KEY (`Airline_ID`);

--
-- Indexes for table `airport`
--
ALTER TABLE `airport`
  ADD PRIMARY KEY (`Airport_ID`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`Employee_ID`),
  ADD KEY `Airline_ID` (`Airline_ID`);

--
-- Indexes for table `flight`
--
ALTER TABLE `flight`
  ADD PRIMARY KEY (`Flight_ID`),
  ADD KEY `Airline_ID` (`Airline_ID`),
  ADD KEY `Aircraft_ID` (`Aircraft_ID`),
  ADD KEY `Departure_Airport` (`Departure_Airport`),
  ADD KEY `Arrival_Airport` (`Arrival_Airport`);

--
-- Indexes for table `flight_staff`
--
ALTER TABLE `flight_staff`
  ADD PRIMARY KEY (`FlightStaff_ID`),
  ADD KEY `Flight_ID` (`Flight_ID`),
  ADD KEY `Employee_ID` (`Employee_ID`);

--
-- Indexes for table `passenger`
--
ALTER TABLE `passenger`
  ADD PRIMARY KEY (`Passenger_ID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`Payment_ID`),
  ADD KEY `Ticket_ID` (`Ticket_ID`);

--
-- Indexes for table `ticket`
--
ALTER TABLE `ticket`
  ADD PRIMARY KEY (`Ticket_ID`),
  ADD KEY `Passenger_ID` (`Passenger_ID`),
  ADD KEY `Flight_ID` (`Flight_ID`);

--
-- Indexes for table `ticket_change`
--
ALTER TABLE `ticket_change`
  ADD PRIMARY KEY (`Change_ID`),
  ADD KEY `Ticket_ID` (`Ticket_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `Admin_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `flight_staff`
--
ALTER TABLE `flight_staff`
  MODIFY `FlightStaff_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `passenger`
--
ALTER TABLE `passenger`
  MODIFY `Passenger_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `Payment_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ticket`
--
ALTER TABLE `ticket`
  MODIFY `Ticket_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ticket_change`
--
ALTER TABLE `ticket_change`
  MODIFY `Change_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aircraft`
--
ALTER TABLE `aircraft`
  ADD CONSTRAINT `aircraft_ibfk_1` FOREIGN KEY (`Airline_ID`) REFERENCES `airline` (`Airline_ID`);

--
-- Constraints for table `employee`
--
ALTER TABLE `employee`
  ADD CONSTRAINT `employee_ibfk_1` FOREIGN KEY (`Airline_ID`) REFERENCES `airline` (`Airline_ID`);

--
-- Constraints for table `flight`
--
ALTER TABLE `flight`
  ADD CONSTRAINT `flight_ibfk_1` FOREIGN KEY (`Airline_ID`) REFERENCES `airline` (`Airline_ID`),
  ADD CONSTRAINT `flight_ibfk_2` FOREIGN KEY (`Aircraft_ID`) REFERENCES `aircraft` (`Aircraft_ID`),
  ADD CONSTRAINT `flight_ibfk_3` FOREIGN KEY (`Departure_Airport`) REFERENCES `airport` (`Airport_ID`),
  ADD CONSTRAINT `flight_ibfk_4` FOREIGN KEY (`Arrival_Airport`) REFERENCES `airport` (`Airport_ID`);

--
-- Constraints for table `flight_staff`
--
ALTER TABLE `flight_staff`
  ADD CONSTRAINT `flight_staff_ibfk_1` FOREIGN KEY (`Flight_ID`) REFERENCES `flight` (`Flight_ID`),
  ADD CONSTRAINT `flight_staff_ibfk_2` FOREIGN KEY (`Employee_ID`) REFERENCES `employee` (`Employee_ID`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`Ticket_ID`) REFERENCES `ticket` (`Ticket_ID`);

--
-- Constraints for table `ticket`
--
ALTER TABLE `ticket`
  ADD CONSTRAINT `ticket_ibfk_1` FOREIGN KEY (`Passenger_ID`) REFERENCES `passenger` (`Passenger_ID`),
  ADD CONSTRAINT `ticket_ibfk_2` FOREIGN KEY (`Flight_ID`) REFERENCES `flight` (`Flight_ID`);

--
-- Constraints for table `ticket_change`
--
ALTER TABLE `ticket_change`
  ADD CONSTRAINT `ticket_change_ibfk_1` FOREIGN KEY (`Ticket_ID`) REFERENCES `ticket` (`Ticket_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
