<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - OCP Gestion des Flexibles Hydrauliques</title>
    <!-- Bootstrap local -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-light">
    <div class="container-fluid vh-100">
        <div class="row h-100">
            <!-- Colonne gauche : Logo et texte OCP -->
            <div class="col-md-6 d-flex flex-column justify-content-center align-items-center left-ocp-bg">
                <h1 class="text-white fw-bold" style="font-size:64px;">OCP</h1>
                <h5 class="text-white mb-2">Office Chérifien des Phosphates</h5>
                <span class="text-white-50">Gestion des Flexibles Hydrauliques</span>
            </div>
            <!-- Colonne droite : Formulaire d'inscription -->
            <div class="col-md-6 d-flex justify-content-center align-items-center bg-light">
                <div class="card shadow-sm p-4" style="min-width:350px; width:100%; max-width:400px;">
                    <h4 class="text-center text-success fw-bold">Inscription</h4>
                    <div class="text-center text-muted mb-2" style="font-size:14px;">Service Maintenance - Engins
                        Miniers</div>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger py-2" role="alert"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="post" action="register" id="registerForm">
                        <div class="row mb-3">
                            <div class="col">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="nom" name="nom" required>
                            </div>
                            <div class="col">
                                <label for="prenom" class="form-label">Prénom</label>
                                <input type="text" class="form-control" id="prenom" name="prenom" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="service" class="form-label">Service</label>
                            <select class="form-select" id="service" name="service" required
                                onchange="toggleServiceInput(this)">
                                <option value="">Sélectionner le service</option>
                                <option value="Service de maintenance des bull et camion">Service de maintenance des
                                    bull et camion</option>
                                <option value="Service pneumatique">Service pneumatique</option>
                                <option value="autre">Autre (préciser)</option>
                            </select>
                            <input type="text" class="form-control mt-2 d-none" id="service_autre" name="service_autre"
                                placeholder="Précisez le service">
                        </div>
                        <div class="mb-3">
                            <label for="section" class="form-label">Section</label>
                            <select class="form-select" id="section" name="section" required
                                onchange="toggleSectionInput(this)">
                                <option value="">Sélectionner la section</option>
                                <option value="camion">Camion</option>
                                <option value="bull">Bull</option>
                                <option value="station de services">Station de services</option>
                                <option value="bureau de methode">Bureau de méthode</option>
                                <option value="pneumatique">Pneumatique</option>
                                <option value="autre">Autre (préciser)</option>
                            </select>
                            <input type="text" class="form-control mt-2 d-none" id="section_autre" name="section_autre"
                                placeholder="Précisez la section">
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Rôle</label>
                            <select class="form-select" id="role" name="role" required onchange="toggleAdminCode(this)">
                                <option value="utilisateur">Utilisateur</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="mb-3 d-none" id="adminCodeDiv">
                            <label for="admin_code" class="form-label">Code de sécurité (admin)</label>
                            <input type="password" class="form-control" id="admin_code" name="admin_code"
                                placeholder="Code admin">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="votre.email@ocp.ma" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">S'inscrire</button>
                    </form>
                    <div class="text-center mt-3">
                        <span style="font-size:14px;">Déjà inscrit ? <a href="/Gestion-des-flexibles/public/login"
                                class="text-success">Se
                                connecter</a></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS local -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script>
        // Affichage du champ "préciser le service" si "autre" est choisi
        function toggleServiceInput(select) {
            var autre = document.getElementById('service_autre');
            if (select.value === 'autre') {
                autre.classList.remove('d-none');
                autre.required = true;
            } else {
                autre.classList.add('d-none');
                autre.required = false;
            }
        }
        // Affichage du champ "préciser la section" si "autre" est choisi
        function toggleSectionInput(select) {
            var autre = document.getElementById('section_autre');
            if (select.value === 'autre') {
                autre.classList.remove('d-none');
                autre.required = true;
            } else {
                autre.classList.add('d-none');
                autre.required = false;
            }
        }
        // Affichage du champ code admin si rôle admin
        function toggleAdminCode(select) {
            var codeDiv = document.getElementById('adminCodeDiv');
            if (select.value === 'admin') {
                codeDiv.classList.remove('d-none');
                document.getElementById('admin_code').required = true;
            } else {
                codeDiv.classList.add('d-none');
                document.getElementById('admin_code').required = false;
            }
        }
        // Remplacer la valeur du service si "autre" est rempli
        const form = document.getElementById('registerForm');
        form.addEventListener('submit', function (e) {
            var serviceSelect = document.getElementById('service');
            var autre = document.getElementById('service_autre');
            if (serviceSelect.value === 'autre' && autre.value.trim() !== '') {
                serviceSelect.value = autre.value.trim();
            }
            var sectionSelect = document.getElementById('section');
            var autreSection = document.getElementById('section_autre');
            if (sectionSelect.value === 'autre' && autreSection.value.trim() !== '') {
                sectionSelect.value = autreSection.value.trim();
            }
        });
    </script>
</body>

</html>
<!--
Astuce :
- Ajoute le logo OCP dans /public/assets/images/ocp-logo.png
- Le style vert OCP est défini dans style.css (voir ci-dessous)
-->