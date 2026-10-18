import React from 'react'

export function ProductCard({ product, index, onAddToCart, lang }) {
  const isOutOfStock = product.stock <= 0
  const isLowStock = !isOutOfStock && product.stock <= product.min_stock

  // Styling matches exact original image mockup:
  // Item 01 / Popular = Green hero card (#103D32)
  // Item 03 = Brown hero card (#79543C)
  const isHeroGreen = product.code === 'TK-01' || product.is_popular
  const isHeroBrown = product.code === 'TK-03'

  let cardBgClass = 'bg-[#FFFCF6] border-[#D8D2C4] text-[#1A1A1A]'
  if (isHeroGreen) {
    cardBgClass = 'bg-[#103D32] border-[#103D32] text-white'
  } else if (isHeroBrown) {
    cardBgClass = 'bg-[#79543C] border-[#79543C] text-white'
  }

  return (
    <div className={`relative border flex flex-col justify-between p-4 h-[380px] transition-all duration-200 hover:-translate-y-1 hover:shadow-lg ${cardBgClass}`}>
      
      {/* Top Header Row: 01, 02.. and Category */}
      <div className="flex justify-between items-center text-xs font-mono font-bold tracking-wider opacity-75">
        <span>{String(index + 1).padStart(2, '0')}</span>
        <span>{(product.category_slug || (product.category_id === 2 ? 'kopi' : product.category_id === 3 ? 'non-kopi' : product.category_id === 4 ? 'makanan' : product.category_id === 5 ? 'merch' : 'kopi')).toUpperCase()}</span>
      </div>

      {/* Badges / Stamp */}
      {product.is_popular && (
        <div className="absolute top-9 left-2 bg-white text-[#103D32] border border-dashed border-[#103D32] px-2 py-0.5 text-[10px] font-extrabold tracking-widest -rotate-12 shadow-sm z-10">
          TERLARIS
        </div>
      )}
      {isLowStock && (
        <div className="absolute top-9 left-2 bg-[#fdf3f0] text-[#933D29] border border-dashed border-[#933D29] px-2 py-0.5 text-[10px] font-extrabold tracking-widest -rotate-12 shadow-sm z-10">
          STOK TIPIS
        </div>
      )}
      {isOutOfStock && (
        <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white text-[#555] border-2 border-[#555] px-3 py-1 text-sm font-bold tracking-widest -rotate-12 z-20 shadow-md">
          HABIS
        </div>
      )}

      {/* Center Cup / Snack Illustration */}
      <div className="flex justify-center items-center h-[140px]">
        <div className={`w-[125px] h-[125px] rounded-full flex items-center justify-center ${
          isHeroGreen ? 'bg-white/10' : isHeroBrown ? 'bg-black/15' : 'bg-[#DCE7D8]'
        }`}>
          {product.category_slug === 'makanan' ? (
            /* Toast Bread */
            <svg width="60" height="60" viewBox="0 0 100 100">
              <rect x="20" y="20" width="60" height="60" rx="15" fill="#f4caa1" stroke="#332211" strokeWidth="5"/>
              <path d="M 32 40 Q 50 48 68 40" stroke="#79543C" strokeWidth="4" fill="none" strokeLinecap="round"/>
              <path d="M 32 55 Q 50 63 68 55" stroke="#79543C" strokeWidth="4" fill="none" strokeLinecap="round"/>
            </svg>
          ) : product.code === 'TK-03' ? (
            /* Hot Cup */
            <svg width="60" height="60" viewBox="0 0 100 100">
              <path d="M 25 35 L 70 35 L 65 75 Q 47 80 30 75 Z" fill="#ffffff" stroke="#222" strokeWidth="4"/>
              <path d="M 70 42 C 82 42 82 60 70 60" fill="none" stroke="#ffffff" strokeWidth="5" strokeLinecap="round"/>
              <path d="M 40 25 Q 43 18 40 12" stroke="#68a08c" strokeWidth="3" fill="none"/>
              <path d="M 52 25 Q 55 18 52 12" stroke="#68a08c" strokeWidth="3" fill="none"/>
            </svg>
          ) : product.category_slug === 'merch' ? (
            /* Tumbler */
            <svg width="45" height="65" viewBox="0 0 100 140">
              <rect x="35" y="10" width="30" height="15" fill="#666" rx="2" stroke="#222" strokeWidth="4"/>
              <rect x="25" y="25" width="50" height="100" fill="#889988" rx="4" stroke="#222" strokeWidth="4"/>
              <rect x="30" y="55" width="40" height="25" fill="#eee" rx="2"/>
            </svg>
          ) : (
            /* Iced Coffee Cup with Straw */
            <svg width="60" height="80" viewBox="0 0 100 130">
              <line x1="45" y1="5" x2="52" y2="35" stroke="#103D32" strokeWidth="6" strokeLinecap="round"/>
              <path d="M 20 35 L 80 35 L 75 42 L 25 42 Z" fill="#ffffff" stroke="#222" strokeWidth="3"/>
              <path d="M 25 42 L 75 42 L 67 115 L 33 115 Z" fill="#e8dacb" stroke="#222" strokeWidth="3"/>
              <path d="M 27 60 L 73 60 L 67 113 L 33 113 Z" fill={
                product.category_slug === 'non-kopi' && product.name.toLowerCase().includes('matcha') 
                  ? '#6d904f' 
                  : product.name.toLowerCase().includes('teh') ? '#b67b45' : '#5a3a22'
              }/>
              <rect x="26" y="44" width="48" height="16" fill="#fdfaf3" opacity="0.9"/>
            </svg>
          )}
        </div>
      </div>

      {/* Description Meta */}
      <div className="flex flex-col">
        <h3 className="font-serif italic text-xl font-bold leading-tight mb-1">
          {product.name}
        </h3>
        <p className={`text-xs line-clamp-2 leading-relaxed ${isHeroGreen || isHeroBrown ? 'opacity-80' : 'text-[#62706A]'}`}>
          {product.description}
        </p>
      </div>

      {/* Footer Price & Add Button */}
      <div className="flex justify-between items-end pt-2 border-t border-black/5">
        <div>
          <span className="text-[11px] opacity-70 mr-1">Rp</span>
          <span className="font-mono font-bold text-base">
            {new Intl.NumberFormat('id-ID').format(product.price)}
          </span>
        </div>
        <button
          onClick={() => onAddToCart(product)}
          disabled={isOutOfStock}
          className={`w-9 h-9 flex items-center justify-center font-bold text-lg rounded-sm transition-all duration-150 ${
            isOutOfStock 
              ? 'opacity-30 cursor-not-allowed bg-gray-200'
              : isHeroGreen 
                ? 'bg-white text-[#103D32] hover:bg-[#DCE7D8]'
                : isHeroBrown
                  ? 'bg-white text-[#79543C] hover:bg-[#F7F3EB]'
                  : 'bg-white text-[#1A1A1A] border border-[#D8D2C4] hover:bg-[#103D32] hover:text-white'
          }`}
          title="Tambah ke Pesanan"
        >
          +
        </button>
      </div>

    </div>
  )
}

