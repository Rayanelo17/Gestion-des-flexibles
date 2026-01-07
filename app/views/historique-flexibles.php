<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Historique des Flexibles Demandés - OCP Maintenance</title>
    <link href="/Gestion-des-flexibles/public/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/Gestion-des-flexibles/public/assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
            color: #cde6cd;
        }

        .main-content-ocp {
            flex: 1;
            padding: 20px 30px 30px 30px;
            background: #f5f5f5;
            min-height: 100vh;
        }

        .header-ocp {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            font-size: 1.1rem;
            color: #3a7636;
            font-weight: 500;
        }

        .header-ocp i {
            font-size: 1.2rem;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }

        .page-subtitle {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 20px;
        }

        /* Styles des statistiques supprimés */

        .table-history-card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .table-history-header {
            background: #f8f9fa;
            padding: 12px 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
        }

        .table-history-title {
            font-size: 0.95rem;
            font-weight: 500;
            color: #333;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-history-title i {
            color: #3a7636;
        }

        .table th {
            font-size: 0.8rem;
            font-weight: 500;
            color: #666;
            border-top: none;
            padding: 12px 15px;
        }

        .table td {
            font-size: 0.85rem;
            padding: 12px 15px;
            vertical-align: middle;
        }

        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }

        .pagination-info {
            font-size: 0.85rem;
            color: #666;
        }

        .pagination .page-link {
            color: #3a7636;
            border-color: #dee2e6;
            font-size: 0.85rem;
            padding: 0.4rem 0.75rem;
        }

        .pagination .page-item.active .page-link {
            background-color: #3a7636;
            border-color: #3a7636;
        }

        .search-form {
            margin-bottom: 20px;
        }

        .search-form .input-group {
            max-width: 400px;
        }

        .search-form .btn-outline-secondary {
            border-color: #ced4da;
            color: #6c757d;
        }

        .search-form .btn-outline-secondary:hover {
            background-color: #f8f9fa;
            color: #6c757d;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php require_once __DIR__ . '/sidebar.php'; ?>

        <!-- Main content -->
        <div class="main-content-ocp">
            <div class="header-ocp">
                <i class="bi bi-clock-history"></i>
                <span class="header-title">Historique des Flexibles Demandés</span>
            </div>

            <div class="page-title">Historique des Flexibles Demandés</div>
            <div class="page-subtitle">Consultez l'historique complet des demandes de flexibles</div>

            <!-- Statistiques supprimées comme demandé -->


            <!-- Formulaire de recherche et filtres -->
            <div class="card mb-4">
                <div class="card-body">
                    <form class="row g-3 align-items-center" method="GET">
                        <div class="col-md-4">
                            <input type="text" class="form-control" name="search"
                                value="<?= htmlspecialchars($search ?? '') ?>"
                                placeholder="Rechercher par engin, désignation, observations...">
                        </div>
                        <div class="col-md-3">
                            <input type="date" class="form-control" name="date_debut"
                                value="<?= htmlspecialchars($_GET['date_debut'] ?? '') ?>"
                                placeholder="Date début">
                        </div>
                        <div class="col-md-3">
                            <input type="date" class="form-control" name="date_fin"
                                value="<?= htmlspecialchars($_GET['date_fin'] ?? '') ?>"
                                placeholder="Date fin">
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="bi bi-search"></i> Filtrer
                                </button>
                                <a href="/Gestion-des-flexibles/public/historique-flexibles" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tableau des demandes -->
            <div class="card table-history-card mb-4">
                <div class="table-history-header">
                    <div class="table-history-title">
                        <i class="bi bi-cart-plus"></i>
                        Historique des demandes de flexibles
                        <span class="badge bg-primary ms-2"><?= $total_demandes ?></span>
                    </div>
                    <div class="d-flex gap-2">
                        <div class="btn-group" role="group">
                            <a href="/Gestion-des-flexibles/public/base_flexibles.php" class="btn btn-primary btn-sm" title="Gérer les demandes">
                                <i class="bi bi-gear"></i>
                                Gérer
                            </a>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Désignation</th>
                                <th>Engin</th>
                                <th>Qté demandée</th>
                                <th>Qté reçue</th>
                                <th>Date demande</th>
                                <th>Statut</th>
                                <th>Observations</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($demandes)): ?>
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        <i class="bi bi-inbox"></i>
                                        Aucune demande de flexible trouvée
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($demandes as $demande): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($demande['id']) ?></td>
                                        <td><?= htmlspecialchars($demande['designation']) ?></td>
                                        <td><?= htmlspecialchars($demande['engin'] ?? 'N/A') ?></td>
                                        <td>
                                            <span class="badge bg-info"><?= htmlspecialchars($demande['quantite_demandee']) ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success"><?= htmlspecialchars($demande['quantite_recue'] ?? '0') ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($demande['date_demande']) ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?= htmlspecialchars($demande['statut'] ?? 'En attente') ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($demande['observations']) ?></td>
                                        <td>
                                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal<?= $demande['id'] ?>">
                                                <i class="bi bi-eye"></i> Détails
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="pagination-container">
                <div class="pagination-info">
                    Affichage de <?= min(($page - 1) * $perPage + 1, $total) ?> à <?= min($page * $perPage, $total) ?> sur <?= $total ?> demandes
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $date_debut ? '&date_debut=' . urlencode($date_debut) : '' ?><?= $date_fin ? '&date_fin=' . urlencode($date_fin) : '' ?>" aria-label="Précédent">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $startPage + 4);
                        if ($endPage - $startPage < 4 && $startPage > 1) {
                            $startPage = max(1, $endPage - 4);
                        }
                        ?>

                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $date_debut ? '&date_debut=' . urlencode($date_debut) : '' ?><?= $date_fin ? '&date_fin=' . urlencode($date_fin) : '' ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $date_debut ? '&date_debut=' . urlencode($date_debut) : '' ?><?= $date_fin ? '&date_fin=' . urlencode($date_fin) : '' ?>" aria-label="Suivant">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Modals de détails pour chaque demande -->
    <?php foreach ($demandes as $demande): ?>
        <?php
        // Vérifier si un schéma existe dans parts_nb pour cette référence
        $hasSchema = false;
        $schemaData = null;
        if (!empty($demande['reference_flexible']) && $demande['reference_flexible'] !== 'N/A') {
            $stmt = $conn->prepare("SELECT image_url, numero_piece FROM parts_nb WHERE reference = ? AND image_url IS NOT NULL LIMIT 1");
            $stmt->execute([$demande['reference_flexible']]);
            $schemaData = $stmt->fetch();
            $hasSchema = !empty($schemaData) && !empty($schemaData['image_url']);
        }
        ?>
        
        <!-- Modal principal de détails -->
        <div class="modal fade" id="detailModal<?= $demande['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Détails de la demande #<?= htmlspecialchars($demande['id']) ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Informations générales</h6>
                                <p><strong>Désignation:</strong> <?= htmlspecialchars($demande['designation']) ?></p>
                                <p><strong>Part Nb:</strong> 
                                    <?php if (!empty($demande['reference_flexible']) && $demande['reference_flexible'] !== 'N/A'): ?>
                                        <?= htmlspecialchars($demande['reference_flexible']) ?>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </p>
                                <?php if ($hasSchema && $schemaData): ?>
                                    <p><strong>N° de pièce:</strong> <?= htmlspecialchars($schemaData['numero_piece']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <hr>
                        <div class="text-center">
                            <?php if ($hasSchema): ?>
                                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#viewSchemaModal<?= $demande['id'] ?>" data-bs-dismiss="modal">
                                    <i class="bi bi-eye"></i> Voir schéma
                                </button>
                            <?php else: ?>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSchemaModal<?= $demande['id'] ?>" data-bs-dismiss="modal">
                                    <i class="bi bi-plus-circle"></i> Ajouter schéma
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal d'ajout de schéma - Seulement si PAS de schéma -->
        <?php if (!$hasSchema): ?>
            <div class="modal fade" id="addSchemaModal<?= $demande['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="post" action="/Gestion-des-flexibles/public/add_schema_historique.php" enctype="multipart/form-data">
                            <div class="modal-header">
                                <h5 class="modal-title">Ajouter schéma pour la demande #<?= $demande['id'] ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" name="demande_id" value="<?= htmlspecialchars($demande['id']) ?>">
                                <input type="hidden" name="designation" value="<?= htmlspecialchars($demande['designation']) ?>">
                                
                                <div class="mb-3">
                                    <label for="reference_<?= $demande['id'] ?>" class="form-label">Référence flexible *</label>
                                    <input type="text" class="form-control" id="reference_<?= $demande['id'] ?>" name="reference" 
                                           value="<?= htmlspecialchars($demande['reference_flexible'] ?? '') ?>" 
                                           placeholder="Référence du flexible" required>
                                </div>
                                <div class="mb-3">
                                    <label for="schema_image_<?= $demande['id'] ?>" class="form-label">Image du schéma *</label>
                                    <input type="file" class="form-control" id="schema_image_<?= $demande['id'] ?>" name="schema_image" accept="image/*" required>
                                </div>
                                <div class="mb-3">
                                    <label for="numero_piece_<?= $demande['id'] ?>" class="form-label">Numéro de pièce *</label>
                                    <input type="text" class="form-control" id="numero_piece_<?= $demande['id'] ?>" name="numero_piece" placeholder="Numéro de la pièce" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Modal de visualisation de schéma - Seulement si schéma existe -->
        <?php if ($hasSchema && $schemaData): ?>
            <div class="modal fade" id="viewSchemaModal<?= $demande['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Schéma - <?= htmlspecialchars($demande['reference_flexible']) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <div class="mb-3">
                                <strong>N° de pièce:</strong> <?= htmlspecialchars($schemaData['numero_piece'] ?? 'Non défini') ?>
                            </div>
                            <img src="<?= htmlspecialchars($schemaData['image_url']) ?>" 
                                 class="img-fluid" 
                                 alt="Schéma <?= htmlspecialchars($demande['reference_flexible']) ?>"
                                 style="max-height: 70vh; border-radius: 8px; box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
</body>

<script src="/Gestion-des-flexibles/public/assets/js/bootstrap.bundle.min.js"></script>
</html>










