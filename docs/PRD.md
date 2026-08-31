# Product Requirements Document (PRD) - JauharPOS

> **Version**: 1.1  
> **Last Updated**: 2026-08-31  
> **Author**: JauharPOS Development Team  
> **Status**: Draft

---

## 1. Overview

JauharPOS is a lightweight, self-hosted Point of Sale (POS) system designed for a single merchant (small-to-medium retail store) to manage daily sales operations, track inventory in real-time, and generate actionable financial reports. Built with modern web technologies and scalability in mind, the system lays the groundwork for future integrations such as cashless payment gateways (Midtrans, Xendit, Stripe).

### 1.1. Problem Statement
Small merchants in Indonesia often rely on manual bookkeeping or expensive SaaS POS subscriptions. JauharPOS aims to provide a **free, self-hosted, open-source** alternative that covers the essential POS workflow without recurring costs.

### 1.2. Goals
1. Provide a fast, intuitive POS interface for cashiers to process sales quickly.
2. Enable real-time inventory tracking with SKU-based product management.
3. Generate daily cashier reports and periodic merchant financial reports.
4. Build a clean, extensible architecture for future payment gateway integration.

### 1.3. Success Metrics
| Metric | Target |
|---|---|
| Transaction processing time | < 5 seconds from scan/input to receipt |
| Inventory accuracy | 100% match between system stock and actual stock after reconciliation |
| Daily report generation | Available within 1 second on demand |
| System uptime (local) | 99% during operating hours |

---

## 2. Target Audience

### 2.1. User Personas

#### Persona 1: Cashier (Operator)
- **Name**: Rina (23 tahun)
- **Role**: Cashier / Kasir
- **Tech Proficiency**: Basic (can use a web browser, smartphone)
- **Goals**: Process transactions quickly, avoid mistakes, print receipts, view shift summary.
- **Pain Points**: Slow systems cause queues; manual price lookup is error-prone.

#### Persona 2: Store Owner / Merchant (Admin)
- **Name**: Pak Jauhar (45 tahun)
- **Role**: Store Owner / Administrator
- **Tech Proficiency**: Intermediate (uses Excel, manages WhatsApp Business)
- **Goals**: Monitor daily revenue, control inventory, understand profit margins, manage staff access.
- **Pain Points**: Lacks visibility into real-time stock; monthly financial reconciliation is tedious.

### 2.2. User Roles & Permissions

| Permission | Admin | Cashier |
|---|:---:|:---:|
| Login / Logout | ✅ | ✅ |
| POS — Process Transaction | ✅ | ✅ |
| POS — Void Transaction | ✅ | ❌ |
| Products — Create / Edit / Delete | ✅ | ❌ |
| Products — View | ✅ | ✅ |
| Inventory — Adjust Stock | ✅ | ❌ |
| Inventory — View Stock | ✅ | ✅ |
| Categories — Manage | ✅ | ❌ |
| Reports — Daily Cashier Report | ✅ | ✅ (own shift only) |
| Reports — Financial Report | ✅ | ❌ |
| Users — Manage | ✅ | ❌ |

---

## 3. Core Features (MVP)

### 3.1. Authentication & Authorization

#### User Stories
- **US-AUTH-01**: As an Admin, I want to log in with my username and password so that I can access all management features.
- **US-AUTH-02**: As a Cashier, I want to log in so that my transactions are recorded under my name.
- **US-AUTH-03**: As an Admin, I want to create and manage user accounts so that I can onboard or remove cashiers.

#### Acceptance Criteria
- [ ] Login form validates username + password.
- [ ] Failed login shows a clear error message (max 5 attempts, then lockout for 15 minutes).
- [ ] Successful login redirects to the appropriate dashboard (Admin → Admin Dashboard, Cashier → POS Screen).
- [ ] JWT token is stored securely (httpOnly cookie or localStorage with proper XSS mitigation).
- [ ] Logout invalidates the token/session.

---

### 3.2. Product & SKU Management

#### User Stories
- **US-PROD-01**: As an Admin, I want to add a new product with SKU, name, category, cost price, and selling price so that it is available for sale.
- **US-PROD-02**: As an Admin, I want to edit a product's details (name, price, category) so that information stays up-to-date.
- **US-PROD-03**: As an Admin, I want to delete (soft-delete) a product so that it no longer appears in the POS but historical data is preserved.
- **US-PROD-04**: As an Admin, I want to search and filter products by name, SKU, or category so that I can quickly find what I need.
- **US-PROD-05**: As an Admin, I want to manage product categories (create, edit, delete) to organize my inventory.

