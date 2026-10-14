<?php
// app/Views/inventory/index.php
// Manajemen Inventaris & Peringatan Stok

require __DIR__ . '/../layouts/header.php';
?>

<div class="admin-container">
  
  <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1.5rem;">
    <div>
      <h1 style="font-family: Georgia, serif; font-style: italic; font-size: 2rem; color: var(--primary-forest);">Manajemen Stok & Inventaris</h1>
      <p style="font-size: 0.8rem; color: var(--text-muted); font-family: monospace;">AUDIT MUTASI & REKOMENDASI RESTOCK</p>
    </div>
    <div>
      <a href="/inventory/movements" class="tuku-btn tuku-btn-secondary">Lihat Riwayat Audit Mutasi &rarr;</a>
    </div>
  </div>

  <?php if (!empty($message)): ?>
    <div style="background: #d4edda; color: #155724; padding: 0.75rem 1rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.85rem;">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <!-- Alert Box Stok Menipis -->
  <?php if (!empty($lowStock)): ?>
    <div class="admin-card" style="background: #fff8f6; border-left: 4px solid #933D29;">
      <h3 style="font-size: 1rem; color: #933D29; margin-bottom: 0.5rem; font-family: Georgia, serif;">
        Peringatan: Terdapat <?= count($lowStock) ?> Menu Mendekati Batas Minimum Stok!
      </h3>
      <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <?php foreach ($lowStock as $ls): ?>
          <div style="background: #fff; border: 1px dashed #d5a498; padding: 0.4rem 0.8rem; border-radius: 3px; font-size: 0.8rem;">
            <strong><?= htmlspecialchars($ls['name']) ?></strong>: sisa <span style="color: #933D29; font-weight: bold;"><?= $ls['stock'] ?> unit</span> (min: <?= $ls['min_stock'] ?>)
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>

  <div class="admin-card">
    <h3 style="font-size: 1.1rem; font-family: Georgia, serif; color: var(--primary-forest); margin-bottom: 1rem;">
      Tabel Ketersediaan Stok & Penyesuaian Cepat (Restock)
    </h3>

    <table class="tuku-table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Menu</th>
          <th>Stok Saat Ini</th>
          <th>Batas Minimum</th>
          <th>Status</th>
          <th>Penyesuaian Manual (Restock / Opname)</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><code><?= htmlspecialchars($p['code']) ?></code></td>
            <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
            <td style="font-family: monospace; font-size: 1rem; font-weight: bold;">
              <?= $p['stock'] ?> unit
            </td>
            <td><?= $p['min_stock'] ?> unit</td>
            <td>
              <?php if ($p['stock'] <= 0): ?>
                <span class="badge-status badge-danger">HABIS</span>
              <?php elseif ($p['stock'] <= $p['min_stock']): ?>
                <span class="badge-status badge-warning">MENIPIS</span>
              <?php else: ?>
                <span class="badge-status badge-success">AMAN</span>
              <?php endif; ?>
            </td>
            <td>
              <form action="/inventory/adjust" method="POST" style="display: flex; gap: 0.5rem; align-items: center;">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                
                <input type="number" name="new_stock" value="<?= $p['stock'] ?>" style="width: 80px; padding: 0.3rem 0.5rem; border: 1px solid var(--border-subtle); text-align: center;" required>
                <input type="text" name="reason" placeholder="Alasan (misal: restock gudang)" style="width: 170px; padding: 0.3rem 0.5rem; border: 1px solid var(--border-subtle); font-size: 0.75rem;" required>
                
                <button type="submit" class="tuku-btn" style="padding: 0.3rem 0.7rem; font-size: 0.75rem;">Simpan</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

