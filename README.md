<p align="center">
  <img src="public/images/simboluks.png" alt="Logo UKS Nabil" width="160">
</p>

<h1 align="center">UKS Nabil</h1>

<p align="center">
  Sistem Manajemen Unit Kesehatan Sekolah (UKS) berbasis Laravel untuk mengelola data siswa,
  stok obat, dan riwayat kunjungan kesehatan siswa.
</p>

<p align="center">
  <img alt="Laravel 12" src="https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel&logoColor=white">
  <img alt="PHP 8.2+" src="https://img.shields.io/badge/PHP-%3E%3D%208.2-777BB4?logo=php&logoColor=white">
  <img alt="MySQL" src="https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-4479A1?logo=mysql&logoColor=white">
  <img alt="License GPL-3.0" src="https://img.shields.io/badge/License-GPL--3.0-blue">
</p>

---

## Daftar Isi

- [Tentang Proyek](#tentang-proyek)
- [Fitur](#fitur)
- [Peran Pengguna](#peran-pengguna)
- [Teknologi](#teknologi)
- [Kebutuhan Sistem](#kebutuhan-sistem)
- [Instalasi](#instalasi)
- [Akun Default (Seeder)](#akun-default-seeder)
- [Catatan Foto/Media](#catatan-fotomedia)
- [Cara Menggunakan](#cara-menggunakan)
- [Aturan Bisnis](#aturan-bisnis)
- [Struktur Proyek](#struktur-proyek)
- [Skema Database](#skema-database)
- [Daftar Route](#daftar-route)
- [Pengujian](#pengujian)
- [Troubleshooting](#troubleshooting)
- [Pengembangan Lanjutan](#pengembangan-lanjutan)
- [Lisensi](#lisensi)

## Tentang Proyek

UKS Nabil adalah aplikasi web untuk membantu petugas UKS sekolah dalam mencatat dan mengelola:

- Data siswa yang terdaftar di UKS.
- Data obat beserta stok, kategori, satuan, tanggal kadaluarsa, dan foto obat.
- Data kunjungan siswa beserta keluhan dan obat yang diberikan.

Aplikasi ini dibuat dengan Laravel 12, menggunakan autentikasi Laravel Breeze yang telah disesuaikan,
serta mendukung ekspor data ke PDF dan Excel.

## Fitur

### Autentikasi dan Hak Akses

- Login, registrasi, logout, dan pengelolaan profil.
- Role-based access control dengan dua role: `admin` dan `user`.
- Registrasi mandiri otomatis menghasilkan role `user` (hanya baca).
- Hanya `admin` yang dapat menambah, mengubah, dan menghapus data.
- Middleware `auth` melindungi dashboard dan halaman pengelolaan data.

### Manajemen Siswa

- CRUD data siswa: nama, kelas, jurusan, jenis kelamin, dan nomor HP.
- Pencarian berdasarkan nama, kelas, jurusan, atau nomor HP.
- Filter berdasarkan jurusan, jenis kelamin, dan kelas.
- Pagination 15 data per halaman.
- Export data siswa ke PDF dan Excel.

### Manajemen Obat

- CRUD data obat: nama, kategori, stok, satuan, tanggal kadaluarsa, dan foto.
- Upload foto obat (JPG/JPEG/PNG, maksimal 2 MB).
- Pencarian berdasarkan nama obat, kategori, atau satuan.
- Filter berdasarkan kategori dan satuan.
- Status obat: `Tersedia` atau `Sedang Digunakan`.
- Obat yang sedang dipakai pada data kunjungan tidak dapat dihapus.
- Pagination 15 data per halaman.
- Export data obat ke PDF dan Excel.

### Manajemen Kunjungan

- CRUD data kunjungan siswa.
- Relasi kunjungan dengan siswa dan obat.
- Pencarian berdasarkan nama siswa, kelas, nama obat, atau keluhan.
- Filter berdasarkan tanggal, siswa, dan obat.
- Pengurangan stok otomatis saat kunjungan dibuat.
- Penyesuaian stok saat kunjungan diubah.
- Pengembalian stok saat kunjungan dihapus.
- Validasi ketersediaan stok sebelum menyimpan kunjungan.
- Pagination 15 data per halaman.
- Export data kunjungan ke PDF dan Excel.

### Dashboard

- Menampilkan total siswa, total obat, dan total kunjungan.
- Menampilkan nama dan role pengguna yang sedang login.
- Navigasi cepat menuju menu siswa, obat, dan kunjungan.

### UI/UX

- Tema custom dengan warna utama `#4F7CAC`, aksen `#9CAF88`, dan surface `#F7F9FB`.
- Navbar konsisten dengan logo UKS.
- Active state pada menu navigasi.
- Layout responsif untuk tabel, form, dan tombol aksi.
- Konfirmasi sebelum menghapus data.
- Pop-up peringatan ketika obat yang sedang digunakan mencoba dihapus.

## Peran Pengguna

| Aktivitas | Admin | User |
|---|---|:---:|
| Login dan mengelola profil | Ya | Ya |
| Melihat dashboard | Ya | Ya |
| Melihat daftar siswa, obat, dan kunjungan | Ya | Ya |
| Mencari dan memfilter data | Ya | Ya |
| Export PDF dan Excel | Ya | Ya |
| Menambah data | Ya | Tidak |
| Mengubah data | Ya | Tidak |
| Menghapus data | Ya | Tidak |

Catatan: pengguna baru yang mendaftar melalui halaman registrasi selalu mendapatkan role `user`.
Akun `admin` disediakan melalui seeder.

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | Laravel 12, PHP >= 8.2 |
| Database | MySQL / MariaDB (SQLite untuk pengujian) |
| Frontend | Blade, Tailwind CSS, Vite |
| Autentikasi | Laravel Breeze (disesuaikan) |
| Export PDF | barryvdh/laravel-dompdf |
| Export Excel | maatwebsite/excel |
| Pengujian | PHPUnit |

## Kebutuhan Sistem

- PHP >= 8.2 dengan ekstensi umum Laravel (`mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, `zip`, `gd`).
- Composer.
- Node.js dan npm.
- MySQL / MariaDB (disarankan), atau SQLite.
- Ekstensi `pdo_sqlite` jika ingin menjalankan pengujian bawaan (PHPUnit memakai SQLite in-memory).

## Instalasi

### 1. Clone repositori

```bash
git clone <repository-url>
cd UKSNabil
```

### 2. Install dependency backend

```bash
composer install
```

### 3. Siapkan environment

```bash
cp .env.example .env
php artisan key:generate
```

Buat database terlebih dahulu (contoh: `uks_nabil`), lalu sesuaikan konfigurasi database pada `.env`. Contoh untuk MySQL:

```env
APP_NAME="UKS Nabil"
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uks_nabil
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

`SESSION_DRIVER=file`, `CACHE_STORE=file`, dan `QUEUE_CONNECTION=sync` disarankan karena migrasi proyek ini tidak membuat tabel `sessions`, `cache`, atau `jobs`.

Jika memakai SQLite, biarkan `DB_CONNECTION=sqlite` dan buat file database:

```bash
touch database/database.sqlite
```

### 4. Install dependency frontend dan build asset

```bash
npm install
npm run build
```

### 5. Migrasi database dan isi data awal

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan membuat tabel, akun default, contoh siswa, contoh obat, dan contoh kunjungan.

### 6. Siapkan storage untuk foto

Jalankan storage link terlebih dahulu, lalu copy foto dari repositori ke storage:

```bash
php artisan storage:link
mkdir -p storage/app/public/obat-images
cp -r public/images/obat-images/* storage/app/public/obat-images/
```

Penjelasan lengkap ada di bagian [Catatan Foto/Media](#catatan-fotomedia).

### 7. Jalankan aplikasi

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

Untuk mode pengembangan dengan hot reload Vite:

```bash
npm run dev
```

Jalankan `php artisan serve` dan `npm run dev` di dua terminal terpisah.

## Akun Default (Seeder)

| Role | Email | Password |
|---|---|---|
| Admin | `admin@admin.com` | `password` |
| User | `user@user.com` | `password` |

Segera ganti password akun default jika aplikasi digunakan di lingkungan nyata.

## Catatan Foto/Media

Foto disimpan di dua lokasi dengan peran berbeda:

| Lokasi | Peran |
|---|---|
| `public/images/obat-images/` | Foto source yang ikut tersimpan di repository GitHub. |
| `storage/app/public/obat-images/` | Foto yang dibaca aplikasi saat berjalan. |
| `public/storage/obat-images/` | URL akses publik melalui symlink `public/storage` ke `storage/app/public`. |

Langkah wajib setelah clone atau deploy:

1. Jalankan `php artisan storage:link` terlebih dahulu.
2. Copy (disarankan) atau move foto dari `public/images/obat-images/` ke `storage/app/public/obat-images/`.

```bash
php artisan storage:link
mkdir -p storage/app/public/obat-images
cp -r public/images/obat-images/* storage/app/public/obat-images/
```

Alternatif untuk Windows (PowerShell):

```powershell
php artisan storage:link
New-Item -ItemType Directory -Force storage/app/public/obat-images
Copy-Item -Recurse -Force "public/images/obat-images/*" "storage/app/public/obat-images/"
```

Catatan penting:

- Gunakan **copy**, bukan move, agar foto source di `public/images/obat-images/` tetap ada di repository.
- Kolom `obats.gambar` di database berisi path relatif `obat-images/...` (tanpa prefix `images/`).
- Foto yang di-upload melalui form Obat otomatis tersimpan di `storage/app/public/obat-images/`.
- `storage/app/public` di-ignore oleh Git, sehingga foto runtime tidak ikut ter-push. Foto source tetap tersedia di `public/images/obat-images/`.
- Jika `storage:link` gagal di Windows, jalankan terminal sebagai Administrator atau aktifkan Developer Mode.

## Cara Menggunakan

### Login dan Registrasi

1. Buka `/login` untuk masuk menggunakan akun yang sudah ada.
2. Buka `/register` untuk membuat akun baru dengan role `user`.
3. Setelah login, pengguna diarahkan ke dashboard.

### Mengelola Siswa

1. Buka menu **Siswa**.
2. Gunakan kolom pencarian atau filter untuk menemukan data.
3. Admin dapat menekan **Tambah Siswa**, **Edit**, atau **Hapus**.
4. Gunakan tombol **Export PDF** atau **Export Excel** untuk mengunduh data.

### Mengelola Obat

1. Buka menu **Obat**.
2. Admin dapat menambahkan obat baru beserta foto (opsional).
3. Obat yang sudah dipakai pada kunjungan akan berstatus **Sedang Digunakan**.
4. Obat yang sedang digunakan tidak dapat dihapus dan tombol edit dinonaktifkan pada UI.
5. Gunakan tombol **Export PDF** atau **Export Excel** untuk mengunduh data.

### Mengelola Kunjungan

1. Buka menu **Kunjungan**.
2. Admin memilih siswa, obat, tanggal kunjungan, jumlah obat, dan mengisi keluhan.
3. Sistem memvalidasi stok sebelum menyimpan kunjungan.
4. Stok obat otomatis berkurang saat kunjungan dibuat.
5. Saat kunjungan diubah, stok menyesuaikan selisih jumlah atau perpindahan obat.
6. Saat kunjungan dihapus, stok obat dikembalikan.

### Mengelola Profil

Buka menu profil untuk mengubah nama, email, atau password, serta menghapus akun sendiri.

## Aturan Bisnis

1. Stok obat berkurang ketika kunjungan baru dibuat.
2. Perubahan kunjungan menyesuaikan stok:
   - Jika obat sama, stok disesuaikan dengan selisih jumlah.
   - Jika obat berbeda, stok obat lama dikembalikan dan stok obat baru dikurangi.
3. Penghapusan kunjungan mengembalikan jumlah obat ke stok.
4. Jumlah obat pada kunjungan minimal 1 dan tidak boleh melebihi stok tersedia.
5. Obat yang telah dipakai pada kunjungan tidak dapat dihapus.
6. Penghapusan data siswa akan menghapus riwayat kunjungan siswa tersebut (foreign key `cascade`).
7. Hanya admin yang dapat melakukan operasi tambah, ubah, dan hapus data melalui route pengelolaan.

## Struktur Proyek

```text
UKSNabil/
├── app/
│   ├── Exports/
│   │   ├── KunjunganExport.php
│   │   ├── ObatExport.php
│   │   └── SiswaExport.php
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       ├── KunjunganController.php
│   │       ├── ObatController.php
│   │       ├── PDFController.php
│   │       ├── ProfileController.php
│   │       └── SiswaController.php
│   ├── Models/
│   │   ├── Kunjungan.php
│   │   ├── Obat.php
│   │   ├── Siswa.php
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── images/
│   │   ├── simboluks.png
│   │   └── obat-images/
│   └── storage/                 # symlink ke storage/app/public
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       ├── auth/
│       ├── components/layouts/custom.blade.php
│       ├── kunjungan/
│       ├── layouts/
│       ├── obat/
│       ├── partials/theme.blade.php
│       ├── profile/
│       ├── siswa/
│       └── dashboard.blade.php
├── routes/
│   ├── auth.php
│   └── web.php
├── storage/
│   └── app/public/obat-images/
└── tests/
    └── Feature/
```

## Skema Database

### Relasi

```mermaid
erDiagram
    SISWAS ||--o{ KUNJUNGANS : memiliki
    OBATS ||--o{ KUNJUNGANS : digunakan

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role
    }

    SISWAS {
        bigint id PK
        string nama
        string kelas
        enum jurusan
        enum jenis_kelamin
        string no_hp
    }

    OBATS {
        bigint id PK
        string nama_obat
        enum kategori
        integer jumlah_stok
        enum satuan
        date tanggal_kadaluarsa
        string gambar
    }

    KUNJUNGANS {
        bigint id PK
        bigint siswa_id FK
        bigint obat_id FK
        date tanggal_kunjungan
        text keluhan
        integer jumlah_obat
    }
```

### Tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `name` | string | Nama pengguna |
| `email` | string | Email unik |
| `password` | string | Password ter-hash |
| `role` | enum(`admin`, `user`) | Default `user` |
| `remember_token` | string | Token remember me |
| `created_at`, `updated_at` | timestamp | Waktu dibuat dan diubah |

### Tabel `siswas`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `nama` | string | Nama siswa |
| `kelas` | string | Kelas siswa |
| `jurusan` | enum(`PPLG`, `TJKT`, `DKV`, `ANIMASI`) | Jurusan siswa |
| `jenis_kelamin` | enum(`Laki-laki`, `Perempuan`) | Jenis kelamin |
| `no_hp` | string | Nomor HP |
| `created_at`, `updated_at` | timestamp | Waktu dibuat dan diubah |

### Tabel `obats`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `nama_obat` | string | Nama obat |
| `kategori` | enum(`Obat Demam`, `Obat Maag`, `Perlengkapan P3k`) | Kategori obat |
| `jumlah_stok` | integer | Jumlah stok tersedia |
| `satuan` | enum(`pcs`, `tablet`, `botol`) | Satuan obat |
| `tanggal_kadaluarsa` | date | Tanggal kadaluarsa |
| `gambar` | string, nullable | Path foto obat relatif terhadap storage |
| `created_at`, `updated_at` | timestamp | Waktu dibuat dan diubah |

### Tabel `kunjungans`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint | Primary key |
| `siswa_id` | bigint | Foreign key ke `siswas`, `onDelete cascade` |
| `obat_id` | bigint | Foreign key ke `obats`, `onDelete restrict` |
| `tanggal_kunjungan` | date | Tanggal kunjungan |
| `keluhan` | text | Keluhan siswa |
| `jumlah_obat` | integer | Jumlah obat yang diberikan |
| `created_at`, `updated_at` | timestamp | Waktu dibuat dan diubah |

## Daftar Route

| Method | URI | Nama Route | Keterangan |
|---|---|---|---|
| GET | `/` | - | Menampilkan daftar siswa |
| GET | `/login` | `login` | Halaman login |
| POST | `/login` | - | Proses login |
| GET | `/register` | `register` | Halaman registrasi |
| POST | `/register` | - | Proses registrasi |
| POST | `/logout` | `logout` | Logout |
| GET | `/dashboard` | `dashboard` | Dashboard (auth) |
| GET | `/profile` | `profile.edit` | Halaman profil (auth) |
| PATCH | `/profile` | `profile.update` | Update profil (auth) |
| DELETE | `/profile` | `profile.destroy` | Hapus akun (auth) |
| GET | `/siswa` | `siswa.index` | Daftar siswa (auth) |
| GET | `/siswa/create` | `siswa.create` | Form tambah siswa (admin) |
| POST | `/siswa` | `siswa.store` | Simpan siswa (admin) |
| GET | `/siswa/{id}/edit` | `siswa.edit` | Form edit siswa (admin) |
| PUT/PATCH | `/siswa/{id}` | `siswa.update` | Update siswa (admin) |
| DELETE | `/siswa/{id}` | `siswa.destroy` | Hapus siswa (admin) |
| GET | `/obat` | `obat.index` | Daftar obat (auth) |
| GET | `/obat/create` | `obat.create` | Form tambah obat (admin) |
| POST | `/obat` | `obat.store` | Simpan obat (admin) |
| GET | `/obat/{id}/edit` | `obat.edit` | Form edit obat (admin) |
| PUT/PATCH | `/obat/{id}` | `obat.update` | Update obat (admin) |
| DELETE | `/obat/{id}` | `obat.destroy` | Hapus obat (admin) |
| GET | `/kunjungan` | `kunjungan.index` | Daftar kunjungan (auth) |
| GET | `/kunjungan/create` | `kunjungan.create` | Form tambah kunjungan (admin) |
| POST | `/kunjungan` | `kunjungan.store` | Simpan kunjungan (admin) |
| GET | `/kunjungan/{id}/edit` | `kunjungan.edit` | Form edit kunjungan (admin) |
| PUT/PATCH | `/kunjungan/{id}` | `kunjungan.update` | Update kunjungan (admin) |
| DELETE | `/kunjungan/{id}` | `kunjungan.destroy` | Hapus kunjungan (admin) |
| GET | `/pdf/generate?type=siswa` | `pdf.generate` | Export PDF siswa |
| GET | `/pdf/generate?type=obat` | `pdf.generate` | Export PDF obat |
| GET | `/pdf/generate?type=kunjungan` | `pdf.generate` | Export PDF kunjungan |
| GET | `/siswa/excel` | `siswa.excel` | Export Excel siswa |
| GET | `/obat/excel` | `obat.excel` | Export Excel obat |
| GET | `/kunjungan/excel` | `kunjungan.excel` | Export Excel kunjungan |

Catatan: route export PDF dan Excel saat ini berada di luar grup middleware `auth`. Untuk penggunaan produksi, pertimbangkan menambahkan middleware autentikasi pada route tersebut.

## Pengujian

Jalankan seluruh test:

```bash
php artisan test
```

atau:

```bash
composer test
```

Konfigurasi `phpunit.xml` menggunakan database SQLite in-memory. Pastikan ekstensi `pdo_sqlite` aktif pada PHP yang digunakan.

Contoh test yang tersedia:

- `tests/Feature/RoleAccessTest.php` menguji hak akses admin dan user.
- `tests/Feature/ObatDeletionTest.php` menguji larangan hapus obat yang sedang dipakai.
- `tests/Feature/Auth/` menguji login, registrasi, dan alur autentikasi.
- `tests/Feature/ProfileTest.php` menguji pengelolaan profil.

## Troubleshooting

### Foto obat atau logo tidak muncul

1. Pastikan `public/storage` sudah dibuat:
   ```bash
   php artisan storage:link
   ```
2. Pastikan foto sudah disalin:
   ```bash
   mkdir -p storage/app/public/obat-images
   cp -r public/images/obat-images/* storage/app/public/obat-images/
   ```
3. Pastikan kolom `obats.gambar` berisi `obat-images/...`, bukan `images/obat-images/...`.
4. Cek akses langsung di browser:
   ```
   /storage/obat-images/paracetamol.webp
   ```
5. Jalankan `php artisan optimize:clear` setelah mengubah konfigurasi atau view.

### `storage:link` gagal di Windows

Jalankan terminal sebagai Administrator, atau aktifkan Developer Mode pada Windows, lalu ulangi perintah.

### `Vite manifest not found`

Jalankan:

```bash
npm install
npm run build
```

Atau jalankan `npm run dev` saat mode pengembangan.

### Koneksi database gagal

- Pastikan MySQL/MariaDB berjalan.
- Periksa `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.
- Jalankan `php artisan config:clear`.

### Login gagal atau error tabel `sessions` / `cache`

Migrasi proyek ini tidak membuat tabel `sessions`, `cache`, atau `jobs`. Atur `.env` berikut:

```env
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Lalu jalankan:

```bash
php artisan optimize:clear
```

### Perubahan tidak muncul

```bash
php artisan optimize:clear
```

Lalu lakukan hard refresh pada browser.

## Pengembangan Lanjutan

Beberapa pengembangan yang dapat ditambahkan:

- Menambahkan middleware autentikasi pada route export PDF dan Excel.
- Menambahkan notifikasi stok obat menipis dan obat mendekati kadaluarsa.
- Menambahkan dashboard grafik kunjungan per bulan.
- Menambahkan fitur backup dan restore data.
- Menambahkan validasi yang lebih ketat pada form siswa dan obat.
- Menambahkan pencarian dan filter pada halaman export.

## Lisensi

Proyek ini dilisensikan di bawah **GNU General Public License v3.0**. Lihat file [LICENSE](LICENSE) untuk detailnya.