#### Acceptance Criteria
- [ ] SKU must be unique across all products; system rejects duplicates with a clear message.
- [ ] Product list supports pagination (20 items/page), search by name/SKU, and filter by category.
- [ ] Cost price and selling price must be positive numbers with max 2 decimal places.
- [ ] Soft-deleted products are excluded from POS search but retained in historical reports.
- [ ] Product images are optional (future enhancement).

#### Data Fields
| Field | Type | Required | Description |
|---|---|:---:|---|
| SKU | String (50) | ✅ | Unique product code, e.g., `PRD-001` |
| Name | String (255) | ✅ | Product display name |
| Category | FK | ❌ | Link to category |
| Cost Price | Decimal (12,2) | ✅ | Purchase/cost price (HPP) |
| Selling Price | Decimal (12,2) | ✅ | Price charged to customer |
| Unit | String (20) | ❌ | e.g., `pcs`, `kg`, `liter` |
| Barcode | String (50) | ❌ | EAN/UPC barcode (future: barcode scanning) |
| Is Active | Boolean | ✅ | Soft-delete flag |

---

### 3.3. Inventory Management

#### User Stories
- **US-INV-01**: As an Admin, I want to view the current stock quantity for all products so that I know what needs restocking.
- **US-INV-02**: As an Admin, I want to adjust stock manually (add for restocking, subtract for damage/loss) with a reason note.
- **US-INV-03**: As an Admin, I want to see an inventory adjustment log so that I can audit stock changes over time.
- **US-INV-04**: As a system, I want stock to automatically decrease when a transaction is completed so that inventory is always accurate.
- **US-INV-05**: As an Admin, I want to receive a low-stock alert when a product's quantity falls below a configurable threshold.

#### Acceptance Criteria
- [ ] Inventory view shows: SKU, Product Name, Current Stock, Last Updated timestamp.
- [ ] Manual adjustment requires: quantity (positive or negative), reason (enum: `restock`, `damage`, `correction`, `other`), and optional notes.
- [ ] Every adjustment (manual or transactional) is logged in `inventory_logs` with timestamp and user_id.
- [ ] Stock cannot go below 0 during a transaction (system prevents overselling).
- [ ] Low-stock threshold is configurable per product (default: 10 units); dashboard shows a badge count of low-stock items.

---

### 3.4. Point of Sale (POS) — Transaction Processing

#### User Stories
- **US-POS-01**: As a Cashier, I want to search for products by name or SKU in the POS so that I can add them to the cart quickly.
- **US-POS-02**: As a Cashier, I want to adjust the quantity of items in the cart before checkout.
- **US-POS-03**: As a Cashier, I want to see the running total as I add items so that I can confirm with the customer.
- **US-POS-04**: As a Cashier, I want to process a cash payment by entering the amount tendered so that the system calculates the change.
- **US-POS-05**: As a Cashier, I want to generate and print a receipt after a successful transaction.
- **US-POS-06**: As an Admin, I want to void a completed transaction (within the same day) so that the stock is restored and the financials are corrected.

#### Acceptance Criteria
- [ ] POS search is instant (debounced, < 300ms response).
- [ ] Cart displays: item name, quantity, unit price, subtotal per line, and grand total.
- [ ] Cart supports: add item, remove item, change quantity, clear cart.
- [ ] Checkout requires selecting a payment method (cash for MVP).
- [ ] Cash payment: system shows `Amount Tendered`, `Change Due`.
- [ ] On successful checkout:
  - Transaction record is created with status `completed`.
  - Transaction items are recorded with snapshot prices.
  - Stock is decremented for each item.
  - Payment record is created.
- [ ] Void transaction restores stock and marks transaction as `voided`.
- [ ] Receipt includes: store name, date/time, cashier name, items, totals, payment info, and a transaction ID.

