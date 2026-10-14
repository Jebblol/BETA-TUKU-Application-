<?php
namespace App\Core;

/**
 * Translation Helper Class (i18n)
 * Manages language switching between Indonesian (id) and English (en).
 * Stored in $_SESSION['lang'] or $_COOKIE['tuku_lang'] (defaults to 'id').
 */
class Lang
{
    private static array $translations = [
        'id' => [
            // Sidebar Navigation
            'nav_pos'       => 'KASIR',
            'nav_dashboard' => 'DASBOR',
            'nav_orders'    => 'PESANAN',
            'nav_admin'     => 'ADMIN :',
            'nav_products'  => 'PRODUK',
            'nav_stock'     => 'STOK',
            'nav_forecast'  => 'PRAKIRAAN',
            'nav_users'     => 'PENGGUNA',
            'logout'        => 'KELUAR',

            // POS Top Header & Greeting
            'menu_today'    => 'MENU HARI INI',
            'items'         => 'ITEM',
            'greeting_pre'  => 'Mau minum',
            'greeting_mark' => 'apa, tetangga?',
            'shift_morning' => 'SHIFT PAGI',
            'role_cashier'  => 'KASIR',
            'search_placeholder' => 'cari menu..',

            // Categories
            'cat_all'       => 'Semua',
            'cat_coffee'    => 'Kopi',
            'cat_non_coffee'=> 'Non-Kopi',
            'cat_food'      => 'Makanan',
            'cat_merch'     => 'Merch',

            // Badges
            'badge_bestseller' => 'TERLARIS',
            'badge_lowstock'   => 'STOK TIPIS',
            'badge_soldout'    => 'HABIS',

            // Receipt Paper
            'active_order'     => 'PESANAN AKTIF',
            'table_num'        => 'MEJA 07',
            'stamp_not_real'   => "BUKAN\nTRANSAKSI\nNYATA",
            'outlet_name'      => 'OUTLET KEMANG • JAKARTA',
            'dine_in'          => 'DINE IN',
            'takeaway'         => 'TAKEAWAY',
            'cart_empty'       => 'Keranjang masih kosong.<br>Klik tombol (+) pada menu tetangga.',
            'delete'           => 'hapus',
            'subtotal'         => 'SUBTOTAL',
            'discount'         => 'DISKON',
            'tax'              => 'PPN 11%',
            'total'            => 'TOTAL',
            'cash'             => 'TUNAI',
            'qris'             => 'QRIS',
            'tendered'         => 'DITERIMA',
            'change'           => 'KEMBALIAN',
            'btn_confirm_pay'  => 'Konfirmasi bayar',
            'btn_processing'   => 'Memproses Pesanan...',
            'academic_demo'    => 'SIMULASI PEMBAYARAN • PROYEK AKADEMIK',

            // Dashboard
            'dash_title'       => 'Dasbor Operasional',
            'dash_sub'         => 'OUTLET KEMANG • RINGKASAN AKTUAL HARI INI',
            'today_revenue'    => 'Total Omzet Hari Ini',
            'today_trans'      => 'Jumlah Transaksi',
            'today_sold'       => 'Produk Terjual',
            'low_stock_warn'   => 'Peringatan Stok Rendah',
            'sales_trend_chart'=> 'Tren Penjualan 7 Hari Terakhir (Chart.js)',
            'top_selling'      => 'Menu Terlaris (Top Selling)',
            'ai_insight'       => 'AI INSIGHT',
            'ai_restock_rec'   => 'Rekomendasi Restock AI (Prediksi 7 Hari Ke Depan)',
            'recent_orders'    => '5 Transaksi Terakhir',
            'view_all'         => 'Semua Pesanan →',
            'view_ai_full'     => 'Lihat Seluruh Analitik AI →',

            // Language Switcher
            'lang_label'       => 'Bahasa',
        ],
        'en' => [
            // Sidebar Navigation
            'nav_pos'       => 'POS',
            'nav_dashboard' => 'DASHBOARD',
            'nav_orders'    => 'ORDERS',
            'nav_admin'     => 'ADMIN :',
            'nav_products'  => 'PRODUCTS',
            'nav_stock'     => 'STOCK',
            'nav_forecast'  => 'FORECAST',
            'nav_users'     => 'USERS',
            'logout'        => 'LOGOUT',

            // POS Top Header & Greeting
            'menu_today'    => "TODAY'S MENU",
            'items'         => 'ITEMS',
            'greeting_pre'  => 'What would you like to drink,',
            'greeting_mark' => 'neighbor?',
            'shift_morning' => 'MORNING SHIFT',
            'role_cashier'  => 'CASHIER',
            'search_placeholder' => 'search menu..',

            // Categories
            'cat_all'       => 'All',
            'cat_coffee'    => 'Coffee',
            'cat_non_coffee'=> 'Non-Coffee',
            'cat_food'      => 'Food',
            'cat_merch'     => 'Merch',

            // Badges
            'badge_bestseller' => 'BEST SELLER',
            'badge_lowstock'   => 'LOW STOCK',
            'badge_soldout'    => 'SOLD OUT',

            // Receipt Paper
            'active_order'     => 'ACTIVE ORDER',
            'table_num'        => 'TABLE 07',
            'stamp_not_real'   => "ACADEMIC\nSIMULATION\nONLY",
            'outlet_name'      => 'KEMANG OUTLET • JAKARTA',
            'dine_in'          => 'DINE IN',
            'takeaway'         => 'TAKEAWAY',
            'cart_empty'       => 'Cart is currently empty.<br>Click (+) on any drink or pastry.',
            'delete'           => 'remove',
            'subtotal'         => 'SUBTOTAL',
            'discount'         => 'DISCOUNT',
            'tax'              => 'TAX (VAT 11%)',
            'total'            => 'TOTAL',
            'cash'             => 'CASH',
            'qris'             => 'QRIS',
            'tendered'         => 'RECEIVED',
            'change'           => 'CHANGE',
            'btn_confirm_pay'  => 'Confirm payment',
            'btn_processing'   => 'Processing Order...',
            'academic_demo'    => 'PAYMENT SIMULATION • ACADEMIC PROJECT',

            // Dashboard
            'dash_title'       => 'Operational Dashboard',
            'dash_sub'         => 'KEMANG OUTLET • REALTIME DAILY SUMMARY',
            'today_revenue'    => "Today's Gross Sales",
            'today_trans'      => 'Transactions Count',
            'today_sold'       => 'Products Sold',
            'low_stock_warn'   => 'Low Stock Alerts',
            'sales_trend_chart'=> 'Past 7 Days Sales Trend (Chart.js)',
            'top_selling'      => 'Top-Selling Products',
            'ai_insight'       => 'AI INSIGHT',
            'ai_restock_rec'   => 'AI Restock Suggestions (Next 7 Days Demand)',
            'recent_orders'    => 'Recent 5 Transactions',
            'view_all'         => 'All Orders →',
            'view_ai_full'     => 'View Complete AI Analytics →',

            // Language Switcher
            'lang_label'       => 'Language',
        ]
    ];

