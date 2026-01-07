<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Statistiques - OCP Maintenance</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .main-content-ocp {
            background: #f8fafb;
            min-height: 100vh;
            width: 100%;
            padding: 0 15px 15px 15px;
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 0.85rem;
        }

        .header-ocp {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 0 8px 0;
            border-bottom: 1px solid #e0e0e0;
            margin-bottom: 15px;
        }

        .header-ocp i {
            font-size: 0.9rem;
            color: #3a7636;
        }

        .header-ocp .header-title {
            font-size: 0.9rem;
            font-weight: 500;
            color: #222;
        }

        .dashboard-title {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 0.2rem;
            margin-top: 0.2rem;
            color: #222;
        }

        .dashboard-subtitle {
            font-size: 0.8rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }

        .card {
            border-radius: 6px;
            border: 1px solid #e0e0e0;
            margin-bottom: 12px;
        }

        .card-body {
            padding: 12px;
        }

        .card-header {
            padding: 10px 12px;
            background-color: #f8f9fa;
            border-bottom: 1px solid #e0e0e0;
        }

        .card-header h5 {
            font-size: 0.9rem;
            margin: 0;
            font-weight: 600;
        }

        /* Statistiques globales très compactes */
        .row.mb-4 .col-md-4 .card-body {
            padding: 10px;
        }

        .row.mb-4 .col-md-4 h6 {
            font-size: 0.7rem;
            margin-bottom: 6px;
        }

        .row.mb-4 .col-md-4 h2 {
            font-size: 1.1rem;
            margin-bottom: 4px;
        }

        .row.mb-4 .col-md-4 small {
            font-size: 0.65rem;
        }

        /* Graphiques compacts */
        canvas {
            max-height: 200px !important;
        }

        /* Formulaire de filtres très compact */
        .form-label {
            font-size: 0.8rem;
            margin-bottom: 3px;
        }

        .form-select {
            font-size: 0.8rem;
            padding: 5px 8px;
        }

        .btn {
            font-size: 0.8rem;
            padding: 5px 10px;
        }

        .row.g-3 {
            --bs-gutter-x: 0.75rem;
            --bs-gutter-y: 0.75rem;
        }

        /* Styles pour les statistiques */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 6px;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.08);
            border-left: 2px solid #3a7636;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 0.75rem;
            color: #666;
            margin: 0 0 6px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card .value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #3a7636;
            margin: 0;
            line-height: 1;
        }

        .stat-card .subtitle {
            font-size: 0.7rem;
            color: #999;
            margin: 4px 0 0 0;
        }

        .charts-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            height: 400px;
            display: flex;
            flex-direction: column;
        }

        .chart-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #3a7636;
            margin: 0 0 5px 0;
        }

        .chart-subtitle {
            font-size: 0.85rem;
            color: #666;
            margin: 0 0 15px 0;
        }

        .chart-wrapper {
            flex: 1;
            position: relative;
            min-height: 300px;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .table-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #3a7636;
            margin: 0 0 20px 0;
        }

        .table {
            margin: 0;
        }

        .table th {
            background-color: #f8f9fa;
            border: none;
            padding: 15px;
            font-weight: 600;
            color: #333;
        }

        .table td {
            border: none;
            padding: 15px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .progress {
            height: 8px;
            border-radius: 4px;
        }

        .progress-bar {
            background-color: #3a7636;
        }

        @media (max-width: 1200px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stats-cards {
                grid-template-columns: 1fr;
                gap: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <?php include __DIR__ . '/sidebar.php'; ?>

        <!-- Main content -->
        <div class="main-content-ocp">
            <div class="header-ocp">
                <i class="bi bi-columns-gap"></i>
                <span class="header-title">Gestion des Flexibles Hydrauliques</span>
            </div>
            <div class="dashboard-title">Statistiques de Consommation</div>
            <div class="dashboard-subtitle">Analyse détaillée des consommations - OCP Maintenance</div>

            <!-- Filtres -->
            <div class="card mb-4">
                <div class="card-body">
                    <form class="row g-3" method="GET">
                        <div class="col-md-3">
                            <label class="form-label">Vue</label>
                            <select name="vue" class="form-select">
                                <option value="annee" <?= ($vue ?? 'annee') === 'annee' ? 'selected' : '' ?>>Par année</option>
                                <option value="mois" <?= ($vue ?? 'annee') === 'mois' ? 'selected' : '' ?>>Par mois</option>
                            </select>
                        </div>
                        <div class="col-md-4" id="filtre-mois" <?= ($vue ?? 'annee') === 'annee' ? 'style="display:none"' : '' ?>>
                            <label class="form-label">Mois</label>
                            <select name="mois" class="form-select">
                                <?php
                                for ($i = 11; $i >= 0; $i--) {
                                    $date = date('Y-m', strtotime("-$i months"));
                                    $dateLabel = date('F Y', strtotime("-$i months"));
                                    $selected = ($mois ?? date('Y-m')) === $date ? 'selected' : '';
                                    echo "<option value='$date' $selected>$dateLabel</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4" id="filtre-annee" <?= ($vue ?? 'annee') === 'mois' ? 'style="display:none"' : '' ?>>
                            <label class="form-label">Année</label>
                            <select name="annee" class="form-select">
                                <?php
                                $annee_courante = date('Y');
                                for ($y = $annee_courante; $y >= 2020; $y--) {
                                    $selected = ($annee ?? $annee_courante) == $y ? 'selected' : '';
                                    echo "<option value='$y' $selected>$y</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-funnel"></i> Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Statistiques globales -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <h6 class="text-muted mb-2">Total Flexibles Consommés</h6>
                            <h2 class="text-primary mb-1"><?= $statistiquesGlobales['total_quantite_recue'] ?? 0 ?></h2>
                            <small class="text-muted">Ce <?= ($vue ?? 'mois') === 'mois' ? 'mois-ci' : 'année' ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <h6 class="text-muted mb-2">Engin le Plus Consommateur</h6>
                            <h2 class="text-success mb-1" style="font-size: 1.5rem; line-height: 1.2;">
                                <?= !empty($consommationParEngin) ? htmlspecialchars($consommationParEngin[0]['engin']) : 'N/A' ?>
                            </h2>
                            <small class="text-muted">
                                <?= !empty($consommationParEngin) ? $consommationParEngin[0]['total_consomme'] . ' flexibles ce ' . (($vue ?? 'mois') === 'mois' ? 'mois' : 'année') : '0 flexible' ?>
                            </small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center d-flex flex-column justify-content-center">
                            <h6 class="text-muted mb-2">Flexible le Plus Demandé</h6>
                            <h2 class="text-warning mb-1" style="font-size: 1.2rem; line-height: 1.1; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                <?= !empty($top5Flexibles) ? htmlspecialchars($top5Flexibles[0]['designation']) : 'N/A' ?>
                            </h2>
                            <small class="text-muted">
                                <?= !empty($top5Flexibles) ? $top5Flexibles[0]['total_consomme'] . ' unités ce ' . (($vue ?? 'mois') === 'mois' ? 'mois' : 'année') : '0 unité' ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Graphiques -->
            <div class="row mb-4">
                <!-- Histogramme - Consommation par Engin -->
                <div class="col-md-6">
       
             <div class="card">
                        <div class="card-header">
                            <h5>Consommation par Engin</h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($consommationParEngin)): ?>
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-bar-chart" style="font-size: 2rem;"></i>
                                    <p>Aucune donnée disponible</p>
                                </div>
                            <?php else: ?>
                                <canvas id="chartEngins" height="300"></canvas>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Diagramme circulaire - Top 5 Flexibles -->
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Top 5 Flexibles les Plus Consommés</h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($top5Flexibles)): ?>
                                <div class="text-center text-muted py-4">
                                    <i class="bi bi-pie-chart" style="font-size: 2rem;"></i>
                                    <p>Aucune donnée disponible</p>
                                </div>
                            <?php else: ?>
                                <canvas id="chartFlexibles" height="300"></canvas>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Évolution mensuelle -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Évolution de la Consommation</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($evolutionMensuelle)): ?>
                        <div class="text-center text-muted py-4">
                            <i class="bi bi-graph-up" style="font-size: 2rem;"></i>
                            <p>Aucune donnée disponible</p>
                        </div>
                    <?php else: ?>
                        <canvas id="chartEvolution" height="100"></canvas>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Configuration des couleurs
        const colors = ['#3a7636', '#28a745', '#17a2b8', '#ffc107', '#dc3545'];

        // Histogramme - Consommation par Engin
        <?php if (!empty($consommationParEngin)): ?>
        const ctxEngins = document.getElementById('chartEngins').getContext('2d');
        new Chart(ctxEngins, {
            type: 'bar',
            data: {
                labels: <?= json_encode($labelsEngins) ?>,
                datasets: [{
                    label: 'Quantité Consommée',
                    data: <?= json_encode($dataEngins) ?>,
                    backgroundColor: '#3a7636',
                    borderColor: '#2e5d2b',
                    borderWidth: 1
                }]
            },
            options: {
       
         responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        <?php endif; ?>

        // Diagramme circulaire - Top 5 Flexibles
        <?php if (!empty($top5Flexibles)): ?>
        const ctxFlexibles = document.getElementById('chartFlexibles').getContext('2d');
        new Chart(ctxFlexibles, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($labelsFlexibles) ?>,
                datasets: [{
                    data: <?= json_encode($dataFlexibles) ?>,
                    backgroundColor: colors,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                size: 10
                            },
                            padding: 8,
                            boxWidth: 12,
                            boxHeight: 12
                        }
                    }
                }
            }
        });
        <?php endif; ?>

        // Graphique linéaire - Évolution mensuelle
        <?php if (!empty($evolutionMensuelle)): ?>
        const ctxEvolution = document.getElementById('chartEvolution').getContext('2d');
        new Chart(ctxEvolution, {
            type: 'line',
            data: {
                labels: <?= json_encode($labelsEvolution) ?>,
                datasets: [{
                    label: 'Consommation',
                    data: <?= json_encode($dataEvolution) ?>,
                    borderColor: '#3a7636',
                    backgroundColor: 'rgba(58, 118, 54, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        <?php endif; ?>

        // Gestion des filtres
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
</body>

</html>









