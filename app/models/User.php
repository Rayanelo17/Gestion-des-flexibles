<?php
// app/models/User.php
require_once __DIR__ . '/../../core/Database.php';

class User
{
    private $conn;
    private $table = 'users';

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }
    
    // Récupère tous les utilisateurs
    public function getAll()
    {
        $sql = "SELECT * FROM " . $this->table . " ORDER BY nom ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Récupère un utilisateur par son ID
    public function getById($id)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Vérifie si l'email existe déjà
    public function emailExists($email)
    {
        $sql = "SELECT id FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
    }

    // Inscription d'un nouvel utilisateur
    public function register($data)
    {
        $sql = "INSERT INTO " . $this->table . " (nom, prenom, email, password, service, section, role) VALUES (:nom, :prenom, :email, :password, :service, :section, :role)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':nom', $data['nom']);
        $stmt->bindParam(':prenom', $data['prenom']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':password', $data['password']); // déjà hashé
        $stmt->bindParam(':service', $data['service']);
        $stmt->bindParam(':section', $data['section']); // string (ex: "camion,bull")
        $stmt->bindParam(':role', $data['role']);
        return $stmt->execute();
    }

    // Connexion utilisateur : retourne les infos si OK, sinon false
    public function login($email, $password)
    {
        $sql = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    
    // Modifie un utilisateur
    public function edit($id, $data)
    {
        $sql = "UPDATE " . $this->table . " SET nom = :nom, prenom = :prenom, email = :email, service = :service, section = :section, role = :role WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nom', $data['nom']);
        $stmt->bindParam(':prenom', $data['prenom']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':service', $data['service']);
        $stmt->bindParam(':section', $data['section']);
        $stmt->bindParam(':role', $data['role']);
        return $stmt->execute();
    }
    
    // Modifie le mot de passe d'un utilisateur
    public function updatePassword($id, $password)
    {
        $sql = "UPDATE " . $this->table . " SET password = :password WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':password', $password); // déjà hashé
        return $stmt->execute();
    }
    
    // Supprime un utilisateur
    public function delete($id)
    {
        $sql = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
