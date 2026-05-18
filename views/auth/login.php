<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Universitas Prasetiya Mulya</title>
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
                        <h4 class="mb-0"><i class="fas fa-graduation-cap me-2"></i> Penerimaan Mahasiswa Baru</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <img src="/university_admission/assets/img/logo-univ.png" alt="Logo" height="70" onerror="this.src='https://placehold.co/200x80?text=University'">
                            <h5 class="mt-3">Login Akun</h5>
                            <p class="text-muted">Masuk ke portal penerimaan</p>
                        </div>

                        <?php if(isset($error)): ?>
                            <div class="alert alert-univ alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="fas fa-envelope me-2"></i> Email</label>
                                <input type="email" name="email" class="form-control form-control-univ" placeholder="nama@domain.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="fas fa-lock me-2"></i> Password</label>
                                <input type="password" name="password" class="form-control form-control-univ" placeholder="Masukkan password" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-univ-primary"><i class="fas fa-sign-in-alt me-2"></i> Login</button>
                            </div>
                        </form>
                        <hr class="my-4">
                        <div class="text-center">
                            <p class="mb-0">Belum punya akun? <a href="/university_admission/register" class="fw-semibold" style="color: var(--primary);">Daftar Sekarang</a></p>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-3 text-muted small">
                    <i class="fas fa-copyright me-1"></i> 2025 Universitas Prasetiya Mulya - PMB Online
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/university_admission/assets/js/main.js"></script>
</body>
</html>