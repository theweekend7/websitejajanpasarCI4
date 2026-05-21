<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>

<div class="dash-page-header" data-aos="fade-down">
    <div>
        <h1 class="dash-page-title">Rekening Bank</h1>
        <p class="dash-page-subtitle">Kelola rekening bank untuk pembayaran customer</p>
    </div>
    <button class="btn-dash-primary" data-bs-toggle="modal" data-bs-target="#addBankModal">
        <i class="bi bi-plus-lg me-2"></i>Tambah Rekening
    </button>
</div>

<div class="row g-4">
    <div class="col-lg-8" data-aos="fade-up">
        <div class="dash-card">
            <div class="dash-card-header">
                <h6 class="dash-card-title">Daftar Rekening Aktif</h6>
                <span class="badge-count"><?= count($accounts) ?> rekening</span>
            </div>
            <div class="row g-3 p-4">
                <?php foreach ($accounts as $acc): ?>
                <div class="col-md-6">
                    <div class="bank-display-card">
                        <div class="bank-display-header">
                            <div class="bank-display-logo">
                                <span class="bank-logo-text"><?= strtoupper(substr($acc['bank_name'], 0, 3)) ?></span>
                            </div>
                            <div>
                                <div class="bank-display-name"><?= esc($acc['bank_name']) ?></div>
                                <div class="bank-display-holder"><?= esc($acc['account_name']) ?></div>
                            </div>
                        </div>
                        <div class="bank-display-number">
                            <?= esc($acc['account_number']) ?>
                        </div>
                        <div class="bank-display-footer">
                            <button class="btn-copy-account" data-copy="<?= $acc['account_number'] ?>"
                                    onclick="copyText('<?= $acc['account_number'] ?>', this)">
                                <i class="bi bi-copy me-1"></i>Salin Nomor
                            </button>
                            <form action="/admin/bank-accounts/delete/<?= $acc['id'] ?>" method="POST"
                                  onsubmit="return confirm('Hapus rekening ini?')" style="display:inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-bank-delete">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (empty($accounts)): ?>
                <div class="col-12 text-center py-5 text-muted">
                    <i class="bi bi-bank" style="font-size:3rem;opacity:0.3;"></i>
                    <p class="mt-2">Belum ada rekening bank</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <!-- Add Bank Form -->
        <div class="dash-card">
            <div class="dash-card-header">
                <h6 class="dash-card-title"><i class="bi bi-plus-circle me-2"></i>Tambah Rekening</h6>
            </div>
            <div class="p-4">
                <form action="/admin/bank-accounts/store" method="POST">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label-premium">Nama Bank</label>
                        <select name="bank_name" class="form-select form-control-premium" required>
                            <option value="">-- Pilih Bank --</option>
                            <option value="BCA">Bank Central Asia (BCA)</option>
                            <option value="Mandiri">Bank Mandiri</option>
                            <option value="BRI">Bank Rakyat Indonesia (BRI)</option>
                            <option value="BNI">Bank Negara Indonesia (BNI)</option>
                            <option value="BSI">Bank Syariah Indonesia (BSI)</option>
                            <option value="CIMB">CIMB Niaga</option>
                            <option value="Permata">PermataBank</option>
                            <option value="Danamon">Bank Danamon</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-premium">Nomor Rekening</label>
                        <input type="text" name="account_number" class="form-control form-control-premium"
                               placeholder="0000000000" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label-premium">Nama Pemilik Rekening</label>
                        <input type="text" name="account_name" class="form-control form-control-premium"
                               placeholder="Nama sesuai rekening" required>
                    </div>
                    <button type="submit" class="btn-dash-primary w-100">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Rekening
                    </button>
                </form>
            </div>
        </div>

        <!-- Info Card -->
        <div class="dash-info-card mt-4">
            <i class="bi bi-info-circle-fill dash-info-icon"></i>
            <div>
                <strong>Informasi</strong>
                <p class="mb-0 mt-1" style="font-size:0.82rem;">
                    Rekening yang aktif akan ditampilkan kepada customer saat proses checkout sebagai pilihan pembayaran.
                </p>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
function copyText(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin!';
        setTimeout(() => btn.innerHTML = orig, 2000);
    });
}
</script>
<?= $this->endSection() ?>
