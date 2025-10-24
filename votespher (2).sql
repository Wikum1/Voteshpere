-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 07, 2024 at 04:44 PM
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
-- Database: `votespher`
--

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `dob` date NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`id`, `name`, `dob`, `email`, `contact`, `description`) VALUES
(8, 'Mihan Maneth', '2222-05-21', 'mihanmaneth2019@gmail.com', '555', '111111'),
(10, 'hai', '2024-10-25', 'freelyricshub@gmail.com', '0719707610', 'sas'),
(11, 'k.a.kavidu malshan kulathunga', '2024-10-19', 'freelyricshub@gmail.com', '0719707610', 'jkj'),
(12, 'DfD', '2024-10-25', 'freelyricshub@gmail.com', '0719707610', 'Df');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `first_name`, `last_name`, `email`, `phone_number`, `password`) VALUES
(2, 'dulhara', 'manawadu', 'dulhara@gmail.com', '0719707610', '$2y$10$CH08oWGemjUY4aP6VUlH6uTaKKShBDGxw1AskrS3Po1IrZ843xA1W'),
(3, 'k.a.kavidu', 'malshan kulathunga', 'admin@slbhhikkaduwa.com', '0719707610', '$2y$10$KkVod7kud4tKNH8C7PT7rOQzfkz3El9mrLRVKzYl9qMM5N8nrg6Y6'),
(4, 'k.a.kavidu', 'malshan kulathunga', 'admin@gmail.com', '0719707610', '$2y$10$R0LiFdFg8y1RIDztQmXGPuBSLz2Xy.opHYYrps7go7/Y5BnNPLdJ.'),
(5, 'hello', 'malshan kulathunga', 'hello@gmail.com', '0719707610', '$2y$10$K6yDO5cXEQ567expVnTlBePFBZ3DfLMfhW.6isHNVqL8zvq9vG1DW');

-- --------------------------------------------------------

--
-- Table structure for table `elections`
--

CREATE TABLE `elections` (
  `id` int(11) NOT NULL,
  `ballot_type` varchar(255) NOT NULL,
  `candidates` varchar(255) NOT NULL,
  `election_date` date NOT NULL,
  `duration` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `elections`
--

INSERT INTO `elections` (`id`, `ballot_type`, `candidates`, `election_date`, `duration`, `created_at`) VALUES
(1, 'singlechoice', 'candidate1', '2024-10-26', '1', '2024-10-07 15:42:31');

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `name`, `email`, `subject`, `message`) VALUES
(66, 'Mihan Maneth', 'eeeee@gmail.com', 'jiu', 'cccccccccc'),
(67, 'k.a.kavidu malshan k', 'freelyricshub@gmail.com', 'hello', 'kjkjhk'),
(68, 'k.a.kavidu malshan k', 'freelyricshub@gmail.com', 'we', 'hhj');

-- --------------------------------------------------------

--
-- Table structure for table `usersinfo`
--

CREATE TABLE `usersinfo` (
  `ID` int(11) NOT NULL,
  `username` varchar(250) NOT NULL,
  `email` varchar(250) NOT NULL,
  `voterid` varchar(250) NOT NULL,
  `password` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `voterlist`
--

CREATE TABLE `voterlist` (
  `ID` int(10) UNSIGNED NOT NULL,
  `votername` varchar(255) NOT NULL,
  `voteremail` varchar(255) NOT NULL,
  `registertime` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `voterlist`
--

INSERT INTO `voterlist` (`ID`, `votername`, `voteremail`, `registertime`) VALUES
(0, 'gg', 'ff@example.com', '2024-10-07 10:05:35');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `best_male_solo` varchar(255) NOT NULL,
  `best_female_solo` varchar(255) NOT NULL,
  `best_live_performance` varchar(255) NOT NULL,
  `fav_vocal_performance` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`id`, `name`, `email`, `description`, `best_male_solo`, `best_female_solo`, `best_live_performance`, `fav_vocal_performance`, `created_at`) VALUES
(11, 'wikum', 'mihanmaneth2019@gmail.com', 'dfr', 'singer2', 'singer2', 'performance4', 'vocal3', '2024-10-06 17:42:44'),
(12, 'Mihan Maneth', 'mihanmaneth2019@gmail.com', 'sssssss', 'singer2', 'singer2', 'performance3', 'vocal4', '2024-10-06 17:48:48'),
(13, 'k.a.kavidu malshan kulathunga', 'freelyricshub@gmail.com', '', 'singer1', 'singer1', 'performance2', 'vocal1', '2024-10-07 03:55:11');

-- --------------------------------------------------------

--
-- Table structure for table `votinghistory`
--

CREATE TABLE `votinghistory` (
  `ID` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `electiontype` varchar(100) NOT NULL,
  `votingdate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `votingprogress`
--

CREATE TABLE `votingprogress` (
  `ID` int(11) NOT NULL,
  `votingtype` varchar(50) NOT NULL,
  `statusBallot` enum('ongoing','scheduled','finalized') NOT NULL,
  `startdate` date NOT NULL,
  `enddate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `elections`
--
ALTER TABLE `elections`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usersinfo`
--
ALTER TABLE `usersinfo`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `votinghistory`
--
ALTER TABLE `votinghistory`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `votingprogress`
--
ALTER TABLE `votingprogress`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `elections`
--
ALTER TABLE `elections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `usersinfo`
--
ALTER TABLE `usersinfo`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `votinghistory`
--
ALTER TABLE `votinghistory`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `votingprogress`
--
ALTER TABLE `votingprogress`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
