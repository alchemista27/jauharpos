# JauharPOS 🛒

JauharPOS adalah aplikasi *Point of Sale* (POS) modern berbasis web yang dirancang dengan arsitektur minimalis (*Heritage Theme*) dan fungsionalitas yang cepat. Sistem ini memungkinkan manajemen stok, pengaturan SKU, laporan kasir, laporan keuangan, dan memiliki skalabilitas untuk integrasi *Payment Gateway* di masa mendatang.

---

## 🛠 Tech Stack

**Frontend:**
- [Vue.js 3](https://vuejs.org/) (Composition API)
- [Vite](https://vitejs.dev/)
- [Tailwind CSS v4](https://tailwindcss.com/)
- [Pinia](https://pinia.vuejs.org/) (State Management)
- [Vue Router](https://router.vuejs.org/)
- Axios

**Backend:**
- [CodeIgniter 4](https://codeigniter.com/)
- PHP 8.3+
- JWT (JSON Web Tokens) via `firebase/php-jwt`

**Database:**
- [PostgreSQL 16+](https://www.postgresql.org/)

---

## 📋 Prerequisites

Sebelum menjalankan aplikasi, pastikan sistem Anda telah terinstal perangkat lunak berikut:
- **Node.js** (v18+) & **npm**
- **PHP** (v8.3+) beserta ekstensi `intl` dan `pgsql`
- **Composer**
- **PostgreSQL**

---

## 🚀 Instalasi & Konfigurasi

### 1. Setup Database
Buat user dan database baru di PostgreSQL Anda:
```bash
sudo -u postgres psql -c "CREATE USER jauharpos WITH PASSWORD '181818';"
sudo -u postgres psql -c "CREATE DATABASE jauharpos_db OWNER jauharpos;"
```

### 2. Setup Backend (CodeIgniter 4)
Masuk ke folder `backend` dan jalankan instalasi *dependency*:
```bash
cd backend
composer install
```
*(Catatan: File `.env` sudah dikonfigurasi untuk koneksi ke database `jauharpos_db` pada port 5432).*

Jalankan migrasi database dan *seeder* untuk mengisi data awal:
```bash
php spark migrate
php spark db:seed AdminSeeder
php spark db:seed SampleDataSeeder
```

### 3. Setup Frontend (Vue 3)
Masuk ke folder `frontend` dan jalankan instalasi *dependency*:
```bash
cd ../frontend
npm install
```

---

## 💻 Menjalankan Aplikasi

Anda cukup menjalankan satu perintah berikut di terminal dari *root folder* proyek Anda:

```bash
./start.sh
```

Perintah di atas akan secara otomatis menyalakan server backend (di port 8080) dan frontend (di port 5173) secara bersamaan. Untuk mematikan kedua server, cukup tekan `Ctrl+C` pada terminal tersebut.

Buka browser Anda dan kunjungi: **http://localhost:5173**

---

## 🔐 Kredensial Akses (Default)

Setelah melakukan *seeding* (via `AdminSeeder`), Anda dapat masuk ke dalam sistem menggunakan akun admin berikut:

- **Username:** `admin`
- **Password:** `admin123`

---

## 📁 Struktur Direktori

```text
jauharpos/
├── backend/              # CodeIgniter 4 API Server
│   ├── app/
│   │   ├── Controllers/  # Endpoint API (AuthController, ProductController, dll)
│   │   ├── Database/     # Migrations & Seeders
│   │   ├── Filters/      # Middleware (CORS, JWT Auth, Role)
│   │   └── Models/       # Model Database
│   └── .env              # Konfigurasi Database & JWT Secret
├── frontend/             # Vue 3 SPA
│   ├── src/
│   │   ├── assets/       # CSS Tailwind (Heritage Theme)
│   │   ├── components/   # UI Komponen Reusable (Modal, DataTable, Toast)
│   │   ├── router/       # Vue Router & Navigation Guards
│   │   ├── services/     # Axios API & Interceptors
│   │   ├── stores/       # Pinia State Management
│   │   └── views/        # Halaman Aplikasi (Login, Dashboard, Products, dll)
│   └── tailwind.config.js
└── docs/                 # Dokumentasi Proyek (PRD, Schema DB, Design System, Backlog)
```

---

*Project initiated and maintained automatically through AI pair programming.*
