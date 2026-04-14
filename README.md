-- Création de la base de données
CREATE DATABASE IF NOT EXISTS anars_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE anars_db;

-- 1. Table des utilisateurs (pour l'inscription et la connexion)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(100) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    num_pension VARCHAR(50) NOT NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    -- Statut : en_attente (par défaut), valide (accès autorisé), rejete
    status ENUM('en_attente', 'valide', 'rejete') DEFAULT 'en_attente',
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Table des actualités (pour dynamiser la page actualite.html)
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    image_url VARCHAR(255),
    date_publication TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Table des événements (pour la page calendrier.html)
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    date_evenement DATE NOT NULL,
    lieu VARCHAR(255),
    categorie ENUM('Réunion', 'Loisir', 'Autre') DEFAULT 'Réunion'
) ENGINE=InnoDB;

-- 4. Table des documents (pour la page document.html)
CREATE TABLE IF NOT EXISTS documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    fichier_path VARCHAR(255) NOT NULL,
    categorie VARCHAR(100),
    date_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insertion d'un exemple d'utilisateur en attente pour tester votre admin_dashboard
INSERT INTO users (prenom, nom, num_pension, telephone, email, password, status) 
VALUES ('Moussa', 'Ndiaye', 'IPRES-8872', '+221 77 123 45 67', 'moussa@email.sn', '$2y$10$xyz...', 'en_attente');
