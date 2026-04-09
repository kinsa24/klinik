# 💊 PilReminder — Sistem Pengingat Obat

Aplikasi web berbasis **Laravel 13** untuk membantu pengguna mencatat, mengelola, dan memantau konsumsi obat harian. Dilengkapi dengan fitur CRUD obat, penanda konsumsi harian, dashboard, dan riwayat mingguan.

---

## ✨ Fitur Utama

| Fitur | Deskripsi |
|-------|-----------|
| 💊 **CRUD Obat** | Tambah, lihat, edit, dan hapus data obat |
| ✅ **Tandai Sudah Diminum** | Tandai obat sebagai "sudah diminum" untuk hari ini, bisa dibatalkan |
| 📊 **Dashboard Harian** | Tampilkan semua obat hari ini beserta status konsumsi masing-masing |
| 📅 **Riwayat Mingguan** | Lihat riwayat konsumsi obat selama 7 hari (Senin–Minggu) |

---

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 13 (PHP 8.3)
- **Database**: MySQL
- **Frontend**: Bootstrap 5.3 + Bootstrap Icons
- **Template Engine**: Blade

---

## 📋 Persyaratan Sistem

- PHP >= 8.3
- Composer
- MySQL
- Node.js & NPM

---

## 🚀 Cara Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/kinsa24/klinik.git
cd klinik
```

### 2. Install Dependency PHP

```bash
composer install
```

### 3. Salin File Environment

```bash
cp .env.example .env
```

### 4. Generate App Key

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Edit file `.env` dan sesuaikan dengan konfigurasi database kamu:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=klinik
DB_USERNAME=root
DB_PASSWORD=
```

Buat database terlebih dahulu di MySQL:

```sql
CREATE DATABASE klinik;
```

### 6. Jalankan Migrasi

```bash
php artisan migrate
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Akses di browser: **http://localhost:8000**

---

## 📁 Struktur Proyek

```
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php   # Dashboard, tandai minum, riwayat
│   │   └── ObatController.php        # CRUD Obat
│   └── Models/
│       ├── Obat.php                  # Model Obat
│       └── KonsumsiObat.php          # Model Riwayat Konsumsi
├── database/
│   └── migrations/
│       ├── ..._create_obat_table.php
│       └── ..._create_konsumsi_obat_table.php
├── resources/views/
│   ├── layouts/
│   │   └── app.blade.php             # Layout utama dengan sidebar
│   ├── dashboard/
│   │   ├── index.blade.php           # Halaman dashboard
│   │   └── riwayat.blade.php         # Halaman riwayat mingguan
│   └── obat/
│       ├── index.blade.php           # List semua obat
│       ├── create.blade.php          # Form tambah obat
│       └── edit.blade.php            # Form edit obat
└── routes/
    └── web.php                       # Routing aplikasi
```

---

## 🗺️ Daftar Route

| Method | URL | Fungsi |
|--------|-----|--------|
| GET | `/dashboard` | Halaman dashboard harian |
| POST | `/dashboard/tandai/{obat}` | Toggle status sudah/belum diminum |
| GET | `/dashboard/riwayat` | Riwayat konsumsi mingguan |
| GET | `/obat` | List semua data obat |
| GET | `/obat/create` | Form tambah obat baru |
| POST | `/obat` | Simpan obat baru |
| GET | `/obat/{id}/edit` | Form edit obat |
| PUT | `/obat/{id}` | Update data obat |
| DELETE | `/obat/{id}` | Hapus obat |

---

## 📊 Skema Database

### Tabel `obat`

| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | bigint | Primary key |
| nama_obat | varchar | Nama obat |
| dosis | varchar | Dosis (mis: 500mg, 1 tablet) |
| frekuensi | varchar | Frekuensi minum (mis: 3x sehari) |
| catatan | text | Catatan tambahan |
| aktif | boolean | Status aktif obat |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

### Tabel `konsumsi_obat`

| Kolom | Tipe | Keterangan |
|-------|------|-----------|
| id | bigint | Primary key |
| obat_id | bigint | Foreign key ke tabel obat |
| tanggal | date | Tanggal konsumsi |
| waktu_minum | time | Jam minum obat |
| sudah_diminum | boolean | Status konsumsi |
| catatan | text | Catatan tambahan |
| created_at | timestamp | Waktu dibuat |
| updated_at | timestamp | Waktu diperbarui |

---

## 🖼️ Tampilan Aplikasi

### Dashboard Harian
- Menampilkan statistik: total obat, sudah diminum, belum diminum
- Progress bar kepatuhan minum obat hari ini
- Card tiap obat dengan tombol tandai sudah/belum diminum

### Data Obat (CRUD)
- Tabel semua obat dengan status aktif/nonaktif
- Tombol edit dan hapus per obat

### Riwayat Mingguan
- Grid 7 hari (Senin - Minggu)
- Persentase kepatuhan per hari
- Ringkasan total kepatuhan mingguan

---

## 📝 Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).

---

> Dibuat dengan ❤️ menggunakan Laravel 13 & Bootstrap 5
