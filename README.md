# Rental Kay — Website Penyewaan Mobil

## Deskripsi

Rental Kay merupakan aplikasi berbasis web untuk mengelola layanan penyewaan mobil. Website ini dibuat sebagai proyek tugas akhir semester perkuliahan dengan PHP Native dan MySQL.

Aplikasi menyediakan dua jenis akses, yaitu pelanggan dan admin. Pelanggan dapat melihat daftar mobil dan melakukan pemesanan, sedangkan admin bertugas mengelola kendaraan, memantau pesanan, dan menangani pesan pelanggan.

## Fitur Utama

### Pelanggan

- Melihat katalog mobil beserta kategori dan harga sewa.
- Membuat akun dan login menggunakan username atau email.
- Mengajukan pemesanan berdasarkan tanggal penyewaan.
- Melihat riwayat dan status pemesanan.
- Mengirim pesan melalui halaman Contact.

### Admin

- Melihat ringkasan aktivitas melalui dashboard.
- Menambah, mengubah, dan menghapus data mobil.
- Mengunggah foto kendaraan.
- Melihat dan memperbarui status pemesanan.
- Mengelola pesan yang dikirim pelanggan.

### Antarmuka

- Landing page dan katalog kendaraan.
- Halaman login dan registrasi.
- Dashboard admin dan pelanggan.
- Desain responsif untuk desktop, tablet, dan ponsel.

## Teknologi

| Teknologi       | Kegunaan                    |
| --------------- | --------------------------- |
| PHP Native      | Backend dan pengolahan data |
| MySQL / MariaDB | Database                    |
| MySQLi          | Koneksi dan query database  |
| HTML5           | Struktur halaman            |
| CSS3            | Desain dan responsivitas    |
| JavaScript      | Interaksi antarmuka         |
| XAMPP           | Server lokal                |
| Git & GitHub    | Version control             |

## Struktur Folder

```text
rental_kay/
├── admin/              # Dashboard dan pengelolaan admin
├── assets/
│   ├── css/            # Stylesheet
│   ├── img/            # Gambar website dan kendaraan
│   └── js/             # JavaScript
├── auth/               # Login, registrasi, dan logout
├── config/             # Konfigurasi aplikasi dan database
├── database/           # SQL schema dan migrasi
├── forms/              # Formulir dan halaman kompatibilitas
├── includes/           # Header dan footer
├── uploads/
│   └── cars/           # Foto kendaraan yang diunggah
├── user/               # Dashboard dan pemesanan pelanggan
├── contact.php
├── index.php
├── setup_admin.php
└── README.md
```

## Database

Aplikasi menggunakan empat tabel utama:

| Tabel              | Fungsi                                  |
| ------------------ | --------------------------------------- |
| `users`            | Menyimpan akun admin dan pelanggan (dibedakan kolom `role`) |
| `cars`             | Menyimpan informasi kendaraan           |
| `bookings`         | Menyimpan data pemesanan                |
| `contact_messages` | Menyimpan pesan dari pelanggan          |
| `cars_legacy`      | Arsip data kendaraan dari struktur lama |
| `orders_legacy`    | Arsip data pemesanan dari struktur lama |

## Cara Menjalankan

1. Salin folder project ke `htdocs` XAMPP dengan nama `rental_kay`, karena path aplikasi memakai `/rental_kay/`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Impor `database/schema.sql` melalui phpMyAdmin. File ini membuat database `rental_mobil_kay`.
4. Sesuaikan koneksi database jika perlu. Nilai bawaannya `127.0.0.1`, user `root`, tanpa password, dan bisa diubah lewat environment variable `DB_HOST`, `DB_USER`, `DB_PASS`, dan `DB_NAME`.
5. Buka `http://localhost/rental_kay/setup_admin.php` untuk membuat akun admin pertama. Halaman ini hanya aktif selama belum ada akun admin.
6. Buka `http://localhost/rental_kay/` lalu masuk menggunakan akun yang sudah dibuat.

## Keamanan

Beberapa mekanisme yang diterapkan dalam aplikasi:

- Password menggunakan `password_hash()` dan `password_verify()`.
- Query database menggunakan prepared statements.
- Session ID diperbarui setelah login.
- Hak akses admin dan pelanggan diperiksa di sisi server.
- Formulir POST menggunakan CSRF token.
- Output dinamis menggunakan escaping.
- Upload gambar memiliki validasi tipe file dan ukuran.

## Batasan Sistem

- Belum terintegrasi dengan payment gateway.
- Belum tersedia notifikasi otomatis melalui email atau WhatsApp.
- Belum tersedia verifikasi identitas secara online.
- Pencegahan pemesanan bersamaan masih memerlukan pengamanan transaksi database tambahan untuk penggunaan produksi.

Aplikasi ditujukan untuk kebutuhan pembelajaran dan demonstrasi proyek. Penggunaan pada lingkungan produksi memerlukan pengujian integrasi dan penguatan keamanan lebih lanjut.

## Kredit

- falenkayyazqi
