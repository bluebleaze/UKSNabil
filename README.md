# UKS Nabil - Sistem Manajemen Unit Kesehatan Sekolah

<img src="public/images/simboluks.png" width='500px'> </img>

Sistem manajemen data Unit Kesehatan Sekolah (UKS) berbasis Laravel 12 untuk mengelola data siswa, obat, dan kunjungan kesehatan siswa.

## Fitur Utama

### Autentikasi & Role
- Role-based access: Admin & User dengan middleware auth
- UI kondisional (@auth/@guest) di navbar
- Redirect logout ke halaman login

### Manajemen Siswa
- CRUD data siswa (nama, kelas, jurusan, jenis kelamin, no HP)
- Pencarian & filter (jurusan, jenis kelamin, kelas)
- Export PDF & Excel

### Manajemen Obat
- CRUD data obat (nama, kategori, stok, satuan, kadaluarsa, gambar)
- Upload foto obat (JPG/PNG max 2MB)
- Pencarian & filter (kategori, satuan)
- Export PDF & Excel

### Manajemen Kunjungan
- CRUD kunjungan siswa (siswa, obat, tanggal, keluhan, jumlah obat)
- Manajemen stok otomatis:
  - Stok berkurang saat kunjungan dibuat
  - Stok menyesuaikan saat update (obat sama/berbeda)
  - Stok dikembalikan saat hapus
- Validasi stok cukup sebelum create/update
- Filter tanggal, siswa, obat
- Export PDF & Excel

### Export & Import
- PDF: DomPDF untuk semua model
- Excel: Maatwebsite/Laravel-Excel dengan heading & mapping

### UI/UX
- Tema custom: Primary #4F7CAC, Accent #9CAF88, Surface #F7F9FB
- Logo UKS (simboluks.png) di navbar
- Navbar konsisten di semua halaman dengan @auth/@guest
- Active state di navigation
- Responsive design

## Teknologi

- Backend: Laravel 12, PHP 8.5
- Database: MySQL/MariaDB
- Frontend: Blade, Tailwind CSS (via Vite)
- Export PDF: DomPDF
- Export Excel: Maatwebsite/Laravel-Excel
- Auth: Laravel Breeze (customized)

## Instalasi

```bash
# Clone repository
git clone <repository-url>
cd uks-nabil

# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database
# Edit .env untuk konfigurasi database
php artisan migrate:fresh --seed

# Storage link untuk gambar
php artisan storage:link

# Build assets
npm run build

# Jalankan server
php artisan serve
```

## Akun Default (Seeder)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@admin.com | password |
| User | user@user.com | password |

## Struktur Penting

```
app/
├── Http/Controllers/
│   ├── Auth/AuthenticatedSessionController.php
│   ├── SiswaController.php
│   ├── ObatController.php
│   ├── KunjunganController.php
│   └── PDFController.php
├── Models/
│   ├── Siswa.php
│   ├── Obat.php
│   ├── Kunjungan.php
│   └── User.php
└── Exports/
    ├── SiswaExport.php
    ├── ObatExport.php
    └── KunjunganExport.php

resources/
├── views/
│   ├── components/layouts/custom.blade.php   # Layout utama + navbar
│   ├── partials/theme.blade.php              # CSS custom theme
│   ├── dashboard.blade.php
│   ├── auth/login.blade.php
│   ├── siswa/ (index, create, edit)
│   ├── obat/ (index, create, edit)
│   └── kunjungan/ (index, create, edit)
└── partials/theme.blade.php
```

## Database Schema (Ringkas)

| Tabel | Kolom Utama |
|-------|-------------|
| users | id, name, email, password, role (admin/user) |
| siswas | id, nama, kelas, jurusan, jenis_kelamin, no_hp |
| obats | id, nama_obat, kategori, jumlah_stok, satuan, tanggal_kadaluarsa, gambar |
| kunjungans | id, siswa_id, obat_id, tanggal_kunjungan, keluhan, jumlah_obat |

## Lisensi

GNU General Public License v3.0