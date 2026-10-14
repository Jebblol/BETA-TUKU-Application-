<?php
// app/Views/orders/receipt.php
// Struk Pembayaran Cetak (Printable Thermal Receipt)
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Struk #<?= htmlspecialchars($order['order_number']) ?> — TUKU</title>
  <style>
    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, monospace;
      background: #f0eee9;
      display: flex;
      justify-content: center;
      padding: 2rem;
    }
    .receipt-container {
      width: 320px;
      background: #fff;
      padding: 1.5rem;
      border: 1px solid #ddd;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .text-center { text-align: center; }
    .brand-title {
      font-family: Georgia, serif;
      font-style: italic;
      font-size: 2rem;
      font-weight: bold;
    }
    .meta-text {
      font-size: 0.7rem;
      color: #555;
      text-transform: uppercase;
      font-family: monospace;
    }
    .divider {
      border-bottom: 1px dashed #999;
      margin: 0.8rem 0;
    }
    .receipt-item {
      display: flex;
      justify-content: space-between;
      font-size: 0.8rem;
      margin-bottom: 0.4rem;
    }
    .total-row {
      display: flex;
      justify-content: space-between;
      font-size: 0.85rem;
      font-family: monospace;
      margin-bottom: 0.3rem;
    }
    .grand-total {
      font-size: 1.2rem;
      font-weight: bold;
      margin-top: 0.5rem;
    }
    .btn-action-bar {
      margin-top: 1.5rem;
      display: flex;
      gap: 0.5rem;
    }
    .btn {
      flex: 1;
      padding: 0.6rem;
      border: none;
      background: #103D32;
      color: #fff;
      cursor: pointer;
      font-weight: bold;
      text-align: center;
      text-decoration: none;
      font-size: 0.8rem;
    }
    @media print {
      body { background: #fff; padding: 0; }
      .receipt-container { box-shadow: none; border: none; width: 100%; }
      .btn-action-bar { display: none; }
    }
  </style>
</head>
<body>

  <div class="receipt-container">
    <div class="text-center">
      <img src="/assets/images/tuku-logo-transparent.png" alt="TUKU Logo" style="width: 100px; height: auto; margin-bottom: 0.5rem;">
      <div class="meta-text">OUTLET KEMANG &bull; JAKARTA</div>
      <div class="meta-text">NO: <?= htmlspecialchars($order['order_number']) ?></div>
      <div class="meta-text"><?= date('d/m/Y H:i:s', strtotime($order['created_at'])) ?></div>
      <div class="meta-text">KASIR: <?= htmlspecialchars($order['cashier_name']) ?></div>
      <div class="meta-text">TIPE: <?= strtoupper($order['order_type']) ?></div>
    </div>

    <div class="divider"></div>

    <?php foreach ($order['items'] as $item): ?>
      <div class="receipt-item">
        <div>
          <div><strong><?= htmlspecialchars($item['product_name']) ?></strong></div>
          <div style="font-size: 0.7rem; color: #666;"><?= $item['quantity'] ?> &times; Rp <?= number_format($item['unit_price'], 0, ',', '.') ?></div>
        </div>
        <div style="font-family: monospace; font-weight: bold;">
          Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
        </div>
      </div>
    <?php endforeach; ?>

    <div class="divider"></div>

    <div class="total-row">
      <span>SUBTOTAL</span>
      <span>Rp <?= number_format($order['subtotal'], 0, ',', '.') ?></span>
    </div>
    <div class="total-row">
      <span>DISKON</span>
      <span>Rp <?= number_format($order['discount'], 0, ',', '.') ?></span>
    </div>
    <div class="total-row">
      <span>PPN 11%</span>
      <span>Rp <?= number_format($order['tax'], 0, ',', '.') ?></span>
    </div>

    <div class="divider"></div>

    <div class="total-row grand-total">
      <span>TOTAL</span>
      <span>Rp <?= number_format($order['total'], 0, ',', '.') ?></span>
    </div>

    <div class="total-row" style="margin-top: 0.5rem;">
      <span>METODE</span>
      <span><?= strtoupper($order['payment_method']) ?></span>
    </div>
    <div class="total-row">
      <span>DITERIMA</span>
      <span>Rp <?= number_format($order['cash_received'], 0, ',', '.') ?></span>
    </div>
    <div class="total-row">
      <span>KEMBALIAN</span>
      <span>Rp <?= number_format($order['change_amount'], 0, ',', '.') ?></span>
    </div>

    <div class="divider"></div>

    <div class="text-center" style="margin-top: 1rem;">
      <div style="font-family: monospace; font-size: 1.1rem; letter-spacing: 2px;">|||| | |||||| || |||||</div>
      <div class="meta-text" style="margin-top: 0.3rem;">TERIMA KASIH, TETANGGA!</div>
      <div class="meta-text" style="font-size: 0.55rem; color: #999;">SIMULASI AKADEMIK &bull; TUKU POS</div>
    </div>

    <div class="btn-action-bar">
      <button class="btn" onclick="window.print()">Cetak Struk</button>
      <a href="/pos" class="btn" style="background: #555;">Kembali Kasir</a>
    </div>

  </div>

</body>
</html>

