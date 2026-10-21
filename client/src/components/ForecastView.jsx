import React, { useState } from 'react'
import { 
  TrendingUp, 
  Sparkles, 
  AlertCircle, 
  ArrowRight, 
  Layers, 
  Bot, 
  Loader2, 
  CheckCircle2, 
  Lightbulb, 
  Clock, 
  PackageCheck,
  RefreshCw
} from 'lucide-react'
import { generateGeminiForecast, isGeminiConfigured } from '../lib/gemini'

export function ForecastView({ lang }) {
  const isEn = lang === 'en'
  const [method, setMethod] = useState('sma') // 'sma' (Simple Moving Average) or 'wma' (Weighted)
  const [aiReport, setAiReport] = useState(null)
  const [isLoadingAi, setIsLoadingAi] = useState(false)
  const [aiError, setAiError] = useState('')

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

  const handleRunGeminiAnalysis = async () => {
    setIsLoadingAi(true)
    setAiError('')
    try {
      const result = await generateGeminiForecast({
        historicalData,
        currentForecast,
        beansNeeded,
        milkNeeded,
        lang
      })
      setAiReport(result)
    } catch (err) {
      console.error('Gemini forecast error:', err)
      setAiError(err.message || 'Gagal memproses prediksi Gemini AI.')
    } finally {
      setIsLoadingAi(false)
    }
  }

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
              <Sparkles size={11} /> Moving Average + Gemini AI
            </span>
          </div>
          <p className="text-xs font-mono text-neutral-500">
            {isEn 
              ? 'Combining mathematical Moving Average with Google Gemini LLM for predictive inventory procurement' 
              : 'Kombinasi rumus Moving Average & Generative AI Google Gemini untuk perencanaan stok cerdas'}
          </p>
        </div>

        {/* Algorithm switch */}
        <div className="flex items-center gap-2">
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

      {/* GEMINI AI DEEP-ANALYSIS SECTION */}
      <div className="bg-gradient-to-br from-[#103D32] to-[#174F40] text-white p-5 sm:p-6 rounded-lg shadow-xl border border-emerald-700/50 relative overflow-hidden">
        
        {/* Subtle background glow */}
        <div className="absolute -top-12 -right-12 w-48 h-48 bg-emerald-400/10 rounded-full blur-2xl pointer-events-none" />

        <div className="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-4 relative z-10">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center border border-white/20 text-amber-300">
              <Bot size={22} />
            </div>
            <div>
              <div className="flex items-center gap-2">
                <h3 className="font-serif italic font-bold text-xl text-white">
                  Google Gemini AI Demand Analysis
                </h3>
                <span className="bg-amber-400 text-[#103D32] text-[9px] font-mono font-bold uppercase px-2 py-0.5 rounded">
                  Live AI Engine
                </span>
              </div>
              <p className="text-xs font-mono text-emerald-100/70">
                {isEn 
                  ? 'Intelligent demand forecasting, rush-hour timeline & procurement optimization' 
                  : 'Analisis cerdas proyeksi transaksi, jam ramai outlet, dan pengadaan bahan baku'}
              </p>
            </div>
          </div>

          <button
            onClick={handleRunGeminiAnalysis}
            disabled={isLoadingAi}
            className="bg-[#DCE7D8] hover:bg-white text-[#103D32] px-4 py-2.5 rounded font-serif italic font-bold text-xs uppercase flex items-center justify-center gap-2 shadow-md transition-all disabled:opacity-50 disabled:cursor-not-allowed self-start sm:self-auto"
          >
            {isLoadingAi ? (
              <>
                <Loader2 size={16} className="animate-spin text-[#103D32]" />
                <span>{isEn ? 'Analyzing...' : 'Menganalisis Data...'}</span>
              </>
            ) : (
              <>
                <Sparkles size={16} className="text-[#103D32]" />
                <span>{aiReport ? (isEn ? 'Regenerate Analysis' : 'Perbarui Analisis Gemini') : (isEn ? 'Generate AI Insights' : 'Mulai Analisis Gemini AI')}</span>
              </>
            )}
          </button>
        </div>

        {/* Error notification */}
        {aiError && (
          <div className="bg-rose-950/70 border border-rose-500/50 text-rose-200 text-xs p-3 rounded font-mono mb-4 flex items-start gap-2">
            <AlertCircle size={16} className="shrink-0 mt-0.5 text-rose-400" />
            <div>
              <div className="font-bold">Gagal Menghubungi Gemini:</div>
              <div>{aiError}</div>
              <div className="text-[10px] text-rose-300/80 mt-1">
                Periksa apakah kuota API aktif dan VITE_GEMINI_API_KEY terisi dengan benar di client/.env
              </div>
            </div>
          </div>
        )}

        {/* AI Results Card */}
        {aiReport && (
          <div className="bg-black/20 backdrop-blur-sm border border-white/10 rounded-lg p-5 mt-4 space-y-4 text-xs font-mono">
            
            {/* Top Summary & Confidence */}
            <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 border-b border-white/10 pb-3">
              <div className="font-serif italic text-base text-amber-200 font-semibold leading-relaxed">
                "{aiReport.summary}"
              </div>
              <div className="bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 px-2.5 py-1 rounded text-[11px] font-bold shrink-0">
                Confidence: {aiReport.confidence_score || 94}%
              </div>
            </div>

            {/* Metrics Breakdown Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              
              {/* Box 1: Range & Peak Hours */}
              <div className="bg-white/5 border border-white/10 p-3.5 rounded">
                <div className="text-[10px] uppercase tracking-wider text-emerald-300 font-bold mb-1.5 flex items-center gap-1.5">
                  <TrendingUp size={14} /> Estimasi Range & Jam Ramai
                </div>
                <div className="text-white text-sm font-bold font-serif mb-1">
                  Target Cup: {aiReport.predicted_cups_range}
                </div>
                <div className="text-emerald-100/80 text-[11px] leading-relaxed flex items-start gap-1.5 mt-2">
                  <Clock size={13} className="shrink-0 text-amber-300 mt-0.5" />
                  <span>{aiReport.rush_hour_prediction}</span>
                </div>
              </div>

              {/* Box 2: Raw Material Restock */}
              <div className="bg-white/5 border border-white/10 p-3.5 rounded">
                <div className="text-[10px] uppercase tracking-wider text-amber-300 font-bold mb-1.5 flex items-center gap-1.5">
                  <PackageCheck size={14} /> Rekomendasi Restock Bahan Baku
                </div>
                <ul className="space-y-1.5 text-neutral-200 text-[11px]">
                  {aiReport.raw_materials_advice?.map((item, idx) => (
                    <li key={idx} className="flex items-start gap-1.5">
                      <span className="text-emerald-400 font-bold">•</span>
                      <span>{item}</span>
                    </li>
                  ))}
                </ul>
              </div>

            </div>

            {/* Operational Barista Advice */}
            {aiReport.operational_tips && (
              <div className="bg-emerald-900/30 border border-emerald-600/30 p-3.5 rounded">
                <div className="text-[10px] uppercase tracking-wider text-emerald-300 font-bold mb-1.5 flex items-center gap-1.5">
                  <Lightbulb size={14} className="text-amber-300" /> Tips Efisiensi Operasional Barista TUKU
                </div>
                <ul className="grid grid-cols-1 md:grid-cols-2 gap-2 text-[11px] text-emerald-100">
                  {aiReport.operational_tips.map((tip, idx) => (
                    <li key={idx} className="flex items-start gap-1.5 bg-black/20 p-2 rounded">
                      <CheckCircle2 size={13} className="shrink-0 text-emerald-400 mt-0.5" />
                      <span>{tip}</span>
                    </li>
                  ))}
                </ul>
              </div>
            )}

            <div className="text-[10px] text-emerald-200/50 text-right pt-1 font-mono">
              Model: Google Gemini 1.5 &bull; Real-time inference
            </div>

          </div>
        )}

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