#### User Flow — POS Checkout
```
┌─────────────────────────────────────────────────────────┐
│                     POS SCREEN                          │
│                                                         │
│  ┌──────────────────────┐  ┌──────────────────────────┐ │
│  │   PRODUCT SEARCH     │  │       CART               │ │
│  │   [🔍 Search...]     │  │                          │ │
│  │                      │  │  Item A  x2  Rp 20.000   │ │
│  │  ┌────┐ ┌────┐       │  │  Item B  x1  Rp 15.000   │ │
│  │  │ A  │ │ B  │       │  │                          │ │
│  │  └────┘ └────┘       │  │  ─────────────────────── │ │
│  │  ┌────┐ ┌────┐       │  │  Total:     Rp 35.000    │ │
│  │  │ C  │ │ D  │       │  │                          │ │
│  │  └────┘ └────┘       │  │  [💳 BAYAR]              │ │
│  └──────────────────────┘  └──────────────────────────┘ │
└─────────────────────────────────────────────────────────┘
                        │
                        ▼
              ┌──────────────────┐
              │  PAYMENT MODAL   │
              │                  │
              │  Total: Rp35.000 │
              │  Bayar: [______] │
              │  Kembalian: Rp-  │
              │                  │
              │  [KONFIRMASI]    │
              └──────────────────┘
                        │
                        ▼
              ┌──────────────────┐
              │  RECEIPT / STRUK │
              │                  │
              │  JauharPOS       │
              │  31/08/2026      │
              │  Kasir: Rina     │
              │  ──────────────  │
              │  Item A x2 20k   │
              │  Item B x1 15k   │
              │  ──────────────  │
              │  TOTAL   35.000  │
              │  BAYAR   50.000  │
              │  KEMBALI 15.000  │
              │                  │
              │  [🖨️ PRINT]     │
              └──────────────────┘
```

---

### 3.5. Reporting

#### 3.5.1. Daily Cashier Report

##### User Stories
- **US-RPT-01**: As a Cashier, I want to see my daily transaction summary (total transactions, total revenue, items sold) at the end of my shift.
- **US-RPT-02**: As an Admin, I want to see the daily cashier report for any cashier on any date.

##### Acceptance Criteria
- [ ] Report shows: date, cashier name, number of transactions, total revenue, total items sold, and breakdown by payment method.
- [ ] Cashier can only view their own daily report; Admin can view all.
- [ ] Report is exportable as PDF or CSV.

##### Report Fields
| Field | Description |
|---|---|
| Date | Report date |
| Cashier | Name of the cashier |
| Total Transactions | Count of completed transactions |
| Total Voided | Count of voided transactions |
| Gross Revenue | Sum of all completed transaction totals |
| Total Items Sold | Sum of all quantities across transaction items |
| Cash Collected | Total cash payments received |

#### 3.5.2. Merchant Financial Report

##### User Stories
- **US-RPT-03**: As an Admin, I want to see revenue, COGS, and gross profit for a selected date range so that I can monitor business performance.
- **US-RPT-04**: As an Admin, I want to see a breakdown of top-selling products over a period.
- **US-RPT-05**: As an Admin, I want to export the financial report as PDF or CSV.

##### Acceptance Criteria
- [ ] Report allows date range selection (from date — to date).
- [ ] Report shows: Total Revenue, Total COGS, Gross Profit, Gross Margin %, and transaction count.
- [ ] Top 10 best-selling products by quantity and by revenue are displayed.
- [ ] Report is exportable as PDF and CSV.

##### Report Fields
| Field | Formula |
|---|---|
| Total Revenue | SUM(transactions.total_amount) WHERE status = 'completed' |
| Total COGS | SUM(transactions.total_cogs) WHERE status = 'completed' |
| Gross Profit | Total Revenue - Total COGS |
| Gross Margin % | (Gross Profit / Total Revenue) × 100 |
| Transaction Count | COUNT(transactions) WHERE status = 'completed' |

---

## 4. Non-Functional Requirements

### 4.1. Performance
| Requirement | Target |
|---|---|
| POS product search response | < 300ms |
| Transaction processing (checkout) | < 2 seconds |
| Report generation (daily) | < 1 second |
| Report generation (financial, 1 year range) | < 5 seconds |
| Page load (SPA initial) | < 3 seconds |
| Concurrent users supported | Up to 5 (local network) |

