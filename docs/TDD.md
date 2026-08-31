# Technical Design Document (TDD) - JauharPOS

> **Version**: 1.1  
> **Last Updated**: 2026-08-31  
> **Author**: JauharPOS Development Team  
> **Status**: Draft

---

## 1. System Architecture

JauharPOS uses a **decoupled (headless) architecture** where the backend serves as a pure RESTful API and the frontend is a standalone Single Page Application (SPA).

### 1.1. High-Level Architecture Diagram

```mermaid
graph TB
    subgraph Client["Client (Browser)"]
        VUE["Vue.js 3 SPA<br/>Tailwind CSS"]
        PINIA["Pinia Store"]
        AXIOS["Axios HTTP Client"]
        VUE --> PINIA
        VUE --> AXIOS
    end

    subgraph Server["Server (Local Machine)"]
        CI4["CodeIgniter 4<br/>REST API"]
        MW["Middleware Layer<br/>Auth · CORS · Rate Limit"]
        CTRL["Controllers"]
        SVC["Services / Models"]
        CI4 --> MW --> CTRL --> SVC
    end

    subgraph Database["PostgreSQL"]
        DB[("jauharpos_db")]
    end

    AXIOS -- "HTTP/JSON<br/>JWT Bearer Token" --> CI4
    SVC --> DB
```

### 1.2. Request Lifecycle

```mermaid
sequenceDiagram
    participant Browser as Vue.js SPA
    participant API as CI4 API Server
    participant MW as Middleware
    participant Ctrl as Controller
    participant Svc as Service/Model
    participant DB as PostgreSQL

    Browser->>API: HTTP Request + JWT Token
    API->>MW: Pass through middleware stack
    MW->>MW: 1. CORS Check
    MW->>MW: 2. JWT Authentication
    MW->>MW: 3. Role Authorization
    MW->>Ctrl: Authenticated request
    Ctrl->>Svc: Business logic
    Svc->>DB: Query / Transaction
    DB-->>Svc: Result set
    Svc-->>Ctrl: Processed data
    Ctrl-->>Browser: JSON Response (200/4xx/5xx)
```

---

## 2. Technology Stack Details

| Component | Technology | Version | Purpose |
|---|---|---|---|
| Backend Framework | CodeIgniter 4 | 4.x (latest) | RESTful API server |
| PHP | PHP | 8.1+ | Backend runtime |
| Frontend Framework | Vue.js 3 | 3.x | SPA with Composition API |
| Build Tool | Vite | 5.x | Frontend bundler/dev server |
| CSS Framework | Tailwind CSS | 3.x | Utility-first CSS |
| State Management | Pinia | 2.x | Vue 3 store |
| HTTP Client | Axios | 1.x | API communication |
| Database | PostgreSQL | 14+ | Primary data store |
| JWT Library | firebase/php-jwt | 6.x | JWT encode/decode |
| Router (FE) | Vue Router | 4.x | SPA routing |
| Password Hashing | PHP `password_hash()` | — | bcrypt hashing |

---

## 3. Project Structure

