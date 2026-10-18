import React from 'react'
import { TrendingUp, DollarSign, ShoppingBag, Users, Calendar, ArrowUpRight } from 'lucide-react'

export function DashboardView({ orders, products, lang }) {
  const isEn = lang === 'en'

  // Calculate quick metrics
  const totalRevenue = orders.reduce((sum, o) => sum + (o.total || 0), 0) + 1450000 // base demo revenue
  const totalTransactions = orders.length + 58
  const avgBasket = Math.round(totalRevenue / totalTransactions)
  const lowStockCount = products.filter(p => p.stock <= p.min_stock).length

  return (
    <div className="space-y-6">
      
      {/* Metric Cards Header */}
      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        
        {/* Card 1 */}
        <div className="bg-[#FFFCF6] border border-[#D8D2C4] p-4 rounded shadow-sm">
          <div className="flex justify-between items-start text-neutral-500 mb-2">
            <span className="text-xs font-mono uppercase font-bold tracking-wider">
              {isEn ? 'Total Revenue' : 'Omset Hari Ini'}
            </span>
            <div className="p-1.5 bg-[#DCE7D8] text-[#103D32] rounded">
              <DollarSign size={16} />
            </div>
          </div>
          <div className="font-serif italic font-extrabold text-2xl text-[#103D32]">
            Rp {new Intl.NumberFormat('id-ID').format(totalRevenue)}
          </div>
          <div className="text-[11px] text-emerald-700 font-mono flex items-center gap-1 mt-1 font-semibold">
            <ArrowUpRight size={14} /> +14.2% {isEn ? 'vs yesterday' : 'dibanding kemarin'}
          </div>
        </div>

        {/* Card 2 */}
        <div className="bg-[#FFFCF6] border border-[#D8D2C4] p-4 rounded shadow-sm">
          <div className="flex justify-between items-start text-neutral-500 mb-2">
            <span className="text-xs font-mono uppercase font-bold tracking-wider">
              {isEn ? 'Total Orders' : 'Jumlah Transaksi'}
            </span>
            <div className="p-1.5 bg-[#DCE7D8] text-[#103D32] rounded">
              <ShoppingBag size={16} />
            </div>
          </div>
          <div className="font-serif italic font-extrabold text-2xl text-[#103D32]">
            {totalTransactions} <span className="text-xs font-mono text-neutral-500 font-normal">struk</span>
          </div>
          <div className="text-[11px] text-neutral-500 font-mono mt-1">
            Outlet Kemang • Shift Pagi & Siang
          </div>
        </div>

        {/* Card 3 */}
        <div className="bg-[#FFFCF6] border border-[#D8D2C4] p-4 rounded shadow-sm">
          <div className="flex justify-between items-start text-neutral-500 mb-2">
            <span className="text-xs font-mono uppercase font-bold tracking-wider">
              {isEn ? 'Avg Basket Size' : 'Rata-rata Struk'}
            </span>
            <div className="p-1.5 bg-[#DCE7D8] text-[#103D32] rounded">
              <TrendingUp size={16} />
            </div>
          </div>
          <div className="font-serif italic font-extrabold text-2xl text-[#103D32]">
            Rp {new Intl.NumberFormat('id-ID').format(avgBasket)}
          </div>
          <div className="text-[11px] text-neutral-500 font-mono mt-1">
            ~2.4 cup {isEn ? 'per transaction' : 'per struk'}
          </div>
        </div>

        {/* Card 4 */}
        <div className="bg-[#FFFCF6] border border-[#D8D2C4] p-4 rounded shadow-sm">
          <div className="flex justify-between items-start text-neutral-500 mb-2">
            <span className="text-xs font-mono uppercase font-bold tracking-wider">
              {isEn ? 'Stock Alert' : 'Peringatan Stok'}
            </span>
            <div className={`p-1.5 rounded ${lowStockCount > 0 ? 'bg-amber-100 text-amber-800' : 'bg-[#DCE7D8] text-[#103D32]'}`}>
              <Users size={16} />
            </div>
          </div>
          <div className="font-serif italic font-extrabold text-2xl text-amber-800">
            {lowStockCount} <span className="text-xs font-mono text-neutral-500 font-normal">{isEn ? 'items low' : 'menu menipis'}</span>
          </div>
          <div className="text-[11px] text-amber-700 font-mono mt-1 font-semibold">
            {lowStockCount > 0 ? (isEn ? 'Reorder needed soon' : 'Segera restock bahan') : 'Semua stok aman'}
          </div>
        </div>

      </div>

      {/* Hourly Sales Graph & Best Sellers */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {/* Sales Chart Mockup */}
        <div className="lg:col-span-2 bg-[#FFFCF6] border border-[#D8D2C4] p-5 rounded shadow-sm">
          <h3 className="font-serif italic font-bold text-lg text-[#103D32] mb-1">
            {isEn ? 'Sales Peak Hours (Outlet Kemang)' : 'Tren Penjualan Jam Ramai'}
          </h3>
          <p className="text-xs font-mono text-neutral-500 mb-6">
            {isEn ? 'Hourly order count throughout current business day' : 'Frekuensi transaksi per jam operasional'}
          </p>

          {/* Simple Visual Bar Chart */}
          <div className="flex items-end justify-between h-48 pt-6 px-2 border-b border-neutral-300 font-mono text-[10px] text-neutral-600">
            {[
              { time: '07:00', val: 35, count: 14 },
              { time: '08:00', val: 75, count: 32 },
              { time: '09:00', val: 95, count: 48 },
              { time: '10:00', val: 60, count: 26 },
              { time: '11:00', val: 45, count: 19 },
              { time: '12:00', val: 85, count: 41 },
              { time: '13:00', val: 70, count: 30 },
              { time: '14:00', val: 50, count: 22 },
              { time: '15:00', val: 65, count: 28 },
              { time: '16:00', val: 80, count: 36 },
            ].map((bar, i) => (
              <div key={i} className="flex flex-col items-center gap-1 group flex-1">
                <span className="opacity-0 group-hover:opacity-100 transition-opacity font-bold text-[9px] text-[#103D32]">
                  {bar.count}
                </span>
                <div 
                  style={{ height: `${bar.val}%` }} 
                  className={`w-4 sm:w-6 rounded-t transition-all ${
                    bar.val > 80 ? 'bg-[#103D32]' : 'bg-[#DCE7D8] group-hover:bg-[#174F40]'
                  }`}
                />
                <span className="text-[9px] mt-1">{bar.time}</span>
              </div>
            ))}
          </div>
          <div className="text-[10px] text-neutral-500 font-mono text-center mt-3">
            ☕ {isEn ? 'Peak demand between 08:30 - 09:30 AM (Morning rush)' : 'Puncak pesanan antara 08:30 - 09:30 WIB (Jam Berangkat Kantor)'}
          </div>
        </div>

        {/* Top 5 Best Sellers */}
        <div className="bg-[#FFFCF6] border border-[#D8D2C4] p-5 rounded shadow-sm">
          <h3 className="font-serif italic font-bold text-lg text-[#103D32] mb-1">
            {isEn ? 'Top Sold Menus' : 'Menu Paling Laris'}
          </h3>
          <p className="text-xs font-mono text-neutral-500 mb-4">
            {isEn ? 'Best performing items today' : 'Berdasarkan volume cup terjual'}
          </p>

          <div className="space-y-3 font-mono text-xs">
            {[
              { name: 'Es Kopi Susu Gula Aren', sold: 48, pct: 45 },
              { name: 'Kopi Susu Tetangga', sold: 34, pct: 32 },
              { name: 'Roti Bakar Cokelat', sold: 22, pct: 20 },
              { name: 'Matcha Latte', sold: 18, pct: 16 },
              { name: 'Es Teh Tarik', sold: 14, pct: 12 },
            ].map((item, idx) => (
              <div key={idx} className="border-b border-dashed border-neutral-200 pb-2">
                <div className="flex justify-between font-serif italic font-bold text-[#103D32]">
                  <span>{idx + 1}. {item.name}</span>
                  <span className="font-mono text-xs text-neutral-700">{item.sold} cup</span>
                </div>
                <div className="w-full bg-neutral-200 h-1.5 rounded-full mt-1.5 overflow-hidden">
                  <div style={{ width: `${item.pct}%` }} className="bg-[#103D32] h-full rounded-full" />
                </div>
              </div>
            ))}
          </div>
        </div>

      </div>

    </div>
  )
}

