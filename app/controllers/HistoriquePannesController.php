<?php
require_once __DIR__ . '/../../core/Database.php';
class HistoriquePannesController
{
    public function index()
    {
        // Gestion des actions POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            
            if ($action === 'editPanne') {
                $this->editPanne();
                return;
            } elseif ($action === 'deletePanne') {
                $this->deletePanne();
                return;
            }
        }
        
        // Gestion des actions GET
        if (isset($_GET['action']) && $_GET['action'] === 'getPanne') {
            $this->getPanne();
            return;
        }
        
        $db = new Database();
        $conn = $db->getConnection();
        
        // Récupérer la liste des engins pour le filtre
        $engins = $conn->query('SELECT id, nom FROM engins ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);
        $engin_id = isset($_GET['engin_id']) && $_GET['engin_id'] !== '' ? intval($_GET['engin_id']) : null;
        $periode = $_GET['periode'] ?? '';
        $search = trim($_GET['search'] ?? '');
        
        $sql = "SELECT p.*, f.position, f.reference, f.code, e.nom AS engin
                FROM pannes_flexibles p
                JOIN flexibles f ON p.flexible_id = f.id
                JOIN engins e ON f.engin_id = e.id";
        
        $where = [];
        $params = [];
        
        if ($engin_id) {
            $where[] = "e.id = :engin_id";
            $params['engin_id'] = $engin_id;
        }
        
        if ($periode) {
            if ($periode === 'today') {
                $where[] = "DATE(p.date_panne) = CURDATE()";
            } elseif ($periode === 'month') {
                $where[] = "MONTH(p.date_panne) = MONTH(CURDATE()) AND YEAR(p.date_panne) = YEAR(CURDATE())";
            } elseif ($periode === 'year') {
                $where[] = "YEAR(p.date_panne) = YEAR(CURDATE())";
            }
        }
        
        if ($search) {
            $where[] = "(e.nom LIKE :search OR f.position LIKE :search OR p.description LIKE :search OR p.technicien LIKE :search)";
            $params['search'] = "%$search%";
        }
        
        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        
        $sql .= " ORDER BY p.date_panne DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        $pannes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Statistiques dynamiques
        $total_pannes = count($pannes);
        $en_cours = 0;
        $reparees = 0;
        $temps_total = 0.0;
        
        foreach ($pannes as $p) {
            if (isset($p['statut'])) {
                if ($p['statut'] === 'En cours')
                    $en_cours++;
                if ($p['statut'] === 'Réparé' || $p['statut'] === 'Terminé')
                    $reparees++;
            } else {
                $reparees++; // Par défaut considéré comme réparé
            }
            $temps_total += floatval($p['heures_reparation']);
        }
        
        require_once __DIR__ . '/../views/historique-pannes.php';
    }

    private function editPanne()
    {
        try {
            $conn = (new \Database())->getConnection();
            
            $panne_id = intval($_POST['panne_id']);
            $date_panne = $_POST['date_panne'];
            $description = $_POST['description'];
            $heures_reparation = floatval($_POST['heures_reparation']);
            $technicien = $_POST['technicien'];
            $statut = $_POST['statut'] ?? 'Réparé';
            
            // Vérifier d'abord si la colonne statut existe
            $checkColumn = $conn->query("SHOW COLUMNS FROM pannes_flexibles LIKE 'statut'");
            $hasStatutColumn = $checkColumn->rowCount() > 0;
            
            if ($hasStatutColumn) {
                $stmt = $conn->prepare('UPDATE pannes_flexibles SET date_panne = ?, description = ?, heures_reparation = ?, technicien = ?, statut = ? WHERE id = ?');
                $stmt->execute([$date_panne, $description, $heures_reparation, $technicien, $statut, $panne_id]);
            } else {
                // Si la colonne statut n'existe pas, on l'ajoute d'abord
                $conn->exec("ALTER TABLE pannes_flexibles ADD COLUMN statut VARCHAR(50) DEFAULT 'Réparé'");
                $stmt = $conn->prepare('UPDATE pannes_flexibles SET date_panne = ?, description = ?, heures_reparation = ?, technicien = ?, statut = ? WHERE id = ?');
                $stmt->execute([$date_panne, $description, $heures_reparation, $technicien, $statut, $panne_id]);
            }
            
            header('Location: /Gestion-des-flexibles/public/historique-pannes?success=Panne modifiée avec succès');
            exit;
        } catch (Exception $e) {
            error_log("Erreur modification panne: " . $e->getMessage());
            header('Location: /Gestion-des-flexibles/public/historique-pannes?error=' . urlencode($e->getMessage()));
            exit;
        }
    }

    private function deletePanne()
    {
        try {
            $conn = (new \Database())->getConnection();
            $panne_id = intval($_POST['panne_id']);
            
            $stmt = $conn->prepare('DELETE FROM pannes_flexibles WHERE id = ?');
            $stmt->execute([$panne_id]);
            
            header('Location: /Gestion-des-flexibles/public/historique-pannes?success=Panne supprimée avec succès');
            exit;
        } catch (Exception $e) {
            header('Location: /Gestion-des-flexibles/public/historique-pannes?error=Erreur lors de la suppression');
            exit;
        }
    }

    private function getPanne()
    {
        try {
            $conn = (new \Database())->getConnection();
            $panne_id = intval($_GET['id']);
            
            $stmt = $conn->prepare('SELECT * FROM pannes_flexibles WHERE id = ?');
            $stmt->execute([$panne_id]);
            $panne = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Ajouter le statut par défaut si il n'existe pas
            if ($panne && !isset($panne['statut'])) {
                $panne['statut'] = 'Réparé';
            }
            
            header('Content-Type: application/json');
            echo json_encode($panne);
            exit;
        } catch (Exception $e) {
            error_log("Erreur getPanne: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la récupération: ' . $e->getMessage()]);
            exit;
        }
    }
}
