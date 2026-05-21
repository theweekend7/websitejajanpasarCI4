<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="dash-page-header" data-aos="fade-down">
    <div class="d-flex align-items-center gap-3">
        <a href="/kasir/orders" class="btn-back-dash"><i class="bi bi-arrow-left"></i></a>
        <div>
            <h1 class="dash-page-title">Detail Pesanan</h1>
            <p class="dash-page-subtitle"><?= $order['order_code'] ?> &bull; <?= date('d F Y H:i', strtotime($order['created_at'])) ?></p>
        </div>
    </div>
    <div class="d-flex gap-2">
        <?php if ($order['payment_status'] === 'pending'): ?>
        <button class="btn-dash-primary" data-bs-toggle="modal" data-bs-target="#confirmPayModal">
            <i class="bi bi-check2-circle me-2"></i>Konfirmasi Pembayaran
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- Status Banner -->
<div class="order-status-banner mb-4" data-aos="fade-up">
    <div class="osb-item">
        <i class="bi bi-receipt osb-icon"></i>
        <div>
            <div class="osb-label">Status Pesanan</div>
            <span class="badge auto-status-badge" data-status="<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
        </div>
    </div>
    <div class="osb-divider"></div>
    <div class="osb-item">
        <i class="bi bi-credit-card-2-front osb-icon"></i>
        <div>
            <div class="osb-label">Status Pembayaran</div>
            <span class="badge auto-status-badge" data-status="<?= $order['payment_status'] ?>"><?= ucfirst($order['payment_status']) ?></span>
        </div>
    </div>
    <div class="osb-divider"></div>
    <div class="osb-item">
        <i class="bi bi-calendar-check osb-icon"></i>
        <div>
            <div class="osb-label">Jadwal Pengiriman</div>
            <strong><?= $order['delivery_schedule'] ? date('d M Y', strtotime($order['delivery_schedule'])) : '-' ?></strong>
        </div>
    </div>
    <div class="osb-divider"></div>
    <div class="osb-item">
        <i class="bi bi-cash-coin osb-icon text-accent"></i>
        <div>
            <div class="osb-label">Grand Total</div>
            <strong style="color:#c99846;font-size:1.1rem;">Rp <?= number_format($order['grand_total'], 0, ',', '.') ?></strong>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Items -->
    <div class="col-lg-8">
        <div class="dash-card mb-4" data-aos="fade-up">
            <div class="dash-card-header">
                <h6 class="dash-card-title"><i class="bi bi-bag me-2"></i>Item Pesanan</h6>
                <span class="badge-count"><?= count($items) ?> produk</span>
            </div>
            <div class="p-0">
                <?php foreach ($items as $item): ?>
                <div class="order-item-row">
                    <div class="oir-img">
                        <?php if ($item['image']): ?>
                        <img src="/assets/images/products/<?= $item['image'] ?>" alt="<?= esc($item['name']) ?>">
                        <?php else: ?>
                        <div class="oir-img-ph"><i class="bi bi-image"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="oir-info">
                        <div class="oir-name"><?= esc($item['name']) ?></div>
                        <div class="oir-price">Rp <?= number_format($item['price'], 0, ',', '.') ?> &times; <?= $item['quantity'] ?></div>
                    </div>
                    <div class="oir-subtotal">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></div>
                </div>
                <?php endforeach; ?>
                <div class="order-totals-section">
                    <div class="ot-row"><span>Subtotal Produk</span><span>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></span></div>
                    <div class="ot-row"><span>Ongkos Kirim</span><span>Rp <?= number_format($order['shipping_cost'], 0, ',', '.') ?></span></div>
                    <div class="ot-row ot-grand"><span>Grand Total</span><span>Rp <?= number_format($order['grand_total'], 0, ',', '.') ?></span></div>
                </div>
            </div>
        </div>

        <!-- Delivery Address -->
        <div class="dash-card" data-aos="fade-up">
            <div class="dash-card-header">
                <h6 class="dash-card-title"><i class="bi bi-geo-alt me-2"></i>Informasi Pengiriman</h6>
            </div>
            <div class="p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-label">Alamat Pengiriman</div>
                        <div class="info-value"><?= esc($order['delivery_address'] ?? '-') ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-label">Jadwal Pengiriman</div>
                        <div class="info-value">
                            <?= $order['delivery_schedule'] ? date('d F Y, H:i', strtotime($order['delivery_schedule'])) : '-' ?>
                        </div>
                    </div>
                    <?php if ($order['delivery_notes'] ?? ''): ?>
                    <div class="col-12">
                        <div class="info-label">Catatan Pengiriman</div>
                        <div class="info-value"><?= esc($order['delivery_notes']) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="col-lg-4">
        <!-- Customer Info -->
        <div class="dash-card mb-4" data-aos="fade-up">
            <div class="dash-card-header"><h6 class="dash-card-title"><i class="bi bi-person me-2"></i>Informasi Customer</h6></div>
            <div class="p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="customer-mini-avatar"><?= strtoupper(substr($order['customer_name'], 0, 1)) ?></div>
                    <div>
                        <div class="customer-name-small"><?= esc($order['customer_name']) ?></div>
                        <div class="customer-phone-small"><?= esc($order['email'] ?? '') ?></div>
                    </div>
                </div>
                <div class="info-label">Nomor HP</div>
                <div class="info-value mb-2"><?= esc($order['phone'] ?? '-') ?></div>
                <div class="info-label">Alamat</div>
                <div class="info-value"><?= esc($order['address'] ?? '-') ?></div>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="dash-card mb-4" data-aos="fade-up">
            <div class="dash-card-header"><h6 class="dash-card-title"><i class="bi bi-bank me-2"></i>Informasi Pembayaran</h6></div>
            <div class="p-4">
                <div class="info-label">Bank Tujuan</div>
                <div class="info-value mb-2 fw-bold" style="font-size:1rem;"><?= esc($order['payment_bank'] ?? '-') ?></div>
                <div class="info-label">Nomor Rekening</div>
                <div class="info-value mb-3" style="font-family:monospace;font-size:1.1rem;font-weight:700;color:#c99846;">
                    <?= esc($order['payment_account'] ?? '-') ?>
                </div>
                <div class="info-label">Status Pembayaran</div>
                <span class="badge auto-status-badge" data-status="<?= $order['payment_status'] ?>">
                    <?= ucfirst($order['payment_status']) ?>
                </span>

                <?php if ($order['payment_status'] === 'pending'): ?>
                <div class="mt-3 p-3" style="background:rgba(243,156,18,0.08);border-radius:10px;border:1px solid rgba(243,156,18,0.2);">
                    <div style="font-size:0.78rem;color:#d68910;font-weight:600;">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Menunggu konfirmasi pembayaran dari customer via WhatsApp.
                    </div>
                </div>
                <?php elseif ($order['payment_status'] === 'confirmed'): ?>
                <div class="mt-3 p-3" style="background:rgba(46,204,113,0.08);border-radius:10px;border:1px solid rgba(46,204,113,0.2);">
                    <div style="font-size:0.78rem;color:#27ae60;font-weight:600;">
                        <i class="bi bi-check-circle-fill me-1"></i>Pembayaran telah dikonfirmasi
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Actions -->
        <?php if ($order['payment_status'] === 'pending'): ?>
        <div class="dash-card" data-aos="fade-up">
            <div class="dash-card-header"><h6 class="dash-card-title"><i class="bi bi-lightning me-2"></i>Aksi Cepat</h6></div>
            <div class="p-4 d-flex flex-column gap-2">
                <form action="/kasir/orders/confirm-payment/<?= $order['id'] ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="confirm">
                    <button type="submit" class="btn-dash-primary w-100">
                        <i class="bi bi-check2-circle me-2"></i>Konfirmasi Pembayaran
                    </button>
                </form>
                <form action="/kasir/orders/confirm-payment/<?= $order['id'] ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="reject">
                    <button type="submit" class="btn-dash-secondary w-100"
                            onclick="return confirm('Yakin menolak pembayaran ini?')">
                        <i class="bi bi-x-circle me-2"></i>Tolak Pembayaran
                    </button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.order-status-banner {
    background: #fff; border: 1px solid rgba(45,27,0,0.06); border-radius: 16px;
    padding: 1.25rem 1.75rem; display: flex; align-items: center; flex-wrap: wrap; gap: 1rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}