    /**
     * Get current active language code ('id' or 'en')
     */
    public static function current(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            if (!is_dir('/tmp/php_sessions')) {
                @mkdir('/tmp/php_sessions', 0777, true);
            }
            ini_set('session.save_path', '/tmp/php_sessions');
            @session_start();
        }

        if (!empty($_SESSION['lang']) && in_array($_SESSION['lang'], ['id', 'en'])) {
            return $_SESSION['lang'];
        }

        if (!empty($_COOKIE['tuku_lang']) && in_array($_COOKIE['tuku_lang'], ['id', 'en'])) {
            $_SESSION['lang'] = $_COOKIE['tuku_lang'];
            return $_COOKIE['tuku_lang'];
        }

        return 'id'; // default
    }

    /**
     * Set active language and remember in session & cookie
     */
    public static function set(string $lang): void
    {
        if (!in_array($lang, ['id', 'en'])) {
            $lang = 'id';
        }

        if (session_status() === PHP_SESSION_NONE) {
            if (!is_dir('/tmp/php_sessions')) {
                @mkdir('/tmp/php_sessions', 0777, true);
            }
            ini_set('session.save_path', '/tmp/php_sessions');
            @session_start();
        }

        $_SESSION['lang'] = $lang;
        if (!headers_sent()) {
            setcookie('tuku_lang', $lang, time() + (86400 * 30), '/');
        }
    }

    /**
     * Translate a phrase key into the active language
     */
    public static function get(string $key, ?string $default = null): string
    {
        $lang = self::current();
        return self::$translations[$lang][$key] ?? ($default ?? $key);
    }
}
