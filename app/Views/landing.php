<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BEASmart - Sistem Seleksi Beasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; }
        .hero-section {
            background: url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=2070&auto=format&fit=crop') center/cover;
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .hero-overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(13,110,253,0.95) 0%, rgba(0,0,0,0.8) 100%);
        }
        .hero-content { position: relative; z-index: 2; color: white; }
        .feature-badge { background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); padding: 8px 20px; border-radius: 50px; font-size: 14px; border: 1px solid rgba(255,255,255,0.2); }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="d-inline-block feature-badge mb-4">
                        <i class="fas fa-microchip text-warning me-2"></i> Didukung Algoritma SAW
                    </div>
                    <h1 class="display-3 fw-bold mb-4 line-height-sm">Pilih Penerima Beasiswa Secara <span class="text-warning">Cerdas & Adil</span></h1>
                    <p class="lead mb-5 opacity-75 pe-lg-5">Sistem Pendukung Keputusan (SPK) terintegrasi untuk membantu pihak kampus mengolah data, menyeleksi kriteria, dan merangking mahasiswa terbaik secara otomatis.</p>
                    
                    <div class="d-flex gap-3">
                        <a href="<?= base_url('auth') ?>" class="btn btn-warning btn-lg rounded-pill fw-bold px-5 py-3 text-dark shadow-lg">
                            <i class="fas fa-sign-in-alt me-2"></i> Masuk Dashboard
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-center">
                    <div class="bg-white p-5 rounded-circle shadow-lg d-inline-block position-relative" style="width: 350px; height: 350px;">
                        <i class="fas fa-graduation-cap text-primary" style="font-size: 150px; line-height: 250px;"></i>
                        <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-success p-3 border border-4 border-white shadow"><i class="fas fa-check fa-2x"></i></span>
                        <span class="position-absolute bottom-0 start-100 translate-middle badge rounded-pill bg-warning p-3 border border-4 border-white shadow"><i class="fas fa-star text-dark fa-2x"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>