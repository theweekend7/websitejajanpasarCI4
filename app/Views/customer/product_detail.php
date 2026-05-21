<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$isExpired  = strtotime($product['expired_date']) < time();
$expireSoon = !$isExpired && strtotime($product['expired_date']) < strtotime('+7 days');
$daysToExp  = ceil((strtotime($product['expired_date']) - time()) / 86400);
?>

<section class="page-hero pb-0">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="/customer/catalog">Katalog</a></li>
                <li class="breadcrumb-item active"><?= esc($product['name']) ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section-spacing pt-4">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="product-detail-image-wrap">
                    <?php if ($isExpired): ?>
                    <div class="expired-overlay"><i class="bi bi-exclamation-triangle-fill me-2"></i>Kedaluwarsa</div>
                    <?php elseif ($expireSoon): ?>
                    <div class="expire-badge-overlay"><i class="bi bi-clock me-1"></i><?= $daysToExp ?> hari lagi</div>
                    <?php endif; ?>
                    <div class="product-main-img">
                        <?php if ($product['image']): ?>
                        <img src="/assets/images/products/<?= $product['image'] ?>" alt="<?= esc($product['name']) ?>" id="mainProductImg">
                        <?php else: ?>
                        <div class="product-img-placeholder-lg"><i class="bi bi-image"></i></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="product-detail-info">
                    <?php if ($product['category_name'] ?? ''): ?>
                    <div class="product-category-tag mb-2"><i class="bi bi-tag me-1"></i><?= $product['category_name'] ?></div>
                    <?php endif; ?>

                    <h1 class="product-detail-title"><?= esc($product['name']) ?></h1>

                    <div class="product-detail-price-row">
                        <span class="product-detail-price">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                        <?php if ($product['stock'] > 0 && !$isExpired): ?>
                        <span class="stock-badge-available"><i class="bi bi-check-circle me-1"></i>Stok: <?= $product['stock'] ?></span>
                        <?php else: ?>
                        <span class="stock-badge-empty"><i class="bi bi-x-circle me-1"></i>Habis</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-meta-row">
                        <div class="product-meta-item">
                            <i class="bi bi-calendar3"></i>
                            <span>Exp: <strong class="<?= $isExpired ? 'text-danger' : ($expireSoon ? 'text-warning' : '') ?>">
                                <?= date('d M Y', strtotime($product['expired_date'])) ?>
                            </strong></span>
                        </div>
                        <?php if ($product['weight']): ?>
                        <div class="product-meta-item">
                            <i class="bi bi-box-seam"></i>
                            <span>Berat: <strong><?= $product['weight'] ?>g</strong></span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($product['description']): ?>
                    <div class="product-detail-desc">
                        <h6>Deskripsi Produk</h6>
                        <p><?= nl2br(esc($product['description'])) ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if ($product['stock'] > 0 && !$isExpired): ?>
                    <div class="product-detail-actions">
                        <div class="qty-control me-3">
                            <button class="qty-btn qty-minus" type="button">−</button>
                            <input type="number" class="qty-input" id="productQty" value="1" min="1" max="<?= $product['stock'] ?>">
                            <button class="qty-btn qty-plus" type="button">+</button>
                        </div>
                        <button class="btn-add-cart-lg" id="addCartBtn" onclick="addToCartWithQty()">
                            <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                        </button>
                    </div>
                    <a href="/customer/cart" class="btn-view-cart-link mt-3">
                        <i class="bi bi-cart3 me-2"></i>Lihat Keranjang
                        <?php if (($cartCount ?? 0) > 0): ?>
                        <span class="cart-inline-count"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                    <?php else: ?>
                    <div class="alert alert-warning mt-3" style="border-radius:12px;">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?= $isExpired ? 'Produk ini sudah kedaluwarsa.' : 'Stok habis.' ?>
                    </div>
                    <?php endif; ?>

                    <div class="product-guarantees mt-3">
                        <div class="guarantee-item"><i class="bi bi-shield-check"></i><span>Kualitas dan Rasa bikin nagih</span></div>
                        <div class="guarantee-item"><i class="bi bi-truck"></i><span>Atur Pengiriman</span></div>
                        <div class="guarantee-item"><i class="bi bi-whatsapp"></i><span>Konfirmasi via WA</span></div>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($related)): ?>
        <div class="mt-5 pt-4" data-aos="fade-up">
            <h4 class="section-title mb-4">Produk <span class="title-accent">Terkait</span></h4>
            <div class="row g-4">
                <?php foreach (array_slice($related, 0, 4) as $i => $r):
                    if ($r['id'] == $product['id']) continue; ?>
                <div class="col-6 col-md-3">
                    <?= view('components/product_card', ['product' => $r, 'linkBase' => '/customer/product']) ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    updateCartBadge(<?= $cartCount ?? 0 ?>);
});
function addToCartWithQty() {
    const qty = parseInt(document.getElementById('productQty')?.value || 1);
    const btn = document.getElementById('addCartBtn');
    const orig = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menambah...';
    btn.disabled = true;
    fetch('/customer/cart/add', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},
        body: `product_id=<?= $product['id'] ?>&quantity=${qty}&<?= csrf_token() ?>=<?= csrf_hash() ?>`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            showToast(data.message, 'success');
            btn.innerHTML = '<i class="bi bi-check2 me-2"></i>Ditambahkan!';
            setTimeout(() => { btn.innerHTML = orig; btn.disabled = false; }, 2000);
        } else {
            showToast(data.message, 'error');
            btn.innerHTML = orig; btn.disabled = false;
        }
    });
}
</script>
<?= $this->endSection() ?>