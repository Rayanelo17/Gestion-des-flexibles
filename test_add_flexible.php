<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/app/models/Flexible.php';

// Démarrer la session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Créer un flexible de test
try {
    $flexibleModel = new Flexible();
    
    // Données de test pour un nouveau flexible
    $data = [
        'engin_id' => 1, // Assurez-vous que cet ID d'engin existe
        'position' => 'Position Test',
        'reference' => 'REF-TEST-' . time(),
        'code' => 'CODE-TEST-' . time(),
        'service' => 'Service Test',
        'date_pose' => date('Y-m-d'),
        'compteur' => 100,
        'statut' => 'Actif',
        'observation' => 'Test automatique d\'ajout de flexible'
    ];
    
    // Ajouter le flexible
    $flexibleId = $flexibleModel->create($data);
    
    if ($flexibleId) {
        // Stocker le message de succès dans la session
        $_SESSION['alert'] = 'Flexible de test ajouté avec succès ! ID: ' . $flexibleId;
        echo "<h2>Flexible ajouté avec succès !</h2>";
        echo "<p>ID du flexible: {$flexibleId}</p>";
        echo "<p>Message d'alerte stocké dans la session: {$_SESSION['alert']}</p>";
        echo "<p><a href='/Gestion-des-flexibles/public/dashboard'>Aller au tableau de bord</a></p>";
    } else {
        echo "<h2>Erreur lors de l'ajout du flexible</h2>";
        echo "<p>Aucun ID retourné.</p>";
    }
} catch (Exception $e) {
    echo "<h2>Erreur</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
}
?>