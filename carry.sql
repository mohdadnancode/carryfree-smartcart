-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 10, 2025 at 09:12 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `carry`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `a_id` int(10) NOT NULL,
  `a_name` varchar(200) NOT NULL,
  `a_email` varchar(200) NOT NULL,
  `a_password` varchar(200) NOT NULL,
  `a_profile` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`a_id`, `a_name`, `a_email`, `a_password`, `a_profile`) VALUES
(1, 'Adnan', 'admin@gmail.com', '12345', 'uploads/admin.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cr_id` int(10) NOT NULL,
  `pd_id` int(10) NOT NULL,
  `c_id` int(10) NOT NULL,
  `cr_quantity` int(10) NOT NULL,
  `cr_added_date` date NOT NULL,
  `cr_updated_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `ct_id` int(10) NOT NULL,
  `ct_title` varchar(200) NOT NULL,
  `ct_caption` varchar(200) NOT NULL,
  `ct_picture` varchar(200) NOT NULL,
  `ct_added_date` date NOT NULL,
  `ct_updated_date` date NOT NULL,
  `ct_status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`ct_id`, `ct_title`, `ct_caption`, `ct_picture`, `ct_added_date`, `ct_updated_date`, `ct_status`) VALUES
(3, 'Fruits', 'Fresh, juicy, and handpicked – enjoy the best seasonal and exotic fruits, delivered to your doorstep', 'uploads/sub-categories/mixkit-fresh-sliced-fruit-placed-on-a-table-10419-0.avif', '2024-02-16', '2024-09-05', 'Active'),
(4, 'Vegetables', 'Crisp and nutritious vegetables, harvested daily to bring farm-fresh goodness to your meals', 'uploads/sub-categories/healthy-vegetables-wooden-table_1150-38014.avif', '2024-02-16', '2024-09-05', 'Active'),
(5, 'Herbs', 'Aromatic herbs to elevate your cooking with fresh, vibrant flavors straight from nature.', 'uploads/sub-categories/herbs-cutting-board.jpg', '2024-02-16', '2024-09-05', 'Active'),
(6, 'Kitchen Items', 'Essential kitchen tools and appliances to simplify your cooking and bring efficiency to your culinary adventures', 'uploads/sub-categories/sc7_480x480.webp', '2024-02-16', '2024-09-05', 'Active'),
(7, 'Home Arrangements', 'Stylish and practical solutions for organizing and beautifying every corner of your home', 'uploads/sub-categories/image1-109.webp', '2024-02-16', '2024-09-05', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `c_id` int(10) NOT NULL,
  `c_name` varchar(200) NOT NULL,
  `c_phone` varchar(200) NOT NULL,
  `c_email` varchar(200) NOT NULL,
  `c_address` longtext NOT NULL,
  `c_password` varchar(200) NOT NULL,
  `c_profile` varchar(200) NOT NULL,
  `c_created_date` date NOT NULL,
  `c_updated_date` date NOT NULL,
  `c_status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`c_id`, `c_name`, `c_phone`, `c_email`, `c_address`, `c_password`, `c_profile`, `c_created_date`, `c_updated_date`, `c_status`) VALUES
(3, 'customer', '9876543210', 'customer@gmail.com', 'Padil', '12345', 'uploads/admin.jpg', '2025-03-25', '0000-00-00', 'Registered');

-- --------------------------------------------------------

--
-- Table structure for table `feedbacks`
--

CREATE TABLE `feedbacks` (
  `fb_id` int(10) NOT NULL,
  `fb_date` date NOT NULL,
  `or_key` varchar(200) NOT NULL,
  `c_id` int(10) NOT NULL,
  `fb_customer_name` varchar(200) NOT NULL,
  `fb_customer_email` varchar(200) NOT NULL,
  `fb_message` longtext NOT NULL,
  `fb_type` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedbacks`
--

INSERT INTO `feedbacks` (`fb_id`, `fb_date`, `or_key`, `c_id`, `fb_customer_name`, `fb_customer_email`, `fb_message`, `fb_type`) VALUES
(4, '2025-04-02', '67eccf7fcce12', 3, '', '', 'thank you', 'Feedback'),
(5, '2025-04-02', '', 3, 'client name', 'email@gmail.com', 'jjj', 'Message'),
(6, '2025-04-09', '', 3, '', '', '', 'Message'),
(7, '2025-04-09', '', 3, '', '', '', 'Message');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `or_id` int(10) NOT NULL,
  `or_key` varchar(200) NOT NULL,
  `c_id` int(10) NOT NULL,
  `or_customer_name` varchar(200) NOT NULL,
  `or_customer_phone` varchar(20) NOT NULL,
  `or_customer_email` varchar(200) NOT NULL,
  `or_address` longtext NOT NULL,
  `or_apartment` varchar(200) NOT NULL,
  `or_city` varchar(200) NOT NULL,
  `or_zip` varchar(200) NOT NULL,
  `or_notes` longtext NOT NULL,
  `pd_id` int(10) NOT NULL,
  `or_quantity` varchar(200) NOT NULL,
  `or_amount` varchar(200) NOT NULL,
  `or_created_date` date NOT NULL,
  `or_updated_date` date NOT NULL,
  `dl_id` int(10) NOT NULL,
  `or_status` varchar(200) NOT NULL,
  `or_item_status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`or_id`, `or_key`, `c_id`, `or_customer_name`, `or_customer_phone`, `or_customer_email`, `or_address`, `or_apartment`, `or_city`, `or_zip`, `or_notes`, `pd_id`, `or_quantity`, `or_amount`, `or_created_date`, `or_updated_date`, `dl_id`, `or_status`, `or_item_status`) VALUES
(19, '67eccf7fcce12', 3, 'customer', '9876543210', 'customer@gmail.com', 'Padil', 'Light House hill road bavutagudda', 'Mangaluru', '575001', 'get a good cover', 1, '1', '30', '2025-04-02', '2025-04-02', 0, 'Delivered', 'Confirmed'),
(20, '67eccf7fcce12', 3, 'customer', '9876543210', 'customer@gmail.com', 'Padil', 'Light House hill road bavutagudda', 'Mangaluru', '575001', 'get a good cover', 2, '1', '40', '2025-04-02', '2025-04-02', 0, 'Delivered', 'Confirmed'),
(21, '67eccf7fcce12', 3, 'customer', '9876543210', 'customer@gmail.com', 'Padil', 'Light House hill road bavutagudda', 'Mangaluru', '575001', 'get a good cover', 3, '1', '35', '2025-04-02', '2025-04-02', 0, 'Delivered', 'Confirmed'),
(22, '67ecd0232e59c', 3, 'customer', '9876543210', 'customer@gmail.com', 'Padil', 'Light House hill road bavutagudda', 'Mangaluru', '575001', 'get a good cover', 5, '2', '140', '2025-04-02', '2025-04-02', 0, 'Rejected', 'Confirmed'),
(23, '67ecd19eb7b1d', 3, 'customer', '9876543210', 'customer@gmail.com', 'Padil', 'Light House hill road bavutagudda', 'Mangaluru', '575001', '', 2, '2', '80', '2025-04-02', '2025-04-02', 0, 'Delivered', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `py_id` int(10) NOT NULL,
  `or_key` varchar(200) NOT NULL,
  `py_date` date NOT NULL,
  `or_id` int(10) NOT NULL,
  `py_method` varchar(200) NOT NULL,
  `py_amount` int(10) NOT NULL,
  `py_transaction_id` varchar(200) NOT NULL,
  `py_updated_date` date NOT NULL,
  `py_status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`py_id`, `or_key`, `py_date`, `or_id`, `py_method`, `py_amount`, `py_transaction_id`, `py_updated_date`, `py_status`) VALUES
