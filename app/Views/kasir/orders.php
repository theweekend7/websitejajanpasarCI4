<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="dash-page-header" data-aos="fade-down">
    <div>
        <h1 class="dash-page-title">Semua Pesanan</h1>
        <p class="dash-page-subtitle">Kelola dan konfirmasi pembayaran pesanan customer</p>
    </div>
</div>

<!-- Filter Tabs -->
<div class="filter-tabs mb-4" data-aos="fade-up">
    <?php
    $allStatuses = ['' => 'Semua', 'pending' => 'Pending', 'processing' => 'Diproses', 'shipped' => 'Dikirim', 'delivered' => 'Terkirim', 'cancelled' => 'Dibatalkan'];
    $currentFilter = $_GET['status'] ?? '';
    foreach ($allStatuses as $val => $label):
    ?>
    <a href="/kasir/orders<?= $val ? '?status='.$val : '' ?>"
       class="filter-tab <?= $currentFilter === $val ? 'active' : '' ?>">
        <?= $label ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="dash-card" data-aos="fade-up">
    <div class="dash-card-header">
        <h6 class="dash-card-title">Daftar Pesanan</h6>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge-count"><?= count($orders) ?> pesanan</span>
            <input type="text" id="tableSearch" class="form-control form-control-sm search-input-sm"
                   placeholder="Cari pesanan...">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table dash-table">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Bank</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Jadwal Kirim</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="8" class="text-center py-5 text-muted">
                    <i class="bi bi-inbox" style="font-size:2.5rem;opacity:0.3;display:block;margin-bottom:0.75rem;"></i>
                    Tidak ada pesanan
                </td></tr>
                <?php else: ?>
                <?php foreach ($orders as $order): ?>
                <tr class="searchable-row">
                    <td>
                        <div class="order-code-cell">
                            <strong><?= $order['order_code'] ?></strong>
                            <div class="order-date-small"><?= date('d M Y', strtotime($order['created_at'])) ?></div>
                        </div>
                    </td>
                    <td>
                        <div class="customer-cell">
                            <div class="customer-mini-avatar"><?= strtoupper(substr($order['customer_name'], 0, 1)) ?></div>
                            <div>
                                <div class="customer-name-small"><?= esc($order['customer_name']) ?></div>
                                <div class="customer-phone-small"><?= esc($order['phone'] ?? '') ?></div>
                            </div>
                        </div>
                    </td>
                    <td><strong>Rp <?= number_format($order['grand_total'], 0, ',', '.') ?></strong></td>
                    <td style="font-size:0.82rem;"><?= esc($order['payment_bank'] ?? '-') ?></td>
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
                    <td>
                        <div class="action-btns">
                            <a href="/kasir/orders/<?= $order['id'] ?>" class="btn-dash-icon btn-info-icon" title="Detail">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            <?php if ($order['payment_status'] === 'pending'): ?>
                            <button class="btn-dash-icon btn-success-icon" title="Konfirmasi Bayar"
                                    data-bs-toggle="modal" data-bs-target="#payModal<?= $order['id'] ?>">
                                <i class="bi bi-check2-circle"></i>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>

                <!-- Payment Confirm Modal -->
                <?php if ($order['payment_status'] === 'pending'): ?>
                <div class="modal fade" id="payModal<?= $order['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content modal-premium">
                            <div class="modal-header modal-header-premium">
                                <h5 class="modal-title">Konfirmasi Pembayaran</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="pay-confirm-summary mb-4">
                                    <div class="pcs-row"><span>Kode Pesanan</span><strong><?= $order['order_code'] ?></strong></div>
                                    <div class="pcs-row"><span>Customer</span><strong><?= esc($order['customer_name']) ?></strong></div>
                                    <div class="pcs-row"><span>Total</span><strong class="text-accent">Rp <?= number_format($order['grand_total'], 0, ',', '.') ?></strong></div>
                                    <div class="pcs-row"><span>Bank</span><strong><?= $order['payment_bank'] ?> - <?= $order['payment_account'] ?></strong></div>
                                </div>
                                <p class="text-muted" style="font-size:0.875rem;">Pilih aksi untuk pembayaran ini:</p>
                            </div>
                            <div class="modal-footer modal-footer-premium" style="gap:0.75rem;">
                                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                                <form action="/kasir/orders/confirm-payment/<?= $order['id'] ?>" method="POST" style="display:inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="btn-dash-icon btn-danger-icon px-3 h-auto py-2" style="width:auto;border-radius:10px;font-size:0.82rem;font-weight:700;padding:0.5rem 1rem!important;">
                                        <i class="bi bi-x-circle me-1"></i>Tolak
                                    </button>
                                </form>
                                <form action="/kasir/orders/confirm-payment/<?= $order['id'] ?>" method="POST" style="display:inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="confirm">
                                    <button type="submit" class="btn-modal-confirm">
                                        <i class="bi bi-check2-circle me-1"></i>Konfirmasi Bayar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
.pay-confirm-summary { background: #f8f6f2; border-radius: 12px; padding: 1rem; }
.pcs-row { display: flex; justify-content: space-between; align-items: center; padding: 0.4rem 0; border-bottom: 1px solid rgba(45,27,0,0.05); font-size: 0.875rem; }
.pcs-row:last-child { border-bottom: none; }
.pcs-row span { color: #9c8c7a; }
.text-accent { color: #c99846; }
</style>

<?= $this->endSection() ?>
