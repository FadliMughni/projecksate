# Sate Maranggi Pak Endang

Website pemesanan (Laravel 13 + SQLite). Pembeli memilih menu, menekan **Konfirmasi ke WhatsApp**, lalu WhatsApp penjual terbuka dengan daftar pesanan dan totalnya. Setiap pesanan juga tercatat di laporan admin.

## Yang perlu dipasang

- PHP 8.3 atau lebih baru, dengan ekstensi `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `curl`, dan `zip` aktif di `php.ini`
- [Composer](https://getcomposer.org/download/)

Cek dengan `php -v` dan `composer -V`.

## Menjalankan di Windows

1. Ekstrak folder ini.
2. Klik dua kali `setup.bat`. Di akhir, isi email dan kata sandi untuk akun admin.
3. Klik dua kali `jalankan.bat`. Website terbuka di http://localhost:8000.

Di Mac atau Linux:

```sh
composer run-script setup
php artisan admin:buat
php artisan serve
```

## Halaman admin

Buka http://localhost:8000/admin/login.

- **Laporan**: pilih periode, tandai pesanan **lunas** setelah uangnya diterima, unduh untuk Excel. Hanya pesanan lunas yang dihitung sebagai penjualan.
- **Menu**: ubah harga, ganti gambar, sembunyikan atau tambah menu.
- **Pengaturan**: ganti nomor WhatsApp penjual dan kata sandi.

Lupa kata sandi? Jalankan `php artisan admin:buat` dengan email yang sama untuk menggantinya.

## Memasang di Vercel + Neon

Data pesanan disimpan di database online (Neon), karena berkas di server Vercel tidak tersimpan permanen.

1. Di [neon.com](https://neon.com), salin *connection string* proyekmu (diawali `postgresql://`).
2. Di [vercel.com/new](https://vercel.com/new), impor repo ini.
3. Isi tiga *Environment Variables* sebelum menekan **Deploy**: `DATABASE_URL` (alamat dari Neon), `ADMIN_EMAIL`, dan `ADMIN_PASSWORD` (minimal 8 karakter).

Tabel, menu awal, dan akun admin dibuat otomatis. Lupa kata sandi? Ganti `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di Vercel dengan email lain, lalu *redeploy*.

## Memasang di hosting PHP biasa

- Arahkan *document root* domain ke folder `public`, jangan ke folder utama.
- Di `.env`: `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` sesuai alamat website (pakai https).
- Folder `storage`, `bootstrap/cache`, `database`, dan `public/uploads` harus bisa ditulis.
- Semua data ada di satu file: `database/database.sqlite`. Salin file ini secara rutin sebagai cadangan.

Alamat dan tautan peta ada di `config/warung.php`.