### 3.1. Root Directory Layout
```
jauharpos/
├── docs/                          # Documentation (PRD, TDD, DB-SCHEMA)
│   ├── PRD.md
│   ├── TDD.md
│   └── DB-SCHEMA.md
├── backend/                       # CodeIgniter 4 Application
│   ├── app/
│   │   ├── Config/
│   │   │   ├── App.php
│   │   │   ├── Database.php
│   │   │   ├── Routes.php
│   │   │   └── Filters.php        # Middleware registration
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       ├── AuthController.php
│   │   │       ├── ProductController.php
│   │   │       ├── CategoryController.php
│   │   │       ├── InventoryController.php
│   │   │       ├── TransactionController.php
│   │   │       └── ReportController.php
│   │   ├── Models/
│   │   │   ├── UserModel.php
│   │   │   ├── ProductModel.php
│   │   │   ├── CategoryModel.php
│   │   │   ├── InventoryModel.php
│   │   │   ├── TransactionModel.php
│   │   │   ├── TransactionItemModel.php
│   │   │   ├── PaymentModel.php
│   │   │   └── InventoryLogModel.php
│   │   ├── Filters/
│   │   │   ├── JwtAuthFilter.php   # JWT token validation
│   │   │   ├── CorsFilter.php      # CORS headers
│   │   │   └── RoleFilter.php      # Role-based access
│   │   ├── Database/
│   │   │   ├── Migrations/
│   │   │   │   ├── 2026-08-31-000001_CreateUsersTable.php
│   │   │   │   ├── 2026-08-31-000002_CreateCategoriesTable.php
│   │   │   │   ├── 2026-08-31-000003_CreateProductsTable.php
│   │   │   │   ├── 2026-08-31-000004_CreateInventoryTable.php
│   │   │   │   ├── 2026-08-31-000005_CreateTransactionsTable.php
│   │   │   │   ├── 2026-08-31-000006_CreateTransactionItemsTable.php
│   │   │   │   ├── 2026-08-31-000007_CreatePaymentsTable.php
│   │   │   │   └── 2026-08-31-000008_CreateInventoryLogsTable.php
│   │   │   └── Seeds/
│   │   │       ├── AdminSeeder.php
│   │   │       └── SampleDataSeeder.php
│   │   ├── Helpers/
│   │   │   └── jwt_helper.php
│   │   └── Libraries/
│   │       └── JwtService.php
│   ├── public/
│   ├── writable/
│   ├── composer.json
│   └── .env
└── frontend/                       # Vue.js 3 SPA
    ├── src/
    │   ├── assets/
    │   │   └── css/
    │   │       └── tailwind.css
    │   ├── components/
    │   │   ├── common/
    │   │   │   ├── AppHeader.vue
    │   │   │   ├── AppSidebar.vue
    │   │   │   ├── DataTable.vue
    │   │   │   ├── Modal.vue
    │   │   │   └── Toast.vue
    │   │   ├── pos/
    │   │   │   ├── ProductSearch.vue
    │   │   │   ├── CartItem.vue
    │   │   │   ├── CartSummary.vue
    │   │   │   └── PaymentModal.vue
    │   │   ├── inventory/
    │   │   │   ├── StockTable.vue
    │   │   │   └── AdjustmentForm.vue
    │   │   └── reports/
    │   │       ├── DailyReport.vue
    │   │       └── FinancialReport.vue
    │   ├── views/
    │   │   ├── LoginView.vue
    │   │   ├── DashboardView.vue
    │   │   ├── PosView.vue
    │   │   ├── ProductsView.vue
    │   │   ├── CategoriesView.vue
    │   │   ├── InventoryView.vue
    │   │   ├── ReportDailyView.vue
    │   │   ├── ReportFinancialView.vue
    │   │   └── UsersView.vue
    │   ├── stores/
    │   │   ├── auth.js
    │   │   ├── product.js
    │   │   ├── cart.js
    │   │   ├── inventory.js
    │   │   └── report.js
    │   ├── router/
    │   │   └── index.js
    │   ├── services/
    │   │   └── api.js              # Axios instance + interceptors
    │   ├── composables/
    │   │   ├── useAuth.js
    │   │   ├── useCart.js
    │   │   └── useNotification.js
    │   ├── App.vue
    │   └── main.js
    ├── index.html
    ├── vite.config.js
    ├── tailwind.config.js
    ├── postcss.config.js
    └── package.json
```

---

## 4. Database Setup

### 4.1. PostgreSQL Configuration
- **Database Name**: `jauharpos_db`
- **Username**: `jauharpos`
- **Password**: `181818`
- **Host**: `localhost`
- **Port**: `5432`

