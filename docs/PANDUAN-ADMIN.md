# Panduan admin

Masuk lewat `/admin`. Setelah 5 kali gagal, login dibatasi selama satu menit.

## Konten

| Menu | Yang dikelola |
| --- | --- |
| Profile | Nama, headline hero, deskripsi, foto, CV, tombol hero |
| About | Judul dan isi About, biografi, info profesional |
| Statistik About | Angka seperti jumlah project dan IPK |
| Skills, Kategori Skill | Nama, ikon, kategori, level |
| Projects, Kategori Project | Thumbnail, galeri, kategori, teknologi, link, tanggal, unggulan, status, urutan |
| Services, Experience, Education, Certifications | Section tampil di website setelah ada data aktif |
| Social Media, Contact Information | Tautan sosial, email, WhatsApp, alamat |

- **Urutan** kecil tampil lebih dulu. Sakelar **Aktif** menyembunyikan data tanpa menghapusnya.
- Project berstatus **Draft** tidak terlihat publik, termasuk di sitemap.
- Halaman detail project ada di `/projects/{slug}`.

## Mengunggah berkas

1. Menu **Media**: seret atau pilih beberapa berkas, isi alt text pada pratinjau, lalu **Unggah**. Di form konten, tombol pilih berkas membuka pustaka yang sama.
2. Format: JPG, PNG, WebP, GIF, ICO (maks. 5 MB) dan PDF (maks. 10 MB). Batas ada di `config/portfolio.php`. SVG ditolak karena bisa memuat skrip.
3. **Ganti berkas** di halaman edit media memperbarui semua tempat yang memakainya.
4. Media yang masih dipakai tidak bisa dihapus; dashboard menyebutkan lokasinya.

Versi WebP 400 dan 800 piksel dibuat otomatis.

## Pesan

Pesan dari form Contact masuk ke menu **Pesan** dengan status belum dibaca, dibaca, dibalas, atau diarsipkan. Membuka pesan otomatis menandainya dibaca. Pengunjung dibatasi 3 pesan per menit dan 20 per hari.

Email notifikasi dikirim ke alamat di **Pengaturan > Kontak & Chat** bila SMTP di `.env` sudah diisi. Kegagalan email tidak membuat pesan hilang.

## Pengaturan

- **Umum**: judul, deskripsi, logo, favicon
- **SEO & Analytics**: meta, gambar Open Graph, Google Analytics, izin indeks mesin pencari
- **Judul Section**, **Tampilan** (preloader, grup dan level skill, filter project, dll.)
- **Kontak & Chat**: email notifikasi dan Firebase
- **Footer**: copyright dan info footer

### Mengaktifkan chat

Buat project di Firebase Console, aktifkan Authentication (Google) dan Firestore, tambahkan domain website ke *Authorized domains*, lalu isi API key, auth domain, project ID, dan app ID di Pengaturan. Pasang juga Firestore Security Rules agar hanya pengguna yang login dapat menulis pesan.

## Akun

Menu profil di kanan atas untuk mengganti nama, email, dan password (perlu password saat ini). Lupa password: jalankan `php artisan admin:create` dengan email yang sama atau buat akun baru dari server.
