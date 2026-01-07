<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/core/Database.php';

try {
    // Connexion à la base de données
    $db = (new \Database())->getConnection();
    echo "<h2>Connexion à la base de données réussie</h2>";
    
    // Vérifier si la table flexibles existe
    $stmt = $db->query("SHOW TABLES LIKE 'flexibles'");
    if ($stmt->rowCount() > 0) {
        echo "<p>La table 'flexibles' existe.</p>";
        
        // Vérifier la structure de la table
        $stmt = $db->query("DESCRIBE flexibles");
        echo "<h3>Structure de la table 'flexibles':</h3>";
        echo "<ul>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<li>{$row['Field']} - {$row['Type']} - {$row['Null']} - {$row['Key']} - {$row['Default']}</li>";
        }
        echo "</ul>";
        
        // Récupérer les 10 derniers flexibles ajoutés
        $stmt = $db->query("SELECT id, reference, code, date_pose, statut FROM flexibles ORDER BY id DESC LIMIT 10");
        echo "<h3>Les 10 derniers flexibles ajoutés:</h3>";
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Référence</th><th>Code</th><th>Date de pose</th><th>Statut</th></tr>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['reference']}</td>";
            echo "<td>{$row['code']}</td>";
            echo "<td>{$row['date_pose']}</td>";
            echo "<td>{$row['statut']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Vérifier si la colonne image_url existe
        $stmt = $db->query("SHOW COLUMNS FROM flexibles LIKE 'image_url'");
        if ($stmt->rowCount() > 0) {
            echo "<p>La colonne 'image_url' existe dans la table 'flexibles'.</p>";
        } else {
            echo "<p>La colonne 'image_url' n'existe pas dans la table 'flexibles'.</p>";
            // Ajouter la colonne si elle n'existe pas
            $db->exec("ALTER TABLE flexibles ADD COLUMN image_url VARCHAR(255) DEFAULT NULL");
            echo "<p>La colonne 'image_url' a été ajoutée à la table 'flexibles'.</p>";
        }
    } else {
        echo "<p>La table 'flexibles' n'existe pas.</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2>Erreur de connexion à la base de données</h2>";
    echo "<p>Erreur: " . $e->getMessage() . "</p>";
}
?>