<?php
// app/Views/dashboard/index.php
// TUKU Operational Dashboard with Realtime Metrics & AI Forecast

require __DIR__ . '/../layouts/header.php';
?>

<div class="admin-container">
  
  <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1.5rem;">
    <div>
      <h1 style="font-family: Georgia, serif; font-style: italic; font-size: 2rem; color: var(--primary-forest);"><?= \App\Core\Lang::get('dash_title') ?></h1>
      <p style="font-size: 0.8rem; color: var(--text-muted); font-family: monospace;"><?= \App\Core\Lang::get('dash_sub') ?></p>
    </div>
    <div style="font-size: 0.85rem; font-weight: bold;">
      Halo, <?= htmlspecialchars($user['name']) ?> (<?= strtoupper($user['role']) ?>)
    </div>
  </div>

  <!-- METRIC CARDS -->
  <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 2rem;">
    
    <div class="admin-card" style="margin-bottom: 0;">
      <div style="font-size: 0.72rem; text-transform: uppercase; font-weight: bold; color: var(--text-muted);"><?= \App\Core\Lang::get('today_revenue') ?></div>
      <div style="font-family: Georgia, serif; font-style: italic; font-size: 1.8rem; font-weight: bold; color: var(--primary-forest); margin-top: 0.4rem;">
        Rp <?= number_format($metrics['total_sales'], 0, ',', '.') ?>
      </div>
      <div style="font-size: 0.7rem; color: #155724; margin-top: 0.2rem;">Realtime data</div>
    </div>

    <div class="admin-card" style="margin-bottom: 0;">
      <div style="font-size: 0.72rem; text-transform: uppercase; font-weight: bold; color: var(--text-muted);"><?= \App\Core\Lang::get('today_trans') ?></div>
      <div style="font-family: Georgia, serif; font-style: italic; font-size: 1.8rem; font-weight: bold; color: var(--text-dark); margin-top: 0.4rem;">
        <?= $metrics['total_transactions'] ?>
      </div>
      <div style="font-size: 0.7rem; color: var(--text-muted); margin-top: 0.2rem;">Completed orders</div>
    </div>

    <div class="admin-card" style="margin-bottom: 0;">
      <div style="font-size: 0.72rem; text-transform: uppercase; font-weight: bold; color: var(--text-muted);"><?= \App\Core\Lang::get('today_sold') ?></div>
      <div style="font-family: Georgia, serif; font-style: italic; font-size: 1.8rem; font-weight: bold; color: var(--text-dark); margin-top: 0.4rem;">
        <?= $metrics['total_items_sold'] ?>
      </div>
      <div style="font-size: 0.7rem; color: var(--text-muted); margin-top: 0.2rem;">Beverages & pastries</div>
    </div>

    <div class="admin-card" style="margin-bottom: 0;">
      <div style="font-size: 0.72rem; text-transform: uppercase; font-weight: bold; color: var(--text-muted);"><?= \App\Core\Lang::get('low_stock_warn') ?></div>
      <div style="font-family: Georgia, serif; font-style: italic; font-size: 1.8rem; font-weight: bold; color: <?= $lowStockCount > 0 ? '#933D29' : 'var(--primary-forest)' ?>; margin-top: 0.4rem;">
        <?= $lowStockCount ?>
      </div>
      <div style="font-size: 0.7rem; color: #933D29; margin-top: 0.2rem;">Action needed</div>
    </div>

  </div>

  <!-- CHARTS & TOP PRODUCTS ROW -->
  <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    
    <!-- Chart Penjualan 7 Hari -->
    <div class="admin-card">
      <h3 style="font-size: 1rem; font-family: Georgia, serif; margin-bottom: 1rem; color: var(--primary-forest);">
        Tren Penjualan 7 Hari Terakhir (Chart.js)
      </h3>
      <div style="height: 250px;">
        <canvas id="salesChart"></canvas>
      </div>
    </div>

    <!-- Top Selling Menu -->
    <div class="admin-card">
      <h3 style="font-size: 1rem; font-family: Georgia, serif; margin-bottom: 1rem; color: var(--primary-forest);">
        Menu Terlaris (Top Selling)
      </h3>
      <?php if (empty($topProducts)): ?>
        <p style="font-size: 0.8rem; color: #888; font-style: italic;">Belum ada data penjualan tercatat.</p>
      <?php else: ?>
        <ul style="list-style: none; font-size: 0.85rem;">
          <?php foreach ($topProducts as $idx => $p): ?>
            <li style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px dashed #eee;">
              <span><strong>#<?= $idx + 1 ?></strong> <?= htmlspecialchars($p['product_name']) ?></span>
              <span style="font-family: monospace; font-weight: bold;"><?= $p['total_quantity'] ?> cup</span>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>

  </div>

  <!-- AI INSIGHTS WIDGET -->
  <div class="admin-card" style="background: #f4f8f5; border: 1px solid var(--muted-sage);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.8rem;">
      <h3 style="font-size: 1.1rem; font-family: Georgia, serif; color: var(--primary-forest); display: flex; align-items: center; gap: 0.5rem;">
        <span style="background: var(--primary-forest); color: #fff; font-size: 0.65rem; padding: 0.2rem 0.5rem; border-radius: 3px; font-family: monospace;">AI INSIGHT</span>
        Rekomendasi Restock AI (Prediksi 7 Hari Ke Depan)
      </h3>
      <a href="/forecast" class="tuku-btn" style="font-size: 0.75rem;">Lihat Seluruh Analitik AI &rarr;</a>
    </div>
    
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
      <?php foreach ($topRestockSuggestions as $rec): ?>
        <div style="background: #fff; padding: 1rem; border-radius: 4px; border: 1px solid var(--border-subtle);">
          <div style="font-weight: bold; font-size: 0.9rem;"><?= htmlspecialchars($rec['name']) ?></div>
          <div style="font-size: 0.75rem; color: var(--text-muted); margin-bottom: 0.5rem;">Stok Saat Ini: <strong><?= $rec['stock'] ?></strong> | Status: <span class="badge-status <?= $rec['stock'] <= $rec['min_stock'] ? 'badge-danger' : 'badge-success' ?>"><?= $rec['status'] ?></span></div>
          <div style="font-size: 0.8rem; background: var(--warm-cream); padding: 0.4rem 0.6rem; border-radius: 3px;">
            Rekomendasi Restock: <strong style="color: var(--primary-forest); font-size: 1rem;"><?= $rec['recommended_restock'] ?></strong> unit
          </div>
          <div style="font-size: 0.68rem; color: #666; margin-top: 0.4rem; font-style: italic;">
            <?= $rec['assumption'] ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- TRANSAKSI TERAKHIR -->
  <div class="admin-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
      <h3 style="font-size: 1.1rem; font-family: Georgia, serif; color: var(--primary-forest);">5 Transaksi Terakhir</h3>
      <a href="/orders" class="tuku-btn tuku-btn-secondary" style="font-size: 0.75rem;">Semua Pesanan &rarr;</a>
    </div>
    <table class="tuku-table">
      <thead>
        <tr>
          <th>No. Pesanan</th>
          <th>Waktu</th>
          <th>Kasir</th>
          <th>Tipe</th>
          <th>Metode</th>
          <th>Total</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recentOrders as $o): ?>
          <tr>
            <td><strong><?= htmlspecialchars($o['order_number']) ?></strong></td>
            <td><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></td>
            <td><?= htmlspecialchars($o['cashier_name']) ?></td>
            <td><?= strtoupper($o['order_type']) ?></td>
            <td><?= strtoupper($o['payment_method']) ?></td>
            <td style="font-family: monospace; font-weight: bold;">Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
            <td>
              <span class="badge-status badge-success"><?= strtoupper($o['status']) ?></span>
            </td>
            <td>
              <a href="/receipt/<?= $o['order_number'] ?>" class="tuku-btn" style="padding: 0.2rem 0.6rem; font-size: 0.75rem;">Struk</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('salesChart').getContext('2d');
  const trendData = <?= json_encode($salesTrend) ?>;

  const labels = trendData.map(d => d.sale_date);
  const totals = trendData.map(d => parseFloat(d.daily_total));

  new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [{
        label: 'Omzet Harian (Rp)',
        data: totals,
        borderColor: '#103D32',
        backgroundColor: 'rgba(16, 61, 50, 0.1)',
        borderWidth: 2,
        tension: 0.3,
        fill: true,
        pointBackgroundColor: '#79543C',
        pointRadius: 5
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            callback: function(value) {
              return 'Rp ' + (value / 1000) + 'k';
            }
          }
        }
      }
    }
  });
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

