-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 27, 2025 at 04:21 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `car_wash`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `username` varchar(80) NOT NULL,
  `password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `username`, `password`) VALUES
(1, 'Seema', 'admin123', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `car_model` varchar(80) NOT NULL,
  `car_type` varchar(80) NOT NULL,
  `date` datetime NOT NULL,
  `payment_status` varchar(80) NOT NULL,
  `payment_id` varchar(80) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `user_id`, `service_id`, `car_model`, `car_type`, `date`, `payment_status`, `payment_id`, `status`) VALUES
(1, 1, 1, 'Honda Civic', 'Honda Car', '2025-04-20 11:00:00', 'Complete', 'pay_QJz7ZPeAsS5n9I', 1),
(2, 1, 2, 'abc', 'xyz', '2025-06-11 00:55:00', 'Pending', '', 2),
(3, 1, 2, 'abc', 'xyz', '2025-06-11 00:55:00', 'Pending', '', -1),
(4, 1, 2, 'abc', 'xyz', '2025-06-11 00:55:00', 'Pending', '', 0),
(5, 1, 2, 'abc', 'xyz', '2025-06-11 00:55:00', 'Pending', '', 0),
(6, 1, 1, 'abc', 'xyz', '2025-06-02 22:58:00', 'Pending', '', 0),
(7, 1, 1, 'abc', 'xyz', '2025-06-02 22:58:00', 'Pending', '', 0),
(8, 1, 1, 'abc', 'xyz', '2025-06-02 22:58:00', 'Pending', '', 0),
(9, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-03 22:58:00', 'Pending', '', 0),
(10, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-03 22:58:00', 'Pending', '', 0),
(11, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-03 22:58:00', 'Pending', '', 0),
(12, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-03 22:58:00', 'Pending', '', 0),
(13, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-03 22:58:00', 'Pending', '', 0),
(14, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-03 22:58:00', 'Pending', '', 0),
(15, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-03 22:58:00', 'Pending', '', 0),
(16, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-03 22:58:00', 'Pending', '', 0),
(17, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-27 00:26:00', 'Pending', '', 0),
(18, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-27 00:26:00', 'Pending', '', 0),
(19, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-27 00:26:00', 'Pending', '', 0),
(20, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-27 00:26:00', 'Pending', '', 0),
(21, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-27 00:26:00', 'Pending', '', 0),
(22, 1, 1, 'BMW X5', '	Luxury SUV', '2025-06-27 00:26:00', 'Pending', '', 0),
(23, 1, 2, 'BMW X5', '	Luxury SUV', '2025-06-08 05:56:00', 'Pending', '', 0),
(24, 1, 4, 'BMW X5', 'xyz', '2025-06-10 08:18:00', 'Pending', '', 0),
(25, 1, 4, 'BMW X5', 'xyz', '2025-06-10 08:18:00', 'Pending', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `cat_name` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `cat_name`) VALUES
(1, 'Car External'),
(2, 'Car Internal'),
(3, 'Car Engine'),
(4, 'Waterless Wash (Eco-friendly)');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `email` varchar(80) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee`
--

CREATE TABLE `employee` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `cnic` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `shift` varchar(50) DEFAULT NULL,
  `salary` int(11) DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee`
--

INSERT INTO `employee` (`id`, `name`, `email`, `phone`, `gender`, `dob`, `cnic`, `address`, `role`, `joining_date`, `shift`, `salary`, `img`) VALUES
(1, 'Muhammad Noman', 'noman@gmail.com', '03048734980', 'Male', '1996-04-11', '31202-3171958-6', 'House no. 108, Block A1, Gulberg III, Karachi, Sindh', 'Supervisor', '2022-05-10', '10 AM - 4 PM', 55000, '');

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

CREATE TABLE `faq` (
  `id` int(11) NOT NULL,
  `question` varchar(200) NOT NULL,
  `answer` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`id`, `question`, `answer`) VALUES
(1, 'Q1: What services do you offer at your car wash station?', 'We offer a wide range of services including hand wash, interior vacuuming, engine wash, compound wax, tire shine, headlight restoration, undercar wash, and premium treatments like ceramic coating. Each service is designed to give your vehicle a spotless, showroom-worthy finish.'),
(2, 'Q2: Can I book a car wash service online and choose the time slot?', 'Yes, you can easily book any service online through our website. Just choose the desired service, provide your car details, and select your preferred date and time. Our team will be ready to serve you promptly at your chosen time.');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `user_id`, `service_id`, `rating`, `review`) VALUES
(1, 1, 1, 5, 'Outstanding service! My car looks brand new – truly a five-star experience!'),
(2, 1, 1, 2, 'good'),
(3, 2, 1, 1, 'good');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int(11) NOT NULL,
  `email` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `email`) VALUES
(1, 'seema7221@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `notification`
--

CREATE TABLE `notification` (
  `id` int(11) NOT NULL,
  `title` varchar(80) NOT NULL,
  `date` date NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notification`
