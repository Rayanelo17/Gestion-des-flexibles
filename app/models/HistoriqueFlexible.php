<?php
require_once __DIR__ . '/../../core/Database.php';

class HistoriqueFlexible
{
    private $conn;
    private $table = 'historique_flexibles';

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }
}