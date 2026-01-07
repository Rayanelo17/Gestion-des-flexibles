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
    
    if (empty($reference)) {
        throw new Exception('Référence obligatoire');
    }

    $imageUrl = null;
    
    // Upload image si fournie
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
        }
    }

    // Vérifier si la référence existe dans parts_nb
    $stmt = $conn->prepare("SELECT id FROM parts_nb WHERE reference = ?");
    $stmt->execute([$reference]);
    $exists = $stmt->fetch();

    if ($exists) {
        // Mettre à jour parts_nb (seulement les champs fournis)
        if ($imageUrl && !empty($numero_piece)) {
            $stmt = $conn->prepare("UPDATE parts_nb SET image_url = ?, numero_piece = ? WHERE reference = ?");
            $stmt->execute([$imageUrl, $numero_piece, $reference]);
        } elseif ($imageUrl) {
            $stmt = $conn->prepare("UPDATE parts_nb SET image_url = ? WHERE reference = ?");
            $stmt->execute([$imageUrl, $reference]);
        } elseif (!empty($numero_piece)) {
            $stmt = $conn->prepare("UPDATE parts_nb SET numero_piece = ? WHERE reference = ?");
            $stmt->execute([$numero_piece, $reference]);
        }
    } else {
        // Créer une nouvelle entrée dans parts_nb
        $stmt = $conn->prepare("INSERT INTO parts_nb (reference, image_url, numero_piece) VALUES (?, ?, ?)");
        $stmt->execute([$reference, $imageUrl, $numero_piece]);
    }

    // Synchroniser avec flexibles si nécessaire
    if ($imageUrl && !empty($numero_piece)) {
        $stmt = $conn->prepare("UPDATE flexibles SET image_url = ?, numero_composition = ? WHERE reference = ?");
        $stmt->execute([$imageUrl, $numero_piece, $reference]);
    } elseif ($imageUrl) {
        $stmt = $conn->prepare("UPDATE flexibles SET image_url = ? WHERE reference = ?");
        $stmt->execute([$imageUrl, $reference]);
    } elseif (!empty($numero_piece)) {
        $stmt = $conn->prepare("UPDATE flexibles SET numero_composition = ? WHERE reference = ?");
        $stmt->execute([$numero_piece, $reference]);
    }

    header('Location: /Gestion-des-flexibles/public/catalogue?success=' . urlencode('Schéma modifié avec succès'));
    exit;

} catch (Exception $e) {
    header('Location: /Gestion-des-flexibles/public/catalogue?error=' . urlencode($e->getMessage()));
    exit;
}
?>