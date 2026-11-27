-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 04 juil. 2026 à 23:46
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `projet_chu`
--

-- --------------------------------------------------------

--
-- Structure de la table `medecins`
--

CREATE TABLE `medecins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `specialite` varchar(100) DEFAULT NULL,
  `nom_utilisateur` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL,
  `prenom` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `medecins`
--

INSERT INTO `medecins` (`id`, `nom`, `specialite`, `nom_utilisateur`, `password`, `prenom`) VALUES
(1, 'Hamidi', 'Cardiologie', 'Dr.Hamidi', 'CHU1234', 'Amine'),
(2, 'Morabit', 'Diabétologie', 'Dr.Morabit', 'CHU1234', 'Anas'),
(3, ' Bensaid', 'Radiologie', 'Dr.Bensaid', 'CHU1234\r\n', 'Mohamed'),
(4, 'Fassi', 'Pédiatrie', 'Dr.Fassi', 'CHU1234', 'Hind'),
(5, 'Mehdi', 'Oncologie', 'Dr.Mehdi', 'CHU1234', 'Yahya'),
(6, 'Tazi', 'Cardiologie', 'Dr.Tazi', 'CHU1234', 'Yassine'),
(7, 'Alami', 'Pédiatrie', 'Dr.alami', 'CHU1234', 'Nadia'),
(8, 'Bennani', 'Radiologie', 'Dr.bennani', 'CHU1234', 'Mehdi'),
(9, 'Kadiri', 'Oncologie', 'Dr.kadiri', 'CHU1234', 'Salma');

-- --------------------------------------------------------

--
-- Structure de la table `observations`
--

CREATE TABLE `observations` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `contenu` text DEFAULT NULL,
  `date_observation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `patients`
--

CREATE TABLE `patients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `date_naissance` date NOT NULL,
  `sexe` char(1) DEFAULT NULL CHECK (`sexe` in ('M','F')),
  `numero_dossier` varchar(50) NOT NULL,
  `groupe_sanguin` varchar(5) NOT NULL,
  `allergies` text NOT NULL,
  `antecedent` text NOT NULL,
  `medecin_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `patients`
--

