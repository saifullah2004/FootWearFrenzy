-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 10, 2024 at 08:49 PM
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
-- Database: `footwearfrenzy`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_to_cart`
--

CREATE TABLE `add_to_cart` (
  `id` int(255) NOT NULL,
  `p_id` varchar(255) NOT NULL,
  `p_price` varchar(255) NOT NULL,
  `p_quantity` varchar(255) NOT NULL,
  `shipping` varchar(255) NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `user_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `add_to_cart`
--

INSERT INTO `add_to_cart` (`id`, `p_id`, `p_price`, `p_quantity`, `shipping`, `ip_address`, `user_id`) VALUES
(13, '26', '15000', '3', '', '', '4'),
(14, '25', '15000', '3', '', '', '4'),
(17, '25', '15000', '6', '', '', '6'),
(18, '25', '15000', '1', '', '', '6');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `email`, `password`) VALUES
(1, 'admin', 'admin@admin.com', '81dc9bdb52d04dc20036dbd8313ed055');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(255) NOT NULL,
  `c_name` varchar(255) NOT NULL,
  `c_pic` varchar(255) NOT NULL,
  `P_stock` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `c_name`, `c_pic`, `P_stock`) VALUES
(15, 'Men Shoes', 'c1.jpeg', '100'),
(16, 'Women Shoes', 'c2.jpg', '100'),
(17, 'Kids Shoes', 'c3.jpg', '100'),
(18, 'Unisex Shoes', 'c4.jpg', '100');

-- --------------------------------------------------------

--
-- Table structure for table `limited_offer`
--

CREATE TABLE `limited_offer` (
  `id` int(255) NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `p_price` varchar(255) NOT NULL,
  `p_discount_price` varchar(255) NOT NULL,
  `p_detail` varchar(255) NOT NULL,
  `persent_off` varchar(255) NOT NULL,
  `p_pic` varchar(255) NOT NULL,
  `p_stock` varchar(255) NOT NULL,
  `p_cat` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'running'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `limited_offer`
--

INSERT INTO `limited_offer` (`id`, `p_name`, `p_price`, `p_discount_price`, `p_detail`, `persent_off`, `p_pic`, `p_stock`, `p_cat`, `status`) VALUES
(6, 'Jordans', '5000', '4499', 'Shoes', '10%', 'c5.jpg', '100', '15', 'running'),
(8, 'Sneakers', '5000', '4499', 'Shoes', '10%', 'l2.jpg', '100', '15', 'running'),
(9, 'Jordans', '5000', '3999', 'Shoes', '20%', 'm3.webp', '100', '15', 'running'),
(10, 'Leather Shoes', '4000', '3600', 'Shoes', '15%', 'm2.jpg', '100', '15', 'running');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city_town` varchar(255) NOT NULL,
  `post_code_zip` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `order_no` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `total_item` varchar(255) NOT NULL,
  `total_amount` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `first_name`, `last_name`, `country`, `address`, `city_town`, `post_code_zip`, `phone`, `email`, `order_no`, `date`, `total_item`, `total_amount`, `status`) VALUES
(8, '1', 'saif', 'awan', 'pak', 'Malkwal', 'tlg', '484500', '123456', 'msaifullahawan2004@gmail.com', '93180', '03-06-2024 01:35:14PM', '4', '150000', 'approved'),
(10, '9', 'saif', 'awan', 'pak', '1212', 'tlg', '484500', '12345', 'msaifullahawan2004@gmail.com', '15608', '04-06-2024 09:21:36AM', '2', '30000', 'pending'),
(11, '10', 'saif', 'Saif', 'Pakistan', 'chakwal', 'chakwal', '484500', '123456', 'msaifullahawan2004@gmail.com', '81387', '08-06-2024 08:02:33AM', '1', '3000', 'decline'),
(12, '10', 'Ali', 'Ali', 'Pakistan', 'chakwal', 'chakwal', '484500', '123456', 'msaifullahawan2004@gmail.com', '10106', '08-06-2024 08:04:59AM', '1', '12000', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(255) NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `p_price` varchar(255) NOT NULL,
  `p_discount_prize` varchar(255) NOT NULL,
  `p_detail` varchar(255) NOT NULL,
  `p_pic` varchar(255) NOT NULL,
  `p_stock` varchar(255) NOT NULL,
  `p_cat` varchar(255) NOT NULL,
  `p_sub_cat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `p_name`, `p_price`, `p_discount_prize`, `p_detail`, `p_pic`, `p_stock`, `p_cat`, `p_sub_cat`) VALUES
