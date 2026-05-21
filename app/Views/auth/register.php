<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Daftar' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/auth.css">
</head>
<body class="auth-body">

<div class="auth-wrapper auth-wrapper-register">
    <!-- Left Panel -->
    <div class="auth-left d-none d-lg-flex">
        <div class="auth-left-content">
            <a href="/" class="auth-logo mb-4 d-flex align-items-center gap-2 text-decoration-none">
               <div class="brand-icon-lg"><i class="bi bi-basket3-fill"></i></div>
                <div class="auth-brand-name">BuIS<span>JajanPasar</span></div>
            </a>
            <h2 class="auth-left-title">Register Account</h2>
            <p class="auth-left-subtitle">Daftar gratis dan nikmati kemudahan berbelanja produk jajan pasar enak dan murah</p>
            </div>
            </div>
        </div>
        <div class="auth-left-decoration">
            <div class="deco-circle-1"></div>
            <div class="deco-circle-2"></div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="auth-right">
        <div class="auth-form-container auth-form-container-wide">
            <div class="auth-mobile-logo d-lg-none text-center mb-4">
                <a href="/" class="text-decoration-none">
                    <div class="brand-icon"><i class="bi bi-basket3"></i></div>
                    <div class="auth-brand-name mt-2">BuIS<span>JajanPasar</span></div>
                </a>
            </div>

            <?php if (session()->has('errors')): ?>
            <div class="alert alert-danger alert-premium">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <ul class="mb-0 ps-3">
                    <?php foreach (session('errors') as $error): ?>
                    <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form action="/register" method="POST">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap">
                                <input type="text" name="name" class="form-control form-control-premium"
                                       placeholder="Nama lengkap Anda"
                                       value="<?= old('name') ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap">
                                <input type="tel" name="phone" class="form-control form-control-premium"
                                       placeholder="08xxxxxxxxxx"
                                       value="<?= old('phone') ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Alamat Email <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap">
                                <input type="email" name="email" class="form-control form-control-premium"
                                       placeholder="nama@email.com"
                                       value="<?= old('email') ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Alamat Pengiriman</label>
                            <div class="input-icon-wrap">
                                <textarea name="address" class="form-control form-control-premium ps-5"
                                    placeholder="Alamat lengkap untuk pengiriman"><?= old('address') ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Password <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap">
                                <input type="password" name="password" id="regPassword" class="form-control form-control-premium"
                                       placeholder="Min. 6 karakter" required>
                                <button type="button" class="input-icon-right toggle-password" data-target="regPassword">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Konfirmasi Password <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap">
                                <input type="password" name="password_confirm" id="regPassConfirm" class="form-control form-control-premium"
                                       placeholder="Konfirmasi Password" required>
                                <button type="button" class="input-icon-right toggle-password" data-target="regPassConfirm">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn-auth-submit w-100">
                            <i class="bi bi-person-plus me-2"></i>Register Account
                        </button>
                    </div>
                    <p class="auth-form-subtitle">Sudah punya akun? <a href="/login">Login Now!</a></p>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = document.getElementById(this.dataset.target);
        const icon = this.querySelector('i');
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
});
</script>
</body>
</html>