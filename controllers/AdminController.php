<?php
require_once 'models/Registration.php';
require_once 'models/User.php';

class AdminController {
    private $regModel;
    private $userModel;

    public function __construct() {
        if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
            header('Location: /university_admission/login');
            exit;
        }
        $this->regModel = new Registration();
        $this->userModel = new User();
    }

    public function dashboard() {
        $candidates = $this->userModel->getAllCandidates();
        $registrations = [];
        foreach($candidates as $candidate) {
            $reg = $this->regModel->getByUserId($candidate['id']);
            $registrations[$candidate['id']] = $reg;
        }
        require 'views/admin/dashboardAdmin.php';
    }

    public function reviewDocuments() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userId = $_POST['user_id'];
            $status = $_POST['review_status'];
            $notes = $_POST['notes'];

            if($status == 'approved') {
                $newStatus = 'doc_review';
            } elseif($status == 'rejected') {
                $newStatus = 'rejected';
            } else {
                $newStatus = 'need_revision';
            }
            $this->regModel->updateStatus($userId, $newStatus);
            $this->saveDocReview($userId, $status, $notes);

            $_SESSION['message'] = "Dokumen berhasil direview.";
            header('Location: /university_admission/dashboard/admin');
            exit;
        }

        $candidates = $this->userModel->getAllCandidates();
        $pendingDocs = [];
        foreach($candidates as $c) {
            $reg = $this->regModel->getByUserId($c['id']);
            if($reg && $reg['status'] == 'submitted') {
                $c['registration'] = $reg;
                $pendingDocs[] = $c;
            }
        }
        require 'views/admin/review_document.php'; // ← perbaikan nama file
    }

    public function scheduleExam() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userId = $_POST['user_id'];
            $examDate = $_POST['exam_date'];
            $this->regModel->updateExamDate($userId, $examDate);
            $this->regModel->updateStatus($userId, 'exam_scheduled');
            $_SESSION['message'] = "Jadwal ujian ditetapkan.";
            header('Location: /university_admission/dashboard/admin');
            exit;
        }

        $candidates = $this->userModel->getAllCandidates();
        $pendingExam = [];
        foreach($candidates as $c) {
            $reg = $this->regModel->getByUserId($c['id']);
            if($reg && $reg['status'] == 'doc_review') {
                $c['registration'] = $reg;
                $pendingExam[] = $c;
            }
        }
        require 'views/admin/schedule_exam.php';
    }

    public function inputScore() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userId = $_POST['user_id'];
            $score = (int)$_POST['exam_score'];
            $this->regModel->updateExamScore($userId, $score, 'exam_done');
            $_SESSION['message'] = "Nilai ujian berhasil disimpan.";
            header('Location: /university_admission/dashboard/admin');
            exit;
        }

        $candidates = $this->userModel->getAllCandidates();
        $pendingScore = [];
        foreach($candidates as $c) {
            $reg = $this->regModel->getByUserId($c['id']);
            if($reg && $reg['status'] == 'exam_scheduled' && is_null($reg['exam_score'])) {
                $c['registration'] = $reg;
                $pendingScore[] = $c;
            }
        }
        require 'views/admin/input_score.php';
    }

    public function announceResult() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userId = $_POST['user_id'];
            $decision = $_POST['decision'];
            $announcementText = $_POST['announcement_text'];
            $this->regModel->updateDecision($userId, $decision, $announcementText);
            $_SESSION['message'] = "Hasil pengumuman telah dipublikasikan.";
            header('Location: /university_admission/dashboard/admin');
            exit;
        }

        $candidates = $this->userModel->getAllCandidates();
        $pendingAnnounce = [];
        foreach($candidates as $c) {
            $reg = $this->regModel->getByUserId($c['id']);
            if($reg && $reg['status'] == 'exam_done' && $reg['decision'] == 'pending') {
                $c['registration'] = $reg;
                $pendingAnnounce[] = $c;
            }
        }
        require 'views/admin/announce_result.php';
    }

    private function saveDocReview($userId, $status, $notes) {
        global $pdo;
        $reg = $this->regModel->getByUserId($userId);
        if(!$reg) return;
        $stmt = $pdo->prepare("INSERT INTO doc_reviews (registration_id, reviewed_by, notes, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$reg['id'], $_SESSION['user']['id'], $notes, $status]);
    }
}
?>