-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Hôte : sql200.infinityfree.com
-- Généré le :  lun. 17 août 2026 à 05:55
-- Version du serveur :  11.4.12-MariaDB
-- Version de PHP :  7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `if0_42501741_parcattraction`
--

-- --------------------------------------------------------

--
-- Structure de la table `attraction`
--

CREATE TABLE `attraction` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `type` varchar(50) NOT NULL,
  `age_min` int(11) NOT NULL DEFAULT 0,
  `places_dispo` int(11) NOT NULL DEFAULT 0,
  `statut` varchar(20) NOT NULL DEFAULT 'ouverte',
  `image` varchar(255) DEFAULT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `jetons_requis` int(11) NOT NULL DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `attraction`
--

INSERT INTO `attraction` (`id`, `nom`, `description`, `type`, `age_min`, `places_dispo`, `statut`, `image`, `date_creation`, `jetons_requis`) VALUES
(1, 'Montagne Russe Infernale', 'Une attraction à sensations fortes avec des loopings vertigineux et  incroyable.', 'Sensations fortes', 11, 20, 'Fermé', 'montagne_russe.jpg', '2026-07-26 04:24:16', 3),
(4, 'xxx', 'interessant', '', 0, 0, 'ouverte', 'uploads/attractions/attraction_6a67a94e73e375.06643103.jpeg', '2026-07-27 11:54:06', 3),
(3, 'Carrousel Enchanté', 'Un manège magique pour toute la famille.', 'Famille', 0, 30, 'actif', 'carrousel.jpg', '2026-07-26 04:24:16', 1),
(5, 'www', 'attrayant', '', 0, 0, 'ouverte', 'uploads/attractions/attraction_6a67a9bd7b0a14.19908255.jpeg', '2026-07-27 11:55:57', 2);

-- --------------------------------------------------------

--
-- Structure de la table `avis`
--

