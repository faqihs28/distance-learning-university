AGENTS.md — Panduan Agen untuk Portal Universitas Jarak Jauh (Project 17)
Konteks Proyek
Pemilik: Muhammad Faqih Shidqi (NIM: C030325075, Absen 17).
Domain: Portal institusi Universitas Jarak Jauh dengan modul khusus Pusat Bantuan (FAQ Berkategori) menggunakan tabel `faq_categories` dan `faqs`.
Stack wajib: Laravel 13, Blade, Tailwind CSS, Alpine.js.
Database: MySQL di lokal; kompatibel dengan PostgreSQL (Supabase) untuk deployment.
Aturan Kerja Agen
Patuhi Batas Modul: Jangan menambahkan fitur di luar PRD tanpa konfirmasi. Prioritaskan fitur dasar portal dan CRUD `faq_categories` + `faqs`.
Kompatibilitas Lintas DB: Hindari SQL spesifik MySQL yang memecah PostgreSQL pada migration, query, dan seeder.
Keamanan & Akses: Lindungi seluruh rute `/admin/*` dengan autentikasi & otorisasi; validasi input via Form Request; jangan pernah menulis/menampilkan secret atau `.env`.
Responsivitas: Pastikan komponen Blade + Tailwind rapi pada 360 px (mobile) dan 1366 px (desktop), dengan navigasi mobile yang dapat diakses.
Konsistensi Desain: Ikuti aset/acuan pada `design/` dan `docs/prompt-desain.md`.
Kejelasan Kode: Tulis controller, service/query, dan komponen Blade yang modular serta mudah dijelaskan saat demo UAS.
Perintah Umum (Referensi)
Migrasi & seed: `php artisan migrate --seed`
Asset build: `npm run build` (atau `npm run dev` saat pengembangan)
Cek rute: `php artisan route:list`
