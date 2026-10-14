<?php
// app/Views/users/index.php
// Manajemen Pengguna & Kasir (Admin Only)

require __DIR__ . '/../layouts/header.php';
?>

<div class="admin-container">
  
  <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 1.5rem;">
    <div>
      <h1 style="font-family: Georgia, serif; font-style: italic; font-size: 2rem; color: var(--primary-forest);">Manajemen Pengguna Staf</h1>
      <p style="font-size: 0.8rem; color: var(--text-muted); font-family: monospace;">HAK AKSES ADMINISTRATOR & KASIR OUTLET</p>
    </div>
  </div>

  <?php if (!empty($message)): ?>
    <div style="background: #d4edda; color: #155724; padding: 0.75rem 1rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.85rem;">
      <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($error)): ?>
    <div style="background: #fdf2f2; border: 1px solid #f8b4b4; color: #9b1c1c; padding: 0.75rem 1rem; border-radius: 4px; margin-bottom: 1.5rem; font-size: 0.85rem;">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
    
    <!-- Form Tambah User -->
    <div class="admin-card">
      <h3 style="font-size: 1.05rem; font-family: Georgia, serif; color: var(--primary-forest); margin-bottom: 1rem;">
        Tambah Staf Baru
      </h3>

      <form action="/users/store" method="POST">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

        <div style="margin-bottom: 0.8rem;">
          <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.2rem;">NAMA LENGKAP</label>
          <input type="text" name="name" placeholder="Misal: Dimas K." required style="width: 100%; padding: 0.4rem; border: 1px solid var(--border-subtle);">
        </div>

        <div style="margin-bottom: 0.8rem;">
          <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.2rem;">USERNAME</label>
          <input type="text" name="username" placeholder="dimas" required style="width: 100%; padding: 0.4rem; border: 1px solid var(--border-subtle);">
        </div>

        <div style="margin-bottom: 0.8rem;">
          <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.2rem;">KATA SANDI</label>
          <input type="password" name="password" placeholder="Minimal 6 karakter" required style="width: 100%; padding: 0.4rem; border: 1px solid var(--border-subtle);">
        </div>

        <div style="margin-bottom: 1rem;">
          <label style="display: block; font-size: 0.75rem; font-weight: bold; margin-bottom: 0.2rem;">PERAN (ROLE)</label>
          <select name="role" required style="width: 100%; padding: 0.4rem; border: 1px solid var(--border-subtle);">
            <option value="cashier">Kasir (Akses POS & Pesanan)</option>
            <option value="admin">Administrator (Akses Penuh)</option>
          </select>
        </div>

        <button type="submit" class="tuku-btn" style="width: 100%;">Daftarkan Staf &rarr;</button>
      </form>
    </div>

    <!-- Tabel Daftar Pengguna -->
    <div class="admin-card">
      <h3 style="font-size: 1.05rem; font-family: Georgia, serif; color: var(--primary-forest); margin-bottom: 1rem;">
        Daftar Staf Terdaftar
      </h3>

      <table class="tuku-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nama Lengkap</th>
            <th>Username</th>
            <th>Peran</th>
            <th>Status</th>
            <th>Terdaftar Sejak</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?= $u['id'] ?></td>
              <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
              <td><code><?= htmlspecialchars($u['username']) ?></code></td>
              <td>
                <span class="badge-status <?= $u['role'] === 'admin' ? 'badge-warning' : 'badge-success' ?>">
                  <?= strtoupper($u['role']) ?>
                </span>
              </td>
              <td>
                <span class="badge-status <?= $u['is_active'] ? 'badge-success' : 'badge-danger' ?>">
                  <?= $u['is_active'] ? 'AKTIF' : 'NONAKTIF' ?>
                </span>
              </td>
              <td style="font-size: 0.75rem;"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </div>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