INSERT INTO `patients` (`id`, `nom`, `prenom`, `date_naissance`, `sexe`, `numero_dossier`, `groupe_sanguin`, `allergies`, `antecedent`, `medecin_id`) VALUES
(1, 'El Alaoui', 'Youssef', '1980-04-12', 'M', 'CHU-2026-001', 'O+', 'Aucun', 'Hypertension', 1),
(2, 'Bennani', 'Fatima', '1992-09-25', 'F', 'CHU-2026-002', 'B+', 'Aucun', 'Asthme', 2),
(3, 'Alaoui', 'Karim', '1975-06-10', 'M', 'CHU-2026-003', 'AB+', 'Latex', 'Aucun', 1),
(4, 'Idrissi', 'Salma', '1990-11-02', 'F', 'CHU-2026-004', 'B+', 'Aucun', 'Hypertension', 3),
(5, 'Haddad', 'Omar', '1982-01-15', 'M', 'CHU-2026-005', 'O+', 'Aucun', 'Hypertension', 4),
(6, 'Tazi', 'Nadia', '1995-03-20', 'F', 'CHU-2026-006', 'AB+', 'Aucun', 'Aucun', 5),
(7, 'Amrani', 'Yassine', '1968-08-30', 'M', 'CHU-2026-007', 'AB-', 'Latex', 'Aucun', 3),
(8, 'Lahlou', 'Amine', '1990-03-12', 'M', 'CHU-2026-012', 'A+', 'Aucune', 'Aucun', 1),
(9, 'Bakkali', 'Sofia', '1988-11-05', 'F', 'CHU-2026-013', 'O+', 'Pénicilline', 'Asthme', 2),
(10, 'Chraibi', 'Omar', '1975-08-22', 'M', 'CHU-2026-014', 'B-', 'Aucune', 'Diabète', 3),
(11, 'Fassi', 'Zineb', '1995-02-14', 'F', 'CHU-2026-015', 'AB+', 'Pollens', 'Aucun', 1),
(12, 'Mansouri', 'Youssef', '1982-06-30', 'M', 'CHU-2026-016', 'A-', 'Aucune', 'Hypertension', 2),
(13, 'Alaoui', 'Lamia', '1992-09-10', 'F', 'CHU-2026-017', 'O-', 'Aucune', 'Aucun', 3),
(14, 'Jebli', 'Khalid', '1978-12-05', 'M', 'CHU-2026-018', 'B+', 'Ibuprofène', 'Gastrite', 1),
(15, 'Radi', 'Meryem', '1985-04-25', 'F', 'CHU-2026-019', 'A+', 'Aucune', 'Aucun', 2),
(16, 'El Ouazzani', 'Hicham', '1980-01-15', 'M', 'CHU-2026-020', 'AB-', 'Aucune', 'Cholestérol', 3),
(17, 'Mouhib', 'Najat', '1993-07-08', 'F', 'CHU-2026-021', 'O+', 'Aucune', 'Aucun', 1),
(18, 'Saidi', 'Yassine', '1972-10-30', 'M', 'CHU-2026-022', 'A+', 'Latex', 'Arthrose', 2),
(19, 'Benjelloun', 'Salma', '1996-03-12', 'F', 'CHU-2026-023', 'B+', 'Aucune', 'Aucun', 3),
(20, 'Tazi', 'Reda', '1989-11-20', 'M', 'CHU-2026-024', 'O-', 'Aucune', 'Migraines', 1),
(21, 'Kabbaj', 'Dounia', '1984-05-18', 'F', 'CHU-2026-025', 'A-', 'Poussière', 'Aucun', 2),
(22, 'Dahbi', 'Ahmed', '1976-09-02', 'M', 'CHU-2026-026', 'AB+', 'Aucune', 'Diabète', 3),
(23, 'Moussaoui', 'Karim', '1991-04-12', 'M', 'CHU-2026-027', 'O+', 'Aucune', 'Aucun', 1),
(24, 'Bennis', 'Hanae', '1987-08-30', 'F', 'CHU-2026-028', 'A+', 'Pollen', 'Allergies saisonnières', 2),
(25, 'Ouazzani', 'Youssef', '1979-12-05', 'M', 'CHU-2026-029', 'B+', 'Aucune', 'Cholestérol', 3),
(26, 'Tahiri', 'Imane', '1994-01-20', 'F', 'CHU-2026-030', 'AB-', 'Arachides', 'Asthme', 1),
(27, 'El Amri', 'Driss', '1983-06-15', 'M', 'CHU-2026-031', 'O-', 'Aucune', 'Aucun', 2);

-- --------------------------------------------------------

--
-- Structure de la table `rendez_vous`
--

CREATE TABLE `rendez_vous` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `medecin_id` bigint(20) UNSIGNED NOT NULL,
  `date_rdv` date NOT NULL,
  `heure_rdv` time NOT NULL,
  `motif` text DEFAULT NULL,
  `statut` enum('En attente','Confirmé','Annulé') DEFAULT 'En attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `rendez_vous`
--

INSERT INTO `rendez_vous` (`id`, `patient_id`, `medecin_id`, `date_rdv`, `heure_rdv`, `motif`, `statut`) VALUES
(1, 1, 1, '2026-07-05', '09:00:00', 'Consultation', 'Confirmé'),
(2, 2, 2, '2026-07-05', '10:30:00', 'Contrôle', 'En attente'),
(3, 3, 3, '2026-07-06', '11:00:00', 'Radiologie', 'Confirmé'),
(4, 4, 4, '2026-07-06', '14:00:00', 'Pédiatrie', 'En attente'),
(5, 5, 5, '2026-07-07', '15:00:00', 'Cardiologie', 'Confirmé');

-- --------------------------------------------------------

--
-- Structure de la table `suivi_medical`
--

CREATE TABLE `suivi_medical` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `observation` text NOT NULL,
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `medecins`
--
ALTER TABLE `medecins`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `observations`
--
ALTER TABLE `observations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `numero_dossier` (`numero_dossier`);

--
-- Index pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `medecin_id` (`medecin_id`);

--
-- Index pour la table `suivi_medical`
--
ALTER TABLE `suivi_medical`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `medecins`
--
ALTER TABLE `medecins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `observations`
--
ALTER TABLE `observations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `suivi_medical`
--
ALTER TABLE `suivi_medical`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `rendez_vous`
--
ALTER TABLE `rendez_vous`
  ADD CONSTRAINT `rendez_vous_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `rendez_vous_ibfk_2` FOREIGN KEY (`medecin_id`) REFERENCES `medecins` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
