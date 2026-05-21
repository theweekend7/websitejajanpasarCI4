<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="section-spacing">
    <div class="container">
        <div class="page-header-simple" data-aos="fade-up">
            <h1 class="page-title">Riwayat <span class="title-accent">Pesanan</span></h1>
            <p class="page-subtitle">Semua pesanan Anda ada di sini</p>
        </div>

        <?php if (empty($orders)): ?>
        <div class="empty-state text-center py-5" data-aos="zoom-in">
            <div class="empty-state-icon"><i class="bi bi-bag-x"></i></div>
            <h4>Belum Ada Pesanan</h4>
            <p class="text-muted">Anda belum pernah melakukan pembelian.</p>
            <a href="/customer/catalog" class="btn-primary-custom mt-3">
                <i class="bi bi-grid me-2"></i>Mulai Belanja
            </a>
        </div>
        <?php else: ?>
        <div class="orders-list" data-aos="fade-up">
            <?php foreach ($orders as $order): ?>
            <?php
            $statusColors = [
                'pending'    => 'warning',
                'processing' => 'info',
                'shipped'    => 'primary',
                'delivered'  => 'success',
                'cancelled'  => 'danger',
            ];
            $statusLabels = [
                'pending'    => 'Menunggu',
                'processing' => 'Diproses',
                'shipped'    => 'Dikirim',
                'delivered'  => 'Terkirim',
                'cancelled'  => 'Dibatalkan',
            ];
            $payLabels = ['pending'=>'Menunggu Konfirmasi','confirmed'=>'Terkonfirmasi','rejected'=>'Ditolak'];
            $payColors = ['pending'=>'warning','confirmed'=>'success','rejected'=>'danger'];
            ?>
            <div class="order-card mb-3">
                <div class="order-card-header">
                    <div class="order-code">#<?= $order['order_code'] ?></div>
                    <div class="d-flex gap-2 align-items-center flex-wrap">
                        <span class="badge badge-status bg-<?= $statusColors[$order['status']] ?? 'secondary' ?>">
                            <?= $statusLabels[$order['status']] ?? $order['status'] ?>
                        </span>
                        <span class="badge badge-payment bg-<?= $payColors[$order['payment_status']] ?? 'secondary' ?>">
                            <i class="bi bi-credit-card me-1"></i><?= $payLabels[$order['payment_status']] ?? '' ?>
                        </span>
                    </div>
                </div>
                <div class="order-card-body">
                    <div class="order-meta-grid">
                        <div class="order-meta-item">
                            <i class="bi bi-calendar3"></i>
                            <?= date('d M Y, H:i', strtotime($order['created_at'])) ?>
                        </div>
                        <div class="order-meta-item">
                            <i class="bi bi-truck"></i>
                            Jadwal: <?= $order['delivery_schedule'] ? date('d M Y', strtotime($order['delivery_schedule'])) : '-' ?>
                        </div>
                        <div class="order-meta-item">
                            <i class="bi bi-bank"></i>
                            <?= $order['payment_bank'] ?> - <?= $order['payment_account'] ?>
                        </div>
                        <div class="order-meta-item order-meta-total">
                            <i class="bi bi-cash-coin"></i>
                            Total: <strong class="text-accent">Rp <?= number_format($order['grand_total'], 0, ',', '.') ?></strong>
                        </div>
                    </div>
                </div>
                <div class="order-card-footer">
                    <a href="/customer/orders/<?= $order['order_code'] ?>" class="btn-view-order">
                        <i class="bi bi-eye me-2"></i>Lihat Detail
                    </a>
                    <?php if ($order['payment_status'] === 'pending'): ?>
                    <?php
                    $waMsg = urlencode("Konfirmasi pembayaran: {$order['order_code']}, Total: Rp " . number_format($order['grand_total'], 0, ',', '.'));
                    ?>
                    <a href="https://wa.me/6281234567890?text=<?= $waMsg ?>" target="_blank" class="btn-wa-confirm">
                        <i class="bi bi-whatsapp me-2"></i>Konfirmasi WA
                    </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>