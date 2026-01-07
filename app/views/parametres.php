<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Paramètres - OCP Maintenance</title>
    <link href="/Gestion-des-flexibles/public/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/Gestion-des-flexibles/public/assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body,
        html,
        .main-content-ocp {
            font-family: 'Segoe UI', Arial, sans-serif !important;
            color: #222;
        }

        .dashboard-title {
            font-size: 2rem;
            font-weight: bold;
            color: #111;
            margin-bottom: 0.2rem;
        }

        .dashboard-subtitle {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 1.5rem;
        }

        .header-ocp .header-title {
            font-size: 1.13rem;
            font-weight: 600;
            color: #222;
        }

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

        .nav-tabs {
            border-bottom: none;
            background: #f6f8fa;
            border-radius: 8px;
            padding: 2px 2px 2px 8px;
        }

        .nav-tabs .nav-link {
            border: none;
            border-radius: 8px 8px 0 0;
            color: #3a7636;
            background: transparent;
            margin-right: 2px;
            font-weight: 500;
            font-size: 1rem;
            transition: background 0.2s, color 0.2s;
        }

        .nav-tabs .nav-link.active {
            background: #fff;
            color: #222;
            border: 1px solid #e0e0e0;
            border-bottom: none;
            font-weight: bold;
        }

        .tab-content .card {
            border-radius: 16px !important;
            border: 1px solid #e0e0e0 !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            background: #fff;
        }

        .tab-content .list-group-item {
            border: 1px solid #e0e0e0 !important;
            border-radius: 8px !important;
            background: #fff !important;
            margin-bottom: 8px;
            font-size: 1rem;
            color: #222;
        }

        .tab-content .list-group-item .btn {
            margin-left: 6px;
        }

        .tab-content .list-group-item .btn-danger {
            margin-left: 2px;
        }

        .tab-content .list-group-item .edit-form {
            display: flex;
            gap: 6px;
        }

        .tab-content .list-group-item .edit-form input {
            flex: 1;
        }

        .tab-content .list-group-item .edit-form .btn {
            min-width: 36px;
        }
    </style>
</head>

