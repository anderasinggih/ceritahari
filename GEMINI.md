# Cerita Hari Project Rules

## Identitas Proyek
- Nama Aplikasi: **Cerita Hari** (platform penyedia undangan online modular untuk pernikahan dan berbagai acara lain seperti ulang tahun, aqiqah, khitanan, dan acara umum).
- Bahasa utama aplikasi: **Bahasa Indonesia** (istilah teknis antarmuka umum dalam bahasa Inggris diperbolehkan bila natural; **URL routing memakai bahasa Inggris**, misal `/dashboard`, `/invitations`, `/orders`, `/admin`, `/admin/packages`, `/admin/promos`, `/admin/payments`, `/admin/settings`).
- Repository remote: `https://github.com/anderasinggih/ceritahari.git`.

## Prinsip Engineering Wajib
- Patuhi skill **Andrej Karpathy (`karpathy-guidelines`)**: pikirkan tradeoff sebelum coding, kesederhanaan utama, perubahan bedah/terukur hanya pada bagian terkait, dan verifikasi berbasis hasil nyata.
- Patuhi skill **Ponytail (`ponytail`)**: solusi terkecil yang menyelesaikan kebutuhan secara utuh tanpa over-engineering atau abstraksi spekulatif.
- Gunakan **Laravel 13**, **MySQL**, **Blade + Alpine.js + Tailwind CSS v4 (Vite)** dalam arsitektur modular satu repository.
- Seluruh struktur data memakai **ERD relasional yang rapi** dengan foreign key, unique constraint, dan index yang tepat.

## Aturan Ketat Penulisan Kode
1. **Zero Comments**: Dilarang keras menulis komentar apa pun di dalam kode (`//`, `/* */`, `{{-- --}}`, `<!-- -->`, `#` di file kode/Blade/JS/CSS/PHP). Kode harus cukup jelas, sederhana, dan manusiawi tanpa komentar.
2. **Zero Inline Style**: Dilarang menggunakan atribut `style="..."` atau `:style` pada Blade/HTML/JS. Semua styling, termasuk variasi tema undangan, wajib melalui class utility Tailwind atau token class di stylesheet eksternal.
3. **Zero Hardcode**: Dilarang menaruh data bisnis secara hardcoded (harga paket, kuota tamu/foto, durasi aktif, kode promo, jenis acara, tema, daftar musik, payload QRIS Statis, rekening, aturan checkout, nama brand, atau copy landing page). Seluruh konfigurasi dan katalog wajib tersimpan di MySQL dan dapat dikelola penuh oleh Admin.
4. **Zero Fallback**: Dilarang membuat silent fallback, nilai default diam-diam yang menutupi error atau pengaturan database kosong, maupun data dummy palsu di tampilan produksi. Validasi harus ketat dan gagal secara eksplisit dengan pesan yang jelas.
5. **Anti AI Slop UI**: Antarmuka mengikuti desain editorial bersih, hangat, dan modular (`anti-ai-ui-design` + `design-taste-frontend` + `apple-design`). Dilarang memakai efek neon ungu/cyan, gradient norak, glassmorphism berlebihan, angka dekoratif `01/02/03` palsu, font ramping/tertarik vertikal, atau badge warna-warni khas AI slop.
   - Brand & halaman publik menggunakan default **Light Mode latar putih bersih (`#FFFFFF`) dengan identitas Merah Pita (`#851B2B`) & aksen coklat espresso (`#25170F`)**, variasi pita satin modular, minim kontainer dobel, shadow berlapis berbobot, dan tipografi seragam **Poppins** untuk keseluruhan web; dashboard mendukung **Light Mode & Dark Mode**.
   - Patuhi skill **`human-copywriting`** di `.agents/skills/human-copywriting/SKILL.md` untuk seluruh teks antarmuka.
   - Seluruh styling dan komponen UI dibangun secara **modular** lewat token CSS di `resources/css/app.css` dan komponen Blade `resources/views/components/ui/*`.
   - Halaman undangan publik harus super ringan, responsif sempurna di mobile (`390px`), dan bebas ornamen norak.
6. **Anti Copywriting Lebay & Kaku**: Dilarang memakai frasa klise, bombastis, puitis palsu, maupun buzzword teknis khas AI (seperti "Platform Undangan Online Modular", "Modular Multi-Acara", "Satu sistem untuk...", "abadikan momen tak terlupakan", "mahakarya digital", "revolusioner", "solusi terbaik"). Gunakan bahasa Indonesia yang biasa, langsung ke inti, hangat, dan manusiawi.

## Aturan Domain & Pembayaran
- Format nomor telepon pengguna bila diisi wajib berformat Indonesia `08...` (`^08[0-9]{8,13}$`).
- Pembayaran menggunakan **QRIS Dinamis** yang dihasilkan langsung dari **Payload QRIS Statis** tersimpan di database (EMVCo TLV Tag `01=12`, Tag `54` nominal, dan CRC16-CCITT), tanpa ketergantungan payment gateway pihak ketiga.
- Validasi pembayaran dilakukan secara **manual oleh Admin** melalui antrean bukti transfer di dashboard admin dengan transaksi database atomik (`lockForUpdate`).
- Setiap perubahan konfigurasi bisnis, paket, promo, QRIS, dan validasi pembayaran wajib tercatat di `activity_logs`.

## Aturan Git Workflow
- Kerjakan fitur secara **bertahap** sesuai rencana per fase.
- Sebelum setiap commit, wajib verifikasi: `php artisan test`, `npm run build`, dan `npm run check:rules`.
- Setiap fase yang selesai dan terverifikasi wajib langsung di-`git commit` dan di-`git push` ke `origin main`.