### 4.2. Setup Commands
```sql
-- Run as postgres superuser
CREATE USER jauharpos WITH PASSWORD '181818';
CREATE DATABASE jauharpos_db OWNER jauharpos;
GRANT ALL PRIVILEGES ON DATABASE jauharpos_db TO jauharpos;

-- Connect to jauharpos_db and grant schema privileges
\c jauharpos_db
GRANT ALL ON SCHEMA public TO jauharpos;
```

### 4.3. CI4 `.env` Configuration
```env
# Database
database.default.hostname = localhost
database.default.database = jauharpos_db
database.default.username = jauharpos
database.default.password = 181818
database.default.DBDriver = Postgre
database.default.port     = 5432

# App
CI_ENVIRONMENT = development
app.baseURL    = http://localhost:8080/

# JWT
jwt.secret     = <generate-a-random-256-bit-key>
jwt.expiration = 28800   # 8 hours in seconds
jwt.issuer     = jauharpos
```

---

## 5. Authentication Flow (JWT)

### 5.1. Login Flow
```mermaid
sequenceDiagram
    participant User as Vue.js (Login Form)
    participant API as CI4 /api/auth/login
    participant DB as PostgreSQL

    User->>API: POST /api/auth/login {username, password}
    API->>DB: SELECT * FROM users WHERE username = ?
    DB-->>API: User record (id, password_hash, role)
    API->>API: password_verify(password, password_hash)
    alt Password Valid
        API->>API: Generate JWT {user_id, role, exp}
        API-->>User: 200 {token, user: {id, username, role}}
        User->>User: Store token in localStorage/Pinia
    else Password Invalid
        API-->>User: 401 {error: "Invalid credentials"}
    end
```

### 5.2. Authenticated Request Flow
```mermaid
sequenceDiagram
    participant User as Vue.js (Any Page)
    participant Axios as Axios Interceptor
    participant API as CI4 API
    participant MW as JwtAuthFilter

    User->>Axios: Call API endpoint
    Axios->>Axios: Attach Authorization: Bearer <token>
    Axios->>API: GET /api/products
    API->>MW: Check JWT token
    alt Token Valid
        MW->>MW: Decode token, extract user_id & role
        MW-->>API: Set current_user in request context
        API-->>User: 200 {data: [...]}
    else Token Expired / Invalid
        MW-->>User: 401 {error: "Token expired"}
        User->>User: Redirect to /login
    end
```

### 5.3. JWT Token Structure
```json
{
  "header": {
    "alg": "HS256",
    "typ": "JWT"
  },
  "payload": {
    "iss": "jauharpos",
    "iat": 1724900000,
    "exp": 1724928800,
    "sub": 1,
    "role": "admin",
    "username": "admin"
  }
}
```

---

## 6. API Specification (RESTful)

### 6.1. Standard Response Format

All API responses follow a consistent envelope format:

#### Success Response
```json
{
  "status": "success",
  "message": "Products retrieved successfully",
  "data": { ... },
  "meta": {
    "page": 1,
    "per_page": 20,
    "total": 150,
    "total_pages": 8
  }
}
```

#### Error Response
```json
{
  "status": "error",
  "message": "Validation failed",
  "errors": {
    "sku": "SKU already exists",
    "selling_price": "Must be a positive number"
  }
}
```

### 6.2. HTTP Status Codes Used

| Code | Usage |
|---|---|
| 200 | Successful GET, PUT |
| 201 | Successful POST (resource created) |
| 204 | Successful DELETE |
| 400 | Bad request / validation error |
| 401 | Unauthenticated (no/invalid token) |
| 403 | Unauthorized (wrong role) |
| 404 | Resource not found |
| 409 | Conflict (e.g., duplicate SKU) |
| 422 | Unprocessable entity |
| 500 | Internal server error |

---

### 6.3. Endpoint Details

#### Auth Endpoints

##### `POST /api/auth/login`
- **Auth**: Public
- **Request Body**:
  ```json
  {
    "username": "admin",
    "password": "password123"
  }
  ```
