import React from 'react'
import { QRCodeSVG } from 'qrcode.react'
import { X, CheckCircle2 } from 'lucide-react'

export function PaymentModal({ isOpen, onClose, total, onSimulateSuccess }) {
  if (!isOpen) return null

  // Generate valid simulated QRIS string with amount
  const qrData = `00020101021226590016ID.CO.TUKUKOPISUSUKEMANG0118936009990000000001520458125303360540${total}5802ID5911TOKO KOPI TUKU6007JAKARTA62190115TK-ONLINE-DEMO6304`

  return (
    <div className="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 animate-in fade-in">
      <div className="bg-white rounded-lg shadow-2xl max-w-sm w-full p-6 text-center relative border border-neutral-200">
        
        {/* Close Button */}
        <button 
          onClick={onClose}
          className="absolute top-4 right-4 text-neutral-400 hover:text-neutral-700"
        >
          <X size={20} />
        </button>

        {/* Brand Header */}
        <div className="flex justify-center mb-3">
          <img src="/tuku-logo-transparent.png" alt="TUKU" className="w-20" />
        </div>
        <h3 className="font-serif italic font-bold text-xl text-[#103D32]">
          QRIS Pembayaran Tetangga
        </h3>
        <p className="text-xs text-neutral-500 font-mono mt-0.5">
          NMID: ID10200392819 • TOKO KOPI TUKU KEMANG
        </p>

        {/* QR Code Container */}
        <div className="bg-neutral-50 p-4 rounded-xl border border-neutral-200 inline-block my-4 shadow-inner">
          <QRCodeSVG 
            value={qrData}
            size={180}
            level="M"
            includeMargin={true}
          />
        </div>

        {/* Total Display */}
        <div className="bg-[#F7F3EB] p-2.5 rounded border border-[#D8D2C4] mb-4">
          <span className="text-xs text-neutral-600 block uppercase font-mono">Total Tagihan</span>
          <span className="font-serif italic font-bold text-2xl text-[#103D32]">
            Rp {new Intl.NumberFormat('id-ID').format(total)}
          </span>
        </div>

        <p className="text-xs text-neutral-500 mb-4">
          📱 Scan kode QR di atas menggunakan kamera smartphone atau aplikasi e-wallet apa saja (GoPay, OVO, BCA, Livin, ShopeePay) untuk demonstrasi.
        </p>

        {/* Quick Demo Simulator Buttons */}
        <div className="flex gap-2">
          <button
            onClick={onSimulateSuccess}
            className="flex-1 bg-[#103D32] hover:bg-[#174F40] text-white py-2.5 px-4 rounded text-xs font-bold font-serif italic flex items-center justify-center gap-1.5 shadow"
          >
            <CheckCircle2 size={16} />
            Simulasi Bayar Berhasil
          </button>
          <button
            onClick={onClose}
            className="bg-neutral-100 hover:bg-neutral-200 text-neutral-700 py-2.5 px-3 rounded text-xs font-medium"
          >
            Batal
          </button>
        </div>

      </div>
    </div>
  )
}

