-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 06, 2025 at 09:53 AM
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
-- Database: `book_hives`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(150) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `username`, `password`, `email`, `image`, `created_at`) VALUES
(1, 'kunal', 'admin', 'kunal@bookhives.com', '1742255515_7fd12c64-39d7-4b76-a25a-b2e1af711e16.jpg', '2025-04-04 23:58:19'),
(2, 'asif', 'admin', 'asif@bookhives.com', 'asif.jpg', '2025-04-04 23:58:19'),
(3, 'amal', 'admin', 'amal@bookhives.com', 'amal.jpg', '2025-04-04 23:58:19'),
(4, 'anchal_s', 'admin', 'aachal_s@bookhives.com', 'anchals.jpg', '2025-04-04 23:58:19'),
(5, 'anchal_c', 'admin', 'aachal_c@bookhives.com', 'anchlj.jpg', '2025-04-04 23:58:19');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `seller_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `mrp` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `class_level` varchar(10) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `subcategory` varchar(50) NOT NULL DEFAULT 'Not has Any Subcategory ',
  `page_number` int(100) NOT NULL,
  `format` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `seller_id`, `name`, `description`, `mrp`, `price`, `class_level`, `category`, `subcategory`, `page_number`, `format`) VALUES
(52, 9, 'php', 'typically guides users through learning the PHP programming language, covering topics from basic syntax and data structures to database integration and advanced techniques, with examples and exercises to build practical skills.', '200', 150.00, '0', 'Programming', 'php', 100, 'Hardcover'),
(54, 10, 'C++', 'The C++ Programming Language, 4th Edition\" by Bjarne Stroustrup is a comprehensive and detailed guide to the C++ programming language, covering its facilities, abstraction mechanisms, standard libraries, and key design techniques, suitable for both beginners and experienced programmers.', '200', 130.00, '0', 'Programming', 'C++', 500, 'Hardcover'),
(55, 10, 'sql', 'teaches the fundamentals of Structured Query Language, covering topics like creating, manipulating, and retrieving data from relational databases, with examples and exercises to help users learn and practice.', '300', 200.00, '0', 'Database Management', 'SQL', 200, 'Hardcover'),
(58, 10, 'Blockchain', 'Blockchain books aim to explain the technology behind Bitcoin and other cryptocurrencies, exploring its potential beyond currency, including applications in various industries and its implications for the future of business and society.', '300', 200.00, '0', 'Blockchain & Cryptography', 'None', 500, 'Paperback'),
(59, 10, 'competitive programming', ' aims to equip readers with the skills and knowledge necessary to excel in programming contests, focusing on algorithms, data structures, and problem-solving techniques. ', '300', 200.00, 'Advanced', 'Competitive Programming', 'None', 500, 'Hardcover'),
(60, 10, 'software engineering', 'a discipline that applies engineering principles to design, develop, test, and maintain software applications, aiming to create reliable, efficient, and effective solutions for real-world problems. ', '200', 100.00, 'Beginner', 'Software Engineering', 'None', 200, 'Paperback'),
(61, 10, 'java', 'rectangular arrays of pixels, with each pixel representing a color at a specific position, and the dimensions (width and height) defining the image\'s extent', '100', 50.00, 'Beginner', 'Programming', 'Java', 100, 'Paperback'),
(62, 10, 'cloud computing', 'the on-demand delivery of computing resources, like servers, storage, databases, networking, software, and analytics, over the internet, rather than keeping them on a local device. ', '200', 100.00, 'Intermedia', 'Cloud Computing', 'None', 200, 'Hardcover'),
(63, 10, 'operating system ', 'the fundamental software that manages a computer\'s hardware and software resources, serving as an interface between the user and the computer\'s hardware, allowing users to interact with and run applications. ', '200', 100.00, 'Beginner', 'Operating Systems', 'None', 300, 'Hardcover'),
(64, 10, 'node.js', 'Node.js is a cross-platform, open-source JavaScript runtime environment that allows developers to execute JavaScript code outside a web browser, enabling server-side programming and building various applications. ', '300', 100.00, 'Intermedia', 'Backend Development', 'Node.js', 200, 'Hardcover');

-- --------------------------------------------------------

--
-- Table structure for table `book_images`
--

CREATE TABLE `book_images` (
  `id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_images`
--

INSERT INTO `book_images` (`id`, `book_id`, `image_path`) VALUES
(25, 52, '1742259474_3354_download (1).jpeg'),
(27, 54, '1742915983_4694_c++.jpeg'),
(28, 55, '1742967600_3261_download (3).jpeg'),
(31, 58, '1743069677_7193_blockchan.jpeg'),
(32, 59, '1743216055_5803_download (5).jpeg'),
(33, 60, '1743216158_7928_download (6).jpeg'),
(34, 61, '1743217306_1783_download.jpeg'),
(35, 62, '1743217518_2395_download (7).jpeg'),
(36, 63, '1743217650_2145_download (8).jpeg'),
(37, 64, '1743217754_3869_download (9).jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `delivery_boys`
--

CREATE TABLE `delivery_boys` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `delivery_boys`
--

INSERT INTO `delivery_boys` (`id`, `name`, `email`, `password`) VALUES
(1, 'kunal', 'geetarathod98765@gmail.com', '111');

-- --------------------------------------------------------

--
-- Table structure for table `donate_books`
--

CREATE TABLE `donate_books` (
  `id` int(11) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `medium` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donate_books`
