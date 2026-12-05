# FutsalBook

FutsalBook adalah sistem informasi pemesanan lapangan futsal berbasis web untuk satu tempat futsal dengan tiga lapangan. Aplikasi menggunakan PHP Native, MySQL/MariaDB, dan Bootstrap 5.

## Teknologi

- PHP 8 Native
- MySQL/MariaDB
- Bootstrap 5
- Bootstrap Icons
- HTML5, CSS3, dan JavaScript
- XAMPP

## Persyaratan

- XAMPP dengan Apache dan MySQL
- PHP 8.0 atau lebih baru
- Browser modern

## Instalasi

1. Salin folder `futsalbook` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab Import, lalu impor `database/futsalbook_db.sql`.
5. Untuk koneksi khusus, buat `config/database.local.php` (file lokal ini diabaikan Git) dengan isi seperti berikut:
   ```php
   <?php
   return [
       'host' => '127.0.0.1',
       'dbname' => 'futsalbook_db',
       'username' => 'root',
       'password' => '',
   ];
   ```
6. Buka `http://localhost/futsalbook/`.

## Akun Demo

| Peran | Username/email | Password |
|---|---|---|
| Admin | `admin123` | `admin123` |
| Customer | `budi@futsalbook.test` | `customer123` |
| Customer | `siti@futsalbook.test` | `customer123` |
| Customer | `rizky@futsalbook.test` | `customer123` |

> Repository ini bersifat publik. Akun di atas hanya untuk database demo lokal; ganti kredensial dan konfigurasi database sebelum aplikasi digunakan pada server publik.

## Fitur

- Registrasi, login, logout, session, dan pembatasan hak akses
- Landing page dan daftar tiga lapangan aktif
- Pemesanan satu sesi 60 menit dengan konfirmasi otomatis
- Pencegahan double booking menggunakan transaction dan locking
- Riwayat pemesanan dan pembatalan sesuai aturan
- Jumlah slot harian otomatis berkurang sesuai pemesanan aktif
- Reset pemesanan hari ini atau arsip tanggal sebelumnya untuk membuka kembali slot; pemesanan tetap ada di Riwayat, sedangkan catatan pembayarannya dihapus dari Data Pembayaran
- Pemesanan yang dihapus satu per satu dari daftar aktif tersedia di menu Riwayat dan tetap menyimpan detail pembayaran
- Pembayaran tunai di lokasi atau QRIS template untuk simulasi; pembayaran tetap menunggu verifikasi manual admin
- Dashboard admin dan statistik
- CRUD lapangan, pelanggan, pemesanan, dan pembayaran
- Pelaporan berdasarkan rentang tanggal dan lapangan
- Proteksi CSRF, prepared statements, password hash, dan escaping output

## Struktur

```text
futsalbook/
├── admin/
├── auth/
├── config/
├── customer/
├── assets/
├── database/
├── includes/
├── index.php
└── README.md
```

## Operasional

- Jam operasional: 08.00–23.00
- Durasi: 60 menit per slot
- Harga: Reguler Rp100.000, Indoor Arena Rp150.000, Luxury Rp300.000 per jam
- Pembayaran: on-site payment atau QRIS template/demo untuk pengujian
- Gambar `assets/images/qris-template.png` hanya contoh untuk simulasi pemindaian, bukan QR pembayaran resmi tempat futsal. Jangan gunakan sebagai bukti pembayaran atau menganggap scan sebagai pembayaran berhasil.
- Sebelum menerima pembayaran sungguhan, ganti gambar template dengan QRIS resmi merchant setelah memverifikasi pemilik dan tujuan pembayarannya.
- Kapasitas: 45 sesi tersedia per hari untuk tiga lapangan

## Pengujian

Gunakan data demo untuk pengujian login. Untuk black-box testing, uji registrasi, duplikasi email, login salah/benar, CRUD lapangan dan pelanggan, slot terisi, pemesanan di luar jam operasional, pembatalan, pencatatan pembayaran, dan proteksi halaman admin.
