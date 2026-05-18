<?php
$reg = $registration ?? null;
$status = $reg ? $reg['status'] : 'draft';
$decision = $reg ? $reg['decision'] : 'pending';
$payment = $reg ? $reg['reenrollment_payment_status'] : 'unpaid';
$examScore = $reg ? $reg['exam_score'] : null;

// Hitung progress berdasarkan status
switch($status) {
    case 'draft': $progress = 10; break;
    case 'submitted': $progress = 20; break;
    case 'need_revision': $progress = 20; break;
    case 'doc_review': $progress = 30; break;
    case 'exam_scheduled': $progress = 40; break;
    case 'exam_done': $progress = 60; break;
    case 'announced': $progress = 80; break;
    case 'completed': $progress = 100; break;
    default: $progress = 0;
}

// Tentukan status tahapan
$stages = [
    'online_registration' => ['label' => 'Online Registration', 'done' => ($status != 'draft'), 'icon' => 'fa-file-signature'],
    'document_review' => ['label' => 'Document Review', 'done' => in_array($status, ['doc_review','exam_scheduled','exam_done','announced','completed']), 'icon' => 'fa-file-alt'],
    'entrance_exam' => ['label' => 'Entrance Exam', 'done' => in_array($status, ['exam_done','announced','completed']), 'icon' => 'fa-pen-alt'],
    'results_announcement' => ['label' => 'Results Announcement', 'done' => ($status == 'announced' || $status == 'completed'), 'icon' => 'fa-chart-simple'],
    'reenrollment' => ['label' => 'Reenrollment & Payment', 'done' => ($payment == 'paid'), 'icon' => 'fa-hand-holding-usd'],
    'ospek' => ['label' => 'Ospek', 'done' => ($status == 'completed'), 'icon' => 'fa-users']
];

// Hasil pengumuman
if($stages['results_announcement']['done']) {
    $resultBadge = ($decision == 'accepted') 
        ? '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> DITERIMA</span>' 
        : '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> DITOLAK</span>';
} else {
    $resultBadge = '<span class="badge bg-secondary"><i class="fas fa-hourglass-half me-1"></i> Menunggu</span>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Calon Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/university_admission/assets/css/style.css">
</head>
<body style="background: linear-gradient(135deg, #f0f2f5 0%, #e6e9f0 100%); min-height: 100vh;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-univ sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-university me-2"></i> Universitas Prasetiya Mulya
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link"><i class="fas fa-user-circle me-1"></i> <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/university_admission/logout"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Kartu Utama -->
                <div class="card-univ">
                    <div class="card-header-univ">
                        <h4 class="mb-0"><i class="fas fa-chalkboard-user me-2"></i> Dashboard Penerimaan Mahasiswa Baru</h4>
                    </div>
                    <div class="card-body p-4 p-lg-5">
                        <!-- Sambutan -->
                        <div class="text-center mb-5">
                            <h2 class="fw-bold" style="color: var(--primary);">Halo, <?= htmlspecialchars($_SESSION['user']['name']) ?> 👋</h2>
                            <p class="text-muted">Pantau status pendaftaran Anda secara real-time di sini</p>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-5">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold"><i class="fas fa-chart-line me-2"></i> Progres Pendaftaran</span>
                                <span class="badge bg-primary rounded-pill"><?= $progress ?>%</span>
                            </div>
                            <div class="progress progress-univ" style="height: 12px;">
                                <div class="progress-bar" style="width: <?= $progress ?>%; background: linear-gradient(90deg, var(--secondary), var(--primary));"></div>
                            </div>
                        </div>

                        <!-- Tahapan Pendaftaran (Grid Card) -->
                        <div class="row g-4 mb-5">
                            <?php foreach($stages as $key => $stage): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border-0 shadow-sm rounded-4 <?= $stage['done'] ? 'border-start border-success border-4' : '' ?>" style="transition: transform 0.2s;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="rounded-circle bg-light p-3 me-3" style="color: var(--primary);">
                                                <i class="fas <?= $stage['icon'] ?> fa-lg"></i>
                                            </div>
                                            <h6 class="card-title fw-bold mb-0"><?= $stage['label'] ?></h6>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mt-2">
                                            <?php if($stage['done']): ?>
                                                <span class="text-success"><i class="fas fa-check-circle me-1"></i> Selesai</span>
                                            <?php elseif($key == 'document_review' && $status == 'need_revision'): ?>
                                                <span class="text-warning"><i class="fas fa-edit me-1"></i> Perlu Revisi</span>
                                            <?php elseif($key == 'entrance_exam' && $status == 'exam_scheduled'): ?>
                                                <span class="text-info"><i class="fas fa-calendar-day me-1"></i> Dijadwalkan</span>
                                            <?php else: ?>
                                                <span class="text-muted"><i class="fas fa-hourglass-half me-1"></i> Belum</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if($key == 'results_announcement' && $stage['done']): ?>
                                            <div class="mt-2">
                                                <?= $resultBadge ?>
                                                <?php if($decision == 'accepted' && $examScore): ?>
                                                    <small class="text-muted d-block mt-1">Nilai: <?= $examScore ?></small>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if($key == 'reenrollment' && $payment == 'paid'): ?>
                                            <div class="mt-2">
                                                <span class="badge bg-success">Lunas</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="text-center mt-4">
                            <?php if($status == 'draft'): ?>
                                <a href="/university_admission/registration-form" class="btn btn-univ-primary btn-lg px-5">
                                    <i class="fas fa-upload me-2"></i> Isi Pendaftaran & Upload Dokumen
                                </a>
                            <?php elseif($status == 'need_revision'): ?>
                                <a href="/university_admission/registration-form" class="btn btn-warning btn-lg px-5">
                                    <i class="fas fa-edit me-2"></i> Upload Ulang Dokumen (Revisi)
                                </a>
                            <?php elseif($status == 'exam_scheduled' && !$reg['exam_score']): ?>
                                <a href="/university_admission/take-exam" class="btn btn-univ-primary btn-lg px-5">
                                    <i class="fas fa-play me-2"></i> Ikuti Ujian Masuk
                                </a>
                            <?php elseif(($status == 'announced' || $status == 'completed') && $decision == 'accepted' && $payment != 'paid'): ?>
                                <a href="/university_admission/reenroll" class="btn btn-univ-primary btn-lg px-5">
                                    <i class="fas fa-file-invoice-dollar me-2"></i> Daftar Ulang & Bayar
                                </a>
                            <?php elseif($status == 'completed'): ?>
                                <div class="alert alert-success rounded-4 shadow-sm">
                                    <i class="fas fa-trophy me-2"></i> 🎓 Selamat! Anda resmi menjadi mahasiswa baru. Ikuti Ospek pada tanggal 15 Agustus 2025.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-univ mt-5">
        <div class="container text-center py-3">
            <p class="mb-0">&copy; 2025 Universitas Prasetiya Mulya - Penerimaan Mahasiswa Baru Online</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/university_admission/assets/js/main.js"></script>
</body>
</html>