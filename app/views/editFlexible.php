<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier Flexible - OCP Maintenance</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: #f8fafb;
            font-family: 'Segoe UI', Arial, sans-serif;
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
        }

        .page-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.2rem;
            margin-top: 0.5rem;
            color: #222;
        }

        .page-subtitle {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 1.5rem;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            padding: 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #3a7636;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 5px;
        }

        .form-control {
            border-radius: 6px;
            border: 1px solid #ddd;
            padding: 8px 12px;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            border-color: #3a7636;
            box-shadow: 0 0 0 0.2rem rgba(58, 118, 54, 0.25);
        }

        .btn-primary {
            background: #3a7636;
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background: #2e5d2b;
        }

        .btn-secondary {
            background: #6c757d;
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: 500;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .alert {
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .main-content-ocp {
                padding: 0 15px 15px 15px;
            }

            .form-card {
                padding: 20px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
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
                <i class="bi bi-pencil-square"></i>
                <span class="header-title">Modifier Flexible</span>
            </div>

            <div class="page-title">Modifier Flexible</div>
            <div class="page-subtitle">Modifier les informations du flexible
                <?= htmlspecialchars($flexible['engin_nom'] ?? '') ?>
                (<?= htmlspecialchars($flexible['position'] ?? '') ?>)</div>

            <div class="form-card">
                <form method="post">
                    <input type="hidden" name="id" value="<?= $flexible['id'] ?>">

                    <!-- Informations de base -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="bi bi-info-circle"></i>
                            Informations de base
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="engin_id" class="form-label">Engin *</label>
                                <input type="text" class="form-control" id="engin_id" name="engin_id"
                                    value="<?= htmlspecialchars($flexible['engin_nom'] ?? '') ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="position" class="form-label">Position *</label>
                                <input type="text" class="form-control" id="position" name="position"
                                    value="<?= htmlspecialchars($flexible['position'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-6 mb-3">
                                <label for="reference" class="form-label">Part NB *</label>
                                <input type="text" class="form-control" id="reference" name="reference"
                                    value="<?= htmlspecialchars($flexible['reference']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="code" class="form-label">Description *</label>
                                <input type="text" class="form-control" id="code" name="code"
                                    placeholder="Ex: FLEXIBLE T12 LG220MM"
                                    value="<?= htmlspecialchars($flexible['code']) ?>" required>
                            </div>
                        </div>
                    </div>

                    <!-- Quantités et stock -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="bi bi-boxes"></i>
                            Quantités et stock
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="quantite_stock" class="form-label">Quantité en stock</label>
                                <input type="number" class="form-control" id="quantite_stock" name="quantite_stock"
                                    value="<?= htmlspecialchars($flexible['quantite_stock'] ?? 0) ?>" min="0">
                            </div>
                            <div class="form-group">
                                <label for="attente_flexible" class="form-label">En attente de flexible</label>
                                <select class="form-control" id="attente_flexible" name="attente_flexible">
                                    <option value="Non" <?= ($flexible['attente_flexible'] === 'Non') ? 'selected' : '' ?>>
                                        Non</option>
                                    <option value="Oui" <?= ($flexible['attente_flexible'] === 'Oui') ? 'selected' : '' ?>>
                                        Oui</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="quantite_demandee" class="form-label">Quantité demandée</label>
                                <input type="number" class="form-control" id="quantite_demandee"
                                    name="quantite_demandee"
                                    value="<?= htmlspecialchars($flexible['quantite_demandee'] ?? 1) ?>" min="1">
                            </div>
                            <div class="form-group">
                                <label for="quantite_recue" class="form-label">Quantité reçue</label>
                                <input type="number" class="form-control" id="quantite_recue" name="quantite_recue"
                                    value="<?= htmlspecialchars($flexible['quantite_recue'] ?? 0) ?>" min="0">
                            </div>
                        </div>
                    </div>

                    <!-- Dates et compteur -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="bi bi-calendar"></i>
                            Dates et compteur
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="date_pose" class="form-label">Date de pose</label>
                                <input type="date" class="form-control" id="date_pose" name="date_pose"
                                    value="<?= htmlspecialchars($flexible['date_pose'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label for="date_depose" class="form-label">Date de dépose</label>
                                <input type="date" class="form-control" id="date_depose" name="date_depose"
                                    value="<?= htmlspecialchars($flexible['date_depose'] ?? '') ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="compteur" class="form-label">Compteur (HM)</label>
                                <input type="number" class="form-control" id="compteur" name="compteur"
                                    value="<?= htmlspecialchars($flexible['compteur'] ?? 0) ?>" min="0">
                            </div>
                            <div class="form-group">
                                <label for="heure_fonctionnement" class="form-label">Heures de fonctionnement</label>
                                <input type="number" class="form-control" id="heure_fonctionnement"
                                    name="heure_fonctionnement"
                                    value="<?= htmlspecialchars($flexible['heure_fonctionnement'] ?? '') ?>" min="0"
                                    step="0.5">
                            </div>
                        </div>
                    </div>

                    <!-- Service et statut -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="bi bi-gear"></i>
                            Service et statut
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="service" class="form-label">Service</label>
                                <select class="form-control" id="service" name="service">
                                    <option value="">Sélectionner un service</option>
                                    <option value="Service interne - OCP" <?= ($flexible['service'] === 'Service interne - OCP') ? 'selected' : '' ?>>Service interne - OCP</option>
                                    <option value="Service externe - Serviflex" <?= ($flexible['service'] === 'Service externe - Serviflex') ? 'selected' : '' ?>>Service externe - Serviflex</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="statut" class="form-label">Statut *</label>
                                <select class="form-control" id="statut" name="statut" required>
                                    <option value="Actif" <?= ($flexible['statut'] === 'Actif') ? 'selected' : '' ?>>Actif
                                    </option>
                                    <option value="En attente" <?= ($flexible['statut'] === 'En attente') ? 'selected' : '' ?>>En attente</option>
                                    <option value="Terminé" <?= ($flexible['statut'] === 'Terminé') ? 'selected' : '' ?>>
                                        Terminé</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Pannes -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="bi bi-exclamation-triangle"></i>
                            Informations sur les pannes
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nombre_pannes" class="form-label">Nombre de pannes</label>
                                <input type="number" class="form-control" id="nombre_pannes" name="nombre_pannes"
                                    value="<?= htmlspecialchars($flexible['nombre_pannes'] ?? 0) ?>" min="0">
                            </div>
                            <div class="form-group">
                                <label for="heures_pannes" class="form-label">Heures de pannes</label>
                                <input type="text" class="form-control" id="heures_pannes" name="heures_pannes"
                                    value="<?= htmlspecialchars($flexible['heures_pannes'] ?? '') ?>"
                                    placeholder="ex: 2.5h">
                            </div>
                        </div>
                    </div>

                    <!-- Observations -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="bi bi-chat-text"></i>
                            Observations
                        </div>
                        <div class="form-group">
                            <label for="observation" class="form-label">Observation 1</label>
                            <textarea class="form-control" id="observation" name="observation"
                                rows="3"><?= htmlspecialchars($flexible['observation'] ?? '') ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="observation2" class="form-label">Observation 2</label>
                            <textarea class="form-control" id="observation2" name="observation2"
                                rows="3"><?= htmlspecialchars($flexible['observation2'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="d-flex justify-content-between">
                        <a href="/Gestion-des-flexibles/public/dashboard" class="btn btn-secondary">Annuler</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check"></i>
                            Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>

