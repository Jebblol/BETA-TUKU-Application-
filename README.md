# TUKU POS — Professional Coffee Shop Management System

> **Coffee Shop Point of Sale (POS) & Management Application Built with Native PHP 8.2+ OOP & MVC**  
> Designed with the distinctive visual identity of Toko Kopi TUKU (Kemang, Jakarta), student-friendly, and meeting all Web Programming Final Project criteria.

---

## ☕ 1. System Overview

**TUKU POS** is a coffee shop POS and operations management system combining:
1. **POS Cashier Interface**: High-fidelity UI inspired by signature TUKU designs featuring beverage/food catalogs, tilted cashier shift badges (*Rina P.*), and interactive thermal receipt slips with jagged edges (*zigzag clip-path*).
2. **Automated Checkout Calculations**: Subtotal, 11% VAT, discounts, cash/change calculations, and simulated QRIS support.
3. **Inventory Integrity (ACID Transactions)**: Automated stock deductions with atomic database transactions, stock movement audit trails, and low-stock alerts.
4. **AI Sales Forecasting**: 7-day future demand predictions powered by a *Time-Series Weighted Moving Average (WMA)* algorithm and evaluated via *Mean Absolute Error (MAE)*.
5. **RESTful JSON API**: Endpoints ready for mobile app integrations or online ordering.
6. **Academic Software Testing**: Automated *Black-box* and *White-box* testing suites.

---

## 🛠️ 2. Tech Stack

- **Backend**: Native PHP 8.2+ (No Heavy Frameworks / No Laravel)
- **Database**: MySQL / MariaDB (PDO Prepared Statements)
- **Architecture**: Custom MVC (Model-View-Controller) & Front Controller Pattern
- **Frontend**: HTML5, custom CSS3 (TUKU palette CSS variables), Vanilla JavaScript, Bebas Neue / Libre Barcode fonts
- **Charts / Visualizations**: Chart.js
- **Environment**: Compatible with Laragon, XAMPP, Docker, and standard Ubuntu / Linux / Windows environments

---

## 📁 3. MVC Project Structure (Directory Architecture)

```text
Final Project TUKU/
├── app/
│   ├── Controllers/
│   │   ├── ApiController.php         # RESTful API Endpoints (JSON)
│   │   ├── AuthController.php        # Authentication: Login, Logout, Session handling
│   │   ├── DashboardController.php   # Summary Metrics & Chart.js Trends
│   │   ├── ForecastController.php    # AI Analytics UI for Forecasting & Restocking
│   │   ├── InventoryController.php   # Stock Management & Movement Logs
│   │   ├── ProductController.php     # Menu Master Data (CRUD)
│   │   ├── SaleController.php        # POS Cashier Screen & Checkout
│   │   └── UserController.php        # Cashier Staff & Admin Management
│   ├── Core/
│   │   ├── Controller.php            # Base Controller (JSON, Render, CSRF, Auth)
│   │   ├── Database.php              # Singleton PDO Connection
│   │   └── Router.php                # URL Mapping & Dynamic Params
│   ├── Models/
│   │   ├── Product.php               # Products & Categories Data
│   │   ├── Sale.php                  # Sales Transactions Data & Dashboard Metrics
│   │   └── User.php                  # Staff Data & Bcrypt Password Authentication
│   ├── Services/
│   │   ├── ForecastService.php       # AI Demand Prediction & MAE Calculation
│   │   └── InventoryService.php      # Atomic Checkout & Stock Movement Audit Trail
│   └── Views/
│       ├── auth/login.php            # TUKU Login Form
│       ├── dashboard/index.php       # Analytics Dashboard
│       ├── forecast/index.php        # AI Restock Analytics Page
│       ├── inventory/                # Stock & Movement Views
│       ├── layouts/                  # Navigation Header & Footer
│       ├── orders/                   # Order History & Thermal Receipt Views
│       ├── pos/index.php             # POS Cashier Interface
│       └── products/                 # Menu Catalog & Add/Edit Forms
├── config/
│   └── database.php                  # PDO Connection Configuration
├── database/
│   ├── schema.sql                    # Full MySQL Database Schema
│   └── seed.sql                      # Seed Data: Menu Items & Transaction History
├── public/
│   ├── index.php                     # Front Controller (Application Entry Point)
│   └── assets/
│       ├── css/tuku.css              # Custom Styling with TUKU Palette
│       └── js/pos.js                 # Client-side Shopping Cart Engine
├── routes/
│   └── web.php                       # Application Route Definitions
├── tests/
│   └── run_tests.php                 # Automated Test Suite (13 Test Cases)
├── .env.example                      # Example Environment Configuration
└── README.md                         # Complete Project Documentation
```

