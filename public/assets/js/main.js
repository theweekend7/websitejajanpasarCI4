/* ============================================================
   FoodCatalog - Main JS
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  // ── AOS Init ────────────────────────────────────────────
  if (typeof AOS !== 'undefined') {
    AOS.init({ duration: 700, once: true, offset: 60 });
  }

  // ── Navbar Scroll Effect ────────────────────────────────
  const nav = document.getElementById('mainNav');
  if (nav) {
    const onScroll = () => {
      nav.classList.toggle('scrolled', window.scrollY > 30);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  // ── Auto-dismiss Toasts ─────────────────────────────────
  document.querySelectorAll('.toast.show').forEach(el => {
    setTimeout(() => {
      const bs = bootstrap.Toast.getOrCreateInstance(el);
      bs.hide();
    }, 4500);
  });

  // ── Toggle Password Visibility ──────────────────────────
  document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', function () {
      const id    = this.dataset.target;
      const input = document.getElementById(id);
      const icon  = this.querySelector('i');
      if (!input) return;
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
      }
    });
  });

  // ── Cart: Add to Cart (AJAX) ────────────────────────────
  document.querySelectorAll('.btn-add-cart').forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const productId = this.dataset.productId;
      const quantity  = parseInt(this.dataset.quantity || 1);
      addToCart(productId, quantity, this);
    });
  });

  // ── Cart Quantity Controls ──────────────────────────────
  document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const input = this.closest('.qty-control').querySelector('.qty-input');
      if (!input) return;
      let val = parseInt(input.value) || 1;
      const min = parseInt(input.min) || 1;
      const max = parseInt(input.max) || 999;
      if (this.classList.contains('qty-minus')) val = Math.max(min, val - 1);
      if (this.classList.contains('qty-plus'))  val = Math.min(max, val + 1);
      input.value = val;
      input.dispatchEvent(new Event('change'));
    });
  });

  // ── Bank Option Selection ────────────────────────────────
  document.querySelectorAll('.bank-option-card').forEach(card => {
    card.addEventListener('click', function () {
      document.querySelectorAll('.bank-option-card').forEach(c => c.classList.remove('selected'));
      this.classList.add('selected');
      const radio = this.querySelector('input[type="radio"]');
      if (radio) radio.checked = true;
      updatePaymentDisplay(this);
    });
  });

  // ── Product Image Gallery ────────────────────────────────
  document.querySelectorAll('.product-thumb').forEach(thumb => {
    thumb.addEventListener('click', function () {
      const main = document.getElementById('mainProductImg');
      if (main) {
        main.src = this.dataset.full || this.src;
        document.querySelectorAll('.product-thumb').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
      }
    });
  });

  // ── Scroll Reveal for Elements ──────────────────────────
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.reveal-on-scroll').forEach(el => observer.observe(el));

  // ── Smooth Number Counter Animation ─────────────────────
  document.querySelectorAll('.count-up').forEach(el => {
    const target = parseInt(el.dataset.target || el.textContent);
    const duration = 1500;
    const step = target / (duration / 16);
    let current = 0;
    const timer = setInterval(() => {
      current += step;
      if (current >= target) { current = target; clearInterval(timer); }
      el.textContent = Math.floor(current).toLocaleString('id-ID');
    }, 16);
  });

  // ── Alert Auto Dismiss ───────────────────────────────────
  setTimeout(() => {
    document.querySelectorAll('.alert-auto-dismiss').forEach(el => {
      const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
      if (bsAlert) bsAlert.close();
    });
  }, 5000);

  // ── Catalog Filter / Search ──────────────────────────────
  const searchInput = document.getElementById('catalogSearch');
  if (searchInput) {
    searchInput.addEventListener('input', debounce(function () {
      filterProducts(this.value.toLowerCase());
    }, 300));
  }

  // ── Category Filter Tabs ─────────────────────────────────
  document.querySelectorAll('.cat-filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.cat-filter-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
    });
  });

  // ── Copy to Clipboard ────────────────────────────────────
  document.querySelectorAll('.btn-copy').forEach(btn => {
    btn.addEventListener('click', function () {
      const text = this.dataset.copy;
      if (!text) return;
      navigator.clipboard.writeText(text).then(() => {
        const orig = this.innerHTML;
        this.innerHTML = '<i class="bi bi-check2"></i> Disalin!';
        setTimeout(() => { this.innerHTML = orig; }, 2000);
      });
    });
  });

  // ── Delivery Schedule Min Date ───────────────────────────
  const scheduleInput = document.querySelector('input[name="delivery_schedule"]');
  if (scheduleInput) {
    const now = new Date();
    now.setDate(now.getDate() + 1);
    const y  = now.getFullYear();
    const mo = String(now.getMonth() + 1).padStart(2, '0');
    const d  = String(now.getDate()).padStart(2, '0');
    scheduleInput.min = `${y}-${mo}-${d}T08:00`;
  }

  // ── Table Search Filter ───────────────────────────────────
  const tableSearch = document.getElementById('tableSearch');
  if (tableSearch) {
    tableSearch.addEventListener('input', function () {
      const q = this.value.toLowerCase();
      document.querySelectorAll('.searchable-row').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  }

  // ── Confirm Delete Buttons ────────────────────────────────
  document.querySelectorAll('.btn-confirm-delete').forEach(btn => {
    btn.addEventListener('click', function (e) {
      const msg = this.dataset.confirm || 'Yakin ingin menghapus data ini?';
      if (!confirm(msg)) e.preventDefault();
    });
  });

});

/* ── Helper Functions ────────────────────────────────────── */

