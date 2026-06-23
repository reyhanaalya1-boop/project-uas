-- Database: db_sales
-- ----------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `db_sales` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `db_sales`;

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'sales' COMMENT 'admin, sales, manager',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Default password for all accounts: "password"
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Admin', 'admin@admin.com', '$2a$12$rxwMC3zuN/TU00HQDKuUDuhWd/dmF0VzBa1RnxCkIwCIksjH4Hmgy', 'admin'),
('Manager', 'manager@manager.com', '$2a$12$rxwMC3zuN/TU00HQDKuUDuhWd/dmF0VzBa1RnxCkIwCIksjH4Hmgy', 'manager'),
('Sales Person', 'sales@sales.com', '$2a$12$rxwMC3zuN/TU00HQDKuUDuhWd/dmF0VzBa1RnxCkIwCIksjH4Hmgy', 'sales');

-- --------------------------------------------------------
-- Table: produks
-- --------------------------------------------------------
CREATE TABLE `produks` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` varchar(100) NOT NULL UNIQUE,
  `nama` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `produks` (`kode`, `nama`, `harga`, `stok`, `created_at`) VALUES
('PRD-001', 'Laptop ThinkPad X1', 15000000, 10, NOW()),
('PRD-002', 'Mouse Logitech M720', 350000, 50, NOW()),
('PRD-003', 'Keyboard Mechanical Keychron K2', 1200000, 30, NOW()),
('PRD-004', 'Monitor Dell 27" 4K', 8500000, 15, NOW()),
('PRD-005', 'Webcam Logitech C920', 650000, 25, NOW()),
('PRD-006', 'Headset Sony WH-1000XM5', 3500000, 20, NOW()),
('PRD-007', 'SSD Samsung 1TB', 1800000, 40, NOW()),
('PRD-008', 'RAM Kingston 16GB DDR4', 750000, 60, NOW()),
('PRD-009', 'USB Hub 4 Port', 150000, 100, NOW()),
('PRD-010', 'Mousepad Gaming XL', 85000, 75, NOW());

-- --------------------------------------------------------
-- Table: pelanggans
-- --------------------------------------------------------
CREATE TABLE `pelanggans` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `pelanggans` (`nama`, `alamat`, `telepon`, `created_at`) VALUES
('PT Maju Sejahtera', 'Jl. Sudirman No. 123, Jakarta', '021-5550123', NOW()),
('CV Karya Mandiri', 'Jl. Merdeka No. 45, Bandung', '022-5550456', NOW()),
('Toko Sukses Jaya', 'Jl. Diponegoro No. 78, Surabaya', '031-5550789', NOW()),
('PT Abadi Makmur', 'Jl. Gatot Subroto No. 56, Semarang', '024-5550567', NOW()),
('Fa Berkah Niaga', 'Jl. Ahmad Yani No. 90, Medan', '061-5550901', NOW()),
('UD Sinar Terang', 'Jl. Pahlawan No. 12, Makassar', '0411-5550123', NOW());

-- --------------------------------------------------------
-- Table: sales
-- --------------------------------------------------------
CREATE TABLE `sales` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `no_telepon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO `sales` (`nama`, `no_telepon`, `created_at`) VALUES
('Budi Santoso', '081234567890', NOW()),
('Siti Rahmawati', '082345678901', NOW()),
('Ahmad Hidayat', '083456789012', NOW()),
('Dewi Lestari', '084567890123', NOW());

-- --------------------------------------------------------
-- Table: orders
-- --------------------------------------------------------
CREATE TABLE `orders` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `no_order` varchar(100) NOT NULL UNIQUE,
  `tanggal` date NOT NULL,
  `sales_id` int(11) UNSIGNED NOT NULL,
  `pelanggan_id` int(11) UNSIGNED NOT NULL,
  `total` int(11) NOT NULL DEFAULT 0,
  `status` varchar(50) NOT NULL DEFAULT 'draft' COMMENT 'draft, dikirim, selesai, dibatalkan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sales_id` (`sales_id`),
  KEY `pelanggan_id` (`pelanggan_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`sales_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------
-- Table: order_details
-- --------------------------------------------------------
CREATE TABLE `order_details` (
  `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` int(11) UNSIGNED NOT NULL,
  `produk_id` int(11) UNSIGNED NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga_satuan` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `produk_id` (`produk_id`),
  CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
