-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 01, 2026 at 03:38 PM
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
-- Database: `eco_vacation`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `image` varchar(1000) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `birthday` varchar(255) DEFAULT NULL,
  `password` varchar(1000) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `image`, `phone`, `location`, `birthday`, `password`, `email`, `username`) VALUES
(1, 'admin', 'Admin-Profile.png', '8984712930', 'bhubaneswar', '2000-01-01', 'passpass', 'rajeshmahanta2128@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `agent`
--

CREATE TABLE `agent` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `image` varchar(1000) DEFAULT NULL,
  `gender` varchar(225) NOT NULL,
  `license` varchar(225) NOT NULL,
  `tax_number` varchar(225) NOT NULL,
  `description` text NOT NULL,
  `rating` int(11) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `location` varchar(225) DEFAULT NULL,
  `birthday` varchar(225) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `password` varchar(1000) DEFAULT NULL,
  `is_active` int(11) DEFAULT 1,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `agent`
--

INSERT INTO `agent` (`id`, `name`, `image`, `gender`, `license`, `tax_number`, `description`, `rating`, `phone`, `location`, `birthday`, `status`, `password`, `is_active`, `email`, `username`, `created_at`, `updated_at`) VALUES
(1, 'agent', '', 'male', '', '', '', 0, '8984712930', 'Acharya vihar, bhubaneswar', '14 Jul 2005', 1, 'd475515ea9021d7d537d0005d574293f', 1, 'rajeshkumarmahanta2128@gmail.com', 'agent', '2025-07-10 03:53:26', '2025-08-02 05:23:36'),
(4, 'Akash Gouda', '1753769892.png', 'male', 'LIC987654', 'TAX565656', '<p>tk</p>', 2, '2525362514', 'cuttack', '14-05-2025', 1, 'passpass', 1, 'akash@inflexi.com', 'akash', '2025-07-29 06:18:12', '2025-08-31 23:31:25'),
(5, 'Rajesh Mahanta', '', 'male', '', '', '<p>wefwe</p>', 2, '78965641252', 'Bhubaneswer', '2000-01-01', 1, 'passpass', 1, 'rajesh@gmail.com', 'rajesh', '2025-07-29 06:22:52', '2025-08-29 07:29:36'),
(6, 'Abhisek swain', '1756474261.png', 'male', '', '', '<p>EGWER</p>', 0, '8117933884', '', '2000-01-01', 1, 'abhi123', 1, 'swainabhishek914@gmail.com', 'USER', '2025-08-29 07:31:01', '2025-08-29 07:31:01'),
(7, 'Subash', '1756707044.jpg', 'male', 'awrdfghas', 'aerbsare', '<p>akwernoiawejeoine</p>', 5, '1519416598', 'Dubai', '20-12-2022', 1, 'Subash@4422', 1, 'subash.techinical@gmail.com', 'subash.techinical', '2025-08-29 22:37:07', '2025-09-01 00:10:44');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `user_id` int(111) NOT NULL,
  `total_guest` int(11) NOT NULL,
  `babies` int(11) NOT NULL,
  `adult` int(11) NOT NULL,
  `children` int(11) NOT NULL,
  `checkin` varchar(255) NOT NULL,
  `checkout` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `special_request` varchar(1000) NOT NULL,
  `price` varchar(255) NOT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `payment_status` enum('paid','failed','cancel','refund','partially paid') DEFAULT 'partially paid'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `property_id`, `user_id`, `total_guest`, `babies`, `adult`, `children`, `checkin`, `checkout`, `created_at`, `special_request`, `price`, `updated_at`, `payment_status`) VALUES
(1, 16, 1, 1, 0, 0, 0, '1970-01-01', '1970-01-01', '2025-11-23 18:44:56', '', '810', '2025-12-13 22:07:15', 'partially paid'),
(2, 21, 1, 1, 0, 0, 0, '1970-01-01', '1970-01-01', '2025-11-23 18:48:17', '', '810', '2025-07-15 18:48:17', 'partially paid'),
(3, 15, 1, 1, 0, 1, 0, '1970-01-01', '1970-01-01', '2025-04-08 18:51:31', 'wsafasf', '810', '2025-12-14 12:43:09', 'partially paid'),
(4, 21, 2, 1, 0, 1, 0, '1970-01-01', '1970-01-01', '2024-09-18 18:52:17', 'special', '810', '2025-12-14 18:50:25', 'partially paid'),
(5, 24, 1, 1, 0, 1, 0, '23-11-2025', '26-11-2025', '2025-11-23 19:14:01', '', '226.95', '2025-11-23 19:14:01', 'partially paid'),
(6, 18, 1, 1, 0, 1, 0, '24-11-2025', '27-11-2025', '2025-07-11 20:17:27', '', '486', '2025-12-15 21:24:46', 'partially paid'),
(7, 16, 1, 3, 0, 2, 1, '2025-02-10', '2025-02-12', '2025-02-05 10:15:00', 'Near window', '4500', '2025-02-05 10:15:00', 'paid'),
(8, 17, 2, 2, 0, 2, 0, '2025-01-15', '2025-01-18', '2025-02-10 14:30:00', 'Early check-in', '7200', '2025-12-14 18:49:28', 'paid'),
(9, 18, 3, 4, 1, 2, 1, '2024-12-20', '2024-12-25', '2024-12-10 09:45:00', '', '12000', '2024-12-10 09:45:00', 'paid'),
(10, 19, 1, 1, 0, 1, 0, '2024-11-05', '2024-11-06', '2024-07-01 11:00:00', 'Late checkout', '2500', '2025-12-15 21:24:30', 'paid'),
(11, 20, 2, 5, 1, 3, 1, '2024-10-12', '2024-10-15', '2024-06-05 16:20:00', 'Extra mattress', '9800', '2025-12-15 21:24:23', 'paid'),
(12, 21, 3, 2, 0, 2, 0, '2024-09-18', '2024-09-20', '2025-06-10 13:10:00', '', '5600', '2025-12-15 21:25:58', 'paid'),
(13, 22, 1, 6, 2, 3, 1, '2024-08-25', '2024-08-30', '2024-09-15 17:45:00', 'Baby crib needed', '15000', '2025-12-14 18:48:17', 'paid'),
(14, 23, 2, 3, 0, 2, 1, '2024-07-14', '2024-07-16', '2024-07-01 08:30:00', '', '4800', '2024-07-01 08:30:00', 'paid'),
(15, 24, 3, 4, 0, 3, 1, '2024-06-10', '2024-06-14', '2024-06-02 12:00:00', 'High floor room', '8800', '2024-06-02 12:00:00', 'paid'),
(16, 25, 1, 2, 0, 1, 1, '2024-05-05', '2024-05-07', '2024-05-01 10:00:00', '', '3900', '2024-05-01 10:00:00', 'paid'),
(17, 17, 1, 7, 2, 3, 2, '15-12-2025', '20-12-2025', '2025-12-15 09:19:57', 'Late check in', '340', '2025-12-15 09:19:57', 'partially paid'),
(18, 17, 1, 5, 1, 3, 1, '16-12-2025', '20-12-2025', '2025-12-15 21:08:56', '', '272', '2025-12-15 21:08:56', 'partially paid');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `country` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `country`, `city`) VALUES
(2, 'UAE', 'bhubaneswar'),
(3, 'UAE', 'Hatta'),
(4, 'UAE', 'cuttack');

