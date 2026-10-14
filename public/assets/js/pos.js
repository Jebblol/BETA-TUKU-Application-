/**
 * TUKU POS — Client Side POS Engine
 * Mudah dimengerti untuk mahasiswa pemula HTML, CSS, JavaScript, dan PHP
 */

// State Keranjang Belanja (Shopping Cart)
const CartState = {
  items: [],
  orderType: 'dine_in',
  paymentMethod: 'cash',
  taxRate: 0.11, // PPN 11%
  cashReceived: 100000,
};

// Inisialisasi saat DOM siap
document.addEventListener('DOMContentLoaded', () => {
  // 1. Pulihkan preferensi order type dari radio button jika ada
  const savedType = document.querySelector('input[name="order_type"]:checked');
  if (savedType) {
    CartState.orderType = savedType.value;
  }

  // Event listener tombol Tambah Menu (+) di kartu produk
  document.querySelectorAll('.card-add-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const card = e.target.closest('.tuku-card');
      if (!card) return;

      const id = parseInt(card.dataset.id);
      const name = card.dataset.name;
      const price = parseFloat(card.dataset.price);
      const stock = parseInt(card.dataset.stock);

      if (stock <= 0) {
        alert('Maaf, stok menu ini sedang habis!');
        return;
      }

      addToCart(id, name, price, stock);
    });
  });

  // Event listener order type radio
  document.querySelectorAll('input[name="order_type"]').forEach(radio => {
    radio.addEventListener('change', (e) => {
      CartState.orderType = e.target.value;
      // Simpan preferensi di Cookie browser
      document.cookie = `tuku_order_type=${e.target.value}; path=/; max-age=2592000`;
    });
  });

  // Event listener payment method radio
  document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', (e) => {
      CartState.paymentMethod = e.target.value;
      togglePaymentInput();
      renderCart();
    });
  });

  // Event listener input nominal uang diterima
  const cashInput = document.getElementById('input-cash-received');
  if (cashInput) {
    cashInput.addEventListener('input', (e) => {
      CartState.cashReceived = parseFloat(e.target.value) || 0;
      updateCalculations();
    });
  }

  // Render awal keranjang
  renderCart();
});

/**
 * Tambah Item ke Keranjang
 */
function addToCart(id, name, price, maxStock) {
  const existing = CartState.items.find(item => item.id === id);

  if (existing) {
    if (existing.quantity >= maxStock) {
      alert(`Stok maksimal untuk ${name} hanya tersisa ${maxStock}!`);
      return;
    }
    existing.quantity++;
  } else {
    CartState.items.push({
      id: id,
      name: name,
      price: price,
      quantity: 1,
      maxStock: maxStock
    });
  }

  renderCart();
}

/**
 * Kurangi Qty Item
 */
function decreaseQty(id) {
  const existing = CartState.items.find(item => item.id === id);
  if (!existing) return;

  if (existing.quantity > 1) {
    existing.quantity--;
  } else {
    removeFromCart(id);
    return;
  }

  renderCart();
}

/**
 * Tambah Qty Item
 */
function increaseQty(id) {
  const existing = CartState.items.find(item => item.id === id);
  if (!existing) return;

  if (existing.quantity >= existing.maxStock) {
    alert(`Stok maksimal hanya ${existing.maxStock}!`);
    return;
  }

  existing.quantity++;
  renderCart();
}

/**
 * Hapus Item dari Keranjang
 */
function removeFromCart(id) {
  CartState.items = CartState.items.filter(item => item.id !== id);
  renderCart();
}

/**
 * Tampilkan / Sembunyikan Input Tunai saat pilih QRIS vs Tunai
 */
function togglePaymentInput() {
  const cashBox = document.getElementById('cash-input-container');
  const changeBox = document.getElementById('cash-change-container');
  if (CartState.paymentMethod === 'qris') {
    if (cashBox) cashBox.style.display = 'none';
    if (changeBox) changeBox.style.display = 'none';
  } else {
    if (cashBox) cashBox.style.display = 'flex';
    if (changeBox) changeBox.style.display = 'flex';
  }
}

/**
 * Format Mata Uang Rupiah (IDR)
 */
function formatRupiah(num) {
  return new Intl.NumberFormat('id-ID').format(num);
}

/**
 * Render Tampilan Struk Item & Kalkulasi
 */
