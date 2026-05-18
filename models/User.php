<?php
require_once 'config/database.php';

class User {
    private $pdo;
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAllCandidates() {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE role = 'candidate' ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCandidateWithRegistration($userId) {
        $stmt = $this->pdo->prepare("SELECT u.*, r.* FROM users u LEFT JOIN registrations r ON u.id = r.user_id WHERE u.id = ? AND u.role = 'candidate'");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Tambahkan ke models/User.php
    public function findByEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $email, $password, $role) {
        $stmt = $this->pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        if($stmt->execute([$name, $email, $password, $role])) {
            return $this->pdo->lastInsertId();
        }
        return false;
    }
}