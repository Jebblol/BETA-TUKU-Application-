<?php
// app/Views/inventory/movements.php
// Riwayat Audit Pergerakan Mutasi Stok

require __DIR__ . '/../layouts/header.php';
?>

<div class="admin-container">
  
  <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1.5rem;">
    <div>
      <h1 style="font-family: Georgia, serif; font-style: italic; font-size: 2rem; color: var(--primary-forest);">Riwayat Audit Mutasi Stok</h1>
      <p style="font-size: 0.8rem; color: var(--text-muted); font-family: monospace;">AUDIT TRAIL PERGERAKAN INVENTARIS SISTEM</p>
    </div>
    <div>
      <a href="/inventory" class="tuku-btn tuku-btn-secondary">&larr; Kembali ke Stok</a>
    </div>
  </div>

  <div class="admin-card">
    
    <table class="tuku-table">
      <thead>
        <tr>
          <th>Waktu Audit</th>
          <th>Kode Produk</th>
          <th>Nama Menu</th>
          <th>Tipe Mutasi</th>
          <th>Perubahan Qty</th>
          <th>Stok Awal &rarr; Akhir</th>
          <th>Penanggung Jawab</th>
          <th>Catatan / Keterangan</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($movements as $m): ?>
          <tr>
            <td style="font-size: 0.75rem;"><?= date('d M Y, H:i', strtotime($m['created_at'])) ?></td>
            <td><code><?= htmlspecialchars($m['product_code']) ?></code></td>
            <td><strong><?= htmlspecialchars($m['product_name']) ?></strong></td>
            <td>
              <span class="badge-status <?= $m['quantity'] > 0 ? 'badge-success' : 'badge-warning' ?>">
                <?= strtoupper($m['movement_type']) ?>
              </span>
            </td>
            <td style="font-family: monospace; font-weight: bold; color: <?= $m['quantity'] > 0 ? '#155724' : '#721c24' ?>;">
              <?= $m['quantity'] > 0 ? '+' . $m['quantity'] : $m['quantity'] ?>
            </td>
            <td style="font-family: monospace;">
              <?= $m['stock_before'] ?> &rarr; <strong><?= $m['stock_after'] ?></strong>
            </td>
            <td><?= htmlspecialchars($m['user_name'] ?? 'Sistem') ?></td>
            <td style="font-size: 0.75rem; color: #555;"><?= htmlspecialchars($m['notes'] ?? '-') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

