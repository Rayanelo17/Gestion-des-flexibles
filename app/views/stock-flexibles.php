<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Stock des Flexibles - OCP Maintenance</title>
    <link href="/Gestion-des-flexibles/public/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/Gestion-des-flexibles/public/assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .table {
            font-size: 0.85rem;
        }
        
        .table th {
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
            padding: 8px 6px;
        }
        
        .table td {
            font-size: 0.8rem;
            padding: 8px 6px;
            white-space: nowrap;
        }
        
        .badge {
            font-size: 0.7rem;
            padding: 2px 6px;
        }
        
        .stat-card {
            padding: 15px;
        }
        
        .stat-number {
            font-size: 1.8rem;
        }
        
        .stat-label {
            font-size: 0.85rem;
        }
        
        .page-title {
            font-size: 1.8rem;
            margin-bottom: 0.3rem;
        }
        
        .page-subtitle {
            font-size: 0.9rem;
            margin-bottom: 1.2rem;
        }
        
        .btn-sm {
            font-size: 0.8rem;
            padding: 4px 8px;
        }
        
        .form-control {
            font-size: 0.85rem;
            padding: 6px 10px;
        }
        
        .card-header h5 {
            font-size: 1rem;
        }
    </style>
    <style>
        .main-content-ocp {
            padding: 24px 32px !important;
            max-width: calc(100vw - 270px) !important;
            margin-left: 260px !important;
            background: #f8fafc !important;
        }

        .header-ocp {
            display: none;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            font-size: 1rem;
            color: #64748b;
            margin-bottom: 2rem;
        }

        /* Nouvelles cartes statistiques clean */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card-clean {
            background: white;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.2s ease;
        }

        .stat-card-clean:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-1px);
        }

        .stat-icon-clean {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-icon-clean.total {
            background: #dbeafe;
            color: #2563eb;
        }

        .stat-icon-clean.disponible {
            background: #dcfce7;
            color: #16a34a;
        }

        .stat-icon-clean.non-recus {
            background: #fef3c7;
            color: #d97706;
        }

        .stat-icon-clean.rupture {
            background: #fee2e2;
            color: #dc2626;
        }

        .stat-content-clean {
            flex: 1;
        }

        .stat-number-clean {
            font-size: 1.875rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1;
        }

        .stat-label-clean {
            font-size: 0.875rem;
            color: #64748b;
            margin-top: 4px;
        }

        /* Actions header */
        .actions-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .export-btn {
            background: #16a34a;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s ease;
        }

        .export-btn:hover {
            background: #15803d;
        }

        /* Filtres clean */
        .filters-section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e2e8f0;
            margin-bottom: 1.5rem;
        }

        .search-input {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.875rem;
            width: 300px;
        }

        .filter-btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            border: 1px solid #d1d5db;
            background: white;
            color: #374151;
            transition: all 0.2s ease;
        }

        .filter-btn.active {
            background: #16a34a;
            color: white;
            border-color: #16a34a;
        }

        .filter-btn:hover {
            border-color: #16a34a;
            color: #16a34a;
        }

        /* Table clean */
        .table-container {
            background: white;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .table {
            margin: 0;
            font-size: 0.875rem;
        }

        .table th {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            color: #374151;
            padding: 12px 16px;
            font-size: 0.8rem;
        }

        .table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
        }

        .table tbody tr:hover {
            background: #f8fafc;
        }

        .badge {
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <?php include __DIR__ . '/sidebar.php'; ?>
        
        <div class="main-content-ocp">
            <div class="actions-header">
                <div>
                    <div class="page-title">Stock des Flexibles</div>
                    <div class="page-subtitle">Gestion et suivi du stock des flexibles hydrauliques</div>
                </div>
                <button class="export-btn">
                    <i class="bi bi-download"></i>
                    Exporter
                </button>
            </div>

            <!-- Statistiques clean -->
            <div class="stats-grid">
                <div class="stat-card-clean">
                    <div class="stat-icon-clean total">
                        <i class="bi bi-boxes"></i>
                    </div>
                    <div class="stat-content-clean">
                        <div class="stat-number-clean"><?= $total ?></div>
                        <div class="stat-label-clean">Total</div>
                    </div>
                </div>
                <div class="stat-card-clean">
                    <div class="stat-icon-clean disponible">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-content-clean">
                        <div class="stat-number-clean"><?= $disponible ?></div>
                        <div class="stat-label-clean">Disponible</div>
                    </div>
                </div>
                <div class="stat-card-clean">
                    <div class="stat-icon-clean rupture">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div class="stat-content-clean">
                        <div class="stat-number-clean"><?= $rupture ?></div>
                        <div class="stat-label-clean">Rupture</div>
                    </div>
                </div>
            </div>

            <!-- Filtres clean -->
            <div class="filters-section">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex gap-2">
                        <input type="text" class="search-input" placeholder="Rechercher par référence, code ou engin..." 
                               value="<?= htmlspecialchars($search) ?>" id="searchInput">
                    </div>
                    <div class="d-flex gap-2">
                        <button class="filter-btn <?= $filter === 'tous' ? 'active' : '' ?>" onclick="filterStock('tous')">Tous</button>
                        <button class="filter-btn <?= $filter === 'disponible' ? 'active' : '' ?>" onclick="filterStock('disponible')">Disponible</button>
                        <button class="filter-btn <?= $filter === 'rupture' ? 'active' : '' ?>" onclick="filterStock('rupture')">Rupture</button>
                    </div>
                </div>
            </div>

            <!-- Table clean -->
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
       
                     <tr>
                                <th>Référence</th>
                                <th>Code</th>
                                <th>Engin</th>
                                <th>Position</th>
                                <th>Qté Demandée</th>
                                <th>Qté Reçue</th>
                                <th>Statut</th>
                                <th>Service</th>
                                <th>Date entrée</th>
                                <th>Observation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($flexibles as $flexible): ?>
                            <tr>
                                <td><?= htmlspecialchars($flexible['reference']) ?></td>
                                <td><?= htmlspecialchars($flexible['code']) ?></td>
                                <td><?= htmlspecialchars($flexible['engin']) ?></td>
                                <td><?= htmlspecialchars($flexible['position']) ?></td>
                                <td><span class="badge bg-info"><?= $flexible['quantite_demandee'] ?></span></td>
                                <td><span class="badge bg-success"><?= $flexible['quantite_recue'] ?></span></td>
                                <td>
                                    <?php if ($flexible['statut_stock'] === 'Disponible'): ?>
                                        <span class="badge bg-success">Disponible</span>
                                    <?php elseif ($flexible['statut_stock'] === 'Rupture'): ?>
                                        <span class="badge bg-danger">Rupture</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Non reçus</span>
                                    <?php endif; ?>
                                </td>
                                <td>-</td>
                                <td><?= htmlspecialchars($flexible['date_demande']) ?></td>
                                <td><?= htmlspecialchars($flexible['observations']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="pagination-container mt-4">
                <div class="pagination-info">
                    Affichage de <?= min(($page - 1) * $perPage + 1, $total_records) ?> à <?= min($page * $perPage, $total_records) ?> sur <?= $total_records ?> flexibles
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $filter !== 'tous' ? '&filter=' . urlencode($filter) : '' ?>" aria-label="Précédent">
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
                                <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $filter !== 'tous' ? '&filter=' . urlencode($filter) : '' ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $filter !== 'tous' ? '&filter=' . urlencode($filter) : '' ?>" aria-label="Suivant">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>

            <style>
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
            </style>
        </div>
    </div>

    <script>
    function filterStock(filter) {
        const url = new URL(window.location);
        url.searchParams.set('filter', filter);
        window.location.href = url.toString();
    }

    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const url = new URL(window.location);
            url.searchParams.set('search', this.value);
            window.location.href = url.toString();
        }
    });
    </script>
</body>
</html>














