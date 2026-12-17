# Masagi Service App

Masagi Service App adalah aplikasi layanan perbaikan perangkat digital berbasis web yang dikembangkan untuk mendukung proses kerja di Masagi Computer. Aplikasi ini digunakan untuk mengelola data customer, perangkat, layanan perbaikan, status pekerjaan teknisi, tracking customer, manajemen user internal, dan laporan layanan.

## Fitur Utama

* Login user internal berdasarkan role.
* Manajemen user oleh Super Admin.
* Pengelolaan data customer.
* Pengelolaan data perangkat customer.
* Pengelolaan layanan perbaikan perangkat digital.
* Penugasan teknisi pada layanan perbaikan.
* Update status dan progress layanan oleh teknisi.
* Tracking layanan oleh customer menggunakan kode resi dan nomor HP.
* Cetak tanda terima layanan.
* Laporan layanan perbaikan.
* Export laporan ke CSV.
* Cetak laporan melalui browser.
* Pembatasan akses berdasarkan role.
* Redirect aman ketika URL tidak valid atau diakses tanpa hak.

## Role User

Aplikasi memiliki empat role utama:

1. Super Admin
   Memiliki akses ke seluruh fitur, termasuk manajemen user.

2. Kepala Toko
   Memiliki akses ke dashboard, data customer, layanan perbaikan, dan laporan.

3. Service Advisor
   Memiliki akses ke dashboard, data customer, layanan perbaikan, dan laporan.

4. Teknisi
   Memiliki akses khusus untuk melihat dan memperbarui layanan yang ditugaskan kepadanya.

## Teknologi yang Digunakan

* Laravel
* Laravel Breeze
* Blade
* Tailwind CSS
* MySQL
* PHP
* Vite

## Instalasi Lokal

Clone atau ekstrak project ke folder web server lokal, misalnya Laragon:

```bash
C:\laragon\www\masagi-service-app
```

Masuk ke folder project:

```bash
cd C:\laragon\www\masagi-service-app
```

Install dependency PHP:

```bash
composer install
```

Install dependency JavaScript:

```bash
npm install
```

Copy file konfigurasi environment:

```bash
copy .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Atur database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=masagi_service_app
DB_USERNAME=root
DB_PASSWORD=
MASAGI_ADMIN_PASSWORD=isi-password-admin-lokal
```

Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

Build asset:

```bash
npm run build
```

Jalankan aplikasi:

```bash
php artisan serve
```

Akses aplikasi melalui:

```text
http://127.0.0.1:8000
```

## Akun Testing Lokal

Akun berikut digunakan untuk kebutuhan pengujian lokal:

```text
Super Admin
Email    : admin@masagi.test
Password : tidak dipublikasikan, gunakan catatan lokal
```

```text
Kepala Toko
Email    : kepala.toko@masagi.test
Password : tidak dipublikasikan, gunakan catatan lokal
```

```text
Service Advisor
Email    : service.advisor@masagi.test
Password : tidak dipublikasikan, gunakan catatan lokal
```

```text
Teknisi
Email    : hermawan@masagi.test
Password : tidak dipublikasikan, gunakan catatan lokal
```

Catatan: Password akun testing wajib diganti jika aplikasi digunakan pada lingkungan produksi.

## Konfigurasi Mode Demo atau Produksi

Untuk mode demo atau produksi, pastikan konfigurasi berikut pada file `.env`:

```env
APP_DEBUG=false
APP_ENV=production
```

Jika aplikasi dijalankan pada domain tertentu, sesuaikan:

```env
APP_URL=https://domain-anda.com
```

Setelah mengubah konfigurasi `.env`, jalankan:

```bash
php artisan config:clear
php artisan optimize:clear
php artisan view:clear
```

## Catatan Deploy

Sebelum aplikasi dipasang pada server hosting, pastikan server memenuhi kebutuhan berikut:

* PHP sesuai versi Laravel yang digunakan.
* Composer tersedia.
* MySQL tersedia.
* Extension PHP umum Laravel aktif, termasuk PDO, Mbstring, OpenSSL, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo, dan DOM/XML.
* Folder `storage` dan `bootstrap/cache` dapat ditulis oleh server.
* File `.env` sudah disesuaikan dengan konfigurasi server.
* `APP_DEBUG` diset ke `false`.
* Password akun default sudah diganti.

## Status Project

Project ini dikembangkan sebagai bagian dari Kerja Praktik dengan studi kasus Masagi Computer. Fokus utama aplikasi adalah mendukung proses layanan perbaikan perangkat digital mulai dari pencatatan customer, pencatatan perangkat, pembuatan layanan, update progress teknisi, tracking customer, hingga pembuatan laporan layanan.
