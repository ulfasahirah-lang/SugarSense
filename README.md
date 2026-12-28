# 🍬 SugarSense — Sugar Tracker App

Aplikasi web Laravel untuk memantau kadar gula dalam cemilan/snack harian, disesuaikan dengan kondisi tubuh pengguna.

---

## ✨ Fitur

- 🔐 **Auth** — Register, Login, Remember Me
- 🧮 **Kalkulator Gula Harian** — Berdasarkan BB, TB, usia, gender, dan level aktivitas (panduan WHO)
- 🔍 **Search Cemilan** — Live search + filter kategori & risk level
- 📊 **Detail Snack** — Kalkulator porsi, sugar per 100g, kalori, risk level (hijau/kuning/merah)
- 📝 **Sugar Log** — Catat konsumsi harian, hapus, lihat progress bar real-time
- 📈 **Analitik 30 Hari** — Grafik tren, top snack, saran kesehatan
- 🛡️ **Admin Panel** — CRUD database snack, import CSV, statistik user
- 🎨 **UI Dark Mode** — Desain hijau-hitam modern dengan Chart.js & Alpine.js

---

## 🚀 Setup & Instalasi

### Requirement
- PHP ^8.2
- Composer
- MySQL / MariaDB
- Node.js (opsional, untuk Vite)

### Langkah Instalasi

```bash
# 1. Clone / ekstrak project
cd sugarsense

# 2. Install dependencies
composer install

# 3. Copy .env
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Setup database di .env
# DB_DATABASE=sugarsense
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Buat database di MySQL
mysql -u root -e "CREATE DATABASE sugarsense CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 7. Jalankan migrasi & seeder
php artisan migrate --seed

# 8. (Opsional) Storage link
php artisan storage:link

# 9. Jalankan server
php artisan serve
```

Buka: **http://localhost:8000**

---

## 👤 Akun Default

| Role  | Email                    | Password |
|-------|--------------------------|----------|
| Admin | admin@sugarsense.com     | password |
| Demo  | demo@sugarsense.com      | password |

---

## 📁 Struktur Project

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/AuthController.php
│   │   ├── Admin/
│   │   │   ├── AdminDashboardController.php
│   │   │   └── AdminSnackController.php
│   │   ├── DashboardController.php
│   │   ├── ProfileController.php
│   │   ├── SnackController.php
│   │   └── SugarLogController.php
│   └── Middleware/AdminMiddleware.php
├── Models/
│   ├── User.php
│   ├── Snack.php
│   └── SugarLog.php
database/
├── migrations/
│   ├── ..._create_users_table.php
│   ├── ..._create_snacks_table.php
│   └── ..._create_sugar_logs_table.php
└── seeders/
    ├── DatabaseSeeder.php
    └── SnackSeeder.php        ← 40+ snack Indonesia & internasional
resources/views/
├── layouts/
│   ├── app.blade.php          ← Main layout + sidebar
│   └── auth.blade.php         ← Auth layout
├── auth/
├── dashboard/
├── snacks/
├── logs/
├── profile/
└── admin/
routes/web.php
```

---

## 📦 Import CSV Snack

Format header CSV:
```
name,brand,category,sugar_per_100g,calories_per_100g,serving_size_g
Oreo Original,Oreo,Biskuit,44,471,34
Chitato,Chitato,Keripik,3.5,530,68
```

Upload via **Admin Panel → Kelola Snack → Import CSV**

---

## 🎨 Tech Stack

| Layer     | Library              |
|-----------|----------------------|
| Backend   | Laravel 11           |
| Frontend  | Blade + Tailwind CDN |
| Charts    | Chart.js 4           |
| Interaksi | Alpine.js 3          |
| Database  | MySQL                |

---

## 🏥 Perhitungan Batas Gula

Batas dihitung dari baseline WHO (25g pria / 20g wanita), lalu disesuaikan:

| Faktor        | Penyesuaian                          |
|---------------|--------------------------------------|
| Gender        | Pria +5g baseline                    |
| Activity Level| Sedentary ×0.8 → Very Active ×1.5   |
| BMI Obese     | ×0.7 (batas dikurangi 30%)          |
| BMI Overweight| ×0.85                               |
| BMI Underweight| ×1.1                              |

---

## 📊 Risk Level Snack

| Level  | Gula per 100g | Warna |
|--------|---------------|-------|
| Rendah | ≤ 5g          | 🟢 Hijau |
| Sedang | 5.1g – 15g    | 🟡 Kuning |
| Tinggi | > 15g         | 🔴 Merah |

---

> Dibuat dengan ❤️ untuk membantu masyarakat Indonesia lebih sadar akan asupan gula harian.
