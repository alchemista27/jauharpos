# Product Backlog — JauharPOS

> **Version**: 1.0  
> **Last Updated**: 2026-08-31  
> **Estimation**: Story Points (Fibonacci: 1, 2, 3, 5, 8, 13)  
> **Velocity Assumption**: ~20 SP/sprint (solo developer, 1 sprint = 1 minggu)

---

## Story Point Reference

| SP | Effort | Example |
|---|---|---|
| 1 | < 2 jam | Config file change, simple UI tweak |
| 2 | 2–4 jam | Single CRUD endpoint, simple component |
| 3 | 4–8 jam (1 hari) | Full CRUD API + validation, medium component |
| 5 | 1–2 hari | Complex feature (multi-table transaction, POS cart logic) |
| 8 | 2–3 hari | Large feature (full POS checkout flow, financial report with calculations) |
| 13 | 3–5 hari | Epic-level (entire auth system end-to-end, full POS module) |

---

## Priority Legend

| Priority | Label | Description |
|---|---|---|
| P0 | **Critical** | Must be done first — blocks everything else |
| P1 | **Must Have** | Core MVP functionality |
| P2 | **Should Have** | Important but MVP can launch without it |
| P3 | **Could Have** | Nice to have, deferred to later sprints |
| P4 | **Won't Have** | Out of scope for current planning horizon |

---

## Backlog Items

### Epic 0: Project Foundation & Infrastructure

| ID | Title | User Story | SP | Priority | Sprint | Dependencies | Acceptance Criteria |
|---|---|---|:---:|:---:|:---:|---|---|
| SETUP-01 | PostgreSQL Database Setup  (Done)| — | 2 | P0 | S1 | — | DB `jauharpos_db` created, user `jauharpos` with password `181818` can connect |
| SETUP-02 | CI4 Backend Scaffold  (Done)| — | 3 | P0 | S1 | SETUP-01 | `composer create-project` successful, `.env` configured with DB credentials, `php spark serve` returns 200 |
| SETUP-03 | Vue 3 + Vite Frontend Scaffold  (Done)| — | 3 | P0 | S1 | — | `npm create vue@latest`, Vite dev server runs on :5173, base App.vue renders |
| SETUP-04 | Tailwind CSS + Heritage Theme Config  (Done)| — | 3 | P0 | S1 | SETUP-03 | `tailwind.config.js` has all Heritage tokens (colors, fonts, radius, spacing), Tailwind directives active |
| SETUP-05 | Google Fonts + Material Icons Setup  (Done)| — | 1 | P0 | S1 | SETUP-03 | Roboto, Inter, Poppins loaded; Material Icons Outlined available; no emoji in UI |
| SETUP-06 | Vue Router Setup  (Done)| — | 2 | P0 | S1 | SETUP-03 | All 9 routes defined (Login, Dashboard, POS, Products, Categories, Inventory, ReportDaily, ReportFinancial, Users) |
| SETUP-07 | Pinia Store Setup  (Done)| — | 1 | P0 | S1 | SETUP-03 | Pinia installed, empty stores created (auth, product, cart, inventory, report) |
| SETUP-08 | Axios API Service + Interceptors  (Done)| — | 2 | P0 | S1 | SETUP-03 | `api.js` created with base URL, JWT interceptor (request), 401 redirect interceptor (response) |
| SETUP-09 | Vite Proxy Configuration  (Done)| — | 1 | P0 | S1 | SETUP-02, SETUP-03 | `/api` requests from Vite proxied to `localhost:8080` |
| SETUP-10 | DB Migrations (8 tables)  (Done)| — | 5 | P0 | S1 | SETUP-02 | All 8 migrations run successfully: users, categories, products, inventory, transactions, transaction_items, payments, inventory_logs |
| SETUP-11 | DB Triggers (updated_at)  (Done)| — | 1 | P0 | S1 | SETUP-10 | `update_updated_at_column()` trigger active on users, categories, products |
| SETUP-12 | DB Seeders (Admin + Sample Data)  (Done)| — | 2 | P0 | S1 | SETUP-10 | Admin user seeded (admin/admin123), 7 categories, 8 products with inventory |
| SETUP-13 | CORS Filter  (Done)| — | 2 | P0 | S1 | SETUP-02 | CorsFilter handles preflight OPTIONS, allows :5173 origin, correct headers |
| SETUP-14 | App Shell Layout (Sidebar + Header)  (Done)| — | 3 | P0 | S1 | SETUP-04, SETUP-05 | Sidebar (240px, bg-primary) + header + main content area matching Heritage DESIGN.md |
| SETUP-15 | Reusable UI Components (Base)  (Done)| — | 3 | P0 | S1 | SETUP-04 | DataTable, Modal, Toast components created per DESIGN.md specs |

