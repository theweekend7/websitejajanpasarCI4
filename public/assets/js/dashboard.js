/* ============================================================
   FoodCatalog - Dashboard JS
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  // ── Sidebar Toggle ──────────────────────────────────────
  const sidebar   = document.getElementById('sidebar');
  const main      = document.getElementById('dashboardMain');
  const toggle    = document.getElementById('sidebarToggle');
  const close     = document.getElementById('sidebarClose');
  const overlay   = document.getElementById('sidebarOverlay');

  function openSidebar() {
    sidebar?.classList.add('sidebar-open');
    overlay?.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
  function closeSidebar() {
    sidebar?.classList.remove('sidebar-open');
    overlay?.classList.remove('active');
    document.body.style.overflow = '';
  }

  toggle?.addEventListener('click', () => {
    if (window.innerWidth >= 992) {
      sidebar?.classList.toggle('sidebar-collapsed');
      main?.classList.toggle('main-expanded');
    } else {
      openSidebar();
    }
  });

  close?.addEventListener('click', closeSidebar);
  overlay?.addEventListener('click', closeSidebar);

  // ── AOS Init ────────────────────────────────────────────
  if (typeof AOS !== 'undefined') AOS.init({ duration: 500, once: true });

  // ── Revenue Chart ────────────────────────────────────────
  const revenueCtx = document.getElementById('revenueChart');
  if (revenueCtx && typeof Chart !== 'undefined') {
    const raw = JSON.parse(revenueCtx.dataset.values || '[]');
    const labels = raw.map(r => {
      const [y, m] = r.month.split('-');
      const names = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
      return names[parseInt(m)] + ' ' + y;
    });
    const values = raw.map(r => parseFloat(r.revenue));

    new Chart(revenueCtx, {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label: 'Pendapatan',
          data: values,
          borderColor: '#c99846',
          backgroundColor: 'rgba(201,152,70,0.10)',
          borderWidth: 2.5,
          fill: true,
          tension: 0.4,
          pointBackgroundColor: '#c99846',
          pointRadius: 5,
          pointHoverRadius: 7,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: ctx => ' Rp ' + ctx.raw.toLocaleString('id-ID')
            }
          }
        },
        scales: {
          x: { grid: { display: false }, ticks: { font: { size: 11 } } },
          y: {
            grid: { color: 'rgba(0,0,0,0.05)' },
            ticks: {
              font: { size: 11 },
              callback: v => 'Rp ' + (v >= 1e6 ? (v/1e6).toFixed(1)+'jt' : v.toLocaleString('id-ID'))
            }
          }
        }
      }
    });
  }

  // ── Order Status Donut Chart ─────────────────────────────
  const orderCtx = document.getElementById('orderStatusChart');
  if (orderCtx && typeof Chart !== 'undefined') {
    const raw = JSON.parse(orderCtx.dataset.values || '{}');
    const labels = Object.keys(raw).map(k => k.charAt(0).toUpperCase() + k.slice(1));
    const vals   = Object.values(raw);
    const colors = ['#c99846','#2ecc71','#3498db','#e74c3c','#95a5a6'];

    new Chart(orderCtx, {
      type: 'doughnut',
      data: {
        labels,
        datasets: [{ data: vals, backgroundColor: colors, borderWidth: 0, hoverOffset: 6 }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { padding: 14, font: { size: 11 } } } },
        cutout: '68%'
      }
    });
  }

  // ── Top Products Bar Chart ───────────────────────────────
  const topCtx = document.getElementById('topProductsChart');
  if (topCtx && typeof Chart !== 'undefined') {
    const raw    = JSON.parse(topCtx.dataset.values || '[]');
    const labels = raw.map(r => r.name.length > 18 ? r.name.substring(0,16)+'…' : r.name);
    const vals   = raw.map(r => parseInt(r.total_sold));

    new Chart(topCtx, {
      type: 'bar',
      data: {
        labels,
        datasets: [{
          label: 'Terjual',
          data: vals,
          backgroundColor: 'rgba(201,152,70,0.8)',
          borderRadius: 6,
          borderSkipped: false,
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false, indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: {
          x: { grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { font: { size: 11 } } },
          y: { grid: { display: false }, ticks: { font: { size: 11 } } }
        }
      }
    });
  }

  // ── Sales Report Chart ───────────────────────────────────
  const salesCtx = document.getElementById('salesChart');
  if (salesCtx && typeof Chart !== 'undefined') {
    const raw = JSON.parse(salesCtx.dataset.values || '[]');
    new Chart(salesCtx, {
      type: 'bar',
      data: {
        labels: raw.map(r => r.date),
        datasets: [{
          label: 'Penjualan',
          data: raw.map(r => parseFloat(r.total)),
          backgroundColor: 'rgba(201,152,70,0.75)',
          borderRadius: 5,
        }]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: { callbacks: { label: ctx => ' Rp ' + ctx.raw.toLocaleString('id-ID') } }
        },
        scales: {
          x: { grid: { display: false } },
          y: { grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { callback: v => 'Rp ' + (v/1000).toFixed(0)+'k' } }
        }
      }
    });
  }

  // ── Print Report ─────────────────────────────────────────
  document.getElementById('btnPrintReport')?.addEventListener('click', () => window.print());

  // ── Status Badge Colors ──────────────────────────────────
  document.querySelectorAll('.auto-status-badge').forEach(el => {
    const status = el.dataset.status;
    const map = {
      'pending':    'bg-warning text-dark',
      'processing': 'bg-info text-white',
      'shipped':    'bg-primary text-white',
      'delivered':  'bg-success text-white',
      'cancelled':  'bg-secondary text-white',
      'confirmed':  'bg-success text-white',
      'rejected':   'bg-danger text-white',
      'on_the_way': 'bg-primary text-white',
      'failed':     'bg-danger text-white',
    };
    el.className += ' ' + (map[status] || 'bg-secondary text-white');
  });

  // ── DataTable-like Sorting ────────────────────────────────
  document.querySelectorAll('.sortable-th').forEach(th => {
    th.style.cursor = 'pointer';
    th.addEventListener('click', function () {
      const table = this.closest('table');
      const idx   = Array.from(this.parentElement.children).indexOf(this);
      const rows  = Array.from(table.querySelectorAll('tbody tr'));
      const asc   = this.dataset.sort !== 'asc';
      this.dataset.sort = asc ? 'asc' : 'desc';

      rows.sort((a, b) => {
        const aText = a.cells[idx]?.textContent.trim() || '';
        const bText = b.cells[idx]?.textContent.trim() || '';
        return asc ? aText.localeCompare(bText, 'id') : bText.localeCompare(aText, 'id');
      });

      const tbody = table.querySelector('tbody');
      rows.forEach(r => tbody.appendChild(r));
    });
  });
});