function renderCart() {
  const listContainer = document.getElementById('receipt-items-list');
  const emptyState = document.getElementById('cart-empty-message');
  const checkoutBtn = document.getElementById('btn-confirm-checkout');

  if (!listContainer) return;

  if (CartState.items.length === 0) {
    listContainer.innerHTML = '';
    if (emptyState) emptyState.style.display = 'block';
    if (checkoutBtn) checkoutBtn.disabled = true;
    updateTotalsUI(0, 0, 0, 0);
    return;
  }

  if (emptyState) emptyState.style.display = 'none';
  if (checkoutBtn) checkoutBtn.disabled = false;

  let html = '';
  CartState.items.forEach(item => {
    const itemTotal = item.price * item.quantity;
    html += `
      <div class="receipt-item-row">
        <div class="receipt-item-title-row">
          <span>${item.name}</span>
          <span>${formatRupiah(itemTotal)}</span>
        </div>
        <div class="receipt-item-ctrl">
          <div class="qty-control-box">
            <button class="qty-btn" onclick="decreaseQty(${item.id})">-</button>
            <span class="qty-val">${item.quantity}</span>
            <button class="qty-btn" onclick="increaseQty(${item.id})">+</button>
          </div>
          <span>&times; Rp ${formatRupiah(item.price)}</span>
          <button class="receipt-item-delete" onclick="removeFromCart(${item.id})">hapus</button>
        </div>
      </div>
    `;
  });

  listContainer.innerHTML = html;
  updateCalculations();
}

/**
 * Hitung Subtotal, PPN 11%, Grand Total & Kembalian
 */
function updateCalculations() {
  const subtotal = CartState.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
  const tax = Math.round(subtotal * CartState.taxRate);
  const grandTotal = subtotal + tax;

  let cashInputVal = CartState.cashReceived;
  if (CartState.paymentMethod === 'qris') {
    cashInputVal = grandTotal;
  }

  const change = Math.max(0, cashInputVal - grandTotal);
  updateTotalsUI(subtotal, tax, grandTotal, change);
}

/**
 * Update UI Angka pada Struk
 */
function updateTotalsUI(subtotal, tax, grandTotal, change) {
  const elSubtotal = document.getElementById('val-subtotal');
  const elTax = document.getElementById('val-tax');
  const elGrandTotal = document.getElementById('val-grand-total');
  const elChange = document.getElementById('val-change');

  if (elSubtotal) elSubtotal.innerText = formatRupiah(subtotal);
  if (elTax) elTax.innerText = formatRupiah(tax);
  if (elGrandTotal) elGrandTotal.innerText = 'Rp ' + formatRupiah(grandTotal);
  if (elChange) elChange.innerText = formatRupiah(change);
}

/**
 * Eksekusi Konfirmasi Bayar & Kirim ke Server via Fetch API POST
 */
async function submitCheckout() {
  if (CartState.items.length === 0) {
    alert('Keranjang belanja masih kosong!');
    return;
  }

  const subtotal = CartState.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
  const tax = Math.round(subtotal * CartState.taxRate);
  const grandTotal = subtotal + tax;

  if (CartState.paymentMethod === 'cash' && CartState.cashReceived < grandTotal) {
    alert('Uang yang diterima kurang dari total belanja!');
    return;
  }

  const btn = document.getElementById('btn-confirm-checkout');
  btn.disabled = true;
  btn.innerText = 'Memproses Pesanan...';

  const payload = {
    customer_name: 'Tetangga',
    order_type: CartState.orderType,
    payment_method: CartState.paymentMethod,
    cash_received: CartState.paymentMethod === 'cash' ? CartState.cashReceived : grandTotal,
    discount: 0,
    items: CartState.items.map(i => ({
      id: i.id,
      quantity: i.quantity
    }))
  };

  try {
    const res = await fetch('/pos/checkout', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });

    const data = await res.json();

    if (data.status === 'success') {
      // Buka halaman struk transaksi
      window.location.href = `/receipt/${data.data.order_number}`;
    } else {
      alert('Gagal memproses transaksi: ' + data.message);
      btn.disabled = false;
      btn.innerHTML = `Konfirmasi bayar <span>&rarr;</span>`;
    }
  } catch (err) {
    alert('Terjadi kesalahan jaringan atau server.');
    btn.disabled = false;
    btn.innerHTML = `Konfirmasi bayar <span>&rarr;</span>`;
  }
}

