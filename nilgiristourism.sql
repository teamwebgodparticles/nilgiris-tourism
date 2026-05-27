-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 23, 2026 at 02:16 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nilgiristourism`
--

-- --------------------------------------------------------

--
-- Table structure for table `accommodations`
--

CREATE TABLE `accommodations` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `distance_text` varchar(255) DEFAULT '2.5 km from center',
  `description` text DEFAULT NULL,
  `star_rating` int(1) DEFAULT 3,
  `review_score` decimal(3,1) DEFAULT 0.0,
  `review_verdict` varchar(50) DEFAULT 'Good',
  `review_count` int(11) DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `is_genius` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accommodations`
--

INSERT INTO `accommodations` (`id`, `name`, `distance_text`, `description`, `star_rating`, `review_score`, `review_verdict`, `review_count`, `image`, `is_genius`, `created_at`) VALUES
(1, 'The Pagodaa Resorts and Spa', '4 km from bus stand', NULL, 4, 7.1, 'Good', 86, 'pagodaa.jpg', 1, '2025-12-11 12:27:17'),
(2, 'TIO - THE INDIAN ORIGIN HOTELS', '0.9 km from boat house', NULL, 3, 6.8, 'Pleasant', 41, 'tio.jpg', 1, '2025-12-11 12:27:17');

-- --------------------------------------------------------

--
-- Table structure for table `carousel_content`
--

CREATE TABLE `carousel_content` (
  `id` int(11) NOT NULL,
  `content_text` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carousel_content`
--

INSERT INTO `carousel_content` (`id`, `content_text`) VALUES
(1, 'Ooty – the Queen of the Nilgiris '),
(2, 'Nilgiri Mountain Railway'),
(3, 'Doddabetta Peak'),
(4, 'Ooty Lake & Boathouse'),
(5, 'Botanical Garden – 55 acres of exotic flora & flower shows '),
(6, 'Pykara Lake & Pykara Falls – boating and waterfalls'),
(7, 'Avalanche Lake – trout fishing, camping, and rhododendron blooms');

-- --------------------------------------------------------

--
-- Table structure for table `gallery_items`
--

CREATE TABLE `gallery_items` (
  `id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery_items`
--

INSERT INTO `gallery_items` (`id`, `image_url`, `alt_text`, `category`, `created_at`, `updated_at`) VALUES
(1, 'assets/images/gallery/1.png', 'Vibrant Cityscape', 'cityscape urban', '2025-06-09 14:05:57', '2025-06-10 07:28:58'),
(2, 'assets/images/gallery/2.png', 'Serene Mountain Lake', 'nature landscape', '2025-06-09 14:05:57', '2025-06-10 07:29:17'),
(3, 'assets/images/gallery/3.png', 'Abstract Art Installation', 'abstract modern', '2025-06-09 14:05:57', '2025-06-10 07:30:33'),
(4, 'assets/images/gallery/4.png', 'Historical Building View', 'architecture travel', '2025-06-09 14:05:57', '2025-06-10 07:29:23'),
(5, 'assets/images/gallery/5.png', 'Close-up of Flowers', 'nature macro', '2025-06-09 14:05:57', '2025-06-10 07:29:29'),
(6, 'assets/images/gallery/6.png', 'Night Sky with Stars', 'astronomy landscape', '2025-06-09 14:05:57', '2025-06-10 07:29:33'),
(7, 'assets/images/gallery/7.png', 'Night Sky with Stars', 'astronomy landscape', '2025-06-09 14:05:57', '2025-06-10 07:29:36');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `current_price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT 0.00,
  `rating` decimal(2,1) DEFAULT 0.0,
  `reviews_count` int(11) DEFAULT 0,
  `category` varchar(100) DEFAULT NULL,
  `status` enum('available','sale','out_of_stock','new') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `image`, `current_price`, `old_price`, `rating`, `reviews_count`, `category`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Wild Honey', 'Pure and natural wild honey, harvested from forest hives.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', 'assets/images/products/1.png', 650.99, 600.99, 4.5, 25, 'Organic Product', 'available', '2025-06-09 03:25:39', '2025-06-09 08:23:56'),
(2, 'Tea Powder', 'Aromatic and flavorful tea powder from the hills of Ooty, perfect for a refreshing and energizing brew.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', 'assets/images/products/2.png', 380.50, 350.00, 4.2, 18, 'Organic Product', 'available', '2025-06-09 03:25:39', '2025-06-09 08:32:35'),
(3, 'White Chocolate', 'Smooth and creamy white chocolate crafted for a rich, melt-in-the-mouth experience.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', 'assets/images/products/3.png', 199.99, 250.00, 4.8, 35, 'Chocolate', 'sale', '2025-06-09 03:25:39', '2025-06-09 08:32:26'),
(4, 'Dark Chocolate', 'Rich and intense dark chocolate with a bold cocoa flavor, perfect for true chocolate lovers.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', 'assets/images/products/4.png', 15.00, 0.00, 4.2, 10, 'Chocolate', 'sale', '2025-06-09 03:25:39', '2025-06-09 08:31:58'),
(5, 'varkey', 'A crisp and flaky baked snack from Ooty, loved for its unique texture and rich, buttery flavor.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', 'assets/images/products/5.png', 25.99, 35.00, 3.9, 12, 'Snack', 'sale', '2025-06-09 03:25:39', '2025-06-09 08:32:11'),
(6, 'Black Pepper', 'Awaken your taste buds with the bold flavor of Nilgiris Black Pepper, handpicked from the fertile soils of the Nilgiris\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n', 'assets/images/products/6.png', 125.99, 135.00, 4.2, 12, 'Spices', 'sale', '2025-06-09 03:25:39', '2025-06-26 04:37:34');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `accommodation_id` int(11) NOT NULL,
  `room_type` varchar(255) NOT NULL,
  `bed_info` varchar(255) DEFAULT NULL,
  `original_price` decimal(10,2) NOT NULL COMMENT 'High price (strikethrough)',
  `selling_price` decimal(10,2) NOT NULL COMMENT 'Actual price',
  `taxes` decimal(10,2) DEFAULT 0.00,
  `cancellation_policy` varchar(255) DEFAULT NULL,
  `breakfast_included` tinyint(1) DEFAULT 0,
  `max_adults` int(11) DEFAULT 2,
  `max_children` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `accommodation_id`, `room_type`, `bed_info`, `original_price`, `selling_price`, `taxes`, `cancellation_policy`, `breakfast_included`, `max_adults`, `max_children`) VALUES
