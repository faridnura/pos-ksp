# POS KSP

Aplikasi web penjualan, stok, dan pengadaan PT Kirana Semesta Pangan, dengan dua peran: **Admin** dan **Sales**.

## Fitur

**Sales**
- Dashboard target vs realisasi (mingguan dan bulanan)
- Request Order, Warehouse, Varian Produk, Customer (checkbox produk)
- Pembayaran, Target Sales, Retur Produk
- Laporan: Faktur, Piutang Customer, Penjualan, Rekap
- Profil dan pengaturan akun (foto, nama, email, kata sandi)

Setiap sales hanya melihat data miliknya sendiri.

**Admin**
- Verifikasi Sales (RO, pembayaran, retur)
- Target Sales, Input Supplier, Rekap Sales
- Fitur yang sudah ada sebelumnya

## Kebutuhan
- PHP ^8.3 dan Composer
- Laravel ^13.17
- Database: sqlite (lihat `.env`)

## Instalasi
```bash
composer install
cp .env.example .env      # lewati jika .env sudah ada
php artisan key:generate  # hanya untuk instalasi baru
php artisan migrate
php artisan serve
```
Buka `http://127.0.0.1:8000/login`.

## Data uji
Hanya untuk database uji, jangan di produksi.
```bash
php artisan db:seed --class=PortalSalesSeeder
```
| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin@demo.test | rahasia123 |
| Sales | sales1@demo.test | rahasia123 |
| Sales | sales2@demo.test | rahasia123 |

Hapus akun demo sebelum aplikasi dipakai sungguhan.

## Alur kerja
1. Sales membuat RO: warehouse, varian, customer, lalu baris pesanan.
2. Admin membuat faktur, lalu di Verifikasi Sales mengisi nomor faktur dan surat jalan.
3. Status dan surat jalan terlihat di sisi Sales.
4. Pembayaran dan retur berstatus Menunggu sampai admin menyetujui atau menolak.

## Struktur penting
| Lokasi | Isi |
|---|---|
| `routes/portal.php` | Rute modul Sales, verifikasi, rekap, profil |
| `app/Support/Portal.php` | Perhitungan sisa faktur dan capaian target |
| `resources/views/posksp/` | Tampilan |
| `database/migrations/`, `database/seeders/` | Struktur dan data awal |

## Tampilan (Tailwind)
CSS hasil build sudah tersedia. Build ulang hanya jika class diubah:
```bash
npm i -D tailwindcss @tailwindcss/cli
npx @tailwindcss/cli -i resources/css/portal.tw.css -o public/posksp-assets/portal.css --minify
```

## Keterbatasan
- Belum ada API JSON; integrasi lewat database bersama.
- Perubahan status terlihat setelah halaman dimuat ulang.
- Modul Sales masih perlu diuji sebelum dipakai di produksi.
