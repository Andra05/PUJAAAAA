-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 16, 2025 at 03:11 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_login`
--

-- --------------------------------------------------------

--
-- Table structure for table `hasil_rekomendasi`
--

CREATE TABLE `hasil_rekomendasi` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `tanggal` datetime NOT NULL,
  `hasil_json` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hasil_rekomendasi`
--

INSERT INTO `hasil_rekomendasi` (`id`, `email`, `tanggal`, `hasil_json`) VALUES
(10, 'adinugroho77906@gmaiil.com', '2025-06-15 07:43:39', '{\n  \"similarity_web\": 0.0,\n  \"similarity_scr\": 0.0,\n  \"recommendation\": \"SCR\",\n  \"used_features\": {\n    \"sistem_bilangan_dan_logika_informatika\": 1\n  }\n}'),
(11, 'adinugroho77906@gmaiil.com', '2025-06-15 07:58:46', '{\n  \"similarity_web\": 0.9487,\n  \"similarity_scr\": 0.9487,\n  \"recommendation\": \"SCR\",\n  \"used_features\": {\n    \"Sebelum memilih peminatan, saya pernah merasa bingung atau ragu.\": 1,\n    \"Saya merasa kurang mendapatkan informasi yang cukup mengenai pilihan peminatan yang tersedia.\": 0\n  }\n}'),
(12, 'adinugroho77906@gmaiil.com', '2025-06-15 07:58:49', '{\r\n  \"similarity_web\": 0.9487,\r\n  \"similarity_scr\": 0.9487,\r\n  \"recommendation\": \"SCR\",\r\n  \"used_features\": {\r\n    \"Sebelum memilih peminatan, saya pernah merasa bingung atau ragu.\": 1,\r\n    \"Saya merasa kurang mendapatkan informasi yang cukup mengenai pilihan peminatan yang tersedia.\": 0\r\n  }\r\n}'),
(13, 'adinugroho77906@gmaiil.com', '2025-06-15 08:06:21', '{\r\n  \"similarity_web\": 0.8652,\r\n  \"similarity_scr\": 0.8967,\r\n  \"recommendation\": \"SCR\",\r\n  \"used_features\": {\r\n    \"Saya tertarik membuat sebuah website.\": 0,\r\n    \"Saya tertarik memahami cara kerja sistem kecerdasan buatan.\": 0,\r\n    \"Saya tertarik mengembangkan aplikasi dengan teknologi AI seperti machine learning.\": 1,\r\n    \"Sebelum memilih peminatan, saya pernah merasa bingung atau ragu.\": 1,\r\n    \"Sistem rekomendasi dapat membantu mahasiswa memilih peminatan yang sesuai.\": 0,\r\n    \"Saya puas dengan konsentrasi yang saya ambil.\": 0,\r\n    \"pengembangan_web_dan_mobile\": 2,\r\n    \"teknologi_berbasis_objek\": 4,\r\n    \"algoritma_pemrograman\": 3,\r\n    \"algoritma_pemrograman_praktik\": 4,\r\n    \"struktur_data_dan_algoritma\": 2,\r\n    \"struktur_data_praktik\": 4\r\n  }\r\n}'),
(14, 'adinugroho77906@gmaiil.com', '2025-06-15 08:17:13', '{\r\n  \"similarity_web\": 0.8063,\r\n  \"similarity_scr\": 0.8344,\r\n  \"recommendation\": \"SCR\",\r\n  \"used_features\": {\r\n    \"Saya tertarik membuat sebuah website.\": 0,\r\n    \"Saya tertarik memahami cara kerja sistem kecerdasan buatan.\": 0,\r\n    \"Saya tertarik mengembangkan aplikasi dengan teknologi AI seperti machine learning.\": 1,\r\n    \"Sebelum memilih peminatan, saya pernah merasa bingung atau ragu.\": 1,\r\n    \"Sistem rekomendasi dapat membantu mahasiswa memilih peminatan yang sesuai.\": 0,\r\n    \"Saya puas dengan konsentrasi yang saya ambil.\": 0,\r\n    \"pengembangan_web_dan_mobile\": 2,\r\n    \"teknologi_berbasis_objek\": 4,\r\n    \"algoritma_pemrograman\": 3,\r\n    \"algoritma_pemrograman_praktik\": 4,\r\n    \"struktur_data_dan_algoritma\": 2,\r\n    \"struktur_data_praktik\": 4,\r\n    \"pemrograman_web\": 4,\r\n    \"pemrograman_web_praktik\": 3,\r\n    \"basis_data\": 1,\r\n    \"kecerdasan_buatan\": 3,\r\n    \"matematika_diskrit\": 1,\r\n    \"machine_learning\": 0,\r\n    \"bahasa_dan_otomata\": 4\r\n  }\r\n}'),
(15, 'adinugroho77906@gmaiil.com', '2025-06-15 08:30:07', '{\r\n  \"similarity_web\": 0.7718,\r\n  \"similarity_scr\": 0.8227,\r\n  \"recommendation\": \"SCR\",\r\n  \"used_features\": {\r\n    \"Saya tertarik membuat sebuah website.\": -1,\r\n    \"Saya tertarik memahami cara kerja sistem kecerdasan buatan.\": 1,\r\n    \"Saya tertarik mengembangkan aplikasi dengan teknologi AI seperti machine learning.\": 1,\r\n    \"Saya lebih senang mengerjakan tugas yang berfokus pada visual dan antarmuka pengguna.\": -1,\r\n    \"Saya ingin berkarier sebagai web developer atau profesi lain yang berkaitan dengan website.\": -1,\r\n    \"Sebelum memilih peminatan, saya pernah merasa bingung atau ragu.\": -1,\r\n    \"Sistem rekomendasi dapat membantu mahasiswa memilih peminatan yang sesuai.\": 1,\r\n    \"Saya akan menggunakan sistem rekomendasi ini sebagai pertimbangan jika sudah tersedia saat memilih peminatan.\": 1,\r\n    \"Saya puas dengan konsentrasi yang saya ambil.\": 0,\r\n    \"pengembangan_web_dan_mobile\": 0,\r\n    \"teknologi_berbasis_objek\": 0,\r\n    \"algoritma_pemrograman\": 4,\r\n    \"algoritma_pemrograman_praktik\": 4,\r\n    \"struktur_data_dan_algoritma\": 4,\r\n    \"struktur_data_praktik\": 4,\r\n    \"pemrograman_berorientasi_objek_praktik\": 4,\r\n    \"pemrograman_web\": 0,\r\n    \"pemrograman_web_praktik\": 0,\r\n    \"basis_data\": 3,\r\n    \"basis_data_praktik\": 3,\r\n    \"matematika_statistika_informatika\": 4,\r\n    \"sistem_bilangan_dan_logika_informatika\": 4,\r\n    \"statistik_dan_probabilitas\": 4,\r\n    \"aljabar_linier\": 4,\r\n    \"kalkulus\": 4,\r\n    \"kecerdasan_buatan\": 4,\r\n    \"matematika_diskrit\": 4,\r\n    \"machine_learning\": 4,\r\n    \"bahasa_dan_otomata\": 4\r\n  }\r\n}'),
(16, 'pujasiswanti@gmail.com', '2025-06-28 18:31:43', '{\r\n  \"similarity_web\": 0.9144,\r\n  \"similarity_scr\": 0.9105,\r\n  \"recommendation\": \"WEM\",\r\n  \"used_features\": {\r\n    \"Saya tertarik membuat sebuah website.\": 1,\r\n    \"Saya senang mempelajari tentang desain antarmuka (UI/UX) untuk aplikasi web.\": 1,\r\n    \"Saya tertarik memahami cara kerja sistem kecerdasan buatan.\": 1,\r\n    \"Saya suka menganalisis dataset dan mencari pola untuk diolah menjadi informasi.\": 1,\r\n    \"Saya tertarik mengembangkan aplikasi dengan teknologi AI seperti machine learning.\": 1,\r\n    \"Saya lebih menikmati mengerjakan tugas yang melibatkan logika dan perhitungan matematis.\": 1,\r\n    \"Saya lebih senang mengerjakan tugas yang berfokus pada visual dan antarmuka pengguna.\": 1,\r\n    \"Saya menikmati proses debugging atau mencari kesalahan dalam kode HTML/CSS/JavaScript.\": 1,\r\n    \"Saya ingin berkarier sebagai data analyst, machine learning engineer, atau profesi lain di bidang sistem cerdas.\": 1,\r\n    \"pengembangan_web_dan_mobile\": 4,\r\n    \"teknologi_berbasis_objek\": 3,\r\n    \"algoritma_pemrograman\": 4,\r\n    \"algoritma_pemrograman_praktik\": 4,\r\n    \"struktur_data_dan_algoritma\": 4,\r\n    \"struktur_data_praktik\": 3,\r\n    \"pemrograman_berorientasi_objek_praktik\": 3,\r\n    \"pemrograman_web\": 4,\r\n    \"pemrograman_web_praktik\": 4,\r\n    \"basis_data\": 4,\r\n    \"basis_data_praktik\": 4,\r\n    \"matematika_statistika_informatika\": 4,\r\n    \"sistem_bilangan_dan_logika_informatika\": 4,\r\n    \"statistik_dan_probabilitas\": 4,\r\n    \"aljabar_linier\": 3,\r\n    \"kalkulus\": 4,\r\n    \"kecerdasan_buatan\": 4,\r\n    \"matematika_diskrit\": 4,\r\n    \"machine_learning\": 3,\r\n    \"bahasa_dan_otomata\": 4\r\n  }\r\n}'),
(17, 'pujasiswanti@gmail.com', '2025-06-29 07:12:22', ''),
(18, 'pujasiswanti@gmail.com', '2025-06-29 07:16:17', '{\r\n  \"similarity_web\": 0.9473,\r\n  \"similarity_scr\": 0.9757,\r\n  \"recommendation\": \"SCR\",\r\n  \"used_features\": {\r\n    \"Saya tertarik membuat sebuah website.\": 0,\r\n    \"Saya senang mempelajari tentang desain antarmuka (UI/UX) untuk aplikasi web.\": 0,\r\n    \"Saya tertarik memahami cara kerja sistem kecerdasan buatan.\": 1,\r\n    \"Saya suka menganalisis dataset dan mencari pola untuk diolah menjadi informasi.\": 1,\r\n    \"Saya tertarik mengembangkan aplikasi dengan teknologi AI seperti machine learning.\": 1,\r\n    \"Saya lebih menikmati mengerjakan tugas yang melibatkan logika dan perhitungan matematis.\": 1,\r\n    \"Saya lebih senang mengerjakan tugas yang berfokus pada visual dan antarmuka pengguna.\": 1,\r\n    \"Saya menikmati proses debugging atau mencari kesalahan dalam kode HTML/CSS/JavaScript.\": 0,\r\n    \"Saya ingin berkarier sebagai web developer atau profesi lain yang berkaitan dengan website.\": 0,\r\n    \"Saya ingin berkarier sebagai data analyst, machine learning engineer, atau profesi lain di bidang sistem cerdas.\": 1,\r\n    \"pengembangan_web_dan_mobile\": 4,\r\n    \"teknologi_berbasis_objek\": 4,\r\n    \"algoritma_pemrograman\": 3,\r\n    \"algoritma_pemrograman_praktik\": 4,\r\n    \"struktur_data_dan_algoritma\": 4,\r\n    \"struktur_data_praktik\": 4,\r\n    \"pemrograman_berorientasi_objek_praktik\": 4,\r\n    \"pemrograman_web\": 4,\r\n    \"pemrograman_web_praktik\": 4,\r\n    \"basis_data\": 3,\r\n    \"basis_data_praktik\": 3,\r\n    \"matematika_statistika_informatika\": 3,\r\n    \"sistem_bilangan_dan_logika_informatika\": 3,\r\n    \"statistik_dan_probabilitas\": 3,\r\n    \"aljabar_linier\": 3,\r\n    \"kalkulus\": 3,\r\n    \"kecerdasan_buatan\": 3,\r\n    \"matematika_diskrit\": 3,\r\n    \"machine_learning\": 4,\r\n    \"bahasa_dan_otomata\": 3\r\n  }\r\n}'),
(19, 'pujasiswanti@gmail.com', '2025-07-03 15:01:03', '{\r\n  \"similarity_web\": 0.9583,\r\n  \"similarity_scr\": 0.9571,\r\n  \"recommendation\": \"WEM\",\r\n  \"used_features\": {\r\n    \"Saya tertarik membuat sebuah website.\": 1,\r\n    \"Saya senang mempelajari tentang desain antarmuka (UI/UX) untuk aplikasi web.\": 1,\r\n    \"Saya tertarik memahami cara kerja sistem kecerdasan buatan.\": 1,\r\n    \"Saya suka menganalisis dataset dan mencari pola untuk diolah menjadi informasi.\": 1,\r\n    \"Saya tertarik mengembangkan aplikasi dengan teknologi AI seperti machine learning.\": 1,\r\n    \"Saya lebih menikmati mengerjakan tugas yang melibatkan logika dan perhitungan matematis.\": 1,\r\n    \"Saya lebih senang mengerjakan tugas yang berfokus pada visual dan antarmuka pengguna.\": 1,\r\n    \"Saya menikmati proses debugging atau mencari kesalahan dalam kode HTML/CSS/JavaScript.\": 1,\r\n    \"Saya ingin berkarier sebagai web developer atau profesi lain yang berkaitan dengan website.\": 1,\r\n    \"Saya ingin berkarier sebagai data analyst, machine learning engineer, atau profesi lain di bidang sistem cerdas.\": 1,\r\n    \"pengembangan_web_dan_mobile\": 4,\r\n    \"teknologi_berbasis_objek\": 4,\r\n    \"algoritma_pemrograman\": 4,\r\n    \"algoritma_pemrograman_praktik\": 4,\r\n    \"struktur_data_dan_algoritma\": 4,\r\n    \"struktur_data_praktik\": 4,\r\n    \"pemrograman_berorientasi_objek_praktik\": 4,\r\n    \"pemrograman_web\": 4,\r\n    \"pemrograman_web_praktik\": 3,\r\n    \"basis_data\": 3,\r\n    \"basis_data_praktik\": 4,\r\n    \"matematika_statistika_informatika\": 4,\r\n    \"sistem_bilangan_dan_logika_informatika\": 3,\r\n    \"statistik_dan_probabilitas\": 3,\r\n    \"aljabar_linier\": 3,\r\n    \"kalkulus\": 3,\r\n    \"kecerdasan_buatan\": 3,\r\n    \"matematika_diskrit\": 4,\r\n    \"machine_learning\": 3,\r\n    \"bahasa_dan_otomata\": 4\r\n  }\r\n}'),
(20, 'pujasiswanti@gmail.com', '2025-07-03 16:42:09', '{\r\n  \"similarity_web\": 0.9227,\r\n  \"similarity_scr\": 0.9277,\r\n  \"recommendation\": \"SCR\",\r\n  \"used_features\": {\r\n    \"Saya tertarik membuat sebuah website.\": 1,\r\n    \"Saya senang mempelajari tentang desain antarmuka (UI/UX) untuk aplikasi web.\": 1,\r\n    \"Saya tertarik memahami cara kerja sistem kecerdasan buatan.\": 1,\r\n    \"Saya suka menganalisis dataset dan mencari pola untuk diolah menjadi informasi.\": 0,\r\n    \"Saya tertarik mengembangkan aplikasi dengan teknologi AI seperti machine learning.\": 1,\r\n    \"Saya lebih menikmati mengerjakan tugas yang melibatkan logika dan perhitungan matematis.\": 1,\r\n    \"Saya lebih senang mengerjakan tugas yang berfokus pada visual dan antarmuka pengguna.\": 0,\r\n    \"Saya menikmati proses debugging atau mencari kesalahan dalam kode HTML/CSS/JavaScript.\": 1,\r\n    \"Saya ingin berkarier sebagai web developer atau profesi lain yang berkaitan dengan website.\": 0,\r\n    \"Saya ingin berkarier sebagai data analyst, machine learning engineer, atau profesi lain di bidang sistem cerdas.\": 1,\r\n    \"pengembangan_web_dan_mobile\": 4,\r\n    \"teknologi_berbasis_objek\": 3,\r\n    \"algoritma_pemrograman\": 4,\r\n    \"algoritma_pemrograman_praktik\": 3,\r\n    \"struktur_data_dan_algoritma\": 4,\r\n    \"struktur_data_praktik\": 4,\r\n    \"pemrograman_berorientasi_objek_praktik\": 3,\r\n    \"pemrograman_web\": 3,\r\n    \"pemrograman_web_praktik\": 4,\r\n    \"basis_data\": 4,\r\n    \"basis_data_praktik\": 4,\r\n    \"matematika_statistika_informatika\": 2,\r\n    \"sistem_bilangan_dan_logika_informatika\": 4,\r\n    \"statistik_dan_probabilitas\": 4,\r\n    \"aljabar_linier\": 4,\r\n    \"kalkulus\": 4,\r\n    \"kecerdasan_buatan\": 4,\r\n    \"matematika_diskrit\": 4,\r\n    \"machine_learning\": 4,\r\n    \"bahasa_dan_otomata\": 3\r\n  }\r\n}'),
(21, 'pujasiswanti@gmail.com', '2025-07-03 18:28:03', '{\r\n  \"similarity_web\": 0.9215,\r\n  \"similarity_scr\": 0.9333,\r\n  \"recommendation\": \"SCR\",\r\n  \"used_features\": {\r\n    \"Saya senang mempelajari tentang desain antarmuka (UI/UX) untuk aplikasi web.\": 1,\r\n    \"Saya tertarik memahami cara kerja sistem kecerdasan buatan.\": 1,\r\n    \"Saya suka menganalisis dataset dan mencari pola untuk diolah menjadi informasi.\": 1,\r\n    \"Saya tertarik mengembangkan aplikasi dengan teknologi AI seperti machine learning.\": 1,\r\n    \"Saya lebih menikmati mengerjakan tugas yang melibatkan logika dan perhitungan matematis.\": 1,\r\n    \"Saya lebih senang mengerjakan tugas yang berfokus pada visual dan antarmuka pengguna.\": 1,\r\n    \"Saya menikmati proses debugging atau mencari kesalahan dalam kode HTML/CSS/JavaScript.\": 0,\r\n    \"Saya ingin berkarier sebagai web developer atau profesi lain yang berkaitan dengan website.\": -1,\r\n    \"Saya ingin berkarier sebagai data analyst, machine learning engineer, atau profesi lain di bidang sistem cerdas.\": -1,\r\n    \"pengembangan_web_dan_mobile\": 4,\r\n    \"teknologi_berbasis_objek\": 4,\r\n    \"algoritma_pemrograman\": 4,\r\n    \"algoritma_pemrograman_praktik\": 3,\r\n    \"struktur_data_dan_algoritma\": 4,\r\n    \"struktur_data_praktik\": 4,\r\n    \"pemrograman_berorientasi_objek_praktik\": 4,\r\n    \"pemrograman_web\": 4,\r\n    \"pemrograman_web_praktik\": 3,\r\n    \"basis_data\": 3,\r\n    \"basis_data_praktik\": 4,\r\n    \"matematika_statistika_informatika\": 4,\r\n    \"sistem_bilangan_dan_logika_informatika\": 4,\r\n    \"statistik_dan_probabilitas\": 3,\r\n    \"aljabar_linier\": 3,\r\n    \"kalkulus\": 4,\r\n    \"kecerdasan_buatan\": 3,\r\n    \"matematika_diskrit\": 4,\r\n    \"machine_learning\": 4,\r\n    \"bahasa_dan_otomata\": 4\r\n  }\r\n}'),
(22, 'pujasiswanti@gmail.com', '2025-07-04 06:09:14', '{\r\n  \"similarity_web\": 0.812,\r\n  \"similarity_scr\": 0.8081,\r\n  \"recommendation\": \"WEM\",\r\n  \"used_features\": {\r\n    \"Saya tertarik membuat sebuah website.\": 1,\r\n    \"Saya senang mempelajari tentang desain antarmuka (UI/UX) untuk aplikasi web.\": 1,\r\n    \"Saya tertarik memahami cara kerja sistem kecerdasan buatan.\": 1,\r\n    \"Saya suka menganalisis dataset dan mencari pola untuk diolah menjadi informasi.\": 1,\r\n    \"Saya tertarik mengembangkan aplikasi dengan teknologi AI seperti machine learning.\": 1,\r\n    \"Saya lebih menikmati mengerjakan tugas yang melibatkan logika dan perhitungan matematis.\": 1,\r\n    \"Saya lebih senang mengerjakan tugas yang berfokus pada visual dan antarmuka pengguna.\": 1,\r\n    \"Saya menikmati proses debugging atau mencari kesalahan dalam kode HTML/CSS/JavaScript.\": 1,\r\n    \"Saya ingin berkarier sebagai web developer atau profesi lain yang berkaitan dengan website.\": 1,\r\n    \"Saya ingin berkarier sebagai data analyst, machine learning engineer, atau profesi lain di bidang sistem cerdas.\": 1,\r\n    \"pengembangan_web_dan_mobile\": 4,\r\n    \"teknologi_berbasis_objek\": 4,\r\n    \"algoritma_pemrograman\": 4,\r\n    \"algoritma_pemrograman_praktik\": 3,\r\n    \"struktur_data_dan_algoritma\": 2,\r\n    \"struktur_data_praktik\": 4,\r\n    \"pemrograman_berorientasi_objek_praktik\": 1,\r\n    \"pemrograman_web\": 0,\r\n    \"pemrograman_web_praktik\": 0,\r\n    \"basis_data\": 2,\r\n    \"basis_data_praktik\": 2,\r\n    \"matematika_statistika_informatika\": 4,\r\n    \"sistem_bilangan_dan_logika_informatika\": 4,\r\n    \"statistik_dan_probabilitas\": 4,\r\n    \"aljabar_linier\": 4,\r\n    \"kalkulus\": 4,\r\n    \"kecerdasan_buatan\": 3,\r\n    \"matematika_diskrit\": 4,\r\n    \"machine_learning\": 3,\r\n    \"bahasa_dan_otomata\": 1\r\n  }\r\n}'),
(23, 'pujasiswanti@gmail.com', '2025-07-04 17:53:36', '{\r\n  \"similarity_web\": 0.9559,\r\n  \"similarity_scr\": 0.9464,\r\n  \"recommendation\": \"WEM\",\r\n  \"used_features\": {\r\n    \"Saya tertarik membuat sebuah website.\": 1,\r\n    \"Saya senang mempelajari tentang desain antarmuka (UI/UX) untuk aplikasi web.\": 1,\r\n    \"Saya tertarik memahami cara kerja sistem kecerdasan buatan.\": 0,\r\n    \"Saya suka menganalisis dataset dan mencari pola untuk diolah menjadi informasi.\": 1,\r\n    \"Saya tertarik mengembangkan aplikasi dengan teknologi AI seperti machine learning.\": 1,\r\n    \"Saya lebih menikmati mengerjakan tugas yang melibatkan logika dan perhitungan matematis.\": 1,\r\n    \"Saya lebih senang mengerjakan tugas yang berfokus pada visual dan antarmuka pengguna.\": 0,\r\n    \"Saya menikmati proses debugging atau mencari kesalahan dalam kode HTML/CSS/JavaScript.\": 1,\r\n    \"Saya ingin berkarier sebagai web developer atau profesi lain yang berkaitan dengan website.\": 1,\r\n    \"Saya ingin berkarier sebagai data analyst, machine learning engineer, atau profesi lain di bidang sistem cerdas.\": 1,\r\n    \"pengembangan_web_dan_mobile\": 4,\r\n    \"teknologi_berbasis_objek\": 4,\r\n    \"algoritma_pemrograman\": 4,\r\n    \"algoritma_pemrograman_praktik\": 4,\r\n    \"struktur_data_dan_algoritma\": 4,\r\n    \"struktur_data_praktik\": 4,\r\n    \"pemrograman_berorientasi_objek_praktik\": 3,\r\n    \"pemrograman_web\": 4,\r\n    \"pemrograman_web_praktik\": 4,\r\n    \"basis_data\": 4,\r\n    \"basis_data_praktik\": 4,\r\n    \"matematika_statistika_informatika\": 4,\r\n    \"sistem_bilangan_dan_logika_informatika\": 3,\r\n    \"statistik_dan_probabilitas\": 3,\r\n    \"aljabar_linier\": 3,\r\n    \"kalkulus\": 4,\r\n    \"kecerdasan_buatan\": 3,\r\n    \"matematika_diskrit\": 4,\r\n    \"machine_learning\": 4,\r\n    \"bahasa_dan_otomata\": 3\r\n  }\r\n}'),
(24, 'pujasiswanti@gmail.com', '2025-07-05 02:45:33', '{\r\n  \"similarity_web\": 0.7815,\r\n  \"similarity_scr\": 0.8047,\r\n  \"recommendation\": \"SCR\",\r\n  \"used_features\": {\r\n    \"Saya tertarik membuat sebuah website.\": 1,\r\n    \"Saya senang mempelajari tentang desain antarmuka (UI/UX) untuk aplikasi web.\": 1,\r\n    \"Saya tertarik memahami cara kerja sistem kecerdasan buatan.\": 1,\r\n    \"Saya suka menganalisis dataset dan mencari pola untuk diolah menjadi informasi.\": 1,\r\n    \"Saya tertarik mengembangkan aplikasi dengan teknologi AI seperti machine learning.\": 1,\r\n    \"Saya lebih menikmati mengerjakan tugas yang melibatkan logika dan perhitungan matematis.\": 1,\r\n    \"Saya lebih senang mengerjakan tugas yang berfokus pada visual dan antarmuka pengguna.\": -1,\r\n    \"Saya menikmati proses debugging atau mencari kesalahan dalam kode HTML/CSS/JavaScript.\": -1,\r\n    \"Saya ingin berkarier sebagai web developer atau profesi lain yang berkaitan dengan website.\": -1,\r\n    \"Saya ingin berkarier sebagai data analyst, machine learning engineer, atau profesi lain di bidang sistem cerdas.\": -1,\r\n    \"pengembangan_web_dan_mobile\": 4,\r\n    \"teknologi_berbasis_objek\": 4,\r\n    \"algoritma_pemrograman\": 4,\r\n    \"algoritma_pemrograman_praktik\": 1,\r\n    \"struktur_data_dan_algoritma\": 2,\r\n    \"struktur_data_praktik\": 3,\r\n    \"pemrograman_berorientasi_objek_praktik\": 2,\r\n    \"pemrograman_web\": 1,\r\n    \"pemrograman_web_praktik\": 3,\r\n    \"basis_data\": 3,\r\n    \"basis_data_praktik\": 4,\r\n    \"matematika_statistika_informatika\": 3,\r\n    \"sistem_bilangan_dan_logika_informatika\": 4,\r\n    \"statistik_dan_probabilitas\": 4,\r\n    \"aljabar_linier\": 4,\r\n    \"kalkulus\": 4,\r\n    \"kecerdasan_buatan\": 4,\r\n    \"matematika_diskrit\": 4,\r\n    \"machine_learning\": 4,\r\n    \"bahasa_dan_otomata\": 4\r\n  }\r\n}');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(2, 'puja', 'pujasiswanti@gmail.com', '$2y$10$KJdvzuTkpGX8riXD.kxvauNSTFn840maQwNP7bqHdUB6tSYeRuiZS'),
(3, 'adi', 'adinugroho60977@gmail.com', '$2y$10$kjLQ/Iigo3Y3lWnMps22auOyda/MCihycCtcfX4wazLy8sTjdyjU2'),
(5, 'adi1', 'adinugroho77906@gmaiil.com', '$2y$10$fU.kYlxHd809r1m9eFNu/.hiMPXF9NxcuAeKY.G0X9psNJ4n/ZxAW'),
(6, 'fitri', 'fitri@gmail.com', '$2y$10$gFgLTeSlOk2DfSXMVewUOu8gElO5D8RDbzY9vsDCR7zXCMLSgmPhW');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hasil_rekomendasi`
--
ALTER TABLE `hasil_rekomendasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hasil_rekomendasi`
--
ALTER TABLE `hasil_rekomendasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
