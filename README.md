# KADESTIM — PHP Native + MySQL

Platform digital edukasi dan informasi kesehatan berbasis web dengan integrasi komik digital pembelajaran berbasis skenario bagi anggota Saka Bakti Husada.

## Teknologi
- PHP Native 8.1+
- MySQL/MariaDB
- PDO, prepared statements, password_hash, session, CSRF token
- HTML dan CSS responsif

## Modul
Beranda, Edukasi, Event, Galeri, Komik Digital, Tentang, login admin, dashboard, pengelolaan konten, status Draft/Review/Published/Archived, dan hak akses bertingkat.

## Instalasi lokal (XAMPP)
1. Letakkan folder di `C:\xampp\htdocs\kadestim`.
2. Jalankan Apache dan MySQL.
3. Impor `database/schema.sql` melalui DBeaver atau klien MySQL.
4. Salin `config.example.php` menjadi `config.php`, lalu sesuaikan koneksi database.
5. Jalankan di terminal: `php bin/create-admin.php`.
6. Masukkan nama, email, dan kata sandi super admin (minimal 12 karakter).
7. Buka `http://localhost/kadestim`.

## Hosting
GitHub hanya menyimpan kode, bukan menjalankan PHP/MySQL. Gunakan hosting yang mendukung PHP dan MySQL/MariaDB. Upload project, buat database, impor schema, dan buat `config.php` langsung di server. Jangan commit `config.php`.

## Keamanan dan catatan
Gunakan HTTPS, aktifkan `session_secure` saat HTTPS sudah tersedia, gunakan kata sandi kuat, backup database, dan tinjau materi kesehatan sebelum diterbitkan. Versi fondasi ini belum mencakup unggah media, editor komik, maupun pengujian usability; fitur tersebut dikembangkan dan diuji pada tahap berikutnya.
