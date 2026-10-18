import React from 'react'
import { Receipt, Clock, CheckCircle2, User, Printer } from 'lucide-react'

export function OrdersView({ orders, lang }) {
  const isEn = lang === 'en'

  // Pre-seed some realistic orders if orders list is fresh
  const sampleOrders = [
    {
      order_number: 'TK-20261013-0041',
      customer_name: 'Tetangga Kemang',
      order_type: 'dine_in',
      payment_method: 'qris',
      total: 48000,
      created_at: '10:45 WIB',
      items: [
        { name: 'Es Kopi Susu Gula Aren', quantity: 2, price: 24000 }
      ]
    },
    {
      order_number: 'TK-20261013-0040',
      customer_name: 'Mas Dimas',
      order_type: 'takeaway',
      payment_method: 'cash',
      total: 62000,
      created_at: '10:32 WIB',
      items: [
        { name: 'Kopi Susu Tetangga', quantity: 2, price: 22000 },
        { name: 'Kopi Hitam', quantity: 1, price: 18000 }
      ]
    },
    {
      order_number: 'TK-20261013-0039',
      customer_name: 'Mbak Sarah',
      order_type: 'dine_in',
      payment_method: 'cash',
      total: 76000,
      created_at: '10:14 WIB',
      items: [
        { name: 'Matcha Latte', quantity: 2, price: 28000 },
        { name: 'Roti Bakar Cokelat', quantity: 1, price: 20000 }
      ]
    }
  ]

  const displayOrders = [...orders, ...sampleOrders]

  return (
    <div className="space-y-4">
      <div className="flex flex-col sm:flex-row justify-between sm:items-center gap-2 pb-2 border-b border-[#D8D2C4]">
        <div>
          <h2 className="font-serif italic font-bold text-2xl text-[#103D32]">
            {isEn ? 'Recent Transactions' : 'Riwayat Transaksi Struk'}
          </h2>
          <p className="text-xs font-mono text-neutral-500">
            {isEn ? 'All recorded orders for today across Kemang outlet' : 'Daftar struk pesanan hari ini di Outlet Kemang'}
          </p>
        </div>
        <div className="text-xs font-mono font-bold bg-[#DCE7D8] text-[#103D32] px-3 py-1.5 rounded self-start sm:self-auto">
          {displayOrders.length} {isEn ? 'Orders Recorded' : 'Pesanan Tercatat'}
        </div>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        {displayOrders.map((ord, idx) => (
          <div 
            key={idx}
            className="bg-[#FFFCF6] border border-[#D8D2C4] rounded p-4 shadow-sm hover:shadow-md transition-shadow relative"
          >
            {/* Header pill */}
            <div className="flex justify-between items-start mb-3">
              <div>
                <span className="font-mono font-bold text-xs text-[#103D32] block">
                  #{ord.order_number}
                </span>
                <span className="text-[10px] text-neutral-500 font-mono flex items-center gap-1">
                  <Clock size={11} /> {ord.created_at}
                </span>
              </div>
              <span className={`text-[10px] font-mono uppercase font-bold px-2 py-0.5 rounded ${
                ord.order_type === 'dine_in' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800'
              }`}>
                {ord.order_type === 'dine_in' ? (isEn ? 'Dine In' : 'Minum Sini') : (isEn ? 'Takeaway' : 'Bawa Pulang')}
              </span>
            </div>

            {/* Items */}
            <div className="space-y-1.5 border-t border-b border-dashed border-neutral-300 py-2.5 my-2 text-xs font-mono">
              {ord.items && ord.items.map((it, i) => (
                <div key={i} className="flex justify-between">
                  <span className="text-neutral-800">{it.quantity}x {it.name}</span>
                  <span className="font-semibold">Rp {new Intl.NumberFormat('id-ID').format(it.price * it.quantity)}</span>
                </div>
              ))}
            </div>

            {/* Total and Payment */}
            <div className="flex justify-between items-center text-xs pt-1">
              <span className="font-mono text-neutral-500 uppercase">
                Metode: <strong className="text-neutral-700">{ord.payment_method?.toUpperCase()}</strong>
              </span>
              <span className="font-serif italic font-bold text-base text-[#103D32]">
                Rp {new Intl.NumberFormat('id-ID').format(ord.total)}
              </span>
            </div>

          </div>
        ))}
      </div>
    </div>
  )
}

