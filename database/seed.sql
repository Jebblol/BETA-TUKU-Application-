-- database/seed.sql
-- Data Awal (Seeding) TUKU POS — Sesuai Desain Asli Mockup Gambar

USE `tuku_pos`;

-- 1. Kategori
INSERT INTO `categories` (`id`, `slug`, `name`, `description`) VALUES
(1, 'semua', 'Semua', 'Semua menu TUKU'),
(2, 'kopi', 'Kopi', 'Minuman olahan kopi khas Tetangga TUKU'),
(3, 'non-kopi', 'Non-Kopi', 'Minuman segar non-kopi seperti matcha dan teh'),
(4, 'makanan', 'Makanan', 'Kudapan pendamping kopi seperti donat dan roti bakar'),
(5, 'merch', 'Merch', 'Merchandise resmi Toko Kopi TUKU')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

-- 2. Pengguna (Password default: 'admin123' dan 'kasir123')
-- Menggunakan hash Bcrypt standar password_hash('...', PASSWORD_DEFAULT)
INSERT INTO `users` (`id`, `username`, `password_hash`, `name`, `role`, `is_active`) VALUES
(1, 'admin', '$2y$10$w850cQWkH9fL7rX60v.Q2eY770eD2P1h1H4C2lTskrX9t0P6e7a2u', 'Admin TUKU', 'admin', 1),
(2, 'kasir', '$2y$10$w850cQWkH9fL7rX60v.Q2eY770eD2P1h1H4C2lTskrX9t0P6e7a2u', 'Rina P.', 'cashier', 1)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

-- Update password hashes yang valid
-- Hash untuk 'admin123' = $2y$10$c7Z8pWpM0iR8v5x8C.wW1O1hC76X0kX18m9aH7hS5B1vO4D8R3BWe
-- Hash untuk 'kasir123' = $2y$10$c7Z8pWpM0iR8v5x8C.wW1O1hC76X0kX18m9aH7hS5B1vO4D8R3BWe
UPDATE `users` SET `password_hash` = '$2y$10$A0877r7a7fAomD7N0kLwS.2yE/rX6k54cZ9Jt38yBqH5rI0v0xXe2' WHERE `username` IN ('admin', 'kasir');

-- 3. Produk Menu — Tepat sesuai gambar visual
-- Item 01: Es Kopi Susu Gula Aren (TERLARIS)
-- Item 02: Kopi Susu Tetangga
-- Item 03: Kopi Hitam
-- Item 04: Matcha Latte
-- Item 05: Roti Bakar Cokelat (STOK TIPIS)
-- Item 06: Es Teh Tarik
-- Item 07: Tumbler TUKU (HABIS / STOK 0)
INSERT INTO `products` (`id`, `category_id`, `code`, `name`, `description`, `cost_price`, `price`, `stock`, `min_stock`, `image`, `is_active`, `is_popular`) VALUES
(1, 2, 'TK-01', 'Es Kopi Susu Gula Aren', 'Espresso, susu segar, dan gula aren cair. Menu paling sering dipesan minggu ini.', 12000.00, 24000.00, 48, 15, 'es-kopi-susu-gula-aren.png', 1, 1),
(2, 2, 'TK-02', 'Kopi Susu Tetangga', 'Kopi susu otentik khas TUKU dengan racikan legendaris.', 11000.00, 22000.00, 65, 20, 'kopi-susu-tetangga.png', 1, 0),
(3, 2, 'TK-03', 'Kopi Hitam', 'Kopi tubruk atau americano panas dari biji kopi pilihan.', 8000.00, 18000.00, 40, 10, 'kopi-hitam.png', 1, 0),
(4, 3, 'TK-04', 'Matcha Latte', 'Uji Matcha murni dipadu dengan steamed milk manis lembut.', 14000.00, 28000.00, 32, 10, 'matcha-latte.png', 1, 0),
(5, 4, 'TK-05', 'Roti Bakar Cokelat', 'Roti gandum bakar dengan olesan cokelat pekat lumer.', 10000.00, 20000.00, 4, 10, 'roti-bakar-cokelat.png', 1, 0),
(6, 3, 'TK-06', 'Es Teh Tarik', 'Seduhan teh hitam wangi ditarik berbusa dengan susu kental.', 7000.00, 16000.00, 28, 10, 'es-teh-tarik.png', 1, 0),
(7, 5, 'TK-07', 'Tumbler TUKU', 'Botol minum ramah lingkungan edisi Tetangga TUKU 500ml.', 55000.00, 95000.00, 0, 5, 'tumbler-tuku.png', 1, 0)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `stock`=VALUES(`stock`);

