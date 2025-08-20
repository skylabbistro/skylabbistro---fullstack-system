-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 19, 2025 at 08:18 PM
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
-- Database: `mini_hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `Customer_ID` int(11) NOT NULL,
  `First_Name` varchar(255) DEFAULT NULL,
  `Last_Name` varchar(255) DEFAULT NULL,
  `Phone` varchar(20) DEFAULT NULL,
  `Email` varchar(255) DEFAULT NULL,
  `Loyalty_Points` int(11) DEFAULT NULL,
  `User_ID` int(11) DEFAULT NULL,
  `Profile_Image` varchar(255) DEFAULT NULL COMMENT 'Path to the customer profile image',
  `Bio` text DEFAULT NULL COMMENT 'Customer bio or description',
  `Location` varchar(255) DEFAULT NULL COMMENT 'Customer location',
  `Birth_Date` date DEFAULT NULL COMMENT 'Customer birth date',
  `Gender` enum('Male','Female','Other','Prefer not to say') DEFAULT NULL COMMENT 'Customer gender',
  `Preferred_Language` varchar(100) DEFAULT 'English' COMMENT 'Customer preferred language'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`Customer_ID`, `First_Name`, `Last_Name`, `Phone`, `Email`, `Loyalty_Points`, `User_ID`, `Profile_Image`, `Bio`, `Location`, `Birth_Date`, `Gender`, `Preferred_Language`) VALUES
(3, NULL, NULL, NULL, 'userTest@gmail.com', NULL, 2, NULL, NULL, NULL, NULL, NULL, 'English');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `Feedback_ID` int(11) NOT NULL,
  `Customer_ID` int(11) DEFAULT NULL,
  `Reservation_ID` int(11) DEFAULT NULL,
  `Rating` int(11) DEFAULT NULL,
  `Comment` text DEFAULT NULL,
  `Feedback_Date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice`
--

CREATE TABLE `invoice` (
  `Invoice_ID` int(11) NOT NULL,
  `Order_ID` int(11) DEFAULT NULL,
  `Staff_ID` int(11) DEFAULT NULL,
  `Total_Amount` decimal(10,2) DEFAULT NULL,
  `Tax_Amount` decimal(10,2) DEFAULT NULL,
  `Tip_Amount` decimal(10,2) DEFAULT NULL,
  `Payment_Status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_history`
--

CREATE TABLE `login_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `login_time` datetime NOT NULL DEFAULT current_timestamp(),
  `ip_address` varchar(45) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_history`
--

INSERT INTO `login_history` (`id`, `user_id`, `username`, `role`, `login_time`, `ip_address`, `status`) VALUES
(1, 1, 'CRRBSADMINISTRATOR', 'admin', '2025-08-12 11:54:03', '::1', 'success'),
(2, 3, 'Kyle', 'staff', '2025-08-14 08:42:19', '::1', 'failed'),
(3, 3, 'Kyle', 'staff', '2025-08-14 08:42:34', '::1', 'failed'),
(4, 3, 'Kyle', 'staff', '2025-08-14 08:53:24', '::1', 'success'),
(5, 3, 'Kyle', 'staff', '2025-08-14 09:01:07', '::1', 'success'),
(6, 3, 'Kyle', 'staff', '2025-08-14 09:09:07', '::1', 'success'),
(7, 3, 'Kyle', 'staff', '2025-08-14 09:16:02', '::1', 'success'),
(8, 3, 'Kyle', 'staff', '2025-08-14 09:49:37', '::1', 'success'),
(9, 3, 'Kyle', 'staff', '2025-08-14 10:23:17', '::1', 'success'),
(10, 2, 'userTest', 'user', '2025-08-14 10:24:01', '::1', 'success'),
(11, 3, 'Kyle', 'staff', '2025-08-14 10:35:52', '::1', 'success'),
(12, 1, 'CRRBSADMINISTRATOR', 'admin', '2025-08-14 10:36:46', '::1', 'success'),
(13, 3, 'Kyle', 'staff', '2025-08-14 10:44:47', '::1', 'success'),
(14, 2, 'userTest', 'user', '2025-08-14 10:57:11', '::1', 'success'),
(15, 3, 'Kyle', 'staff', '2025-08-14 11:05:30', '::1', 'success'),
(16, 1, 'CRRBSADMINISTRATOR', 'admin', '2025-08-14 11:06:20', '::1', 'success'),
(17, 2, 'userTest', 'user', '2025-08-14 11:06:38', '::1', 'success'),
(18, 3, 'Kyle', 'staff', '2025-08-14 11:10:52', '::1', 'success'),
(19, 3, 'Kyle', 'staff', '2025-08-14 14:41:18', '::1', 'success'),
(20, 3, 'Kyle', 'staff', '2025-08-14 15:07:09', '::1', 'success'),
(21, 2, 'userTest', 'user', '2025-08-14 15:35:20', '::1', 'success'),
(22, 2, 'userTest', 'user', '2025-08-14 15:52:56', '::1', 'success'),
(23, 2, 'userTest', 'user', '2025-08-14 16:26:51', '::1', 'success'),
(24, 1, 'CRRBSADMINISTRATOR', 'admin', '2025-08-14 16:47:09', '::1', 'success'),
(25, 3, 'Kyle', 'staff', '2025-08-14 16:58:44', '::1', 'success'),
(26, 3, 'Kyle', 'staff', '2025-08-15 03:35:15', '::1', 'success'),
(27, 2, 'userTest', 'user', '2025-08-15 03:41:42', '::1', 'success'),
(28, 2, 'userTest', 'user', '2025-08-16 08:20:12', '::1', 'success'),
(29, 3, 'Kyle', 'staff', '2025-08-16 08:21:10', '::1', 'success'),
(30, 1, 'CRRBSADMINISTRATOR', 'admin', '2025-08-20 01:23:39', '::1', 'success'),
(31, 1, 'CRRBSADMINISTRATOR', 'admin', '2025-08-20 01:52:32', '::1', 'success'),
(32, 2, 'userTest', 'user', '2025-08-20 02:14:49', '::1', 'success');

-- --------------------------------------------------------

--
-- Table structure for table `menu_item`
--

CREATE TABLE `menu_item` (
  `Menu_Item_ID` int(11) NOT NULL,
  `Dish_Name` varchar(255) DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `Price` decimal(10,2) DEFAULT NULL,
  `Category` varchar(100) DEFAULT NULL,
  `Image_Path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_item`
--

INSERT INTO `menu_item` (`Menu_Item_ID`, `Dish_Name`, `Description`, `Price`, `Category`, `Image_Path`) VALUES
(1, 'food1', 'Item description goes here. Enjoy a cozy stay with all amenities.', 0.00, 'category', 'uploads/menu_items/food1_1755626663.png'),
(2, 'food2', 'Item description goes here. Enjoy a cozy stay with all amenities.', 0.00, 'category', 'uploads/menu_items/food2_1755626677.png'),
(3, 'food3', 'Item description goes here. Enjoy a cozy stay with all amenities.', 0.00, 'category', 'uploads/menu_items/food3_1755626702.png'),
(4, 'food4', 'Item description goes here. Enjoy a cozy stay with all amenities.', 0.00, 'category', NULL),
(5, 'food5', 'Item description goes here. Enjoy a cozy stay with all amenities.', 0.00, 'category', NULL),
(6, 'food6', 'Item description goes here. Enjoy a cozy stay with all amenities.', 0.00, 'category', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order_info`
--

