-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 30, 2025 at 01:25 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

START TRANSACTION;

SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */
;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */
;
/*!40101 SET NAMES utf8mb4 */
;

--
-- Database: `project_nhom18`
--

-- --------------------------------------------------------

--
-- Table structure for table `san_pham`
--

CREATE TABLE `san_pham` (
    `id` int(10) NOT NULL,
    `ten_san_pham` varchar(250) NOT NULL,
    `gia` decimal(10, 0) NOT NULL,
    `mo_ta` text DEFAULT NULL,
    `hinh_anh` varchar(255) DEFAULT NULL,
    `phan_loai` varchar(100) NOT NULL,
    `nhom_san_pham` varchar(50) NOT NULL,
    `ngay_tao` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

--
-- Dumping data for table `san_pham`
--

INSERT INTO
    `san_pham` (
        `id`,
        `ten_san_pham`,
        `gia`,
        `mo_ta`,
        `hinh_anh`,
        `phan_loai`,
        `nhom_san_pham`,
        `ngay_tao`
    )
VALUES (
        1,
        'áo thun',
        200000,
        'ff',
        '../uploads/725105175.jpg',
        '',
        '',
        '2025-09-29 17:02:41'
    ),
    (
        2,
        'áo thun',
        200000,
        'ff',
        '../uploads/725105175.jpg',
        '',
        '',
        '2025-09-29 17:02:41'
    ),
    (
        3,
        'áo thun',
        200000,
        'ff',
        '../uploads/725105175.jpg',
        '',
        '',
        '2025-09-29 17:02:41'
    ),
    (
        4,
        'áo len',
        100000,
        'hh',
        '../uploads/725105175T.jpg',
        '',
        '',
        '2025-09-29 17:02:41'
    ),
    (
        5,
        'áo len',
        100000,
        'hh',
        '../uploads/725105175T.jpg',
        '',
        '',
        '2025-09-29 17:02:41'
    ),
    (
        6,
        'áo len',
        100000,
        'hh',
        '../uploads/725105175T.jpg',
        '',
        '',
        '2025-09-29 17:02:41'
    ),
    (
        7,
        'quần jean',
        25,
        'sf',
        '../uploads/a4.png',
        '',
        '',
        '2025-09-29 17:02:41'
    ),
    (
        8,
        'áo thun',
        2,
        'd',
        '../uploads/BlueBall.png',
        'Áo thun',
        '',
        '2025-09-29 17:02:41'
    ),
    (
        9,
        'áo thun',
        200,
        'ddđ',
        '../uploads/z5173416693677_041d654815d0183cc5fa0388af2c009f.jpg',
        'Áo thun',
        '',
        '2025-09-29 17:02:41'
    ),
    (
        11,
        'áo len',
        100,
        'hh',
        '../uploads/manga-one-piece-wallpaper-preview.jpg',
        'Áo sơ mi',
        '',
        '2025-09-29 17:02:41'
    ),
    (
        12,
        'hh',
        2200000,
        'dd',
        '../uploads/z6923052583265_9c0b15c9dbd7f81dafda559f8036894f.jpg',
        'Quần jean',
        'Quần',
        '2025-09-29 17:02:41'
    ),
    (
        17,
        'áo thun',
        22,
        'f',
        '../uploads/yellow.jpg',
        'Quần jean',
        'Áo',
        '2025-09-29 18:44:07'
    );

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
    `id` int(10) NOT NULL,
    `Tai_Khoan` varchar(200) NOT NULL,
    `Mat_Khau` varchar(200) NOT NULL,
    `Email` varchar(200) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO
    `user` (
        `id`,
        `Tai_Khoan`,
        `Mat_Khau`,
        `Email`
    )
VALUES (
        1,
        'admin',
        '123',
        'trieund002@gmail.com'
    ),
    (
        2,
        'ad',
        '123',
        'unlcp001@gmail.com'
    );

--
-- Indexes for dumped tables
--

--
-- Indexes for table `san_pham`
--
ALTER TABLE `san_pham` ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user` ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `san_pham`
--
ALTER TABLE `san_pham`
MODIFY `id` int(10) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 18;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
MODIFY `id` int(10) NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 3;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */
;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */
;

ALTER TABLE `user`
ADD COLUMN `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user';

UPDATE `user` SET role = 'admin' WHERE Tai_Khoan = 'admin';

UPDATE `user` SET role = 'user' WHERE Tai_Khoan = 'ad';