- **Success Response (200)**:
  ```json
  {
    "status": "success",
    "message": "Login successful",
    "data": {
      "token": "eyJhbGciOiJIUzI1NiIs...",
      "user": {
        "id": 1,
        "username": "admin",
        "role": "admin"
      }
    }
  }
  ```
- **Error Response (401)**:
  ```json
  {
    "status": "error",
    "message": "Invalid username or password"
  }
  ```

##### `POST /api/auth/logout`
- **Auth**: Bearer Token
- **Response (200)**:
  ```json
  {
    "status": "success",
    "message": "Logged out successfully"
  }
  ```

##### `GET /api/auth/me`
- **Auth**: Bearer Token
- **Response (200)**: Returns the current authenticated user's profile.
  ```json
  {
    "status": "success",
    "data": {
      "id": 1,
      "username": "admin",
      "role": "admin"
    }
  }
  ```

---

#### Product Endpoints

##### `GET /api/products`
- **Auth**: Bearer Token (Admin, Cashier)
- **Query Params**: `?search=keyword&category_id=1&page=1&per_page=20&sort=name&order=asc`
- **Response (200)**:
  ```json
  {
    "status": "success",
    "data": [
      {
        "id": 1,
        "sku": "PRD-001",
        "name": "Indomie Goreng",
        "category": { "id": 1, "name": "Makanan" },
        "cost_price": 2500.00,
        "selling_price": 3500.00,
        "unit": "pcs",
        "barcode": null,
        "is_active": true,
        "stock_quantity": 150,
        "created_at": "2026-08-31T10:00:00+07:00"
      }
    ],
    "meta": { "page": 1, "per_page": 20, "total": 50, "total_pages": 3 }
  }
  ```

##### `POST /api/products`
- **Auth**: Bearer Token (Admin only)
- **Request Body**:
  ```json
  {
    "sku": "PRD-002",
    "name": "Aqua 600ml",
    "category_id": 2,
    "cost_price": 2000.00,
    "selling_price": 3000.00,
    "unit": "pcs",
    "barcode": "8992761100018",
    "initial_stock": 100
  }
  ```
- **Response (201)**: Created product object.
- **Behavior**: Creates the product AND creates an inventory record with `initial_stock`. Logs the initial stock in `inventory_logs`.

##### `GET /api/products/{id}`
- **Auth**: Bearer Token (Admin, Cashier)
- **Response (200)**: Single product with full details including stock.

##### `PUT /api/products/{id}`
- **Auth**: Bearer Token (Admin only)
- **Request Body**: Partial or full product update.
- **Response (200)**: Updated product object.

##### `DELETE /api/products/{id}`
- **Auth**: Bearer Token (Admin only)
- **Behavior**: Soft-delete (sets `is_active = false`).
- **Response (200)**:
  ```json
  { "status": "success", "message": "Product deactivated successfully" }
  ```

---

#### Category Endpoints

##### `GET /api/categories`
- **Auth**: Bearer Token (Admin, Cashier)
- **Response (200)**: List of all categories with product count.
  ```json
  {
    "status": "success",
    "data": [
      { "id": 1, "name": "Makanan", "product_count": 25 },
      { "id": 2, "name": "Minuman", "product_count": 18 }
    ]
  }
  ```

##### `POST /api/categories`
- **Auth**: Bearer Token (Admin only)
- **Request Body**: `{ "name": "Snack" }`
- **Response (201)**: Created category.

##### `PUT /api/categories/{id}`
- **Auth**: Bearer Token (Admin only)
- **Request Body**: `{ "name": "Makanan Ringan" }`
- **Response (200)**: Updated category.

##### `DELETE /api/categories/{id}`
- **Auth**: Bearer Token (Admin only)
- **Behavior**: Fails if category still has active products (returns 409).
- **Response (204)**: No content on success.

---

#### Inventory Endpoints

