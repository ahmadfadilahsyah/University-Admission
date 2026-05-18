<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PMB Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/university_admission/assets/css/style.css">
</head>
<body style="background: linear-gradient(135deg, #f0f2f5 0%, #e6e9f0 100%);">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-univ sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-university me-2"></i> Universitas Prasetiya Mulya
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link"><i class="fas fa-user-shield me-1"></i> <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/university_admission/logout"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <!-- Welcome & Stats -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card-univ">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <h2 class="fw-bold" style="color: var(--primary);">Dashboard Admin</h2>
                                <p class="text-muted">Kelola proses penerimaan mahasiswa baru secara terintegrasi</p>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <span class="badge bg-primary rounded-pill"><i class="fas fa-calendar-alt me-1"></i> <?= date('d F Y') ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stats-card" style="background: linear-gradient(135deg, #0a2540, #1a4a6f);">
                    <i class="fas fa-file-alt fa-2x mb-3"></i>
                    <h3 class="mb-2">Review</h3>
                    <p class="mb-3">Dokumen</p>
                    <a href="/university_admission/admin/review-docs" class="btn btn-light btn-sm rounded-pill px-3">Buka <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card" style="background: linear-gradient(135deg, #0077b6, #00b4d8);">
                    <i class="fas fa-calendar-alt fa-2x mb-3"></i>
                    <h3 class="mb-2">Jadwal</h3>
                    <p class="mb-3">Ujian</p>
                    <a href="/university_admission/admin/schedule-exam" class="btn btn-light btn-sm rounded-pill px-3">Buka <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card" style="background: linear-gradient(135deg, #e76f51, #f4a261);">
                    <i class="fas fa-edit fa-2x mb-3"></i>
                    <h3 class="mb-2">Input</h3>
                    <p class="mb-3">Nilai</p>
                    <a href="/university_admission/admin/input-score" class="btn btn-light btn-sm rounded-pill px-3">Buka <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card" style="background: linear-gradient(135deg, #2a9d8f, #264653);">
                    <i class="fas fa-bullhorn fa-2x mb-3"></i>
                    <h3 class="mb-2">Pengumuman</h3>
                    <p class="mb-3">Hasil</p>
                    <a href="/university_admission/admin/announce-result" class="btn btn-light btn-sm rounded-pill px-3">Buka <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Tabel Calon Mahasiswa -->
        <div class="card-univ">
            <div class="card-header-univ">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i> Daftar Calon Mahasiswa</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Nilai</th>
                                <th>Keputusan</th>
                                <th>Daftar Ulang</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($candidates as $c): 
                                $reg = isset($registrations[$c['id']]) ? $registrations[$c['id']] : null;
                                $status = $reg ? $reg['status'] : 'draft';
                                $badgeClass = '';
                                switch($status) {
                                    case 'draft': $badgeClass = 'secondary'; break;
                                    case 'submitted': $badgeClass = 'info'; break;
                                    case 'need_revision': $badgeClass = 'warning'; break;
                                    case 'doc_review': $badgeClass = 'primary'; break;
                                    case 'exam_scheduled': $badgeClass = 'dark'; break;
                                    case 'exam_done': $badgeClass = 'success'; break;
                                    case 'announced': $badgeClass = 'purple'; break;
                                    case 'completed': $badgeClass = 'success'; break;
                                    default: $badgeClass = 'secondary';
                                }
                                $decisionBadge = '';
                                if($reg && $reg['decision'] == 'accepted') $decisionBadge = '<span class="badge bg-success">Diterima</span>';
                                elseif($reg && $reg['decision'] == 'rejected') $decisionBadge = '<span class="badge bg-danger">Ditolak</span>';
                                else $decisionBadge = '<span class="badge bg-secondary">-</span>';
                            ?>
                            <tr>
                                <td class="fw-semibold"><?= htmlspecialchars($c['name']) ?></td>
                                <td><?= htmlspecialchars($c['email']) ?></td>
                                <td><span class="badge bg-<?= $badgeClass ?>"><?= str_replace('_', ' ', $status) ?></span></td>
                                <td><?= $reg ? ($reg['exam_score'] ?? '-') : '-' ?></td>
                                <td><?= $decisionBadge ?></td>
                                <td><?= ($reg && $reg['reenrollment_payment_status'] == 'paid') ? '<i class="fas fa-check-circle text-success"></i> Lunas' : '<i class="fas fa-hourglass-half text-muted"></i> Belum' ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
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