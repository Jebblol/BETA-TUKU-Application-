import React, { useState } from 'react'
import { TrendingUp, Sparkles, AlertCircle, ArrowRight, Layers } from 'lucide-react'

export function ForecastView({ lang }) {
  const isEn = lang === 'en'
  const [method, setMethod] = useState('sma') // 'sma' (Simple Moving Average) or 'wma' (Weighted)

  const historicalData = [
    { day: 'Senin, 06 Okt', sales: 120, beans: 2.4, milk: 18 },
    { day: 'Selasa, 07 Okt', sales: 135, beans: 2.7, milk: 20 },
    { day: 'Rabu, 08 Okt', sales: 128, beans: 2.5, milk: 19 },
    { day: 'Kamis, 09 Okt', sales: 142, beans: 2.8, milk: 21 },
    { day: 'Jumat, 10 Okt', sales: 185, beans: 3.7, milk: 28 },
    { day: 'Sabtu, 11 Okt', sales: 210, beans: 4.2, milk: 32 },
    { day: 'Minggu, 12 Okt', sales: 195, beans: 3.9, milk: 29 },
  ]

  // Forecast calculation for next day (3-day moving average vs weighted)
  const last3 = [185, 210, 195]
  const forecastSma = Math.round((last3[0] + last3[1] + last3[2]) / 3)
  const forecastWma = Math.round((last3[0] * 1 + last3[1] * 2 + last3[2] * 3) / 6)
  const currentForecast = method === 'sma' ? forecastSma : forecastWma

  // Estimated ingredient needs
  const beansNeeded = (currentForecast * 0.02).toFixed(1) // 20g espresso bean per cup
  const milkNeeded = Math.round(currentForecast * 0.15) // 150ml milk per cup average

  return (
    <div className="space-y-6">
      
      {/* Header */}
      <div className="flex flex-col sm:flex-row justify-between sm:items-center gap-3 pb-2 border-b border-[#D8D2C4]">
        <div>
          <div className="flex items-center gap-2">
            <h2 className="font-serif italic font-bold text-2xl text-[#103D32]">
              {isEn ? 'Sales & Stock Demand Forecasting' : 'Prediksi Permintaan Bahan Baku & Penjualan'}
            </h2>
            <span className="bg-[#DCE7D8] text-[#103D32] text-[10px] font-mono px-2 py-0.5 rounded font-bold flex items-center gap-1">
              <Sparkles size={11} /> Moving Average
            </span>
          </div>
          <p className="text-xs font-mono text-neutral-500">
            {isEn ? 'Academic predictive algorithm calculating restock needs for tomorrow' : 'Algoritma Moving Average menghitung estimasi kebutuhan bahan esok hari'}
          </p>
        </div>

        {/* Algorithm switch */}
        <div className="flex bg-[#FFFCF6] border border-[#D8D2C4] p-1 rounded font-mono text-xs">
          <button
            onClick={() => setMethod('sma')}
            className={`px-3 py-1 rounded transition-colors ${
              method === 'sma' ? 'bg-[#103D32] text-white font-bold' : 'text-neutral-600 hover:text-black'
            }`}
          >
            SMA (3 Hari)
          </button>
          <button
            onClick={() => setMethod('wma')}
            className={`px-3 py-1 rounded transition-colors ${
              method === 'wma' ? 'bg-[#103D32] text-white font-bold' : 'text-neutral-600 hover:text-black'
            }`}
          >
            WMA (Berbobot)
          </button>
        </div>
      </div>

      {/* Main Forecast Highlight Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        
        <div className="bg-[#103D32] text-white p-5 rounded shadow-lg relative overflow-hidden">
          <div className="text-[10px] font-mono uppercase tracking-widest text-emerald-200 mb-1">
            {isEn ? 'Forecasted Cup Sales Tomorrow' : 'Estimasi Cup Terjual Besok'}
          </div>
          <div className="font-serif italic font-extrabold text-4xl text-amber-200">
            ~{currentForecast} <span className="text-lg font-normal text-white">cup</span>
          </div>
          <p className="text-[11px] font-mono text-emerald-100/80 mt-2">
            {method === 'sma' 
              ? 'Dihitung dengan rumus SMA: (Jumat + Sabtu + Minggu) / 3' 
              : 'Dihitung dengan WMA: Bobot hari terdekat lebih tinggi'}
          </p>
        </div>

        <div className="bg-[#FFFCF6] border border-[#D8D2C4] p-5 rounded shadow-sm">
          <div className="text-[10px] font-mono uppercase tracking-widest text-neutral-500 mb-1">
            {isEn ? 'Coffee Beans Needed' : 'Kebutuhan Biji Kopi (Beans)'}
          </div>
          <div className="font-serif italic font-extrabold text-3xl text-[#103D32]">
            {beansNeeded} <span className="text-sm font-mono text-neutral-600 font-normal">kg</span>
          </div>
          <p className="text-[11px] font-mono text-neutral-500 mt-2">
            Rasio: 20g biji kopi per takaran shot espresso standar TUKU.
          </p>
        </div>

        <div className="bg-[#FFFCF6] border border-[#D8D2C4] p-5 rounded shadow-sm">
          <div className="text-[10px] font-mono uppercase tracking-widest text-neutral-500 mb-1">
            {isEn ? 'Fresh Milk Estimate' : 'Estimasi Susu Segar (Fresh Milk)'}
          </div>
          <div className="font-serif italic font-extrabold text-3xl text-[#103D32]">
            {milkNeeded} <span className="text-sm font-mono text-neutral-600 font-normal">liter</span>
          </div>
          <p className="text-[11px] font-mono text-neutral-500 mt-2">
            Rasio rata-rata 150ml per cup kopi susu & matcha latte.
          </p>
        </div>

      </div>

      {/* Historical Data Table */}
      <div className="bg-[#FFFCF6] border border-[#D8D2C4] rounded p-5 shadow-sm">
        <h3 className="font-serif italic font-bold text-lg text-[#103D32] mb-3">
          {isEn ? 'Historical 7-Day Sales Trend & Dataset' : 'Data Penjualan Historis 7 Hari Terakhir'}
        </h3>
        
        <div className="overflow-x-auto">
          <table className="w-full text-left font-mono text-xs">
            <thead className="bg-[#F7F3EB] border-b border-[#D8D2C4] uppercase text-[10px] text-neutral-600">
              <tr>
                <th className="py-2.5 px-3">Hari & Tanggal</th>
                <th className="py-2.5 px-3">Total Cup Terjual</th>
                <th className="py-2.5 px-3">Biji Kopi Terpakai</th>
                <th className="py-2.5 px-3">Susu Terpakai</th>
                <th className="py-2.5 px-3 text-right">Keterangan</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-[#D8D2C4]">
              {historicalData.map((row, i) => (
                <tr key={i} className="hover:bg-[#F7F3EB]">
                  <td className="py-2.5 px-3 font-semibold text-neutral-800">{row.day}</td>
                  <td className="py-2.5 px-3 font-bold text-[#103D32]">{row.sales} cup</td>
                  <td className="py-2.5 px-3 text-neutral-600">{row.beans} kg</td>
                  <td className="py-2.5 px-3 text-neutral-600">{row.milk} L</td>
                  <td className="py-2.5 px-3 text-right text-[10px] text-neutral-500">
                    {row.sales > 200 ? '🔥 Weekend High' : 'Normal'}
                  </td>
                </tr>
              ))}
              <tr className="bg-[#DCE7D8] font-bold text-[#103D32]">
                <td className="py-2.5 px-3">Target Esok (Prediksi {method.toUpperCase()})</td>
                <td className="py-2.5 px-3">{currentForecast} cup</td>
                <td className="py-2.5 px-3">{beansNeeded} kg</td>
                <td className="py-2.5 px-3">{milkNeeded} L</td>
                <td className="py-2.5 px-3 text-right text-[10px] uppercase">Rekomendasi Siap Stok</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  )
}