--

INSERT INTO `donate_books` (`id`, `user_id`, `name`, `address`, `mobile`, `class`, `medium`) VALUES
(5, 37, 'python', '12,KRISHNA NAGAR ,UDHNA SURAT', '9313454684', 'beginner ', 'English '),
(7, 39, 'java', '12,patel nagar , udhna surat ', '9313454684', 'beginner ', 'English '),
(12, 54, 'php', '160 gokul', '9313454684', 'beginner ', 'English ');

-- --------------------------------------------------------

--
-- Table structure for table `donate_book_images`
--

CREATE TABLE `donate_book_images` (
  `id` int(11) NOT NULL,
  `book_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donate_book_images`
--

INSERT INTO `donate_book_images` (`id`, `book_id`, `image_path`) VALUES
(10, 5, 'uploads/python.webp'),
(12, 7, 'uploads/download (4).jpeg'),
(18, 12, 'uploads/67f8b96ceefbb_1742259082_1072_download (1).jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `replied` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `email`, `message`, `timestamp`, `replied`) VALUES
(1, 'oneonlyanchalshukla1234@gmail.com', 'Hiiii ..... check msgs', '2025-02-20 17:12:11', 1),
(2, 'anchal@gmail.com', 'Thank You', '2025-02-20 17:14:56', 1),
(3, 'anchal@gmail.com', 'Thank You', '2025-02-20 17:21:02', 1),
(4, 'anchal@gmail.com', 'Thank You', '2025-02-20 17:22:59', 1),
(5, 'geetarathod98765@gmail.com', 'hii my name is kunal can you upload css new 2025 book', '2025-04-10 20:38:59', 0);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_id` varchar(50) NOT NULL,
  `status` enum('pending','completed','failed') DEFAULT 'pending',
  `payment_id` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `order_id`, `status`, `payment_id`, `created_at`) VALUES
(108, 37, 590.00, 'ORDER_67efef8096419 ', 'pending', 'NULL', '2025-04-04 14:41:06'),
(109, 37, 190.00, 'ORDER_67eff2ede97fb ', 'pending', 'NULL', '2025-04-04 14:55:50'),
(110, 37, 370.00, 'ORDER_67f009cb7c1e4 ', 'pending', 'NULL', '2025-04-04 16:33:43'),
(115, 37, 370.00, 'ORDER_67f00c1627834 ', 'pending', 'NULL', '2025-04-04 16:43:04'),
(117, 37, 370.00, 'ORDER_67f00c6a4e171 ', 'pending', 'NULL', '2025-04-04 16:44:28'),
(119, 37, 370.00, 'ORDER_67f00d37e7c03', 'pending', 'NULL', '2025-04-04 16:47:53'),
(121, 37, 370.00, 'ORDER_67f00d82174d4', 'pending', 'NULL', '2025-04-04 16:49:10'),
(123, 37, 370.00, 'ORDER_67f00e7f517f3', 'pending', 'NULL', '2025-04-04 16:53:21'),
(124, 37, 240.00, 'ORD17437960064095', 'pending', NULL, '2025-04-04 19:46:46'),
(125, 37, 390.00, 'ORDER_67f0398329b1e', 'pending', 'NULL', '2025-04-04 19:56:54'),
(127, 37, 390.00, 'ORDER_67f03a2f1c936', 'pending', 'NULL', '2025-04-04 19:59:45'),
(129, 37, 390.00, 'ORDER_67f03a49e3442', 'pending', 'NULL', '2025-04-04 20:00:11'),
(130, 37, 240.00, 'ORD17438224337343', 'completed', 'pay_QFDorATRHC6nWd', '2025-04-05 03:07:13'),
(131, 37, 240.00, 'ORD17441757754051', 'completed', 'pay_QGq9dYRyp67pLm', '2025-04-09 05:16:15'),
(132, 37, 1290.00, 'ORDER_67f602df5bac2', 'completed', 'pay_QGqCPJ2INUfZsO', '2025-04-09 05:18:55'),
(133, 37, 1.00, 'ORD17441767877845', 'completed', 'pay_QGqQNucgbuC81O', '2025-04-09 05:33:07'),
(134, 37, 240.00, 'ORD17442698818057', 'pending', NULL, '2025-04-10 07:24:41'),
(135, 37, 790.00, 'ORD17443284843088', 'pending', NULL, '2025-04-10 23:41:24'),
(136, 37, 820.00, 'ORD17443288249197', 'pending', NULL, '2025-04-10 23:47:04'),
(137, 54, 190.00, 'ORD17443534177389', 'completed', 'pay_QHeb8aCAGBWaKk', '2025-04-11 06:36:57');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `purchase_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `quantity` varchar(15) NOT NULL,
  `addres` varchar(50) NOT NULL,
  `total` varchar(100) NOT NULL,
  `purchase_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `order_status` enum('Pending','Shipped','Delivered','Canceled') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`purchase_id`, `user_id`, `book_id`, `quantity`, `addres`, `total`, `purchase_date`, `order_status`) VALUES
(215, 37, 52, '1', 'little star school - ASHIRWAD TOWNSHIP-1 BAMTOLI R', '150', '2024-04-24 20:00:11', 'Delivered'),
(217, 37, 59, '1', 'little star school - ASHIRWAD TOWNSHIP-1 BAMTOLI R', '240', '2025-04-09 05:16:18', 'Delivered'),
(221, 37, 59, '1', 'little star school - ASHIRWAD TOWNSHIP-1 BAMTOLI R', '240', '2025-04-10 07:24:42', 'Canceled'),
(222, 37, 52, '5', 'little star school - ASHIRWAD TOWNSHIP-1 BAMTOLI R', '790', '2025-04-10 23:41:26', 'Canceled'),
(223, 37, 54, '6', 'little star school - ASHIRWAD TOWNSHIP-1 BAMTOLI R', '820', '2025-04-10 23:47:15', 'Delivered'),
(224, 54, 52, '1', 'surat', '190', '2025-04-11 06:36:59', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `sellers`
--

CREATE TABLE `sellers` (
  `seller_id` int(11) NOT NULL,
  `sellername` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sellers`
--

INSERT INTO `sellers` (`seller_id`, `sellername`, `password`, `mobile`, `email`, `address`, `image`, `created_at`) VALUES
(9, 'kamini', '111', '3456765434', 'kq@gmail.com', 'little star school - ASHIRWAD TOWNSHIP-1 BAMTOLI ROAD,UDHNA SURAT', '1742255515_7fd12c64-39d7-4b76-a25a-b2e1af711e16.jpg', '2025-03-17 23:51:55'),
(10, 'kc', '111', '4586524585', 'geetarathod765@gmail.com', '12,KRISHNA NAGAR ,UDHNA SURAT', '1743797844_WhatsApp Image 2025-04-05 at 01.46.57_0642040b.jpg', '2025-03-17 23:54:38');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('active','inactive','expired') DEFAULT 'inactive',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `user_id`, `status`, `start_date`, `end_date`, `created_at`) VALUES
(5, 54, 'active', '2025-04-11', '2025-05-16', '2025-04-11 06:42:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(30) DEFAULT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `mobile`, `address`, `created_at`, `email`, `image`) VALUES
(37, 'kunal123', '123', '9313820225', 'little star school - ASHIRWAD TOWNSHIP-1 BAMTOLI ROAD,UDHNA SURAT', '2025-03-07 05:19:42', 'geetarathod65@gmail.com', '1742255515_7fd12c64-39d7-4b76-a25a-b2e1af711e16.jpg'),
(39, 'JJJJ', '111', '56556777777', 'little star school - ASHIRWAD TOWNSHIP-1 BAMTOLI ROAD,UDHNA SURAT', '2025-03-07 14:06:09', 'geetarathod98@gmail.com', '1742255515_7fd12c64-39d7-4b76-a25a-b2e1af711e16.jpg'),
(42, 'Prasant ', '111', '8462586524', '12,dindoli surat', '2025-04-09 04:39:13', 'Prasant12@gmail.com', '../images/1744173553_Flowering Plants.jpg'),
(43, 'kamini', '111', '9327258721', '12,KRISHNA NAGAR ,UDHNA SURAT', '2025-04-09 04:47:08', 'kamini1129@gmail.com', '../images/1744174028_WhatsApp Image 2025-04-05 at 01.46.57_0642040b.jpg'),
(53, 'agagag', '111', '4589652458', 'little star school - ASHIRWAD TOWNSHIP-1 BAMTOLI ROAD,UDHNA SURAT', '2025-04-11 06:13:59', 'najaj@gmial.com', '../images/1744352038_1744324805_1742255515_7fd12c64-39d7-4b76-a25a-b2e1af711e16.jpg'),
(54, 'asif', '111', '8128030174', 'surat', '2025-04-11 06:34:56', 'asifnirban742@gmail.com', '../images/1744353296_asif.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`),
  ADD KEY `seller_id` (`seller_id`);

--
-- Indexes for table `book_images`
--
ALTER TABLE `book_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `delivery_boys`
--
ALTER TABLE `delivery_boys`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donate_books`
--
ALTER TABLE `donate_books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `donate_book_images`
--
ALTER TABLE `donate_book_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_id` (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`purchase_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `sellers`
--
ALTER TABLE `sellers`
  ADD PRIMARY KEY (`seller_id`);

--
-- Indexes for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `book_images`
--
ALTER TABLE `book_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `delivery_boys`
--
ALTER TABLE `delivery_boys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `donate_books`
--
ALTER TABLE `donate_books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `donate_book_images`
--
ALTER TABLE `donate_book_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=138;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `purchase_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=225;

--
-- AUTO_INCREMENT for table `sellers`
--
ALTER TABLE `sellers`
  MODIFY `seller_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`seller_id`);

--
-- Constraints for table `book_images`
--
ALTER TABLE `book_images`
  ADD CONSTRAINT `book_images_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE;

--
-- Constraints for table `donate_books`
--
ALTER TABLE `donate_books`
  ADD CONSTRAINT `donate_books_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `donate_book_images`
--
ALTER TABLE `donate_book_images`
  ADD CONSTRAINT `donate_book_images_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `donate_books` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `purchases_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`);

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
