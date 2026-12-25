# Laporan Pengujian Awal KADESTIM PHP Native

Tanggal pemeriksaan: 18 Desember 2026

## Hasil yang sudah dijalankan
- Pemeriksaan sintaks PHP (`php -l`) pada 5 file PHP: LULUS.
- Pemeriksaan struktur arsip: file inti, CSS, JavaScript, skema SQL, logo, dan aturan folder upload tersedia.
- Perbaikan kecil: helper `can_type()` diselaraskan dengan pemeriksaan peran yang benar agar perbandingan tipe konten tidak salah akibat prioritas operator.

## Belum dapat dinyatakan lulus
Lingkungan pemeriksaan ini tidak memiliki driver PDO MySQL (`PDO::getAvailableDrivers()` kosong). Karena itu, koneksi database, impor skema, login, CRUD, unggah gambar, dan alur publikasi belum dapat diuji secara langsung. Pengujian tersebut wajib dilakukan pada XAMPP atau hosting PHP + MySQL.

## Checklist uji lokal yang harus diselesaikan
1. Jalankan Apache dan MySQL di XAMPP.
2. Buat database/import `database/schema.sql` melalui phpMyAdmin.
3. Buka `setup.php`, isi koneksi database, lalu simpan konfigurasi.
4. Buka `create-admin.php`, buat akun Super Admin dengan kata sandi kuat.
5. Hapus `setup.php` dan `create-admin.php` dari server setelah akun utama dibuat.
6. Login, tambah/edit/hapus konten pada setiap kategori, dan periksa status Draft/Review/Published/Archived.
7. Uji unggah gambar, tampilan di halaman publik, serta komik skenario.
8. Uji akun admin per kategori dan pastikan tidak dapat mengelola kategori di luar hak aksesnya.
9. Uji tampilan pada ponsel dan desktop.

## Catatan publikasi
GitHub dapat digunakan gratis sebagai repository kode. GitHub Pages tidak menjalankan PHP atau MySQL. Untuk website dinamis, kode perlu ditempatkan pada layanan hosting yang mendukung PHP dan MySQL/MariaDB. Jangan unggah `config.local.php`, kata sandi, atau data pengguna ke repository.
