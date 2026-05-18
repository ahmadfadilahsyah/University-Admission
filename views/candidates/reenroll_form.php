<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulang - PMB</title>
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
            <div class="col-lg-6">
                <div class="card-univ">
                    <div class="card-header-univ text-center">
                        <h4 class="mb-0"><i class="fas fa-hand-holding-usd me-2"></i> Daftar Ulang & Pembayaran</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i> Biaya daftar ulang: <strong>Rp 2.500.000</strong>
                        </div>
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-semibold"><i class="fas fa-credit-card me-2"></i> Metode Pembayaran</label>
                                <select class="form-select form-control-univ" name="payment_method" required>
                                    <option>Transfer Bank (BCA/Mandiri/BNI)</option>
                                    <option>Virtual Account</option>
                                    <option>Kartu Kredit</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold"><i class="fas fa-upload me-2"></i> Upload Bukti Bayar</label>
                                <input type="file" name="proof" class="form-control form-control-univ" accept="image/*,application/pdf" required>
                                <div class="form-text">Unggah screenshot atau scan bukti transfer (max 2MB)</div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-univ-primary"><i class="fas fa-check-circle me-2"></i> Konfirmasi Daftar Ulang</button>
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