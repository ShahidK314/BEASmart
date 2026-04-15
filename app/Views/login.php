<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BEASmart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7fa; overflow-x: hidden; }
        .login-container { min-height: 100vh; }
        .login-left {
            background: linear-gradient(135deg, rgba(13,110,253,0.9) 0%, rgba(10,88,202,0.9) 100%), url('https://images.unsplash.com/photo-1562774053-701939374585?q=80&w=2086&auto=format&fit=crop') center/cover;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
        }
        .login-right {
            display: flex;
            align-items: center;
            justify-content: center;
            background: white;
        }
        .form-wrapper { width: 100%; max-width: 400px; }
        .form-control { background-color: #f8f9fa; border: 1px solid #e9ecef; padding: 12px 15px; border-radius: 12px; }
        .form-control:focus { background-color: #fff; border-color: #0d6efd; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1); }
        /* Style khusus untuk tombol lihat password agar menyatu dengan form */
        .toggle-password { cursor: pointer; background-color: #f8f9fa; border: 1px solid #e9ecef; border-left: none; border-radius: 0 12px 12px 0; transition: color 0.3s; }
        .toggle-password:hover { color: #0d6efd !important; }
        .input-group:focus-within .toggle-password { border-color: #0d6efd; background-color: #fff; }
        .input-group:focus-within .input-group-text:first-child { border-color: #0d6efd; background-color: #fff; }
    </style>
</head>
<body>
    <div class="row login-container g-0">
        <div class="col-lg-6 login-left d-none d-lg-flex">
            <h1 class="display-4 fw-bold mb-4"><i class="fas fa-graduation-cap text-warning me-3"></i>BEASmart</h1>
            <h3 class="fw-light mb-4">Sistem Cerdas Pemilihan Beasiswa</h3>
            <p class="lead opacity-75 w-75">Silakan masuk menggunakan kredensial administrator untuk mengelola kriteria, pemohon, dan melihat hasil seleksi.</p>
        </div>

        <div class="col-lg-6 login-right p-5">
            <div class="form-wrapper">
                <div class="text-center mb-5 d-lg-none">
                    <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                    <h2 class="fw-bold">BEASmart</h2>
                </div>
                
                <h3 class="fw-bold mb-1 text-dark">Selamat Datang Kembali!</h3>
                <p class="text-muted mb-4 small">Silakan masukkan username dan password Anda.</p>

                <?php if(session()->getFlashdata('error')):?>
                    <div class="alert alert-danger rounded-3 border-0 bg-danger-subtle text-danger"><i class="fas fa-exclamation-triangle me-2"></i> <?= session()->getFlashdata('error') ?></div>
                <?php endif;?>

                <form action="<?= base_url('auth/process') ?>" method="post">
                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-dark">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 12px 0 0 12px;"><i class="fas fa-user"></i></span>
                            <input type="text" name="username" class="form-control border-start-0 ps-0" placeholder="Masukkan username" required autofocus>
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="form-label fw-semibold small text-dark">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 12px 0 0 12px;"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0 ps-0" placeholder="••••••••" required style="border-radius: 0;">
                            <span class="input-group-text text-muted toggle-password" id="togglePassword">
                                <i class="fas fa-eye-slash" id="iconPassword"></i>
                            </span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm mb-3">
                        Masuk Sekarang <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                    <a href="<?= base_url('/') ?>" class="btn btn-light w-100 py-3 rounded-pill fw-bold text-muted border">
                        Kembali ke Beranda
                    </a>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.querySelector('#togglePassword');
            const passwordInput = document.querySelector('#password');
            const iconPassword = document.querySelector('#iconPassword');

            togglePassword.addEventListener('click', function () {
                // Mengecek tipe saat ini, lalu membaliknya (password -> text, text -> password)
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Mengubah ikon (mata tertutup -> mata terbuka)
                if (type === 'password') {
                    iconPassword.classList.remove('fa-eye');
                    iconPassword.classList.add('fa-eye-slash');
                } else {
                    iconPassword.classList.remove('fa-eye-slash');
                    iconPassword.classList.add('fa-eye');
                }
            });
        });
    </script>
</body>
</html>