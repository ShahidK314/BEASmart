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
        /* CSS Navbar Seragam */
        .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); }
        .rank-1 { background-color: rgba(255, 193, 7, 0.15) !important; border-left: 5px solid #ffc107; }
        .rank-2 { background-color: rgba(108, 117, 125, 0.1) !important; border-left: 5px solid #6c757d; }
        .rank-3 { background-color: rgba(205, 127, 50, 0.1) !important; border-left: 5px solid #cd7f32; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm d-print-none">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('dashboard') ?>"><i class="fas fa-graduation-cap text-warning me-2"></i>BEASmart</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('kriteria') ?>"><i class="fas fa-list-ul me-1"></i> Data Kriteria</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('mahasiswa') ?>"><i class="fas fa-users me-1"></i> Data Mahasiswa</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="<?= base_url('penilaian') ?>"><i class="fas fa-calculator me-1"></i> Penilaian & Hasil</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-white me-3 small"><i class="fas fa-user-circle me-1"></i> <?= session()->get('nama_lengkap'); ?></span>
                    <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm"><i class="fas fa-sign-out-alt me-1"></i> Keluar</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4 d-print-none">
            <div>
                <h3 class="fw-bold text-dark mb-0"><i class="fas fa-award text-warning me-2"></i>Hasil Akhir Seleksi</h3>
                <p class="text-muted small mt-1">Perhitungan menggunakan metode Simple Additive Weighting (SAW)</p>
            </div>
            <button onclick="window.print()" class="btn btn-dark rounded-pill px-4 shadow py-2"><i class="fas fa-print me-2"></i>Cetak Laporan</button>
        </div>

        <div class="d-none d-print-block text-center mb-4">
            <h2 class="fw-bold">Laporan Penerima Beasiswa</h2>
            <p>Sistem Pendukung Keputusan BEASmart - Metode SAW</p>
            <hr>
        </div>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 w-100">
                        <thead class="table-dark">
                            <tr>
                                <th class="py-3 text-center" width="10%">Peringkat</th>
                                <th width="15%">NIM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Program Studi</th>
                                <th class="text-center">Nilai Preferensi (V)</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($hasil)): ?>
                                <tr><td colspan="6" class="text-center py-5 text-muted"><i class="fas fa-inbox fa-3x mb-3 d-block"></i>Belum ada data perhitungan.</td></tr>
                            <?php else: ?>
                                <?php $rank=1; foreach($hasil as $h): ?>
                                <?php 
                                    $rowClass = '';
                                    $medal = '';
                                    if($rank == 1) { $rowClass = 'rank-1'; $medal = '<i class="fas fa-medal text-warning fs-4"></i>'; }
                                    elseif($rank == 2) { $rowClass = 'rank-2'; $medal = '<i class="fas fa-medal text-secondary fs-4"></i>'; }
                                    elseif($rank == 3) { $rowClass = 'rank-3'; $medal = '<i class="fas fa-medal" style="color:#cd7f32"></i>'; }
                                    else { $medal = $rank; }
                                ?>
                                <tr class="<?= $rowClass; ?>">
                                    <td class="text-center fw-bold fs-5"><?= $medal; ?></td>
                                    <td><span class="text-muted"><?= $h['nim']; ?></span></td>
                                    <td class="fw-bold text-dark"><?= $h['nama_mahasiswa']; ?></td>
                                    <td><i class="fas fa-book-open text-muted me-2 small"></i><?= $h['program_studi']; ?></td>
                                    <td class="text-center fw-bold text-primary fs-5"><?= $h['nilai_preferensi']; ?></td>
                                    <td class="text-center">
                                        <?php if($rank <= 3): ?>
                                            <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm"><i class="fas fa-check-circle me-1"></i> Lolos Seleksi</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm"><i class="fas fa-times-circle me-1"></i> Tidak Lolos</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php $rank++; endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>