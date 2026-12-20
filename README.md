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

## ☁️ Deployment ke Vercel

Repository ini juga memiliki mode demo satu-project di Vercel: frontend Vue/Vite disajikan dari `frontend/dist`, sedangkan backend CodeIgniter dijalankan sebagai PHP Function melalui runtime komunitas `vercel-php`. Runtime ini cocok untuk demo; untuk production, backend PHP tetap lebih aman di server/container PHP terpisah.

Mode demo menyediakan login hardcoded `admin` / `admin123` agar presentasi tidak bergantung pada query autentikasi database. Jangan gunakan mekanisme ini untuk production.

Set environment variable berikut di Vercel:

```text
VITE_API_URL=/api
DATABASE_URL=postgresql://neondb_owner:your-password@your-neon-host/neondb?sslmode=require&channel_binding=require
DB_HOST=ep-rapid-lake-bi8vjchb-pooler.c-5.ap-southeast-1.aws.neon.tech
DB_NAME=neondb
DB_USER=neondb_owner
DB_PASSWORD=your-neon-password
DB_DRIVER=Postgre
DB_PORT=5432
DB_SCHEMA=public
DB_SSLMODE=require
DB_DEBUG=false
JWT_SECRET=replace-with-a-long-secret
JWT_EXPIRATION=28800
JWT_ISSUER=jauharpos
CI_WRITABLE_DIRECTORY=/tmp/jauharpos-writable
CORS_ALLOWED_ORIGINS=https://your-project.vercel.app
```

`DATABASE_URL` dapat digunakan sebagai pengganti seluruh variable `DB_*`. Jika `DATABASE_URL` diisi, backend menggunakan URL tersebut sebagai sumber utama.

Untuk mode satu-project, set `VITE_API_URL=/api`. Jika backend dideploy terpisah, gunakan URL API absolut seperti contoh di atas. Tambahkan origin frontend bila API berbeda domain:

```text
APP_BASE_URL=https://your-project.vercel.app/
```

Untuk custom domain, tambahkan domain tersebut setelah koma pada `cors.allowed_origins`. Jangan memasukkan kredensial database atau JWT secret ke environment frontend karena nilai `VITE_*` terekspos di browser.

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
