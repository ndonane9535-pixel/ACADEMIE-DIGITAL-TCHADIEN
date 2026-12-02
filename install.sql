CREATE DATABASE IF NOT EXISTS academie CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE academie;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY,nom VARCHAR(120) NOT NULL,email VARCHAR(160) NOT NULL UNIQUE,tel VARCHAR(30),pass VARCHAR(255) NOT NULL,role ENUM('eleve','admin') DEFAULT 'eleve',created TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE courses(id INT AUTO_INCREMENT PRIMARY KEY,titre VARCHAR(160) NOT NULL,prix INT NOT NULL DEFAULT 0,actif TINYINT DEFAULT 1);
CREATE TABLE inscriptions(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,course_id INT NOT NULL,statut ENUM('en_attente','actif','refuse','termine') DEFAULT 'en_attente',operateur VARCHAR(20),tel_paiement VARCHAR(30),ref_paiement VARCHAR(60) UNIQUE,montant INT,created TIMESTAMP DEFAULT CURRENT_TIMESTAMP,UNIQUE(user_id,course_id),FOREIGN KEY(user_id) REFERENCES users(id),FOREIGN KEY(course_id) REFERENCES courses(id));
CREATE TABLE certificats(id INT AUTO_INCREMENT PRIMARY KEY,inscription_id INT NOT NULL UNIQUE,code VARCHAR(20) NOT NULL UNIQUE,delivre DATE NOT NULL,FOREIGN KEY(inscription_id) REFERENCES inscriptions(id));
INSERT INTO courses(titre,prix) VALUES('Marketing Digital',15000),('Stratégie Web',15000),('E-commerce',15000),('Entrepreneuriat',15000);
