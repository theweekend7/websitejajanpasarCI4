<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
    <div>
        <h4 class="page-dash-title mb-1">Daftar Pengiriman</h4>
        <p class="text-muted mb-0"><?= count($deliveries) ?> pengiriman</p>
    </div>
    <?php if ($pending > 0): ?>
    <div class="alert-badge-top">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= $pending ?> pengiriman menunggu konfirmasi
    </div>
    <?php endif; ?>
</div>

<!-- Filter Tabs -->
<div class="filter-tabs mb-4" data-aos="fade-up">
    <?php $statuses = ['' => 'Semua', 'pending' => 'Pending', 'processing' => 'Diproses', 'on_the_way' => 'Dalam Perjalanan', 'delivered' => 'Terkirim', 'failed' => 'Gagal']; ?>
    <?php foreach ($statuses as $val => $label): ?>
    <a href="/kasir/delivery<?= $val ? '?status=' . $val : '' ?>"
       class="filter-tab <?= ($status ?? '') === $val ? 'active' : '' ?>">
        <?= $label ?>
    </a>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <?php if (empty($delivery)): ?>
    <div class="col-12">
        <div class="empty-state text-center py-5">
            <div class="empty-state-icon"><i class="bi bi-truck"></i></div>
            <h5>Tidak Ada Pengiriman</h5>
            <p class="text-muted">Belum ada data pengiriman untuk filter ini.</p>
        </div>
    </div>
    <?php else: ?>
    <?php foreach ($delivery as $d):
    $statusBadge = [
        'pending'    => ['warning', 'clock', 'Pending'],
        'processing' => ['info', 'arrow-repeat', 'Diproses'],
        'on_the_way' => ['primary', 'truck', 'Dalam Perjalanan'],
        'delivered'  => ['success', 'check-circle-fill', 'Terkirim'],
        'failed'     => ['danger', 'x-circle-fill', 'Gagal'],
    ];
    $sb = $statusBadge[$d['status']] ?? ['secondary','question','Unknown'];
    ?>
    <div class="col-lg-6" data-aos="fade-up">
        <div class="delivery-card">
            <div class="delivery-card-header">
                <div>
                    <div class="delivery-order-code"><?= $d['order_code'] ?></div>
                    <div class="delivery-customer">
                        <i class="bi bi-person-fill me-1"></i><?= esc($d['customer_name']) ?>
                        <?php if ($d['customer_phone']): ?>
                        <a href="tel:<?= $d['customer_phone'] ?>" class="ms-2 text-accent">
                            <i class="bi bi-telephone-fill"></i>
                        </a>
                        <a href="https://wa.me/62<?= ltrim($d['customer_phone'], '0') ?>" target="_blank" class="ms-1 text-success">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <span class="badge bg-<?= $sb[0] ?>">
                    <i class="bi bi-<?= $sb[1] ?> me-1"></i><?= $sb[2] ?>
                </span>
            </div>

            <div class="delivery-card-body">
                <div class="delivery-info-row">
                    <i class="bi bi-geo-alt-fill text-accent"></i>
                    <span><?= esc($d['delivery_address']) ?></span>
                </div>
                <div class="delivery-info-row">
                    <i class="bi bi-calendar-event text-accent"></i>
                    <span>Jadwal: <?= $d['delivery_schedule'] ? date('d M Y, H:i', strtotime($d['delivery_schedule'])) : '-' ?></span>
                </div>
                <div class="delivery-info-row">
                    <i class="bi bi-cash-coin text-accent"></i>
                    <span>Total: <strong>Rp <?= number_format($d['grand_total'], 0, ',', '.') ?></strong></span>
                    <span class="ms-2 badge bg-<?= $d['payment_status'] === 'confirmed' ? 'success' : 'warning' ?>">
                        <?= $d['payment_status'] === 'confirmed' ? 'Lunas' : 'Belum Lunas' ?>
                    </span>
                </div>
                <?php if ($d['notes']): ?>
                <div class="delivery-notes">
                    <i class="bi bi-chat-left-text me-2"></i><?= esc($d['notes']) ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="delivery-card-footer">
                <!-- Update Status Modal Trigger -->
                <button class="btn-icon-action btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#updateModal"
                        data-id="<?= $d['id'] ?>"
                        data-status="<?= $d['status'] ?>"
                        data-notes="<?= esc($d['notes']) ?>">
                    <i class="bi bi-pencil me-1"></i>Update Status
                </button>

                <?php if ($d['status'] !== 'delivered' && $d['status'] !== 'failed'): ?>
                <form action="/kasir/delivery/confirm/<?= $d['id'] ?>" method="POST" style="display:inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="notes" value="Pengiriman selesai">
                    <button type="submit" class="btn-dash-primary btn-sm"
                            onclick="return confirm('Konfirmasi pengiriman selesai?')">
                        <i class="bi bi-check2-circle me-1"></i>Konfirmasi Terkirim
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Update Status Modal -->
<div class="modal fade modal-premium" id="updateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-truck me-2 text-accent"></i>Update Status Pengiriman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="updateDeliveryForm" method="POST">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="form-group-premium mb-3">
                        <label class="form-label-premium">Status</label>
                        <select name="status" class="form-select form-control-premium" id="modalStatus">
                            <option value="pending">Pending</option>
                            <option value="processing">Diproses</option>
                            <option value="on_the_way">Dalam Perjalanan</option>
                            <option value="delivered">Terkirim</option>
                            <option value="failed">Gagal</option>
                        </select>
                    </div>
                    <div class="form-group-premium mb-3">
                        <label class="form-label-premium">Nama Kurir</label>
                        <input type="text" name="courier_name" class="form-control form-control-premium" placeholder="Nama kurir/ekspedisi">
                    </div>
                    <div class="form-group-premium mb-3">
                        <label class="form-label-premium">Nomor Resi</label>
                        <input type="text" name="tracking_number" class="form-control form-control-premium" placeholder="Nomor tracking pengiriman">
                    </div>
                    <div class="form-group-premium">
                        <label class="form-label-premium">Catatan</label>
                        <textarea name="notes" class="form-control form-control-premium" id="modalNotes" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-dash-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-dash-primary"><i class="bi bi-check2 me-2"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('updateModal').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    const id  = btn.dataset.id;
    document.getElementById('modalStatus').value = btn.dataset.status;
    document.getElementById('modalNotes').value  = btn.dataset.notes;
    document.getElementById('updateDeliveryForm').action = `/kasir/deliveries/update/${id}`;
});
</script>
<?= $this->endSection() ?>
