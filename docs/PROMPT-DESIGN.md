# Prompt Desain — Google Stitch (Project 17: Universitas Jarak Jauh)

## Prompt Utama (Versi 1)
Design a modern, trustworthy institutional web portal for an Open & Distance University (Universitas Jarak Jauh) in Indonesian.
Include the following core sections on the landing page:
- Top navigation bar with logo, links (Beranda, Profil, Program Studi, Berita, Pusat Bantuan, Login), and responsive mobile drawer.
- Hero section tailored for distance learning students (flexible study, LMS access, quick search bar to Help Center / FAQ).
- Rector's welcome message (Sambutan Pimpinan) with portrait placeholder.
- Vision & Mission cards.
- Study Programs grid (Program Studi) and Campus/Digital Facilities showcase (Fasilitas).
- Latest News & Announcements section (Berita & Pengumuman).
- Dedicated Help Center / Categorized FAQ section & subpage (`/pusat-bantuan`) featuring category filter tabs (`faq_categories`), live keyword search, expandable accordion items (`faqs`), and helpfulness feedback.
- Clean institutional footer with contact details and support hours.

Visual direction:
- Palette: deep navy primary (#0F2942), calm teal/sky accent (#0E7490), soft slate surface (#F8FAFC), crisp white cards, accessible dark text.
- Typography: clean sans-serif hierarchy with generous line height for long FAQ answers.
- Responsive layouts specifically verified for 360px mobile width and 1366px desktop width, plus an Admin Dashboard & CRUD table layout for managing `faq_categories` and `faqs`.

## Catatan Revisi (Isi Saat Iterasi di Stitch)
- **Revisi 1:** Mempertegas bar pencarian FAQ di hero/pusat bantuan dan merapikan jarak accordion di 360px.
- **Revisi 2:** Menambahkan badge jumlah artikel per kategori, status `draft`/`published` di mockup tabel admin, serta kontras tombol aksi.
