<?php

class StatistiquesController
{
    public function index()
    {
        // Filtres
        $mois = isset($_GET['mois']) ? $_GET['mois'] : date('Y-m');
        $annee = isset($_GET['annee']) ? $_GET['annee'] : date('Y');
        $vue = isset($_GET['vue']) ? $_GET['vue'] : 'annee';
        
        try {
            $db = (new \Database())->getConnection();

            // 1. Statistiques par designation
            $statistiquesDesignation = $this->getStatistiquesDesignation($db, $mois, $annee, $vue);

            // 2. Consommation par engin
            $consommationParEngin = $this->getConsommationParEngin($db, $mois, $annee, $vue);

            // 3. Top 5 flexibles les plus consommés
            $top5Flexibles = $this->getTop5Flexibles($db, $mois, $annee, $vue);

            // 4. Statistiques globales
            $statistiquesGlobales = $this->getStatistiquesGlobales($db, $mois, $annee, $vue);

            // 5. Évolution mensuelle
            $evolutionMensuelle = $this->getEvolutionMensuelle($db, $vue, $annee);

            // Préparer les données pour les graphiques
            $labelsEngins = array_column($consommationParEngin, 'engin');
            $dataEngins = array_column($consommationParEngin, 'total_consomme');

            $labelsFlexibles = array_column($top5Flexibles, 'designation');
            $dataFlexibles = array_column($top5Flexibles, 'total_consomme');

            $labelsEvolution = array_column($evolutionMensuelle, 'mois');
            $dataEvolution = array_column($evolutionMensuelle, 'total');

            $colors = ['#3a7636', '#28a745', '#17a2b8', '#ffc107', '#dc3545'];

            require_once __DIR__ . '/../views/statistiques.php';

        } catch (Exception $e) {
            header('Location: /Gestion-des-flexibles/public/dashboard?error=Erreur lors du chargement des statistiques');
            exit;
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
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getConsommationParEngin($db, $mois, $annee, $vue)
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
                    END) as total_consomme
                FROM demandes_flexibles 
                $where
                GROUP BY engin
                ORDER BY total_consomme DESC
                LIMIT 5";
        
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
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function getEvolutionMensuelle($db, $vue, $annee)
    {
        if ($vue === 'annee') {
            $sql = "SELECT 
                        DATE_FORMAT(date_demande, '%Y-%m') as mois,
                        SUM(CASE 
                            WHEN quantite_recue = 'MQE' OR quantite_recue IS NULL THEN 0 
                            ELSE CAST(quantite_recue AS UNSIGNED) 
                        END) as total
                    FROM demandes_flexibles 
                    WHERE YEAR(date_demande) = ?
                    GROUP BY DATE_FORMAT(date_demande, '%Y-%m')
                    ORDER BY mois";
            $params = [$annee];
        } else {
            $sql = "SELECT 
                        DATE_FORMAT(date_demande, '%Y-%m') as mois,
                        SUM(CASE 
                            WHEN quantite_recue = 'MQE' OR quantite_recue IS NULL THEN 0 
                            ELSE CAST(quantite_recue AS UNSIGNED) 
                        END) as total
                    FROM demandes_flexibles 
                    WHERE date_demande >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                    GROUP BY DATE_FORMAT(date_demande, '%Y-%m')
                    ORDER BY mois";
            $params = [];
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