-- --------------------------------------------------------

--
-- Table structure for table `comment`
--

CREATE TABLE `comment` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comment`
--

INSERT INTO `comment` (`id`, `post_id`, `comment`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 11, 'nice', 1, '2025-12-10 15:17:09', '2025-12-10 15:17:09'),
(2, 12, 'ssss', 2, '2025-12-10 15:17:38', '2025-12-10 15:17:38'),
(5, 11, 'grtyhnbfb ', 2, '2025-12-10 16:23:29', '2025-12-10 16:23:29'),
(8, 11, 'szbgvdszfgvdfsz', 2, '2025-12-10 16:25:32', '2025-12-10 16:25:32'),
(9, 14, 'sdvsfvcsfcvsdf', 2, '2025-12-10 16:26:35', '2025-12-10 16:26:35'),
(10, 15, 'aDCXaDFCAFCACX', 2, '2025-12-10 16:27:05', '2025-12-10 16:27:05'),
(11, 14, 'cdxnqawjnqaw qjn djkq', 1, '2025-12-15 03:50:27', '2025-12-15 03:50:27');

-- --------------------------------------------------------

--
-- Table structure for table `contact_quote`
--

CREATE TABLE `contact_quote` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(1000) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_quote`
--

INSERT INTO `contact_quote` (`id`, `name`, `email`, `phone`, `message`, `created_at`, `updated_at`) VALUES
(3, 'Charlie Brown', 'charlie@example.com', '9123456789', 'Interested in a mobile app. Please call.', '2025-08-02 06:53:33', '2025-08-02 06:53:33'),
(5, 'Ethan Hunt', 'ethan@example.com', '8899776655', 'Need consultation for digital marketing.', '2025-08-02 06:53:33', '2025-08-02 06:53:33'),
(6, 'Fiona Green', 'fiona@example.com', '8877665544', 'Requesting a quote for eCommerce development.', '2025-08-02 06:53:33', '2025-08-02 06:53:33'),
(7, 'George Miller', 'george@example.com', '7766554433', 'What are your rates for website maintenance?', '2025-08-02 06:53:33', '2025-08-02 06:53:33'),
(9, 'Rajesh Mahanta', 'rajeshkumarmahanta2128@gmail.com', '06372752054', 'Heyy', '2025-11-21 21:12:03', '2025-11-21 21:12:03');

-- --------------------------------------------------------

--
-- Table structure for table `country`
--

