<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Masuk - PMB</title>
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
                    <li class="nav-item"><a class="nav-link" href="/university_admission/logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card-univ">
                    <div class="card-header-univ">
                        <h4 class="mb-0"><i class="fas fa-pen-fancy me-2"></i> Ujian Masuk Universitas</h4>
                        <small>Pilih jawaban yang paling benar untuk setiap soal</small>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <?php for($i=1;$i<=10;$i++): ?>
                            <div class="card mb-3 border">
                                <div class="card-body">
                                    <h6 class="fw-bold">Soal <?= $i ?></h6>
                                    <p class="mb-3">Contoh soal pilihan ganda nomor <?= $i ?>? Pilihlah jawaban yang benar.</p>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="q<?= $i ?>" value="correct" id="q<?= $i ?>_a" required>
                                        <label class="form-check-label" for="q<?= $i ?>_a">A. Jawaban Benar</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="q<?= $i ?>" value="wrong" id="q<?= $i ?>_b">
                                        <label class="form-check-label" for="q<?= $i ?>_b">B. Jawaban Salah</label>
                                    </div>
                                </div>
                            </div>
                            <?php endfor; ?>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-univ-primary btn-lg"><i class="fas fa-check-circle me-2"></i> Kumpulkan Ujian</button>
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