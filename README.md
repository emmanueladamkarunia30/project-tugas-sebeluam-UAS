# Company Profile PKBM Global Lentera Kasih (Laravel)

Tugas Project Sebelum UAS - Pengembangan Backend Company Profile berbasis Laravel (Rekayasa Web).

## Cara menjalankan (tempel di folder `www`)

1. Ekstrak folder ini ke `www` (Laragon: `C:\laragon\www\pkbm-glolenka`, XAMPP: `htdocs`).
   Folder `vendor` sudah disertakan, jadi tidak perlu `composer install`.
2. Nyalakan Apache + MySQL, lalu buat database kosong bernama `db_pkbm_glolenka`
   (phpMyAdmin > New > utf8mb4_unicode_ci).
3. Isi database, pilih salah satu:
   - Terminal di folder project: `php artisan migrate --seed`
   - atau phpMyAdmin > Import file `database/pkbm_glolenka.sql`
4. Buka website:
   - Laragon: `http://pkbm-glolenka.test` (Menu > Apache > Reload / restart Laragon)
   - atau jalankan `php artisan serve` lalu buka `http://127.0.0.1:8000`
   - XAMPP/WAMP: `http://localhost/pkbm-glolenka`
5. Login admin di `/login`:
   - Email: `admin@example.com`  | Password: `admin`  (Admin)
   - Email: `editor@example.com` | Password: `editor` (Editor, tidak bisa hapus data & kelola user)

Pengaturan database ada di file `.env` (default: user `root`, password kosong).

## Fitur

- Login & logout manual (Session Laravel, password di-hash bcrypt, halaman admin dilindungi Middleware `auth` + `RoleMiddleware`). Tanpa Breeze/UI/Jetstream/Fortify.
- CRUD: Profil Lembaga, Program, Artikel/Berita, Galeri, User.
- Upload gambar (Artikel, Program, Galeri, Profil) tersimpan di `public/uploads/...`.
- Report PDF data artikel (DomPDF): menu Artikel > Cetak PDF, atau tombol di Dashboard.
- Dashboard admin: ringkasan jumlah data dan menu pengelolaan.
- Validasi form Laravel di semua form.
- Pagination (Halaman 1/2, Sebelumnya, Lanjut) di Berita, serta tabel admin.

## Struktur penting

- `routes/web.php` : semua route
- `app/Http/Controllers/Admin/*` : controller admin
- `resources/views/page/*` : halaman publik, `resources/views/admin/*` : halaman admin
- `public/images/*` : logo dan foto kegiatan
- `database/migrations`, `database/seeders`, `database/pkbm_glolenka.sql`
