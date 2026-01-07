<?php
require_once 'core/Database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Vérifier si la table flexibles existe
    $result = $conn->query("SHOW TABLES LIKE 'flexibles'")->fetchAll();
    if (count($result) > 0) {
        echo "Table flexibles existe.\n";
        
        // Vérifier si la colonne image_url existe
        $result = $conn->query("SHOW COLUMNS FROM flexibles LIKE 'image_url'")->fetchAll();
        if (count($result) > 0) {
            echo "Colonne image_url existe déjà.\n";
        } else {
            // Ajouter la colonne image_url
            $conn->exec("ALTER TABLE flexibles ADD COLUMN image_url VARCHAR(255) DEFAULT NULL");
            echo "Colonne image_url ajoutée avec succès.\n";
        }
        
        // Afficher les colonnes de la table flexibles
        echo "\nColonnes de la table flexibles:\n";
        $columns = $conn->query("SHOW COLUMNS FROM flexibles")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($columns as $column) {
            echo "{$column['Field']} ({$column['Type']})\n";
        }
        
        // Afficher les 5 derniers flexibles ajoutés
        $flexibles = $conn->query("SELECT id, reference, code FROM flexibles ORDER BY id DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
        if (count($flexibles) > 0) {
            echo "\nDerniers flexibles ajoutés:\n";
            foreach ($flexibles as $flexible) {
                echo "ID: {$flexible['id']}, Référence: {$flexible['reference']}, Code: {$flexible['code']}\n";
            }
        } else {
            echo "\nAucun flexible trouvé dans la base de données.\n";
        }
    } else {
        echo "Table flexibles n'existe pas.\n";
    }
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
?>