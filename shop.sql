-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 08:41 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shop`
--

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `nip` tinyint UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `address` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `username` varchar(60) NOT NULL,
  `password` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`nip`, `name`, `address`, `username`, `password`) VALUES
(9, 'Rusdianto Timur', 'Jl. Kaliurang KM 5, Yogyakarta', 'rusdianto', 'rusdi123'),
(10, 'Siti Aminah', 'Jl. Malioboro No. 12, Yogyakarta', 'sitiaminah', 'siti12345'),
(11, 'Andi Wijaya', 'Jl. Gejayan No. 45, Sleman', 'andiwijaya', 'andi12345');

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id_item` smallint UNSIGNED NOT NULL,
  `item_name` varchar(60) NOT NULL,
  `price` decimal(10,0) UNSIGNED NOT NULL,
  `quantity` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id_item`, `item_name`, `price`, `quantity`) VALUES
(1, 'Buku Tulis Sinar Dunia 58 Lembar', 6000, 63),
(2, 'Pulpen Standard AE7 Hitam', 2000, 109),
(3, 'Penghapus Faber-Castell', 4000, 75);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id_transaction` varchar(10) NOT NULL,
  `id_item` smallint UNSIGNED NOT NULL,
  `price` decimal(10,0) UNSIGNED DEFAULT NULL,
  `qty` int UNSIGNED NOT NULL,
  `total_price` decimal(10,0) DEFAULT NULL,
  `nip` tinyint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id_transaction`, `id_item`, `price`, `qty`, `total_price`, `nip`) VALUES
('01', 1, 6000, 25, 150000, 9),
('02', 3, 4000, 5, 20000, 9),
('03', 2, 2000, 20, 40000, 9),
('04', 1, 6000, 12, 72000, 11),
('05', 2, 2000, 21, 42000, 11);

--
-- Triggers `transactions`
--
DELIMITER $$
CREATE TRIGGER `trigger_automatic_price` BEFORE INSERT ON `transactions` FOR EACH ROW BEGIN

    SET NEW.price = (SELECT price FROM items WHERE items.id_item = NEW.id_item);

    SET NEW.total_price = NEW.price * NEW.qty;
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`nip`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id_item`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id_transaction`),
  ADD KEY `id_item` (`id_item`),
  ADD KEY `nip` (`nip`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `nip` tinyint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id_item` smallint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `fk_transactions_items` FOREIGN KEY (`id_item`) REFERENCES `items` (`id_item`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `fk_transactions_nip` FOREIGN KEY (`nip`) REFERENCES `employees` (`nip`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
