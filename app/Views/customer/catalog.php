<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="catalog-section section-spacing">
    <div class="container">
        <!-- Page Header -->
        <div class="catalog-header" data-aos="fade-up">
            <div>
                <h1 class="catalog-title">Katalog <span class="title-accent">Produk</span></h1>
                <p class="catalog-subtitle">Temukan produk makanan premium pilihan kami</p>
            </div>
            <!-- Search Bar -->
            <form action="<?= session()->get('user_role') === 'customers' ? '/customers/catalog' : '/catalog' ?>" method="GET" class="catalog-search">
                <div class="input-icon-wrap">
                    <i class="bi bi-search input-icon"></i>
                    <input type="text" name="q" class="form-control form-control-premium ps-5"
                           placeholder="Cari produk..." value="<?= esc($keyword ?? '') ?>">
                </div>
                <button type="submit" class="btn-search">Cari</button>
            </form>
        </div>

        <div class="row g-4">
            <!-- Sidebar Filter -->
            <div class="col-lg-3" data-aos="fade-right">
                <div class="filter-sidebar">
                    <h6 class="filter-title"><i class="bi bi-funnel me-2"></i>Filter Kategori</h6>
                    <ul class="category-filter-list">
                        <li>
                            <a href="<?= session()->get('user_role') === 'customer' ? '/customer/catalog' : '/catalog' ?>"
                               class="category-filter-item <?= empty($categoryId) ? 'active' : '' ?>">
                                <i class="bi bi-grid-3x3-gap me-2"></i>Semua Produk
                                <span class="filter-count"><?= array_sum(array_column($categories ?? [], 'product_count')) ?></span>
                            </a>
                        </li>
                        <?php foreach (($categories ?? []) as $cat): ?>
                        <li>
                            <a href="<?= session()->get('user_role') === 'customer' ? '/customer' : '' ?>/catalog?category=<?= $cat['id'] ?>"
                               class="category-filter-item <?= $categoryId == $cat['id'] ? 'active' : '' ?>">
                                <i class="bi <?= $cat['icon'] ?> me-2"></i><?= $cat['name'] ?>
                                <span class="filter-count"><?= $cat['product_count'] ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <?php if (!empty($keyword)): ?>
                <div class="search-result-info mb-3" data-aos="fade-up">
                    <i class="bi bi-search me-2"></i>
                    Hasil pencarian untuk "<strong><?= esc($keyword) ?></strong>": <?= count($products ?? []) ?> produk ditemukan
                    <a href="<?= session()->get('user_role') === 'customer' ? '/customer/catalog' : '/catalog' ?>" class="ms-2 text-accent">
                        <i class="bi bi-x-circle me-1"></i>Hapus Filter
                    </a>
                </div>
                <?php endif; ?>

                <?php if (empty($products)): ?>
                <div class="empty-state text-center py-5" data-aos="fade-up">
                    <div class="empty-state-icon"><i class="bi bi-box-seam"></i></div>
                    <h4>Tidak Ada Produk</h4>
                    <p class="text-muted">Produk yang Anda cari tidak ditemukan.</p>
                    <a href="<?= session()->get('user_role') === 'customer' ? '/customer/catalog' : '/catalog' ?>" class="btn-primary-custom">
                        Lihat Semua Produk
                    </a>
                </div>
                <?php else: ?>
                <div class="row g-4" id="productsGrid">
                    <?php foreach ($products as $i => $product): ?>
                    <div class="col-6 col-md-4 col-xl-4" data-aos="fade-up" data-aos-delay="<?= ($i % 6) * 60 ?>">
                        <?= view('components/product_card', ['product' => $product]) ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Add to cart buttons
document.querySelectorAll('.btn-add-cart[data-product-id]').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.productId;
        const name = this.dataset.productName;
        const originalHtml = this.innerHTML;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menambahkan...';
        this.disabled = true;

        fetch('/customer/cart/add', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded', 'X-Requested-With':'XMLHttpRequest'},
            body: `product_id=${id}&quantity=1&<?= csrf_token() ?>=<?= csrf_hash() ?>`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('cartCount').textContent = data.cart_count;
                showToast('success', name + ' ditambahkan ke keranjang!');
                this.innerHTML = '<i class="bi bi-check2 me-2"></i>Ditambahkan!';
                setTimeout(() => {
                    this.innerHTML = originalHtml;
                    this.disabled = false;
                }, 2000);
            } else {
                showToast('error', data.message || 'Gagal menambahkan produk.');
                this.innerHTML = originalHtml;
                this.disabled = false;
            }
        })
        .catch(() => {
            this.innerHTML = originalHtml;
            this.disabled = false;
        });
    });
});

function showToast(type, msg) {
    const toast = document.createElement('div');
    toast.className = `toast-premium toast-${type} show position-fixed`;
    toast.style.cssText = 'top:80px;right:20px;z-index:9999;min-width:280px;';
    toast.innerHTML = `<div class="toast-body"><i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-circle-fill'} me-2"></i>${msg}</div>`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}
</script>
<?= $this->endSection() ?>
