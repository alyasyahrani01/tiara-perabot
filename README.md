# TIARA PERABOT

Website e-commerce furniture dengan layanan pembelian katalog dan pengajuan furniture custom.
Dibuat dengan CodeIgniter 4, MySQL, dan Bootstrap 5 untuk tugas kuliah.

Demo online: (isi link setelah hosting selesai)

## Fitur
Register/login, katalog dengan filter dan pencarian, detail produk dan varian, keranjang,
checkout dengan pembayaran simulasi, lacak pesanan, pengajuan custom, testimoni dan ulasan, profil.

## Akun demo
- Email: demo@tiaraperabot.test
- Kata sandi: Password123

## Menjalankan di komputer sendiri
1. Pasang Laragon (PHP 8.2+), lalu jalankan `composer install`
2. Salin file `env` menjadi `.env`, atur `app.baseURL` dan koneksi database
3. Buat database `tiara_perabot`, lalu jalankan `php spark migrate` dan `php spark db:seed DatabaseSeeder`
   (atau import `database/tiara_perabot.sql`)
4. Jalankan `php spark serve`, lalu buka http://localhost:8080

Pembayaran di aplikasi ini hanya simulasi.