-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 12, 2025 at 04:35 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vegist`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--
CREATE DATABASE vegist;
USE vegist;

CREATE TABLE `account` (
  `id` int(11) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(40) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pass` varchar(20) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`id`, `fname`, `lname`, `email`, `pass`, `status`) VALUES
(1, 'yash', 'gohel', 'yashgohel@gmail.com', '456', 'active'),
(2, 'yash', 'gohel', 'demo@gmail.com', '123', 'active'),
(3, 'km', 'mp', 'kmmp@gmail.com', '987', 'active'),
(4, 'fsf', 'csd', 'ko@gmail.com', '456', ''),
(5, 'saral', 'batt', 'saral@gmail.com', '123', '');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `a_id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `pass` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`a_id`, `email`, `pass`) VALUES
(1, 'yash@gmail.com', '123'),
(2, 'demo@gmail.com', '456');

-- --------------------------------------------------------

--
-- Table structure for table `card`
--

CREATE TABLE `card` (
  `card_id` int(11) NOT NULL,
  `p_id` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `price` varchar(20) NOT NULL,
  `qun` varchar(20) NOT NULL,
  `session` varchar(50) NOT NULL,
  `orginal` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `card`
--

INSERT INTO `card` (`card_id`, `p_id`, `name`, `price`, `qun`, `session`, `orginal`) VALUES
(6, '28', 'oranged ball', '100', '4', '1', ' 25'),
(7, '31', 'bi2', '125', '5', '1', ' 25'),
(16, '28', 'oranged ball', '25', '1', '2', ' 25'),
(17, '28', 'oranged ball', '100', '4', '2', ' 25'),
(18, '28', 'oranged ball', ' 25', '8', '5', ' 25');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `c_id` int(11) NOT NULL,
  `img` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`c_id`, `img`, `name`) VALUES
(4, 'cat1.webp', 'cake'),
(5, 'cat2.webp', 'pie'),
(6, 'cat3.webp', 'bread'),
(7, 'cat4.webp', 'cup cake');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `o_id` int(11) NOT NULL,
  `cmob` varchar(50) NOT NULL,
  `ccountry` varchar(50) NOT NULL,
  `cfname` varchar(50) NOT NULL,
  `clname` varchar(50) NOT NULL,
  `caddress` varchar(100) NOT NULL,
  `capartment` varchar(50) NOT NULL,
  `ccity` varchar(50) NOT NULL,
  `cpost` varchar(50) NOT NULL,
  `payment` varchar(50) NOT NULL,
  `card_id` varchar(50) NOT NULL,
  `p_id` varchar(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `orginal` varchar(50) NOT NULL,
  `qun` varchar(50) NOT NULL,
  `price` varchar(50) NOT NULL,
  `uid` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`o_id`, `cmob`, `ccountry`, `cfname`, `clname`, `caddress`, `capartment`, `ccity`, `cpost`, `payment`, `card_id`, `p_id`, `name`, `orginal`, `qun`, `price`, `uid`) VALUES
(1, '', 'india', 'yash', 'gohel', 'Surat (M Corp.) (Part) F1-304 STAR GALAXY CHHAPRABHATHA AMROLI SURAT', 'F1-304 STAR GALAXY', 'Surat (M Corp.) (Part)', '394107', 'C.', '11', '28', 'oranged ball', ' 25', '4', '100', '2'),
(2, '', 'india', 'yash', 'gohel', 'Surat (M Corp.) (Part) F1-304 STAR GALAXY CHHAPRABHATHA AMROLI SURAT', 'F1-304 STAR GALAXY', 'Surat (M Corp.) (Part)', '394107', 'C.', '12', '29', 'bread', ' 35', '3', '105', '2'),
(3, '', 'india', 'yash', 'gohel', 'Surat (M Corp.) (Part) F1-304 STAR GALAXY CHHAPRABHATHA AMROLI SURAT', 'F1-304 STAR GALAXY', 'Surat (M Corp.) (Part)', '394107', 'C.', '13', '30', 'biscite', ' 45', '2', '90', '2'),
(4, '', 'india', 'yash', 'gohel', 'Surat (M Corp.) (Part) F1-304 STAR GALAXY CHHAPRABHATHA AMROLI SURAT', 'F1-304 STAR GALAXY', 'Surat (M Corp.) (Part)', '394107', 'C.', '14', '29', 'bread', ' 35', '1', ' 35', '2'),
(5, '9328346822', 'india', 'yash', 'gohel', 'Surat (M Corp.) (Part) F1-304 STAR GALAXY CHHAPRABHATHA AMROLI SURAT', 'F1-304 STAR GALAXY', 'Surat (M Corp.) (Part)', '394107', 'C.', '15', '28', 'oranged ball', ' 25', '1', ' 25', '2');

-- --------------------------------------------------------

--
-- Table structure for table `poster`
--

CREATE TABLE `poster` (
  `id` int(11) NOT NULL,
  `img` varchar(50) NOT NULL,
  `head` varchar(50) NOT NULL,
  `decs` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `poster`
--

INSERT INTO `poster` (`id`, `img`, `head`, `decs`) VALUES
(3, 'poster1.webp', 'food test', 'fresh bread bakery shop'),
(4, 'poster2.webp', 'only today', '100% fresh & hand made'),
(5, 'poster3.webp', 'premium quality ', 'bread & sweet bakery shop'),
(6, 'poster1.webp', 'food test', 'fresh bread bakery shop	');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `p_id` int(11) NOT NULL,
  `img` varchar(20) NOT NULL,
  `name` varchar(20) NOT NULL,
  `price` varchar(20) NOT NULL,
  `type` varchar(20) NOT NULL,
  `country` varchar(20) NOT NULL,
  `qun` varchar(20) NOT NULL,
  `cat` varchar(50) NOT NULL,
  `c_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`p_id`, `img`, `name`, `price`, `type`, `country`, `qun`, `cat`, `c_id`) VALUES
