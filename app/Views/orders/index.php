<?php
// app/Views/orders/index.php
// Riwayat Transaksi & Pesanan Kasir

require __DIR__ . '/../layouts/header.php';
?>

<div class="admin-container">
  
  <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1.5rem;">
    <div>
      <h1 style="font-family: Georgia, serif; font-style: italic; font-size: 2rem; color: var(--primary-forest);">Riwayat Pesanan & Transaksi</h1>
      <p style="font-size: 0.8rem; color: var(--text-muted); font-family: monospace;">LOG TRANSAKSI KASIR DAN STRUK DIGITAL</p>
    </div>
  </div>

  <div class="admin-card">
    
    <!-- Filter Pencarian & Tanggal -->
    <form action="/orders" method="GET" style="display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
      <input type="text" name="search" placeholder="Cari No. Struk / Nama" value="<?= htmlspecialchars($filters['search']) ?>" style="padding: 0.4rem 0.6rem; border: 1px solid var(--border-subtle); font-size: 0.85rem; width: 220px;">
      
      <input type="date" name="date" value="<?= htmlspecialchars($filters['date']) ?>" style="padding: 0.4rem 0.6rem; border: 1px solid var(--border-subtle); font-size: 0.85rem;">

      <select name="status" style="padding: 0.4rem 0.6rem; border: 1px solid var(--border-subtle); font-size: 0.85rem;">
        <option value="">Semua Status</option>
        <option value="completed" <?= $filters['status'] === 'completed' ? 'selected' : '' ?>>Selesai (Completed)</option>
        <option value="cancelled" <?= $filters['status'] === 'cancelled' ? 'selected' : '' ?>>Dibatalkan</option>
      </select>

      <button type="submit" class="tuku-btn" style="font-size: 0.8rem;">Filter &rarr;</button>
      <a href="/orders" class="tuku-btn tuku-btn-secondary" style="font-size: 0.8rem;">Reset</a>
    </form>

    <table class="tuku-table">
      <thead>
        <tr>
          <th>No. Pesanan</th>
          <th>Tanggal & Jam</th>
          <th>Pelanggan</th>
          <th>Kasir</th>
          <th>Tipe</th>
          <th>Pembayaran</th>
          <th>Total</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td><code><?= htmlspecialchars($o['order_number']) ?></code></td>
            <td style="font-size: 0.75rem;"><?= date('d M Y, H:i', strtotime($o['created_at'])) ?></td>
            <td><?= htmlspecialchars($o['customer_name']) ?></td>
            <td><?= htmlspecialchars($o['cashier_name']) ?></td>
            <td><?= strtoupper($o['order_type']) ?></td>
            <td><?= strtoupper($o['payment_method']) ?></td>
            <td style="font-family: monospace; font-weight: bold;">Rp <?= number_format($o['total'], 0, ',', '.') ?></td>
            <td>
              <span class="badge-status <?= $o['status'] === 'completed' ? 'badge-success' : 'badge-danger' ?>">
                <?= strtoupper($o['status']) ?>
              </span>
            </td>
            <td>
              <a href="/receipt/<?= $o['order_number'] ?>" class="tuku-btn" style="padding: 0.2rem 0.6rem; font-size: 0.75rem;">Cetak Struk</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

