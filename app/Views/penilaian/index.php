<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?> - BEASmart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7fa; }
        .navbar { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); }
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0"><i class="fas fa-edit text-warning me-2"></i>Penilaian Alternatif</h3>
                <p class="text-muted small mt-1">Masukkan nilai mentah mahasiswa untuk setiap kriteria.</p>
            </div>
            <a href="<?= base_url('hasil') ?>" class="btn btn-warning fw-bold rounded-pill shadow px-4 py-2 text-dark">
                <i class="fas fa-trophy me-1"></i> Lihat Ranking Akhir
            </a>
        </div>
        
        <?php if(session()->getFlashdata('pesan')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0"><i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('pesan') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0"><i class="fas fa-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="tabelPenilaian" class="table table-hover align-middle w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 text-center" width="5%">No</th>
                                <th width="15%">NIM</th>
                                <th>Nama Mahasiswa</th>
                                <!-- Kolom nilai asli per kriteria -->
                                <?php if(isset($kriteriaList)): foreach($kriteriaList as $k): ?>
                                    <th class="text-center" style="min-width:90px;">Nilai <?= $k['kode_kriteria']; ?><br><span class="text-muted small">(<?= $k['nama_kriteria']; ?>)</span></th>
                                <?php endforeach; endif; ?>
                                <th class="text-center" width="20%">Status Nilai</th>
                                <th class="text-center" width="15%">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; foreach($mahasiswa as $m): ?>
                            <tr>
                                <td class="text-center"><?= $i++; ?></td>
                                <td><span class="text-muted fw-medium"><?= $m['nim']; ?></span></td>
                                <td class="fw-bold text-dark"><?= $m['nama_mahasiswa']; ?></td>
                                <!-- Tampilkan nilai asli per kriteria -->
                                <?php if(isset($kriteriaList)): foreach($kriteriaList as $k): ?>
                                    <td class="text-center">
                                        <?php 
                                            $nilai = isset($nilaiMap[$m['id_mahasiswa']][$k['id_kriteria']]) ? $nilaiMap[$m['id_mahasiswa']][$k['id_kriteria']] : '-';
                                            echo $nilai;
                                        ?>
                                    </td>
                                <?php endforeach; endif; ?>
                                <td class="text-center">
                                    <?php if($m['jumlah_terisi'] >= $total_kriteria && $total_kriteria > 0): ?>
                                        <span class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill small">
                                            <i class="fas fa-check-double me-1"></i> Selesai Dinilai
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-2 rounded-pill small">
                                            <i class="fas fa-exclamation-circle me-1"></i> Belum Lengkap
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if($m['jumlah_terisi'] >= $total_kriteria && $total_kriteria > 0): ?>
                                        <a href="<?= base_url('penilaian/input/'.$m['id_mahasiswa']) ?>" class="btn btn-warning btn-sm rounded-pill px-3 shadow-sm fw-bold">
                                            <i class="fas fa-edit me-1"></i> Edit Nilai
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= base_url('penilaian/input/'.$m['id_mahasiswa']) ?>" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm fw-bold">
                                            <i class="fas fa-keyboard me-1"></i> Isi Nilai
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#tabelPenilaian').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
                },
                "pageLength": 10,
                "responsive": true
            });
        });
    </script>
</body>
</html>