(28, 'pr1.jpg', 'oranged ball', '25', 'trending product', 'india', '10kg', 'oranged ball', '4'),
(29, 'pr2.webp', 'bread', '35', 'trending product', 'india', '8kg', 'bread', '4'),
(30, 'pr3.webp', 'biscite', '45', 'trending product', 'india', '2kg', 'biscite', '5'),
(31, 'pr4.webp', 'bi2', '25', 'trending product', 'india', '', 'bi2', '6'),
(32, 'pr1.jpg', 'cake', '35', 'trending product', 'india', '2kg', 'cake', '7');

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `img` varchar(50) NOT NULL,
  `head` varchar(50) NOT NULL,
  `decs` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id`, `img`, `head`, `decs`) VALUES
(14, 'slider1.webp', 'summber mega sale', 'handmade bakery shop'),
(15, 'slider3.webp', 'new product', 'handmade bakery shop');

-- --------------------------------------------------------

--
-- Table structure for table `subscribe`
--

CREATE TABLE `subscribe` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscribe`
--

INSERT INTO `subscribe` (`id`, `email`) VALUES
(1, 'lakashy@gmail.com'),
(2, 'lakashy@gmail.com'),
(3, 'yashgohel@gmail.com'),
(4, 'jay@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `type`
--

CREATE TABLE `type` (
  `id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `type`
--

INSERT INTO `type` (`id`, `type`) VALUES
(4, 'most sell'),
(6, 'popular product'),
(7, 'special product '),
(8, 'trending product');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`id`);
--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`a_id`);
--
-- Indexes for table `card`
--
ALTER TABLE `card`
  ADD PRIMARY KEY (`card_id`);
--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`c_id`);
--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`o_id`);
--
-- Indexes for table `poster`
--
ALTER TABLE `poster`
  ADD PRIMARY KEY (`id`);
--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`p_id`);
--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);
--
-- Indexes for table `subscribe`
--
ALTER TABLE `subscribe`
  ADD PRIMARY KEY (`id`);
--
-- Indexes for table `type`
--
ALTER TABLE `type`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `a_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `card`
--
ALTER TABLE `card`
  MODIFY `card_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `o_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `poster`
--
ALTER TABLE `poster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `subscribe`
--
ALTER TABLE `subscribe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `type`
--
ALTER TABLE `type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