##### `GET /api/inventory`
- **Auth**: Bearer Token (Admin, Cashier)
- **Query Params**: `?low_stock=true&search=keyword&page=1&per_page=20`
- **Response (200)**:
  ```json
  {
    "status": "success",
    "data": [
      {
        "id": 1,
        "product_id": 1,
        "product_name": "Indomie Goreng",
        "sku": "PRD-001",
        "stock_quantity": 150,
        "low_stock_threshold": 10,
        "is_low_stock": false,
        "last_updated": "2026-08-31T10:30:00+07:00"
      }
    ]
  }
  ```

##### `POST /api/inventory/adjust`
- **Auth**: Bearer Token (Admin only)
- **Request Body**:
  ```json
  {
    "product_id": 1,
    "adjustment_type": "restock",
    "quantity": 50,
    "notes": "Restocked from supplier ABC"
  }
  ```
- **Validation**:
  - `adjustment_type` must be one of: `restock`, `damage`, `correction`, `return`, `other`
  - `quantity` must be a positive integer.
  - For types `damage`, `correction`: stock after adjustment must not go below 0.
- **Behavior**: Updates `inventory.stock_quantity`, creates a record in `inventory_logs`.
- **Response (200)**: Updated inventory record.

##### `GET /api/inventory/logs`
- **Auth**: Bearer Token (Admin only)
- **Query Params**: `?product_id=1&date_from=2026-08-01&date_to=2026-08-31&page=1`
- **Response (200)**: Paginated list of inventory adjustment logs.
  ```json
  {
    "status": "success",
    "data": [
      {
        "id": 1,
        "product_id": 1,
        "product_name": "Indomie Goreng",
        "adjustment_type": "restock",
        "quantity_change": 50,
        "stock_before": 100,
        "stock_after": 150,
        "notes": "Restocked from supplier ABC",
        "user_id": 1,
        "username": "admin",
        "created_at": "2026-08-31T10:30:00+07:00"
      }
    ]
  }
  ```

---

#### Transaction (POS) Endpoints

##### `POST /api/transactions`
- **Auth**: Bearer Token (Admin, Cashier)
- **Request Body**:
  ```json
  {
    "items": [
      { "product_id": 1, "quantity": 2 },
      { "product_id": 5, "quantity": 1 }
    ],
    "payment_method": "cash",
    "amount_paid": 50000.00
  }
  ```
- **Validation**:
  - `items` must not be empty.
  - Each item must have `product_id` (existing, active) and `quantity` (positive integer).
  - Stock must be sufficient for each item.
  - `amount_paid` must be >= calculated total (for cash).
- **Behavior** (all in a single DB transaction):
  1. Calculate totals from current product prices.
  2. Create `transactions` record (status = `completed`).
  3. Create `transaction_items` records with price snapshots.
  4. Create `payments` record.
  5. Decrement `inventory.stock_quantity` for each item.
  6. Log stock changes in `inventory_logs` (type = `sale`).
- **Response (201)**:
  ```json
  {
    "status": "success",
    "message": "Transaction completed",
    "data": {
      "transaction_id": 42,
      "total_amount": 10500.00,
      "total_cogs": 7500.00,
      "amount_paid": 50000.00,
      "change_due": 39500.00,
      "items": [
        {
          "product_name": "Indomie Goreng",
          "quantity": 2,
          "unit_price": 3500.00,
          "subtotal": 7000.00
        },
        {
          "product_name": "Aqua 600ml",
          "quantity": 1,
          "unit_price": 3500.00,
          "subtotal": 3500.00
        }
      ],
      "payment": {
        "method": "cash",
        "status": "paid"
      },
      "cashier": "rina",
      "created_at": "2026-08-31T14:25:00+07:00"
    }
  }
  ```

##### `GET /api/transactions/{id}`
- **Auth**: Bearer Token (Admin, Cashier)
- **Response (200)**: Full transaction detail (for receipt rendering).