---

### Epic 1: Authentication & User Management

| ID | Title | User Story | SP | Priority | Sprint | Dependencies | Acceptance Criteria |
|---|---|---|:---:|:---:|:---:|---|---|
| AUTH-01 | JWT Service (Backend)  (Done)| — | 3 | P1 | S2 | SETUP-02 | `JwtService.php` encodes/decodes JWT with HS256; configurable secret, expiry (8h), issuer (Done) |
| AUTH-02 | JWT Auth Filter (Middleware)  (Done)| — | 3 | P1 | S2 | AUTH-01 | `JwtAuthFilter` validates Bearer token, extracts user_id & role, rejects expired/invalid tokens with 401 |
| AUTH-03 | Role Filter (Middleware)  (Done)| — | 2 | P1 | S2 | AUTH-02 | `RoleFilter` checks user role against required role, returns 403 if unauthorized |
| AUTH-04 | Login API  (Done)| US-AUTH-01, US-AUTH-02 | 3 | P1 | S2 | AUTH-01, SETUP-10 | `POST /api/auth/login` validates credentials, returns JWT + user object; 401 on failure; bcrypt password_verify |
| AUTH-05 | Logout API  (Done)| US-AUTH-01 | 1 | P1 | S2 | AUTH-02 | `POST /api/auth/logout` returns success (stateless JWT — token discarded client-side) |
| AUTH-06 | Get Current User API  (Done)| — | 1 | P1 | S2 | AUTH-02 | `GET /api/auth/me` returns current user profile from JWT claims |
| AUTH-07 | Login View (Frontend)  (Done)| US-AUTH-01, US-AUTH-02 | 3 | P1 | S2 | SETUP-04, SETUP-08 | Login form with username/password fields (Heritage input style), error toast on failure, redirect to /pos or /dashboard on success |
| AUTH-08 | Auth Pinia Store  (Done)| — | 2 | P1 | S2 | SETUP-07, SETUP-08 | `auth.js` store: token, user, login(), logout(), isAuthenticated computed, role check helpers |
| AUTH-09 | Route Guards (Navigation)  (Done)| — | 2 | P1 | S2 | AUTH-08, SETUP-06 | Unauthenticated users redirected to /login; role-based route access (admin vs cashier) |
| AUTH-10 | User CRUD API (Backend)  (Done)| US-AUTH-03 | 3 | P1 | S2 | AUTH-02, AUTH-03 | `GET/POST/PUT/DELETE /api/users` — admin only; password hashed on create; prevent deleting last admin |
| AUTH-11 | Users Management View (Frontend)  (Done)| US-AUTH-03 | 3 | P1 | S2 | AUTH-10, SETUP-15 | DataTable of users, Create/Edit modal, role dropdown, deactivate toggle — admin only |

---

### Epic 2: Product & Category Management

