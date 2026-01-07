<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Démarrer la session avant tout affichage
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/core/Database.php';

try {
    // Connexion à la base de données
    $db = (new \Database())->getConnection();
    echo "<h2>Connexion à la base de données réussie</h2>";
    
    // Vérifier les flexibles dans la base de données
    $sql = "SELECT f.id, f.reference, f.code, f.position, f.service, f.date_pose, f.statut, f.image_url, e.nom as engin_nom 
            FROM flexibles f 
            LEFT JOIN engins e ON f.engin_id = e.id 
            ORDER BY f.id DESC";
    
    $stmt = $db->query($sql);
    $flexibles = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Liste des flexibles dans la base de données:</h3>";
    
    if (count($flexibles) > 0) {
        echo "<table border='1'>";
        echo "<tr>";
        echo "<th>ID</th>";
        echo "<th>Engin</th>";
        echo "<th>Position</th>";
        echo "<th>Référence</th>";
        echo "<th>Code</th>";
        echo "<th>Service</th>";
        echo "<th>Date de pose</th>";
        echo "<th>Statut</th>";
        echo "</tr>";
        
        foreach ($flexibles as $flexible) {
            echo "<tr>";
            echo "<td>{$flexible['id']}</td>";
            echo "<td>{$flexible['engin_nom']}</td>";
            echo "<td>{$flexible['position']}</td>";
            echo "<td>{$flexible['reference']}</td>";
            echo "<td>{$flexible['code']}</td>";
            echo "<td>{$flexible['service']}</td>";
            echo "<td>{$flexible['date_pose']}</td>";
            echo "<td>{$flexible['statut']}</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    } else {
        echo "<p>Aucun flexible trouvé dans la base de données.</p>";
    }
    
    // Vérifier la requête SQL utilisée dans DashboardController.php
    echo "<h3>Requête SQL recommandée pour le tableau de bord:</h3>";
    echo "<pre>$sql</pre>";
    
    // Vérifier si des alertes sont stockées dans la session
    
    echo "<h3>État de la session:</h3>";
    echo "<p>Session ID: " . session_id() . "</p>";
    
    if (isset($_SESSION['alert'])) {
        echo "<p>Alerte en session: " . htmlspecialchars($_SESSION['alert']) . "</p>";
    } else {
        echo "<p>Aucune alerte en session.</p>";
    }
    
    // Stocker une alerte de test dans la session
    $_SESSION['alert'] = "Test d'alerte depuis check_dashboard.php - " . date('Y-m-d H:i:s');
    echo "<p>Nouvelle alerte stockée en session: " . htmlspecialchars($_SESSION['alert']) . "</p>";
    echo "<p><a href='/Gestion-des-flexibles/public/dashboard'>Aller au tableau de bord pour vérifier l'alerte</a></p>";
    
} catch (PDOException $e) {
    echo "<h2>Erreur de base de données</h2>";
    echo "<p>Erreur: " . $e->getMessage() . "</p>";
} catch (Exception $e) {
    echo "<h2>Erreur</h2>";
    echo "<p>Erreur: " . $e->getMessage() . "</p>";
}
?>