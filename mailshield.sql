-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : dim. 13 déc. 2026 à 12:24
-- Version du serveur : 8.4.11
-- Version de PHP : 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `mailshield`
--

-- --------------------------------------------------------

--
-- Structure de la table `analysis_signals`
--

CREATE TABLE `analysis_signals` (
  `id` bigint UNSIGNED NOT NULL,
  `email_analysis_id` bigint UNSIGNED NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `points` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `analysis_signals`
--

INSERT INTO `analysis_signals` (`id`, `email_analysis_id`, `category`, `points`, `message`, `created_at`, `updated_at`) VALUES
(11, 5, 'sender', 20, 'Le domaine \"paypa1.com\" présente une forte similarité avec \"paypal.com\".', '2026-10-04 10:03:18', '2026-10-04 10:03:18'),
(12, 5, 'link', 15, 'Le chemin de l\'URL contient le terme \"login\".', '2026-10-04 10:03:18', '2026-10-04 10:03:18'),
(13, 5, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-04 10:03:18', '2026-10-04 10:03:18'),
(14, 6, 'sender', 20, 'Le domaine \"paypa1.com\" présente une forte similarité avec \"paypal.com\".', '2026-10-04 10:07:41', '2026-10-04 10:07:41'),
(15, 6, 'link', 15, 'Le chemin de l\'URL contient le terme \"login\".', '2026-10-04 10:07:41', '2026-10-04 10:07:41'),
(16, 6, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-04 10:07:41', '2026-10-04 10:07:41'),
(20, 8, 'sender', 20, 'Le domaine \"paypa1.com\" présente une forte similarité avec \"paypal.com\".', '2026-10-04 10:12:54', '2026-10-04 10:12:54'),
(21, 8, 'link', 15, 'Le chemin de l\'URL contient le terme \"login\".', '2026-10-04 10:12:54', '2026-10-04 10:12:54'),
(22, 8, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-04 10:12:54', '2026-10-04 10:12:54'),
(23, 9, 'sender', 20, 'Le domaine \"paypa1.com\" présente une forte similarité avec \"paypal.com\".', '2026-10-04 12:22:42', '2026-10-04 12:22:42'),
(24, 9, 'link', 15, 'Le chemin de l\'URL contient le terme \"login\".', '2026-10-04 12:22:42', '2026-10-04 12:22:42'),
(25, 9, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-04 12:22:42', '2026-10-04 12:22:42'),
(26, 10, 'sender', 20, 'Le domaine \"paypa1.com\" présente une forte similarité avec \"paypal.com\".', '2026-10-04 12:22:44', '2026-10-04 12:22:44'),
(27, 10, 'link', 15, 'Le chemin de l\'URL contient le terme \"login\".', '2026-10-04 12:22:44', '2026-10-04 12:22:44'),
(28, 10, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-04 12:22:44', '2026-10-04 12:22:44'),
(29, 11, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-10-09 10:03:55', '2026-10-09 10:03:55'),
(30, 11, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-09 10:03:55', '2026-10-09 10:03:55'),
(31, 11, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-09 10:03:55', '2026-10-09 10:03:55'),
(32, 13, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-09 10:20:55', '2026-10-09 10:20:55'),
(33, 13, 'content', 5, 'Le message contient un appel direct à l\'action.', '2026-10-09 10:20:55', '2026-10-09 10:20:55'),
(34, 14, 'link', 15, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-09 10:21:35', '2026-10-09 10:21:35'),
(35, 14, 'content', 15, 'Le message demande ou mentionne un code de vérification.', '2026-10-09 10:21:35', '2026-10-09 10:21:35'),
(36, 15, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-10-15 12:22:46', '2026-10-15 12:22:46'),
(37, 15, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-15 12:22:46', '2026-10-15 12:22:46'),
(38, 15, 'content', 5, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-15 12:22:46', '2026-10-15 12:22:46'),
(39, 15, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-15 12:22:46', '2026-10-15 12:22:46'),
(40, 15, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-15 12:22:46', '2026-10-15 12:22:46'),
(41, 15, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-15 12:22:46', '2026-10-15 12:22:46'),
(42, 15, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-15 12:22:46', '2026-10-15 12:22:46'),
(43, 17, 'content', 5, 'Le message contient un appel direct à l\'action.', '2026-10-15 12:23:20', '2026-10-15 12:23:20'),
(44, 18, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-10-15 12:23:27', '2026-10-15 12:23:27'),
(45, 18, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-15 12:23:27', '2026-10-15 12:23:27'),
(46, 18, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-15 12:23:27', '2026-10-15 12:23:27'),
(47, 22, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-10-20 17:47:47', '2026-10-20 17:47:47'),
(48, 22, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-20 17:47:47', '2026-10-20 17:47:47'),
(49, 22, 'content', 5, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-20 17:47:47', '2026-10-20 17:47:47'),
(50, 22, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-20 17:47:47', '2026-10-20 17:47:47'),
(51, 22, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-20 17:47:47', '2026-10-20 17:47:47'),
(52, 22, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-20 17:47:47', '2026-10-20 17:47:47'),
(53, 22, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-20 17:47:47', '2026-10-20 17:47:47'),
(54, 23, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-10-20 17:47:54', '2026-10-20 17:47:54'),
(55, 23, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-20 17:47:54', '2026-10-20 17:47:54'),
(56, 23, 'content', 5, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-20 17:47:54', '2026-10-20 17:47:54'),
(57, 23, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-20 17:47:54', '2026-10-20 17:47:54'),
(58, 23, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-20 17:47:54', '2026-10-20 17:47:54'),
(59, 23, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-20 17:47:54', '2026-10-20 17:47:54'),
(60, 23, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-20 17:47:54', '2026-10-20 17:47:54'),
(61, 24, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-10-20 17:47:59', '2026-10-20 17:47:59'),
(62, 24, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-20 17:47:59', '2026-10-20 17:47:59'),
(63, 25, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-10-20 17:48:04', '2026-10-20 17:48:04'),
(64, 25, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-20 17:48:04', '2026-10-20 17:48:04'),
(65, 25, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-20 17:48:04', '2026-10-20 17:48:04'),
(66, 29, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-20 17:49:44', '2026-10-20 17:49:44'),
(67, 32, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-20 17:50:05', '2026-10-20 17:50:05'),
(68, 33, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-20 17:50:07', '2026-10-20 17:50:07'),
(69, 36, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-20 17:50:18', '2026-10-20 17:50:18'),
(70, 37, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-20 17:50:21', '2026-10-20 17:50:21'),
(71, 38, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-20 17:50:42', '2026-10-20 17:50:42'),
(72, 40, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-20 18:39:40', '2026-10-20 18:39:40'),
(73, 42, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-20 18:39:56', '2026-10-20 18:39:56'),
(74, 45, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-21 17:29:11', '2026-10-21 17:29:11'),
(75, 45, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:29:11', '2026-10-21 17:29:11'),
(76, 45, 'behavior', 2, 'Le message utilise un langage urgent et contient une pièce jointe présentant des signaux de risque.', '2026-10-21 17:29:11', '2026-10-21 17:29:11'),
(77, 45, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient une pièce jointe suspecte.', '2026-10-21 17:29:11', '2026-10-21 17:29:11'),
(78, 45, 'behavior', 2, 'Le message semble contenir une demande financière et une pièce jointe présentant des signaux de risque.', '2026-10-21 17:29:11', '2026-10-21 17:29:11'),
(79, 45, 'attachment', 10, 'Pièce jointe \"facture.pdf.exe.txt\" : Le nom de la pièce jointe contient une extension potentiellement dangereuse dissimulée parmi plusieurs extensions.', '2026-10-21 17:29:11', '2026-10-21 17:29:11'),
(80, 46, 'link', 10, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-21 17:29:16', '2026-10-21 17:29:16'),
(81, 46, 'link', 10, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-21 17:29:16', '2026-10-21 17:29:16'),
(82, 46, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-21 17:29:16', '2026-10-21 17:29:16'),
(83, 46, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-21 17:29:16', '2026-10-21 17:29:16'),
(84, 46, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-21 17:29:16', '2026-10-21 17:29:16'),
(85, 46, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:29:16', '2026-10-21 17:29:16'),
(86, 46, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-21 17:29:16', '2026-10-21 17:29:16'),
(87, 47, 'link', 10, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-21 17:29:28', '2026-10-21 17:29:28'),
(88, 47, 'link', 10, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-21 17:29:28', '2026-10-21 17:29:28'),
(89, 47, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-21 17:29:28', '2026-10-21 17:29:28'),
(90, 47, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-21 17:29:28', '2026-10-21 17:29:28'),
(91, 47, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-21 17:29:28', '2026-10-21 17:29:28'),
(92, 47, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:29:28', '2026-10-21 17:29:28'),
(93, 47, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-21 17:29:28', '2026-10-21 17:29:28'),
(94, 48, 'link', 10, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-21 17:31:33', '2026-10-21 17:31:33'),
(95, 48, 'link', 10, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-21 17:31:33', '2026-10-21 17:31:33'),
(96, 48, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-21 17:31:33', '2026-10-21 17:31:33'),
(97, 48, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-21 17:31:33', '2026-10-21 17:31:33'),
(98, 48, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-21 17:31:33', '2026-10-21 17:31:33'),
(99, 48, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:31:33', '2026-10-21 17:31:33'),
(100, 48, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-21 17:31:33', '2026-10-21 17:31:33'),
(101, 49, 'link', 10, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-21 17:37:50', '2026-10-21 17:37:50'),
(102, 49, 'link', 10, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-21 17:37:50', '2026-10-21 17:37:50'),
(103, 49, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-21 17:37:50', '2026-10-21 17:37:50'),
(104, 49, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-21 17:37:50', '2026-10-21 17:37:50'),
(105, 49, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-21 17:37:50', '2026-10-21 17:37:50'),
(106, 49, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:37:50', '2026-10-21 17:37:50'),
(107, 49, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-21 17:37:50', '2026-10-21 17:37:50'),
(108, 53, 'link', 10, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-21 17:41:56', '2026-10-21 17:41:56'),
(109, 53, 'link', 10, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-21 17:41:56', '2026-10-21 17:41:56'),
(110, 53, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-21 17:41:56', '2026-10-21 17:41:56'),
(111, 53, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-21 17:41:56', '2026-10-21 17:41:56'),
(112, 53, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-21 17:41:56', '2026-10-21 17:41:56'),
(113, 53, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:41:56', '2026-10-21 17:41:56'),
(114, 53, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-21 17:41:56', '2026-10-21 17:41:56'),
(115, 54, 'link', 10, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-21 17:43:21', '2026-10-21 17:43:21'),
(116, 54, 'link', 10, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-21 17:43:21', '2026-10-21 17:43:21'),
(117, 54, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-21 17:43:21', '2026-10-21 17:43:21'),
(118, 54, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-21 17:43:21', '2026-10-21 17:43:21'),
(119, 54, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-21 17:43:21', '2026-10-21 17:43:21'),
(120, 54, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:43:21', '2026-10-21 17:43:21'),
(121, 54, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-21 17:43:21', '2026-10-21 17:43:21'),
(122, 55, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-21 17:46:18', '2026-10-21 17:46:18'),
(123, 56, 'link', 10, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-21 17:57:14', '2026-10-21 17:57:14'),
(124, 56, 'link', 10, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-21 17:57:14', '2026-10-21 17:57:14'),
(125, 56, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-21 17:57:14', '2026-10-21 17:57:14'),
(126, 56, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-21 17:57:14', '2026-10-21 17:57:14'),
(127, 56, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-21 17:57:14', '2026-10-21 17:57:14'),
(128, 56, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:57:14', '2026-10-21 17:57:14'),
(129, 56, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-21 17:57:14', '2026-10-21 17:57:14'),
(130, 57, 'link', 10, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-21 17:57:20', '2026-10-21 17:57:20'),
(131, 57, 'link', 10, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-21 17:57:20', '2026-10-21 17:57:20'),
(132, 57, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-21 17:57:20', '2026-10-21 17:57:20'),
(133, 57, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-21 17:57:20', '2026-10-21 17:57:20'),
(134, 57, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-21 17:57:20', '2026-10-21 17:57:20'),
(135, 57, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:57:20', '2026-10-21 17:57:20'),
(136, 57, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-21 17:57:20', '2026-10-21 17:57:20'),
(137, 58, 'link', 10, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-21 17:57:27', '2026-10-21 17:57:27'),
(138, 58, 'link', 10, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-21 17:57:27', '2026-10-21 17:57:27'),
(139, 58, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-21 17:57:27', '2026-10-21 17:57:27'),
(140, 58, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-21 17:57:27', '2026-10-21 17:57:27'),
(141, 58, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-21 17:57:27', '2026-10-21 17:57:27'),
(142, 58, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:57:27', '2026-10-21 17:57:27'),
(143, 58, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-21 17:57:27', '2026-10-21 17:57:27'),
(144, 59, 'attachment', 10, 'Pièce jointe \"facture.pdf.exe.txt\" : Le nom de la pièce jointe contient une extension potentiellement dangereuse dissimulée parmi plusieurs extensions.', '2026-10-21 17:57:34', '2026-10-21 17:57:34'),
(145, 62, 'link', 15, 'Lien : Le domaine \"paypa1.com\" utilise des caractères pouvant imiter le domaine officiel \"paypal.com\".', '2026-10-21 17:57:45', '2026-10-21 17:57:45'),
(146, 62, 'link', 15, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-21 17:57:45', '2026-10-21 17:57:45'),
(147, 62, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-21 17:57:45', '2026-10-21 17:57:45'),
(148, 62, 'content', 5, 'Le message demande ou mentionne un code de vérification.', '2026-10-21 17:57:45', '2026-10-21 17:57:45'),
(149, 62, 'context', 5, 'Le message mentionne \"paypal\" mais l\'expéditeur et les liens ne semblent pas correspondre à cette marque.', '2026-10-21 17:57:45', '2026-10-21 17:57:45'),
(150, 62, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-21 17:57:45', '2026-10-21 17:57:45'),
(151, 62, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-21 17:57:45', '2026-10-21 17:57:45'),
(152, 62, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:57:45', '2026-10-21 17:57:45'),
(153, 62, 'behavior', 2, 'Le message combine un langage urgent avec une demande financière.', '2026-10-21 17:57:45', '2026-10-21 17:57:45'),
(154, 63, 'link', 15, 'Lien : Le domaine \"paypa1.com\" utilise des caractères pouvant imiter le domaine officiel \"paypal.com\".', '2026-10-21 17:57:55', '2026-10-21 17:57:55'),
(155, 63, 'link', 15, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-21 17:57:55', '2026-10-21 17:57:55'),
(156, 63, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-21 17:57:55', '2026-10-21 17:57:55'),
(157, 63, 'content', 5, 'Le message demande ou mentionne un code de vérification.', '2026-10-21 17:57:55', '2026-10-21 17:57:55'),
(158, 63, 'context', 5, 'Le message mentionne \"paypal\" mais l\'expéditeur et les liens ne semblent pas correspondre à cette marque.', '2026-10-21 17:57:55', '2026-10-21 17:57:55'),
(159, 63, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-21 17:57:55', '2026-10-21 17:57:55'),
(160, 63, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-21 17:57:55', '2026-10-21 17:57:55'),
(161, 63, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-21 17:57:55', '2026-10-21 17:57:55'),
(162, 63, 'behavior', 2, 'Le message combine un langage urgent avec une demande financière.', '2026-10-21 17:57:55', '2026-10-21 17:57:55'),
(163, 64, 'link', 10, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-23 15:29:35', '2026-10-23 15:29:35'),
(164, 64, 'link', 10, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-23 15:29:35', '2026-10-23 15:29:35'),
(165, 64, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-23 15:29:35', '2026-10-23 15:29:35'),
(166, 64, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-23 15:29:35', '2026-10-23 15:29:35'),
(167, 64, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-23 15:29:35', '2026-10-23 15:29:35'),
(168, 64, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-23 15:29:35', '2026-10-23 15:29:35'),
(169, 64, 'behavior', 2, 'Le message combine urgence, demande d\'informations d\'authentification et lien suspect.', '2026-10-23 15:29:35', '2026-10-23 15:29:35'),
(170, 65, 'link', 15, 'Lien : Le domaine \"paypa1.com\" utilise des caractères pouvant imiter le domaine officiel \"paypal.com\".', '2026-10-23 15:29:39', '2026-10-23 15:29:39'),
(171, 65, 'link', 15, 'Lien : Le chemin de l\'URL contient le terme \"login\".', '2026-10-23 15:29:39', '2026-10-23 15:29:39'),
(172, 65, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-10-23 15:29:39', '2026-10-23 15:29:39'),
(173, 65, 'content', 10, 'Le message demande de vérifier ou confirmer le compte.', '2026-10-23 15:29:39', '2026-10-23 15:29:39'),
(174, 65, 'context', 5, 'Le message mentionne \"paypal\" mais l\'expéditeur et les liens ne semblent pas correspondre à cette marque.', '2026-10-23 15:29:39', '2026-10-23 15:29:39'),
(175, 65, 'context', 5, 'Le message mentionne \"google\" mais l\'expéditeur et les liens ne semblent pas correspondre à cette marque.', '2026-10-23 15:29:39', '2026-10-23 15:29:39'),
(176, 65, 'behavior', 2, 'Le message utilise un langage urgent tout en contenant un lien présentant des signaux de risque.', '2026-10-23 15:29:39', '2026-10-23 15:29:39'),
(177, 65, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-23 15:29:39', '2026-10-23 15:29:39'),
(178, 65, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-10-23 15:29:39', '2026-10-23 15:29:39'),
(179, 65, 'behavior', 2, 'Le message combine un langage urgent avec une demande financière.', '2026-10-23 15:29:39', '2026-10-23 15:29:39'),
(180, 67, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-10-23 15:30:30', '2026-10-23 15:30:30'),
(181, 67, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-10-23 15:30:30', '2026-10-23 15:30:30'),
(182, 67, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-10-23 15:30:30', '2026-10-23 15:30:30'),
(183, 68, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-10-25 07:50:15', '2026-10-25 07:50:15'),
(184, 70, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-11-20 10:10:21', '2026-11-20 10:10:21'),
(203, 99, 'link', 5, 'Lien : Le chemin de l\'URL contient le terme \"security\".', '2026-11-26 10:57:06', '2026-11-26 10:57:06'),
(204, 99, 'context', 5, 'Le message mentionne \"google\" mais l\'expéditeur et les liens ne semblent pas correspondre à cette marque.', '2026-11-26 10:57:06', '2026-11-26 10:57:06'),
(205, 100, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-11-26 19:30:15', '2026-11-26 19:30:15'),
(206, 102, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-11-26 19:34:16', '2026-11-26 19:34:16'),
(207, 102, 'content', 5, 'Le message contient un appel direct à l\'action.', '2026-11-26 19:34:16', '2026-11-26 19:34:16'),
(208, 106, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-11-27 10:08:16', '2026-11-27 10:08:16'),
(209, 106, 'content', 5, 'Le message contient un appel direct à l\'action.', '2026-11-27 10:08:16', '2026-11-27 10:08:16'),
(210, 107, 'link', 15, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-11-27 10:09:44', '2026-11-27 10:09:44'),
(211, 107, 'content', 15, 'Le message demande ou mentionne un code de vérification.', '2026-11-27 10:09:44', '2026-11-27 10:09:44'),
(212, 108, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-11-27 10:22:21', '2026-11-27 10:22:21'),
(213, 108, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-11-27 10:22:21', '2026-11-27 10:22:21'),
(214, 108, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-11-27 10:22:21', '2026-11-27 10:22:21'),
(215, 109, 'link', 5, 'Lien : Le chemin de l\'URL contient le terme \"billing\".', '2026-11-27 10:22:29', '2026-11-27 10:22:29'),
(216, 110, 'link', 15, 'Lien : Le domaine contient plusieurs sous-domaines.', '2026-11-27 10:22:33', '2026-11-27 10:22:33'),
(217, 110, 'link', 15, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-11-27 10:22:33', '2026-11-27 10:22:33'),
(218, 111, 'link', 2, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-11-28 09:00:08', '2026-11-28 09:00:08'),
(219, 112, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-11-28 09:45:24', '2026-11-28 09:45:24'),
(220, 112, 'behavior', 3, 'Le message semble demander des informations d\'authentification et contient un lien suspect.', '2026-11-28 09:45:24', '2026-11-28 09:45:24'),
(221, 114, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-11-28 10:15:22', '2026-11-28 10:15:22'),
(222, 115, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-11-30 09:48:57', '2026-11-30 09:48:57'),
(223, 117, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-11-30 10:19:10', '2026-11-30 10:19:10'),
(224, 118, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-11-30 10:19:13', '2026-11-30 10:19:13'),
(225, 119, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-12-10 15:41:05', '2026-12-10 15:41:05'),
(226, 120, 'link', 15, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-12-10 18:35:23', '2026-12-10 18:35:23'),
(227, 120, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-12-10 18:35:23', '2026-12-10 18:35:23'),
(228, 121, 'link', 15, 'Lien : Le lien n\'utilise pas HTTPS.', '2026-12-12 11:55:55', '2026-12-12 11:55:55'),
(229, 123, 'content', 15, 'Le message semble demander des informations d\'authentification.', '2026-12-12 11:56:23', '2026-12-12 11:56:23'),
(230, 123, 'content', 5, 'Le message utilise un langage d\'urgence ou de pression.', '2026-12-12 11:56:23', '2026-12-12 11:56:23'),
(231, 123, 'behavior', 3, 'Le message combine une situation urgente avec une demande d\'informations d\'authentification.', '2026-12-12 11:56:23', '2026-12-12 11:56:23'),
(232, 124, 'content', 10, 'Le message utilise un langage d\'urgence ou de pression.', '2026-12-13 12:01:47', '2026-12-13 12:01:47'),
(233, 124, 'behavior', 2, 'Le message combine un langage urgent avec une demande financière.', '2026-12-13 12:01:47', '2026-12-13 12:01:47'),
(234, 125, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-12-13 12:04:31', '2026-12-13 12:04:31'),
(235, 126, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-12-13 12:04:48', '2026-12-13 12:04:48'),
(236, 127, 'link', 30, 'Lien : Le lien contient le caractère @, pouvant masquer le véritable domaine.', '2026-12-13 12:07:45', '2026-12-13 12:07:45');

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('mailshield-api-cache-1b6453892473a467d07372d45eb05abc2031647a', 'i:1;', 1796917228),
('mailshield-api-cache-1b6453892473a467d07372d45eb05abc2031647a:timer', 'i:1796917228;', 1796917228),
('mailshield-api-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1796917241),
('mailshield-api-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1796917241;', 1796917241),
('mailshield-api-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4', 'i:1;', 1795863906),
('mailshield-api-cache-ac3478d69a3c81fa62e60f5c3696165a4e5e6ac4:timer', 'i:1795863906;', 1795863906),
('mailshield-api-cache-testeur@mailshield.local|127.0.0.1', 'i:1;', 1796916530),
('mailshield-api-cache-testeur@mailshield.local|127.0.0.1:timer', 'i:1796916530;', 1796916530),
('mailshield-api-cache-testeur1@mailshield.local|127.0.0.1', 'i:1;', 1796916543),
('mailshield-api-cache-testeur1@mailshield.local|127.0.0.1:timer', 'i:1796916543;', 1796916543),
('mailshield-cache-1b6453892473a467d07372d45eb05abc2031647a', 'i:1;', 1797076076),
('mailshield-cache-1b6453892473a467d07372d45eb05abc2031647a:timer', 'i:1797076076;', 1797076076),
('mailshield-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1797076086),
('mailshield-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1797076086;', 1797076086);

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `email_analyses`
--

CREATE TABLE `email_analyses` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `sender` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `risk_score` tinyint UNSIGNED NOT NULL,
  `risk_level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci,
  `analyzed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `email_analyses`
--

INSERT INTO `email_analyses` (`id`, `user_id`, `sender`, `sender_name`, `subject`, `risk_score`, `risk_level`, `summary`, `analyzed_at`, `created_at`, `updated_at`) VALUES
(5, 1, 'security@paypa1.com', 'PayPal Security', 'Vérification urgente de votre compte', 90, 'critical', NULL, NULL, '2026-10-04 10:03:18', '2026-10-04 10:03:18'),
(6, 1, 'security@paypa1.com', 'PayPal Security', 'Vérification urgente de votre compte', 90, 'critical', NULL, NULL, '2026-10-04 10:07:41', '2026-10-04 10:07:41'),
(8, 1, 'security@paypa1.com', 'PayPal Security', 'Vérification urgente de votre compte', 90, 'critical', NULL, NULL, '2026-10-04 10:12:54', '2026-10-04 10:12:54'),
(9, 1, 'security@paypa1.com', 'PayPal Security', 'Vérification urgente de votre compte', 90, 'high', NULL, NULL, '2026-10-04 12:22:42', '2026-10-04 12:22:42'),
(10, 1, 'security@paypa1.com', 'PayPal Security', 'Vérification urgente de votre compte', 90, 'critical', NULL, NULL, '2026-10-04 12:22:44', '2026-10-04 12:22:44'),
(11, 1, 'hello@mail.chariow.com', 'Chariow', '[ACTION REQUISE] Connexion Canva perdue', 75, 'critical', NULL, NULL, '2026-10-09 10:03:55', '2026-10-09 10:03:55'),
(12, 1, 'noreply@tm.openai.com', 'OpenAI', 'Dernier rappel : votre accès Go arrive bientôt à expiration', 0, 'low', NULL, NULL, '2026-10-09 10:20:43', '2026-10-09 10:20:43'),
(13, 1, 'service@intl.paypal.com', 'service@intl.paypal.com', 'Rappel : nous avons suspendu certaines fonctionnalités de votre compte', 7, 'low', NULL, NULL, '2026-10-09 10:20:55', '2026-10-09 10:20:55'),
(14, 1, 'djamo@news.djamo.ci', 'Djamo Sénégal', 'Votre code de vérification de paiement', 75, 'critical', NULL, NULL, '2026-10-09 10:21:35', '2026-10-09 10:21:35'),
(15, 1, 'hello@mail.chariow.com', 'Chariow', 'Nouvelle connexion à votre compte Chariow', 75, 'critical', NULL, NULL, '2026-10-15 12:22:46', '2026-10-15 12:22:46'),
(16, 1, 'webinarinfo@webinarjam.net', 'Torif SAIBOU', 'Attention aux regrets Amadou', 0, 'low', NULL, NULL, '2026-10-15 12:23:03', '2026-10-15 12:23:03'),
(17, 1, 'userbase@once.sport', 'Once Sport', 'Complétez la configuration de votre compte Once Sport', 5, 'low', NULL, NULL, '2026-10-15 12:23:20', '2026-10-15 12:23:20'),
(18, 1, 'hello@mail.chariow.com', 'Chariow', '[ACTION REQUISE] Connexion Canva perdue', 75, 'critical', NULL, NULL, '2026-10-15 12:23:27', '2026-10-15 12:23:27'),
(19, 1, 'yanis@campus.formationsfootball.fr', 'Yanis de Formations Football', '[WEBINAR] Recruter un joueur professionnel : de l’identification à la décision', 0, 'low', NULL, NULL, '2026-10-17 08:31:52', '2026-10-17 08:31:52'),
(20, 1, 'PL@email.premierleague.com', 'Premier League', 'Some BIG results in Matchweek 7', 0, 'low', NULL, NULL, '2026-10-20 17:47:34', '2026-10-20 17:47:34'),
(21, 1, 'admission.forcen@unchk.edu.sn', 'FORCE-N', 'Invitation au bootcamp d\'intégration', 0, 'low', NULL, NULL, '2026-10-20 17:47:38', '2026-10-20 17:47:38'),
(22, 1, 'hello@mail.chariow.com', 'Chariow', 'Nouvelle connexion à votre compte Chariow', 75, 'critical', NULL, NULL, '2026-10-20 17:47:47', '2026-10-20 17:47:47'),
(23, 1, 'noreply@mail.axazara.com', 'Axa Zara Account', 'Alerte de sécurité', 75, 'critical', NULL, NULL, '2026-10-20 17:47:54', '2026-10-20 17:47:54'),
(24, 1, 'hello@mail.chariow.com', 'Chariow', 'Connexion Canva rétablie', 75, 'critical', NULL, NULL, '2026-10-20 17:47:59', '2026-10-20 17:47:59'),
(25, 1, 'hello@mail.chariow.com', 'Chariow', '[ACTION REQUISE] Connexion Canva perdue', 75, 'critical', NULL, NULL, '2026-10-20 17:48:04', '2026-10-20 17:48:04'),
(26, 1, 'noreply@email.openai.com', 'ChatGPT', '4 new image styles to try', 0, 'low', NULL, NULL, '2026-10-20 17:48:09', '2026-10-20 17:48:09'),
(27, 1, 'noreply@email.openai.com', 'ChatGPT', '4 new image styles to try', 0, 'low', NULL, NULL, '2026-10-20 17:48:17', '2026-10-20 17:48:17'),
(28, 1, 'noreply@email.openai.com', 'ChatGPT', '4 new image styles to try', 0, 'low', NULL, NULL, '2026-10-20 17:48:43', '2026-10-20 17:48:43'),
(29, 1, 'jobalerts-noreply@linkedin.com', 'Alertes LinkedIn Jobs', 'PHP Developer chez Life Is Hard - More Life', 2, 'low', NULL, NULL, '2026-10-20 17:49:44', '2026-10-20 17:49:44'),
(30, 1, 'updates-noreply@linkedin.com', 'LinkedIn', 'Amadou, LinkedIn News a un nouveau post pour vous', 0, 'low', NULL, NULL, '2026-10-20 17:49:49', '2026-10-20 17:49:49'),
(31, 1, 'follow-suggestions@mail.instagram.com', 'Instagram', 'Découvrez tamim, leguidequotidien et d’autres comptes dans votre fil', 0, 'low', NULL, NULL, '2026-10-20 17:49:52', '2026-10-20 17:49:52'),
(32, 1, 'jobalerts-noreply@linkedin.com', 'Alertes LinkedIn Jobs', 'Back-end Developer (PHP) chez ONE Tech', 2, 'low', NULL, NULL, '2026-10-20 17:50:05', '2026-10-20 17:50:05'),
(33, 1, 'jobalerts-noreply@linkedin.com', 'Alertes LinkedIn Jobs', 'Stagiaire Business Development chez Oxfam America', 2, 'low', NULL, NULL, '2026-10-20 17:50:07', '2026-10-20 17:50:07'),
(34, 1, 'newsletters-noreply@linkedin.com', 'w3schools.com via LinkedIn', 'The Junior Dev job panic, and what the data actually says', 0, 'low', NULL, NULL, '2026-10-20 17:50:12', '2026-10-20 17:50:12'),
(35, 1, 'newsletters-noreply@linkedin.com', 'w3schools.com via LinkedIn', 'The Junior Dev job panic, and what the data actually says (La panique autour des postes de développeurs juniors et ce que les données révèlent réellement.)', 0, 'low', NULL, NULL, '2026-10-20 17:50:13', '2026-10-20 17:50:13'),
(36, 1, 'jobalerts-noreply@linkedin.com', 'Alertes LinkedIn Jobs', 'PHP Developer (Laravel) chez fhios smart knowledge', 2, 'low', NULL, NULL, '2026-10-20 17:50:18', '2026-10-20 17:50:18'),
(37, 1, 'jobalerts-noreply@linkedin.com', 'Alertes LinkedIn Jobs', 'PHP Developer (Laravel) chez fhios smart knowledge', 2, 'low', NULL, NULL, '2026-10-20 17:50:21', '2026-10-20 17:50:21'),
(38, 1, 'jobalerts-noreply@linkedin.com', 'Alertes LinkedIn Jobs', 'PHP Developer (Laravel) chez fhios smart knowledge', 2, 'low', NULL, NULL, '2026-10-20 17:50:41', '2026-10-20 17:50:41'),
(39, 1, 'product@engage.canva.com', 'Canva', 'La méthode la plus efficace pour commencer votre nouveau design', 0, 'low', NULL, NULL, '2026-10-20 18:39:32', '2026-10-20 18:39:32'),
(40, 1, 'jobalerts-noreply@linkedin.com', 'Alertes LinkedIn Jobs', 'PHP Developer chez Life Is Hard - More Life', 2, 'low', NULL, NULL, '2026-10-20 18:39:40', '2026-10-20 18:39:40'),
(41, 1, 'product@engage.canva.com', 'Canva', 'La méthode la plus efficace pour commencer votre nouveau design', 0, 'low', NULL, NULL, '2026-10-20 18:39:51', '2026-10-20 18:39:51'),
(42, 1, 'jobalerts-noreply@linkedin.com', 'Alertes LinkedIn Jobs', 'PHP Developer chez Life Is Hard - More Life', 2, 'low', NULL, NULL, '2026-10-20 18:39:56', '2026-10-20 18:39:56'),
(43, 1, 'notification@priority.instagram.com', 'Instagram', 'Découvrez ce que cheiikh_footstyle et 5 autres personnes ont partagé', 0, 'low', NULL, NULL, '2026-10-20 18:39:59', '2026-10-20 18:39:59'),
(44, 1, 'acvision01@gmail.com', 'Amadou Camara', 'Lien', 0, 'low', NULL, NULL, '2026-10-21 17:29:05', '2026-10-21 17:29:05'),
(45, 1, 'acvision01@gmail.com', 'Amadou Camara', 'URGENT — Vérification de votre facture', 75, 'critical', NULL, NULL, '2026-10-21 17:29:11', '2026-10-21 17:29:11'),
(46, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'ACTION IMMÉDIATE REQUISE — Vérification de sécurité de votre compte', 75, 'critical', NULL, NULL, '2026-10-21 17:29:16', '2026-10-21 17:29:16'),
(47, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'ACTION IMMÉDIATE REQUISE — Vérification de sécurité de votre compte', 75, 'critical', NULL, NULL, '2026-10-21 17:29:28', '2026-10-21 17:29:28'),
(48, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'Action Requise', 75, 'critical', NULL, NULL, '2026-10-21 17:31:33', '2026-10-21 17:31:33'),
(49, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'ACTION IMMÉDIATE REQUISE — Vérification de sécurité de votre compte', 75, 'critical', NULL, NULL, '2026-10-21 17:37:50', '2026-10-21 17:37:50'),
(50, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'Test MailShield', 0, 'low', NULL, NULL, '2026-10-21 17:38:01', '2026-10-21 17:38:01'),
(51, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'Test MailShield', 0, 'low', NULL, NULL, '2026-10-21 17:38:08', '2026-10-21 17:38:08'),
(52, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'Test MailShield', 0, 'low', NULL, NULL, '2026-10-21 17:38:12', '2026-10-21 17:38:12'),
(53, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'Action Requise', 75, 'critical', NULL, NULL, '2026-10-21 17:41:56', '2026-10-21 17:41:56'),
(54, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'Action Requise', 75, 'critical', NULL, NULL, '2026-10-21 17:43:21', '2026-10-21 17:43:21'),
(55, 1, 'jobalerts-noreply@linkedin.com', 'Alertes LinkedIn Jobs', 'Graduate trainee _Electrical chez Wärtsilä', 2, 'low', NULL, NULL, '2026-10-21 17:46:18', '2026-10-21 17:46:18'),
(56, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'ACTION IMMÉDIATE REQUISE — Vérification de sécurité de votre compte', 75, 'critical', NULL, NULL, '2026-10-21 17:57:14', '2026-10-21 17:57:14'),
(57, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'Action Requise', 75, 'critical', NULL, NULL, '2026-10-21 17:57:20', '2026-10-21 17:57:20'),
(58, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'ACTION IMMÉDIATE REQUISE — Vérification de sécurité de votre compte', 75, 'critical', NULL, NULL, '2026-10-21 17:57:27', '2026-10-21 17:57:27'),
(59, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'test de fichier corrompu', 75, 'critical', NULL, NULL, '2026-10-21 17:57:34', '2026-10-21 17:57:34'),
(60, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', '(aucun objet)', 0, 'low', NULL, NULL, '2026-10-21 17:57:39', '2026-10-21 17:57:39'),
(61, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', '(aucun objet)', 0, 'low', NULL, NULL, '2026-10-21 17:57:41', '2026-10-21 17:57:41'),
(62, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'URGENT : Votre compte PayPal sera suspendu', 80, 'critical', NULL, NULL, '2026-10-21 17:57:45', '2026-10-21 17:57:45'),
(63, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'Urgence', 80, 'critical', NULL, NULL, '2026-10-21 17:57:55', '2026-10-21 17:57:55'),
(64, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'ACTION IMMÉDIATE REQUISE — Vérification de sécurité de votre compte', 75, 'critical', NULL, NULL, '2026-10-23 15:29:35', '2026-10-23 15:29:35'),
(65, 1, 'ahmadcamara01@gmail.com', 'Amadou Camara', 'URGENT : Vérification de votre compte', 85, 'critical', NULL, NULL, '2026-10-23 15:29:39', '2026-10-23 15:29:39'),
(66, 1, 'no-reply@t.learn.coursera.org', 'Université Numérique Cheikh Hamidou KANE', 'Donnez un nouvel élan à vos apprentissages', 0, 'low', NULL, NULL, '2026-10-23 15:30:21', '2026-10-23 15:30:21'),
(67, 1, 'hello@mail.chariow.com', 'Chariow', '[ACTION REQUISE] Connexion Canva perdue', 75, 'critical', NULL, NULL, '2026-10-23 15:30:30', '2026-10-23 15:30:30'),
(68, 1, 'jobalerts-noreply@linkedin.com', 'Alertes LinkedIn Jobs', 'Software Engineer (PHP) chez NFQ : jusqu’à 5,5 k € par mois', 2, 'low', NULL, NULL, '2026-10-25 07:50:14', '2026-10-25 07:50:14'),
(69, 1, 'googleplay-noreply@google.com', 'Google Play', 'Modifications apportées aux paramètres de validation des achats sur Google Play', 0, 'low', NULL, NULL, '2026-11-20 10:09:50', '2026-11-20 10:09:50'),
(70, 1, 'hello@duolingo.com', 'Duolingo', 'Vérifie ton e-mail', 75, 'critical', NULL, NULL, '2026-11-20 10:10:21', '2026-11-20 10:10:21'),
(99, 4, 'newsletter@mail.nativephp.com', 'NativePHP', 'Up to 50% off Bifrost, plus what\'s new in NativePHP', 10, 'low', NULL, NULL, '2026-11-26 10:57:06', '2026-11-26 10:57:06'),
(100, 4, 'hello@duolingo.com', 'duolingo', 'Hum. Intéressant.', 75, 'critical', NULL, NULL, '2026-11-26 19:30:15', '2026-11-26 19:30:15'),
(101, 4, 'newsletters-noreply@linkedin.com', 'w3schools.com via LinkedIn', 'Black Friday: Get full access at $299', 0, 'low', NULL, NULL, '2026-11-26 19:31:06', '2026-11-26 19:31:06'),
(102, 5, 'service@intl.paypal.com', 'service@intl.paypal.com', 'Rappel : nous avons suspendu certaines fonctionnalités de votre compte', 7, 'low', NULL, NULL, '2026-11-26 19:34:16', '2026-11-26 19:34:16'),
(103, 5, 'newsletters-noreply@linkedin.com', 'Searchability® via LinkedIn', 'Series 46 - Tech Jobs, Upcoming Tech Events & Exciting Internal News', 0, 'low', NULL, NULL, '2026-11-26 19:34:41', '2026-11-26 19:34:41'),
(104, 5, 'newsletters-noreply@linkedin.com', 'Searchability® via LinkedIn', 'Series 46 - Tech Jobs, Upcoming Tech Events & Exciting Internal News (Série 46 - Offres d\'emploi dans le secteur technologique, événements à venir et actualités internes passionnantes)', 0, 'low', NULL, NULL, '2026-11-26 19:34:43', '2026-11-26 19:34:43'),
(105, 5, 'notification@priority.instagram.com', 'Instagram', 'Découvrez ce que cheiikh_footstyle et 4 autres personnes ont partagé', 0, 'low', NULL, NULL, '2026-11-27 10:07:37', '2026-11-27 10:07:37'),
(106, 5, 'service@intl.paypal.com', 'service@intl.paypal.com', 'Rappel : nous avons suspendu certaines fonctionnalités de votre compte', 7, 'low', NULL, NULL, '2026-11-27 10:08:16', '2026-11-27 10:08:16'),
(107, 5, 'djamo@news.djamo.ci', 'Djamo Sénégal', 'Votre code de vérification de paiement', 75, 'critical', NULL, NULL, '2026-11-27 10:09:44', '2026-11-27 10:09:44'),
(108, 4, 'hello@mail.chariow.com', 'Chariow', '[ACTION REQUISE] Connexion Canva perdue', 75, 'critical', NULL, NULL, '2026-11-27 10:22:21', '2026-11-27 10:22:21'),
(109, 4, 'newsletter@mail.nativephp.com', 'NativePHP', 'As promised: 50% off Bifrost this weekend', 5, 'low', NULL, NULL, '2026-11-27 10:22:29', '2026-11-27 10:22:29'),
(110, 4, 'hello@chariow.com', 'Chariow', 'Nouvel épisode du Chariow Talks avec Sarah Adanon', 75, 'critical', NULL, NULL, '2026-11-27 10:22:33', '2026-11-27 10:22:33'),
(111, 4, 'jobalerts-noreply@linkedin.com', 'Alertes LinkedIn Jobs', 'CITECH recrute : Développeur PHP / Laravel / Prestashop – Marketplace Monétique (H/F)', 2, 'low', NULL, NULL, '2026-11-28 09:00:08', '2026-11-28 09:00:08'),
(112, 4, 'hello@mail.chariow.com', 'Chariow', 'Connexion Canva rétablie', 75, 'critical', NULL, NULL, '2026-11-28 09:45:24', '2026-11-28 09:45:24'),
(113, 4, 'PL@email.premierleague.com', 'Premier League', '30 fixtures in 10 days starts here', 0, 'low', NULL, NULL, '2026-11-28 10:00:02', '2026-11-28 10:00:02'),
(114, 4, 'hello@duolingo.com', 'duolingo', 'Tu savais qu\'il arriverait cet e-mail…', 75, 'critical', NULL, NULL, '2026-11-28 10:15:22', '2026-11-28 10:15:22'),
(115, 4, 'hello@duolingo.com', 'duolingo', 'Tu as vraiment progressé cette semaine !', 75, 'critical', NULL, NULL, '2026-11-30 09:48:57', '2026-11-30 09:48:57'),
(116, 4, 'antony@campus.formationsfootball.fr', 'Antony de Formations Football', '[MASTERCLASS] Fais de ta passion du football ton métier', 0, 'low', NULL, NULL, '2026-11-30 10:18:59', '2026-11-30 10:18:59'),
(117, 4, 'hello@duolingo.com', 'duolingo', 'Amadou‎, j\'ai dit quelque chose qu\'il fallait pas ?', 75, 'critical', NULL, NULL, '2026-11-30 10:19:10', '2026-11-30 10:19:10'),
(118, 4, 'hello@duolingo.com', 'duolingo', 'Tu as vraiment progressé cette semaine !', 75, 'critical', NULL, NULL, '2026-11-30 10:19:13', '2026-11-30 10:19:13'),
(119, 4, 'hello@duolingo.com', 'duolingo', 'Plus aucun Gel de série !', 75, 'critical', NULL, NULL, '2026-12-10 15:41:05', '2026-12-10 15:41:05'),
(120, 4, 'noreply@lws.fr', 'Lws', 'Vos identifiants de connexion à votre espace client', 75, 'critical', NULL, NULL, '2026-12-10 18:35:23', '2026-12-10 18:35:23'),
(121, 4, 'newsletters-noreply@linkedin.com', 'Emploi.Africa via LinkedIn', 'Les offres d\'emploi du vendredi 11 décembre 2026', 15, 'low', NULL, NULL, '2026-12-12 11:55:55', '2026-12-12 11:55:55'),
(122, 4, 'lysiane.moussialy@djamo.io', 'Rêve de Djamo', 'Re: dépôt non reçu', 0, 'low', NULL, NULL, '2026-12-12 11:56:13', '2026-12-12 11:56:13'),
(123, 4, 'noreply@lws.fr', 'Lws', 'Connexion réussie à votre espace client', 75, 'critical', NULL, NULL, '2026-12-12 11:56:23', '2026-12-12 11:56:23'),
(124, 4, 'payments-noreply@google.com', 'Google Payments', 'Chrome Web Store : Merci', 12, 'low', NULL, NULL, '2026-12-13 12:01:47', '2026-12-13 12:01:47'),
(125, 4, 'hello@duolingo.com', 'duolingo', 'Amadou‎, continue sur ta lancée !', 75, 'critical', NULL, NULL, '2026-12-13 12:04:31', '2026-12-13 12:04:31'),
(126, 4, 'hello@duolingo.com', 'duolingo', 'Hum. Intéressant.', 75, 'critical', NULL, NULL, '2026-12-13 12:04:48', '2026-12-13 12:04:48'),
(127, 4, 'hello@duolingo.com', 'duolingo', 'Hum. Intéressant.', 75, 'critical', NULL, NULL, '2026-12-13 12:07:45', '2026-12-13 12:07:45');

-- --------------------------------------------------------

--
-- Structure de la table `extension_auth_codes`
--

CREATE TABLE `extension_auth_codes` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `code_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NOT NULL,
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `extension_auth_codes`
--

INSERT INTO `extension_auth_codes` (`id`, `user_id`, `code_hash`, `expires_at`, `used_at`, `created_at`, `updated_at`) VALUES
(2, 1, '$2y$12$K8iivasiU4s4Njm4yogyHuzOPv5z5xns2UDBilhas1cRp5zQtlkje', '2026-11-28 09:13:39', '2026-11-28 09:11:55', '2026-11-28 09:11:39', '2026-11-28 09:11:55'),
(3, 4, '$2y$12$URU/oLNj8IkQdfRL53rcDObRsUx.P5RCDf.EX9GC5NS.OWP5eEPyK', '2026-11-28 09:45:53', '2026-11-28 09:44:30', '2026-11-28 09:43:53', '2026-11-28 09:44:30'),
(6, 5, '$2y$12$V1zyoEbvzsYdPzBOR4r.F.dqCNBuR1n.jBxDoNEPqdj2k8VD6JrxS', '2026-11-28 10:39:34', '2026-11-28 10:37:50', '2026-11-28 10:37:34', '2026-11-28 10:37:50'),
(9, 5, 'b86c9a76d54e12d1208d0fdd6ee2248a68b93bf75364ab92bf07f0c36b40698f', '2026-11-28 11:06:06', NULL, '2026-11-28 11:04:06', '2026-11-28 11:04:06'),
(10, 4, '9822332cc58ab317758d999fd297a4d9f02501de8cf2cbb7aad6f85261aaa9cd', '2026-11-30 09:48:55', '2026-11-30 09:48:20', '2026-11-30 09:46:55', '2026-11-30 09:48:20'),
(11, 4, '32d6aa1c2cc3516c727f068e011075c1e66c2c7c5715d64b6b27a39d9e195020', '2026-11-30 10:20:27', '2026-11-30 10:18:38', '2026-11-30 10:18:27', '2026-11-30 10:18:38'),
(12, 4, '26c9402da218c3c743466dd58952249ce127c63230d876da8c760dc40a5fd404', '2026-12-10 15:41:28', '2026-12-10 15:39:42', '2026-12-10 15:39:28', '2026-12-10 15:39:42'),
(13, 4, '8a70f5d38ca604ccdaecd365ed2a117ab5e6745b7c8f93dfc357f2fd4b2bcd06', '2026-12-12 11:10:58', '2026-12-12 11:09:26', '2026-12-12 11:08:58', '2026-12-12 11:09:26'),
(14, 4, '9969d8ac120126b371fd98b22848aa318f3503d6cef56f7971b84d6d913185a2', '2026-12-12 11:48:56', '2026-12-12 11:47:06', '2026-12-12 11:46:56', '2026-12-12 11:47:06');

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `invitations`
--

CREATE TABLE `invitations` (
  `id` bigint UNSIGNED NOT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NOT NULL,
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `invitations`
--

INSERT INTO `invitations` (`id`, `created_by`, `email`, `token_hash`, `expires_at`, `used_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'testeur@mailshield.local', '301c9b5a0172b9d39a63305e75a5cac3356e42cb84b54da7f71e3dda8e42823f', '2026-11-26 10:26:25', '2026-11-19 10:30:35', '2026-11-19 10:26:25', '2026-11-19 10:30:35'),
(2, 1, 'testeur3@mailshield.local', 'e6bbc44b9aff75d305843790c91600d2edf4be1f5edc5c02b61d1561fa351606', '2026-11-26 11:30:46', NULL, '2026-11-19 11:30:46', '2026-11-19 11:30:46'),
(3, 1, 'testeur2@mailshield.local', '3c66b6b30eeed802afa0fadad61ba66029c096b8c0fb2c46788ceab5629311ff', '2026-11-26 11:32:20', '2026-11-19 11:32:59', '2026-11-19 11:32:20', '2026-11-19 11:32:59');

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_30_181936_create_email_analyses_table', 1),
(5, '2026_09_30_181957_create_analysis_signals_table', 1),
(6, '2026_09_30_182006_create_subscriptions_table', 1),
(7, '2026_09_30_182016_create_usages_table', 1),
(8, '2026_09_30_185308_create_personal_access_tokens_table', 2),
(9, '2026_11_18_201208_add_role_and_is_active_to_users_table', 3),
(10, '2026_11_19_092643_create_invitations_table', 4),
(11, '2026_11_26_175713_add_payment_fields_to_subscriptions_table', 5),
(12, '2026_11_27_110530_create_extension_auth_codes_table', 6),
(13, '2026_11_29_084825_add_price_to_subscriptions_table', 7);

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(33, 'App\\Models\\User', 4, 'MailShield Extension', '0d8cf28ff8bf76edec7ef7b26717f5381a9b38e9b628098bd3a8e3015c0f4957', '[\"*\"]', '2026-12-13 12:12:54', NULL, '2026-12-12 11:47:06', '2026-12-13 12:12:54');

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0kTz03hhsCCC3c4mKmOvURGPvaiZ10BEvka7HzJt', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoicElja25zSG54Qm52d1huNDJxQnN4aDJ3NUd6Y2JYZ1NxSFdKTE5YWiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvZGFzaGJvYXJkIjtzOjU6InJvdXRlIjtzOjk6ImRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImEzMThkMzIyNDYyNWUzZWRhNGE3MzUzZTJiMzEyMDEzYzMzNzIxMjRhODM1OTk3NmE3OTc3OTQ4YTUwMTJiMTYiO30=', 1797162725),
('bJ5OdVZEHIAX8yIn2HyfB4LiiR1Om8iUSbJ7OBvn', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieHlwaEp1RHJocWoxNGRRaHNZOFU5Y1hJNnFobXVxTEg5QktsWTRycSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozNjoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2hpc3Rvcnk/cGFnZT0yIjt9czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9oaXN0b3J5P3BhZ2U9MiI7czo1OiJyb3V0ZSI7czo3OiJoaXN0b3J5Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1797162624),
('M8ZlibJvs2Ed3H2oz5tDOev3BVuzQkLrkkBkExV5', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiTE82MEgyYURnaHgzY3Ywcm9JaDNlN2EzaVNNWmVKYlhqQ1lCZDRzWSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9oaXN0b3J5P3BhZ2U9MiI7czo1OiJyb3V0ZSI7czo3OiJoaXN0b3J5Ijt9czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImEzMThkMzIyNDYyNWUzZWRhNGE3MzUzZTJiMzEyMDEzYzMzNzIxMjRhODM1OTk3NmE3OTc3OTQ4YTUwMTJiMTYiO30=', 1797076757);

-- --------------------------------------------------------

--
-- Structure de la table `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `plan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'free',
  `price` int UNSIGNED NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `payment_url` text COLLATE utf8mb4_unicode_ci,
  `payment_sent_at` timestamp NULL DEFAULT NULL,
  `payment_confirmed_at` timestamp NULL DEFAULT NULL,
  `admin_note` text COLLATE utf8mb4_unicode_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `user_id`, `plan`, `price`, `status`, `starts_at`, `ends_at`, `created_at`, `updated_at`, `payment_url`, `payment_sent_at`, `payment_confirmed_at`, `admin_note`) VALUES
(1, 4, 'free', 0, 'cancelled', '2026-11-26 10:37:45', NULL, '2026-11-26 10:37:45', '2026-11-26 18:59:35', NULL, NULL, NULL, NULL),
(2, 4, 'premium', 2000, 'active', '2026-11-26 18:59:35', '2026-12-26 19:40:29', '2026-11-26 17:45:18', '2026-11-26 18:59:35', 'https://lien-de-paiement.com', '2026-11-26 18:58:09', '2026-11-26 18:59:35', NULL),
(5, 5, 'premium', 2000, 'active', '2026-11-30 11:07:17', '2026-12-30 11:07:17', '2026-11-30 11:06:26', '2026-11-30 11:07:17', 'https://app.chariow.com/stores/store_fhsy7p1h7lsv/home', '2026-11-30 11:07:05', '2026-11-30 11:07:17', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `usages`
--

CREATE TABLE `usages` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int UNSIGNED NOT NULL DEFAULT '1',
  `date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'client',
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`, `is_active`) VALUES
(1, 'Amadou Camara', 'admin@mailshield.local', '2026-11-19 09:15:08', '$2y$12$iJrnp4olRkhzVV/eROe9He3Ei5Td7HLMv0HvGA933hIUziT9lui2C', NULL, '2026-09-30 18:47:34', '2026-11-19 10:56:14', 'admin', 1),
(4, 'Awa Camara', 'eva@mailshield.local', '2026-12-10 09:42:45', '$2y$12$BMm5BhKRJ2S3D2kDclXc6OWA0e9TtwBgIR5CW78qE6Ts8hTHVTqDa', NULL, '2026-11-26 10:37:45', '2026-11-26 10:37:45', 'client', 1),
(5, 'Ibou Seye', 'seye@mailshield.local', NULL, '$2y$12$EJoW1wAcDDeHv/SfJiLyoeVY3cXEJ9GHRqSEA3AbhEKkCi3A1kjky', NULL, '2026-11-26 19:25:27', '2026-11-30 09:24:22', 'client', 1);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `analysis_signals`
--
ALTER TABLE `analysis_signals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `analysis_signals_email_analysis_id_foreign` (`email_analysis_id`);

--
-- Index pour la table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Index pour la table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Index pour la table `email_analyses`
--
ALTER TABLE `email_analyses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email_analyses_user_id_foreign` (`user_id`);

--
-- Index pour la table `extension_auth_codes`
--
ALTER TABLE `extension_auth_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `extension_auth_codes_code_hash_unique` (`code_hash`),
  ADD KEY `extension_auth_codes_user_id_expires_at_index` (`user_id`,`expires_at`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `invitations`
--
ALTER TABLE `invitations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invitations_token_hash_unique` (`token_hash`),
  ADD KEY `invitations_created_by_foreign` (`created_by`),
  ADD KEY `invitations_email_index` (`email`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subscriptions_user_id_foreign` (`user_id`);

--
-- Index pour la table `usages`
--
ALTER TABLE `usages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usages_user_id_type_date_index` (`user_id`,`type`,`date`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `analysis_signals`
--
ALTER TABLE `analysis_signals`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=237;

--
-- AUTO_INCREMENT pour la table `email_analyses`
--
ALTER TABLE `email_analyses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT pour la table `extension_auth_codes`
--
ALTER TABLE `extension_auth_codes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `invitations`
--
ALTER TABLE `invitations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT pour la table `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `usages`
--
ALTER TABLE `usages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `analysis_signals`
--
ALTER TABLE `analysis_signals`
  ADD CONSTRAINT `analysis_signals_email_analysis_id_foreign` FOREIGN KEY (`email_analysis_id`) REFERENCES `email_analyses` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `email_analyses`
--
ALTER TABLE `email_analyses`
  ADD CONSTRAINT `email_analyses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `extension_auth_codes`
--
ALTER TABLE `extension_auth_codes`
  ADD CONSTRAINT `extension_auth_codes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `invitations`
--
ALTER TABLE `invitations`
  ADD CONSTRAINT `invitations_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `usages`
--
ALTER TABLE `usages`
  ADD CONSTRAINT `usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
