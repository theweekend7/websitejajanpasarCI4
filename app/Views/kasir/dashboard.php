<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="0">
        <div class="stat-card stat-card-green">
            <div class="stat-card-icon"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Total Pendapatan</div>
                <div class="stat-card-value small-value">Rp <?= number_format($totalRevenue, 0, ',', '.') ?></div>
                <div class="stat-card-sub">Seluruh transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="80">
        <div class="stat-card stat-card-blue">
            <div class="stat-card-icon"><i class="bi bi-calendar-check"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Pendapatan Hari Ini</div>
                <div class="stat-card-value small-value">Rp <?= number_format($todayRevenue, 0, ',', '.') ?></div>
                <div class="stat-card-sub"><?= $todayOrders ?> pesanan</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="160">
        <div class="stat-card stat-card-orange">
            <div class="stat-card-icon"><i class="bi bi-truck"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Pengiriman Pending</div>
                <div class="stat-card-value"><?= $pendingDelivery ?></div>
                <div class="stat-card-sub">Belum dikonfirmasi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="240">
        <div class="stat-card stat-card-gold">
            <div class="stat-card-icon"><i class="bi bi-arrow-repeat"></i></div>
            <div class="stat-card-body">
                <div class="stat-card-label">Dalam Proses</div>
                <div class="stat-card-value"><?= $processingDelivery ?></div>
                <div class="stat-card-sub">Sedang dikirim</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Revenue Chart -->
    <div class="col-lg-8" data-aos="fade-right">
        <div class="dash-card p-4">
            <div class="dash-card-header mb-4">
                <h6 class="dash-card-title"><i class="bi bi-graph-up me-2 text-accent"></i>Grafik Pendapatan 6 Bulan</h6>
            </div>
            <canvas id="revenueChart" height="200"></canvas>
        </div>
    </div>

    <!-- Order Status Donut -->
    <div class="col-lg-4" data-aos="fade-left">
        <div class="dash-card p-4 h-100">
            <div class="dash-card-header mb-4">
                <h6 class="dash-card-title"><i class="bi bi-pie-chart me-2 text-accent"></i>Status Pesanan</h6>
            </div>
            <canvas id="statusChart" height="220"></canvas>
            <div id="statusLegend" class="mt-3"></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Top Products -->
    <div class="col-lg-5" data-aos="fade-right">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <h6 class="dash-card-title"><i class="bi bi-trophy-fill text-warning me-2"></i>Produk Terlaris</h6>
            </div>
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
            <div class="p-3 text-center border-top">
                <a href="/kasir/laporan" class="dash-card-link">Lihat Neraca Lengkap →</a>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="col-lg-7" data-aos="fade-left">
        <div class="dash-card h-100">
            <div class="dash-card-header">
                <h6 class="dash-card-title"><i class="bi bi-clock-history me-2 text-accent"></i>Pesanan Terbaru</h6>
                <a href="/kasir/orders" class="dash-card-link">Semua Pesanan</a>
            </div>
            <div class="table-responsive">
                <table class="table dash-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Bayar</th>
                            <th>Tgl</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $o):
                        $payColors = ['pending'=>'warning','confirmed'=>'success','rejected'=>'danger'];
                        ?>
                        <tr>
                            <td><a href="/kasir/orders/<?= $o['id'] ?>" class="text-accent fw-500 text-decoration-none"><?= $o['order_code'] ?></a></td>
                            <td><?= esc($o['customer_name']) ?></td>
                            <td class="fw-500">Rp <?= number_format($o['grand_total'], 0, ',', '.') ?></td>
                            <td><span class="badge bg-<?= $payColors[$o['payment_status']] ?> small"><?= ucfirst($o['payment_status']) ?></span></td>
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
const monthlyData = <?= json_encode($monthlyRevenue) ?>;
const orderCounts = <?= json_encode($orderCounts) ?>;

// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const labels  = monthlyData.map(d => d.month);
const revenues = monthlyData.map(d => parseFloat(d.revenue));

new Chart(revenueCtx, {
    type: 'bar',
    data: {
        labels: labels.length ? labels : ['Belum ada data'],
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: revenues.length ? revenues : [0],
            backgroundColor: 'rgba(201, 152, 70, 0.7)',
            borderColor: '#c99846',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)' },
                 ticks: { callback: v => 'Rp ' + (v/1000000).toFixed(1) + 'jt', color: '#888' } },
            x: { grid: { display: false }, ticks: { color: '#888' } }
        }
    }
});

// Status Donut
const statusCtx = document.getElementById('statusChart').getContext('2d');
const statusLabels = Object.keys(orderCounts);
const statusValues = Object.values(orderCounts);
const statusColors = ['#f39c12','#3498db','#9b59b6','#2ecc71','#e74c3c'];

if (statusValues.length) {
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{ data: statusValues, backgroundColor: statusColors, borderWidth: 0 }]
        },
        options: {
            responsive: true,
            cutout: '65%',
            plugins: {
                legend: { display: false }
            }
        }
    });

    const legend = document.getElementById('statusLegend');
    statusLabels.forEach((l, i) => {
        legend.innerHTML += `<div class="d-flex align-items-center gap-2 mb-1">
            <div style="width:12px;height:12px;border-radius:50%;background:${statusColors[i]}"></div>
            <span class="text-muted small">${l}: <strong>${statusValues[i]}</strong></span>
        </div>`;
    });
}
</script>
<?= $this->endSection() ?>