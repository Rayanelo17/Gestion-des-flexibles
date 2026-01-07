<?php
require_once __DIR__ . '/../models/Engin.php';
require_once __DIR__ . '/../models/Flexible.php';

class AjouterFlexibleController
{
    private $enginModel;
    private $flexibleModel;

    public function __construct()
    {
        $this->enginModel = new Engin();
        $this->flexibleModel = new Flexible();
    }

    public function index()
    {
        // Vérifier si l'utilisateur est connecté
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Gestion-des-flexibles/public/login');
            exit;
        }

        $alert = '';
        $engins = [];

        try {
            // Récupérer la liste des engins
            $engins = $this->enginModel->getAll();

            // Traitement du formulaire
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $result = $this->processForm();
                if (isset($result['success']) && $result['success']) {
                    $_SESSION['alert'] = $result['message'];
                    $_SESSION['new_flexible_id'] = $result['flexible_id'];
                    header('Location: /Gestion-des-flexibles/public/dashboard');
                    exit;
                } else {
                    $alert = $result['message'];
                }
            }
        } catch (Exception $e) {
            $alert = 'Erreur: ' . $e->getMessage();
        }

        // Inclure la vue
        include __DIR__ . '/../views/addFlexible.php';
    }

    private function processForm()
    {
        try {
            // Validation des données
            $requiredFields = ['engin_id', 'position', 'reference', 'code', 'statut', 'numero_composition'];
            $errors = [];
            
            foreach ($requiredFields as $field) {
                if (empty($_POST[$field])) {
                    $errors[] = "Le champ '$field' est obligatoire.";
                }
            }
            
            // Vérifier si une image a été uploadée
            if (!isset($_FILES['image_url']) || $_FILES['image_url']['error'] === UPLOAD_ERR_NO_FILE) {
                $errors[] = "Une image du schéma est requise.";
            }
            
            if (!empty($errors)) {
                throw new Exception(implode("<br>", $errors));
            }

            // Préparation des données
            // Récupérer l'ID de l'engin à partir du nom
            $enginNom = $_POST['engin_id']; // Le champ contient en fait le nom de l'engin
            $enginId = 1; // Valeur par défaut
            
            // Rechercher l'ID de l'engin correspondant au nom
            $engins = $this->enginModel->getAll();
            foreach ($engins as $engin) {
                if ($engin['nom'] === $enginNom) {
                    $enginId = $engin['id'];
                    break;
                }
            }
            
            // Si l'engin n'existe pas, on le crée
            if ($enginId === 1 && !empty($enginNom)) {
                $this->enginModel->add($enginNom);
                // Récupérer le nouvel ID
                $engins = $this->enginModel->getAll();
                foreach ($engins as $engin) {
                    if ($engin['nom'] === $enginNom) {
                        $enginId = $engin['id'];
                        break;
                    }
                }
            }
            
            $data = [
                'engin_id' => $enginId,
                'position' => $_POST['position'],
                'reference' => $_POST['reference'],
                'code' => $_POST['code'],
                'quantite_stock' => (int) ($_POST['quantite_stock'] ?? 0),
                'attente_flexible' => $_POST['attente_flexible'] ?? 'Non',
                'compteur' => (int) ($_POST['compteur'] ?? 0),
                'date_pose' => $_POST['date_pose'] ?: null,
                'date_depose' => $_POST['date_depose'] ?: null,
                'quantite_demandee' => (int) ($_POST['quantite_demandee'] ?? 1),
                'numero_composition' => $_POST['numero_composition'],
                'quantite_recue' => (int) ($_POST['quantite_recue'] ?? 0),
                'service' => $_POST['service'] ?? 'Service interne - OCP',
                'statut' => $_POST['statut'],
                'heure_fonctionnement' => $_POST['heure_fonctionnement'] ?: null,
                'nombre_pannes' => (int) ($_POST['nombre_pannes'] ?? 0),
                'heures_pannes' => $_POST['heures_pannes'] ?? '',
                'observation' => $_POST['observation'] ?? '',
                'observation2' => $_POST['observation2'] ?? ''
            ];
            
            // Traitement de l'image
            if (isset($_FILES['image_url']) && $_FILES['image_url']['error'] === UPLOAD_ERR_OK) {
                try {
                    // Créer le dossier s'il n'existe pas
                    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/Gestion-des-flexibles/public/assets/images/schemas/';
                    if (!file_exists($uploadDir)) {
                        mkdir($uploadDir, 0777, true);
                    }
                    
                    // Vérifier si le dossier est accessible en écriture
                    if (!is_writable($uploadDir)) {
                        error_log("Le dossier d'upload n'est pas accessible en écriture: " . $uploadDir);
                        chmod($uploadDir, 0777); // Tenter de modifier les permissions
                    }
                    
                    // Générer un nom de fichier unique
                    $fileExtension = pathinfo($_FILES['image_url']['name'], PATHINFO_EXTENSION);
                    $fileName = 'schema_' . time() . '_' . uniqid() . '.' . $fileExtension;
                    $targetFilePath = $uploadDir . $fileName;
                    
                    error_log("Tentative d'upload de l'image vers: " . $targetFilePath);
                    error_log("Taille du fichier: " . $_FILES['image_url']['size'] . " bytes");
                    
                    // Déplacer le fichier téléchargé
                    if (move_uploaded_file($_FILES['image_url']['tmp_name'], $targetFilePath)) {
                        // Ajouter le chemin de l'image aux données
                        $data['image_url'] = '/Gestion-des-flexibles/public/assets/images/schemas/' . $fileName;
                        error_log("Image uploadée avec succès: " . $data['image_url']);
                    } else {
                        $uploadError = error_get_last();
                        error_log("Erreur lors du téléchargement de l'image: " . ($uploadError ? $uploadError['message'] : 'Raison inconnue'));
                        // Continuer sans image plutôt que de bloquer l'ajout du flexible
                        error_log("Ajout du flexible sans image");
                    }
                } catch (Exception $e) {
                    error_log("Exception lors du traitement de l'image: " . $e->getMessage());
                    // Continuer sans image plutôt que de bloquer l'ajout du flexible
                }
            } else if (isset($_FILES['image_url'])) {
                error_log("Erreur d'upload de l'image, code: " . $_FILES['image_url']['error']);
            }

            // Ajouter le flexible
            $flexibleId = $this->flexibleModel->create($data);
            
            if ($flexibleId) {
                return [
                    'success' => true,
                    'message' => 'Le flexible a été ajouté avec succès.',
                    'flexible_id' => $flexibleId
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Erreur lors de l\'ajout du flexible. Aucun ID retourné.',
                    'flexible_id' => null
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Erreur lors de l\'ajout: ' . $e->getMessage(),
                'flexible_id' => null
            ];
        }
    }
}
