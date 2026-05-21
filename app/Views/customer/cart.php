<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="section-spacing">
    <div class="container">
        <div class="page-header-simple" data-aos="fade-up">
            <h1 class="page-title">Keranjang <span class="title-accent">Belanja</span></h1>
            <p class="page-subtitle"><?= $cartCount ?> item dalam keranjang Anda</p>
        </div>

        <?php if (empty($cartItems)): ?>
        <div class="empty-state text-center py-5" data-aos="zoom-in">
            <div class="empty-state-icon"><i class="bi bi-cart-x"></i></div>
            <h4>Keranjang Kosong</h4>
            <p class="text-muted">Tambahkan produk favorit Anda ke keranjang.</p>
            <a href="/customer/catalog" class="btn-primary-custom mt-3">
                <i class="bi bi-grid-3x3-gap me-2"></i>Mulai Belanja
            </a>
        </div>
        <?php else: ?>
        <div class="row g-4">
            <!-- Cart Items -->
            <div class="col-lg-8" data-aos="fade-right">
                <div class="cart-table-wrap">
                    <div class="cart-table-header">
                        <span>Produk</span>
                        <span>Harga</span>
                        <span>Qty</span>
                        <span>Subtotal</span>
                        <span></span>
                    </div>

                    <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item" id="cartItem-<?= $item['id'] ?>">
                        <!-- Product Info -->
                        <div class="cart-item-product">
                            <div class="cart-item-img">
                                <?php if ($item['image']): ?>
                                <img src="/assets/images/products/<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                                <?php else: ?>
                                <div class="cart-img-placeholder"><i class="bi bi-image"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="cart-item-info">
                                <a href="/customer/product/<?= $item['slug'] ?>" class="cart-item-name"><?= esc($item['name']) ?></a>
                                <?php if ($item['expired_date']): ?>
                                <div class="cart-item-exp text-muted small">
                                    <i class="bi bi-calendar-event me-1"></i>Exp: <?= date('d/m/Y', strtotime($item['expired_date'])) ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="cart-item-price">
                            Rp <?= number_format($item['price'], 0, ',', '.') ?>
                        </div>

                        <!-- Qty -->
                        <div class="cart-item-qty">
                            <div class="qty-control">
                                <button class="qty-btn" onclick="updateQty(<?= $item['id'] ?>, <?= $item['quantity'] - 1 ?>)">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <span class="qty-value" id="qty-<?= $item['id'] ?>"><?= $item['quantity'] ?></span>
                                <button class="qty-btn" onclick="updateQty(<?= $item['id'] ?>, <?= $item['quantity'] + 1 ?>)">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Subtotal -->
                        <div class="cart-item-subtotal" id="subtotal-<?= $item['id'] ?>">
                            Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>
                        </div>

                        <!-- Remove -->
                        <div class="cart-item-remove">
                            <button class="btn-remove-cart" onclick="removeItem(<?= $item['id'] ?>)" title="Hapus">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-3 d-flex justify-content-between">
                    <a href="/customer/catalog" class="btn-back-shop">
                        <i class="bi bi-arrow-left me-2"></i>Lanjut Belanja
                    </a>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-lg-4" data-aos="fade-left">
                <div class="order-summary-card sticky-top" style="top:90px;">
                    <h5 class="summary-title">Ringkasan Pesanan</h5>

                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="summaryTotal">Rp <?= number_format($cartTotal, 0, ',', '.') ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Ongkos Kirim</span>
                        <span>Rp 15.000</span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Total Bayar</span>
                        <span id="summaryGrand">Rp <?= number_format($cartTotal + 15000, 0, ',', '.') ?></span>
                    </div>

                    <a href="/customer/checkout" class="btn-checkout-now w-100 mt-3">
                        <i class="bi bi-shield-check me-2"></i>Lanjut ke Checkout
                    </a>

                    <div class="summary-secure mt-3">
                        <i class="bi bi-lock-fill me-2"></i>Transaksi Aman & Terenkripsi
                    </div>

                    <div class="payment-methods mt-3">
                        <div class="pm-title">Metode Pembayaran:</div>
                        <div class="pm-banks">
                            <span class="pm-bank">BCA</span>
                            <span class="pm-bank">Mandiri</span>
                            <span class="pm-bank">BRI</span>
                            <span class="pm-bank">BNI</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const csrfToken = '<?= csrf_token() ?>';
const csrfHash  = '<?= csrf_hash() ?>';
const itemPrices = {
    <?php foreach ($cartItems as $item): ?>
    '<?= $item['id'] ?>': <?= $item['price'] ?>,
    <?php endforeach; ?>
};

function updateQty(cartId, qty) {
    if (qty < 0) return;
    fetch('/customer/cart/update', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `cart_id=${cartId}&quantity=${qty}&${csrfToken}=${csrfHash}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            if (qty <= 0) {
                document.getElementById('cartItem-' + cartId)?.remove();
            } else {
                document.getElementById('qty-' + cartId).textContent = qty;
                const subtotal = itemPrices[cartId] * qty;
                document.getElementById('subtotal-' + cartId).textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            }
            const total = parseInt(data.cart_total);
            document.getElementById('summaryTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('summaryGrand').textContent = 'Rp ' + (total + 15000).toLocaleString('id-ID');
            document.getElementById('cartCount').textContent = data.cart_count;
        }
    });
}

function removeItem(cartId) {
    if (!confirm('Hapus produk dari keranjang?')) return;
    fetch('/customer/cart/remove', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `cart_id=${cartId}&${csrfToken}=${csrfHash}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('cartItem-' + cartId)?.remove();
            const total = parseInt(data.cart_total);
            document.getElementById('summaryTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('summaryGrand').textContent = 'Rp ' + (total + 15000).toLocaleString('id-ID');
            document.getElementById('cartCount').textContent = data.cart_count;
        }
    });
}
</script>
<?= $this->endSection() ?>
