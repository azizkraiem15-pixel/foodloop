CREATE DATABASE IF NOT EXISTS foodloop CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE foodloop;

CREATE TABLE IF NOT EXISTS restaurant (
  id_restaurant INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  adresse VARCHAR(255) NOT NULL,
  telephone VARCHAR(20) NOT NULL,
  type VARCHAR(50) NOT NULL,
  statut VARCHAR(30) NOT NULL DEFAULT 'actif'
);

CREATE TABLE IF NOT EXISTS association (
  id_association INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  responsable VARCHAR(100) NOT NULL,
  adresse VARCHAR(255) NOT NULL,
  email VARCHAR(100) NOT NULL,
  telephone VARCHAR(20) NOT NULL
);

CREATE TABLE IF NOT EXISTS don (
  id_don INT AUTO_INCREMENT PRIMARY KEY,
  description TEXT NOT NULL,
  date_don DATE NOT NULL,
  quantite INT NOT NULL,
  id_restaurant INT NOT NULL,
  id_association INT NOT NULL,
  FOREIGN KEY (id_restaurant) REFERENCES restaurant(id_restaurant) ON DELETE CASCADE,
  FOREIGN KEY (id_association) REFERENCES association(id_association) ON DELETE CASCADE
);

INSERT INTO restaurant (nom, adresse, telephone, type, statut) VALUES
('Le Bon Goût', '12 Avenue Habib Bourguiba, Monastir', '73123456', 'Restaurant', 'actif'),
('Boulangerie Salma', '5 Rue de la Corniche, Monastir', '73654321', 'Boulangerie', 'actif');
INSERT INTO association (nom, responsable, adresse, email, telephone) VALUES
('Espoir Solidaire', 'Ahmed Ben Ali', '8 Rue de la Paix, Sousse', 'contact@espoir.tn', '73111222');
INSERT INTO don (description, date_don, quantite, id_restaurant, id_association) VALUES
('Plats cuisinés non vendus', '2026-12-01', 20, 1, 1),
('Pain et viennoiseries', '2026-12-03', 40, 2, 1);
