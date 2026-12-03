# Deployment

## VPS (Ubuntu, Nginx atau Apache)

```bash
git clone <repo> /var/www/portofolio && cd /var/www/portofolio
composer install --no-dev --optimize-autoloader
npm ci && npm run build
cp .env.production.example .env      # isi DB_*, APP_URL, MAIL_*
php artisan key:generate
php artisan migrate --seed --force   # tanpa --seed bila database sudah dipindah dari lokal
php artisan storage:link
php artisan optimize
php artisan admin:create
sudo chown -R www-data:www-data storage bootstrap/cache
```

Konfigurasi web server: [deploy/nginx.conf](../deploy/nginx.conf) atau [deploy/apache.conf](../deploy/apache.conf). Ganti domain dan path, lalu pasang SSL (`certbot`). Apache membutuhkan modul `rewrite`, `headers`, `ssl`, `proxy_fcgi`.

Wajib di produksi:

- `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` berawalan `https://`, `SESSION_SECURE_COOKIE=true`
- User database khusus (bukan root) dengan hak hanya ke database ini
- Jangan mengganti `APP_KEY` setelah website berjalan
- Di belakang proxy/CDN (mis. Cloudflare), atur `trustProxies` di `bootstrap/app.php` agar HTTPS dan IP pengunjung terbaca benar

### Batas unggah

PHP harus mengizinkan minimal `upload_max_filesize=12M` dan `post_max_size=128M`. `public/.user.ini` sudah mengaturnya untuk PHP-FPM/CGI. Untuk mod_php, ubah `php.ini`.

## Shared hosting (cPanel)

1. Jalankan `composer install --no-dev --optimize-autoloader` dan `npm run build` di lokal, lalu unggah project **tanpa** `node_modules`, `legacy`, `tests`, dan `.env`.
2. Pilih salah satu:
   - **Disarankan**: letakkan project di luar `public_html`, arahkan Document Root domain ke `portofolio/public`.
   - Bila Document Root tidak bisa diubah: letakkan project di `public_html`. `.htaccess` di root hanya melayani `public/`. Pastikan `https://domain/.env` membalas 403.
3. Buat database, isi `.env` dari `.env.production.example`.
4. Lewat Terminal/SSH jalankan perintah `php artisan` seperti pada VPS. Tanpa SSH: ekspor database lokal (sudah berisi akun admin) dan impor lewat phpMyAdmin, lalu isi `APP_KEY` dari `.env` lokal.

### Hosting tanpa symlink

Bila `storage:link` tidak didukung, ubah `root` disk `public` di `config/filesystems.php` menjadi `public_path('storage')`, lalu salin isi `storage/app/public` ke `public/storage`. Sertakan `.htaccess` di dalamnya karena berkas itu mencegah eksekusi PHP.

## Memperbarui website

```bash
php artisan down
git pull
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize
php artisan up
```

## Backup

Yang perlu disimpan: database, `storage/app/public` (unggahan), dan `.env`.

```bash
mkdir -p storage/app/backups
mysqldump --single-transaction -u USER -p portofolio | gzip > storage/app/backups/db-$(date +%F).sql.gz
tar czf storage/app/backups/media-$(date +%F).tar.gz -C storage/app public
```

Salin hasilnya ke luar server. Contoh cron harian jam 02.00 memakai `~/.my.cnf` agar password tidak tertulis di cron:

```
0 2 * * * cd /var/www/portofolio && mysqldump --single-transaction portofolio | gzip > storage/app/backups/db-$(date +\%F).sql.gz && tar czf storage/app/backups/media-$(date +\%F).tar.gz -C storage/app public
```

Windows (Laragon):

```powershell
mysqldump -u root --single-transaction --result-file=storage\app\portofolio.sql portofolio
Compress-Archive storage\app\public storage\app\media.zip
```

### Restore

```bash
gunzip < db-TANGGAL.sql.gz | mysql -u USER -p portofolio
tar xzf media-TANGGAL.tar.gz -C storage/app
php artisan storage:link
php artisan optimize:clear && php artisan optimize
```

## Pemeriksaan setelah deploy

- [ ] Beranda, `/projects`, `/sitemap.xml`, `/robots.txt` terbuka
- [ ] `/.env` dan `/.git/config` ditolak
- [ ] Gambar `/storage/...` tampil
- [ ] Login admin, unggah gambar, kirim pesan uji dari form kontak
- [ ] HTTPS aktif dan HTTP dialihkan