CREATE TABLE `country` (
  `id` int(11) NOT NULL,
  `name` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `country`
--

INSERT INTO `country` (`id`, `name`) VALUES
(1, 'UAE'),
(2, 'India');

-- --------------------------------------------------------

--
-- Table structure for table `forms`
--

CREATE TABLE `forms` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `slug` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_mail` int(11) NOT NULL DEFAULT 0,
  `class_form` varchar(1000) NOT NULL,
  `class_below_form_1` varchar(1000) NOT NULL,
  `class_below_form_2` varchar(1000) NOT NULL,
  `class_upper_input_element` varchar(1000) NOT NULL,
  `class_upper_button` varchar(1000) DEFAULT 'Submit',
  `button_name` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `forms`
--

INSERT INTO `forms` (`id`, `name`, `slug`, `created_at`, `is_mail`, `class_form`, `class_below_form_1`, `class_below_form_2`, `class_upper_input_element`, `class_upper_button`, `button_name`) VALUES
(1, 'contact', 'contact', '2025-11-07 16:06:18', 0, '', '', '', '', '', ''),
(3, 'review', 'review', '2025-11-08 03:59:55', 0, '', '', '', '', '', ''),
(4, 'NotifyProperty', 'notifyproperty', '2025-11-16 12:35:46', 0, 'bg-mode shadow rounded-3 position-relative p-4 pe-md-5 pb-5 pb-md-4 mb-4', 'row g-4 align-items-center justify-content-center', 'col-md-6 col-lg-3', 'form-size-lg form-fs-md', 'col-md-6 col-lg-2 mt-md-auto', 'Notify Me'),
(8, 'Newslatter', 'newslatter', '2025-11-26 17:24:51', 0, '', 'input-group my-email-box', '', '', '', 'Join Our Community'),
(9, 'List Your Property', 'list-your-property', '2025-12-12 17:59:41', 0, 'row g-4', 'col-md-12', '', 'mb-2', 'mt-3', 'List Your Property');

-- --------------------------------------------------------

--
-- Table structure for table `form_fields`
--

CREATE TABLE `form_fields` (
  `id` int(11) NOT NULL,
  `form_id` int(11) DEFAULT NULL,
  `label` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `type` enum('text','email','textarea','select','radio','checkbox') DEFAULT NULL,
  `options` text DEFAULT NULL,
  `required` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `form_fields`
--

INSERT INTO `form_fields` (`id`, `form_id`, `label`, `name`, `type`, `options`, `required`, `sort_order`) VALUES
(1, 1, 'Name', 'name', 'text', '', 1, 0),
(3, 1, 'Email', 'email', 'email', '', 1, 0),
(4, 1, 'Phone', 'phone', 'text', '', 0, 0),
(5, 1, 'Message', 'message', 'textarea', '', 0, 0),
(10, 3, 'Name', 'name', 'text', '', 1, 0),
(11, 3, 'Review', 'review', 'textarea', '', 1, 0),
(12, 4, 'Name', 'name', 'text', '', 1, 0),
(13, 4, 'Email', 'email', 'email', '', 1, 0),
(15, 4, 'Phone', 'phone', 'text', '', 0, 0),
(19, 8, 'Enter Your Email', 'enter_your_email', 'email', '', 1, 0),
(20, 9, 'Full name', 'full_name', 'text', '', 0, 0),
(21, 9, 'Email', 'email', 'email', '', 1, 0),
(22, 9, 'Phone', 'phone', 'text', '', 0, 0),
(23, 9, 'Property Location', 'property_location', 'text', '', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `form_submissions`
--

CREATE TABLE `form_submissions` (
  `id` int(11) NOT NULL,
  `form_id` int(11) DEFAULT NULL,
  `submission_data` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `form_submissions`
--

INSERT INTO `form_submissions` (`id`, `form_id`, `submission_data`, `submitted_at`) VALUES
(1, 1, '{\"name\":\"Rajesh Mahanta\",\"email\":\"rajeshkumarmahanta2128@gmail.com\",\"phone\":\"06372752054\",\"message\":\"Hello\"}', '2025-11-07 16:59:04'),
(2, 2, '{\"full_name\":\"Rajesh Mahanta\",\"email\":\"rajeshkumarmahanta2128@gmail.com\",\"phone\":\"06372752054\",\"property_location\":\"dubai\"}', '2025-11-07 17:03:46'),
(3, 3, '{\"name\":\"Rajesh Mahanta\",\"review\":\"nice try\"}', '2025-11-08 04:01:19'),
(4, 4, '{\"is_mail\":\"0\",\"name\":\"Rajesh Mahanta\",\"email\":\"rajeshkumarmahanta2128@gmail.com\",\"phone\":\"06372752054\"}', '2025-11-16 13:36:20'),
(5, 8, '{\"is_mail\":\"0\",\"enter_your_email\":\"rajeshkumarmahanta2128@gmail.com\"}', '2025-11-26 17:25:22'),
(6, 8, '{\"is_mail\":\"0\",\"enter_your_email\":\"rajeshkumarmahanta2128@gmail.com\"}', '2025-11-26 17:25:52'),
(7, 9, '{\"is_mail\":\"0\",\"full_name\":\"Rajesh Mahanta\",\"email\":\"rajeshkumarmahanta2128@gmail.com\",\"phone\":\"06372752054\",\"property_location\":\"dubai\"}', '2025-12-12 18:17:37');

-- --------------------------------------------------------

--
-- Table structure for table `image_manager`
--

CREATE TABLE `image_manager` (
  `id` int(11) NOT NULL,
  `image` varchar(1000) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `image_manager`
--

INSERT INTO `image_manager` (`id`, `image`, `created_at`) VALUES
(1, '1761417112.jpg', '2025-10-25 20:18:16'),
(3, '1761418227.jpg', '2025-10-25 20:50:27'),
(4, '1761885252.jpg', '2025-10-31 05:34:12'),
(5, '1761906367.jpg', '2025-10-31 11:26:07'),
(6, '1765209200.jpg', '2025-12-08 16:53:20'),
(7, '1765209297.jpg', '2025-12-08 16:54:57'),
(8, '1765209507.jpeg', '2025-12-08 16:58:27'),
(9, '1765209580.jpeg', '2025-12-08 16:59:40');

-- --------------------------------------------------------

--
-- Table structure for table `list_property_quote`
--

CREATE TABLE `list_property_quote` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `list_property_quote`
--

INSERT INTO `list_property_quote` (`id`, `name`, `email`, `phone`, `created_at`) VALUES
(2, 'maabanalata creation', 'maabanalatacreation12@gmail.com', '8117933884', '2025-08-28 15:58:43'),
(3, 'Rajesh Mahanta', 'rajeshkumarmahanta2128@gmail.com', '6372752054', '2025-08-28 15:58:51'),
(4, 'Rajesh Mahanta', 'rajeshkumarmahanta2128@gmail.com', '6372752054', '2025-08-28 15:58:51'),
(5, 'Abhisek Swain', 'mrout3943@gmail.com', '8117933884', '2025-08-29 10:19:00');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `menu_group` varchar(50) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `menu_group`, `name`, `slug`, `url`, `sort_order`, `status`, `created_at`) VALUES
(1, 'header', 'Home', 'home', '', 1, NULL, '2025-12-08 15:06:54'),
(2, 'header', 'About Us', 'about-us', 'about-us', 2, NULL, '2025-12-08 15:06:54'),
(3, 'header', 'Blogs', 'blog', 'blog', 3, NULL, '2025-12-08 15:06:54'),
(4, 'header', 'List Your Property', 'list-your-property', 'list-your-property', 4, NULL, '2025-12-08 15:06:54'),
(5, 'header', 'Contact', 'contact-us', 'contact-us', 5, NULL, '2025-12-08 15:06:54'),
(18, 'header', 'Properties', '/properties', 'properties', 6, NULL, '2025-12-08 15:23:05'),
(19, 'footer1', 'About Us', 'about-us', 'about-us', 0, NULL, '2025-12-08 15:30:52'),
(20, 'footer1', 'List Your Property', 'list-your-property', 'list-your-property', 2, 1, '2025-12-08 15:32:12'),
(21, 'footer1', 'Properties', 'properties', 'properties', 3, 1, '2025-12-08 15:32:37'),
(22, 'footer1', 'Contact Us', 'contact-us', 'contact-us', 4, 1, '2025-12-08 15:32:59'),
(23, 'footer1', 'Blogs', 'blog', 'blog', 5, 1, '2025-12-08 15:33:24'),
(24, 'footer2', ' Privacy Policy', 'privacy-policy', 'privacy-policy', 1, 1, '2025-12-08 15:33:52'),
(25, 'footer2', 'Terms & Conditions', 'terms-conditions', 'terms-conditions', 2, 1, '2025-12-08 15:34:23'),
(26, 'footer2', 'Refund Policy', 'refund-policy', 'refund-policy', 3, 1, '2025-12-08 15:35:00');

-- --------------------------------------------------------

--
-- Table structure for table `newslatter`
--

CREATE TABLE `newslatter` (
  `id` int(11) NOT NULL,
  `email` varchar(1000) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `newslatter`
--

INSERT INTO `newslatter` (`id`, `email`, `created_at`) VALUES
(1, 'rajeshkumarmahanta2128@gmail.com', '2025-08-12 11:49:13'),
(2, 'mrout3943@gmail.com', '2025-08-29 09:55:20'),
(3, 'mrout3943@gmail.com', '2025-08-29 10:08:22'),
(4, 'mrout3943@gmail.com', '2025-08-29 10:09:19'),
(5, 'mrout3943@gmail.com', '2025-08-29 10:10:33');

-- --------------------------------------------------------

--
-- Table structure for table `owners`
--

CREATE TABLE `owners` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `image` varchar(1000) NOT NULL,
  `location` varchar(255) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `properties` varchar(1000) NOT NULL,
  `password` varchar(1000) NOT NULL,
  `description` text NOT NULL,
  `license_number` varchar(255) NOT NULL,
  `tax_number` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `owners`
--

INSERT INTO `owners` (`id`, `name`, `image`, `location`, `mail`, `phone`, `created_at`, `updated_at`, `properties`, `password`, `description`, `license_number`, `tax_number`) VALUES
(1, 'Rajesh Mahanta', 'img_68fe3853edefc.jpg', 'bhubaneswar', 'rajeshkumarmahanta2128@gmail.com', '6372752054', '2025-10-26 20:33:47', '2025-10-26 21:42:24', '[\"16\",\"17\",\"18\",\"19\",\"20\",\"21\"]', 'passpass', '', '', ''),
(3, 'Michael Smith', '', 'Dubai Marina, Dubai', 'michael.smith@example.com', '+971503456789', '2025-10-26 21:44:37', '2025-10-31 10:20:57', '[\"22\"]', 'owner@123', '', '', ''),
(4, 'Fatima Khan', '', 'Business Bay, Dubai', 'fatima.khan@example.com', '+971504567890', '2025-10-26 21:44:37', '2025-10-31 10:20:43', '[\"23\"]', 'fatima321', '', '', ''),
(5, 'David Brown', '', 'Jumeirah Village Circle, Dubai', 'david.brown@example.com', '+971505678901', '2025-10-26 21:44:37', '2025-10-31 10:20:34', '[\"16\"]', 'brown@2024', '', '', ''),
(7, 'Omar Abdullah', '', 'Dubai Creek Harbour, Dubai', 'omar.abdullah@example.com', '+971507890123', '2025-10-26 21:44:37', '2025-10-31 10:20:25', '[\"17\",\"20\"]', 'omar123', '', '', ''),
(9, 'Abhisek swain', '', 'cuttack', 'swainabhisek953@gmail.com', '+971509012345', '2025-10-26 21:44:37', '2025-10-31 10:10:32', '[\"18\",\"20\",\"21\"]', 'abhisek', '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `type` enum('blog','property','page') NOT NULL DEFAULT 'blog',
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `slug` varchar(1000) NOT NULL,
  `short_description` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keywords` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `property_type` varchar(100) DEFAULT NULL,
  `bedrooms` int(3) DEFAULT NULL,
  `bathrooms` int(3) DEFAULT NULL,
  `area` varchar(100) DEFAULT NULL,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `featured` enum('0','1') NOT NULL DEFAULT '0',
  `author` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_featured` enum('yes','no') NOT NULL DEFAULT 'no',
  `display_home` enum('yes','no') NOT NULL,
  `name` varchar(1000) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `slider` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`slider`)),
  `offer_percent` int(11) DEFAULT 0,
  `rating` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `type`, `title`, `subtitle`, `slug`, `short_description`, `content`, `featured_image`, `video_url`, `category_id`, `tags`, `meta_title`, `meta_keywords`, `meta_description`, `address`, `city`, `state`, `country`, `price`, `property_type`, `bedrooms`, `bathrooms`, `area`, `status`, `featured`, `author`, `created_at`, `updated_at`, `is_featured`, `display_home`, `name`, `owner_id`, `slider`, `offer_percent`, `rating`) VALUES
(1, 'page', 'About Us', 'Who We Are', 'about-us', 'Learn about our company and team.', 'We are a trusted property management company providing end-to-end real estate services.', 'img_69089fad27022.jpg', '', 1, 'about, company, team', 'About Us - Property Management', 'property management, about', 'Learn about our property management company and mission.', '', '', '', 'India', 0.00, '', 0, 0, '', 'published', '0', 'Admin', '2025-10-19 23:02:10', '2025-11-15 19:28:03', 'no', 'yes', 'About Us', 0, NULL, 0, ''),
(2, 'page', 'Our Services', 'What We Offer', 'our-services', 'Discover our property management services.', 'We offer property leasing, maintenance, and sales support with professional expertise.', NULL, '', 1, 'services, management', 'Our Services - Property Management', 'property management services', 'Explore our full range of property management and consulting services.', '', '', '', 'India', 0.00, '', 0, 0, '', 'published', '0', 'Admin', '2025-10-19 23:02:10', '2025-11-15 19:28:06', 'yes', 'yes', 'Services', 0, NULL, 0, ''),
(3, 'page', 'Terms & Conditions', '', 'terms-and-conditions', 'Read our terms and conditions.', 'These terms govern your use of our website and services.', '', '', 1, 'terms, conditions', 'Terms & Conditions', 'terms, policy', 'Read our terms of service for property management users.', '', '', '', 'India', 0.00, '', 0, 0, '', 'published', '0', 'Admin', '2025-10-19 23:02:10', '2025-11-15 19:28:09', 'no', 'no', 'Terms & Conditions', 0, NULL, 0, ''),
(4, 'page', 'Privacy Policy', '', 'privacy-policy', 'Understand how we handle your data.', 'We respect your privacy and protect your personal data.', '', '', 1, 'privacy, policy', 'Privacy Policy', 'privacy, data protection', 'Our privacy policy explains how we use and protect your information.', '', '', '', 'India', 0.00, '', 0, 0, '', 'published', '0', 'Admin', '2025-10-19 23:02:10', '2025-11-15 19:28:12', 'no', 'no', 'Privacy Policy', 0, NULL, 0, ''),
(5, 'page', 'Let\'s connect and get to know each other', 'Get in Touch', 'contact-us', 'Reach out to us for property support.', 'Contact our team for inquiries, property listings, and management services.', 'img_692083ac884b4.jpg', '', 1, 'contact, support', 'Contact Us - Property Management', 'contact, help', 'Get in touch with our property management experts today.', '', '', '', 'India', 0.00, '', 0, 0, '', 'published', '1', 'Admin', '2025-10-19 23:02:10', '2025-11-21 20:52:20', 'yes', 'yes', 'Contact', 0, NULL, 0, ''),
(7, 'page', 'properties', 'properties', 'properties', 'properties', 'properties', 'img_6915e3bcbcfad.jpg', '', 1, 'management, rental', 'properties', 'properties', 'properties', '', '', '', 'India', 0.00, '', 0, 0, '', 'published', '1', 'Admin', '2025-10-19 23:02:10', '2025-11-15 19:28:19', 'yes', 'yes', 'properties', 0, NULL, 0, ''),
(8, 'page', 'Earn More with Eco Vacations', 'Licensed Holiday Home Management in Dubai', 'list-your-property', 'List Your Property', '<div class=\"row\">\r\n			<div class=\"col-md-12 mx-auto\">\r\n				<div class=\"vstack gap-3\">\r\n\r\n					<div class=\"card shadow\">\r\n					<!-- Card header START -->\r\n					<div class=\"card-header p-4\">\r\n						<h4 class=\"mb-0\">Why List With Us</h4>\r\n						<!-- Update and author -->\r\n					\r\n					</div>\r\n					<!-- Card header END -->\r\n\r\n					<!-- Card body START -->\r\n					<div class=\"card-body p-4\">\r\n					\r\n						<ul>\r\n							<li>Higher Income – Short-term rentals earn more than long-term tenants.</li>\r\n							<li>Professional Management – Guest check-in, cleaning, and support.</li>\r\n							<li>Fully Licensed – Approved by Dubai Tourism (DTCM compliant).</li>\r\n							<li>First am plate jokes to began to cause a scale. Subjects he prospect elegance followed</li>\r\n							<li> Eco-Friendly Hosting – Sustainable stays that attract modern travelers.</li>\r\n						</ul>\r\n					</div>\r\n					<!-- Card body END -->\r\n\r\n					<!--<div class=\"card-header border-bottom p-4\">-->\r\n					<!--	<h4 class=\"mb-0\">How It Works</h4>-->\r\n						<!-- Update and author -->\r\n					\r\n					<!--</div>-->\r\n					<!-- Card header END -->\r\n\r\n					<!-- Card body START -->\r\n					<!--<div class=\"card-body p-4\">-->\r\n					\r\n					<!--	<ul>-->\r\n					<!--		<li>1. Contact us with your property details</li>-->\r\n					<!--		<li>2. Property inspection & approval.</li>-->\r\n					<!--		<li>3. Setup, photos, and marketing.</li>-->\r\n					<!--		<li>4. You earn hassle-free income.</li>-->\r\n						\r\n					<!--</div>-->\r\n				</div>\r\n\r\n\r\n				</div>\r\n			</div>\r\n		</div>', 'img_693c5004f41f5.jpg', '', 1, 'maintenance, request', 'List Your Property', 'maintenance, support', 'List Your Property', '', '', '', 'India', 0.00, '', 0, 0, '', 'published', '0', 'Admin', '2025-10-19 23:02:10', '2025-12-12 22:55:25', 'no', 'no', 'List Your Property', 0, NULL, 0, ''),
(10, 'page', 'Blog', '', 'blog', 'Read insights and updates.', 'Our blog covers the latest in property trends, maintenance tips, and investment advice.', 'img_690747c7673f9.jpg', '', 1, 'blog, real estate', 'Blog - Property Management', 'property blog', 'Stay informed with our property management insights.', '', '', '', 'India', 0.00, '', 0, 0, '', 'published', '0', 'Admin', '2025-10-19 23:02:10', '2025-11-15 19:28:25', 'yes', 'yes', 'Blog', 0, NULL, 0, ''),
(11, 'blog', 'Top 5 Travel Destinations for 2025', 'Explore the best places to visit this year', 'top-5-travel-destinations-2025', 'Discover five incredible travel destinations to explore in 2025 — from tropical beaches to cultural hotspots.', '<p>As the world reopens and travel surges again, 2025 brings a new wave of adventure seekers looking for the next great destination. Here are our top 5 picks for your bucket list this year.</p>\r\n<h2>1. Bali, Indonesia</h2>\r\n<p>Known for its serene beaches, lush rice terraces, and vibrant culture, Bali remains a top favorite for travelers seeking both adventure and relaxation.</p>\r\n<h2>2. Kyoto, Japan</h2>\r\n<p>Immerse yourself in Japan’s rich history, traditional temples, and stunning cherry blossoms. Kyoto is a photographer’s paradise.</p>\r\n<h2>3. Santorini, Greece</h2>\r\n<p>Famous for its whitewashed buildings and stunning sunsets, Santorini offers unforgettable views and Mediterranean charm.</p>\r\n<h2>4. Queenstown, New Zealand</h2>\r\n<p>For thrill-seekers, Queenstown is the ultimate adventure capital — bungee jumping, skydiving, and breathtaking alpine scenery await.</p>\r\n<h2>5. Paris, France</h2>\r\n<p>Romantic, elegant, and timeless — Paris continues to enchant with its art, architecture, and cuisine.</p>', 'img_68fb5a2ecc222.jpg', NULL, NULL, NULL, 'Top 5 Travel Destinations for 2025', 'travel, destinations, 2025, bali, paris, greece', 'Discover the best places to travel in 2025 for adventure and relaxation — from Bali to Paris.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-10-24 16:01:46', '2025-11-15 19:28:28', 'no', 'yes', '', 0, NULL, 0, ''),
(12, 'blog', 'How to Make Your Home More Eco-Friendly', 'Simple steps to live sustainably', 'how-to-make-your-home-eco-friendly', 'Learn practical and budget-friendly ways to make your home greener and reduce your carbon footprint.', '<p>Going green doesn’t have to be expensive or complicated. Small changes in your daily habits can make a big impact on the environment.</p>\r\n<h2>1. Switch to LED Lighting</h2>\r\n<p>LED bulbs use 80% less energy and last much longer than traditional bulbs.</p>\r\n<h2>2. Save Water</h2>\r\n<p>Fix leaky faucets and install low-flow showerheads to conserve water without sacrificing comfort.</p>\r\n<h2>3. Use Natural Cleaning Products</h2>\r\n<p>Replace harsh chemicals with natural cleaners like vinegar and baking soda — safer for your family and the planet.</p>\r\n<h2>4. Reduce Plastic Use</h2>\r\n<p>Opt for reusable containers, cloth bags, and glass bottles to cut down on waste.</p>\r\n<h2>5. Go Solar</h2>\r\n<p>If possible, install solar panels to reduce electricity costs and carbon emissions.</p>', 'img_68fb5a2218276.jpg', NULL, NULL, NULL, 'How to Make Your Home More Eco-Friendly', 'eco-friendly, home, sustainability, solar, green living', 'Practical tips to make your home sustainable and environmentally friendly.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-10-24 16:01:46', '2025-11-15 19:28:33', 'no', 'yes', '', 0, NULL, 0, ''),
(13, 'blog', 'The Ultimate Guide to Healthy Eating', 'Balanced nutrition for a better life', 'the-ultimate-guide-to-healthy-eating', 'Master the basics of healthy eating with this complete guide to balanced nutrition, meal planning, and mindful eating.', '<p>Eating healthy isn’t about strict diets or deprivation — it’s about feeling good, having energy, and improving your overall health.</p>\r\n<h2>1. Focus on Whole Foods</h2>\r\n<p>Include fruits, vegetables, whole grains, lean proteins, and healthy fats in your meals.</p>\r\n<h2>2. Stay Hydrated</h2>\r\n<p>Drink at least 8 glasses of water daily to keep your body functioning properly.</p>\r\n<h2>3. Practice Portion Control</h2>\r\n<p>Listen to your body’s hunger cues and avoid overeating by using smaller plates.</p>\r\n<h2>4. Limit Processed Foods</h2>\r\n<p>Reduce sugar, salt, and refined carbs — opt for fresh and natural ingredients instead.</p>\r\n<h2>5. Eat Mindfully</h2>\r\n<p>Slow down, enjoy your meals, and appreciate the taste and texture of your food.</p><p><br></p><p><img src=\"http://localhost/eco-vacation-new/admin/uploads/1761303034_amara.jpg\" style=\"width: 25%;\"><br></p>', 'img_68fb5a120ee29.jpg', NULL, NULL, NULL, 'The Ultimate Guide to Healthy Eating', 'health, nutrition, diet, food, wellness', 'A simple guide to balanced nutrition, meal planning, and better health.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-10-24 16:01:46', '2025-11-15 19:28:31', 'no', 'yes', '', 0, NULL, 0, ''),
(14, 'blog', 'Why Digital Marketing is Essential in 2025', 'Stay ahead with the latest marketing trends', 'why-digital-marketing-is-essential-in-2025', 'Discover why digital marketing remains the key to business success in 2025 and how to adapt to new trends.', '<p>As technology continues to evolve, digital marketing has become the backbone of every successful business strategy.</p>\r\n<h2>1. Rise of AI and Automation</h2>\r\n<p>AI-powered tools help personalize customer experiences and automate repetitive marketing tasks.</p>\r\n<h2>2. Video Marketing Dominance</h2>\r\n<p>Short-form videos and live streams are driving engagement like never before.</p>\r\n<h2>3. Social Commerce Growth</h2>\r\n<p>Consumers are shopping directly from social media platforms — integrating sales and content seamlessly.</p>\r\n<h2>4. Voice Search Optimization</h2>\r\n<p>With smart devices on the rise, optimizing for voice search is no longer optional.</p>\r\n<h2>5. Data-Driven Decision Making</h2>\r\n<p>Analytics tools provide deep insights into customer behavior, helping businesses make smarter choices.</p>', 'img_68fb59e9e7072.jpg', NULL, NULL, NULL, 'Why Digital Marketing is Essential in 2025', 'digital marketing, AI, trends, business, 2025', 'Explore 2025 digital marketing trends including AI, automation, and video marketing.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-10-24 16:01:46', '2025-11-15 19:28:35', 'no', 'yes', '', 0, NULL, 0, ''),
(15, 'blog', '10 Productivity Hacks for Busy Professionals', 'Work smarter, not harder', '10-productivity-hacks-for-busy-professionals', 'Boost your efficiency with these 10 proven productivity hacks designed for busy professionals.', '<p>Time is your most valuable asset. Here are 10 practical hacks to help you get more done in less time.</p>\r\n<h2>1. Plan Your Day</h2>\r\n<p>Start every morning with a clear to-do list and set priorities.</p>\r\n<h2>2. Use the Pomodoro Technique</h2>\r\n<p>Work in focused 25-minute intervals with 5-minute breaks to stay sharp.</p>\r\n<h2>3. Eliminate Distractions</h2>\r\n<p>Mute notifications and create a distraction-free workspace.</p>\r\n<h2>4. Batch Similar Tasks</h2>\r\n<p>Group tasks like replying to emails or calls to save time and mental energy.</p>\r\n<h2>5. Learn to Say No</h2>\r\n<p>Focus on tasks that truly matter and align with your goals.</p>\r\n<h2>6. Automate Repetitive Tasks</h2>\r\n<p>Use tools for scheduling, reporting, and data entry automation.</p>\r\n<h2>7. Delegate Effectively</h2>\r\n<p>Don’t try to do everything yourself — share responsibilities.</p>\r\n<h2>8. Take Short Breaks</h2>\r\n<p>Short walks or stretches can boost creativity and reduce stress.</p>\r\n<h2>9. Reflect Daily</h2>\r\n<p>End your day by reviewing achievements and planning improvements.</p>\r\n<h2>10. Prioritize Sleep</h2>\r\n<p>A well-rested mind performs better — productivity starts with good sleep.</p>', 'img_68fb59d91ae99.jpg', NULL, NULL, NULL, '10 Productivity Hacks for Busy Professionals', 'productivity, work, business, focus, time management', 'Simple and effective productivity hacks for busy professionals to improve efficiency.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-10-24 16:01:46', '2025-11-15 19:28:38', 'no', 'yes', '', 0, NULL, 0, ''),
(16, 'property', 'Luxury Marina View Apartment', '1 Bedroom Apartment in Dubai Marina', 'luxury-marina-view-apartment', 'Stunning 1-bedroom apartment overlooking Dubai Marina.', 'Spacious apartment with modern design, balcony, and full marina view.', 'img_69048f32a3321.jpg', 'https://youtu.be/ursoH4LlsrA?si=QCk8JEtxGGLbR_ad', 1, 'marina,apartment,luxury', 'Dubai Marina Apartment', 'marina,apartment', '1-bedroom apartment with marina view.', 'Jumeirah Beach Residence - Beach Walk, Jumeirah Beach Residence', 'Dubai', 'Dubai', 'UAE', 275.00, 'Apartment', 1, 1, '850 sq.ft', 'published', '1', 'Admin', '2025-10-25 20:11:17', '2025-11-22 11:58:50', 'yes', 'yes', 'Luxury Marina View Apartment', 0, NULL, 5, ''),
(17, 'property', 'Palm Jumeirah Beach Villa', '5 Bedroom Villa with Private Beach', 'palm-jumeirah-beach-villa', 'Exclusive villa with beach access and skyline view.', 'Fully furnished 5-bedroom villa in Palm Jumeirah.', 'img_69060b72f20a4.jpg', '', 2, 'villa,palm,luxury', 'Palm Beach Villa', 'villa,luxury', '5-bedroom beachfront villa in Dubai.', 'Palm Jumeirah, Dubai', 'Dubai', 'Dubai', 'UAE', 68.00, 'Villa', 5, 6, '8200 sq.ft', 'published', '1', 'Admin', '2025-10-25 20:11:17', '2025-11-15 20:33:49', 'yes', 'yes', 'Palm Jumeirah Beach Villa', 0, NULL, 0, ''),
(18, 'property', 'Downtown Dubai Studio', 'Studio Apartment near Burj Khalifa', 'downtown-dubai-studio', 'Modern studio in the heart of Downtown Dubai.', 'Ideal for professionals, close to Dubai Mall.', 'img_69188a540bc14.jpg', '', 3, 'downtown,studio', 'Downtown Studio Apartment', 'studio,dubai', 'Cozy downtown studio apartment near major attractions.', 'Downtown Dubai', 'Dubai', 'Dubai', 'UAE', 180.00, 'Studio Apartment', 0, 1, '500 sq.ft', 'published', '0', 'Admin', '2025-10-25 20:11:17', '2025-11-15 20:33:39', 'no', 'yes', 'Downtown Dubai Studio', 0, '[\"slider_69060b7f58fbb.jpg\",\"slider_69060b7f5a206.jpg\",\"slider_69060b7f5aec9.jpg\",\"slider_69060b7f5c28c.jpg\",\"slider_69060b7f5dbe6.jpg\"]', 10, '4.5'),
(19, 'property', 'Jumeirah Golf Estates Villa', '4 Bedroom Villa with Golf View', 'jumeirah-golf-estates-villa', 'Elegant 4-bedroom villa with golf course views.', 'Spacious interiors and private garden.', 'img_69188a7c62356.jpg', '', 4, 'golf,villa,luxury', 'Golf Estates Villa', 'villa,golf', 'Golf-view villa with modern amenities.', 'Jumeirah Golf Estates, Dubai', 'Dubai', 'Dubai', 'UAE', 215.00, 'Villa', 4, 5, '6200 sq.ft', 'published', '1', 'Admin', '2025-10-25 20:11:17', '2025-11-15 20:33:28', 'yes', 'no', 'Jumeirah Golf Estates Villa', 0, NULL, 0, '4'),
(20, 'property', 'Business Bay Office Space', 'Furnished Office with Canal View', 'business-bay-office-space', 'Premium office space in Business Bay.', 'Ready-to-move office with modern amenities.', 'img_69188a8a252d6.jpg', '', 5, 'office,business', 'Business Bay Office', 'office,commercial', 'Furnished office with stunning canal view.', 'Business Bay, Dubai', 'Dubai', 'Dubai', 'UAE', 48.00, 'Office Space', 0, 2, '1300 sq.ft', 'published', '0', 'Admin', '2025-10-25 20:11:17', '2025-11-15 20:33:18', 'no', 'no', 'Business Bay Office Space', 0, NULL, 5, '4.5'),
(21, 'property', 'Dubai Hills Family Villa', '3 Bedroom Villa in Dubai Hills Estate', 'dubai-hills-family-villa', 'Perfect home for families in Dubai Hills.', 'Modern design, green views, near schools and parks.', 'img_69188a5cc0183.jpg', '', 6, 'villa,family', 'Dubai Hills Villa', 'villa,family', '3-bedroom family villa in Dubai Hills Estate.', 'Dubai Hills Estate, Dubai', 'Dubai', 'Dubai', 'UAE', 135.00, 'Villa', 3, 4, '3100 sq.ft', 'published', '1', 'Admin', '2025-10-25 20:11:17', '2025-11-15 20:32:57', 'yes', 'yes', 'Dubai Hills Family Villa', 0, NULL, 0, ''),
(22, 'property', 'Creek Harbour Apartment', '2 Bedroom Waterfront Apartment', 'creek-harbour-apartment', 'Waterfront apartment with skyline view.', 'Located in Dubai Creek Harbour, ideal for investors.', 'img_69188a678743e.jpg', '', 7, 'creek,apartment', 'Creek Harbour Apartment', 'apartment,waterfront', '2-bedroom apartment in Dubai Creek Harbour.', 'Dubai Creek Harbour, Dubai', 'Dubai', 'Dubai', 'UAE', 41.00, 'Apartment', 2, 2, '1200 sq.ft', 'published', '1', 'Admin', '2025-10-25 20:11:17', '2025-11-15 20:32:47', 'yes', 'no', 'Creek Harbour Apartment', 0, '[\"slider_6904de6492322.jpg\",\"slider_6904de649281d.jpg\",\"slider_6904de6492b9c.jpg\",\"slider_6904de6492e54.jpg\",\"slider_6904de64933b8.jpg\",\"slider_6904de64938c7.jpg\",\"slider_6904de6493e1d.jpg\"]', 0, '4.5'),
(23, 'property', 'Bluewaters Island Penthouse', '3 Bedroom Penthouse with Sea View', 'bluewaters-island-penthouse', 'Exclusive penthouse with Ain Dubai view.', 'Ultra-luxury penthouse with smart home features.', 'img_69188a70cddd3.jpg', '', 8, 'penthouse,luxury', 'Bluewaters Penthouse', 'penthouse,luxury', 'Luxury penthouse in Bluewaters Island.', 'Bluewaters Island, Dubai', 'Dubai', 'Dubai', 'UAE', 90.00, 'Penthouse', 3, 4, '4500 sq.ft', 'published', '1', 'Admin', '2025-10-25 20:11:17', '2025-11-15 20:32:32', 'yes', 'yes', 'Bluewaters Island Penthouse', 0, '[\"slider_6904df25cd78d.jpg\",\"slider_6904df25cdd60.jpg\",\"slider_6904df25ce291.jpg\",\"slider_6904df25ce6b4.jpg\",\"slider_6904df25ceb0e.jpg\",\"slider_6904df25cf02a.jpg\",\"slider_6904df25cf478.jpg\"]', 0, '3'),
(24, 'property', 'Arabian Ranches Townhouse', '3 Bedroom Townhouse with Garden', 'arabian-ranches-townhouse', 'Charming townhouse in Arabian Ranches.', 'Modern interiors, private garden, and community pool.', 'img_69188a4907d54.jpg', '', 9, 'townhouse,ranches', 'Arabian Ranches Townhouse', 'townhouse,villa', '3-bedroom townhouse with green space.', 'Arabian Ranches, Dubai', 'Dubai', 'Dubai', 'UAE', 89.00, 'Townhouse', 3, 3, '2800 sq.ft', 'published', '0', 'Admin', '2025-10-25 20:11:17', '2025-11-16 21:22:57', 'no', 'yes', 'Arabian Ranches Townhouse', 0, '[\"slider_6904df163cb55.jpg\",\"slider_6904df163cf76.jpg\",\"slider_6904df163d696.jpg\"]', 15, '4.5'),
(25, 'property', 'Dubai Silicon Oasis Apartment', '2 Bedroom Affordable Apartment', 'dubai-silicon-oasis-apartment', 'Affordable and modern apartment in DSO.', 'Family-friendly building with all amenities.', 'img_68fcec77b4277.jpeg', '', 10, 'apartment,affordable', 'Silicon Oasis Apartment', 'apartment,affordable', 'Affordable 2-bedroom apartment in Dubai Silicon Oasis.', 'Dubai Silicon Oasis, Dubai', 'Dubai', 'Dubai', 'UAE', 214.00, 'Apartment', 2, 2, '1100 sq.ft', 'published', '0', 'Admin', '2025-10-25 20:11:17', '2025-11-15 20:32:11', 'no', 'no', 'Dubai Silicon Oasis Apartment', 0, '[\"slider_6904dc61e7b5d.jpg\",\"slider_6904dc61e8097.jpg\",\"slider_6904dc61e86cb.jpg\",\"slider_6904dc61e8c04.jpg\"]', 0, '4.5'),
(26, 'page', 'Home', 'Home', 'home', 'Home', '<p>Home</p>', '', '', NULL, NULL, 'Home', 'Home', 'Home', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-11-01 20:39:56', '2025-11-15 19:28:52', 'no', 'yes', 'Home', 0, NULL, 0, ''),
(27, 'page', 'error', '', 'error', '', '<div class=\"container\">\r\n<div class=\"row justify-content-center\">\r\n<div class=\"col-md-8 col-lg-6 text-center\">\r\n<div class=\"card shadow-sm border-0\">\r\n<div class=\"card-body p-5\">\r\n<h1 class=\"display-1 fw-bold text-primary\">404</h1>\r\n<h2 class=\"h4 mb-3\">Page not found</h2>\r\n<p class=\"text-muted mb-4\">Sorry — the page you were looking for doesn\'t exist or has been moved.</p>\r\n\r\n\r\n<div class=\"d-flex justify-content-center gap-2 mb-4\">\r\n<a href=\"/\" class=\"btn btn-primary btn-lg\">Go to homepage</a>\r\n<a href=\"javascript:history.back()\" class=\"btn btn-outline-secondary btn-lg\">Go back</a>\r\n</div>\r\n\r\n\r\n\r\n</div>\r\n\r\n</div>\r\n</div>\r\n</div></div>', '', '', NULL, NULL, '', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-11-02 17:28:06', '2025-11-15 19:28:56', 'no', 'yes', 'error', 0, NULL, 0, ''),
(28, 'page', 'Register', 'Register', 'register', '', '<p>Register</p>', NULL, '', NULL, NULL, 'Register', 'Register', 'Register', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-11-08 10:46:36', '2025-11-15 19:28:54', 'no', 'yes', 'Register', 0, NULL, 0, ''),
(29, 'page', 'Login', 'Login', 'login', 'Login', '<p>Login</p>', NULL, '', NULL, NULL, 'Login', 'Login', 'Login', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-11-08 23:56:32', '2025-11-15 19:29:00', 'no', 'yes', 'Login', 0, NULL, 0, ''),
(30, 'page', 'profile', 'profile', 'profile', 'profile', '<p>profile</p>', '', '', NULL, NULL, 'profile', 'profile', 'profile', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-11-09 22:10:14', '2025-12-13 19:53:59', 'no', 'yes', 'profile', 0, NULL, 0, ''),
(31, 'page', 'Owner Profile', 'Owner Profile', 'owner-profile', 'Owner Profile', '<p>Owner Profile</p>', NULL, '', NULL, NULL, 'Owner Profile', 'Owner Profile', 'Owner Profile', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-11-22 18:06:11', '2025-11-22 18:06:11', 'no', 'yes', 'Owner Profile', 0, NULL, 0, ''),
(32, 'page', 'My Booking', 'My Booking', 'my-booking', 'My Booking', '<p>My Booking</p>', NULL, '', NULL, NULL, 'My Booking', 'My Booking', 'My Booking', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-11-22 20:52:06', '2025-11-22 20:52:06', 'no', 'yes', 'My Booking', 0, NULL, 0, ''),
(33, 'page', 'booking', 'booking', 'booking', 'booking', '<p>booking</p>', NULL, '', NULL, NULL, 'booking', 'booking', 'booking', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-11-22 22:43:38', '2025-11-22 22:43:38', 'no', 'yes', 'booking', 0, NULL, 0, ''),
(34, 'page', 'Booking Success', 'Booking Success', 'booking-success', 'Booking Success', '<p>Booking Success</p>', NULL, '', NULL, NULL, 'Booking Success', 'Booking Success', 'Booking Success', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-11-23 18:30:31', '2025-11-23 18:30:31', 'no', 'yes', 'Booking Success', 0, NULL, 0, ''),
(35, 'page', 'My Properties', '', 'my-properties', '', '', '', '', NULL, NULL, 'My Properties', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-12-13 23:35:49', '2025-12-14 13:29:03', 'no', 'yes', 'My Properties', 0, NULL, 0, ''),
(36, 'page', 'My Property Booking', 'My Property Booking', 'property-bookings', '', '', '', '', NULL, NULL, 'My Property Booking', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-12-14 12:20:16', '2025-12-14 13:29:57', 'no', 'yes', 'My Property Booking', 0, NULL, 0, ''),
(37, 'page', 'Booking Details', 'Booking Details', 'booking-details', '', '', '', '', NULL, NULL, 'Booking Details', '', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'published', '0', '', '2025-12-14 13:22:27', '2025-12-14 13:29:44', 'no', 'yes', 'Booking Details', 0, NULL, 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `post_category`
--

CREATE TABLE `post_category` (
  `id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_for` enum('blog','property','page') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `post_category`
--

INSERT INTO `post_category` (`id`, `category_name`, `category_for`) VALUES
(1, 'Residential', 'property'),
(2, 'Commercial', 'property'),
(3, 'Industrial', 'property'),
(4, 'Agricultural', 'property'),
(5, 'Luxury', 'property'),
(6, 'Studio Apartment', 'property'),
(7, 'Villa', 'property'),
(8, 'Plot / Land', 'property'),
(9, 'Farmhouse', 'property'),
(10, 'Penthouse', 'property');

-- --------------------------------------------------------

--
-- Table structure for table `property_signup`
--

CREATE TABLE `property_signup` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `location` varchar(1000) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `property_signup`
--

INSERT INTO `property_signup` (`id`, `name`, `email`, `phone`, `location`, `created_at`) VALUES
(1, 'Abhisek swain', 'swainabhishek914@gmail.com', '8117933884', '', '2025-08-29 09:42:46'),
(2, 'Abhisek swain', 'swainabhishek914@gmail.com', '08117933884', 'Kendrapada', '2025-08-29 10:14:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `image` varchar(1000) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `birthday` varchar(225) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(1000) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `image`, `phone`, `nationality`, `gender`, `birthday`, `address`, `password`, `status`, `email`, `username`, `created_at`, `updated_at`) VALUES
(1, 'Rajesh Mahanta', 'img_6921ceb959fc4.jpg', '8984712930', 'indian', 'Male', '5-11-2025', 'bhubaneswar,acharya vihar', 'passpass', 'active', 'rajeshkumarmahanta2128@gmail.com', 'rajeshmahanta317', '2025-11-08 23:07:18', '2025-11-22 20:24:49'),
(2, 'Abhisek Swain', 'img_693eaf74b46a6.avif', '8984712930', 'indian', 'Male', '5-11-2025', 'ocac tower, acharya vihar, Bhubaneswar, Odisha 751001\r\nSachivalaya Marg, vihar, planetarium', 'Abhisek@123', 'active', 'abhisek@gmail.com', 'abhisekswain400', '2025-11-08 23:54:59', '2025-12-14 18:07:08'),
(3, 'Akash Gouda', 'img_69174ffe7b678.jpg', '9876543212', 'indian', 'Male', '2002-01-01', 'koraput, odisha', 'Akash@123', 'active', 'akash@gmail.com', 'akashgouda167', '2025-11-09 21:39:37', '2025-11-14 21:21:26');

-- --------------------------------------------------------

--
-- Table structure for table `website_settings`
--

CREATE TABLE `website_settings` (
  `id` int(11) NOT NULL,
  `site_name` varchar(255) DEFAULT NULL,
  `header_logo` varchar(255) DEFAULT NULL,
  `footer_logo` varchar(255) DEFAULT NULL,
  `favicon` varchar(255) DEFAULT NULL,
  `footer_text` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(50) DEFAULT NULL,
  `copyright_text` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `address` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `website_settings`
--

INSERT INTO `website_settings` (`id`, `site_name`, `header_logo`, `footer_logo`, `favicon`, `footer_text`, `meta_title`, `meta_description`, `meta_keywords`, `contact_email`, `contact_phone`, `copyright_text`, `created_at`, `updated_at`, `address`) VALUES
(1, 'eco vacation', 'header-logo.png', 'img_690752bc655da.png', 'favicon.png', 'Eco Vacations – Sustainable stays in Dubai, where comfort meets care for the planet.', 'eco vacation', 'eco vacation', 'eco vacation', 'info@ecovacations.ae', '+971 52 469 2966', 'Copyrights ©2025 Eco Vacations. Build by streamlinesolutions.ltd.', '2025-07-10 09:43:54', '2025-11-02 08:21:57', 'Smark 2 Bldg, 1st Floor, Ras Al Khor Industrial 2, Dubai-UAE Dubai, United Arab Emirates');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `agent`
--
ALTER TABLE `agent`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_quote`
--
ALTER TABLE `contact_quote`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `country`
--
ALTER TABLE `country`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `forms`
--
ALTER TABLE `forms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `form_fields`
--
ALTER TABLE `form_fields`
  ADD PRIMARY KEY (`id`),
  ADD KEY `form_id` (`form_id`);

--
-- Indexes for table `form_submissions`
--
ALTER TABLE `form_submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `image_manager`
--
ALTER TABLE `image_manager`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `list_property_quote`
--
ALTER TABLE `list_property_quote`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newslatter`
--
ALTER TABLE `newslatter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `owners`
--
ALTER TABLE `owners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug_unique` (`slug`) USING HASH,
  ADD KEY `type_index` (`type`),
  ADD KEY `status_index` (`status`),
  ADD KEY `category_index` (`category_id`);

--
-- Indexes for table `post_category`
--
ALTER TABLE `post_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `property_signup`
--
ALTER TABLE `property_signup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `website_settings`
--
ALTER TABLE `website_settings`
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
-- AUTO_INCREMENT for table `agent`
--
ALTER TABLE `agent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `comment`
--
ALTER TABLE `comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contact_quote`
--
ALTER TABLE `contact_quote`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `country`
--
ALTER TABLE `country`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `forms`
--
ALTER TABLE `forms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `form_fields`
--
ALTER TABLE `form_fields`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `form_submissions`
--
ALTER TABLE `form_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `image_manager`
--
ALTER TABLE `image_manager`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `list_property_quote`
--
ALTER TABLE `list_property_quote`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `newslatter`
--
ALTER TABLE `newslatter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `owners`
--
ALTER TABLE `owners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `post_category`
--
ALTER TABLE `post_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `property_signup`
--
ALTER TABLE `property_signup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `website_settings`
--
ALTER TABLE `website_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `form_fields`
--
ALTER TABLE `form_fields`
  ADD CONSTRAINT `form_fields_ibfk_1` FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