##### `GET /api/transactions`
- **Auth**: Bearer Token (Admin)
- **Query Params**: `?date_from=&date_to=&cashier_id=&status=&page=&per_page=`
- **Response (200)**: Paginated list of transactions.

##### `PUT /api/transactions/{id}/void`
- **Auth**: Bearer Token (Admin only)
- **Request Body**: `{ "reason": "Customer returned all items" }`
- **Behavior** (all in a single DB transaction):
  1. Mark transaction as `voided`.
  2. Restore stock for each item.
  3. Log stock restoration in `inventory_logs` (type = `void`).
  4. Mark payment as `refunded`.
- **Response (200)**: Updated transaction with `status: voided`.

---

#### Report Endpoints

##### `GET /api/reports/daily`
- **Auth**: Bearer Token (Admin, Cashier)
- **Query Params**: `?date=2026-08-31&cashier_id=1`
- **Response (200)**:
  ```json
  {
    "status": "success",
    "data": {
      "date": "2026-08-31",
      "cashier": { "id": 1, "username": "rina" },
      "summary": {
        "total_transactions": 45,
        "total_voided": 2,
        "gross_revenue": 1575000.00,
        "total_cogs": 1050000.00,
        "gross_profit": 525000.00,
        "total_items_sold": 128,
        "cash_collected": 1575000.00
      },
      "transactions": [
        {
          "id": 42,
          "total_amount": 10500.00,
          "status": "completed",
          "created_at": "2026-08-31T14:25:00+07:00"
        }
      ]
    }
  }
  ```
- **Authorization Logic**: Cashier can only see their own data (enforced by checking `user_id` from JWT).

##### `GET /api/reports/financial`
- **Auth**: Bearer Token (Admin only)
- **Query Params**: `?date_from=2026-08-01&date_to=2026-08-31`
- **Response (200)**:
  ```json
  {
    "status": "success",
    "data": {
      "period": { "from": "2026-08-01", "to": "2026-08-31" },
      "summary": {
        "total_revenue": 45750000.00,
        "total_cogs": 30500000.00,
        "gross_profit": 15250000.00,
        "gross_margin_percent": 33.33,
        "total_transactions": 1250,
        "total_voided": 15
      },
      "top_products_by_quantity": [
        { "product_name": "Indomie Goreng", "sku": "PRD-001", "total_quantity": 350 }
      ],
      "top_products_by_revenue": [
        { "product_name": "Rokok Surya 16", "sku": "PRD-010", "total_revenue": 5600000.00 }
      ],
      "daily_breakdown": [
        { "date": "2026-08-01", "revenue": 1500000.00, "profit": 500000.00, "transactions": 42 }
      ]
    }
  }
  ```

---

#### User Management Endpoints

##### `GET /api/users`
- **Auth**: Bearer Token (Admin only)
- **Response (200)**: List of all users (without password hashes).

##### `POST /api/users`
- **Auth**: Bearer Token (Admin only)
- **Request Body**:
  ```json
  {
    "username": "rina",
    "password": "securepassword",
    "role": "cashier"
  }
  ```

##### `PUT /api/users/{id}`
- **Auth**: Bearer Token (Admin only)
- **Request Body**: Partial update (username, role, password).

##### `DELETE /api/users/{id}`
- **Auth**: Bearer Token (Admin only)
- **Behavior**: Prevent deleting the last admin. Soft-delete or hard-delete based on whether the user has transactions.

---

## 7. Middleware Architecture

### 7.1. Middleware Stack

```mermaid
graph LR
    REQ["Incoming Request"] --> CORS["CorsFilter"]
    CORS --> JWT["JwtAuthFilter"]
    JWT --> ROLE["RoleFilter"]
    ROLE --> CTRL["Controller"]
    CTRL --> RES["Response"]
```

### 7.2. Filter Configuration (`app/Config/Filters.php`)

```php
public array $aliases = [
    'cors'      => \App\Filters\CorsFilter::class,
    'jwt_auth'  => \App\Filters\JwtAuthFilter::class,
    'role'      => \App\Filters\RoleFilter::class,
];

public array $globals = [
    'before' => ['cors'],
];
```

