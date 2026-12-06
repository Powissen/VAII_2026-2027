-- Adminer 6.2.0 MariaDB 13.0.2-MariaDB-ubu2604 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  `description` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1,	'Notebook',	NULL),
(2,	'Stolný počítač',	''),
(3,	'Grafická karta',	NULL),
(4,	'Monitor',	NULL),
(5,	'SSD Disk',	NULL),
(6,	'Prislušenstvo',	NULL);

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `category_id` int(4) DEFAULT NULL,
  `name` varchar(50) NOT NULL,
  `parameters` varchar(100) NOT NULL,
  `description` varchar(500) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(300) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_categories` (`category_id`),
  CONSTRAINT `fk_categories` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `products` (`id`, `category_id`, `name`, `parameters`, `description`, `price`, `image`) VALUES
(1,	1,	'Lenovo ThinkPad T480 i5',	'Intel Core i5, 16GB RAM, 512GB SSD, Windows 11 Pro',	'Odolný firemný notebook s dlhou výdržou batérie.',	349.00,	'https://www.renewit.in/wp-content/uploads/yootheme/cache/18/Untitled-design-2024-12-02T120545.010-18b0d1bc.png'),
(2,	1,	'Dell Latitude 5420',	'Intel Core i7-1185G7, 16GB RAM, 512GB NVMe, 14\" FHD',	'Ľahký ultrabook vhodný na prácu aj cestovanie.',	429.00,	'https://www.renewit.in/wp-content/uploads/yootheme/cache/18/Untitled-design-2024-12-02T120545.010-18b0d1bc.png'),
(3,	1,	'HP EliteBook 840 G7',	'Intel Core i5-10310U, 8GB RAM, 256GB SSD, Podsvietená klávesnica',	'Kovové šasi a vysoké zabezpečenie pre každodennú kancelársku prácu.',	319.00,	'https://www.renewit.in/wp-content/uploads/yootheme/cache/18/Untitled-design-2024-12-02T120545.010-18b0d1bc.png'),
(4,	2,	'Dell OptiPlex 7050 SFF',	'Intel Core i7-7700, 16GB RAM, 256GB SSD, Windows 11 Pro',	'Kompaktný kancelársky počítač s tichým chodom.',	279.00,	'https://www.renewit.in/wp-content/uploads/yootheme/cache/18/Untitled-design-2024-12-02T120545.010-18b0d1bc.png'),
(5,	2,	'HP ProDesk 600 G4 Tower',	'Intel Core i5-8500, 16GB RAM, 512GB SSD, DVD-RW',	'Výkonná zostava s možnosťou ďalšieho rozšírenia.',	299.00,	'https://www.renewit.in/wp-content/uploads/yootheme/cache/18/Untitled-design-2024-12-02T120545.010-18b0d1bc.png'),
(6,	3,	'NVIDIA GeForce RTX 3060 12GB',	'12GB GDDR6, 192-bit, PCIe 4.0, HDMI, 3x DisplayPort',	'Výborný pomer ceny a výkonu pre hranie vo Full HD a QHD.',	289.00,	'https://www.renewit.in/wp-content/uploads/yootheme/cache/18/Untitled-design-2024-12-02T120545.010-18b0d1bc.png'),
(7,	4,	'Dell UltraSharp U2422H',	'24\" IPS, 1920x1080, 60Hz, USB-C hub, Pivot',	'Profesionálny monitor s tenkými rámčekmi a verným podaním farieb.',	189.00,	'https://www.renewit.in/wp-content/uploads/yootheme/cache/18/Untitled-design-2024-12-02T120545.010-18b0d1bc.png'),
(8,	4,	'AOC 24G2SPU Gaming',	'23.8\" IPS, 165Hz, 1ms MPRT, FreeSync Premium',	'Herný monitor s plynulým obrazom a nízkou odozvou.',	159.00,	'https://www.renewit.in/wp-content/uploads/yootheme/cache/18/Untitled-design-2024-12-02T120545.010-18b0d1bc.png'),
(9,	6,	'Logitech MX Master 3S',	'Bezdrôtová, 8000 DPI, USB-C nabíjanie, tiché tlačidlá',	'Ergonomická myš pre maximálnu produktivitu pri práci.',	95.00,	'https://www.renewit.in/wp-content/uploads/yootheme/cache/18/Untitled-design-2024-12-02T120545.010-18b0d1bc.png'),
(10,	NULL,	'Univerzálna dokovacia stanica USB-C',	'2x HDMI, 3x USB 3.0, RJ-45 Ethernet, PD 100W',	'Rozširujúci hub pre notebooky a tablety bez priradenej kategórie.',	59.00,	'https://www.renewit.in/wp-content/uploads/yootheme/cache/18/Untitled-design-2024-12-02T120545.010-18b0d1bc.png');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `login` varchar(25) NOT NULL,
  `email` varchar(254) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `login`, `email`, `password`, `role`) VALUES
(1,	'admin',	'admin@example.com',	'$2y$10$GRA8D27bvZZw8b85CAwRee9NH5nj4CQA6PDFMc90pN9Wi4VAWq3yq',	'admin'),
(2,	'user',	'user@example.com',	'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',	'user');

-- 2026-12-06 15:57:12 UTC