import React, { useState } from 'react'
import { Package, Plus, Edit2, AlertTriangle, CheckCircle, Search } from 'lucide-react'

export function ProductsView({ products, onUpdateStock, lang }) {
  const isEn = lang === 'en'
  const [searchTerm, setSearchTerm] = useState('')

  const filtered = products.filter(p => 
    p.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
    p.code.toLowerCase().includes(searchTerm.toLowerCase())
  )

  return (
    <div className="space-y-4">
      
      {/* Header */}
      <div className="flex flex-col sm:flex-row justify-between sm:items-center gap-3 pb-2 border-b border-[#D8D2C4]">
        <div>
          <h2 className="font-serif italic font-bold text-2xl text-[#103D32]">
            {isEn ? 'Product Inventory Management' : 'Kelola Stok & Menu Produk'}
          </h2>
          <p className="text-xs font-mono text-neutral-500">
            {isEn ? 'Admin panel: update prices, replenish stocks, and check margins' : 'Panel supervisor: pantau stok sisa, harga jual & margin profit'}
          </p>
        </div>

        <div className="flex items-center gap-2">
          <input 
            type="text" 
            placeholder={isEn ? 'Search menu...' : 'Cari menu / kode...'} 
            value={searchTerm}
            onChange={e => setSearchTerm(e.target.value)}
            className="border border-[#D8D2C4] bg-white rounded px-3 py-1.5 text-xs font-mono outline-none focus:border-[#103D32]"
          />
        </div>
      </div>

      {/* Table of Products */}
      <div className="bg-[#FFFCF6] border border-[#D8D2C4] rounded shadow-sm overflow-x-auto">
        <table className="w-full text-left text-xs font-mono">
          <thead className="bg-[#103D32] text-white uppercase text-[10px] tracking-wider">
            <tr>
              <th className="py-3 px-4">Kode</th>
              <th className="py-3 px-4">Nama Menu</th>
              <th className="py-3 px-4">Kategori</th>
              <th className="py-3 px-4">Harga Jual</th>
              <th className="py-3 px-4">Harga Modal (HPP)</th>
              <th className="py-3 px-4">Margin</th>
              <th className="py-3 px-4">Sisa Stok</th>
              <th className="py-3 px-4 text-center">Status</th>
            </tr>
          </thead>
          <tbody className="divide-y divide-[#D8D2C4]">
            {filtered.map(p => {
              const margin = p.price - p.cost_price
              const marginPct = Math.round((margin / p.price) * 100)
              const isLow = p.stock <= p.min_stock
              const isOut = p.stock === 0

              return (
                <tr key={p.id} className="hover:bg-[#F7F3EB] transition-colors">
                  <td className="py-3 px-4 font-bold text-neutral-600">{p.code}</td>
                  <td className="py-3 px-4 font-serif italic font-bold text-sm text-[#103D32]">
                    {p.name}
                  </td>
                  <td className="py-3 px-4 uppercase text-[10px] text-neutral-500">
                    {p.category_slug}
                  </td>
                  <td className="py-3 px-4 font-semibold">
                    Rp {new Intl.NumberFormat('id-ID').format(p.price)}
                  </td>
                  <td className="py-3 px-4 text-neutral-500">
                    Rp {new Intl.NumberFormat('id-ID').format(p.cost_price)}
                  </td>
                  <td className="py-3 px-4 text-emerald-700 font-bold">
                    {marginPct}% (+Rp {new Intl.NumberFormat('id-ID').format(margin)})
                  </td>
                  <td className="py-3 px-4">
                    <span className={`font-bold text-sm ${isOut ? 'text-red-600' : isLow ? 'text-amber-700' : 'text-[#103D32]'}`}>
                      {p.stock}
                    </span>
                    <span className="text-[10px] text-neutral-400 ml-1">/ min {p.min_stock}</span>
                  </td>
                  <td className="py-3 px-4 text-center">
                    {isOut ? (
                      <span className="bg-red-100 text-red-700 px-2 py-0.5 rounded text-[10px] font-bold">
                        HABIS
                      </span>
                    ) : isLow ? (
                      <span className="bg-amber-100 text-amber-800 px-2 py-0.5 rounded text-[10px] font-bold flex items-center justify-center gap-1">
                        <AlertTriangle size={11} /> MENIPIS
                      </span>
                    ) : (
                      <span className="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded text-[10px] font-bold">
                        TERSEDIA
                      </span>
                    )}
                  </td>
                </tr>
              )
            })}
          </tbody>
        </table>
      </div>

    </div>
  )
}

