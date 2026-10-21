-- Supabase SQL Schema for TUKU POS
-- Paste this directly into Supabase SQL Editor and click 'RUN'

-- 1. Enable UUID Extension
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- 2. Categories Table
CREATE TABLE IF NOT EXISTS categories (
  id SERIAL PRIMARY KEY,
  slug TEXT UNIQUE NOT NULL,
  name TEXT NOT NULL,
  description TEXT
);

INSERT INTO categories (id, slug, name, description) VALUES
(1, 'semua', 'Semua', 'Semua menu TUKU'),
(2, 'kopi', 'Kopi', 'Minuman olahan kopi khas Tetangga TUKU'),
(3, 'non-kopi', 'Non-Kopi', 'Minuman segar non-kopi'),
(4, 'makanan', 'Makanan', 'Kudapan pendamping kopi'),
(5, 'merch', 'Merch', 'Merchandise resmi Toko Kopi TUKU')
ON CONFLICT (slug) DO NOTHING;

-- 3. Products Table
CREATE TABLE IF NOT EXISTS products (
  id SERIAL PRIMARY KEY,
  category_id INT REFERENCES categories(id),
  code TEXT UNIQUE NOT NULL,
  name TEXT NOT NULL,
  description TEXT,
  cost_price NUMERIC(12,2) DEFAULT 0,
  price NUMERIC(12,2) NOT NULL,
  stock INT DEFAULT 50,
  min_stock INT DEFAULT 10,
  image TEXT,
  is_active BOOLEAN DEFAULT true,
  is_popular BOOLEAN DEFAULT false,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

INSERT INTO products (id, category_id, code, name, description, cost_price, price, stock, min_stock, is_popular) VALUES
(1, 2, 'TK-01', 'Es Kopi Susu Gula Aren', 'Espresso, susu segar, dan gula aren cair. Menu paling sering dipesan minggu ini.', 12000, 24000, 48, 15, true),
(2, 2, 'TK-02', 'Kopi Susu Tetangga', 'Kopi susu otentik khas TUKU dengan racikan legendaris.', 11000, 22000, 65, 20, false),
(3, 2, 'TK-03', 'Kopi Hitam', 'Kopi tubruk atau americano panas dari biji kopi pilihan.', 8000, 18000, 40, 10, false),
(4, 3, 'TK-04', 'Matcha Latte', 'Uji Matcha murni dipadu dengan steamed milk manis lembut.', 14000, 28000, 32, 10, false),
(5, 4, 'TK-05', 'Roti Bakar Cokelat', 'Roti gandum bakar dengan olesan cokelat pekat lumer.', 10000, 20000, 4, 10, false),
(6, 3, 'TK-06', 'Es Teh Tarik', 'Seduhan teh hitam wangi ditarik berbusa dengan susu kental.', 7000, 16000, 28, 10, false),
(7, 5, 'TK-07', 'Tumbler TUKU', 'Botol minum ramah lingkungan edisi Tetangga TUKU 500ml.', 55000, 95000, 0, 5, false)
ON CONFLICT (code) DO NOTHING;

-- 4. Orders Table
CREATE TABLE IF NOT EXISTS orders (
  id SERIAL PRIMARY KEY,
  order_number TEXT UNIQUE NOT NULL,
  customer_name TEXT DEFAULT 'Tetangga',
  order_type TEXT DEFAULT 'dine_in',
  payment_method TEXT DEFAULT 'cash',
  subtotal NUMERIC(12,2) NOT NULL,
  discount NUMERIC(12,2) DEFAULT 0,
  tax NUMERIC(12,2) NOT NULL,
  total NUMERIC(12,2) NOT NULL,
  cash_received NUMERIC(12,2) NOT NULL,
  change_amount NUMERIC(12,2) DEFAULT 0,
  status TEXT DEFAULT 'completed',
  created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- 5. Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
  id SERIAL PRIMARY KEY,
  order_id INT REFERENCES orders(id) ON DELETE CASCADE,
  product_id INT REFERENCES products(id),
  product_name TEXT NOT NULL,
  unit_price NUMERIC(12,2) NOT NULL,
  quantity INT NOT NULL,
  subtotal NUMERIC(12,2) NOT NULL,
  created_at TIMESTAMP WITH TIME ZONE DEFAULT NOW()
);

-- 6. Enable Row Level Security (RLS) & Public Read/Write for demo
ALTER TABLE categories ENABLE ROW LEVEL SECURITY;
ALTER TABLE products ENABLE ROW LEVEL SECURITY;
ALTER TABLE orders ENABLE ROW LEVEL SECURITY;
ALTER TABLE order_items ENABLE ROW LEVEL SECURITY;

CREATE POLICY "Allow public read on categories" ON categories FOR SELECT USING (true);
CREATE POLICY "Allow public read on products" ON products FOR SELECT USING (true);
CREATE POLICY "Allow public update on products" ON products FOR UPDATE USING (true);
CREATE POLICY "Allow public all on orders" ON orders FOR ALL USING (true);
CREATE POLICY "Allow public all on order_items" ON order_items FOR ALL USING (true);

