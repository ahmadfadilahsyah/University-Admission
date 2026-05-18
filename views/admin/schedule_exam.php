<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwalkan Ujian - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/university_admission/assets/css/style.css">
</head>
<body style="background: #f0f2f5;">
    <nav class="navbar navbar-expand-lg navbar-univ sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/university_admission/dashboard/admin"><i class="fas fa-university me-2"></i> Universitas Prasetiya Mulya</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/university_admission/dashboard/admin"><i class="fas fa-arrow-left me-1"></i> Kembali</a></li>
                    <li class="nav-item"><a class="nav-link" href="/university_admission/logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <h2 class="fw-bold mb-4" style="color: var(--primary);"><i class="fas fa-calendar-check me-2"></i> Jadwalkan Ujian Masuk</h2>

        <?php if(empty($pendingExam)): ?>
            <div class="alert alert-info rounded-4 shadow-sm">Tidak ada calon mahasiswa yang siap dijadwalkan ujian.</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach($pendingExam as $c): ?>
                <div class="col-md-6">
                    <div class="card-univ">
                        <div class="card-body">
                            <h5 class="fw-bold"><i class="fas fa-user me-2"></i> <?= htmlspecialchars($c['name']) ?></h5>
                            <p class="text-muted mb-3"><?= htmlspecialchars($c['email']) ?></p>
                            <form method="POST">
                                <input type="hidden" name="user_id" value="<?= $c['id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold"><i class="fas fa-calendar-day me-2"></i> Tanggal Ujian</label>
                                    <input type="date" name="exam_date" class="form-control form-control-univ" required>
                                </div>
                                <button type="submit" class="btn btn-univ-primary"><i class="fas fa-check me-2"></i> Jadwalkan</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <footer class="footer-univ mt-5">
        <div class="container text-center py-3">
            <p class="mb-0">&copy; 2025 Universitas Prasetiya Mulya - PMB Online</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>