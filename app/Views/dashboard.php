<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?> - BEASmart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7fa; }
        .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); }
        .welcome-banner {
            background: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop') center/cover;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }
        .welcome-overlay {
            background: linear-gradient(90deg, rgba(13,110,253,0.95) 0%, rgba(13,110,253,0.7) 100%);
            padding: 3rem 2rem;
            height: 100%;
        }
        .stat-card { transition: all 0.3s ease; border: none; border-radius: 16px; }
        .stat-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
        .icon-box { width: 65px; height: 65px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 28px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('dashboard') ?>"><i class="fas fa-graduation-cap text-warning me-2"></i>BEASmart</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('kriteria') ?>"><i class="fas fa-list-ul me-1"></i> Data Kriteria</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('mahasiswa') ?>"><i class="fas fa-users me-1"></i> Data Mahasiswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('penilaian') ?>"><i class="fas fa-calculator me-1"></i> Penilaian & Hasil</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-white me-3"><i class="fas fa-user-circle me-1"></i> <?= session()->get('nama_lengkap'); ?></span>
                    <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm"><i class="fas fa-sign-out-alt me-1"></i> Keluar</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="welcome-banner mb-5 shadow-sm">
            <div class="welcome-overlay d-flex align-items-center">
                <div class="text-white">
                    <span class="badge bg-warning text-dark mb-2 px-3 py-2 rounded-pill fw-bold">Administrator Panel</span>
                    <h2 class="display-6 fw-bold mb-2">Halo, <?= session()->get('nama_lengkap'); ?>! 👋</h2>
                    <p class="lead mb-0 opacity-75">Selamat datang di Sistem Pendukung Keputusan Seleksi Beasiswa (Metode SAW). Kelola data dengan mudah dan cepat.</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card stat-card bg-white h-100 shadow-sm">
                    <div class="card-body p-4 d-flex flex-column align-items-center text-center">
                        <div class="icon-box bg-primary-subtle text-primary mb-4">
                            <i class="fas fa-list-ul"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Data Kriteria</h5>
                        <p class="text-muted small mb-4">Atur indikator penilaian beserta sifat (Benefit/Cost) dan persentase bobotnya.</p>
                        <a href="<?= base_url('kriteria') ?>" class="btn btn-outline-primary rounded-pill mt-auto px-4 w-100">Kelola Kriteria</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card bg-white h-100 shadow-sm">
                    <div class="card-body p-4 d-flex flex-column align-items-center text-center">
                        <div class="icon-box bg-success-subtle text-success mb-4">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Data Pemohon</h5>
                        <p class="text-muted small mb-4">Manajemen data mahasiswa yang mendaftar dan bersaing untuk beasiswa.</p>
                        <a href="<?= base_url('mahasiswa') ?>" class="btn btn-outline-success rounded-pill mt-auto px-4 w-100">Kelola Mahasiswa</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card bg-white h-100 shadow-sm">
                    <div class="card-body p-4 d-flex flex-column align-items-center text-center">
                        <div class="icon-box bg-warning-subtle text-warning-emphasis mb-4">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Proses Penilaian</h5>
                        <p class="text-muted small mb-4">Input nilai mentah, proses matriks SAW, dan hasilkan laporan perankingan.</p>
                        <a href="<?= base_url('penilaian') ?>" class="btn btn-outline-warning fw-bold rounded-pill mt-auto px-4 w-100">Mulai Penilaian</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>