CREATE TABLE `avis` (
  `id` int(11) NOT NULL,
  `note` tinyint(4) NOT NULL,
  `message` text DEFAULT NULL,
  `statut_moderation` varchar(20) NOT NULL DEFAULT 'en_attente',
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `utilisateur_id` int(11) NOT NULL,
  `attraction_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `avis`
--

INSERT INTO `avis` (`id`, `note`, `message`, `statut_moderation`, `date_creation`, `utilisateur_id`, `attraction_id`) VALUES
(1, 4, 'tres bien wshh', 'valide', '2026-07-28 04:34:08', 3, 3);

-- --------------------------------------------------------

--
-- Structure de la table `communaute`
--

CREATE TABLE `communaute` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `createur_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `communaute`
--

INSERT INTO `communaute` (`id`, `nom`, `description`, `date_creation`, `createur_id`) VALUES
(1, 'Fans de sensations fortes', 'Ici, sont reunis les fans des attractions sui donnent des sensations fortes', '2026-08-04 04:15:21', 3);

-- --------------------------------------------------------

--
-- Structure de la table `communaute_membre`
--

CREATE TABLE `communaute_membre` (
  `id` int(11) NOT NULL,
  `date_adhesion` datetime NOT NULL DEFAULT current_timestamp(),
  `communaute_id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `communaute_membre`
--

INSERT INTO `communaute_membre` (`id`, `date_adhesion`, `communaute_id`, `utilisateur_id`) VALUES
(1, '2026-08-04 04:15:21', 1, 3),
(2, '2026-08-05 02:39:20', 1, 1),
(3, '2026-08-05 12:26:48', 1, 5),
(4, '2026-08-10 11:50:47', 1, 6);

-- --------------------------------------------------------

--
-- Structure de la table `communaute_message`
--

CREATE TABLE `communaute_message` (
  `id` int(11) NOT NULL,
  `message` text NOT NULL,
  `date_envoi` datetime DEFAULT current_timestamp(),
  `communaute_id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `communaute_message`
--

INSERT INTO `communaute_message` (`id`, `message`, `date_envoi`, `communaute_id`, `utilisateur_id`) VALUES
(1, 'Bonjourrrr', '2026-08-05 12:10:38', 1, 3);

-- --------------------------------------------------------

--
-- Structure de la table `communaute_sortie`
--

CREATE TABLE `communaute_sortie` (
  `id` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `date_sortie` date NOT NULL,
  `nb_places_max` int(11) NOT NULL,
  `communaute_id` int(11) NOT NULL,
  `attraction_id` int(11) DEFAULT NULL,
  `description` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `communaute_sortie_inscrit`
--

CREATE TABLE `communaute_sortie_inscrit` (
  `id` int(11) NOT NULL,
  `date_inscription` datetime NOT NULL DEFAULT current_timestamp(),
  `sortie_id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `communaute_vote`
--

CREATE TABLE `communaute_vote` (
  `id` int(11) NOT NULL,
  `actiivte_proposee` varchar(150) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `date_creation` datetime DEFAULT current_timestamp(),
  `communaute_id` int(11) NOT NULL,
  `utilisateur_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `communaute_vote_choix`
--

CREATE TABLE `communaute_vote_choix` (
  `id` int(11) NOT NULL,
  `vote_id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `communaute_vote_option`
--

CREATE TABLE `communaute_vote_option` (
  `id` int(11) NOT NULL,
  `vote_id` int(11) NOT NULL,
  `choix` varchar(150) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `communaute_vote_participation`
--

CREATE TABLE `communaute_vote_participation` (
  `id` int(11) NOT NULL,
  `vote_id` int(11) NOT NULL,
  `option_id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `concours`
--

CREATE TABLE `concours` (
  `id` int(11) NOT NULL,
  `titre` varchar(150) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'en_cours'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `concours`
--

INSERT INTO `concours` (`id`, `titre`, `date_debut`, `date_fin`, `statut`) VALUES
(1, 'La plus belle photo du carroussel enchanté', '2026-08-04', '2026-08-04', 'termine'),
(2, 'La plus belle photo du carroussel enchanté', '2026-08-05', '2026-08-08', 'termine'),
(3, 'La plus belle photo a l\'entrée du parc', '2026-08-17', '2026-08-21', 'en_cours');

-- --------------------------------------------------------

--
-- Structure de la table `concours_photo`
--

CREATE TABLE `concours_photo` (
  `id` int(11) NOT NULL,
  `url_image` varchar(255) NOT NULL,
  `nb_votes` int(11) NOT NULL DEFAULT 0,
  `gagnant` tinyint(1) NOT NULL DEFAULT 0,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `concours_id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `concours_photo`
--

INSERT INTO `concours_photo` (`id`, `url_image`, `nb_votes`, `gagnant`, `date_creation`, `concours_id`, `utilisateur_id`) VALUES
(1, '6a72856a67e8e.jpeg', 1, 0, '2026-08-04 17:35:54', 1, 3),
(3, '6a82cca49bf38.jpeg', 0, 1, '2026-08-17 01:56:04', 3, 3);

-- --------------------------------------------------------

--
-- Structure de la table `concours_vote`
--

CREATE TABLE `concours_vote` (
  `id` int(11) NOT NULL,
  `concours_photo_id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `date_vote` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `concours_vote`
--

INSERT INTO `concours_vote` (`id`, `concours_photo_id`, `utilisateur_id`, `date_vote`) VALUES
(1, 1, 3, '2026-08-04 17:36:01'),
(2, 2, 5, '2026-08-05 12:38:46');

-- --------------------------------------------------------

--
-- Structure de la table `forum_message`
--

CREATE TABLE `forum_message` (
  `id` int(11) NOT NULL,
  `contenu` text NOT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `sujet_id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `forum_sujet`
--

CREATE TABLE `forum_sujet` (
  `id` int(11) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `contenu` text NOT NULL,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `utilisateur_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `forum_sujet`
--

INSERT INTO `forum_sujet` (`id`, `titre`, `contenu`, `date_creation`, `utilisateur_id`) VALUES
(1, 'Quelle est votre attraction préférée ?', 'Echangeons sur nos attractions préférées', '2026-07-30 13:24:36', 3);

-- --------------------------------------------------------

--
-- Structure de la table `historique_mail`
--

CREATE TABLE `historique_mail` (
  `id` int(11) NOT NULL,
  `destinataire` varchar(150) DEFAULT NULL,
  `objet` varchar(255) DEFAULT NULL,
  `contenu` text DEFAULT NULL,
  `date_envoi` datetime DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `lot`
--

CREATE TABLE `lot` (
  `id` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `nb_tickets` int(11) NOT NULL,
  `prix` decimal(8,2) NOT NULL,
  `promo_active` tinyint(1) NOT NULL DEFAULT 0,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `newsletter_abonne`
--

CREATE TABLE `newsletter_abonne` (
  `id` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `date_inscription` datetime NOT NULL DEFAULT current_timestamp(),
  `utilisateur_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `offre`
--

CREATE TABLE `offre` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `type` enum('gratuite','reduction') NOT NULL,
  `quantite_achetee` int(11) NOT NULL,
  `quantite_offerte` int(11) DEFAULT 0,
  `pourcentage_reduction` int(11) DEFAULT 0,
  `statut` enum('active','inactive') DEFAULT 'active',
  `date_creation` datetime DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `offre`
--

INSERT INTO `offre` (`id`, `nom`, `type`, `quantite_achetee`, `quantite_offerte`, `pourcentage_reduction`, `statut`, `date_creation`) VALUES
(2, 'Promo d\'été', 'reduction', 2, 0, 10, 'active', '2026-08-05 12:40:02');

-- --------------------------------------------------------

--
-- Structure de la table `participant`
--

CREATE TABLE `participant` (
  `id` int(11) NOT NULL,
  `age` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `plage_horaire`
--

CREATE TABLE `plage_horaire` (
  `id` int(11) NOT NULL,
  `jour_semaine` varchar(20) NOT NULL,
  `heure_debut` time NOT NULL,
  `heure_fin` time NOT NULL,
  `capacite_max` int(11) NOT NULL,
  `places_restantes` int(11) NOT NULL,
  `attraction_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `plage_horaire`
--

INSERT INTO `plage_horaire` (`id`, `jour_semaine`, `heure_debut`, `heure_fin`, `capacite_max`, `places_restantes`, `attraction_id`) VALUES
(6, 'lundi', '17:40:00', '19:40:00', 10, 10, 1),
(5, 'lundi', '15:30:00', '17:30:00', 5, 5, 1),
(4, 'samedi', '16:00:00', '17:00:00', 40, 35, 3);

-- --------------------------------------------------------

--
-- Structure de la table `reservation`
--

CREATE TABLE `reservation` (
  `id` int(11) NOT NULL,
  `date_reservation` date NOT NULL,
  `statut` varchar(20) NOT NULL DEFAULT 'confirmee',
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `utilisateur_id` int(11) NOT NULL,
  `attraction_id` int(11) NOT NULL,
  `plage_id` int(11) NOT NULL,
  `nombre_personnes` int(11) DEFAULT NULL,
  `signature` varchar(255) DEFAULT NULL,
  `signature_confirmee` tinyint(1) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `reservation`
--

INSERT INTO `reservation` (`id`, `date_reservation`, `statut`, `date_creation`, `utilisateur_id`, `attraction_id`, `plage_id`, `nombre_personnes`, `signature`, `signature_confirmee`) VALUES
(1, '2026-07-27', 'confirmee', '2026-07-26 13:58:10', 3, 3, 1, 1, NULL, 0),
(2, '2026-08-03', 'confirmee', '2026-07-27 13:14:21', 3, 3, 1, 1, NULL, 0),
(3, '2026-08-08', 'confirmee', '2026-08-05 12:48:03', 3, 3, 4, 2, NULL, 0),
(4, '2026-08-08', 'confirmee', '2026-08-05 13:00:12', 3, 3, 4, 3, 'signature_4.png', 1);

-- --------------------------------------------------------

--
-- Structure de la table `ticket`
--

CREATE TABLE `ticket` (
  `id` int(11) NOT NULL,
  `CODE` varchar(50) NOT NULL,
  `utilise` tinyint(1) NOT NULL DEFAULT 0,
  `date_achat` datetime NOT NULL DEFAULT current_timestamp(),
  `utilisateur_id` int(11) NOT NULL,
  `lot_id` int(11) DEFAULT NULL,
  `attraction_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Structure de la table `transaction_jeton`
--

CREATE TABLE `transaction_jeton` (
  `id` int(11) NOT NULL,
  `utilisateur_id` int(11) NOT NULL,
  `gestionnaire_id` int(11) NOT NULL,
  `nombre` int(11) NOT NULL,
  `type` varchar(20) NOT NULL,
  `date_creation` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `transaction_jeton`
--

INSERT INTO `transaction_jeton` (`id`, `utilisateur_id`, `gestionnaire_id`, `nombre`, `type`, `date_creation`) VALUES
(1, 3, 4, 2, 'ajout', '2026-07-26 20:55:25'),
(2, 3, 4, 2, 'suppression', '2026-07-26 20:56:21');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `mdp_hash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'client',
  `email_verifie` tinyint(1) NOT NULL DEFAULT 0,
  `token_verif` varchar(255) DEFAULT NULL,
  `jetons` int(11) NOT NULL DEFAULT 0,
  `date_creation` datetime NOT NULL DEFAULT current_timestamp(),
  `mobile` varchar(255) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `derniere_activite` datetime DEFAULT NULL,
  `statut` enum('actif','bloque') DEFAULT 'actif',
  `raison_blocage` text DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `nom`, `prenom`, `email`, `mdp_hash`, `role`, `email_verifie`, `token_verif`, `jetons`, `date_creation`, `mobile`, `token`, `derniere_activite`, `statut`, `raison_blocage`) VALUES
(1, 'Admin', 'WonderLand', 'parcattraction0@gmail.com', '$2y$10$KBcugIBOu21byuw8JZmF2OeUNFvsOS2HOU6H7bKslCmv.bYHua.ou', 'admin', 1, NULL, 10, '2026-07-26 04:24:16', '0622532269', NULL, NULL, 'actif', NULL),
(3, 'MATCHOU', 'Meredithhe', 'sheilamatch14@gmail.com', '$2y$10$WjHKrEIQGDOzHDYAGEus0OGamV9dRRiwS/.5n/PwHWJIpu3fdKNui', 'client', 1, NULL, 13, '2026-07-26 10:42:50', '0622532269', NULL, NULL, 'actif', NULL),
(4, 'Gestionnaire ', 'Rayan', 'xxxwest43@gmail.com', '$2y$10$.OMxLuf8JayQMO0ty..IYOgXlS9IMc2RMW3mddSZIZVlEYk1YZ9uq', 'gestionnaire', 1, NULL, 0, '2026-07-26 13:35:19', '0622532269', NULL, NULL, 'actif', NULL),
(5, 'match', 'sheila', 'meredithmatchou7@gmail.com', '$2y$10$oo1YPRaM.H0Y3FnZueC8kOuBMYQieUVcCG2sdaxEh8.B6qdHxYzEq', 'client', 1, NULL, 0, '2026-08-05 12:15:14', '0622532269', NULL, NULL, 'actif', NULL),
(6, 'Fantcho Djidieu', 'Koriane Megane', 'meganefantcho@gmail.com', '$2y$10$I/2J2f/WNeBMNPRGa7BVAeBrUfScRJ96tHo8czw1S2gK95BG6PYuK', 'client', 1, NULL, 0, '2026-08-10 11:49:18', '0759399819', NULL, NULL, 'actif', NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `attraction`
--
ALTER TABLE `attraction`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `avis`
--
ALTER TABLE `avis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `attraction_id` (`attraction_id`);

--
-- Index pour la table `communaute`
--
ALTER TABLE `communaute`
  ADD PRIMARY KEY (`id`),
  ADD KEY `createur_id` (`createur_id`);

--
-- Index pour la table `communaute_membre`
--
ALTER TABLE `communaute_membre`
  ADD PRIMARY KEY (`id`),
  ADD KEY `communaute_id` (`communaute_id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `communaute_message`
--
ALTER TABLE `communaute_message`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `communaute_sortie`
--
ALTER TABLE `communaute_sortie`
  ADD PRIMARY KEY (`id`),
  ADD KEY `communaute_id` (`communaute_id`),
  ADD KEY `attraction_id` (`attraction_id`);

--
-- Index pour la table `communaute_sortie_inscrit`
--
ALTER TABLE `communaute_sortie_inscrit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sortie_id` (`sortie_id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `communaute_vote`
--
ALTER TABLE `communaute_vote`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `communaute_vote_choix`
--
ALTER TABLE `communaute_vote_choix`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vote_id` (`vote_id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `communaute_vote_option`
--
ALTER TABLE `communaute_vote_option`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `communaute_vote_participation`
--
ALTER TABLE `communaute_vote_participation`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `concours`
--
ALTER TABLE `concours`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `concours_photo`
--
ALTER TABLE `concours_photo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `concours_id` (`concours_id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `concours_vote`
--
ALTER TABLE `concours_vote`
  ADD PRIMARY KEY (`id`),
  ADD KEY `concours_photo_id` (`concours_photo_id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `forum_message`
--
ALTER TABLE `forum_message`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sujet_id` (`sujet_id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `forum_sujet`
--
ALTER TABLE `forum_sujet`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `historique_mail`
--
ALTER TABLE `historique_mail`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `lot`
--
ALTER TABLE `lot`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `newsletter_abonne`
--
ALTER TABLE `newsletter_abonne`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`);

--
-- Index pour la table `offre`
--
ALTER TABLE `offre`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `participant`
--
ALTER TABLE `participant`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservation_id` (`reservation_id`);

--
-- Index pour la table `plage_horaire`
--
ALTER TABLE `plage_horaire`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attraction_id` (`attraction_id`);

--
-- Index pour la table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `attraction_id` (`attraction_id`),
  ADD KEY `plage_id` (`plage_id`);

--
-- Index pour la table `ticket`
--
ALTER TABLE `ticket`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `lot_id` (`lot_id`),
  ADD KEY `attraction_id` (`attraction_id`);

--
-- Index pour la table `transaction_jeton`
--
ALTER TABLE `transaction_jeton`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilisateur_id` (`utilisateur_id`),
  ADD KEY `gestionnaire_id` (`gestionnaire_id`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `attraction`
--
ALTER TABLE `attraction`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `avis`
--
ALTER TABLE `avis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `communaute`
--
ALTER TABLE `communaute`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `communaute_membre`
--
ALTER TABLE `communaute_membre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `communaute_message`
--
ALTER TABLE `communaute_message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `communaute_sortie`
--
ALTER TABLE `communaute_sortie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `communaute_sortie_inscrit`
--
ALTER TABLE `communaute_sortie_inscrit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `communaute_vote`
--
ALTER TABLE `communaute_vote`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `communaute_vote_choix`
--
ALTER TABLE `communaute_vote_choix`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `communaute_vote_option`
--
ALTER TABLE `communaute_vote_option`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `communaute_vote_participation`
--
ALTER TABLE `communaute_vote_participation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `concours`
--
ALTER TABLE `concours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `concours_photo`
--
ALTER TABLE `concours_photo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `concours_vote`
--
ALTER TABLE `concours_vote`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `forum_message`
--
ALTER TABLE `forum_message`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `forum_sujet`
--
ALTER TABLE `forum_sujet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `historique_mail`
--
ALTER TABLE `historique_mail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `lot`
--
ALTER TABLE `lot`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `newsletter_abonne`
--
ALTER TABLE `newsletter_abonne`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `offre`
--
ALTER TABLE `offre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `participant`
--
ALTER TABLE `participant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `plage_horaire`
--
ALTER TABLE `plage_horaire`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `ticket`
--
ALTER TABLE `ticket`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `transaction_jeton`
--
ALTER TABLE `transaction_jeton`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
