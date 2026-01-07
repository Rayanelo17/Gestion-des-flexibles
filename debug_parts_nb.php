<?php
require_once 'core/Database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    echo "<h2>DEBUG - Table parts_nb</h2>";
    
    // 1. Vérifier si la table existe
    $stmt = $conn->query("SHOW TABLES LIKE 'parts_nb'");
    $tableExists = $stmt->rowCount() > 0;
    echo "<p><strong>Table parts_nb existe:</strong> " . ($tableExists ? "OUI" : "NON") . "</p>";
    
    if (!$tableExists) {
        echo "<p style='color:red;'>PROBLÈME: La table parts_nb n'existe pas!</p>";
        echo "<p>Créez la table avec cette requête:</p>";
        echo "<pre>
CREATE TABLE parts_nb (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(100) NOT NULL,
    description TEXT,
    image_url VARCHAR(255),
    numero_piece VARCHAR(50)
);
        </pre>";
        exit;
    }
    
    // 2. Vérifier la structure
    echo "<h3>Structure de la table:</h3>";
    $stmt = $conn->query("DESCRIBE parts_nb");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse:collapse;'>";
    echo "<tr><th>Colonne</th><th>Type</th><th>Null</th><th>Défaut</th></tr>";
    foreach ($columns as $col) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // 3. Tester une insertion
    echo "<h3>Test d'insertion:</h3>";
    $testRef = 'TEST_' . time();
    $stmt = $conn->prepare("INSERT INTO parts_nb (reference, description, image_url, numero_piece) VALUES (?, ?, ?, ?)");
    $result = $stmt->execute([$testRef, 'Test description', '/test/image.jpg', 'P001']);
    
    if ($result) {
        echo "<p style='color:green;'>✓ Insertion réussie!</p>";
        
        // Vérifier l'insertion
        $stmt = $conn->prepare("SELECT * FROM parts_nb WHERE reference = ?");
        $stmt->execute([$testRef]);
        $inserted = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "<p>Données insérées:</p>";
        echo "<pre>" . print_r($inserted, true) . "</pre>";
        
        // Nettoyer
        $conn->prepare("DELETE FROM parts_nb WHERE reference = ?")->execute([$testRef]);
        echo "<p>Données de test supprimées.</p>";
    } else {
        echo "<p style='color:red;'>✗ Erreur d'insertion!</p>";
        $errorInfo = $stmt->errorInfo();
        echo "<pre>" . print_r($errorInfo, true) . "</pre>";
    }
    
    // 4. Contenu actuel
    echo "<h3>Contenu actuel (10 derniers):</h3>";
    $stmt = $conn->query("SELECT * FROM parts_nb ORDER BY id DESC LIMIT 10");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($data)) {
        echo "<p>Aucune donnée dans parts_nb</p>";
    } else {
        echo "<table border='1' style='border-collapse:collapse;'>";
        echo "<tr>";
        foreach (array_keys($data[0]) as $header) {
            echo "<th>$header</th>";
        }
        echo "</tr>";
        foreach ($data as $row) {
            echo "<tr>";
            foreach ($row as $value) {
                echo "<td>" . htmlspecialchars($value ?? 'NULL') . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<p style='color:red;'>Erreur: " . $e->getMessage() . "</p>";
}
?>