<?php
require_once 'src/config/db.php';

echo "<h1>Mise à jour de la base de données...</h1>";

if (!$pdo) {
    die("<p style='color:red'>Erreur : Connexion à la base de données impossible.</p>");
}

try {
    $sqls = [
        "CREATE TABLE IF NOT EXISTS produits (
            id_produit INT AUTO_INCREMENT PRIMARY KEY,
            nom_produit VARCHAR(150) NOT NULL,
            description TEXT,
            unite VARCHAR(50) DEFAULT 'Unité',
            prix_unitaire DECIMAL(10,2)
        )",
        "CREATE TABLE IF NOT EXISTS stock (
            id_stock INT AUTO_INCREMENT PRIMARY KEY,
            id_produit INT,
            quantite INT DEFAULT 0,
            dernier_maj TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (id_produit) REFERENCES produits(id_produit)
        )",
        "CREATE TABLE IF NOT EXISTS notifications (
            id_notif INT AUTO_INCREMENT PRIMARY KEY,
            message TEXT NOT NULL,
            type ENUM('INFO', 'WARNING', 'SUCCESS', 'DANGER') DEFAULT 'INFO',
            lu BOOLEAN DEFAULT FALSE,
            id_user INT,
            date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (id_user) REFERENCES utilisateurs(id_user)
        )",
        "INSERT IGNORE INTO produits (id_produit, nom_produit, description, unite, prix_unitaire) VALUES 
        (1, 'Palettes Bois', 'Palettes standard Europe', 'PCS', 15.00),
        (2, 'Film Étirable', 'Rouleau de film industriel', 'PCS', 8.50),
        (3, 'Conteneur 20ft', 'Conteneur maritime standard', 'PCS', 2500.00)",
        "INSERT IGNORE INTO stock (id_produit, quantite) VALUES (1, 500), (2, 120), (3, 5)",
        // New professional fields
        "ALTER TABLE factures ADD COLUMN IF NOT EXISTS avance DECIMAL(10,2) DEFAULT 0",
        "ALTER TABLE factures ADD COLUMN IF NOT EXISTS reste DECIMAL(10,2) DEFAULT 0",
        "ALTER TABLE factures ADD COLUMN IF NOT EXISTS ordre_virement VARCHAR(255) NULL",
        "ALTER TABLE factures ADD COLUMN IF NOT EXISTS file_facture VARCHAR(255) NULL",
        "ALTER TABLE receptions ADD COLUMN IF NOT EXISTS fichier_joint VARCHAR(255) NULL",
        "ALTER TABLE receptions ADD COLUMN IF NOT EXISTS file_titre VARCHAR(255) NULL",
        "ALTER TABLE receptions ADD COLUMN IF NOT EXISTS file_facture_intl VARCHAR(255) NULL",
        "ALTER TABLE bons_commande ADD COLUMN IF NOT EXISTS file_bc VARCHAR(255) NULL",
        "ALTER TABLE bons_livraison ADD COLUMN IF NOT EXISTS file_bl VARCHAR(255) NULL",
        "CREATE TABLE IF NOT EXISTS documentation_transport (
            id_transport INT AUTO_INCREMENT PRIMARY KEY,
            nom_transporteur VARCHAR(150),
            matricule VARCHAR(50),
            montant_transport DECIMAL(10,2) DEFAULT 0,
            file_facture_transport VARCHAR(255) NULL,
            id_commande INT,
            FOREIGN KEY (id_commande) REFERENCES commandes(id_commande),
            ref_transport VARCHAR(100),
            avance_transport DECIMAL(10,2) DEFAULT 0,
            reste_transport DECIMAL(10,2) DEFAULT 0
        )"
    ];

    foreach ($sqls as $sql) {
        $pdo->exec($sql);
        echo "<p>✅ Exécution réussie : " . substr($sql, 0, 50) . "...</p>";
    }

    echo "<h2 style='color:green'>Base de données mise à jour avec succès !</h2>";
    echo "<p><a href='dashboard.php'>Retour au Dashboard</a></p>";
    
    // Auto-delete this script for security if possible
    // unlink(__FILE__);
    
} catch (Exception $e) {
    echo "<p style='color:red'>Erreur lors de la mise à jour : " . $e->getMessage() . "</p>";
}
