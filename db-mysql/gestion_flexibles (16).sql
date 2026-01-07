-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mer. 30 juil. 2025 à 18:20
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_flexibles`
--

-- --------------------------------------------------------

--
-- Structure de la table `demandes_flexibles`
--

CREATE TABLE `demandes_flexibles` (
  `id` int(11) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `quantite_demandee` int(11) DEFAULT NULL,
  `engin` varchar(100) DEFAULT NULL,
  `observations` varchar(255) DEFAULT NULL,
  `date_demande` date DEFAULT NULL,
  `quantite_recue` varchar(20) DEFAULT NULL,
  `reference_flexible` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `demandes_flexibles`
--

INSERT INTO `demandes_flexibles` (`id`, `designation`, `quantite_demandee`, `engin`, `observations`, `date_demande`, `quantite_recue`, `reference_flexible`) VALUES
(1, 'FLEXIBLE  T12LG1210 AVEC EC FP  DT / EC FP DT    HP', 2, 'KOM', 'Avec modèle', '2025-01-03', NULL, NULL),
(2, 'FLEXIBLE  T12LG1510 AVEC EC FP  DT / EC FP DT    HP', 2, 'KOM', NULL, '2025-01-03', NULL, NULL),
(3, 'FLEXIBLE  T20LG1300 AVEC BRIDE  DT 3000 / BRIDE  120° 6000   HP', 2, 'KOM', 'Avec modèle', '2025-01-03', NULL, NULL),
(4, 'FLEXIBLE  T06 LG 2800MM  AVEC EC FP DT /EC FP 90°    HP', 2, 'KOM', NULL, '2025-01-03', NULL, NULL),
(5, 'FLEXIBLE  T32LG 2300  AVEC EC DT / EC DT   HP', 2, 'CAT', 'Avec modèle', '2025-01-04', NULL, NULL),
(6, 'FLEXIBLE  T4 LG 6000  AVEC EC DT / EC DT   HP', 2, 'CAT', 'Avec modèle', '2025-01-05', NULL, NULL),
(7, 'FLEXIBLE  T4 LG 6000  AVEC EC DT / EC DT   HP', 3, 'CAT', 'Avec modèle', '2025-01-06', NULL, NULL),
(8, 'FLEXIBLE  T4 LG 5000  AVEC EC DT / EC DT   HP', 3, 'CAT', NULL, '2025-01-07', NULL, NULL),
(9, 'FLEXIBLE  T4 LG 4000  AVEC EC DT / EC DT   HP', 3, 'CAT', NULL, '2025-01-08', NULL, NULL),
(10, 'FLEXIBLE  T4 LG 3000  AVEC EC DT / EC DT   HP', 3, 'CAT', NULL, '2025-01-09', NULL, NULL),
(11, 'FLEXIBLE  T4 LG 1000  AVEC EC DT / EC DT   HP', 3, 'CAT', NULL, '2025-01-10', NULL, NULL),
(12, 'FLEXIBLE  T4 LG 6000  AVEC EC DT / EC DT   HP', 3, 'CAT', 'Avec modèle', '2025-01-11', NULL, NULL),
(13, 'FLEXIBLE  T4 LG 5000  AVEC EC DT / EC DT   HP', 3, 'CAT', NULL, '2025-01-12', NULL, NULL),
(14, 'FLEXIBLE  T4 LG 4000  AVEC EC DT / EC DT   HP', 3, 'CAT', NULL, '2025-01-13', NULL, NULL),
(15, 'FLEXIBLE  T4 LG 3000  AVEC EC DT / EC DT   HP', 3, 'CAT', NULL, '2025-01-14', NULL, NULL),
(16, 'FLEXIBLE  T4 LG 1000  AVEC EC DT / EC DT   HP', 3, 'CAT', NULL, '2025-01-15', NULL, NULL),
(17, 'FLEXIBLE  T12 LG2000     AVEC EC FP DT/  EC FP DT   HP', 2, 'CAT', 'Sans modèle', '2025-01-17', NULL, NULL),
(18, 'FLEXIBLE  T12 LG1400     AVEC EC FP DT/  EC FP DT   HP', 2, 'CAT', NULL, '2025-01-17', NULL, NULL),
(19, 'FLEXIBLE  T12 LG1200     AVEC EC FP DT/  EC FP DT   HP', 2, 'CAT', NULL, '2025-01-17', NULL, NULL),
(20, 'FLEXIBLE  T12 LG450     AVEC EC FP DT/  EC FP 90° HP', 2, 'CAT', NULL, '2025-01-17', NULL, NULL),
(21, 'FLEXIBLE  T08 LG1000     AVEC EC FP DT/  EC FP 90° HP', 2, 'HIT', NULL, '2025-01-17', NULL, NULL),
(22, 'FLEXIBLE  T12 LG2000     AVEC EC FP DT/  EC FP DT   HP', 2, 'KOM', 'Avec modèle', '2025-01-17', NULL, NULL),
(23, 'FLEXIBLE  T12 LG1400     AVEC EC FP DT/  EC FP DT   HP', 2, 'KOM', 'Avec modèle', '2025-01-17', NULL, NULL),
(24, 'FLEXIBLE  T12 LG1200     AVEC EC FP DT/  EC FP DT   HP', 2, NULL, 'Avec modèle', '2025-01-17', NULL, NULL),
(25, 'FLEXIBLE  T12 LG450     AVEC EC FP DT/  EC FP 90° HP', 2, NULL, 'Avec modèle', '2025-01-17', NULL, NULL),
(26, 'FLEXIBLE  T08 LG1000     AVEC EC FP DT/  EC FP 90° HP', 2, NULL, 'Avec modèle', '2025-01-17', NULL, NULL),
(27, 'FLEXIBLE  T12 LG4600 MM    AVEC EC CONIQUE DT/  EC CONIQUE DT', 2, 'HIT', 'Suivant modèle', '2025-01-21', NULL, NULL),
(28, 'FLEXIBLE  T12 LG5600  MM   AVEC EC CONIQUE DT/  EC CONIQUE DT', 2, 'HIT', 'Suivant modèle', '2025-01-21', NULL, NULL),
(29, 'FLEXIBLE   LG 1000MM T24  AVEC BRIDE 6000 DT / T32 AVEC BRIDE 6000 90°  HP', 3, 'BELAZ', 'Sans modèle', '2025-01-21', NULL, NULL),
(30, 'FLEXIBLE  T24 LG 1200MM  AVEC BRIDE 6000 120° /BRIDE 3000 DT  HP', 2, 'BELAZ', 'Suivant modèle', '2025-01-21', NULL, NULL),
(31, 'FLEXIBLE  T24 LG 1200MM  AVEC BRIDE 6000 90° /BRIDE 3000 DT  HP', 1, 'BELAZ', 'Suivant modèle', '2025-01-21', NULL, NULL),
(32, 'FLEXIBLE  T06 LG1200 MM    AVEC EC CONIQUE DT/  EC  CONIQUE   90° HP', 6, 'KOM', 'Sans modèle', '2025-01-21', NULL, NULL),
(33, 'FLEXIBLE  T06 LG1400 MM    AVEC EC CONIQUE DT/  EC  CONIQUE   90° HP', 6, 'KOM', 'Sans modèle', '2025-01-21', NULL, NULL),
(34, 'FLEXIBLE  T06 LG800 MM    AVEC EC CONIQUE DT/  EC  CONIQUE   90° HP', 6, 'KOM', 'Sans modèle', '2025-01-21', NULL, NULL),
(35, 'FLEXIBLE  T06 LG350 MM    AVEC EC CONIQUE DT/  EC  CONIQUE   90° HP', 6, 'KOM', 'Sans modèle', '2025-01-21', NULL, NULL),
(36, 'FLEXIBLE  T12 LG4600 MM    AVEC EC CONIQUE DT/  EC CONIQUE DT', 2, 'HIT', 'Suivant modèle', '2025-01-21', NULL, NULL),
(37, 'FLEXIBLE  T12 LG5600  MM   AVEC EC CONIQUE DT/  EC CONIQUE DT', 2, 'HIT', 'Suivant modèle', '2025-01-21', NULL, NULL),
(38, 'FLEXIBLE   LG 1000MM T24  AVEC BRIDE 6000 DT / T32 AVEC BRIDE 6000 90°  HP', 3, 'BELAZ', 'Sans modèle', '2025-01-21', NULL, NULL),
(39, 'FLEXIBLE  T24 LG 1200MM  AVEC BRIDE 6000 120° /BRIDE 3000 DT  HP', 2, 'BELAZ', 'Suivant modèle', '2025-01-21', NULL, NULL),
(40, 'FLEXIBLE  T24 LG 1200MM  AVEC BRIDE 6000 90° /BRIDE 3000 DT  HP', 1, 'BELAZ', NULL, '2025-01-21', NULL, NULL),
(41, 'FLEXIBLE  T06 LG1200 MM    AVEC EC CONIQUE DT/  EC  CONIQUE   90° HP', 6, 'KOM', 'Sans modèle', '2025-01-21', NULL, NULL),
(42, 'FLEXIBLE  T06 LG1400 MM    AVEC EC CONIQUE DT/  EC  CONIQUE   90° HP', 6, 'KOM', NULL, '2025-01-21', NULL, NULL),
(43, 'FLEXIBLE  T06 LG800 MM    AVEC EC CONIQUE DT/  EC  CONIQUE   90° HP', 6, 'KOM', NULL, '2025-01-21', NULL, NULL),
(44, 'FLEXIBLE  T06 LG350 MM    AVEC EC CONIQUE DT/  EC  CONIQUE   90° HP', 6, 'KOM', NULL, '2025-01-21', NULL, NULL),
(45, 'FLEXIBLE  T20 LG2480 MM    AVEC EC FP DT/  BRIDE 6000 DT   N: 25018', 1, 'KOM', 'Suivant\r\nmodèle', '2025-02-18', NULL, NULL),
(46, 'FLEXIBLE  T16 LG1800  MM   AVEC EC CONIQUE DT/  BRIDE 3000 120°  N: 25019', 2, 'KOM', 'Suivant\r\nmodèle', '2025-02-18', NULL, NULL),
(47, 'FLEXIBLE  T04 LG 420MM   AVEC EC CONIQUE  DT / T04 MALE  DT  HP   N: 25022', 4, 'MANITOU', 'Suivant\r\nmodèle', '2025-02-18', NULL, NULL),
(48, 'FLEXIBLE  T04 LG 420MM   AVEC EC CONIQUE  90° / T04 MALE  DT  HP     N:25023', 4, 'MANITOU', 'Suivant\r\nmodèle', '2025-02-18', NULL, NULL),
(49, 'FLEXIBLE  T40 LG 1230MM  AVEC BRIDE 3000 DT 40-48 / BRIDE 3000 90° 40-40  HP', 1, 'KOM', 'Suivant\r\nmodèle', '2025-02-18', NULL, NULL),
(50, 'FLEXIBLE  T24 LG 1200MM  AVEC BRIDE 6000 120° /BRIDE 3000 DT  HP', 1, 'KOM', 'Suivant\r\nmodèle', '2025-02-18', NULL, NULL),
(51, 'FLEXIBLE  T48 LG 1240MM  AVEC BRIDE 3000 DT 48-48 / BRIDE 3000 90° 48-48  HP', 2, 'KOM', 'Suivant\r\nmodèle', '2025-02-18', NULL, NULL),
(52, 'FLEXIBLE  T12 LG 1240MM   AVEC EC CONIQUE  90° / EC CONIQUE  DT  HP', 2, NULL, NULL, '2025-02-18', NULL, NULL),
(53, 'FLEXIBLE  T04 LG 1130MM   AVEC EC CONIQUE  90° / EC CONIQUE  DT  HP', 2, NULL, NULL, '2025-02-18', NULL, NULL),
(54, 'FLEXIBLE  T16 LG 1680MM   AVEC BRIDE 300  120° / EC CONIQUE  DT  HP', 4, NULL, NULL, '2025-02-18', NULL, NULL),
(55, 'FLEXIBLE  T12 LG 960MM   AVEC EC CONIQUE  90° / EC CONIQUE  90°  HP', 2, NULL, NULL, '2025-02-18', NULL, NULL),
(56, 'FLEXIBLE  T08 LG 1770MM   AVEC EC CONIQUE  DT / EC CONIQUE  DT  HP', 4, NULL, NULL, '2025-02-18', NULL, NULL),
(57, 'FLEXIBLE  T04 LG 1800MM   AVEC EC CONIQUE  DT / EC CONIQUE  DT  HP', 2, NULL, NULL, '2025-02-18', NULL, NULL),
(58, 'FLEXIBLE  T04 LG 520MM   AVEC EC CONIQUE  DT / EC CONIQUE   120°  HP', 2, NULL, NULL, '2025-02-18', NULL, NULL),
(59, 'FLEXIBLE  T06 LG 850MM   AVEC EC CONIQUE  DT / EC CONIQUE   90°  HP', 2, NULL, NULL, '2025-02-18', NULL, NULL),
(60, 'FLEXIBLE  T04 LG 4630MM   AVEC EC CONIQUE  DT / EC CONIQUE  DT  HP', 2, NULL, NULL, '2025-02-18', NULL, NULL),
(61, 'FLEXIBLE  T40 LG 1230MM  AVEC BRIDE 3000 DT 40-48 / BRIDE 3000 90° 40-40  HP', 1, 'KOM', 'Suivant\r\nmodèle', '2025-03-03', NULL, NULL),
(62, 'FLEXIBLE  T48 LG 1240MM  AVEC BRIDE 3000 DT 48-48 / BRIDE 3000 90° 48-48  HP', 1, 'KOM', 'Suivant\r\nmodèle', '2025-03-03', NULL, NULL),
(63, 'FLEXIBLE  T05 LG 300MM   AVEC EC FP  90° / EC FP  90  HP', 1, 'S/CE', 'Suivant\r\nmodèle', '2025-03-10', NULL, NULL),
(64, 'FLEXIBLE  T16 LG 795MM   AVEC BRIDE DT 6000 /BRIDE DT 6000  HP         25065', 1, 'HIT', 'Suivant\r\nmodèle', '2025-03-10', NULL, NULL),
(65, 'FLEXIBLE  T04 LG 5000MM   AVEC EC FP  DT / EC FP  DT  HP', 1, 'CAT', 'Sans modèle', '2025-03-10', NULL, NULL),
(66, 'FLEXIBLE  T04 LG 5100MM   AVEC EC FP  DT / EC FP  DT  HP', 1, 'CAT', 'Sans modèle', '2025-03-10', NULL, NULL),
(67, 'FLEXIBLE  T04 LG 1000MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, NULL, 'Sans modèle', '2025-03-10', NULL, NULL),
(68, 'FLEXIBLE  T04 LG 1500MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, NULL, 'Sans modèle', '2025-03-10', NULL, NULL),
(69, 'FLEXIBLE  T04 LG 2000MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, NULL, 'Sans modèle', '2025-03-10', NULL, NULL),
(70, 'FLEXIBLE  T04 LG 2500MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, NULL, 'Sans modèle', '2025-03-10', NULL, NULL),
(71, 'FLEXIBLE  T04 LG 3000MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, NULL, 'Sans modèle', '2025-03-10', NULL, NULL),
(72, 'FLEXIBLE  T04 LG 3500MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, NULL, 'Sans modèle', '2025-03-10', NULL, NULL),
(73, 'FLEXIBLE  T40 LG 1230MM  AVEC BRIDE 3000 DT 40-48 / BRIDE 3000 90° 40-40  HP    25066', 1, 'KOM', NULL, '2025-03-10', NULL, NULL),
(74, 'FLEXIBLE  T05 LG 300MM   AVEC EC CONIQUE  DT / EC FP  90  HP', 1, 'S/CE', 'Suivant\r\nmodèle', '2025-03-13', NULL, NULL),
(75, 'FLEXIBLE  T16 LG 795MM   AVEC BRIDE DT 6000 /BRIDE DT 6000  HP         25065', 1, 'HIT', 'Suivant\r\nmodèle', '2025-03-13', NULL, NULL),
(76, 'FLEXIBLE  T04 LG 1000MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(77, 'FLEXIBLE  T04 LG 1500MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(78, 'FLEXIBLE  T04 LG 2000MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(79, 'FLEXIBLE  T04 LG 2500MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(80, 'FLEXIBLE  T04 LG 3000MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(81, 'FLEXIBLE  T04 LG 3500MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(82, 'FLEXIBLE  T04 LG 400MM   AVEC EC CONIQUE 120° / EC CONIQUE   120°   HP', 4, 'KOM', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(83, 'FLEXIBLE  T04 LG 5000MM   AVEC EC FP DT / EC  FP   DT  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(84, 'FLEXIBLE  T04 LG 5100MM   AVEC EC FP DT / EC  FP   DT  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(85, 'FLEXIBLE  T06 LG 300MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(86, 'FLEXIBLE  T06 LG 500MM   AVEC EC CONIQUE  DT / EC CONIQUE    90°  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(87, 'FLEXIBLE  T06 LG 300MM   AVEC EC FP 90° / EC FP 90° HP', 1, 'HIT', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(88, 'FLEXIBLE  T06 LG 500MM   AVEC EC FP 120° / EC FP DT HP', 1, 'HIT', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(89, 'FLEXIBLE  T16 LG2000MM   AVEC EC FP 90° / EC CONIQUE   DT HP', 1, 'HIT', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(90, 'FLEXIBLE  T16 LG2100MM   AVEC EC FP 90° / EC CONIQUE   DT HP', 1, 'HIT', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(91, 'FLEXIBLE  T16 LG2200MM   AVEC EC FP 90° / EC CONIQUE   DT HP', 1, 'HIT', 'Sans \r\nmodèle', '2025-03-13', NULL, NULL),
(92, 'FLEXIBLE  T05 LG 300MM   AVEC EC CONIQUE  DT / EC FP  90  HP', 1, 'S/CE', 'Suivant\r\nmodèle', '2025-03-17', NULL, NULL),
(93, 'FLEXIBLE  T16 LG 795MM   AVEC BRIDE DT 6000 /BRIDE DT 6000  HP         25065', 1, 'HIT', 'Suivant\r\nmodèle', '2025-03-17', NULL, NULL),
(94, 'FLEXIBLE  T08 LG 5000MM   AVEC EC FP DT / EC  FP   DT  HP', 3, 'KOM', 'Sans \r\nmodèle', '2025-03-17', NULL, NULL),
(95, 'FLEXIBLE  T08 LG 1800MM   AVEC EC CONIQUE DT / EC CONIQUE 90°  HP', 3, 'KOM', 'Sans \r\nmodèle', '2025-03-17', NULL, NULL),
(96, 'FLEXIBLE  T06 LG 300MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-17', NULL, NULL),
(97, 'FLEXIBLE  T06 LG 500MM   AVEC EC CONIQUE  DT / EC CONIQUE    90°  HP', 1, 'KOM', 'Sans \r\nmodèle', '2025-03-17', NULL, NULL),
(98, 'FLEXIBLE  T06 LG 300MM   AVEC EC FP 90° / EC FP 90° HP', 1, 'HIT', 'Sans \r\nmodèle', '2025-03-17', NULL, NULL),
(99, 'FLEXIBLE  T06 LG 500MM   AVEC EC FP 120° / EC FP DT HP', 1, 'HIT', 'Sans \r\nmodèle', '2025-03-17', NULL, NULL),
(100, 'FLEXIBLE  T24 LG3600MM   AVEC EC CONIQUE  90° / EC CONIQUE   DT HP', 1, 'KOM', 'Suivant modèle', '2025-03-17', NULL, NULL),
(101, 'FLEXIBLE  T04 LG 800MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 3, 'CAT', 'Sans \r\nmodèle', '2025-03-17', NULL, NULL),
(102, 'FLEXIBLE  T16 LG 770MM   AVEC EC FP DT 6000 / EC FP  90° HP', 1, 'HIT', 'Avec\r\nmodèle', '2025-03-20', NULL, NULL),
(103, 'FLEXIBLE  T24 LG 1800MM   AVEC BRIDE 3000  DT / BRIDE 3000   90°  HP', 1, 'CAT', 'Avec\r\nmodèle', '2025-03-20', NULL, NULL),
(104, 'FLEXIBLE  T06 LG 2900MM   AVEC EC CONIQUE  DT / EC CONIQUE  90°  HP', 1, 'KOM', 'Avec\r\nmodèle', '2025-03-20', NULL, NULL),
(105, 'FLEXIBLE  T04 LG 7000MM   AVEC EC CONIQUE  DT / EC CONIQUE    90°  HP', 1, NULL, 'Sans modèle', '2025-03-20', NULL, NULL),
(106, 'FLEXIBLE  T16 LG1850MM   AVEC EC CONIQUE  DT /BRIDE 3000  120°  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(107, 'FLEXIBLE  T16 LG1850MM   AVEC EC CONIQUE  DT /BRIDE 3000  120°  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(108, 'FLEXIBLE  T16 LG700MM   AVEC EC CONIQUE  DT /EC CONIQUE    90°  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(109, 'FLEXIBLE  T12 LG1220MM   AVEC EC CONIQUE  DT /EC CONIQUE    90°  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(110, 'FLEXIBLE  T12 LG1090MM   AVEC EC CONIQUE  DT /EC CONIQUE    90°  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(111, 'FLEXIBLE  T08 LG4440MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(112, 'FLEXIBLE  T08 LG4420MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(113, 'FLEXIBLE  T08 LG4400MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(114, 'FLEXIBLE  T08 LG4500MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(115, 'FLEXIBLE  T12 LG2110MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(116, 'FLEXIBLE  T04 LG 7000MM   AVEC EC CONIQUE  DT / EC CONIQUE    DT  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(117, 'FLEXIBLE  T06 LG 660MM   AVEC EC CONIQUE  DT / EC CONIQUE    90°  HP', 1, 'HIT 03\r\n(Fuite d\'huile)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(118, 'FLEXIBLE  T32 LG 1020MM   AVEC BRIDE 3000  DT / BRIDE 3000      90°  HP', 1, 'HIT 03\r\n(Fuite d\'huile)', 'Avec\r\nmodèle', '2025-03-24', NULL, NULL),
(119, 'FLEXIBLE  T16 LG1850MM   AVEC EC CONIQUE  DT /BRIDE 3000  120°  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Suivant  modèle', '2025-03-24', NULL, NULL),
(120, 'FLEXIBLE  T08 LG4420MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(121, 'FLEXIBLE  T08 LG4400MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(122, 'FLEXIBLE  T08 LG4500MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(123, 'FLEXIBLE  T06 LG 660MM   AVEC EC CONIQUE  DT / EC CONIQUE    90°  HP', 1, 'KOM 305\r\n(Révision partielle)', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(124, 'FLEXIBLE  T12 LG2110MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, 'HIT 03\r\n(Fuite d\'huile)', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(125, 'FLEXIBLE  T24 LG 1200MM  AVEC BRIDE 6000 120° /BRIDE 3000 DT  HP', 2, 'HIT 03\r\n(Fuite d\'huile)', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(126, 'FLEXIBLE  T08 LG4440MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'KOMI 305', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(127, 'FLEXIBLE  T08 LG4420MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'KOMI 306', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(128, 'FLEXIBLE  T08 LG4400MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'KOMI 307', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(129, 'FLEXIBLE  T08 LG4500MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'KOMI 308', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(130, 'FLEXIBLE  T06 LG 660MM   AVEC EC CONIQUE  DT / EC CONIQUE    90°  HP', 1, 'KOMI 309', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(131, 'FLEXIBLE  T12 LG2110MM   AVEC EC CONIQUE  DT / EC CONIQUE   DT  HP', 1, 'HIT 04', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(132, 'FLEXIBLE  T24 LG 1290MM  AVEC BRIDE 6000 120° /BRIDE 3000 DT  HP', 2, 'HIT 04', 'Suivant  modèle', '2025-04-03', NULL, NULL),
(133, 'FLEXIBLE  T20 LG 2500MM  AVEC FP  DT / BRIDE DT    HP', 1, 'POCLAIN T2', 'Suivant\r\nmodèle', '2025-04-07', NULL, NULL),
(134, 'FLEXIBLE  T24 LG4420MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'CAT', 'Suivant\r\nmodèle', '2025-04-07', NULL, NULL),
(135, 'FLEXIBLE  T08 LG4400MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'HIT', 'Suivant\r\nmodèle', '2025-04-07', NULL, NULL),
(136, 'FLEXIBLE  T20 LG 2500MM  AVEC FP  DT / BRIDE DT 6000    HP', 1, 'POCLAIN T2', 'Suivant\r\nmodèle', '2025-04-08', NULL, NULL),
(137, 'FLEXIBLE  T24 LG2300MM   AVEC BRIDE DT 3000   /BRIDE 90° 3000  HP', 1, 'CAT', 'Suivant\r\nmodèle', '2025-04-08', NULL, NULL),
(138, 'FLEXIBLE  T48 LG 1380MM   AVEC BRIDE 3000 DT  /BRIDE 3000 90°    HP', 1, 'KOM', NULL, '2025-04-25', NULL, NULL),
(139, 'FLEXIBLE  T32 LG 970MM   AVEC BRIDE 3000 DT  /BRIDE 3000  120°     HP', 1, 'KOM', NULL, '2025-04-25', NULL, NULL),
(140, 'FLEXIBLE  T32 LG 2000MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'DML', NULL, '2025-04-25', NULL, NULL),
(141, 'FLEXIBLE  T06 LG 640MM   AVEC EC FP  DT /EC FP    120°  HP', 1, 'HIT 04', NULL, '2025-04-25', NULL, NULL),
(142, 'FLEXIBLE  T06 LG 930MM   AVEC EC  FP  DT /EC FP    120°  HP', 1, 'HIT 04', NULL, '2025-04-25', NULL, NULL),
(143, 'FLEXIBLE  T06 LG 870MM   AVEC EC FP  DT / EC FP  DT  HP', 1, 'HIT 04', NULL, '2025-04-25', NULL, NULL),
(144, 'FLEXIBLE  T12 LG 500MM  AVEC CONIQUE  DT /BRIDE 3000 90°  HP', 1, 'HIT 04', NULL, '2025-04-25', NULL, NULL),
(145, 'FLEXIBLE  T12 LG 1550MM  AVEC EC FP  DT /BRIDE 3000 90°  HP', 1, 'HIT 04', NULL, '2025-04-25', NULL, NULL),
(146, 'FLEXIBLE  T16 LG 790MM  AVEC /BRIDE 6000  DT /BRIDE 6000 DT  HP', 1, 'HIT 04', NULL, '2025-04-25', NULL, NULL),
(147, 'FLEXIBLE  T20 LG 1310MM  AVEC BRIDE 9000 24 90° /BRIDE 6000 120° 20  HP', 1, 'HIT 04', NULL, '2025-04-25', NULL, NULL),
(148, 'FLEXIBLE  T20 LG 2700MM   AVEC BRIDE 3000 DT 24  /BRIDE 6000 90°20    HP', 1, 'CAT', NULL, '2025-05-02', NULL, NULL),
(149, 'FLEXIBLE  T20 LG 2700MM   AVEC BRIDE 3000 DT 24  /BRIDE 6000 120°20    HP', 1, 'CAT', NULL, '2025-05-02', NULL, NULL),
(150, 'FLEXIBLE  T32 LG 1700MM   AVEC EC CONIQUE  DT /EC CONIQUE    DT  HP', 1, 'DML', NULL, '2025-05-02', NULL, NULL),
(151, 'FLEXIBLE  T12 LG 500MM  AVEC CONIQUE  DT /BRIDE 3000 90°  HP', 1, 'KOMI', NULL, '2025-05-02', NULL, NULL),
(152, 'FLEXIBLE  T08 LG 1000MM   AVEC EC  FP  DT /EC FP    90°  HP', 1, 'KOMI', NULL, '2025-05-02', NULL, NULL),
(153, 'FLEXIBLE  T08 LG 1100MM   AVEC EC  FP  DT /EC FP    90°  HP', 1, 'KOMI', NULL, '2025-05-02', NULL, NULL),
(154, 'FLEXIBLE  T04 LG 5000MM  AVEC CONIQUE /  DT CONIQUE  DT  HP', 1, 'KOMI', NULL, '2025-05-02', NULL, NULL),
(155, 'FLEXIBLE  T04 LG 5100MM  AVEC CONIQUE  DT / CONIQUE  DT  HP', 1, 'KOMI', NULL, '2025-05-02', NULL, NULL),
(156, 'FLEXIBLE  T04 LG 3000MM  AVEC CONIQUE  DT / CONIQUE  DT  HP', 1, 'KOMI', NULL, '2025-05-02', NULL, NULL),
(157, 'FLEXIBLE  T04 LG 1500MM  AVEC CONIQUE  DT / CONIQUE  DT  HP', 1, 'KOMI', NULL, '2025-05-02', NULL, NULL),
(158, 'FLEXIBLE  T04 LG 2500MM  AVEC CONIQUE  DT / CONIQUE  DT  HP', 1, 'KOMI', NULL, '2025-05-02', NULL, NULL),
(159, 'FLEXIBLE  T04 LG 3100MM  AVEC CONIQUE  DT / CONIQUE  DT  HP', 1, 'CAT', NULL, '2025-05-06', NULL, NULL),
(160, 'FLEXIBLE  T10 LG 14000MM   AVEC FP DT   / FP DT    BP', 1, 'S/CE', NULL, '2025-05-22', NULL, NULL),
(161, 'FLEXIBLE  T10 LG 16000MM   AVEC FP DT   / FP DT    BP', 1, 'S/CE', NULL, '2025-05-22', NULL, NULL),
(162, 'FLEXIBLE  T04 LG 350MM   AVEC EC CONIQUE 120° /EC CONIQUE    120°  HP', 5, 'KOMI', NULL, '2025-05-22', NULL, NULL),
(163, 'FLEXIBLE  T08 LG 1600MM  AVEC  EC FP  DT /  EC FP  DT  HP', 1, 'KOMI', NULL, '2025-05-22', NULL, NULL),
(164, 'FLEXIBLE  T20 LG 2300MM   AVEC EC  FP  DT /EC FP    90°  HP', 1, 'KOMI', NULL, '2025-05-22', NULL, NULL),
(165, 'FLEXIBLE  T12 LG 1160MM   AVEC EC  FP  DT /EC FP    90°  HP', 1, 'KOMI', NULL, '2025-05-22', NULL, NULL),
(166, 'FLEXIBLE  T16 LG 1900MM  AVEC BRIDE 3000  DT/  BRIDE 3000  90°  HP', 1, 'KOMI', NULL, '2025-05-22', NULL, NULL),
(167, 'FLEXIBLE  T16 LG 1600MM  AVEC BRIDE 3000  DT / BRIDE 3000  90°   HP', 1, 'KOMI', NULL, '2025-05-22', NULL, NULL),
(168, 'FLEXIBLE  T04 LG 200MM   AVEC EC CONIQUE DT /EC CONIQUE   DT  HP', 3, 'KOMI', NULL, '2025-05-22', NULL, NULL),
(169, 'FLEXIBLE  T04 LG 350MM   AVEC EC CONIQUE 120° /EC CONIQUE    120°  HP', 5, 'KOMI', NULL, '2025-05-28', NULL, NULL),
(170, 'FLEXIBLE  T04 LG 240MM   AVEC EC CONIQUE DT /EC CONIQUE   DT  HP', 4, 'KOMI', NULL, '2025-05-28', NULL, NULL),
(171, 'FLEXIBLE  T16 LG 3870MM   AVEC EC CONIQUE 120° /BRIDE 16-20 3000 90°  HP', 1, 'LIB', NULL, '2025-05-28', NULL, NULL),
(172, 'FLEXIBLE  T16 LG 2880MM   AVEC EC METRIQUE 120° /BRIDE 16-20 3000 90°  HP', 1, 'LIB', NULL, '2025-05-28', NULL, NULL),
(173, 'FLEXIBLE  T20 LG 3560MM   AVEC EC METRIQUE 120° / EC METRIQUE DT  HP', 1, 'LIB', NULL, '2025-05-28', NULL, NULL),
(174, 'FLEXIBLE  T20 LG 8470MM   AVEC EC METRIQUE 90° / EC METRIQUE 90°  HP', 1, 'LIB', NULL, '2025-05-28', NULL, NULL),
(175, 'FLEXIBLE  T12 LG 1300MM   AVEC EC CONIQUE DT /EC CONIQUE    120°  HP', 1, 'KOMI', NULL, '2025-06-05', NULL, NULL),
(176, 'FLEXIBLE  T12 LG 1100MM   AVEC EC CONIQUE DT /EC CONIQUE    120°  HP', 1, 'KOMI', NULL, '2025-06-05', NULL, NULL),
(177, 'FLEXIBLE  T12 LG 350MM   AVEC EC CONIQUE DT /EC CONIQUE    120°  HP', 1, 'KOMI', NULL, '2025-06-05', NULL, NULL),
(178, 'FLEXIBLE  T06 LG 8000MM   AVEC EC CONIQUE DT /EC CONIQUE    120°  HP', 1, 'KOMI', NULL, '2025-06-05', NULL, NULL),
(179, 'FLEXIBLE  T16 LG 1800MM   AVEC EC CONIQUE DT /BRIDE    120°  HP', 1, 'KOMI', NULL, '2025-06-05', NULL, NULL),
(180, 'FLEXIBLE  T24 LG 1870MM   AVEC EC CONIQUE DT /BRIDE    120°  HP', 1, 'KOMI', NULL, '2025-06-05', NULL, NULL),
(181, 'FLEXIBLE  T08 LG 7000MM   AVEC EC CONIQUE DT /EC CONIQUE   DT HP', 4, 'Atelier camions\r\nAlimentation ( air + eau )', NULL, '2025-06-11', NULL, NULL),
(182, 'FLEXIBLE  T08 LG 5000MM   AVEC FP  DT /EC FP 90°T HP', 1, 'CAT', NULL, '2025-06-16', NULL, NULL),
(183, 'FLEXIBLE  T06 LG 1200MM   AVEC EC CONIQUE  DT / EC CONIQUE 90°T HP', 1, 'KOMI', NULL, '2025-06-16', NULL, NULL),
(184, 'FLEXIBLE  T06 LG 800MM   AVEC EC CONIQUE  DT / EC CONIQUE 90°T HP', 1, 'KOMI', NULL, '2025-06-16', NULL, NULL),
(185, 'FLEXIBLE  T08 LG 5450MM   AVEC FP  DT / EC FP 90°T HP', 1, 'CAT', NULL, '2025-06-19', NULL, NULL),
(186, 'FLEXIBLE  T32 LG 1320MM   AVEC BRIDE 3000  DT / BRIDE 3000 90°T HP   170B', 1, 'CAT', NULL, '2025-06-19', NULL, NULL),
(187, 'FLEXIBLE  T06 LG 1200MM   AVEC EC CONIQUE  DT / EC CONIQUE 90°T HP', 1, 'KOMI', NULL, '2025-06-19', NULL, NULL),
(188, 'FLEXIBLE  T06 LG 800MM   AVEC EC CONIQUE  DT / EC CONIQUE 90°T HP', 1, 'KOMI', NULL, '2025-06-19', NULL, NULL),
(189, 'FLEXIBLE  T08 LG 15000MM   AVEC EC PSP  DT / MALE 1/2  HP', 1, 'S/CE', NULL, '2025-06-19', NULL, NULL),
(190, 'FLEXIBLE  T12 LG 20000MM   AVEC EC CONIQUE  DT / EC CONIQUE  DT  HP', 1, 'S/CE', NULL, '2025-06-19', NULL, NULL),
(191, 'FLEXIBLE  T05 LG 10000MM   AVEC   10 JUPES  HP', 1, 'POCLAIN', NULL, '2025-06-19', NULL, NULL),
(192, 'FLEXIBLE  T24 LG 1600MM   AVEC BRIDE 3000  DT / BRIDE 3000 90° HP', 1, 'CAT', NULL, '2025-06-26', NULL, NULL),
(193, 'FLEXIBLE  T24 LG 1900MM   AVEC BRIDE 3000  DT / BRIDE 3000 120° HP', 1, 'CAT', NULL, '2025-06-26', NULL, NULL),
(194, 'FLEXIBLE  T08 LG 20000MM   AVEC EC CONIQUE  DT / EC CONIQUE  DT  HP', 1, 'S/P', NULL, '2025-06-26', NULL, NULL),
(195, 'FLEXIBLE  T04 LG 350MM   AVEC EC CONIQUE   120° /  EC CONIQUE   120°  HP', 3, 'KOM', NULL, '2025-06-30', NULL, NULL),
(196, 'FLEXIBLE  T20 LG 1400MM   AVEC BRIDE 3000  DT T24 / BRIDE 3000 90° T20 HP', 2, 'KOM', NULL, '2025-06-30', NULL, NULL),
(197, 'FLEXIBLE  T08 LG 1600MM   AVEC EC FP DT /  EC FP 120° HP', 2, 'HIT', NULL, '2025-06-30', NULL, NULL),
(198, 'FLEXIBLE  T24 LG 1600MM   AVEC BRIDE 3000  DT / BRIDE 3000 90° HP', 1, 'CAT', NULL, '2025-06-30', NULL, NULL),
(199, 'FLEXIBLE  T24 LG 1900MM   AVEC BRIDE 3000  DT / BRIDE 3000 120° HP', 1, 'CAT', NULL, '2025-06-30', NULL, NULL),
(200, 'FLEXIBLE  T32 LG 1300MM   AVEC BRIDE 6000  DT / BRIDE 6000 90° HP   4SP', 1, 'CAT', NULL, '2025-06-30', NULL, NULL),
(201, 'FLEXIBLE  T08 LG 5420MM   AVEC EC FP DT /  EC FP 90° HP     389', 2, 'CAT', NULL, '2025-06-30', NULL, NULL),
(202, 'FLEXIBLE  T08 LG 12000MM   AVEC EC PSP  DT / EC PSP  DT  HP', 1, 'S/CE', NULL, '2025-06-30', NULL, NULL),
(203, 'Jupe T 08', 10, 'S/CE', NULL, '2025-06-30', NULL, 'HA3323232');

-- --------------------------------------------------------

--
-- Structure de la table `engins`
--

CREATE TABLE `engins` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `engins`
--

INSERT INTO `engins` (`id`, `nom`) VALUES
(1, 'CAT 785C'),
(2, 'KOMATSU 730'),
(3, 'CAT 777F'),
(5, 'Komatsu 930E'),
(6, 'CAT 785C');

-- --------------------------------------------------------

--
-- Structure de la table `flexibles`
--

CREATE TABLE `flexibles` (
  `id` int(11) NOT NULL,
  `engin_id` int(11) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `reference` varchar(100) DEFAULT NULL,
  `code` varchar(100) DEFAULT NULL,
  `service` varchar(100) DEFAULT NULL,
  `date_pose` date DEFAULT NULL,
  `compteur` int(11) DEFAULT NULL,
  `quantite_stock` int(11) DEFAULT 0,
  `attente_flexible` varchar(10) DEFAULT 'Non',
  `date_depose` date DEFAULT NULL,
  `quantite_demandee` int(11) DEFAULT 1,
  `quantite_recue` int(11) DEFAULT 0,
  `observation` text DEFAULT NULL,
  `observation2` text DEFAULT NULL,
  `statut` varchar(20) DEFAULT 'Actif',
  `heure_fonctionnement` time DEFAULT NULL,
  `nombre_pannes` int(11) DEFAULT 0,
  `heures_pannes` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT 'Hydraulique Tank Piping',
  `pressureRating` varchar(50) DEFAULT '',
  `diameter` varchar(20) DEFAULT '',
  `length` varchar(20) DEFAULT '',
  `description2` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `numero_composition` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `flexibles`
--

INSERT INTO `flexibles` (`id`, `engin_id`, `position`, `reference`, `code`, `service`, `date_pose`, `compteur`, `quantite_stock`, `attente_flexible`, `date_depose`, `quantite_demandee`, `quantite_recue`, `observation`, `observation2`, `statut`, `heure_fonctionnement`, `nombre_pannes`, `heures_pannes`, `category`, `pressureRating`, `diameter`, `length`, `description2`, `image_url`, `numero_composition`) VALUES
(2, 2, 'verin de levage ', 'HA7431', 'SRVSH25574 FLEXIBLE R2 T24 LG1930MM AVEC DR', 'Service interne	', '2025-07-25', 0, 0, 'Non', NULL, 0, 0, NULL, NULL, 'Terminé', NULL, 0, NULL, 'Hydraulique ', '', '', '', NULL, NULL, ''),
(3, 2, 'retour valve bleed down 2m10', 'HA7333', '', 'Service externe', '2025-07-25', NULL, 0, 'Non', NULL, 1, 0, NULL, NULL, 'Terminé', '00:00:02', 0, NULL, 'Hydraulique ', '', '', '', NULL, NULL, '');

-- --------------------------------------------------------

--
-- Structure de la table `historique_flexibles`
--

CREATE TABLE `historique_flexibles` (
  `id` int(11) NOT NULL,
  `flexible_id` int(11) NOT NULL,
  `statut` enum('Actif','En attente','Terminé') NOT NULL,
  `date_changement` datetime NOT NULL,
  `compteur` int(11) DEFAULT NULL,
  `temps_reparation` int(11) DEFAULT NULL,
  `commentaire` text DEFAULT NULL,
  `utilisateur_id` int(11) DEFAULT NULL,
  `chrono_start` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `historique_flexibles`
--

INSERT INTO `historique_flexibles` (`id`, `flexible_id`, `statut`, `date_changement`, `compteur`, `temps_reparation`, `commentaire`, `utilisateur_id`, `chrono_start`) VALUES
(2, 2, 'En attente', '2024-01-10 09:00:00', 1890, NULL, NULL, NULL, NULL),
(3, 3, 'Actif', '2024-02-01 10:00:00', 3200, 0, NULL, NULL, NULL),
(5, 3, 'Terminé', '2025-07-26 22:00:06', NULL, NULL, NULL, NULL, NULL),
(8, 2, 'Terminé', '2025-07-30 14:55:38', 0, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `pannes_flexibles`
--

CREATE TABLE `pannes_flexibles` (
  `id` int(11) NOT NULL,
  `flexible_id` int(11) NOT NULL,
  `date_panne` datetime NOT NULL,
  `description` text NOT NULL,
  `heures_reparation` decimal(5,2) NOT NULL,
  `technicien` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `pannes_flexibles`
--

INSERT INTO `pannes_flexibles` (`id`, `flexible_id`, `date_panne`, `description`, `heures_reparation`, `technicien`, `created_at`) VALUES
(2, 3, '2025-07-19 01:17:00', ' grave', 2.00, 'ahmed', '2025-07-20 23:18:11'),
(3, 2, '2025-07-21 05:30:00', 'simple', 3.00, 'samir', '2025-07-20 23:31:14');

-- --------------------------------------------------------

--
-- Structure de la table `parts_nb`
--

CREATE TABLE `parts_nb` (
  `id` int(11) NOT NULL,
  `engin_id` int(11) NOT NULL,
  `reference` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `description2` varchar(255) DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `numero_piece` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `parts_nb`
--

INSERT INTO `parts_nb` (`id`, `engin_id`, `reference`, `description`, `description2`, `image_url`, `numero_piece`) VALUES
(1, 2, 'HA7768', 'HOSE', 'FLEXIBLE T12LG1510 AVEC EC FP DT / EC FP DT HP', '/Gestion-des-flexibles/public/assets/images/schemas/schema_1753816170_68891c6aa5562.png', '4'),
(2, 2, 'HA7695', 'HOSE', NULL, NULL, NULL),
(3, 2, 'HA4273', 'HOSE', NULL, NULL, NULL),
(4, 2, 'HA7894', 'HOSE', NULL, NULL, NULL),
(5, 2, 'HA2463', 'HOSE', NULL, NULL, NULL),
(6, 2, 'HA7431', 'HOSE', NULL, NULL, NULL),
(8, 2, 'HA6769', 'HOSE', NULL, NULL, NULL),
(9, 2, 'HA7385', 'HOSE', NULL, NULL, NULL),
(10, 2, 'HA6766', 'HOSE', NULL, NULL, NULL),
(11, 2, 'HA7334', 'HOSE', NULL, NULL, NULL),
(12, 2, 'HA5768', 'HOSE', NULL, NULL, NULL),
(13, 2, 'HA6502', 'HOSE', NULL, NULL, NULL),
(14, 2, 'HA7369', 'HOSE', NULL, NULL, NULL),
(15, 2, 'HA7782', 'HOSE', NULL, NULL, NULL),
(16, 2, 'HA6377', 'HOSE', NULL, NULL, NULL),
(19, 2, 'HA7321', 'HOSE', NULL, NULL, NULL),
(20, 2, 'HA7508', 'HOSE', NULL, NULL, NULL),
(21, 2, 'HA7333', 'HOSE', NULL, NULL, NULL),
(22, 2, 'HA7454', 'HOSE', NULL, NULL, NULL),
(23, 2, 'HA7339', 'HOSE', NULL, NULL, NULL),
(24, 2, 'HA6397', 'HOSE', NULL, NULL, NULL),
(25, 2, 'HA6173', 'HOSE', NULL, NULL, NULL),
(26, 2, 'HA5553', 'HOSE', NULL, NULL, NULL),
(27, 2, 'HHA7386', 'HOSE', NULL, NULL, NULL),
(28, 2, 'HA6769', 'HOSE', NULL, NULL, NULL),
(29, 2, 'HA7385', 'HOSE', NULL, NULL, NULL),
(30, 2, 'HA6766', 'HOSE', NULL, NULL, NULL),
(31, 2, 'HA7334', 'HOSE', NULL, NULL, NULL),
(32, 2, 'HA5768', 'HOSE', NULL, NULL, NULL),
(33, 2, 'HA6502', 'HOSE', NULL, NULL, NULL),
(34, 2, 'HA7369', 'HOSE', NULL, NULL, NULL),
(35, 2, 'HA7782', 'HOSE', NULL, NULL, NULL),
(36, 2, 'HA0442', 'HOSE', NULL, NULL, NULL),
(37, 2, 'HA5194', 'HOSE', NULL, NULL, NULL),
(38, 2, 'HA7321', 'HOSE', NULL, NULL, NULL),
(39, 2, 'HA7508', 'HOSE', NULL, NULL, NULL),
(40, 2, 'HA7768', 'HOSE', 'FLEXIBLE T12LG1510 AVEC EC FP DT / EC FP DT HP', '/Gestion-des-flexibles/public/assets/images/schemas/schema_1753816170_68891c6aa5562.png', '4'),
(41, 2, 'HA7340', 'HOSE', NULL, '/Gestion-des-flexibles/public/assets/images/schemas/schema_1753814618_6889165a6f5ea.png', '1'),
(42, 2, 'HA7333', 'HOSE', NULL, NULL, NULL),
(43, 2, 'HA7782', 'HOSE', NULL, NULL, NULL),
(47, 1, 'HA3323232', 'Jupe T 08', NULL, '/Gestion-des-flexibles/public/assets/images/schemas/schema_1753821420_688930ece97f1.png', '6');

-- --------------------------------------------------------

--
-- Structure de la table `positions`
--

CREATE TABLE `positions` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nom` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `schema_parts`
--

