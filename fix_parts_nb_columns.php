<?php
require_once 'core/Database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Ajouter les colonnes manquantes à parts_nb
    try {
        $conn->exec("ALTER TABLE parts_nb ADD COLUMN image_url VARCHAR(500) DEFAULT NULL");
        echo "Colonne image_url ajoutée\n";
    } catch (Exception $e) {
        echo "Colonne image_url existe déjà\n";
    }
    
    try {
        $conn->exec("ALTER TABLE parts_nb ADD COLUMN numero_piece VARCHAR(100) DEFAULT NULL");
        echo "Colonne numero_piece ajoutée\n";
    } catch (Exception $e) {
        echo "Colonne numero_piece existe déjà\n";
    }
    
    echo "Colonnes vérifiées avec succès!";
    
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage();
}
?>