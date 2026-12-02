# Ticketing Website â€” The Nice Park Rumpin

Aplikasi web pemesanan tiket wisata **The Nice Park Rumpin** berbasis Laravel yang melayani pembelian tiket pengunjung umum secara online serta pengajuan paket kunjungan rombongan sekolah dengan mekanisme persetujuan admin sebelum pembayaran.

## Teknologi yang Digunakan

- **PHP** 8.3+ / 8.5
- **Laravel** 13 + **Laravel Breeze** (Autentikasi)
- **MySQL** (Laragon)
- **Blade Template Engine**
- **Bootstrap 5.3** & **Bootstrap Icons**
- **Midtrans Sandbox (Snap & Status API)**

---

## Cara Instalasi & Menjalankan Secara Lokal (Laragon)

1. **Pastikan Laragon (Apache/Nginx & MySQL) sudah berjalan** dan database `ticketing_nice_park_rumpin` tersedia di MySQL.
2. **Install dependency PHP:**
   ```bash
   composer install
   ```
3. **Salin dan sesuaikan file `.env`:**
   ```env
   APP_NAME="The Nice Park Rumpin"
   APP_URL=http://localhost:8000
   APP_LOCALE=id

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=ticketing_nice_park_rumpin
   DB_USERNAME=root
   DB_PASSWORD=

   MIDTRANS_SERVER_KEY=[REDACTED]
   MIDTRANS_CLIENT_KEY=
   MIDTRANS_IS_PRODUCTION=false
   MIDTRANS_IS_SANDBOX=true
   ```
4. **Generate key & link storage:**
   ```bash
   php artisan key:generate
   php artisan storage:link
   ```
5. **Jalankan migrasi dan seeder:**
   ```bash
   php artisan migrate --seed
   ```
6. **Jalankan server Laravel:**
   ```bash
   php artisan serve
   ```
   Atau akses langsung melalui virtual host Laragon (misalnya `http://ticketing_nice_park_rumpin.test`).

---

## Akun Demo untuk Pengujian

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@niceparkrumpin.test` | `password` |
| **Customer 1** | `customer@niceparkrumpin.test` | `password` |
| **Customer 2** | `budi@niceparkrumpin.test` | `password` |

---

## Konfigurasi Midtrans Sandbox

- Konfigurasi diambil dari `.env` melalui `config/services.php` (`services.midtrans`).
- `MIDTRANS_SERVER_KEY` disimpan hanya di `.env` (tidak di-commit ke Git dan tidak pernah diekspos ke frontend).
- Jika ingin menggunakan **Snap Popup** langsung di halaman pembayaran, isi `MIDTRANS_CLIENT_KEY` pada `.env` dengan Client Key Sandbox dari dashboard Midtrans Anda.
- Tanpa `MIDTRANS_CLIENT_KEY`, pelanggan tetap dapat membayar melalui tombol **Buka Halaman Pembayaran Midtrans** (`snap_redirect_url`) lalu menekan **Periksa Status Pembayaran** untuk memverifikasi status langsung ke server Midtrans Sandbox.
- Endpoint webhook Midtrans: `POST /midtrans/notification` (sudah dikecualikan dari CSRF dan memverifikasi `signature_key` SHA-512 serta nominal tagihan).

---

## Alur Bisnis Utama

### 1. Pemesanan Tiket Umum
1. Pelanggan memilih tiket di halaman `/tiket` dan membuka detail tiket.
2. Pelanggan memilih tanggal kunjungan dan jumlah tiket, lalu mengirim pesanan.
3. Server menghitung `unit_price` dan `total_amount` secara langsung dari database dan membuat pesanan berstatus `waiting_payment`.
4. Pelanggan melakukan pembayaran via Midtrans Sandbox.

### 2. Pengajuan Paket Kunjungan Sekolah
1. Pelanggan memilih paket sekolah di `/paket-sekolah` dan mengisi form data sekolah, penanggung jawab (PIC), tanggal kunjungan, dan jumlah peserta (validasi minimal peserta).
2. Pengajuan disimpan dengan status `pending_review`. **Pembayaran diblokir** selama status belum disetujui.
3. Admin meninjau pengajuan di `/admin/school-bookings`:
   - **Setujui**: status berubah menjadi `waiting_payment`, pembayaran dibuka untuk pelanggan.
   - **Tolak**: admin wajib mengisi alasan penolakan, status menjadi `rejected`.

### 3. Pembayaran & Verifikasi Server
1. `PaymentController@pay` membuat record `Payment` dengan `midtrans_order_id` unik dan meminta Snap token ke Midtrans menggunakan total tagihan dari database.
2. Status pembayaran hanya dianggap lunas setelah diverifikasi oleh webhook `POST /midtrans/notification` (validasi signature SHA-512) atau pengecekan langsung ke API status Midtrans (`POST /pesanan/{code}/cek-status`).
3. Sinkronisasi status menggunakan database transaction (`lockForUpdate`) sehingga bersifat idempoten terhadap notifikasi berulang.

### 4. E-Ticket
1. E-Ticket hanya diterbitkan otomatis oleh server ketika status pembayaran terverifikasi `settlement` atau `capture` (dengan `fraud_status` aman).
2. Pelanggan hanya dapat mengakses E-Ticket miliknya sendiri (`/pesanan/{code}/e-ticket`).
3. Halaman E-Ticket menampilkan kode tiket unik, detail kunjungan, QR Code referensi validasi, dan mendukung cetak langsung (`window.print()`).

---

## Pengujian Otomatis

Jalankan seluruh unit & feature test dengan:

```bash
php artisan test
```
<shellId: 5 completed with exit code 0>
