-- BASE DE DONNÉES COMPLÈTE
-- Projet : Système de Gestion Logistique

CREATE DATABASE IF NOT EXISTS gestion_logistique;
USE gestion_logistique;

-- 2️⃣ Gestion des rôles et utilisateurs
CREATE TABLE IF NOT EXISTS roles (
    id_role INT AUTO_INCREMENT PRIMARY KEY,
    nom_role VARCHAR(50) NOT NULL
);

INSERT IGNORE INTO roles (id_role, nom_role) VALUES (1, 'ADMIN'), (2, 'EMPLOYE');

CREATE TABLE IF NOT EXISTS utilisateurs (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    prenom VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    mot_de_passe VARCHAR(255),
    id_role INT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_role) REFERENCES roles(id_role)
);

-- 3️⃣ Entreprises & Fournisseurs
CREATE TABLE IF NOT EXISTS entreprises (
    id_entreprise INT AUTO_INCREMENT PRIMARY KEY,
    nom_entreprise VARCHAR(150),
    adresse TEXT,
    telephone VARCHAR(20),
    email VARCHAR(150)
);

CREATE TABLE IF NOT EXISTS fournisseurs (
    id_fournisseur INT AUTO_INCREMENT PRIMARY KEY,
    nom_fournisseur VARCHAR(150),
    pays VARCHAR(100),
    adresse TEXT,
    telephone VARCHAR(20),
    email VARCHAR(150)
);

-- 4️⃣ Commandes
CREATE TABLE IF NOT EXISTS commandes (
    id_commande INT AUTO_INCREMENT PRIMARY KEY,
    type_commande ENUM('RECEPTION','LIVRAISON'),
    portee ENUM('NATIONAL','INTERNATIONAL'),
    date_commande DATE,
    statut_commande VARCHAR(50),
    id_entreprise INT,
    id_fournisseur INT,
    FOREIGN KEY (id_entreprise) REFERENCES entreprises(id_entreprise),
    FOREIGN KEY (id_fournisseur) REFERENCES fournisseurs(id_fournisseur)
);

-- 5️⃣ Réception
CREATE TABLE IF NOT EXISTS receptions (
    id_reception INT AUTO_INCREMENT PRIMARY KEY,
    id_commande INT,
    date_reception DATE,
    statut_reception VARCHAR(50),
    incoterm VARCHAR(50),
    titre_importation VARCHAR(100),
    FOREIGN KEY (id_commande) REFERENCES commandes(id_commande)
);

-- 6️⃣ Livraison
CREATE TABLE IF NOT EXISTS livraisons (
    id_livraison INT AUTO_INCREMENT PRIMARY KEY,
    id_commande INT,
    date_livraison DATE,
    destination VARCHAR(150),
    statut_livraison VARCHAR(50),
    FOREIGN KEY (id_commande) REFERENCES commandes(id_commande)
);

-- 7️⃣ Documents Logistiques
CREATE TABLE IF NOT EXISTS factures (
    id_facture INT AUTO_INCREMENT PRIMARY KEY,
    numero_facture VARCHAR(100),
    date_facture DATE,
    montant DECIMAL(10,2),
    id_commande INT,
    FOREIGN KEY (id_commande) REFERENCES commandes(id_commande)
);

CREATE TABLE IF NOT EXISTS bons_commande (
    id_bc INT AUTO_INCREMENT PRIMARY KEY,
    numero_bc VARCHAR(100),
    date_bc DATE,
    id_commande INT,
    FOREIGN KEY (id_commande) REFERENCES commandes(id_commande)
);

CREATE TABLE IF NOT EXISTS bons_livraison (
    id_bl INT AUTO_INCREMENT PRIMARY KEY,
    numero_bl VARCHAR(100),
    date_bl DATE,
    id_commande INT,
    FOREIGN KEY (id_commande) REFERENCES commandes(id_commande)
);

-- 8️⃣ Ressources Logistiques (Véhicules)
CREATE TABLE IF NOT EXISTS ressources (
    id_ressource INT AUTO_INCREMENT PRIMARY KEY,
    type_ressource ENUM('CAMION','VOITURE'),
    immatriculation VARCHAR(50),
    statut ENUM('DISPONIBLE','EN_COURS','EN_RETOUR')
);

CREATE TABLE IF NOT EXISTS affectation_ressource (
    id_affectation INT AUTO_INCREMENT PRIMARY KEY,
    id_ressource INT,
    id_livraison INT,
    date_affectation DATE,
    FOREIGN KEY (id_ressource) REFERENCES ressources(id_ressource),
    FOREIGN KEY (id_livraison) REFERENCES livraisons(id_livraison)
);

-- 9️⃣ Entrepôts & Hubs Logistiques
CREATE TABLE IF NOT EXISTS entrepots (
    id_entrepot INT AUTO_INCREMENT PRIMARY KEY,
    nom_entrepot VARCHAR(150),
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8)
);

CREATE TABLE IF NOT EXISTS hubs_logistiques (
    id_hub INT AUTO_INCREMENT PRIMARY KEY,
    nom_hub VARCHAR(150),
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8)
);

-- 🔟 Suivi Géographique des Livraisons
CREATE TABLE IF NOT EXISTS suivi_livraison (
    id_suivi INT AUTO_INCREMENT PRIMARY KEY,
    id_livraison INT,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    date_maj TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_livraison) REFERENCES livraisons(id_livraison)
);