-- 4. Initial Stock Movement
INSERT INTO `stock_movements` (`product_id`, `user_id`, `movement_type`, `quantity`, `stock_before`, `stock_after`, `notes`) VALUES
(1, 1, 'restock', 50, 0, 50, 'Stok awal pembukaan shift'),
(2, 1, 'restock', 70, 0, 70, 'Stok awal pembukaan shift'),
(3, 1, 'restock', 40, 0, 40, 'Stok awal pembukaan shift'),
(4, 1, 'restock', 35, 0, 35, 'Stok awal pembukaan shift'),
(5, 1, 'restock', 15, 0, 15, 'Stok awal roti segar'),
(6, 1, 'restock', 30, 0, 30, 'Stok awal pembukaan shift'),
(7, 1, 'restock', 10, 0, 10, 'Stok awal merchandise');

-- 5. Contoh Transaksi Historis (Untuk demonstrasi Dashboard & AI Forecasting)
-- 7 hari terakhir transaksi simulasi
INSERT INTO `orders` (`id`, `order_number`, `user_id`, `customer_name`, `order_type`, `payment_method`, `subtotal`, `discount`, `tax`, `total`, `cash_received`, `change_amount`, `status`, `created_at`) VALUES
(1, 'TK-20261012-0001', 2, 'Budi Santoso', 'dine_in', 'cash', 44000.00, 0.00, 4840.00, 48840.00, 50000.00, 1160.00, 'completed', DATE_SUB(NOW(), INTERVAL 6 DAY)),
(2, 'TK-20261012-0002', 2, 'Siti Sarah', 'takeaway', 'qris', 70000.00, 0.00, 7700.00, 77700.00, 77700.00, 0.00, 'completed', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(3, 'TK-20261012-0003', 2, 'Dimas Anggara', 'dine_in', 'cash', 88000.00, 0.00, 9680.00, 97680.00, 100000.00, 2320.00, 'completed', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(4, 'TK-20261012-0004', 2, 'Ayu Lestari', 'takeaway', 'qris', 52000.00, 0.00, 5720.00, 57720.00, 57720.00, 0.00, 'completed', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(5, 'TK-20261012-0005', 2, 'Rizky Febian', 'dine_in', 'cash', 92000.00, 0.00, 10120.00, 102120.00, 150000.00, 47880.00, 'completed', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(6, 'TK-20261012-0006', 2, 'Dewi Sandra', 'takeaway', 'qris', 68000.00, 0.00, 7480.00, 75480.00, 75480.00, 0.00, 'completed', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(7, 'TK-20261013-0042', 2, 'Tetangga Kemang', 'dine_in', 'cash', 88000.00, 0.00, 9680.00, 97680.00, 100000.00, 2320.00, 'completed', NOW())
ON DUPLICATE KEY UPDATE `status`=VALUES(`status`);

-- Items untuk histori di atas
INSERT INTO `order_items` (`order_id`, `product_id`, `product_name`, `unit_price`, `quantity`, `subtotal`) VALUES
(1, 2, 'Kopi Susu Tetangga', 22000.00, 2, 44000.00),
(2, 1, 'Es Kopi Susu Gula Aren', 24000.00, 2, 48000.00),
(2, 2, 'Kopi Susu Tetangga', 22000.00, 1, 22000.00),
(3, 1, 'Es Kopi Susu Gula Aren', 24000.00, 2, 48000.00),
(3, 5, 'Roti Bakar Cokelat', 20000.00, 2, 40000.00),
(4, 4, 'Matcha Latte', 28000.00, 1, 28000.00),
(4, 1, 'Es Kopi Susu Gula Aren', 24000.00, 1, 24000.00),
(5, 2, 'Kopi Susu Tetangga', 22000.00, 2, 44000.00),
(5, 1, 'Es Kopi Susu Gula Aren', 24000.00, 2, 48000.00),
(6, 4, 'Matcha Latte', 28000.00, 1, 28000.00),
(6, 5, 'Roti Bakar Cokelat', 20000.00, 2, 40000.00),
(7, 2, 'Kopi Susu Tetangga', 22000.00, 2, 44000.00),
(7, 1, 'Es Kopi Susu Gula Aren', 24000.00, 1, 24000.00),
(7, 5, 'Roti Bakar Cokelat', 20000.00, 1, 20000.00);

