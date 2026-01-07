<?php
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', 0);

require_once __DIR__ . '/../models/Engin.php';
require_once __DIR__ . '/../models/Flexible.php';
require_once __DIR__ . '/../models/HistoriqueFlexible.php';

class DashboardController
{
    public function __construct()
    {
        // session_start() retiré ici, la session est déjà démarrée dans index.php
    }

    public function index()
    {
        // Vérification d'authentification supprimée pour les tests

        // Récupérer et afficher le message de succès s'il existe
        $alert = '';
        if (isset($_SESSION['alert'])) {
            $alert = $_SESSION['alert'];
            unset($_SESSION['alert']);
        }
        
        // Si un nouveau flexible vient d'être ajouté, récupérer son ID
        $newFlexibleId = isset($_SESSION['new_flexible_id']) ? $_SESSION['new_flexible_id'] : null;
        unset($_SESSION['new_flexible_id']);

        // Traitement des actions POST (comme updateStatus)
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'updateStatus':
                    $this->updateStatus();
                    return; // Sortir après traitement
                default:
                    break;
            }
        }

        // Traitement des actions GET (comme detailFlexible)
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'detailFlexible':
                    $this->detailFlexible();
                    return; // Sortir après traitement
                case 'editFlexible':
                    $this->editFlexible();
                    return;
                case 'deleteFlexible':
                    $this->deleteFlexible();
                    return;
                case 'exportExcel':
                    $this->exportExcel();
                    return;
                default:
                    break;
            }
        }

        // Traitement des actions POST supplémentaires
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            switch ($_POST['action']) {
                case 'updateStatus':
                    $this->updateStatus();
                    return;
                case 'updateHeuresFonctionnement':
                    $this->updateHeuresFonctionnement();
                    return;
                case 'addPanne':
                    $this->addPanne();
                    return;
                case 'deletePanne':
                    $this->deletePanne();
                    return;
                default:
                    break;
            }
        }

        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $limit = 10; // Nombre d'éléments par page
        $offset = ($page - 1) * $limit;

        // Filtres avancés
        $filter_statut = isset($_GET['filter_statut']) ? $_GET['filter_statut'] : '';
        $filter_service = isset($_GET['filter_service']) ? $_GET['filter_service'] : '';
        $filter_date_debut = isset($_GET['filter_date_debut']) ? $_GET['filter_date_debut'] : '';
        $filter_date_fin = isset($_GET['filter_date_fin']) ? $_GET['filter_date_fin'] : '';

        // Paramètres de tri
        $sort_column = isset($_GET['sort']) ? $_GET['sort'] : 'id';
        $sort_order = isset($_GET['order']) ? $_GET['order'] : 'DESC';

        // Validation des colonnes de tri autorisées
        $allowed_sort_columns = ['id', 'engin_nom', 'position', 'reference', 'code', 'statut', 'compteur', 'date_pose', 'service'];
        if (!in_array($sort_column, $allowed_sort_columns)) {
            $sort_column = 'id';
        }
        if (!in_array(strtoupper($sort_order), ['ASC', 'DESC'])) {
            $sort_order = 'DESC';
        }

        try {
            $db = (new \Database())->getConnection();

            // Construction des conditions WHERE
            $where_conditions = [];
            $params = [];

            if ($search !== '') {
                $where_conditions[] = "(e.nom LIKE :search1 OR f.reference LIKE :search2 OR f.code LIKE :search3 OR f.position LIKE :search4 OR f.service LIKE :search5)";
                $search_param = '%' . $search . '%';
                $params['search1'] = $search_param;
                $params['search2'] = $search_param;
                $params['search3'] = $search_param;
                $params['search4'] = $search_param;
                $params['search5'] = $search_param;
            }

            if ($filter_statut !== '') {
                $where_conditions[] = "f.statut = :filter_statut";
                $params['filter_statut'] = $filter_statut;
            }

            if ($filter_service !== '') {
                $where_conditions[] = "f.service = :filter_service";
                $params['filter_service'] = $filter_service;
            }

            if ($filter_date_debut !== '') {
                $where_conditions[] = "f.date_pose >= :filter_date_debut";
                $params['filter_date_debut'] = $filter_date_debut;
            }

            if ($filter_date_fin !== '') {
                $where_conditions[] = "f.date_pose <= :filter_date_fin";
                $params['filter_date_fin'] = $filter_date_fin;
            }

            $where_clause = '';
            if (!empty($where_conditions)) {
                $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
            }

            // Requête pour compter le total (pour la pagination)
            $count_sql = "SELECT COUNT(*) as total FROM flexibles f
                         LEFT JOIN engins e ON f.engin_id = e.id
                         $where_clause";
            $count_stmt = $db->prepare($count_sql);
            $count_stmt->execute($params);
            $total_records = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];

            // Requête principale avec pagination et tri
            $sql = "SELECT 
                f.id,
                e.nom AS engin_nom,
                f.position,
                f.reference,
                f.code,
                f.statut,
                f.compteur,
                f.date_pose,
                f.service,
                f.image_url,
                f.heures_pannes,
                GROUP_CONCAT(s.image_url) as image_urls
            FROM flexibles f
            LEFT JOIN engins e ON f.engin_id = e.id
            LEFT JOIN schema_parts s ON f.reference = s.reference
            $where_clause
            GROUP BY f.id, e.nom, f.position, f.reference, f.code, f.statut, f.compteur, f.date_pose, f.service, f.image_url, f.heures_pannes
            ORDER BY " . $sort_column . " " . $sort_order . "
            LIMIT :limit OFFSET :offset";

            $stmt = $db->prepare($sql);

            // Bind des paramètres de filtres
            foreach ($params as $key => $value) {
                $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
            }

            // Bind des paramètres de pagination
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();

            $flexibles = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Calculer les métriques pour chaque flexible
            foreach ($flexibles as &$flexible) {
                // Calculer heures_pannes_formulaire
                $heures_pannes_formulaire = 0;
                if (!empty($flexible['heures_pannes'])) {
                    $pannes_array = explode(',', $flexible['heures_pannes']);
                    foreach ($pannes_array as $panne) {
                        $heures_pannes_formulaire += floatval(trim($panne));
                    }
                }
                $flexible['heures_pannes_formulaire'] = $heures_pannes_formulaire;
            }

            // Calcul de la pagination
            $total_pages = ceil($total_records / $limit);
            $current_page = $page;

        } catch (Exception $e) {
            die('Erreur lors de la récupération des flexibles : ' . htmlspecialchars($e->getMessage()));
        }

        // Statistiques
        $total = $total_records;
        $en_attente = 0;
        $actifs = 0;
        $termines = 0;

        // Récupérer les statistiques globales (pas seulement la page courante)
        try {
            $stats_stmt = $db->prepare("SELECT statut, COUNT(*) as count FROM flexibles GROUP BY statut");
            $stats_stmt->execute();
            $stats = $stats_stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($stats as $stat) {
                if ($stat['statut'] === 'En attente')
                    $en_attente = $stat['count'];
                elseif ($stat['statut'] === 'Actif')
                    $actifs = $stat['count'];
                elseif ($stat['statut'] === 'Terminé')
                    $termines = $stat['count'];
            }
        } catch (Exception $e) {
            // En cas d'erreur, on garde les compteurs à 0
        }

        // Les statistiques et données des demandes de flexibles ont été déplacées vers HistoriqueFlexiblesController

        require_once __DIR__ . '/../views/dashboard.php';
    }

    public function detailFlexible()
    {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if (!$id) {
            header('Location: /Gestion-des-flexibles/public/dashboard?error=ID manquant');
            exit;
        }

        try {
            $db = (new \Database())->getConnection();

            // Récupérer les détails complets du flexible
            $stmt = $db->prepare("
                SELECT 
                    f.*, 
                    e.nom AS engin_nom,
                    f.image_url,
                    GROUP_CONCAT(s.image_url) as image_urls
                FROM flexibles f
                LEFT JOIN engins e ON f.engin_id = e.id
                LEFT JOIN schema_parts s ON f.reference = s.reference
                WHERE f.id = ?
                GROUP BY f.id
            ");
            $stmt->execute([$id]);
            $flexible = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$flexible) {
                header('Location: /Gestion-des-flexibles/public/dashboard?error=Flexible introuvable');
                exit;
            }

            // Récupérer les pannes (utiliser pannes_flexibles au lieu de pannes)
            try {
                $stmt = $db->prepare("SELECT * FROM pannes_flexibles WHERE flexible_id = ? ORDER BY date_panne DESC");
                $stmt->execute([$id]);
                $pannes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                // Si la table pannes_flexibles n'existe pas, initialiser un tableau vide
                $pannes = [];
            }

            // Calculs des métriques
            $heures_fonctionnement = floatval($flexible['heure_fonctionnement'] ?? 0);
            $nombre_pannes = count($pannes);
            $total_heures_reparation = $nombre_pannes > 0 ? array_sum(array_column($pannes, 'heures_reparation')) : 0;

            // MTTR utilise les heures de pannes du formulaire (NON fonctionnement)
            $mttr = $nombre_pannes > 0 ? $heures_pannes_formulaire / $nombre_pannes : 0;

            // MTBF utilise les heures de réparation de l'historique
            $temps_total_fonctionnement = $heures_fonctionnement - $total_heures_reparation;
            $mtbf = $nombre_pannes > 0 ? $temps_total_fonctionnement / $nombre_pannes : 0;

            $hf_input = $heures_fonctionnement;

            require __DIR__ . '/../views/detailFlexible.php';

        } catch (Exception $e) {
            error_log("Erreur detailFlexible: " . $e->getMessage());
            header('Location: /Gestion-des-flexibles/public/dashboard?error=Erreur détails');
            exit;
        }
    }
    public function editFlexible()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            if (!$id) {
                header('Location: /Gestion-des-flexibles/public/dashboard?error=ID manquant');
                exit;
            }

            try {
                $db = (new \Database())->getConnection();

                // Récupérer l'engin existant ou en créer un nouveau
                $engin_nom = $_POST['engin_id'] ?? '';
                if ($engin_nom) {
                    $stmt = $db->prepare('SELECT id FROM engins WHERE nom = ?');
                    $stmt->execute([$engin_nom]);
                    $engin = $stmt->fetch(PDO::FETCH_ASSOC);

                    if (!$engin) {
                        // Créer l'engin s'il n'existe pas
                        $stmt = $db->prepare('INSERT INTO engins (nom) VALUES (?)');
                        $stmt->execute([$engin_nom]);
                        $engin_id = $db->lastInsertId();
                    } else {
                        $engin_id = $engin['id'];
                    }
                } else {
                    $engin_id = null;
                }

                // Mise à jour complète du flexible
                $stmt = $db->prepare(<<<SQL
                    UPDATE flexibles SET 
                        engin_id = ?, position = ?, reference = ?, code = ?, 
                        quantite_stock = ?, attente_flexible = ?, compteur = ?, 
                        date_pose = ?, date_depose = ?, quantite_demandee = ?, 
                        quantite_recue = ?, service = ?, observation = ?, 
                        observation2 = ?, statut = ?, heure_fonctionnement = ?, 
                        nombre_pannes = ?, heures_pannes = ?
                    WHERE id = ?
                SQL);

                $stmt->execute([
                    $engin_id,
                    $_POST['position'] ?? '',
                    $_POST['reference'] ?? '',
                    $_POST['code'] ?? '',
                    intval($_POST['quantite_stock'] ?? 0),
                    $_POST['attente_flexible'] ?? 'Non',
                    intval($_POST['compteur'] ?? 0),
                    $_POST['date_pose'] ?? null,
                    $_POST['date_depose'] ?? null,
                    intval($_POST['quantite_demandee'] ?? 1),
                    intval($_POST['quantite_recue'] ?? 0),
                    $_POST['service'] ?? '',
                    $_POST['observation'] ?? '',
                    $_POST['observation2'] ?? '',
                    $_POST['statut'] ?? 'Actif',
                    $_POST['heure_fonctionnement'] ?? null,
                    intval($_POST['nombre_pannes'] ?? 0),
                    $_POST['heures_pannes'] ?? '',
                    $id
                ]);

                header('Location: /Gestion-des-flexibles/public/dashboard?success=Flexible modifié avec succès');
                exit;
            } catch (Exception $e) {
                header('Location: /Gestion-des-flexibles/public/dashboard?error=Erreur lors de la modification');
                exit;
            }
        }

        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if (!$id) {
            header('Location: /Gestion-des-flexibles/public/dashboard?error=ID manquant');
            exit;
        }

        try {
            $db = (new \Database())->getConnection();

            // Récupérer le flexible avec l'engin
            $stmt = $db->prepare(<<<SQL
                SELECT f.*, e.nom AS engin_nom
                FROM flexibles f
                LEFT JOIN engins e ON f.engin_id = e.id
                WHERE f.id = ?
            SQL);
            $stmt->execute([$id]);
            $flexible = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$flexible) {
                header('Location: /Gestion-des-flexibles/public/dashboard?error=Flexible introuvable');
                exit;
            }

            // Récupérer la liste des engins pour le select
            $engins = $db->query('SELECT id, nom FROM engins ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);

            require __DIR__ . '/../views/editFlexible.php';

        } catch (Exception $e) {
            header('Location: /Gestion-des-flexibles/public/dashboard?error=Erreur lors de la récupération');
            exit;
        }
    }
    public function deleteFlexible()
    {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        if (!$id) {
            header('Location: /Gestion-des-flexibles/public/dashboard?error=ID manquant');
            exit;
        }

        try {
            $db = (new \Database())->getConnection();

            // Vérifier que le flexible existe
            $stmt = $db->prepare('SELECT id, engin_id FROM flexibles WHERE id = ?');
            $stmt->execute([$id]);
            $flexible = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$flexible) {
                header('Location: /Gestion-des-flexibles/public/dashboard?error=Flexible introuvable');
                exit;
            }

            // Supprimer les pannes associées (si la table existe)
            try {
                $stmt = $db->prepare('DELETE FROM pannes_flexibles WHERE flexible_id = ?');
                $stmt->execute([$id]);
            } catch (Exception $e) {
                // Table pannes_flexibles n'existe peut-être pas, on continue
            }

            // Supprimer l'historique associé
            try {
                $stmt = $db->prepare('DELETE FROM historique_flexibles WHERE flexible_id = ?');
                $stmt->execute([$id]);
            } catch (Exception $e) {
                // Table historique_flexibles n'existe peut-être pas, on continue
            }

            // Supprimer le flexible
            $stmt = $db->prepare('DELETE FROM flexibles WHERE id = ?');
            $stmt->execute([$id]);

            header('Location: /Gestion-des-flexibles/public/dashboard?success=Flexible supprimé avec succès');
            exit;

        } catch (Exception $e) {
            header('Location: /Gestion-des-flexibles/public/dashboard?error=Erreur lors de la suppression');
            exit;
        }
    }

    public function addFlexible()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /Gestion-des-flexibles/public/dashboard');
            exit;
        }
        $alert = '';
        $db = (new \Database())->getConnection();
        // Récupérer la liste des engins pour le select
        $engins = $db->query('SELECT id, nom FROM engins ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Récupération des champs (certains peuvent être vides)
            $engin_nom = $_POST['engin_id'] ?? null; // Maintenant c'est le nom de l'engin
            $position = $_POST['position'] ?? '';
            $reference = $_POST['reference'] ?? '';
            $code = $_POST['code'] ?? '';
            $quantite_stock = $_POST['quantite_stock'] ?? 0;
            $attente_flexible = $_POST['attente_flexible'] ?? 'Non';
            $compteur = $_POST['compteur'] ?? 0;
            $date_pose = $_POST['date_pose'] ?? null;
            $date_depose = $_POST['date_depose'] ?? null;
            $quantite_demandee = $_POST['quantite_demandee'] ?? 1;
            $quantite_recue = $_POST['quantite_recue'] ?? 0;
            $service = $_POST['service'] ?? '';
            $observation = $_POST['observation'] ?? '';
            $observation2 = $_POST['observation2'] ?? '';
            $statut = $_POST['statut'] ?? 'Actif';
            $heure_fonctionnement = $_POST['heure_fonctionnement'] ?? null;
            $nombre_pannes = $_POST['nombre_pannes'] ?? 0;
            $heures_pannes = $_POST['heures_pannes'] ?? '';
            // Validation minimale (engin, position, référence, code, statut)
            if (!$engin_nom || !$position || !$reference || !$code || !$statut) {
                $alert = 'Veuillez remplir les champs obligatoires.';
            } else {
                // Chercher l'engin par nom ou le créer s'il n'existe pas
                $stmt = $db->prepare('SELECT id FROM engins WHERE nom = ?');
                $stmt->execute([$engin_nom]);
                $engin = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$engin) {
                    // Créer l'engin s'il n'existe pas
                    $stmt = $db->prepare('INSERT INTO engins (nom) VALUES (?)');
                    $stmt->execute([$engin_nom]);
                    $engin_id = $db->lastInsertId();
                } else {
                    $engin_id = $engin['id'];
                }

                // Insertion dans la table flexibles (toutes les colonnes)
                $stmt = $db->prepare('INSERT INTO flexibles (engin_id, position, reference, code, quantite_stock, attente_flexible, compteur, date_pose, date_depose, quantite_demandee, quantite_recue, service, observation, observation2, statut, heure_fonctionnement, nombre_pannes, heures_pannes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([
                    $engin_id,
                    $position,
                    $reference,
                    $code,
                    $quantite_stock,
                    $attente_flexible,
                    $compteur,
                    $date_pose,
                    $date_depose,
                    $quantite_demandee,
                    $quantite_recue,
                    $service,
                    $observation,
                    $observation2,
                    $statut,
                    $heure_fonctionnement,
                    $nombre_pannes,
                    $heures_pannes
                ]);

                // Récupérer l'ID du flexible nouvellement créé
                $flexible_id = $db->lastInsertId();

                // Créer une entrée dans historique_flexibles pour laffichage dans le dashboard
                $stmt = $db->prepare('INSERT INTO historique_flexibles (flexible_id, statut, compteur) VALUES (?, ?, ?)');
                $stmt->execute([
                    $flexible_id,
                    $statut,
                    $compteur
                ]);

                $alert = 'Flexible ajouté avec succès !';
            }
        }
        require __DIR__ . '/../views/addFlexible.php';
    }

    public function updateStatus()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_statut_id'], $_POST['update_statut_value'])) {
            $flexible_id = intval($_POST['update_statut_id']);
            $new_statut = $_POST['update_statut_value'];

            try {
                $db = (new \Database())->getConnection();

                // Normaliser le statut (terminer -> Terminé)
                if ($new_statut === 'terminer') {
                    $new_statut = 'Terminé';
                }

                // Mettre à jour le statut dans flexibles
                $stmt = $db->prepare('UPDATE flexibles SET statut = ? WHERE id = ?');
                $stmt->execute([$new_statut, $flexible_id]);

                // Créer une nouvelle entrée dans historique_flexibles
                $stmt = $db->prepare('INSERT INTO historique_flexibles (flexible_id, statut, date_changement, compteur) VALUES (?, ?, NOW(), (SELECT compteur FROM flexibles WHERE id = ?))');
                $stmt->execute([$flexible_id, $new_statut, $flexible_id]);

                // Redirection vers le dashboard
                header('Location: /Gestion-des-flexibles/public/dashboard?success=1');
                exit;
            } catch (Exception $e) {
                // En cas d'erreur, rediriger avec un message d'erreur
                header('Location: /Gestion-des-flexibles/public/dashboard?error=1');
                exit;
            }
        } else {
            // Si pas de POST valide, rediriger vers le dashboard
            header('Location: /Gestion-des-flexibles/public/dashboard');
            exit;
        }
    }

    public function updateHeuresFonctionnement()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['flexible_id'], $_POST['heures_fonctionnement'])) {
            $flexible_id = intval($_POST['flexible_id']);
            $heures_fonctionnement = floatval($_POST['heures_fonctionnement']);

            try {
                $db = (new \Database())->getConnection();
                $stmt = $db->prepare('UPDATE flexibles SET heure_fonctionnement = ? WHERE id = ?');
                $stmt->execute([$heures_fonctionnement, $flexible_id]);

                header('Location: /Gestion-des-flexibles/public/dashboard?action=detailFlexible&id=' . $flexible_id . '&success=1');
                exit;
            } catch (Exception $e) {
                header('Location: /Gestion-des-flexibles/public/dashboard?action=detailFlexible&id=' . $flexible_id . '&error=1');
                exit;
            }
        } else {
            header('Location: /Gestion-des-flexibles/public/dashboard');
            exit;
        }
    }

    public function addPanne()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['flexible_id'])) {
            $flexible_id = intval($_POST['flexible_id']);
            $date_panne = $_POST['date_panne'] ?? '';
            $description = $_POST['description'] ?? '';
            $heures_reparation = floatval($_POST['heures_reparation'] ?? 0);
            $technicien = $_POST['technicien'] ?? '';

            if (!$date_panne || !$description || $heures_reparation <= 0 || !$technicien) {
                header('Location: /Gestion-des-flexibles/public/dashboard?action=detailFlexible&id=' . $flexible_id . '&error=Données manquantes');
                exit;
            }

            try {
                $db = (new \Database())->getConnection();
                $stmt = $db->prepare('INSERT INTO pannes_flexibles (flexible_id, date_panne, description, heures_reparation, technicien) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute([$flexible_id, $date_panne, $description, $heures_reparation, $technicien]);

                header('Location: /Gestion-des-flexibles/public/dashboard?action=detailFlexible&id=' . $flexible_id . '&success=Panne ajoutée');
                exit;
            } catch (Exception $e) {
                header('Location: /Gestion-des-flexibles/public/dashboard?action=detailFlexible&id=' . $flexible_id . '&error=Erreur lors de l\'ajout');
                exit;
            }
        } else {
            header('Location: /Gestion-des-flexibles/public/dashboard');
            exit;
        }
    }

    public function deletePanne()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['panne_id'])) {
            $panne_id = intval($_POST['panne_id']);

            try {
                $db = (new \Database())->getConnection();

                // Récupérer l'ID du flexible pour la redirection
                $stmt = $db->prepare('SELECT flexible_id FROM pannes_flexibles WHERE id = ?');
                $stmt->execute([$panne_id]);
                $panne = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($panne) {
                    // Supprimer la panne
                    $stmt = $db->prepare('DELETE FROM pannes_flexibles WHERE id = ?');
                    $stmt->execute([$panne_id]);

                    header('Location: /Gestion-des-flexibles/public/dashboard?action=detailFlexible&id=' . $panne['flexible_id'] . '&success=Panne supprimée');
                    exit;
                } else {
                    header('Location: /Gestion-des-flexibles/public/dashboard?error=Panne introuvable');
                    exit;
                }
            } catch (Exception $e) {
                header('Location: /Gestion-des-flexibles/public/dashboard?error=Erreur lors de la suppression');
                exit;
            }
        } else {
            header('Location: /Gestion-des-flexibles/public/dashboard');
            exit;
        }
    }

    public function exportExcel()
    {
        // Récupérer les mêmes filtres que pour l'affichage
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $filter_statut = isset($_GET['filter_statut']) ? $_GET['filter_statut'] : '';
        $filter_service = isset($_GET['filter_service']) ? $_GET['filter_service'] : '';
        $filter_date_debut = isset($_GET['filter_date_debut']) ? $_GET['filter_date_debut'] : '';
        $filter_date_fin = isset($_GET['filter_date_fin']) ? $_GET['filter_date_fin'] : '';

        try {
            $db = (new \Database())->getConnection();

            // Construction des conditions WHERE (même logique que dans index())
            $where_conditions = [];
            $params = [];

            if ($search !== '') {
                $where_conditions[] = "(e.nom LIKE :search1 OR f.reference LIKE :search2 OR f.code LIKE :search3 OR f.position LIKE :search4 OR f.service LIKE :search5)";
                $search_param = '%' . $search . '%';
                $params['search1'] = $search_param;
                $params['search2'] = $search_param;
                $params['search3'] = $search_param;
                $params['search4'] = $search_param;
                $params['search5'] = $search_param;
            }

            if ($filter_statut !== '') {
                $where_conditions[] = "f.statut = :filter_statut";
                $params['filter_statut'] = $filter_statut;
            }

            if ($filter_service !== '') {
                $where_conditions[] = "f.service = :filter_service";
                $params['filter_service'] = $filter_service;
            }

            if ($filter_date_debut !== '') {
                $where_conditions[] = "f.date_pose >= :filter_date_debut";
                $params['filter_date_debut'] = $filter_date_debut;
            }

            if ($filter_date_fin !== '') {
                $where_conditions[] = "f.date_pose <= :filter_date_fin";
                $params['filter_date_fin'] = $filter_date_fin;
            }

            $where_clause = '';
            if (!empty($where_conditions)) {
                $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
            }

            // Récupérer tous les flexibles (sans pagination pour l'export)
            $sql = "SELECT 
                f.id,
                e.nom AS engin_nom,
                f.position,
                f.reference,
                f.code,
                f.statut,
                f.compteur,
                f.date_pose,
                f.service,
                f.quantite_stock,
                f.attente_flexible,
                f.date_depose,
                f.quantite_demandee,
                f.quantite_recue,
                f.observation,
                f.observation2,
                f.heure_fonctionnement,
                f.nombre_pannes,
                f.heures_pannes
            FROM flexibles f
            LEFT JOIN engins e ON f.engin_id = e.id
            $where_clause
            ORDER BY f.id DESC";

            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $flexibles = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Générer le fichier Excel
            $this->generateExcelFile($flexibles, $search, $filter_statut, $filter_service, $filter_date_debut, $filter_date_fin);

        } catch (Exception $e) {
            header('Location: /Gestion-des-flexibles/public/dashboard?error=Erreur lors de l\'export Excel');
            exit;
        }
    }

    private function generateExcelFile($flexibles, $search, $filter_statut, $filter_service, $filter_date_debut, $filter_date_fin)
    {
        // Créer le contenu CSV (format simple pour Excel)
        $filename = 'flexibles_export_' . date('Y-m-d_H-i-s') . '.csv';

        // Headers pour le téléchargement
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-cache, must-revalidate');
        header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');

        // Créer le fichier CSV
        $output = fopen('php://output', 'w');

        // BOM UTF-8 pour Excel
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        // En-têtes des colonnes
        $headers = [
            'ID',
            'Engin',
            'Position',
            'Référence',
            'Code',
            'Statut',
            'Compteur (HM)',
            'Date pose',
            'Service',
            'Quantité stock',
            'En attente',
            'Date dépose',
            'Quantité demandée',
            'Quantité reçue',
            'Heures fonctionnement',
            'Nombre pannes',
            'Heures pannes',
            'Observation 1',
            'Observation 2'
        ];

        fputcsv($output, $headers, ';');

        // Données
        foreach ($flexibles as $flexible) {
            $row = [
                $flexible['id'],
                $flexible['engin_nom'] ?? '',
                $flexible['position'] ?? '',
                $flexible['reference'] ?? '',
                $flexible['code'] ?? '',
                $flexible['statut'] ?? '',
                $flexible['compteur'] ?? '',
                $flexible['date_pose'] ?? '',
                $flexible['service'] ?? '',
                $flexible['quantite_stock'] ?? '',
                $flexible['attente_flexible'] ?? '',
                $flexible['date_depose'] ?? '',
                $flexible['quantite_demandee'] ?? '',
                $flexible['quantite_recue'] ?? '',
                $flexible['heure_fonctionnement'] ?? '',
                $flexible['nombre_pannes'] ?? '',
                $flexible['heures_pannes'] ?? '',
                $flexible['observation'] ?? '',
                $flexible['observation2'] ?? ''
            ];

            fputcsv($output, $row, ';');
        }

        fclose($output);
        exit;
    }
}







