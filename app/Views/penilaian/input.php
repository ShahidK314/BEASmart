<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?> - BEASmart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }</style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-primary text-white py-4 text-center">
                        <div class="display-6"><i class="fas fa-user-edit mb-2"></i></div>
                        <h4 class="fw-bold mb-0"><?= $mahasiswa['nama_mahasiswa']; ?></h4>
                        <span class="badge bg-light text-primary mt-2"><?= $mahasiswa['nim']; ?></span>
                    </div>
                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3 rounded-3 shadow-sm border-0"><i class="fas fa-exclamation-triangle me-2"></i><?= session()->getFlashdata('error') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
                    <?php endif; ?>
                    <div class="card-body p-5">
                        <form action="<?= base_url('penilaian/simpan') ?>" method="post">
                            <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
                            <div class="row g-4">
                                <?php foreach($kriteria as $k): ?>
                                    <?php 
                                        $nilai_sekarang = '';
                                        foreach($penilaian as $p) {
                                            if($p['id_kriteria'] == $k['id_kriteria']) $nilai_sekarang = $p['nilai'];
                                        }
                                    ?>
                                    <div class="col-md-6">
                                        <div class="form-floating shadow-sm rounded-3">
                                            <input type="number" step="0.01" name="nilai[<?= $k['id_kriteria']; ?>]" class="form-control" id="k<?= $k['id_kriteria']; ?>" value="<?= $nilai_sekarang; ?>" required placeholder="Nilai">
                                            <label for="k<?= $k['id_kriteria']; ?>" class="fw-bold text-secondary"><?= $k['nama_kriteria']; ?> (<?= $k['kode_kriteria']; ?>)</label>
                                        </div>
                                        <div class="mt-1 ps-2 small text-muted">
                                            <i class="fas fa-info-circle me-1"></i> Sifat: <?= $k['sifat_kriteria']; ?> | Bobot: <?= $k['bobot']; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <hr class="my-5">
                            <div class="d-flex justify-content-between">
                                <a href="<?= base_url('penilaian') ?>" class="btn btn-light border rounded-pill px-4"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
                                <button type="submit" class="btn btn-success rounded-pill px-5 fw-bold shadow"><i class="fas fa-save me-2"></i>Simpan Nilai</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>