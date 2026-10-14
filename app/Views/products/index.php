<?php
// app/Views/products/index.php
// Manajemen Katalog Produk (CRUD) TUKU POS

require __DIR__ . '/../layouts/header.php';
?>

<div class="admin-container">
  
  <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1.5rem;">
    <div>
      <h1 style="font-family: Georgia, serif; font-style: italic; font-size: 2rem; color: var(--primary-forest);">Katalog Menu & Produk</h1>
      <p style="font-size: 0.8rem; color: var(--text-muted); font-family: monospace;">MANAJEMEN MASTER DATA PRODUK TUKU</p>
    </div>
    <div>
      <a href="/products/create" class="tuku-btn">+ Tambah Menu Baru</a>
    </div>
  </div>

  <?php if (!empty($message)): ?>
    <div style="background: #d4edda; color: #155724; padding: 0.75rem 1rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.85rem;">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <div class="admin-card">
    
    <!-- Filter Kategori -->
    <div style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
      <a href="/products?kategori=semua" class="tuku-btn <?= $currentCategory === 'semua' ? '' : 'tuku-btn-secondary' ?>" style="font-size: 0.75rem;">Semua</a>
      <?php foreach ($categories as $cat): ?>
        <?php if ($cat['slug'] !== 'semua'): ?>
          <a href="/products?kategori=<?= $cat['slug'] ?>" class="tuku-btn <?= $currentCategory === $cat['slug'] ? '' : 'tuku-btn-secondary' ?>" style="font-size: 0.75rem;">
            <?= htmlspecialchars($cat['name']) ?>
          </a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <!-- Tabel Produk -->
    <table class="tuku-table">
      <thead>
        <tr>
          <th>Kode</th>
          <th>Nama Menu</th>
          <th>Kategori</th>
          <th>Harga Pokok</th>
          <th>Harga Jual</th>
          <th>Stok Saat Ini</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><code><?= htmlspecialchars($p['code']) ?></code></td>
            <td>
              <strong><?= htmlspecialchars($p['name']) ?></strong>
              <?php if ($p['is_popular']): ?>
                <span class="badge-status badge-success" style="font-size: 0.6rem;">Terlaris</span>
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($p['category_name']) ?></td>
            <td style="font-family: monospace;">Rp <?= number_format($p['cost_price'], 0, ',', '.') ?></td>
            <td style="font-family: monospace; font-weight: bold;">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
            <td style="font-family: monospace;">
              <span style="font-weight: bold; <?= $p['stock'] <= $p['min_stock'] ? 'color: #933D29;' : '' ?>">
                <?= $p['stock'] ?> unit
              </span>
              <?php if ($p['stock'] <= $p['min_stock']): ?>
                <span class="badge-status badge-warning" style="font-size: 0.6rem;">Tipis</span>
              <?php endif; ?>
            </td>
            <td>
              <span class="badge-status <?= $p['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                <?= $p['is_active'] ? 'AKTIF' : 'NON-AKTIF' ?>
              </span>
            </td>
            <td>
              <a href="/products/edit/<?= $p['id'] ?>" class="tuku-btn tuku-btn-secondary" style="padding: 0.2rem 0.5rem; font-size: 0.75rem;">Ubah</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

