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
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('dashboard') ?>"><i class="fas fa-graduation-cap text-warning me-2"></i>BEASmart</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link active fw-bold" href="<?= base_url('kriteria') ?>"><i class="fas fa-list-ul me-1"></i> Data Kriteria</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('mahasiswa') ?>"><i class="fas fa-users me-1"></i> Data Mahasiswa</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('penilaian') ?>"><i class="fas fa-calculator me-1"></i> Penilaian & Hasil</a></li>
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
                <h3 class="fw-bold text-dark mb-0"><i class="fas fa-list-ul text-primary me-2"></i>Data Kriteria & Bobot</h3>
                <p class="text-muted small mt-1">Kelola indikator penilaian untuk perhitungan SAW.</p>
            </div>
            <button class="btn btn-primary rounded-pill shadow px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus me-1"></i> Tambah Kriteria
            </button>
        </div>
        
        <?php if(session()->getFlashdata('pesan')): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0"><i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('pesan') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0"><i class="fas fa-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 px-4 text-center" width="5%">No</th>
                                <th width="15%">Kode</th>
                                <th>Nama Kriteria</th>
                                <th class="text-center" width="15%">Bobot</th>
                                <th class="text-center" width="15%">Sifat</th>
                                <th class="text-center" width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i=1; foreach($kriteria as $k): ?>
                            <tr>
                                <td class="px-4 text-center"><?= $i++; ?></td>
                                <td><span class="badge bg-light text-primary border border-primary px-3 py-2 rounded-pill"><?= $k['kode_kriteria']; ?></span></td>
                                <td class="fw-bold text-dark"><?= $k['nama_kriteria']; ?></td>
                                <td class="text-center fw-medium"><?= $k['bobot']; ?></td>
                                <td class="text-center">
                                    <?= ($k['sifat_kriteria'] == 'Benefit') ? '<span class="badge bg-success-subtle text-success border border-success rounded-pill px-3 py-1">Benefit <i class="fas fa-arrow-up"></i></span>' : '<span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-3 py-1">Cost <i class="fas fa-arrow-down"></i></span>'; ?>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-warning btn-sm rounded-pill px-3 me-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEditKriteria<?= $k['id_kriteria']; ?>"><i class="fas fa-edit"></i></button>
                                    <a href="<?= base_url('kriteria/hapus/'.$k['id_kriteria']) ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 shadow-sm" onclick="return confirm('Hapus kriteria ini?')"><i class="fas fa-trash-alt"></i></a>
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
                    <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Kriteria Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('kriteria/tambah') ?>" method="post">
                    <div class="modal-body p-4">
                        <div class="form-floating mb-3">
                            <input type="text" name="kode_kriteria" class="form-control" id="kode" placeholder="Kode" required>
                            <label for="kode">Kode Kriteria (Contoh: C1)</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="nama_kriteria" class="form-control" id="namaK" placeholder="Nama" required>
                            <label for="namaK">Nama Kriteria (Contoh: IPK)</label>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input type="number" step="0.01" min="0" max="1" name="bobot" class="form-control" id="bobot" placeholder="Bobot" required>
                                    <label for="bobot">Bobot (Contoh: 0.30)</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select name="sifat_kriteria" class="form-select" id="sifat" required>
                                        <option value="Benefit">Benefit</option>
                                        <option value="Cost">Cost</option>
                                    </select>
                                    <label for="sifat">Sifat Kriteria</label>
                                </div>
                            </div>
                        </div>
                        <div class="bg-primary-subtle p-3 rounded-3 mt-2 border-start border-primary border-4 shadow-sm">
                            <p class="small text-primary-emphasis mb-0">
                                <strong><i class="fas fa-lightbulb me-1"></i> Panduan Cepat:</strong><br>
                                • <b>Benefit</b>: Nilai <i>semakin besar semakin baik</i> (Contoh: IPK, Prestasi).<br>
                                • <b>Cost</b>: Nilai <i>semakin kecil semakin baik</i> (Contoh: Gaji Orang Tua).
                            </p>
                        </div>
                    </div>
                    <div class="modal-footer bg-light rounded-bottom-4 border-0">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="fas fa-save me-1"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php foreach($kriteria as $k): ?>
    <div class="modal fade" id="modalEditKriteria<?= $k['id_kriteria']; ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header bg-warning text-dark rounded-top-4 border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i>Edit Kriteria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?= base_url('kriteria/edit') ?>" method="post">
                    <div class="modal-body p-4">
                        <input type="hidden" name="id_kriteria" value="<?= $k['id_kriteria']; ?>">
                        <div class="form-floating mb-3">
                            <input type="text" name="kode_kriteria" class="form-control" id="kodeE<?= $k['id_kriteria']; ?>" value="<?= $k['kode_kriteria']; ?>" required>
                            <label for="kodeE<?= $k['id_kriteria']; ?>">Kode Kriteria</label>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" name="nama_kriteria" class="form-control" id="namaE<?= $k['id_kriteria']; ?>" value="<?= $k['nama_kriteria']; ?>" required>
                            <label for="namaE<?= $k['id_kriteria']; ?>">Nama Kriteria</label>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input type="number" step="0.01" min="0" max="1" name="bobot" class="form-control" id="bobotE<?= $k['id_kriteria']; ?>" value="<?= $k['bobot']; ?>" required>
                                    <label for="bobotE<?= $k['id_kriteria']; ?>">Bobot</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select name="sifat_kriteria" class="form-select" id="sifatE<?= $k['id_kriteria']; ?>" required>
                                        <option value="Benefit" <?= ($k['sifat_kriteria'] == 'Benefit') ? 'selected' : ''; ?>>Benefit</option>
                                        <option value="Cost" <?= ($k['sifat_kriteria'] == 'Cost') ? 'selected' : ''; ?>>Cost</option>
                                    </select>
                                    <label for="sifatE<?= $k['id_kriteria']; ?>">Sifat Kriteria</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light rounded-bottom-4 border-0">
                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold"><i class="fas fa-save me-1"></i> Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>