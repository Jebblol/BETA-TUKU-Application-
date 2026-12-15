<?php
// app/Views/forecast/index.php
// Halaman Analitik Peramalan Permintaan AI & Rekomendasi Restock

require __DIR__ . '/../layouts/header.php';
?>

<div class="admin-container">
  
  <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1.5rem;">
    <div>
      <h1 style="font-family: Georgia, serif; font-style: italic; font-size: 2rem; color: var(--primary-forest);">AI Sales Forecasting & Demand Planning</h1>
      <p style="font-size: 0.8rem; color: var(--text-muted); font-family: monospace;">PERAMALAN PERMINTAAN MENU 7 HARI MENDATANG & OPTIMASI STOK</p>
    </div>
  </div>

  <!-- Penjelasan Metodologi AI Ilmiah -->
  <div class="admin-card" style="background: #f0f7f4; border: 1px solid var(--muted-sage);">
    <h3 style="font-size: 1.05rem; font-family: Georgia, serif; color: var(--primary-forest); margin-bottom: 0.5rem;">
      Metodologi Model Prediksi Kecerdasan Buatan (AI)
    </h3>
    <p style="font-size: 0.8rem; color: var(--text-dark); line-height: 1.5;">
      Sistem menggunakan model <strong>Time-Series Weighted Moving Average (WMA)</strong> dengan penyesuaian bobot dinamis linier <em>[1.0, 1.2, 1.5, 2.0, 2.5, 3.0, 4.0]</em> untuk memprioritaskan tren hari-hari terdekat. Dilengkapi pendeteksian koefisien pertumbuhan permintaan (<em>Growth/Trend Factor</em>), penaksiran stok penyangga (<em>Safety Stock Buffer</em>), serta evaluasi akurasi prediksi berbasis <strong>Mean Absolute Error (MAE)</strong>.
    </p>
  </div>

  <div class="admin-card">
    <h3 style="font-size: 1.1rem; font-family: Georgia, serif; color: var(--primary-forest); margin-bottom: 1rem;">
      Tabel Peringkat Rekomendasi Restock AI (Urgensi Tertinggi)
    </h3>

    <table class="tuku-table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Menu TUKU</th>
          <th>Kategori</th>
          <th>Stok Saat Ini</th>
          <th>Prediksi Harian</th>
          <th>Kebutuhan 7 Hari</th>
          <th>Saran Restock</th>
          <th>Akurasi / MAE</th>
          <th>Status Urgensi</th>
          <th>Asumsi & Penjelasan Model</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($forecastList as $fc): ?>
          <tr>
            <td><code><?= htmlspecialchars($fc['code']) ?></code></td>
            <td><strong><?= htmlspecialchars($fc['name']) ?></strong></td>
            <td><?= htmlspecialchars($fc['category_name']) ?></td>
            <td style="font-family: monospace; font-weight: bold;"><?= $fc['stock'] ?> unit</td>
            <td style="font-family: monospace; color: var(--primary-forest); font-weight: bold;">
              ~<?= $fc['daily_predicted'] ?> cup/hari
            </td>
            <td style="font-family: monospace; font-weight: bold;">
              <?= $fc['total_predicted'] ?> unit
            </td>
            <td style="font-family: monospace; font-size: 1.05rem; font-weight: bold; color: <?= $fc['recommended_restock'] > 0 ? '#933D29' : '#155724' ?>;">
              +<?= $fc['recommended_restock'] ?> unit
            </td>
            <td style="font-size: 0.75rem;">
              <span style="font-weight: bold;"><?= $fc['confidence_score'] ?>%</span><br>
              <span style="color: #666;">(MAE: <?= $fc['mae'] ?>)</span>
            </td>
            <td>
              <?php if ($fc['status'] === 'OUT OF STOCK' || $fc['status'] === 'LOW STOCK'): ?>
                <span class="badge-status badge-danger"><?= htmlspecialchars($fc['status']) ?></span>
              <?php elseif ($fc['status'] === 'RESTOCK NEEDED'): ?>
                <span class="badge-status badge-warning"><?= htmlspecialchars($fc['status']) ?></span>
              <?php else: ?>
                <span class="badge-status badge-success"><?= htmlspecialchars($fc['status']) ?></span>
              <?php endif; ?>
            </td>
            <td style="font-size: 0.75rem; color: #555; max-width: 250px;">
              <?= htmlspecialchars($fc['assumption']) ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