### 7.3. Route-Level Filter Assignment (`app/Config/Routes.php`)

```php
$routes->group('api', ['filter' => 'cors'], function ($routes) {

    // Public routes
    $routes->post('auth/login', 'Api\AuthController::login');

    // Authenticated routes
    $routes->group('', ['filter' => 'jwt_auth'], function ($routes) {
        $routes->post('auth/logout', 'Api\AuthController::logout');
        $routes->get('auth/me', 'Api\AuthController::me');

        // Products (read: all roles, write: admin only)
        $routes->get('products', 'Api\ProductController::index');
        $routes->get('products/(:num)', 'Api\ProductController::show/$1');
        $routes->post('products', 'Api\ProductController::create', ['filter' => 'role:admin']);
        $routes->put('products/(:num)', 'Api\ProductController::update/$1', ['filter' => 'role:admin']);
        $routes->delete('products/(:num)', 'Api\ProductController::delete/$1', ['filter' => 'role:admin']);

        // Categories
        $routes->get('categories', 'Api\CategoryController::index');
        $routes->post('categories', 'Api\CategoryController::create', ['filter' => 'role:admin']);
        $routes->put('categories/(:num)', 'Api\CategoryController::update/$1', ['filter' => 'role:admin']);
        $routes->delete('categories/(:num)', 'Api\CategoryController::delete/$1', ['filter' => 'role:admin']);

        // Inventory
        $routes->get('inventory', 'Api\InventoryController::index');
        $routes->post('inventory/adjust', 'Api\InventoryController::adjust', ['filter' => 'role:admin']);
        $routes->get('inventory/logs', 'Api\InventoryController::logs', ['filter' => 'role:admin']);

        // Transactions (POS)
        $routes->post('transactions', 'Api\TransactionController::create');
        $routes->get('transactions', 'Api\TransactionController::index', ['filter' => 'role:admin']);
        $routes->get('transactions/(:num)', 'Api\TransactionController::show/$1');
        $routes->put('transactions/(:num)/void', 'Api\TransactionController::void/$1', ['filter' => 'role:admin']);

        // Reports
        $routes->get('reports/daily', 'Api\ReportController::daily');
        $routes->get('reports/financial', 'Api\ReportController::financial', ['filter' => 'role:admin']);

        // Users
        $routes->get('users', 'Api\UserController::index', ['filter' => 'role:admin']);
        $routes->post('users', 'Api\UserController::create', ['filter' => 'role:admin']);
        $routes->put('users/(:num)', 'Api\UserController::update/$1', ['filter' => 'role:admin']);
        $routes->delete('users/(:num)', 'Api\UserController::delete/$1', ['filter' => 'role:admin']);
    });
});
```

---

## 8. Error Handling Strategy

### 8.1. Global Exception Handler

CI4's `app/Config/Exceptions.php` will be configured to return JSON error responses for all API routes:

```php
// In a custom exception handler or BaseController
protected function respondWithError(string $message, int $statusCode = 400, array $errors = []): ResponseInterface
{
    $response = [
        'status'  => 'error',
        'message' => $message,
    ];

    if (!empty($errors)) {
        $response['errors'] = $errors;
    }

    return $this->response->setStatusCode($statusCode)->setJSON($response);
}
```

### 8.2. Validation Error Format
```json
{
  "status": "error",
  "message": "Validation failed",
  "errors": {
    "sku": "The sku field is required.",
    "selling_price": "The selling_price field must contain a valid decimal.",
    "category_id": "The category_id field must reference a valid category."
  }
}
```

---

## 9. CORS Configuration

```php
// app/Filters/CorsFilter.php
class CorsFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $response = service('response');
        $response->setHeader('Access-Control-Allow-Origin', 'http://localhost:5173');
        $response->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
        $response->setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization');
        $response->setHeader('Access-Control-Allow-Credentials', 'true');

        if ($request->getMethod() === 'options') {
            $response->setStatusCode(204);
            return $response;
        }
    }
}
```

