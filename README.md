# Sistem Koperasi

Aplikasi web **simpan pinjam koperasi** berbasis Laravel yang mengelola keanggotaan, simpanan, pinjaman, serta perhitungan dan distribusi **SHU (Sisa Hasil Usaha)** anggota. Dilengkapi dua peran pengguna dengan hak akses berbeda: **admin** dan **anggota (member)**.

<!-- Tambahkan tangkapan layar di sini, contoh:
![Dashboard](screenshots/dashboard.png)
-->

## ✨ Fitur

### Admin
- **Dashboard** — ringkasan statistik koperasi
- **Kelola Anggota** — mendaftar anggota, mengaktifkan/menonaktifkan keanggotaan
- **Kelola Simpanan** — mencatat setoran simpanan anggota
- **Pos Simpanan** — mengelola jenis/pos simpanan (pokok, wajib, sukarela)
- **Kelola Pinjaman** — mengajukan pinjaman untuk anggota, menyetujui/menolak pengajuan, serta mencatat pembayaran cicilan
- **Kelola SHU** — mengatur periode SHU beserta perhitungan koefisien jasa simpanan dan jasa pinjaman untuk distribusi ke anggota
- **Laporan** — rekapitulasi data koperasi

### Anggota (Member)
- **Dashboard** — ringkasan data pribadi
- **Simpanan** — melihat saldo dan riwayat transaksi simpanan
- **Pinjaman** — mengajukan pinjaman dan memantau status serta cicilannya
- **SHU** — melihat hasil distribusi SHU yang diterima
- **Profil** — memperbarui data diri
- **Notifikasi** — menerima pemberitahuan status pengajuan (pinjaman/simpanan)

## 🛠 Teknologi

| Komponen | Keterangan |
|---|---|
| [Laravel 12](https://laravel.com/docs) | Framework PHP |
| PHP ≥ 8.2 | Bahasa pemrograman |
| MySQL | Basis data |
| Blade | Template engine |
| Tailwind CSS + Vite | Styling & build asset |

## 📋 Persyaratan

- PHP ≥ 8.2 (ekstensi: `pdo_mysql`, `mbstring`, `openssl`, dll.)
- Composer
- Node.js & npm
- MySQL / MariaDB (misalnya melalui [XAMPP](https://www.apachefriends.org/))

## 🚀 Cara Menjalankan

1. **Clone repository**
   ```bash
   git clone https://github.com/USERNAME/sistem-koperasi.git
   cd sistem-koperasi
   ```

2. **Install dependencies PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Siapkan file konfigurasi**
   ```bash
   copy .env.example .env      # Windows (PowerShell/CMD)
   # cp .env.example .env      # Linux/macOS
   php artisan key:generate
   ```

4. **Buat database** dengan nama `sistem_koperasi` di MySQL, lalu sesuaikan `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sistem_koperasi
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi & seeder** (otomatis membuat akun admin & anggota contoh)
   ```bash
   php artisan migrate --seed
   ```

6. **Nyalakan server**
   ```bash
   php artisan serve
   ```

7. Buka **http://127.0.0.1:8000** — akan diarahkan ke halaman login.

> 💡 Alternatif satu perintah untuk langkah 2–4: `composer setup`

## 🔑 Akun Bawaan

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@koperasi.com` | `admin12345` |
| Anggota | `test@example.com` | `member12345` |

> ⚠️ Akun di atas dibuat oleh `DatabaseSeeder` dan hanya untuk pengembangan/demo. **Segera ganti password** sebelum digunakan di lingkungan produksi.

## 🗂 Struktur Singkat

```
app/
├── Http/Controllers/
│   ├── Admin/          # Controller khusus admin (anggota, simpanan, pinjaman, SHU)
│   ├── Auth/           # Login, register, logout
│   ├── User/           # Dashboard anggota
│   └── ...             # Controller bersama (simpanan, pinjaman, profil)
├── Http/Middleware/    # RoleMiddleware (pembatasan akses per peran)
├── Models/             # User, SavingsAccount, SavingsTransaction,
│                       # Loan, LoanPayment, LoanInstallment, ShuPeriod, ...
└── Providers/
database/migrations/    # Skema tabel (users, savings_*, loans, shu_*, notifications)
resources/views/        # Blade: admin/, user/, general/, layouts/, auth/
routes/web.php          # Semua rute aplikasi
```

## 🔐 Hak Akses

Peran pengguna dibatasi melalui middleware `role`:

- `admin` → akses penuh ke halaman `/admin/*` (kelola data koperasi)
- `member` → akses ke halaman `/user/*` (data pribadi anggota)

Pendaftaran melalui halaman **Register** menghasilkan akun dengan peran `member`; aktivasi keanggotaan dilakukan oleh admin melalui menu **Kelola Anggota**.
