<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="0">
        <div class="stat-card stat-card-blue">
            <div class="stat-card-icon"><i class="bi bi-box-seam-fill"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Total Produk</div>
                <div class="stat-card-value"><?= number_format($totalProducts) ?></div>
                <div class="stat-card-sub">Produk aktif</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="80">
        <div class="stat-card stat-card-green">
            <div class="stat-card-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Total Customer</div>
                <div class="stat-card-value"><?= number_format($totalCustomers) ?></div>
                <div class="stat-card-sub">Pengguna terdaftar</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="160">
        <div class="stat-card stat-card-gold">
            <div class="stat-card-icon"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Total Pendapatan</div>
                <div class="stat-card-value small-value">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
                <div class="stat-card-sub">Pembayaran terkonfirmasi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="240">
        <div class="stat-card stat-card-orange">
            <div class="stat-card-icon"><i class="bi bi-bag-check-fill"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Pesanan Pending</div>
                <div class="stat-card-value"><?= $orderCounts['pending'] ?? 0 ?></div>
                <div class="stat-card-sub">Menunggu proses</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Expiring Products Alert -->
    <div class="col-lg-5" data-aos="fade-right">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <h6 class="dash-card-title"><i class="bi bi-exclamation-triangle-fill text-warning me-2"></i>Produk Mendekati Expired</h6>
                <a href="/admin/products" class="dash-card-link">Lihat Semua</a>
            </div>
            <?php if (empty($expiringSoon)): ?>
            <div class="text-center py-4 text-muted">
                <i class="bi bi-check-circle-fill text-success fs-3 mb-2 d-block"></i>
                Semua produk masih aman
            </div>
            <?php else: ?>
            <?php foreach ($expiringSoon as $ep): ?>
            <?php $daysLeft = (int)floor((strtotime($ep['expired_date']) - time()) / 86400); ?>
            <div class="expiring-item">
                <div class="expiring-img">
                    <?php if ($ep['image']): ?>
                    <img src="/assets/images/products/<?= $ep['image'] ?>" alt="">
                    <?php else: ?>
                    <div class="expiring-img-placeholder"><i class="bi bi-box"></i></div>
                    <?php endif; ?>
                </div>
                <div class="expiring-info">
                    <div class="expiring-name"><?= esc($ep['name']) ?></div>
                    <div class="expiring-date">Exp: <?= date('d M Y', strtotime($ep['expired_date'])) ?></div>
                </div>
                <div class="expiring-badge <?= $daysLeft <= 3 ? 'badge-critical' : 'badge-warn' ?>">
                    <?= $daysLeft <= 0 ? 'Expired!' : $daysLeft . ' hari' ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Top Products -->
    <div class="col-lg-7" data-aos="fade-left">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <h6 class="dash-card-title"><i class="bi bi-trophy-fill text-warning me-2"></i>Produk Terlaris</h6>
            </div>
            <?php if (empty($topProducts)): ?>
            <div class="text-center py-4 text-muted">Belum ada data penjualan</div>
            <?php else: ?>
            <?php foreach ($topProducts as $i => $tp): ?>
            <div class="top-product-item">
                <div class="tp-rank"><?= $i + 1 ?></div>
                <div class="tp-info">
                    <div class="tp-name"><?= esc($tp['name']) ?></div>
                    <div class="tp-revenue">Rp <?= number_format($tp['revenue'], 0, ',', '.') ?></div>
                </div>
                <div class="tp-sold"><?= $tp['total_sold'] ?> <small>terjual</small></div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="dash-card" data-aos="fade-up">
    <div class="dash-card-header">
        <h6 class="dash-card-title"><i class="bi bi-clock-history me-2 text-accent"></i>Pesanan Terbaru</h6>
        <a href="/admin/orders" class="dash-card-link">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table dash-table">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentOrders as $o):
                $statusColors = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'];
                $payColors    = ['pending'=>'warning','confirmed'=>'success','rejected'=>'danger'];
                ?>
                <tr>
                    <td><span class="order-code-cell"><?= $o['order_code'] ?></span></td>
                    <td><?= esc($o['customer_name']) ?></td>
                    <td>Rp <?= number_format($o['grand_total'], 0, ',', '.') ?></td>
                    <td><span class="badge bg-<?= $payColors[$o['payment_status']] ?>"><?= ucfirst($o['payment_status']) ?></span></td>
                    <td><span class="badge bg-<?= $statusColors[$o['status']] ?? 'secondary' ?>"><?= ucfirst($o['status']) ?></span></td>
                    <td><?= date('d/m/Y', strtotime($o['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
