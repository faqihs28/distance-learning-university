<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\InstitutionProfile;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@utnusantara.ac.id'],
            [
                'name' => 'Rina Wijaya, M.Kom.',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'is_admin' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@utnusantara.ac.id'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'is_admin' => false,
            ]
        );

        InstitutionProfile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Universitas Terbuka Nusantara',
                'tagline' => 'Portal Pendidikan Jarak Jauh',
                'rector_name' => 'Prof. Dr. Hendrawan Kusuma, M.Pd.',
                'rector_title' => 'Rektor Universitas Terbuka Nusantara',
                'rector_quote' => 'Pendidikan tinggi adalah hak setiap warga negara, di mana pun ia tinggal dan bekerja. Melalui ekosistem pembelajaran jarak jauh berbasis riset dan teknologi adaptif, kami memastikan setiap mahasiswa memperoleh standar mutu akademik yang setara dengan kampus tatap muka terbaik.',
                'vision_title' => 'Visi Universitas',
                'vision_text' => 'Menjadi perguruan tinggi terbuka dan jarak jauh rujukan di Asia Tenggara dalam inovasi pembelajaran digital yang inklusif dan berdampak nyata.',
                'mission_items' => [
                    'Menyelenggarakan perkuliahan daring fleksibel dengan kurikulum berbasis industri.',
                    'Menyediakan layanan bantuan mahasiswa responsif di seluruh wilayah Nusantara.',
                    'Mengembangkan riset terapan dan pengabdian masyarakat berbasis teknologi terbuka.',
                ],
                'address' => 'Jl. Pendidikan Terbuka No. 88, Pondok Cabe, Tangerang Selatan 15418',
                'email' => 'halo@utnusantara.ac.id',
                'phone' => '(021) 5098-4400',
                'whatsapp' => '+62 811-9040-2026',
                'hours_weekday' => 'Senin – Jumat: 08.00 – 20.00 WIB',
                'hours_saturday' => 'Sabtu: 09.00 – 15.00 WIB',
                'accreditation' => 'Terakreditasi Unggul BAN-PT • SK No. 412/SK/BAN-PT/2025',
            ]
        );

        $categories = [
            ['name' => 'Pendaftaran & Admisi', 'slug' => 'admisi', 'description' => 'Panduan pendaftaran mahasiswa baru, alih kredit, dan persyaratan administrasi.', 'icon' => 'how_to_reg', 'sort_order' => 1],
            ['name' => 'LMS & Perkuliahan', 'slug' => 'lms', 'description' => 'Aktivasi akun, akses materi, tutorial webinar, dan bimbingan akademik daring.', 'icon' => 'laptop_chromebook', 'sort_order' => 2],
            ['name' => 'Ujian & Nilai', 'slug' => 'ujian', 'description' => 'Ketentuan UAS daring, proctoring, ujian susulan, dan pengambilan nilai.', 'icon' => 'assignment', 'sort_order' => 3],
            ['name' => 'Biaya & Beasiswa', 'slug' => 'biaya', 'description' => 'Pembayaran SPP, cicilan, beasiswa afirmasi, dan panduan tagihan.', 'icon' => 'payments', 'sort_order' => 4],
        ];

        $catIds = [];
        foreach ($categories as $data) {
            $cat = FaqCategory::updateOrCreate(['slug' => $data['slug']], $data);
            $catIds[$data['slug']] = $cat->id;
        }

        $faqs = [
            // LMS & Perkuliahan (8 published)
            ['lms', 'Bagaimana cara aktivasi akun LMS setelah pembayaran SPP diverifikasi?', 'Setelah pembayaran SPP terverifikasi oleh bank mitra, akun LMS akan aktif otomatis dalam waktu maksimal 1x24 jam. Masuk ke portal menggunakan Nomor Induk Mahasiswa (NIM) dan kata sandi sementara yang dikirim ke alamat surel terdaftar Anda. Segera perbarui kata sandi pada menu Pengaturan Keamanan.', 48, 2],
            ['lms', 'Bagaimana jika saya berhalangan hadir pada sesi tutorial webinar langsung?', 'Setiap sesi webinar direkam otomatis dan tersedia di halaman mata kuliah LMS paling lambat 2 jam setelah sesi berakhir. Anda tetap wajib mengisi forum diskusi mingguan agar kehadiran asinkron tercatat.', 21, 1],
            ['lms', 'Di mana saya dapat mengunduh modul dan buku ajar elektronik?', 'Buka menu Materi pada tiap mata kuliah di LMS atau akses E-Library melalui tautan di dasbor. Seluruh modul PDF dan video terkompresi dapat diunduh untuk dipelajari secara luring.', 17, 0],
            ['lms', 'Bagaimana cara mengikuti forum diskusi dan mengumpulkan tugas mingguan?', 'Pilih mata kuliah, buka tab Forum atau Tugas, lalu klik Kirim Jawaban. Pastikan berkas diunggah sebelum batas waktu yang tercantum; pengumpulan otomatis dicatat di rekap kehadiran.', 14, 0],
            ['lms', 'Apakah LMS dapat diakses melalui ponsel dengan kuota terbatas?', 'Ya. Aplikasi mobile LMS UTN mendukung mode hemat kuota, unduh materi offline, dan sinkronisasi otomatis saat kembali terhubung ke internet.', 12, 1],
            ['lms', 'Bagaimana prosedur reset kata sandi akun LMS yang terlupa?', 'Klik Lupa Kata Sandi pada halaman login, masukkan NIM dan surel terdaftar, lalu ikuti tautan verifikasi yang berlaku selama 30 menit. Bila surel tidak diterima, hubungi Pusat Panggilan (021) 5098-4400.', 19, 0],
            ['lms', 'Siapa yang dapat membantu bila dosen belum memunculkan nilai tugas?', 'Ajukan tiket konsultasi akademik melalui menu Bantuan di LMS atau hubungi Sentra Layanan Daerah setempat. Tim bimbingan akademik menindaklanjuti dalam 1x24 jam kerja.', 9, 0],
            ['lms', 'Bagaimana cara mengikuti bimbingan akademik daring dengan dosen pembimbing?', 'Jadwalkan sesi melalui menu Bimbingan di dasbor LMS, pilih slot waktu yang tersedia, lalu bergabung melalui tautan konferensi video yang dikirim otomatis.', 8, 0],

            // Pendaftaran & Admisi (6 published)
            ['admisi', 'Bagaimana prosedur pengajuan alih kredit dari perguruan tinggi sebelumnya?', 'Calon mahasiswa alih kredit wajib mengunggah pindaian transkrip nilai resmi, surat pindah/ijazah D3, dan deskripsi silabus mata kuliah melalui menu Alih Kredit di Portal Admisi paling lambat 14 hari kalender sebelum masa registrasi berakhir.', 33, 1],
            ['admisi', 'Apakah pendaftaran mahasiswa baru memerlukan ujian saringan masuk?', 'Program Sarjana (S1) jalur reguler tidak menerapkan tes masuk; calon mahasiswa cukup mengunggah ijazah SMA/sederajat yang telah dilegalisasi dan KTP yang masih berlaku melalui Portal Admisi.', 27, 0],
            ['admisi', 'Apa saja persyaratan dokumen untuk pendaftaran mahasiswa baru?', 'Siapkan ijazah terakhir yang dilegalisasi, KTP, kartu keluarga, pas foto latar biru, dan bukti pembayaran biaya pendaftaran. Seluruh berkas diunggah dalam format PDF atau JPG maksimal 2 MB per berkas.', 16, 0],
            ['admisi', 'Berapa lama proses verifikasi berkas pendaftaran?', 'Tim admisi memverifikasi berkas dalam waktu 2–3 hari kerja. Status verifikasi dapat dipantau secara langsung melalui dasbor Pendaftaran menggunakan nomor registrasi.', 11, 0],
            ['admisi', 'Apakah pendaftaran dapat dilakukan di Sentra Layanan Daerah?', 'Ya, calon mahasiswa dapat memperoleh bantuan pengisian formulir dan unggah dokumen di 39 Sentra Layanan Daerah tanpa biaya tambahan.', 7, 0],
            ['admisi', 'Kapan periode pendaftaran semester genap 2026/2027 dibuka?', 'Pendaftaran mahasiswa baru semester genap dibuka 5 Januari 2027 dan ditutup 24 Januari 2027. Kuota tiap program studi bersifat terbatas hingga terpenuhi.', 13, 0],

            // Ujian & Nilai (5 published)
            ['ujian', 'Apa saja perangkat yang dibutuhkan untuk Ujian Online Proctoring?', 'Siapkan laptop/PC dengan kamera web berfungsi, mikrofon, koneksi internet minimal 5 Mbps, dan aplikasi Safe Exam Browser versi terbaru. Kartu Tanda Mahasiswa (KTM) digital harus ditunjukkan saat verifikasi awal.', 25, 1],
            ['ujian', 'Bagaimana ketentuan pelaksanaan Ujian Akhir Semester (UAS) secara daring?', 'UAS daring menggunakan aplikasi Safe Exam Browser dengan pengawasan kamera aktif. Mahasiswa juga dapat memilih ujian tatap muka di 39 Sentra Layanan Daerah apabila terkendala jaringan internet.', 22, 0],
            ['ujian', 'Bagaimana cara mengajukan ujian susulan karena kendala teknis?', 'Ajukan permohonan melalui menu Ujian Susulan di LMS disertai bukti kendala (tangkapan layar atau surat keterangan) paling lambat 2x24 jam setelah jadwal ujian berlangsung.', 15, 0],
            ['ujian', 'Kapan nilai UAS dapat diakses mahasiswa?', 'Nilai UAS dirilis paling lambat 7 hari kerja setelah masa ujian berakhir dan dapat dilihat pada menu Kartu Hasil Studi (KHS) di dasbor LMS.', 10, 0],
            ['ujian', 'Bagaimana ketentuan nilai minimal untuk lulus suatu mata kuliah?', 'Mahasiswa dinyatakan lulus apabila memperoleh nilai akhir minimal C (2,00) dengan kehadiran asinkron dan tugas terpenuhi sesuai silabus mata kuliah.', 9, 0],

            // Biaya & Beasiswa (5 published)
            ['biaya', 'Apakah pembayaran biaya kuliah dapat dilakukan secara mencicil per semester?', 'Ya, mahasiswa paket SIPAS maupun Non-SIPAS dapat memilih skema cicilan dua tahap (50% saat registrasi awal dan 50% sebelum Ujian Tengah Semester) melalui Virtual Account bank mitra.', 20, 0],
            ['biaya', 'Bagaimana cara memperoleh beasiswa afirmasi daerah 3T?', 'Pendaftaran beasiswa dibuka melalui Portal Admisi pada menu Beasiswa dengan mengunggah surat keterangan domisili dan rekomendasi sekolah. Tersedia 500 kuota pembebasan biaya kuliah penuh.', 18, 0],
            ['biaya', 'Di mana saya dapat mencetak bukti pembayaran SPP?', 'Bukti pembayaran dan tagihan dapat diunduh kapan saja melalui menu Keuangan di dasbor LMS dalam format PDF yang telah ditandatangani secara elektronik.', 12, 0],
            ['biaya', 'Apakah biaya registrasi dapat dikembalikan jika membatalkan pendaftaran?', 'Pengembalian biaya registrasi dapat diajukan paling lambat 7 hari sebelum masa registrasi ditutup melalui formulir Pengajuan Refund di Portal Admisi, dengan potongan biaya administrasi sesuai ketentuan.', 6, 1],
            ['biaya', 'Bagaimana jadwal pencairan beasiswa afirmasi semester genap?', 'Pencairan beasiswa dilakukan bertahap mulai minggu ketiga semester berjalan langsung ke rekening mahasiswa yang telah terverifikasi di menu Keuangan.', 8, 0],

            // Draft examples (5 draft) - visible in admin with "Terbitkan" button
            ['biaya', 'Bagaimana ketentuan cicilan khusus untuk mahasiswa beasiswa parsial?', 'Mahasiswa penerima beasiswa parsial dapat mengajukan penyesuaian jadwal cicilan melalui permohonan tertulis ke Sentra Layanan Daerah.', 0, 0],
            ['ujian', 'Kebijakan ujian susulan bagi mahasiswa di zona waktu WIT', 'Mahasiswa di wilayah WIT dengan kendala jaringan dapat mengajukan sesi ujian susulan terkoordinasi melalui Sentra Layanan Daerah Jayapura.', 0, 0],
            ['admisi', 'Prosedur pengakuan ijazah luar negeri untuk jalur internasional', 'Ijazah luar negeri wajib dilengkapi legalisasi Kemenlu dan penyetaraan dari lembaga berwenang sebelum verifikasi admisi.', 0, 0],
            ['lms', 'Panduan integrasi akun LMS dengan email kampus @utnusantara.ac.id', 'Akun surel kampus dapat ditautkan pada menu Profil agar notifikasi perkuliahan terkirim ke satu alamat terpadu.', 0, 0],
            ['lms', 'Fitur baru unduh modul luring pada aplikasi mobile LMS v4.2', 'Versi terbaru aplikasi mobile memungkinkan penyimpanan modul PDF dan video terkompresi untuk dibaca tanpa koneksi internet.', 0, 0],
        ];

        $order = 1;
        foreach ($faqs as [$catSlug, $question, $answer, $yes, $no]) {
            Faq::updateOrCreate(
                ['slug' => Str::slug($question)],
                [
                    'faq_category_id' => $catIds[$catSlug],
                    'question' => $question,
                    'answer' => $answer,
                    'status' => $yes === 0 && $no === 0 ? 'draft' : 'published',
                    'sort_order' => $order++,
                    'helpful_yes' => $yes,
                    'helpful_no' => $no,
                ]
            );
        }

        $programs = [
            ['SI', 'Sistem Informasi', 'S1 Unggul', '144 SKS', 'Rekayasa perangkat lunak, manajemen basis data, dan analitik sistem perusahaan.'],
            ['MBD', 'Manajemen Bisnis Digital', 'S1 Unggul', '144 SKS', 'Strategi pemasaran digital, tata kelola keuangan, dan kewirausahaan modern.'],
            ['IKOM', 'Ilmu Komunikasi', 'S1 Baik Sekali', '146 SKS', 'Jurnalisme digital, hubungan masyarakat korporat, dan produksi media lintas platform.'],
            ['PBI', 'Pendidikan Bahasa Inggris', 'S1 Unggul', '144 SKS', 'Metodologi pengajaran daring, linguistik terapan, dan pengembangan materi ajar digital.'],
            ['TI', 'Teknik Informatika', 'S1 Unggul', '144 SKS', 'Algoritma, arsitektur sistem, keamanan siber, dan pengembangan aplikasi lintas platform.'],
            ['AK', 'Akuntansi', 'S1 Baik Sekali', '144 SKS', 'Akuntansi keuangan, audit, perpajakan digital, dan analisis laporan keuangan.'],
            ['MAN', 'Manajemen', 'S1 Baik Sekali', '144 SKS', 'Manajemen sumber daya manusia, operasional, dan strategi bisnis berkelanjutan.'],
            ['HUK', 'Ilmu Hukum', 'S1 Baik Sekali', '148 SKS', 'Hukum perdata, pidana, administrasi negara, dan hukum teknologi informasi.'],
            ['PSI', 'Psikologi', 'S1 Baik Sekali', '144 SKS', 'Psikologi pendidikan, konseling jarak jauh, dan psikometri berbasis data.'],
            ['PEND', 'Pendidikan Dasar', 'S1 Baik Sekali', '144 SKS', 'Desain pembelajaran jarak jauh, asesmen, dan pendampingan belajar mandiri.'],
            ['EKO', 'Ekonomi Pembangunan', 'S1 Baik', '144 SKS', 'Perencanaan pembangunan daerah, ekonomi digital, dan analisis kebijakan publik.'],
            ['KES', 'Kesehatan Masyarakat', 'S1 Unggul', '146 SKS', 'Epidemiologi, promosi kesehatan, dan manajemen program kesehatan komunitas.'],
            ['KEP', 'Keperawatan', 'S1 Baik Sekali', '150 SKS', 'Keperawatan komunitas, layanan telekesehatan, dan manajemen asuhan keperawatan.'],
            ['TE', 'Teknik Elektro', 'S1 Baik', '146 SKS', 'Sistem tenaga, elektronika tertanam, dan telekomunikasi digital.'],
            ['TS', 'Teknik Sipil', 'S1 Baik', '146 SKS', 'Struktur bangunan, manajemen konstruksi, dan infrastruktur berkelanjutan.'],
            ['PER', 'Perpustakaan dan Ilmu Informasi', 'S1 Baik', '144 SKS', 'Tata kelola perpustakaan digital, kurasi konten, dan literasi informasi.'],
            ['SOS', 'Ilmu Sosial dan Ilmu Politik', 'S1 Baik', '144 SKS', 'Sosiologi digital, governance, dan analisis kebijakan sosial kemasyarakatan.'],
            ['BIO', 'Biologi', 'S1 Baik', '144 SKS', 'Biologi molekuler, ekologi, dan konservasi sumber daya alam berbasis teknologi.'],
        ];

        foreach ($programs as $index => [$code, $name, $accreditation, $sks, $description]) {
            StudyProgram::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'slug' => Str::slug($name),
                    'degree' => 'S1',
                    'accreditation' => $accreditation,
                    'sks' => $sks,
                    'description' => $description,
                    'curriculum' => "Kurikulum {$name} dirancang fleksibel untuk mahasiswa penuh waktu maupun profesional bekerja dengan sistem SKS dan modul daring interaktif.\n\nSemester 1–2: Fondasi keilmuan dan literasi digital.\nSemester 3–4: Mata kuliah inti dan studi kasus industri.\nSemester 5–6: Pemilihan konsentrasi, praktikum virtual, dan bimbingan akademik.\nSemester 7–8: Magis/proyek akhir, seminar, dan ujian akhir program.",
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }

        $facilities = [
            ['LMS Terpadu 24/7', 'Materi video adaptif, forum diskusi, dan kuis otomatis ringan kuota.', 'devices'],
            ['Perpustakaan Digital', 'Akses gratis ke 120.000+ buku ajar elektronik dan jurnal internasional.', 'menu_book'],
            ['Studio Webinar & Lab Virtual', 'Simulasi praktikum berbasis cloud dan sesi tutorial tatap muka daring.', 'podcasts'],
            ['39 Sentra Layanan Daerah', 'Dukungan ujian tatap muka, legalisir, dan konsultasi langsung di kota Anda.', 'location_on'],
        ];

        foreach ($facilities as $index => [$title, $description, $icon]) {
            Facility::updateOrCreate(['title' => $title], [
                'description' => $description,
                'icon' => $icon,
                'sort_order' => $index + 1,
            ]);
        }

        $news = [
            [
                'title' => 'UTN Kukuhkan 3.450 Lulusan Periode II Tahun 2026 Secara Hibrida',
                'category' => 'Berita Utama',
                'excerpt' => 'Sebanyak 3.450 wisudawan dari 34 provinsi mengikuti prosesi kelulusan secara luring di Sentra Pusat dan daring serentak.',
                'body' => "Sebanyak 3.450 wisudawan dari 34 provinsi mengikuti prosesi kelulusan Periode II Tahun 2026 secara hibrida di Sentra Pusat Pondok Cabe dan serentak secara daring melalui platform konferensi resmi universitas.\n\nRektor Universitas Terbuka Nusantara, Prof. Dr. Hendrawan Kusuma, M.Pd., menyampaikan bahwa capaian ini menegaskan komitmen institusi memperluas akses pendidikan tinggi bermutu tanpa batas geografis. Wisudawan terdiri dari lulusan program Sarjana dan Diploma yang menyelesaikan studi melalui sistem pembelajaran jarak jauh fleksibel.\n\nUniversitas akan terus mengembangkan ekosistem LMS, perpustakaan digital, dan 39 Sentra Layanan Daerah untuk mendukung kesuksesan mahasiswa di seluruh Nusantara.",
                'image' => 'images/news_wisuda.jpg',
                'is_featured' => true,
                'published_at' => '2026-12-28 09:00:00',
            ],
            [
                'title' => 'Jadwal Registrasi Mata Kuliah Semester Genap 2026/2027 Dibuka 5 Januari',
                'category' => 'Pengumuman Akademik',
                'excerpt' => 'Mahasiswa aktif diharapkan melunasi tagihan SPP sebelum batas akhir 24 Januari 2027 melalui kanal pembayaran resmi.',
                'body' => "Registrasi mata kuliah Semester Genap 2026/2027 dibuka mulai 5 Januari 2027 pukul 08.00 WIB melalui dasbor LMS.\n\nMahasiswa aktif diharapkan melunasi tagihan SPP sebelum batas akhir 24 Januari 2027 melalui Virtual Account bank mitra. Pengaktifan akun dan akses materi perkuliahan berlangsung otomatis maksimal 1x24 jam setelah verifikasi pembayaran.\n\nBagi mahasiswa yang mengalami kendala, silakan menghubungi Pusat Bantuan di /pusat-bantuan atau Sentra Layanan Daerah terdekat.",
                'is_featured' => false,
                'published_at' => '2026-12-22 10:00:00',
            ],
            [
                'title' => 'Pendaftaran Beasiswa Afirmasi Daerah 3T & Tenaga Pendidik',
                'category' => 'Beasiswa',
                'excerpt' => 'Tersedia 500 kuota pembebasan biaya kuliah penuh bagi calon mahasiswa dari wilayah tertinggal, terdepan, dan terluar.',
                'body' => "Universitas Terbuka Nusantara membuka pendaftaran Beasiswa Afirmasi Daerah 3T & Tenaga Pendidik dengan total 500 kuota pembebasan biaya kuliah penuh.\n\nCalon penerima dapat mengajukan berkas melalui menu Beasiswa di Portal Admisi dengan melampirkan surat keterangan domisili, ijazah legalisasi, dan rekomendasi instansi. Seleksi dilakukan berdasarkan kriteria wilayah dan komitmen pengabdian.",
                'is_featured' => false,
                'published_at' => '2026-12-18 08:30:00',
            ],
            [
                'title' => 'Pembaruan Aplikasi Mobile LMS v4.2 untuk Akses Modul Luring',
                'category' => 'Pemeliharaan Sistem',
                'excerpt' => 'Fitur unduh materi PDF dan video terkompresi kini mendukung pembacaan tanpa koneksi internet.',
                'body' => "Pembaruan aplikasi mobile LMS v4.2 kini tersedia di toko aplikasi resmi. Fitur unduh materi PDF dan video terkompresi memungkinkan mahasiswa mempelajari modul tanpa koneksi internet dan menyinkronkan progres secara otomatis saat daring.\n\nPembaruan juga menghadirkan perbaikan performa notifikasi tugas dan peningkatan stabilitas pada perangkat dengan memori terbatas.",
                'is_featured' => false,
                'published_at' => '2026-12-15 14:00:00',
            ],
        ];

        foreach ($news as $data) {
            News::updateOrCreate(['slug' => Str::slug($data['title'])], $data);
        }
    }
}
