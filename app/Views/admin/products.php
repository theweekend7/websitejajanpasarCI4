<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
    <div>
        <h4 class="page-dash-title mb-1">Kelola Produk</h4>
        <p class="text-muted mb-0"><?= count($products) ?> total produk</p>
    </div>
    <a href="/admin/products/create" class="btn-dash-primary">
        <i class="bi bi-plus-lg me-2"></i>Tambah Produk
    </a>
</div>

<!-- Filter Bar -->
<div class="dash-card mb-4" data-aos="fade-up">
    <div class="p-3 d-flex flex-wrap gap-3 align-items-center">
        <input type="text" id="productSearch" class="form-control form-control-sm" style="max-width:260px" placeholder="Cari produk...">
        <select id="filterCategory" class="form-select form-select-sm" style="max-width:200px">
            <option value="">Semua Kategori</option>
            <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
            <?php endforeach; ?>
        </select>
        <select id="filterStatus" class="form-select form-select-sm" style="max-width:160px">
            <option value="">Semua Status</option>
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
        </select>
    </div>
</div>

<!-- Products Table -->
<div class="dash-card" data-aos="fade-up" data-aos-delay="100">
    <div class="table-responsive">
        <table class="table dash-table" id="productsTable">
            <thead>
                <tr>
                    <th width="60">Gambar</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Expired</th>
                    <th>Status</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <?php
                $isExpiringSoon = !empty($p['expired_date']) && strtotime($p['expired_date']) <= strtotime('+7 days') && strtotime($p['expired_date']) >= strtotime('today');
                $isExpired = !empty($p['expired_date']) && strtotime($p['expired_date']) < strtotime('today');
                ?>
                <tr data-category="<?= $p['category_id'] ?>" data-status="<?= $p['is_active'] ?>">
                    <td>
                        <?php if ($p['image']): ?>
                        <img src="/assets/images/products/<?= $p['image'] ?>" class="product-thumb" alt="">
                        <?php else: ?>
                        <div class="product-thumb-placeholder"><i class="bi bi-image text-muted"></i></div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="fw-500"><?= esc($p['name']) ?></div>
                        <?php if ($p['is_featured']): ?>
                        <span class="badge bg-warning text-dark small mt-1"><i class="bi bi-star-fill me-1"></i>Unggulan</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge bg-light text-dark"><?= $p['category_name'] ?? '-' ?></span></td>
                    <td class="fw-500">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                    <td>
                        <span class="<?= $p['stock'] == 0 ? 'text-danger fw-500' : ($p['stock'] <= 5 ? 'text-warning fw-500' : '') ?>">
                            <?= $p['stock'] ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($isExpired): ?>
                        <span class="badge bg-danger"><?= date('d/m/Y', strtotime($p['expired_date'])) ?> <i class="bi bi-x-circle ms-1"></i></span>
                        <?php elseif ($isExpiringSoon): ?>
                        <span class="badge bg-warning text-dark"><?= date('d/m/Y', strtotime($p['expired_date'])) ?> <i class="bi bi-clock ms-1"></i></span>
                        <?php else: ?>
                        <span class="text-muted small"><?= date('d/m/Y', strtotime($p['expired_date'])) ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="form-check form-switch">
                            <input type="checkbox" class="form-check-input toggle-product" 
                                   id="toggle<?= $p['id'] ?>"
                                   data-id="<?= $p['id'] ?>"
                                   <?= $p['is_active'] ? 'checked' : '' ?>>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="/admin/products/edit/<?= $p['id'] ?>" class="btn-icon-edit" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <button class="btn-icon-delete" title="Hapus"
                                    onclick="deleteProduct(<?= $p['id'] ?>, '<?= esc($p['name']) ?>')">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Delete Form -->
<form id="deleteProductForm" method="POST" style="display:none;">
    <?= csrf_field() ?>
</form>

<!-- Toggle Form -->
<form id="toggleProductForm" method="POST" style="display:none;">
    <?= csrf_field() ?>
</form>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
// Search filter
document.getElementById('productSearch').addEventListener('input', filterTable);
document.getElementById('filterCategory').addEventListener('change', filterTable);
document.getElementById('filterStatus').addEventListener('change', filterTable);

function filterTable() {
    const q  = document.getElementById('productSearch').value.toLowerCase();
    const cat = document.getElementById('filterCategory').value;
    const st  = document.getElementById('filterStatus').value;
    document.querySelectorAll('#productsTable tbody tr').forEach(row => {
        const text     = row.textContent.toLowerCase();
        const rowCat   = row.dataset.category;
        const rowSt    = row.dataset.status;
        const matchQ   = !q  || text.includes(q);
        const matchCat = !cat || rowCat == cat;
        const matchSt  = !st  || rowSt == st;
        row.style.display = matchQ && matchCat && matchSt ? '' : 'none';
    });
}

function deleteProduct(id, name) {
    if (!confirm(`Hapus produk "${name}"? Tindakan ini tidak dapat dibatalkan.`)) return;
    const form = document.getElementById('deleteProductForm');
    form.action = `/admin/products/delete/${id}`;
    form.submit();
}

// Toggle active status
document.querySelectorAll('.toggle-product').forEach(toggle => {
    toggle.addEventListener('change', function() {
        const id = this.dataset.id;
        const form = document.getElementById('toggleProductForm');
        form.action = `/admin/products/toggle/${id}`;
        form.submit();
    });
});
</script>
<?= $this->endSection() ?>
