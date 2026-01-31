-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost
-- Généré le : ven. 09 mai 2025 à 11:38
-- Version du serveur : 8.0.42
-- Version de PHP : 8.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `site_rh`
--

-- --------------------------------------------------------

--
-- Structure de la table `augmentation`
--

CREATE TABLE `augmentation` (
  `id` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `statut` enum('En attente','Acceptée','Refusée') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'En attente',
  `motif` text COLLATE utf8mb4_general_ci,
  `nom` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `telephone` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `augmentation`
--

INSERT INTO `augmentation` (`id`, `id_utilisateur`, `montant`, `statut`, `motif`, `nom`, `email`, `telephone`, `date_creation`) VALUES
(2, 16, 99999999.99, 'En attente', 'Parce que mdr', NULL, NULL, NULL, '2025-05-02 16:32:45'),
(3, 16, 40000.00, 'En attente', 'Meilleur Employé, Futur Patron', NULL, NULL, NULL, '2025-05-02 16:32:45'),
(4, 16, 34567.00, 'En attente', 'AZER', NULL, NULL, NULL, '2025-05-02 23:36:25'),
(5, 16, 123444.00, 'En attente', 'Je veux', NULL, NULL, NULL, '2025-05-03 15:40:36'),
(6, 16, 4.00, 'En attente', 'DFSG', 'amin a', NULL, NULL, '2025-05-08 21:20:45'),
(7, 16, 123545.00, 'En attente', 'Parce que', 'amin a', NULL, NULL, '2025-05-08 21:21:06');

-- --------------------------------------------------------

--
-- Structure de la table `conge`
--

CREATE TABLE `conge` (
  `id` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `statut` enum('En attente','Validé','Refusé') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'En attente',
  `motif` text COLLATE utf8mb4_general_ci,
  `nom` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `telephone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type_conge` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `conge`
--

INSERT INTO `conge` (`id`, `id_utilisateur`, `date_debut`, `date_fin`, `statut`, `motif`, `nom`, `email`, `telephone`, `type_conge`) VALUES
(3, 16, '2024-01-10', '2025-05-01', 'En attente', 'LL', NULL, NULL, NULL, NULL),
(4, 16, '2023-11-23', '2025-06-14', 'En attente', 'Kllo', NULL, NULL, NULL, NULL),
(5, 16, '2025-04-29', '2025-05-11', 'En attente', 'Yeye', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `demandes`
--

CREATE TABLE `demandes` (
  `id` int NOT NULL,
  `id_utilisateur` int NOT NULL,
  `type_demande` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `montant` decimal(10,2) DEFAULT NULL,
  `statut` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `motif` text COLLATE utf8mb4_general_ci,
  `date_creation` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `type_conge` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `demandes`
--

INSERT INTO `demandes` (`id`, `id_utilisateur`, `type_demande`, `date_debut`, `date_fin`, `montant`, `statut`, `motif`, `date_creation`, `type_conge`) VALUES
(1, 16, 'augmentation', NULL, NULL, NULL, 'Refusée', NULL, '2025-05-02 12:26:02', NULL),
(2, 16, 'conge', NULL, NULL, NULL, 'Rejetée', NULL, '2025-05-02 12:26:11', NULL),
(3, 16, 'augmentation', NULL, NULL, NULL, 'Refusée', NULL, '2025-05-02 12:26:29', NULL),
(4, 16, 'conge', '2024-11-07', '2025-08-17', NULL, 'Rejetée', 'Jui', '2025-05-03 11:51:36', NULL),
(5, 16, 'conge', '2025-05-29', '2025-05-31', NULL, 'Rejetée', 'DC', '2025-05-08 19:17:07', 'Sans solde'),
(6, 16, 'augmentation', NULL, NULL, 13456789.00, 'Refusée', 'PA', '2025-05-08 19:25:48', NULL),
(7, 16, 'conge', '2025-05-15', '2025-05-16', NULL, 'Rejetée', 'Angine', '2025-05-08 19:45:43', 'Maladie'),
(8, 16, 'conge', '2025-05-30', '2025-08-12', NULL, 'Rejetée', 'En vacances avec mes enfants', '2025-05-09 06:18:30', 'Sans solde'),
(9, 16, 'conge', '2025-05-16', '2025-05-23', NULL, 'Approuvée', 'Herpes', '2025-05-09 07:41:28', 'Maladie'),
(10, 16, 'augmentation', NULL, NULL, 100000.00, 'Refusée', 'Parce que c\'est la famille\r\n', '2025-05-09 07:41:55', NULL),
(11, 16, 'augmentation', NULL, NULL, 100000.00, 'Approuvée', 'Parce que c\'est la famille\r\n', '2025-05-09 07:42:22', NULL),
(12, 22, 'conge', '2026-03-20', '2026-04-20', NULL, 'Rejetée', 'Je vais accouché', '2025-05-09 09:06:08', 'Maternité/Paternité'),
(13, 22, 'augmentation', NULL, NULL, 10000.00, 'Approuvée', 'Car il faut voir plus loin', '2025-05-09 09:06:40', NULL),
(14, 22, 'conge', '2025-05-14', '2025-05-29', NULL, 'Approuvée', 'Madame Erine a une angine.', '2025-05-09 11:16:26', 'Maladie'),
(15, 22, 'conge', '2025-05-15', '2025-05-30', NULL, 'Rejetée', 'fd', '2025-05-09 11:26:10', 'Sans solde'),
(16, 22, 'augmentation', NULL, NULL, 1000.00, 'refusée', 'Bien travaillé ce mois-ci.', '2025-05-09 11:31:49', NULL),
(17, 22, 'conge', '2025-05-23', '2025-06-01', NULL, 'Approuvée', 'Traitement personnel', '2025-05-09 11:33:31', 'Congé payé');

-- --------------------------------------------------------

--
-- Structure de la table `notification`
--

CREATE TABLE `notification` (
  `id` int NOT NULL,
  `id_utilisateur` int DEFAULT NULL,
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `lu` tinyint(1) DEFAULT '0',
  `date_creation` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `notification`
--

INSERT INTO `notification` (`id`, `id_utilisateur`, `message`, `lu`, `date_creation`) VALUES
(1, NULL, 'Nouvelle demande de congé de l\'utilisateur ID 16.', 0, '2025-05-09 09:41:28'),
(2, NULL, 'Nouvelle demande de congé de l\'utilisateur ID 16.', 0, '2025-05-09 09:41:55'),
(3, NULL, 'Nouvelle demande de congé de l\'utilisateur ID 22.', 0, '2025-05-09 11:06:08'),
(4, NULL, 'Nouvelle demande de congé de l\'utilisateur ID 22.', 0, '2025-05-09 13:16:26'),
(5, NULL, 'Nouvelle demande de congé de l\'utilisateur ID 22.', 0, '2025-05-09 13:26:10'),
(6, NULL, 'Nouvelle demande de congé de l\'utilisateur ID 22.', 0, '2025-05-09 13:33:31');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('RH','employe') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'employe',
  `date_naissance` date NOT NULL,
  `telephone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `statut` enum('actif','suspendu') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'actif',
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `nom`, `email`, `mot_de_passe`, `role`, `date_naissance`, `telephone`, `statut`, `image`) VALUES
(16, 'amin a', 'm@f.fr', '$2y$10$3q.N/iO0c5JeXYFABm2Ut.0sgm.6eGJrR.hkKEhax8cKRWn9mzl4y', 'employe', '2003-06-26', '0123456678', 'actif', NULL),
(21, 'pipoudou', 'pipoudou@pipou.fr', '$2y$10$JzVLwB3xSPXGYqSilPr8aetYomfqImFEJLOW.wRvzIIxfaGrcLLSe', 'RH', '2006-04-01', '0606060606', 'actif', './uploads/entreprise_1613207802.jpg'),
(22, 'Erine', 'erine@gmail.com', '$2y$10$vqFNpA4qrQT6vYGjtDyDfOLBIat721CXF36C/Xk/IemnnAQxzsSjC', 'employe', '2006-11-20', '0766443756', 'actif', NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `augmentation`
--
ALTER TABLE `augmentation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `conge`
--
ALTER TABLE `conge`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `notification`
--
ALTER TABLE `notification`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_utilisateur` (`id_utilisateur`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `augmentation`
--
ALTER TABLE `augmentation`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `conge`
--
ALTER TABLE `conge`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `demandes`
--
ALTER TABLE `demandes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `notification`
--
ALTER TABLE `notification`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `augmentation`
--
ALTER TABLE `augmentation`
  ADD CONSTRAINT `augmentation_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `conge`
--
ALTER TABLE `conge`
  ADD CONSTRAINT `conge_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `demandes`
--
ALTER TABLE `demandes`
  ADD CONSTRAINT `demandes_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id`);

--
-- Contraintes pour la table `notification`
--
ALTER TABLE `notification`
  ADD CONSTRAINT `notification_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateur` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
