<?php
require_once '../core/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /Gestion-des-flexibles/public/historique-flexibles');
    exit;
}

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $reference = $_POST['reference'] ?? '';
    $designation = $_POST['designation'] ?? '';
    $numero_piece = $_POST['numero_piece'] ?? '';
    $demande_id = $_POST['demande_id'] ?? '';
    
    // DEBUG: Afficher les données reçues
    error_log("DEBUG - Données reçues:");
    error_log("Reference: " . $reference);
    error_log("Designation: " . $designation);
    error_log("Numero piece: " . $numero_piece);
    error_log("Demande ID: " . $demande_id);
    
    if (empty($reference) || empty($numero_piece) || empty($demande_id)) {
        throw new Exception('Référence, numéro de pièce et ID demande sont obligatoires');
    }
    
    $imageUrl = null;
    
    // Upload de l'image
    if (isset($_FILES['schema_image']) && $_FILES['schema_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/Gestion-des-flexibles/public/assets/images/schemas/';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        $fileExtension = pathinfo($_FILES['schema_image']['name'], PATHINFO_EXTENSION);
        $fileName = 'schema_' . time() . '_' . uniqid() . '.' . $fileExtension;
        $targetFilePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['schema_image']['tmp_name'], $targetFilePath)) {
            $imageUrl = '/Gestion-des-flexibles/public/assets/images/schemas/' . $fileName;
            error_log("DEBUG - Image uploadée: " . $imageUrl);
        } else {
            throw new Exception('Erreur lors de l\'upload de l\'image');
        }
    } else {
        throw new Exception('Image du schéma requise');
    }
    
    // 1. Récupérer l'engin depuis la demande
    $stmt = $conn->prepare("SELECT engin FROM demandes_flexibles WHERE id = ?");
    $stmt->execute([$demande_id]);
    $demande_info = $stmt->fetch();

    // 2. Trouver l'engin_id correspondant
    $engin_id = null;
    if ($demande_info && !empty($demande_info['engin'])) {
        // Chercher l'engin par nom (CAT, KOM, S/CE, etc.)
        $stmt = $conn->prepare("SELECT id FROM engins WHERE nom LIKE ? LIMIT 1");
        $stmt->execute(['%' . $demande_info['engin'] . '%']);
        $engin = $stmt->fetch();
        
        if ($engin) {
            $engin_id = $engin['id'];
        } else {
            // Si pas trouvé, utiliser le premier engin disponible
            $stmt = $conn->query("SELECT id FROM engins LIMIT 1");
            $engin = $stmt->fetch();
            $engin_id = $engin ? $engin['id'] : 1;
        }
    } else {
        // Valeur par défaut
        $engin_id = 1;
    }

    // 3. Vérifier si la référence existe dans parts_nb
    $stmt = $conn->prepare("SELECT id FROM parts_nb WHERE reference = ?");
    $stmt->execute([$reference]);
    $part = $stmt->fetch();

    if (!$part) {
        // Créer la référence dans parts_nb AVEC engin_id
        error_log("DEBUG - Insertion dans parts_nb avec engin_id: " . $engin_id);
        $stmt = $conn->prepare("INSERT INTO parts_nb (engin_id, reference, description, image_url, numero_piece) VALUES (?, ?, ?, ?, ?)");
        $result = $stmt->execute([$engin_id, $reference, $designation, $imageUrl, $numero_piece]);
        
        if (!$result) {
            $errorInfo = $stmt->errorInfo();
            error_log("DEBUG - Erreur SQL: " . print_r($errorInfo, true));
            throw new Exception("Erreur lors de l'insertion dans parts_nb");
        }
    } else {
        // Mettre à jour la référence existante
        error_log("DEBUG - Mise à jour dans parts_nb");
        $stmt = $conn->prepare("UPDATE parts_nb SET image_url = ?, numero_piece = ?, description = COALESCE(?, description) WHERE reference = ?");
        $result = $stmt->execute([$imageUrl, $numero_piece, $designation, $reference]);
    }
    
    // 2. Synchroniser avec flexibles si la référence existe
    $stmt = $conn->prepare("UPDATE flexibles SET image_url = ?, numero_composition = ? WHERE reference = ?");
    $stmt->execute([$imageUrl, $numero_piece, $reference]);
    
    // 3. Mettre à jour la demande avec la nouvelle référence
    $stmt = $conn->prepare("UPDATE demandes_flexibles SET reference_flexible = ? WHERE id = ?");
    $stmt->execute([$reference, $demande_id]);
    
    header('Location: /Gestion-des-flexibles/public/historique-flexibles?success=' . urlencode('Schéma ajouté avec succès'));
    exit;
    
} catch (Exception $e) {
    error_log("DEBUG - Exception: " . $e->getMessage());
    header('Location: /Gestion-des-flexibles/public/historique-flexibles?error=' . urlencode($e->getMessage()));
    exit;
}
?>