(19, '67eccf7fcce12', '2025-04-02', 19, 'cash', 30, '', '2025-04-02', 'Paid'),
(20, '67eccf7fcce12', '2025-04-02', 20, 'cash', 40, '', '2025-04-02', 'Paid'),
(21, '67eccf7fcce12', '2025-04-02', 21, 'cash', 35, '', '2025-04-02', 'Paid'),
(22, '67ecd0232e59c', '2025-04-02', 22, 'upi', 140, '123123123123', '0000-00-00', 'Paid'),
(23, '67ecd19eb7b1d', '2025-04-02', 23, 'upi', 80, '123123123123', '0000-00-00', 'Paid');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `pd_id` int(10) NOT NULL,
  `ct_id` int(10) NOT NULL,
  `pd_title` varchar(200) NOT NULL,
  `pd_caption` longtext NOT NULL,
  `pd_picture` varchar(200) NOT NULL,
  `pd_price` int(10) NOT NULL,
  `pd_quantity` int(10) NOT NULL,
  `pd_unit_of_measure` varchar(200) NOT NULL,
  `pd_added_date` date NOT NULL,
  `pd_updated_date` date NOT NULL,
  `pd_status` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`pd_id`, `ct_id`, `pd_title`, `pd_caption`, `pd_picture`, `pd_price`, `pd_quantity`, `pd_unit_of_measure`, `pd_added_date`, `pd_updated_date`, `pd_status`) VALUES
