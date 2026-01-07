ta<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Détails Flexible - OCP Maintenance</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: rgba(0, 0, 0, 0.5);
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
        }

        .detail-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            z-index: 1001;
            overflow-y: auto;
        }

        body.modal-open {
            overflow: hidden;
        }

        .modal-header {
            background: #3a7636;
            color: white;
            padding: 20px 25px;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin: 0;
        }

        .close-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background 0.2s;
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .modal-body {
            padding: 25px;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .image-flexible {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #e0e0e0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .info-item {
            background: #f8f9fa;
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 4px solid #3a7636;
        }

        .info-label {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 3px;
        }

        .info-value {
            font-size: 1rem;
            font-weight: 600;
            color: #333;
        }

        .metrics-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .metric-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 18px;
            text-align: center;
            position: relative;
        }

        .metric-icon {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 1.1rem;
        }

        .metric-value {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .metric-label {
            font-size: 0.85rem;
            color: #666;
        }

        .metric-mttr .metric-value {
            color: #007bff;
        }

        .metric-mtbf .metric-value {
            color: #28a745;
        }

        .metric-pannes .metric-value {
            color: #dc3545;
        }

        .config-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .config-form {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .config-input {
            width: 120px;
        }

        .btn-save {
            background: #28a745;
            border: none;
            color: white;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 500;
        }

        .btn-save:hover {
            background: #218838;
        }

        .pannes-section {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 20px;
        }

        .pannes-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .btn-add-panne {
            background: #dc3545;
            border: none;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-add-panne:hover {
            background: #c82333;
        }

        .pannes-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pannes-table th,
        .pannes-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .pannes-table th {
            background: #f8f9fa;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .pannes-table td {
            font-size: 0.9rem;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            color: #666;
        }

        .empty-state i {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #ccc;
        }
    </style>
</head>

<body>
    <div class="modal-overlay" onclick="closeModal()"></div>

    <div class="detail-modal">
        <div class="modal-header">
            <h2 class="modal-title">
                <i class="bi bi-info-circle"></i>
                Détails - <?= htmlspecialchars($flexible['engin_nom']) ?>
                (N° Pièce = <?= htmlspecialchars($flexible['numero_composition']) ?>)
            </h2>
            <button class="close-btn" onclick="closeModal()">
                <i class="bi bi-x"></i>
            </button>
        </div>

        <div class="modal-body">
            <!-- Informations générales -->
            <div class="section-title">
                <i class="bi bi-wrench"></i>
                Informations générales
                <?php if (!empty($flexible['image_urls']) || !empty($flexible['image_url'])): ?>
                    <button class="btn btn-outline-primary btn-sm ms-3" onclick="openImageModal()">
                        <i class="bi bi-image"></i> Voir schéma
                    </button>
                <?php endif; ?>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Part Nb</div>
                    <div class="info-value"><?= htmlspecialchars($flexible['reference']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Description</div>
                    <div class="info-value"><?= htmlspecialchars($flexible['code']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Compteur (HM)</div>
                    <div class="info-value"><?= htmlspecialchars($flexible['compteur']) ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Heures de fonctionnement</div>
                    <div class="info-value"><?= htmlspecialchars($flexible['heure_fonctionnement'] ?? '0') ?> h</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Nombre de pannes (arrêt)</div>
                    <div class="info-value"><?= htmlspecialchars($flexible['nombre_pannes'] ?? '0') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Heures de panne (arrêt)</div>
                    <div class="info-value"><?= htmlspecialchars($flexible['heures_pannes'] ?? '0') ?> h</div>
                </div>
            </div>

            <!-- Métriques de performance -->
            <div class="section-title">
                <i class="bi bi-graph-up"></i>
                Métriques de performance
            </div>
            <div class="metrics-row">
                <div class="metric-card metric-mttr">
                    <div class="metric-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div class="metric-value"><?= number_format($mttr, 1) ?>h</div>
                    <div class="metric-label">MTTR - Temps moyen de réparation</div>
                </div>
                <div class="metric-card metric-mtbf">
                    <div class="metric-icon">
                        <i class="bi bi-arrow-up-circle"></i>
                    </div>
                    <div class="metric-value"><?= number_format($mtbf, 1) ?>h</div>
                    <div class="metric-label">MTBF - Temps moyen entre pannes</div>
                </div>
                <div class="metric-card metric-pannes">
                    <div class="metric-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div class="metric-value"><?= $nombre_pannes ?></div>
                    <div class="metric-label">Nombre de pannes (réparées)</div>
                </div>
            </div>

            <div class="section-title">
                <i class="bi bi-gear"></i>
                Configuration
            </div>
            <?php
            // Conversion HH:MM:SS -> heures décimales pour l'input
            $hf_input = '';
            if (!empty($flexible['heure_fonctionnement'])) {
                if (strpos($flexible['heure_fonctionnement'], ':') !== false) {
                    list($h, $m, $s) = explode(':', $flexible['heure_fonctionnement']);
                    $hf_input = round($h + $m / 60 + $s / 3600, 2);
                } else {
                    $hf_input = $flexible['heure_fonctionnement'];
                }
            }
            ?>
            <form class="config-form" method="post" action="/Gestion-des-flexibles/public/dashboard">
                <input type="hidden" name="action" value="updateHeuresFonctionnement">
                <input type="hidden" name="flexible_id" value="<?= $flexible['id'] ?>">
                <div>
                    <label for="heures_fonctionnement" class="form-label">Heures de fonctionnement (24h)</label>
                    <input type="number" class="form-control config-input" id="heures_fonctionnement"
                        name="heures_fonctionnement" value="<?= htmlspecialchars($hf_input) ?>" min="0" step="0.5">
                </div>
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-check"></i>
                    Sauvegarder
                </button>
            </form>

            <!-- Historique des pannes -->
            <div class="pannes-section">
                <div class="pannes-header">
                    <div class="section-title">
                        <i class="bi bi-exclamation-triangle"></i>
                        Historique des pannes (24h)
                    </div>
                    <button class="btn-add-panne" onclick="openAddPanneModal()">
                        <i class="bi bi-plus"></i>
                        Ajouter panne
                    </button>
                </div>

                <?php if (empty($pannes)): ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <div>Aucune panne enregistrée</div>
                        <div class="alert alert-warning mt-2">Ce flexible n'a aucune panne enregistrée. Ajoutez-en une pour
                            assurer la cohérence des statistiques.</div>
                    </div>
                <?php else: ?>
                    <table class="pannes-table">
                        <thead>
                            <tr>
                                <th>Date/Heure</th>
                                <th>Description</th>
                                <th>Heures réparation</th>
                                <th>Technicien</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pannes as $panne): ?>
                                <tr>
                                    <td><?= htmlspecialchars($panne['date_panne']) ?></td>
                                    <td><?= htmlspecialchars($panne['description']) ?></td>
                                    <td><?= htmlspecialchars($panne['heures_reparation']) ?>h</td>
                                    <td><?= htmlspecialchars($panne['technicien']) ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger"
                                            onclick="deletePanne(<?= $panne['id'] ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Modal pour ajouter une panne -->
    <div class="modal fade" id="addPanneModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter une panne</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="post" action="/Gestion-des-flexibles/public/dashboard">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="addPanne">
                        <input type="hidden" name="flexible_id" value="<?= $flexible['id'] ?>">

                        <div class="mb-3">
                            <label for="date_panne" class="form-label">Date/Heure de la panne</label>
                            <input type="datetime-local" class="form-control" id="date_panne" name="date_panne"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"
                                required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="heures_reparation" class="form-label">Heures de réparation</label>
                            <input type="number" class="form-control" id="heures_reparation" name="heures_reparation"
                                min="0" step="0.5" required>
                        </div>

                        <div class="mb-3">
                            <label for="technicien" class="form-label">Technicien</label>
                            <input type="text" class="form-control" id="technicien" name="technicien" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Image avec numéro de pièce -->
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Schéma du flexible - N° Pièce: <?= htmlspecialchars($flexible['numero_composition']) ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <?php 
                    $image_url = '';
                    if (!empty($flexible['image_url'])) {
                        $image_url = $flexible['image_url'];
                    } elseif (!empty($flexible['image_urls'])) {
                        $urls = explode(',', $flexible['image_urls']);
                        $image_url = trim($urls[0]);
                    }
                    
                    if (!empty($image_url)): ?>
                        <div class="mb-3">
                            <span class="badge bg-success fs-6">N° Pièce: <?= htmlspecialchars($flexible['numero_composition']) ?></span>
                        </div>
                        <img src="<?= htmlspecialchars($image_url) ?>" alt="Schéma du flexible" class="img-fluid"
                            style="max-height:70vh; border-radius:8px; box-shadow:0 2px 12px rgba(0,0,0,0.15);">
                    <?php else: ?>
                        <img src="assets/images/schemas/placeholder.png" alt="Aucune image disponible" class="img-fluid"
                            style="max-height:70vh; opacity:0.5;">
                        <div class="text-muted mt-2">Aucun schéma disponible pour cette référence.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
        // Empêche le scroll du dashboard quand le modal est ouvert
        document.body.classList.add('modal-open');
        function closeModal() {
            document.body.classList.remove('modal-open');
            window.location.href = '/Gestion-des-flexibles/public/dashboard';
        }

        function openAddPanneModal() {
            var modal = new bootstrap.Modal(document.getElementById('addPanneModal'));
            modal.show();
        }

        function openImageModal() {
            var modal = new bootstrap.Modal(document.getElementById('imageModal'));
            modal.show();
        }

        function deletePanne(panneId) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette panne ?')) {
                var form = document.createElement('form');
                form.method = 'POST';
                form.action = '/Gestion-des-flexibles/public/dashboard';

                var actionInput = document.createElement('input');
                actionInput.type = 'hidden';
                actionInput.name = 'action';
                actionInput.value = 'deletePanne';

                var panneIdInput = document.createElement('input');
                panneIdInput.type = 'hidden';
                panneIdInput.name = 'panne_id';
                panneIdInput.value = panneId;

                form.appendChild(actionInput);
                form.appendChild(panneIdInput);
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Fermer le modal avec la touche Echap
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>

</html>
