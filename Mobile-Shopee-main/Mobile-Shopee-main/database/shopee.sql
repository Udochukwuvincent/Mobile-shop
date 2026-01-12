-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 20, 2020 at 11:01 AM
-- Server version: 10.4.10-MariaDB
-- PHP Version: 7.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shopee`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `item_id` int(11) NOT NULL,
  `item_brand` varchar(200) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_price` double(10,2) NOT NULL,
  `item_image` varchar(255) NOT NULL,
  `item_register` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`item_id`, `item_brand`, `item_name`, `item_price`, `item_image`, `item_register`) VALUES
(1, 'Apple', 'Apple iPhone 16 Pro Max - 8GB - 512GB - 5G - Desert Titanium', 1600, './assets/products/1.jpg', NOW()),
(2, 'Samsung', 'Samsung Galaxy S25 Ultra Dual SIM - 12GB - 1TB - 5G - Titanium WhiteSilver', 1078, './assets/products/2.jpg', NOW()),
(3, 'Apple', 'Apple iPhone 16 - 8GB-256GB - 5G - Black', 1078, './assets/products/3.jpg', NOW()),
(4, 'Nothing', 'Nothing Phone (2) - 6.7" (12GB RAM, 256GB ROM) Android 13 (50/50MP) + 32MP Selfie - Snapdragon 8+ 5G - Dual Sim - 4700mAh - Gray', 1078, './assets/products/4.jpg', NOW()),
(5, 'Google', 'Google Pixel 9 Pro XL 5G, 16GB RAM/512GB ROM, 6.8" Screen, Google Tensor G4, Obsidian', 1078, './assets/products/5.jpg', NOW()),
(6, 'Samsung', 'Samsung Galaxy A16 6.7" HD 4GB RAM/128GB ROM Android 14 5000mah - Gray', 157.49, './assets/products/6.jpg', NOW()),
(7, 'Samsung', 'Samsung Galaxy S21 Ultra 5G-6.8" (128GB, 12GB RAM) Single Sim Black', 358.33, './assets/products/7.jpg', NOW()),
(8, 'Huawei', 'Huawei Mate XT Ultimate Design 10.2-Inch Tri-Foldable 16GB RAM 1TB ROM Harmony OS - Black', 4560.65, './assets/products/8.jpg', NOW()),
(9, 'Asus', 'Asus ROG Phone 9 Pro Dual SIM - 16GB RAM, 512GB - 5G - Black', 1368.21, './assets/products/9.jpg', NOW()),
(10, 'Oneplus', 'Oneplus Phone(2a) 5G 6.7 12GB 256GB ROM Android 14 - Black', 436.52, './assets/products/10.jpg', NOW()),
(11, 'Apple', 'Apple IPhone 12 6.1 Inches 5GB RAM, 64GB ROM, - Black' , 429.14 , './assets/products/11.jpg' , NOW()),
(12, 'Apple', 'Apple IPhone 12 Pro Max - 6.7Inch - 256GB, 6GB RAM - IOS 14 - Gold' , 586.67 , './assets/products/12.jpg' , NOw()),
(13, 'Apple', 'Apple IPhone 11 Pro Max 6.5-Inch (4GB RAM, 256GB ROM ),iOS 13, (12MP+12MP+12MP)+12MP 4G LTE Smartphone - Space Grey' , 526.09 , './assets/products/13.jpg' , NOW()),
(14, 'Samsung' , 'Samsung Galaxy S23 Ultra S/SIM -12GB RAM -512GB- LAVENDER' , 938.63 , './assets/products/14.jpg' , NOW());

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `register_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `first_name`, `last_name`, `register_date`) VALUES
(1, 'Daily', 'Tuition', NOW()),
(2, 'Akshay', 'Kashyap', '2020-03-28 13:07:17');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
