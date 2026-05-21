<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="dash-page-header" data-aos="fade-down">
    <div>
        <h1 class="dash-page-title">Kelola Pesanan</h1>
        <p class="dash-page-subtitle">Pantau semua pesanan yang masuk</p>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <?php
    $statusMap = ['pending'=>'warning','processing'=>'info','shipped'=>'primary','delivered'=>'success','cancelled'=>'secondary'];
    foreach ($statusMap as $s => $c):
        $cnt = 0;
        foreach ($orders as $o) if ($o['status'] === $s) $cnt++;
    ?>
    <div class="col-6 col-md-2" data-aos="fade-up">
        <div class="mini-stat-card mini-<?= $c ?>">
            <div class="mini-stat-num"><?= $cnt ?></div>
            <div class="mini-stat-label"><?= ucfirst($s) ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="dash-card" data-aos="fade-up">
    <div class="dash-card-header">
        <h6 class="dash-card-title">Semua Pesanan</h6>
        <div class="d-flex gap-2">
            <input type="text" id="tableSearch" class="form-control form-control-sm search-input-sm"
                   placeholder="Cari pesanan...">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table dash-table">
            <thead>
                <tr>
                    <th class="sortable-th">Kode Pesanan</th>
                    <th class="sortable-th">Customer</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Jadwal Kirim</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada pesanan</td></tr>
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
                                <div class="customer-phone-small"><?= esc($order['phone'] ?? '-') ?></div>
                            </div>
                        </div>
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
                    <td>
                        <?= $order['delivery_schedule'] ? date('d M Y', strtotime($order['delivery_schedule'])) : '-' ?>
                    </td>
                    <td>
                        <div class="action-btns">
                            <button class="btn-dash-icon btn-info-icon" data-bs-toggle="modal"
                                    data-bs-target="#updateModal<?= $order['id'] ?>" title="Update Status">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                <!-- Update Modal -->
                <div class="modal fade" id="updateModal<?= $order['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content modal-premium">
                            <div class="modal-header modal-header-premium">
                                <h5 class="modal-title">Update Status - <?= $order['order_code'] ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="/admin/orders/update-status/<?= $order['id'] ?>" method="POST">
                                <?= csrf_field() ?>
                                <div class="modal-body">
                                    <div class="order-modal-info mb-3">
                                        <div><strong>Customer:</strong> <?= esc($order['customer_name']) ?></div>
                                        <div><strong>Total:</strong> Rp <?= number_format($order['grand_total'], 0, ',', '.') ?></div>
                                        <div><strong>Pembayaran:</strong>
                                            <span class="badge auto-status-badge" data-status="<?= $order['payment_status'] ?>">
                                                <?= ucfirst($order['payment_status']) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <label class="form-label-premium">Status Pesanan</label>
                                    <select name="status" class="form-select form-control-premium">
                                        <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                                        <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>>
                                            <?= ucfirst($s) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="modal-footer modal-footer-premium">
                                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn-modal-confirm">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
