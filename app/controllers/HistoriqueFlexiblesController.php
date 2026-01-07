<?php
require_once __DIR__ . '/../../core/Database.php';

class HistoriqueFlexiblesController
{
    public function index()
    {
        // Pagination
        $perPage = 20;
        $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $offset = ($page - 1) * $perPage;
        
        // Recherche et filtres
        $search = isset($_GET['search']) ? trim($_GET['search']) : '';
        $date_debut = isset($_GET['date_debut']) ? $_GET['date_debut'] : '';
        $date_fin = isset($_GET['date_fin']) ? $_GET['date_fin'] : '';
        
        try {
            $db = (new \Database())->getConnection();
            
            // Construction de la requête avec recherche et filtres
            $where = [];
            $params = [];
            
            if ($search !== '') {
                $where[] = "(designation LIKE ? OR engin LIKE ? OR observations LIKE ?)";
                $search_param = '%' . $search . '%';
                $params[] = $search_param;
                $params[] = $search_param;
                $params[] = $search_param;
            }
            
            if ($date_debut !== '') {
                $where[] = "date_demande >= ?";
                $params[] = $date_debut;
            }
            
            if ($date_fin !== '') {
                $where[] = "date_demande <= ?";
                $params[] = $date_fin;
            }
            
            $where_clause = '';
            if (!empty($where)) {
                $where_clause = 'WHERE ' . implode(' AND ', $where);
            }
            
            // Compter le nombre total d'enregistrements pour la pagination
            $count_sql = "SELECT COUNT(*) FROM demandes_flexibles $where_clause";
            $count_stmt = $db->prepare($count_sql);
            $count_stmt->execute($params);
            $total = $count_stmt->fetchColumn();
            $totalPages = ceil($total / $perPage);
            
            // Récupérer les données avec pagination - utiliser LIMIT avec valeurs directes
            $sql = "SELECT * FROM demandes_flexibles $where_clause ORDER BY date_demande DESC LIMIT $perPage OFFSET $offset";
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Total pour l'affichage du nombre total dans le tableau
            $total_demandes = $total;
            
            // Charger la vue
            require __DIR__ . '/../views/historique-flexibles.php';
            
        } catch (Exception $e) {
            die('Erreur lors de la récupération des demandes de flexibles : ' . htmlspecialchars($e->getMessage()));
        }
    }
}
