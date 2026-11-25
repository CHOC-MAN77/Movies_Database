-- --------------------------------------------------------
-- Hôte:                         127.0.0.1
-- Version du serveur:           10.11.16-MariaDB - MariaDB Server
-- SE du serveur:                Win64
-- HeidiSQL Version:             12.21.0.7344
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Listage de la structure de la base pour imdb_co
CREATE DATABASE IF NOT EXISTS `imdb_co` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `imdb_co`;

-- Listage de la structure de table imdb_co. achats
CREATE TABLE IF NOT EXISTS `achats` (
  `id_achat` int(11) NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int(11) NOT NULL,
  `id_film` int(11) NOT NULL,
  `prix` decimal(6,2) NOT NULL,
  `achete_le` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_achat`),
  KEY `id_utilisateur` (`id_utilisateur`),
  KEY `id_film` (`id_film`),
  CONSTRAINT `achats_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE,
  CONSTRAINT `achats_ibfk_2` FOREIGN KEY (`id_film`) REFERENCES `films` (`id_film`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Listage des données de la table imdb_co.achats : ~0 rows (environ)

-- Listage de la structure de table imdb_co. acteurs
CREATE TABLE IF NOT EXISTS `acteurs` (
  `id_acteur` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  PRIMARY KEY (`id_acteur`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Listage des données de la table imdb_co.acteurs : ~81 rows (environ)
INSERT INTO `acteurs` (`id_acteur`, `nom`) VALUES
	(1, 'Christian Bale'),
	(2, 'Heath Ledger'),
	(3, 'Aaron Eckhart'),
	(4, 'Leonardo DiCaprio'),
	(5, 'Joseph Gordon-Levitt'),
	(6, 'Elliot Page'),
	(7, 'Michael Caine'),
	(8, 'Liam Neeson'),
	(9, 'Tom Hardy'),
	(10, 'Charlize Theron'),
	(11, 'Nicholas Hoult'),
	(12, 'Keanu Reeves'),
	(13, 'Michael Nyqvist'),
	(14, 'Alfie Allen'),
	(15, 'Robert Downey Jr.'),
	(16, 'Chris Evans'),
	(17, 'Scarlett Johansson'),
	(18, 'Russell Crowe'),
	(19, 'Joaquin Phoenix'),
	(20, 'Connie Nielsen'),
	(21, 'Uma Thurman'),
	(22, 'Lucy Liu'),
	(23, 'Vivica A. Fox'),
	(24, 'Laurence Fishburne'),
	(25, 'Carrie-Anne Moss'),
	(26, 'Arnold Schwarzenegger'),
	(27, 'Linda Hamilton'),
	(28, 'Edward Furlong'),
	(29, 'Tim Robbins'),
	(30, 'Morgan Freeman'),
	(31, 'Bob Gunton'),
	(32, 'Tom Hanks'),
	(33, 'Michael Clarke Duncan'),
	(34, 'David Morse'),
	(35, 'Robin Wright'),
	(36, 'Gary Sinise'),
	(37, 'Kate Winslet'),
	(38, 'Billy Zane'),
	(39, 'John Travolta'),
	(40, 'Samuel L. Jackson'),
	(41, 'Jamie Foxx'),
	(42, 'Christoph Waltz'),
	(43, 'Matthew McConaughey'),
	(44, 'Anne Hathaway'),
	(45, 'Jessica Chastain'),
	(46, 'Brad Pitt'),
	(47, 'Edward Norton'),
	(48, 'Helena Bonham Carter'),
	(49, 'Kevin Spacey'),
	(50, 'Annette Bening'),
	(51, 'Thora Birch'),
	(52, 'Denzel Washington'),
	(53, 'Angela Bassett'),
	(54, 'Delroy Lindo'),
	(55, 'Timothée Chalamet'),
	(56, 'Zendaya'),
	(57, 'Rebecca Ferguson'),
	(58, 'Sam Worthington'),
	(59, 'Zoe Saldaña'),
	(60, 'Sigourney Weaver'),
	(61, 'Michelle Yeoh'),
	(62, 'Ke Huy Quan'),
	(63, 'Jamie Lee Curtis'),
	(64, 'Daniel Kaluuya'),
	(65, 'Keke Palmer'),
	(66, 'Steven Yeun'),
	(67, 'Chris Pratt'),
	(68, 'Dave Bautista'),
	(69, 'John David Washington'),
	(70, 'Madeleine Yuna Voyles'),
	(71, 'Gemma Chan'),
	(72, 'Ryunosuke Kamiki'),
	(73, 'Minami Hamabe'),
	(74, 'Yuki Yamada'),
	(75, 'Cailee Spaeny'),
	(76, 'David Jonsson'),
	(77, 'Archie Renaux'),
	(78, 'Robert Pattinson'),
	(79, 'Naomi Ackie'),
	(80, 'David Corenswet'),
	(81, 'Rachel Brosnahan');

-- Listage de la structure de table imdb_co. categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id_categorie` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  PRIMARY KEY (`id_categorie`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Listage des données de la table imdb_co.categories : ~3 rows (environ)
INSERT INTO `categories` (`id_categorie`, `nom`) VALUES
	(1, 'Action'),
	(2, 'Drame'),
	(3, 'Science-fiction');

-- Listage de la structure de table imdb_co. films
CREATE TABLE IF NOT EXISTS `films` (
  `id_film` int(11) NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) NOT NULL,
  `id_realisateur` int(11) NOT NULL,
  `id_categorie` int(11) NOT NULL,
  `prix` decimal(6,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `lien_imdb` varchar(255) DEFAULT NULL,
  `cree_le` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_film`),
  KEY `id_realisateur` (`id_realisateur`),
  KEY `id_categorie` (`id_categorie`),
  CONSTRAINT `films_ibfk_1` FOREIGN KEY (`id_realisateur`) REFERENCES `realisateurs` (`id_realisateur`),
  CONSTRAINT `films_ibfk_2` FOREIGN KEY (`id_categorie`) REFERENCES `categories` (`id_categorie`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Listage des données de la table imdb_co.films : ~30 rows (environ)
INSERT INTO `films` (`id_film`, `titre`, `id_realisateur`, `id_categorie`, `prix`, `image`, `lien_imdb`, `cree_le`) VALUES
	(1, 'The Dark Knight', 1, 1, 11.99, 'the-dark-knight.jpg', 'https://www.imdb.com/title/tt0468569/', '2026-11-25 11:17:06'),
	(2, 'Inception', 1, 1, 9.99, 'inception.jpg', 'https://www.imdb.com/title/tt1375666/', '2026-11-25 11:17:06'),
	(3, 'Batman Begins', 1, 1, 8.99, 'batman-begins.jpg', 'https://www.imdb.com/title/tt0372784/', '2026-11-25 11:17:06'),
	(4, 'Mad Max: Fury Road', 2, 1, 9.99, 'mad-max-fury-road.jpg', 'https://www.imdb.com/title/tt1392190/', '2026-11-25 11:17:06'),
	(5, 'John Wick', 3, 1, 7.99, 'john-wick.jpg', 'https://www.imdb.com/title/tt2911666/', '2026-11-25 11:17:06'),
	(6, 'The Avengers', 4, 1, 10.99, 'the-avengers.jpg', 'https://www.imdb.com/title/tt0848228/', '2026-11-25 11:17:06'),
	(7, 'Gladiator', 5, 1, 8.99, 'gladiator.jpg', 'https://www.imdb.com/title/tt0172495/', '2026-11-25 11:17:06'),
	(8, 'Kill Bill: Vol. 1', 6, 1, 8.99, 'kill-bill-vol-1.jpg', 'https://www.imdb.com/title/tt0266697/', '2026-11-25 11:17:06'),
	(9, 'The Matrix', 7, 1, 7.99, 'the-matrix.jpg', 'https://www.imdb.com/title/tt0133093/', '2026-11-25 11:17:06'),
	(10, 'Terminator 2: Judgment Day', 8, 1, 6.99, 'terminator-2.jpg', 'https://www.imdb.com/title/tt0103064/', '2026-11-25 11:17:06'),
	(11, 'The Shawshank Redemption', 9, 2, 8.99, 'the-shawshank-redemption.jpg', 'https://www.imdb.com/title/tt0111161/', '2026-11-25 11:17:06'),
	(12, 'The Green Mile', 9, 2, 8.99, 'the-green-mile.jpg', 'https://www.imdb.com/title/tt0120689/', '2026-11-25 11:17:06'),
	(13, 'Forrest Gump', 10, 2, 7.99, 'forrest-gump.jpg', 'https://www.imdb.com/title/tt0109830/', '2026-11-25 11:17:06'),
	(14, 'Titanic', 8, 2, 9.99, 'titanic.jpg', 'https://www.imdb.com/title/tt0120338/', '2026-11-25 11:17:06'),
	(15, 'Pulp Fiction', 6, 2, 8.99, 'pulp-fiction.jpg', 'https://www.imdb.com/title/tt0110912/', '2026-11-25 11:17:06'),
	(16, 'Django Unchained', 6, 2, 9.99, 'django-unchained.jpg', 'https://www.imdb.com/title/tt1853728/', '2026-11-25 11:17:06'),
	(17, 'Interstellar', 1, 2, 10.99, 'interstellar.jpg', 'https://www.imdb.com/title/tt0816692/', '2026-11-25 11:17:06'),
	(18, 'Fight Club', 11, 2, 7.99, 'fight-club.jpg', 'https://www.imdb.com/title/tt0137523/', '2026-11-25 11:17:06'),
	(19, 'American Beauty', 12, 2, 6.99, 'american-beauty.jpg', 'https://www.imdb.com/title/tt0169547/', '2026-11-25 11:17:06'),
	(20, 'Malcolm X', 13, 2, 7.99, 'malcolm-x.jpg', 'https://www.imdb.com/title/tt0104797/', '2026-11-25 11:17:06'),
	(21, 'Dune: Part Two', 14, 3, 12.99, 'dune-part-two.jpg', 'https://www.imdb.com/title/tt15239678/', '2026-11-25 11:17:06'),
	(22, 'Avatar: The Way of Water', 8, 3, 11.99, 'avatar-the-way-of-water.jpg', 'https://www.imdb.com/title/tt1630029/', '2026-11-25 11:17:06'),
	(23, 'Everything Everywhere All at Once', 15, 3, 10.99, 'everything-everywhere-all-at-once.jpg', 'https://www.imdb.com/title/tt6710474/', '2026-11-25 11:17:06'),
	(24, 'Nope', 16, 3, 9.99, 'nope.jpg', 'https://www.imdb.com/title/tt10954984/', '2026-11-25 11:17:06'),
	(25, 'Guardians of the Galaxy Vol. 3', 17, 3, 11.99, 'guardians-of-the-galaxy-vol-3.jpg', 'https://www.imdb.com/title/tt6791350/', '2026-11-25 11:17:06'),
	(26, 'The Creator', 18, 3, 9.99, 'the-creator.jpg', 'https://www.imdb.com/title/tt11858890/', '2026-11-25 11:17:06'),
	(27, 'Godzilla Minus One', 19, 3, 10.99, 'godzilla-minus-one.jpg', 'https://www.imdb.com/title/tt23289160/', '2026-11-25 11:17:06'),
	(28, 'Alien: Romulus', 20, 3, 11.99, 'alien-romulus.jpg', 'https://www.imdb.com/title/tt18412256/', '2026-11-25 11:17:06'),
	(29, 'Mickey 17', 21, 3, 12.99, 'mickey-17.jpg', 'https://www.imdb.com/title/tt12299608/', '2026-11-25 11:17:06'),
	(30, 'Superman', 17, 3, 12.99, 'superman.jpg', 'https://www.imdb.com/title/tt5950044/', '2026-11-25 11:17:06');

-- Listage de la structure de table imdb_co. films_acteurs
CREATE TABLE IF NOT EXISTS `films_acteurs` (
  `id_film` int(11) NOT NULL,
  `id_acteur` int(11) NOT NULL,
  PRIMARY KEY (`id_film`,`id_acteur`),
  KEY `id_acteur` (`id_acteur`),
  CONSTRAINT `films_acteurs_ibfk_1` FOREIGN KEY (`id_film`) REFERENCES `films` (`id_film`) ON DELETE CASCADE,
  CONSTRAINT `films_acteurs_ibfk_2` FOREIGN KEY (`id_acteur`) REFERENCES `acteurs` (`id_acteur`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Listage des données de la table imdb_co.films_acteurs : ~90 rows (environ)
INSERT INTO `films_acteurs` (`id_film`, `id_acteur`) VALUES
	(1, 1),
	(1, 2),
	(1, 3),
	(2, 4),
	(2, 5),
	(2, 6),
	(3, 1),
	(3, 7),
	(3, 8),
	(4, 9),
	(4, 10),
	(4, 11),
	(5, 12),
	(5, 13),
	(5, 14),
	(6, 15),
	(6, 16),
	(6, 17),
	(7, 18),
	(7, 19),
	(7, 20),
	(8, 21),
	(8, 22),
	(8, 23),
	(9, 12),
	(9, 24),
	(9, 25),
	(10, 26),
	(10, 27),
	(10, 28),
	(11, 29),
	(11, 30),
	(11, 31),
	(12, 32),
	(12, 33),
	(12, 34),
	(13, 32),
	(13, 35),
	(13, 36),
	(14, 4),
	(14, 37),
	(14, 38),
	(15, 21),
	(15, 39),
	(15, 40),
	(16, 4),
	(16, 41),
	(16, 42),
	(17, 43),
	(17, 44),
	(17, 45),
	(18, 46),
	(18, 47),
	(18, 48),
	(19, 49),
	(19, 50),
	(19, 51),
	(20, 52),
	(20, 53),
	(20, 54),
	(21, 55),
	(21, 56),
	(21, 57),
	(22, 58),
	(22, 59),
	(22, 60),
	(23, 61),
	(23, 62),
	(23, 63),
	(24, 64),
	(24, 65),
	(24, 66),
	(25, 59),
	(25, 67),
	(25, 68),
	(26, 69),
	(26, 70),
	(26, 71),
	(27, 72),
	(27, 73),
	(27, 74),
	(28, 75),
	(28, 76),
	(28, 77),
	(29, 66),
	(29, 78),
	(29, 79),
	(30, 11),
	(30, 80),
	(30, 81);

-- Listage de la structure de table imdb_co. panier
CREATE TABLE IF NOT EXISTS `panier` (
  `id_utilisateur` int(11) NOT NULL,
  `id_film` int(11) NOT NULL,
  `ajoute_le` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_utilisateur`,`id_film`),
  KEY `id_film` (`id_film`),
  CONSTRAINT `panier_ibfk_1` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE,
  CONSTRAINT `panier_ibfk_2` FOREIGN KEY (`id_film`) REFERENCES `films` (`id_film`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Listage des données de la table imdb_co.panier : ~0 rows (environ)

-- Listage de la structure de table imdb_co. realisateurs
CREATE TABLE IF NOT EXISTS `realisateurs` (
  `id_realisateur` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  PRIMARY KEY (`id_realisateur`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Listage des données de la table imdb_co.realisateurs : ~21 rows (environ)
INSERT INTO `realisateurs` (`id_realisateur`, `nom`) VALUES
	(1, 'Christopher Nolan'),
	(2, 'George Miller'),
	(3, 'Chad Stahelski'),
	(4, 'Joss Whedon'),
	(5, 'Ridley Scott'),
	(6, 'Quentin Tarantino'),
	(7, 'Lana & Lilly Wachowski'),
	(8, 'James Cameron'),
	(9, 'Frank Darabont'),
	(10, 'Robert Zemeckis'),
	(11, 'David Fincher'),
	(12, 'Sam Mendes'),
	(13, 'Spike Lee'),
	(14, 'Denis Villeneuve'),
	(15, 'Daniel Kwan & Daniel Scheinert'),
	(16, 'Jordan Peele'),
	(17, 'James Gunn'),
	(18, 'Gareth Edwards'),
	(19, 'Takashi Yamazaki'),
	(20, 'Fede Álvarez'),
	(21, 'Bong Joon Ho');

-- Listage de la structure de table imdb_co. utilisateurs
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id_utilisateur` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe_hash` varchar(255) NOT NULL,
  `cree_le` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
