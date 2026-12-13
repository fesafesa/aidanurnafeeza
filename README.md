# RuangKita — Aplikasi E-Commerce Sederhana

Aplikasi toko online berbasis PHP Native, MySQLi, MySQL, dan Bootstrap 5.

## Kebutuhan

- PHP 8.0 atau lebih baru dengan ekstensi `mysqli` aktif
- MySQL atau MariaDB
- Apache (misalnya melalui XAMPP)
- Koneksi internet untuk memuat Bootstrap dari CDN dan gambar contoh

## Instalasi dengan XAMPP

1. Salin seluruh file aplikasi ke folder web, misalnya `C:\xampp\htdocs\aidapesalsp`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka phpMyAdmin di `http://localhost/phpmyadmin`.
4. Impor file `database.sql`. File ini membuat database `db_ecommerce`, tabel yang diperlukan, dan beberapa produk contoh.
5. Periksa pengaturan host, username, password, dan nama database di bagian atas `koneksi.php`. Nilai awalnya memakai konfigurasi XAMPP umum: `localhost`, `root`, password kosong, dan `db_ecommerce`.
6. Buka `http://localhost/aidapesalsp/` di browser.

## Halaman

- `index.php` — katalog dan pencarian produk
- `keranjang.php` — ubah jumlah, hapus item, dan lihat total
- `checkout.php` — isi data pembeli dan buat pesanan
- `nota.php?id=...` — lihat dan cetak bukti transaksi
- `admin.php` — tambah, edit, dan hapus produk serta lihat pesanan masuk

## Gambar produk

Kolom gambar menerima URL `http://` atau `https://`, atau nama file gambar yang berada di folder `uploads/`. Jika gambar dikosongkan, halaman menampilkan gambar placeholder.

## Catatan keamanan

Halaman admin belum memiliki autentikasi. Gunakan hanya di lingkungan lokal atau tambahkan login dan pembatasan akses sebelum aplikasi dipasang di server yang dapat diakses publik. Ganti kredensial database bawaan sesuai konfigurasi server Anda.
