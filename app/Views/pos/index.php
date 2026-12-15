<?php
// app/Views/pos/index.php
// TUKU Cashier POS Screen - Closely matches the reference mockup layout

require __DIR__ . '/../layouts/header.php';

$lang = \App\Core\Lang::current();
if ($lang === 'en') {
    $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    $dayName = strtoupper($days[date('w')]);
    $dateStr = $dayName . ', ' . date('d.m.Y') . ' — KEMANG OUTLET';
} else {
    $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $dayName = strtoupper($hariIndo[date('w')]);
    $dateStr = $dayName . ', ' . date('d.m.Y') . ' — OUTLET KEMANG';
}
$totalItemsMenu = count($products);
?>

<div class="tuku-main-container">
  
  <!-- LEFT: PRODUCT MENU CATALOG -->
  <main class="tuku-menu-section">
    
    <!-- Top Header Bar -->
    <div class="tuku-top-header">
      <div><?= $dateStr ?></div>
      <div><?= \App\Core\Lang::get('menu_today') ?> &bull; <?= $totalItemsMenu ?> <?= \App\Core\Lang::get('items') ?></div>
    </div>

    <!-- Greeting Row & Cashier Shift Stamp -->
    <div class="tuku-heading-row">
      <h1 class="tuku-title"><?= \App\Core\Lang::get('greeting_pre') ?> <mark><?= \App\Core\Lang::get('greeting_mark') ?></mark></h1>
      
      <!-- Angled Round Shift Badge -->
      <div class="tuku-badge-shift">
        <span class="shift-lbl"><?= \App\Core\Lang::get('shift_morning') ?></span>
        <span class="shift-name"><?= htmlspecialchars($user['name'] ?? 'Rina P.') ?></span>
        <span class="shift-sub"><?= \App\Core\Lang::get('role_cashier') ?></span>
      </div>
    </div>

    <!-- Category Filters & Search -->
    <div class="tuku-filter-bar">
      <div class="tuku-category-pills">
        <a href="/pos?kategori=semua" class="tuku-cat-btn <?= ($currentCategory === 'semua' || empty($currentCategory)) ? 'active' : '' ?>"><?= \App\Core\Lang::get('cat_all') ?></a>
        <span class="tuku-cat-separator">/</span>
        <a href="/pos?kategori=kopi" class="tuku-cat-btn <?= $currentCategory === 'kopi' ? 'active' : '' ?>"><?= \App\Core\Lang::get('cat_coffee') ?></a>
        <span class="tuku-cat-separator">/</span>
        <a href="/pos?kategori=non-kopi" class="tuku-cat-btn <?= $currentCategory === 'non-kopi' ? 'active' : '' ?>"><?= \App\Core\Lang::get('cat_non_coffee') ?></a>
        <span class="tuku-cat-separator">/</span>
        <a href="/pos?kategori=makanan" class="tuku-cat-btn <?= $currentCategory === 'makanan' ? 'active' : '' ?>"><?= \App\Core\Lang::get('cat_food') ?></a>
        <span class="tuku-cat-separator">/</span>
        <a href="/pos?kategori=merch" class="tuku-cat-btn <?= $currentCategory === 'merch' ? 'active' : '' ?>"><?= \App\Core\Lang::get('cat_merch') ?></a>
      </div>

      <!-- Search Box Form -->
      <form action="/pos" method="GET" class="tuku-search-box">
        <input type="hidden" name="kategori" value="<?= htmlspecialchars($currentCategory) ?>">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 5px;">
          <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
        </svg>
        <input type="text" name="search" placeholder="<?= \App\Core\Lang::get('search_placeholder') ?>" value="<?= htmlspecialchars($currentSearch ?? '') ?>">
      </form>
    </div>

    <!-- Grid Menu Produk -->
    <div class="tuku-product-grid">
      <?php foreach ($products as $idx => $prod): 
        // Penentuan style khusus sesuai nomor item pada gambar mockup:
        // Item 01: Card hijau tua (Es Kopi Susu Gula Aren / Terlaris)
        // Item 03: Card cokelat (Kopi Hitam)
        $cardClass = '';
        if ($prod['code'] === 'TK-01' || $prod['is_popular']) {
            $cardClass = 'card-hero-green';
        } elseif ($prod['code'] === 'TK-03') {
            $cardClass = 'card-hero-brown';
        }

        $isOutOfStock = ($prod['stock'] <= 0);
        $isLowStock = (!$isOutOfStock && $prod['stock'] <= $prod['min_stock']);
      ?>
      <div class="tuku-card <?= $cardClass ?>" 
           data-id="<?= $prod['id'] ?>"
           data-name="<?= htmlspecialchars($prod['name']) ?>"
           data-price="<?= $prod['price'] ?>"
           data-stock="<?= $prod['stock'] ?>">
        
        <!-- Header Item: Nomor Urut & Kategori -->
        <div class="card-top-meta">
          <span class="card-num"><?= sprintf('%02d', $idx + 1) ?></span>
          <span class="card-cat"><?= strtoupper($prod['category_slug']) ?></span>
        </div>

        <!-- Stiker Status (Habis / Terlaris / Stok Tipis) -->
        <?php if ($isOutOfStock): ?>
          <div class="card-stamp-badge stamp-habis"><?= \App\Core\Lang::get('badge_soldout') ?></div>
        <?php elseif ($prod['is_popular']): ?>
          <div class="card-stamp-badge"><?= \App\Core\Lang::get('badge_bestseller') ?></div>
        <?php elseif ($isLowStock): ?>
          <div class="card-stamp-badge stamp-warning"><?= \App\Core\Lang::get('badge_lowstock') ?></div>
        <?php endif; ?>

        <!-- Ilustrasi Gelas Kopi Khas TUKU Minimalis -->
        <div class="card-illustration">
          <div class="cup-circle-bg">
            <?php if ($prod['category_slug'] === 'makanan'): ?>
              <!-- SVG Roti Bakar -->
              <svg width="65" height="65" viewBox="0 0 100 100">
                <rect x="20" y="20" width="60" height="60" rx="15" fill="#f4caa1" stroke="#332211" stroke-width="5"/>
                <path d="M 32 40 Q 50 48 68 40" stroke="#79543C" stroke-width="4" fill="none" stroke-linecap="round"/>
                <path d="M 32 55 Q 50 63 68 55" stroke="#79543C" stroke-width="4" fill="none" stroke-linecap="round"/>
              </svg>
            <?php elseif ($prod['code'] === 'TK-03'): ?>
              <!-- Cangkir Kopi Panas -->
              <svg width="65" height="65" viewBox="0 0 100 100">
                <path d="M 25 35 L 70 35 L 65 75 Q 47 80 30 75 Z" fill="#ffffff" stroke="#222" stroke-width="4"/>
                <path d="M 70 42 C 82 42 82 60 70 60" fill="none" stroke="#ffffff" stroke-width="5" stroke-linecap="round"/>
                <path d="M 40 25 Q 43 18 40 12" stroke="#68a08c" stroke-width="3" fill="none"/>
                <path d="M 52 25 Q 55 18 52 12" stroke="#68a08c" stroke-width="3" fill="none"/>
              </svg>
            <?php elseif ($prod['category_slug'] === 'merch'): ?>
              <!-- Tumbler Botol -->
              <svg width="45" height="70" viewBox="0 0 100 140">
                <rect x="35" y="10" width="30" height="15" fill="#666" rx="2" stroke="#222" stroke-width="4"/>
                <rect x="25" y="25" width="50" height="100" fill="#889988" rx="4" stroke="#222" stroke-width="4"/>
                <rect x="30" y="55" width="40" height="25" fill="#eee" rx="2"/>
              </svg>
            <?php else: ?>
              <!-- Cup Plastik Es Kopi TUKU dengan Sedotan -->
              <svg width="65" height="85" viewBox="0 0 100 130">
                <!-- Sedotan -->
                <line x1="45" y1="5" x2="52" y2="35" stroke="#103D32" stroke-width="6" stroke-linecap="round"/>
                <!-- Tutup -->
                <path d="M 20 35 L 80 35 L 75 42 L 25 42 Z" fill="#ffffff" stroke="#222" stroke-width="3"/>
                <!-- Gelas -->
                <path d="M 25 42 L 75 42 L 67 115 L 33 115 Z" fill="#e8dacb" stroke="#222" stroke-width="3"/>
                <!-- Cairan Kopi/Matcha/Teh -->
                <?php 
                  $liquidColor = "#5a3a22"; // Kopi
                  if ($prod['category_slug'] === 'non-kopi' && str_contains(strtolower($prod['name']), 'matcha')) {
                      $liquidColor = "#6d904f";
                  } elseif (str_contains(strtolower($prod['name']), 'teh')) {
                      $liquidColor = "#b67b45";
                  }
                ?>
                <path d="M 27 60 L 73 60 L 67 113 L 33 113 Z" fill="<?= $liquidColor ?>"/>
                <!-- Lapisan Susu Atas -->
                <rect x="26" y="44" width="48" height="16" fill="#fdfaf3" opacity="0.9"/>
              </svg>
            <?php endif; ?>
          </div>
        </div>

        <!-- Deskripsi Produk -->
        <div class="card-body-meta">
          <div class="card-title"><?= htmlspecialchars($prod['name']) ?></div>
          <?php if (!empty($prod['description'])): ?>
            <div class="card-desc"><?= htmlspecialchars($prod['description']) ?></div>
          <?php endif; ?>
        </div>

        <!-- Footer Card: Harga & Tombol Tambah (+) -->
        <div class="card-footer-action">
          <div>
            <span class="card-price-cur">Rp</span>
            <span class="card-price-num"><?= number_format($prod['price'], 0, ',', '.') ?></span>
          </div>
          <button type="button" class="card-add-btn <?= $isOutOfStock ? 'disabled' : '' ?>" title="Tambah ke Pesanan">
            +
          </button>
        </div>

      </div>
      <?php endforeach; ?>
    </div>

  </main>


  <!-- RIGHT PANEL: THERMAL RECEIPT & CART -->
  <aside class="tuku-cart-sidebar">
    
    <div class="cart-top-bar">
      <span><?= \App\Core\Lang::get('active_order') ?></span>
      <span><?= \App\Core\Lang::get('table_num') ?></span>
    </div>

    <!-- Thermal Paper Receipt -->
    <div class="receipt-paper">
      
      <!-- Academic Simulation Stamp -->
      <div class="stamp-bukan-nyata">
        <?= nl2br(\App\Core\Lang::get('stamp_not_real')) ?>
      </div>

      <!-- Receipt Header -->
      <div class="receipt-header">
        <img src="/assets/images/tuku-logo-transparent.png" alt="TUKU Logo" style="width: 88px; height: auto; margin-bottom: 0.25rem;">
        <div class="receipt-sub"><?= \App\Core\Lang::get('outlet_name') ?></div>
        <div class="receipt-sub">NO. TK-<?= date('Ymd') ?>-0042 &bull; <?= date('H:i') ?></div>
      </div>

      <div class="receipt-divider"></div>

      <!-- Order Type Toggle -->
      <div class="receipt-order-type">
        <label>
          <input type="radio" name="order_type" value="dine_in" <?= ($preferredOrderType === 'dine_in') ? 'checked' : '' ?>>
          <?= \App\Core\Lang::get('dine_in') ?>
        </label>
        <label>
          <input type="radio" name="order_type" value="takeaway" <?= ($preferredOrderType === 'takeaway') ? 'checked' : '' ?>>
          <?= \App\Core\Lang::get('takeaway') ?>
        </label>
      </div>

      <div class="receipt-divider"></div>

      <!-- Dynamic Cart Items List -->
      <div id="cart-empty-message" style="text-align: center; padding: 2rem 0; color: #888; font-size: 0.8rem; font-style: italic;">
        <?= \App\Core\Lang::get('cart_empty') ?>
      </div>
      <div class="receipt-items-scroll" id="receipt-items-list">
        <!-- Rendered by pos.js -->
      </div>

      <div class="receipt-divider"></div>

      <!-- Subtotal, Discount & Tax Summary -->
      <div class="receipt-totals">
        <div class="receipt-totals-row">
          <span><?= \App\Core\Lang::get('subtotal') ?></span>
          <span id="val-subtotal">0</span>
        </div>
        <div class="receipt-totals-row">
          <span><?= \App\Core\Lang::get('discount') ?></span>
          <span>0</span>
        </div>
        <div class="receipt-totals-row">
          <span><?= \App\Core\Lang::get('tax') ?></span>
          <span id="val-tax">0</span>
        </div>
      </div>

      <div class="receipt-divider"></div>

      <!-- Grand Total -->
      <div class="receipt-grand-total">
        <span class="lbl"><?= \App\Core\Lang::get('total') ?></span>
        <span class="amt" id="val-grand-total">Rp 0</span>
      </div>

      <!-- Payment Method Selection -->
      <div class="receipt-payment-opts">
        <label>
          <input type="radio" name="payment_method" value="cash" checked> <?= \App\Core\Lang::get('cash') ?>
        </label>
        <label>
          <input type="radio" name="payment_method" value="qris"> <?= \App\Core\Lang::get('qris') ?>
        </label>
      </div>

      <!-- Cash Tendered & Change -->
      <div class="receipt-cash-input-row" id="cash-input-container">
        <span><?= \App\Core\Lang::get('tendered') ?></span>
        <input type="number" id="input-cash-received" value="100000" step="1000">
      </div>
      <div class="receipt-change-row" id="cash-change-container">
        <span><?= \App\Core\Lang::get('change') ?></span>
        <span id="val-change">0</span>
      </div>

      <!-- Confirm Payment Button -->
      <button type="button" class="btn-konfirmasi-bayar" id="btn-confirm-checkout" onclick="submitCheckout()">
        <span><?= \App\Core\Lang::get('btn_confirm_pay') ?></span>
        <span>&rarr;</span>
      </button>

      <!-- Barcode Graphic -->
      <div class="receipt-barcode">
        <div class="barcode-stripes">||||| | |||| ||| ||||||| | ||||| ||||</div>
        <div class="barcode-sub"><?= \App\Core\Lang::get('academic_demo') ?></div>
      </div>

    </div>

  </aside>

</div>

<script src="/assets/js/pos.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>

