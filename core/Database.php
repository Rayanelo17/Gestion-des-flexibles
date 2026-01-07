<?php
// core/Database.php
// Classe de connexion à la base de données (PDO)
class Database
{
    private $host = 'localhost'; // à adapter si besoin
    private $db_name = 'gestion_flexibles'; // à adapter selon ta base
    private $username = 'root'; // à adapter
    private $password = '';
    private $conn;

    public function getConnection()
    {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            // Message d'erreur générique pour la sécurité
            die('Erreur de connexion à la base de données.');
        }
        return $this->conn;
    }
}
