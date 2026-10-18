import React, { useState, useEffect } from 'react'
import { ProductCard } from './components/ProductCard'
import { PaymentModal } from './components/PaymentModal'
import { LoginModal } from './components/LoginModal'
import { LoginScreen } from './components/LoginScreen'
import { DashboardView } from './components/DashboardView'
import { OrdersView } from './components/OrdersView'
import { ProductsView } from './components/ProductsView'
import { ForecastView } from './components/ForecastView'
import { INITIAL_PRODUCTS, CATEGORIES } from './data/mockData'
import { TRANSLATIONS } from './data/translations'
import { supabase, isSupabaseConfigured } from './lib/supabase'
import { 
  Search, 
  Trash2, 
  Coffee, 
  LayoutDashboard, 
  Receipt, 
  Package, 
  Boxes, 
  TrendingUp, 
  Users, 
  LogOut,
  Database,
  CheckCircle,
  QrCode,
  ShieldCheck,
  UserCheck,
  Menu,
  X,
  ShoppingBag
} from 'lucide-react'
import confetti from 'canvas-confetti'

export default function App() {
  const [lang, setLang] = useState('id')
  const [activeTab, setActiveTab] = useState('pos')
  const [category, setCategory] = useState('semua')
  const [search, setSearch] = useState('')
  const [products, setProducts] = useState(INITIAL_PRODUCTS)
  const [orders, setOrders] = useState([])
  const [cart, setCart] = useState([])
  const [orderType, setOrderType] = useState('dine_in')
  const [paymentMethod, setPaymentMethod] = useState('cash')
  const [cashReceived, setCashReceived] = useState(100000)
  const [isQrModalOpen, setIsQrModalOpen] = useState(false)
  const [completedOrder, setCompletedOrder] = useState(null)
  const [isProcessing, setIsProcessing] = useState(false)
  const [supabaseStatus, setSupabaseStatus] = useState(isSupabaseConfigured ? 'connected' : 'local')
  const [isMobileCartOpen, setIsMobileCartOpen] = useState(false)
  const [isMobileNavOpen, setIsMobileNavOpen] = useState(false)
  
  // User Authentication State (defaults to null to enforce login screen first)
  const [currentUser, setCurrentUser] = useState(() => {
    try {
      const saved = localStorage.getItem('tuku_user')
      return saved ? JSON.parse(saved) : null
    } catch {
      return null
    }
  })
  const [isLoginModalOpen, setIsLoginModalOpen] = useState(false)

  const handleLogout = () => {
    localStorage.removeItem('tuku_user')
    setCurrentUser(null)
    setCart([])
  }

  const t = TRANSLATIONS[lang]

  // Sync products from Supabase if configured
  useEffect(() => {
    async function fetchSupabaseProducts() {
      if (!isSupabaseConfigured || !supabase) return
      try {
        const { data, error } = await supabase.from('products').select('*')
        if (data && data.length > 0 && !error) {
          const mapped = data.map(p => ({
            ...p,
            category_slug: p.category_slug || (p.category_id === 2 ? 'kopi' : p.category_id === 3 ? 'non-kopi' : p.category_id === 4 ? 'makanan' : p.category_id === 5 ? 'merch' : 'kopi')
          }))
          setProducts(mapped)
          setSupabaseStatus('connected')
        }
      } catch (err) {
        console.warn('Using local products data:', err)
      }
    }
    fetchSupabaseProducts()
  }, [])

  // Cart operations
  const addToCart = (product) => {
    setCart(prev => {
      const existing = prev.find(i => i.id === product.id)
      if (existing) {
        if (existing.quantity >= product.stock) {
          alert(`Stok maksimal untuk ${product.name} hanya tersisa ${product.stock}!`)
          return prev
        }
        return prev.map(i => i.id === product.id ? { ...i, quantity: i.quantity + 1 } : i)
      }
      return [...prev, { ...product, quantity: 1 }]
    })
  }

  const updateQuantity = (id, delta) => {
    setCart(prev => prev.map(item => {
      if (item.id === id) {
        const newQty = item.quantity + delta
        if (newQty > item.stock) {
          alert(`Stok maksimal hanya ${item.stock}!`)
          return item
        }
        return newQty > 0 ? { ...item, quantity: newQty } : null
      }
      return item
    }).filter(Boolean))
  }

  const removeFromCart = (id) => {
    setCart(prev => prev.filter(i => i.id !== id))
  }

  // Calculations
  const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0)
  const tax = Math.round(subtotal * 0.11)
  const total = subtotal + tax
  const change = Math.max(0, (paymentMethod === 'cash' ? cashReceived : total) - total)

  // Filtered Products
  const filteredProducts = products.filter(p => {
    const matchesCat = category === 'semua' || p.category_slug === category
    const matchesSearch = p.name.toLowerCase().includes(search.toLowerCase()) || 
                          p.code.toLowerCase().includes(search.toLowerCase())
    return matchesCat && matchesSearch
  })

  // Handle Checkout Confirmation
  const handleConfirmCheckout = async () => {
    if (cart.length === 0) return

    if (paymentMethod === 'qris') {
      setIsQrModalOpen(true)
      return
    }

    if (paymentMethod === 'cash' && cashReceived < total) {
      alert(lang === 'en' ? 'Cash received is less than total bill!' : 'Uang yang diterima kurang dari total belanja!')
      return
    }

    finalizeOrder()
  }

  const finalizeOrder = async () => {
    setIsProcessing(true)
    const orderNumber = `TK-${new Date().toISOString().slice(0,10).replace(/-/g,'')}-${String(Math.floor(Math.random() * 9000) + 1000)}`

    const orderData = {
      order_number: orderNumber,
      customer_name: 'Tetangga',
      order_type: orderType,
      payment_method: paymentMethod,
      subtotal,
      discount: 0,
      tax,
      total,
      cash_received: paymentMethod === 'cash' ? cashReceived : total,
      change_amount: change,
      items: cart,
      created_at: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
    }

    // Attempt save to Supabase if available
    if (isSupabaseConfigured && supabase) {
      try {
        await supabase.from('orders').insert([{
          order_number: orderNumber,
          customer_name: 'Tetangga',
          order_type: orderType,
          payment_method: paymentMethod,
          subtotal,
          tax,
          total,
          cash_received: paymentMethod === 'cash' ? cashReceived : total,
          change_amount: change
        }])
      } catch (e) {
        console.error('Supabase sync error:', e)
      }
    }

    // Decrement local inventory
    setProducts(prev => prev.map(prod => {
      const inCart = cart.find(c => c.id === prod.id)
      return inCart ? { ...prod, stock: Math.max(0, prod.stock - inCart.quantity) } : prod
    }))

    confetti({
      particleCount: 80,
      spread: 60,
      origin: { y: 0.6 }
    })

    setCompletedOrder(orderData)
    setOrders(prev => [orderData, ...prev])
    setCart([])
    setIsQrModalOpen(false)
    setIsProcessing(false)
  }

  // If not logged in, show the full login screen
  if (!currentUser) {
    return <LoginScreen onLoginSuccess={(user) => setCurrentUser(user)} />
  }

  return (
    <div className="flex flex-col lg:flex-row min-h-screen bg-[#F7F3EB] text-[#1A1A1A]">
      
      {/* MOBILE TOP NAVBAR (Visible only on mobile/tablet < lg) */}
      <header className="lg:hidden bg-[#103D32] text-white px-4 py-3 flex items-center justify-between sticky top-0 z-30 shadow-md">
        <div className="flex items-center gap-3">
          <button 
            onClick={() => setIsMobileNavOpen(!isMobileNavOpen)}
            className="p-1.5 rounded hover:bg-[#174F40] text-emerald-200"
            aria-label="Toggle Menu"
          >
            {isMobileNavOpen ? <X size={22} /> : <Menu size={22} />}
          </button>
          <img src="/tuku-logo-white.png" alt="TUKU" className="w-12 filter drop-shadow" />
          <span className="text-[10px] font-mono tracking-widest text-emerald-200 uppercase">POS/26</span>
        </div>

        <div className="flex items-center gap-2">
          {/* Shift badge pill on mobile */}
          <button 
            onClick={() => setIsLoginModalOpen(true)}
            className="flex items-center gap-1.5 bg-[#174F40] px-2 py-1 rounded text-xs font-mono"
          >
            {currentUser.role === 'admin' ? <ShieldCheck size={14} className="text-amber-300" /> : <UserCheck size={14} className="text-emerald-300" />}
            <span className="font-bold text-[11px] truncate max-w-[80px]">{currentUser.name}</span>
          </button>

          {/* Mobile Cart Trigger */}
          <button 
            onClick={() => setIsMobileCartOpen(true)}
            className="relative bg-emerald-700/80 hover:bg-emerald-600 text-white p-2 rounded flex items-center justify-center"
            aria-label="Buka Keranjang"
          >
            <ShoppingBag size={18} />
            {cart.length > 0 && (
              <span className="absolute -top-1 -right-1 bg-amber-400 text-neutral-900 font-mono font-bold text-[10px] w-5 h-5 rounded-full flex items-center justify-center animate-bounce">
                {cart.reduce((s, i) => s + i.quantity, 0)}
              </span>
            )}
          </button>
        </div>
      </header>

      {/* MOBILE BACKDROP for drawer nav */}
      {isMobileNavOpen && (
        <div 
          onClick={() => setIsMobileNavOpen(false)}
          className="fixed inset-0 bg-black/60 backdrop-blur-xs z-40 lg:hidden"
        />
      )}

      {/* 1. LEFT SIDEBAR (Drawer on mobile, fixed left bar on lg screens) */}
      <aside className={`
        fixed inset-y-0 left-0 z-50 w-64 lg:w-24 bg-[#103D32] text-white flex flex-col justify-between py-5 px-3 border-r border-black/10 shrink-0 transform transition-transform duration-300 ease-in-out
        ${isMobileNavOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full lg:translate-x-0 lg:static'}
      `}>
        
        {/* Navigation items */}
        <div className="flex flex-col gap-2">
          
          <div className="flex justify-between items-center lg:hidden px-2 mb-3 border-b border-white/10 pb-2">
            <span className="text-xs font-mono uppercase tracking-widest text-emerald-200">Menu Navigasi</span>
            <button onClick={() => setIsMobileNavOpen(false)} className="text-neutral-400 hover:text-white">
              <X size={18} />
            </button>
          </div>

          <button 
            onClick={() => { setActiveTab('pos'); setCompletedOrder(null); setIsMobileNavOpen(false) }}
            className={`flex flex-row lg:flex-col items-center lg:justify-center gap-3 lg:gap-0 p-2.5 lg:p-2 rounded text-xs font-semibold tracking-wider transition-colors ${
              activeTab === 'pos' ? 'bg-[#174F40] border-l-4 border-[#84d8b6] text-white' : 'text-neutral-300 hover:bg-[#174F40]'
            }`}
          >
            <span className="text-[10px] opacity-70">01</span>
            <span>{t.nav_pos}</span>
          </button>

          <button 
            onClick={() => { setActiveTab('dashboard'); setIsMobileNavOpen(false) }}
            className={`flex flex-row lg:flex-col items-center lg:justify-center gap-3 lg:gap-0 p-2.5 lg:p-2 rounded text-xs font-semibold tracking-wider transition-colors ${
              activeTab === 'dashboard' ? 'bg-[#174F40] border-l-4 border-[#84d8b6] text-white' : 'text-neutral-300 hover:bg-[#174F40]'
            }`}
          >
            <span className="text-[10px] opacity-70">02</span>
            <span>{t.nav_dashboard}</span>
          </button>

          <button 
            onClick={() => { setActiveTab('orders'); setIsMobileNavOpen(false) }}
            className={`flex flex-row lg:flex-col items-center lg:justify-center gap-3 lg:gap-0 p-2.5 lg:p-2 rounded text-xs font-semibold tracking-wider transition-colors ${
              activeTab === 'orders' ? 'bg-[#174F40] border-l-4 border-[#84d8b6] text-white' : 'text-neutral-300 hover:bg-[#174F40]'
            }`}
          >
            <span className="text-[10px] opacity-70">03</span>
            <span>{t.nav_orders}</span>
          </button>

          <div className="text-[10px] text-emerald-300/60 text-left lg:text-center uppercase tracking-widest my-1 px-2">
            {t.nav_admin}
          </div>

          <button 
            onClick={() => {
              setIsMobileNavOpen(false)
              if (currentUser.role !== 'admin') {
                setIsLoginModalOpen(true)
              } else {
                setActiveTab('products')
              }
            }}
            className={`flex flex-row lg:flex-col items-center lg:justify-center gap-3 lg:gap-0 p-2.5 lg:p-2 rounded text-xs font-semibold tracking-wider transition-colors ${
              activeTab === 'products' ? 'bg-[#174F40] border-l-4 border-[#84d8b6] text-white' : 'text-neutral-300 hover:bg-[#174F40]'
            }`}
          >
            <span className="text-[10px] opacity-70">04</span>
            <span>{t.nav_products}</span>
          </button>

          <button 
            onClick={() => {
              setIsMobileNavOpen(false)
              if (currentUser.role !== 'admin') {
                setIsLoginModalOpen(true)
              } else {
                setActiveTab('forecast')
              }
            }}
            className={`flex flex-row lg:flex-col items-center lg:justify-center gap-3 lg:gap-0 p-2.5 lg:p-2 rounded text-xs font-semibold tracking-wider transition-colors ${
              activeTab === 'forecast' ? 'bg-[#174F40] border-l-4 border-[#84d8b6] text-white' : 'text-neutral-300 hover:bg-[#174F40]'
            }`}
          >
            <span className="text-[10px] opacity-70">05</span>
            <span>{t.nav_forecast}</span>
          </button>
        </div>

        {/* Brand Bottom Block & User / Language Toggle */}
        <div className="flex flex-col items-center w-full">
          
          {/* User Status / Switch Login Button */}
          <div className="flex flex-col items-center gap-1 mb-3 p-1.5 rounded bg-black/15 text-emerald-200 transition-colors w-full">
            <button 
              onClick={() => { setIsLoginModalOpen(true); setIsMobileNavOpen(false) }}
              title="Klik untuk ganti akun (Admin/Kasir)"
              className="flex flex-col items-center w-full hover:opacity-80 transition-opacity"
            >
              <div className="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center border border-white/20 mb-1">
                {currentUser.role === 'admin' ? <ShieldCheck size={16} className="text-amber-300" /> : <UserCheck size={16} className="text-emerald-300" />}
              </div>
              <span className="text-[10px] font-mono uppercase tracking-wider text-center font-bold">
                {currentUser.name}
              </span>
              <span className="text-[9px] bg-white/15 px-1.5 py-0.2 rounded uppercase font-mono text-neutral-300">
                {currentUser.role === 'admin' ? '👑 Admin' : '☕ Kasir'}
              </span>
            </button>

            {/* Direct Logout Button */}
            <button
              onClick={handleLogout}
              className="mt-1.5 flex items-center gap-1 text-[9px] font-mono text-rose-300 hover:text-white uppercase tracking-wider transition-colors pt-1 border-t border-white/10 w-full justify-center"
              title="Keluar dari sistem"
            >
              <LogOut size={11} />
              <span>{t.logout || 'Keluar'}</span>
            </button>
          </div>

          {/* Language Switcher Pill */}
          <div className="flex bg-black/20 p-0.5 rounded gap-1 mb-3">
            <button 
              onClick={() => setLang('id')}
              className={`px-2 py-0.5 text-[10px] font-bold rounded ${lang === 'id' ? 'bg-[#DCE7D8] text-[#103D32]' : 'text-neutral-300'}`}
            >
              ID
            </button>
            <button 
              onClick={() => setLang('en')}
              className={`px-2 py-0.5 text-[10px] font-bold rounded ${lang === 'en' ? 'bg-[#DCE7D8] text-[#103D32]' : 'text-neutral-300'}`}
            >
              EN
            </button>
          </div>

          {/* Logo in desktop sidebar */}
          <div className="hidden lg:flex flex-col items-center mb-2">
            <img src="/tuku-logo-white.png" alt="TUKU" className="w-14 filter drop-shadow" />
            <span className="text-[10px] font-mono tracking-widest text-emerald-200 uppercase mt-1">
              POS/26
            </span>
          </div>

          {/* Supabase status badge */}
          <div className="flex items-center gap-1 text-[9px] text-neutral-400 font-mono">
            <span className={`w-1.5 h-1.5 rounded-full ${isSupabaseConfigured ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400'}`} />
            {isSupabaseConfigured ? 'Supabase' : 'Local'}
          </div>

        </div>
      </aside>

      {/* 2. MAIN WORKSPACE AREA */}
      <main className="flex-1 p-4 sm:p-6 overflow-y-auto max-h-screen">
        
        {/* Top Header Bar */}
        <div className="flex flex-col sm:flex-row justify-between sm:items-center text-xs font-semibold tracking-wider uppercase pb-2 border-b border-[#D8D2C4] mb-4 gap-1">
          <div>SELASA, 13.10.2026 — OUTLET KEMANG</div>
          <div>{t.menu_today} • {products.length} {t.items}</div>
        </div>

        {/* Greeting & Round Shift Stamp */}
        <div className="flex justify-between items-center sm:items-baseline mb-5 gap-3">
          <h1 className="font-serif italic text-2xl sm:text-4xl font-bold text-[#103D32] leading-tight">
            {t.greeting_pre} <mark className="bg-[#DCE7D8] text-[#103D32] px-1 rounded-sm">{t.greeting_mark}</mark>
          </h1>

          {/* Round Stamp Shift Badge - Clickable to Switch User */}
          <button 
            onClick={() => setIsLoginModalOpen(true)}
            title="Klik untuk ubah akun staf"
            className={`w-16 h-16 sm:w-20 sm:h-20 rounded-full text-white flex flex-col items-center justify-center border border-dashed rotate-6 shadow-md shrink-0 transition-transform hover:scale-105 ${
              currentUser.role === 'admin' ? 'bg-[#103D32] border-[#DCE7D8]' : 'bg-[#79543C] border-[#79543C]'
            }`}
          >
            <span className="text-[7px] sm:text-[8px] tracking-wider uppercase opacity-80">
              {currentUser.role === 'admin' ? 'Supervisor' : t.shift_morning}
            </span>
            <span className="font-serif italic font-bold text-xs sm:text-sm leading-tight text-center px-1">
              {currentUser.name}
            </span>
            <span className="text-[7px] sm:text-[8px] tracking-widest uppercase opacity-90">
              {currentUser.role === 'admin' ? '👑 Admin' : t.role_cashier}
            </span>
          </button>
        </div>

        {/* 2.1 POS TAB VIEW */}
        {activeTab === 'pos' && (
          <>
            {/* Filter Pills & Search Box */}
            <div className="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-6">
              <div className="flex items-center gap-2 sm:gap-3 text-xs sm:text-sm overflow-x-auto pb-1 max-w-full">
                {CATEGORIES.map((cat, idx) => (
                  <React.Fragment key={cat.slug}>
                    <button
                      onClick={() => setCategory(cat.slug)}
                      className={`whitespace-nowrap transition-all ${
                        category === cat.slug 
                          ? 'border border-[#1A1A1A] rounded-full px-3 py-0.5 font-bold'
                          : 'text-neutral-700 hover:text-black font-medium'
                      }`}
                    >
                      {cat.name[lang]}
                    </button>
                    {idx < CATEGORIES.length - 1 && <span className="text-neutral-400">/</span>}
                  </React.Fragment>
                ))}
              </div>

              {/* Search Box */}
              <div className="flex items-center border-b border-[#1A1A1A] pb-0.5 w-full md:w-52">
                <Search size={14} className="mr-1.5 opacity-60 shrink-0" />
                <input 
                  type="text" 
                  placeholder={t.search_placeholder} 
                  value={search}
                  onChange={(e) => setSearch(e.target.value)}
                  className="bg-transparent text-sm italic outline-none w-full placeholder:text-neutral-500 font-serif"
                />
              </div>
            </div>

            {/* Product Cards Grid */}
            <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-4 pb-20 lg:pb-0">
              {filteredProducts.map((product, idx) => (
                <ProductCard 
                  key={product.id}
                  product={product}
                  index={idx}
                  onAddToCart={(item) => {
                    addToCart(item)
                  }}
                  lang={lang}
                />
              ))}
            </div>
          </>
        )}

        {/* 2.2 DASHBOARD TAB VIEW */}
        {activeTab === 'dashboard' && (
          <DashboardView orders={orders} products={products} lang={lang} />
        )}

        {/* 2.3 ORDERS TAB VIEW */}
        {activeTab === 'orders' && (
          <OrdersView orders={orders} lang={lang} />
        )}

        {/* 2.4 PRODUCTS INVENTORY TAB VIEW (Admin) */}
        {activeTab === 'products' && (
          <ProductsView products={products} lang={lang} />
        )}

        {/* 2.5 FORECASTING TAB VIEW (Admin) */}
        {activeTab === 'forecast' && (
          <ForecastView lang={lang} />
        )}

      </main>

      {/* MOBILE FLOATING CART BAR (Bottom on small screens) */}
      {cart.length > 0 && (
        <div className="lg:hidden fixed bottom-0 left-0 right-0 bg-[#103D32] text-white p-3 shadow-2xl flex items-center justify-between z-30 border-t border-emerald-800">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-full bg-emerald-700 flex items-center justify-center font-mono font-bold text-sm">
              {cart.reduce((s, i) => s + i.quantity, 0)}
            </div>
            <div>
              <div className="text-[10px] uppercase font-mono text-emerald-200">Total Belanja</div>
              <div className="font-serif italic font-bold text-base">
                Rp {new Intl.NumberFormat('id-ID').format(total)}
              </div>
            </div>
          </div>
          <button
            onClick={() => setIsMobileCartOpen(true)}
            className="bg-[#DCE7D8] text-[#103D32] px-4 py-2 rounded font-serif italic font-bold text-xs uppercase shadow hover:bg-white transition-colors"
          >
            Lihat Struk & Bayar &rarr;
          </button>
        </div>
      )}

      {/* MOBILE CART BACKDROP (Closes drawer when tapped) */}
      {isMobileCartOpen && (
        <div 
          onClick={() => setIsMobileCartOpen(false)}
          className="fixed inset-0 bg-black/60 backdrop-blur-xs z-40 lg:hidden"
        />
      )}

      {/* 3. RIGHT PANEL - THERMAL RECEIPT & CART (Drawer on mobile/tablet, permanent column on desktop) */}
      <aside className={`
        fixed lg:static inset-y-0 right-0 z-50 w-full sm:w-[420px] lg:w-96 bg-[#103D32] p-4 flex flex-col shrink-0 border-l border-black/15 transform transition-transform duration-300 ease-in-out
        ${isMobileCartOpen ? 'translate-x-0 shadow-2xl' : 'translate-x-full lg:translate-x-0'}
      `}>
        
        {/* Mobile Close Cart Header */}
        <div className="flex justify-between items-center lg:hidden pb-3 mb-1 border-b border-emerald-800 text-white">
          <div className="font-serif italic font-bold text-sm">Pesanan & Struk POS</div>
          <button 
            onClick={() => setIsMobileCartOpen(false)}
            className="p-1 rounded hover:bg-[#174F40] text-emerald-200"
          >
            <X size={20} />
          </button>
        </div>
        
        <div className="flex justify-between text-[#d1ded8] text-[10px] font-mono tracking-wider uppercase mb-2">
          <span>{t.active_order}</span>
          <span>{t.table_num}</span>
        </div>

        {/* Thermal Paper Receipt */}
        <div className="bg-white text-[#1A1A1A] p-5 rounded-sm flex flex-col flex-1 shadow-2xl relative receipt-paper-cut">
          
          {/* Stamp "BUKAN TRANSAKSI NYATA" */}
          <div className="absolute top-4 right-3 border border-[#79543C] bg-[#fdfaf6] text-[#79543C] text-[9px] font-extrabold leading-tight p-1 rotate-6 text-center uppercase">
            {t.stamp_not_real.split('\n').map((line, i) => (
              <div key={i}>{line}</div>
            ))}
          </div>

          {/* Brand Wordmark Header */}
          <div className="text-center mb-3">
            <img src="/tuku-logo-transparent.png" alt="TUKU" className="w-20 mx-auto mb-1" />
            <div className="text-[10px] font-mono uppercase text-neutral-500">{t.outlet_name}</div>
            <div className="text-[10px] font-mono uppercase text-neutral-500">
              NO. TK-{new Date().toISOString().slice(0,10).replace(/-/g,'')}-0042 • {new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}
            </div>
          </div>

          <div className="border-b border-dashed border-neutral-300 my-2" />

          {/* Dine In / Takeaway Radio */}
          <div className="flex gap-4 text-xs font-mono font-bold uppercase mb-2">
            <label className="flex items-center gap-1.5 cursor-pointer">
              <input 
                type="radio" 
                name="order_type" 
                value="dine_in" 
                checked={orderType === 'dine_in'} 
                onChange={() => setOrderType('dine_in')}
                className="accent-[#103D32]"
              />
              {t.dine_in}
            </label>
            <label className="flex items-center gap-1.5 cursor-pointer">
              <input 
                type="radio" 
                name="order_type" 
                value="takeaway" 
                checked={orderType === 'takeaway'} 
                onChange={() => setOrderType('takeaway')}
                className="accent-[#103D32]"
              />
              {t.takeaway}
            </label>
          </div>

          <div className="border-b border-dashed border-neutral-300 my-2" />

          {/* Items List */}
          <div className="flex-1 overflow-y-auto max-h-[220px] mb-2 pr-1">
            {cart.length === 0 ? (
              <div className="text-center py-8 text-neutral-400 text-xs italic whitespace-pre-line">
                {t.cart_empty}
              </div>
            ) : (
              cart.map(item => (
                <div key={item.id} className="mb-3 text-xs">
                  <div className="flex justify-between font-semibold">
                    <span>{item.name}</span>
                    <span>{new Intl.NumberFormat('id-ID').format(item.price * item.quantity)}</span>
                  </div>
                  <div className="flex items-center justify-between mt-1 text-neutral-500">
                    <div className="inline-flex border border-neutral-300 rounded-sm">
                      <button onClick={() => updateQuantity(item.id, -1)} className="px-1.5 py-0.5 hover:bg-neutral-100 font-bold">-</button>
                      <span className="px-1.5 py-0.5 font-bold text-black">{item.quantity}</span>
                      <button onClick={() => updateQuantity(item.id, 1)} className="px-1.5 py-0.5 hover:bg-neutral-100 font-bold">+</button>
                    </div>
                    <span>× Rp {new Intl.NumberFormat('id-ID').format(item.price)}</span>
                    <button onClick={() => removeFromCart(item.id)} className="text-[#933D29] underline text-[10px]">
                      {t.delete}
                    </button>
                  </div>
                </div>
              ))
            )}
          </div>

          <div className="border-b border-dashed border-neutral-300 my-2" />

          {/* Totals Summary */}
          <div className="text-xs font-mono space-y-1">
            <div className="flex justify-between uppercase">
              <span>{t.subtotal}</span>
              <span>{new Intl.NumberFormat('id-ID').format(subtotal)}</span>
            </div>
            <div className="flex justify-between uppercase">
              <span>{t.discount}</span>
              <span>0</span>
            </div>
            <div className="flex justify-between uppercase">
              <span>{t.tax}</span>
              <span>{new Intl.NumberFormat('id-ID').format(tax)}</span>
            </div>
          </div>

          <div className="border-b border-dashed border-neutral-300 my-2" />

          {/* Grand Total */}
          <div className="flex justify-between items-baseline my-1">
            <span className="text-xs font-bold tracking-wider font-mono">{t.total}</span>
            <span className="font-serif italic font-extrabold text-2xl text-[#103D32]">
              Rp {new Intl.NumberFormat('id-ID').format(total)}
            </span>
          </div>

          {/* Payment Method Radio */}
          <div className="flex gap-4 text-xs font-mono font-bold uppercase my-2">
            <label className="flex items-center gap-1.5 cursor-pointer">
              <input 
                type="radio" 
                name="payment_method" 
                value="cash" 
                checked={paymentMethod === 'cash'} 
                onChange={() => setPaymentMethod('cash')}
                className="accent-[#103D32]"
              />
              {t.cash}
            </label>
            <label className="flex items-center gap-1.5 cursor-pointer">
              <input 
                type="radio" 
                name="payment_method" 
                value="qris" 
                checked={paymentMethod === 'qris'} 
                onChange={() => setPaymentMethod('qris')}
                className="accent-[#103D32]"
              />
              {t.qris} (QR Code)
            </label>
          </div>

          {/* Cash Tendered Input & Change */}
          {paymentMethod === 'cash' && (
            <>
              <div className="bg-[#DCE7D8] flex justify-between items-center px-2 py-1.5 font-mono text-xs mb-1 rounded-sm">
                <span>{t.tendered}</span>
                <input 
                  type="number" 
                  value={cashReceived}
                  onChange={(e) => setCashReceived(Number(e.target.value))}
                  className="bg-transparent font-bold text-right outline-none w-28 text-sm"
                  step="1000"
                />
              </div>
              <div className="flex justify-between font-mono text-xs font-bold text-[#103D32] mb-3">
                <span>{t.change}</span>
                <span>{new Intl.NumberFormat('id-ID').format(change)}</span>
              </div>
            </>
          )}

          {/* Confirm Button */}
          <button
            onClick={handleConfirmCheckout}
            disabled={cart.length === 0 || isProcessing}
            className="w-full bg-[#103D32] hover:bg-[#174F40] disabled:opacity-40 disabled:cursor-not-allowed text-white py-2.5 px-4 font-serif italic font-bold text-sm flex justify-between items-center transition-colors shadow-md mt-1"
          >
            <span>{isProcessing ? t.btn_processing : t.btn_confirm_pay}</span>
            <span>&rarr;</span>
          </button>

          {/* Barcode graphic footer */}
          <div className="text-center mt-3 pt-1">
            <div className="font-mono text-xs tracking-widest text-neutral-600">
              ||||| | |||| ||| ||||||| | ||||| ||||
            </div>
            <div className="text-[9px] font-mono text-neutral-400 uppercase mt-0.5">
              {t.academic_demo}
            </div>
          </div>

        </div>

      </aside>

      {/* 4. QRIS MODAL POPUP */}
      <PaymentModal 
        isOpen={isQrModalOpen}
        onClose={() => setIsQrModalOpen(false)}
        total={total}
        onSimulateSuccess={finalizeOrder}
      />

      {/* 5. ORDER COMPLETED MODAL RECEIPT */}
      {completedOrder && (
        <div className="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
          <div className="bg-white rounded p-6 max-w-sm w-full text-center relative border border-neutral-300">
            <div className="w-12 h-12 bg-emerald-100 text-[#103D32] rounded-full flex items-center justify-center mx-auto mb-3">
              <CheckCircle size={28} />
            </div>
            <h3 className="font-serif italic font-bold text-xl text-[#103D32]">
              {t.payment_success}
            </h3>
            <p className="font-mono text-xs text-neutral-500 mt-1 mb-4">
              Struk #{completedOrder.order_number}
            </p>

            <div className="bg-[#F7F3EB] text-left p-3 rounded font-mono text-xs space-y-1 mb-4">
              <div className="flex justify-between">
                <span>Total:</span>
                <span className="font-bold">Rp {new Intl.NumberFormat('id-ID').format(completedOrder.total)}</span>
              </div>
              <div className="flex justify-between text-neutral-500">
                <span>Metode:</span>
                <span className="uppercase">{completedOrder.payment_method}</span>
              </div>
              <div className="flex justify-between text-neutral-500">
                <span>Waktu:</span>
                <span>{completedOrder.created_at}</span>
              </div>
            </div>

            <div className="flex gap-2">
              <button 
                onClick={() => window.print()}
                className="flex-1 bg-neutral-800 text-white py-2 rounded text-xs font-semibold hover:bg-neutral-900"
              >
                {t.print_receipt}
              </button>
              <button 
                onClick={() => setCompletedOrder(null)}
                className="flex-1 bg-[#103D32] text-white py-2 rounded text-xs font-semibold hover:bg-[#174F40]"
              >
                {t.new_order}
              </button>
            </div>
          </div>
        </div>
      )}

      {/* 6. LOGIN / SWITCH USER MODAL */}
      <LoginModal 
        isOpen={isLoginModalOpen}
        onClose={() => setIsLoginModalOpen(false)}
        onLoginSuccess={(user) => {
          setCurrentUser(user)
          setIsLoginModalOpen(false)
        }}
      />

    </div>
  )
}