---

## 🚀 4. Installation & Getting Started

### Step 1: Set Up MySQL Database
Open your MySQL client (via Laragon / XAMPP / Terminal):
```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```
*The database `tuku_pos` along with all tables and initial menu seed data will be created automatically.*

### Step 2: Configure Database (Optional)
Adjust `config/database.php` or `.env` if using a custom username/password (default: user `root`, empty password, port `3306`).

### Step 3: Start Web Server
Open a terminal in the project root folder:
```bash
php -S 127.0.0.1:8000 -t public
```
Access the application in your browser:
👉 **[http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)** or directly to **[http://127.0.0.1:8000/pos](http://127.0.0.1:8000/pos)**

---

## 🔑 5. Default User Credentials

| Role | Username | Password | Access Rights |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `admin123` | Full access (Dashboard, Products, Inventory, AI Forecast, Users) |
| **Cashier** | `kasir` | `kasir123` | POS Cashier, Order Transactions, Print Receipts |

---

## 🌐 6. RESTful JSON API Documentation (For Mobile Apps)

All endpoints return JSON and include CORS headers for mobile clients. Protected routes accept `Authorization: Bearer <token>` (returned by `POST /api/login`) or an active session cookie.

- **`POST /api/login`**: Authenticate with JSON `{ "username", "password" }`, returns `{ token, token_type, user }`.
- **`POST /api/logout`**: Clear the current session.
- **`GET /api/me`**: Return current authenticated user profile (Auth required).
- **`GET /api/categories`**: Fetch all menu categories (Public).
- **`GET /api/products`**: Fetch all active menu items (Public; supports `?category=kopi&search=tetangga`).
- **`GET /api/products/{id}`**: Product detail by ID (Public).
- **`GET /api/orders`**: List order history (Auth required; supports `?search=&date=&status=&payment_method=`).
- **`GET /api/orders/{orderNumber}`**: Order receipt and line items by order number (Auth required).
- **`POST /api/orders`**: Submit a mobile checkout order with atomic stock deduction (Auth required).
- **`GET /api/dashboard`**: Today's revenue, receipt count, and top-selling items (**Admin only**).
- **`GET /api/inventory/low-stock`**: List products running low on stock (**Admin only**).
- **`GET /api/forecast`**: 7-day AI demand predictions and restock recommendations (**Admin only**).

---

## 🧪 7. Software Testing Results

Run the automated test suite with the following command:
```bash
php tests/run_tests.php
```

### Test Results:
```text
✔ [PASS] [WB-01] PDO MySQL connection successfully established (Singleton Pattern)
✔ [PASS] [WB-02] Valid user authentication using native password_verify()
✔ [PASS] [WB-03] Authentication correctly rejects incorrect password
✔ [PASS] [WB-04] Precise 11% VAT and grand total calculation logic
✔ [PASS] [WB-05] Checkout throws exception when requested quantity exceeds available stock
✔ [PASS] [WB-06] Checkout rejects transaction if cash tendered is less than total
✔ [PASS] [WB-07] AI Forecast produces valid 7-day demand predictions and restock recommendations
✔ [PASS] [BB-01] Product catalog returns active items with complete attributes
✔ [PASS] [BB-02] Category filter returns only items belonging to specified category
✔ [PASS] [BB-03] Search keyword "Matcha" accurately retrieves Matcha Latte
✔ [PASS] [BB-04] Checkout order successfully created and stock decremented by exactly 1 unit
✔ [PASS] [BB-05] Stock movement audit trail records "sale" event with negative delta
✔ [PASS] [BB-06] REST API produces valid JSON payload conforming to REST standard

Summary: 13 PASSED, 0 FAILED
```
