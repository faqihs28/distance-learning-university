# PRD — Portal Institusi Universitas Jarak Jauh (Project 17)

## 1. Identitas Proyek
- **Nama Mahasiswa:** Muhammad Faqih Shidqi
- **NIM:** C030325075
- **No. Absen / Project:** 17
- **Mata Kuliah:** Praktik IMK / WEB (Semester III, Teknik Informatika)
- **Topik Institusi:** Universitas Jarak Jauh
- **Modul Khusus:** Pusat Bantuan — FAQ Berkategori (`faq_categories`, `faqs`)
- **Stack Wajib:** Laravel 13, Blade, Tailwind CSS, Alpine.js; MySQL (lokal), PostgreSQL (Supabase), deploy online (Vercel / target sesuai ketentuan deployment).

## 2. Tujuan & Ruang Lingkup
Membangun portal resmi Universitas Jarak Jauh yang informatif, responsif (360 px – 1366 px), dan memiliki Pusat Bantuan FAQ berkategori yang mudah dicari mahasiswa jarak jauh, lengkap dengan panel manajemen admin.

## 3. Fitur Publik
### 3.1 Fitur Dasar Portal Institusi
- **Hero Section:** Headline kampus jarak jauh, CTA ke Pusat Bantuan & Pendaftaran/Info Prodi.
- **Sambutan Pimpinan:** Sambutan Rektor/Ketua Universitas Jarak Jauh.
- **Visi & Misi:** Ringkasan visi, misi, dan keunggulan pembelajaran daring/hybrid.
- **Program Studi:** Daftar prodi jarak jauh (jenjang, mode belajar, ringkasan kurikulum).
- **Fasilitas:** LMS, perpustakaan digital, proctoring/ujian daring, layanan konseling akademik.
- **Berita & Pengumuman:** Daftar dan detail berita kampus serta pengumuman akademik (paginasi/filter sederhana).
- **Footer:** Kontak resmi, tautan cepat, jam layanan helpdesk, hak cipta.

### 3.2 Modul Khusus — Pusat Bantuan (FAQ Berkategori)
- Halaman `/pusat-bantuan` (dan akses cepat dari navbar/hero).
- Daftar kategori FAQ (`faq_categories`) dengan filter tab/dropdown (Alpine.js).
- Pencarian kata kunci pada pertanyaan & jawaban (`faqs`) + highlight/empty state yang jelas.
- Accordion interaktif (buka/tutup jawaban), tombol salin tautan pertanyaan, serta indikator jumlah artikel per kategori.
- Opsi umpan balik sederhana ("Apakah jawaban ini membantu? Ya/Tidak" — opsional ringan di sisi klien/endpoint).

## 4. Fitur Admin (Authenticated)
- Autentikasi admin (login/logout, proteksi middleware).
- Dashboard ringkasan: jumlah kategori, jumlah FAQ aktif/draft, berita & pengumuman.
- **CRUD `faq_categories`:** tambah, ubah, hapus, atur urutan (`sort_order`), status aktif.
- **CRUD `faqs`:** tambah, ubah, hapus, pilih kategori, kelola status (`draft`/`published`), urutan tampil, pencarian & filter di tabel admin.
- **CRUD Konten Dasar:** berita, pengumuman, program studi, fasilitas, serta pengaturan profil/sambutan & visi-misi.

## 5. Hak Akses (RBAC)
| Peran | Akses |
| :--- | :--- |
| **Publik / Guest** | Membaca halaman portal, berita, pengumuman, prodi, fasilitas, dan Pusat Bantuan FAQ yang berstatus `published`. |
| **Admin** | Mengelola seluruh data (`faq_categories`, `faqs`, berita, pengumuman, prodi, fasilitas, profil institusi). |

## 6. Model Data Utama
### 6.1 `faq_categories`
- `id` (PK)
- `name` (string, unique)
- `slug` (string, unique)
- `description` (text, nullable)
- `icon` (string, nullable)
- `sort_order` (integer, default 0)
- `is_active` (boolean, default true)
- `timestamps`

### 6.2 `faqs`
- `id` (PK)
- `faq_category_id` (FK -> `faq_categories.id`, cascade on delete)
- `question` (string)
- `slug` (string, unique)
- `answer` (longText/text)
- `status` (enum/string: `draft`, `published`)
- `sort_order` (integer, default 0)
- `view_count` (unsignedBigInteger, default 0)
- `timestamps`

### 6.3 Tabel Pendukung Portal (Ringkas)
- `announcements` / `posts` (berita & pengumuman)
- `study_programs` (program studi)
- `facilities` (fasilitas)
- `institution_profiles` (sambutan, visi, misi, kontak)

## 7. Kriteria Selesai (Definition of Done)
- Migrasi & seeder berjalan bersih di MySQL (lokal) dan kompatibel dengan PostgreSQL (Supabase).
- Semua fitur dasar portal + modul FAQ berkategori tampil di halaman publik dan berfungsi CRUD-nya di admin.
- Tata letak rapi tanpa overflow horizontal pada lebar **360 px** dan **1366 px**.
- Tidak ada `.env`, API key, atau kredensial yang di-commit ke Git.
- Dokumentasi (`docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md`, folder `design/`) dan bukti praktikum lengkap.
