<?php
require_once __DIR__ . '/../models/Engin.php';
require_once __DIR__ . '/../models/Position.php';
require_once __DIR__ . '/../models/Service.php';
require_once __DIR__ . '/../models/Section.php';
require_once __DIR__ . '/../models/Role.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../core/Session.php';

class ParametresController {
    private $adminCode = '9999'; // Code secret pour admin
    
    public function index() {
        $tab = $_GET['tab'] ?? 'engins';
        $message = '';
        $error = '';
        $enginModel = new Engin();
        $positionModel = new Position();
        $serviceModel = new Service();
        $sectionModel = new Section();
        $roleModel = new Role();
        $userModel = new User();

        // Gestion des actions (ajout, édition, suppression)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $type = $_POST['type'] ?? '';
            $nom = trim($_POST['nom'] ?? '');
            $id = $_POST['id'] ?? null;
            $admin_code = $_POST['admin_code'] ?? '';
            
            // Vérification du code admin pour les actions sur les utilisateurs
            if ($type === 'users' && ($action === 'edit' || $action === 'delete')) {
                if ($admin_code !== $this->adminCode) {
                    $error = "Code administrateur incorrect. Action non autorisée.";
                    $tab = 'users';
                } else {
                    // Traitement des actions utilisateurs avec code admin valide
                    if ($action === 'edit' && $id) {
                        $userData = [
                            'nom' => $_POST['nom'] ?? '',
                            'prenom' => $_POST['prenom'] ?? '',
                            'email' => $_POST['email'] ?? '',
                            'service' => $_POST['service'] ?? '',
                            'section' => $_POST['section'] ?? '',
                            'role' => $_POST['role'] ?? ''
                        ];
                        $userModel->edit($id, $userData);
                        $message = "Utilisateur modifié avec succès.";
                        $tab = 'users';
                    } elseif ($action === 'delete' && $id) {
                        $userModel->delete($id);
                        $message = "Utilisateur supprimé avec succès.";
                        $tab = 'users';
                    }
                }
            } else {
                // Traitement des actions standards (non-utilisateurs)
                if ($action === 'add' && $nom) {
                    switch ($type) {
                        case 'engins':
                            $enginModel->add($nom);
                            $message = "Engin ajouté avec succès.";
                            $tab = 'engins';
                            break;
                        case 'positions':
                            $positionModel->add($nom);
                            $message = "Position ajoutée avec succès.";
                            $tab = 'positions';
                            break;
                        case 'services':
                            $serviceModel->add($nom);
                            $message = "Service ajouté avec succès.";
                            $tab = 'services';
                            break;
                        case 'sections':
                            $sectionModel->add($nom);
                            $message = "Section ajoutée avec succès.";
                            $tab = 'sections';
                            break;
                        case 'roles':
                            $roleModel->add($nom);
                            $message = "Rôle ajouté avec succès.";
                            $tab = 'roles';
                            break;
                    }
                } elseif ($action === 'edit' && $id && $nom) {
                    switch ($type) {
                        case 'engins':
                            $enginModel->edit($id, $nom);
                            $message = "Engin modifié avec succès.";
                            $tab = 'engins';
                            break;
                        case 'positions':
                            $positionModel->edit($id, $nom);
                            $message = "Position modifiée avec succès.";
                            $tab = 'positions';
                            break;
                        case 'services':
                            $serviceModel->edit($id, $nom);
                            $message = "Service modifié avec succès.";
                            $tab = 'services';
                            break;
                        case 'sections':
                            $sectionModel->edit($id, $nom);
                            $message = "Section modifiée avec succès.";
                            $tab = 'sections';
                            break;
                        case 'roles':
                            $roleModel->edit($id, $nom);
                            $message = "Rôle modifié avec succès.";
                            $tab = 'roles';
                            break;
                    }
                } elseif ($action === 'delete' && $id) {
                    switch ($type) {
                        case 'engins':
                            $enginModel->delete($id);
                            $message = "Engin supprimé avec succès.";
                            $tab = 'engins';
                            break;
                        case 'positions':
                            $positionModel->delete($id);
                            $message = "Position supprimée avec succès.";
                            $tab = 'positions';
                            break;
                        case 'services':
                            $serviceModel->delete($id);
                            $message = "Service supprimé avec succès.";
                            $tab = 'services';
                            break;
                        case 'sections':
                            $sectionModel->delete($id);
                            $message = "Section supprimée avec succès.";
                            $tab = 'sections';
                            break;
                        case 'roles':
                            $roleModel->delete($id);
                            $message = "Rôle supprimé avec succès.";
                            $tab = 'roles';
                            break;
                    }
                } else {
                    $error = "Action ou données invalides.";
                }
            }
        }

        // Récupérer les listes pour chaque onglet
        $engins = $enginModel->getAll();
        $positions = $positionModel->getAll();
        $services = $serviceModel->getAll();
        $sections = $sectionModel->getAll();
        $roles = $roleModel->getAll();
        $users = $userModel->getAll();

        include __DIR__ . '/../views/parametres.php';
    }
}