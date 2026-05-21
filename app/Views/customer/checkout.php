<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="section-spacing">
    <div class="container">
        <div class="page-header-simple" data-aos="fade-up">
            <h1 class="page-title">Checkout <span class="title-accent">Pesanan</span></h1>
            <p class="page-subtitle">Lengkapi informasi pengiriman dan pembayaran</p>
        </div>

        <form action="/customer/checkout/place" method="POST" id="checkoutForm">
            <?= csrf_field() ?>
            <div class="row g-4">

                <!-- Left: Delivery + Payment -->
                <div class="col-lg-7" data-aos="fade-right">
                    <!-- Delivery Info -->
                    <div class="checkout-section-card mb-4">
                        <div class="checkout-section-header">
                            <div class="checkout-step-num">1</div>
                            <h5 class="mb-0">Informasi Pengiriman</h5>
                        </div>
                        <div class="p-4">
                            <div class="form-group-premium mb-3">
                                <label class="form-label-premium">Alamat Pengiriman <span class="text-danger">*</span></label>
                                <div class="input-icon-wrap">
                                    <i class="bi bi-geo-alt input-icon" style="top:14px"></i>
                                    <textarea name="delivery_address" class="form-control form-control-premium ps-5"
                                              rows="3" placeholder="Alamat lengkap pengiriman Anda" required><?= esc(session()->get('user_address') ?? '') ?></textarea>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group-premium">
                                        <label class="form-label-premium">Jadwal Pengiriman <span class="text-danger">*</span></label>
                                        <div class="input-icon-wrap">
                                            <i class="bi bi-calendar-event input-icon"></i>
                                            <input type="datetime-local" name="delivery_schedule"
                                                   class="form-control form-control-premium ps-5"
                                                   min="<?= date('Y-m-d\TH:i', strtotime('+1 day')) ?>"
                                                   required>
                                        </div>
                                        <small class="text-muted mt-1 d-block">Minimal pemesanan H+1</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group-premium">
                                        <label class="form-label-premium">Catatan Pengiriman</label>
                                        <div class="input-icon-wrap">
                                            <i class="bi bi-chat-left-text input-icon"></i>
                                            <input type="text" name="delivery_notes" class="form-control form-control-premium ps-5"
                                                   placeholder="Contoh: Titip di satpam">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="checkout-section-card">
                        <div class="checkout-section-header">
                            <div class="checkout-step-num">2</div>
                            <h5 class="mb-0">Metode Pembayaran</h5>
                        </div>
                        <div class="p-4">
                            <p class="text-muted small mb-3">Pilih rekening tujuan transfer:</p>
                            <div class="row g-3">
                                <?php foreach ($bankAccounts as $bank): ?>
                                <div class="col-md-6">
                                    <label class="bank-option-card">
                                        <input type="radio" name="bank_id" value="<?= $bank['id'] ?>" required class="bank-radio">
                                        <div class="bank-option-content">
                                            <div class="bank-name-badge bank-<?= strtolower($bank['bank_name']) ?>">
                                                <?= $bank['bank_name'] ?>
                                            </div>
                                            <div class="bank-account-num"><?= $bank['account_number'] ?></div>
                                            <div class="bank-account-holder"><?= esc($bank['account_name']) ?></div>
                                        </div>
                                        <div class="bank-check"><i class="bi bi-check-circle-fill"></i></div>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="payment-instruction mt-4">
                                <div class="pi-icon"><i class="bi bi-info-circle-fill"></i></div>
                                <div>
                                    <strong>Cara Pembayaran:</strong>
                                    <ol class="mb-0 mt-1 ps-3 small">
                                        <li>Pilih rekening tujuan transfer di atas</li>
                                        <li>Transfer sesuai total yang tertera</li>
                                        <li>Konfirmasi pembayaran via WhatsApp dengan mengirim foto bukti transfer</li>
                                        <li>Pesanan akan diproses setelah pembayaran dikonfirmasi</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Order Summary -->
                <div class="col-lg-5" data-aos="fade-left">
                    <div class="order-summary-card sticky-top" style="top:90px;">
                        <h5 class="summary-title">Ringkasan Pesanan</h5>

                        <div class="checkout-items-list">
                            <?php foreach ($cartItems as $item): ?>
                            <div class="checkout-item">
                                <div class="checkout-item-img">
                                    <?php if ($item['image']): ?>
                                    <img src="/assets/images/products/<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                                    <?php else: ?>
                                    <div class="cart-img-placeholder small"><i class="bi bi-image"></i></div>
                                    <?php endif; ?>
                                    <span class="checkout-item-qty"><?= $item['quantity'] ?></span>
                                </div>
                                <div class="checkout-item-info">
                                    <div class="checkout-item-name"><?= esc($item['name']) ?></div>
                                    <div class="checkout-item-price text-muted small">Rp <?= number_format($item['price'], 0, ',', '.') ?></div>
                                </div>
                                <div class="checkout-item-subtotal">
                                    Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="summary-row mt-3">
                            <span>Subtotal (<?= count($cartItems) ?> item)</span>
                            <span>Rp <?= number_format($cartTotal, 0, ',', '.') ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Ongkos Kirim</span>
                            <span>Rp <?= number_format($shippingCost, 0, ',', '.') ?></span>
                        </div>
                        <div class="summary-row summary-total">
                            <span>Total Bayar</span>
                            <span class="text-accent">Rp <?= number_format($cartTotal + $shippingCost, 0, ',', '.') ?></span>
                        </div>

                        <button type="submit" class="btn-checkout-now w-100 mt-3">
                            <i class="bi bi-bag-check-fill me-2"></i>Buat Pesanan
                        </button>

                        <a href="/customer/cart" class="btn-back-shop w-100 mt-2 text-center">
                            <i class="bi bi-arrow-left me-2"></i>Kembali ke Keranjang
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
// Highlight selected bank
document.querySelectorAll('.bank-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.bank-option-card').forEach(c => c.classList.remove('selected'));
        this.closest('.bank-option-card').classList.add('selected');
    });
});
</script>
<?= $this->endSection() ?>
