CREATE DATABASE IF NOT EXISTS ATC_services DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ATC_services;

CREATE TABLE IF NOT EXISTS vehicule (
  id_vehicule INT AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(50) NOT NULL,
  nb_places TINYINT NOT NULL,
  tarif_base_km DECIMAL(8,2) NOT NULL,
  tarif_base_heure DECIMAL(8,2) NOT NULL
);

INSERT INTO vehicule(type, nb_places, tarif_base_km, tarif_base_heure) VALUES
('Berline', 4, 1.20, 25.00),
('Van', 7, 1.80, 35.00),
('SUV', 5, 1.50, 30.00)
ON DUPLICATE KEY UPDATE type=VALUES(type);

CREATE TABLE IF NOT EXISTS reservation (
  id_reservation INT AUTO_INCREMENT PRIMARY KEY,
  id_vehicule INT NOT NULL,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  telephone VARCHAR(30) NOT NULL,
  date_prise DATETIME NOT NULL,
  lieu_depart VARCHAR(255) NOT NULL,
  lieu_arrivee VARCHAR(255) NOT NULL,
  nb_passagers TINYINT NOT NULL,
  commentaire TEXT,
  statut ENUM('en_attente','confirme','annule') NOT NULL DEFAULT 'en_attente',
  CONSTRAINT fk_res_veh FOREIGN KEY (id_vehicule) REFERENCES vehicule(id_vehicule)
);