(1, 1, 'Deluxe Double Room', '1 queen bed', 3990.00, 3591.00, 180.00, 'Free cancellation', 0, 3, 0),
(2, 2, 'Standard King Room', '1 king bed', 5500.00, 4200.00, 250.00, 'Free cancellation', 1, 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `reviewer_name` varchar(100) NOT NULL,
  `review_text` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `rating` decimal(2,1) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `reviewer_name`, `review_text`, `image_url`, `rating`, `created_at`) VALUES
(1, 'Vigneshwaran', 'Our Nilgiris trip was truly magical! The serene landscapes of Ooty and Coonoor were breathtaking. A perfectly planned escape to the hills.', 'https://avatar.iran.liara.run/public', 5.0, '2025-06-10 05:47:07'),
(2, 'Priya Sharma', 'Absolutely loved our stay in Ooty! The lush tea gardens and pleasant weather made it an unforgettable experience. The local guides were fantastic.', 'https://avatar.iran.liara.run/public', 4.5, '2025-06-10 05:47:07'),
(3, 'Rahul Verma', 'An outstanding experience exploring the Nilgiris. From the Dodabetta Peak views to the charming toy train ride, every moment was cherished.', 'https://avatar.iran.liara.run/public', 4.0, '2025-06-10 05:47:07'),
(4, 'Ananya Singh', 'We had such a wonderful family vacation in Ooty. The botanical garden was a delight, and the support from the local tour operators was excellent. Definitely visiting again!', 'https://avatar.iran.liara.run/public', 5.0, '2025-06-10 05:47:07'),
(5, 'David Miller', 'My trip to Nilgiris was an amazing escape. The cool climate and misty mountains provided the perfect backdrop for relaxation and rejuvenation.', 'https://avatar.iran.liara.run/public', 3.5, '2025-06-10 05:47:07'),
(6, 'Sarah Johnson', 'The customized tour of Ooty and its surrounding areas exceeded all expectations. Every detail was taken care of, making it a truly stress-free and enjoyable journey through the Queen of Hills.', 'https://avatar.iran.liara.run/public', 5.0, '2025-06-10 05:47:07'),
(7, 'Fatima Khan', 'A truly refreshing getaway to the Nilgiris. The homestay selection was perfect, and the tranquility of the hills was impeccable. Thank you for a dream holiday!', 'https://avatar.iran.liara.run/public', 4.8, '2025-06-10 05:47:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accommodations`
--
ALTER TABLE `accommodations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `carousel_content`
--
ALTER TABLE `carousel_content`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery_items`
--
ALTER TABLE `gallery_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `accommodation_id` (`accommodation_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accommodations`
--
ALTER TABLE `accommodations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `carousel_content`
--
ALTER TABLE `carousel_content`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `gallery_items`
--
ALTER TABLE `gallery_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`accommodation_id`) REFERENCES `accommodations` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
