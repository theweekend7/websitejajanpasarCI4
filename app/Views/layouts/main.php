<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'FoodCatalog' ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS - Animate on Scroll -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<!-- ── NAVBAR ─────────────────────────────────────────── -->
<nav class="navbar navbar-expand-lg navbar-main sticky-top" id="mainNav">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="/">
            <div class="brand-icon">
                <i class="bi bi-basket3-fill"></i>
            </div>
            <div class="brand-text">
                <span class="brand-name">BuIs<span class="brand-accent">JajanPasar</span></span>
            </div>
        </a>

        <!-- Mobile Toggler -->
        <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span></span><span></span><span></span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?= current_url() === base_url('/') ? 'active' : '' ?>" href="/">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos(current_url(), '/catalog') !== false ? 'active' : '' ?>" href="/catalog">Katalog</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Kategori</a>
                    <ul class="dropdown-menu dropdown-menu-premium">
                        <?php
                        $catModel = new \App\Models\CategoryModel();
                        $cats = $catModel->findAll();
                        foreach ($cats as $cat): ?>
                        <li>
                            <a class="dropdown-item" href="/catalog?category=<?= $cat['id'] ?>">
                                <i class="bi <?= $cat['icon'] ?> me-2 text-accent"></i><?= $cat['name'] ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            </ul>

            <!-- Right Side -->
            <div class="d-flex align-items-center gap-3">
                <?php if (session()->get('logged_in')): ?>
                    <div class="dropdown">
                        <a href="#" class="user-avatar-btn dropdown-toggle" data-bs-toggle="dropdown">
                            <div class="user-avatar-circle">
                                <?= strtoupper(substr(session()->get('user_name'), 0, 1)) ?>
                            </div>
                            <span class="d-none d-lg-inline ms-2 nav-user-name"><?= session()->get('user_name') ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-premium">
                            <?php if (session()->get('user_role') === 'customer'): ?>
                            <li><a class="dropdown-item" href="/customer/catalog"><i class="bi bi-grid me-2"></i>Katalog</a></li>
                            <li><a class="dropdown-item" href="/customer/cart"><i class="bi bi-cart3 me-2"></i>Keranjang</a></li>
                            <li><a class="dropdown-item" href="/customer/orders"><i class="bi bi-bag-check me-2"></i>Pesanan Saya</a></li>
                            <li><a class="dropdown-item" href="/customer/profile"><i class="bi bi-person me-2"></i>Profil</a></li>
                            <?php elseif (session()->get('user_role') === 'admin'): ?>
                            <li><a class="dropdown-item" href="/admin/dashboard"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</a></li>
                            <?php elseif (session()->get('user_role') === 'kasir'): ?>
                            <li><a class="dropdown-item" href="/kasir/dashboard"><i class="bi bi-calculator me-2"></i>Dashboard Kasir</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </div>
                    <?php if (session()->get('user_role') === 'customer'): ?>
                    <a href="/customer/cart" class="cart-btn">
                        <i class="bi bi-cart3"></i>
                        <span class="cart-badge" id="cartCount">0</span>
                    </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="/login" class="btn-nav-outline">Masuk</a>
                    <a href="/register" class="btn-nav-primary">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<?php if (session()->has('success')): ?>
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:9999">
    <div class="toast toast-premium toast-success show" role="alert">
        <div class="toast-body">
            <i class="bi bi-check-circle-fill me-2"></i><?= session('success') ?>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
<?php endif; ?>
<?php if (session()->has('error')): ?>
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:9999">
    <div class="toast toast-premium toast-error show" role="alert">
        <div class="toast-body">
            <i class="bi bi-exclamation-circle-fill me-2"></i><?= session('error') ?>
            <button type="button" class="btn-close ms-2" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Main Content -->
<main>
    <?= $this->renderSection('content') ?>
</main>

<!-- ── FOOTER ─────────────────────────────────────────── -->
<footer class="footer-premium">
    <div class="footer-top">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="footer-brand">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="brand-icon">
                                <i class="bi bi-basket3-fill"></i>
                            </div>
                            <div>
                                <div class="footer-brand-name">BuIs<span>JajanPasar</span></div>
                                <div class="footer-brand-tag">Kue Basah & Kue Kering</div>
                            </div>
                        </div>
                        <p class="footer-desc">Temukan produk JajanPasar pilihan terbaik, dengan kualitas dan rasa yang enak.</p>
                        <div class="social-links">
                            <a href="#"><i class="bi bi-instagram"></i></a>
                            <a href="#"><i class="bi bi-facebook"></i></a>
                            <a href="#"><i class="bi bi-twitter-x"></i></a>
                            <a href="#"><i class="bi bi-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-6">
                    <h6 class="footer-heading">Navigasi</h6>
                    <ul class="footer-links">
                        <li><a href="/">Beranda</a></li>
                        <li><a href="/catalog">Katalog</a></li>
                        <li><a href="/register">Daftar</a></li>
                        <li><a href="/login">Masuk</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-6">
                    <h6 class="footer-heading">Kategori</h6>
                    <ul class="footer-links">
                        <li><a href="/catalog?category=1">Kue Basah</a></li>
                        <li><a href="/catalog?category=2">Kue Kering</a></li>
                        <li><a href="/catalog?category=3">Pastry</a></li>
                        <li><a href="/catalog?category=4">Makanan Berat</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="footer-heading">Hubungi Kami</h6>
                    <div class="footer-contact">
                        <div class="d-flex gap-3 mb-2">
                            <i class="bi bi-geo-alt-fill text-accent mt-1"></i>
                            <span>Jl Raya Pepe, Pepelegi, Kec. Waru, Kabupaten Sidoarjo, Jawa Timur 61256</span>
                        </div>
                        <div class="d-flex gap-3 mb-2">
                            <i class="bi bi-telephone-fill text-accent"></i>
                            <span>+6289696360263</span>
                        </div>
                        <div class="d-flex gap-3">
                            <i class="bi bi-envelope-fill text-accent"></i>
                            <span>buisjajan@gmail.com</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <p class="mb-0">&copy; <?= date('Y') ?> FoodCatalog. All rights reserved.</p>
            <p class="mb-0 text-muted">Made with <i class="bi bi-heart-fill text-accent"></i> in Surabaya</p>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="/assets/js/main.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
