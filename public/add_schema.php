<?php
require_once '../core/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /Gestion-des-flexibles/public/catalogue');
    exit;
}

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $reference = $_POST['reference'] ?? '';
    $numero_piece = $_POST['numero_piece'] ?? '';
    
    if (empty($reference) || empty($numero_piece)) {
        throw new Exception('Référence et numéro de pièce sont obligatoires');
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
        } else {
            throw new Exception('Erreur lors du téléchargement de l\'image');
        }
    } else {
        throw new Exception('Image du schéma requise');
    }
    
    // Vérifier si la référence existe dans parts_nb
    $stmt = $conn->prepare("SELECT id FROM parts_nb WHERE reference = ?");
    $stmt->execute([$reference]);
    $exists = $stmt->fetch();
    
    if ($exists) {
        // Mettre à jour parts_nb
        $stmt = $conn->prepare("UPDATE parts_nb SET image_url = ?, numero_piece = ? WHERE reference = ?");
        $stmt->execute([$imageUrl, $numero_piece, $reference]);
    } else {
        // Insérer dans parts_nb
        $stmt = $conn->prepare("INSERT INTO parts_nb (reference, image_url, numero_piece) VALUES (?, ?, ?)");
        $stmt->execute([$reference, $imageUrl, $numero_piece]);
    }
    
    // Synchroniser avec flexibles si la référence existe
    $stmt = $conn->prepare("UPDATE flexibles SET image_url = ?, numero_composition = ? WHERE reference = ?");
    $stmt->execute([$imageUrl, $numero_piece, $reference]);
    
    header('Location: /Gestion-des-flexibles/public/catalogue?success=' . urlencode('Schéma ajouté avec succès'));
    exit;
    
} catch (Exception $e) {
    header('Location: /Gestion-des-flexibles/public/catalogue?error=' . urlencode($e->getMessage()));
    exit;
}
?>