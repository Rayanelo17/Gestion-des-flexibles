<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/core/Database.php';

try {
    // Connexion à la base de données
    $db = (new \Database())->getConnection();
    echo "<h2>Connexion à la base de données réussie</h2>";
    
    // Données de test pour un nouveau flexible
    $data = [
        'engin_id' => 1, // Assurez-vous que cet ID d'engin existe
        'position' => 'Position Test Direct',
        'reference' => 'REF-TEST-DIRECT-' . time(),
        'code' => 'CODE-TEST-DIRECT-' . time(),
        'service' => 'Service Test Direct',
        'date_pose' => date('Y-m-d'),
        'compteur' => 100,
        'statut' => 'Actif',
        'observation' => 'Test direct d\'ajout de flexible'
    ];
    
    // Construire la requête SQL d'insertion
    $columns = implode(', ', array_keys($data));
    $placeholders = ':' . implode(', :', array_keys($data));
    
    $sql = "INSERT INTO flexibles ($columns) VALUES ($placeholders)";
    echo "<p>Requête SQL: $sql</p>";
    
    // Préparer et exécuter la requête
    $stmt = $db->prepare($sql);
    
    // Lier les paramètres
    foreach ($data as $key => $value) {
        $stmt->bindValue(":$key", $value);
        echo "<p>Paramètre lié: $key = $value</p>";
    }
    
    // Exécuter la requête
    $result = $stmt->execute();
    
    if ($result) {
        $flexibleId = $db->lastInsertId();
        echo "<h3>Flexible ajouté avec succès !</h3>";
        echo "<p>ID du flexible: $flexibleId</p>";
        
        // Vérifier que le flexible a bien été ajouté
        $checkSql = "SELECT * FROM flexibles WHERE id = :id";
        $checkStmt = $db->prepare($checkSql);
        $checkStmt->bindParam(':id', $flexibleId, PDO::PARAM_INT);
        $checkStmt->execute();
        
        $flexible = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($flexible) {
            echo "<h3>Vérification du flexible ajouté:</h3>";
            echo "<table border='1'>";
            echo "<tr><th>Champ</th><th>Valeur</th></tr>";
            foreach ($flexible as $key => $value) {
                echo "<tr><td>$key</td><td>$value</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p>Erreur: Le flexible n'a pas été trouvé après l'insertion.</p>";
        }
    } else {
        echo "<h3>Erreur lors de l'ajout du flexible</h3>";
        echo "<p>Erreur: " . implode(', ', $stmt->errorInfo()) . "</p>";
    }
    
} catch (PDOException $e) {
    echo "<h2>Erreur de base de données</h2>";
    echo "<p>Erreur: " . $e->getMessage() . "</p>";
} catch (Exception $e) {
    echo "<h2>Erreur</h2>";
    echo "<p>Erreur: " . $e->getMessage() . "</p>";
}
?>