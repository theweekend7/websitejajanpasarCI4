<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb" data-aos="fade-right">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="/">Beranda</a></li>
                <li class="breadcrumb-item active">Katalog Produk</li>
            </ol>
        </nav>
        <div class="row align-items-center" data-aos="fade-up">
            <div class="col-lg-6">
                <h1 class="page-hero-title">BuIS <span class="title-accent">JajanPasar</span></h1>
                <p class="page-hero-subtitle">Temukan jajanan pasar pilihan terbaik untuk di nikmati</p>
            </div>
            <div class="col-lg-6">
                <form action="/catalog" method="GET" class="catalog-search-form">
                    <div class="search-input-wrap">
                        <i class="bi bi-search search-icon-input"></i>
                        <input type="text" name="q" class="form-control catalog-search-input"
                               placeholder="Cari produk, kategori..." value="<?= esc($keyword ?? '') ?>">
                        <button type="submit" class="btn-search-go">Cari</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section-spacing">
    <div class="container">
        <div class="row g-4">
            <!-- Sidebar Filter -->
            <div class="col-lg-3">
                <div class="filter-sidebar sticky-filter" data-aos="fade-right">
                    <div class="filter-header">
                        <h6 class="filter-title"><i class="bi bi-funnel me-2"></i>Filter Kategori</h6>
                    </div>
                    <div class="filter-list">
                        <a href="/catalog" class="filter-item <?= !isset($categoryId) || !$categoryId ? 'active' : '' ?>">
                            <i class="bi bi-grid-fill me-2"></i>Semua Produk
                            <span class="filter-count ms-auto"><?= array_sum(array_column($categories ?? [], 'product_count')) ?></span>
                        </a>
                        <?php foreach ($categories ?? [] as $cat): ?>
                        <a href="/catalog?category=<?= $cat['id'] ?>" class="filter-item <?= ($categoryId ?? '') == $cat['id'] ? 'active' : '' ?>">
                            <i class="bi <?= $cat['icon'] ?> me-2"></i><?= $cat['name'] ?>
                            <span class="filter-count ms-auto"><?= $cat['product_count'] ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <!-- Toolbar -->
                <div class="catalog-toolbar d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
                    <div class="catalog-result-info">
                        <span class="result-count"><?= count($products ?? []) ?></span> produk ditemukan
                        <?php if ($keyword ?? ''): ?>
                        <span class="ms-2">untuk "<strong><?= esc($keyword) ?></strong>"</span>
                        <a href="/catalog" class="ms-2 text-muted small"><i class="bi bi-x-circle"></i> Hapus filter</a>
                        <?php endif; ?>
                    </div>
                    <div class="catalog-view-toggle">
                        <button class="view-btn active" data-view="grid" title="Grid"><i class="bi bi-grid-3x3-gap"></i></button>
                        <button class="view-btn" data-view="list" title="List"><i class="bi bi-list-ul"></i></button>
                    </div>
                </div>

                <?php if (empty($products)): ?>
                <div class="empty-state text-center py-5" data-aos="fade-up">
                    <div class="empty-state-icon"><i class="bi bi-search"></i></div>
                    <h4 class="mt-3">Produk Tidak Ditemukan</h4>
                    <p class="text-muted">Coba kata kunci lain atau lihat semua kategori.</p>
                    <a href="/catalog" class="btn-primary-custom">Lihat Semua Produk</a>
                </div>
                <?php else: ?>
                <div class="row g-4 product-grid" id="productGrid">
                    <?php foreach ($products as $i => $p): ?>
                    <div class="col-6 col-md-4 product-grid-item"
                         data-name="<?= esc(strtolower($p['name'])) ?>"
                         data-category="<?= esc(strtolower($p['category_name'] ?? '')) ?>"
                         data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 80 ?>">
                        <?= view('components/product_card', ['product' => $p, 'linkBase' => '/product']) ?>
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
// View toggle grid/list
document.querySelectorAll('.view-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const grid = document.getElementById('productGrid');
        if (this.dataset.view === 'list') {
            grid.classList.add('product-list-view');
            grid.querySelectorAll('.product-grid-item').forEach(el => {
                el.className = 'col-12 product-grid-item';
            });
        } else {
            grid.classList.remove('product-list-view');
            grid.querySelectorAll('.product-grid-item').forEach(el => {
                el.className = 'col-6 col-md-4 product-grid-item';
            });
        }
    });
});
</script>
<?= $this->endSection() ?>
