<?php
require_once 'config/database.php';
session_start();

$request = $_SERVER['REQUEST_URI'];
$base = '/university_admission';

$route = str_replace($base, '', $request);
$route = parse_url($route, PHP_URL_PATH);

switch($route) {
    case '/':
    case '/home':
        if(isset($_SESSION['user'])) {
            $role = $_SESSION['user']['role'];
            header('Location: /university_admission/dashboard/' . $role);
        } else {
            header('Location: /university_admission/login');
        }
        exit;
        break;

    case '/login':
        require 'controllers/AuthController.php';
        (new AuthController())->login();
        break;

    case '/register':
        require 'controllers/AuthController.php';
        (new AuthController())->register();
        break;

    case '/dashboard/candidate':
        require 'controllers/CandidateController.php';
        (new CandidateController())->dashboard();
        break;

    case '/dashboard/admin':
        require 'controllers/AdminController.php';
        (new AdminController())->dashboard();
        break;

    case '/submit-registration':
        require 'controllers/CandidateController.php';
        (new CandidateController())->submitRegistration();
        break;

    case '/take-exam':
        require 'controllers/CandidateController.php';
        (new CandidateController())->takeExam();
        break;

    case '/reenroll':
        require 'controllers/CandidateController.php';
        (new CandidateController())->reenroll();
        break;

    case '/admin/review-docs':
        require 'controllers/AdminController.php';
        (new AdminController())->reviewDocuments();
        break;

    case '/admin/schedule-exam':
        require 'controllers/AdminController.php';
        (new AdminController())->scheduleExam();
        break;

    case '/admin/input-score':
        require 'controllers/AdminController.php';
        (new AdminController())->inputScore();
        break;

    case '/admin/announce-result':
        require 'controllers/AdminController.php';
        (new AdminController())->announceResult();
        break;

    case '/registration-form':
        require 'controllers/CandidateController.php';
        (new CandidateController())->showRegistrationForm();
        break;

    case '/logout':
        session_destroy();
        header('Location: /university_admission/login');
        exit;
        break;

    default:
        http_response_code(404);
        echo "404 Halaman tidak ditemukan";
}
?>