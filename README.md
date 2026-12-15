# Cerita Hari

Platform penyedia undangan online modular untuk pernikahan, ulang tahun, aqiqah/khitanan, dan acara umum. Dibangun dengan **Laravel 13**, **MySQL**, **Blade + Alpine.js + Tailwind CSS v4 (Vite)**, dan pembayaran **QRIS Dinamis** (EMVCo TLV + CRC16) dengan validasi manual oleh Admin.

## Fitur Utama
- **100% Konfigurasi Dinamis dari Admin Panel**: harga paket, masa aktif, kuota tamu/foto, fitur per paket, kode promo (persen/nominal, batas kuota, periode, filter paket), jenis acara, tema, musik latar, payload QRIS Statis, dan seluruh copy landing page tersimpan di MySQL.
- **Modular Invitation Builder**: setiap undangan tersusun dari blok modular (`cover`, `hosts`, `quote`, `events`, `story`, `gallery`, `gifts`, `rsvp`, `closing`) yang dapat dinyalakan/dimatikan dan diatur urutannya.
- **Guest Studio**: manajemen tamu, tautan personal `?to=Nama+Tamu`, generator pesan WhatsApp dari template dinamis, rekap RSVP, moderasi buku ucapan, dan check-in kode tamu.
- **QRIS Dinamis + Validasi Manual Admin**: unggah gambar QRIS Statis (dibaca langsung di browser memakai `jsqr`) atau tempel payload EMVCo; sistem menghasilkan QRIS Dinamis dengan nominal terkunci + kode unik opsional; admin memverifikasi bukti transfer secara atomik (`lockForUpdate`).

## Instalasi Lokal
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm run build
php artisan serve
```

## Verifikasi Kualitas
```bash
php artisan test
npm run build
npm run check:rules
```