| ID | Title | User Story | SP | Priority | Sprint | Dependencies | Acceptance Criteria |
|---|---|---|:---:|:---:|:---:|---|---|
| CAT-01 | Category CRUD API (Backend)  (Done)| US-PROD-05 | 3 | P1 | S3 | AUTH-02, AUTH-03 | `GET/POST/PUT/DELETE /api/categories`; GET returns product_count; DELETE fails with 409 if category has active products |
| CAT-02 | Categories View (Frontend)  (Done)| US-PROD-05 | 3 | P1 | S3 | CAT-01, SETUP-15 | DataTable with name + product count, Create/Edit modal, Delete confirmation with warning if products exist |
| PROD-01 | Product CRUD API (Backend)  (Done)| US-PROD-01, US-PROD-02, US-PROD-03 | 5 | P1 | S3 | CAT-01 | `GET/POST/PUT/DELETE /api/products`; POST also creates inventory record with initial_stock; DELETE = soft-delete (is_active=false); SKU uniqueness enforced (Done) |
| PROD-02 | Product Search & Filter API  (Done)| US-PROD-04 | 2 | P1 | S3 | PROD-01 | `GET /api/products?search=&category_id=&page=&per_page=&sort=&order=`; GIN full-text search on name; pagination with meta |
| PROD-03 | Product Pinia Store  (Done)| — | 2 | P1 | S3 | SETUP-07 | `product.js` store: products[], fetch(), create(), update(), remove(), search/filter state (Done) |
| PROD-04 | Products View (Frontend)  (Done)| US-PROD-01–04 | 5 | P1 | S3 | PROD-01, PROD-02, PROD-03, SETUP-15 | DataTable (SKU, Name, Category, Cost, Price, Stock, Status), search bar, category filter dropdown, Create/Edit form (validated), soft-delete with confirmation |

---

### Epic 3: Inventory Management

| ID | Title | User Story | SP | Priority | Sprint | Dependencies | Acceptance Criteria |
|---|---|---|:---:|:---:|:---:|---|---|
| INV-01 | Inventory List API (Backend)  (Done)| US-INV-01 | 2 | P1 | S4 | PROD-01 | `GET /api/inventory` returns product list with stock_quantity, low_stock_threshold, is_low_stock flag; supports `?low_stock=true&search=` filter |
| INV-02 | Stock Adjustment API (Backend)  (Done)| US-INV-02 | 3 | P1 | S4 | INV-01 | `POST /api/inventory/adjust` validates type enum (restock/damage/correction/return/other), updates stock, creates inventory_log; prevents stock < 0 |
| INV-03 | Inventory Log API (Backend)  (Done)| US-INV-03 | 2 | P1 | S4 | INV-02 | `GET /api/inventory/logs?product_id=&date_from=&date_to=&page=` returns paginated audit trail with stock_before/after, user, notes |
| INV-04 | Inventory Pinia Store  (Done)| — | 2 | P1 | S4 | SETUP-07 | `inventory.js` store: stocks[], fetch(), adjust(), fetchLogs() |
| INV-05 | Inventory View (Frontend)  (Done)| US-INV-01, US-INV-02 | 5 | P1 | S4 | INV-01, INV-02, INV-04, SETUP-15 | DataTable (SKU, Product, Stock, Threshold, Status badge), Adjustment modal (type dropdown, quantity, notes), stock change reflected immediately |
| INV-06 | Inventory Log View (Frontend)  (Done)| US-INV-03 | 3 | P2 | S4 | INV-03, INV-04 | Filterable log table (date range, product), shows type badge, quantity_change (+/-), stock before/after, user, notes |

---

### Epic 4: Point of Sale (POS) & Transactions

