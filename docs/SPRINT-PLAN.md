# Sprint Plan — JauharPOS

> **Version**: 1.0  
> **Last Updated**: 2026-08-31  
> **Sprint Duration**: 1 minggu (5 hari kerja)  
> **Developer**: Solo developer  
> **Velocity Target**: ~20 Story Points / sprint  
> **Reference**: [BACKLOG.md](file:///home/alfida/projects/jauharpos/docs/BACKLOG.md)

---

## Sprint Overview

```mermaid
gantt
    title JauharPOS Sprint Plan
    dateFormat YYYY-MM-DD
    axisFormat %d %b

    section Phase 1 — MVP
    S1 - Foundation & Infra       :s1, 2026-09-01, 5d
    S2 - Auth & User Management   :s2, after s1, 5d
    S3 - Products & Categories     :s3, after s2, 5d
    S4 - Inventory Management      :s4, after s3, 5d
    S5 - POS Core (Cart+Checkout)  :s5, after s4, 5d
    S6 - POS Complete (Receipt+Void) :s6, after s5, 5d
    S7 - Reports & Dashboard       :s7, after s6, 5d

    section Stabilization
    S8 - Testing & Bug Fixes       :s8, after s7, 5d

    section Phase 2 — Enhancements
    S9 - Export, Print, Barcode    :s9, after s8, 5d
    S10 - Polish & Low-Stock       :s10, after s9, 5d
```

---

## Sprint Breakdown

### Sprint 1 — Foundation & Infrastructure
> **Tanggal**: 01 Sep – 05 Sep 2026  
> **Goal**: Seluruh scaffolding backend (CI4), frontend (Vue 3 + Tailwind), database, dan base UI components berjalan dan terhubung.  
> **Total SP**: 34

| ID | Task | SP | Status |
|---|---|:---:|:---:|
| SETUP-01 | PostgreSQL Database Setup | 2 | To Do |
| SETUP-02 | CI4 Backend Scaffold + `.env` | 3 | To Do |
| SETUP-03 | Vue 3 + Vite Frontend Scaffold | 3 | To Do |
| SETUP-04 | Tailwind CSS + Heritage Theme Config | 3 | To Do |
| SETUP-05 | Google Fonts + Material Icons Setup | 1 | To Do |
| SETUP-06 | Vue Router Setup (9 routes) | 2 | To Do |
| SETUP-07 | Pinia Store Setup (5 empty stores) | 1 | To Do |
| SETUP-08 | Axios API Service + Interceptors | 2 | To Do |
| SETUP-09 | Vite Proxy Configuration | 1 | To Do |
| SETUP-10 | DB Migrations (8 tables) | 5 | To Do |
| SETUP-11 | DB Triggers (updated_at) | 1 | To Do |
| SETUP-12 | DB Seeders (Admin + Sample Data) | 2 | To Do |
| SETUP-13 | CORS Filter | 2 | To Do |
| SETUP-14 | App Shell Layout (Sidebar + Header) | 3 | To Do |
| SETUP-15 | Reusable UI Components (DataTable, Modal, Toast) | 3 | To Do |

#### Sprint 1 — Definition of Done
- [ ] `php spark serve --port 8080` starts without errors
- [ ] `npm run dev` serves Vue app on :5173
- [ ] Vite proxy forwards `/api` to :8080
- [ ] `php spark migrate` creates all 8 tables
- [ ] `php spark db:seed AdminSeeder` creates admin user
- [ ] `php spark db:seed SampleDataSeeder` populates categories, products, inventory
- [ ] App shell (sidebar + header + main area) renders with Heritage theme
- [ ] DataTable, Modal, Toast components render correctly

#### Sprint 1 — Daily Plan
| Day | Focus | Tasks |
|---|---|---|
| Mon | Database + Backend | SETUP-01, SETUP-02, SETUP-10, SETUP-11 |
| Tue | Database + Backend | SETUP-12, SETUP-13 |
| Wed | Frontend Setup | SETUP-03, SETUP-04, SETUP-05, SETUP-09 |
| Thu | Frontend Infra | SETUP-06, SETUP-07, SETUP-08 |
| Fri | UI Components | SETUP-14, SETUP-15 |

---

### Sprint 2 — Authentication & User Management
> **Tanggal**: 08 Sep – 12 Sep 2026  
> **Goal**: Sistem login/logout JWT berfungsi end-to-end, route guards aktif, dan admin bisa mengelola user.  
> **Total SP**: 26

| ID | Task | SP | Status |
|---|---|:---:|:---:|
| AUTH-01 | JWT Service (Backend) | 3 | To Do |
| AUTH-02 | JWT Auth Filter (Middleware) | 3 | To Do |
| AUTH-03 | Role Filter (Middleware) | 2 | To Do |
| AUTH-04 | Login API | 3 | To Do |
| AUTH-05 | Logout API | 1 | To Do |
| AUTH-06 | Get Current User API | 1 | To Do |
| AUTH-07 | Login View (Frontend) | 3 | To Do |
| AUTH-08 | Auth Pinia Store | 2 | To Do |
| AUTH-09 | Route Guards (Navigation) | 2 | To Do |
| AUTH-10 | User CRUD API (Backend) | 3 | To Do |
| AUTH-11 | Users Management View (Frontend) | 3 | To Do |

#### Sprint 2 — Definition of Done
- [ ] Login dengan admin/admin123 berhasil mendapat JWT token
- [ ] Token tersimpan di Pinia store dan dikirim di setiap request
- [ ] Halaman protected redirect ke /login jika belum login
- [ ] Cashier tidak bisa akses halaman admin (role guard)
- [ ] Admin bisa create/edit/deactivate user dari UI
- [ ] Logout menghapus token dan redirect ke /login
- [ ] Request expired token mendapat 401 dan redirect ke /login

#### Sprint 2 — Daily Plan
| Day | Focus | Tasks |
|---|---|---|
| Mon | JWT Backend | AUTH-01, AUTH-02, AUTH-03 |
| Tue | Auth API | AUTH-04, AUTH-05, AUTH-06 |
| Wed | Auth Frontend | AUTH-07, AUTH-08, AUTH-09 |
| Thu | User Management Backend | AUTH-10 |
| Fri | User Management Frontend | AUTH-11 |

---

### Sprint 3 — Products & Categories
> **Tanggal**: 15 Sep – 19 Sep 2026  
> **Goal**: Admin bisa mengelola kategori dan produk lengkap dengan search, filter, dan pagination.  
> **Total SP**: 20

| ID | Task | SP | Status |
|---|---|:---:|:---:|
| CAT-01 | Category CRUD API (Backend) | 3 | To Do |
| CAT-02 | Categories View (Frontend) | 3 | To Do |
| PROD-01 | Product CRUD API (Backend) | 5 | To Do |
| PROD-02 | Product Search & Filter API | 2 | To Do |
| PROD-03 | Product Pinia Store | 2 | To Do |
| PROD-04 | Products View (Frontend) | 5 | To Do |

#### Sprint 3 — Definition of Done
- [ ] Category CRUD berfungsi (create/edit/delete dengan guard jika ada produk)
- [ ] Product CRUD berfungsi (create dengan initial stock, edit, soft-delete)
- [ ] SKU uniqueness enforced (409 pada duplikat)
- [ ] Product list mendukung search by name/SKU, filter by category, pagination
- [ ] Product create juga membuat record inventory dan inventory_log (type=initial)
- [ ] Frontend views menampilkan DataTable dengan search bar dan filter

#### Sprint 3 — Daily Plan
| Day | Focus | Tasks |
|---|---|---|
| Mon | Category Backend + Frontend | CAT-01, CAT-02 |
| Tue | Product Backend | PROD-01 |
| Wed | Product Backend | PROD-02 (search/filter/pagination) |
| Thu | Product Frontend | PROD-03, PROD-04 (table + search) |
| Fri | Product Frontend | PROD-04 (create/edit forms, delete) |

---

### Sprint 4 — Inventory Management
> **Tanggal**: 22 Sep – 26 Sep 2026  
> **Goal**: Admin bisa melihat stok, melakukan adjustment manual, dan melihat audit log perubahan stok.  
> **Total SP**: 17

| ID | Task | SP | Status |
|---|---|:---:|:---:|
| INV-01 | Inventory List API (Backend) | 2 | To Do |
| INV-02 | Stock Adjustment API (Backend) | 3 | To Do |
| INV-03 | Inventory Log API (Backend) | 2 | To Do |
| INV-04 | Inventory Pinia Store | 2 | To Do |
| INV-05 | Inventory View (Frontend) | 5 | To Do |
| INV-06 | Inventory Log View (Frontend) | 3 | To Do |

#### Sprint 4 — Definition of Done
- [ ] Inventory list menampilkan semua produk dengan stok, threshold, dan status low-stock
- [ ] Manual adjustment (restock/damage/correction/return/other) berhasil mengubah stok
- [ ] Stok tidak bisa di-adjust di bawah 0
- [ ] Setiap adjustment tercatat di inventory_logs dengan stock_before/after
- [ ] Inventory log view menampilkan audit trail filterable by product dan date range
- [ ] Low-stock badge/indicator muncul pada produk dengan stok ≤ threshold

#### Sprint 4 — Daily Plan
| Day | Focus | Tasks |
|---|---|---|
| Mon | Inventory Backend | INV-01, INV-02 |
| Tue | Inventory Backend | INV-03 |
| Wed | Frontend Store + View | INV-04, INV-05 (table + low-stock indicator) |
| Thu | Frontend View | INV-05 (adjustment modal) |
| Fri | Log View | INV-06 |

---

### Sprint 5 — POS Core (Cart & Checkout)
> **Tanggal**: 29 Sep – 03 Okt 2026  
> **Goal**: Kasir bisa search produk, kelola cart, dan proses pembayaran tunai dengan stok otomatis berkurang.  
> **Total SP**: 27

| ID | Task | SP | Status |
|---|---|:---:|:---:|
| POS-01 | Product Search Component (POS) | 3 | To Do |
| POS-02 | Cart Store (Pinia) | 3 | To Do |
| POS-03 | Cart UI Component | 3 | To Do |
| POS-04 | Create Transaction API (Backend) | 8 | To Do |
| POS-05 | Payment Modal (Frontend) | 3 | To Do |
| POS-06 | POS View (Full Layout) | 5 | To Do |
| POS-07 | Invoice Number Generation | 2 | To Do |

#### Sprint 5 — Definition of Done
- [ ] POS search menampilkan produk (debounced < 300ms) dan bisa ditambahkan ke cart
- [ ] Cart menampilkan item, quantity (+/- buttons), subtotal per item, dan grand total
- [ ] Cart support: add, remove, update quantity, clear
- [ ] Payment modal menghitung change_due secara live
- [ ] Checkout (POST /api/transactions) bersifat atomic:
  - Transaction + items + payment created
  - Stok berkurang sesuai quantity
  - inventory_logs (type=sale) tercatat
- [ ] Invoice number ter-generate: INV-YYYYMMDD-NNNN
- [ ] Cart di-clear setelah checkout berhasil
- [ ] Overselling dicegah (validasi stock insufficient)

#### Sprint 5 — Daily Plan
| Day | Focus | Tasks |
|---|---|---|
| Mon | POS Frontend | POS-01, POS-02 |
| Tue | POS Frontend | POS-03 |
| Wed | Transaction Backend | POS-04 (atomic transaction), POS-07 |
| Thu | Transaction Backend | POS-04 (testing, edge cases) |
| Fri | POS Integration | POS-05, POS-06 |

---

### Sprint 6 — POS Complete (Receipt, Void, History)
> **Tanggal**: 06 Okt – 10 Okt 2026  
> **Goal**: Struk digital bisa dilihat/print, admin bisa void transaksi, dan history transaksi tersedia.  
> **Total SP**: 16

| ID | Task | SP | Status |
|---|---|:---:|:---:|
| POS-08 | Digital Receipt View (Backend) | 3 | To Do |
| POS-09 | Receipt Component (Frontend) | 3 | To Do |
| POS-10 | Transaction List API (Backend) | 2 | To Do |
| POS-11 | Void Transaction API (Backend) | 5 | To Do |
| POS-12 | Transaction History View (Frontend) | 3 | To Do |

#### Sprint 6 — Definition of Done
- [ ] Receipt tampil setelah checkout: store name, datetime, cashier, items, totals, payment, invoice
- [ ] Receipt bisa di-print (CSS @media print optimized)
- [ ] Transaction list (admin) menampilkan history filterable by date, cashier, status
- [ ] Void transaction: marks voided, restores stock, logs inventory (type=void), marks payment refunded
- [ ] Void hanya bisa dilakukan admin, hanya untuk transaksi hari yang sama
- [ ] Transaction detail modal menampilkan semua informasi termasuk status badge

#### Sprint 6 — Daily Plan
| Day | Focus | Tasks |
|---|---|---|
| Mon | Receipt Backend + Frontend | POS-08, POS-09 |
| Tue | Receipt Frontend | POS-09 (print CSS) |
| Wed | Void Backend | POS-11 (atomic void + stock restore) |
| Thu | Transaction List | POS-10 |
| Fri | Transaction History Frontend | POS-12 |

---

### Sprint 7 — Reports & Dashboard
> **Tanggal**: 13 Okt – 17 Okt 2026  
> **Goal**: Laporan harian kasir dan laporan keuangan merchant tersedia, dashboard admin menampilkan ringkasan harian.  
> **Total SP**: 25

| ID | Task | SP | Status |
|---|---|:---:|:---:|
| RPT-01 | Daily Cashier Report API | 3 | To Do |
| RPT-02 | Daily Report View (Frontend) | 3 | To Do |
| RPT-03 | Financial Report API | 5 | To Do |
| RPT-04 | Financial Report View (Frontend) | 5 | To Do |
| RPT-05 | Report Pinia Store | 2 | To Do |
| DASH-01 | Admin Dashboard View | 5 | To Do |
| DASH-02 | Low-Stock Alert Widget | 2 | To Do |

#### Sprint 7 — Definition of Done
- [ ] Daily report: date picker, cashier filter (admin only), summary cards, transaction breakdown
- [ ] Cashier hanya melihat data sendiri; admin melihat semua
- [ ] Financial report: date range picker, revenue/COGS/profit/margin%, top 10 products, daily breakdown
- [ ] Dashboard: today's revenue, profit, transaction count, low-stock count
- [ ] Dashboard: recent transactions list dan quick-action buttons
- [ ] Low-stock widget menampilkan daftar produk dengan stok di bawah threshold

#### Sprint 7 — Daily Plan
| Day | Focus | Tasks |
|---|---|---|
| Mon | Daily Report | RPT-01, RPT-05 |
| Tue | Daily Report | RPT-02 |
| Wed | Financial Report | RPT-03 |
| Thu | Financial Report | RPT-04 |
| Fri | Dashboard | DASH-01, DASH-02 |

---

### Sprint 8 — Testing, Bug Fixes & Stabilization
> **Tanggal**: 20 Okt – 24 Okt 2026  
> **Goal**: MVP stabil, semua flow teruji, bug diperbaiki, siap digunakan.  
> **Total SP**: ~15 (buffer sprint)

| Focus Area | Activities |
|---|---|
| **Backend Testing** | PHPUnit feature tests untuk semua API endpoints; edge cases (empty cart, insufficient stock, duplicate SKU, last admin delete) |
| **Frontend Testing** | Manual testing semua views dan flows; fix UI bugs; responsive check (tablet + desktop) |
| **Integration Testing** | Full flow: Login → Add Product → Adjust Stock → POS Checkout → View Receipt → View Reports |
| **Security Review** | JWT expiry handling, role guard edge cases, input validation / SQL injection, XSS prevention |
| **Performance Check** | POS search < 300ms, checkout < 2s, report generation < 5s |
| **Documentation** | Update docs jika ada perubahan dari implementasi; README.md setup instructions |

#### Sprint 8 — Definition of Done
- [ ] Semua API endpoints return correct status codes untuk happy path dan error cases
- [ ] Semua frontend views berfungsi tanpa console errors
- [ ] Full POS flow berjalan lancar dari login hingga receipt
- [ ] Edge cases handled gracefully (empty cart, stock = 0, void non-same-day, etc.)
- [ ] Heritage design consistent di semua halaman

---

### Sprint 9 — Export, Print & Barcode (v1.1)
> **Tanggal**: 27 Okt – 31 Okt 2026  
> **Goal**: Laporan bisa di-export ke CSV/PDF, receipt bisa di-print ke thermal printer, barcode scanner didukung.  
> **Total SP**: 16

| ID | Task | SP | Status |
|---|---|:---:|:---:|
| ENH-01 | Report Export — CSV | 3 | To Do |
| ENH-02 | Report Export — PDF | 5 | To Do |
| ENH-03 | Receipt Thermal Printing | 5 | To Do |
| ENH-04 | Barcode Scanner Support | 3 | To Do |

#### Sprint 9 — Definition of Done
- [ ] Daily dan financial report punya tombol "Download CSV"
- [ ] Daily dan financial report punya tombol "Download PDF" (branded Heritage)
- [ ] Receipt bisa di-print ke thermal printer (58/80mm format)
- [ ] POS search field menerima input barcode scanner dan auto-add ke cart

---

### Sprint 10 — Polish & Enhanced Features (v1.1)
> **Tanggal**: 03 Nov – 07 Nov 2026  
> **Goal**: Low-stock alerts penuh, inventory log UI enhanced, final polish.  
> **Total SP**: 8

| ID | Task | SP | Status |
|---|---|:---:|:---:|
| ENH-05 | Low-Stock Alerts (Full) | 3 | To Do |
| ENH-06 | Inventory Log Full UI | 3 | To Do |
| — | Final UI Polish & Edge Cases | 2 | To Do |

#### Sprint 10 — Definition of Done
- [ ] Notifikasi toast muncul saat stok produk mencapai threshold selama transaksi
- [ ] Threshold bisa diubah per produk
- [ ] Inventory log view bisa di-export dan filter by adjustment type
- [ ] Semua UI consistent, no broken layouts, no console errors

---

## Phase Summary

| Phase | Sprints | Duration | SP Total | Target Completion |
|---|:---:|---|:---:|---|
| **Phase 1 — MVP** | S1–S7 | 7 minggu | 165 | 17 Okt 2026 |
| **Stabilization** | S8 | 1 minggu | ~15 | 24 Okt 2026 |
| **Phase 2 — v1.1** | S9–S10 | 2 minggu | 24 | 07 Nov 2026 |
| **Total** | **10 sprints** | **10 minggu** | **~204** | **07 Nov 2026** |

---

## Milestone Checkpoints

```mermaid
graph LR
    M1["M1: Foundation Ready<br/>05 Sep 2026<br/>Backend + Frontend + DB running"]
    M2["M2: Auth Complete<br/>12 Sep 2026<br/>Login/Logout + User Management"]
    M3["M3: Product Module<br/>19 Sep 2026<br/>Full CRUD + Search"]
    M4["M4: Inventory Module<br/>26 Sep 2026<br/>Stock + Adjustment + Logs"]
    M5["M5: POS Core<br/>03 Okt 2026<br/>Cart + Cash Checkout working"]
    M6["M6: POS Complete<br/>10 Okt 2026<br/>Receipt + Void + History"]
    M7["M7: MVP Done<br/>17 Okt 2026<br/>Reports + Dashboard"]
    M8["M8: MVP Stable<br/>24 Okt 2026<br/>Tested + Bug-fixed"]
    M9["M9: v1.1 Done<br/>07 Nov 2026<br/>Export + Print + Barcode"]

    M1 --> M2 --> M3 --> M4 --> M5 --> M6 --> M7 --> M8 --> M9
```

---

## Risk & Mitigation

| Risk | Impact | Likelihood | Mitigation |
|---|---|---|---|
| Sprint 5 (POS Core) overflow — atomic transaction complexity | High | Medium | POS-04 allocated 8 SP; buffer time on Thu for edge case testing |
| PostgreSQL connection issues | Medium | Low | Test connection in Sprint 1 Day 1; document troubleshooting in README |
| Heritage theme inconsistency across views | Low | Medium | Reusable components (SETUP-15) built in Sprint 1; design review every Friday |
| Solo developer burnout over 10 sprints | Medium | Medium | Sprint 8 is buffer/stabilization; avoid scope creep; strict MoSCoW adherence |
| JWT token handling edge cases (expired mid-session) | Medium | Medium | Axios interceptor handles 401 → redirect to login (SETUP-08) |

---

## Velocity Tracking Template

Track actual velocity per sprint to refine future estimates:

| Sprint | Planned SP | Completed SP | Velocity | Notes |
|---|:---:|:---:|:---:|---|
| S1 | 34 | — | — | Foundation (larger than average — setup-heavy) |
| S2 | 26 | — | — | |
| S3 | 20 | — | — | |
| S4 | 17 | — | — | |
| S5 | 27 | — | — | POS Core (complex) |
| S6 | 16 | — | — | |
| S7 | 25 | — | — | |
| S8 | ~15 | — | — | Buffer |
| S9 | 16 | — | — | |
| S10 | 8 | — | — | |
