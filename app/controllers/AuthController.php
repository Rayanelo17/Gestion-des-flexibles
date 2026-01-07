<?php
// app/controllers/AuthController.php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../core/Session.php';

class AuthController
{
    private $userModel;
    private $adminCode = '9999'; // Code secret pour admin

    public function __construct()
    {
        $this->userModel = new User();
        Session::init();
    }

    // Affiche la vue de connexion
    public function showLogin($error = '')
    {
        include __DIR__ . '/../views/login.php';
    }

    // Affiche la vue d'inscription
    public function showRegister($error = '', $success = '')
    {
        include __DIR__ . '/../views/register.php';
    }

    // Traite l'inscription
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Récupération et validation des champs
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $service = trim($_POST['service'] ?? '');
            $section = isset($_POST['section']) ? (is_array($_POST['section']) ? implode(',', $_POST['section']) : $_POST['section']) : '';
            $role = $_POST['role'] ?? 'utilisateur';
            $code = $_POST['admin_code'] ?? '';

            // Validation basique
            if (!$nom || !$prenom || !$email || !$password || !$service || !$section || !$role) {
                return $this->showRegister('Tous les champs sont obligatoires.');
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->showRegister('Email invalide.');
            }
            if ($this->userModel->emailExists($email)) {
                return $this->showRegister('Cet email existe déjà.');
            }

            // Gestion du rôle admin
            if ($role === 'admin') {
                if ($code !== $this->adminCode) {
                    $role = 'utilisateur'; // Rétrograde si code faux
                }
            }

            // Hashage du mot de passe
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $data = [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'password' => $hashedPassword,
                'service' => $service,
                'section' => $section,
                'role' => $role
            ];

            if ($this->userModel->register($data)) {
                return $this->showLogin('Inscription réussie, connectez-vous.');
            } else {
                return $this->showRegister('Erreur lors de l\'inscription.');
            }
        } else {
            $this->showRegister();
        }
    }

    // Traite la connexion
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            if (!$email || !$password) {
                return $this->showLogin('Veuillez remplir tous les champs.');
            }
            $user = $this->userModel->login($email, $password);
            if ($user) {
                // Création de la session
                Session::set('user_id', $user['id']);
                Session::set('user_role', $user['role']);
                Session::set('user_nom', $user['nom']);
                Session::set('user_prenom', $user['prenom']);
                // Redirection selon le rôle
                if ($user['role'] === 'admin') {
                    header('Location: /Gestion-des-flexibles/public/dashboard');
                    exit;
                } else {
                    header('Location: /Gestion-des-flexibles/public/dashboard');
                    exit;
                }
            } else {
                return $this->showLogin('Email ou mot de passe incorrect.');
            }
        } else {
            $this->showLogin();
        }
    }

    // Déconnexion
    public function logout()
    {
        Session::init(); // S'assurer que la session est initialisée
        Session::destroy(); // Détruire la session
        
        // Rediriger vers la page de connexion avec un message de confirmation
        header('Location: /Gestion-des-flexibles/public/login?message=Vous avez été déconnecté avec succès');
        exit;
    }
}
