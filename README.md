# KADESTIM — PHP Native + MySQL

Versi migrasi dari Laravel ke PHP Native. Modul publik: Beranda, Edukasi (teks/video melalui isi/tautan), Event, Galeri, Media Pembelajaran skenario, Tentang. Panel admin: autentikasi, dashboard, CRUD konten, status Draft/Review/Published/Archived, upload gambar, dan multi-role admin. Super Admin dapat membuat admin kategori.

## Menjalankan lokal (XAMPP)
1. Ekstrak folder ini ke `C:\xampp\htdocs\kadestim`.
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, buat database `kadestim`, lalu impor `database/schema.sql`.
4. Buka `http://localhost/kadestim/setup.php`, isi koneksi database. Setup akan membuat `config.local.php` yang tidak boleh diunggah ke GitHub.
5. Buka `http://localhost/kadestim/create-admin.php`, buat Super Admin pertama (password minimal 12 karakter).
6. Hapus `setup.php` dan `create-admin.php` setelah instalasi.
7. Masuk melalui `http://localhost/kadestim/index.php?page=login`.

## Hosting dan GitHub
GitHub digunakan sebagai repository kode, bukan server PHP/MySQL. GitHub Pages hanya untuk situs statis. Untuk website dinamis, deploy folder ini ke hosting yang mendukung PHP 8.0+ dan MySQL/MariaDB. Atur `config.local.php` langsung di server; jangan commit file tersebut. Uji upload, login, session, database, dan HTTPS di hosting sebelum dibagikan.

## Peran admin
- `super_admin`: semua kategori dan pembuatan admin.
- `admin`: semua kategori.
- `admin_event`, `admin_edukasi`, `admin_galeri`, `admin_pembelajaran`: kategori sesuai peran.

## Catatan keamanan
Gunakan HTTPS, password kuat, backup database, batasi ukuran file gambar, dan jangan unggah kredensial/data pribadi. Materi kesehatan harus ditinjau pihak kompeten sebelum diterbitkan.
