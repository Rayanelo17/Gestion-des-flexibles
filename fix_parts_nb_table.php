<?php
require_once 'core/Database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Vérifier et ajouter les colonnes manquantes
    $stmt = $conn->query("SHOW COLUMNS FROM parts_nb LIKE 'image_url'");
    if ($stmt->rowCount() == 0) {
        $conn->exec("ALTER TABLE parts_nb ADD COLUMN image_url VARCHAR(500) DEFAULT NULL");
        echo "Colonne image_url ajoutée à parts_nb\n";
    }
    
    $stmt = $conn->query("SHOW COLUMNS FROM parts_nb LIKE 'numero_piece'");
    if ($stmt->rowCount() == 0) {
        $conn->exec("ALTER TABLE parts_nb ADD COLUMN numero_piece VARCHAR(100) DEFAULT NULL");
        echo "Colonne numero_piece ajoutée à parts_nb\n";
    }
    
    echo "Table parts_nb mise à jour avec succès!";
    
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage();
}
?>