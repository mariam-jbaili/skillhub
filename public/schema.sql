CREATE DATABASE IF NOT EXISTS skillhub_db;
USE skillhub_db;
CREATE DATABASE IF NOT EXISTS skillhub_db;

USE skillhub_db;

CREATE TABLE IF NOT EXISTS formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    intitule VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    categorie VARCHAR(100) NOT NULL,
    formateur VARCHAR(100) NOT NULL,
    niveau ENUM('Debutant', 'Intermediaire', 'Avance') NOT NULL,
    duree INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    date_debut DATE NOT NULL,
    nombre_places INT NOT NULL,
    image_url VARCHAR(255),
    statut ENUM('Disponible', 'Complet', 'Annulé') NOT NULL DEFAULT 'Disponible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

