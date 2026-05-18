<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran - PMB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/university_admission/assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-univ">
        <div class="container">
            <a class="navbar-brand" href="/university_admission/dashboard/candidate"><i class="fas fa-university me-2"></i> Univ. Prasetiya Mulya</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/university_admission/dashboard/candidate"><i class="fas fa-arrow-left me-1"></i> Kembali</a></li>
                    <li class="nav-item"><a class="nav-link" href="/university_admission/logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card-univ">
                    <div class="card-header-univ">
                        <h4 class="mb-0"><i class="fas fa-file-upload me-2"></i> Formulir Pendaftaran Online</h4>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted">Silakan unggah dokumen yang diminta. Pastikan file dalam format JPG, PNG, atau PDF maksimal 2MB.</p>
                        <form method="POST" action="/university_admission/submit-registration" enctype="multipart/form-data">
                            <div class="mb-4">
                                <label class="form-label fw-bold"><i class="fas fa-id-card me-2"></i> Upload KTP</label>
                                <input type="file" name="id_card" class="form-control form-control-univ" accept="image/*,application/pdf" required>
                                <div class="form-text">Scan KTP (max 2MB)</div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold"><i class="fas fa-graduation-cap me-2"></i> Upload Ijazah</label>
                                <input type="file" name="diploma" class="form-control form-control-univ" accept="image/*,application/pdf" required>
                                <div class="form-text">Scan Ijazah terakhir (max 2MB)</div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold"><i class="fas fa-camera me-2"></i> Upload Pas Foto</label>
                                <input type="file" name="photo" class="form-control form-control-univ" accept="image/*" required>
                                <div class="form-text">Foto berwarna latar merah, ukuran 3x4 (max 1MB)</div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-univ-primary"><i class="fas fa-paper-plane me-2"></i> Submit Pendaftaran</button>
                                <a href="/university_admission/dashboard/candidate" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-univ">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Universitas Prasetiya Mulya - PMB Online</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>