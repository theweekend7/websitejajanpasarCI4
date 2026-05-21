<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<?php $isEdit = isset($product); ?>

<div class="d-flex align-items-center gap-3 mb-4" data-aos="fade-up">
    <a href="/admin/products" class="btn-back-dash">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="page-dash-title mb-1"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' ?></h4>
        <p class="text-muted mb-0"><?= $isEdit ? 'Perbarui informasi produk' : 'Lengkapi form untuk menambahkan produk' ?></p>
    </div>
</div>

<?php if (session()->has('errors')): ?>
<div class="alert alert-danger alert-premium mb-4">
    <ul class="mb-0 ps-3">
        <?php foreach (session('errors') as $e): ?><li><?= $e ?></li><?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form action="<?= $isEdit ? '/admin/products/update/' . $product['id'] : '/admin/products/store' ?>"
      method="POST" enctype="multipart/form-data" id="productForm">
    <?= csrf_field() ?>
    <div class="row g-4">
        <!-- Main Info -->
        <div class="col-lg-8">
            <div class="dash-card p-4 mb-4" data-aos="fade-up">
                <h6 class="form-section-title mb-4"><i class="bi bi-info-circle me-2"></i>Informasi Produk</h6>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-premium"
                                   value="<?= esc($product['name'] ?? old('name')) ?>"
                                   placeholder="Nama produk yang jelas dan deskriptif" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Kategori</label>
                            <select name="category_id" class="form-select form-control-premium">
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"
                                    <?= ($product['category_id'] ?? old('category_id')) == $cat['id'] ? 'selected' : '' ?>>
                                    <?= $cat['name'] ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Harga <span class="text-danger">*</span></label>
                            <div class="input-icon-wrap">
                                <span class="input-icon-text">Rp</span>
                                <input type="number" name="price" class="form-control form-control-premium ps-12"
                                       value="<?= $product['price'] ?? old('price') ?>"
                                       placeholder="0" min="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control form-control-premium"
                                   value="<?= $product['stock'] ?? old('stock', 0) ?>"
                                   min="0" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Berat (gram)</label>
                            <input type="number" name="weight" class="form-control form-control-premium"
                                   value="<?= $product['weight'] ?? old('weight', 0) ?>"
                                   placeholder="0" min="0">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Tanggal Expired <span class="text-danger">*</span></label>
                            <input type="date" name="expired_date" class="form-control form-control-premium"
                                   value="<?= $product['expired_date'] ?? old('expired_date') ?>" required>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-group-premium">
                            <label class="form-label-premium">Deskripsi Produk</label>
                            <textarea name="description" class="form-control form-control-premium" rows="5"
                                      placeholder="Tulis deskripsi produk yang menarik..."><?= esc($product['description'] ?? old('description')) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar: Image + Settings -->
        <div class="col-lg-4">
            <!-- Image Upload -->
            <div class="dash-card p-4 mb-4" data-aos="fade-left">
                <h6 class="form-section-title mb-4"><i class="bi bi-image me-2"></i>Gambar Produk</h6>
                <div class="image-upload-area" id="imageUploadArea">
                    <?php if ($isEdit && $product['image']): ?>
                    <img id="imagePreview" src="/assets/images/products/<?= $product['image'] ?>" alt="" class="img-preview">
                    <?php else: ?>
                    <div id="uploadPlaceholder" class="upload-placeholder">
                        <i class="bi bi-cloud-upload"></i>
                        <div>Klik atau drag foto di sini</div>
                        <small>JPG, PNG, WEBP (max 2MB)</small>
                    </div>
                    <img id="imagePreview" src="" alt="" class="img-preview d-none">
                    <?php endif; ?>
                    <input type="file" name="image" id="imageInput" class="d-none" accept="image/*">
                </div>
                <button type="button" class="btn-upload-img w-100 mt-2" onclick="document.getElementById('imageInput').click()">
                    <i class="bi bi-upload me-2"></i><?= $isEdit && $product['image'] ? 'Ganti Gambar' : 'Pilih Gambar' ?>
                </button>
            </div>

            <!-- Settings -->
            <div class="dash-card p-4" data-aos="fade-left" data-aos-delay="100">
                <h6 class="form-section-title mb-4"><i class="bi bi-gear me-2"></i>Pengaturan</h6>
                <div class="form-check form-check-premium mb-3">
                    <input type="checkbox" name="is_featured" class="form-check-input" id="isFeatured"
                           value="1" <?= ($product['is_featured'] ?? 0) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="isFeatured">
                        <strong>Produk Unggulan</strong>
                        <div class="text-muted small">Tampilkan di halaman utama</div>
                    </label>
                </div>
                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn-dash-primary flex-grow-1">
                        <i class="bi bi-check2 me-2"></i><?= $isEdit ? 'Perbarui' : 'Simpan' ?>
                    </button>
                    <a href="/admin/products" class="btn-dash-secondary">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
// Image preview
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(ev) {
        const preview = document.getElementById('imagePreview');
        const placeholder = document.getElementById('uploadPlaceholder');
        preview.src = ev.target.result;
        preview.classList.remove('d-none');
        if (placeholder) placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);
});

// Drag & drop
const area = document.getElementById('imageUploadArea');
area.addEventListener('dragover', e => { e.preventDefault(); area.classList.add('drag-over'); });
area.addEventListener('dragleave', () => area.classList.remove('drag-over'));
area.addEventListener('drop', e => {
    e.preventDefault();
    area.classList.remove('drag-over');
    const dt = e.dataTransfer;
    if (dt.files[0]) {
        document.getElementById('imageInput').files = dt.files;
        document.getElementById('imageInput').dispatchEvent(new Event('change'));
    }
});
area.addEventListener('click', () => document.getElementById('imageInput').click());
</script>
<?= $this->endSection() ?>
