# Dashboard Admin & User - Dokumentasi

## Ringkasan
Dashboard aplikasi peminjaman buku telah diperbarui dengan sistem role berbasis admin dan user. Dashboard keduanya menampilkan konten yang berbeda sesuai dengan role user.

---

## Fitur Utama

### 1. **Sistem Role**
- **Admin**: Dapat melihat dashboard admin dengan statistik lengkap perpustakaan
- **User**: Dapat melihat dashboard user dengan informasi pribadi dan status pinjaman mereka

### 2. **Dashboard Admin**
Menampilkan:
- 📊 Statistik perpustakaan:
  - Total Judul Buku
  - Total Salinan Buku
  - Jumlah Buku Sedang Dipinjam
  - Jumlah Buku yang Dikembalikan
  - Total User (Member)
  - Total Admin
  
- 📋 Pinjaman Terbaru (10 data terakhir)
- ⚠️ Alert Stok Buku Rendah (< 3 salinan)
- ⭐ User Paling Aktif (peminjam terbanyak)
- ⚡ Quick Actions (tambah buku, proses pinjaman, kelola buku)

### 3. **Dashboard User**
Menampilkan:
- 👋 Sambutan personal dengan nama user
- 📚 Statistik perpustakaan umum:
  - Total Koleksi
  - Sedang Dipinjam (total)
  - Sudah Dikembalikan
  - Total Member

- 📖 Buku yang sedang dipinjam user
- 📚 Riwayat Pinjaman (10 terbaru)
- 👤 Profil User
- ⚡ Quick Actions (cari & pinjam buku, kembalikan buku)
- 📊 Aktivitas Terbaru Perpustakaan

---

## Setup & Instalasi

### Kredensial Default
Setelah menjalankan `php artisan migrate:fresh --seed`:

**Admin Account:**
- Email: `admin@example.com`
- Password: `password`
- Role: `admin`

**User Reguler:**
- Email: `test@example.com`
- Password: `password`
- Role: `user`

Plus 5 user tambahan dengan nama random.

### Menjalankan Aplikasi

```bash
# 1. Jalankan migrasi dan seeding
php artisan migrate:fresh --seed

# 2. Jalankan server
php artisan serve

# 3. Akses di browser
http://localhost:8000
```

---

## Struktur File

### Middleware
- `app/Http/Middleware/IsAdmin.php` - Middleware untuk verifikasi admin

### Controller
- `app/Http/Controllers/DashboardController.php` - Controller untuk kedua dashboard

### Views
- `resources/views/dashboard/admin.blade.php` - View dashboard admin
- `resources/views/dashboard/user.blade.php` - View dashboard user

### Model & Migration
- `app/Models/User.php` - Model User (sudah ditambahkan relasi `pinjaman()` dan kolom `role`)
- `database/migrations/2026_04_15_000000_add_role_to_users_table.php` - Migration untuk kolom role
- `database/factories/UserFactory.php` - Factory dengan method `admin()` dan `user()`
- `database/seeders/DatabaseSeeder.php` - Seeder untuk membuat akun admin dan user

### Routes
- `routes/web.php` - Routes untuk dashboard (authenticated & admin)

### Bootstrap
- `bootstrap/app.php` - Middleware alias registration

---

## Akses Dashboard

### Untuk Admin
1. Login dengan email: `admin@example.com` dan password: `password`
2. Otomatis diarahkan ke dashboard admin
3. Atau akses langsung ke `/admin/dashboard`
4. Hanya admin yang bisa akses halaman ini (middleware `admin` melindungi)

### Untuk User
1. Login dengan email: `test@example.com` dan password: `password` (atau register akun baru)
2. Otomatis diarahkan ke dashboard user
3. User tidak bisa akses `/admin/dashboard` karena middleware `admin` akan menolak

### Setup Middleware di Routes
```php
// Admin Dashboard - dilindungi middleware 'admin'
Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])
    ->middleware('admin')
    ->name('admin.dashboard');

// User Dashboard - hanya perlu authenticated
Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])
    ->name('user.dashboard');

// Home/Dashboard - otomatis route ke admin atau user sesuai role
Route::get('/', [DashboardController::class, 'index'])->name('home');
```

---

## Fitur Smart Data Fetching

### Dashboard Admin
1. **Statistik Admin-Only**: Menampilkan total admin dan user terpisah
2. **User Aktif**: Menampilkan user dengan pinjaman terbanyak yang sedang aktif (status 'dipinjam')
3. **Stok Alert**: Menampilkan buku dengan stok < 3 untuk memicu re-order
4. **Pinjaman Lengkap**: Menampilkan 10 pinjaman terbaru dari semua user

### Dashboard User
1. **Data Personal**: Menampilkan riwayat pinjaman pribadi user
2. **Status Aktif**: Alert untuk pinjaman yang belum dikembalikan
3. **Tombol Kembalikan**: Untuk setiap buku yang sedang dipinjam
4. **Aktivitas Umum**: Menampilkan pinjaman terbaru dari semua user (read-only)

---

## Customization & Development

### Menambah User Baru Sebagai Admin (via Tinker)
```bash
php artisan tinker
>>> $user = User::create(['name' => 'Admin Baru', 'email' => 'admin2@example.com', 'password' => bcrypt('password'), 'role' => 'admin']);
>>> exit
```

### Mengubah Role User Existing
```bash
php artisan tinker
>>> $user = User::find(2); // Find user by ID
>>> $user->update(['role' => 'admin']);
>>> exit
```

### Menambah Data Buku
```bash
php artisan tinker
>>> Buku::create(['judul' => 'Judul Buku', 'penulis' => 'Nama Penulis', 'penerbit' => 'Penerbit', 'tahun' => 2024, 'stok' => 5]);
>>> exit
```

---

## Testing

### Login Test
1. Buka `http://localhost:8000/login`
2. Login sebagai admin: `admin@example.com` / `password`
3. Dashboard admin akan tampil
4. Logout dan login sebagai user: `test@example.com` / `password`
5. Dashboard user akan tampil

### Verifikasi Middleware
1. Login sebagai user
2. Coba akses `http://localhost:8000/admin/dashboard`
3. Akan di-redirect ke home dengan pesan error

---

## Catatan Penting

1. **Role Default**: Saat registrasi baru, role otomatis menjadi `'user'`
2. **Admin Hanya Manual**: Hanya user yang sudah ada yang bisa diubah jadi admin via Tinker atau database
3. **Relasi Model**: User sudah memiliki relasi `pinjaman()` untuk mengakses semua pinjaman
4. **Middleware Protection**: Route admin dilindungi middleware `IsAdmin` yang akan reject jika user tidak admin

---

## Troubleshooting

### Error: "Anda tidak memiliki akses ke halaman ini"
- Berarti user tidak memiliki role 'admin'
- Gunakan Tinker untuk mengubah role user

### Dashboard tidak tampil data
- Pastikan sudah menjalankan `migrate:fresh --seed`
- Check apakah user sudah login

### Kolom tidak ditemukan
- Pastikan migrasi sudah berjalan: `php artisan migrate`
- Reset database jika perlu: `php artisan migrate:fresh`

---

## Support & Questions
Jika ada pertanyaan atau masalah dengan setup, silakan cek struktur file atau jalankan:
```bash
php artisan optimize
php artisan config:cache
```