-- 11 - INSERTION DE DONNÉES DE TEST
-- Insert Sample Data for Map
INSERT INTO entrepots (nom_entrepot, latitude, longitude) VALUES 
('Entrepôt Casablanca - Zenata', 33.6000, -7.5000),
('Entrepôt Tanger - Port', 35.7800, -5.8100),
('Dépôt Marrakech', 31.6300, -7.9800);

INSERT INTO hubs_logistiques (nom_hub, latitude, longitude) VALUES 
('Hub Central Casablanca', 33.5800, -7.6000),
('Hub Logistique Rabat', 34.0200, -6.8400);

-- Simulated Tracking for existing deliveries
-- Assuming delivery IDs 1 and 2 exist from previous inserts
INSERT INTO suivi_livraison (id_livraison, latitude, longitude, date_maj) VALUES 
(1, 33.9716, -6.8498, NOW()),
(2, 32.3333, -9.2333, NOW());

INSERT IGNORE INTO roles (id_role, nom_role) VALUES (1, 'ADMIN'), (2, 'EMPLOYE');

-- Utilisateurs (admin123 / emp123)
INSERT IGNORE INTO utilisateurs (nom, prenom, email, mot_de_passe, id_role) VALUES 
('Admin', 'LogiTrack', 'admin@logitrack.com', '$2y$10$94oaiPX9e5awwYXkqYe4aOzhk1.DhdeCuUIyr6oAxRdm/jzlrlRAi', 1),
('Employee', 'LogiTrack', 'emp@logitrack.com', '$2y$10$ujLMPrW9VYEHzRv3sstCOe86aAk7Bal8etVmIgdpynnwMgQjEqSC2', 2);

-- Entreprises et Fournisseurs
INSERT IGNORE INTO entreprises (nom_entreprise, adresse, telephone, email) VALUES 
('Hub Casablanca', 'Zone Industrielle, CFC', '0522001122', 'contact@hubcasa.ma'),
('Rabat Delivery', 'Agdal, Rabat', '0537001122', 'info@rabatdeliv.ma');

INSERT IGNORE INTO fournisseurs (nom_fournisseur, pays, adresse, telephone, email) VALUES 
('Global Supply FR', 'France', 'Paris, France', '+33140001122', 'sales@globalsupply.fr'),
('China Tech Ltd', 'Chine', 'Shenzhen, China', '+86755001122', 'export@chinatech.cn');

-- Ressources
INSERT IGNORE INTO ressources (type_ressource, immatriculation, statut) VALUES 
('CAMION', 'ABC-123-MA', 'DISPONIBLE'),
('CAMION', 'DE-456-FG', 'EN_COURS'),
('VOITURE', 'XYZ-789-HI', 'DISPONIBLE');

-- Commandes de test
INSERT IGNORE INTO commandes (type_commande, portee, date_commande, statut_commande, id_entreprise, id_fournisseur) VALUES 
('LIVRAISON', 'NATIONAL', CURDATE(), 'EN_COURS', 1, NULL),
('RECEPTION', 'INTERNATIONAL', CURDATE() - INTERVAL 2 DAY, 'RECU', NULL, 1),
('LIVRAISON', 'NATIONAL', CURDATE() - INTERVAL 1 DAY, 'EXPEDIE', 2, NULL);

-- Réceptions et Livraisons
INSERT IGNORE INTO livraisons (id_commande, date_livraison, destination, statut_livraison) VALUES 
(1, CURDATE(), 'Casablanca Hub', 'EN_TRANSIT');

INSERT IGNORE INTO receptions (id_commande, date_reception, statut_reception, incoterm, titre_importation) VALUES 
(2, CURDATE() - INTERVAL 1 DAY, 'RECU', 'EXW', 'TITRE-2023-A01');

-- 12️⃣ Produits & Stock
CREATE TABLE IF NOT EXISTS produits (
    id_produit INT AUTO_INCREMENT PRIMARY KEY,
    nom_produit VARCHAR(150) NOT NULL,
    description TEXT,
    unite VARCHAR(50) DEFAULT 'Unité',
    prix_unitaire DECIMAL(10,2)
);

CREATE TABLE IF NOT EXISTS stock (
    id_stock INT AUTO_INCREMENT PRIMARY KEY,
    id_produit INT,
    quantite INT DEFAULT 0,
    dernier_maj TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_produit) REFERENCES produits(id_produit)
);

-- 13️⃣ Notifications
CREATE TABLE IF NOT EXISTS notifications (
    id_notif INT AUTO_INCREMENT PRIMARY KEY,
    message TEXT NOT NULL,
    type ENUM('INFO', 'WARNING', 'SUCCESS', 'DANGER') DEFAULT 'INFO',
    lu BOOLEAN DEFAULT FALSE,
    id_user INT,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES utilisateurs(id_user)
);

-- Data for testing Pro features
INSERT IGNORE INTO produits (nom_produit, description, unite, prix_unitaire) VALUES 
('Palettes Bois', 'Palettes standard Europe', 'PCS', 15.00),
('Film Étirable', 'Rouleau de film industriel', 'PCS', 8.50),
('Conteneur 20ft', 'Conteneur maritime standard', 'PCS', 2500.00);

INSERT IGNORE INTO stock (id_produit, quantite) VALUES (1, 500), (2, 120), (3, 5);
