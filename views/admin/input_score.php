<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Nilai Ujian - Admin</title>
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
        <h2 class="fw-bold mb-4" style="color: var(--primary);"><i class="fas fa-edit me-2"></i> Input Nilai Ujian</h2>

        <?php if(empty($pendingScore)): ?>
            <div class="alert alert-info rounded-4 shadow-sm">Tidak ada peserta ujian yang menunggu nilai.</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach($pendingScore as $c): ?>
                <div class="col-md-6">
                    <div class="card-univ">
                        <div class="card-body">
                            <h5 class="fw-bold"><?= htmlspecialchars($c['name']) ?></h5>
                            <p class="text-muted"><i class="fas fa-calendar-alt me-2"></i> Jadwal Ujian: <?= $c['registration']['exam_date'] ?? 'Belum dijadwalkan' ?></p>
                            <form method="POST">
                                <input type="hidden" name="user_id" value="<?= $c['id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nilai (0-100)</label>
                                    <input type="number" name="exam_score" class="form-control form-control-univ" min="0" max="100" required>
                                </div>
                                <button type="submit" class="btn btn-univ-primary"><i class="fas fa-save me-2"></i> Simpan Nilai</button>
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