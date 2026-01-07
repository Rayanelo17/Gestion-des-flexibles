<?php
require_once __DIR__ . '/../../core/Database.php';

class Flexible
{
    private $conn;
    private $table = 'flexibles';

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
        
        // Ajouter/modifier les colonnes nécessaires
        try {
            $this->conn->exec("ALTER TABLE flexibles ADD COLUMN IF NOT EXISTS image_url VARCHAR(255) DEFAULT NULL");
            $this->conn->exec("ALTER TABLE flexibles ADD COLUMN IF NOT EXISTS numero_composition VARCHAR(255) NOT NULL DEFAULT ''");
            $this->conn->exec("ALTER TABLE flexibles DROP COLUMN IF EXISTS schema_x");
            $this->conn->exec("ALTER TABLE flexibles DROP COLUMN IF EXISTS schema_y");
        } catch (PDOException $e) {
            // Les colonnes existent déjà ou une autre erreur s'est produite
        }
    }

    public function getCatalogue()
    {
        // Récupérer tous les flexibles
        $sql = "SELECT * FROM flexibles";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $flexibles = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // Pour chaque flexible, charger les pièces associées (table parts_nb)
        foreach ($flexibles as &$flex) {
            $flex['partNumbers'] = $this->getPartsForFlexible($flex['id'], $flex['reference']);
        }
        return $flexibles;
    }

    private function getPartsForFlexible($flexibleId, $reference)
    {
        // Correction : la table parts_nb n'a pas flexible_id, on filtre uniquement sur reference
        $sql = "SELECT * FROM parts_nb WHERE reference = :reference";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':reference', $reference);
        $stmt->execute();
        $parts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $result = [];
        foreach ($parts as $p) {
            $result[] = [
                'number' => isset($p['number']) ? $p['number'] : '',
                'x' => isset($p['x']) ? (int) $p['x'] : 0,
                'y' => isset($p['y']) ? (int) $p['y'] : 0,
                'description' => $p['description']
            ];
        }
        return $result;
    }

    public function getCatalogueParts()
    {
        $sql = "SELECT parts_nb.*, engins.nom AS engin_nom, flexibles.observation2, flexibles.description2, parts_nb.description, parts_nb.image_url, parts_nb.numero_piece, flexibles.numero_composition FROM parts_nb LEFT JOIN engins ON parts_nb.engin_id = engins.id LEFT JOIN flexibles ON parts_nb.reference = flexibles.reference ORDER BY parts_nb.id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSchemaParts($reference)
    {
        $sql = "SELECT numero, x, y, image_url FROM schema_parts WHERE reference = :reference";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':reference', $reference);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function create($data)
    {
        try {
            $this->conn->beginTransaction();
            
            // Préparer la requête d'insertion sans schema_x et schema_y
            $sql = "INSERT INTO flexibles (
                engin_id, position, reference, code, quantite_stock, attente_flexible, 
                compteur, date_pose, date_depose, quantite_demandee, numero_composition,
                quantite_recue, service, statut, heure_fonctionnement, nombre_pannes,
                heures_pannes, observation, observation2, image_url
            ) VALUES (
                :engin_id, :position, :reference, :code, :quantite_stock, :attente_flexible,
                :compteur, :date_pose, :date_depose, :quantite_demandee, :numero_composition,
                :quantite_recue, :service, :statut, :heure_fonctionnement, :nombre_pannes,
                :heures_pannes, :observation, :observation2, :image_url
            )";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($data);
            $flexibleId = $this->conn->lastInsertId();
            
            // Ajouter l'entrée dans l'historique avec la structure existante
            $historiqueData = [
                'flexible_id' => $flexibleId,
                'statut' => $data['statut'],
                'compteur' => $data['compteur'] ?? 0
            ];

            $sql = "INSERT INTO historique_flexibles (flexible_id, statut, date_changement, compteur) VALUES (:flexible_id, :statut, NOW(), :compteur)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($historiqueData);
            
            $this->conn->commit();
            return $flexibleId;
            
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw new Exception("Erreur lors de l'ajout du flexible: " . $e->getMessage());
        }
    }
    
    public function getById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getFlexiblesForCatalogue()
    {
        $sql = "SELECT 
                    f.reference, 
                    f.code as description, 
                    e.nom AS engin_nom,
                    f.image_url,
                    f.numero_composition,
                    NULL as numero_piece,
                    'flexible' as source_type
                FROM flexibles f 
                LEFT JOIN engins e ON f.engin_id = e.id 
                ORDER BY f.id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