<body>
    <div class="d-flex">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <div class="main-content-ocp w-100 p-4">
            <div class="header-ocp mb-3">
                <i class="bi bi-gear"></i>
                <span class="header-title">Paramètres</span>
            </div>
            <div class="dashboard-title">Paramètres</div>
            <div class="dashboard-subtitle mb-4">Configuration des données de référence</div>
            <?php if (!empty($message)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <ul class="nav nav-tabs mb-3" id="paramTabs">
                <li class="nav-item"><a class="nav-link<?= $tab === 'engins' ? ' active' : '' ?>"
                        href="?tab=engins">Engins</a></li>
                <li class="nav-item"><a class="nav-link<?= $tab === 'positions' ? ' active' : '' ?>"
                        href="?tab=positions">Positions</a></li>
                <li class="nav-item"><a class="nav-link<?= $tab === 'services' ? ' active' : '' ?>"
                        href="?tab=services">Services</a></li>
                <li class="nav-item"><a class="nav-link<?= $tab === 'sections' ? ' active' : '' ?>"
                        href="?tab=sections">Sections</a></li>
                <li class="nav-item"><a class="nav-link<?= $tab === 'roles' ? ' active' : '' ?>"
                        href="?tab=roles">Rôles</a></li>
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <li class="nav-item"><a class="nav-link<?= $tab === 'users' ? ' active' : '' ?>"
                        href="?tab=users">Utilisateurs</a></li>
                <?php endif; ?>
            </ul>
            <div class="tab-content">
                <?php
                $types = [
                    'engins' => ['label' => "Types d'Engins", 'data' => $engins],
                    'positions' => ['label' => "Positions", 'data' => $positions],
                    'services' => ['label' => "Services", 'data' => $services],
                    'sections' => ['label' => "Sections", 'data' => $sections],
                    'roles' => ['label' => "Rôles", 'data' => $roles],
                    'users' => ['label' => "Utilisateurs", 'data' => $users],
                ];
                $current = $types[$tab] ?? $types['engins'];
                ?>
                <div class="card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0"><?= $current['label'] ?></h5>
                        <span class="text-muted small"><?= count($current['data']) ?> éléments</span>
                    </div>
                    
                    <?php if ($tab !== 'users'): ?>
                    <!-- Formulaire d'ajout (pour tous les onglets sauf utilisateurs) -->
                    <form class="mb-3 d-flex gap-2" method="post">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="type" value="<?= $tab ?>">
                        <input type="text" name="nom" class="form-control"
                            placeholder="Ajouter un nouveau <?= strtolower($current['label']) ?>..." required>
                        <button type="submit" class="btn btn-success"><i class="bi bi-plus"></i></button>
                    </form>
                    <?php endif; ?>
                    
                    <!-- Liste -->
                    <ul class="list-group">
                        <?php if ($tab === 'users'): ?>
                            <!-- Affichage des utilisateurs -->
                            <?php foreach ($current['data'] as $user): ?>
                                <li class="list-group-item">
                                    <?php if (isset($_POST['action'], $_POST['id'], $_POST['type']) && $_POST['action'] === 'edit' && $_POST['id'] == $user['id'] && $_POST['type'] === 'users'): ?>
                                        <!-- Formulaire d'édition d'utilisateur -->
                                        <form class="row g-3" method="post">
                                            <input type="hidden" name="action" value="edit">
                                            <input type="hidden" name="type" value="users">
                                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                            
                                            <div class="col-md-6">
                                                <label for="nom" class="form-label">Nom</label>
                                                <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="prenom" class="form-label">Prénom</label>
                                                <input type="text" class="form-control" id="prenom" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="service" class="form-label">Service</label>
                                                <input type="text" class="form-control" id="service" name="service" value="<?= htmlspecialchars($user['service']) ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="section" class="form-label">Section</label>
                                                <input type="text" class="form-control" id="section" name="section" value="<?= htmlspecialchars($user['section']) ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="role" class="form-label">Rôle</label>
                                                <select class="form-select" id="role" name="role" required>
                                                    <option value="utilisateur" <?= $user['role'] === 'utilisateur' ? 'selected' : '' ?>>Utilisateur</option>
                                                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label for="admin_code" class="form-label">Code Admin (requis pour modifier)</label>
                                                <input type="password" class="form-control" id="admin_code" name="admin_code" required>
                                            </div>
                                            <div class="col-12 mt-3">
                                                <button type="submit" class="btn btn-success">Enregistrer</button>
                                                <a href="?tab=users" class="btn btn-secondary">Annuler</a>
                                            </div>
                                        </form>
                                    <?php else: ?>
                                        <!-- Affichage des informations utilisateur -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>Nom:</strong> <?= htmlspecialchars($user['nom']) ?> <?= htmlspecialchars($user['prenom']) ?></p>
                                                <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                                                <p><strong>Rôle:</strong> <?= htmlspecialchars($user['role']) ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Service:</strong> <?= htmlspecialchars($user['service']) ?></p>
                                                <p><strong>Section:</strong> <?= htmlspecialchars($user['section']) ?></p>
                                                <div class="mt-2">
                                                    <form method="post" class="d-inline">
                                                        <input type="hidden" name="action" value="edit">
                                                        <input type="hidden" name="type" value="users">
                                                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                                        <button type="submit" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i> Modifier</button>
                                                    </form>
                                                    <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $user['id'] ?>"><i class="bi bi-trash"></i> Supprimer</button>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Modal de confirmation de suppression avec code admin -->
                                        <div class="modal fade" id="deleteModal<?= $user['id'] ?>" tabindex="-1" aria-labelledby="deleteModalLabel<?= $user['id'] ?>" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteModalLabel<?= $user['id'] ?>">Confirmer la suppression</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>Êtes-vous sûr de vouloir supprimer l'utilisateur <?= htmlspecialchars($user['nom']) ?> <?= htmlspecialchars($user['prenom']) ?> ?</p>
                                                        <form method="post" id="deleteForm<?= $user['id'] ?>">
                                                            <input type="hidden" name="action" value="delete">
                                                            <input type="hidden" name="type" value="users">
                                                            <input type="hidden" name="id" value="<?= $user['id'] ?>">
                                                            <div class="mb-3">
                                                                <label for="admin_code<?= $user['id'] ?>" class="form-label">Code Admin (requis pour supprimer)</label>
                                                                <input type="password" class="form-control" id="admin_code<?= $user['id'] ?>" name="admin_code" required>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                        <button type="submit" form="deleteForm<?= $user['id'] ?>" class="btn btn-danger">Supprimer</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Affichage standard pour les autres onglets -->
                            <?php foreach ($current['data'] as $item): ?>
                                <li class="list-group-item d-flex align-items-center justify-content-between">
                                    <?php if (isset($_POST['action'], $_POST['id'], $_POST['type']) && $_POST['action'] === 'edit' && $_POST['id'] == $item['id'] && $_POST['type'] === $tab): ?>
                                        <form class="edit-form w-100" method="post">
                                            <input type="hidden" name="action" value="edit">
                                            <input type="hidden" name="type" value="<?= $tab ?>">
                                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                            <input type="text" name="nom" class="form-control"
                                                value="<?= htmlspecialchars($item['nom']) ?>" required>
                                            <button type="submit" class="btn btn-success" title="Valider"><i
                                                    class="bi bi-check"></i></button>
                                            <a href="?tab=<?= $tab ?>" class="btn btn-secondary" title="Annuler"><i
                                                    class="bi bi-x"></i></a>
                                        </form>
                                    <?php else: ?>
                                        <span><?= htmlspecialchars($item['nom']) ?></span>
                                        <div>
                                            <form method="post" class="d-inline">
                                                <input type="hidden" name="action" value="edit">
                                                <input type="hidden" name="type" value="<?= $tab ?>">
                                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                                <input type="hidden" name="nom" value="<?= htmlspecialchars($item['nom']) ?>">
                                                <button type="submit" class="btn btn-outline-primary btn-sm" title="Éditer"><i
                                                        class="bi bi-pencil"></i></button>
                                            </form>
                                            <form method="post" class="d-inline"
                                                onsubmit="return confirm('Confirmer la suppression ?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="type" value="<?= $tab ?>">
                                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Supprimer"><i
                                                        class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <script src="/Gestion-des-flexibles/public/assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>