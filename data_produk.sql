-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/

-- Host: 127.0.0.1
-- Generation Time: Nov 06, 2025 at 12:27 PM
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
-- Database: `data_produk`
--

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` int(11) NOT NULL,
  `stok` int(11) NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `kategori` varchar(20) NOT NULL,
  `tanggal_input` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`nama_produk`, `deskripsi`, `harga`, `stok`, `gambar`, `kategori`, `tanggal_input`) VALUES
('Original Kies', 'Cookies klasik dengan choco chips manis dan tekstur lembut-renyah.', 12000, 17, 'original-kies.jpg', 'makanan', '2024-03-27'),
('Choco Cheww', 'Donat lembut dengan topping coklat lumer yang bikin nagih.', 12000, 12, 'choco-cheww.jpg', 'makanan', '2025-04-11'),
('Velvet Kies', 'Cookies red velvet dengan keju gurih dan aroma khas.', 16000, 13, 'velvet-kies.jpg', 'makanan', '2024-05-03'),
('Minty Oreo', 'Donat mint segar dipadukan dengan crumble Oreo yang crunchy.', 12000, 20, 'minty-oreo-cheww.jpg', 'makanan', '2025-07-19'),
('Hazelnut Latte Cheww', 'Latte creamy dengan aroma hazelnut yang hangat dan nikmat.', 18000, 9, 'hazelnut-latte-cheww.jpg', 'minuman', '2025-02-13'),
('Dark Choco Kies', 'Cookies dark chocolate dengan rasa coklat intens dan tidak terlalu manis.', 16000, 7, 'dark-choco-kies.jpg', 'makanan', '2024-04-23'),
('Iced Latte Cheww', 'Latte dingin segar dengan perpaduan susu creamy dan espresso kuat.', 18000, 10, 'iced-latte-cheww.jpg', 'minuman', '2024-12-10'),
('Latte Cheww', 'Latte hangat beraroma lembut, cocok untuk dinikmati kapan saja.', 18500, 13, 'latte-cheww.jpg', 'minuman', '2025-01-21'),
('Matcha Kies', 'Cookies matcha premium dengan rasa earthy dan manis seimbang.', 16000, 15, 'matcha-kies.jpg', 'makanan', '2025-07-17'),
('Matcha Latte Cheww', 'Matcha latte creamy dengan rasa matcha autentik dan menenangkan.', 18500, 11, 'matcha-latte-cheww.jpg', 'minuman', '2025-05-15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `produk`
--

ALTER TABLE produk
MODIFY tanggal_input TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
