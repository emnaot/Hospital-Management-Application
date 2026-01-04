-- ============================================
-- Export de la base de données : mini_projet_emna_othmen
-- Auteur: Emna Othmen
-- Date: 2025-12-03
-- Système de Gestion Hospitalière - Patients
-- ============================================

-- Structure de la table `patients`
CREATE TABLE IF NOT EXISTS `patients` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `num_securite_sociale` varchar(15) NOT NULL,
  `caisse` varchar(100) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `etat_civile` varchar(50) NOT NULL,
  `date_naiss` date NOT NULL,
  `adresse` text NOT NULL,
  `tel` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `patients_num_securite_sociale_unique` (`num_securite_sociale`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Données de la table `patients`
INSERT INTO `patients` (`id`, `num_securite_sociale`, `caisse`, `nom`, `prenom`, `etat_civile`, `date_naiss`, `adresse`, `tel`, `created_at`, `updated_at`) VALUES
(1, '199123456789012', 'CPAM - Caisse Primaire d''Assurance Maladie', 'DUPONT', 'Jean', 'Marié(e)', '1991-05-15', '123 Rue de la Paix, 75001 Paris', '0612345678', '2025-12-03 11:00:00', '2025-12-03 11:00:00'),
(2, '2521245939539', 'CPAM - Caisse Primaire d''Assurance Maladie', 'LAPORTE', 'Hortense', 'Célibataire', '1978-07-12', '15 Rue Victor Hugo, 31000 Toulouse', '+33 7 63 13 34 27', '2025-12-03 10:55:00', '2025-12-03 10:55:00'),
(3, '2781279742579', 'MSA - Mutualité Sociale Agricole', 'ROUX', 'Antoine', 'Marié(e)', '1950-11-15', '8 Avenue de la République, 13000 Marseille', '0349537061', '2025-12-03 10:55:00', '2025-12-03 10:55:00'),
(4, '2711167405210', 'MGEN - Mutuelle Générale de l''Éducation Nationale', 'LEDOUX', 'Thierry', 'Divorcé(e)', '2002-12-09', '42 Boulevard Saint-Michel, 75005 Paris', '08 24 12 91 39', '2025-12-03 10:55:00', '2025-12-03 10:55:00'),
(5, '191131839545', 'CPAM - Caisse Primaire d''Assurance Maladie', 'TURPIN', 'Léon', 'Célibataire', '2013-07-04', '23 Rue de la Liberté, 69000 Lyon', '01 40 34 53 74', '2025-12-03 10:55:00', '2025-12-03 10:55:00'),
(6, '2661079670441', 'RSI - Régime Social des Indépendants', 'HOARAU', 'Thierry', 'Marié(e)', '1981-01-01', '67 Rue du Commerce, 33000 Bordeaux', '06 99 67 17 54', '2025-12-03 10:55:00', '2025-12-03 10:55:00'),
(7, '1921066205595', 'CPAM - Caisse Primaire d''Assurance Maladie', 'LEMONNIER', 'Thomas', 'Pacsé(e)', '1979-12-11', '91 Avenue Jean Jaurès, 59000 Lille', '08 93 80 55 77', '2025-12-03 10:55:00', '2025-12-03 10:55:00'),
(8, '277122320138', 'MAIF - Mutuelle Assurance Instituteur France', 'LAROCHE', 'Eugène', 'Veuf(ve)', '1965-12-02', '34 Place de la Comédie, 34000 Montpellier', '+33 (0)7 44 58 39 11', '2025-12-03 10:55:00', '2025-12-03 10:55:00'),
(9, '27613533994', 'CPAM - Caisse Primaire d''Assurance Maladie', 'WEBER', 'Océane', 'Marié(e)', '1973-06-29', '12 Rue Nationale, 44000 Nantes', '+33 5 44 83 51 46', '2025-12-03 10:55:00', '2025-12-03 10:55:00'),
(10, '257124917346', 'MSA - Mutualité Sociale Agricole', 'BRUNEAU', 'Honoré', 'Célibataire', '1990-06-03', '78 Avenue de la Gare, 67000 Strasbourg', '+33 9 36 57 38 76', '2025-12-03 10:55:00', '2025-12-03 10:55:00');

-- Structure de la table `users`
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Structure de la table `cache`
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Structure de la table `cache_locks`
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Structure de la table `jobs`
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Structure de la table `job_batches`
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Structure de la table `failed_jobs`
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Fin de l'export
-- ============================================

