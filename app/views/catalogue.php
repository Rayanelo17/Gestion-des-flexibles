<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Catalogue des Flexibles Hydrauliques</title>
    <link href="/Gestion-des-flexibles/public/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/Gestion-des-flexibles/public/assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        html,
        body {
            overflow-y: hidden !important;
            height: 100vh;
        }

        .main-content-ocp {
            max-height: 100vh;
            overflow: hidden;
        }
    </style>
</head>

<body style="min-height:100vh;">
    <div class="d-flex" style="min-height:100vh;">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <div class="main-content-ocp w-100" style="display: flex; flex-direction: column; min-height: 100vh;">
            <div class="bg-white px-4 pb-2 mb-3"
                style="border-bottom:1.5px solid #e0e0e0; margin-top:0 !important; padding-top:0;">
                <div class="d-flex align-items-center mb-1" style="gap:12px;">
                    <i class="bi bi-box-seam text-success" style="font-size:2.1rem;"></i>
                    <span style="font-size:2.1rem; font-weight:700; color:#111;">Catalogue des Flexibles
                        Hydrauliques</span>
                </div>
                <div style="font-size:1.08rem; color:#6c757d; margin-left:2.7rem; margin-top:-2px;">Système hydraulique
                    - Référencement technique OCP</div>
            </div>
            <form method="get" class="catalogue-search-bar">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control border-start-0" name="q"
                        placeholder="Rechercher par référence ou description..."
                        value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                </div>
            </form>
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_GET['success']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_GET['error']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <div style="flex:1 1 auto; padding-top:4px;">
                <div class="card catalogue-card fade-in">
                    <div class="card-body p-4">
                        <div class="catalogue-block-title mb-2">Références techniques</div>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>N°</th>
                                        <th>Référence</th>
                                        <th>Description</th>
                                        <th>Engin</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $search = strtolower($_GET['q'] ?? '');
                                    $filtered = array_filter($flexiblesPage, function ($f) use ($search) {
                                        return $search === '' ||
                                            strpos(strtolower($f['reference']), $search) !== false ||
                                            strpos(strtolower($f['description']), $search) !== false ||
                                            strpos(strtolower($f['engin_nom']), $search) !== false;
                                    });
                                    $i = 1 + (($page - 1) * $perPage);
                                    foreach ($filtered as $item): ?>
                                        <tr class="table-row-hover">
                                            <td><?= $i++ ?></td>
                                            <td><span
                                                    class="text-success fw-bold"><?= htmlspecialchars($item['reference']) ?></span>
                                            </td>
                                            <td><?= htmlspecialchars($item['description']) ?></td>
                                            <td><?= htmlspecialchars($item['engin_nom']) ?></td>
                                            <td>
                                                <?php
                                                // Vérifier s'il y a une image
                                                $hasImage = (isset($schemas[$item['reference']]) && !empty($schemas[$item['reference']]['image_url'])) || 
                                                            (!empty($item['image_url']));
                                                ?>

                                                <?php if ($hasImage): ?>
                                                    <div class="btn-group" role="group">
                                                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modal<?= $item['reference'] ?>">
                                                            <i class="bi bi-eye"></i> Voir schéma
                                                        </button>
                                                        <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#editSchemaModal<?= $item['reference'] ?>">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                    </div>
                                                <?php else: ?>
                                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSchemaModal<?= $item['reference'] ?>">
                                                        <i class="bi bi-plus-circle"></i> Ajouter schéma
                                                    </button>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($filtered)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Aucune référence trouvée.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Modals pour chaque flexible -->
                <?php foreach ($filtered as $item): ?>
                    <?php
                    // Recalculer hasImage pour chaque item
                    $hasImage = (isset($schemas[$item['reference']]) && !empty($schemas[$item['reference']])) || 
                                (!empty($item['image_url']));
                    ?>
                    
                    <?php if ($hasImage): ?>
                        <div class="modal fade" id="modal<?= $item['reference'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Schéma - <?= htmlspecialchars($item['reference']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center">
                                        <div class="mb-3">
                                            <strong>N° de pièce:</strong> 
                                            <?php 
                                            $numeroPiece = 'Non défini';
                                            
                                            // 1. Priorité: numero_piece de parts_nb
                                            if (!empty($item['numero_piece'])) {
                                                $numeroPiece = $item['numero_piece'];
                                            }
                                            // 2. Si pas trouvé, chercher numero_composition de flexibles
                                            elseif (!empty($item['numero_composition'])) {
                                                $numeroPiece = $item['numero_composition'];
                                            }
                                            // 3. Si pas trouvé, chercher dans schemas
                                            elseif (isset($schemas[$item['reference']]) && !empty($schemas[$item['reference']]['numero_piece'])) {
                                                $numeroPiece = $schemas[$item['reference']]['numero_piece'];
                                            }
                                            
                                            echo htmlspecialchars($numeroPiece);
                                            ?>
                                        </div>
                                        <?php 
                                        $imageUrl = '';
                                        if (isset($schemas[$item['reference']]) && !empty($schemas[$item['reference']]['image_url'])) {
                                            $imageUrl = $schemas[$item['reference']]['image_url'];
                                        } elseif (!empty($item['image_url'])) {
                                            $imageUrl = $item['image_url'];
                                        }
                                        
                                        if (!empty($imageUrl)): ?>
                                            <img src="<?= htmlspecialchars($imageUrl) ?>" 
                                                 class="img-fluid" 
                                                 alt="Schéma <?= htmlspecialchars($item['reference']) ?>"
                                                 style="max-height: 70vh; border-radius: 8px; box-shadow: 0 2px 12px rgba(0,0,0,0.15);">
                                        <?php else: ?>
                                            <div class="text-muted">Aucune image disponible</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            
            <!-- Modals d'ajout de schéma pour les références sans schéma -->
            <?php foreach ($filtered as $item): ?>
                <?php
                // Recalculer hasImage pour chaque item
                $hasImage = (isset($schemas[$item['reference']]) && !empty($schemas[$item['reference']])) || 
                            (!empty($item['image_url']));
                ?>
                
                <?php if (!$hasImage): ?>
                    <div class="modal fade" id="addSchemaModal<?= $item['reference'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="post" action="/Gestion-des-flexibles/public/add_schema.php" enctype="multipart/form-data">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Ajouter un schéma pour <?= htmlspecialchars($item['reference']) ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="reference" value="<?= htmlspecialchars($item['reference']) ?>">
                                        <div class="mb-3">
                                            <label for="schema_image_<?= $item['reference'] ?>" class="form-label">Image du schéma *</label>
                                            <input type="file" class="form-control" id="schema_image_<?= $item['reference'] ?>" name="schema_image" accept="image/*" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="numero_piece_<?= $item['reference'] ?>" class="form-label">Numéro de pièce *</label>
                                            <input type="text" class="form-control" id="numero_piece_<?= $item['reference'] ?>" name="numero_piece" placeholder="Numéro de la pièce" required>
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
            <?php endforeach; ?>
            <?php if ($totalPages > 1): ?>
                <div class="catalogue-pagination-bottom" style="margin-top:auto;">
                    <nav aria-label="Pagination catalogue" class="mt-3">
                        <ul class="pagination justify-content-center">
                            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                <li class="page-item<?= $p === $page ? ' active' : '' ?>">
                                    <a class="page-link"
                                        href="?page=<?= $p ?><?= isset($_GET['q']) ? '&q=' . urlencode($_GET['q']) : '' ?>">
                                        <?= $p ?> </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <!-- Modal d'ajout/modification de schéma -->
    <?php foreach ($filtered as $item): ?>
        <div class="modal fade" id="editSchemaModal<?= $item['reference'] ?>" tabindex="-1" aria-labelledby="editSchemaModalLabel<?= $item['reference'] ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="post" action="/Gestion-des-flexibles/public/update_schema.php" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editSchemaModalLabel<?= $item['reference'] ?>">Modifier le schéma pour <?= htmlspecialchars($item['reference']) ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="reference" value="<?= htmlspecialchars($item['reference']) ?>">
                            <div class="mb-3">
                                <label for="schema_image_edit_<?= $item['reference'] ?>" class="form-label">Nouvelle image du schéma (optionnel)</label>
                                <input type="file" class="form-control" id="schema_image_edit_<?= $item['reference'] ?>" name="schema_image" accept="image/*">
                                <small class="text-muted">Laissez vide pour conserver l'image actuelle</small>
                            </div>
                            <div class="mb-3">
                                <label for="numero_piece_edit_<?= $item['reference'] ?>" class="form-label">Numéro de pièce</label>
                                <input type="text" class="form-control" id="numero_piece_edit_<?= $item['reference'] ?>" name="numero_piece" 
                                       value="<?= htmlspecialchars($item['numero_piece'] ?? $item['numero_composition'] ?? '') ?>" 
                                       placeholder="Numéro de la pièce">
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
    <?php endforeach; ?>
    <script src="/Gestion-des-flexibles/public/assets/js/bootstrap.bundle.min.js"></script>
    <script>
        function zoomSchema(imgId, delta) {
            var img = document.getElementById(imgId);
            if (!img) return;
            var current = parseFloat(img.getAttribute('data-zoom') || '1');
            var next = Math.max(0.5, Math.min(3, current + delta));
            img.style.transform = 'scale(' + next + ')';
            img.setAttribute('data-zoom', next);
            var label = document.getElementById('zoomLabel' + imgId.replace('img', ''));
            if (label) label.textContent = Math.round(next * 100) + '%';
        }
    </script>
    <!-- Activation tooltips Bootstrap pour les points du schéma -->
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
    });
</body>

</html>





















