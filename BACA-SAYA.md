# Tampilan POS KSP untuk Laravel

Ini file tambahan untuk proyek Laravel, bukan proyek Laravel utuh.

## Cara pasang
1. Cadangkan proyek Anda.
2. Salin folder `config`, `public`, `resources`, dan `routes` ke root proyek.
3. Tambahkan di akhir `routes/web.php`:

       require __DIR__.'/posksp.php';

4. Jalankan `php artisan config:clear`, lalu `php artisan serve`.
5. Buka http://127.0.0.1:8000/posksp

## Yang masih perlu dikerjakan
- Data masih contoh (`config/posksp.php`), grafik ada di `public/posksp-assets/app.js`.
- Halaman belum memakai login. Tambahkan middleware `auth` di `routes/posksp.php` sebelum dipakai.
- Tambah, Ubah, Hapus, ganti password, dan unggah foto belum tersambung.
- Kolom telp, group, jabatan, tmt, username mengikuti nama kolom dugaan di tabel users.
