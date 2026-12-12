# Aplikasi Web Buku Tamu / Form Kontak (PjBL 1 - A12.6302)

Aplikasi web dinamis sederhana berbasis **HTML, CSS, dan PHP** untuk mempraktikkan alur kerja *client-side* ke *server-side* menggunakan metode `POST` (tanpa database).

## Fitur Utama
- **Form Input (`index.php`)**: Form HTML dengan kolom Nama Lengkap, Alamat Email, dan Pesan menggunakan `method="post"` dan `action="proses.php"`.
- **Pemrosesan Server-Side (`proses.php`)**:
  - Memeriksa metode pengiriman (`$_SERVER['REQUEST_METHOD'] === 'POST'`).
  - Mengambil data input melalui variabel superglobal `$_POST`.
  - Validasi input sederhana (memastikan kolom tidak kosong dan format email valid).
  - Sanitasi output dengan `htmlspecialchars()` untuk mencegah celah keamanan XSS.
- **Tampilan (`style.css`)**: Desain bersih dan responsif untuk halaman formulir dan halaman respons.

## Struktur File
- `index.php` — Halaman utama berisi formulir buku tamu.
- `proses.php` — Skrip PHP untuk validasi, sanitasi, dan menampilkan respons.
- `style.css` — Styling tampilan antarmuka aplikasi.

## Cara Menjalankan di Lokal (XAMPP)
1. Pastikan layanan **Apache** di XAMPP sudah berjalan.
2. Letakkan folder proyek ini di dalam direktori `htdocs` (misalnya `C:\xampp\htdocs\bukutamupjbl`).
3. Buka browser dan akses `http://localhost/bukutamupjbl/` (atau sesuaikan port jika Apache menggunakan port selain `80`, misalnya `http://localhost:8080/bukutamupjbl/`).
