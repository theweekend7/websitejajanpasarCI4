<?php
$isExpiringSoon = !empty($product['expired_date']) && strtotime($product['expired_date']) <= strtotime('+7 days');
$isExpired      = !empty($product['expired_date']) && strtotime($product['expired_date']) < strtotime('today');
$isLoggedIn     = session()->get('logged_in');
$isCustomer     = session()->get('user_role') === 'customer';
?>
<div class="product-card h-100">
    <?php if ($product['is_featured']): ?>
    <div class="product-badge badge-featured"><i class="bi bi-star-fill me-1"></i>Unggulan</div>
    <?php endif; ?>
    <?php if ($isExpiringSoon && !$isExpired): ?>
    <div class="product-badge badge-expiring"><i class="bi bi-clock me-1"></i>Segera Expired</div>
    <?php elseif ($isExpired): ?>
    <div class="product-badge badge-expired"><i class="bi bi-x-circle me-1"></i>Expired</div>
    <?php endif; ?>

    <a href="<?= $isCustomer ? '/customer/product/' : '/product/' ?><?= $product['slug'] ?>" class="product-img-link">
        <div class="product-img-wrap">
            <?php if (!empty($product['image'])): ?>
            <img src="/assets/images/products/<?= esc($product['image']) ?>" alt="<?= esc($product['name']) ?>" class="product-img" loading="lazy">
            <?php else: ?>
            <div class="product-img-placeholder">
                <i class="bi bi-image text-muted" style="font-size:2.5rem;"></i>
            </div>
            <?php endif; ?>
            <div class="product-img-overlay">
                <i class="bi bi-eye-fill"></i>
            </div>
        </div>
    </a>

    <div class="product-body">
        <?php if (!empty($product['category_name'])): ?>
        <div class="product-category"><?= esc($product['category_name']) ?></div>
        <?php endif; ?>
        <h5 class="product-name">
            <a href="<?= $isCustomer ? '/customer/product/' : '/product/' ?><?= $product['slug'] ?>">
                <?= esc($product['name']) ?>
            </a>
        </h5>
        <div class="product-price">Rp <?= number_format($product['price'], 0, ',', '.') ?></div>

        <div class="product-meta">
            <?php if (!empty($product['expired_date'])): ?>
            <span class="meta-item <?= $isExpiringSoon ? 'text-warning' : '' ?>">
                <i class="bi bi-calendar-event me-1"></i>
                Exp: <?= date('d/m/Y', strtotime($product['expired_date'])) ?>
            </span>
            <?php endif; ?>
            <?php if (isset($product['stock'])): ?>
            <span class="meta-item <?= $product['stock'] == 0 ? 'text-danger' : '' ?>">
                <i class="bi bi-boxes me-1"></i>
                <?= $product['stock'] > 0 ? 'Stok: ' . $product['stock'] : 'Habis' ?>
            </span>
            <?php endif; ?>
        </div>

        <?php if ($isCustomer && !$isExpired && ($product['stock'] ?? 1) > 0): ?>
        <button class="btn-add-cart w-100 mt-2"
                data-product-id="<?= $product['id'] ?>"
                data-product-name="<?= esc($product['name']) ?>">
            <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
        </button>
        <?php elseif (!$isLoggedIn): ?>
        <a href="/login" class="btn-add-cart btn-add-cart-outline w-100 mt-2">
            <i class="bi bi-box-arrow-in-right me-2"></i>Login untuk Beli
        </a>
        <?php elseif ($isExpired || ($product['stock'] ?? 1) == 0): ?>
        <button class="btn-add-cart btn-add-cart-disabled w-100 mt-2" disabled>
            <i class="bi bi-x-circle me-2"></i><?= $isExpired ? 'Produk Expired' : 'Stok Habis' ?>
        </button>
        <?php endif; ?>
    </div>
</div>
