<?php
require_once 'models/Registration.php';

class CandidateController {
    private $regModel;
    
    public function __construct() {
        if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'candidate') {
            header('Location: /university_admission/login');
            exit;
        }
        $this->regModel = new Registration();
    }

    public function dashboard() {
        $userId = $_SESSION['user']['id'];
        $registration = $this->regModel->getByUserId($userId);
        require 'views/candidates/dashboardCandidate.php';
    }

    public function showRegistrationForm() {
        $userId = $_SESSION['user']['id'];
        $registration = $this->regModel->getByUserId($userId);
        if($registration && $registration['status'] != 'draft') {
            $_SESSION['message'] = "Anda sudah melakukan pendaftaran.";
            header('Location: /university_admission/dashboard/candidate');
            exit;
        }
        require 'views/candidates/registration_form.php';
    }

    public function submitRegistration() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userId = $_SESSION['user']['id'];
            
            if(!isset($_FILES['id_card']) || $_FILES['id_card']['error'] != UPLOAD_ERR_OK ||
               !isset($_FILES['diploma']) || $_FILES['diploma']['error'] != UPLOAD_ERR_OK ||
               !isset($_FILES['photo']) || $_FILES['photo']['error'] != UPLOAD_ERR_OK) {
                $_SESSION['message'] = "Semua file (KTP, Ijazah, Foto) wajib diupload.";
                header('Location: /university_admission/registration-form');
                exit;
            }
            
            $data = [
                'status' => 'submitted',
                'id_card_path' => $this->uploadFile($_FILES['id_card']),
                'diploma_path' => $this->uploadFile($_FILES['diploma']),
                'photo_path' => $this->uploadFile($_FILES['photo'])
            ];
            $this->regModel->createOrUpdate($userId, $data);
            $_SESSION['message'] = "Pendaftaran online berhasil, menunggu review berkas.";
            header('Location: /university_admission/dashboard/candidate');
            exit;
        } else {
            $this->showRegistrationForm();
        }
    }

    private function uploadFile($file) {
        $targetDir = "uploads/";
        if(!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $filename = time() . "_" . basename($file['name']);
        $target = $targetDir . $filename;
        move_uploaded_file($file['tmp_name'], $target);
        return $target;
    }

    public function takeExam() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $score = 0;
            for($i=1;$i<=10;$i++) {
                if(isset($_POST['q'.$i]) && $_POST['q'.$i] == 'correct') $score += 10;
            }
            $this->regModel->updateExamScore($_SESSION['user']['id'], $score, 'exam_done');
            $_SESSION['message'] = "Ujian selesai, nilai Anda: $score. Tunggu pengumuman.";
            header('Location: /university_admission/dashboard/candidate');
            exit;
        } else {
            require 'views/candidates/exam_form.php';
        }
    }

    public function reenroll() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Proses upload bukti bayar jika ada
            $proofPath = null;
            if(isset($_FILES['proof']) && $_FILES['proof']['error'] == UPLOAD_ERR_OK) {
                $proofPath = $this->uploadFile($_FILES['proof']);
                // Simpan path ke session atau database jika perlu
                $_SESSION['payment_proof'] = $proofPath;
            }
            $this->regModel->updateReenrollment($_SESSION['user']['id'], 'paid');
            $_SESSION['message'] = "Daftar ulang berhasil, selamat menjadi mahasiswa baru!";
            header('Location: /university_admission/dashboard/candidate');
            exit;
        } else {
            require 'views/candidates/reenroll_form.php';
        }
    }
}
?>