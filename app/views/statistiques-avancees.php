<?php include __DIR__ . '/../../includes/header.php'; ?>

<div class="main-content-ocp">
    <div class="header-ocp">
        <i class="bi bi-graph-up"></i>
        <span class="header-title">Statistiques Avancées des Flexibles</span>
    </div>
    
    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <form class="row g-3" method="GET">
                <div class="col-md-3">
                    <label class="form-label">Vue</label>
                    <select name="vue" class="form-select">
                        <option value="mois" <?= ($vue ?? 'mois') === 'mois' ? 'selected' : '' ?>>Par mois</option>
                        <option value="annee" <?= ($vue ?? 'mois') === 'annee' ? 'selected' : '' ?>>Par année</option>
                    </select>
                </div>
                <div class="col-md-3" id="filtre-mois" <?= ($vue ?? 'mois') === 'annee' ? 'style="display:none"' : '' ?>>
                    <label class="form-label">Mois</label>
                    <input type="month" name="mois" class="form-control" value="<?= htmlspecialchars($mois ?? date('Y-m')) ?>">
                </div>
                <div class="col-md-3" id="filtre-annee" <?= ($vue ?? 'mois') === 'mois' ? 'style="display:none"' : '' ?>>
                    <label class="form-label">Année</label>
                    <input type="number" name="annee" class="form-control" value="<?= htmlspecialchars($annee ?? date('Y')) ?>" min="2020" max="2030">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistiques globales -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body py-3">
                    <h5 class="text-primary"><?= $statsGlobales['total_demandes'] ?></h5>
                    <small>Total demandes</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body py-3">
                    <h5 class="text-info"><?= $statsGlobales['total_quantite_demandee'] ?></h5>
                    <small>Qté demandée</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body py-3">
                    <h5 class="text-success"><?= $statsGlobales['total_quantite_recue'] ?></h5>
                    <small>Qté reçue</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body py-3">
                    <h5 class="<?= $statsGlobales['taux_global'] < 50 ? 'text-danger' : 'text-success' ?>">
                        <?= $statsGlobales['taux_global'] ?>%
                    </h5>
                    <small>Taux couverture</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body py-3">
                    <h5 class="text-warning"><?= $statsGlobales['nombre_engins'] ?></h5>
                    <small>Engins</small>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card text-center">
                <div class="card-body py-3">
                    <h5 class="text-secondary"><?= $statsGlobales['nombre_types_flexibles'] ?></h5>
                    <small>Types flexibles</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques par désignation -->
    <div class="card mb-4">
        <div class="card-header">
            <h5><i class="bi bi-list-ul"></i> Statistiques par type de flexible</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Désignation</th>
                        <th>Qté demandée</th>
                        <th>Qté reçue</th>
                        <th>Taux couverture</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($statsDesignation as $stat): ?>
                    <tr>
                        <td><?= htmlspecialchars($stat['designation']) ?></td>
                        <td><span class="badge bg-info"><?= $stat['total_demande'] ?></span></td>
                        <td><span class="badge bg-success"><?= $stat['total_recu'] ?></span></td>
                        <td>
                            <span class="badge bg-<?= $stat['taux_couverture'] < 50 ? 'danger' : 'success' ?>">
                                <?= $stat['taux_couverture'] ?>%
                            </span>
                        </td>
                        <td>
                            <?php if ($stat['alerte']): ?>
                                <i class="bi bi-exclamation-triangle text-danger" title="Alerte: Taux < 50%"></i>
                            <?php else: ?>
                                <i class="bi bi-check-circle text-success" title="OK"></i>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top 5 et statistiques par engin -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-trophy"></i> Top 5 flexibles consommés</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($top5Flexibles as $index => $flexible): ?>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span><?= ($index + 1) ?>. <?= htmlspecialchars($flexible['designation']) ?></span>
                        <span class="badge bg-primary"><?= $flexible['total_consomme'] ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-truck"></i> Consommation par engin</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Engin</th>
                                <th>Consommation</th>
                                <th>Demandes</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($statsEngin as $stat): ?>
                            <tr>
                                <td><?= htmlspecialchars($stat['engin']) ?></td>
                                <td><span class="badge bg-success"><?= $stat['total_consommation'] ?></span></td>
                                <td><span class="badge bg-secondary"><?= $stat['nombre_demandes'] ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('select[name="vue"]').addEventListener('change', function() {
    const filtreMois = document.getElementById('filtre-mois');
    const filtreAnnee = document.getElementById('filtre-annee');
    
    if (this.value === 'mois') {
        filtreMois.style.display = 'block';
        filtreAnnee.style.display = 'none';
    } else {
        filtreMois.style.display = 'none';
        filtreAnnee.style.display = 'block';
    }
});
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>