<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
    <div>
        <h4 class="page-dash-title mb-1">Data Customer</h4>
        <p class="text-muted mb-0"><?= count($customers) ?> customer terdaftar</p>
    </div>
</div>

<div class="dash-card mb-3" data-aos="fade-up">
    <div class="p-3">
        <input type="text" id="customerSearch" class="form-control form-control-sm" style="max-width:300px" placeholder="Cari nama, email, atau no. HP...">
    </div>
</div>

<div class="dash-card" data-aos="fade-up" data-aos-delay="80">
    <div class="table-responsive">
        <table class="table dash-table" id="customersTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Terdaftar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $i => $c): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="table-avatar"><?= strtoupper(substr($c['name'], 0, 1)) ?></div>
                            <div>
                                <div class="fw-500"><?= esc($c['name']) ?></div>
                                <small class="text-muted">#<?= $c['id'] ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?= esc($c['email']) ?></td>
                    <td><?= esc($c['phone'] ?? '-') ?></td>
                    <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                    <td>
                        <span class="badge <?= $c['is_active'] ? 'bg-success' : 'bg-danger' ?>">
                            <?= $c['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="/admin/customers/<?= $c['id'] ?>" class="btn-icon-edit" title="Lihat Detail">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            <form action="/admin/customers/toggle/<?= $c['id'] ?>" method="POST" style="display:inline;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-icon-<?= $c['is_active'] ? 'warn' : 'success' ?>"
                                        title="<?= $c['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                    <i class="bi bi-<?= $c['is_active'] ? 'lock-fill' : 'unlock-fill' ?>"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.getElementById('customerSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#customersTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});
</script>
<?= $this->endSection() ?>
