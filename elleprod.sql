-- phpMyAdmin SQL Dump
-- version 4.2.7.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Jan 07, 2026 at 08:18 AM
-- Server version: 5.6.20-log
-- PHP Version: 5.4.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `elleprod`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminuser`
--

CREATE TABLE IF NOT EXISTS `adminuser` (
`id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `status` enum('active','inactive','blocked') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `adminuser`
--

INSERT INTO `adminuser` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@example.com', '0e7517141fb53f21ee439b355b5a1d0a', 'System Administrator', 'admin', 'active', '2025-09-07 04:32:41', '2025-09-07 04:53:25');

-- --------------------------------------------------------

--
-- Table structure for table `applied_coupons`
--

CREATE TABLE IF NOT EXISTS `applied_coupons` (
`id` int(11) NOT NULL,
  `cart_id` int(11) DEFAULT NULL,
  `coupon_code` varchar(50) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE IF NOT EXISTS `banners` (
`id` int(11) NOT NULL,
  `show_on_home` tinyint(1) NOT NULL DEFAULT '0',
  `status` enum('active','inactive','retired') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `banner_slides`
--

CREATE TABLE IF NOT EXISTS `banner_slides` (
`id` int(11) NOT NULL,
  `banner_id` int(11) NOT NULL,
  `slide_no` tinyint(1) NOT NULL,
  `title` varchar(255) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text,
  `cta_text` varchar(100) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE IF NOT EXISTS `carts` (
`id` int(11) NOT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE IF NOT EXISTS `cart_items` (
`id` int(11) NOT NULL,
  `cart_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `shipping_charge` decimal(10,2) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE IF NOT EXISTS `categories` (
`id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `image_path` varchar(255) DEFAULT NULL,
  `show_in_nav` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image_path`, `show_in_nav`) VALUES
(1, 'Festive Collection', 'This is a collection of exclusive bags for carrying with you on special occasions like Weddings, Birthdays, Rakhi, House Warming, Baby Shower and the like. Also included are bags that will add charm to your clubbing attire.', 'uploads/categories/1759557531_Festive Collection Profile Pic.jpeg', 1),
(2, 'Leather Bags - Women', '100% Pure Leather Bags, made with Premium Leather and top quality fittings and inner lining. Carry them with you and let the Pure Leather add to your overall get up', 'uploads/categories/1759557691_Leather Tote - Maroon.jpg', 1),
(4, 'Leather Accessories', 'Made with premium 100% pure Leather, these Accessories will be a delight to carry with you. Apart from serving the functional need, these are a fashion statement and will enhance your style quotient.', 'uploads/categories/1761980798_Accessories Category.jpg', 1);

-- --------------------------------------------------------

--
-- Table structure for table `classifications`
--

CREATE TABLE IF NOT EXISTS `classifications` (
`id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `value` varchar(100) NOT NULL,
  `show_in_nav` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `classifications`
--

INSERT INTO `classifications` (`id`, `type`, `value`, `show_in_nav`) VALUES
(1, 'Wedding', 'Bridal', 1),
(2, 'Party', 'Party / Clubbing', 1),
(3, 'Party', 'Party / Casual', 1),
(4, 'Wallet', 'Wallets', 1);

-- --------------------------------------------------------

--
-- Table structure for table `compliance_policy`
--

CREATE TABLE IF NOT EXISTS `compliance_policy` (
`id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `display_on_web` enum('Yes','No') DEFAULT 'No',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE IF NOT EXISTS `contact_messages` (
`id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `phone`, `message`, `created_at`) VALUES
(1, 'vcvvcxv', 'vcxv@dsa', '32312312', '321312312312312', '2025-10-10 13:07:25');

-- --------------------------------------------------------

--
-- Table structure for table `corporate_requests`
--

CREATE TABLE IF NOT EXISTS `corporate_requests` (
`id` int(11) NOT NULL,
  `company` varchar(150) NOT NULL,
  `contact_name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `quantity` int(11) DEFAULT '0',
  `budget` varchar(100) DEFAULT NULL,
  `message` text,
  `csv_path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Pending','Served') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `corporate_requests`
--

INSERT INTO `corporate_requests` (`id`, `company`, `contact_name`, `email`, `phone`, `quantity`, `budget`, `message`, `csv_path`, `created_at`, `status`) VALUES
(1, 'Cloudy Course', 'uday deshpande', 'archerubd@gmail.com', '07411275974', 125, '134', '434343432432432', '', '2025-10-28 23:35:16', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE IF NOT EXISTS `coupons` (
`id` int(11) NOT NULL,
  `code` varchar(50) NOT NULL,
  `type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount` decimal(10,2) NOT NULL,
  `min_order` decimal(10,2) DEFAULT '0.00',
  `expiry_date` date DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `coupon_logs`
--

CREATE TABLE IF NOT EXISTS `coupon_logs` (
`id` int(11) NOT NULL,
  `coupon_id` int(11) NOT NULL,
  `action` enum('modify','withdraw') NOT NULL,
  `reason` text,
  `performed_by` varchar(100) DEFAULT 'admin',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE IF NOT EXISTS `items` (
`id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE IF NOT EXISTS `orders` (
`id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tracking_id` varchar(50) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `shipping` decimal(10,2) NOT NULL,
  `gst` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `ordernote` text,
  `billing_name` varchar(200) DEFAULT NULL,
  `billing_email` varchar(150) DEFAULT NULL,
  `billing_phone` varchar(50) DEFAULT NULL,
  `billing_address` varchar(255) DEFAULT NULL,
  `billing_city` varchar(100) DEFAULT NULL,
  `billing_postcode` varchar(20) DEFAULT NULL,
  `shipping_address` varchar(255) DEFAULT NULL,
  `shipping_city` varchar(100) DEFAULT NULL,
  `shipping_postcode` varchar(20) DEFAULT NULL,
  `status` enum('pending','processing','shipped','in_transit','to_be_picked','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `tracking_id`, `subtotal`, `shipping`, `gst`, `total`, `ordernote`, `billing_name`, `billing_email`, `billing_phone`, `billing_address`, `billing_city`, `billing_postcode`, `shipping_address`, `shipping_city`, `shipping_postcode`, `status`, `created_at`) VALUES
(4, 2, 'TRK966608', '1780.00', '300.00', '104.00', '2184.00', '', 'uday d', 'u@u', '7411275974', 'fsdf', 'fdsfdfd', 'fdsfdsfsdfds', 'fsdf', 'fdsfdfd', 'fdsfdsfsdfds', 'pending', '2025-10-10 08:04:28'),
(5, 3, 'TRK151458', '2350.00', '0.00', '0.00', '2350.00', '', 'dsad dsad', 'dd@dsa', '3232312', '321321321', '3213213213', '32321312323', '321321321', '3213213213', '32321312323', 'pending', '2025-10-11 05:35:08');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE IF NOT EXISTS `order_items` (
`id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(200) NOT NULL,
  `color` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL,
  `line_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `color`, `price`, `qty`, `line_total`) VALUES
(1, 4, 23, 'Velvet Pista Wings', NULL, '890.00', 2, '1780.00'),
(2, 5, 55, 'Studded Cocktail Clutch - Golden', NULL, '2350.00', 1, '2350.00');

-- --------------------------------------------------------

--
-- Table structure for table `order_logs`
--

CREATE TABLE IF NOT EXISTS `order_logs` (
`id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `admin_name` varchar(150) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `note` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE IF NOT EXISTS `payments` (
`id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `payment_method` enum('cod','upi','credit','debit','netbanking') NOT NULL,
  `payment_mode` varchar(50) DEFAULT NULL,
  `payment_status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `amount` decimal(10,2) NOT NULL,
  `refunded_amount` decimal(10,2) NOT NULL DEFAULT '0.00',
  `refunded_at` timestamp NULL DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `txn_date` date DEFAULT NULL,
  `txn_time` time DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `payment_mode`, `payment_status`, `amount`, `refunded_amount`, `refunded_at`, `transaction_id`, `txn_date`, `txn_time`, `created_at`) VALUES
(3, 4, 'upi', 'UPI QR', '', '0.00', '0.00', NULL, 'eewewqewqwq', '1111-11-11', '11:11:00', '2025-10-10 08:04:28'),
(4, 5, 'cod', 'COD', 'pending', '0.00', '0.00', NULL, 'COD98229524', '0000-00-00', '00:00:00', '2025-10-11 05:35:08');

-- --------------------------------------------------------

--
-- Table structure for table `payment_logs`
--

CREATE TABLE IF NOT EXISTS `payment_logs` (
`id` int(11) NOT NULL,
  `payment_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `admin_name` varchar(150) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `note` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `payment_settings`
--

CREATE TABLE IF NOT EXISTS `payment_settings` (
`id` int(11) NOT NULL,
  `payment_gateway` varchar(100) NOT NULL,
  `api_key` varchar(255) NOT NULL,
  `api_secret` varchar(255) NOT NULL,
  `mode` enum('Live','Test') NOT NULL DEFAULT 'Test',
  `status` enum('Enabled','Disabled') NOT NULL DEFAULT 'Disabled',
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `personalisation_requests`
--

CREATE TABLE IF NOT EXISTS `personalisation_requests` (
`id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `service` varchar(100) NOT NULL,
  `product_ref` varchar(100) DEFAULT NULL,
  `details` text,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` enum('Pending','Served') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `personalisation_requests`
--

INSERT INTO `personalisation_requests` (`id`, `name`, `email`, `phone`, `service`, `product_ref`, `details`, `file_path`, `created_at`, `status`) VALUES
(1, 'uday deshpande', 'archerubd@gmail.com', '07411275974', 'Monogramming', 'fefdfds', 'fdfdsfdfds', '', '2025-10-28 23:34:22', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `privacy_policy`
--

CREATE TABLE IF NOT EXISTS `privacy_policy` (
`id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `display_on_web` enum('Yes','No') NOT NULL DEFAULT 'No',
  `updated_at` datetime NOT NULL
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `privacy_policy`
--

INSERT INTO `privacy_policy` (`id`, `title`, `content`, `display_on_web`, `updated_at`) VALUES
(1, 'Privacy Policy ', '<h2>Privacy Policy</h2>\r\n\r\n<p>Elegant &bull; Handcrafted &bull; Timeless</p>\r\n\r\n<h3>Overview</h3>\r\n\r\n<p>This website is owned and operated by&nbsp;<strong>Unnati Gifts</strong>, which owns the brand&nbsp;<strong>Elleishka</strong>. Throughout the site, the terms &ldquo;we&rdquo;, &ldquo;us&rdquo; and &ldquo;our&rdquo; refer to Unnati Gifts and its brand Elleishka. All services and information are offered on the condition of your acceptance of all terms, policies, and notices.</p>\r\n\r\n<h3>Consent</h3>\r\n\r\n<p>When you provide us information to complete a transaction, we imply your consent to collect and use it for that specific purpose. For secondary purposes (e.g., marketing), we will seek your express consent or provide an option to refuse. You may withdraw consent anytime by contacting us at info<a href="mailto:placeholder@elleishka.in">@elleishka.in</a>.</p>\r\n\r\n<h3>Disclosure</h3>\r\n\r\n<p>We may disclose your personal information if required by law or if you violate our Terms of Service.</p>\r\n\r\n<h3>Payment</h3>\r\n\r\n<p>We use&nbsp;<strong>PayU</strong>&nbsp;for processing payments and do not store your card details. Payment data is encrypted under PCI-DSS standards and retained only as long as needed for the transaction. PayU and our gateways comply with PCI-DSS standards (Visa, MasterCard, Amex, Discover). For details, review PayU&rsquo;s terms and privacy policies.</p>\r\n\r\n<h3>Personal Information We Collect</h3>\r\n\r\n<ul>\r\n	<li>Contact details: name, addresses, phone, email.</li>\r\n	<li>Financial info: credit/debit card, account numbers, payment confirmations.</li>\r\n	<li>Account info: username, password, security settings.</li>\r\n	<li>Transaction info: viewed, purchased, returned, exchanged items.</li>\r\n	<li>Communications: support inquiries and correspondence.</li>\r\n	<li>Device info: browser, IP address, identifiers.</li>\r\n	<li>Usage info: interactions, navigation, activity history.</li>\r\n</ul>\r\n\r\n<h3>Sources of Personal Information</h3>\r\n\r\n<ul>\r\n	<li>Directly from you (account creation, purchases, communication).</li>\r\n	<li>Automatically through cookies, devices, and browsing activity.</li>\r\n	<li>From service providers performing tasks on our behalf.</li>\r\n	<li>From partners or other third parties.</li>\r\n</ul>\r\n\r\n<h3>How We Use Personal Information</h3>\r\n\r\n<ul>\r\n	<li>Provide, tailor, and improve services (orders, returns, accounts, preferences).</li>\r\n	<li>Marketing and advertising (emails, promotions, targeted ads).</li>\r\n	<li>Security and fraud prevention (authentication, risk monitoring).</li>\r\n	<li>Customer support and relationship management.</li>\r\n	<li>Legal compliance and dispute handling.</li>\r\n</ul>\r\n\r\n<h3>How We Disclose Personal Information</h3>\r\n\r\n<ul>\r\n	<li>With Shopify, vendors, and service providers (IT, shipping, payment, storage).</li>\r\n	<li>With business and marketing partners (advertising and promotions).</li>\r\n	<li>When directed/consented by you (shipping, social media integrations).</li>\r\n	<li>With affiliates or within our corporate group.</li>\r\n	<li>For business transactions (merger, acquisition, bankruptcy).</li>\r\n	<li>As required by law, or to protect rights and security.</li>\r\n</ul>\r\n\r\n<h3>Third-Party Services</h3>\r\n\r\n<p>Third-party providers only collect/use data necessary for services (couriers, payments). Each provider has its own privacy policy &mdash; review before transactions. Your data may be subject to laws of the provider&rsquo;s jurisdiction. Once you leave our website or are redirected, this Privacy Policy no longer applies.</p>\r\n\r\n<h3>Third-Party Websites &amp; Links</h3>\r\n\r\n<p>Our site may contain links to unaffiliated websites &mdash; review their policies independently. We are not responsible for privacy, accuracy, or security of external sites. Public/semi-public info shared on third-party platforms may be viewable by others.</p>\r\n\r\n<h3>Security</h3>\r\n\r\n<p>We follow industry best practices to protect personal information against loss, misuse, unauthorized access, disclosure, alteration, or destruction.</p>\r\n\r\n<h3>Cookies</h3>\r\n\r\n<p>We use cookies to power, improve, and analyze site usage. For details, see Shopify&rsquo;s Cookie Policy. Cookies help remember preferences, run analytics, and personalize ads. You may block cookies in your browser, but this may affect functionality.</p>\r\n\r\n<h3>Age of Consent</h3>\r\n\r\n<p>By using this site, you confirm you are at least the age of majority as per Indian laws, or have consented on behalf of your dependents.</p>\r\n\r\n<h3>Retention &amp; Disposal</h3>\r\n\r\n<p>We retain customer data only as long as necessary to fulfil services. You may request deletion; we will respond within 30 days. We may retain data for legal obligations, disputes, and enforcement.</p>\r\n\r\n<h3>Changes to This Privacy Policy</h3>\r\n\r\n<p>We reserve the right to modify the policy anytime. Material changes will be notified on this page. If acquired/merged, data may be transferred to new owners.</p>\r\n\r\n<h3>General Exceptions</h3>\r\n\r\n<p>If required by law, to secure systems, conduct business, or enforce rights, we may intercept, disclose, monitor, or store personal data without prior notice, as prescribed by law. We may share necessary data with third parties solely for service delivery.</p>\r\n\r\n<h3>Questions &amp; Contact Information</h3>\r\n\r\n<p>To access, correct, amend, or delete personal information, or for complaints and more details, contact our Grievance Officer at: info<a href="mailto:placeholder@elleishla.in">@elleishla.in</a>.</p>\r\n', 'No', '2025-09-17 21:35:58');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE IF NOT EXISTS `products` (
`id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `subcategory_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `opening_stock` int(11) DEFAULT '0',
  `quantity` int(11) DEFAULT '0',
  `strike_price` decimal(10,2) DEFAULT NULL,
  `shipping_threshold` decimal(10,2) DEFAULT '0.00',
  `shipping_charge` decimal(10,2) DEFAULT '0.00',
  `sku` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `stock_status` varchar(50) NOT NULL DEFAULT 'in-stock',
  `return_policy` varchar(50) NOT NULL DEFAULT 'no-returns',
  `usp` text,
  `specifications` text,
  `remarks` text,
  `material` varchar(255) DEFAULT NULL,
  `image_path` varchar(500) DEFAULT NULL,
  `show_on_home` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=121 ;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `subcategory_id`, `name`, `description`, `price`, `opening_stock`, `quantity`, `strike_price`, `shipping_threshold`, `shipping_charge`, `sku`, `created_at`, `updated_at`, `stock_status`, `return_policy`, `usp`, `specifications`, `remarks`, `material`, `image_path`, `show_on_home`) VALUES
(1, 1, 2, 'Velvet Cream Wings', 'Made with Premium Velvet and Embellished by skilled artisans and Moti (artificial) studded handle will add charm to your attire for any occasion or even can be casually carried. Can carry cell phone and other articles easily.', '890.00', 0, 0, '1350.00', '1000.00', '150.00', 'ELVCW1', '2025-10-04 11:35:53', '2025-10-10 13:10:00', 'in-stock', 'no-returns', 'Moti (artificial) studded handle gives it an exclusive charm', 'Cream. Width 2.5 inch | Length 8 inch | Height 8 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELVCW1_1759557953_1.jpg', 0),
(2, 1, 2, 'Coral Cliffhanger', 'Beautiful Moti (artificial) studded almost spherical shaped bag that will even accommodate many of your cosmetic essentials. Great for being carried on special occasions.', '1350.00', 0, 10, '2560.00', '1000.00', '150.00', 'ELCC1', '2025-10-04 11:46:17', '2025-10-10 12:49:40', 'in-stock', 'no-returns', 'Carry it like a Clutch, or hang it with the chain', 'Color = Pink. Width 1.5 inch | Length 8 inch | Height 8 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELCC1_1759558577_1.png', 0),
(4, 2, NULL, 'Ivy Ring Bag Egyptian Blue', 'Carry this bag by the handle or by hanging - simply attach the same colour strap that is included, by the dog hook.\r\nInside the bag: There is a middle chamber with a zipper closer. On either side of this separator chamber are other chambers - one one side is another zipper chamber and on the other side is a pouch to conveniently carry cards, etc.', '2650.00', 0, 0, '4550.00', '1000.00', '150.00', 'ELLB5295', '2025-10-09 14:08:38', '2025-10-09 02:48:41', 'in-stock', 'no-returns', 'The unique round shaped bag is set apart by its shape, style and Egyptian Blue colour', 'Colour= Egyptian Blue | Width 4 inch | Diameter 8.3 inch (dimensions are appropriate)', '', NULL, 'uploads/products/2/ELLB5295_1760003321_1.jpg', 0),
(5, 2, NULL, 'Kehlani Cross Sling Bag Tawny Brown', 'Carry the Tawny Brown Cross sling bag and carry your day’s essentials in style.\r\nMade with premium quality 100% pure (Soft Grain) Leather. The strap also of same quality leather and same colour is size adjustable. \r\nOn the outside is a pocket which is shaped like a Denim pocket. The hind part of the bag has another chamber with a zipper closer.\r\nThe Main Chamber (in middle) is made secure with a zipper closer. \r\nInside this main chamber on one side is a chamber with zipper closer. Opposite to this within the main chamber is a pouch to keep things like cards, etc.', '2450.00', 0, 0, '3250.00', '1000.00', '150.00', 'EL5441R', '2025-10-09 15:02:43', '2025-11-01 02:12:39', 'in-stock', 'no-returns', 'The styling of this bag coupled with the Tawny Brown colour sets this bag apart.', 'Colour= Tawny Brown | Breadth 1 inch | Length 8.5 inch | Height 10 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5441R_1761988359_1.jpg', 0),
(91, 2, NULL, 'Juliette Tote Red', 'The Juliette tote bag will be a delight to carry either with its 2 handles or carry it by hanging it from the shoulder by attaching the strap (included, size adjustable) that comes along with the bag.\r\nThe bag has a zipper closer to keep the contents safe.\r\nInside the bag: Premium quality velvet lining inside the bag. \r\nTotal of 3 chambers. There is a middle compartment also with a zipper closer.\r\nOn one side of this middle compartment is a section with the zipper closer. \r\nOn the other side of the middle compartment (Zippered) are two pouches for keeping things like cards/bills/phone/calculator, etc.', '4450.00', 1, 1, '6450.00', '1000.00', '150.00', 'EL5452C', '2025-11-01 14:55:52', '2025-11-01 16:21:30', 'in-stock', 'no-returns', 'The beautiful Red bag made with Full Grain leather, along with its wooden handles makes this bag stand out', 'Colour=Red | Width 5 inch | Length 11.7 inch | Height 10 inch (dimensions are appropriate)', '', '100% Pure Leather and wooden handles', 'uploads/products/2/ELJTR1_1761989372_1.jpg', 0),
(6, 2, NULL, 'Juliette Tote - Classic Brown', 'The Juliette tote bag will be a delight to carry either with its 2 handles or carry it by hanging it from the shoulder by attaching the strap (size adjustable) that comes along with the bag.\r\nThe bag has a zipper closer to keep the contents safe.\r\nInside the bag: Premium quality velvet lining inside the bag. On one side is a section with the zipper closer. There is a middle compartment also with a zipper closer.\r\nOn the other side of the middle compartment are two pouches for keeping things like cards/bills/phone/calculator, etc.', '4450.00', 0, 0, '6450.00', '1000.00', '150.00', 'ELLBJTB1', '2025-10-09 15:42:15', '2025-11-01 14:47:31', 'in-stock', 'no-returns', 'The bag made with Full Grain 100% Pure leather, along with its wooden handles makes this bag stand out', 'Colour=Classic Brown | Width 5 inch | Length 11.7 inch | Height 10 inch (dimensions are appropriate)', '', '100% Pure Leather with wooden handle', 'uploads/products/2/ELLBJTB1_1761987881_1.jpg', 0),
(16, 1, 3, 'Persian Coral Zari', 'Moti (artificial) and gold (artificial) studded in a pattern gives this bag a unique and rich look. Can accommodate cosmetic essentials and will add charm to your Wedding / Diwali / Special Occasion attire.', '2250.00', 0, 1, '4000.00', '1500.00', '250.00', 'ELFCPCZ1', '2025-10-09 21:03:08', '2025-10-11 01:55:10', 'in-stock', 'no-returns', 'Coral Colored Moti (artificial) as well as golden coloured stone studded in a pattern gives this bag an exclusive look', 'Colour = Coral Orange. Width 2.5 inch | Length 10 inch | Height 6 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCPCZ1_1760031918_1.jpeg', 0),
(17, 1, 2, 'Coral Pyramid', 'The Coral Pyramid bag with Coral Pink beads and Golden coloured metallic round chips woven in to the bag in a beautiful pattern is an exclusive and extremely pretty bag that will complement your special dress.', '860.00', 1, 1, '1750.00', '1000.00', '150.00', 'ELFCCP1', '2025-10-10 12:09:50', '2025-10-10 12:50:26', 'in-stock', 'no-returns', 'The Pyramid shaped bag is unique by its design and has Coral Pink beads and Golden coloured metallic round chips arranged in a unique and beautiful pattern', 'Colour = Coral Pink. Width 4.3 inch at bottom | Length 4.3 inch at bottom | Height 5.4 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCCP1_1760078391_2.jpg', 0),
(18, 1, 2, 'Coral View', 'Unique Potli with Pink Moti (artificial) studded work done and added to that is the Mirror as well as Semi-Precious stone studded in a pattern gives this bag a unique look. This would add volumes to the charm of your attire on that special occasion.', '1560.00', 1, 1, '3150.00', '1000.00', '150.00', 'ELFCCV1', '2025-10-10 12:19:05', '2025-10-09 23:49:07', 'in-stock', 'no-returns', 'Potli studded with unique pink Moti (artificial), added to that is the Mirror as well as Semi-Precious stone studded in a pattern gives this bag a unique look.', 'Colour: Coral Pink. Width 2 inch | Length 7 inch | Height 8.3 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCCV1_1760078945_0.jpg', 0),
(19, 1, 2, 'Gold Casket', 'This beautiful casket will add volumes of charm to your special attire on that special occasion. The beautiful design on Golden yellow of the casket is exclusive and intricate. The Golden yellow chain adds to the overall charm of the casket.', '1350.00', 1, 1, '2750.00', '1000.00', '150.00', 'ELFCGC1', '2025-10-10 12:47:25', '2025-10-10 00:18:54', 'in-stock', 'no-returns', 'The sheer beauty of the design of this Casket in Golden colour sets it apart from other festive bags. What also adds charm to this Casket is the beautiful Golden yellow handle.', 'Colour = Golden Yellow. Max Width 2.8 inch | Diameter 6.3 inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCGC1_1760080734_1.jpg', 0),
(20, 1, 2, 'Pearl Cliffhanger', 'Beautiful milky white Moti (artificial) beads woven into almost round shaped bag that will even accommodate many of your cosmetic essentials. Great for being carried on special occasions. Carry it with the round handle or attach a chain (included) by attaching it to the dog hook inside the bag and hang it from the shoulder.', '1350.00', 1, 1, '2560.00', '1000.00', '150.00', 'ELFCPC1', '2025-10-10 12:55:05', '2025-10-10 00:25:08', 'in-stock', 'no-returns', 'Beautiful milky white Moti (artificial) beads woven into the bag adds volumes to the charm of this bag which is even designed to be round and has a handle within that gives it a unique shape', 'Colour = White. Width 2.2 inch | Length 9.2 inch at Max | Height 9 Inch – Top (above handle) to bottom (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCPC1_1760081106_1.jpg', 0),
(21, 1, 2, 'Pearl Pyramid', 'The Pearl Pyramid bag with Pearl White beads and Silver coloured metallic round chips woven in to the bag in a beautiful pattern is an exclusive and extremely pretty bag that will complement your special dress.', '860.00', 1, 1, '1750.00', '1000.00', '150.00', 'ELFCPP1', '2025-10-10 13:02:59', '2025-10-10 20:34:51', 'in-stock', 'no-returns', 'The Pyramid shaped bag is unique by its design and has Pearl White beads and Silver coloured metallic round chips arranged in a unique and beautiful pattern', 'Colour = Pearl White. Width 4.3 inch at bottom | Length 4.3 inch at bottom | Height 5.4 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCPP1_1760081579_0.jpg', 0),
(22, 1, 3, 'Classic Onion Pink Wedding Clutch', 'This is a unique bag with Silk Brocade work done on main body and flap is Stone Studded in a pattern. Will add unique charm to your attire on that special Occasion', '1750.00', 1, 1, '3150.00', '1000.00', '150.00', 'ELFCCOP1', '2025-10-10 13:09:14', '2025-10-10 00:39:16', 'in-stock', 'no-returns', 'Stone Studded on the Flap in a pattern makes this Wedding clutch truly special', 'Colour: Onion Pink. Width 2.5 inch | Length 9.3 inch | Height 6.5 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCCOP1_1760081954_0.jpg', 0),
(23, 1, 2, 'Velvet Pista Wings', 'Made with Premium Velvet and Embellished by skilled artisans and Moti (artificial) studded handle will add charm to your attire for any occasion or even can be casually carried. Can carry cell phone and other articles easily.', '890.00', 1, 1, '1350.00', '1000.00', '150.00', 'ELFCVPW1', '2025-10-10 13:16:06', '2025-10-10 00:46:09', 'in-stock', 'no-returns', 'Moti (artificial) studded handle gives it an exclusive charm', 'Colour = Pista Green. Width 3.7 inch | Length 8.5 inch | Height 7.5 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCVPW1_1760082366_0.jpg', 0),
(24, 1, 3, 'Fuschia Pink Glitter', 'This bag in Fuchsia Pink with unique silk brocade work done on main body and flap as well as Stone Studded flap as seen will add charm to your attire on that special occasion.', '1970.00', 1, 1, '3750.00', '1000.00', '150.00', 'ELFCFPG1', '2025-10-10 13:27:20', '2025-10-10 00:57:22', 'in-stock', 'no-returns', 'Stone Studded work done on the Flap and the beautiful Fuschis Pink colour gives this bag a unique look', 'Colour: Pink & Golden. Width 2.2 inch | Length 10.5 inch | Height 6 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCFPG1_1760083040_0.jpg', 0),
(25, 1, 3, 'Black Velvet White Flora', 'White beads are woven in floral pattern on the black velvet (premium quality velvet) background that will make this bag enhance your get up for that special occasion. Back side of the bag is plain velvet.\r\nThis bag comes with a small handle (fixed) as well as a chain which can be fixed through a dog hook which is inside the bag – put the chain and carry it like a handbag (by hanging) OR let the chain remain inside / remove the chain and carry it with the handle.', '1650.00', 1, 1, '3250.00', '1000.00', '150.00', 'ELFCBVWF1', '2025-10-10 13:48:38', '2025-10-10 01:18:39', 'in-stock', 'no-returns', 'Milky white Moti (artificial) beads woven in Floral pattern on Black Velvet background (front side of bag) gives this bag an exclusive look', 'Colour: Black. Width 2 inch | Length 7.8 inch | Height 4.8 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCBVWF1_1760084318_0.jpg', 0),
(26, 1, 1, 'Cocktail Mini – Purple', 'Stand out on that outing to an invite for lunch or dinner or any Special occasion or for a Party with this exclusive Cocktail Mini. \r\nCarry it with its handle, or attach the chain (included in the bag) to the dog hook on the top of the bag and hang the Mini to carry it.\r\nOpen the bag by gently pushing the raised closer on top of the bag and to close it bring the two sides of the open bag until the closer rests on the hook.', '850.00', 1, 1, '1750.00', '1000.00', '150.00', 'ELFCCMP1', '2025-10-10 14:44:03', '2025-10-10 14:44:34', 'in-stock', 'no-returns', 'The metallic casing of this Mini is unique and the purple color gradient of this Mini gives it an exclusive look.', 'Colour = Shades of Purple. Width 2.9 inch | Length 4.3 inch (not incl. the flank) | Height 4.3 Inch – Not incl. the flank (dimensions are approximate and do not include the handle)', '', NULL, 'uploads/products/1/ELFCCMP1_1760087645_2.jpg', 0),
(27, 1, 1, 'Cocktail Mini – Green', 'Stand out on that outing to an invite for lunch or dinner or any Special occasion or for a Party with this exclusive Cocktail Mini. \r\nCarry it with its handle, or attach the chain (included in the bag) to the dog hook on the top of the bag and hang the Mini to carry it.\r\nOpen the bag by gently pushing the raised closer on top of the bag and to close it bring the two sides of the open bag until the closer rests on the hook.', '850.00', 1, 1, '1750.00', '1000.00', '150.00', 'ELFCCMG1', '2025-10-10 14:49:08', '2025-10-10 02:19:09', 'in-stock', 'no-returns', 'The metallic casing of this Mini is unique and the green color gradient of this Mini gives it an exclusive look.', 'Colour = Shades of Green. Width 2.9 inch | Length 4.3 inch (not incl. the flank) | Height 4.3 Inch – Not incl. the flank (dimensions are approximate and do not include the handle)', '', NULL, 'uploads/products/1/ELFCCMG1_1760087948_1.jpg', 0),
(28, 1, 1, 'Cocktail Mini – Blue', 'Stand out on that outing to an invite for lunch or dinner or any Special occasion or for a Party with this exclusive Cocktail Mini. \r\nCarry it with its handle, or attach the chain (included in the bag) to the dog hook on the top of the bag and hang the Mini to carry it.\r\nOpen the bag by gently pushing the raised closer on top of the bag and to close it bring the two sides of the open bag until the closer rests on the hook.', '850.00', 1, 1, '1750.00', '1000.00', '150.00', 'ELFCCMB1', '2025-10-10 14:55:21', '2025-10-10 02:25:22', 'in-stock', 'no-returns', 'The metallic casing of this Mini is unique and the blue colour gradient of this Mini gives it an exclusive look.', 'Colour = Shades of Blue. Width 2.9 inch | Length 4.3 inch (not incl. the flank) | Height 4.3 Inch – Not incl. the flank (dimensions are approximate and do not include the handle)', '', NULL, 'uploads/products/1/ELFCCMB1_1760088321_1.jpg', 0),
(29, 1, 3, 'Go Clubbing – Waves – Golden', 'This metallic bag in Shiny Golden colour coupled with the “Waves” design will make you stand out when you carry this bag to that invite to any Party or for any special occasion.\r\nCan be carried by its handle or by hanging by attaching the chain (comes along with the bag) to the dog hook that is there inside of the bag.\r\nTo open the bag, hold the bag and pull the plain upper surface of the bag apart and push the two open sides of the bag to close the bag - the magnets on the inside of bag will ensure that the bag remains closed.', '1550.00', 1, 1, '3100.00', '1000.00', '150.00', 'ELFCGCWG1', '2025-10-10 18:31:32', '2025-10-10 06:01:32', 'in-stock', 'no-returns', 'The Waves design on Golden yellow Metallic body of the bag gives it an exclusive look.', 'Colour = Golden yellow. Width 2.5 inch at max | Length 8.3 inch at max | Height 4 inch - not incl. handle (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCGCWG1_1760101292_0.jpg', 0),
(30, 1, 3, 'Go Clubbing Multicolor', 'This metallic bag in Transitioning Multicolour with its sleek design will make you stand out when you carry this bag to that invite to any Party or for any special occasion.\r\nCan be carried by its handle or by hanging by attaching the chain (comes along with the bag) to the dog hook that is there inside of the bag.\r\nPull the two sides of the bag apart to so that the magnets loosen their grip and the bag opens; Close the bag by bringing the two sides of the open bag close enough - the magnets on the inside of bag will ensure that the bag remains closed.', '1350.00', 1, 1, '2800.00', '1000.00', '150.00', 'ELFCGCM1', '2025-10-10 18:35:57', '2025-10-10 06:05:57', 'in-stock', 'no-returns', 'The Metallic Silver transitioning Multicolour outer surface with its unique design gives this bag an exclusive look', 'Colour = Multicolour. Width 2.8 inch at max | Length 8.3 inch at max | Height 3.8 inch - not incl. handle (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCGCM1_1760101557_0.png', 0),
(31, 1, 3, 'Go Clubbing – Silver', 'This metallic bag in Shiny Silver colour with its sleek design will make you stand out when you carry this bag to that invite to any Party or for any special occasion.\r\nCan be carried by its handle or by hanging by attaching the chain (comes along with the bag) to the dog hook that is there inside of the bag.\r\nPull the two sides of the bag apart to so that the magnets loosen their grip and the bag opens; Close the bag by bringing the two sides of the open bag close enough - the magnets on the inside of bag will ensure that the bag remains closed.', '1250.00', 1, 1, '2600.00', '1000.00', '150.00', 'ELFCGCS1', '2025-10-10 18:39:12', '2025-10-10 18:39:23', 'in-stock', 'no-returns', 'The Metallic Silver white plain outer surface with its unique design gives this bag an exclusive look', 'Colour = Golden yellow. Width 2.8 inch at max | Length 8.3 inch at max | Height 3.8 inch - not incl. handle (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCGCS1_1760101752_0.png', 0),
(32, 1, 1, 'Silver Chain Mini', 'Carry this Shiny Silver beauty of a mini to that outing with friends. Made with premium quality material and comes along with a beautiful chain attached as seen – Silver colour - to carry it in style. Can carry cosmetic essentials and a fragrant dabber. Has the Zipper closure to close the bag.', '750.00', 1, 1, '1650.00', '1000.00', '150.00', 'ELFCSCM1', '2025-10-10 18:49:11', '2025-10-10 18:57:37', 'in-stock', 'no-returns', 'The Shiny Silver colour of the mini, the creases that can be seen and the Silver coloured chain gives it an exclusive look', 'Colour = Shiny Silver. Width 2 inch | Length 5.4 inch | Height 3.3 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCSCM1_1760102840_1.jpg', 0),
(33, 1, 1, 'Gold Chain Mini', 'Carry this pretty mini to that outing with friends and show off its shiny golden glow. Made with premium quality material and comes along with a beautiful chain - Golden yellow colour – attached as seen, to carry it in style. Can carry cosmetic essentials and a fragrant dabber. Has the Zipper closure to close the bag.', '850.00', 1, 1, '1850.00', '1000.00', '150.00', 'ELFCGCM2', '2025-10-10 19:13:15', '2025-10-10 06:43:18', 'in-stock', 'no-returns', 'The shiny gold colour of the mini and the golden colour chain gives it an exclusive look', 'Colour = Shiny Golden Yellow. Width 2 inch | Length 5.4 inch | Height 3.3 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCGCM2_1760103797_3.jpg', 0),
(34, 1, 1, 'Denim Mini', 'Carry this trendy Denim mini to that outing with friends and show off its Denim blue style. Can carry cosmetic essentials and a fragrant dabber and small wipe.\r\nHas the Turn/Twist closure to close the bag. \r\nCan be carried with its handle OR - there is a unique Denim strap (included) looped into metal which can be attached via a dog hook which is inside of the bag and carry it by hanging.', '890.00', 2, 1, '1650.00', '1000.00', '150.00', 'ELFCDM1', '2025-10-10 19:19:35', '2025-10-11 01:55:36', 'in-stock', 'no-returns', 'The unique Denim material of the mini gives it an exclusive look', 'Colour = Denim Blue. Width 2.2 inch | Length 6.2 inch | Height 4.3 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCDM1_1760104293_1.jpg', 0),
(35, 1, 1, 'Gold Mini', 'Carry this Shiny Gold pretty Mini to that outing with friends and show off its shiny golden glow. Made with premium quality Rexene and can carry your Cosmetic essentials and a fragrant dabber plus perhaps some wipes. \r\nThe Turn/Twist closure helps to open and close the bag with ease.\r\nCarry it with the handle or carry it by hanging by attaching the chain that comes along with the bag to the dog hook inside of the bag.', '1350.00', 1, 1, '2100.00', '1000.00', '150.00', 'ELFCGM1', '2025-10-10 19:27:08', '2025-10-10 06:57:09', 'in-stock', 'no-returns', 'The Shiny Gold colour of the mini gives it an exclusive look.', 'Colour = Shiny Golden. Width 2.3 inch at bottom then tapers to about 1 inch at top | Length 6 inch | Height 4.3 Inch from above the closure (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCGM1_1760104629_3.jpg', 0),
(40, 1, 1, 'Metallic Grey Mini', 'Carry this Metallic Grey pretty Mini to that outing with friends. Made with premium quality Rexene and can carry your Cosmetic essentials and a fragrant dabber plus perhaps some wipes. \r\nThe Turn/Twist closure helps to open and close the bag with ease.\r\nCarry it with the handle or carry it by hanging by attaching the chain that comes along with the bag to the dog hook inside of the bag.', '1180.00', 5, 5, '1850.00', '1000.00', '150.00', 'ELFCMGM1', '2025-10-10 20:13:48', '2025-10-10 20:20:34', 'in-stock', 'no-returns', 'The Metallic Grey colour of the mini gives it an exclusive look.', 'Colour = Metallic Grey. Width 2.3 inch at bottom then tapers to about 1 inch at top | Length 6 inch | Height 4.3 Inch from above the closure (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCMGM1_1760107428_3.jpeg', 0),
(41, 1, 1, 'White Mini', 'Carry this Cream white pretty Mini to that outing with friends. Made with premium quality Rexene and can carry your Cosmetic essentials and a fragrant dabber plus perhaps some wipes. \r\nThe Turn/Twist closure helps to open and close the bag with ease.\r\nCarry it with the handle or carry it by hanging, by attaching the chain that comes along with the bag, to the dog hook inside of the bag.', '1350.00', 1, 1, '2150.00', '1000.00', '150.00', 'ELFCWM1', '2025-10-10 20:27:08', '2025-10-10 07:57:10', 'in-stock', 'no-returns', 'The slightly Creamish white colour of the mini gives it an exclusive look.', 'Colour = Creamish white. Width 2.3 inch at bottom then tapers to about 1 inch at top | Length 6 inch | Height 4.3 Inch from above the closure (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCWM1_1760108228_0.jpg', 0),
(42, 1, 1, 'Black Mini', 'Carry this Black beauty of a Mini to that outing with friends. Made with premium quality Rexene and can carry your Cosmetic essentials and a fragrant dabber plus perhaps some wipes. \r\nThe Turn/Twist closure helps to open and close the bag with ease.\r\nCarry it with the handle or carry it by hanging, by attaching the chain that comes along with the bag to the dog hook inside of the bag.', '1430.00', 1, 1, '2150.00', '1000.00', '150.00', 'ELFCBM1', '2025-10-10 20:34:25', '2025-10-10 08:04:28', 'in-stock', 'no-returns', 'The Deep Black colour of the mini gives it an exclusive look.', 'Color = Deep Black. Width 2.3 inch at bottom then tapers to about 1 inch at top | Length 6 inch | Height 4.3 Inch from above the closure (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCBM1_1760108667_3.jpg', 0),
(43, 1, 1, 'Black Chain Mini', 'Carry this Black beauty of a mini to that outing with friends. Made with premium quality material and comes along with a beautiful chain attached as seen – also deep black - to carry it in style. Can carry cosmetic essentials and a fragrant dabber. Has the Zipper closure to close the bag.', '1250.00', 1, 1, '2150.00', '1000.00', '150.00', 'ELFCBCM1', '2025-10-10 20:40:21', '2025-10-10 08:10:23', 'in-stock', 'no-returns', 'The Deep Black colour of the mini, the creases that can be seen and the Black chain gives it an exclusive look', 'Colour = Deep Black. Width 2 inch | Length 5.4 inch | Height 3.3 Inch (dimensions are approximate)', 'Has a Zipper closure to close/open the mini bag', NULL, 'uploads/products/1/ELFCBCM1_1760109023_3.jpg', 0),
(44, 1, 3, 'Pink Mosaic', 'With this exclusive Resin clutch with Mother of Pearl chips work done on the front side of the bag your special occasion attire will be complete and make you stand out in the gathering.\r\nCarry this clutch in hand or hang it by attaching the chain (included in the bag) to the dog hook inside of the bag.\r\nGently posh the dome shaped closer on top of the bag to open the bag and close it by simply bringing the two sides of the open bag until the closer rests on the hook.', '2150.00', 1, 1, '3450.00', '1000.00', '150.00', 'ELFCPM1', '2025-10-10 20:47:13', '2025-10-10 08:17:16', 'in-stock', 'no-returns', 'Made with premium Resin and with Mother of pearl chips on the front side of the bag makes this clutch exclusive.', 'Colour = Pink, White and dark Grey. Width 1.5 inch | Length 7.9 inch | Height 4.2 (dimensions are approximate)', 'The dome shaped closure needs to be gently pushed to open the bag. \r\nBring the two open sides of bag close so that the closer rests on hook in order to close it', NULL, 'uploads/products/1/ELFCPM1_1760109433_0.jpg', 0),
(45, 1, 3, 'Mother of Pearl Clutch', 'The Mother of Pearl clutch would complement your rich attire with its rich Mother of Pearl work done on the front side and beaten metal work done on the back side of the clutch.\r\nThe marble on the closer will add further charm to this already beautiful clutch.\r\nCarry it in hand or hang it by attaching the chain (included in the bag) to the dog hook inside of the bag.\r\nTo open the bag gently push the raised metal of the closer (with the marble sitting on top of it) and close it by simply bringing the two sides of the open bag until the closer rests on the hook.', '1950.00', 1, 1, '3050.00', '1000.00', '150.00', 'ELFCMP1', '2025-10-10 21:01:19', '2025-10-10 08:31:19', 'in-stock', 'no-returns', 'What makes this metallic clutch exclusive is that it has Mother of Pearl on slated right side of the bag and combination of Mother of Pearl patches and Crystal glass patches on the other half.\r\nAdded to that is the Marble piece on the closer which is at the top of the clutch.\r\nOn the back side of the clutch is the beaten metal work done.', 'Colour = Front - Pink, White and dark Grey, Back - Golden yellow. Width 1.2 inch | Length 7 inch | Height 4.2 inch (dimensions are approximate)', 'To open the bag gently push the raised metal of the closer (with the marble sitting on top of it) and close it by simply bringing the two sides of the open bag until the closer rests on the hook.', NULL, 'uploads/products/1/ELFCMP1_1760110279_0.png', 0),
(46, 1, 3, 'Golden Yellow Velvet Zari', 'The Golden Yellow velvet and the shining golden colour of the beads woven in a pattern gives this bag such a look that it will enhance your entire get up on that special occasion.\r\nThis bag comes with a small handle (fixed) as well as a chain which can be fixed through a dog hook which is inside the bag – put the chain and carry it like a handbag OR let the chain remain inside / remove the chain and carry it with the handle.\r\nGently push the closer on top of the bag to open it. To close the bag, bring the open sides of the bag close enough for the closer to rest on the hook.', '2350.00', 1, 1, '3750.00', '1000.00', '150.00', 'ELFCGYVZ1', '2025-10-10 21:32:24', '2025-10-10 21:39:29', 'in-stock', 'no-returns', 'Golden colour beads woven into the Golden yellow velvet background and the Crystal glass floral embedded in knob on top gives this bag an exclusive look.', 'Colour: Golden Yellow. Width 2.5 inch at max & Top – 1.2 inch | Length 7.3 inch | Height 4.6 Inch (dimensions are approximate)', 'Chain included which can be attached to the hook via the dog hook', NULL, 'uploads/products/1/ELFCGYVZ1_1760112144_0.jpg', 0),
(47, 1, 3, 'Wine Red Velvet Zari', 'The Rich Wine Red velvet and the shining golden color of the beads woven in a pattern gives this bag such a look that it will enhance your entire get up on that special occasion.\r\nThis bag comes with a small handle (fixed) as well as a chain which can be fixed through a dog hook which is inside the bag – put the chain and carry it like a handbag OR let the chain remain inside / remove the chain and carry it with the handle.\r\nGently push the closer on top of the bag to open it. To close the bag, bring the open sides of the bag close enough for the closer to rest on the hook.', '2350.00', 1, 1, '3450.00', '1000.00', '150.00', 'ELFCWRVZ1', '2025-10-10 21:37:28', '2025-10-10 21:39:15', 'in-stock', 'no-returns', 'Golden colour beads woven into the Rich Wine Red velvet background and the Crystal glass floral embedded in knob on top gives this bag an exclusive look.', 'Colour: Wine Red. Width 2.5 inch at max & Top – 1.2 inch | Length 7.3 inch | Height 4.6 Inch (dimensions are approximate)', 'Gently push the closer on top of the bag to open it. To close the bag, bring the open sides of the bag close enough for the closer to rest on the hook.', NULL, 'uploads/products/1/ELFCWRVZ1_1760112450_3.jpg', 0),
(48, 1, 3, 'Silver Grey Velvet Zari', 'The subtle colours of Grey velvet and the shining silver colour of the beads woven in a pattern gives this bag such a look that it will enhance your entire get up on that special occasion.\r\nThis bag comes with a small handle (fixed) as well as a chain which can be fixed through a dog hook which is inside the bag – put the chain and carry it like a handbag OR let the chain remain inside / remove the chain and carry it with the handle. \r\nTo open the bag Gently push the closer on top so the closer gets detached from the hook.\r\nTo close the bag, bring the two open sides of bag close so that the closer rests on hook.', '1850.00', 1, 1, '2850.00', '1000.00', '150.00', 'ELFCSGVZ1', '2025-10-10 21:49:22', '2025-10-10 09:19:24', 'in-stock', 'no-returns', 'Silver colour beads woven into the Grey colour velvet background and the Crystal glass floral embedded in knob on top gives this bag an exclusive look.', 'Colour: Silver Grey. Width 2.5 inch at max & Top – 1.2 inch | Length 7.3 inch | Height 4.6 Inch (dimensions are approximate)', 'To open the bag Gently push the closer on top so the closer gets detached from the hook.\r\nTo close the bag, bring the two open sides of bag close so that the closer rests on hook.', NULL, 'uploads/products/1/ELFCSGVZ1_1760113162_0.jpg', 0),
(51, 1, 3, 'Pastel Palette Floral Clinger', 'The Pastel coloured (multicoloured though) floral pattern done with colourful beads on the outer portion of this exclusive bag will make your entire get up stand out when you carry this to that special occasion. Even the handle has the same intricate beads work done that goes a long way in enhancing the overall look of the bag.', '2350.00', 1, 1, '3650.00', '1000.00', '150.00', 'ELFCPPFC1', '2025-10-10 22:16:20', '2025-10-10 22:21:45', 'in-stock', 'no-returns', 'Pastel coloured Metal and Moti (artificial) studded on bag gives this bag an exclusive look', 'Colour: Pastel Multicoloured. Width Bottom 4 inch, Top 2 Inch | Length 8.7 inch | Height 5.6 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCPPFC1_1760114780_3.jpeg', 0),
(52, 1, 3, 'Studded Cocktail Clutch – Silver', 'This bag will add volumes to your festive attire with its top-notch Silver coloured Stones studded on the front side of the bag in a croissant pattern; It will complete your festive look and add richness to your attire on that special occasion.', '2350.00', 1, 1, '3550.00', '1000.00', '150.00', 'ELFCSCCS1', '2025-10-10 22:37:09', '2025-10-10 22:39:57', 'in-stock', 'no-returns', 'Silver coloured stones studded (on the front side of the bag)  in a croissant pattern on this bag gives this bag an exclusive look', 'Colour: Silver white. Width 2.3 inch | Length 9.7 inch | Height 5.6 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCCCGC1_1760116029_0.jpg', 0),
(53, 1, 3, 'Studded Cocktail Clutch – Greenish Champagne', 'This bag will add volumes to your festive attire with its top-notch Greenish Champagne coloured Stone studded on the front side of the bag, in a croissant pattern on the bag; It will complete your festive look and add richness to your attire on that special occasion.', '2450.00', 1, 1, '3850.00', '1000.00', '150.00', 'ELFCSCCGC1', '2025-10-10 22:53:59', '2025-10-10 23:34:53', 'in-stock', 'no-returns', 'Champagne Green coloured stone studded on the front side of the bag, in a croissant pattern on this bag gives this bag an exclusive look', 'Colour: Champagne with greenish tinge. Width 2.5 inch | Length 9.6 inch | Height 5.3 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCSCCGC1_1760117041_1.jpg', 0),
(55, 1, NULL, 'Studded Cocktail Clutch - Golden', 'This bag will add volumes to your festive attire with its top-notch subtly Golden coloured Stone studded on the front side of the bag, in a croissant pattern on the bag; It will complete your festive look and add richness to your attire on that special occasion.', '2350.00', 1, 1, '3850.00', '1000.00', '150.00', 'ELFCSCCG1', '2025-10-10 23:12:10', '2025-10-24 20:52:05', 'in-stock', 'no-returns', 'Subtly Golden coloured stone studded on the front side of the bag, in a croissant pattern on this bag gives this bag an exclusive look', 'Colour: Slight Golden Colored. Width 2.5 inch | Length 9.6 inch | Height 5.3 Inch (dimensions are approximate)', '', 'Stones Studded', 'uploads/products/1/ELFCSCCG1_1761319058_1.jpg', 0),
(56, 1, 3, 'Feather Class – Black', 'Shiny black premium Rexene gives this bag such a personality that it will enhance your get up for that special occasion as well for an outing like clubbing.\r\nThis bag comes with a small handle (fixed) as well as a chain which can be fixed through a dog hook which is inside the bag – put the chain and carry it like a handbag OR let the chain remain inside / remove the chain and carry it with the handle. \r\nTo open the bag life the leaf shaped closer to is comes off from the matal snap button. \r\nTo close the bag snap the leaf shaped closer to the metal snap.', '1350.00', 1, 1, '2150.00', '1000.00', '150.00', 'ELFCFCB1', '2025-10-11 12:34:33', '2025-10-11 12:57:11', 'in-stock', 'no-returns', 'Shiny Black colour premium Rexene plus leaf shaped clasp (to keep the bag closed) gives this bag an exclusive look & feel', 'Colour: Black. Average Width 1.5 inch | Length 8 inch at max & 6.5 inch at top | Height 4.5 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCFCB1_1760166273_0.jpg', 0),
(57, 1, 3, 'Feather Class - Silver White', 'Shiny Silver premium Rexene gives this bag such a personality that it will enhance your get up for that special occasion as well for an outing like clubbing.\r\nThis bag comes with a small handle (fixed) as well as a chain which can be fixed through a dog hook which is inside the bag – put the chain and carry it like a handbag OR let the chain remain inside / remove the chain and carry it with the handle. \r\nTo open the bag pull the Leaf shaped closer apart from the metal snap closer.\r\nTo close the bag snap the leaf shaped closer to the metal snap closer.', '1350.00', 1, 1, '2150.00', '1000.00', '150.00', 'ELFCFCSW1', '2025-10-11 12:43:48', '2025-10-11 00:13:50', 'in-stock', 'no-returns', 'Shiny Silver colour premium Rexene plus leaf shaped clasp (to keep the bag closed) gives this bag an exclusive look & feel', 'Colour: Silver. Average Width 1.5 inch | Length 8 inch at max & 6.5 inch at top | Height 4.5 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCFCSW1_1760166828_0.jpg', 0),
(61, 1, 3, 'Royal White Floral Clutch', 'The white Moti (artificial) studded bag with colourful Moti (artificial) studded work done in floral pattern makes this a go to bag for being carried on special occasions. Can be carried as a clutch as well as has a chain for hanging from the shoulder.', '1250.00', 1, 1, '2150.00', '1000.00', '150.00', 'ELFCRWFC1', '2025-10-11 14:36:21', '2025-10-11 14:49:29', 'in-stock', 'no-returns', 'Floral Pattern done with Moti (artificial) studded work gives this bag a unique look', 'Colour: White. Width 2 inch | Length 9.7 inch | Height 6.3 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCRWFC1_1760173809_1.jpg', 0),
(62, 1, 3, 'White Cocktail Medley', 'Moti (artificial) studded work done for the white background and coloured moti (artificial) studded work gives this bag an exclusive look. It would be a delight to carry this bag to that special occasion.', '1350.00', 1, 1, '2950.00', '1000.00', '150.00', 'ELFCWCM1', '2025-10-11 14:45:58', '2025-10-11 14:47:08', 'in-stock', 'no-returns', 'Coloured Moti (artificial) pattern on white background gives this bag an exclusive look', 'Colour: White (Background). Width 1.5 inch | Length 9.4 inch | Height 5.5 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCWCM1_1760174215_1.jpg', 0),
(63, 1, 3, 'Black & Gold Waves', 'The Golden waves pattern created on the black background of this bag gives it a rich look and will add volumes to the charm of your attire when you carry it to that Wedding / House Warming / Diwali Party / Baby Shower or any other special occasion.', '1450.00', 1, 1, '2850.00', '1000.00', '150.00', 'ELFCBGW1', '2025-10-11 20:12:32', '2025-10-11 07:43:33', 'in-stock', 'no-returns', 'Golden (artificial) material studded work done on black Moti (artificial) background', 'Colour: Black & Golden. Width 2 inch | Length 9.3 inch | Height 6 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCBGW1_1760193812_1.jpg', 0),
(64, 1, 3, 'Cocktail Sparkle – Orange', 'The Orange and White beads studded in pattern on to the bag makes this bag look enchanting and will complement any outfit that you wear either to that Special occasion or a Party or a Lunch or Dinner outing. \r\nThe Crystal glass embedded dome shaped closure needs to be pushed gently to open it. Bring the two top sides of the open bag close enough so that the closure latches on to the hook to close the bag.\r\nCan be carried either with the hemispherical handle (included, can be attached) or carry it by hanging by attaching the chain that comes along with the bag to the dog hook inside of the bag.', '1550.00', 1, 1, '3150.00', '1000.00', '150.00', 'ELFCCSO1', '2025-10-11 20:16:53', '2025-10-11 07:48:10', 'in-stock', 'no-returns', 'The unique shape of the bag, its Bright orange colour and the Crystal glass embedded dome shaped closure on top gives this bag a unique look.', 'Colour = Orange. Width 2.2 inch | Max Length 8 inch | Max Height 5.4 Inch not including the dome shaped closure (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCCSO1_1760194089_1.jpg', 0),
(65, 1, 3, 'Cocktail Sparkle – Black', 'The Black and White beads studded in pattern on to the bag makes this bag look enchanting and will complement any outfit that you wear either to that Special occasion or a Party or a Lunch or Dinner outing. \r\nThe Crystal glass embedded dome shaped closure needs to be pushed gently to open it. Bring the two top sides of the open bag close enough so that the closure latches on to the hook to close the bag.\r\nCan be carried either with the hemispherical handle (included, can be attached) or carry it by hanging by attaching the chain that comes along with the bag to the dog hook inside of the bag.', '1450.00', 1, 1, '2850.00', '1000.00', '150.00', 'ELFCCSB1', '2025-10-11 20:22:32', '2025-10-11 07:53:43', 'in-stock', 'no-returns', 'The unique shape of the bag, its Black & White colour and the Crystal glass embedded dome shaped closure on top gives this bag a unique look.', 'Colour = Black & White. Width 2.2 inch | Max Length 8 inch | Max Height 5.4 Inch not including the dome shaped closure (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCCSB1_1760194422_1.jpg', 0),
(66, 1, 3, 'Royal Shell Velvet', 'This bag is made unique because of the colourful shells that adorn it and the combination of Pearl white beads and Golden coloured metallic beads arranged in a beautiful pattern (all this only on the front side – hind of the bag is plain pink velvet of premium quality) will make it a sheer delight to carry this bag to the special occasion.\r\nThe bag comes with a chain that can be attached to the dog hook (within the bag) – carry this bag hanging from the shoulder to let it complement your special attire.', '1450.00', 1, 1, '3050.00', '1000.00', '150.00', 'ELFCRSV1', '2025-10-11 20:44:55', '2025-10-11 08:16:00', 'in-stock', 'no-returns', 'The Colourful shells studded to the front side of the bag along with combination of Pearl white beads and Golden coloured metallic beads arranged in a beautiful pattern gives this bag an exclusive look. The premium plain velvet on the hind side of the bag adds to the bag’s overall charm', 'Colour = Pink. Width 1.3 inch | Length 8 inch | Height 4.8 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCRSV1_1760195760_1.jpg', 0),
(67, 1, 3, 'Silver Grey Cocktail', 'Combination of black grey and white Moti (artificial) studded work done on the bag gives it an exclusive look. Will add to the overall charm of your special attire on that special occasion.', '1250.00', 1, 1, '2550.00', '1000.00', '150.00', 'ELFCSGC1', '2025-10-11 20:54:09', '2025-10-11 08:25:14', 'in-stock', 'no-returns', 'White Grey and Black Moti (artificial) studded gives this bag an exclusive look', 'Colour: Silver & Grey. Width 1.5 inch | Length 9.3 inch | Height 6 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCSGC1_1760196313_1.jpg', 0),
(68, 1, 3, 'White Mosaic', 'This white bag with white Moti (artificial) studded to make the background and coloured Moti (artificial) studded in floral pattern will make it sheer delight to carry it when you are in that festive attire.', '1350.00', 1, 1, '2850.00', '1500.00', '150.00', 'ELFCWM2', '2025-10-11 21:09:55', '2025-10-11 21:13:32', 'in-stock', 'no-returns', 'Moti (artificial) studded work done with coloured Moti (artificial) in a floral pattern gives this bag a unique look', 'Colour: White (Background). Width 2.5 inch | Length 9.3 inch | Height 6 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCWM2_1760197361_1.jpg', 0),
(69, 1, 3, 'Party Hopper – Black', 'Carry this bag with the shiny stone studded handle or attach the chain (included) by attaching it to the dog hook within the bag and carry it by hanging. This unique bag will make you stand out on that outing with friends or family. Can carry your cosmetic essentials as well as your mobile handset.', '1650.00', 1, 1, '3050.00', '1000.00', '150.00', 'ELFCPHB1', '2025-10-11 21:51:05', '2025-10-11 22:02:07', 'in-stock', 'no-returns', 'Shiny polished stones studded to black background gives this bag an exclusive charm', 'Colour = Black (background). Width 2.2 inch at bottom & 1.8 inch at top | Length 8.8 inch at max & 7.4 inch at top | Height 5.4 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCPHB1_1760199665_0.jpg', 0),
(70, 1, 3, 'Party Hopper – Silver', 'Carry this bag with the Shiny stone studded handle or attach the chain (included) by attaching it to the dog hook within the bag and carry it by hanging. This unique bag will make you stand out on that outing with friends or family. Can carry your cosmetic essentials as well as your mobile handset.', '1450.00', 1, 1, '3050.00', '1000.00', '150.00', 'ELFCPHS1', '2025-10-11 21:58:06', '2025-10-11 09:28:08', 'in-stock', 'no-returns', 'Shiny polished stones studded to Silver white background gives this bag an exclusive charm', 'Colour = Silver White. Width 2.2 inch at bottom & 1.8 inch at top | Length 8.8 inch at max & 7.4 inch at top | Height 5.4 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCPHS1_1760200086_0.jpg', 0),
(71, 1, 3, 'Party Hopper – Golden', 'Carry this bag with the Golden coloured shiny stone studded handle or attach the chain (included) by attaching it to the dog hook within the bag and carry it by hanging. This unique bag will make you stand out on that outing with friends or family. Can carry your cosmetic essentials as well as your mobile handset.', '1550.00', 1, 1, '3150.00', '1000.00', '150.00', 'ELFCPHG1', '2025-10-11 22:08:02', '2025-10-11 22:09:45', 'in-stock', 'no-returns', 'Shiny polished Golden coloured stones studded to yellow background gives this bag an exclusive charm', 'Colour = Golden Yellow. Width 2.2 inch at bottom & 1.8 inch at top | Length 8.8 inch at max & 7.4 inch at top | Height 5.4 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCPHG1_1760200683_2.jpg', 0),
(72, 1, 3, 'Crystal Brown', 'The Crystal Brown bag has Glass Crystals studded in a pattern in the midst of brown strands of fabric giving this bag a unique look. Would be sheer pleasure to complement your attire with this unique bag when you carry this to that special occasion.', '950.00', 1, 1, '1650.00', '1000.00', '150.00', 'ELFCCB1', '2025-10-13 11:49:35', '2025-10-12 23:19:36', 'in-stock', 'no-returns', 'Brown Strands and Crystal Glass studded work gives this bag an exclusive look', 'Colour: Light Brown. Width 2.5 inch | Length 9.3 inch | Height 7 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCCB1_1760336376_1.jpg', 0),
(73, 1, 3, 'Green Pearl Craft', 'Green Moti (artificial) studded as well thread embroidery plus Moti (artificial) beads work done on thick material. Bag can accommodate your cosmetic essentials other things like Goggle Case, etc. The handle too has the beads work done that adds to the overall charm of the bag.', '1350.00', 1, 1, '2450.00', '1000.00', '150.00', 'ELFCGPC1', '2025-10-13 12:04:45', '2025-10-12 23:35:50', 'in-stock', 'no-returns', 'Will not only add to your festive attire but also can accommodate a lot of stuff including a mobile phone.', 'Colour: Green. Width 2.5 inch | Length 9 inch | Height 5.7 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCGPC1_1760337349_1.jpg', 0),
(74, 1, 3, 'Black Velvet Coral', 'The Black Velvet Coral bag as the name itself suggests is back but has an exclusive “Dhoop Chaon” effect. The Floral pattern with stone on flap adds to the charm of the bag. Great for carrying on any facial occasion as well as for a party.', '1350.00', 1, 1, '2450.00', '1000.00', '150.00', 'ELFCBVC1', '2025-10-13 12:09:32', '2025-10-12 23:39:35', 'in-stock', 'no-returns', 'Velvet “Dhoop Chaon” look adds a unique charm to this bag', 'Colour: Black. Width 2.2 inch | Length 10.5 inch | Height 6.3 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCBVC1_1760337574_1.jpg', 0),
(75, 1, 3, 'The Marilyn Monroe Clutch', 'This beautiful clutch (named The Marilyn Monroe Clutch) will enhance your overall get up for that special invite for lunch or dinner. The white leaf effect of the clutch makes this clutch an exclusive one.\r\nThe Kiss-Lock at the top of the bag can be used to close and open the bag.\r\nThere is a chain included which can be attached to the dog hook that is inside of the bag and it can be carried by hanging.', '1650.00', 1, 1, '3050.00', '1000.00', '150.00', 'ELFCTMMC1', '2025-10-13 12:14:09', '2025-11-14 03:53:16', 'in-stock', 'no-returns', 'The White Leaf effect on this clutch sets this clutch apart from other clutches', 'Colour =White. Width 2.4 inch at max | Length 8.3 at max | Height 4.8 inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCTMMC1_1760337849_1.jpg', 0),
(76, 1, 3, 'Metallic Rose Gold Wallet', 'Carry this wallet in style and the Rose Gold colour of this wallet will complement your special outfit.\r\nHas a Zipper closure to ensure what you carry remain safe.  Made with Vegan Leather.', '850.00', 1, 1, '1550.00', '1000.00', '150.00', 'ELFCMRGW1', '2025-10-13 12:19:17', '2025-10-12 23:49:18', 'in-stock', 'no-returns', 'The unique rose gold colour of the wallet gives it an exclusive look and made with premium quality Rexene that will make it a pleasure to carry this wallet. Made with Vegan Leather.', 'Colour = Metallic Rose Gold. Width 1.1 inch | Length 8.1 inch | Height 4.3 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCMRGW1_1760338157_0.jpg', 0);
INSERT INTO `products` (`id`, `category_id`, `subcategory_id`, `name`, `description`, `price`, `opening_stock`, `quantity`, `strike_price`, `shipping_threshold`, `shipping_charge`, `sku`, `created_at`, `updated_at`, `stock_status`, `return_policy`, `usp`, `specifications`, `remarks`, `material`, `image_path`, `show_on_home`) VALUES
(77, 1, 3, 'Metallic Green Wallet', 'Carry this wallet in style and the Metallic Green colour of this wallet will complement your special outfit. Has a Zipper closure to ensure what you carry remain safe.  \r\nMade with premium quality Vegan Leather.', '850.00', 1, 1, '1550.00', '1000.00', '150.00', 'ELFCMGW1', '2025-10-13 12:24:26', '2025-10-19 08:42:51', 'in-stock', 'no-returns', 'The unique Metallic green colour of the wallet gives it an exclusive look and made with premium quality Rexene that will make it a pleasure to carry this wallet.', 'Colour = Metallic Green. Width 1.1 inch | Length 8.1 inch | Height 4.3 Inch (dimensions are approximate)', '', NULL, 'uploads/products/1/ELFCMGW1_1760338466_0.jpg', 1),
(82, 4, NULL, 'Leather Keychain-White', 'The sheer feel of premium quality leather of the key chains and even the premium stainless steel clamp and ring sets these apart.', '450.00', 1, 1, '650.00', '1000.00', '150.00', 'ELLKW1', '2025-11-01 12:48:39', '2025-11-01 16:59:35', 'in-stock', 'no-returns', 'These keychains made with 100% Pure Leather will be a pleasure to carry.', 'Color - White and Grey | | Height (when kept vertical) 3.25 inch not including the ring (dimensions are appropriate)', '', '100% Pure leather', 'uploads/products/4/ELLKW1_1761981672_2.jpg', 0),
(83, 4, NULL, 'Leather Keychain - Red', 'The sheer feel of premium quality leather of the key chains and even the premium stainless steel clamp and ring sets these apart.', '450.00', 1, 1, '650.00', '1000.00', '150.00', 'ELLPLKR1', '2025-11-01 12:53:53', '2025-11-01 16:58:28', 'in-stock', 'no-returns', 'These keychains made with 100% Pure Leather will be a pleasure to carry.', 'Colour= Red| Height (vertical) 3.25 inch not including the ring (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/4/ELLPLKR1_1761981895_2.jpg', 0),
(84, 4, NULL, 'Sara Leather Pouch (Cream)', 'Carry your Pens, Pencils and other stationery, Cosmetic essentials, and that packet of Chewing Gum and perhaps a roll of wipes in style in these Leather pouches. There is a loop also of same leather that you can use to hang it from the your palm. There is a Zipper closer to close the pouch.', '875.00', 1, 1, '1475.00', '1000.00', '150.00', 'EL5467A', '2025-11-01 12:58:07', '2025-11-01 00:30:06', 'in-stock', 'no-returns', 'The Premium 100% Pure leather of these pouches sets them apart', 'Colour= Cream | Size of Cross Section along the body - 2.8 inch | Length 9 inch', '', '100% Pure Leather', 'uploads/products/4/EL5467A_1761982206_2.jpg', 0),
(85, 4, NULL, 'Leather Pouch (Pink)', 'Carry your Pens, Pencils and other stationery, Cosmetic essentials, and that packet of Chewing Gum and perhaps a roll of wipes in style in these Leather pouches. There is a loop also of same leather that you can use to hang it from the your palm. There is a Zipper closer to close the pouch.', '875.00', 1, 1, '1475.00', '1000.00', '150.00', 'EL5467C', '2025-11-01 13:04:12', '2025-11-01 00:38:28', 'in-stock', 'no-returns', 'The Premium 100% Pure leather of these pouches sets them apart', 'Colour= | Size of Cross Section along the body - 2.8 inch | Length 9 inch', '', '100% Pure Leather', 'uploads/products/4/EL5467C_1761982708_1.jpg', 0),
(86, 4, NULL, 'Leather Keychain (Grey)', 'The sheer feel of premium quality leather of the key chains and even the premium stainless steel clamp and ring sets these apart.', '450.00', 1, 1, '650.00', '1000.00', '150.00', 'ELLKG1', '2025-11-01 13:12:10', '2025-11-01 16:57:20', 'in-stock', 'no-returns', 'These keychains made with 100% Pure Leather will be a pleasure to carry.', 'Colour= Grey | Height 3.25 inch not including the ring (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/4/ELLKG1_1761983112_2.jpg', 0),
(87, 4, NULL, 'AirPod Cover (Small) Black', 'Carry your Earbuds safely and in style, in these premium leather 100% Pure leather AirPods covers. \r\nThe magnetic snap closer makes sure the flap remains closed. This has got a dog hook to tether it to the belt loop.', '625.00', 1, 1, '1145.00', '1000.00', '150.00', 'ELAPCSB1', '2025-11-01 13:19:03', '2025-11-01 17:02:24', 'in-stock', 'no-returns', 'The flap of these AirPods has a criss-cross design that sets these AirPods apart', 'Colour= Black | Width 1 inch | Length 2.35 inch | Height 2.1 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/4/ELAPCSB1_1761983622_2.jpg', 0),
(88, 4, NULL, 'Airpod Cover Small (Pink)', 'Carry your Earbuds safely and in style, in these premium leather 100% Pure leather AirPods covers. \r\nThe magnetic snap closer makes sure the flap remains closed. This has got a dog hook to tether it to the belt loop.', '625.00', 1, 1, '1145.00', '1000.00', '150.00', 'ELACS1', '2025-11-01 13:44:01', '2025-11-01 17:00:31', 'in-stock', 'no-returns', 'The flap of these AirPods has a criss-cross design that sets these AirPods apart', 'Colour= Pink | Width 1 inch | Length 2.35 inch | Height 2.1 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/4/ELACS1_1761985006_1.jpg', 0),
(89, 4, NULL, 'Goggle Case Cover - Coffee Brown', 'Carry your Goggles in style with these 100% pure leather goggle case covers. It would be a pleasure to carry these Google case covers for your glasses / goggles. The Magnetic snap closer keeps the flap of these Goggle cases closed.', '1300.00', 1, 1, '1800.00', '1000.00', '150.00', 'ELGCCT1', '2025-11-01 14:16:20', '2025-11-01 01:59:03', 'in-stock', 'no-returns', 'The Premium quality 100% pure leather of these Goggle cases sets these apart.', 'Colour= Coffee Brown | Width 0.7 at bottom to 1.1 at top | Length 3 inch | Height 6.5 inch (dimensions are appropriate)', '', '100%. Pure Leather', 'uploads/products/4/ELGCCB1_1761987543_3.jpg', 0),
(90, 4, NULL, 'Google Case Cover Coffee Brown', 'Carry your Goggles in style with these 100% pure leather goggle case covers. It would be a pleasure to carry these Google case covers for your glasses / goggles. The Magnetic snap closer keeps the flap of these Goggle cases closed.', '1300.00', 1, 1, '1800.00', '1000.00', '150.00', 'ELGCCB1', '2025-11-01 14:22:28', '2025-11-01 01:56:02', 'in-stock', 'no-returns', 'The Premium quality 100% pure leather of these Goggle cases sets these apart.', 'Colour= Coffee Brown | Width 0.7 at bottom to 1.1 at top | Length 3 inch | Height 6.5 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/4/ELGCCB1_1761987362_3.jpg', 0),
(92, 2, NULL, 'Dahila Backpack Beige', 'A beautiful backpack which can accommodate a 15 inch laptop. Has padded enclosure within (inside) to keep laptop safe. \r\nThe shoulder straps (size adjustable) are padded to provide comfort while carrying and are size adjustable. \r\nInside the Bag: one section to carry Laptop/iPad with padded enclosure with a strap that closes it by way of Velcro.\r\nOn the opposite side of this padded enclosure- One zippered compartment and outside of it there are 2 pouches adjacent to each other to keep cards/wallet/stationery.\r\nOutside the bags: Three zippered sections to keep things that might need to be retrieved often without opening the bag. \r\nBottom pads - 2 on either side below the bags provided so can be kept safely on floor. \r\nBags remains taut even when empty.', '4765.00', 1, 1, '6750.00', '1000.00', '150.00', 'EL5604C', '2025-11-01 15:05:45', '2025-11-01 16:20:19', 'in-stock', 'no-returns', 'The bag is not only spacious but also comes with a lot of compartments on the outside to keep things needing often retrieval plus its got a padded compartment to keep a laptop / Tablet.', 'Colour=Dark Beige | Width 4.7 inch | Length 11 inch | Height 14.7 inch (dimensions are appropriate)', '', '100% Premium Pure Leather', 'uploads/products/2/EL5604C_1761989926_1.jpg', 0),
(93, 4, NULL, 'Leather Wallet - Tan', 'Carry your belongings, be it cash or other valuables in style in these soft Nappa Leather wallets.\r\nThe flap of the wallet is kept closed by the Metal snap button closure.\r\nInside the wallet: There are a total of 5 adjacent chambers. One of them which is along the flap side wall is the highest. The middle chamber (3rd from the one on the flap side) has a zipper closer.', '1475.00', 1, 1, '1875.00', '1000.00', '150.00', 'EL5530C', '2025-11-01 16:29:24', '2025-11-01 04:03:53', 'in-stock', 'no-returns', 'The softness of the premium 100% pure Nappa Leather of these wallets sets these apart', 'Colour= Tan, Steel Grey, Grey | Breadth 1 inch | Length 7 inch | Height 4 inch (dimensions are appropriate)', '', '100% Premium Napa Leather', 'uploads/products/4/EL5530C_1761995033_3.jpg', 0),
(94, 4, NULL, 'Leather Wallet - Brown', 'Carry your belongings, be it cash or other valuables in style in these soft Nappa Leather wallets.\r\nThe flap of the wallet is kept closed by the Metal snap button closure.\r\nInside the wallet: There are a total of 5 adjacent chambers. One of them which is along the flap side wall is the highest. The middle chamber (3rd from the one on the flap side) has a zipper closer.', '1475.00', 1, 1, '1875.00', '1000.00', '150.00', 'EL5530C2', '2025-11-01 16:39:33', '2025-11-01 04:11:54', 'in-stock', 'no-returns', 'The softness of the premium 100% pure Nappa Leather of these wallets sets these apart', 'Colour= Brown | Breadth 1 inch | Length 7 inch | Height 4 inch (dimensions are appropriate)', '', '100% Pure Napa Leather', 'uploads/products/4/EL5530C2_1761995514_3.jpg', 0),
(95, 4, NULL, 'Leather Wallet - Steel Grey', 'Carry your belongings, be it cash or other valuables in style in these soft Nappa Leather wallets.\r\nThe flap of the wallet is kept closed by the Metal snap button closure.\r\nInside the wallet: There are a total of 5 adjacent chambers. One of them which is along the flap side wall is the highest. The middle chamber (3rd from the one on the flap side) has a zipper closer.', '1475.00', 1, 1, '1875.00', '1000.00', '150.00', 'EL5530L', '2025-11-01 16:46:55', '2025-11-01 04:17:43', 'in-stock', 'no-returns', 'The softness of the premium 100% pure Nappa Leather of these wallets sets these apart', 'Colour= Steel Grey | Breadth 1 inch | Length 7 inch | Height 4 inch (dimensions are appropriate)', '', '100% Premium Napa Leather', 'uploads/products/4/EL5530L_1761995863_3.jpg', 0),
(96, 2, NULL, 'Kehlani Cross Sling Bag Moss Green', 'Carry the Moss Green Cross sling bag and carry your day’s essentials in style.\r\nMade with premium quality 100% pure (Soft Grain) Leather. The strap also of same quality leather and same colour is size adjustable. \r\nOn the outside is a pocket which is shaped like a Denim pocket. The hind part of the bag has another chamber with a zipper closer.\r\nThe Main Chamber (in middle) is made secure with a zipper closer. \r\nInside this main chamber on one side is a chamber with zipper closer. Opposite to this within the main chamber is a pouch to keep things like cards, etc.', '2450.00', 1, 1, '3250.00', '1000.00', '150.00', 'EL5441Q', '2025-11-01 20:11:57', '2025-11-01 07:43:40', 'in-stock', 'no-returns', 'The sleek styling of this bag coupled with the Moss Green colour sets this bag apart.', 'Colour= Moss Green | Breadth 1 inch | Length 8.5 inch | Height 10 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5441Q_1762008219_1.jpg', 0),
(97, 2, NULL, 'Aubrey Handbag - Purple', 'Carry this bag with its strap either handing from one side or use it as a cross sling bag. \r\nSpacious from within and can carry your days essentials, your cosmetics and not to mention the phone.\r\nThe bag is closed by the magnetic snap closer as can be see in the pic.', '2850.00', 1, 1, '4250.00', '1000.00', '150.00', 'ELAHP1', '2025-11-01 20:29:15', '2025-11-01 08:05:22', 'in-stock', 'no-returns', 'The unique styling of this bag along in beautiful purple color sets this bag apart', 'Color= Purple. Breadth: 4.5 inch | Length 8 inch | Height (when closed) 6.5 inch (dimensions are approximate)', '', '100% Pure Leather', 'uploads/products/2/ELAHP1_1762009522_5.jpg', 0),
(98, 2, NULL, 'Kylie Nappa Leather Potli Sling Bag - Black', 'This unique Potli cum Sling bag will add to your style quotient and with its soft Nappa leather the feeling will be superlative to hold it and use it.\r\nThere are 3 main compartments - the one in middle has a zipper closure. This middle compartment has a pouch and another zippered compartment opposite to one another. \r\nThere are two more compartments on either side of this main compartment. \r\nBoth these compartments have Magnetic snap closers. \r\nThere is one another compartment on behind part of the bag, and this compartment has a zipper closer. There is a strap included which can attached via a dog hook to the bag to carry the bag from the shoulder.', '3950.00', 1, 1, '6230.00', '1000.00', '150.00', 'EL5492I', '2025-11-01 20:38:06', '2025-11-01 08:09:57', 'in-stock', 'no-returns', 'This bag in Napa Leather can be carried hanging from the arm (as if like a Potli) or be hanged from the shoulder with the strap that’s included.', 'Colour= Black | Breadth/Width 6.5 inch | Length 9 inch | Height 6.5 inch (dimensions are appropriate)', '', '100% Pure Napa Leather', 'uploads/products/2/EL5492I_1762009797_6.jpg', 0),
(99, 2, NULL, 'Evangeline Cross Sling - Green', 'Carry this beautiful bag, by hanging it from the shoulder, either on one side or let the strap come across your body as you like it. \r\nThe length adjustable strap that comes along enables both the styles.\r\nOutside the Bag there is a Zippered Compartment on the flap itself to keep things that maybe retrieved often without opening the main compartment.\r\nAnother compartment (seen once the flap is opened) is another compartment also with a zipper closure. \r\nThe Main compartment of the bag can be accessed by opening the flap by pulling the magnetic snap closer apart. There is a zipper closure to keep the contents of the main compartment safe.\r\nInside the bag: there is a thinner, but very useful compartment that can be accessed after opening the flap. This compartment is outside the main compartment and can be used to keep notepad/ iPad etc. The main compartment can accommodate a small laptop or iPad.\r\nWithin the main compartment is a compartment with a zipper closer on one side and on the opposite side within the main compartment, are two pouches which can be used to keep cards/bills/calculator/phone, etc.', '4850.00', 1, 1, '6850.00', '1000.00', '150.00', 'EL5592B', '2025-11-01 20:45:08', '2025-11-01 08:18:59', 'in-stock', 'no-returns', 'The unique green colour along with its style - the flap with the magnetic snap closer sets this bag apart. Made in Oil Pull up leather', 'Colour= Pastel Green | Width 2.5  inch | Length  9.5 inch | Height 12.3 inch (dimensions are appropriate)', '', '100% Pure Oil Pull up Leather', 'uploads/products/2/EL5592B_1762010339_5.jpg', 0),
(100, 2, NULL, 'Madeline Hand Bag Army Green', 'This bag can be carried with its 2 leather handles which can even be hung from the arm.\r\nThere is a magnetic snap closure as well as a Zipper Closer to close the main compartment.\r\nMain Compartment (Inside the bag) - One one side is a chamber with a zipper closer.\r\nOn the opposite side is are two pouches to keep things like cards/bills/calculator/phone, etc.\r\nThis main compartment can accommodate a small laptop or iPad.', '4350.00', 1, 1, '6450.00', '1000.00', '150.00', 'EL5406J', '2025-11-01 20:54:16', '2025-11-01 08:32:51', 'in-stock', 'no-returns', 'The unique Army Green colour of this hand bag made with Full Grain 100% pure Leather, along with its styling sets it apart', 'Colour= Army Green | Width 4.8  inch | Length 14 inch | Height 13 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5406J_1762011171_6.jpg', 0),
(101, 2, NULL, 'Madeline Handbag Maroon', 'This bag can be carried with its 2 leather handles which can even be hung from the arm.\r\nThere is a magnetic snap closure as well as a Zipper Closer to close the main compartment.\r\nMain Compartment (Inside the bag) - One one side is a chamber with a zipper closer.\r\nOn the opposite side is are two pouches to keep things like cards/bills/calculator/phone, etc.\r\nThis main compartment can accommodate a small laptop or iPad.', '4350.00', 1, 1, '6450.00', '1000.00', '150.00', 'EL5406JM', '2025-11-01 21:09:20', '2025-11-01 08:41:30', 'in-stock', 'no-returns', 'The beautiful Maroon colour of this hand bag made with Full Grain 100% pure Leather, along with its styling sets it apart', 'Colour= Maroon | Width 4.8  inch | Length 14 inch | Height 13 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5406JM_1762011690_1.jpg', 0),
(102, 2, NULL, 'Bella Shoppers Bag (Yellow)', 'Carry this beautiful yellow leather bag and add to your style quotient even on that casual visit to the market or your day out. This will help carry all your days essentials with ease because of its sheer spacious nature.\r\nInside the Bag: One one side is a chamber with a zipper closer and just attached to this chamber are two pouches on the outside of this chamber\r\nOn the opposite side of of this is another chamber with zipper closer and outside this chamber is one pouch, plus 3 sleeves one on top of another to keep cards or the like.\r\nThe Bag can be opened / closed using the Magnetic snap closer and there are metal snap button closer on either side. Open this button closer of the bag to open the bag wide and snap it to narrow the bag’s top opening as required.\r\nThere are two 100% pure leather straps to carry the bag which can be hung from the shoulder or the arm.\r\nThe Bag charm (also of 100% pure leather) is bound to the strap of this bag.', '4250.00', 1, 1, '6250.00', '1000.00', '150.00', 'EL5320K', '2025-11-01 21:25:12', '2025-11-01 08:56:04', 'in-stock', 'no-returns', 'The bag in this yellow colour and made with fine Oil Pull up leather gives an exclusive look and feel to it. Added to it is the bag charm (also in pure leather) that makes the bag look really beautiful.', 'Colour= Yellow | Width 6.2 inch | Length 12.5 inch | Height 14 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5320K_1762012564_1.jpg', 0),
(103, 2, NULL, 'Bella Shoppers Bag Chilli Red', 'Carry this beautiful yellow leather bag and add to your style quotient even on that casual visit to the market or your day out. \r\nThe Premium quality Oil Pull up leather of this bag with its chilli red colour will be a pleasure to carry and will accommodate all your essentials to that town outing or the casual market visit.\r\nWithin the bag on both the sides are zippered compartments.\r\nOn one side its got a single pouch (outside of the zippered compartment) and on the opposite side (again - outside the zippered compartment) there is a smaller pouch adjacent to which there are 3 Card pouches partially overlaying one another.\r\nClosure: The Magnet snap closure is on the inside part of the top of bag to close/open the bag. The Opening can be widened/narrowed with two Metal Snap button closer on either side.', '4250.00', 1, 1, '6250.00', '1000.00', '150.00', 'EL5320D', '2025-11-01 21:32:54', '2025-11-01 09:04:13', 'in-stock', 'no-returns', 'This Chilli Red colour bag with the bag charm attached will enhance your style quotient to the next level.', 'Colour= Chilli Red | Breadth/Width 5.5 inch | Length 12 inch | Height 14 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5320D_1762013053_1.jpg', 0),
(104, 4, NULL, 'Leather Wallet Steel Grey', 'Carry your belongings, be it cash or other valuables in style in these soft Nappa Leather wallets.\r\nThe flap of the wallet is kept closed by the Metal snap button closure.\r\nInside the wallet: There are a total of 5 adjacent chambers. One of them which is along the flap side wall is the highest. The middle chamber (3rd from the one on the flap side) has a zipper closer.', '1475.00', 1, 1, '1875.00', '1000.00', '150.00', 'EL5530SG', '2025-11-02 12:59:15', '2025-11-02 00:32:13', 'in-stock', 'no-returns', 'The softness of the premium 100% pure Napa Leather of these wallets sets these apart', 'Colour= Steel Grey | Breadth 1 inch | Length 7 inch | Height 4 inch (dimensions are appropriate)', '', '100% Napa Leather', 'uploads/products/4/EL5530SG_1762068733_1.jpg', 0),
(106, 4, NULL, 'AirPod Cover - Big - Cream', 'Carry your Earbuds safely and in style, in these premium leather 100% Pure leather AirPods covers. \r\nThe magnetic snap closer makes sure the flap remains closed. This has got a dog hook to tether it to the belt loop.', '850.00', 1, 1, '1250.00', '1000.00', '150.00', 'ELACCBC1', '2025-11-02 13:06:29', '2025-11-02 00:40:32', 'in-stock', 'no-returns', 'Made with Pure Leather and flap of these AirPods has a criss-cross design that sets these AirPods apart', 'Colour= Cream | Width 1 inch | Length 2.8 inch | Height 2.2 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/4/ELACCBC1_1762069232_1.jpg', 0),
(107, 4, NULL, 'Airpod Cover Big (Black)', 'Carry your Earbuds safely and in style, in these premium leather 100% Pure leather AirPods covers. \r\nThe magnetic snap closer makes sure the flap remains closed. This has got a dog hook to tether it to the belt loop.', '850.00', 1, 1, '1250.00', '1000.00', '150.00', 'ELACBB1', '2025-11-02 13:13:41', '2025-11-02 00:45:09', 'in-stock', 'no-returns', 'The flap of these Pure Leather AirPods has a criss-cross design that sets these AirPods apart', 'Colour= Black | Width 1 inch | Length 2.8 inch | Height 2.2 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/4/ELACBB1_1762069509_1.jpg', 0),
(108, 4, NULL, 'Leather Wallet (Blue)', 'Carry your belongings, be it cash or other valuables in style in these soft Nappa Leather wallets.\r\nThe flap of the wallet is kept closed by the Metal snap button closure.\r\nInside the wallet: There are a total of 5 adjacent chambers. One of them which is along the flap side wall is the highest. The middle chamber (3rd from the one on the flap side) has a zipper closer.', '1475.00', 1, 1, '1875.00', '1000.00', '150.00', 'ELLWB1', '2025-11-02 14:55:14', '2025-11-02 02:26:52', 'in-stock', 'no-returns', 'The softness of the premium 100% pure Nappa Leather of these wallets sets these apart', 'Colour= Tan, Steel Grey, Grey | Breadth 1 inch | Length 7 inch | Height 4 inch (dimensions are appropriate)', '', '100 % Pure Leather', 'uploads/products/4/ELLWB1_1762075612_1.jpg', 0),
(109, 2, NULL, 'Violet Cross Sling Bag - Navy Blue', 'Carry the Navy Blue Cross sling bag and carry your day’s essentials in style.\r\nMade with premium quality 100% pure (Top grain) Leather. The strap also of same quality leather and same colour is size adjustable. Inner lining of this bag is made with premium velvet.\r\nOn the front side of this bag are two chambers adjacent to each other, each having a zipper closer. On the backside of this bag is a single bigger chamber, also having a zipper closer.\r\nThe middle (main) chamber is made secure by a zipper closer. \r\nInside this main chamber on one side is another chamber, which is made secure by a zipper closer. On the opposite wall (within the main chamber) of this chamber are two pouches to keep things like cards, etc.', '3850.00', 1, 1, '5250.00', '1000.00', '150.00', 'EL5292E', '2025-11-02 15:01:07', '2025-11-02 02:32:13', 'in-stock', 'no-returns', 'The styling of this bag coupled with its rich Navy Blue colour sets this bag apart.', 'Colour= Navy Blue | Breadth 1 inch | Length 10.3 inch | Height 10 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5292E_1762075933_1.jpg', 0),
(110, 2, NULL, 'Violet Cross Sling Bag - Mustard', 'Carry the Mustard Cross sling bag and carry your day’s essentials in style.\r\nMade with premium quality 100% pure (Top grain) Leather. The strap also of same quality leather and same colour is size adjustable. Inner lining of this bag is made with premium velvet.\r\nOn the front side of this bag are two chambers adjacent to each other, each having a zipper closer. On the backside of this bag is a single bigger chamber, also having a zipper closer.\r\nThe middle (main) chamber is made secure by a zipper closer. \r\nInside this main chamber on one side is another chamber, which is made secure by a zipper closer. On the opposite wall (within the main chamber) of this chamber are two pouches to keep things like cards, etc.', '3850.00', 1, 1, '5250.00', '1000.00', '150.00', 'EL5292K', '2025-11-02 15:06:50', '2025-11-02 02:37:44', 'in-stock', 'no-returns', 'The styling of this bag coupled with the Mustard colour sets this bag apart.', 'Colour= Mustard | Breadth 1 inch | Length 10.3 inch | Height 10 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5292K_1762076264_1.jpg', 0),
(111, 2, NULL, 'Sutton Cross Sling Bag - Maroon', 'Carry this sling bag with ease by attaching the Maroon colour strap (included) by using its dog hook and carry your cosmetic essentials / cards / perhaps some wipes and fragrant dabbers in style.\r\nThere is an outer chamber on the front side to slip in things that might need to be retrieved often and has a magnetic snap closer to close this chamber.\r\nThe bag has two separate chambers with two zipper closers adjacent to each other. There is a separator within the bag to keep these 2 chambers apart.\r\nInside the bag: In one chamber is another smaller chamber with a zipper closer on the wall of the bag. In the other chamber is a pouch to keep things like cards, etc.', '1950.00', 1, 1, '3450.00', '1000.00', '150.00', 'EL5522A', '2025-11-02 15:17:14', '2025-11-02 02:48:20', 'in-stock', 'no-returns', 'The Maroon colour and the styling of the bag with twin zipper closers chambers sets this bag apart.', 'Colour= Maroon | Width 3.5 inch at the bottom and tapers to 2.3 inch at top | Length 6 inch | Height 7.5 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5522A_1762076900_1.jpg', 0),
(112, 2, NULL, 'Sutton Cross Sling Bag - Mustard', 'Carry this sling bag with ease by attaching the Mustard Green colour strap (included) by using its dog hook and carry your cosmetic essentials / cards / perhaps some wipes and fragrant dabbers in style.\r\nThere is an outer chamber on the front side to slip in things that might need to be retrieved often and has a magnetic snap closer to close this chamber.\r\nThe bag has two separate chambers with two zipper closers adjacent to each other. There is a separator within the bag to keep these 2 chambers apart.\r\nInside the bag: In one chamber is another smaller chamber with a zipper closer on the wall of the bag. In the other chamber is a pouch to keep things like cards, etc.', '1950.00', 1, 1, '3450.00', '1000.00', '150.00', 'EL5522C', '2025-11-02 15:23:54', '2025-11-02 02:56:07', 'in-stock', 'no-returns', 'The Mustard Green colour and the styling of the bag with twin zipper closers chambers sets this bag apart.', 'Colour= Mustard | Width 3.5 inch at the bottom and tapers to 2.3 inch at top | Length 6 inch | Height 7.5 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5522C_1762077366_1.jpg', 0),
(113, 4, NULL, 'Leather Keychain (Brown)', 'These keychains made with 100% Pure Leather will be a pleasure to hold it and carry it around.', '450.00', 1, 1, '650.00', '1000.00', '150.00', 'ELLKB1', '2025-11-02 15:35:04', '2025-11-02 03:05:38', 'in-stock', 'no-returns', 'The sheer feel of premium quality leather of the key chains and even the premium stainless steel ring sets these apart.', 'Colour= Brown | Height 3.25 inch not including the ring (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/4/ELLKB1_1762077938_1.jpg', 0),
(114, 4, NULL, 'Leather Goggle Case (Lemon Green)', 'Carry your Goggles in style with these 100% pure leather goggle case covers. It would be a pleasure to carry these Google case covers for your glasses / goggles. The Magnetic snap closer keeps the flap of these Goggle cases closed.', '1300.00', 1, 1, '1800.00', '1000.00', '150.00', 'ELLGCG1', '2025-11-02 15:43:35', '2025-11-02 16:49:05', 'in-stock', 'no-returns', 'The Premium quality 100% pure leather of these Goggle cases sets these apart.', 'Colour= Lemon Green | Width 0.7 at bottom to 1.1 at top | Length 3 inch | Height 6.5 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/4/ELLGCG1_1762078481_2.jpg', 0),
(115, 2, NULL, 'Kinsley Cross Sling - Space Blue', 'Carry your mobile and other cosmetic essentials, fragrant dabber, bills, cards, perhaps some face wipes in style in this compact but useful Cross Sling bag made with 100% pure Top Grain Leather. The Strap made with same leather and colour is size adjustable.\r\nOutside the bag on back side is a pouch to keep things that may need to be retrieved often.\r\nThe main chamber is made secure with a flap that is tethered with a magnetic snap closer.\r\nThis main chamber has two chambers out of which one chamber has three cards pouches one overlaying on the other, to keep cards, etc.', '1750.00', 1, 1, '2450.00', '1000.00', '150.00', 'EL5337J', '2025-11-02 16:26:23', '2025-11-02 16:32:10', 'in-stock', 'no-returns', 'The compact and spacious nature & styling of this bag coupled with its Space Blue colour Top Grain Leather sets this bag apart.', 'Colour= Space Blue | Breadth 2 inch | Length 6 inch | Height 8.8 inch (dimensions are appropriate)', '', '100% Pure Napa Leather', 'uploads/products/2/EL5337J_1762081038_1.jpg', 0),
(116, 2, NULL, 'Kinsley Cross Sling - Brown', 'Carry your mobile and other cosmetic essentials, fragrant dabber, bills, cards, perhaps some face wipes in style in this compact but useful Cross Sling bag made with 100% pure Top Grain Leather. The Strap made with same leather and colour is size adjustable.\r\nOutside the bag on back side is a pouch to keep things that may need to be retrieved often.\r\nThe main chamber is made secure with a flap that is tethered with a magnetic snap closer.\r\nThis main chamber has two chambers out of which one chamber has three cards pouches one overlaying on the other, to keep cards, etc.', '1750.00', 1, 1, '2450.00', '1000.00', '150.00', 'EL5337B', '2025-11-02 16:30:43', '2025-11-02 04:03:19', 'in-stock', 'no-returns', 'The compact yet spacious & styling of this bag coupled with its Brown colour Top Grain Leather sets this bag apart.', 'Colour= Brown | Breadth 2 inch | Length 6 inch | Height 8.8 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5337B_1762081399_1.jpg', 0),
(118, 2, NULL, 'Sofia Baguette (Pastel Green)', 'This bag made in 100% Pure Full Grain Leather. Attached is a strap that can be used to hang the bag and carry it or hold the strap to carry it as per convenience.\r\nThere is another strap (included in the bag) which can be attached via the dog hook so that the bag can be carried by hanging.\r\nInside the Bag: One one side (within the bag) is a chamber with a zipper closer. On the opposite side are 2 pouches - one small other big. The smaller pouch can accommodate cards, etc. The bigger pouch can even keep a cell phone. The Bag can accommodate a small laptop or iPad.', '3950.00', 0, 0, '5350.00', '1000.00', '150.00', 'EL5301E', '2025-11-02 16:56:49', '2025-11-02 04:30:23', 'in-stock', 'no-returns', 'The Pastel Green colour of the bag along with the unique design of the handle sets it apart.', 'Colour= Pastel Green | Breadth / Width 4 inch at bottom then tapers to about 2 inch toward the top | Length 13 inch | Height 10.7 inch (dimensions are appropriate)', '', '100% Pure Leather', 'uploads/products/2/EL5301E_1762083023_1.jpg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `product_classifications`
--

CREATE TABLE IF NOT EXISTS `product_classifications` (
  `product_id` int(11) NOT NULL,
  `classification_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product_classifications`
--

INSERT INTO `product_classifications` (`product_id`, `classification_id`) VALUES
(1, 1),
(2, 1),
(5, 3),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 2),
(27, 2),
(28, 2),
(29, 2),
(30, 2),
(31, 2),
(32, 3),
(33, 3),
(34, 3),
(35, 3),
(40, 3),
(41, 3),
(42, 3),
(43, 3),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(51, 1),
(52, 1),
(53, 1),
(55, 1),
(56, 2),
(56, 3),
(57, 2),
(57, 3),
(61, 1),
(62, 1),
(63, 1),
(64, 1),
(64, 2),
(65, 1),
(65, 2),
(66, 1),
(67, 1),
(68, 1),
(69, 1),
(69, 2),
(69, 3),
(70, 1),
(70, 2),
(70, 3),
(71, 1),
(71, 2),
(71, 3),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(75, 2),
(75, 3),
(76, 2),
(76, 3),
(76, 4),
(77, 2),
(77, 3),
(77, 4);

-- --------------------------------------------------------

--
-- Table structure for table `product_colors`
--

CREATE TABLE IF NOT EXISTS `product_colors` (
`id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `color_name` varchar(100) NOT NULL,
  `color_hex` varchar(10) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `product_colors`
--

INSERT INTO `product_colors` (`id`, `product_id`, `color_name`, `color_hex`, `image_path`, `is_active`, `created_at`) VALUES
(1, 78, 'Firebrick', '#ca1c1c', 'uploads/product_colors/1/color_68f32c174844a8.66107384.jpg', 1, '2025-10-18 05:56:39'),
(2, 83, 'White', '#cccccc', 'uploads/product_colors/2/color_6905c0401d7351.00410510.jpg', 1, '2025-11-01 08:09:36'),
(3, 88, 'Slate Gray', '#546273', 'uploads/product_colors/3/color_6905c1ee2b1505.76737869.jpg', 1, '2025-11-01 08:16:46'),
(4, 89, 'Green', '#8a9147', 'uploads/product_colors/4/color_6905c933a7c227.20014397.jpg', 1, '2025-11-01 08:47:47');

-- --------------------------------------------------------

--
-- Table structure for table `product_color_images`
--

CREATE TABLE IF NOT EXISTS `product_color_images` (
`id` int(11) NOT NULL,
  `color_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `product_color_images`
--

INSERT INTO `product_color_images` (`id`, `color_id`, `image_path`, `is_primary`, `created_at`) VALUES
(1, 1, 'uploads/product_colors/1/color_68f32c174844a8.66107384.jpg', 1, '2025-10-18 05:56:39'),
(2, 1, 'uploads/product_colors/1/color_68f32c1748dbf3.15795914.jpg', 0, '2025-10-18 05:56:39'),
(3, 2, 'uploads/product_colors/2/color_6905c0401d7351.00410510.jpg', 1, '2025-11-01 08:09:36'),
(4, 3, 'uploads/product_colors/3/color_6905c1ee2b1505.76737869.jpg', 1, '2025-11-01 08:16:46'),
(5, 4, 'uploads/product_colors/4/color_6905c933a7c227.20014397.jpg', 1, '2025-11-01 08:47:47'),
(6, 4, 'uploads/product_colors/4/color_6905c933a88558.44663477.jpg', 0, '2025-11-01 08:47:47');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE IF NOT EXISTS `product_images` (
`id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=416 ;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_path`, `is_primary`) VALUES
(1, 1, 'uploads/products/1/ELVCW1_1759557953_1.jpg', 0),
(2, 1, 'uploads/products/1/ELVCW1_1759557954_2.jpg', 0),
(3, 1, 'uploads/products/1/ELVCW1_1759557955_3.jpg', 0),
(4, 1, 'uploads/products/1/ELVCW1_1759557956_4.jpg', 0),
(5, 2, 'uploads/products/1/ELCC1_1759558577_1.png', 0),
(6, 2, 'uploads/products/1/ELCC1_1759558578_2.jpg', 0),
(7, 2, 'uploads/products/1/ELCC1_1759558579_3.jpg', 0),
(8, 2, 'uploads/products/1/ELCC1_1759558580_4.jpg', 0),
(9, 4, 'uploads/products/2/ELLB5295_1759999118_1.jpg', 0),
(10, 4, 'uploads/products/2/ELLB5295_1759999118_2.jpg', 0),
(11, 4, 'uploads/products/2/ELLB5295_1759999118_3.jpg', 0),
(270, 5, 'uploads/products/2/EL5441R_1761988360_5.jpg', 0),
(269, 5, 'uploads/products/2/EL5441R_1761988360_4.jpg', 0),
(268, 5, 'uploads/products/2/EL5441R_1761988359_3.jpg', 0),
(267, 5, 'uploads/products/2/EL5441R_1761988359_2.jpg', 0),
(266, 5, 'uploads/products/2/EL5441R_1761988359_1.jpg', 0),
(17, 4, 'uploads/products/2/ELLB5295_1760003321_1.jpg', 0),
(274, 91, 'uploads/products/2/ELJTR1_1761989372_2.jpg', 0),
(273, 91, 'uploads/products/2/ELJTR1_1761989372_1.jpg', 0),
(272, 5, 'uploads/products/2/EL5441R_1761988360_7.jpg', 0),
(271, 5, 'uploads/products/2/EL5441R_1761988360_6.jpg', 0),
(265, 6, 'uploads/products/2/ELLBJTB1_1761987882_5.jpg', 0),
(264, 6, 'uploads/products/2/ELLBJTB1_1761987881_4.jpg', 0),
(263, 6, 'uploads/products/2/ELLBJTB1_1761987881_3.jpg', 0),
(262, 6, 'uploads/products/2/ELLBJTB1_1761987881_2.jpg', 0),
(261, 6, 'uploads/products/2/ELLBJTB1_1761987881_1.jpg', 0),
(27, 11, 'uploads/products/1/dsdsadsa_1760019308_1.jpg', 0),
(28, 11, 'uploads/products/1/dsdsadsa_1760019308_2.jpg', 0),
(29, 11, 'uploads/products/1/dsdsadsa_1760019308_3.jpg', 0),
(30, 13, 'uploads/products/1/SAm123_1760020670_1.jpg', 0),
(31, 13, 'uploads/products/1/SAm123_1760020670_2.jpg', 0),
(32, 13, 'uploads/products/1/SAm123_1760020670_3.jpg', 0),
(33, 14, 'uploads/products/1/sam321_1760020846_1.jpg', 0),
(34, 14, 'uploads/products/1/sam321_1760020846_2.webp', 0),
(35, 14, 'uploads/products/1/sam321_1760020846_3.jpg', 0),
(46, 17, 'uploads/products/1/ELFCCP1_1760078390_0.jpg', 0),
(45, 16, 'uploads/products/1/ELFCPCZ1_1760031918_4.jpeg', 0),
(44, 16, 'uploads/products/1/ELFCPCZ1_1760031918_3.jpeg', 0),
(43, 16, 'uploads/products/1/ELFCPCZ1_1760031918_2.jpeg', 0),
(42, 16, 'uploads/products/1/ELFCPCZ1_1760031918_1.jpeg', 0),
(47, 17, 'uploads/products/1/ELFCCP1_1760078391_1.jpg', 0),
(48, 17, 'uploads/products/1/ELFCCP1_1760078391_2.jpg', 0),
(49, 18, 'uploads/products/1/ELFCCV1_1760078945_0.jpg', 0),
(50, 18, 'uploads/products/1/ELFCCV1_1760078946_1.jpg', 0),
(56, 19, 'uploads/products/1/ELFCGC1_1760080735_3.jpg', 0),
(55, 19, 'uploads/products/1/ELFCGC1_1760080734_2.jpg', 0),
(54, 19, 'uploads/products/1/ELFCGC1_1760080734_1.jpg', 0),
(57, 20, 'uploads/products/1/ELFCPC1_1760081105_0.jpg', 0),
(58, 20, 'uploads/products/1/ELFCPC1_1760081106_1.jpg', 0),
(59, 20, 'uploads/products/1/ELFCPC1_1760081107_2.jpg', 0),
(60, 20, 'uploads/products/1/ELFCPC1_1760081107_3.jpg', 0),
(61, 21, 'uploads/products/1/ELFCPP1_1760081579_0.jpg', 0),
(62, 22, 'uploads/products/1/ELFCCOP1_1760081954_0.jpg', 0),
(63, 22, 'uploads/products/1/ELFCCOP1_1760081955_1.jpg', 0),
(64, 22, 'uploads/products/1/ELFCCOP1_1760081955_2.jpg', 0),
(65, 22, 'uploads/products/1/ELFCCOP1_1760081956_3.jpg', 0),
(66, 23, 'uploads/products/1/ELFCVPW1_1760082366_0.jpg', 0),
(67, 23, 'uploads/products/1/ELFCVPW1_1760082367_1.jpg', 0),
(68, 23, 'uploads/products/1/ELFCVPW1_1760082367_2.jpg', 0),
(69, 23, 'uploads/products/1/ELFCVPW1_1760082368_3.jpg', 0),
(70, 24, 'uploads/products/1/ELFCFPG1_1760083040_0.jpg', 0),
(71, 24, 'uploads/products/1/ELFCFPG1_1760083041_1.jpg', 0),
(72, 24, 'uploads/products/1/ELFCFPG1_1760083041_2.jpg', 0),
(73, 25, 'uploads/products/1/ELFCBVWF1_1760084318_0.jpg', 0),
(74, 25, 'uploads/products/1/ELFCBVWF1_1760084319_1.jpg', 0),
(75, 26, 'uploads/products/1/ELFCCMP1_1760087643_0.jpg', 0),
(76, 26, 'uploads/products/1/ELFCCMP1_1760087644_1.jpg', 0),
(77, 26, 'uploads/products/1/ELFCCMP1_1760087645_2.jpg', 0),
(78, 27, 'uploads/products/1/ELFCCMG1_1760087948_0.jpg', 0),
(79, 27, 'uploads/products/1/ELFCCMG1_1760087948_1.jpg', 0),
(80, 27, 'uploads/products/1/ELFCCMG1_1760087949_2.jpg', 0),
(81, 27, 'uploads/products/1/ELFCCMG1_1760087949_3.jpg', 0),
(82, 28, 'uploads/products/1/ELFCCMB1_1760088321_0.jpg', 0),
(83, 28, 'uploads/products/1/ELFCCMB1_1760088321_1.jpg', 0),
(84, 28, 'uploads/products/1/ELFCCMB1_1760088321_2.jpg', 0),
(85, 28, 'uploads/products/1/ELFCCMB1_1760088322_3.jpg', 0),
(86, 29, 'uploads/products/1/ELFCGCWG1_1760101292_0.jpg', 0),
(87, 30, 'uploads/products/1/ELFCGCM1_1760101557_0.png', 0),
(88, 31, 'uploads/products/1/ELFCGCS1_1760101752_0.png', 0),
(94, 32, 'uploads/products/1/ELFCSCM1_1760102841_3.jpg', 0),
(93, 32, 'uploads/products/1/ELFCSCM1_1760102841_2.jpg', 0),
(92, 32, 'uploads/products/1/ELFCSCM1_1760102840_1.jpg', 0),
(95, 33, 'uploads/products/1/ELFCGCM2_1760103795_0.jpg', 0),
(96, 33, 'uploads/products/1/ELFCGCM2_1760103796_1.jpg', 0),
(97, 33, 'uploads/products/1/ELFCGCM2_1760103797_2.jpg', 0),
(98, 33, 'uploads/products/1/ELFCGCM2_1760103797_3.jpg', 0),
(106, 34, 'uploads/products/1/ELFCDM1_1760104295_4.jpg', 0),
(105, 34, 'uploads/products/1/ELFCDM1_1760104294_3.jpg', 0),
(104, 34, 'uploads/products/1/ELFCDM1_1760104294_2.jpg', 0),
(103, 34, 'uploads/products/1/ELFCDM1_1760104293_1.jpg', 0),
(107, 35, 'uploads/products/1/ELFCGM1_1760104628_0.jpg', 0),
(108, 35, 'uploads/products/1/ELFCGM1_1760104628_1.jpg', 0),
(109, 35, 'uploads/products/1/ELFCGM1_1760104628_2.jpg', 0),
(110, 35, 'uploads/products/1/ELFCGM1_1760104629_3.jpg', 0),
(111, 40, 'uploads/products/1/ELFCMGM1_1760107428_0.jpeg', 0),
(112, 40, 'uploads/products/1/ELFCMGM1_1760107428_1.jpeg', 0),
(113, 40, 'uploads/products/1/ELFCMGM1_1760107428_2.jpeg', 0),
(114, 40, 'uploads/products/1/ELFCMGM1_1760107428_3.jpeg', 0),
(115, 41, 'uploads/products/1/ELFCWM1_1760108228_0.jpg', 0),
(116, 41, 'uploads/products/1/ELFCWM1_1760108228_1.jpg', 0),
(117, 41, 'uploads/products/1/ELFCWM1_1760108229_2.jpg', 0),
(118, 41, 'uploads/products/1/ELFCWM1_1760108229_3.jpg', 0),
(119, 42, 'uploads/products/1/ELFCBM1_1760108665_0.jpg', 0),
(120, 42, 'uploads/products/1/ELFCBM1_1760108666_1.jpg', 0),
(121, 42, 'uploads/products/1/ELFCBM1_1760108667_2.jpg', 0),
(122, 42, 'uploads/products/1/ELFCBM1_1760108667_3.jpg', 0),
(123, 43, 'uploads/products/1/ELFCBCM1_1760109021_0.jpg', 0),
(124, 43, 'uploads/products/1/ELFCBCM1_1760109021_1.jpg', 0),
(125, 43, 'uploads/products/1/ELFCBCM1_1760109022_2.jpg', 0),
(126, 43, 'uploads/products/1/ELFCBCM1_1760109023_3.jpg', 0),
(127, 44, 'uploads/products/1/ELFCPM1_1760109433_0.jpg', 0),
(128, 44, 'uploads/products/1/ELFCPM1_1760109434_1.jpg', 0),
(129, 44, 'uploads/products/1/ELFCPM1_1760109435_2.jpg', 0),
(130, 44, 'uploads/products/1/ELFCPM1_1760109435_3.jpg', 0),
(131, 44, 'uploads/products/1/ELFCPM1_1760109436_4.jpg', 0),
(132, 45, 'uploads/products/1/ELFCMP1_1760110279_0.png', 0),
(133, 45, 'uploads/products/1/ELFCMP1_1760110279_1.png', 0),
(134, 46, 'uploads/products/1/ELFCGYVZ1_1760112144_0.jpg', 0),
(135, 46, 'uploads/products/1/ELFCGYVZ1_1760112145_1.jpg', 0),
(136, 46, 'uploads/products/1/ELFCGYVZ1_1760112145_2.jpg', 0),
(137, 47, 'uploads/products/1/ELFCWRVZ1_1760112448_0.jpg', 0),
(138, 47, 'uploads/products/1/ELFCWRVZ1_1760112449_1.jpg', 0),
(139, 47, 'uploads/products/1/ELFCWRVZ1_1760112449_2.jpg', 0),
(140, 47, 'uploads/products/1/ELFCWRVZ1_1760112450_3.jpg', 0),
(141, 48, 'uploads/products/1/ELFCSGVZ1_1760113162_0.jpg', 0),
(142, 48, 'uploads/products/1/ELFCSGVZ1_1760113163_1.jpg', 0),
(143, 48, 'uploads/products/1/ELFCSGVZ1_1760113163_2.jpg', 0),
(144, 51, 'uploads/products/1/ELFCPPFC1_1760114780_0.jpeg', 0),
(145, 51, 'uploads/products/1/ELFCPPFC1_1760114780_1.jpeg', 0),
(146, 51, 'uploads/products/1/ELFCPPFC1_1760114780_2.jpeg', 0),
(147, 51, 'uploads/products/1/ELFCPPFC1_1760114780_3.jpeg', 0),
(148, 52, 'uploads/products/1/ELFCCCGC1_1760116029_0.jpg', 0),
(149, 52, 'uploads/products/1/ELFCCCGC1_1760116030_1.jpg', 0),
(150, 52, 'uploads/products/1/ELFCCCGC1_1760116031_2.jpg', 0),
(151, 52, 'uploads/products/1/ELFCCCGC1_1760116032_3.jpg', 0),
(152, 53, 'uploads/products/1/ELFCSCCGC1_1760117039_0.jpg', 0),
(153, 53, 'uploads/products/1/ELFCSCCGC1_1760117041_1.jpg', 0),
(154, 53, 'uploads/products/1/ELFCSCCGC1_1760117042_2.jpg', 0),
(155, 53, 'uploads/products/1/ELFCSCCGC1_1760117043_3.jpg', 0),
(240, 83, 'uploads/products/4/ELLPLKR1_1761981895_1.jpg', 0),
(239, 82, 'uploads/products/4/ELLKW1_1761981672_2.jpg', 0),
(238, 82, 'uploads/products/4/ELLKW1_1761981672_1.jpg', 0),
(235, 55, 'uploads/products/1/ELFCSCCG1_1761319058_1.jpg', 0),
(160, 56, 'uploads/products/1/ELFCFCB1_1760166273_0.jpg', 0),
(161, 56, 'uploads/products/1/ELFCFCB1_1760166274_1.jpg', 0),
(162, 56, 'uploads/products/1/ELFCFCB1_1760166274_2.jpg', 0),
(163, 56, 'uploads/products/1/ELFCFCB1_1760166275_3.jpg', 0),
(164, 57, 'uploads/products/1/ELFCFCSW1_1760166828_0.jpg', 0),
(165, 57, 'uploads/products/1/ELFCFCSW1_1760166828_1.jpg', 0),
(166, 57, 'uploads/products/1/ELFCFCSW1_1760166829_2.jpg', 0),
(167, 57, 'uploads/products/1/ELFCFCSW1_1760166830_3.jpg', 0),
(175, 61, 'uploads/products/1/ELFCRWFC1_1760173810_4.jpg', 0),
(174, 61, 'uploads/products/1/ELFCRWFC1_1760173810_3.jpg', 0),
(173, 61, 'uploads/products/1/ELFCRWFC1_1760173809_2.jpg', 0),
(172, 61, 'uploads/products/1/ELFCRWFC1_1760173809_1.jpg', 0),
(176, 62, 'uploads/products/1/ELFCWCM1_1760174158_0.jpg', 0),
(177, 62, 'uploads/products/1/ELFCWCM1_1760174159_1.jpg', 0),
(178, 62, 'uploads/products/1/ELFCWCM1_1760174215_1.jpg', 0),
(179, 62, 'uploads/products/1/ELFCWCM1_1760174215_2.jpg', 0),
(180, 63, 'uploads/products/1/ELFCBGW1_1760193752_0.jpg', 0),
(181, 63, 'uploads/products/1/ELFCBGW1_1760193753_1.jpg', 0),
(182, 63, 'uploads/products/1/ELFCBGW1_1760193812_1.jpg', 0),
(183, 63, 'uploads/products/1/ELFCBGW1_1760193813_2.jpg', 0),
(184, 64, 'uploads/products/1/ELFCCSO1_1760194013_0.jpg', 0),
(185, 64, 'uploads/products/1/ELFCCSO1_1760194014_1.jpg', 0),
(186, 64, 'uploads/products/1/ELFCCSO1_1760194089_1.jpg', 0),
(187, 64, 'uploads/products/1/ELFCCSO1_1760194090_2.jpg', 0),
(188, 65, 'uploads/products/1/ELFCCSB1_1760194352_0.jpg', 0),
(189, 65, 'uploads/products/1/ELFCCSB1_1760194353_1.jpg', 0),
(190, 65, 'uploads/products/1/ELFCCSB1_1760194422_1.jpg', 0),
(191, 65, 'uploads/products/1/ELFCCSB1_1760194423_2.jpg', 0),
(192, 66, 'uploads/products/1/ELFCRSV1_1760195695_0.jpg', 0),
(193, 66, 'uploads/products/1/ELFCRSV1_1760195696_1.jpg', 0),
(194, 66, 'uploads/products/1/ELFCRSV1_1760195760_1.jpg', 0),
(195, 66, 'uploads/products/1/ELFCRSV1_1760195760_2.jpg', 0),
(196, 67, 'uploads/products/1/ELFCSGC1_1760196249_0.jpg', 0),
(197, 67, 'uploads/products/1/ELFCSGC1_1760196250_1.jpg', 0),
(198, 67, 'uploads/products/1/ELFCSGC1_1760196313_1.jpg', 0),
(199, 67, 'uploads/products/1/ELFCSGC1_1760196314_2.jpg', 0),
(205, 68, 'uploads/products/1/ELFCWM2_1760197363_3.jpg', 0),
(204, 68, 'uploads/products/1/ELFCWM2_1760197362_2.jpg', 0),
(203, 68, 'uploads/products/1/ELFCWM2_1760197361_1.jpg', 0),
(206, 69, 'uploads/products/1/ELFCPHB1_1760199665_0.jpg', 0),
(207, 69, 'uploads/products/1/ELFCPHB1_1760199666_1.jpg', 0),
(208, 69, 'uploads/products/1/ELFCPHB1_1760199667_2.jpg', 0),
(209, 70, 'uploads/products/1/ELFCPHS1_1760200086_0.jpg', 0),
(210, 70, 'uploads/products/1/ELFCPHS1_1760200087_1.jpg', 0),
(211, 71, 'uploads/products/1/ELFCPHG1_1760200682_0.jpg', 0),
(212, 71, 'uploads/products/1/ELFCPHG1_1760200682_1.jpg', 0),
(213, 71, 'uploads/products/1/ELFCPHG1_1760200683_2.jpg', 0),
(214, 72, 'uploads/products/1/ELFCCB1_1760336375_0.jpg', 0),
(215, 72, 'uploads/products/1/ELFCCB1_1760336376_1.jpg', 0),
(216, 73, 'uploads/products/1/ELFCGPC1_1760337285_0.jpg', 0),
(217, 73, 'uploads/products/1/ELFCGPC1_1760337287_1.jpg', 0),
(218, 73, 'uploads/products/1/ELFCGPC1_1760337349_1.jpg', 0),
(219, 73, 'uploads/products/1/ELFCGPC1_1760337350_2.jpg', 0),
(220, 74, 'uploads/products/1/ELFCBVC1_1760337572_0.jpg', 0),
(221, 74, 'uploads/products/1/ELFCBVC1_1760337574_1.jpg', 0),
(222, 74, 'uploads/products/1/ELFCBVC1_1760337574_2.jpg', 0),
(223, 75, 'uploads/products/1/ELFCTMMC1_1760337849_0.jpg', 0),
(224, 75, 'uploads/products/1/ELFCTMMC1_1760337849_1.jpg', 0),
(225, 75, 'uploads/products/1/ELFCTMMC1_1760337850_2.jpg', 0),
(226, 76, 'uploads/products/1/ELFCMRGW1_1760338157_0.jpg', 0),
(227, 76, 'uploads/products/1/ELFCMRGW1_1760338157_1.jpg', 0),
(228, 76, 'uploads/products/1/ELFCMRGW1_1760338158_2.jpg', 0),
(229, 77, 'uploads/products/1/ELFCMGW1_1760338466_0.jpg', 0),
(230, 77, 'uploads/products/1/ELFCMGW1_1760338466_1.jpg', 0),
(231, 77, 'uploads/products/1/ELFCMGW1_1760338467_2.jpg', 0),
(243, 84, 'uploads/products/4/EL5467A_1761982206_2.jpg', 0),
(242, 84, 'uploads/products/4/EL5467A_1761982206_1.jpg', 0),
(241, 83, 'uploads/products/4/ELLPLKR1_1761981895_2.jpg', 0),
(244, 85, 'uploads/products/4/EL5467C_1761982708_1.jpg', 0),
(245, 85, 'uploads/products/4/EL5467C_1761982708_2.jpg', 0),
(246, 86, 'uploads/products/4/ELLKG1_1761983112_1.jpg', 0),
(247, 86, 'uploads/products/4/ELLKG1_1761983112_2.jpg', 0),
(248, 87, 'uploads/products/4/ELAPCSB1_1761983622_1.jpg', 0),
(249, 87, 'uploads/products/4/ELAPCSB1_1761983622_2.jpg', 0),
(250, 88, 'uploads/products/4/ELACS1_1761985006_1.jpg', 0),
(251, 88, 'uploads/products/4/ELACS1_1761985006_2.jpg', 0),
(260, 89, 'uploads/products/4/ELGCCB1_1761987543_3.jpg', 0),
(259, 89, 'uploads/products/4/ELGCCB1_1761987543_2.jpg', 0),
(258, 89, 'uploads/products/4/ELGCCB1_1761987543_1.jpg', 0),
(255, 90, 'uploads/products/4/ELGCCB1_1761987362_1.jpg', 0),
(256, 90, 'uploads/products/4/ELGCCB1_1761987362_2.jpg', 0),
(257, 90, 'uploads/products/4/ELGCCB1_1761987362_3.jpg', 0),
(275, 91, 'uploads/products/2/ELJTR1_1761989372_3.jpg', 0),
(276, 91, 'uploads/products/2/ELJTR1_1761989372_4.jpg', 0),
(288, 92, 'uploads/products/2/EL5604C_1761989926_6.jpg', 0),
(287, 92, 'uploads/products/2/EL5604C_1761989926_5.jpg', 0),
(286, 92, 'uploads/products/2/EL5604C_1761989926_4.jpg', 0),
(285, 92, 'uploads/products/2/EL5604C_1761989926_3.jpg', 0),
(284, 92, 'uploads/products/2/EL5604C_1761989926_2.jpg', 0),
(283, 92, 'uploads/products/2/EL5604C_1761989926_1.jpg', 0),
(297, 93, 'uploads/products/4/EL5530C_1761995033_3.jpg', 0),
(296, 93, 'uploads/products/4/EL5530C_1761995033_2.jpg', 0),
(295, 93, 'uploads/products/4/EL5530C_1761995033_1.jpg', 0),
(298, 94, 'uploads/products/4/EL5530C2_1761995514_1.jpg', 0),
(299, 94, 'uploads/products/4/EL5530C2_1761995514_2.jpg', 0),
(300, 94, 'uploads/products/4/EL5530C2_1761995514_3.jpg', 0),
(301, 95, 'uploads/products/4/EL5530L_1761995863_1.jpg', 0),
(302, 95, 'uploads/products/4/EL5530L_1761995863_2.jpg', 0),
(303, 95, 'uploads/products/4/EL5530L_1761995863_3.jpg', 0),
(304, 96, 'uploads/products/2/EL5441Q_1762008219_1.jpg', 0),
(305, 96, 'uploads/products/2/EL5441Q_1762008220_2.jpg', 0),
(306, 96, 'uploads/products/2/EL5441Q_1762008220_3.jpg', 0),
(307, 96, 'uploads/products/2/EL5441Q_1762008220_4.jpg', 0),
(308, 96, 'uploads/products/2/EL5441Q_1762008220_5.jpg', 0),
(333, 97, 'uploads/products/2/ELAHP1_1762009522_5.jpg', 0),
(332, 97, 'uploads/products/2/ELAHP1_1762009522_4.jpg', 0),
(331, 97, 'uploads/products/2/ELAHP1_1762009522_3.jpg', 0),
(330, 97, 'uploads/products/2/ELAHP1_1762009522_2.jpg', 0),
(329, 97, 'uploads/products/2/ELAHP1_1762009522_1.jpg', 0),
(334, 98, 'uploads/products/2/EL5492I_1762009794_1.jpg', 0),
(335, 98, 'uploads/products/2/EL5492I_1762009795_2.jpg', 0),
(336, 98, 'uploads/products/2/EL5492I_1762009795_3.jpg', 0),
(337, 98, 'uploads/products/2/EL5492I_1762009796_4.jpg', 0),
(338, 98, 'uploads/products/2/EL5492I_1762009796_5.jpg', 0),
(339, 98, 'uploads/products/2/EL5492I_1762009797_6.jpg', 0),
(340, 99, 'uploads/products/2/EL5592B_1762010339_1.jpg', 0),
(341, 99, 'uploads/products/2/EL5592B_1762010339_2.jpg', 0),
(342, 99, 'uploads/products/2/EL5592B_1762010339_3.jpg', 0),
(343, 99, 'uploads/products/2/EL5592B_1762010339_4.jpg', 0),
(344, 99, 'uploads/products/2/EL5592B_1762010339_5.jpg', 0),
(345, 99, 'uploads/products/2/EL5592B_1762010339_6.jpg', 0),
(357, 100, 'uploads/products/2/EL5406J_1762011171_6.jpg', 0),
(356, 100, 'uploads/products/2/EL5406J_1762011171_5.jpg', 0),
(355, 100, 'uploads/products/2/EL5406J_1762011170_4.jpg', 0),
(354, 100, 'uploads/products/2/EL5406J_1762011170_3.jpg', 0),
(353, 100, 'uploads/products/2/EL5406J_1762011170_2.jpg', 0),
(352, 100, 'uploads/products/2/EL5406J_1762011170_1.jpg', 0),
(358, 101, 'uploads/products/2/EL5406JM_1762011690_1.jpg', 0),
(359, 101, 'uploads/products/2/EL5406JM_1762011690_2.jpg', 0),
(360, 101, 'uploads/products/2/EL5406JM_1762011691_3.jpg', 0),
(361, 101, 'uploads/products/2/EL5406JM_1762011691_4.jpg', 0),
(362, 101, 'uploads/products/2/EL5406JM_1762011691_5.jpg', 0),
(363, 102, 'uploads/products/2/EL5320K_1762012564_1.jpg', 0),
(364, 102, 'uploads/products/2/EL5320K_1762012564_2.jpg', 0),
(365, 102, 'uploads/products/2/EL5320K_1762012564_3.jpg', 0),
(366, 103, 'uploads/products/2/EL5320D_1762013053_1.jpg', 0),
(367, 103, 'uploads/products/2/EL5320D_1762013053_2.jpg', 0),
(368, 103, 'uploads/products/2/EL5320D_1762013054_3.jpg', 0),
(374, 104, 'uploads/products/4/EL5530SG_1762068733_3.jpg', 0),
(373, 104, 'uploads/products/4/EL5530SG_1762068733_2.jpg', 0),
(372, 104, 'uploads/products/4/EL5530SG_1762068733_1.jpg', 0),
(375, 106, 'uploads/products/4/ELACCBC1_1762069232_1.jpg', 0),
(376, 106, 'uploads/products/4/ELACCBC1_1762069232_2.jpg', 0),
(377, 107, 'uploads/products/4/ELACBB1_1762069509_1.jpg', 0),
(378, 107, 'uploads/products/4/ELACBB1_1762069509_2.jpg', 0),
(384, 108, 'uploads/products/4/ELLWB1_1762075612_3.jpg', 0),
(383, 108, 'uploads/products/4/ELLWB1_1762075612_2.jpg', 0),
(382, 108, 'uploads/products/4/ELLWB1_1762075612_1.jpg', 0),
(385, 109, 'uploads/products/2/EL5292E_1762075933_1.jpg', 0),
(386, 109, 'uploads/products/2/EL5292E_1762075933_2.jpg', 0),
(387, 109, 'uploads/products/2/EL5292E_1762075933_3.jpg', 0),
(388, 109, 'uploads/products/2/EL5292E_1762075933_4.jpg', 0),
(389, 109, 'uploads/products/2/EL5292E_1762075933_5.jpg', 0),
(390, 110, 'uploads/products/2/EL5292K_1762076264_1.jpg', 0),
(391, 110, 'uploads/products/2/EL5292K_1762076264_2.jpg', 0),
(392, 110, 'uploads/products/2/EL5292K_1762076264_3.jpg', 0),
(393, 111, 'uploads/products/2/EL5522A_1762076900_1.jpg', 0),
(394, 111, 'uploads/products/2/EL5522A_1762076900_2.jpg', 0),
(395, 111, 'uploads/products/2/EL5522A_1762076900_3.jpg', 0),
(396, 111, 'uploads/products/2/EL5522A_1762076900_4.jpg', 0),
(397, 111, 'uploads/products/2/EL5522A_1762076900_5.jpg', 0),
(398, 112, 'uploads/products/2/EL5522C_1762077366_1.jpg', 0),
(399, 112, 'uploads/products/2/EL5522C_1762077367_2.jpg', 0),
(400, 112, 'uploads/products/2/EL5522C_1762077367_3.jpg', 0),
(401, 112, 'uploads/products/2/EL5522C_1762077367_4.jpg', 0),
(402, 112, 'uploads/products/2/EL5522C_1762077367_5.jpg', 0),
(403, 112, 'uploads/products/2/EL5522C_1762077367_6.jpg', 0),
(404, 113, 'uploads/products/4/ELLKB1_1762077938_1.jpg', 0),
(405, 114, 'uploads/products/4/ELLGCG1_1762078481_1.jpg', 0),
(406, 114, 'uploads/products/4/ELLGCG1_1762078481_2.jpg', 0),
(407, 115, 'uploads/products/2/EL5337J_1762081038_1.jpg', 0),
(408, 115, 'uploads/products/2/EL5337J_1762081038_2.jpg', 0),
(409, 116, 'uploads/products/2/EL5337B_1762081399_1.jpg', 0),
(410, 116, 'uploads/products/2/EL5337B_1762081399_2.jpg', 0),
(411, 118, 'uploads/products/2/EL5301E_1762083023_1.jpg', 0),
(412, 118, 'uploads/products/2/EL5301E_1762083023_2.jpg', 0),
(413, 118, 'uploads/products/2/EL5301E_1762083023_3.jpg', 0),
(414, 118, 'uploads/products/2/EL5301E_1762083024_4.jpg', 0),
(415, 118, 'uploads/products/2/EL5301E_1762083024_5.jpg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `product_reviews`
--

CREATE TABLE IF NOT EXISTS `product_reviews` (
`id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `rating` int(11) DEFAULT '5',
  `review_text` text,
  `approved` tinyint(1) DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `product_reviews`
--

INSERT INTO `product_reviews` (`id`, `product_id`, `user_name`, `rating`, `review_text`, `approved`, `created_at`) VALUES
(1, 77, 'Uday Deshpande', 5, 'Best in Quality Products', 1, '2025-10-18 05:54:43');

-- --------------------------------------------------------

--
-- Table structure for table `product_subcategories`
--

CREATE TABLE IF NOT EXISTS `product_subcategories` (
  `product_id` int(11) NOT NULL,
  `subcategory_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `refund_policy`
--

CREATE TABLE IF NOT EXISTS `refund_policy` (
`id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `display_on_web` enum('Yes','No') NOT NULL DEFAULT 'No',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `refund_policy`
--

INSERT INTO `refund_policy` (`id`, `title`, `content`, `display_on_web`, `updated_at`) VALUES
(1, 'Returns, Exchange & Refund Policy', '<h3>Overview</h3>\r\n\r\n<p>This Returns &amp; Refunds Policy applies to all purchases made through&nbsp;<strong>Unnati Gifts</strong>&nbsp;and its brand&nbsp;<strong>Elleishka</strong>. By purchasing from our website, you agree to the terms outlined below regarding product returns, exchanges, and refunds.</p>\r\n\r\n<h3>Eligibility for Returns</h3>\r\n\r\n<ul>\r\n	<li>Items must be returned within&nbsp;<strong>7 days</strong>&nbsp;of delivery.</li>\r\n	<li>Products must be unused, unworn, and in their original packaging with tags intact.</li>\r\n	<li>Returns are not applicable on sale items, customized products, or gift cards.</li>\r\n	<li>Proof of purchase (order confirmation or invoice) is required.</li>\r\n</ul>\r\n\r\n<h3>Non-Returnable Items</h3>\r\n\r\n<ul>\r\n	<li>Personalized or custom-made products.</li>\r\n	<li>Gift cards and e-vouchers.</li>\r\n	<li>Products marked as &ldquo;Final Sale.&rdquo;</li>\r\n	<li>Items damaged due to misuse, negligence, or improper handling.</li>\r\n</ul>\r\n\r\n<h3>Return Process</h3>\r\n\r\n<ul>\r\n	<li>Contact us at info<a href="mailto:placeholder@elleishka.in">@elleishka.in</a>&nbsp;within the return window.</li>\r\n	<li>Provide order number, product details, and reason for return.</li>\r\n	<li>Our team will verify eligibility and issue a return authorization.</li>\r\n	<li>Ship the product back using a trackable courier service at your own expense (unless defective or wrong item sent).</li>\r\n</ul>\r\n\r\n<h3>Refund Process</h3>\r\n\r\n<ul>\r\n	<li>Once your return is received and inspected, we will notify you of approval or rejection.</li>\r\n	<li>If approved, your refund will be processed within&nbsp;<strong>7-10 business days</strong>.</li>\r\n	<li>Refunds will be issued to the original payment method only.</li>\r\n	<li>Shipping charges are non-refundable, except in cases of defective or incorrect products.</li>\r\n</ul>\r\n\r\n<h3>Exchange Policy</h3>\r\n\r\n<ul>\r\n	<li>Exchanges are subject to product availability.</li>\r\n	<li>If the desired item is unavailable, a refund will be processed instead.</li>\r\n	<li>Exchanges follow the same conditions as returns (unused, original packaging, proof of purchase).</li>\r\n</ul>\r\n\r\n<h3>Damaged or Defective Products</h3>\r\n\r\n<ul>\r\n	<li>If you receive a damaged or defective item, contact us within&nbsp;<strong>48 hours</strong>&nbsp;of delivery.</li>\r\n	<li>We may request photo/video evidence for verification.</li>\r\n	<li>A replacement, exchange, or full refund (including shipping costs) will be provided for verified cases.</li>\r\n</ul>\r\n\r\n<h3>Order Cancellations</h3>\r\n\r\n<ul>\r\n	<li>Orders can be cancelled within&nbsp;<strong>24 hours</strong>&nbsp;of placement for a full refund.</li>\r\n	<li>Once shipped, the order cannot be cancelled and will instead follow the return process.</li>\r\n</ul>\r\n\r\n<h3>Late or Missing Refunds</h3>\r\n\r\n<ul>\r\n	<li>If you haven&rsquo;t received your refund, first check your bank account again.</li>\r\n	<li>Contact your credit/debit card company; it may take time before a refund is posted.</li>\r\n	<li>Next, contact your bank; processing delays may occur.</li>\r\n	<li>If you&rsquo;ve done all of this and still haven&rsquo;t received your refund, contact us at info<a href="mailto:placeholder@elleishka.in">@elleishka.in</a>.</li>\r\n</ul>\r\n\r\n<h3>Exceptions &amp; Conditions</h3>\r\n\r\n<ul>\r\n	<li>We reserve the right to refuse returns if the product does not meet our return policy conditions.</li>\r\n	<li>Products purchased during promotional campaigns may have different return policies, which will be specified at the time of purchase.</li>\r\n	<li>Any fraudulent, abusive, or repetitive return patterns may result in refusal of service.</li>\r\n</ul>\r\n\r\n<h3>Changes to This Policy</h3>\r\n\r\n<ul>\r\n	<li>We reserve the right to update or modify this policy at any time without prior notice.</li>\r\n	<li>Changes will be effective immediately upon posting on this page.</li>\r\n	<li>Customers are encouraged to review the policy periodically.</li>\r\n</ul>\r\n\r\n<h3>Contact Information</h3>\r\n\r\n<p>For any questions regarding returns, exchanges, or refunds, please contact our support team at:&nbsp;<a href="mailto:placeholder@elleishka.in">placeholder@elleishka.in</a></p>\r\n', 'Yes', '2025-09-17 22:07:07');

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE IF NOT EXISTS `returns` (
`id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT '1',
  `reason` varchar(255) DEFAULT NULL,
  `status` enum('pending','in_process','completed','rejected') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `return_logs`
--

CREATE TABLE IF NOT EXISTS `return_logs` (
`id` int(11) NOT NULL,
  `return_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `admin_name` varchar(150) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `note` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `shipping_policy`
--

CREATE TABLE IF NOT EXISTS `shipping_policy` (
`id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `display_on_web` enum('Yes','No') NOT NULL DEFAULT 'No',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB  DEFAULT CHARSET=utf8mb4 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `shipping_policy`
--

INSERT INTO `shipping_policy` (`id`, `title`, `content`, `display_on_web`, `updated_at`) VALUES
(1, 'Shipping & Delivery Policy', '<p><span style="font-size:14px">We charge a minimum shipping fee of INR 150/- only for order values not exceeding inr 1000.00.<br />\r\nOrders are shipped through known courier partners only.<br />\r\nOrders are shipped within 24-48 hours post order receipt unless there is a long holiday situation / bad weather / civil disturbance, and in that case, you will be kept informed.<br />\r\nSometimes there are delays caused in transit due to various issues at the courier company&#39;s end. In such circumstances, you can contact us and we will do our best to keep you updated.<br />\r\nThe address you update is the one that the order will be shipped. In case the courier service provider is facing any issues in locating the site of delivery then we or the courier service partner shall connect with you on your number that you update with us for instruction.<br />\r\nIn case of situation that the courier is not able to deliver the product because of any reason for e.g.: house is locked, then re-attempt will be made. Two such re-attempts shall be made and in case packet still can&rsquo;t be delivered then it will be returned back to us. In this scenario you may ask us to:<br />\r\nSend the packet (order) back to you. In this scenario inr 300 will be charged extra for the second time that it is sent.<br />\r\nRefund the amount: In case you wish to get a refund of the amount you paid for order then inr 200 will be deducted for&nbsp;return&nbsp;charges</span></p>\r\n', 'Yes', '2025-09-17 23:23:40');

-- --------------------------------------------------------

--
-- Table structure for table `store_policy`
--

CREATE TABLE IF NOT EXISTS `store_policy` (
`id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` longtext NOT NULL,
  `display_on_web` enum('Yes','No') DEFAULT 'No',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE IF NOT EXISTS `subcategories` (
`id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `show_in_nav` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`, `show_in_nav`) VALUES
(1, 1, 'Mini', 1),
(2, 1, 'Potli', 1),
(3, 1, 'Clutches', 1),
(4, 2, 'Leather Backpacks', 1),
(7, 2, 'Leather Tote', 1),
(6, 2, 'Leather Cross Sling Bags', 1),
(8, 4, 'Leather Keychains', 1),
(9, 4, 'Leather Pouches', 1),
(10, 4, 'Leather Wallet', 1),
(11, 4, 'Leather AirPod Covers', 1),
(12, 4, 'Leather Goggle Cases', 1),
(13, 2, 'Handbags', 1);

-- --------------------------------------------------------

--
-- Table structure for table `terms_of_use`
--

CREATE TABLE IF NOT EXISTS `terms_of_use` (
`id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `display_on_web` enum('Yes','No') NOT NULL DEFAULT 'No',
  `updated_at` datetime NOT NULL
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `terms_of_use`
--

INSERT INTO `terms_of_use` (`id`, `title`, `content`, `display_on_web`, `updated_at`) VALUES
(1, 'Terms of Use', '<h2>Terms of Service</h2>\r\n\r\n<p>Elegant &bull; Handcrafted &bull; Timeless</p>\r\n\r\n<h3>Overview</h3>\r\n\r\n<p>This website is owned and operated by&nbsp;<strong>Unnati Gifts</strong>&nbsp;which owns the brand&nbsp;<strong>Elleishka</strong>. Throughout the site, the terms &ldquo;we&rdquo;, &ldquo;us&rdquo; and &ldquo;our&rdquo; refer to Unnati Gifts and its brand Elleishka, and offers in this website, including all information, tools, and services available from this site to you, conditioned upon your acceptance of all terms, conditions, policies, and notices stated here.</p>\r\n\r\n<p>By visiting our site and/or purchasing something from us, you engage in our &ldquo;Service&rdquo; and agree to be bound by the following terms and conditions (&ldquo;Terms of Service&rdquo;, &ldquo;Terms&rdquo;). These Terms of Service apply to all users of the site, including without limitation users who are browsers, vendors, customers, merchants, and/or contributors of content.</p>\r\n\r\n<p>Please read these Terms carefully before accessing or using our website. If you do not agree to all the terms and conditions, then you may not access the website or use any services.</p>\r\n\r\n<h3>Online Store Terms</h3>\r\n\r\n<ul>\r\n	<li>You must be at least the age of majority in your state/country to use this site.</li>\r\n	<li>You may not use our products for unlawful or unauthorized purposes.</li>\r\n	<li>You must not transmit any viruses, malware, or destructive code.</li>\r\n	<li>A breach or violation may result in immediate termination of services.</li>\r\n</ul>\r\n\r\n<h3>General Conditions</h3>\r\n\r\n<ul>\r\n	<li>We reserve the right to refuse service to anyone at any time.</li>\r\n	<li>Your content may be transferred unencrypted over networks (credit card info is always encrypted).</li>\r\n	<li>You agree not to reproduce, duplicate, or exploit our services without written permission.</li>\r\n</ul>\r\n\r\n<h3>Accuracy, Completeness &amp; Timeliness of Information</h3>\r\n\r\n<p>We are not responsible if information made available on this site is not accurate, complete or current. Any reliance on the material on this site is at your own risk.</p>\r\n\r\n<h3>Modifications to the Service &amp; Prices</h3>\r\n\r\n<p>Prices are subject to change without notice. We reserve the right to modify or discontinue the Service without prior notice.</p>\r\n\r\n<h3>Products or Services</h3>\r\n\r\n<p>Some products may be available exclusively online. These may have limited quantities and are subject to return/exchange under our Return Policy. We strive for accurate product display but colors may vary by device. We may limit sales, quantities, or discontinue products at our discretion.</p>\r\n\r\n<h3>Our Rights</h3>\r\n\r\n<p>We reserve the right to refuse or cancel any order. Restrictions may include orders placed under the same account, credit card, or shipping address. We may contact you if changes are made to your order.</p>\r\n\r\n<h3>Optional Tools</h3>\r\n\r\n<p>We may provide access to third-party tools &ldquo;as is&rdquo; and &ldquo;as available&rdquo; without warranties. Use at your own risk.</p>\r\n\r\n<h3>Third-Party Links</h3>\r\n\r\n<p>Third-party links may redirect you outside our site. We are not responsible for third-party content, products, or services. Review their policies carefully.</p>\r\n\r\n<h3>User Comments &amp; Submissions</h3>\r\n\r\n<p>Any comments, suggestions, or creative ideas submitted to us may be used without restriction. You agree your submissions will not violate third-party rights or contain unlawful/objectionable material.</p>\r\n\r\n<h3>Personal Information</h3>\r\n\r\n<p>Your submission of personal data is governed by our&nbsp;<a href="https://elleishka.in/UAT/privacy.php">Privacy Policy</a>.</p>\r\n\r\n<h3>Errors, Inaccuracies &amp; Omissions</h3>\r\n\r\n<p>Occasionally, information may contain typographical errors or omissions. We reserve the right to correct such errors and update content without prior notice.</p>\r\n\r\n<h3>Prohibited Uses</h3>\r\n\r\n<ul>\r\n	<li>For unlawful purposes.</li>\r\n	<li>To infringe intellectual property rights.</li>\r\n	<li>To harass, abuse, defame, or discriminate.</li>\r\n	<li>To upload viruses, malware, or malicious code.</li>\r\n	<li>To spam, phish, crawl, or scrape.</li>\r\n	<li>To bypass security features or misuse our services.</li>\r\n</ul>\r\n\r\n<h3>Disclaimer of Warranties; Limitation of Liability</h3>\r\n\r\n<p>We do not guarantee uninterrupted, error-free service. All products and services are provided &ldquo;as is&rdquo; and &ldquo;as available&rdquo; without warranties of any kind. We are not liable for damages of any kind arising from your use of our services or products.</p>\r\n\r\n<h3>Intellectual Property Rights</h3>\r\n\r\n<p>Unless otherwise indicated, the Site, Content, and Marks are owned or licensed by us and protected by intellectual property laws. No part may be copied, reproduced, or exploited without our written permission.</p>\r\n\r\n<h3>Indemnification</h3>\r\n\r\n<p>You agree to indemnify and hold harmless Unnati Gifts, its affiliates, officers, and service providers against any claims arising from your breach of these Terms.</p>\r\n\r\n<h3>Severability</h3>\r\n\r\n<p>If any provision of these Terms is deemed unlawful or unenforceable, it shall not affect the validity of remaining provisions.</p>\r\n\r\n<h3>Termination</h3>\r\n\r\n<p>These Terms remain effective until terminated by either you or us. We may suspend or terminate your access if you fail to comply with these Terms.</p>\r\n\r\n<h3>Entire Agreement</h3>\r\n\r\n<p>These Terms, along with policies posted on this site, constitute the entire agreement between you and us regarding the Service and supersede any prior agreements.</p>\r\n', 'Yes', '2025-09-17 21:46:41');

-- --------------------------------------------------------

--
-- Table structure for table `tracking_events`
--

CREATE TABLE IF NOT EXISTS `tracking_events` (
`id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `page` varchar(255) NOT NULL,
  `extra_info` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `tracking_events`
--

INSERT INTO `tracking_events` (`id`, `user_id`, `session_id`, `product_id`, `action`, `page`, `extra_info`, `created_at`) VALUES
(1, 1, '14b8gjtrnnrn9fmvvpa4ition1', 31, 'add_to_cart', 'product-detail.php', '', '2025-10-10 13:10:02'),
(2, 1, '14b8gjtrnnrn9fmvvpa4ition1', 30, 'add_to_cart', 'product-detail.php', '', '2025-10-10 13:11:12'),
(3, 0, 'jfvoleahdgf48alej58kfs5dv0', 76, 'add_to_cart', 'product-detail.php', '', '2025-10-16 20:48:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
`id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postcode` varchar(20) DEFAULT NULL,
  `is_guest` tinyint(1) DEFAULT '0',
  `status` enum('active','blocked','deleted') DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone`, `password`, `address`, `city`, `postcode`, `is_guest`, `status`, `created_at`) VALUES
(1, 'John', 'Doe', 'testuser@example.com', '9876543210', '482c811da5d5b4bc6d497ffa98491e38', '123 Test Street', 'Mumbai', '400001', 0, 'active', '2025-09-24 02:02:24'),
(2, 'uday', 'd', 'u@u', '7411275974', 'ec7105a5e5632d642d6c3fd4906d825b', 'fsdf', 'fdsfdfd', 'fdsfdsfsdfds', 0, 'active', '2025-10-10 08:04:28'),
(3, 'dsad', 'dsad', 'dd@dsa', '3232312', '42e85071a9e59431362d9ec0fb805a81', '321321321', '3213213213', '32321312323', 0, 'active', '2025-10-11 05:35:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminuser`
--
ALTER TABLE `adminuser`
 ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `username` (`username`), ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `applied_coupons`
--
ALTER TABLE `applied_coupons`
 ADD PRIMARY KEY (`id`), ADD KEY `cart_id` (`cart_id`), ADD KEY `coupon_code` (`coupon_code`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banner_slides`
--
ALTER TABLE `banner_slides`
 ADD PRIMARY KEY (`id`), ADD KEY `banner_id` (`banner_id`);

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
 ADD PRIMARY KEY (`id`), ADD KEY `cart_id` (`cart_id`), ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `classifications`
--
ALTER TABLE `classifications`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `compliance_policy`
--
ALTER TABLE `compliance_policy`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `corporate_requests`
--
ALTER TABLE `corporate_requests`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
 ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `coupon_logs`
--
ALTER TABLE `coupon_logs`
 ADD PRIMARY KEY (`id`), ADD KEY `coupon_id` (`coupon_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
 ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `tracking_id` (`tracking_id`), ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
 ADD PRIMARY KEY (`id`), ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `order_logs`
--
ALTER TABLE `order_logs`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_order_logs_order` (`order_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
 ADD PRIMARY KEY (`id`), ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `payment_logs`
--
ALTER TABLE `payment_logs`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_payment_logs_payment` (`payment_id`);

--
-- Indexes for table `payment_settings`
--
ALTER TABLE `payment_settings`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personalisation_requests`
--
ALTER TABLE `personalisation_requests`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `privacy_policy`
--
ALTER TABLE `privacy_policy`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
 ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `sku` (`sku`), ADD KEY `fk_products_category` (`category_id`), ADD KEY `fk_products_subcategory` (`subcategory_id`);

--
-- Indexes for table `product_classifications`
--
ALTER TABLE `product_classifications`
 ADD PRIMARY KEY (`product_id`,`classification_id`), ADD KEY `classification_id` (`classification_id`);

--
-- Indexes for table `product_colors`
--
ALTER TABLE `product_colors`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_color_images`
--
ALTER TABLE `product_color_images`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
 ADD PRIMARY KEY (`id`), ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product_reviews`
--
ALTER TABLE `product_reviews`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_subcategories`
--
ALTER TABLE `product_subcategories`
 ADD PRIMARY KEY (`product_id`,`subcategory_id`), ADD KEY `subcategory_id` (`subcategory_id`);

--
-- Indexes for table `refund_policy`
--
ALTER TABLE `refund_policy`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
 ADD PRIMARY KEY (`id`), ADD KEY `order_id` (`order_id`), ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `return_logs`
--
ALTER TABLE `return_logs`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_return_logs_return` (`return_id`);

--
-- Indexes for table `shipping_policy`
--
ALTER TABLE `shipping_policy`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `store_policy`
--
ALTER TABLE `store_policy`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
 ADD PRIMARY KEY (`id`), ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `terms_of_use`
--
ALTER TABLE `terms_of_use`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tracking_events`
--
ALTER TABLE `tracking_events`
 ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
 ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminuser`
--
ALTER TABLE `adminuser`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `applied_coupons`
--
ALTER TABLE `applied_coupons`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `banner_slides`
--
ALTER TABLE `banner_slides`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `classifications`
--
ALTER TABLE `classifications`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `compliance_policy`
--
ALTER TABLE `compliance_policy`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `corporate_requests`
--
ALTER TABLE `corporate_requests`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `coupon_logs`
--
ALTER TABLE `coupon_logs`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `order_logs`
--
ALTER TABLE `order_logs`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `payment_logs`
--
ALTER TABLE `payment_logs`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `payment_settings`
--
ALTER TABLE `payment_settings`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `personalisation_requests`
--
ALTER TABLE `personalisation_requests`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `privacy_policy`
--
ALTER TABLE `privacy_policy`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=121;
--
-- AUTO_INCREMENT for table `product_colors`
--
ALTER TABLE `product_colors`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `product_color_images`
--
ALTER TABLE `product_color_images`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=416;
--
-- AUTO_INCREMENT for table `product_reviews`
--
ALTER TABLE `product_reviews`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `refund_policy`
--
ALTER TABLE `refund_policy`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `return_logs`
--
ALTER TABLE `return_logs`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `shipping_policy`
--
ALTER TABLE `shipping_policy`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `store_policy`
--
ALTER TABLE `store_policy`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=14;
--
-- AUTO_INCREMENT for table `terms_of_use`
--
ALTER TABLE `terms_of_use`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tracking_events`
--
ALTER TABLE `tracking_events`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `banner_slides`
--
ALTER TABLE `banner_slides`
ADD CONSTRAINT `fk_banner_slides_banner` FOREIGN KEY (`banner_id`) REFERENCES `banners` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_logs`
--
ALTER TABLE `order_logs`
ADD CONSTRAINT `fk_order_logs_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payment_logs`
--
ALTER TABLE `payment_logs`
ADD CONSTRAINT `fk_payment_logs_payment` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `return_logs`
--
ALTER TABLE `return_logs`
ADD CONSTRAINT `fk_return_logs_return` FOREIGN KEY (`return_id`) REFERENCES `returns` (`id`) ON DELETE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