| ID | Title | User Story | SP | Priority | Sprint | Dependencies | Acceptance Criteria |
|---|---|---|:---:|:---:|:---:|---|---|
| POS-01 | Product Search Component (POS)  (Done)| US-POS-01 | 3 | P1 | S5 | PROD-02 | Debounced search (< 300ms) by name/SKU, displays product grid/list with name, price, stock; click adds to cart |
| POS-02 | Cart Store (Pinia)  (Done)| US-POS-02, US-POS-03 | 3 | P1 | S5 | SETUP-07 | `cart.js` store: items[], addItem(), removeItem(), updateQuantity(), clearCart(), total computed, itemCount computed |
| POS-03 | Cart UI Component  (Done)| US-POS-02, US-POS-03 | 3 | P1 | S5 | POS-02 | Cart panel: item list (name, qty, price, subtotal), quantity +/- buttons, remove button, running total, clear cart button |
| POS-04 | Create Transaction API (Backend)  (Done)| US-POS-04, US-INV-04 | 8 | P1 | S5 | PROD-01, INV-02 | `POST /api/transactions` — atomic DB transaction: validate stock, create transaction (with invoice_number), create transaction_items (price snapshots), create payment, decrement inventory, log in inventory_logs (type=sale); returns full transaction with change_due |
| POS-05 | Payment Modal (Frontend)  (Done)| US-POS-04 | 3 | P1 | S5 | POS-04, POS-02 | Modal shows total, amount_paid input (numeric), change_due calculated live, Confirm button calls API, clears cart on success |
| POS-06 | POS View (Full Layout)  (Done)| US-POS-01–04 | 5 | P1 | S5 | POS-01, POS-03, POS-05 | Split layout: left = product search/grid, right = cart + totals + pay button; matches Heritage design; keyboard-friendly |
| POS-07 | Invoice Number Generation  (Done)| — | 2 | P1 | S5 | POS-04 | `INV-YYYYMMDD-NNNN` format; daily sequential counter; unique constraint |
| POS-08 | Digital Receipt View  (Done)| US-POS-05 | 3 | P1 | S6 | POS-04 | `GET /api/transactions/{id}` renders receipt: store name, date/time, cashier, items, totals, payment info, invoice number |
| POS-09 | Receipt Component (Frontend)  (Done)| US-POS-05 | 3 | P1 | S6 | POS-08 | Receipt view/component displayed after checkout; print-friendly CSS (@media print) |
| POS-10 | Transaction List API (Backend)  (Done)| — | 2 | P1 | S6 | POS-04 | `GET /api/transactions?date_from=&date_to=&cashier_id=&status=&page=` — admin only |
| POS-11 | Void Transaction API (Backend)  (Done)| US-POS-06 | 5 | P1 | S6 | POS-04 | `PUT /api/transactions/{id}/void` — atomic: mark voided, restore stock, log inventory (type=void), mark payment refunded; admin only; same-day only |
| POS-12 | Transaction History View (Frontend)  (Done)| — | 3 | P1 | S6 | POS-10, POS-11 | DataTable of transactions (invoice, date, cashier, total, status badge), detail modal, void button (admin) |

---

### Epic 5: Reporting

| ID | Title | User Story | SP | Priority | Sprint | Dependencies | Acceptance Criteria |
|---|---|---|:---:|:---:|:---:|---|---|
| RPT-01 | Daily Cashier Report API | US-RPT-01, US-RPT-02 | 3 | P1 | S7 | POS-04 | `GET /api/reports/daily?date=&cashier_id=` returns: total_transactions, voided_count, gross_revenue, total_cogs, gross_profit, total_items_sold, cash_collected, transaction list; cashier sees own data only |
| RPT-02 | Daily Report View (Frontend) | US-RPT-01, US-RPT-02 | 3 | P1 | S7 | RPT-01 | Date picker, cashier filter (admin only), summary cards (Heritage card style), transaction breakdown table |
| RPT-03 | Financial Report API | US-RPT-03, US-RPT-04 | 5 | P1 | S7 | POS-04 | `GET /api/reports/financial?date_from=&date_to=` returns: revenue, cogs, profit, margin%, transaction_count, top_products_by_quantity (top 10), top_products_by_revenue (top 10), daily_breakdown |
| RPT-04 | Financial Report View (Frontend) | US-RPT-03, US-RPT-04 | 5 | P1 | S7 | RPT-03 | Date range picker, summary cards (Revenue, COGS, Profit, Margin%), top products tables, daily breakdown table |
| RPT-05 | Report Pinia Store | — | 2 | P1 | S7 | SETUP-07 | `report.js` store: daily data, financial data, fetchDaily(), fetchFinancial() |

---

### Epic 6: Dashboard

| ID | Title | User Story | SP | Priority | Sprint | Dependencies | Acceptance Criteria |
|---|---|---|:---:|:---:|:---:|---|---|
| DASH-01 | Admin Dashboard View  (Done)| — | 5 | P1 | S7 | Displays real-time top selling menus analytics in 31 days (adhering to antislop-ui guidelines, no fake summary cards); quick-action buttons | Summary cards: today's revenue, today's profit, today's transactions, low-stock count; recent transactions list; quick-action buttons (Go to POS, Add Product) |
| DASH-02 | Low-Stock Alert Widget | US-INV-05 | 2 | P2 | S7 | INV-01 | Dashboard badge showing count of low-stock products; expandable list with product name, current stock, threshold |

---

### Epic 7: Enhancements (v1.1)