CREATE TABLE `order_info` (
  `Order_ID` int(11) NOT NULL,
  `Customer_ID` int(11) DEFAULT NULL,
  `Table_ID` int(11) DEFAULT NULL,
  `Staff_ID` int(11) DEFAULT NULL,
  `Order_DateTime` datetime DEFAULT NULL,
  `Status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_item`
--

CREATE TABLE `order_item` (
  `Order_Item_ID` int(11) NOT NULL,
  `Order_ID` int(11) DEFAULT NULL,
  `Menu_Item_ID` int(11) DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL,
  `Special_Instructions` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `Payment_ID` int(11) NOT NULL,
  `Order_ID` int(11) DEFAULT NULL,
  `Amount` decimal(10,2) DEFAULT NULL,
  `Payment_Method` varchar(100) DEFAULT NULL,
  `Payment_Date` date DEFAULT NULL,
  `Payment_Time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reservation`
--

CREATE TABLE `reservation` (
  `Reservation_ID` int(11) NOT NULL,
  `Customer_ID` int(11) DEFAULT NULL,
  `Table_ID` int(11) DEFAULT NULL,
  `Reservation_DateTime` datetime DEFAULT NULL,
  `Number_Of_People` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `Staff_ID` int(11) NOT NULL,
  `First_Name` varchar(255) DEFAULT NULL,
  `Last_Name` varchar(255) DEFAULT NULL,
  `Role` varchar(100) DEFAULT NULL,
  `Shift` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `table_info`
--

CREATE TABLE `table_info` (
  `Table_ID` int(11) NOT NULL,
  `Capacity` int(11) DEFAULT NULL,
  `Location` varchar(255) DEFAULT NULL,
  `Status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `User_ID` int(11) NOT NULL,
  `Username` varchar(255) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `Role` enum('admin','staff','user') NOT NULL DEFAULT 'user',
  `Created_At` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`User_ID`, `Username`, `Email`, `Password`, `Role`, `Created_At`) VALUES
(1, 'CRRBSADMINISTRATOR', 'crrbsadmin@cosca.com', '$2y$10$9YFsy.p9cqlaH5uuS5oHruHbigrK2.ygZHM43HclNgtQ7ubhqQOau', 'admin', '2025-06-25 14:25:26'),
(2, 'userTest', 'userTest@gmail.com', '$2y$10$hcfX1YeRAR7Q4moa7rtkPeLuKZUOJVZjUjPxIHoZqNQey7DjU/x52', 'user', '2025-06-25 14:48:06'),
(3, 'Kyle', 'kyledivino14@gmail.com', '$2y$10$4k7xHxGwIH6dkHY/ZbsE9.mqq.BqFJ4Wd6KHVjxXvtTKuMGBFC8JW', 'staff', '2025-08-14 00:41:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`Customer_ID`),
  ADD KEY `customer_user_fk` (`User_ID`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`Feedback_ID`),
  ADD KEY `Customer_ID` (`Customer_ID`),
  ADD KEY `Reservation_ID` (`Reservation_ID`);

--
-- Indexes for table `invoice`
--
ALTER TABLE `invoice`
  ADD PRIMARY KEY (`Invoice_ID`),
  ADD KEY `Order_ID` (`Order_ID`),
  ADD KEY `Staff_ID` (`Staff_ID`);

--
-- Indexes for table `login_history`
--
ALTER TABLE `login_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `menu_item`
--
ALTER TABLE `menu_item`
  ADD PRIMARY KEY (`Menu_Item_ID`);

--
-- Indexes for table `order_info`
--
ALTER TABLE `order_info`
  ADD PRIMARY KEY (`Order_ID`),
  ADD KEY `Customer_ID` (`Customer_ID`),
  ADD KEY `Table_ID` (`Table_ID`),
  ADD KEY `Staff_ID` (`Staff_ID`);

--
-- Indexes for table `order_item`
--
ALTER TABLE `order_item`
  ADD PRIMARY KEY (`Order_Item_ID`),
  ADD KEY `Order_ID` (`Order_ID`),
  ADD KEY `Menu_Item_ID` (`Menu_Item_ID`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`Payment_ID`),
  ADD KEY `Order_ID` (`Order_ID`);

--
-- Indexes for table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`Reservation_ID`),
  ADD KEY `Customer_ID` (`Customer_ID`),
  ADD KEY `Table_ID` (`Table_ID`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`Staff_ID`);

--
-- Indexes for table `table_info`
--
ALTER TABLE `table_info`
  ADD PRIMARY KEY (`Table_ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`User_ID`),
  ADD UNIQUE KEY `Username` (`Username`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `Customer_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `Feedback_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoice`
--
ALTER TABLE `invoice`
  MODIFY `Invoice_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `login_history`
--
ALTER TABLE `login_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `menu_item`
--
ALTER TABLE `menu_item`
  MODIFY `Menu_Item_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_info`
--
ALTER TABLE `order_info`
  MODIFY `Order_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_item`
--
ALTER TABLE `order_item`
  MODIFY `Order_Item_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `Payment_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `Reservation_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `Staff_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `table_info`
--
ALTER TABLE `table_info`
  MODIFY `Table_ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `User_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customer`
--
ALTER TABLE `customer`
  ADD CONSTRAINT `customer_user_fk` FOREIGN KEY (`User_ID`) REFERENCES `users` (`User_ID`);

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`Customer_ID`) REFERENCES `customer` (`Customer_ID`),
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`Reservation_ID`) REFERENCES `reservation` (`Reservation_ID`);

--
-- Constraints for table `invoice`
--
ALTER TABLE `invoice`
  ADD CONSTRAINT `invoice_ibfk_1` FOREIGN KEY (`Order_ID`) REFERENCES `order_info` (`Order_ID`),
  ADD CONSTRAINT `invoice_ibfk_2` FOREIGN KEY (`Staff_ID`) REFERENCES `staff` (`Staff_ID`);

--
-- Constraints for table `login_history`
--
ALTER TABLE `login_history`
  ADD CONSTRAINT `login_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`User_ID`);

--
-- Constraints for table `order_info`
--
ALTER TABLE `order_info`
  ADD CONSTRAINT `order_info_ibfk_1` FOREIGN KEY (`Customer_ID`) REFERENCES `customer` (`Customer_ID`),
  ADD CONSTRAINT `order_info_ibfk_2` FOREIGN KEY (`Table_ID`) REFERENCES `table_info` (`Table_ID`),
  ADD CONSTRAINT `order_info_ibfk_3` FOREIGN KEY (`Staff_ID`) REFERENCES `staff` (`Staff_ID`);

--
-- Constraints for table `order_item`
--
ALTER TABLE `order_item`
  ADD CONSTRAINT `order_item_ibfk_1` FOREIGN KEY (`Order_ID`) REFERENCES `order_info` (`Order_ID`),
  ADD CONSTRAINT `order_item_ibfk_2` FOREIGN KEY (`Menu_Item_ID`) REFERENCES `menu_item` (`Menu_Item_ID`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`Order_ID`) REFERENCES `order_info` (`Order_ID`);

--
-- Constraints for table `reservation`
--
ALTER TABLE `reservation`
  ADD CONSTRAINT `reservation_ibfk_1` FOREIGN KEY (`Customer_ID`) REFERENCES `customer` (`Customer_ID`),
  ADD CONSTRAINT `reservation_ibfk_2` FOREIGN KEY (`Table_ID`) REFERENCES `table_info` (`Table_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
