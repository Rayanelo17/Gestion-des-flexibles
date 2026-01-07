<?php
require_once __DIR__ . '/../../core/Database.php';

class StatistiquesAvanceesController
{
    public function index()
    {
        // Filtres
        $mois = isset($_GET['mois']) ? $_GET['mois'] : date('Y-m');
        $annee = isset($_GET['annee']) ? $_GET['annee'] : date('Y');
        $vue = isset($_GET['vue']) ? $_GET['vue'] : 'mois'; // mois ou annee
        
        try {
            $db = (new \Database())->getConnection();
            
            // 1. Statistiques par désignation (type de flexible)
            $statsDesignation = $this->getStatistiquesDesignation($db, $mois, $annee, $vue);
            
            // 2. Statistiques par engin
            $statsEngin = $this->getStatistiquesEngin($db, $mois, $annee, $vue);
            
            // 3. Top 5 flexibles les plus consommés
            $top5Flexibles = $this->getTop5Flexibles($db, $mois, $annee, $vue);
            
            // 4. Données pour graphiques
            $graphiqueData = $this->getGraphiqueData($db, $mois, $annee, $vue);
            
            // 5. Statistiques globales
            $statsGlobales = $this->getStatistiquesGlobales($db, $mois, $annee, $vue);
            
            require_once __DIR__ . '/../views/statistiques-avancees.php';
            
        } catch (Exception $e) {
            die('Erreur lors du chargement des statistiques : ' . htmlspecialchars($e->getMessage()));
        }
    }
    
    private function getStatistiquesDesignation($db, $mois, $annee, $vue)
    {
        if ($vue === 'mois') {
            $where = "WHERE DATE_FORMAT(date_demande, '%Y-%m') = ?";
            $params = [$mois];
        } else {
            $where = "WHERE YEAR(date_demande) = ?";
            $params = [$annee];
        }
        
        $sql = "SELECT 
                    designation,
                    SUM(quantite_demandee) as total_demande,
                    SUM(CASE 
                        WHEN quantite_recue = 'MQE' OR quantite_recue IS NULL THEN 0 
                        ELSE CAST(quantite_recue AS UNSIGNED) 
                    END) as total_recu,
                    ROUND(
                        SUM(CASE 
                            WHEN quantite_recue = 'MQE' OR quantite_recue IS NULL THEN 0 
                            ELSE CAST(quantite_recue AS UNSIGNED) 
                        END) / SUM(quantite_demandee) * 100, 2
                    ) as taux_couverture
                FROM demandes_flexibles 
                $where
                GROUP BY designation
                ORDER BY total_recu DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Ajouter les alertes
        foreach ($results as &$row) {
            $row['alerte'] = $row['taux_couverture'] < 50;
        }
        
        return $results;
    }
    
    private function getStatistiquesEngin($db, $mois, $annee, $vue)
    {
        if ($vue === 'mois') {
            $where = "WHERE DATE_FORMAT(date_demande, '%Y-%m') = ?";
            $params = [$mois];
        } else {
            $where = "WHERE YEAR(date_demande) = ?";
            $params = [$annee];
        }
        
        $sql = "SELECT 
                    engin,
                    SUM(CASE 
                        WHEN quantite_recue = 'MQE' OR quantite_recue IS NULL THEN 0 
                        ELSE CAST(quantite_recue AS UNSIGNED) 
                    END) as total_consommation,
                    COUNT(*) as nombre_demandes
                FROM demandes_flexibles 
                $where
                GROUP BY engin
                ORDER BY total_consommation DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function getTop5Flexibles($db, $mois, $annee, $vue)
    {
        if ($vue === 'mois') {
            $where = "WHERE DATE_FORMAT(date_demande, '%Y-%m') = ?";
            $params = [$mois];
        } else {
            $where = "WHERE YEAR(date_demande) = ?";
            $params = [$annee];
        }
        
        $sql = "SELECT 
                    designation,
                    SUM(CASE 
                        WHEN quantite_recue = 'MQE' OR quantite_recue IS NULL THEN 0 
                        ELSE CAST(quantite_recue AS UNSIGNED) 
                    END) as total_consomme,
                    COUNT(*) as nombre_demandes
                FROM demandes_flexibles 
                $where
                GROUP BY designation
                ORDER BY total_consomme DESC
                LIMIT 5";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function getGraphiqueData($db, $mois, $annee, $vue)
    {
        // Données pour graphique en barres (consommation par engin)
        $statsEngin = $this->getStatistiquesEngin($db, $mois, $annee, $vue);
        
        return [
            'labels_engins' => array_column($statsEngin, 'engin'),
            'data_engins' => array_column($statsEngin, 'total_consommation'),
            'top5' => $this->getTop5Flexibles($db, $mois, $annee, $vue)
        ];
    }
    
    private function getStatistiquesGlobales($db, $mois, $annee, $vue)
    {
        if ($vue === 'mois') {
            $where = "WHERE DATE_FORMAT(date_demande, '%Y-%m') = ?";
            $params = [$mois];
        } else {
            $where = "WHERE YEAR(date_demande) = ?";
            $params = [$annee];
        }
        
        $sql = "SELECT 
                    COUNT(*) as total_demandes,
                    SUM(quantite_demandee) as total_quantite_demandee,
                    SUM(CASE 
                        WHEN quantite_recue = 'MQE' OR quantite_recue IS NULL THEN 0 
                        ELSE CAST(quantite_recue AS UNSIGNED) 
                    END) as total_quantite_recue,
                    COUNT(DISTINCT engin) as nombre_engins,
                    COUNT(DISTINCT designation) as nombre_types_flexibles
                FROM demandes_flexibles 
                $where";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Calculer le taux global
        $result['taux_global'] = $result['total_quantite_demandee'] > 0 
            ? round(($result['total_quantite_recue'] / $result['total_quantite_demandee']) * 100, 2)
            : 0;
            
        return $result;
    }
}