<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Dokumen - Admin</title>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold" style="color: var(--primary);"><i class="fas fa-file-contract me-2"></i> Review Dokumen</h2>
                <p class="text-muted">Periksa kelengkapan dan keabsahan berkas calon mahasiswa</p>
            </div>
        </div>

        <?php if(empty($pendingDocs)): ?>
            <div class="alert alert-info rounded-4 shadow-sm">
                <i class="fas fa-info-circle me-2"></i> Tidak ada pendaftar yang menunggu review dokumen.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach($pendingDocs as $c): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card-univ h-100">
                        <div class="card-header-univ">
                            <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i> <?= htmlspecialchars($c['name']) ?></h5>
                            <small class="text-white-50"><?= htmlspecialchars($c['email']) ?></small>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <p class="fw-semibold mb-2"><i class="fas fa-paperclip me-2"></i> Berkas:</p>
                                <div class="list-group">
                                    <a href="<?= $c['registration']['id_card_path'] ?>" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                        <span><i class="fas fa-id-card me-2"></i> KTP</span>
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                    <a href="<?= $c['registration']['diploma_path'] ?>" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                        <span><i class="fas fa-graduation-cap me-2"></i> Ijazah</span>
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                    <a href="<?= $c['registration']['photo_path'] ?>" target="_blank" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                        <span><i class="fas fa-camera me-2"></i> Foto</span>
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </div>
                            </div>
                            <form method="POST" action="/university_admission/admin/review-docs">
                                <input type="hidden" name="user_id" value="<?= $c['id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Status Review</label>
                                    <select name="review_status" class="form-select form-control-univ" required>
                                        <option value="approved"><i class="fas fa-check-circle"></i> Disetujui</option>
                                        <option value="rejected"><i class="fas fa-times-circle"></i> Ditolak</option>
                                        <option value="revision"><i class="fas fa-edit"></i> Revisi</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Catatan</label>
                                    <textarea name="notes" class="form-control form-control-univ" rows="2" placeholder="Tulis catatan jika diperlukan..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-univ-primary w-100"><i class="fas fa-save me-2"></i> Simpan Review</button>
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
    <script src="/university_admission/assets/js/main.js"></script>
</body>
</html>