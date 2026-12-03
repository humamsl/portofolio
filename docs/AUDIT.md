# Audit dan pemetaan migrasi

## Project lama

- React 19 + Vite 7 + Tailwind 4, satu halaman (`src/App.jsx`), tanpa backend.
- Konten ditulis langsung di `src/data.js` dan JSX; aset di `public/assets`.
- Animasi: AOS, Aurora (ogl), Lanyard (three.js + rapier), BlurText (motion), ChromaGrid (gsap), Dock, PreLoader (nonaktif).
- Chat memakai Firebase (konfigurasi kosong), form memakai formsubmit.co.

## Masalah yang ditemukan dan penyelesaiannya

| Temuan | Penyelesaian |
| --- | --- |
| `React` dipakai sebelum di-import di `App.jsx` sehingga dev server crash | Entry baru `resources/js/app.js` dan `site/islands.jsx` |
| Konfigurasi Firebase kosong melempar `auth/invalid-api-key` dan menjatuhkan seluruh halaman | Chat hanya dipasang bila konfigurasinya lengkap. Bila belum, panel menampilkan "Chat is currently offline." |
| Tombol "Contact Me" pada ProfileCard hanya `console.log` | Mengarah ke section Contact |
| Form mengirim data ke layanan pihak ketiga | Disimpan di database, tampil di dashboard, email notifikasi opsional |
| Path `/portofolio/` ditulis langsung | URL dari Laravel |
| Script build memakai `cp` (gagal di Windows) | Diganti Vite + laravel-vite-plugin |

## Pemetaan file

| Lama | Baru |
| --- | --- |
| `index.html` | `resources/views/site/layouts/app.blade.php`, `site/partials/head.blade.php` |
| `src/App.jsx` | `resources/views/site/home.blade.php` dan `site/sections/*` |
| `src/components/Navbar.jsx`, `Footer.jsx` | `site/partials/navbar.blade.php`, `footer.blade.php`, `resources/js/site/navbar.js` |
| `src/components/*` lainnya | `resources/js/components/*` |
| `src/data.js` | Tabel database, diisi `database/seeders/PortfolioSeeder.php` |
| `src/firebase.js` | `resources/js/site/firebase.js` (konfigurasi dari Pengaturan) |
| `public/assets/*` | Diimpor ke `storage/app/public/media` lewat seeder; aslinya tetap ada |
| Seluruh project asli | `legacy/` (boleh dihapus setelah Anda yakin) |

## Perbedaan yang terlihat

Posisi dan ukuran elemen dibandingkan langsung dengan website lama pada lebar 375, 768, dan 1440 piksel dan sama, kecuali:

1. Filter kategori project (permintaan fitur) menambah satu baris di atas daftar project. Bisa dimatikan di **Pengaturan > Tampilan**.
2. Panel chat lebih pendek selama Firebase belum diisi, karena tombol login yang tidak berfungsi tidak ditampilkan.
3. Pada lebar 768 piksel area Contact sedikit melebihi lebar layar. Ini perilaku bawaan desain lama dan sengaja tidak diubah.

Section Services, Experience, Education, dan Certifications belum punya data di website lama. Section tersebut muncul otomatis setelah diisi lewat dashboard.

## Database

`users`, `media`, `profiles`, `profile_stats`, `social_links`, `skill_categories`, `skills`, `project_categories`, `projects`, `project_images`, `experiences`, `educations`, `certifications`, `services`, `contact_messages`, `website_settings`, `activity_logs`, ditambah tabel bawaan Laravel (`sessions`, `cache`, `jobs`).

Berkas dirujuk lewat foreign key ke `media` (restrict), sehingga gambar yang masih dipakai tidak bisa terhapus.
