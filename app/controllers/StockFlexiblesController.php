<?php
require_once __DIR__ . '/../../core/Database.php';

class StockFlexiblesController
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function index()
    {
        // Pagination
        $perPage = 20;
        $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
        $offset = ($page - 1) * $perPage;
        
        // Récupération des données avec filtres de stock
        $search = $_GET['search'] ?? '';
        $filter = $_GET['filter'] ?? 'tous';

        // Construction de la requête pour demandes_flexibles
        $sql = "SELECT d.id, d.designation as reference, '' as code, d.engin, 
                       '' as position, d.quantite_demandee, d.quantite_recue,
                       d.observations, d.date_demande, 
                       CASE 
                           WHEN d.quantite_recue = 'MQE' OR d.quantite_recue = 0 OR d.quantite_recue IS NULL OR CAST(d.quantite_recue AS UNSIGNED) < d.quantite_demandee THEN 'Rupture'
                           WHEN CAST(d.quantite_recue AS UNSIGNED) >= d.quantite_demandee THEN 'Disponible'
                           ELSE 'Rupture'
                       END as statut_stock
                FROM demandes_flexibles d
                WHERE 1=1";

        $params = [];

        // Filtre de recherche
        if ($search) {
            $sql .= " AND (d.designation LIKE :search OR d.engin LIKE :search2)";
            $params['search'] = '%' . $search . '%';
            $params['search2'] = '%' . $search . '%';
        }

        // Filtre par statut
        switch ($filter) {
            case 'disponible':
                $sql .= " AND d.quantite_recue != 'MQE' AND d.quantite_recue != 0 AND d.quantite_recue IS NOT NULL AND CAST(d.quantite_recue AS UNSIGNED) >= d.quantite_demandee";
                break;
            case 'rupture':
                $sql .= " AND (d.quantite_recue = 'MQE' OR d.quantite_recue = 0 OR d.quantite_recue IS NULL OR CAST(d.quantite_recue AS UNSIGNED) < d.quantite_demandee)";
                break;
        }

        // Compter le total pour pagination
        $count_sql = "SELECT COUNT(*) FROM demandes_flexibles d WHERE 1=1";
        if ($search) {
            $count_sql .= " AND (d.designation LIKE :search OR d.engin LIKE :search2)";
        }
        switch ($filter) {
            case 'disponible':
                $count_sql .= " AND d.quantite_recue != 'MQE' AND d.quantite_recue != 0 AND d.quantite_recue IS NOT NULL AND CAST(d.quantite_recue AS UNSIGNED) >= d.quantite_demandee";
                break;
            case 'rupture':
                $count_sql .= " AND (d.quantite_recue = 'MQE' OR d.quantite_recue = 0 OR d.quantite_recue IS NULL OR CAST(d.quantite_recue AS UNSIGNED) < d.quantite_demandee)";
                break;
        }

        $count_stmt = $this->db->prepare($count_sql);
        foreach ($params as $key => $value) {
            $count_stmt->bindValue(':' . $key, $value);
        }
        $count_stmt->execute();
        $total_records = $count_stmt->fetchColumn();
        $totalPages = ceil($total_records / $perPage);

        // Requête avec pagination
        $sql .= " ORDER BY d.date_demande DESC LIMIT $perPage OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->execute();
        $flexibles = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Calcul des statistiques sur TOUS les enregistrements (sans filtres)
        $stats_sql = "SELECT 
                        COUNT(*) as total,
                        SUM(CASE 
                            WHEN d.quantite_recue != 'MQE' AND d.quantite_recue != 0 AND d.quantite_recue IS NOT NULL AND CAST(d.quantite_recue AS UNSIGNED) >= d.quantite_demandee THEN 1 
                            ELSE 0 
                        END) as disponible,
                        SUM(CASE 
                            WHEN d.quantite_recue = 'MQE' OR d.quantite_recue = 0 OR d.quantite_recue IS NULL OR CAST(d.quantite_recue AS UNSIGNED) < d.quantite_demandee THEN 1 
                            ELSE 0 
                        END) as rupture
                      FROM demandes_flexibles d";
        
        // PAS de WHERE clause pour les statistiques globales
        $stats_stmt = $this->db->prepare($stats_sql);
        $stats_stmt->execute();
        $stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);
        
        $total = $stats['total'];
        $disponible = $stats['disponible'];
        $rupture = $stats['rupture'];
        $non_recus = 0;

        include __DIR__ . '/../views/stock-flexibles.php';
    }
}