(1, 4, 'Tomato', 'Juicy, ripe tomatoes bursting with flavor and freshness. Perfect for adding vibrant color and a healthy dose of vitamins to your salads, sauces, and meals. Enjoy these versatile tomatoes, handpicked to ensure only the best quality reaches your kitchen', 'uploads/products/fresh-tomatoes-with-drops-of-water.jpg', 30, 43, 'Kg', '2024-02-15', '2024-09-05', 'Active'),
(2, 4, 'Onion', 'Rich, flavorful onions that are the heart of countless dishes. Whether you are sautéing, roasting, or serving them raw, our onions add depth and a savory sweetness to any meal. Fresh and full of nutrients, these onions are a staple ingredient in kitchens around the world', 'uploads/products/pngtree-a-pile-of-onion-hd-photography-materials-picture-image_1725560.jpg', 40, 43, 'Kg', '2024-02-16', '2024-09-05', 'Active'),
(3, 4, 'Potato', 'A kitchen essential, these versatile potatoes are ideal for everything from mashing and roasting to frying and boiling. Packed with nutrients and offering a delightful texture, these potatoes are a go-to ingredient for hearty and comforting meals', 'uploads/products/potatoes-888585_640.jpg', 35, 47, 'Kg', '2024-02-16', '2024-09-05', 'Active'),
(4, 3, 'Apple', 'Crisp, sweet, and full of natural goodness, our apples are a delicious and healthy snack. Rich in fiber and antioxidants, they make the perfect addition to your breakfast, lunch, or a quick on-the-go treat. These apples are hand-selected to ensure a burst of freshness with every bite', 'uploads/products/360_F_683984960_9brH3zjFa0dJ2pSSwJjC8AwCntw0EBjQ.jpg', 100, 0, 'Kg', '2024-02-16', '2024-09-05', 'Active'),
(5, 3, 'Orange', 'Bright, juicy oranges packed with Vitamin C, ideal for a refreshing snack or a glass of freshly squeezed juice. Their zesty flavor brings a tangy sweetness to your taste buds, making them perfect for any time of the day. Enjoy the natural goodness and invigorating flavor of these sun-kissed oranges', 'uploads/products/photo-1566206349272-9c29073f6297.jpg', 70, 31, 'Kg', '2024-02-16', '2024-09-05', 'Active'),
(6, 3, 'Kiwi', 'Exotic and tangy, our kiwis are a powerhouse of nutrients, offering a unique blend of tartness and sweetness in every bite. Bursting with Vitamin C, fiber, and antioxidants, they are the perfect addition to smoothies, salads, or simply as a refreshing snack. Experience the vibrant flavor of nature with every kiwi', 'uploads/products/872354.jpg', 15, 86, 'Piece', '2024-02-16', '2024-09-05', 'Active'),
(7, 5, 'Curry leaves', 'Aromatic and flavorful, curry leaves are an essential herb in many traditional dishes, offering a distinctive taste and fragrance. Their subtle, earthy flavor enhances curries, soups, and stews, while providing a range of health benefits, including antioxidants and essential nutrients. Freshly harvested for optimal flavor.', 'uploads/products/Kadi-Patta.jpg', 5, 23, 'Pack', '2024-02-16', '2024-09-05', 'Active'),
(8, 5, 'Coriander leaves', 'Fresh, vibrant coriander leaves that add a burst of herbal freshness to any dish. Perfect for garnishing, seasoning, or blending into sauces, their bright, citrusy flavor enhances everything from salads to curries. Enjoy the fragrant and delicate touch of these handpicked leaves in your culinary creations.', 'uploads/products/corinder_leaves_600x.webp', 10, 14, 'Pack', '2024-02-16', '2024-09-05', 'Active'),
(9, 5, 'Mint leaves', 'Cool, refreshing mint leaves that bring a delightful burst of flavor to drinks, desserts, and savory dishes. With their invigorating aroma and natural cooling effect, these mint leaves are perfect for adding a fresh twist to your recipes. Whether used as a garnish or a key ingredient, mint leaves offer endless culinary possibilities', 'uploads/products/Greenspoon-Kenya-Mint.jpg', 10, 23, 'Pack', '2024-02-16', '2024-09-05', 'Active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`a_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cr_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`ct_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `feedbacks`
--
ALTER TABLE `feedbacks`
  ADD PRIMARY KEY (`fb_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`or_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`py_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`pd_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `a_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cr_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `ct_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `c_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `feedbacks`
--
ALTER TABLE `feedbacks`
  MODIFY `fb_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `or_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `py_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `pd_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
