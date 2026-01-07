<?php
// ...existing code...
?>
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
    <th>Action</th>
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
    <td>
      <button onclick="showDetail(
        '<?= htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8') ?>'
      )">Détail</button>
    </td>
  </tr>
  <?php endwhile; ?>
</table>