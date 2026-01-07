<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - OCP Gestion des Flexibles Hydrauliques</title>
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
            <!-- Colonne droite : Formulaire de connexion -->
            <div class="col-md-6 d-flex justify-content-center align-items-center bg-light">
                <div class="card shadow-sm p-4" style="min-width:350px; width:100%; max-width:400px;">
                    <h4 class="text-center text-success fw-bold">Connexion</h4>
                    <div class="text-center text-muted mb-2" style="font-size:14px;">Service Maintenance - Engins
                        Miniers</div>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger py-2" role="alert"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_GET['message'])): ?>
                        <div class="alert alert-success py-2" role="alert"><?php echo htmlspecialchars($_GET['message']); ?></div>
                    <?php endif; ?>
                    <form method="post" action="login">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="votre.email@ocp.ma" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Se connecter</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="/Gestion-des-flexibles/public/register" class="text-success"
                            style="font-size:14px;">Créer un compte</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS local -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<!--
Astuce :
- Ajoute le logo OCP dans /public/assets/images/ocp-logo.png
- Le style vert OCP est défini dans style.css (voir ci-dessous)
-->