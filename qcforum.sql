-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2025 at 07:23 PM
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
-- Database: `qcforum`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `sent_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `sender_id`, `admin_id`, `subject`, `message`, `sent_date`, `is_read`) VALUES
(1, 2, 1, 'awa', 'wa', '2025-11-30 15:06:22', 1),
(2, 2, 1, 'Math', 'Hi', '2025-11-30 15:06:38', 1),
(3, 8, 7, 'Math', 'hello', '2025-12-01 06:52:08', 0),
(4, 8, 7, 'Math', 'Can you help me with this problem?', '2025-12-01 06:52:23', 0),
(5, 8, 7, 'Math', 'What is 1 + 1 =?', '2025-12-01 06:52:36', 1),
(6, 8, 7, 'Math', 'Hellooooooooooooooo?', '2025-12-01 06:53:51', 0),
(7, 7, 2, 'Math', 'Hello, may you assist me with this problem, please?', '2025-12-01 10:41:20', 0),
(8, 9, 7, 'Math', 'Hello, may you assist me with this problem, please?', '2025-12-01 10:43:53', 0);

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `questid` int(11) NOT NULL,
  `mestext` varchar(255) NOT NULL,
  `mesdate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `userid`, `questid`, `mestext`, `mesdate`) VALUES
(3, 1, 1, 'Hello, i know about this problem, i can help you solve it!', '2025-11-30 00:00:00'),
(4, 2, 1, 'Thank you for helping me out!', '2025-11-30 00:00:00'),
(5, 2, 1, 'Thank you for helping me out!', '2025-11-30 16:11:10'),
(6, 2, 1, 'Heellloooo', '2025-11-30 16:41:02');

-- --------------------------------------------------------

--
-- Table structure for table `message_vote`
--

CREATE TABLE `message_vote` (
  `id` int(11) NOT NULL,
  `message_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vote_type` tinyint(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `message_vote`
--

INSERT INTO `message_vote` (`id`, `message_id`, `user_id`, `vote_type`) VALUES
(4, 5, 2, 0),
(10, 4, 2, 0),
(13, 6, 2, 0),
(16, 5, 2, -1);

-- --------------------------------------------------------

--
-- Table structure for table `module`
--

CREATE TABLE `module` (
  `id` int(11) NOT NULL,
  `moduleName` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `module`
--

INSERT INTO `module` (`id`, `moduleName`) VALUES
(1, 'Web Programming'),
(2, 'Math'),
(3, 'Project Management'),
(4, 'UX/UI'),
(5, 'App Development');

-- --------------------------------------------------------

--
-- Table structure for table `question`
--

CREATE TABLE `question` (
  `questionid` int(11) NOT NULL,
  `questiontext` varchar(255) NOT NULL,
  `questiondate` date NOT NULL,
  `image` varchar(255) NOT NULL,
  `userid` int(11) NOT NULL,
  `moduleid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question`
--

INSERT INTO `question` (`questionid`, `questiontext`, `questiondate`, `image`, `userid`, `moduleid`) VALUES
(1, 'How can I visualize complex mathematical concepts better?', '2025-11-02', 'math.jpg', 1, 2),
(2, 'What’s the difference between front-end and back-end development?', '2025-11-01', 'wp.jpg', 3, 1),
(3, 'What’s the difference between UX and UI?', '2025-11-30', 'uxui.jpg', 3, 4),
(4, 'What are the main roles in a project management team?', '2025-11-30', 'pm.jpg', 5, 3);

-- --------------------------------------------------------

--
-- Table structure for table `question_vote`
--

CREATE TABLE `question_vote` (
  `id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `vote_type` tinyint(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question_vote`
--

INSERT INTO `question_vote` (`id`, `question_id`, `user_id`, `vote_type`) VALUES
(1, 1, 2, -1),
(2, 2, 2, 1),
(3, 2, 1, 1),
(4, 4, 1, -1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `userid` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `admin_check` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`userid`, `name`, `email`, `password`, `admin_check`) VALUES
(1, 'Nguyen Khanh Chi', 'nkchi@gmail.com', '', 1),
(2, 'David Nguyen', 'David02@gmail.com', '', 1),
(3, 'Pham Hong Thai', 'pmt205@gmail.com', '', 0),
(5, 'Lee Chau Vinx', 'leevinx@234gmail.com', '', 0),
(6, 'Cheese Nguyen', 'nguyencheese@gmail.com', '$2y$10$8Tp32xKFoseaBd3g/TgDfuMhxgU5wXcf8XNFI2UcKgayTwstAu.zi', 1),
(7, 'Nguyen Khanh Chi', 'nguyenkhanhchi0111@gmail.com', '$2y$10$0ocmcFHMQ87xRPbLSUI.O.dQNVJUKCo.S5FIaQLrQjmNMeqxxzCPO', 1),
(8, 'John Smith', 'john.smith@test.com', '$2y$10$bKEIWZLCfRzkNPmmlmnmlOtWuiOrxvN5YHgJ6hmfhWuNHg/06sSTS', 0),
(9, 'Nguyen Tuan Anh', 'abc@gmail.com', '$2y$10$5.2OSzI1h3xq4nHNCp1i3eBur8xHHIcjSD0/PtLXTvBOQWVlrzJFK', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userid` (`userid`),
  ADD KEY `questid` (`questid`);

--
-- Indexes for table `message_vote`
--
ALTER TABLE `message_vote`
  ADD PRIMARY KEY (`id`),
  ADD KEY `message_id` (`message_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `module`
--
ALTER TABLE `module`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`questionid`),
  ADD KEY `userid` (`userid`),
  ADD KEY `moduleid` (`moduleid`);

--
-- Indexes for table `question_vote`
--
ALTER TABLE `question_vote`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`userid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `message_vote`
--
ALTER TABLE `message_vote`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `module`
--
ALTER TABLE `module`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `question`
--
ALTER TABLE `question`
  MODIFY `questionid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `question_vote`
--
ALTER TABLE `question_vote`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `userid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `user` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `contact_messages_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `user` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `message`
--
ALTER TABLE `message`
  ADD CONSTRAINT `message_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `user` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `message_ibfk_2` FOREIGN KEY (`questid`) REFERENCES `question` (`questionid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `message_vote`
--
ALTER TABLE `message_vote`
  ADD CONSTRAINT `message_vote_ibfk_1` FOREIGN KEY (`message_id`) REFERENCES `message` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `message_vote_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `question`
--
ALTER TABLE `question`
  ADD CONSTRAINT `question_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `user` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `question_ibfk_2` FOREIGN KEY (`moduleid`) REFERENCES `module` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `question_vote`
--
ALTER TABLE `question_vote`
  ADD CONSTRAINT `question_vote_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `question` (`questionid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `question_vote_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`userid`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
