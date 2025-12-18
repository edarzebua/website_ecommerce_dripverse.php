-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Des 2025 pada 14.38
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dripverse`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_id`, `product_id`, `quantity`) VALUES
(5, 1, 2, 2),
(6, 1, 1, 2),
(7, 1, 3, 1),
(8, 1, 4, 1),
(9, 1, 10, 1),
(10, 1, 8, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `status` enum('pending','completed','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_date`, `total_amount`, `payment_method`, `status`) VALUES
(1, 4, '2025-12-03 14:17:17', 750000.00, '', 'cancelled'),
(2, 1, '2025-12-03 14:21:10', 2400000.00, '', 'completed'),
(3, 1, '2025-12-03 14:27:44', 600000.00, '', 'completed'),
(4, 4, '2025-12-04 05:48:33', 250000.00, 'bank_transfer', 'completed'),
(5, 4, '2025-12-05 07:26:57', 300000.00, 'bank_transfer', 'completed'),
(6, 4, '2025-12-10 03:21:57', 1100000.00, 'bank_transfer', 'pending'),
(7, 4, '2025-12-10 03:35:18', 1800000.00, 'bank_transfer', 'pending');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 3, 5, 150000.00),
(2, 2, 5, 12, 200000.00),
(3, 3, 6, 1, 600000.00),
(4, 4, 1, 1, 250000.00),
(5, 5, 3, 2, 150000.00),
(6, 6, 1, 2, 250000.00),
(7, 6, 6, 1, 600000.00),
(8, 7, 1, 5, 250000.00),
(9, 7, 2, 1, 550000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image_url`, `stock`, `category`, `created_at`) VALUES
(1, 'Celana Abu Jeans', 'Jersey pullover oversize dengan desain New York 23.', 250000.00, 'assets/images/products/Celana_Abu Jeans.jpeg', 100, 'kaos', '2025-12-03 12:35:59'),
(2, 'Celana Cargo Oversize', 'Celana cargo oversize dengan efek robek.', 550000.00, 'assets/images/products/Celana_Baggy_Oversize_Hitam.png', 80, 'celana', '2025-12-03 12:35:59'),
(3, 'Celana Kantor Cream', 'Celana panjang cocok untuk kantor.', 150000.00, 'assets/images/products/Celana_Kantor_Cream.jpeg', 120, 'celana', '2025-12-03 12:35:59'),
(4, 'Hoodie Pria Premium', 'Hoodie pria premium dengan bahan nyaman.', 300000.00, 'assets/images/products/Hoodie_Pria_Premium.jpeg', 90, 'hoodie', '2025-12-03 12:35:59'),
(5, 'Kemeja Lengan Pendek Bahan Premium', 'Kemeja lengan pendek bahan premium.', 200000.00, 'assets/images/products/Celana_Cargo_Oversize_Hitam.jpeg', 110, 'kemeja', '2025-12-03 12:35:59'),
(6, 'Jaket Korea Premium', 'Jaket Korea dengan desain modern.', 600000.00, 'assets/images/products/Jaket_Korea_Premium.jpeg', 70, 'jaket', '2025-12-03 12:35:59'),
(7, 'Celana Baggy Oversize', 'Celana baggy oversize.', 500000.00, 'assets/images/products/Celana_Cargo_Oversize_Abu-abu.png', 75, 'celana', '2025-12-03 12:35:59'),
(8, 'Hoodie Pullover Oversize', 'Hoodie pullover oversize.', 300000.00, 'assets/images/products/Hoodie_Pullover_Oversize.jpeg', 85, 'hoodie', '2025-12-03 12:35:59'),
(9, 'Kaos Hitam Garis Putih', 'Kaos hitam dengan garis putih.', 120000.00, 'assets/images/products/Hoodie_Black_Casual_Collar_Long_Sleeve_Fabric.jpeg', 150, 'kaos', '2025-12-03 12:35:59'),
(10, 'New Collection', 'Hoodie Pullover Oversize', 250000.00, 'assets/images/products/New_Colection_Benner.png', 5, 'Jaket', '2025-12-03 12:42:23'),
(11, 'Celana Cargo Oversize Abu', 'Celana cargo oversize bahan premium stlye korea', 500.00, 'assets/images/products/Celana_Cargo_Oversize_Abu_Putih.jpeg', 50, 'celana', '2025-12-04 09:30:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postal_code` varchar(10) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `full_name`, `email`, `password`, `address`, `city`, `postal_code`, `phone`, `role`, `created_at`) VALUES
(1, 'edar', 'Edar Sama Daya Zebua', 'edar@gmail.com', '$2y$10$7AdKkCDIc2UWaSU7mJcAru7aWm0N2dfbgJVtSRK85kVos567LaBdC', 'Jl. Abdul Hakim Gg. Susuk 5 No.46', 'Medan', '-', '081260518695', 'admin', '2025-12-03 06:47:41'),
(2, 'andre', NULL, 'andre@gmail.com', '$2y$10$HLzXxweR2IiKRbf9AD.18O7DUS.9twZmdw0e/9NW/kMr4wCf5JXL6', NULL, NULL, NULL, NULL, 'user', '2025-12-03 13:46:30'),
(4, 'sama', 'Edar zebua', 'sama@gmail.com', '$2y$10$E2ha8UT0Hr9YvWpQzm61H.ssIJa4O8ECNHPCCG2mJaN0Lsa6NTWQS', 'Jl. Abdul Hakim Gg. Susuk 5 No.46', 'Medan', '-', '081260518695', 'user', '2025-12-03 14:11:34');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`product_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