### 4.2. Security
- Passwords are hashed using `bcrypt` (cost factor 12).
- Authentication via JWT with configurable expiration (default: 8 hours for cashier shifts).
- All API endpoints require authentication except `/api/auth/login`.
- Role-based access control (RBAC) enforced at the API middleware level.
- Input validation and sanitization on all endpoints to prevent SQL injection and XSS.
- CORS configured to allow only the frontend origin.

### 4.3. Reliability & Data Integrity
- All financial transactions use database transactions (`BEGIN ... COMMIT`) to ensure atomicity.
- Stock decrements and transaction creation are wrapped in a single DB transaction.
- Soft deletes for products and voided transactions preserve audit trails.

### 4.4. Usability
- Responsive design: optimized for tablet (primary POS device) and desktop.
- Bahasa Indonesia as the primary UI language.
- Keyboard shortcuts for common POS actions (e.g., `F1` = Search, `F8` = Pay, `Esc` = Cancel).

### 4.5. Deployment
- **Phase 1 (MVP)**: Local deployment on the merchant's machine or local network.
- **Phase 2 (Future)**: Cloud deployment option (Docker-based).

---

## 5. Technology Stack

| Layer | Technology | Notes |
|---|---|---|
| Backend Framework | CodeIgniter 4 | Installed via Composer |
| Frontend Framework | Vue.js 3 (Composition API) | Built with Vite |
| CSS Framework | Tailwind CSS 3 | Utility-first styling |
| Database | PostgreSQL 14+ | Local instance |
| API Format | RESTful JSON | Standard HTTP methods |
| Authentication | JWT (via `firebase/php-jwt`) | Token-based auth |
| State Management | Pinia | Vue 3 recommended store |
| HTTP Client (FE) | Axios | Promise-based HTTP client |

---

## 6. Feature Prioritization (MoSCoW)

### Must Have (MVP)
- User authentication (login/logout)
- Product CRUD with SKU
- Category management
- Inventory stock view and manual adjustment
- POS cart & cash checkout
- Transaction recording
- Receipt generation (digital)
- Daily cashier report
- Merchant financial report (basic)

### Should Have (v1.1)
- Inventory adjustment log / audit trail
- Low-stock alerts on dashboard
- Receipt printing (thermal printer support)
- Report export (PDF/CSV)
- Barcode scanning support

### Could Have (v1.2)
- Product image upload
- Multiple price tiers (wholesale vs retail)
- Discount / promo management
- Dashboard analytics with charts

### Won't Have (Future / Out of Scope for MVP)
- Payment gateway integration (Midtrans, Xendit, Stripe)
- Multi-store / multi-branch support
- Customer loyalty program
- E-commerce integration
- Mobile native app

---

## 7. Roadmap

```mermaid
gantt
    title JauharPOS Development Roadmap
    dateFormat  YYYY-MM-DD
    section Phase 1 - MVP
    Project Setup & DB         :done, p1a, 2026-08-31, 3d
    Auth Module                :p1b, after p1a, 4d
    Product & Category CRUD    :p1c, after p1b, 5d
    Inventory Management       :p1d, after p1c, 4d
    POS & Transaction          :p1e, after p1d, 7d
    Reporting                  :p1f, after p1e, 5d
    Testing & Bug Fix          :p1g, after p1f, 5d

    section Phase 2 - Enhancements
    Receipt Printing           :p2a, after p1g, 3d
    Barcode Support            :p2b, after p2a, 3d
    Report Export (PDF/CSV)    :p2c, after p2b, 4d
    Low-Stock Alerts           :p2d, after p2c, 2d

    section Phase 3 - Payment Gateway
    Payment Gateway Research   :p3a, after p2d, 3d
    Midtrans/Xendit Integration:p3b, after p3a, 10d
    Testing & Go-Live          :p3c, after p3b, 5d
```

---

## 8. Glossary

| Term | Definition |
|---|---|
| SKU | Stock Keeping Unit — a unique identifier for each product |
| COGS | Cost of Goods Sold — the direct cost of producing/purchasing the goods sold |
| HPP | Harga Pokok Penjualan — Indonesian term for COGS |
| Gross Profit | Revenue minus COGS |
| Gross Margin | Gross Profit divided by Revenue, expressed as a percentage |
| POS | Point of Sale — the system/interface where a retail transaction is completed |
| MVP | Minimum Viable Product — the first release with core features only |
| QRIS | Quick Response Code Indonesian Standard — Indonesia's unified QR payment standard |
