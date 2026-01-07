<?php
include 'includes/db.php'; // Connexion à la base de données
include 'includes/sidebar.php'; // Affiche la sidebar

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 20;
$offset = ($page - 1) * $limit;

// Récupération des données paginées
$sql = "SELECT id, designation, quantite_demandee, engin, observations, date_demande, quantite_recue, reference_flexible, schema_url, numero_piece_schema
        FROM demandes_flexibles
        ORDER BY date_demande DESC
        LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Historique des demandes de flexibles</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #eee; }
    </style>
</head>
<body>
<h2>Historique des demandes de flexibles</h2>
<table>
  <tr>
    <th>ID</th>
    <th>Désignation</th>
    <th>Quantité demandée</th>
    <th>Engin</th>
    <th>Observations</th>
    <th>Date demande</th>
    <th>Quantité reçue</th>
    <th>Référence flexible</th>
    <th>Schema URL</th>
    <th>Numéro pièce schema</th>
  </tr>
  <?php while($row = $result->fetch_assoc()): ?>
  <tr>
    <td><?= htmlspecialchars($row['id']) ?></td>
    <td><?= htmlspecialchars($row['designation']) ?></td>
    <td><?= htmlspecialchars($row['quantite_demandee']) ?></td>
    <td><?= htmlspecialchars($row['engin']) ?></td>
    <td><?= htmlspecialchars($row['observations']) ?></td>
    <td><?= htmlspecialchars($row['date_demande']) ?></td>
    <td><?= htmlspecialchars($row['quantite_recue']) ?></td>
    <td><?= htmlspecialchars($row['reference_flexible']) ?></td>
    <td><?= htmlspecialchars($row['schema_url']) ?></td>
    <td><?= htmlspecialchars($row['numero_piece_schema']) ?></td>
  </tr>
  <?php endwhile; ?>
</table>

<!-- Pagination -->
<div style="margin-top:20px;">
    <?php if($page > 1): ?>
        <a href="?page=<?= $page-1 ?>">Précédent</a>
    <?php endif; ?>
    <a href="?page=<?= $page+1 ?>">Suivant</a>
</div>
</body>
</html>