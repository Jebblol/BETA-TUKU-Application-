<?php
// app/Views/products/form.php
// Formulir Tambah / Ubah Menu Produk

require __DIR__ . '/../layouts/header.php';
$isEdit = !empty($product);
?>

<div class="admin-container">
  
  <div style="margin-bottom: 1.5rem;">
    <h1 style="font-family: Georgia, serif; font-style: italic; font-size: 2rem; color: var(--primary-forest);">
      <?= $isEdit ? 'Ubah Menu Produk' : 'Tambah Menu Baru' ?>
    </h1>
    <p style="font-size: 0.8rem; color: var(--text-muted); font-family: monospace;">OPERASI MASTER DATA PRODUK</p>
  </div>

  <?php if (!empty($error)): ?>
    <div style="background: #fdf2f2; border: 1px solid #f8b4b4; color: #9b1c1c; padding: 0.75rem 1rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.85rem;">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <div class="admin-card" style="max-width: 700px;">
    
    <form action="<?= $isEdit ? '/products/update/' . $product['id'] : '/products/store' ?>" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

      <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem; margin-bottom: 1rem;">
        <div>
          <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.3rem;">KODE MENU</label>
          <input type="text" name="code" value="<?= htmlspecialchars($product['code'] ?? 'TK-0' . (count($categories)+1)) ?>" required style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-subtle);">
        </div>
        <div>
          <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.3rem;">NAMA MENU</label>
          <input type="text" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" placeholder="Misal: Es Kopi Susu Tetangga" required style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-subtle);">
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
        <div>
          <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.3rem;">KATEGORI</label>
          <select name="category_id" required style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-subtle);">
            <?php foreach ($categories as $cat): ?>
              <?php if ($cat['slug'] !== 'semua'): ?>
                <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] ?? 0) == $cat['id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($cat['name']) ?>
                </option>
              <?php endif; ?>
            <?php endforeach; ?>
          </select>
        </div>
        <div>
          <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.3rem;">HARGA JUAL (RP)</label>
          <input type="number" name="price" value="<?= $product['price'] ?? 20000 ?>" required style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-subtle);">
        </div>
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
        <div>
          <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.3rem;">HARGA POKOK / MODAL</label>
          <input type="number" name="cost_price" value="<?= $product['cost_price'] ?? 10000 ?>" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-subtle);">
        </div>
        <div>
          <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.3rem;">STOK AWAL</label>
          <input type="number" name="stock" value="<?= $product['stock'] ?? 50 ?>" required style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-subtle);">
        </div>
        <div>
          <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.3rem;">MIN. STOK PERINGATAN</label>
          <input type="number" name="min_stock" value="<?= $product['min_stock'] ?? 10 ?>" required style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-subtle);">
        </div>
      </div>

      <div style="margin-bottom: 1rem;">
        <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.3rem;">DESKRIPSI RACIKAN / MENU</label>
        <textarea name="description" rows="3" style="width: 100%; padding: 0.5rem; border: 1px solid var(--border-subtle);"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
      </div>

      <div style="display: flex; gap: 2rem; margin-bottom: 1.5rem;">
        <label style="display: flex; align-items: center; gap: 0.4rem; font-size: 0.85rem; cursor: pointer;">
          <input type="checkbox" name="is_popular" value="1" <?= (!empty($product['is_popular'])) ? 'checked' : '' ?>>
          Menu Terlaris / Populer (Tanda TERLARIS)
        </label>
        <label style="display: flex; align-items: center; gap: 0.4rem; font-size: 0.85rem; cursor: pointer;">
          <input type="checkbox" name="is_active" value="1" <?= (!isset($product['is_active']) || $product['is_active']) ? 'checked' : '' ?>>
          Status Aktif (Tersedia untuk dijual)
        </label>
      </div>

      <div style="display: flex; gap: 1rem;">
        <button type="submit" class="tuku-btn">Simpan Menu &rarr;</button>
        <a href="/products" class="tuku-btn tuku-btn-secondary">Batal</a>
      </div>

    </form>

  </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

