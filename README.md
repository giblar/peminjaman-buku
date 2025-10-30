# 📚 Perpustakaan - Sistem Peminjaman Buku

Sistem peminjaman buku sederhana yang dibangun dengan Laravel 11 dan Tailwind CSS.

## 📋 Deskripsi

Aplikasi web untuk mengelola peminjaman buku di perpustakaan dengan fitur:
- Daftar buku dengan status ketersediaan
- Pemilihan dan peminjaman buku
- Tampilan modern dengan Tailwind CSS
- Responsive design

## 🚀 Instalasi

### 1. Clone Repository
```bash
git clone <repository-url>
cd peminjaman-buku
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
Buat file `.env` dan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_db
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrate & Seed Database
```bash
php artisan migrate --seed
php artisan storage:link
```

### 5. Jalankan Development Server
```bash
# Terminal 1 - Laravel
php artisan serve

# Terminal 2 - Vite
npm run dev
```

Akses aplikasi di: http://127.0.0.1:8000

## 🗂️ Struktur Database

### Tabel `bukus`
- id (PK)
- kode_buku (unique)
- judul
- gambar (nullable)
- status (enum: 'tersedia', 'dipinjam')

### Tabel `anggotas`
- id (PK)
- nama
- email (unique)
- password

### Tabel `peminjamans`
- id (PK)
- anggota_id (FK)
- buku_id (FK)
- tanggal_pinjam
- tanggal_kembali (nullable)
- status_pinjam (enum: 'dipinjam', 'dikembalikan')

## 📁 Struktur Proyek

```
app/
├── Models/
│   ├── Buku.php
│   ├── Anggota.php
│   └── Peminjaman.php
├── Http/Controllers/
│   ├── BukuController.php
│   └── PeminjamanController.php
database/
├── migrations/
│   ├── create_bukus_table.php
│   ├── create_anggotas_table.php
│   └── create_peminjamans_table.php
└── seeders/
    ├── BukuSeeder.php
    └── AnggotaSeeder.php
resources/
├── views/
│   └── buku/
│       └── index.blade.php
└── css/
    └── app.css
routes/
└── web.php
```

## 🛠️ Tech Stack

- **Framework**: Laravel 11
- **Frontend**: Blade Templates
- **Styling**: Tailwind CSS
- **Build Tool**: Vite
- **Database**: MySQL

## 📝 Fitur

- ✅ Tampilan daftar buku dengan grid layout
- ✅ Status buku (Tersedia/Dipinjam)
- ✅ Tombol pinjam untuk buku tersedia
- ✅ Sistem peminjaman buku
- ✅ Responsive design
- ✅ Database seeder untuk data awal

## 🔧 Perintah Berguna

```bash
# Jalankan migration
php artisan migrate

# Jalankan seeder
php artisan db:seed

# Jalankan migration + seeder
php artisan migrate --seed

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Build assets untuk production
npm run build
```

## 📄 Lisensi

Project ini menggunakan lisensi MIT.
