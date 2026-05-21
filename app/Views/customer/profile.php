<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="page-hero pb-0">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="/customer/catalog">Katalog</a></li>
                <li class="breadcrumb-item active">Profil Saya</li>
            </ol>
        </nav>
        <h1 class="page-hero-title" data-aos="fade-up">Profil <span class="title-accent">Saya</span></h1>
    </div>
</section>

<section class="section-spacing pt-4">
    <div class="container">
        <?php if (session()->has('success')): ?>
        <div class="alert alert-success alert-premium alert-dismissible alert-auto-dismiss mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><?= session('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Profile Card -->
            <div class="col-lg-4">
                <div class="profile-card" data-aos="fade-right">
                    <div class="profile-avatar-wrap">
                        <div class="profile-avatar-circle">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>
                        <div class="profile-avatar-badge">
                            <i class="bi bi-person-fill"></i>
                        </div>
                    </div>
                    <h3 class="profile-name"><?= esc($user['name']) ?></h3>
                    <p class="profile-email"><?= esc($user['email']) ?></p>
                    <div class="profile-role-badge">
                        <i class="bi bi-star-fill me-1"></i> Customer
                    </div>
                    <div class="profile-stats">
                        <div class="pstat">
                            <div class="pstat-num"><?= count($orders ?? []) ?></div>
                            <div class="pstat-label">Pesanan</div>
                        </div>
                        <div class="pstat-div"></div>
                        <div class="pstat">
                            <div class="pstat-num">
                                <?= count(array_filter($orders ?? [], fn($o) => $o['payment_status'] === 'confirmed')) ?>
                            </div>
                            <div class="pstat-label">Selesai</div>
                        </div>
                        <div class="pstat-div"></div>
                        <div class="pstat">
                            <div class="pstat-num">
                                Rp <?= number_format(array_sum(array_column(
                                    array_filter($orders ?? [], fn($o) => $o['payment_status'] === 'confirmed'),
                                    'grand_total'
                                ))/1000, 0, ',', '.') ?>k
                            </div>
                            <div class="pstat-label">Belanja</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="col-lg-8" data-aos="fade-left">
                <div class="card-premium">
                    <div class="card-premium-header">
                        <h5 class="card-premium-title"><i class="bi bi-pencil-square me-2"></i>Edit Profil</h5>
                    </div>
                    <div class="card-premium-body">
                        <form action="/customer/profile/update" method="POST">
                            <?= csrf_field() ?>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label-premium">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control form-control-premium"
                                           value="<?= esc($user['name']) ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-premium">Email</label>
                                    <input type="email" class="form-control form-control-premium"
                                           value="<?= esc($user['email']) ?>" disabled>
                                    <div class="form-text" style="font-size:0.75rem;color:var(--text-muted)">Email tidak dapat diubah</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-premium">Nomor WhatsApp</label>
                                    <input type="tel" name="phone" class="form-control form-control-premium"
                                           value="<?= esc($user['phone']) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-premium">Password Baru <span class="text-muted">(kosongkan jika tidak diubah)</span></label>
                                    <div class="input-icon-group">
                                        <input type="password" name="password" id="newPw"
                                               class="form-control form-control-premium" placeholder="Password baru...">
                                        <button type="button" class="input-icon-right toggle-password" data-target="newPw">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label-premium">Alamat Pengiriman</label>
                                    <textarea name="address" class="form-control form-control-premium" rows="3"><?= esc($user['address'] ?? '') ?></textarea>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn-submit-premium">
                                    <i class="bi bi-check2 me-2"></i>Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div class="card-premium mt-4">
                    <div class="card-premium-header d-flex justify-content-between align-items-center">
                        <h5 class="card-premium-title mb-0"><i class="bi bi-clock-history me-2"></i>Pesanan Terakhir</h5>
                        <a href="/customer/orders" class="btn-view-all-sm">Lihat Semua</a>
                    </div>
                    <div class="card-premium-body p-0">
                        <?php $recentOrders = array_slice($orders ?? [], 0, 3); ?>
                        <?php if (empty($recentOrders)): ?>
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-bag-x" style="font-size:2rem;opacity:0.4;"></i>
                            <p class="mt-2 mb-0 small">Belum ada pesanan</p>
                        </div>
                        <?php else: ?>
                        <?php foreach ($recentOrders as $order): ?>
                        <div class="profile-order-row">
                            <div>
                                <div class="profile-order-code"><?= $order['order_code'] ?></div>
                                <div class="profile-order-date"><?= date('d M Y', strtotime($order['created_at'])) ?></div>
                            </div>
                            <div class="text-center">
                                <span class="badge auto-status-badge" data-status="<?= $order['status'] ?>">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </div>
                            <div class="text-end">
                                <div class="profile-order-total">Rp <?= number_format($order['grand_total'], 0, ',', '.') ?></div>
                                <a href="/customer/orders/<?= $order['order_code'] ?>" class="btn-view-order">Detail</a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    updateCartBadge(<?= $cartCount ?? 0 ?>);
});
</script>
<?= $this->endSection() ?>
