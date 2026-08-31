# Database Schema - JauharPOS

> **Version**: 1.1  
> **Last Updated**: 2026-08-31  
> **Database**: PostgreSQL 14+  
> **Database Name**: `jauharpos_db`  
> **Owner**: `jauharpos`

---

## 1. Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ transactions : "processes"
    users ||--o{ inventory_logs : "performs"
    categories ||--o{ products : "categorizes"
    products ||--|| inventory : "has stock"
    products ||--o{ transaction_items : "included in"
    products ||--o{ inventory_logs : "tracked by"
    transactions ||--o{ transaction_items : "contains"
    transactions ||--o{ payments : "paid via"

    users {
        serial id PK
        varchar username UK
        varchar password_hash
        varchar full_name
        varchar role
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    categories {
        serial id PK
        varchar name UK
        text description
        timestamp created_at
        timestamp updated_at
    }

    products {
        serial id PK
        varchar sku UK
        varchar barcode UK
        varchar name
        int category_id FK
        decimal cost_price
        decimal selling_price
        varchar unit
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    inventory {
        serial id PK
        int product_id FK_UK
        int stock_quantity
        int low_stock_threshold
        timestamp last_updated
    }

    transactions {
        serial id PK
        varchar invoice_number UK
        int user_id FK
        decimal total_amount
        decimal total_cogs
        decimal total_profit
        varchar status
        text notes
        timestamp created_at
    }

    transaction_items {
        serial id PK
        int transaction_id FK
        int product_id FK
        varchar product_name_snapshot
        varchar sku_snapshot
        int quantity
        decimal unit_price
        decimal unit_cost
        decimal subtotal
        decimal subtotal_cost
    }

    payments {
        serial id PK
        int transaction_id FK
        varchar payment_method
        decimal amount_paid
        decimal change_due
        varchar payment_status
        varchar gateway_reference
        jsonb gateway_response
        timestamp created_at
    }

    inventory_logs {
        serial id PK
        int product_id FK
        int user_id FK
        varchar adjustment_type
        int quantity_change
        int stock_before
        int stock_after
        varchar reference_type
        int reference_id
        text notes
        timestamp created_at
    }
```

---

## 2. Database Initialization

```sql
-- ============================================================
-- Step 1: Create user and database (run as postgres superuser)
-- ============================================================

CREATE USER jauharpos WITH PASSWORD '181818';
CREATE DATABASE jauharpos_db
    OWNER jauharpos
    ENCODING 'UTF8'
    LC_COLLATE 'en_US.UTF-8'
    LC_CTYPE 'en_US.UTF-8'
    TEMPLATE template0;

GRANT ALL PRIVILEGES ON DATABASE jauharpos_db TO jauharpos;

-- Connect to the new database
\c jauharpos_db

-- Grant schema permissions
GRANT ALL ON SCHEMA public TO jauharpos;
ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT ALL ON TABLES TO jauharpos;
ALTER DEFAULT PRIVILEGES IN SCHEMA public GRANT ALL ON SEQUENCES TO jauharpos;
```

---

## 3. Table Definitions (DDL)

### 3.1. `users` — Application Users

Stores all application users including administrators and cashiers.

```sql
CREATE TABLE users (
    id              SERIAL PRIMARY KEY,
    username        VARCHAR(50)  NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    full_name       VARCHAR(100) NOT NULL,
    role            VARCHAR(20)  NOT NULL DEFAULT 'cashier'
                    CHECK (role IN ('admin', 'cashier')),
    is_active       BOOLEAN      NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Index for login lookups
CREATE INDEX idx_users_username_active ON users (username) WHERE is_active = TRUE;

COMMENT ON TABLE  users IS 'Application users (admins and cashiers)';
COMMENT ON COLUMN users.role IS 'User role: admin or cashier';
COMMENT ON COLUMN users.is_active IS 'Soft delete flag; FALSE = deactivated';
```

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | SERIAL | PK | Auto-increment primary key |
| `username` | VARCHAR(50) | UNIQUE, NOT NULL | Login username |
| `password_hash` | VARCHAR(255) | NOT NULL | Bcrypt hashed password |
| `full_name` | VARCHAR(100) | NOT NULL | Display name |
| `role` | VARCHAR(20) | NOT NULL, CHECK | `admin` or `cashier` |
| `is_active` | BOOLEAN | NOT NULL, DEFAULT TRUE | Soft-delete flag |
| `created_at` | TIMESTAMP | NOT NULL, DEFAULT NOW | Record creation time |
| `updated_at` | TIMESTAMP | NOT NULL, DEFAULT NOW | Last modification time |

---

### 3.2. `categories` — Product Categories

Organizes products into logical groups.

```sql
CREATE TABLE categories (
    id              SERIAL PRIMARY KEY,
    name            VARCHAR(100) NOT NULL UNIQUE,
    description     TEXT,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

COMMENT ON TABLE categories IS 'Product categories for organizing inventory';
```

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | SERIAL | PK | Auto-increment primary key |
| `name` | VARCHAR(100) | UNIQUE, NOT NULL | Category name |
| `description` | TEXT | NULLABLE | Optional description |
| `created_at` | TIMESTAMP | NOT NULL, DEFAULT NOW | Record creation time |
| `updated_at` | TIMESTAMP | NOT NULL, DEFAULT NOW | Last modification time |

---

### 3.3. `products` — Product Master Data

Stores all product information including SKU, pricing, and categorization.

```sql
CREATE TABLE products (
    id              SERIAL PRIMARY KEY,
    sku             VARCHAR(50)    NOT NULL UNIQUE,
    barcode         VARCHAR(50)    UNIQUE,
    name            VARCHAR(255)   NOT NULL,
    category_id     INT            REFERENCES categories(id) ON DELETE SET NULL,
    cost_price      DECIMAL(12,2)  NOT NULL CHECK (cost_price >= 0),
    selling_price   DECIMAL(12,2)  NOT NULL CHECK (selling_price >= 0),
    unit            VARCHAR(20)    NOT NULL DEFAULT 'pcs',
    is_active       BOOLEAN        NOT NULL DEFAULT TRUE,
    created_at      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Indexes
CREATE INDEX idx_products_category    ON products (category_id);
CREATE INDEX idx_products_name        ON products USING gin (to_tsvector('indonesian', name));
CREATE INDEX idx_products_sku_active  ON products (sku) WHERE is_active = TRUE;
CREATE INDEX idx_products_barcode     ON products (barcode) WHERE barcode IS NOT NULL;

COMMENT ON TABLE  products IS 'Product master data with SKU and pricing';
COMMENT ON COLUMN products.sku IS 'Stock Keeping Unit — unique product identifier';
COMMENT ON COLUMN products.barcode IS 'EAN/UPC barcode for scanner support (optional)';
COMMENT ON COLUMN products.cost_price IS 'Purchase/cost price (HPP) for profit calculation';
COMMENT ON COLUMN products.selling_price IS 'Price charged to the customer';
COMMENT ON COLUMN products.unit IS 'Unit of measure: pcs, kg, liter, etc.';
COMMENT ON COLUMN products.is_active IS 'Soft delete flag; FALSE = discontinued';
```

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | SERIAL | PK | Auto-increment primary key |
| `sku` | VARCHAR(50) | UNIQUE, NOT NULL | Stock Keeping Unit |
| `barcode` | VARCHAR(50) | UNIQUE, NULLABLE | EAN/UPC barcode |
| `name` | VARCHAR(255) | NOT NULL | Product display name |
| `category_id` | INT | FK → categories.id, NULLABLE | Product category |
| `cost_price` | DECIMAL(12,2) | NOT NULL, CHECK ≥ 0 | Purchase/cost price (HPP) |
| `selling_price` | DECIMAL(12,2) | NOT NULL, CHECK ≥ 0 | Customer-facing price |
| `unit` | VARCHAR(20) | NOT NULL, DEFAULT 'pcs' | Unit of measure |
| `is_active` | BOOLEAN | NOT NULL, DEFAULT TRUE | Soft-delete flag |
| `created_at` | TIMESTAMP | NOT NULL, DEFAULT NOW | Record creation time |
| `updated_at` | TIMESTAMP | NOT NULL, DEFAULT NOW | Last modification time |

---

### 3.4. `inventory` — Current Stock Levels

Tracks the real-time stock quantity for each product. Separated from `products` for cleaner auditing and future warehouse support.

```sql
CREATE TABLE inventory (
    id                  SERIAL PRIMARY KEY,
    product_id          INT           NOT NULL UNIQUE REFERENCES products(id) ON DELETE CASCADE,
    stock_quantity      INT           NOT NULL DEFAULT 0 CHECK (stock_quantity >= 0),
    low_stock_threshold INT           NOT NULL DEFAULT 10,
    last_updated        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Index for low-stock queries
CREATE INDEX idx_inventory_low_stock ON inventory (stock_quantity, low_stock_threshold)
    WHERE stock_quantity <= low_stock_threshold;

COMMENT ON TABLE  inventory IS 'Current stock levels for each product';
COMMENT ON COLUMN inventory.stock_quantity IS 'Current available quantity';
COMMENT ON COLUMN inventory.low_stock_threshold IS 'Alert threshold; configurable per product';
```

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | SERIAL | PK | Auto-increment primary key |
| `product_id` | INT | FK → products.id, UNIQUE, NOT NULL | One-to-one with products |
| `stock_quantity` | INT | NOT NULL, DEFAULT 0, CHECK ≥ 0 | Current stock quantity |
| `low_stock_threshold` | INT | NOT NULL, DEFAULT 10 | Low-stock alert threshold |
| `last_updated` | TIMESTAMP | NOT NULL, DEFAULT NOW | Last stock change time |

---

### 3.5. `transactions` — Sales Transactions

Records each POS checkout event.

```sql
CREATE TABLE transactions (
    id              SERIAL PRIMARY KEY,
    invoice_number  VARCHAR(30)    NOT NULL UNIQUE,
    user_id         INT            NOT NULL REFERENCES users(id),
    total_amount    DECIMAL(12,2)  NOT NULL CHECK (total_amount >= 0),
    total_cogs      DECIMAL(12,2)  NOT NULL CHECK (total_cogs >= 0),
    total_profit    DECIMAL(12,2)  NOT NULL DEFAULT 0,
    status          VARCHAR(20)    NOT NULL DEFAULT 'completed'
                    CHECK (status IN ('completed', 'voided', 'pending')),
    notes           TEXT,
    created_at      TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Indexes
CREATE INDEX idx_transactions_user       ON transactions (user_id);
CREATE INDEX idx_transactions_status     ON transactions (status);
CREATE INDEX idx_transactions_created    ON transactions (created_at);
CREATE INDEX idx_transactions_date_user  ON transactions (DATE(created_at), user_id);

COMMENT ON TABLE  transactions IS 'Sales transaction headers';
COMMENT ON COLUMN transactions.invoice_number IS 'Human-readable invoice, e.g., INV-20260831-0001';
COMMENT ON COLUMN transactions.total_cogs IS 'Snapshot of total cost of goods at time of sale';
COMMENT ON COLUMN transactions.total_profit IS 'total_amount - total_cogs, stored for fast reporting';
COMMENT ON COLUMN transactions.status IS 'completed = finalized, voided = cancelled, pending = in-progress';
```

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | SERIAL | PK | Auto-increment primary key |
| `invoice_number` | VARCHAR(30) | UNIQUE, NOT NULL | Human-readable invoice number |
| `user_id` | INT | FK → users.id, NOT NULL | Cashier who processed the transaction |
| `total_amount` | DECIMAL(12,2) | NOT NULL, CHECK ≥ 0 | Total selling price of all items |
| `total_cogs` | DECIMAL(12,2) | NOT NULL, CHECK ≥ 0 | Total cost of goods sold (snapshot) |
| `total_profit` | DECIMAL(12,2) | NOT NULL, DEFAULT 0 | Calculated profit (revenue - COGS) |
| `status` | VARCHAR(20) | NOT NULL, CHECK | `completed`, `voided`, or `pending` |
| `notes` | TEXT | NULLABLE | Void reason or other notes |
| `created_at` | TIMESTAMP | NOT NULL, DEFAULT NOW | Transaction timestamp |

#### Invoice Number Format
```
INV-{YYYYMMDD}-{NNNN}
Example: INV-20260831-0042
```
Generated by: `INV-` + date + `-` + zero-padded daily sequential counter.

---

### 3.6. `transaction_items` — Line Items per Transaction

Each row represents one product line within a transaction. Prices are **snapshotted** at the time of sale to ensure historical accuracy even if product prices change later.

```sql
CREATE TABLE transaction_items (
    id                      SERIAL PRIMARY KEY,
    transaction_id          INT            NOT NULL REFERENCES transactions(id) ON DELETE CASCADE,
    product_id              INT            NOT NULL REFERENCES products(id),
    product_name_snapshot   VARCHAR(255)   NOT NULL,
    sku_snapshot            VARCHAR(50)    NOT NULL,
    quantity                INT            NOT NULL CHECK (quantity > 0),
    unit_price              DECIMAL(12,2)  NOT NULL CHECK (unit_price >= 0),
    unit_cost               DECIMAL(12,2)  NOT NULL CHECK (unit_cost >= 0),
    subtotal                DECIMAL(12,2)  NOT NULL CHECK (subtotal >= 0),
    subtotal_cost           DECIMAL(12,2)  NOT NULL CHECK (subtotal_cost >= 0)
);

-- Index for reports and lookups
CREATE INDEX idx_txn_items_transaction ON transaction_items (transaction_id);
CREATE INDEX idx_txn_items_product     ON transaction_items (product_id);

COMMENT ON TABLE  transaction_items IS 'Individual line items within a transaction';
COMMENT ON COLUMN transaction_items.product_name_snapshot IS 'Product name at time of sale (immutable)';
COMMENT ON COLUMN transaction_items.sku_snapshot IS 'SKU at time of sale (immutable)';
COMMENT ON COLUMN transaction_items.unit_price IS 'Selling price per unit at time of sale';
COMMENT ON COLUMN transaction_items.unit_cost IS 'Cost price per unit at time of sale';
COMMENT ON COLUMN transaction_items.subtotal IS 'quantity × unit_price';
COMMENT ON COLUMN transaction_items.subtotal_cost IS 'quantity × unit_cost';
```

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | SERIAL | PK | Auto-increment primary key |
| `transaction_id` | INT | FK → transactions.id, NOT NULL | Parent transaction |
| `product_id` | INT | FK → products.id, NOT NULL | Product reference |
| `product_name_snapshot` | VARCHAR(255) | NOT NULL | Product name at time of sale |
| `sku_snapshot` | VARCHAR(50) | NOT NULL | SKU at time of sale |
| `quantity` | INT | NOT NULL, CHECK > 0 | Quantity purchased |
| `unit_price` | DECIMAL(12,2) | NOT NULL, CHECK ≥ 0 | Selling price snapshot |
| `unit_cost` | DECIMAL(12,2) | NOT NULL, CHECK ≥ 0 | Cost price snapshot |
| `subtotal` | DECIMAL(12,2) | NOT NULL, CHECK ≥ 0 | quantity × unit_price |
| `subtotal_cost` | DECIMAL(12,2) | NOT NULL, CHECK ≥ 0 | quantity × unit_cost |

---

### 3.7. `payments` — Payment Records

Supports cash payments now and is designed for future payment gateway integration.

```sql
CREATE TABLE payments (
    id                  SERIAL PRIMARY KEY,
    transaction_id      INT            NOT NULL REFERENCES transactions(id) ON DELETE CASCADE,
    payment_method      VARCHAR(50)    NOT NULL DEFAULT 'cash'
                        CHECK (payment_method IN ('cash', 'qris', 'credit_card', 'debit_card', 'bank_transfer', 'e_wallet')),
    amount_paid         DECIMAL(12,2)  NOT NULL CHECK (amount_paid >= 0),
    change_due          DECIMAL(12,2)  NOT NULL DEFAULT 0 CHECK (change_due >= 0),
    payment_status      VARCHAR(20)    NOT NULL DEFAULT 'paid'
                        CHECK (payment_status IN ('paid', 'pending', 'failed', 'refunded')),
    gateway_reference   VARCHAR(255),
    gateway_response    JSONB,
    created_at          TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Index
CREATE INDEX idx_payments_transaction ON payments (transaction_id);
CREATE INDEX idx_payments_method      ON payments (payment_method);
CREATE INDEX idx_payments_status      ON payments (payment_status);

COMMENT ON TABLE  payments IS 'Payment records for transactions, supporting multiple payment methods';
COMMENT ON COLUMN payments.payment_method IS 'Payment method: cash (MVP), qris/credit_card/etc. (future)';
COMMENT ON COLUMN payments.change_due IS 'Change returned to customer (cash transactions)';
COMMENT ON COLUMN payments.gateway_reference IS 'External transaction ID from payment gateway';
COMMENT ON COLUMN payments.gateway_response IS 'Full JSON response from payment gateway for auditing';
```

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | SERIAL | PK | Auto-increment primary key |
| `transaction_id` | INT | FK → transactions.id, NOT NULL | Parent transaction |
| `payment_method` | VARCHAR(50) | NOT NULL, CHECK | `cash`, `qris`, `credit_card`, etc. |
| `amount_paid` | DECIMAL(12,2) | NOT NULL, CHECK ≥ 0 | Amount tendered by customer |
| `change_due` | DECIMAL(12,2) | NOT NULL, DEFAULT 0 | Change returned to customer |
| `payment_status` | VARCHAR(20) | NOT NULL, CHECK | `paid`, `pending`, `failed`, `refunded` |
| `gateway_reference` | VARCHAR(255) | NULLABLE | External payment gateway transaction ID |
| `gateway_response` | JSONB | NULLABLE | Full gateway callback/response |
| `created_at` | TIMESTAMP | NOT NULL, DEFAULT NOW | Payment timestamp |

---

### 3.8. `inventory_logs` — Stock Movement Audit Trail

Logs every stock change for complete auditability. This includes manual adjustments, sales, voids, and any other inventory movements.

```sql
CREATE TABLE inventory_logs (
    id              SERIAL PRIMARY KEY,
    product_id      INT          NOT NULL REFERENCES products(id),
    user_id         INT          NOT NULL REFERENCES users(id),
    adjustment_type VARCHAR(20)  NOT NULL
                    CHECK (adjustment_type IN ('restock', 'sale', 'void', 'damage', 'correction', 'return', 'initial', 'other')),
    quantity_change INT          NOT NULL,
    stock_before    INT          NOT NULL,
    stock_after     INT          NOT NULL,
    reference_type  VARCHAR(30),
    reference_id    INT,
    notes           TEXT,
    created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Indexes
CREATE INDEX idx_inv_logs_product    ON inventory_logs (product_id);
CREATE INDEX idx_inv_logs_user       ON inventory_logs (user_id);
CREATE INDEX idx_inv_logs_type       ON inventory_logs (adjustment_type);
CREATE INDEX idx_inv_logs_created    ON inventory_logs (created_at);
CREATE INDEX idx_inv_logs_reference  ON inventory_logs (reference_type, reference_id);

COMMENT ON TABLE  inventory_logs IS 'Audit trail for all inventory stock movements';
COMMENT ON COLUMN inventory_logs.adjustment_type IS 'Type of stock movement';
COMMENT ON COLUMN inventory_logs.quantity_change IS 'Positive = stock increase, Negative = stock decrease';
COMMENT ON COLUMN inventory_logs.stock_before IS 'Stock quantity before adjustment';
COMMENT ON COLUMN inventory_logs.stock_after IS 'Stock quantity after adjustment';
COMMENT ON COLUMN inventory_logs.reference_type IS 'Source entity type: transaction, manual, etc.';
COMMENT ON COLUMN inventory_logs.reference_id IS 'Source entity ID for cross-referencing';
```

| Column | Type | Constraints | Description |
|---|---|---|---|
| `id` | SERIAL | PK | Auto-increment primary key |
| `product_id` | INT | FK → products.id, NOT NULL | Product affected |
| `user_id` | INT | FK → users.id, NOT NULL | User who performed the adjustment |
| `adjustment_type` | VARCHAR(20) | NOT NULL, CHECK | Type of movement (see enum below) |
| `quantity_change` | INT | NOT NULL | Positive = in, Negative = out |
| `stock_before` | INT | NOT NULL | Stock level before change |
| `stock_after` | INT | NOT NULL | Stock level after change |
| `reference_type` | VARCHAR(30) | NULLABLE | `transaction`, `manual`, `void` |
| `reference_id` | INT | NULLABLE | ID of related entity (e.g., transaction_id) |
| `notes` | TEXT | NULLABLE | Human-readable note/reason |
| `created_at` | TIMESTAMP | NOT NULL, DEFAULT NOW | Timestamp of the movement |

#### Adjustment Type Enum

| Value | Direction | Description |
|---|---|---|
| `initial` | + | Initial stock when product is created |
| `restock` | + | Restocking from supplier |
| `sale` | − | Sold via POS transaction |
| `void` | + | Stock restored from voided transaction |
| `damage` | − | Damaged/expired goods |
| `correction` | ±  | Manual stock correction (positive or negative) |
| `return` | + | Customer return |
| `other` | ± | Miscellaneous adjustment |

---

## 4. Auto-Update Trigger for `updated_at`

```sql
-- Function to auto-update the updated_at column
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- Apply to tables with updated_at
CREATE TRIGGER trg_users_updated_at
    BEFORE UPDATE ON users
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER trg_categories_updated_at
    BEFORE UPDATE ON categories
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER trg_products_updated_at
    BEFORE UPDATE ON products
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();
```

---

## 5. Seed Data

### 5.1. Default Admin User

```sql
-- Password: admin123 (bcrypt hashed)
INSERT INTO users (username, password_hash, full_name, role) VALUES
    ('admin', '$2y$12$PLACEHOLDER_HASH_FOR_admin123', 'Administrator', 'admin');
```
> **Note**: The actual bcrypt hash will be generated by the CI4 seeder using PHP's `password_hash()`.

### 5.2. Sample Categories

```sql
INSERT INTO categories (name, description) VALUES
    ('Makanan', 'Produk makanan dan bahan pokok'),
    ('Minuman', 'Minuman kemasan dan botol'),
    ('Snack', 'Makanan ringan dan cemilan'),
    ('Rokok', 'Rokok dan produk tembakau'),
    ('Toiletries', 'Sabun, sampo, dan kebutuhan mandi'),
    ('ATK', 'Alat tulis kantor'),
    ('Lainnya', 'Produk lain-lain');
```

### 5.3. Sample Products

```sql
INSERT INTO products (sku, name, category_id, cost_price, selling_price, unit) VALUES
    ('PRD-001', 'Indomie Goreng',         1, 2500.00, 3500.00, 'pcs'),
    ('PRD-002', 'Indomie Kuah Soto',      1, 2500.00, 3500.00, 'pcs'),
    ('PRD-003', 'Aqua 600ml',             2, 2000.00, 3000.00, 'pcs'),
    ('PRD-004', 'Teh Botol Sosro 350ml',  2, 3000.00, 4500.00, 'pcs'),
    ('PRD-005', 'Chitato 68g',            3, 8000.00, 10000.00, 'pcs'),
    ('PRD-006', 'Surya 16',               4, 22000.00, 25000.00, 'pcs'),
    ('PRD-007', 'Lifebuoy Sabun Cair',    5, 12000.00, 15000.00, 'pcs'),
    ('PRD-008', 'Pulpen Pilot',           6, 3000.00, 5000.00, 'pcs');

-- Create corresponding inventory records
INSERT INTO inventory (product_id, stock_quantity, low_stock_threshold)
SELECT id, 100, 10 FROM products;
```

---

## 6. Common Queries for Reporting

### 6.1. Daily Cashier Summary
```sql
SELECT
    DATE(t.created_at) AS sale_date,
    u.full_name        AS cashier_name,
    COUNT(t.id)        AS total_transactions,
    COUNT(t.id) FILTER (WHERE t.status = 'voided') AS voided_count,
    SUM(t.total_amount) FILTER (WHERE t.status = 'completed') AS gross_revenue,
    SUM(t.total_cogs)   FILTER (WHERE t.status = 'completed') AS total_cogs,
    SUM(t.total_profit)  FILTER (WHERE t.status = 'completed') AS gross_profit,
    SUM(ti.quantity)     FILTER (WHERE t.status = 'completed') AS total_items_sold
FROM transactions t
    JOIN users u ON t.user_id = u.id
    LEFT JOIN transaction_items ti ON t.id = ti.transaction_id
WHERE DATE(t.created_at) = CURRENT_DATE
    AND t.user_id = :cashier_id
GROUP BY DATE(t.created_at), u.full_name;
```

### 6.2. Financial Summary (Date Range)
```sql
SELECT
    SUM(total_amount) AS revenue,
    SUM(total_cogs)   AS cogs,
    SUM(total_profit)  AS profit,
    ROUND(SUM(total_profit) / NULLIF(SUM(total_amount), 0) * 100, 2) AS margin_percent,
    COUNT(id)          AS transaction_count
FROM transactions
WHERE status = 'completed'
    AND created_at BETWEEN :date_from AND :date_to;
```

### 6.3. Top 10 Products by Quantity Sold
```sql
SELECT
    ti.product_id,
    ti.product_name_snapshot AS product_name,
    ti.sku_snapshot          AS sku,
    SUM(ti.quantity)         AS total_quantity,
    SUM(ti.subtotal)         AS total_revenue
FROM transaction_items ti
    JOIN transactions t ON ti.transaction_id = t.id
WHERE t.status = 'completed'
    AND t.created_at BETWEEN :date_from AND :date_to
GROUP BY ti.product_id, ti.product_name_snapshot, ti.sku_snapshot
ORDER BY total_quantity DESC
LIMIT 10;
```

### 6.4. Low Stock Alert
```sql
SELECT
    p.id, p.sku, p.name,
    i.stock_quantity,
    i.low_stock_threshold
FROM inventory i
    JOIN products p ON i.product_id = p.id
WHERE p.is_active = TRUE
    AND i.stock_quantity <= i.low_stock_threshold
ORDER BY i.stock_quantity ASC;
```

---

## 7. Database Maintenance Notes

### 7.1. Backup Strategy
```bash
# Daily backup
pg_dump -U jauharpos -h localhost jauharpos_db > backup_$(date +%Y%m%d).sql

# Restore from backup
psql -U jauharpos -h localhost jauharpos_db < backup_20260831.sql
```

### 7.2. Performance Considerations
- **Indexes**: All foreign keys and frequently queried columns are indexed.
- **Full-text search**: Products table uses a GIN index on `name` for fast text search.
- **Partial indexes**: Used for `is_active = TRUE` filters and low-stock queries to minimize index size.
- **VACUUM**: PostgreSQL auto-vacuum should be enabled (default). Monitor `pg_stat_user_tables` for tables with high update rates (`inventory`, `inventory_logs`).
