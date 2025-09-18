-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2024 at 06:58 PM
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
-- Database: `space_org`
--

-- --------------------------------------------------------

--
-- Table structure for table `astronauts`
--

CREATE TABLE `astronauts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `mission_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `astronauts`
--

INSERT INTO `astronauts` (`id`, `name`, `nationality`, `mission_id`) VALUES
(1, 'Neil Armstrong', 'American', 1),
(2, 'Buzz Aldrin', 'American', 1),
(3, 'Valentina Tereshkova', 'Russian', 4),
(4, 'Kalpana Chawla', 'Indian-American', 3),
(5, 'Peggy Whitson', 'American', 6),
(6, 'Yuri Gagarin', 'Russian', 4),
(7, 'Sunita Williams', 'Indian-American', 6),
(8, 'Chris Hadfield', 'Canadian', 2),
(9, 'Luca Parmitano', 'Italian', 2),
(10, 'Akihiko Hoshide', 'Japanese', 5),
(11, 'Rakesh Sharma', 'Indian', 3),
(12, 'Ravi Shankar', 'Indian', 3),
(13, 'Samantha Fernandes', 'Indian', 3);

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `message`) VALUES
(1, 'John Doe', 'john@example.com', 'Hello, I love space missions!'),
(2, 'Alice Smith', 'alice@example.com', 'I have a question about space centers.');

-- --------------------------------------------------------

--
-- Table structure for table `missions`
--

CREATE TABLE `missions` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `space_center_id` int(11) DEFAULT NULL,
  `launch_date` date DEFAULT NULL,
  `img_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `missions`
--

INSERT INTO `missions` (`id`, `name`, `description`, `status`, `space_center_id`, `launch_date`, `img_url`) VALUES
(1, 'Apollo 11', 'First human moon landing mission', 'Completed', 1, '1969-07-16', 'apollo1.jpeg'),
(2, 'Mars Express', 'Mars exploration mission', 'Active', 2, '2003-06-02', 'mrsexp.jpeg'),
(3, 'Chandrayaan-2', 'Lunar exploration mission', 'Completed', 3, '2019-07-22', 'chnd2.jpeg'),
(4, 'Soyuz MS-10', 'Crewed mission to ISS', 'Completed', 4, '2018-10-11', NULL),
(5, 'Hayabusa2', 'Asteroid exploration mission', 'Completed', 5, '2014-12-03', NULL),
(6, 'Crew Dragon Demo-2', 'First crewed mission by SpaceX', 'Completed', 6, '2020-05-30', NULL),
(7, 'New Shepard', 'Suborbital crewed missions', 'Active', 7, '2021-07-20', NULL),
(8, 'Tianwen-1', 'Mars mission by China', 'Active', 8, '2020-07-23', NULL),
(9, 'Ariane 5 Flight VA256', 'Commercial satellite deployment', 'Completed', 9, '2021-04-22', NULL),
(10, 'Electron STP-27RD', 'Rocket Lab orbital mission', 'Completed', 10, '2021-01-20', NULL),
(11, 'Mangalyaan', 'Mars Orbiter Mission by ISRO', 'Completed', 3, '2013-11-05', NULL),
(12, 'Chandrayaan-3', 'Lunar exploration mission', 'Active', 3, '2023-08-14', NULL),
(13, 'PSLV-C37', 'Record-breaking launch of 104 satellites', 'Completed', 11, '2017-02-15', NULL),
(14, 'Aditya-L1', 'Solar exploration mission by ISRO', 'Active', 11, '2023-09-02', NULL),
(15, 'Gaganyaan', 'Crewed mission to low Earth orbit', 'Planned', 3, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `satellites`
--

CREATE TABLE `satellites` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `launch_date` date DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL,
  `mission_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `satellites`
--

