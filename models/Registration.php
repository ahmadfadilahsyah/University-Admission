<?php
require_once 'config/database.php';

class Registration {
    private $pdo;
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getByUserId($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM registrations WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createOrUpdate($userId, $data) {
        $check = $this->getByUserId($userId);
        if($check) {
            $sql = "UPDATE registrations SET status=?, id_card_path=?, diploma_path=?, photo_path=? WHERE user_id=?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$data['status'], $data['id_card_path'], $data['diploma_path'], $data['photo_path'], $userId]);
        } else {
            $sql = "INSERT INTO registrations (user_id, status, id_card_path, diploma_path, photo_path) VALUES (?,?,?,?,?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$userId, $data['status'], $data['id_card_path'], $data['diploma_path'], $data['photo_path']]);
        }
    }

    public function updateExamScore($userId, $score, $status) {
        $sql = "UPDATE registrations SET exam_score=?, status=? WHERE user_id=?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$score, $status, $userId]);
    }

    public function updateReenrollment($userId, $paymentStatus) {
        $sql = "UPDATE registrations SET reenrollment_payment_status=?, status='completed' WHERE user_id=?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$paymentStatus, $userId]);
    }

    public function updateDecision($userId, $decision, $announcementText) {
        $sql = "UPDATE registrations SET decision=?, announcement_text=?, status='announced' WHERE user_id=?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$decision, $announcementText, $userId]);
    }

    // Tambahkan method ini ke models/Registration.php
    public function updateStatus($userId, $status) {
        $sql = "UPDATE registrations SET status = ? WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$status, $userId]);
    }

    public function updateExamDate($userId, $examDate) {
        $sql = "UPDATE registrations SET exam_date = ? WHERE user_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$examDate, $userId]);
    }
}