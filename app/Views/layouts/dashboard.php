<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/dashboard.css">
</head>
<body class="dashboard-body">

<!-- ── SIDEBAR ─────────────────────────────────────────── -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="/" class="sidebar-brand">
            <div class="brand-icon-sm"><i class="bi bi-basket3-fill"></i></div>
            <span>BuIS<span class="accent">JajanPasar</span></span>
        </a>
        <button class="sidebar-close d-lg-none" id="sidebarClose">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="sidebar-user">
        <div class="sidebar-avatar">
            <?= strtoupper(substr(session()->get('user_name') ?? 'U', 0, 1)) ?>
        </div>
        <div>
            <div class="sidebar-user-name"><?= session()->get('user_name') ?></div>
            <div class="sidebar-user-role badge-role-<?= session()->get('user_role') ?>">
                <?= ucfirst(session()->get('user_role')) ?>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <?php $role = session()->get('user_role'); ?>
        <?php if ($role === 'admin'): ?>
        <div class="sidebar-section">Dashboard</div>
        <a href="/admin/dashboard" class="sidebar-link <?= strpos(current_url(), '/admin/dashboard') !== false ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
        <div class="sidebar-section">PRODUK</div>
        <a href="/admin/products" class="sidebar-link <?= strpos(current_url(), '/admin/products') !== false ? 'active' : '' ?>">
            <i class="bi bi-box-seam"></i><span>Produk</span>
        </a>
        <a href="/admin/products/create" class="sidebar-link <?= strpos(current_url(), '/admin/products/create') !== false ? 'active' : '' ?>">
            <i class="bi bi-plus-circle"></i><span>Tambah Produk</span>
        </a>
        <div class="sidebar-section">LAPORAN</div>
        <a href="/kasir/sales-report" class="sidebar-link <?= strpos(current_url(), '/kasir/sales-report') !== false ? 'active' : '' ?>">
            <i class="bi bi-graph-up"></i><span>Laporan Penjualan</span>
        </a>
        <div class="sidebar-section">MANAJEMEN</div>
        <a href="/admin/customers" class="sidebar-link <?= strpos(current_url(), '/admin/customers') !== false ? 'active' : '' ?>">
            <i class="bi bi-people"></i><span>Data Customer</span>
        </a>
        <a href="/admin/orders" class="sidebar-link <?= strpos(current_url(), '/admin/orders') !== false ? 'active' : '' ?>">
            <i class="bi bi-bag-check"></i><span>Total Pesanan</span>
        </a>
        <a href="/admin/bank-accounts" class="sidebar-link <?= strpos(current_url(), '/admin/bank') !== false ? 'active' : '' ?>">
            <i class="bi bi-bank"></i><span>Rekening Bank</span>
        </a>
        <?php elseif ($role === 'kasir'): ?>
        <div class="sidebar-section">Dashboard</div>
        <a href="/kasir/dashboard" class="sidebar-link <?= strpos(current_url(), '/kasir/dashboard') !== false ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i><span>Dashboard</span>
        </a>
        <div class="sidebar-section">PENGIRIMAN</div>
        <a href="/kasir/deliveries" class="sidebar-link <?= strpos(current_url(), '/kasir/deliveries') !== false ? 'active' : '' ?>">
            <i class="bi bi-truck"></i><span>Daftar Pengiriman</span>
            <?php
            $pendDelivery = (new \App\Models\DeliveryModel())->getPendingCount();
            if ($pendDelivery > 0): ?>
            <span class="sidebar-badge"><?= $pendDelivery ?></span>
            <?php endif; ?>
        </a>
        <a href="/kasir/orders" class="sidebar-link <?= strpos(current_url(), '/kasir/orders') !== false ? 'active' : '' ?>">
            <i class="bi bi-list-check"></i><span>Semua Pesanan</span>
        </a>
        <?php endif; ?>

        <div class="sidebar-divider"></div>
        <a href="/logout" class="sidebar-link sidebar-logout">
            <i class="bi bi-box-arrow-right"></i><span>Logout</span>
        </a>
    </nav>
</div>

<!-- ── MAIN AREA ─────────────────────────────────────────── -->
<div class="dashboard-main" id="dashboardMain">

    <!-- Topbar -->
    <header class="dashboard-topbar sticky-top">
        <div class="d-flex align-items-center gap-3">
            <button class="topbar-toggle" id="sidebarToggle">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-breadcrumb d-none d-md-flex">
                <i class="bi bi-house me-1"></i>
                <?= $title ?? 'Dashboard' ?>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="topbar-date d-none d-md-block">
                <i class="bi bi-calendar3 me-1"></i>
                <?= date('d F Y') ?>
            </div>
            <div class="dropdown">
                <button class="topbar-user-btn dropdown-toggle" data-bs-toggle="dropdown">
                    <div class="topbar-avatar"><?= strtoupper(substr(session()->get('user_name') ?? 'U', 0, 1)) ?></div>
                    <span class="d-none d-md-inline"><?= session()->get('user_name') ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-premium">
                    <li><a class="dropdown-item" href="/logout"><i class="bi bi-box-arrow-right me-2 text-danger"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible m-3 alert-premium" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i><?= session('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    <?php if (session()->has('error')): ?>
    <div class="alert alert-danger alert-dismissible m-3 alert-premium" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i><?= session('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Page Content -->
    <div class="dashboard-content">
        <?= $this->renderSection('content') ?>
    </div>
</div>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="/assets/js/main.js"></script>
<script src="/assets/js/dashboard.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>