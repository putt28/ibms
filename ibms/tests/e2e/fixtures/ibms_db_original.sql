-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 01:38 PM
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
-- Database: `ibms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

CREATE TABLE `attendances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `attendance_date` date NOT NULL,
  `check_in` time DEFAULT NULL,
  `check_out` time DEFAULT NULL,
  `status` enum('present','leave','sick','absent') NOT NULL DEFAULT 'present',
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `updated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendances`
--

INSERT INTO `attendances` (`id`, `employee_id`, `attendance_date`, `check_in`, `check_out`, `status`, `notes`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-11-18', '08:00:00', '16:00:00', 'present', NULL, 1, 1, '2026-11-18 03:55:48', '2026-11-18 03:55:48'),
(2, 1, '2026-11-17', '08:00:00', '16:00:00', 'present', NULL, 1, 1, '2026-11-18 03:56:30', '2026-11-18 03:56:30'),
(3, 2, '2026-11-02', NULL, NULL, 'present', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(4, 2, '2026-11-03', NULL, NULL, 'present', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(5, 2, '2026-11-04', NULL, NULL, 'present', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(6, 2, '2026-11-05', NULL, NULL, 'present', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(7, 2, '2026-11-06', NULL, NULL, 'present', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(8, 2, '2026-11-09', NULL, NULL, 'present', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(9, 2, '2026-11-10', NULL, NULL, 'present', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(10, 2, '2026-11-11', NULL, NULL, 'leave', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(11, 2, '2026-11-12', NULL, NULL, 'present', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(12, 2, '2026-11-13', NULL, NULL, 'present', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(13, 2, '2026-11-16', NULL, NULL, 'present', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(14, 2, '2026-11-17', NULL, NULL, 'sick', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(15, 2, '2026-11-18', NULL, NULL, 'present', NULL, 1, 1, '2026-11-18 04:38:14', '2026-11-18 04:38:14'),
(16, 5, '2026-11-18', '22:55:02', '22:55:04', 'present', 'Absensi mandiri karyawan', 6, 6, '2026-11-18 22:55:02', '2026-11-18 22:55:04');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `description`, `created_at`, `updated_at`, `company_id`) VALUES
(1, 'Elektronik', 'Kategori Elektronik', NULL, NULL, NULL),
(2, 'Peralatan Kantor', 'Kategori Peralatan Kantor', NULL, NULL, NULL),
(3, 'Perlengkapan Rumah Tangga', 'Kategori Perlengkapan Rumah Tangga', NULL, NULL, NULL),
(4, 'Makanan dan Minuman', 'Kategori Makanan dan Minuman', NULL, NULL, NULL),
(5, 'Lainnya', 'Kategori Lainnya', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `created_at`) VALUES
(1, 'PT Maju Jaya Distribusi', '2026-11-22 07:03:20');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_code` varchar(50) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `company_id`, `customer_code`, `customer_name`, `phone`, `email`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'CUS-261117-C305A3', '12240016 Putri Ramadhani', '089281927658', '12240016@cyber-univ.ac.id', 'naga\r\n', 'active', '2026-11-17 13:38:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `employee_code` varchar(30) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `gender` enum('male','female') DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `position` varchar(100) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `join_date` date NOT NULL,
  `employment_type` enum('permanent','contract','intern') NOT NULL DEFAULT 'permanent',
  `basic_salary` decimal(18,2) NOT NULL DEFAULT 0.00,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `user_id`, `employee_code`, `full_name`, `gender`, `phone`, `email`, `address`, `position`, `department`, `join_date`, `employment_type`, `basic_salary`, `status`, `created_at`, `updated_at`, `company_id`) VALUES
(1, 2, 'EMP-001', 'rayssa', 'female', '081217336144', '12240005@cyber-univ.ac.id', NULL, 'Staff Gudang', 'Gudang', '2026-10-01', 'permanent', 5000000.00, 'active', '2026-11-18 03:49:52', '2026-11-18 05:02:28', NULL),
(2, NULL, 'EMP-002', 'reynald', 'male', '081217556700', '12240014@cyber-univ.ac.id', NULL, 'Staff Gudang', 'Gudang', '2026-11-02', 'permanent', 5000000.00, 'active', '2026-11-18 04:37:11', '2026-11-18 04:37:18', NULL),
(3, NULL, 'EMP-003', 'Aqila', 'female', NULL, '12240001@cyber-univ.ac.id', NULL, 'Staff HR', 'HR', '2026-09-01', 'permanent', 5500000.00, 'active', '2026-11-18 15:14:32', '2026-11-18 15:23:32', NULL),
(4, NULL, 'EMP-004', 'putri', 'female', NULL, NULL, NULL, 'Staff Keuangan', 'finance', '2026-09-01', 'permanent', 5500000.00, 'active', '2026-11-18 15:23:20', '2026-11-18 15:23:43', NULL),
(5, 6, 'EMP-005', 'dino', 'male', NULL, NULL, NULL, 'Staff Gudang', 'Gudang', '2026-11-01', 'permanent', 5000000.00, 'active', '2026-11-18 15:48:06', '2026-11-18 15:48:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `goods_receipts`
--

CREATE TABLE `goods_receipts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `receipt_number` varchar(50) NOT NULL,
  `purchase_order_id` bigint(20) UNSIGNED NOT NULL,
  `received_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `received_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `goods_receipts`
--

INSERT INTO `goods_receipts` (`id`, `receipt_number`, `purchase_order_id`, `received_date`, `notes`, `received_by`, `created_at`) VALUES
(1, 'GR-261113-90BA4D', 1, '2026-11-13', '', 1, '2026-11-13 16:24:41');

-- --------------------------------------------------------

--
-- Table structure for table `goods_receipt_items`
--

CREATE TABLE `goods_receipt_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `goods_receipt_id` bigint(20) UNSIGNED NOT NULL,
  `purchase_order_item_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` decimal(18,3) NOT NULL DEFAULT 0.000,
  `unit_cost` decimal(18,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(18,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `goods_receipt_items`
--

INSERT INTO `goods_receipt_items` (`id`, `goods_receipt_id`, `purchase_order_item_id`, `product_id`, `quantity`, `unit_cost`, `subtotal`) VALUES
(1, 1, 1, 1, 5.000, 3700000.00, 18500000.00);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-11-07-133258', 'App\\Database\\Migrations\\CreateRolesTable', 'default', 'App', 1794058870, 1),
(2, '2026-11-07-133441', 'App\\Database\\Migrations\\CreateUsersTable', 'default', 'App', 1794058870, 1),
(3, '2026-11-07-143419', 'App\\Database\\Migrations\\CreateInventoryTables', 'default', 'App', 1794062115, 2),
(4, '2026-11-10-232923', 'App\\Database\\Migrations\\CreateSuppliersTable', 'default', 'App', 1794353459, 3),
(5, '2026-11-10-234014', 'App\\Database\\Migrations\\CreatePurchaseOrdersTable', 'default', 'App', 1794354417, 4),
(6, '2026-11-10-234219', 'App\\Database\\Migrations\\CreatePurchaseOrderItemsTable', 'default', 'App', 1794354417, 4),
(7, '2026-11-10-234356', 'App\\Database\\Migrations\\CreateGoodsReceiptsTable', 'default', 'App', 1794354417, 4),
(8, '2026-11-10-234554', 'App\\Database\\Migrations\\CreateGoodsReceiptItemsTable', 'default', 'App', 1794354417, 4);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(10) UNSIGNED DEFAULT NULL,
  `sales_id` bigint(20) UNSIGNED NOT NULL,
  `payment_date` datetime NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `payment_method` enum('cash','transfer','other') NOT NULL DEFAULT 'cash',
  `reference_number` varchar(100) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `company_id`, `sales_id`, `payment_date`, `amount`, `payment_method`, `reference_number`, `notes`, `created_by`, `created_at`) VALUES
(1, NULL, 1, '2026-11-17 13:39:50', 0.41, 'cash', '', '', 1, '2026-11-17 13:39:50'),
(2, NULL, 1, '2026-11-17 13:41:01', 8000000.00, 'transfer', '', '', 1, '2026-11-17 13:41:01'),
(3, NULL, 1, '2026-11-18 15:58:15', 5000000.00, 'transfer', NULL, NULL, 1, '2026-11-18 15:58:15'),
(4, NULL, 1, '2026-11-18 15:58:37', 5000000.00, 'transfer', NULL, NULL, 1, '2026-11-18 15:58:37'),
(5, NULL, 1, '2026-11-20 06:59:12', 4499999.00, 'transfer', NULL, NULL, 1, '2026-11-20 06:59:12'),
(6, NULL, 1, '2026-11-20 06:59:23', 0.59, 'cash', NULL, NULL, 1, '2026-11-20 06:59:23');

-- --------------------------------------------------------

--
-- Table structure for table `payrolls`
--

CREATE TABLE `payrolls` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` bigint(20) UNSIGNED NOT NULL,
  `payroll_month` tinyint(3) UNSIGNED NOT NULL,
  `payroll_year` smallint(5) UNSIGNED NOT NULL,
  `basic_salary` decimal(18,2) NOT NULL DEFAULT 0.00,
  `allowance` decimal(18,2) NOT NULL DEFAULT 0.00,
  `deduction` decimal(18,2) NOT NULL DEFAULT 0.00,
  `net_salary` decimal(18,2) NOT NULL DEFAULT 0.00,
  `present_days` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `leave_days` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `sick_days` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `absent_days` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `status` enum('draft','finalized') NOT NULL DEFAULT 'draft',
  `finalized_at` datetime DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payrolls`
--

INSERT INTO `payrolls` (`id`, `employee_id`, `payroll_month`, `payroll_year`, `basic_salary`, `allowance`, `deduction`, `net_salary`, `present_days`, `leave_days`, `sick_days`, `absent_days`, `notes`, `status`, `finalized_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 11, 2026, 5000000.00, 250000.00, 10000.00, 5240000.00, 0, 0, 0, 0, NULL, 'finalized', '2026-11-18 03:51:03', 1, '2026-11-18 03:50:20', '2026-11-18 03:51:03');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `unit_id` bigint(20) UNSIGNED NOT NULL,
  `product_code` varchar(50) NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `purchase_price` decimal(18,2) NOT NULL DEFAULT 0.00,
  `selling_price` decimal(18,2) NOT NULL DEFAULT 0.00,
  `average_cost` decimal(18,2) NOT NULL DEFAULT 0.00,
  `current_stock` decimal(18,3) NOT NULL DEFAULT 0.000,
  `minimum_stock` decimal(18,3) NOT NULL DEFAULT 0.000,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `unit_id`, `product_code`, `product_name`, `purchase_price`, `selling_price`, `average_cost`, `current_stock`, `minimum_stock`, `description`, `status`, `created_at`, `updated_at`, `company_id`) VALUES
(1, 1, 1, 'PRD-261111-5365BF', 'Laptop ThinkPad ', 3700000.00, 4500000.00, 3700000.00, 7.000, 2.000, '', 'active', '2026-11-11 00:31:10', '2026-11-20 06:49:45', NULL),
(2, 1, 1, 'PRD-261120-21E074', 'Mouse Wireless Logitech', 85000.00, 115000.00, 85000.00, 0.000, 5.000, 'Mouse wireless untuk komputer dan laptop\r\n', 'inactive', '2026-11-20 04:36:51', '2026-11-20 06:41:53', NULL),
(3, 1, 1, 'PRD-261120-96B992', 'Flashdisk 32 GB', 48000.00, 65000.00, 48000.00, 20.000, 2.000, '', 'active', '2026-11-20 06:41:34', '2026-11-20 06:41:34', NULL),
(4, 1, 1, 'PRD-261120-B1E12F', 'Keyboard USB', 65000.00, 90000.00, 65000.00, 20.000, 2.000, '', 'active', '2026-11-20 06:43:24', '2026-11-20 06:43:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_orders`
--

CREATE TABLE `purchase_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `po_number` varchar(50) NOT NULL,
  `supplier_id` bigint(20) UNSIGNED NOT NULL,
  `order_date` date NOT NULL,
  `expected_date` date DEFAULT NULL,
  `total_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `status` enum('draft','ordered','partially_received','received','cancelled') NOT NULL DEFAULT 'draft',
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_orders`
--

INSERT INTO `purchase_orders` (`id`, `po_number`, `supplier_id`, `order_date`, `expected_date`, `total_amount`, `status`, `notes`, `created_by`, `created_at`, `updated_at`, `company_id`) VALUES
(1, 'PO-261113-3B28F8', 1, '2026-11-13', '2026-11-14', 18500000.00, 'received', '', 1, '2026-11-13 15:01:06', '2026-11-13 15:01:06', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order_items`
--

CREATE TABLE `purchase_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `purchase_order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` decimal(18,3) NOT NULL DEFAULT 0.000,
  `received_quantity` decimal(18,3) NOT NULL DEFAULT 0.000,
  `unit_price` decimal(18,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(18,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchase_order_items`
--

INSERT INTO `purchase_order_items` (`id`, `purchase_order_id`, `product_id`, `quantity`, `received_quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 1, 5.000, 5.000, 3700000.00, 18500000.00);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Owner', 'Mengelola dan memantau seluruh operasional perusahaan', NULL, NULL),
(2, 'Admin Gudang', 'Mengelola persediaan dan barang', NULL, NULL),
(3, 'Admin Keuangan', 'Mengelola transaksi dan laporan keuangan', NULL, NULL),
(4, 'Admin HRD', 'Mengelola karyawan, absensi dan payroll', NULL, NULL),
(5, 'Karyawan', 'Mengakses absensi dan informasi gaji pribadi', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(60) NOT NULL,
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `sale_date` datetime NOT NULL,
  `subtotal` decimal(18,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(18,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(18,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('unpaid','partial','paid') NOT NULL DEFAULT 'unpaid',
  `status` enum('completed','cancelled') NOT NULL DEFAULT 'completed',
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `invoice_number`, `customer_id`, `sale_date`, `subtotal`, `discount`, `grand_total`, `paid_amount`, `payment_status`, `status`, `notes`, `created_by`, `created_at`, `updated_at`, `company_id`) VALUES
(1, 'INV-20261117-538C24', 1, '2026-11-17 13:39:30', 22500000.00, 0.00, 22500000.00, 22500000.00, 'paid', 'completed', '', 1, '2026-11-17 13:39:30', '2026-11-20 06:59:23', NULL),
(2, 'INV-20261118-20521C', 1, '2026-11-18 01:42:49', 4500000.00, 0.00, 4500000.00, 0.00, 'unpaid', 'cancelled', '', 1, '2026-11-18 01:42:49', '2026-11-18 01:42:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales_items`
--

CREATE TABLE `sales_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` decimal(18,3) NOT NULL,
  `selling_price` decimal(18,2) NOT NULL,
  `cost_price` decimal(18,2) NOT NULL,
  `subtotal` decimal(18,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales_items`
--

INSERT INTO `sales_items` (`id`, `sales_id`, `product_id`, `quantity`, `selling_price`, `cost_price`, `subtotal`) VALUES
(1, 1, 1, 5.000, 4500000.00, 3700000.00, 22500000.00),
(2, 2, 1, 1.000, 4500000.00, 3700000.00, 4500000.00);

-- --------------------------------------------------------

--
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` int(10) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `reference_type` varchar(50) DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `movement_type` enum('initial','in','out','adjustment','reversal') NOT NULL,
  `quantity_in` decimal(18,3) NOT NULL DEFAULT 0.000,
  `quantity_out` decimal(18,3) NOT NULL DEFAULT 0.000,
  `unit_cost` decimal(18,2) NOT NULL DEFAULT 0.00,
  `balance_qty` decimal(18,3) NOT NULL DEFAULT 0.000,
  `balance_value` decimal(18,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `company_id`, `product_id`, `reference_type`, `reference_id`, `movement_type`, `quantity_in`, `quantity_out`, `unit_cost`, `balance_qty`, `balance_value`, `notes`, `created_by`, `created_at`) VALUES
(1, NULL, 1, 'initial', NULL, 'initial', 12.000, 0.000, 3700000.00, 12.000, 44400000.00, 'Stok awal produk', 1, '2026-11-11 00:31:10'),
(2, NULL, 1, 'goods_receipt', 1, 'in', 5.000, 0.000, 3700000.00, 17.000, 62900000.00, 'Penerimaan barang GR-261113-90BA4D', 1, '2026-11-13 16:24:41'),
(3, NULL, 1, 'adjustment', NULL, 'adjustment', 0.000, 5.000, 3700000.00, 12.000, 44400000.00, 'terjual', 1, '2026-11-16 14:18:18'),
(4, NULL, 1, 'sales', 1, 'out', 0.000, 5.000, 3700000.00, 7.000, 25900000.00, 'Penjualan INV-20261117-538C24', 1, '2026-11-17 13:39:30'),
(5, NULL, 1, 'sales', 2, 'out', 0.000, 1.000, 3700000.00, 6.000, 22200000.00, 'Penjualan INV-20261118-20521C', 1, '2026-11-18 01:42:49'),
(6, NULL, 1, 'sales_cancel', 2, 'reversal', 1.000, 0.000, 3700000.00, 7.000, 25900000.00, 'Pembatalan penjualan INV-20261118-20521C', 1, '2026-11-18 01:42:55'),
(7, NULL, 3, 'initial', NULL, 'initial', 20.000, 0.000, 48000.00, 20.000, 960000.00, 'Stok awal produk', 1, '2026-11-20 06:41:34'),
(8, NULL, 4, 'initial', NULL, 'initial', 20.000, 0.000, 65000.00, 20.000, 1300000.00, 'Stok awal produk', 1, '2026-11-20 06:43:24');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `supplier_code` varchar(50) NOT NULL,
  `supplier_name` varchar(150) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `company_id`, `supplier_code`, `supplier_name`, `contact_person`, `phone`, `email`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, NULL, 'SUP-261110-983992', 'PT Sumber Makmur', 'Jayana', '089281927658', 'supplier@example.com', 'Palembang, Sumatera Selatan', 'inactive', '2026-11-10 23:37:02', '2026-11-17 13:34:52'),
(2, NULL, 'SUP-261117-C89123', 'PT Cahaya Abadi', ' Putri Ramadhani', '081217556589', '12240016@cyber-univ.ac.id', 'jl naga', 'inactive', '2026-11-17 13:36:44', '2026-11-17 13:38:13'),
(3, NULL, 'SUP-261120-E076C7', 'CV Sumber Elektronik Jaya', 'Andi Pratama', '0812-0000-1001', 'sumber.elektronik@example.com', 'Jl. Mangga Dua Raya No. 15, Mangga Dua Selatan, Sawah Besar, Jakarta Pusat, DKI Jakarta 10730.', 'active', '2026-11-20 06:26:56', '2026-11-20 06:26:56'),
(4, NULL, 'SUP-261120-904BF3', 'CV Mitra ATK Nusantara', 'Budi Santoso', '0812-0000-1002', 'mitra.atk@example.com', 'Jl. Asemka No. 25, Pinangsia, Taman Sari, Jakarta Barat, DKI Jakarta 11110.', 'active', '2026-11-20 06:27:41', '2026-11-20 06:27:41'),
(5, 1, 'SUP-261122-B8DDFB', 'CV Mitra ATK Nusantara', '12240016 Putri Ramadhani', '', '12240016@cyber-univ.ac.id', 'jawa\r\n', 'active', '2026-11-22 07:54:03', '2026-11-22 07:54:03');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `unit_name` varchar(50) NOT NULL,
  `unit_symbol` varchar(20) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `unit_name`, `unit_symbol`, `created_at`, `updated_at`, `company_id`) VALUES
(1, 'Pieces', 'pcs', NULL, NULL, NULL),
(2, 'Kilogram', 'kg', NULL, NULL, NULL),
(3, 'Liter', 'ltr', NULL, NULL, NULL),
(4, 'Box', 'box', NULL, NULL, NULL),
(5, 'Meter', 'm', NULL, NULL, NULL),
(6, 'Dus', 'dus', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `company_id` bigint(20) UNSIGNED DEFAULT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `company_id`, `role_id`, `full_name`, `username`, `email`, `password_hash`, `status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 'Administrator Perusahaan', 'owner', 'owner@ibms.local', '$2y$10$fNZH7.s.ta0tyuKZjv58LexYvZKxncb/R8rAwaYqdb6sKv36pU/hu', 'active', '2026-11-20 04:11:46', NULL, '2026-11-20 04:11:46'),
(2, NULL, 5, 'rayssa', 'rayssa', NULL, '$2y$10$HCk.Zc9QAbGdl/6GFVgB8eHMuowvoN18zCMQ3RT218eLMdQxyD6bi', 'active', '2026-11-18 15:28:00', '2026-11-18 04:59:06', '2026-11-18 15:28:00'),
(3, NULL, 4, 'Aqila', 'aqila', '12240001@cyber-univ.ac.id', '$2y$10$XCitV2GM9LVhWYfmP4OxH.P1zKV/tOnFBnJvK9XCm1/.rxPt97WQG', 'active', '2026-11-18 15:27:04', '2026-11-18 15:15:22', '2026-11-18 15:27:04'),
(4, NULL, 3, 'putri', 'putri', NULL, '$2y$10$eNjfuiRY7QvQBAQLtxSy.e1EfJY7iGDEgpx3ZiUZd2.CIGYIjdMGy', 'active', '2026-11-18 15:27:42', '2026-11-18 15:24:38', '2026-11-18 15:27:42'),
(5, NULL, 2, 'reynald', 'reynald', NULL, '$2y$10$K..xHPH1LUXJlGNVIV4lHeVUkFXq5PCpFveHDCcdOssx601CV7Vse', 'active', '2026-11-18 15:25:40', '2026-11-18 15:25:25', '2026-11-18 15:25:40'),
(6, NULL, 5, 'dino', 'dino', NULL, '$2y$10$hrO2aYKz7ZhnHoa7rE95ougV1GDvGO11DaYPAfKba5usQchvGIzTG', 'active', '2026-11-18 15:54:55', '2026-11-18 15:49:07', '2026-11-18 15:54:55'),
(7, 1, 1, 'Andi Pratama', 'andiowner', 'andi.owner@example.com', '$2y$10$KtF.vby4EKsEZl0v63LHBOiHQ4aQqX4oEZghNexvrilYb3t2xBBw2', 'active', '2026-12-17 12:05:44', '2026-11-22 07:03:20', '2026-12-17 12:05:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendances`
--
ALTER TABLE `attendances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_employee_attendance` (`employee_id`,`attendance_date`),
  ADD KEY `idx_attendance_date` (`attendance_date`),
  ADD KEY `idx_attendance_status` (`status`),
  ADD KEY `fk_attendance_created_by` (`created_by`),
  ADD KEY `fk_attendance_updated_by` (`updated_by`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customer_code` (`customer_code`),
  ADD KEY `idx_customers_company` (`company_id`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_employee_code_company` (`company_id`,`employee_code`),
  ADD KEY `idx_employee_user` (`user_id`),
  ADD KEY `idx_employee_status` (`status`);

--
-- Indexes for table `goods_receipts`
--
ALTER TABLE `goods_receipts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`),
  ADD KEY `purchase_order_id` (`purchase_order_id`);

--
-- Indexes for table `goods_receipt_items`
--
ALTER TABLE `goods_receipt_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `goods_receipt_id` (`goods_receipt_id`),
  ADD KEY `purchase_order_item_id` (`purchase_order_item_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_payments_sales` (`sales_id`);

--
-- Indexes for table `payrolls`
--
ALTER TABLE `payrolls`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_payroll_period` (`employee_id`,`payroll_year`,`payroll_month`),
  ADD KEY `idx_payroll_period` (`payroll_year`,`payroll_month`),
  ADD KEY `fk_payroll_creator` (`created_by`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `product_code` (`product_code`),
  ADD KEY `products_category_id_foreign` (`category_id`),
  ADD KEY `products_unit_id_foreign` (`unit_id`);

--
-- Indexes for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `po_number` (`po_number`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `purchase_order_id` (`purchase_order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_number` (`invoice_number`),
  ADD KEY `idx_sales_customer` (`customer_id`),
  ADD KEY `idx_sales_date` (`sale_date`);

--
-- Indexes for table `sales_items`
--
ALTER TABLE `sales_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sales_items_sales` (`sales_id`),
  ADD KEY `idx_sales_items_product` (`product_id`);

--
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_movements_created_by_foreign` (`created_by`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `supplier_code` (`supplier_code`),
  ADD KEY `idx_suppliers_company` (`company_id`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unit_symbol` (`unit_symbol`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`),
  ADD KEY `fk_users_company` (`company_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendances`
--
ALTER TABLE `attendances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `goods_receipts`
--
ALTER TABLE `goods_receipts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `goods_receipt_items`
--
ALTER TABLE `goods_receipt_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payrolls`
--
ALTER TABLE `payrolls`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sales_items`
--
ALTER TABLE `sales_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `fk_attendance_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_attendance_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_attendance_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `fk_employees_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `goods_receipts`
--
ALTER TABLE `goods_receipts`
  ADD CONSTRAINT `goods_receipts_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`);

--
-- Constraints for table `goods_receipt_items`
--
ALTER TABLE `goods_receipt_items`
  ADD CONSTRAINT `goods_receipt_items_goods_receipt_id_foreign` FOREIGN KEY (`goods_receipt_id`) REFERENCES `goods_receipts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `goods_receipt_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `goods_receipt_items_purchase_order_item_id_foreign` FOREIGN KEY (`purchase_order_item_id`) REFERENCES `purchase_order_items` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_sales` FOREIGN KEY (`sales_id`) REFERENCES `sales` (`id`);

--
-- Constraints for table `payrolls`
--
ALTER TABLE `payrolls`
  ADD CONSTRAINT `fk_payroll_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_payroll_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `purchase_orders`
--
ALTER TABLE `purchase_orders`
  ADD CONSTRAINT `purchase_orders_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);

--
-- Constraints for table `purchase_order_items`
--
ALTER TABLE `purchase_order_items`
  ADD CONSTRAINT `purchase_order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `purchase_order_items_purchase_order_id_foreign` FOREIGN KEY (`purchase_order_id`) REFERENCES `purchase_orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sales_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

--
-- Constraints for table `sales_items`
--
ALTER TABLE `sales_items`
  ADD CONSTRAINT `fk_sales_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `fk_sales_items_sales` FOREIGN KEY (`sales_id`) REFERENCES `sales` (`id`);

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `stock_movements_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  ADD CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`),
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
