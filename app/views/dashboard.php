<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Tableau de bord - OCP Maintenance</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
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
            /* 40% de la taille initiale (2.2rem * 0.4) */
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
            padding: 0 32px 32px 32px;
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 1.08rem;
        }

        .header-ocp {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 24px 0 10px 0;
            border-bottom: 1px solid #e0e0e0;
            margin-bottom: 18px;
        }

        .header-ocp i {
            font-size: 1.2rem;
            color: #3a7636;
        }

        .header-ocp .header-title {
            font-size: 1.13rem;
            font-weight: 500;
            color: #222;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .dashboard-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.2rem;
            margin-top: 0.5rem;
            color: #222;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .dashboard-subtitle {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 1.5rem;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .card {
            border-radius: 12px;
            border: 1px solid #e0e0e0;
        }

        .table thead th {
            font-size: 1.01rem;
            font-weight: 600;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .stats-row {
            display: flex;
            gap: 24px;
            margin-bottom: 2.5rem;
        }

        .stats-card {
            flex: 1 1 0;
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 18px 20px 14px 20px;
            min-width: 180px;
            min-height: 90px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .stats-title-row {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 0.98rem;
            font-weight: 500;
            margin-bottom: 2px;
        }

        .stats-icon {
            font-size: 1.1rem;
            margin-left: 2px;
        }

        .stats-total {
            color: #222;
        }

        .stats-attente {
            color: #d39e00;
        }

        .stats-actif {
            color: #2e7d32;
        }

        .stats-termine {
            color: #1565c0;
        }

        .stats-number {
            font-size: 1.35rem;
            font-weight: bold;
            margin-bottom: 0;
            margin-top: 2px;
        }

        .stats-sub {
            font-size: 0.93rem;
            color: #6c757d;
            margin-top: 0;
        }

        .table-history {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            padding: 18px 18px 8px 18px;
            margin-bottom: 2rem;
        }

        .table-history-title {
            font-size: 1.18rem;
            font-weight: 600;
            margin-bottom: 12px;
            color: #222;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .table-history .table {
            margin-bottom: 0;
            font-size: 1.01rem;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .table-history .table th {
            color: #222;
            font-weight: 600;
            font-size: 1.01rem;
            background: none;
            border-bottom: 1.5px solid #e0e0e0;
        }

        .table-history .table td {
            vertical-align: middle;
            background: none;
            border-bottom: 1px solid #f2f2f2;
            font-size: 1.01rem;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.97rem;
            font-weight: 500;
            border-radius: 8px;
            padding: 3px 12px 3px 8px;
            margin-right: 6px;
        }

        .badge-actif {
            background: #2e7d32;
            color: #fff;
        }

        .badge-attente {
            background: #ffe0a3;
            color: #d39e00;
            border: 1px solid #ffd180;
        }

        .badge-termine {
            background: #1565c0;
            color: #fff;
        }

        .badge-status i {
            font-size: 1.1em;
        }

        .select-status {
            border-radius: 7px;
            border: 1px solid #e0e0e0;
            padding: 3px 10px;
            font-size: 0.97rem;
            min-width: 110px;
            background: #fff;
            color: #222;
            margin-right: 4px;
        }

        .btn-details,
        .btn-modifier {
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            background: #fff;
            color: #222;
            font-size: 0.97rem;
            padding: 4px 14px 4px 10px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: background 0.2s, color 0.2s;
            margin-right: 4px;
        }

        .btn-details:hover,
        .btn-modifier:hover {
            background: #f2f2f2;
            color: #1565c0;
            text-decoration: none;
        }

        .search-history {
            float: right;
            margin-bottom: 10px;
        }

        .search-history input {
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            padding: 5px 12px;
            font-size: 0.97rem;
            min-width: 220px;
        }

        .badge-temps {
            background: #e6f4ea;
            color: #2e7d32;
            border-radius: 8px;
            font-size: 0.97rem;
            font-weight: 500;
            padding: 3px 12px;
            display: inline-block;
            min-width: 90px;
            text-align: center;
        }

        .badge-temps.termine {
            background: #e3edfa;
            color: #1565c0;
        }

        /* Ajout styles compacts pour le tableau historique */
        .card.table-history-card {
            border-radius: 0;
            border: none;
            padding: 0;
            background: #fff;
            margin-top: 10px;
            box-shadow: none;
            width: 100%;
            max-width: 100vw;
        }

        .table-history-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0;
            padding: 0 4px;
        }

        .table-history-title {
            font-size: 0.93rem;
            color: #222;
            font-family: inherit;
            font-weight: 500;
            margin-bottom: 0;
        }

        .search-history {
            width: 150px;
            margin-bottom: 0;
        }

        .search-history input {
            border-radius: 3px;
            border: 1px solid #e0e0e0;
            padding: 2px 6px;
            font-size: 0.85rem;
            min-width: 100%;
            background: #fafbfc;
            height: 22px;
        }

        .table-history {
            background: #fff;
            border-radius: 0;
            border: none;
            padding: 0;
            margin-bottom: 0;
            width: 100%;
        }

        .table-history .table {
            margin-bottom: 0;
            background: #fff;
            width: 100%;
            table-layout: fixed;
        }

        .table-history th,
        .table-history td {
            font-weight: 400;
            color: #222;
            background: #fff;
            border-bottom: 1px solid #e0e0e0;
            font-size: 0.92rem;
            font-family: inherit;
            padding: 10px 10px;
            vertical-align: middle;
            white-space: nowrap;
            overflow: visible;
            text-overflow: unset;
        }

        .table-history th {
            padding-top: 13px;
            padding-bottom: 13px;
        }

        .table-history td {
            height: 36px;
        }

        .table-history th:nth-child(1),
        .table-history td:nth-child(1) {
            min-width: 110px;
            max-width: 150px;
        }

        .table-history th:nth-child(2),
        .table-history td:nth-child(2) {
            min-width: 90px;
            max-width: 120px;
        }

        .table-history th:nth-child(3),
        .table-history td:nth-child(3) {
            min-width: 90px;
            max-width: 120px;
        }

        .table-history th:nth-child(4),
        .table-history td:nth-child(4) {
            min-width: 110px;
            max-width: 150px;
        }

        .table-history th:nth-child(5),
        .table-history td:nth-child(5) {
            min-width: 110px;
            max-width: 150px;
        }

        .table-history th:nth-child(6),
        .table-history td:nth-child(6) {
            min-width: 150px;
            max-width: 200px;
            padding-left: 18px;
            padding-right: 18px;
        }

        .table-history th:nth-child(7),
        .table-history td:nth-child(7) {
            min-width: 110px;
            max-width: 140px;
            padding-left: 14px;
            padding-right: 14px;
        }

        .table-history th:nth-child(8),
        .table-history td:nth-child(8) {
            min-width: 120px;
            max-width: 150px;
            padding-left: 14px;
            padding-right: 14px;
        }

        .table-history th:nth-child(9),
        .table-history td:nth-child(9) {
            min-width: 80px;
            max-width: 100px;
        }

        .table-history th:nth-child(10),
        .table-history td:nth-child(10) {
            min-width: 100px;
            max-width: 130px;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            font-size: 0.81rem;
            font-weight: 500;
            border-radius: 3px;
            padding: 0 4px 0 2px;
            margin-right: 1px;
            min-width: 0;
            height: 26px;
        }

        .badge-actif {
            background: #43b26c;
            color: #fff;
        }

        .badge-attente {
            background: #f7d98c;
            color: #7a5c00;
        }

        .badge-termine {
            background: #2d6cdf;
            color: #fff;
        }

        .badge-temps {
            background: #43b26c;
            color: #fff;
            border-radius: 3px;
            font-size: 0.81rem;
            font-weight: 500;
            padding: 0 5px;
            display: inline-flex;
            align-items: center;
            min-width: 45px;
            text-align: center;
            gap: 2px;
            height: 26px;
        }

        .badge-temps.termine {
            background: #2d6cdf;
            color: #fff;
        }

        .badge-temps.attente {
            background: #f7f7f7;
            color: #aaa;
        }

        .badge-temps i {
            font-size: 0.85em;
            margin-right: 0.5px;
        }

        .btn-details,
        .btn-modifier {
            display: inline-flex;
            align-items: center;
            gap: 1px;
            font-size: 0.81rem;
            border: none;
            background: none;
            color: #222;
            padding: 0 3px;
            border-radius: 2px;
            transition: background 0.2s, color 0.2s;
            margin-right: 0.5px;
            font-weight: 500;
            height: 26px;
        }

        .btn-details:hover,
        .btn-modifier:hover {
            background: #f2f2f2;
            color: #1565c0;
            text-decoration: none;
        }

        .select-status {
            border-radius: 2px;
            border: 1px solid #e0e0e0;
            font-size: 0.81rem;
            padding: 0 2px;
            margin-left: 1px;
            background: #fff;
            display: inline-block;
            vertical-align: middle;
            height: 26px;
            min-width: 40px;
        }

        .badge.bg-light {
            border-radius: 2px !important;
            font-size: 0.81rem !important;
            padding: 0 4px !important;
            height: 26px;
            display: inline-flex;
            align-items: center;
        }

        .status-cell {
            display: inline-flex;
            align-items: center;
            gap: 1px;
            white-space: nowrap;
            height: 26px;
        }

        /* Supprimer les styles inutilisés liés aux anciens boutons et menus déroulants */

        /* Améliorations visuelles et responsive */
        .table th a {
            transition: color 0.2s;
        }

        .table th a:hover {
            color: #3a7636 !important;
        }

        .btn-group .btn {
            margin-right: 2px;
        }

        .btn-group .btn:last-child {
            margin-right: 0;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
        }

        .pagination .page-link {
            color: #3a7636;
            border-color: #dee2e6;
        }

        .pagination .page-item.active .page-link {
            background-color: #3a7636;
            border-color: #3a7636;
        }

        .pagination .page-link:hover {
            color: #2e5d2b;
            background-color: #e9ecef;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .main-content-ocp {
                padding: 0 15px 15px 15px;
            }

            .stats-row {
                flex-direction: column;
                gap: 15px;
            }

            .stats-card {
                min-width: auto;
            }

            .table-responsive {
                font-size: 0.9rem;
            }

            .table th,
            .table td {
                padding: 8px 4px;
            }

            .btn-group {
                flex-direction: column;
                gap: 2px;
            }

            .btn-group .btn {
                margin-right: 0;
                margin-bottom: 2px;
            }

            .config-form {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .config-input {
                width: 100%;
                max-width: 200px;
            }

            .pagination {
                justify-content: center;
            }

            .d-flex.justify-content-between {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
        }

        @media (max-width: 576px) {
            .sidebar-ocp {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .d-flex {
                flex-direction: column;
            }

            .main-content-ocp {
                width: 100%;
                padding: 15px;
            }

            .dashboard-title {
                font-size: 1.5rem;
            }

            .table-history-header {
                flex-direction: column;
                gap: 10px;
            }

            .search-history {
                width: 100%;
            }

            .search-history input {
                width: 100%;
            }
        }

        /* Améliorations pour les statuts */
        .status-active {
            color: #28a745;
        }

        .status-waiting {
            color: #ffc107;
        }

        .status-finished {
            color: #6c757d;
        }

        /* Animation pour les boutons */
        .btn {
            transition: all 0.2s;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Amélioration de la recherche */
        .search-history {
            position: relative;
            max-width: 300px;
        }

        .search-history .btn {
            position: absolute;
            right: 0;
            top: 0;
            border-radius: 0 4px 4px 0;
            height: 100%;
            border-left: none;
            background: #007bff;
            border-color: #007bff;
            color: white;
        }

        .search-history .btn:hover {
            background: #0056b3;
            border-color: #0056b3;
            color: white;
            cursor: pointer;
        }

        .search-history input {
            padding-right: 40px;
            width: 100%;
            max-width: 300px;
            border-radius: 4px 0 0 4px;
        }

        .table-history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            gap: 15px;
        }

        .table-history-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            white-space: nowrap;
        }

        .export-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-export {
            font-size: 0.85rem;
            padding: 6px 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        @media (max-width: 768px) {
            .table-history-header {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .export-buttons {
                justify-content: center;
            }
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <!-- Main content -->
        <div class="main-content-ocp">
    <?php if (isset($_SESSION['alert'])): ?>
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <?php echo htmlspecialchars($_SESSION['alert']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['alert']); ?>
    <?php endif; ?>
    <?php if (isset($alert) && !empty($alert)): ?>
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <?php echo htmlspecialchars($alert); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
            <div class="header-ocp">
                <i class="bi bi-columns-gap"></i>
                <span class="header-title">Gestion des Flexibles Hydrauliques</span>
            </div>
            <div class="dashboard-title">Tableau de bord</div>
            <div class="dashboard-subtitle">Gestion des flexibles hydrauliques - OCP Maintenance</div>
            
            <?php if (isset($_SESSION['alert'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($_SESSION['alert']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <?php unset($_SESSION['alert']); ?>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> Statut mis à jour avec succès !
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> Erreur lors de la mise à jour du statut.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <div class="stats-row">
                <div class="stats-card">
                    <div class="stats-title-row">
                        Total flexibles
                        <i class="bi bi-collection stats-icon stats-total"></i>
                    </div>
                    <div class="stats-number stats-total"><?= $total ?></div>
                    <div class="stats-sub">Tous les flexibles</div>
                </div>
                <div class="stats-card">
                    <div class="stats-title-row">
                        En attente
                        <i class="bi bi-exclamation-triangle stats-icon stats-attente"></i>
                    </div>
                    <div class="stats-number stats-attente"><?= $en_attente ?></div>
                    <div class="stats-sub">Statut en attente</div>
                </div>
                <div class="stats-card">
                    <div class="stats-title-row">
                        Actifs
                        <i class="bi bi-check-circle stats-icon stats-actif"></i>
                    </div>
                    <div class="stats-number stats-actif"><?= $actifs ?></div>
                    <div class="stats-sub">En service</div>
                </div>
                <div class="stats-card">
                    <div class="stats-title-row">
                        Terminés
                        <i class="bi bi-flag-checkered stats-icon stats-termine"></i>
                    </div>
                    <div class="stats-number stats-termine"><?= $termines ?></div>
                    <div class="stats-sub">Interventions terminées</div>
                </div>
            </div>

            <!-- Statistiques des demandes -->
            <!-- Section des flexibles existants -->
            <div class="card table-history-card">
                <div class="table-history-header">
                    <div class="table-history-title">
                        <i class="bi bi-database"></i>
                        Base de données des flexibles existants
                    </div>
                    <div class="d-flex gap-2">
                        <form class="search-history" method="get">
                            <input type="text" name="search" placeholder="Rechercher par engin, référence.."
                                value="<?= htmlspecialchars($search) ?>" autocomplete="off" />
                            <button type="submit" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-search"></i>
                            </button>
                        </form>

                        <!-- Boutons d'export et historique -->
                        <div class="btn-group" role="group">
                            <a href="/Gestion-des-flexibles/public/historique-flexibles" class="btn btn-primary btn-sm" title="Historique des flexibles demandés">
                                <i class="bi bi-clock-history"></i>
                                Historique des demandes
                            </a>
                            <a href="/Gestion-des-flexibles/public/dashboard?action=exportExcel&<?= http_build_query(array_merge($_GET, ['action' => 'exportExcel'])) ?>"
                                class="btn btn-success btn-sm" title="Exporter en Excel">
                                <i class="bi bi-file-earmark-excel"></i>
                                Excel
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Filtres avancés -->
                <div class="advanced-filters mb-3">
                    <form method="get" class="row g-3">
                        <!-- Conserver les paramètres existants -->
                        <input type="hidden" name="search" value="<?= htmlspecialchars($search) ?>">
                        <input type="hidden" name="sort" value="<?= htmlspecialchars($sort_column) ?>">
                        <input type="hidden" name="order" value="<?= htmlspecialchars($sort_order) ?>">

                        <div class="col-md-2">
                            <label for="filter_statut" class="form-label">Statut</label>
                            <select class="form-select form-select-sm" id="filter_statut" name="filter_statut">
                                <option value="">Tous les statuts</option>
                                <option value="Actif" <?= $filter_statut === 'Actif' ? 'selected' : '' ?>>Actif</option>
                                <option value="En attente" <?= $filter_statut === 'En attente' ? 'selected' : '' ?>>En
                                    attente</option>
                                <option value="Terminé" <?= $filter_statut === 'Terminé' ? 'selected' : '' ?>>Terminé
                                </option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="filter_service" class="form-label">Service</label>
                            <select class="form-select form-select-sm" id="filter_service" name="filter_service">
                                <option value="">Tous les services</option>
                                <option value="Service interne - OCP" <?= $filter_service === 'Service interne - OCP' ? 'selected' : '' ?>>Service interne - OCP</option>
                                <option value="Service externe - Serviflex" <?= $filter_service === 'Service externe - Serviflex' ? 'selected' : '' ?>>Service externe - Serviflex</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="filter_date_debut" class="form-label">Date début</label>
                            <input type="date" class="form-control form-control-sm" id="filter_date_debut"
                                name="filter_date_debut" value="<?= htmlspecialchars($filter_date_debut) ?>">
                        </div>

                        <div class="col-md-2">
                            <label for="filter_date_fin" class="form-label">Date fin</label>
                            <input type="date" class="form-control form-control-sm" id="filter_date_fin"
                                name="filter_date_fin" value="<?= htmlspecialchars($filter_date_fin) ?>">
                        </div>

                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary btn-sm me-2">
                                <i class="bi bi-funnel"></i> Filtrer
                            </button>
                            <a href="/Gestion-des-flexibles/public/dashboard" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-arrow-clockwise"></i> Réinitialiser
                            </a>
                        </div>
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>
                                    <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'engin_nom', 'order' => ($sort_column === 'engin_nom' && $sort_order === 'ASC') ? 'DESC' : 'ASC'])) ?>"
                                        class="text-decoration-none text-dark">
                                        Engin
                                        <?php if ($sort_column === 'engin_nom'): ?>
                                            <i class="bi bi-arrow-<?= $sort_order === 'ASC' ? 'up' : 'down' ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                                <th>Position</th>
                                <th>
                                    <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'reference', 'order' => ($sort_column === 'reference' && $sort_order === 'ASC') ? 'DESC' : 'ASC'])) ?>"
                                        class="text-decoration-none text-dark">
                                        Part Nb
                                        <?php if ($sort_column === 'reference'): ?>
                                            <i class="bi bi-arrow-<?= $sort_order === 'ASC' ? 'up' : 'down' ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'statut', 'order' => ($sort_column === 'statut' && $sort_order === 'ASC') ? 'DESC' : 'ASC'])) ?>"
                                        class="text-decoration-none text-dark">
                                        Statut
                                        <?php if ($sort_column === 'statut'): ?>
                                            <i class="bi bi-arrow-<?= $sort_order === 'ASC' ? 'up' : 'down' ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'compteur', 'order' => ($sort_column === 'compteur' && $sort_order === 'ASC') ? 'DESC' : 'ASC'])) ?>"
                                        class="text-decoration-none text-dark">
                                        Compteur (HM)
                                        <?php if ($sort_column === 'compteur'): ?>
                                            <i class="bi bi-arrow-<?= $sort_order === 'ASC' ? 'up' : 'down' ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'date_pose', 'order' => ($sort_column === 'date_pose' && $sort_order === 'ASC') ? 'DESC' : 'ASC'])) ?>"
                                        class="text-decoration-none text-dark">
                                        Date pose
                                        <?php if ($sort_column === 'date_pose'): ?>
                                            <i class="bi bi-arrow-<?= $sort_order === 'ASC' ? 'up' : 'down' ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                                <th>
                                    <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'service', 'order' => ($sort_column === 'service' && $sort_order === 'ASC') ? 'DESC' : 'ASC'])) ?>"
                                        class="text-decoration-none text-dark">
                                        Service
                                        <?php if ($sort_column === 'service'): ?>
                                            <i class="bi bi-arrow-<?= $sort_order === 'ASC' ? 'up' : 'down' ?>"></i>
                                        <?php endif; ?>
                                    </a>
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($flexibles as $h): ?>
                                <tr>
                                    <td><?= htmlspecialchars($h['engin_nom']) ?></td>
                                    <td><?= htmlspecialchars($h['position']) ?></td>
                                    <td><?= htmlspecialchars($h['reference']) ?></td>
                                    <td>
                                        <form method="post" action="/Gestion-des-flexibles/public/dashboard" style="display:inline;">
                                            <input type="hidden" name="action" value="updateStatus">
                                            <input type="hidden" name="update_statut_id" value="<?= $h['id'] ?>">
                                            <select name="update_statut_value" class="form-select form-select-sm" onchange="this.form.submit()">
                                                <option value="Actif" <?= $h['statut'] === 'Actif' ? 'selected' : '' ?>>Actif</option>
                                                <option value="En attente" <?= $h['statut'] === 'En attente' ? 'selected' : '' ?>>En attente</option>
                                                <option value="Terminé" <?= $h['statut'] === 'Terminé' ? 'selected' : '' ?>>Terminé</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td><?= htmlspecialchars($h['compteur']) ?></td>
                                    <td><?= htmlspecialchars($h['date_pose']) ?></td>
                                    <td>
                                        <span class="badge <?= ($h['service'] === 'Service interne - OCP') ? 'bg-primary' : 'bg-success' ?> px-2 py-1">
                                            <?= ($h['service'] === 'Service interne - OCP' ? 'Service interne' : ($h['service'] === 'Service externe - Serviflex' ? 'Service externe' : htmlspecialchars($h['service']))) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="/Gestion-des-flexibles/public/dashboard?action=detailFlexible&id=<?= $h['id'] ?>"
                                                title="Détails" class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-info-circle"></i>
                                            </a>
                                            <a href="javascript:void(0)" onclick="requestEdit(<?= $h['id'] ?>)"
                                                title="Modifier" class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="/Gestion-des-flexibles/public/dashboard?action=deleteFlexible&id=<?= $h['id'] ?>"
                                                title="Supprimer" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Confirmer la suppression ?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                Affichage de <?= ($offset + 1) ?> à <?= min($offset + $limit, $total_records) ?> sur
                                <?= $total_records ?> flexibles
                            </div>
                            <nav aria-label="Pagination des flexibles">
                                <ul class="pagination pagination-sm mb-0">
                                    <!-- Bouton Précédent -->
                                    <?php if ($current_page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link"
                                                    href="?<?= http_build_query(array_merge($_GET, ['page' => $current_page - 1])) ?>">
                                                    <i class="bi bi-chevron-left"></i>
                                                </a>
                                            </li>
                                    <?php endif; ?>

                                    <!-- Pages -->
                                    <?php
                                    $start_page = max(1, $current_page - 2);
                                    $end_page = min($total_pages, $current_page + 2);

                                    if ($start_page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link"
                                                    href="?<?= http_build_query(array_merge($_GET, ['page' => 1])) ?>">1</a>
                                            </li>
                                            <?php if ($start_page > 2): ?>
                                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                            <?php endif; ?>
                                    <?php endif; ?>

                                    <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                                            <li class="page-item <?= $i === $current_page ? 'active' : '' ?>">
                                                <a class="page-link"
                                                    href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                                            </li>
                                    <?php endfor; ?>

                                    <?php if ($end_page < $total_pages): ?>
                                            <?php if ($end_page < $total_pages - 1): ?>
                                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                            <?php endif; ?>
                                            <li class="page-item">
                                                <a class="page-link"
                                                    href="?<?= http_build_query(array_merge($_GET, ['page' => $total_pages])) ?>"><?= $total_pages ?></a>
                                            </li>
                                    <?php endif; ?>

                                    <!-- Bouton Suivant -->
                                    <?php if ($current_page < $total_pages): ?>
                                            <li class="page-item">
                                                <a class="page-link"
                                                    href="?<?= http_build_query(array_merge($_GET, ['page' => $current_page + 1])) ?>">
                                                    <i class="bi bi-chevron-right"></i>
                                                </a>
                                            </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!-- Modal de vérification du code admin pour modification -->
    <div class="modal fade" id="adminCodeModal" tabindex="-1" aria-labelledby="adminCodeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="adminCodeModalLabel">Code Administrateur Requis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Cette action nécessite un code administrateur.</p>
                    <div class="mb-3">
                        <label for="admin_code_input" class="form-label">Code Admin</label>
                        <input type="password" class="form-control" id="admin_code_input" placeholder="Saisissez le code">
                    </div>
                    <div id="code_error" class="alert alert-danger d-none">
                        Code incorrect. Contactez l'administrateur.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="verifyAdminCode()">Valider</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    let pendingEditUrl = '';

    function requestEdit(flexibleId) {
        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            // Admin direct
            window.location.href = '/Gestion-des-flexibles/public/dashboard?action=editFlexible&id=' + flexibleId;
        <?php else: ?>
            // Utilisateur normal - demander code
            pendingEditUrl = '/Gestion-des-flexibles/public/dashboard?action=editFlexible&id=' + flexibleId;
            new bootstrap.Modal(document.getElementById('adminCodeModal')).show();
        <?php endif; ?>
    }

    function verifyAdminCode() {
        const code = document.getElementById('admin_code_input').value;
        const errorDiv = document.getElementById('code_error');
        
        if (code === '9999') {
            window.location.href = pendingEditUrl;
        } else {
            errorDiv.classList.remove('d-none');
            document.getElementById('admin_code_input').value = '';
        }
    }
    </script>
</body>

</html>


