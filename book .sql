-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2026 at 02:58 PM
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
-- Database: `book`
--

-- --------------------------------------------------------

--
-- Table structure for table `bk`
--

CREATE TABLE `bk` (
  `id` int(250) NOT NULL,
  `book_name` varchar(150) NOT NULL,
  `catagory` varchar(200) NOT NULL,
  `description` varchar(350) NOT NULL,
  `image` varchar(50) NOT NULL,
  `author` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bk`
--

INSERT INTO `bk` (`id`, `book_name`, `catagory`, `description`, `image`, `author`) VALUES
(1, 'Data communiaction', 'engineering', 'bvk.hlkjk', '1777027486_book1.png', ''),
(3, 'construction', 'engineering', 'fvuygtyik', '1777110947_pic5.png', ''),
(4, 'construction', 'engineering', 'dfhfg', '1777113130_book3.png', ''),
(5, 'Data communiaction', 'engineering', 'yjfjugk', '1777114774_pic1.png', ''),
(7, 'Data communiaction', 'engineering', 'ffjghyouou', '1777204727_pic3.png', ''),
(8, 'construction', 'engineering', 'fyuguhij', '1777205396_pic4.png', ''),
(9, 'construction', 'engineering', 'hj,hjl', '1777205792_banner.png', ''),
(11, 'cercuit', 'engineering', 'tydtyfjgkhyoiuo', '1777368961_book3.png', ''),
(12, 'cercuit', 'engineering', 'tydtyfjgkhyoiuo', '1777369772_book3.png', ''),
(13, 'cercuit', 'engineering', 'yuuihuol', '1777378560_pic3.png', ''),
(16, 'construction', 'engineering', 'fyujgk', '1777740587_pic3.png', 'Humayon ahmed'),
(17, 'construction', 'engineering', 'fyujgk', '1777740668_pic3.png', 'Humayon ahmed'),
(18, 'construction', '', '', '1777744447_book3.png', ''),
(19, 'construction', '', '', '1777744473_book3.png', 'Humayon ahmed'),
(20, 'construction', 'engineering', 'yuyi', '1777781916_pic3.png', 'h'),
(21, 'cercuit', 'engineering', 'fyugkyii', '1777787303_pic1.png', 'h'),
(22, 'cercuit', 'engineering', 'fyugkyii', '1777787400_pic1.png', 'h'),
(24, 'data structure', 'engineering', 'tyftu', '1777808235_book1.png', 'h'),
(25, 'construction', 'engineering', 'ytfuhyijulo', '1777809019_book2.png', 'kazi nazrul islam'),
(26, 'water resourses', 'engineering', 'ytfuhyijulo', '1777809216_pic5.png', 'kazi nazrul islam'),
(27, 'fabrics', 'engineering', 'hyjgkuhl', '1777810794_pic6.png', 'kazi nazrul islam'),
(28, 'construction', '', 'iuyuhio', '1777822073_book1.png', 'kazi nazrul islam'),
(29, 'construction', 'engineering', 'tyfyjyik', '1777897354_pic5.png', 'kazi nazrul islam');

-- --------------------------------------------------------

--
-- Table structure for table `book_request`
--

CREATE TABLE `book_request` (
  `id` int(250) NOT NULL,
  `student_name` varchar(150) NOT NULL,
  `book_id` int(150) NOT NULL,
  `status` varchar(150) NOT NULL,
  `student_id` int(250) NOT NULL,
  `request_date` int(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_request`
--

INSERT INTO `book_request` (`id`, `student_name`, `book_id`, `status`, `student_id`, `request_date`) VALUES
(1, 'Student1', 1, 'returned', 0, 0),
(2, 'Student1', 5, 'returned', 0, 0),
(3, 'Student1', 14, 'collected', 0, 0),
(4, 'Student1', 14, 'collected', 0, 0),
(5, 'Student1', 14, 'collected', 0, 0),
(6, '', 20, 'pending', 20, 2026),
(7, '', 23, 'pending', 20, 2026),
(8, '', 21, 'pending', 20, 2026),
(9, '', 22, 'pending', 20, 2026),
(10, '', 24, 'pending', 20, 2026),
(11, '', 26, 'pending', 20, 2026),
(12, '', 27, 'pending', 20, 2026),
(13, '', 29, 'pending', 20, 2026);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `method` enum('bkash','nagad','card') NOT NULL,
  `transaction_id` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `image` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `student_id`, `method`, `transaction_id`, `amount`, `image`) VALUES
(1, '1', 'bkash', '1', 10000.00, ''),
(2, '1', 'nagad', '1', 550.00, ''),
(3, '1', 'nagad', '1', 550.00, ''),
(4, '1', 'nagad', '1', 550.00, ''),
(5, '1', 'card', '1', 1000.00, ''),
(6, '1', 'bkash', '1', 550.00, '1777856348_5560.png'),
(7, '1', 'bkash', '1', 550.00, '1777856443_6802.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(250) NOT NULL,
  `username` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `email`, `password`) VALUES
(10, '', 'admin@gmail.com', '12345'),
(15, 'admin', 'admin@gmail.com', '12345'),
(16, 'admin', 'admin@gmail.com', '12345'),
(17, 'admin', 'admin@gmail.com', '12345'),
(18, 'admin', 'admin@gmail.com', '12345'),
(20, '', 'student@gmail.com', '123'),
(21, 'admin', 'admin@gmail.com', '12345'),
(22, 'ifty', 'kaziifaz24@gmail.com', '1234'),
(23, 'admin', 'admin@gmail.com', '12345');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bk`
--
ALTER TABLE `bk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book_request`
--
ALTER TABLE `book_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bk`
--
ALTER TABLE `bk`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `book_request`
--
ALTER TABLE `book_request`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
