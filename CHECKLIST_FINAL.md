# Checklist Final Masagi Service App

Checklist ini digunakan untuk memastikan aplikasi Masagi Service App sudah siap digunakan untuk kebutuhan demo Kerja Praktik dan siap apabila suatu saat akan dilanjutkan ke tahap deploy.

## 1. Konfigurasi Environment

- [ ] File `.env` sudah tersedia.
- [ ] `APP_KEY` sudah terisi.
- [ ] `APP_DEBUG=false` untuk mode demo atau deploy.
- [ ] `APP_URL` sudah sesuai dengan alamat aplikasi.
- [ ] Konfigurasi database sudah sesuai.
- [ ] File `.env` tidak dibagikan ke publik jika berisi data server asli.

## 2. Database

- [ ] Database `masagi_service_app` sudah dibuat.
- [ ] Migrasi berhasil dijalankan.
- [ ] Seeder berhasil dijalankan.
- [ ] Role user tersedia: Super Admin, Kepala Toko, Service Advisor, Teknisi.
- [ ] Akun testing tersedia untuk kebutuhan demo lokal.
- [ ] Password akun default diganti jika aplikasi digunakan pada lingkungan produksi.

## 3. Autentikasi dan Akun

- [ ] Login user internal berjalan.
- [ ] Logout berjalan.
- [ ] Register publik tidak tersedia.
- [ ] Forgot password tidak tersedia.
- [ ] Reset password email tidak tersedia.
- [ ] User internal dapat mengubah password melalui Profile.
- [ ] User tidak dapat menghapus akun sendiri.
- [ ] Manajemen user hanya dapat diakses Super Admin.

## 4. Hak Akses Role

### Super Admin

- [ ] Dapat membuka Dashboard.
- [ ] Dapat membuka Data Customer.
- [ ] Dapat membuka Layanan Perbaikan.
- [ ] Dapat membuka Laporan.
- [ ] Dapat membuka Manajemen User.

### Kepala Toko

- [ ] Dapat membuka Dashboard.
- [ ] Dapat membuka Data Customer.
- [ ] Dapat membuka Layanan Perbaikan.
- [ ] Dapat membuka Laporan.
- [ ] Tidak dapat membuka Manajemen User.
- [ ] Tidak dapat membuka halaman khusus Teknisi.

### Service Advisor

- [ ] Dapat membuka Dashboard.
- [ ] Dapat membuka Data Customer.
- [ ] Dapat membuka Layanan Perbaikan.
- [ ] Dapat membuka Laporan.
- [ ] Tidak dapat membuka Manajemen User.
- [ ] Tidak dapat membuka halaman khusus Teknisi.

### Teknisi

- [ ] Dapat membuka Layanan Saya.
- [ ] Dashboard otomatis diarahkan ke Layanan Saya.
- [ ] Tidak dapat membuka Data Customer umum.
- [ ] Tidak dapat membuka Layanan Perbaikan umum.
- [ ] Tidak dapat membuka Laporan.
- [ ] Tidak dapat membuka Manajemen User.

## 5. Fitur Customer Publik

- [ ] Halaman Tracking dapat dibuka tanpa login.
- [ ] Customer dapat mencari status menggunakan kode resi dan nomor HP.
- [ ] Tracking tidak menampilkan data internal yang tidak perlu.
- [ ] Tracking memiliki pembatasan percobaan input.
- [ ] Customer tidak dapat login/register.

## 6. Fitur Data Customer dan Perangkat

- [ ] Data customer dapat ditambah.
- [ ] Data customer dapat dilihat.
- [ ] Data customer dapat diubah.
- [ ] Data customer dapat dihapus jika diperlukan.
- [ ] Perangkat customer dapat ditambah.
- [ ] Perangkat customer dapat diubah.
- [ ] Perangkat customer dapat dihapus jika diperlukan.

## 7. Fitur Layanan Perbaikan

- [ ] Layanan perbaikan dapat dibuat.
- [ ] Kode resi terbentuk.
- [ ] Customer dan perangkat dapat dipilih.
- [ ] Teknisi dapat ditugaskan.
- [ ] Validasi teknisi hanya menerima user aktif dengan role Teknisi.
- [ ] Status layanan dapat diperbarui.
- [ ] Riwayat progress layanan tersimpan.
- [ ] Resi layanan dapat dicetak.
- [ ] Layanan selesai masuk ke perhitungan pendapatan.

## 8. Fitur Teknisi

- [ ] Teknisi hanya melihat layanan yang ditugaskan kepadanya.
- [ ] Teknisi dapat membuka detail layanan.
- [ ] Teknisi dapat memperbarui status atau progress layanan.
- [ ] Teknisi tidak dapat membuka layanan teknisi lain.
- [ ] Progress teknisi dapat muncul pada tracking customer jika ditandai visible.

## 9. Fitur Laporan

- [ ] Halaman laporan dapat dibuka oleh Super Admin, Kepala Toko, dan Service Advisor.
- [ ] Laporan dapat difilter berdasarkan tanggal.
- [ ] Laporan dapat difilter berdasarkan status.
- [ ] Laporan dapat difilter berdasarkan jenis layanan.
- [ ] Laporan dapat difilter berdasarkan lokasi layanan.
- [ ] Laporan dapat difilter berdasarkan teknisi.
- [ ] Ringkasan total layanan tampil.
- [ ] Ringkasan layanan selesai tampil.
- [ ] Ringkasan layanan berjalan tampil.
- [ ] Total pendapatan layanan selesai tampil.
- [ ] Laporan dapat dicetak atau disimpan sebagai PDF melalui browser.
- [ ] Laporan dapat diekspor ke CSV.

## 10. Tampilan dan Navigasi

- [ ] Navbar sesuai role.
- [ ] Teknisi hanya melihat menu Layanan Saya.
- [ ] Super Admin melihat menu Manajemen User.
- [ ] Kepala Toko dan Service Advisor tidak melihat Manajemen User.
- [ ] Menu Laporan tampil untuk role yang berhak.
- [ ] Halaman Dashboard menampilkan ringkasan layanan.
- [ ] Shortcut Dashboard berfungsi.
- [ ] Halaman Tracking dapat diakses dari login/navbar.

## 11. Keamanan Dasar

- [ ] Route dilindungi middleware auth.
- [ ] Route dilindungi middleware active.
- [ ] Route dilindungi middleware role.
- [ ] Register publik dimatikan.
- [ ] Forgot password dimatikan.
- [ ] Delete profile dimatikan.
- [ ] URL tidak valid diarahkan kembali ke halaman aman.
- [ ] Akses role yang salah diarahkan kembali ke halaman aman.
- [ ] `APP_DEBUG=false` untuk demo/deploy.
- [ ] Password default diganti jika digunakan di produksi.

## 12. Asset dan Build

- [ ] `npm install` berhasil dijalankan.
- [ ] `npm run build` berhasil dijalankan.
- [ ] Folder `public/build` tersedia.
- [ ] File CSS dan JS tampil normal.
- [ ] Tampilan halaman tidak rusak setelah cache dibersihkan.

## 13. Perintah Pengecekan Akhir

Jalankan perintah berikut sebelum membuat ZIP final:

```bash
php artisan optimize:clear
php artisan route:clear
php artisan view:clear
php artisan config:clear
php artisan route:list