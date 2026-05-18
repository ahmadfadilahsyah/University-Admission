<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Calon Mahasiswa - Universitas Prasetiya Mulya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/university_admission/assets/css/style.css">
</head>
<body class="d-flex align-items-center" style="min-height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card-univ">
                    <div class="card-header-univ text-center">
                        <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i> Pendaftaran Akun</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <h5>Jadi Bagian dari Keluarga Besar Kami</h5>
                            <p class="text-muted">Isi data diri dengan benar</p>
                        </div>

                        <?php if(isset($error)): ?>
                            <div class="alert alert-univ alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="fas fa-user me-2"></i> Nama Lengkap</label>
                                <input type="text" name="name" class="form-control form-control-univ" placeholder="Contoh: John Doe" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="fas fa-envelope me-2"></i> Email</label>
                                <input type="email" name="email" class="form-control form-control-univ" placeholder="email@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="fas fa-lock me-2"></i> Password</label>
                                <input type="password" name="password" class="form-control form-control-univ" placeholder="Minimal 6 karakter" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-univ-primary"><i class="fas fa-check-circle me-2"></i> Daftar Sekarang</button>
                            </div>
                        </form>
                        <hr class="my-4">
                        <div class="text-center">
                            <p class="mb-0">Sudah punya akun? <a href="/university_admission/login" class="fw-semibold" style="color: var(--primary);">Login di sini</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/university_admission/assets/js/main.js"></script>
</body>
</html>