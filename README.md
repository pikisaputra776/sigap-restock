# SIGAP Restock

SIGAP Restock adalah aplikasi web untuk gudang cabang Al-Qur'an Qosbah Jakarta. Aplikasi membantu petugas gudang mengecek stok, mencatat kebutuhan restock, dan membuat laporan untuk kepala gudang. Kepala gudang meninjau laporan lalu mengajukan restock ke pusat melalui WhatsApp atau email, kemudian memperbarui status pengajuan secara manual berdasarkan konfirmasi pusat.

## Fitur yang sudah berjalan

- Login tertutup tanpa registrasi publik.
- Peran admin, kepala gudang, dan petugas gudang.
- Middleware pembatasan akses berdasarkan peran.
- Data barang 32 varian berdasarkan judul/edisi, ukuran A4/A5, dan warna merah, biru, hitam, hijau.
- Pencarian dan filter data barang berdasarkan ukuran serta warna.
- Satuan stok menggunakan pcs.

## Teknologi

- PHP dan Laravel
- Blade/Livewire
- Tailwind CSS
- MySQL/MariaDB
- Laravel Herd untuk pengembangan lokal

## Menjalankan proyek secara lokal

1. Clone repository ini.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan koneksi database lokal.
3. Jalankan `composer install`.
4. Jalankan `php artisan key:generate`.
5. Jalankan `php artisan migrate --seed`.
6. Jalankan `npm install` dan `npm run build`.
7. Buka aplikasi melalui Laravel Herd atau `php artisan serve`.

Jangan commit file `.env`, password, token, atau data stok internal ke repository.