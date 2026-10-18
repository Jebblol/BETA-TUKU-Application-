import React, { useState } from 'react'

export function LoginModal({ isOpen, onClose, onLoginSuccess }) {
  if (!isOpen) return null

  const [username, setUsername] = useState('admin')
  const [password, setPassword] = useState('admin123')
  const [error, setError] = useState('')

  const handleLogin = (e) => {
    e.preventDefault()
    if (username === 'admin' && password === 'admin123') {
      onLoginSuccess({ username: 'admin', name: 'Admin TUKU', role: 'admin' })
      onClose()
    } else if (username === 'kasir' && password === 'kasir123') {
      onLoginSuccess({ username: 'kasir', name: 'Rina P.', role: 'cashier' })
      onClose()
    } else {
      setError('Username atau kata sandi salah!')
    }
  }

  const fillDemo = (user, pass) => {
    setUsername(user)
    setPassword(pass)
    setError('')
  }

  return (
    <div className="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
      <div className="bg-[#FFFCF6] rounded p-6 max-w-sm w-full border border-[#D8D2C4] shadow-2xl relative text-center">
        
        <img src="/tuku-logo-transparent.png" alt="TUKU" className="w-24 mx-auto mb-2" />
        <h3 className="font-serif italic font-bold text-xl text-[#103D32]">
          Login Staf TUKU
        </h3>
        <p className="text-[11px] font-mono text-neutral-500 uppercase tracking-wider mb-4">
          Point of Sale &bull; Manajemen Kedai
        </p>

        {error && (
          <div className="bg-red-50 border border-red-200 text-red-700 text-xs py-1.5 px-3 rounded mb-3">
            {error}
          </div>
        )}

        <form onSubmit={handleLogin} className="space-y-3 text-left">
          <div>
            <label className="block text-[11px] font-bold uppercase text-neutral-700 mb-1">
              Username
            </label>
            <input 
              type="text" 
              value={username} 
              onChange={e => setUsername(e.target.value)}
              required 
              className="w-full border border-neutral-300 rounded px-2.5 py-1.5 text-sm bg-white outline-none focus:border-[#103D32]"
            />
          </div>

          <div>
            <label className="block text-[11px] font-bold uppercase text-neutral-700 mb-1">
              Kata Sandi
            </label>
            <input 
              type="password" 
              value={password} 
              onChange={e => setPassword(e.target.value)}
              required 
              className="w-full border border-neutral-300 rounded px-2.5 py-1.5 text-sm bg-white outline-none focus:border-[#103D32]"
            />
          </div>

          <button
            type="submit"
            className="w-full bg-[#103D32] hover:bg-[#174F40] text-white py-2 rounded text-sm font-serif italic font-bold mt-2 shadow"
          >
            Masuk ke Sistem &rarr;
          </button>
        </form>

        {/* Demo Fast Pick Buttons */}
        <div className="mt-4 pt-3 border-t border-dashed border-neutral-300 text-left">
          <span className="text-[10px] font-bold text-neutral-500 uppercase block mb-1.5 font-mono">
            Pilih Cepat Akun Demo:
          </span>
          <div className="flex gap-2">
            <button
              type="button"
              onClick={() => fillDemo('admin', 'admin123')}
              className="flex-1 bg-[#DCE7D8] text-[#103D32] py-1 px-2 rounded text-xs font-bold font-mono hover:bg-[#cbe0c5]"
            >
              👑 Admin
            </button>
            <button
              type="button"
              onClick={() => fillDemo('kasir', 'kasir123')}
              className="flex-1 bg-[#F7F3EB] border border-[#D8D2C4] text-neutral-700 py-1 px-2 rounded text-xs font-bold font-mono hover:bg-neutral-100"
            >
              ☕ Kasir
            </button>
          </div>
        </div>

      </div>
    </div>
  )
}

