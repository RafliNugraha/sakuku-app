# SakuKu - Aplikasi Manajemen Keuangan Pribadi

**SakuKu** adalah aplikasi berbasis web sederhana untuk mencatat keuangan sehari-hari. Dibuat sebagai Final Project Praktikum Pemrograman Web.

![Dashboard Preview](screenshot.png)

## Fitur Unggulan
* **CRUD Transaksi:** Catat pemasukan dan pengeluaran dengan mudah.
* **Dashboard Analitik:** Grafik Donat interaktif (Chart.js) untuk visualisasi pengeluaran.
* **Modern UI:** Desain responsif menggunakan **Tailwind CSS** dengan tema Glassmorphism.
* **Interactive:** Notifikasi aksi menggunakan **SweetAlert2**.
* **Smart Input:** Validasi form otomatis mencegah input angka minus dan tampilan input angka yang bersih.

## Teknologi
* **Backend:** PHP Native
* **Database:** MySQL
* **Frontend:** HTML5, Tailwind CSS (CDN)
* **Library:** Chart.js, SweetAlert2, FontAwesome, Google Fonts (Poppins)

## Cara Instalasi (Localhost)

1.  **Clone / Download** repository ini.
2.  Pindahkan folder ke dalam `htdocs` (jika menggunakan XAMPP).
3.  Aktifkan **Apache** dan **MySQL** di XAMPP Control Panel.
4.  Buka **phpMyAdmin**, buat database baru bernama `aplikasi_keuangan`.
5.  Import file `aplikasi_keuangan.sql` yang ada di folder ini.
6.  Buka browser dan akses: `http://localhost/sakuku`

## Troubleshooting (Kendala Umum)

**Q: Kenapa saat Edit/Tambah data, halaman loading terus dan tidak selesai?**
A: Itu biasanya terjadi karena **Database Locking** (Koneksi XAMPP macet/hang).
**Solusi:**
1.  Buka XAMPP Control Panel.
2.  Klik **STOP** pada MySQL.
3.  Tunggu sebentar, lalu klik **START** lagi.
4.  Refresh halaman browser.

**Q: Kenapa grafiknya tidak muncul?**
A: Pastikan komputer terkoneksi **Internet**, karena aplikasi menggunakan CDN untuk memuat library Chart.js dan Tailwind.

## Author
**Rafli Nugraha**