---

## 10. Frontend Architecture

### 10.1. Routing Structure (Vue Router)

| Path | View Component | Auth Required | Roles |
|---|---|:---:|---|
| `/login` | LoginView | ❌ | — |
| `/dashboard` | DashboardView | ✅ | Admin |
| `/pos` | PosView | ✅ | Admin, Cashier |
| `/products` | ProductsView | ✅ | Admin |
| `/categories` | CategoriesView | ✅ | Admin |
| `/inventory` | InventoryView | ✅ | Admin |
| `/reports/daily` | ReportDailyView | ✅ | Admin, Cashier |
| `/reports/financial` | ReportFinancialView | ✅ | Admin |
| `/users` | UsersView | ✅ | Admin |

### 10.2. Pinia Store Architecture

```mermaid
graph TB
    subgraph Stores
        AUTH["auth store<br/>token, user, login(), logout()"]
        PRODUCT["product store<br/>products[], fetch(), create()"]
        CART["cart store<br/>items[], addItem(), removeItem(), checkout()"]
        INV["inventory store<br/>stocks[], adjust()"]
        REPORT["report store<br/>daily, financial, fetch()"]
    end

    subgraph API Layer
        AXIOS["api.js<br/>Axios instance + interceptors"]
    end

    AUTH --> AXIOS
    PRODUCT --> AXIOS
    CART --> AXIOS
    INV --> AXIOS
    REPORT --> AXIOS
```

### 10.3. Axios Interceptors

```javascript
// src/services/api.js
import axios from 'axios'
import { useAuthStore } from '@/stores/auth'
import router from '@/router'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8080/api',
  headers: { 'Content-Type': 'application/json' },
})

// Request interceptor: attach JWT token
api.interceptors.request.use((config) => {
  const auth = useAuthStore()
  if (auth.token) {
    config.headers.Authorization = `Bearer ${auth.token}`
  }
  return config
})

// Response interceptor: handle 401
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      const auth = useAuthStore()
      auth.logout()
      router.push('/login')
    }
    return Promise.reject(error)
  }
)

export default api
```

---

## 11. Development Workflow

### 11.1. Setup Steps
1. **Database**: Create PostgreSQL user and database.
2. **Backend**: `composer create-project codeigniter4/appstarter backend` → configure `.env` → run migrations → seed admin user.
3. **Frontend**: `npm create vue@latest frontend` → install Tailwind + Pinia + Axios + Vue Router → configure Vite proxy.
4. **Run**: Terminal 1: `cd backend && php spark serve --port 8080` — Terminal 2: `cd frontend && npm run dev`.

### 11.2. Development Ports

| Service | Port | URL |
|---|---|---|
| CI4 Backend (API) | 8080 | `http://localhost:8080` |
| Vite Dev Server (FE) | 5173 | `http://localhost:5173` |
| PostgreSQL | 5432 | `localhost:5432` |

### 11.3. Vite Proxy Configuration

```javascript
// frontend/vite.config.js
export default defineConfig({
  server: {
    port: 5173,
    proxy: {
      '/api': {
        target: 'http://localhost:8080',
        changeOrigin: true,
      }
    }
  }
})
```

---

## 12. Testing Strategy

### 12.1. Backend Testing (PHPUnit)
- **Unit Tests**: Model methods, helper functions, JWT encoding/decoding.
- **Feature Tests**: Full API request/response cycles using CI4's built-in test framework.
- **Database Testing**: Use a separate test database or in-memory SQLite for isolation.

### 12.2. Frontend Testing
- **Unit Tests**: Pinia store actions, composables (Vitest).
- **Component Tests**: Vue components with Vue Test Utils.
- **E2E Tests**: Cypress or Playwright for critical flows (login → POS → checkout).
