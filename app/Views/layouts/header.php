<?php
// app/Views/layouts/header.php
// Header & Sidebar Navigasi Utama TUKU POS
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? 'TUKU POS') ?></title>
  <link rel="stylesheet" href="/assets/css/tuku.css">
  <style>
    /* Admin/CRUD page shared styles */
    .admin-container {
      flex: 1;
      padding: 2rem;
      background: var(--warm-cream);
      overflow-y: auto;
      max-height: 100vh;
    }
    .admin-card {
      background: #fff;
      border: 1px solid var(--border-subtle);
      border-radius: 4px;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      box-shadow: 0 2px 6px rgba(0,0,0,0.03);
    }
    .tuku-btn {
      background: var(--primary-forest);
      color: #fff;
      border: none;
      padding: 0.5rem 1rem;
      font-size: 0.85rem;
      font-weight: 600;
      border-radius: 2px;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
    }
    .tuku-btn:hover {
      background: var(--dark-green);
    }
    .tuku-btn-secondary {
      background: var(--soft-gray);
      color: var(--text-dark);
      border: 1px solid var(--border-subtle);
    }
    .tuku-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.85rem;
      margin-top: 1rem;
    }
    .tuku-table th {
      background: var(--muted-sage);
      color: var(--primary-forest);
      text-align: left;
      padding: 0.6rem 0.8rem;
      font-weight: 700;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .tuku-table td {
      padding: 0.75rem 0.8rem;
      border-bottom: 1px solid var(--border-subtle);
      color: var(--text-dark);
    }
    .badge-status {
      padding: 0.2rem 0.5rem;
      border-radius: 3px;
      font-size: 0.7rem;
      font-weight: 600;
      text-transform: uppercase;
    }
    .badge-success { background: #d4edda; color: #155724; }
    .badge-warning { background: #fff3cd; color: #856404; }
    .badge-danger { background: #f8d7da; color: #721c24; }
  </style>
</head>
<body>

  <!-- SIDEBAR - TUKU Navigation -->
  <?php
    $currentLang = \App\Core\Lang::current();
    $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $isAdmin = \App\Core\Controller::isAdmin();
  ?>
  <aside class="tuku-sidebar">
    <div class="tuku-nav">
      <a href="/pos" class="tuku-nav-item <?= ($currentPath === '/' || str_starts_with($currentPath, '/pos')) ? 'active' : '' ?>">
        <span class="num">01</span> <?= \App\Core\Lang::get('nav_pos') ?>
      </a>
      <a href="/orders" class="tuku-nav-item <?= (str_starts_with($currentPath, '/orders') || str_starts_with($currentPath, '/receipt')) ? 'active' : '' ?>">
        <span class="num">02</span> <?= \App\Core\Lang::get('nav_orders') ?>
      </a>

      <?php if ($isAdmin): ?>
        <div class="tuku-nav-divider"><?= \App\Core\Lang::get('nav_admin') ?></div>

        <a href="/dashboard" class="tuku-nav-item <?= str_starts_with($currentPath, '/dashboard') ? 'active' : '' ?>">
          <span class="num">03</span> <?= \App\Core\Lang::get('nav_dashboard') ?>
        </a>
        <a href="/products" class="tuku-nav-item <?= str_starts_with($currentPath, '/products') ? 'active' : '' ?>">
          <span class="num">04</span> <?= \App\Core\Lang::get('nav_products') ?>
        </a>
        <a href="/inventory" class="tuku-nav-item <?= str_starts_with($currentPath, '/inventory') ? 'active' : '' ?>">
          <span class="num">05</span> <?= \App\Core\Lang::get('nav_stock') ?>
        </a>
        <a href="/forecast" class="tuku-nav-item <?= str_starts_with($currentPath, '/forecast') ? 'active' : '' ?>">
          <span class="num">06</span> <?= \App\Core\Lang::get('nav_forecast') ?>
        </a>
        <a href="/users" class="tuku-nav-item <?= str_starts_with($currentPath, '/users') ? 'active' : '' ?>">
          <span class="num">07</span> <?= \App\Core\Lang::get('nav_users') ?>
        </a>
      <?php endif; ?>
    </div>

    <!-- TUKU BRAND LOGO, LANGUAGE SWITCHER & FOOTER -->
    <div>
      <!-- Language Switcher Pill -->
      <div style="display: flex; justify-content: center; gap: 4px; margin-bottom: 0.8rem;">
        <a href="/lang/id" title="Bahasa Indonesia" style="font-size: 0.65rem; font-weight: bold; text-decoration: none; padding: 2px 6px; border-radius: 2px; color: <?= $currentLang === 'id' ? '#103D32' : '#b0c9be' ?>; background: <?= $currentLang === 'id' ? '#DCE7D8' : 'rgba(255,255,255,0.1)' ?>;">ID</a>
        <a href="/lang/en" title="English" style="font-size: 0.65rem; font-weight: bold; text-decoration: none; padding: 2px 6px; border-radius: 2px; color: <?= $currentLang === 'en' ? '#103D32' : '#b0c9be' ?>; background: <?= $currentLang === 'en' ? '#DCE7D8' : 'rgba(255,255,255,0.1)' ?>;">EN</a>
      </div>

      <div class="tuku-sidebar-brand">
        <img src="/assets/images/tuku-logo-white.png" alt="TUKU Logo" class="tuku-sidebar-logo-img">
        <span class="tuku-sidebar-edition">POS/26</span>
      </div>
      <div style="text-align: center; margin-top: 5px;">
        <a href="/logout" title="Sign Out / Logout" style="color: #ff9999; font-size: 0.65rem; text-decoration: none; font-weight: bold; text-transform: uppercase;">
          [<?= \App\Core\Lang::get('logout') ?>]
        </a>
      </div>
    </div>
  </aside>

