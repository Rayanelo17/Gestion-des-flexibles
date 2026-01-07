<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Historique des pannes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/Gestion-des-flexibles/public/assets/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar-ocp {
            background: #3a7636;
            min-height: 100vh;
            width: 200px;
            color: #fff;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            flex-direction: column;
            font-size: 13px;
        }

        .sidebar-ocp .logo {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.95rem;
            font-weight: bold;
            margin-bottom: 4px;
            margin-top: 18px;
        }

        .sidebar-ocp .logo i {
            font-size: 0.8rem;
        }

        .sidebar-ocp .subtitle {
            font-size: 0.8rem;
            color: #cde6cd;
            margin-bottom: 8px;
            margin-left: 2px;
        }

        .sidebar-ocp .nav-title {
            font-size: 0.7rem;
            color: #cde6cd;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 3px;
            margin-top: 5px;
            margin-left: 2px;
        }

        .sidebar-ocp .nav-link {
            color: #fff;
            font-size: 0.95rem;
            padding: 5px 0 5px 7px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s;
            margin-bottom: 1px;
            white-space: nowrap;
        }

        .sidebar-ocp .nav-link:hover,
        .sidebar-ocp .nav-link.active {
            background: #2e5d2b;
            color: #fff;
            text-decoration: none;
        }

        .sidebar-ocp .nav-link i {
            font-size: 0.9rem;
        }

        .sidebar-ocp .sidebar-footer {
            margin-top: auto;
            padding-bottom: 10px;
            margin-left: 2px;
        }

        .sidebar-ocp .sidebar-footer .small {
            color: #cde6cd;
            font-size: 0.75rem;
            margin-bottom: 2px;
        }

        .sidebar-ocp .sidebar-footer a {
            color: #fff;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
            transition: color 0.2s;
        }

        .sidebar-ocp .sidebar-footer a:hover {
            color: #e6e6e6;
        }

        .sidebar-ocp hr {
            border-color: #cde6cd;
            opacity: 0.3;
            margin: 5px 0;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <div class="main-content-ocp w-100 p-4">
            <div class="card p-4"
                style="border-radius: 24px; box-shadow: 0 4px 24px rgba(0,0,0,0.06); background: #f6f8fa; border: none;">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-columns-gap fs-4 me-2"></i>
                    <span class="fw-bold fs-5">Gestion des Flexibles Hydrauliques</span>
                </div>
                <div class="fs-3 fw-bold mb-1">Historique des pannes</div>
                <div class="text-muted mb-4">Suivi détaillé des pannes par engin et par jour</div>

                <!-- Statistiques -->
                <div class="row mb-4 g-3">
                    <div class="col-md-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="text-muted small">Total pannes</div>
                                <div class="fw-bold fs-3"><?= $total_pannes ?></div>
                                <div class="text-danger small"><i class="bi bi-exclamation-triangle"></i> Pannes
                                    enregistrées</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="text-muted small">En cours</div>
                                <div class="fw-bold fs-3"><?= $en_cours ?></div>
                                <div class="text-warning small"><i class="bi bi-clock"></i> Réparations actives</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="text-muted small">Réparées</div>
                                <div class="fw-bold fs-3"><?= $reparees ?></div>
                                <div class="text-success small"><i class="bi bi-key"></i> Pannes résolues</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <div class="text-muted small">Temps total</div>
                                <div class="fw-bold fs-3"><?= number_format($temps_total, 1, '.', '') ?>h</div>
                                <div class="small"><i class="bi bi-calendar3"></i> Heures de réparation</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filtres -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form class="row g-2 align-items-center" method="get">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="search"
                                    value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                                    placeholder="Rechercher par engin, description, technicien...">
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="engin_id" onchange="this.form.submit()">
                                    <option value="">Tous les engins</option>
                                    <?php foreach ($engins as $e): ?>
                                        <option value="<?= $e['id'] ?>" <?= isset($_GET['engin_id']) && $_GET['engin_id'] == $e['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($e['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" name="periode" onchange="this.form.submit()">
                                    <option value="">Tout</option>
                                    <option value="today" <?= (isset($_GET['periode']) && $_GET['periode'] === 'today') ? 'selected' : '' ?>>Aujourd'hui</option>
                                    <option value="month" <?= (isset($_GET['periode']) && $_GET['periode'] === 'month') ? 'selected' : '' ?>>Ce mois</option>
                                    <option value="year" <?= (isset($_GET['periode']) && $_GET['periode'] === 'year') ? 'selected' : '' ?>>Cette année</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Historique détaillé -->
                <div class="card">
                    <div class="card-body">
                        <div class="fw-bold mb-3">Historique détaillé</div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Date/Heure</th>
                                        <th>Engin</th>
                                        <th>Position</th>
                                        <th>Description</th>
                                        <th>Durée</th>
                                        <th>Technicien</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pannes as $panne): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($panne['date_panne']) ?></td>
                                            <td><?= htmlspecialchars($panne['engin']) ?></td>
                                            <td><?= htmlspecialchars($panne['position']) ?></td>
                                            <td><?= htmlspecialchars($panne['description']) ?></td>
                                            <td><span
                                                    class="badge bg-light text-dark"><?= htmlspecialchars($panne['heures_reparation']) ?>h</span>
                                            </td>
                                            <td><?= htmlspecialchars($panne['technicien']) ?></td>
                                            <td>
                                                <?php
                                                $statut = $panne['statut'] ?? 'Réparé';
                                                if ($statut === 'Réparé' || $statut === 'Terminé') {
                                                    echo '<span class="badge bg-success">Réparé</span>';
                                                } elseif ($statut === 'En cours' || $statut === 'Active' || $statut === 'Actif') {
                                                    echo '<span class="badge bg-warning text-dark">En cours</span>';
                                                } elseif ($statut === 'En attente') {
                                                    echo '<span class="badge bg-secondary">En attente</span>';
                                                } else {
                                                    echo '<span class="badge bg-light text-dark">' . htmlspecialchars($statut) . '</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button class="btn btn-primary btn-sm" onclick="editPanne(<?= $panne['id'] ?>)" title="Modifier">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger btn-sm" onclick="deletePanne(<?= $panne['id'] ?>)" title="Supprimer">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Modal de modification de panne -->
    <div class="modal fade" id="editPanneModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier la panne</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editPanneForm" method="post" action="/Gestion-des-flexibles/public/historique-pannes">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="editPanne">
                        <input type="hidden" name="panne_id" id="edit_panne_id">

                        <div class="mb-3">
                            <label for="edit_date_panne" class="form-label">Date/Heure de la panne</label>
                            <input type="datetime-local" class="form-control" id="edit_date_panne" name="date_panne" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="edit_heures_reparation" class="form-label">Heures de réparation</label>
                            <input type="number" class="form-control" id="edit_heures_reparation" name="heures_reparation" step="0.1" min="0" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_technicien" class="form-label">Technicien</label>
                            <input type="text" class="form-control" id="edit_technicien" name="technicien" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_statut" class="form-label">Statut</label>
                            <select class="form-control" id="edit_statut" name="statut" required>
                                <option value="En cours">En cours</option>
                                <option value="Réparé">Réparé</option>
                                <option value="En attente">En attente</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Modifier</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function editPanne(panneId) {
        // Récupérer les données de la panne via AJAX ou depuis le DOM
        fetch('/Gestion-des-flexibles/public/historique-pannes?action=getPanne&id=' + panneId)
            .then(response => response.json())
            .then(data => {
                document.getElementById('edit_panne_id').value = data.id;
                document.getElementById('edit_date_panne').value = data.date_panne.replace(' ', 'T');
                document.getElementById('edit_description').value = data.description;
                document.getElementById('edit_heures_reparation').value = data.heures_reparation;
                document.getElementById('edit_technicien').value = data.technicien;
                document.getElementById('edit_statut').value = data.statut || 'Réparé';
                
                new bootstrap.Modal(document.getElementById('editPanneModal')).show();
            });
    }

    function deletePanne(panneId) {
        if (confirm('Êtes-vous sûr de vouloir supprimer cette panne ?')) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.action = '/Gestion-des-flexibles/public/historique-pannes';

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
    </script>
</body>

</html>