--

INSERT INTO `notification` (`id`, `title`, `date`, `description`) VALUES
(1, 'Special Weekend Offer!', '2025-04-17', 'Book any car wash service this weekend and get a 10% discount on your total bill. Offer valid till Sunday midnight!'),
(2, 'New Ceramic Coating Service Launched', '2025-04-17', 'We’ve added Ceramic Coating to our premium services – providing long-lasting protection and a glossy finish to your vehicle. Try it now!'),
(3, 'Engine Wash', '2025-06-27', 'Complete engine bay cleaning (water pressure & degreaser');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `pro_title` varchar(100) NOT NULL,
  `company` varchar(80) NOT NULL,
  `price` int(11) NOT NULL,
  `discount` int(11) NOT NULL,
  `actual_stock` int(11) NOT NULL,
  `available` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `cat_id`, `pro_title`, `company`, `price`, `discount`, `actual_stock`, `available`, `image`, `description`) VALUES
(1, 2, 'Leather Design Plastic Key Cover Silver', 'Alsvin', 2200, 0, 25, 25, 'img1.jpeg', 'Alsvin Leather Design Plastic Key Cover Silver Model 2021 to 2022. Best quality you found at Shaharyar Traders.');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `id` int(11) NOT NULL,
  `title` varchar(80) NOT NULL,
  `category` varchar(80) NOT NULL,
  `price` int(11) NOT NULL,
  `duration` varchar(80) NOT NULL,
  `status` int(11) NOT NULL,
  `tools` varchar(80) NOT NULL,
  `image` varchar(80) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`id`, `title`, `category`, `price`, `duration`, `status`, `tools`, `image`, `description`) VALUES
(1, 'Car General Service', 'Hand Wash', 2000, '90', 1, 'Compounds', 'img-01.webp', 'Our General Car Wash service provides a thorough exterior cleaning to keep your vehicle looking fresh and well-maintained. Using high-quality cleaning products and gentle techniques, we remove dirt, dust, and grime without damaging your car’s paint or finish. This service is perfect for routine maintenance and helps preserve your vehicle’s shine while enhancing its overall appearance. Ideal for drivers who want a quick, efficient, and professional clean to keep their car in top condition.'),
(2, 'Ceramic Coating', 'Compound ', 9999, '180', 1, '12', 'img-02.webp', 'Ceramic Coating is a premium automotive surface treatment that provides a long-lasting, high-gloss protective layer over your vehicle’s paint. It shields against UV rays, road grime, bird droppings, and water spots, helping maintain your car’s showroom shine for years. With its hydrophobic properties, dirt and water slide right off, making maintenance effortless and preserving the beauty of your vehicle.'),
(3, 'Engine Wash', 'Engine Wash', 700, '20', 1, '13', 'istockphoto-1437081703-612x612.jpg', 'Complete engine bay cleaning (water pressure & degreaser)'),
(4, 'waterless', 'Waterless Wash (Eco-friendly)', 1000, '25', 1, 'vacuum,3', 'waterless.jpeg', 'Dry wash using chemical spray and microfiber'),
(9, 'carwax', 'Car Wax', 600, '14', 0, ' foam sprayer,2', 'carwax.jpeg', 'Protects paint and adds a glossy shine');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `email` varchar(80) NOT NULL,
  `contact` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `city` varchar(60) NOT NULL,
  `address` varchar(100) NOT NULL,
  `gender` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `contact`, `password`, `city`, `address`, `gender`) VALUES
(1, 'Seema', 'seemadev500@gmail.com', '03442287417', '123', 'karachi', 'five star', 'female'),
(2, 'Aisha', 'aisha123@gmail.com', '0344455555', '45678', 'karachi', 'Nazimabad', 'female'),
(3, 'Fiza', 'Fiza123@gmail.com', '098888888', 'Math123', 'Rawalpindi', '765 Road Saidpur Rd, near College Chowk, F Block New Katarian Satellite Town, Rawalpindi', 'female'),
(4, 'seema', 'seemadev500@gmail.com', '0344455555', '12345', 'karachi', 'five star', 'female');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `employee`
--
ALTER TABLE `employee`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faq`
--
ALTER TABLE `faq`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employee`
--
ALTER TABLE `employee`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `faq`
--
ALTER TABLE `faq`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notification`
--
ALTER TABLE `notification`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