function addToCart(productId, quantity, btn) {
  const originalHTML = btn ? btn.innerHTML : '';
  if (btn) {
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menambah...';
    btn.disabled = true;
  }

  fetch('/customer/cart/add', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
    body: `product_id=${productId}&quantity=${quantity}&${getCSRFParam()}`
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      updateCartBadge(data.cart_count);
      showToast(data.message || 'Produk ditambahkan!', 'success');
      if (btn) {
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i> Ditambahkan!';
        setTimeout(() => { btn.innerHTML = originalHTML; btn.disabled = false; }, 1800);
      }
    } else {
      showToast(data.message || 'Gagal menambahkan produk.', 'error');
      if (btn) { btn.innerHTML = originalHTML; btn.disabled = false; }
    }
  })
  .catch(() => {
    showToast('Terjadi kesalahan. Silakan coba lagi.', 'error');
    if (btn) { btn.innerHTML = originalHTML; btn.disabled = false; }
  });
}

function updateCartBadge(count) {
  const badges = document.querySelectorAll('#cartCount, .cart-badge');
  badges.forEach(b => {
    b.textContent = count;
    b.style.display = count > 0 ? 'flex' : 'none';
    b.classList.add('cart-badge-pop');
    setTimeout(() => b.classList.remove('cart-badge-pop'), 400);
  });
}

function updatePaymentDisplay(card) {
  const bankName = card.querySelector('.bank-name-text')?.textContent || '';
  const bankNum  = card.querySelector('.bank-account-num')?.textContent || '';
  const selected = document.getElementById('selectedBankInfo');
  if (selected) {
    selected.innerHTML = `<strong>${bankName}</strong>: ${bankNum}`;
  }
}

function showToast(message, type = 'success') {
  const existing = document.querySelector('.toast-dynamic');
  if (existing) existing.remove();

  const color = type === 'success' ? '#2ecc71' : '#e74c3c';
  const icon  = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-circle-fill';

  const el = document.createElement('div');
  el.className = 'toast toast-premium show toast-dynamic position-fixed';
  el.style.cssText = `top: 1.5rem; right: 1.5rem; z-index: 9999; border-left: 3px solid ${color}`;
  el.innerHTML = `<div class="toast-body d-flex align-items-center gap-2">
    <i class="bi ${icon}" style="color:${color}"></i>
    <span>${message}</span>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="toast"></button>
  </div>`;
  document.body.appendChild(el);
  setTimeout(() => el.remove(), 4000);
}

function getCSRFParam() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  const name  = document.querySelector('meta[name="csrf-name"]');
  if (meta && name) return `${name.content}=${meta.content}`;
  const input = document.querySelector('input[name^="csrf_"]');
  if (input) return `${input.name}=${input.value}`;
  return '';
}

function filterProducts(query) {
  document.querySelectorAll('.product-grid-item').forEach(item => {
    const name = (item.dataset.name || '').toLowerCase();
    const cat  = (item.dataset.category || '').toLowerCase();
    item.style.display = (!query || name.includes(query) || cat.includes(query)) ? '' : 'none';
  });
}

function debounce(fn, delay) {
  let timer;
  return function (...args) {
    clearTimeout(timer);
    timer = setTimeout(() => fn.apply(this, args), delay);
  };
}

function formatRupiah(number) {
  return 'Rp ' + parseInt(number).toLocaleString('id-ID');
}
