<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="dash-page-header" data-aos="fade-down">
    <div class="d-flex align-items-center gap-3">
        <a href="/admin/customers" class="btn-back-dash"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h1 class="dash-page-title">Detail Customer</h1>
            <p class="dash-page-subtitle">Informasi lengkap dan riwayat pesanan customer</p>
        </div>
    </div>
    <form action="/admin/customers/toggle/<?= $customer['id'] ?>" method="POST">
        <?= csrf_field() ?>
        <button type="submit" class="btn-dash-<?= $customer['is_active'] ? 'secondary' : 'primary' ?>">
            <i class="bi bi-<?= $customer['is_active'] ? 'lock' : 'unlock' ?> me-2"></i>
            <?= $customer['is_active'] ? 'Nonaktifkan Akun' : 'Aktifkan Akun' ?>
        </button>
    </form>
</div>

<div class="row g-4">
    <!-- Profile Info -->
    <div class="col-lg-4" data-aos="fade-right">
        <div class="dash-card">
            <div class="p-4 text-center border-bottom" style="border-color: rgba(45,27,0,0.06)!important;">
                <div class="customer-detail-avatar mx-auto">
                    <?= strtoupper(substr($customer['name'], 0, 1)) ?>
                </div>
                <h4 class="mt-3 mb-0" style="font-family: 'Playfair Display',serif; font-weight:700;"><?= esc($customer['name']) ?></h4>
                <p class="text-muted small mt-1"><?= esc($customer['email']) ?></p>
                <span class="badge <?= $customer['is_active'] ? 'bg-success' : 'bg-danger' ?> mt-1">
                    <?= $customer['is_active'] ? 'Akun Aktif' : 'Akun Nonaktif' ?>
                </span>
            </div>
            <div class="p-4">
                <div class="customer-info-row">
                    <i class="bi bi-telephone-fill text-accent"></i>
                    <div>
                        <div class="ci-label">Nomor HP</div>
                        <div class="ci-value"><?= esc($customer['phone'] ?? '-') ?></div>
                    </div>
                </div>
                <div class="customer-info-row">
                    <i class="bi bi-geo-alt-fill text-accent"></i>
                    <div>
                        <div class="ci-label">Alamat</div>
                        <div class="ci-value"><?= esc($customer['address'] ?? 'Belum diisi') ?></div>
                    </div>
                </div>
                <div class="customer-info-row">
                    <i class="bi bi-calendar3 text-accent"></i>
                    <div>
                        <div class="ci-label">Terdaftar Sejak</div>
                        <div class="ci-value"><?= date('d F Y', strtotime($customer['created_at'])) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="row g-3 mt-1">
            <?php
            $totalOrders   = count($orders);
            $confirmedOrders = count(array_filter($orders, fn($o) => $o['payment_status'] === 'confirmed'));
            $totalSpend    = array_sum(array_column(array_filter($orders, fn($o) => $o['payment_status'] === 'confirmed'), 'grand_total'));
            ?>
            <div class="col-6">
                <div class="dash-card text-center p-3">
                    <div style="font-family:'Playfair Display',serif;font-size:1.75rem;font-weight:800;color:#c99846"><?= $totalOrders ?></div>
                    <div style="font-size:0.72rem;color:#9c8c7a;font-weight:600;text-transform:uppercase">Total Pesanan</div>
                </div>
            </div>
            <div class="col-6">
                <div class="dash-card text-center p-3">
                    <div style="font-family:'Playfair Display',serif;font-size:1.75rem;font-weight:800;color:#27ae60"><?= $confirmedOrders ?></div>
                    <div style="font-size:0.72rem;color:#9c8c7a;font-weight:600;text-transform:uppercase">Terselesaikan</div>
                </div>
            </div>
            <div class="col-12">
                <div class="dash-card text-center p-3">
                    <div style="font-family:'Playfair Display',serif;font-size:1.35rem;font-weight:800;color:#c99846">
                        Rp <?= number_format($totalSpend, 0, ',', '.') ?>
                    </div>
                    <div style="font-size:0.72rem;color:#9c8c7a;font-weight:600;text-transform:uppercase">Total Belanja</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order History -->
    <div class="col-lg-8" data-aos="fade-left">
        <div class="dash-card">
            <div class="dash-card-header">
                <h6 class="dash-card-title">Riwayat Pesanan</h6>
                <span class="badge-count"><?= count($orders) ?> pesanan</span>
            </div>
            <div class="table-responsive">
                <table class="table dash-table">
                    <thead>
                        <tr>
                            <th>Kode Pesanan</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                            <th>Jadwal Kirim</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-bag-x" style="font-size:2.5rem;opacity:0.3;display:block;margin-bottom:0.75rem;"></i>
                                <span class="text-muted">Customer belum pernah memesan</span>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>
                                <strong style="color:#c99846;font-size:0.85rem;"><?= $order['order_code'] ?></strong>
                            </td>
                            <td><strong>Rp <?= number_format($order['grand_total'], 0, ',', '.') ?></strong></td>
                            <td>
                                <span class="badge auto-status-badge" data-status="<?= $order['payment_status'] ?>">
                                    <?= ucfirst($order['payment_status']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge auto-status-badge" data-status="<?= $order['status'] ?>">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </td>
                            <td style="font-size:0.82rem;">
                                <?= $order['delivery_schedule'] ? date('d M Y', strtotime($order['delivery_schedule'])) : '-' ?>
                            </td>
                            <td style="font-size:0.82rem;color:#9c8c7a;">
                                <?= date('d M Y', strtotime($order['created_at'])) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.customer-detail-avatar {
    width: 80px; height: 80px;
    background: linear-gradient(135deg, #c99846, #a07828);
    border-radius: 50%; color: #fff; font-size: 2rem; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
}
.customer-info-row { display: flex; align-items: flex-start; gap: 0.875rem; margin-bottom: 1.25rem; }
.customer-info-row i { font-size: 1rem; margin-top: 3px; flex-shrink: 0; }
.ci-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #9c8c7a; margin-bottom: 0.25rem; }
.ci-value { font-size: 0.9rem; font-weight: 500; color: #1a1208; }
</style>

<?= $this->endSection() ?>