(35, 'Leather Shoes', '2000', '1999', 'Shoes', 'm2.jpg', '100', '15', ''),
(37, 'Reebook Shoes', '5000', '4499', 'Shoes', 'm4.webp', '100', '15', ''),
(38, 'Leather Shoes', '2000', '1999', 'Shoes', 'm1.webp', '100', '15', ''),
(39, 'Sneakers', '2000', '1999', 'Shoes', 'm3.webp', '100', '15', ''),
(40, 'Jordans', '3000', '2999', 'Shoes', 'c5.jpg', '100', '15', ''),
(41, 'Fashion Shoes', '2000', '1999', 'Shoes', 'm6.webp', '100', '15', ''),
(42, 'Sneakers', '5000', '4999', 'Shoes', 'm7webp.webp', '100', '15', ''),
(43, 'Leather Shoes', '3000', '2699', 'Shoes', 'm8.webp', '100', '15', ''),
(44, 'Jordans', '5000', '4999', 'Shoes', 'm9.jpg', '100', '15', ''),
(45, 'Women Shoes', '3000', '2699', 'Shoes', 'w1.jpg', '100', '16', ''),
(46, 'Flat Shoes', '2000', '1899', 'Shoes', 'w2.webp', '100', '16', ''),
(47, 'Jogger Shoes', '3000', '2999', 'Shoes', 'w3.webp', '100', '16', ''),
(48, 'Women Shoes', '3000', '2699', 'Shoes', 'w4.webp', '100', '16', ''),
(49, 'Long fashion Shoes', '1000', '999', 'Shoes', 'm6.webp', '100', '16', ''),
(50, 'Flat Shoes', '2000', '1999', 'Shoes', 'w6.jpg', '100', '16', ''),
(51, 'Women Shoes', '2000', '1899', 'Shoes', 'w8.jpg', '100', '16', ''),
(52, 'Rainbow Shoes', '5000', '4999', 'Shoes', 'w4.jpg', '100', '16', ''),
(53, 'Marmi Shoes', '4000', '3500', 'Shoes', 'w9.jpg', '100', '16', ''),
(54, 'Brand Shoes', '5000', '4999', 'Shoes', 'k4.jpg', '100', '17', ''),
(55, 'Rainbow Shoes', '2000', '1999', 'Shoes', 'k1.jpg', '100', '17', ''),
(56, 'Kids Shoes', '1500', '1499', 'Shoes', 'k2.jpg', '100', '17', ''),
(57, 'Fashion Boys Shoes', '2000', '1999', 'Shoes', 'k5.jpg', '100', '17', ''),
(58, 'Lighting Shoes', '2500', '2499', 'Shoes', 'k6.webp', '100', '17', ''),
(59, 'Kids jordans', '4000', '3500', 'Shoes', 'k3.jpg', '100', '17', ''),
(60, 'Lighting Shoes', '3000', '2699', 'Shoes', 'k7.jpg', '100', '17', ''),
(61, 'Leather Shoes', '3000', '2999', 'Shoes', 'k8.webp', '100', '17', ''),
(62, 'Fashion Casual Shoes', '4000', '3999', 'Shoes', 'k9.webp', '100', '17', ''),
(63, 'Jordans', '4000', '3999', 'Shoes', 'u2.jpg', '100', '18', ''),
(64, 'NB joggars', '5000', '4999', 'Shoes', 'u1.jpg', '100', '18', ''),
(65, 'Shoes', '3000', '2999', 'Shoes', 'm7.jpeg', '100', '18', ''),
(67, 'Rainbow Shoes', '5000', '4999', 'Shoes', '6.jpg', '100', '18', ''),
(68, 'Running Sneakers', '4000', '3999', 'Shoes', 'u7.jpg', '100', '18', ''),
(69, 'Black Shoes', '2000', '1999', 'Shoes', 'w6.jpg', '100', '18', '');

-- --------------------------------------------------------

--
-- Table structure for table `trending_product`
--

CREATE TABLE `trending_product` (
  `id` int(255) NOT NULL,
  `p_name` varchar(255) NOT NULL,
  `p_price` varchar(255) NOT NULL,
  `p_discount_prize` varchar(255) NOT NULL,
  `p_detail` varchar(255) NOT NULL,
  `p_pic` varchar(255) NOT NULL,
  `p_stock` varchar(255) NOT NULL,
  `p_cat` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(255) NOT NULL,
  `user_no` int(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `phone_no` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `user_no`, `first_name`, `last_name`, `email`, `country`, `phone_no`, `password`) VALUES
(8, 522366, 'saif', 'awan', 'msaifullahawan2004@gmail.com', 'pak', '1234', '81dc9bdb52d04dc20036dbd8313ed055'),
(9, 35437, 'saif', 'Ali', 'saif@gmail.com', 'pak', '12345432', '81dc9bdb52d04dc20036dbd8313ed055'),
(10, 33625, 'saif', 'Saif', 'admin@gmail.com', 'Pakistan', '1234', '81dc9bdb52d04dc20036dbd8313ed055');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_to_cart`
--
ALTER TABLE `add_to_cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `limited_offer`
--
ALTER TABLE `limited_offer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trending_product`
--
ALTER TABLE `trending_product`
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
-- AUTO_INCREMENT for table `add_to_cart`
--
ALTER TABLE `add_to_cart`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `limited_offer`
--
ALTER TABLE `limited_offer`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `trending_product`
--
ALTER TABLE `trending_product`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
