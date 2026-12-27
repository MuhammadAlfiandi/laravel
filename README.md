# STIKES Nusantara Medika (Laravel)

Proyek website STIKES Nusantara Medika (konversi dari desain Stitch ke Laravel).
Dikonfigurasi agar **langsung bisa dijalankan di XAMPP (PHP 8.1+)** menggunakan Laravel 10.

> Catatan: Jika Anda ingin upgrade ke Laravel 12/13, gunakan PHP 8.2+ lalu ubah constraint `laravel/framework` di `composer.json` dan sesuaikan skeleton sesuai versi Laravel target.

## Cara menjalankan

1. Buka terminal di folder proyek ini.
2. Install dependency:
   ```bash
   composer install
   ```
3. Pastikan file `.env` ada dan `APP_KEY` sudah terisi. Jika belum:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. Jalankan server:
   ```bash
   php artisan serve
   ```
5. Buka: http://localhost:8000

### Jika PHP/Composer tidak dikenali (Windows/XAMPP)
Gunakan path lengkap / set PATH sementara:
```powershell
$env:Path="C:\xampp\php;C:\ProgramData\ComposerSetup\bin;"+$env:Path
composer install
php artisan serve
```

## Struktur penting
- `routes/web.php` - route halaman
- `app/Http/Controllers/HomeController.php` - controller beranda
- `resources/views/home.blade.php` - halaman beranda
- `resources/views/layouts/app.blade.php` - layout utama
- `public/js/landing.js` - interaksi filter/modal/menu
- `public/images/` - aset gambar
"# practice_sites" 
