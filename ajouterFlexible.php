<?php
require_once 'core/Database.php';
$db = new Database();
$conn = $db->getConnection();

$reference = $_POST['reference'];
$description1 = $_POST['description1'];
$description2 = $_POST['description2'];
$numero_schema = $_POST['numero_schema'] ?? null;

// 1. Vérifier si la référence existe dans parts_nb
$stmt = $conn->prepare("SELECT id FROM parts_nb WHERE reference = ?");
$stmt->execute([$reference]);
$part = $stmt->fetch();

if (!$part) {
    // Créer la référence dans parts_nb
    $stmt = $conn->prepare("INSERT INTO parts_nb (reference, description, description2) VALUES (?, ?, ?)");
    $stmt->execute([$reference, $description1, $description2]);
    $partId = $conn->lastInsertId();
} else {
    $partId = $part['id'];
    // (Optionnel) Mettre à jour la description2 si besoin
    $stmt = $conn->prepare("UPDATE parts_nb SET description2 = ? WHERE id = ?");
    $stmt->execute([$description2, $partId]);
}

// 2. Ajouter le flexible dans flexibles
$stmt = $conn->prepare("INSERT INTO flexibles (reference, description, description2) VALUES (?, ?, ?)");
$stmt->execute([$reference, $description1, $description2]);
$flexibleId = $conn->lastInsertId();

// 3. Ajouter le schéma si fourni
if (!empty($_FILES['schema_image']['tmp_name']) && $numero_schema) {
    $uploadDir = 'public/assets/images/schemas/';
    $fileName = uniqid() . '_' . basename($_FILES['schema_image']['name']);
    $filePath = $uploadDir . $fileName;
    move_uploaded_file($_FILES['schema_image']['tmp_name'], $filePath);

    $imageUrl = '/assets/images/schemas/' . $fileName;
    $x = 0; // À saisir ou calculer selon l'UI
    $y = 0; // À saisir ou calculer selon l'UI

    $stmt = $conn->prepare("INSERT INTO schema_parts (reference, numero, x, y, image_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$reference, $numero_schema, $x, $y, $imageUrl]);
}

header('Location: catalogue.php?success=1');
exit;
?>