INSERT INTO `satellites` (`id`, `name`, `launch_date`, `status`, `mission_id`) VALUES
(1, 'Sputnik 1', '1957-10-04', 'Inactive', 4),
(2, 'Mars Orbiter Mission', '2013-11-05', 'Inactive', 3),
(3, 'Hubble Space Telescope', '1990-04-24', 'Active', 1),
(4, 'Mars Express Orbiter', '2003-06-02', 'Active', 2),
(5, 'Chandrayaan-2 Orbiter', '2019-07-22', 'Active', 3),
(6, 'New Horizons', '2006-01-19', 'Active', 1),
(7, 'TIROS-1', '1960-04-01', 'Inactive', 4),
(8, 'Starlink-20', '2021-03-11', 'Active', 6),
(9, 'TESS', '2018-04-18', 'Active', 1),
(10, 'Sentinel-6', '2020-11-21', 'Active', 2),
(11, 'INSAT-3DR', '2016-09-08', 'Active', 3),
(12, 'GSAT-29', '2018-11-14', 'Active', 11),
(13, 'Chandrayaan-3 Rover', '2023-07-14', 'Active', 3),
(14, 'Cartosat-2', '2017-02-15', 'Active', 11),
(15, 'Aditya-L1 Probe', '2023-09-02', 'Active', 11);

-- --------------------------------------------------------

--
-- Table structure for table `space_centers`
--

CREATE TABLE `space_centers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `established` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `space_centers`
--

INSERT INTO `space_centers` (`id`, `name`, `location`, `established`) VALUES
(1, 'NASA Johnson Space Center', 'Houston, USA', '1961-11-01'),
(2, 'European Space Operations Centre', 'Darmstadt, Germany', '1967-09-01'),
(3, 'Indian Space Research Organisation', 'Bengaluru, India', '1969-08-15'),
(4, 'Roscosmos', 'Moscow, Russia', '1992-02-25'),
(5, 'JAXA Tsukuba Space Center', 'Tsukuba, Japan', '1972-10-01'),
(6, 'SpaceX Launch Site', 'Hawthorne, USA', '2002-03-14'),
(7, 'Blue Origin', 'Kent, USA', '2000-09-08'),
(8, 'CNSA Beijing Space Center', 'Beijing, China', '1993-09-21'),
(9, 'ESA Guiana Space Centre', 'Kourou, French Guiana', '1968-03-01'),
(10, 'Rocket Lab Launch Complex 1', 'Mahia Peninsula, New Zealand', '2017-05-25'),
(11, 'ISRO Sriharikota Spaceport', 'Sriharikota, India', '1971-10-09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, '23BME022', '12'),
(2, '23BCS173', '123'),
(3, '23BCS175', '1234'),
(4, '23BCS242', '12345');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `astronauts`
--
ALTER TABLE `astronauts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mission_id` (`mission_id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `missions`
--
ALTER TABLE `missions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `space_center_id` (`space_center_id`);

--
-- Indexes for table `satellites`
--
ALTER TABLE `satellites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mission_id` (`mission_id`);

--
-- Indexes for table `space_centers`
--
ALTER TABLE `space_centers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `astronauts`
--
ALTER TABLE `astronauts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `missions`
--
ALTER TABLE `missions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `satellites`
--
ALTER TABLE `satellites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `space_centers`
--
ALTER TABLE `space_centers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `astronauts`
--
ALTER TABLE `astronauts`
  ADD CONSTRAINT `astronauts_ibfk_1` FOREIGN KEY (`mission_id`) REFERENCES `missions` (`id`);

--
-- Constraints for table `missions`
--
ALTER TABLE `missions`
  ADD CONSTRAINT `missions_ibfk_1` FOREIGN KEY (`space_center_id`) REFERENCES `space_centers` (`id`);

--
-- Constraints for table `satellites`
--
ALTER TABLE `satellites`
  ADD CONSTRAINT `satellites_ibfk_1` FOREIGN KEY (`mission_id`) REFERENCES `missions` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
