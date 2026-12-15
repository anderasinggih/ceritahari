# Cerita Hari Agent Rules

Ikuti seluruh aturan wajib di `GEMINI.md` pada root proyek ini tanpa pengecualian:
- Stack: Laravel 13, MySQL, Blade + Alpine.js + Tailwind CSS v4 (Vite).
- Prinsip: `karpathy-guidelines` dan `ponytail` (kesederhanaan, modular, tanpa over-engineering).
- Aturan ketat: **Zero Comments**, **Zero Inline Style**, **Zero Hardcode**, **Zero Fallback**, **Anti AI Slop UI**, dan **Anti Copywriting Lebay**.
- Seluruh nilai bisnis (paket, harga, kuota, promo, jenis acara, tema, musik, QRIS Statis, copy landing, dan pengaturan checkout) wajib dinamis dari MySQL dan dapat diubah penuh dari Admin Panel.
- Verifikasi sebelum commit: `php artisan test`, `npm run build`, dan `npm run check:rules`.