| ID | Title | User Story | SP | Priority | Sprint | Dependencies | Acceptance Criteria |
|---|---|---|:---:|:---:|:---:|---|---|
| ENH-01 | Report Export — CSV | US-RPT-05 | 3 | P2 | S8 | RPT-01, RPT-03 | Download buttons on daily and financial report views; generates CSV with proper headers |
| ENH-02 | Report Export — PDF | US-RPT-05 | 5 | P2 | S8 | RPT-01, RPT-03 | PDF generation (dompdf or browser print-to-PDF); formatted with Heritage branding |
| ENH-03 | Receipt Thermal Printing | US-POS-05 | 5 | P2 | S8 | POS-09 | Print receipt to thermal printer (58/80mm); ESC/POS commands or CSS @media print optimized |
| ENH-04 | Barcode Scanner Support | — | 3 | P2 | S9 | PROD-01, POS-01 | POS search field accepts barcode scanner input (keyboard wedge); matches product by barcode field; auto-adds to cart |
| ENH-05 | Low-Stock Alerts (Full) | US-INV-05 | 3 | P2 | S9 | DASH-02 | Configurable threshold per product; notification toast when stock reaches threshold during transaction |
| ENH-06 | Inventory Log Full UI | US-INV-03 | 3 | P2 | S9 | INV-06 | Enhanced log view with export, date range charts, filter by adjustment_type |

---

### Epic 8: Advanced Features (v1.2)

| ID | Title | User Story | SP | Priority | Sprint | Dependencies | Acceptance Criteria |
|---|---|---|:---:|:---:|:---:|---|---|
| ADV-01 | Product Image Upload | — | 5 | P3 | Backlog | PROD-01 | Image upload on product form; stored locally in CI4 `writable/uploads`; displayed in product list and POS |
| ADV-02 | Discount / Promo Management | — | 8 | P3 | Backlog | POS-04 | Discount model (%, fixed); apply to cart items or total; reflected in transaction and reports |
| ADV-03 | Dashboard Analytics Charts | — | 5 | P3 | Backlog | RPT-03 | Revenue/profit line chart (Chart.js or ApexCharts); top products bar chart; 7/30 day trends |
| ADV-04 | Multiple Price Tiers | — | 5 | P3 | Backlog | PROD-01, POS-04 | Wholesale vs retail price per product; selectable during POS checkout |

---

### Epic 9: Payment Gateway (v2.0)

| ID | Title | User Story | SP | Priority | Sprint | Dependencies | Acceptance Criteria |
|---|---|---|:---:|:---:|:---:|---|---|
| PAY-01 | Payment Gateway Research | — | 3 | P4 | Backlog | — | Evaluate Midtrans, Xendit, Stripe; document API requirements, fees, settlement flow |
| PAY-02 | Payment Gateway Integration (QRIS) | — | 13 | P4 | Backlog | PAY-01, POS-04 | QRIS payment flow: generate QR, poll for payment status, confirm transaction; gateway_reference stored |
| PAY-03 | Payment Gateway — Credit Card | — | 8 | P4 | Backlog | PAY-01, POS-04 | Credit card tokenization + charge via gateway; PCI-DSS compliance via hosted fields |
| PAY-04 | Payment Reconciliation Dashboard | — | 5 | P4 | Backlog | PAY-02, RPT-03 | Reconcile gateway settlements with transaction records; flag discrepancies |

---

## Backlog Summary

| Epic | Items | Total SP | Priority Range |
|---|:---:|:---:|---|
| 0 — Foundation | 15 | 34 | P0 |
| 1 — Auth & Users | 11 | 26 | P1 |
| 2 — Products & Categories | 6 | 20 | P1 |
| 3 — Inventory | 6 | 17 | P1–P2 |
| 4 — POS & Transactions | 12 | 43 | P1 |
| 5 — Reporting | 5 | 18 | P1 |
| 6 — Dashboard | 2 | 7 | P1–P2 |
| 7 — Enhancements (v1.1) | 6 | 22 | P2 |
| 8 — Advanced (v1.2) | 4 | 23 | P3 |
| 9 — Payment Gateway (v2.0) | 4 | 29 | P4 |
| **TOTAL** | **71** | **239** | — |
