-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Εξυπηρετητής: 127.0.0.1:3306
-- Χρόνος δημιουργίας: 20 Σεπ 2025 στις 00:09:43
-- Έκδοση διακομιστή: 9.1.0
-- Έκδοση PHP: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Βάση δεδομένων: `projectweb`
--

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `akyrwmena_themata`
--

DROP TABLE IF EXISTS `akyrwmena_themata`;
CREATE TABLE IF NOT EXISTS `akyrwmena_themata` (
  `thema_id` int NOT NULL,
  `titlos` varchar(255) NOT NULL,
  `foititis_AM` int DEFAULT NULL,
  `perigrafi` text,
  `pdf_path` varchar(100) NOT NULL,
  `imerominia_ana8esis` datetime NOT NULL,
  `imerominia_energi` datetime DEFAULT NULL,
  `imerominia_ypo_ejetash` datetime DEFAULT NULL,
  `ierominia_peratomenh` datetime DEFAULT NULL,
  `imerominia_akyromeni` datetime DEFAULT NULL,
  `epivlepwn_id` int NOT NULL,
  `kathigitis2_id` int DEFAULT NULL,
  `kathigitis3_id` int DEFAULT NULL,
  `check1` enum('YES','NO') NOT NULL DEFAULT 'NO',
  `check2` enum('YES','NO') NOT NULL DEFAULT 'NO',
  `status` enum('ypo_anathesi','energi','ypo_ejetash','peratomeni','akyromeni') NOT NULL,
  `bathmos` int DEFAULT NULL,
  `nimerths_link` varchar(255) DEFAULT NULL,
  `praktiko_pdf` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`thema_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `akyrwmena_themata`
--

INSERT INTO `akyrwmena_themata` (`thema_id`, `titlos`, `foititis_AM`, `perigrafi`, `pdf_path`, `imerominia_ana8esis`, `imerominia_energi`, `imerominia_ypo_ejetash`, `ierominia_peratomenh`, `imerominia_akyromeni`, `epivlepwn_id`, `kathigitis2_id`, `kathigitis3_id`, `check1`, `check2`, `status`, `bathmos`, `nimerths_link`, `praktiko_pdf`) VALUES
(1, 'Τίτλος Θέματος', 12345, 'Περιγραφή θέματος', 'path/to/pdf.pdf', '2025-09-20 01:19:07', NULL, '2025-09-20 01:19:07', NULL, NULL, 4, 5, 6, 'NO', 'NO', 'ypo_ejetash', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `ap_data`
--

DROP TABLE IF EXISTS `ap_data`;
CREATE TABLE IF NOT EXISTS `ap_data` (
  `ap_id` int NOT NULL AUTO_INCREMENT,
  `AP` int DEFAULT NULL,
  `secretary_id` int DEFAULT NULL,
  `kathigitis_id` int DEFAULT NULL,
  `thema_id` int NOT NULL,
  `GS_num` varchar(50) DEFAULT NULL,
  `GS_year` year DEFAULT NULL,
  `logos_akyrwshs` enum('apo_didaskwn','apo_secretary') DEFAULT NULL,
  PRIMARY KEY (`ap_id`),
  KEY `secretary_id` (`secretary_id`),
  KEY `thema_id` (`thema_id`),
  KEY `fk_ap_data_kathigitis` (`kathigitis_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `ap_data`
--

INSERT INTO `ap_data` (`ap_id`, `AP`, `secretary_id`, `kathigitis_id`, `thema_id`, `GS_num`, `GS_year`, `logos_akyrwshs`) VALUES
(2, 23242, 2, NULL, 9, '112122', '2025', 'apo_secretary');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `bathmoi`
--

DROP TABLE IF EXISTS `bathmoi`;
CREATE TABLE IF NOT EXISTS `bathmoi` (
  `bathmos_id` int NOT NULL AUTO_INCREMENT,
  `thema_id` int NOT NULL,
  `kathigitis_id` int NOT NULL,
  `bathmos_goal` decimal(4,2) DEFAULT NULL,
  `bathmos_time` decimal(4,2) DEFAULT NULL,
  `bathmos_quality` decimal(4,2) DEFAULT NULL,
  `bathmos_overall` decimal(4,2) DEFAULT NULL,
  `telikos_bathmos` decimal(5,2) GENERATED ALWAYS AS (((((`bathmos_goal` * 0.60) + (`bathmos_time` * 0.15)) + (`bathmos_quality` * 0.15)) + (`bathmos_overall` * 0.10))) STORED,
  PRIMARY KEY (`bathmos_id`),
  UNIQUE KEY `thema_id` (`thema_id`,`kathigitis_id`),
  KEY `fk_bathmoi_kathigitis` (`kathigitis_id`)
) ;

--
-- Άδειασμα δεδομένων του πίνακα `bathmoi`
--

INSERT INTO `bathmoi` (`bathmos_id`, `thema_id`, `kathigitis_id`, `bathmos_goal`, `bathmos_time`, `bathmos_quality`, `bathmos_overall`) VALUES
(1, 10, 4, 5.00, 6.00, 3.00, 6.70),
(2, 10, 5, 4.00, 6.80, 9.00, 3.00),
(3, 10, 6, 3.00, 2.40, 5.00, 7.00);

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `diplomatikes`
--

DROP TABLE IF EXISTS `diplomatikes`;
CREATE TABLE IF NOT EXISTS `diplomatikes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `pdf_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `kathigitis_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `kathigitis_id` (`kathigitis_id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `diplomatikes`
--

INSERT INTO `diplomatikes` (`id`, `title`, `description`, `pdf_path`, `uploaded_at`, `kathigitis_id`) VALUES
(12, 'Project Alpha', 'Research on renewable energy sources', '/uploads/1758322001_alpha.pdf', '2025-09-20 09:15:10', 5),
(13, 'Project Beta', 'Study of machine learning algorithms', '/uploads/1758322052_beta.pdf', '2025-09-20 09:30:45', 5),
(14, 'Project Gamma', 'Analysis of urban traffic patterns', '/uploads/1758322103_gamma.pdf', '2025-09-20 09:45:22', 6),
(15, 'Project Delta', 'Exploring blockchain applications', '/uploads/1758322154_delta.pdf', '2025-09-20 10:00:05', 6),
(16, 'Project Epsilon', 'Investigation of water purification methods', '/uploads/1758322205_epsilon.pdf', '2025-09-20 10:15:40', 4),
(17, 'Project Zeta', 'Study on renewable materials in construction', '/uploads/1758322256_zeta.pdf', '2025-09-20 10:30:30', 5);


-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `ejetasi`
--

DROP TABLE IF EXISTS `ejetasi`;
CREATE TABLE IF NOT EXISTS `ejetasi` (
  `ejetasi_id` int NOT NULL AUTO_INCREMENT,
  `thema_id` int NOT NULL,
  `foititis_AM` int NOT NULL,
  `epivlepwn_id` int NOT NULL,
  `kathigitis2_id` int NOT NULL,
  `kathigitis3_id` int NOT NULL,
  `titlos` varchar(255) NOT NULL,
  `imarominia_ejetasis` datetime NOT NULL,
  `tropos_ejetasis` enum('dia_zwshs','online') NOT NULL,
  `aithousa` varchar(100) DEFAULT NULL,
  `link_ejetasis` varchar(255) DEFAULT NULL,
  `anakoinwsh` text,
  PRIMARY KEY (`ejetasi_id`),
  UNIQUE KEY `thema_id` (`thema_id`),
  KEY `foititis_AM` (`foititis_AM`),
  KEY `epivlepwn_id` (`epivlepwn_id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `ejetasi`
--

INSERT INTO `ejetasi` (`ejetasi_id`, `thema_id`, `foititis_AM`, `epivlepwn_id`, `kathigitis2_id`, `kathigitis3_id`, `titlos`, `imarominia_ejetasis`, `tropos_ejetasis`, `aithousa`, `link_ejetasis`, `anakoinwsh`) VALUES
(5, 10, 4, 4, 5, 6, '', '2025-09-06 00:38:00', 'dia_zwshs', '40', NULL, 'anakoinwsh 1'),
(6, 1, 1001, 10, 11, 12, 'Mathematics Exam', '2025-10-25 09:00:00', 'dia_zwshs', 'A101', 'https://example.com/exam1.pdf', 'Exam instructions PDF 1'),
(7, 2, 1002, 20, 21, 22, 'Physics Exam', '2025-10-26 14:30:00', 'online', NULL, 'https://example.com/exam2.pdf', 'Exam instructions PDF 2'),
(8, 3, 1003, 30, 31, 32, 'Computer Science Exam', '2025-10-27 11:15:00', 'dia_zwshs', 'B202', NULL, 'Exam instructions PDF 3');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `foititis`
--

DROP TABLE IF EXISTS `foititis`;
CREATE TABLE IF NOT EXISTS `foititis` (
  `foititis_AM` int NOT NULL AUTO_INCREMENT,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mail_address` varchar(100) NOT NULL,
  `tel_number` int NOT NULL,
  `phone_number` int NOT NULL,
  `ECTS` int NOT NULL,
  `etos` int NOT NULL,
  PRIMARY KEY (`foititis_AM`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `foititis`
--

INSERT INTO `foititis` (`foititis_AM`, `fname`, `lname`, `password`, `email`, `mail_address`, `tel_number`, `phone_number`, `ECTS`, `etos`) VALUES
(4, 'Eleni', 'Georgiou', '33232', 'egeorgiou@univ.gr', 'Arta, Greece', 2101111111, 2147483647, 260, 5),
(5, 'Petros', 'Ioannidis', '42343', 'pioannidis@univ.gr', 'Thessaloniki, Greece', 2102222222, 2147483647, 280, 6),
(6, 'Anna', 'Christou', 'stud789', 'achristou@univ.gr', 'Patra, Greece', 2103333333, 2147483647, 300, 7);
INSERT INTO `foititis` (`foititis_AM`, `fname`, `lname`, `password`, `email`, `mail_address`, `tel_number`, `phone_number`, `ECTS`, `etos`) VALUES
(7, 'Dimitris', 'Papadopoulos', 'pass101', 'dpapadopoulos@univ.gr', 'Athens, Greece', 2104444444, 2147483647, 270, 5),
(8, 'Maria', 'Nikolaou', 'mari456', 'mnikolaou@univ.gr', 'Thessaloniki, Greece', 2105555555, 2147483647, 290, 6),
(9, 'Katerina', 'Vassiliou', 'kat789', 'kvassiliou@univ.gr', 'Larissa, Greece', 2106666666, 2147483647, 250, 4),
(10, 'Giannis', 'Alexiou', 'giann123', 'galexiou@univ.gr', 'Heraklion, Greece', 2107777777, 2147483647, 280, 6),
(11, 'Sophia', 'Pappas', 'sophia321', 'spappas@univ.gr', 'Volos, Greece', 2108888888, 2147483647, 265, 5),
(12, 'Nikos', 'Kotsis', 'nikos654', 'nkotsis@univ.gr', 'Ioannina, Greece', 2109999999, 2147483647, 275, 5),
(13, 'Eirini', 'Tsakiris', 'eirini987', 'etsakiris@univ.gr', 'Kozani, Greece', 2101010101, 2147483647, 300, 7);


-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `invitations`
--

DROP TABLE IF EXISTS `invitations`;
CREATE TABLE IF NOT EXISTS `invitations` (
  `invitation_id` int NOT NULL AUTO_INCREMENT,
  `thema_id` int NOT NULL,
  `foititis_AM` int NOT NULL,
  `kathigitis_id` int NOT NULL,
  `answer` enum('accept','reject','not_answered') NOT NULL DEFAULT 'not_answered',
  `imerominia_prosk` date NOT NULL DEFAULT (curdate()),
  `imerominia_accept` date DEFAULT NULL,
  `imerominia_reject` date DEFAULT NULL,
  PRIMARY KEY (`invitation_id`),
  KEY `foititis_AM` (`foititis_AM`),
  KEY `kathigitis_id` (`kathigitis_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `invitations`
--

INSERT INTO `invitations` (`invitation_id`, `thema_id`, `foititis_AM`, `kathigitis_id`, `answer`, `imerominia_prosk`, `imerominia_accept`, `imerominia_reject`) VALUES
(3, 9, 4, 6, 'accept', '2025-09-19', '2025-09-19', NULL),
(4, 9, 4, 5, 'accept', '2025-09-19', '2025-09-19', NULL),
(5, 14, 5, 6, 'accept', '2025-09-20', '2025-09-19', NULL),
(6, 14, 5, 5, 'accept', '2025-09-20', '2025-09-19', NULL);

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `kathigitis`
--

DROP TABLE IF EXISTS `kathigitis`;
CREATE TABLE IF NOT EXISTS `kathigitis` (
  `kathigitis_id` int NOT NULL AUTO_INCREMENT,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `tel_number` int NOT NULL,
  `phone_number` int NOT NULL,
  PRIMARY KEY (`kathigitis_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `kathigitis`
--

INSERT INTO `kathigitis` (`kathigitis_id`, `fname`, `lname`, `password`, `email`, `tel_number`, `phone_number`) VALUES
(4, 'Giorgos', 'Papadopoulos', '32e', 'gpapado@univ.gr', 2101234567, 2147483647),
(5, 'Maria', 'Nikolaou', 'r343', 'mnikolaou@univ.gr', 2109876543, 2147483647),
(6, 'Dimitris', 'Kostas', '323232', 'dkostas@univ.gr', 2104567890, 2147483647);
INSERT INTO `kathigitis` (`kathigitis_id`, `fname`, `lname`, `password`, `email`, `tel_number`, `phone_number`) VALUES
(7, 'Eleni', 'Georgiou', 'e1234', 'egeorgiou@univ.gr', 2102345678, 2147483647),
(8, 'Petros', 'Ioannidis', 'p4321', 'pioannidis@univ.gr', 2103456789, 2147483647),
(9, 'Anna', 'Christou', 'a5678', 'achristou@univ.gr', 2105678901, 2147483647);


-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `notes`
--

DROP TABLE IF EXISTS `notes`;
CREATE TABLE IF NOT EXISTS `notes` (
  `note_id` int NOT NULL AUTO_INCREMENT,
  `thema_id` int NOT NULL,
  `kathigitis_id` int NOT NULL,
  `title` varchar(100) NOT NULL,
  `note_text` varchar(300) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`note_id`),
  KEY `thema_id` (`thema_id`),
  KEY `kathigitis_id` (`kathigitis_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `notes`
--

INSERT INTO `notes` (`note_id`, `thema_id`, `kathigitis_id`, `title`, `note_text`, `created_at`) VALUES
(2, 9, 4, 'note 1', 'keimeno seimiwshs', '2025-09-19 20:22:22');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `secretary`
--

DROP TABLE IF EXISTS `secretary`;
CREATE TABLE IF NOT EXISTS `secretary` (
  `secretary_id` int NOT NULL AUTO_INCREMENT,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `tel_number` int NOT NULL,
  `phone_number` int NOT NULL,
  PRIMARY KEY (`secretary_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `secretary`
--

INSERT INTO `secretary` (`secretary_id`, `fname`, `lname`, `password`, `email`, `tel_number`, `phone_number`) VALUES
(2, 'Eleni', 'Papadaki', 'ewd', 'epapadaki@univ.gr', 2104445566, 2147483647);

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `themata`
--

DROP TABLE IF EXISTS `themata`;
CREATE TABLE IF NOT EXISTS `themata` (
  `thema_id` int NOT NULL AUTO_INCREMENT,
  `titlos` varchar(255) NOT NULL,
  `foititis_AM` int DEFAULT NULL,
  `perigrafi` text,
  `pdf_path` varchar(100) NOT NULL,
  `imerominia_ana8esis` datetime NOT NULL,
  `imerominia_energi` datetime DEFAULT NULL,
  `imerominia_ypo_ejetash` datetime DEFAULT NULL,
  `ierominia_peratomenh` datetime DEFAULT NULL,
  `imerominia_akyromeni` datetime DEFAULT NULL,
  `epivlepwn_id` int NOT NULL,
  `kathigitis2_id` int DEFAULT NULL,
  `kathigitis3_id` int DEFAULT NULL,
  `check1` enum('YES','NO') NOT NULL DEFAULT 'NO',
  `check2` enum('YES','NO') NOT NULL DEFAULT 'NO',
  `status` enum('ypo_anathesi','energi','ypo_ejetash','peratomeni','akyromeni') NOT NULL DEFAULT 'ypo_anathesi',
  `bathmos` int DEFAULT NULL,
  `nimerths_link` varchar(255) DEFAULT NULL,
  `praktiko_pdf` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`thema_id`),
  UNIQUE KEY `foititis_AM` (`foititis_AM`),
  KEY `epivlepwn_id` (`epivlepwn_id`),
  KEY `kathigitis2_id` (`kathigitis2_id`),
  KEY `kathigitis3_id` (`kathigitis3_id`)
) ;

--
-- Άδειασμα δεδομένων του πίνακα `themata`
--

INSERT INTO `themata` (`thema_id`, `titlos`, `foititis_AM`, `perigrafi`, `pdf_path`, `imerominia_ana8esis`, `imerominia_energi`, `imerominia_ypo_ejetash`, `ierominia_peratomenh`, `imerominia_akyromeni`, `epivlepwn_id`, `kathigitis2_id`, `kathigitis3_id`, `check1`, `check2`, `status`, `bathmos`, `nimerths_link`, `praktiko_pdf`) VALUES
(14, 'wwewe', 5, 'ewewewe', '/uploads/1758321408_mccabe2.pdf', '2025-09-20 02:57:48', '2025-09-19 23:59:54', '2025-09-20 03:01:36', NULL, NULL, 4, 5, 6, 'NO', 'NO', 'ypo_ejetash', NULL, NULL, 'praktiko_thema_14_1758326507.pdf'),
(10, 'testpdf1', 4, 'perigrafi test', '/uploads/1758312085_mccabe2.pdf', '2025-09-19 23:05:42', '2025-09-19 20:18:57', '2025-09-20 00:21:02', '2025-09-19 21:57:09', NULL, 4, 5, 6, 'NO', 'YES', 'peratomeni', 5, 'https://nemertes.library.upatras.gr/items/5677f742-5ddc-4447-ab46-30bd63275612', 'praktiko_thema_10_1758318827.pdf');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `upload`
--

DROP TABLE IF EXISTS `upload`;
CREATE TABLE IF NOT EXISTS `upload` (
  `upload_id` int NOT NULL AUTO_INCREMENT,
  `foititis_AM` int NOT NULL,
  `thema_id` int NOT NULL,
  `dipl_pdf` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`upload_id`),
  KEY `foititis_AM` (`foititis_AM`),
  KEY `thema_id` (`thema_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `upload`
--

INSERT INTO `upload` (`upload_id`, `foititis_AM`, `thema_id`, `dipl_pdf`, `title`) VALUES
(1, 4, 10, 'proxeiro/1758317896_mccabe1.pdf', 'proxeiro1');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `uploaded_json`
--

DROP TABLE IF EXISTS `uploaded_json`;
CREATE TABLE IF NOT EXISTS `uploaded_json` (
  `id` int NOT NULL AUTO_INCREMENT,
  `secretary_id` int NOT NULL,
  `filename` varchar(255) NOT NULL,
  `filepath` varchar(500) NOT NULL,
  `uploaded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `uploaded_json`
--

INSERT INTO `uploaded_json` (`id`, `secretary_id`, `filename`, `filepath`, `uploaded_at`) VALUES
(3, 1, 'theses.json', 'C:\\wamp64\\www\\Web3\\secretary/json_files/1758313521_theses.json', '2025-09-19 20:25:21');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `upload_links`
--

DROP TABLE IF EXISTS `upload_links`;
CREATE TABLE IF NOT EXISTS `upload_links` (
  `link_id` int NOT NULL AUTO_INCREMENT,
  `upload_id` int NOT NULL,
  `dipl_link` varchar(255) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`link_id`),
  KEY `upload_id` (`upload_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Άδειασμα δεδομένων του πίνακα `upload_links`
--

INSERT INTO `upload_links` (`link_id`, `upload_id`, `dipl_link`, `title`) VALUES
(1, 1, 'WWW.px.gr', 'link1'),
(2, 1, 'www.px2.gr', 'link2');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
