<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un flexible - OCP Maintenance</title>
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
    </style>
</head>

<body>
    <div class="d-flex">
        <?php include __DIR__ . '/sidebar.php'; ?>
        <!-- Main content -->
        <div class="main-content-ocp w-100">
            <div class="header-ocp">
                <i class="bi bi-columns-gap"></i>
                <span class="header-title">Gestion des Flexibles Hydrauliques</span>
            </div>
            <div class="dashboard-title">Ajouter un flexible</div>
            <div class="dashboard-subtitle">Enregistrer une nouvelle demande de flexible hydraulique</div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow">
                        <div class="card-body">
                            <?php if (!empty($alert)): ?>
                                <div class="alert alert-success" role="alert">
                                    <?= htmlspecialchars($alert) ?>
                                </div>
                            <?php endif; ?>
                            <form method="post" action="/Gestion-des-flexibles/public/ajouterFlexible" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="engin_id" class="form-label">Engin *</label>
                                        <input type="text" class="form-control" id="engin_id" name="engin_id"
                                            list="engins-list" placeholder="Sélectionner ou saisir l'engin" required>
                                        <datalist id="engins-list">
                                            <?php foreach ($engins as $engin): ?>
                                                <option value="<?= htmlspecialchars($engin['nom']) ?>">
                                                <?php endforeach; ?>
                                        </datalist>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="position" class="form-label">Position *</label>
                                        <input type="text" class="form-control" id="position" name="position"
                                            list="positions-list" placeholder="Sélectionner ou saisir la position"
                                            required>
                                        <datalist id="positions-list">
                                            <option value="Freinage avant">
                                            <option value="Freinage arrière">
                                            <option value="Graissage hydraulique AR">
                                            <option value="Refoulement pompe de direction">
                                            <option value="Refoulement pompe de benne">
                                            <option value="Sélecteur principale">
                                            <option value="Retour pompe hydraulique">
                                            <option value="Sortie bleed down">
                                            <option value="Roteur obitrole">
                                        </datalist>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="reference" class="form-label">Part NB</label>
                                        <input type="text" class="form-control" id="reference" name="reference"
                                            placeholder="Ex: HA....." >
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="code" class="form-label">Description flexible</label>
                                        <input type="text" class="form-control" id="code" name="code"
                                            placeholder="Ex: FLEXIBLE T12 LG220mm" >
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="quantite_stock" class="form-label">Quantité de stock</label>
                                        <input type="number" class="form-control" id="quantite_stock"
                                            name="quantite_stock" min="0" value="0">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="attente_flexible" class="form-label">Attente flexible</label>
                                        <select class="form-select" id="attente_flexible" name="attente_flexible">
                                            <option value="Non">Non</option>
                                            <option value="Oui">Oui</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="compteur" class="form-label">Compteur (HM)</label>
                                        <input type="number" class="form-control" id="compteur" name="compteur" min="0"
                                            value="0">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="date_pose" class="form-label">Date de pose flexible</label>
                                        <input type="date" class="form-control" id="date_pose" name="date_pose">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="date_depose" class="form-label">Date de dépose flexible</label>
                                        <input type="date" class="form-control" id="date_depose" name="date_depose">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="quantite_demandee" class="form-label">Quantité demandée</label>
                                        <input type="number" class="form-control" id="quantite_demandee"
                                            name="quantite_demandee" min="1" value="1">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="quantite_recue" class="form-label">Quantité reçue</label>
                                        <input type="number" class="form-control" id="quantite_recue"
                                            name="quantite_recue" min="0" value="0">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="service" class="form-label">Service</label>
                                        <select class="form-select" id="service" name="service">
                                            <option value="Service interne - OCP">Service interne </option>
                                            <option value="Service externe - Serviflex">Service externe
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="statut" class="form-label">Statut *</label>
                                        <select class="form-select" id="statut" name="statut" required>
                                            <option value="Actif">Actif</option>
                                            <option value="En attente">En attente</option>
                                            <option value="Terminé">Terminé</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label for="heure_fonctionnement" class="form-label">Heure de fonctionnement</label>
                                        <input type="number" class="form-control" id="heure_fonctionnement"
                                            name="heure_fonctionnement" step="0.5" min="0">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="nombre_pannes" class="form-label">Nombre de pannes (arrêt)</label>
                                        <input type="number" class="form-control" id="nombre_pannes"
                                            name="nombre_pannes" min="0" value="0">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label for="heures_pannes" class="form-label">Heures de panne (arrêt)</label>
                                        <input type="number" class="form-control" id="heures_pannes" name="heures_pannes"
                                            step="0.5" min="0" placeholder="Ex: 2.5">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="observation" class="form-label">Observation</label>
                                    <textarea class="form-control" id="observation" name="observation" rows="2"
                                        placeholder="Observations sur le flexible..."></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="observation2" class="form-label">Observation 2</label>
                                    <textarea class="form-control" id="observation2" name="observation2" rows="2"
                                        placeholder="Observations complémentaires..."></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="image_url" class="form-label">Image du schéma *</label>
                                        <input type="file" class="form-control" id="image_url" name="image_url"
                                            accept="image/*" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="numero_composition" class="form-label">Numéro de composition dans l'image *</label>
                                        <input type="number" class="form-control" id="numero_composition" name="numero_composition" 
                                            min="1" required>
                                    </div>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success">Enregistrer le flexible</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.querySelector('form');
            const submitBtn = form.querySelector('button[type="submit"]');

            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Réinitialiser les messages d'erreur
                const existingAlerts = document.querySelectorAll('.alert');
                existingAlerts.forEach(alert => alert.remove());

                // Vérifier les champs requis
                const requiredFields = ['engin_id', 'position', 'statut', 'numero_composition', 'image_url'];
                let hasError = false;
                let errorMessages = [];

                requiredFields.forEach(field => {
                    const input = document.getElementById(field);
                    if (!input.value) {
                        hasError = true;
                        errorMessages.push(`Le champ ${field.replace('_', ' ')} est obligatoire`);
                        input.classList.add('is-invalid');
                    } else {
                        input.classList.remove('is-invalid');
                    }
                });

                if (hasError) {
                    // Afficher les messages d'erreur
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-danger';
                    alertDiv.innerHTML = errorMessages.join('<br>');
                    form.insertBefore(alertDiv, form.firstChild);
                } else {
                    // Soumettre le formulaire
                    form.submit();
                }
            });
        });
    </script>
</body>

</html>
