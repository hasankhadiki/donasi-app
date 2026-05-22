# 📊 Web Dashboard Donasi

Dashboard manajemen donasi berbasis **Laravel 12** dan **Filament v4**.\
Aplikasi ini digunakan untuk mengelola campaign donasi, memantau
transaksi, mengatur user, mengelola berita, serta melihat statistik
performa donasi secara real-time.

------------------------------------------------------------------------

## 🚀 Tech Stack

-   Framework: Laravel 12
-   Admin Panel: Filament v4
-   Database: MySQL / PostgreSQL
-   UI: Tailwind CSS (via Filament)

------------------------------------------------------------------------

# ✨ Fitur Utama

## 👥 Management User

-   CRUD User
-   Role & Permission (Admin, Fundraiser, dll)
-   Aktivasi / Nonaktifkan user
-   Monitoring aktivitas user

------------------------------------------------------------------------

## 🎯 Management Campaign

-   Buat campaign donasi
-   Tentukan target dana
-   Status: Draft / Active / Selesai
-   Upload thumbnail campaign
-   Relasi otomatis dengan donasi

------------------------------------------------------------------------

## 💰 Pantau Donasi

-   Daftar donasi masuk
-   Status: Success / Pending / Failed
-   Upload & verifikasi bukti transfer
-   Filter berdasarkan campaign / tanggal / status
-   Detail donasi per campaign

------------------------------------------------------------------------

## 📰 Management Berita

-   CRUD berita / artikel
-   Mode Draft & Publish
-   Upload gambar
-   Update perkembangan campaign

------------------------------------------------------------------------

## 📈 Statistik Dashboard

### 🔹 Ringkasan Global

-   Total dana terkumpul
-   Total campaign aktif
-   Total donatur
-   Donasi pending verifikasi

### 🔹 Grafik Performa

-   Grafik donasi 7 hari terakhir
-   Statistik berdasarkan metode pembayaran

### 🔹 Performa Campaign

-   Progress target vs dana terkumpul
-   Persentase capaian campaign

### 🔹 Monitoring Real-Time

-   Donasi terbaru
-   Donasi pending verifikasi

------------------------------------------------------------------------

# 🏗️ Struktur Modul

User\
Campaign\
Donation\
Posts\
Dashboard Widgets

Relasi utama:

Campaign → hasMany → Donation\
User → hasMany → Campaign (opsional)

------------------------------------------------------------------------

# ⚙️ Cara Instalasi & Menjalankan Project

## 1️⃣ Clone Repository

## 2️⃣ Install Dependency

composer install

Jika menggunakan frontend build (opsional):

npm install\
npm run build

------------------------------------------------------------------------

## 3️⃣ Setup Environment

cp .env.example .env

php artisan key:generate

Atur konfigurasi database pada file .env:

DB_CONNECTION=mysql\
DB_HOST=127.0.0.1\
DB_PORT=3306\
DB_DATABASE=nama_database\
DB_USERNAME=root\
DB_PASSWORD=

------------------------------------------------------------------------

## 4️⃣ Migrasi Database

php artisan migrate

Jika ada seeder:

php artisan db:seed

------------------------------------------------------------------------

## 5️⃣ Buat User Admin Filament

php artisan make:filament-user

------------------------------------------------------------------------

## 6️⃣ Jalankan Server

php artisan serve

Akses dashboard:

http://127.0.0.1:8000/dashboard

------------------------------------------------------------------------

# 🛠️ Perintah Penting

Clear cache jika ada error widget / config:

php artisan optimize:clear

------------------------------------------------------------------------

# 📌 Roadmap Pengembangan

-   [ ] Filter periode statistik (7 / 30 / 90 hari)
-   [ ] Export laporan (Excel / PDF)
-   [ ] Integrasi payment gateway
-   [ ] Notifikasi email otomatis
-   [ ] Multi panel (Admin & Fundraiser)

------------------------------------------------------------------------

# 📄 Lisensi

MIT License
