<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- Filter -->
<div class="dash-card p-3 mb-4" data-aos="fade-down">
    <form method="get" action="/admin/sales-report" class="row g-2 align-items-end flex-wrap">
        <div class="col-auto">
            <label class="form-label small text-muted mb-1">Dari Tanggal</label>
            <input type="date" name="start" value="<?= $startDate ?>" class="form-control form-control-sm">
        </div>
        <div class="col-auto">
            <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
            <input type="date" name="end" value="<?= $endDate ?>" class="form-control form-control-sm">
        </div>
        <div class="col-auto">
            <label class="form-label small text-muted mb-1">Kelompokkan</label>
            <select name="group" class="form-select form-select-sm">
                <option value="daily"   <?= $groupBy === 'daily'   ? 'selected' : '' ?>>Harian</option>
                <option value="monthly" <?= $groupBy === 'monthly' ? 'selected' : '' ?>>Bulanan</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-sm btn-accent"><i class="bi bi-search"></i> Tampilkan</button>
            <a href="/admin/sales-report" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            <a href="/admin/sales-report/export?start=<?= $startDate ?>&end=<?= $endDate ?>"
               class="btn btn-sm btn-outline-success ms-1">
                <i class="bi bi-file-earmark-spreadsheet"></i> Export CSV
            </a>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3" data-aos="fade-up">
        <div class="stat-card stat-card-green">
            <div class="stat-card-icon"><i class="bi bi-receipt-cutoff"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Total Pesanan</div>
                <div class="stat-card-value"><?= number_format($summary['total_orders'] ?? 0) ?></div>
                <div class="stat-card-sub">Lunas / dikonfirmasi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="80">
        <div class="stat-card stat-card-blue">
            <div class="stat-card-icon"><i class="bi bi-cart-check"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Total Penjualan</div>
                <div class="stat-card-value small-value">Rp <?= number_format($summary['total_sales'] ?? 0, 0, ',', '.') ?></div>
                <div class="stat-card-sub">Sebelum ongkir</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="160">
        <div class="stat-card stat-card-orange">
            <div class="stat-card-icon"><i class="bi bi-truck"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Total Ongkir</div>
                <div class="stat-card-value small-value">Rp <?= number_format($summary['total_shipping'] ?? 0, 0, ',', '.') ?></div>
                <div class="stat-card-sub">Biaya pengiriman</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="240">
        <div class="stat-card stat-card-gold">
            <div class="stat-card-icon"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Total Pendapatan</div>
                <div class="stat-card-value small-value">Rp <?= number_format($summary['total_revenue'] ?? 0, 0, ',', '.') ?></div>
                <div class="stat-card-sub">Termasuk ongkir</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Revenue Chart -->
    <div class="col-lg-8" data-aos="fade-right">
        <div class="dash-card p-4">
            <div class="dash-card-header mb-4">
                <h6 class="dash-card-title"><i class="bi bi-graph-up me-2 text-accent"></i>Grafik Pendapatan</h6>
                <span class="text-muted small"><?= ucfirst($groupBy === 'monthly' ? 'Per Bulan' : 'Per Hari') ?></span>
            </div>
            <canvas id="revenueChart" height="180"></canvas>
        </div>
    </div>

    <!-- By Category -->
    <div class="col-lg-4" data-aos="fade-left">
        <div class="dash-card p-4 h-100">
            <div class="dash-card-header mb-4">
                <h6 class="dash-card-title"><i class="bi bi-pie-chart me-2 text-accent"></i>Per Kategori</h6>
            </div>
            <?php if (empty($byCategory)): ?>
            <p class="text-muted text-center py-4 small">Tidak ada data</p>
            <?php endif; ?>
            <?php foreach ($byCategory as $cat): ?>
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                <span class="small fw-500"><?= esc($cat['category_name']) ?></span>
                <div class="text-end">
                    <div class="small fw-600">Rp <?= number_format($cat['revenue'], 0, ',', '.') ?></div>
                    <div class="text-muted" style="font-size:.75rem"><?= $cat['total_sold'] ?> terjual</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Top Products -->
    <div class="col-lg-5" data-aos="fade-right">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <h6 class="dash-card-title"><i class="bi bi-trophy-fill text-warning me-2"></i>Produk Terlaris</h6>
            </div>
            <?php if (empty($topProducts)): ?>
            <p class="text-muted text-center py-4 small">Belum ada data periode ini</p>
            <?php endif; ?>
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
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="col-lg-7" data-aos="fade-left">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <h6 class="dash-card-title"><i class="bi bi-list-ul me-2 text-accent"></i>Rincian Transaksi</h6>
                <span class="badge bg-secondary"><?= count($orders) ?></span>
            </div>
            <div class="table-responsive" style="max-height:400px;overflow-y:auto">
                <table class="table dash-table">
                    <thead class="sticky-top bg-dark">
                        <tr>
                            <th>Kode</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($orders as $o): ?>
                        <tr>
                            <td><span class="text-accent fw-500"><?= $o['order_code'] ?></span></td>
                            <td><?= esc($o['customer_name']) ?></td>
                            <td class="fw-500">Rp <?= number_format($o['grand_total'], 0, ',', '.') ?></td>
                            <td class="text-muted small"><?= date('d/m/Y', strtotime($o['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const chartData = <?= json_encode($chartData) ?>;
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: chartData.length ? chartData.map(d => d.period) : ['Belum ada data'],
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: chartData.length ? chartData.map(d => parseFloat(d.revenue)) : [0],
            backgroundColor: 'rgba(201,152,70,0.7)',
            borderColor: '#c99846',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(255,255,255,0.05)' },
                ticks: { callback: v => 'Rp ' + (v/1000000).toFixed(1) + 'jt', color: '#888' }
            },
            x: { grid: { display: false }, ticks: { color: '#888' } }
        }
    }
});
</script>
<?= $this->endSection() ?>
