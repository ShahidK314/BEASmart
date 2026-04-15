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
                    <li class="nav-item"><a class="nav-link active fw-bold" href="<?= base_url('mahasiswa') ?>"><i class="fas fa-users me-1"></i> Data Mahasiswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('penilaian') ?>"><i class="fas fa-calculator me-1"></i> Penilaian & Hasil</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-white me-3"><i class="fas fa-user-circle me-1"></i> <?= session()->get('nama_lengkap'); ?></span>
                    <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm"><i class="fas fa-sign-out-alt me-1"></i> Keluar</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0"><i class="fas fa-users text-primary me-2"></i>Data Pemohon Beasiswa</h3>
                <p class="text-muted small mt-1">Kelola data mahasiswa yang mengajukan beasiswa.</p>
            </div>
            <button class="btn btn-primary rounded-pill shadow px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-user-plus me-1"></i> Tambah Mahasiswa
            </button>
        </div>
        
        <?php if(session()->getFlashdata('pesan')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0"><i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('pesan') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0"><i class="fas fa-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table id="tabelMahasiswa" class="table table-hover align-middle w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 text-center" width="5%">No</th>
                                <th width="15%">NIM</th>
                                <th>Nama Lengkap</th>
                                <th>Program Studi</th>
                                <th class="text-center" width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; foreach($mahasiswa as $m): ?>
                            <tr>
                                <td class="text-center"><?= $i++; ?></td>
                                <td><span class="badge bg-light text-primary border border-primary px-3 py-2 rounded-pill"><?= $m['nim']; ?></span></td>
                                <td class="fw-bold text-dark"><?= $m['nama_mahasiswa']; ?></td>
                                <td><i class="fas fa-book-open text-muted me-2 small"></i><?= $m['program_studi']; ?></td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-warning btn-sm rounded-pill px-3 me-1" data-bs-toggle="modal" data-bs-target="#modalEditMhs<?= $m['id_mahasiswa']; ?>"><i class="fas fa-edit"></i> Edit</button>
                                    <a href="<?= base_url('mahasiswa/hapus/'.$m['id_mahasiswa']) ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="return confirm('Hapus data mahasiswa ini?')"><i class="fas fa-trash-alt"></i> Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header bg-primary text-white rounded-top-4 border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-user-plus me-2"></i>Tambah Mahasiswa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('mahasiswa/tambah') ?>" method="post">
                    <div class="modal-body p-4">
                        <div class="form-floating mb-3">
                            <input type="number" name="nim" class="form-control" id="nim" placeholder="NIM" required>
                            <label for="nim">Nomor Induk Mahasiswa (NIM)</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="nama_mahasiswa" class="form-control" id="nama" placeholder="Nama" required>
                            <label for="nama">Nama Lengkap</label>
                        </div>
                        <div class="form-floating mb-2">
                            <input type="text" name="program_studi" class="form-control" id="prodi" placeholder="Prodi" required>
                            <label for="prodi">Program Studi</label>
                        </div>
                    </div>
                    <div class="modal-footer bg-light rounded-bottom-4 border-0">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-save me-1"></i> Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php foreach($mahasiswa as $m): ?>
    <div class="modal fade" id="modalEditMhs<?= $m['id_mahasiswa']; ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header bg-warning text-dark rounded-top-4 border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-user-edit me-2"></i>Edit Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('mahasiswa/edit') ?>" method="post">
                    <div class="modal-body p-4">
                        <input type="hidden" name="id_mahasiswa" value="<?= $m['id_mahasiswa']; ?>">
                        <div class="form-floating mb-3">
                            <input type="number" name="nim" class="form-control" id="nim<?= $m['id_mahasiswa']; ?>" value="<?= $m['nim']; ?>" required>
                            <label for="nim<?= $m['id_mahasiswa']; ?>">Nomor Induk Mahasiswa (NIM)</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="nama_mahasiswa" class="form-control" id="nama<?= $m['id_mahasiswa']; ?>" value="<?= $m['nama_mahasiswa']; ?>" required>
                            <label for="nama<?= $m['id_mahasiswa']; ?>">Nama Lengkap</label>
                        </div>
                        <div class="form-floating mb-2">
                            <input type="text" name="program_studi" class="form-control" id="prodi<?= $m['id_mahasiswa']; ?>" value="<?= $m['program_studi']; ?>" required>
                            <label for="prodi<?= $m['id_mahasiswa']; ?>">Program Studi</label>
                        </div>
                    </div>
                    <div class="modal-footer bg-light rounded-bottom-4 border-0">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning fw-bold rounded-pill px-4"><i class="fas fa-save me-1"></i> Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#tabelMahasiswa').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json" // Menerjemahkan fitur ke Bahasa Indonesia
                },
                "pageLength": 10 // Batas default 10 baris per halaman
            });
        });
    </script>
</body>
</html>