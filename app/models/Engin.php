<?php
require_once __DIR__ . '/../../core/Database.php';

class Engin
{
    private $conn;
    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }
    public function getAll()
    {
        $stmt = $this->conn->query('SELECT * FROM engins ORDER BY nom');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function add($nom)
    {
        $stmt = $this->conn->prepare('INSERT INTO engins (nom) VALUES (:nom)');
        return $stmt->execute(['nom' => $nom]);
    }
    public function edit($id, $nom)
    {
        $stmt = $this->conn->prepare('UPDATE engins SET nom = :nom WHERE id = :id');
        return $stmt->execute(['nom' => $nom, 'id' => $id]);
    }
    public function delete($id)
    {
        $stmt = $this->conn->prepare('DELETE FROM engins WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}