CREATE TABLE `schema_parts` (
  `id` int(11) NOT NULL,
  `reference` varchar(100) NOT NULL,
  `numero` int(11) DEFAULT NULL,
  `x` int(11) DEFAULT 0,
  `y` int(11) DEFAULT 0,
  `image_url` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `techniciens`
--

CREATE TABLE `techniciens` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `service` varchar(150) NOT NULL,
  `section` varchar(255) NOT NULL,
  `role` enum('admin','utilisateur') NOT NULL DEFAULT 'utilisateur',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `prenom`, `email`, `password`, `service`, `section`, `role`, `created_at`) VALUES
(1, 'alyassoul', 'siham', 'siham.alyassoul@gmail.com', '$2y$10$HAB/HH9Fy8.50aY0lPob4OGFMPWf0CBvwTXHwIkEWXmakiiBm93Z', 'Service de maintenance des bull et camion', 'camion', 'admin', '2025-07-10 23:50:29'),
(4, 'AL YASSOUL', 'SIHAM', 'alyssoulsiham2004@gmail.com', '$2y$10$vOGdDTcKym3zrLHc/j8ebugMnX.vY.3p1B8OdEfKcxwhS5f7Qac52', 'Service de maintenance des bull et camion', 'camion', 'admin', '2025-07-15 16:54:16'),
(5, 'salma', 'chiboub', 'admin@example.com', '$2y$10$uwnBqagNAFdZz7l7zjDGQupfPU1x8g7Y9sYYk.qD2kgTd4UA4vvlm', 'Service de maintenance des bull et camion', 'camion', 'admin', '2025-07-16 18:56:35'),
(6, 'souad', 'souad', 'souad@gmail.com', '$2y$10$R9b0Cs2fhWMkcBdoRYkqb.zF/wmNTxFoSNQ3TYvXjfq2xn0IbJoui', 'Service pneumatique', 'bull', 'admin', '2025-07-16 20:01:42');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `demandes_flexibles`
--
ALTER TABLE `demandes_flexibles`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `engins`
--
ALTER TABLE `engins`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `flexibles`
--
ALTER TABLE `flexibles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `engin_id` (`engin_id`);

--
-- Index pour la table `historique_flexibles`
--
ALTER TABLE `historique_flexibles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `flexible_id` (`flexible_id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `pannes_flexibles`
--
ALTER TABLE `pannes_flexibles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `flexible_id` (`flexible_id`);

--
-- Index pour la table `parts_nb`
--
ALTER TABLE `parts_nb`
  ADD PRIMARY KEY (`id`),
  ADD KEY `engin_id` (`engin_id`),
  ADD KEY `idx_parts_nb_reference` (`reference`);

--
-- Index pour la table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `schema_parts`
--
ALTER TABLE `schema_parts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_schema_reference` (`reference`),
  ADD KEY `idx_schema_numero` (`numero`);

--
-- Index pour la table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `techniciens`
--
ALTER TABLE `techniciens`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `demandes_flexibles`
--
ALTER TABLE `demandes_flexibles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=204;

--
-- AUTO_INCREMENT pour la table `engins`
--
ALTER TABLE `engins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `flexibles`
--
ALTER TABLE `flexibles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `historique_flexibles`
--
ALTER TABLE `historique_flexibles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `pannes_flexibles`
--
ALTER TABLE `pannes_flexibles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `parts_nb`
--
ALTER TABLE `parts_nb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT pour la table `positions`
--
ALTER TABLE `positions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `schema_parts`
--
ALTER TABLE `schema_parts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `techniciens`
--
ALTER TABLE `techniciens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `flexibles`
--
ALTER TABLE `flexibles`
  ADD CONSTRAINT `flexibles_ibfk_1` FOREIGN KEY (`engin_id`) REFERENCES `engins` (`id`);

--
-- Contraintes pour la table `historique_flexibles`
--
ALTER TABLE `historique_flexibles`
  ADD CONSTRAINT `historique_flexibles_ibfk_1` FOREIGN KEY (`flexible_id`) REFERENCES `flexibles` (`id`),
  ADD CONSTRAINT `historique_flexibles_ibfk_2` FOREIGN KEY (`utilisateur_id`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `pannes_flexibles`
--
ALTER TABLE `pannes_flexibles`
  ADD CONSTRAINT `pannes_flexibles_ibfk_1` FOREIGN KEY (`flexible_id`) REFERENCES `flexibles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `parts_nb`
--
ALTER TABLE `parts_nb`
  ADD CONSTRAINT `parts_nb_ibfk_1` FOREIGN KEY (`engin_id`) REFERENCES `engins` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
