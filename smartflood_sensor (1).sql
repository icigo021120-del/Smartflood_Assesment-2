-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 11, 2026 at 05:34 PM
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
-- Database: `smartflood_sensor`
--

-- --------------------------------------------------------

--
-- Table structure for table `monitoring`
--

CREATE TABLE `monitoring` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lokasi_sungai` varchar(255) NOT NULL,
  `waktu_pengukuran` datetime NOT NULL,
  `tinggi_air` int(11) NOT NULL,
  `status_banjir` enum('Aman','Waspada','Bahaya') DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `foto_bukti` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `monitoring`
--

INSERT INTO `monitoring` (`id`, `user_id`, `lokasi_sungai`, `waktu_pengukuran`, `tinggi_air`, `status_banjir`, `deskripsi`, `foto_bukti`) VALUES
(1, 1, 'Sungai Kuranji', '2026-06-01 18:29:00', 74, '', 'banjirnya tinggi, jadi agak masuk rumah, tapi aman', '1780561723_1be5886bceb504be756df4976e4b2fb8.jpg'),
(2, 1, 'Sungai naggalo', '2018-06-06 15:30:00', 20, '', 'nggak terlalu tinggi sih, aman', '1780561871_134029970428605476.jpg'),
(3, 1, 'Sungai Karanji', '2019-06-07 17:49:00', 5, '', 'Banjirnya agak tinggi ya, tapi alhamdulillah aman', 'flood_1780645701_6a227f45f3212.jpg'),
(4, 1, 'Sungai Banjar', '2026-06-05 09:48:00', 70, '', 'aman2', 'flood_1780645795_6a227fa324dc3.jpg'),
(5, 1, 'Sungai Terendam', '2026-06-05 10:15:00', 5000, '', 'Sudah di pinggang', 'flood_1780647418_6a2285fab3150.jpg'),
(6, 1, 'Sungai Baleendah', '2026-05-13 10:08:00', 100, '', 'Terjadi banjir yang membuat macet', 'flood_1780931401_6a26db490b118.jpeg');

--
-- Triggers `monitoring`
--
DELIMITER $$
CREATE TRIGGER `sebelum_insert_monitoring` BEFORE INSERT ON `monitoring` FOR EACH ROW BEGIN
    IF NEW.tinggi_air <= 50 THEN
        SET NEW.status_banjir = 'Aman';
    ELSEIF NEW.tinggi_air <= 100 THEN
        SET NEW.status_banjir = 'Waspada';
    ELSE
        SET NEW.status_banjir = 'Bahaya';
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `sebelum_update_monitoring` BEFORE UPDATE ON `monitoring` FOR EACH ROW BEGIN
    IF NEW.tinggi_air <= 50 THEN
        SET NEW.status_banjir = 'Aman';
    ELSEIF NEW.tinggi_air <= 100 THEN
        SET NEW.status_banjir = 'Waspada';
    ELSE
        SET NEW.status_banjir = 'Bahaya';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`) VALUES
(1, 'acop', 'acop11@gmail.com', '$2y$10$1f/mzS0dfaNoyuaErAXdjOiZpLDH2HSlUC/yKzH7wp69lMdfMsKt2'),
(2, 'acop', 'acop11@gmail.com', '$2y$10$h7SBpnU14iGqg5LxgaRAauCENAG/vNb5HccV/k0r1WE0DR6/h6nMu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `monitoring`
--
ALTER TABLE `monitoring`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `monitoring`
--
ALTER TABLE `monitoring`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
