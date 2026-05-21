<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="section-spacing">
    <div class="container">
        <?php if (session()->has('success') && session()->has('wa_message')): ?>
        <div class="wa-confirm-banner" data-aos="fade-down">
            <div class="wa-banner-icon"><i class="bi bi-whatsapp"></i></div>
            <div class="wa-banner-text">
                <strong>Pesanan berhasil dibuat!</strong>
                <p class="mb-0">Silakan konfirmasi pembayaran via WhatsApp untuk segera memproses pesanan Anda.</p>
            </div>
            <a href="https://wa.me/<?= session('wa_number') ?>?text=<?= session('wa_message') ?>" target="_blank" class="btn-wa-big">
                <i class="bi bi-whatsapp me-2"></i>Konfirmasi Sekarang
            </a>
        </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Order Info -->
            <div class="col-lg-8" data-aos="fade-right">
                <div class="detail-card mb-4">
                    <div class="detail-card-header">
                        <div>
                            <h5 class="mb-1">Pesanan #<?= $order['order_code'] ?></h5>
                            <small class="text-muted"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></small>
                        </div>
                        <?php
                        $statusIcons  = ['pending'=>'clock','processing'=>'arrow-repeat','shipped'=>'truck','delivered'=>'check-circle','cancelled'=>'x-circle'];
                        $statusColors = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'danger'];
                        $statusLabels = ['pending'=>'Menunggu','processing'=>'Diproses','shipped'=>'Dikirim','delivered'=>'Terkirim','cancelled'=>'Dibatalkan'];
                        ?>
                        <span class="status-badge-large bg-<?= $statusColors[$order['status']] ?? 'secondary' ?>">
                            <i class="bi bi-<?= $statusIcons[$order['status']] ?? 'question' ?> me-1"></i>
                            <?= $statusLabels[$order['status']] ?? $order['status'] ?>
                        </span>
                    </div>

                    <!-- Order Items -->
                    <div class="p-4">
                        <h6 class="section-mini-title mb-3">Item Pesanan</h6>
                        <?php foreach ($items as $item): ?>
                        <div class="order-detail-item">
                            <div class="odi-img">
                                <?php if ($item['image']): ?>
                                <img src="/assets/images/products/<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                                <?php else: ?>
                                <div class="cart-img-placeholder"><i class="bi bi-image"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="odi-info">
                                <a href="/customer/product/<?= $item['slug'] ?>" class="odi-name"><?= esc($item['name']) ?></a>
                                <div class="odi-price">Rp <?= number_format($item['price'], 0, ',', '.') ?> × <?= $item['quantity'] ?></div>
                            </div>
                            <div class="odi-subtotal">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Delivery Info -->
                <div class="detail-card">
                    <div class="detail-card-header">
                        <h6 class="mb-0"><i class="bi bi-truck me-2 text-accent"></i>Informasi Pengiriman</h6>
                    </div>
                    <div class="p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-label">Alamat Pengiriman</div>
                                <div class="info-value"><?= nl2br(esc($order['delivery_address'])) ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-label">Jadwal Pengiriman</div>
                                <div class="info-value">
                                    <?= $order['delivery_schedule'] ? date('d M Y, H:i', strtotime($order['delivery_schedule'])) : '-' ?>
                                </div>
                            </div>
                            <?php if ($order['delivery_notes']): ?>
                            <div class="col-12">
                                <div class="info-label">Catatan</div>
                                <div class="info-value"><?= esc($order['delivery_notes']) ?></div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="col-lg-4" data-aos="fade-left">
                <div class="order-summary-card mb-4">
                    <h5 class="summary-title">Ringkasan Pembayaran</h5>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Ongkos Kirim</span>
                        <span>Rp <?= number_format($order['shipping_cost'], 0, ',', '.') ?></span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Total Bayar</span>
                        <span class="text-accent">Rp <?= number_format($order['grand_total'], 0, ',', '.') ?></span>
                    </div>

                    <div class="payment-detail-box mt-3">
                        <div class="pd-label">Bayar ke:</div>
                        <div class="pd-bank"><?= $order['payment_bank'] ?></div>
                        <div class="pd-account"><?= $order['payment_account'] ?></div>
                        <?php
                        $payLabels = ['pending'=>'Menunggu Konfirmasi','confirmed'=>'Terkonfirmasi','rejected'=>'Ditolak'];
                        $payColors = ['pending'=>'warning','confirmed'=>'success','rejected'=>'danger'];
                        ?>
                        <div class="mt-2">
                            <span class="badge bg-<?= $payColors[$order['payment_status']] ?>">
                                <?= $payLabels[$order['payment_status']] ?>
                            </span>
                        </div>
                    </div>
                </div>

                <?php if ($order['payment_status'] === 'pending'): ?>
                <div class="wa-action-card">
                    <div class="wa-action-icon"><i class="bi bi-whatsapp"></i></div>
                    <h6>Konfirmasi Pembayaran</h6>
                    <p class="small text-muted">Transfer ke rekening di atas, lalu klik tombol di bawah untuk konfirmasi via WhatsApp.</p>
                    <a href="https://wa.me/<?= $waNumber ?>?text=<?= $waMsg ?>" target="_blank" class="btn-wa-big w-100">
                        <i class="bi bi-whatsapp me-2"></i>Konfirmasi via WhatsApp
                    </a>
                </div>
                <?php elseif ($order['payment_status'] === 'confirmed'): ?>
                <div class="confirmed-badge-card">
                    <i class="bi bi-patch-check-fill"></i>
                    <div>Pembayaran Dikonfirmasi</div>
                    <small>Pesanan Anda sedang diproses</small>
                </div>
                <?php endif; ?>

                <a href="/customer/orders" class="btn-back-shop w-100 text-center mt-3">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Pesanan
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>