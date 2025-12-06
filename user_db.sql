-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 31, 2023 at 05:53 AM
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
-- Database: `user_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL,
  `admin_reply` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_submissions`
--

INSERT INTO `contact_submissions` (`id`, `name`, `email`, `message`, `created_at`, `is_deleted`, `admin_reply`) VALUES
(1, 'saku', 'saku@gmail.com', 'oiunm', '2023-12-17 18:48:47', 0, 'yes sure'),
(2, 'Hashini', 'hashi@25gmail.com', 'hii', '2023-12-18 04:40:32', 0, 'hi'),
(3, 'sadu', 'hashi@25gmail.com', 'fgfhth', '2023-12-20 08:52:59', 1, 'not understanding'),
(4, 'Hashini', 'hashi@25gmail.com', 'nbhg', '2023-12-20 09:21:46', 1, 'we could not get you '),
(5, 'Hashini', 'hashi@25gmail.com', 'can i place an order for appertizer', '2023-12-20 09:32:25', 0, 'yse sure madam'),
(6, 'dinu', 'dini@34', 'hello', '2023-12-20 10:40:20', 0, 'hello may i help you madam'),
(7, 'james', 'jame45@89', 'i would like to know about the restuarant', '2023-12-30 12:30:32', 0, ''),
(8, 'james', 'jame45@89', 'i would like to know about the restuarant', '2023-12-30 12:32:26', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `customer_name`, `email`) VALUES
(1, 'hashini', 'ashini@34gmail.com'),
(2, 'as', 'ashini@34gmail.com'),
(3, 'as', 'ashini@34gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `facilities`
--

CREATE TABLE `facilities` (
  `id` int(6) UNSIGNED NOT NULL,
  `facility_name` varchar(50) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `facilities`
--

INSERT INTO `facilities` (`id`, `facility_name`, `description`) VALUES
(2, 'Free Wi-Fi', 'Enjoy free Wi-Fi during your visit.'),
(4, 'seats', '400 available'),
(5, 'parking', 'small area'),
(6, 'new reservations', 'this is for vip customers who can view with whole vip reservation tables in private'),
(7, 'large view area', 'this is to watch nature'),
(8, 'seat capacity increase', 'there are 500');

-- --------------------------------------------------------

--
-- Table structure for table `logindetails`
--

CREATE TABLE `logindetails` (
  `id` int(11) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logindetails`
--

INSERT INTO `logindetails` (`id`, `username`, `password`) VALUES
(100, 'admin', 'admin'),
(101, 'staff1mem', 'staff 1'),
(200, 'admin2', 'admin2'),
(250, 'admin3', 'admin3');

-- --------------------------------------------------------

--
-- Table structure for table `meals`
--

CREATE TABLE `meals` (
  `id` int(11) NOT NULL,
  `dish` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meals`
--

INSERT INTO `meals` (`id`, `dish`, `quantity`, `customer_name`, `email`) VALUES
(1, 'rice', 6, 'hashini', 'hashi@25gmail.com'),
(2, 'noodle', 4, 'hashini', 'sadu04@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `menu_item`
--

CREATE TABLE `menu_item` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_item`
--

INSERT INTO `menu_item` (`id`, `name`, `price`, `image`, `description`) VALUES
(1, 'apple', 9.00, 'added', 'apple appertizzer '),
(5, 'rice and curry', 23.00, 'added', 'indian spices mixed full pack'),
(6, 'original platter', 5659.00, 'added', 'with big smashed potatoes and beef '),
(7, 'perimayo corn', 500.00, 'added ', 'new spicy way to vege people'),
(8, 'peri fries', 400.00, 'added', 'non veg people can eat by having best chill'),
(9, 'wing commander', 690.00, 'added', 'chicken wing with cheese '),
(10, 'soylent green', 800.00, 'no image', 'green pea mixed salad'),
(11, 'kim pup(korean)', 890.00, 'added', 'salmon and prawn'),
(12, 'smashed salmon', 700.00, 'added', 'with pumpkin salad and chicken soup'),
(13, 'green apple', -3.00, 'added', 'green chille appertizer with apple\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `dietary_preference` varchar(20) NOT NULL,
  `cuisine` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `created_at`) VALUES
(1, 'hello', 'hello', '2023-12-21 09:12:48'),
(2, 'star night', 'on 67th floor ', '2023-12-28 18:28:15'),
(3, 'the best of the a deeper dive podcast', 'it must be a good deep food dive', '2023-12-29 15:47:54'),
(4, 'tropical smoothie indroduce', 'the tropical smoothie 4 types will introduce next week', '2023-12-29 15:48:30'),
(5, 'the biggest restuarant stories of 2023', 'the biggest first ranking at menu bar', '2023-12-29 15:49:30'),
(6, 'curry tales', 'introducing new indian styles', '2023-12-29 15:50:13');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `dish` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `order_date` date NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `dish`, `quantity`, `order_date`, `price`, `customer_name`, `email`) VALUES
(8, 'Pineapple Smoothie', 1, '2024-01-03', 6.99, 'hashini', 'jame@gmail.com'),
(10, 'Tomato Margherita Pizza', 2, '2024-01-03', 10.99, 'sadu', 'saku@gmail.com'),
(37, 'Tomato Margherita Pizza', 2, '2023-11-29', 10.99, 'lakmini', 'hashi@25gmail.com'),
(43, 'Seafood Rice', 2, '2023-12-18', 15.99, 'namal', 'namal@34gmail.com'),
(44, 'Mozzarella Margherita Pizza', 2, '2023-12-11', 12.99, 'janani', 'janani@56gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `title`, `description`, `created_at`) VALUES
(2, 'award ceromony', 'on 5688', '2023-12-27 02:52:41'),
(3, 'new food 1 ', 'discount 20%', '2023-12-28 18:32:45'),
(4, 'korean  food week', 'due to korean celebration of 45th anniversary we create big combo ramen week', '2023-12-29 15:22:16'),
(5, 'kimchi day', 'kimchi prepared and sell by chef of here', '2023-12-29 15:22:49'),
(6, 'buy x get y free', 'classic promotionworks better for casual spots than fine', '2023-12-29 15:24:31'),
(7, 'jump on new year trends', 'annual new yea pupmpkin spiced latte craze show', '2023-12-29 15:25:24'),
(8, 'new year night fes', 'discount up to 60%', '2023-12-29 15:26:17');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `guests` int(11) NOT NULL,
  `status` enum('confirmed','not confirmed','pending','') NOT NULL DEFAULT '',
  `canceled` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `name`, `email`, `phone`, `date`, `time`, `guests`, `status`, `canceled`) VALUES
(4, 'Hashini', 'hashi@25gmail.com', '0785643289', '2023-11-28', '02:59:00', 2, '', 0),
(6, 'saku', 'dr45@gmail.com', 'u6ur', '2023-11-27', '19:30:00', 2, 'pending', 0),
(8, 'lakmi', 'sadu04@gmail.com', '0785643289', '2023-12-07', '11:49:00', 1, 'pending', 1),
(11, 'sadun kariyawasam', 'sadu04@gmail.com', '00820109250', '2023-04-19', '10:39:00', 2, 'confirmed', 0),
(12, 'sadu', 'hashi@25gmail.com', '0000778', '2023-12-22', '00:51:00', 4, 'not confirmed', 1),
(14, 'dilushi', 'sadu04@gmail.com', '00820109250', '2023-11-30', '05:12:00', 3, 'pending', 0),
(15, 'eshi', 'eshi@34gmail.com', '099855364', '2023-12-21', '04:15:00', 2, 'pending', 0),
(16, 'deesha', 'deesha@45gmail.com', '098765432', '2023-12-17', '04:21:00', 4, '', 1),
(17, 'Kariyawasam', 'kariya@724gmail.com', '0766023304', '2023-04-19', '10:39:00', 2, 'not confirmed', 0);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `description`, `created_at`) VALUES
(2, 'dinding 1', 'new dining', '2023-12-27 02:52:54'),
(3, 'industry happy night hour', 'enjoy the free delivery by accepting our monday discount with pizza  ', '2023-12-29 15:27:18'),
(4, 'free buffet in monday from 12 pm', 'this is only for children who inder the age 10 year', '2023-12-29 15:30:20'),
(5, 'chinese banquet', 'only chinese food freee for one order', '2023-12-29 15:31:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `user_type` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `username`, `user_type`) VALUES
(8, 'admin', 'admin1@gmail', '1111', 'admin', 'admin'),
(11, 'sandun ', 'sandunad2@', '2222', 'sadun', 'admin'),
(12, 'hesha', 'hesah@', '3333', 'nimasha', 'staff'),
(13, 'hashini', 'hashi@3', '4444', 'hashi', 'customer'),
(14, 'sadeesha', 'sadee@5', '5555', 'sadeesha', 'customer'),
(15, 'namal', 'saduini2@', '5555', 'namal', 'customer'),
(16, 'ayesha', 'ayesha@7', '6666', 'ayesha', 'customer'),
(17, 'deesha narampanawa', 'deeshnarann89@', '7777', 'deesh', 'customer'),
(18, 'dias wanigasekara ashi', 'ashidias45@', '8888', 'ashi dias', 'customer'),
(19, 'wimal bandara', 'wimale@67', '9999', 'wimal', 'customer'),
(20, 'chamil surendra', 'chamila78@', '0000', 'chamila', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `facilities`
--
ALTER TABLE `facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logindetails`
--
ALTER TABLE `logindetails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meals`
--
ALTER TABLE `meals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_item`
--
ALTER TABLE `menu_item`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `facilities`
--
ALTER TABLE `facilities`
  MODIFY `id` int(6) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `logindetails`
--
ALTER TABLE `logindetails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=251;

--
-- AUTO_INCREMENT for table `meals`
--
ALTER TABLE `meals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menu_item`
--
ALTER TABLE `menu_item`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
