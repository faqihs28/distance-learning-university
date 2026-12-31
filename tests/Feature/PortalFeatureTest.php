<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_public_pages_render_with_seeded_content(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Kuliah Bermutu dari Mana Saja')
            ->assertSee('Program Studi Pilihan')
            ->assertSee('Pertanyaan yang Sering Diajukan (FAQ)');

        $this->get('/pusat-bantuan')->assertOk()
            ->assertSee('Ada yang Bisa Kami Bantu?')
            ->assertSee('Menampilkan 24 panduan utama');

        $this->get('/program-studi')->assertOk()->assertSee('Sistem Informasi');
        $this->get('/program-studi/sistem-informasi')->assertOk()->assertSee('Struktur Kurikulum');
        $this->get('/berita')->assertOk()->assertSee('Arsip Berita');
        $this->get('/berita/utn-kukuhkan-3450-lulusan-periode-ii-tahun-2026-secara-hibrida')->assertOk()->assertSee('3.450 wisudawan');
        $this->get('/lms')->assertOk()->assertSee('Akses Portal Pembelajaran LMS');
        $this->get('/profil')->assertOk()->assertSee('Sambutan Pimpinan');
    }

    public function test_help_center_filters_by_category_and_search_query(): void
    {
        $this->get('/pusat-bantuan?kategori=admisi')->assertOk()
            ->assertSee('Menampilkan 6 panduan utama');

        $this->get('/pusat-bantuan?q=proctoring')->assertOk()
            ->assertSee('Ujian Online Proctoring')
            ->assertDontSee('beasiswa afirmasi daerah 3T', false);
    }

    public function test_faq_feedback_endpoint_records_and_updates_votes(): void
    {
        $faq = Faq::where('status', 'published')->firstOrFail();
        $before = $faq->helpful_yes;

        $this->postJson(route('faq.feedback', $faq), ['vote' => 'yes'])
            ->assertOk()
            ->assertJson(['vote' => 'yes', 'helpful_yes' => $before + 1]);

        // Vote lagi dengan pilihan sama tidak menduplikasi hitungan
        $this->postJson(route('faq.feedback', $faq), ['vote' => 'yes'])
            ->assertOk()
            ->assertJson(['helpful_yes' => $before + 1]);

        // Mengubah pilihan ke "no" memindahkan hitungan
        $this->postJson(route('faq.feedback', $faq), ['vote' => 'no'])
            ->assertOk()
            ->assertJson(['helpful_yes' => $before, 'helpful_no' => $faq->fresh()->helpful_no]);
    }

    public function test_admin_area_requires_admin_authentication(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));

        $student = User::where('is_admin', false)->firstOrFail();
        $this->actingAs($student)->get('/admin')->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => 'admin@utnusantara.ac.id',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get('/admin')->assertOk()->assertSee('Manajemen FAQ &amp; Kategori', false);
    }

    public function test_admin_can_perform_full_faq_and_category_crud(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $category = FaqCategory::firstOrFail();

        $this->actingAs($admin)->post(route('admin.faqs.store'), [
            'faq_category_id' => $category->id,
            'question' => 'Bagaimana cara mencetak KTM digital?',
            'answer' => 'Unduh KTM melalui menu Profil di dasbor LMS.',
            'status' => 'draft',
        ])->assertRedirect();

        $faq = Faq::where('question', 'Bagaimana cara mencetak KTM digital?')->firstOrFail();
        $this->assertSame('draft', $faq->status);

        $this->patch(route('admin.faqs.publish', $faq))->assertRedirect();
        $this->assertSame('published', $faq->fresh()->status);
        $this->get('/pusat-bantuan?q=KTM')->assertOk()->assertSee('Bagaimana cara mencetak KTM digital?');

        $this->put(route('admin.faqs.update', $faq), [
            'faq_category_id' => $category->id,
            'question' => 'Bagaimana cara mencetak KTM digital (updated)?',
            'answer' => 'Unduh KTM melalui menu Profil di LMS, lalu cetak sendiri.',
            'status' => 'published',
        ])->assertRedirect();
        $this->assertSame('Bagaimana cara mencetak KTM digital (updated)?', $faq->fresh()->question);

        $this->delete(route('admin.faqs.destroy', $faq))->assertRedirect();
        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);

        $this->post(route('admin.categories.store'), [
            'name' => 'Layanan Mahasiswa',
            'description' => 'Panduan layanan pendukung',
        ])->assertRedirect();
        $newCategory = FaqCategory::where('name', 'Layanan Mahasiswa')->firstOrFail();

        $this->put(route('admin.categories.update', $newCategory), [
            'name' => 'Layanan Kemahasiswaan',
            'slug' => 'layanan-kemahasiswaan',
        ])->assertRedirect();
        $this->assertSame('Layanan Kemahasiswaan', $newCategory->fresh()->name);

        $this->delete(route('admin.categories.destroy', $newCategory))->assertRedirect();
        $this->assertDatabaseMissing('faq_categories', ['id' => $newCategory->id]);
    }

    public function test_admin_can_manage_news_feedback_and_profile(): void
    {
        $admin = User::where('is_admin', true)->firstOrFail();
        $this->actingAs($admin);

        $this->post(route('admin.news.store'), [
            'title' => 'Jadwal Wisuda Periode I 2027',
            'category' => 'Pengumuman Akademik',
            'excerpt' => 'Wisuda perdana tahun 2027 akan diselenggarakan secara hibrida.',
            'body' => 'Detail pelaksanaan wisuda akan diumumkan melalui portal resmi.',
            'is_published' => '1',
        ])->assertRedirect();
        $news = News::where('title', 'Jadwal Wisuda Periode I 2027')->firstOrFail();
        $this->get(route('news.show', $news))->assertOk()->assertSee('Jadwal Wisuda Periode I 2027');

        $this->put(route('admin.news.update', $news), [
            'title' => 'Jadwal Wisuda Periode I 2027 (Diperbarui)',
            'category' => 'Pengumuman Akademik',
            'excerpt' => 'Wisuda perdana tahun 2027 akan diselenggarakan secara hibrida.',
            'body' => 'Detail pelaksanaan wisuda akan diumumkan melalui portal resmi.',
        ])->assertRedirect();
        $news->refresh();

        $faq = Faq::where('status', 'published')->firstOrFail();
        $this->post(route('admin.feedback.store'), [
            'faq_id' => $faq->id,
            'vote' => 'no',
        ])->assertRedirect(route('admin.feedback'));
        $this->get(route('admin.feedback'))->assertOk()->assertSee('Umpan Balik Artikel');

        $this->get(route('admin.profile'))->assertOk()->assertSee('Profil Institusi');
        $this->put(route('admin.profile.update'), [
            'name' => 'Universitas Terbuka Nusantara',
            'tagline' => 'Portal Pendidikan Jarak Jauh',
            'rector_name' => 'Prof. Dr. Hendrawan Kusuma, M.Pd.',
            'rector_title' => 'Rektor Universitas Terbuka Nusantara',
            'rector_quote' => 'Pendidikan tinggi adalah hak setiap warga negara.',
            'vision_title' => 'Visi Universitas',
            'vision_text' => 'Menjadi perguruan tinggi terbuka rujukan.',
            'mission_items' => ['Misi satu', 'Misi dua'],
            'address' => 'Jl. Pendidikan Terbuka No. 88',
            'email' => 'halo@utnusantara.ac.id',
            'phone' => '(021) 5098-4400',
            'whatsapp' => '+62 811-9040-2026',
            'hours_weekday' => 'Senin – Jumat: 08.00 – 20.00 WIB',
            'hours_saturday' => 'Sabtu: 09.00 – 15.00 WIB',
            'accreditation' => 'Terakreditasi Unggul BAN-PT',
        ])->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Pendidikan tinggi adalah hak setiap warga negara.', false);

        $this->delete(route('admin.news.destroy', $news))->assertRedirect();
        $this->assertDatabaseMissing('news', ['id' => $news->id]);
    }
}
