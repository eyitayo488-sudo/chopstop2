-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 05, 2026 at 11:37 PM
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
-- Database: `chopspot_db2`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `food_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `food_id`, `quantity`, `created_at`, `updated_at`) VALUES
(11, 5, 4, 3, '2026-05-04 10:37:16', '2026-05-04 10:44:02'),
(12, 5, 3, 1, '2026-05-04 10:37:32', '2026-05-04 10:37:32'),
(13, 5, 6, 1, '2026-05-04 10:44:09', '2026-05-04 10:44:09'),
(18, 6, 4, 1, '2026-05-05 01:09:02', '2026-05-05 01:09:02');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Rice', '2026-05-05 01:58:33'),
(2, 'Soups', '2026-05-05 01:58:33'),
(3, 'Grills', '2026-05-05 01:58:33'),
(4, 'Drinks', '2026-05-05 01:58:33'),
(8, 'Snacks', '2026-05-05 02:05:36');

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('available','sold_out') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `name`, `description`, `price`, `category`, `image`, `status`, `created_at`) VALUES
(1, 'Smoky Party Jollof', 'Parboiled long-grain rice cooked in rich tomato and bell pepper base with grilled chicken', 4500.00, 'Rice', 'jollof.jpg', 'available', '2026-05-02 19:13:13'),
(2, 'Spicy Beef Suya', 'Thinly sliced grilled beef marinated in authentic Hausa Yaji spice', 3200.00, 'Grills', 'suya.jpg', 'available', '2026-05-02 19:13:13'),
(3, 'Egusi Soup & Pounded Yam', 'Melon seed soup with assorted meats and spinach, served with pounded yam', 5500.00, 'Soups', 'egusi.jpg', 'available', '2026-05-02 19:13:13'),
(4, 'Chapman Drink', 'Signature Nigerian cocktail with bitters, citrus, and cucumber', 1500.00, 'Drinks', 'chapman.jpg', 'available', '2026-05-02 19:13:13'),
(5, 'Fried Rice & Chicken', 'Savory fried rice with mixed vegetables and grilled chicken', 4500.00, 'Rice', 'friedrice.jpg', 'available', '2026-05-02 19:13:13'),
(6, 'Zobo Drink', 'Chilled hibiscus tea with ginger and pineapple', 1200.00, 'Drinks', 'zobo.jpg', 'available', '2026-05-02 19:13:13'),
(14, 'Pizza', 'Crispy thin-crust pizza loaded with mozzarella cheese, fresh vegetables, and your choice of pepperoni or chicken. Baked to perfection.', 6500.00, 'Snacks', '1777946793_1777945990_snacks.jpg', 'available', '2026-05-05 02:06:33');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `order_number` varchar(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `delivery_fee` decimal(10,2) DEFAULT 1500.00,
  `tax` decimal(10,2) DEFAULT 0.00,
  `grand_total` decimal(10,2) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` enum('pending','processing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_number`, `user_id`, `total`, `delivery_fee`, `tax`, `grand_total`, `address`, `city`, `state`, `payment_method`, `status`, `created_at`) VALUES
(1, 'CH-69F64D4710931', 2, 10000.00, 1500.00, 0.00, 11500.00, 'no 2 imosan st', 'lagos', 'lagos', 'credit_card', 'delivered', '2026-05-02 19:15:19'),
(2, 'CH-69F64F22C130D', 2, 4500.00, 1500.00, 0.00, 6000.00, 'no 2 imosan st', 'lagos', 'lagos', 'credit_card', 'pending', '2026-05-02 19:23:14'),
(3, 'CH-69F6B4B8E7405', 3, 3200.00, 1500.00, 0.00, 4700.00, 'no 2 imosan st', 'lagos', 'lagos', 'credit_card', 'delivered', '2026-05-03 02:36:40'),
(4, 'CH-69F934705B18A', 4, 18700.00, 1500.00, 0.00, 20200.00, 'no 2 ola st', 'kabere', 'Kerala', 'credit_card', 'pending', '2026-05-05 00:06:08'),
(5, 'CH-69F93BCC7D8B9', 4, 28900.00, 1500.00, 0.00, 30400.00, 'no 2 ola st', 'kabere', 'Kerala', 'credit_card', 'pending', '2026-05-05 00:37:32'),
(6, 'CH-69F93DC8A65F5', 4, 1500.00, 1500.00, 0.00, 3000.00, 'no 2 ola st', 'kabere', 'Kerala', 'credit_card', 'pending', '2026-05-05 00:46:00'),
(7, 'CH-69F941EC43E27', 6, 10000.00, 1500.00, 0.00, 11500.00, 'kuwait', 'kuwait', 'lagos', 'credit_card', 'pending', '2026-05-05 01:03:40'),
(8, 'CH-69F942B25EED6', 6, 1500.00, 1500.00, 0.00, 3000.00, 'no 2 ola st', 'kabere', 'Kerala', 'credit_card', 'pending', '2026-05-05 01:06:58'),
(9, 'CH-69F9446E61255', 4, 1500.00, 1500.00, 0.00, 3000.00, 'no 2 ola st', 'kabere', 'Kerala', 'credit_card', 'pending', '2026-05-05 01:14:22'),
(10, 'CH-69F94FA343CCA', 4, 11000.00, 1500.00, 0.00, 12500.00, 'no 2 ola st', 'kabere', 'Kerala', 'credit_card', 'out_for_delivery', '2026-05-05 02:02:11');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `food_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `food_id`, `quantity`, `price`) VALUES
(1, 1, 3, 1, 5500.00),
(2, 1, 5, 1, 4500.00),
(3, 2, 5, 1, 4500.00),
(4, 3, 2, 1, 3200.00),
(5, 4, 4, 3, 1500.00),
(6, 4, 3, 2, 5500.00),
(7, 4, 2, 1, 3200.00),
(8, 5, 1, 1, 4500.00),
(9, 5, 2, 1, 3200.00),
(10, 5, 3, 2, 5500.00),
(11, 5, 4, 3, 1500.00),
(12, 5, 5, 1, 4500.00),
(13, 5, 6, 1, 1200.00),
(14, 6, 4, 1, 1500.00),
(15, 7, 3, 1, 5500.00),
(16, 7, 5, 1, 4500.00),
(17, 8, 4, 1, 1500.00),
(18, 9, 4, 1, 1500.00),
(19, 10, 3, 2, 5500.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `phone`, `password`, `role`, `created_at`) VALUES
(2, 'olajide eyitayo', 't@gm', '08123220232', '$2y$10$Tznvrlw5GQBrQd9NI8OdIOq10WJWdkOcu8JTJrgo8EQVn3sKXLxSu', 'customer', '2026-05-02 19:13:56'),
(3, 'Admin User', 'admin@chopstop.com', '08012345678', '$2y$10$BX3w9MUZs7ajnaCFffsCou.2W3ZA4sgLXrMttOw9JU7Z/fn0tJ7sa', 'admin', '2026-05-03 00:34:03'),
(4, 'Tayo', 'tayo@gmail.com', '08123220232', '$2y$10$V/BFLwY5oMpJBhmDZsjOOO7s18IZ59aUmvBcYP/jonhRPmxZueF9O', 'customer', '2026-05-04 09:05:54'),
(5, 'ooo', 'oo@gmail.com', '08123220232', '$2y$10$ykXjnZBqHbkzMRNuq6HvTOhlZcMCyQgzaxUFkimH.lzNZ63nGwtRe', 'customer', '2026-05-04 09:13:25'),
(6, 'kkk', 'tt@gmail.com', '04324434349', '$2y$10$2YsdRIF/Pg9XSOM2L80Mk.1p60roXdACarTfr3BvsmYLz1QFMe4k2', 'customer', '2026-05-05 00:55:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_cart` (`user_id`,`food_id`),
  ADD KEY `food_id` (`food_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `food_id` (`food_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
