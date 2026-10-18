import React, { useState } from 'react'

export function LoginScreen({ onLoginSuccess }) {
  const [username, setUsername] = useState('')
  const [password, setPassword] = useState('')
  const [error, setError] = useState('')

  const handleLogin = (e) => {
    e.preventDefault()
    if (username === 'admin' && password === 'admin123') {
      const user = { username: 'admin', name: 'Admin TUKU', role: 'admin' }
      localStorage.setItem('tuku_user', JSON.stringify(user))
      onLoginSuccess(user)
    } else if (username === 'kasir' && password === 'kasir123') {
      const user = { username: 'kasir', name: 'Rina P.', role: 'cashier' }
      localStorage.setItem('tuku_user', JSON.stringify(user))
      onLoginSuccess(user)
    } else {
      setError('Username atau kata sandi tidak valid!')
    }
  }

  const fillDemo = (user, pass) => {
    setUsername(user)
    setPassword(pass)
    setError('')
  }

  return (
    <div className="min-h-screen bg-[#F7F3EB] flex flex-col items-center justify-center p-4 text-[#1A1A1A]">
      {/* Background aesthetic touches */}
      <div className="max-w-md w-full bg-[#FFFCF6] border border-[#D8D2C4] shadow-2xl rounded p-6 sm:p-8 relative">
        
        {/* Vintage Top Outlet Stamp */}
        <div className="text-center pb-4 mb-4 border-b border-[#D8D2C4]">
          <img 
            src="/tuku-logo-transparent.png" 
            alt="Toko Kopi TUKU" 
            className="w-28 mx-auto mb-2"
          />
          <h2 className="font-serif italic font-bold text-2xl text-[#103D32]">
            Toko Kopi TUKU
          </h2>
          <p className="text-[11px] font-mono uppercase tracking-widest text-neutral-500 mt-1">
            Sistem Kasir &bull; POS Kemang Outlet
          </p>
        </div>

        {error && (
          <div className="bg-red-50 border border-red-200 text-red-700 text-xs py-2 px-3 rounded mb-4 text-center font-mono">
            {error}
          </div>
        )}

        <form onSubmit={handleLogin} className="space-y-4">
          <div>
            <label className="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-1 font-mono">
              Username
            </label>
            <input 
              type="text" 
              value={username} 
              onChange={e => setUsername(e.target.value)}
              placeholder="Masukkan username (cth: admin / kasir)"
              required 
              className="w-full border border-neutral-300 rounded px-3 py-2 text-sm bg-white outline-none focus:border-[#103D32] transition-colors font-mono"
            />
          </div>

          <div>
            <label className="block text-xs font-bold uppercase tracking-wider text-neutral-700 mb-1 font-mono">
              Kata Sandi
            </label>
            <input 
              type="password" 
              value={password} 
              onChange={e => setPassword(e.target.value)}
              placeholder="••••••••"
              required 
              className="w-full border border-neutral-300 rounded px-3 py-2 text-sm bg-white outline-none focus:border-[#103D32] transition-colors"
            />
          </div>

          <button
            type="submit"
            className="w-full bg-[#103D32] hover:bg-[#174F40] text-white py-2.5 rounded text-sm font-serif italic font-bold shadow-md transition-colors mt-2"
          >
            Masuk ke POS TUKU &rarr;
          </button>
        </form>

        {/* Demo Fast Pick / Hint */}
        <div className="mt-6 pt-4 border-t border-dashed border-[#D8D2C4]">
          <span className="text-[11px] font-mono uppercase tracking-wider text-neutral-500 block mb-2 font-semibold">
            Pilih Cepat Akun Demo:
          </span>
          <div className="grid grid-cols-2 gap-2">
            <button
              type="button"
              onClick={() => fillDemo('admin', 'admin123')}
              className="bg-[#DCE7D8] text-[#103D32] hover:bg-[#cbe0c5] py-2 px-3 rounded text-xs font-mono font-bold border border-emerald-300/60 text-left transition-colors"
            >
              <div className="font-bold">👑 Admin</div>
              <div className="text-[10px] text-neutral-600 font-normal">admin / admin123</div>
            </button>
            <button
              type="button"
              onClick={() => fillDemo('kasir', 'kasir123')}
              className="bg-[#F7F3EB] border border-[#D8D2C4] hover:bg-neutral-100 text-neutral-800 py-2 px-3 rounded text-xs font-mono font-bold text-left transition-colors"
            >
              <div className="font-bold">☕ Kasir</div>
              <div className="text-[10px] text-neutral-600 font-normal">kasir / kasir123</div>
            </button>
          </div>
        </div>

        {/* Thermal footer receipt signature */}
        <div className="text-center mt-6 pt-2">
          <div className="text-[10px] font-mono text-neutral-400 uppercase tracking-widest">
            Sistem Kasir Berbasis React &bull; TUKU POS
          </div>
        </div>

      </div>
    </div>
  )
}

