<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Login' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body class="auth-body">

<div class="auth-wrapper">
    <!-- Left Panel -->
    <div class="auth-left d-none d-lg-flex">
        <div class="auth-left-content">
            <div class="auth-logo mb-4">
                <div class="brand-icon-lg"><i class="bi bi-basket3-fill"></i></div>
                <div class="auth-brand-name">BuIS<span>JajanPasar</span></div>
            </div>
            <h2 class="auth-left-title">Selamat Datang Kembali!</h2>
            <p class="auth-left-subtitle">Daftar dan Lihat untuk menikmati produk jajan pasar pilihan terbaik.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="auth-left-decoration">
            <div class="deco-circle-1"></div>
            <div class="deco-circle-2"></div>
        </div>
    </div>

    <!-- Right Panel - Form -->
    <div class="auth-right">
        <div class="auth-form-container">
            <!-- Mobile Logo -->
            <div class="auth-mobile-logo d-lg-none text-center mb-4">
                <div class="brand-icon"><i class="bi bi-basket3-fill"></i></div>
                <div class="auth-brand-name mt-2">Food<span>Catalog</span></div>
            </div>

            <h3 class="auth-form-title">Login</h3>

            <!-- Flash Messages -->
            <?php if (session()->has('success')): ?>
            <div class="alert alert-success alert-premium">
                <i class="bi bi-check-circle-fill me-2"></i><?= session('success') ?>
            </div>
            <?php endif; ?>
            <?php if (session()->has('error')): ?>
            <div class="alert alert-danger alert-premium">
                <i class="bi bi-exclamation-circle-fill me-2"></i><?= session('error') ?>
            </div>
            <?php endif; ?>

            <form action="/login" method="POST" id="loginForm">
                <?= csrf_field() ?>

                <div class="form-group-premium mb-3">
                    <label class="form-label-premium">Alamat Email</label>
                    <div class="input-icon-wrap">
                        <input type="email" name="email" class="form-control form-control-premium"
                               placeholder=" "
                               value="<?= old('email') ?>" required autofocus>
                    </div>
                </div>

                <div class="form-group-premium mb-4">
                    <label class="form-label-premium">Password</label>
                    <div class="input-icon-wrap">
                        <input type="password" name="password" id="loginPassword" class="form-control form-control-premium"
                               placeholder=" " required>
                        <button type="button" class="input-icon-right toggle-password" data-target="loginPassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-auth-submit w-100">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
                <p class="auth-form-subtitle">Belum punya akun? <a href="/register">Daftar di sini</a></p>
            </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function fillLogin(email, pass) {
    document.querySelector('[name="email"]').value = email;
    document.querySelector('[name="password"]').value = pass;
}
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = document.getElementById(this.dataset.target);
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
});
</script>
</body>
</html>
