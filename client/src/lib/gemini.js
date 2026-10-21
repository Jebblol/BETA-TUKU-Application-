// client/src/lib/gemini.js
// Integration helper for Google Gemini API (gemini-1.5-flash / gemini-2.0-flash)

const GEMINI_API_KEY = import.meta.env.VITE_GEMINI_API_KEY || ''

export const isGeminiConfigured = Boolean(
  GEMINI_API_KEY && 
  !GEMINI_API_KEY.includes('your-') && 
  GEMINI_API_KEY.length > 10
)

export async function generateGeminiForecast({ historicalData, currentForecast, beansNeeded, milkNeeded, lang }) {
  if (!isGeminiConfigured) {
    throw new Error('Gemini API Key belum dikonfigurasi di client/.env (VITE_GEMINI_API_KEY)')
  }

  const isEn = lang === 'en'

  const prompt = `
Anda adalah seorang AI Data Scientist dan Senior Retail Operations Consultant khusus untuk coffee shop "Toko Kopi TUKU" (Outlet Kemang, Jakarta).
Berikut data historis penjualan kopi 7 hari terakhir:
${JSON.stringify(historicalData, null, 2)}

Berdasarkan perhitungan Moving Average standar saat ini:
- Estimasi penjualan cup besok: ~${currentForecast} cup
- Estimasi kebutuhan biji kopi (espresso beans): ${beansNeeded} kg (asumsi 20g per cup)
- Estimasi kebutuhan susu segar (fresh milk): ${milkNeeded} liter (asumsi 150ml per cup)

Tolong berikan analisis komprehensif, tajam, dan realistis dalam format JSON murni tanpa markdown triple backticks.
Format JSON yang diharapkan:
{
  "summary": "Ringkasan analisis tren penjualan dan proyeksi esok hari (2-3 kalimat)",
  "predicted_cups_range": "Contoh: 190 - 215 cup",
  "rush_hour_prediction": "Prediksi jam-jam sibuk utama dan alasannya (misal: jam 08:00 - 10:00 WIB dan 12:30 - 13:30 WIB)",
  "raw_materials_advice": [
    "Poin spesifik 1 mengenai stok biji kopi atau gula aren",
    "Poin spesifik 2 mengenai pasteurisasi susu / cold storage",
    "Poin spesifik 3 mengenai cup, lid, dan sedotan ramah lingkungan"
  ],
  "operational_tips": [
    "Tips 1 untuk barista dan staf kasir shift pagi",
    "Tips 2 untuk efisiensi workflow pesanan takeaway vs dine-in"
  ],
  "confidence_score": 92
}

Gunakan bahasa ${isEn ? 'Inggris' : 'Indonesia yang profesional, bernada ramah khas budaya Tetangga TUKU'}.
PENTING: Hanya kembalikan string JSON yang valid, tanpa teks pengantar atau penutup.
`.trim()

  // Primary model endpoint: gemini-1.5-flash (with fallback to gemini-2.0-flash)
  const models = ['gemini-1.5-flash', 'gemini-2.0-flash', 'gemini-1.5-pro']
  let lastError = null

  for (const model of models) {
    try {
      const url = `https://generativelanguage.googleapis.com/v1beta/models/${model}:generateContent?key=${GEMINI_API_KEY}`
      
      const response = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          contents: [
            {
              parts: [{ text: prompt }]
            }
          ],
          generationConfig: {
            temperature: 0.4,
            maxOutputTokens: 1024
          }
        })
      })

      if (!response.ok) {
        const errorData = await response.json().catch(() => ({}))
        const msg = errorData?.error?.message || `HTTP ${response.status} from ${model}`
        throw new Error(msg)
      }

      const data = await response.json()
      const rawText = data?.candidates?.[0]?.content?.parts?.[0]?.text || ''
      
      // Clean JSON string in case response contains ```json ... ``` wrapper
      const cleaned = rawText
        .replace(/```json/gi, '')
        .replace(/```/g, '')
        .trim()

      return JSON.parse(cleaned)
    } catch (err) {
      lastError = err
      console.warn(`Attempt with ${model} failed:`, err.message)
      // continue to next model in loop
    }
  }

  throw lastError || new Error('Gagal menghubungi layanan Gemini API')
}