.osb-item { display: flex; align-items: center; gap: 0.875rem; flex: 1; min-width: 160px; }
.osb-icon { font-size: 1.5rem; color: #c99846; flex-shrink: 0; }
.osb-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #9c8c7a; margin-bottom: 0.25rem; }
.osb-divider { width: 1px; height: 48px; background: rgba(45,27,0,0.08); flex-shrink: 0; }

.order-item-row { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.25rem; border-bottom: 1px solid rgba(45,27,0,0.05); }
.order-item-row:last-of-type { border-bottom: none; }
.oir-img { width: 52px; height: 52px; border-radius: 10px; overflow: hidden; flex-shrink: 0; }
.oir-img img { width: 100%; height: 100%; object-fit: cover; }
.oir-img-ph { width: 100%; height: 100%; background: #f0ece6; display: flex; align-items: center; justify-content: center; color: #9c8c7a; }
.oir-info { flex: 1; }
.oir-name { font-weight: 600; font-size: 0.875rem; color: #1a1208; }
.oir-price { font-size: 0.78rem; color: #9c8c7a; margin-top: 0.2rem; }
.oir-subtotal { font-weight: 700; color: #c99846; font-size: 0.95rem; white-space: nowrap; }

.order-totals-section { padding: 1rem 1.25rem; background: #faf8f5; border-top: 1px solid rgba(45,27,0,0.06); }
.ot-row { display: flex; justify-content: space-between; padding: 0.35rem 0; font-size: 0.875rem; color: #6b5e4a; }
.ot-grand { padding-top: 0.75rem; margin-top: 0.35rem; border-top: 1.5px solid rgba(45,27,0,0.1); font-weight: 700; font-size: 1rem; color: #1a1208; }
.ot-grand span:last-child { color: #c99846; font-size: 1.1rem; }

.info-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #9c8c7a; margin-bottom: 0.25rem; }
.info-value { font-size: 0.875rem; color: #1a1208; font-weight: 500; }
</style>

<?= $this->endSection() ?>
