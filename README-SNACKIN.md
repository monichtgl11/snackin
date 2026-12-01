# Snackin — marketplace cemilan (Laravel 12)

Aplikasi marketplace cemilan multi-vendor: banyak toko, satu keranjang, satu pembayaran.

## Langkah (XAMPP, PHP >= 8.2, Composer)
1. Start Apache + MySQL di XAMPP, buat database kosong `snackin` (phpMyAdmin).
2. Siapkan project Laravel 12 lalu masuk ke folder project tersebut.
3. Salin overlay aplikasi ini ke project tersebut (timpa file yang sama, mis. `bootstrap/app.php`).
4. `composer require midtrans/midtrans-php`
5. Salin isi `.env.snackin.example` ke `.env` (isi key Midtrans Sandbox dari dashboard Midtrans).
6. `php artisan key:generate` (jika belum) → `php artisan migrate --seed` → `php artisan storage:link`
7. Jika database sudah ada, jalankan `php artisan migrate --force` untuk menambah tabel sengketa, pengaturan, notifikasi, chat, ulasan marketplace, dan kolom foto ulasan produk.
8. Isi kunci Midtrans Sandbox asli di `.env` (`MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`). Aplikasi tidak memakai mode simulasi/demo.
9. `php artisan serve` → http://localhost:8000

## Akun seeder (password: `password`)
Hanya akun admin awal: `admin@snackin.test`. Tidak ada akun customer/seller, toko, atau produk demo.
Akun customer mendaftar sendiri lewat halaman registrasi (verifikasi email), sedangkan seller mendaftar lalu menunggu persetujuan admin.

## Fitur utama
- Katalog cemilan dengan kategori **Cemilan**, flash sale, voucher, dan banner dari database.
- Checkout multi-toko: satu pembayaran, pesanan otomatis dipisah per toko.
- Pembayaran Midtrans Sandbox: VA/bank transfer, QRIS, e-wallet, kartu. COD langsung aktif tanpa verifikasi admin.
- Katalog bisa dicari/filter dan diurutkan (terbaru, harga, rating).
- Admin: kelola pengguna, kategori, promosi, verifikasi toko, moderasi produk/ulasan, sengketa, dan rate komisi.
- Seller: kelola produk, pesanan miliknya saja (data isolation), lihat laporan omzet per rentang tanggal, dan balas chat.
- Pembeli: pesanan + resi, ulasan produk (bisa dibuat sejak pesanan dibayar) dengan pemilih bintang yang diklik dan foto opsional (galeri atau kamera langsung), ulasan marketplace dengan bintang klik yang sama, chat toko/bantuan, notifikasi in-app, dan pengajuan sengketa.
- Komisi dibayarkan otomatis saat pesanan dibayar; rate disimpan di tabel `settings` dan bisa diubah admin (tidak mengubah riwayat komisi lama).
- Sengketa: admin bisa memutuskan refund (pesanan dibatalkan, stok/terjual dikembalikan, komisi dinolkan), lanjutkan, atau tolak.
- Halaman 404 khusus dengan tampilan Snackin.

## Webhook Midtrans
Set Payment Notification URL di dashboard sandbox ke `https://<domain-publik>/midtrans/notification` (di lokal pakai ngrok/cloudflared).
Tanpa tunnel, pakai tombol "Cek status pembayaran" di halaman bayar (memanggil Status API Midtrans).
Refund yang diputuskan admin dicatat di aplikasi; untuk pembayaran gateway, lakukan refund juga dari dashboard Midtrans Sandbox.
