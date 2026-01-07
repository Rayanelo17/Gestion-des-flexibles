<?php
require_once 'core/Database.php';

try {
    $conn = (new Database())->getConnection();
    
    // Vérifier la structure de la table
    $columns = $conn->query("SHOW COLUMNS FROM pannes_flexibles")->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Structure actuelle de la table pannes_flexibles:\n";
    foreach ($columns as $column) {
        echo "- " . $column['Field'] . " (" . $column['Type'] . ")\n";
    }
    
    // Ajouter la colonne statut si elle n'existe pas
    $hasStatut = false;
    foreach ($columns as $column) {
        if ($column['Field'] === 'statut') {
            $hasStatut = true;
            break;
        }
    }
    
    if (!$hasStatut) {
        echo "\nAjout de la colonne 'statut'...\n";
        $conn->exec("ALTER TABLE pannes_flexibles ADD COLUMN statut VARCHAR(50) DEFAULT 'Réparé'");
        echo "Colonne 'statut' ajoutée avec succès!\n";
    } else {
        echo "\nLa colonne 'statut' existe déjà.\n";
    }
    
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
?>