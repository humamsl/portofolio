# Portofolio (Laravel + MySQL)

Website portofolio yang seluruh kontennya dikelola lewat Admin Dashboard. Tampilan, animasi, dan interaksi berasal dari project React lama (salinan utuh ada di `legacy/`).

- **Backend**: Laravel 13, PHP 8.3+, MySQL 8 / MariaDB 10.6+
- **Frontend**: Blade + Tailwind CSS 4 + Vite. Komponen interaktif asli (Aurora, Lanyard 3D, BlurText, ChromaGrid, Dock, Chat) tetap React dan dipasang sebagai *islands* di atas Blade.

| Dokumen | Isi |
| --- | --- |
| [docs/AUDIT.md](docs/AUDIT.md) | Hasil audit project lama dan pemetaan file ke Laravel |
| [docs/PANDUAN-ADMIN.md](docs/PANDUAN-ADMIN.md) | Mengelola konten, media, pesan, dan pengaturan |
| [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md) | Deploy ke VPS / shared hosting, backup, dan restore |

## Kebutuhan

- PHP 8.3+ dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` (dengan WebP), `intl` disarankan
- Composer 2, Node.js 20+, MySQL/MariaDB

## Instalasi

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
```

### Konfigurasi database

1. Buat database: `CREATE DATABASE portofolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`
2. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`.
3. Buat tabel dan impor konten asli website:

```powershell
php artisan migrate --seed
php artisan storage:link
npm run build
```

Seeder hanya mengisi konten portofolio asli, aman dijalankan ulang, dan **tidak** membuat akun admin.

### Membuat akun admin

Tidak ada registrasi publik. Akun dibuat dari terminal (password diketik tersembunyi, minimal 10 karakter berisi huruf dan angka):

```powershell
php artisan admin:create
```

## Menjalankan

```powershell
php artisan serve
```

Buka `http://127.0.0.1:8000` untuk website dan `http://127.0.0.1:8000/admin` untuk dashboard. Saat mengubah CSS/JS, jalankan juga `npm run dev`.

**Laragon**: cukup Start All lalu buka `http://portofolio.test`. Root project sudah memiliki `.htaccess` yang hanya melayani folder `public/`.

## Pengujian

```powershell
php artisan test
```

Test memakai database MySQL terpisah `portofolio_test` (lihat `phpunit.xml`). Buat database itu sekali sebelum menjalankan test. Isinya dihapus setiap kali test berjalan.

## Struktur penting

| Lokasi | Fungsi |
| --- | --- |
| `app/Http/Controllers/Site` | Halaman publik, form kontak, sitemap, robots |
| `app/Http/Controllers/Admin` | Dashboard. Modul CRUD mewarisi `ResourceController` (cukup definisi kolom dan field) |
| `app/Services/MediaService.php` | Satu-satunya jalur penyimpanan berkas |
| `app/Support/Settings.php` | Pengaturan website (key/value, ter-cache) |
| `resources/views/site`, `resources/views/admin` | Blade publik dan admin |
| `resources/js/components` | Komponen React asli |
| `deploy/` | Contoh konfigurasi Apache dan Nginx |
