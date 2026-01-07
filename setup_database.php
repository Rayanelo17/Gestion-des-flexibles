<?php
/**
 * Script de configuration de la base de données
 * Exécute les scripts SQL pour créer les tables manquantes
 */

require_once 'core/Database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();

    echo "Connexion à la base de données réussie.\n";

    // Créer la table historique_flexibles
    $sql_historique = "
    CREATE TABLE IF NOT EXISTS historique_flexibles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        flexible_id INT NOT NULL,
        statut VARCHAR(50) NOT NULL,
        date_changement TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        compteur INT DEFAULT 0,
        FOREIGN KEY (flexible_id) REFERENCES flexibles(id) ON DELETE CASCADE
    )";

    $conn->exec($sql_historique);
    echo "Table historique_flexibles créée ou déjà existante.\n";

    // Créer les index pour historique_flexibles
    try {
        $conn->exec("CREATE INDEX idx_historique_flexible_id ON historique_flexibles(flexible_id)");
        echo "Index idx_historique_flexible_id créé.\n";
    } catch (Exception $e) {
        echo "Index idx_historique_flexible_id déjà existant.\n";
    }

    try {
        $conn->exec("CREATE INDEX idx_historique_date ON historique_flexibles(date_changement)");
        echo "Index idx_historique_date créé.\n";
    } catch (Exception $e) {
        echo "Index idx_historique_date déjà existant.\n";
    }

    // Créer la table schema_parts
    $sql_schema = "
    CREATE TABLE IF NOT EXISTS schema_parts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        reference VARCHAR(100) NOT NULL,
        numero INT,
        x INT DEFAULT 0,
        y INT DEFAULT 0,
        image_url VARCHAR(500),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";

    $conn->exec($sql_schema);
    echo "Table schema_parts créée ou déjà existante.\n";

    // Créer les index pour schema_parts
    try {
        $conn->exec("CREATE INDEX idx_schema_reference ON schema_parts(reference)");
        echo "Index idx_schema_reference créé.\n";
    } catch (Exception $e) {
        echo "Index idx_schema_reference déjà existant.\n";
    }

    try {
        $conn->exec("CREATE INDEX idx_schema_numero ON schema_parts(numero)");
        echo "Index idx_schema_numero créé.\n";
    } catch (Exception $e) {
        echo "Index idx_schema_numero déjà existant.\n";
    }

    echo "\nConfiguration de la base de données terminée avec succès !\n";

} catch (Exception $e) {
    echo "Erreur lors de la configuration de la base de données : " . $e->getMessage() . "\n";
}
?>