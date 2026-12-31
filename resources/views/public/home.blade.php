@extends('layouts.public')

@section('title', 'Beranda — Universitas Terbuka Nusantara')

@section('content')
<main id="beranda" class="flex-1">
  <!-- Hero Section -->
  <section class="bg-light-primary text-light-on-primary py-section-sm lg:py-section-lg">
    <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
      <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
        <div class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-accent text-on-accent w-fit">
          <span class="material-symbols-outlined text-body-sm" aria-hidden="true">verified</span>
          <span data-design-text-token="label-sm" class="font-label text-label-sm">Terakreditasi Unggul &amp; Pembelajaran Fleksibel 100% Daring</span>
        </div>

        <h1 data-design-text-token="display-lg" class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
          Kuliah Bermutu dari Mana Saja, Sesuai Ritme Hidup Anda
        </h1>

        <p data-design-text-token="body-lg" class="font-body text-body-md lg:text-body-lg text-light-primary-container max-w-prose text-pretty">
          Akses ruang kelas virtual LMS, modul interaktif, dan layanan bimbingan akademik 24/7 bagi mahasiswa di seluruh Indonesia dan luar negeri.
        </p>

        <!-- Prominent Quick Search Bar to Help Center / FAQ (Revisi 1) -->
        <div class="flex flex-col gap-gutter-xs max-w-2xl">
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-accent-container">Pencarian Cepat Pusat Bantuan &amp; FAQ</span>
          <form action="{{ route('help-center') }}" method="GET" id="hero-faq-search-form" data-component-id="searchbar-standard" data-component-type="searchbar" data-component-variant="standard" role="search" class="flex items-center gap-gutter-sm p-gutter-xs bg-light-surface-container-lowest border-2 border-accent rounded-md focus-within:border-accent-container">
            <span class="material-symbols-outlined text-accent pl-gutter-sm shrink-0" aria-hidden="true">search</span>
            <input id="hero-faq-input" name="q" type="search" aria-label="Cari pertanyaan di Pusat Bantuan" placeholder="Cari panduan aktivasi LMS, pendaftaran, atau jadwal ujian..." class="w-full min-w-0 border-0 bg-transparent text-body-md text-light-on-surface placeholder:text-light-outline focus:ring-0 py-gutter-sm">
            <button type="submit" aria-label="Cari FAQ" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md lg:px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent hover:bg-light-primary shrink-0 transition-colors duration-state-change">
              <span data-design-text-token="label-lg" class="font-label text-label-sm lg:text-label-lg">Cari FAQ</span>
            </button>
          </form>
        </div>

        <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
          <a href="{{ route('lms') }}" data-component-id="button-with-icon" data-component-type="button" data-component-variant="with-icon" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent hover:bg-light-surface-container-lowest hover:text-light-primary transition-colors duration-state-change">
            <span class="material-symbols-outlined text-body-lg" aria-hidden="true">laptop_chromebook</span>
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Akses Portal LMS</span>
          </a>
          <a href="{{ route('programs') }}" data-component-id="button-hero-outline" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded border border-light-primary-container text-light-on-primary hover:bg-light-surface-container-lowest hover:text-light-primary transition-colors duration-state-change">
            <span data-design-text-token="label-lg" class="font-label text-label-lg">Jelajahi Program Studi</span>
          </a>
        </div>
      </div>

      <div class="lg:col-span-5">
        <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
          <img src="{{ asset('images/hero_campus_digital.jpg') }}" alt="Mahasiswa Universitas Terbuka Nusantara belajar fleksibel melalui laptop di ruang belajar modern" class="w-full h-48 lg:h-80 object-cover">
          <div class="p-gutter-md bg-light-surface-container-lowest text-light-on-surface grid grid-cols-3 gap-gutter-sm border-t border-light-outline-variant">
            <div class="flex flex-col">
              <span data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-primary tabular-nums">42.800+</span>
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Mahasiswa Aktif</span>
            </div>
            <div class="flex flex-col">
              <span data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-primary tabular-nums">39</span>
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Sentra Layanan</span>
            </div>
            <div class="flex flex-col">
              <span data-design-text-token="headline-sm" class="font-headline text-headline-sm text-accent tabular-nums">24/7</span>
              <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Akses LMS &amp; E-Lib</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Sambutan Pimpinan & Visi Misi -->
  <section id="sambutan" class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
      <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md lg:p-gutter-xl flex flex-col md:flex-row gap-gutter-lg items-start">
        <img src="{{ asset('images/rector_portrait.jpg') }}" alt="{{ $profile?->rector_name }}" class="w-24 h-32 lg:w-44 lg:h-56 object-cover rounded-md shrink-0 border border-light-outline-variant">
        <div class="flex flex-col gap-gutter-sm">
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-accent uppercase">Sambutan Pimpinan</span>
          <h2 data-design-text-token="headline-md" class="font-headline text-headline-sm lg:text-headline-md text-light-on-surface text-balance">
            Membuka Akses Pendidikan Tinggi Tanpa Batas Geografis
          </h2>
          <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">&#34;{{ $profile?->rector_quote }}&#34;</p>
          <div class="pt-gutter-xs">
            <p data-design-text-token="title-md" class="font-title text-title-md text-light-primary">{{ $profile?->rector_name }}</p>
            <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">{{ $profile?->rector_title }}</p>
          </div>
        </div>
      </div>

      <div class="lg:col-span-5 flex flex-col gap-gutter-md">
        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
          <header class="flex items-center gap-gutter-sm">
            <span class="w-10 h-10 rounded bg-light-primary-container text-light-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
            </span>
            <div>
              <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-on-surface">{{ $profile?->vision_title ?? 'Visi Universitas' }}</h3>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Peta Jalan Akademik 2030</p>
            </div>
          </header>
          <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $profile?->vision_text }}</p>
        </article>

        <article data-component-id="card-elevated" data-component-type="card" data-component-variant="elevated" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-sm">
          <header class="flex items-center gap-gutter-sm">
            <span class="w-10 h-10 rounded bg-accent-container text-on-accent-container flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined" aria-hidden="true">flag</span>
            </span>
            <div>
              <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-on-surface">Misi Utama</h3>
              <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">Tiga Pilar Penyelenggaraan</p>
            </div>
          </header>
          <ul class="flex flex-col gap-gutter-xs text-body-md text-light-on-surface-variant list-disc pl-gutter-md">
            @foreach ($profile?->mission_items ?? [] as $mission)
              <li data-design-text-token="body-md">{{ $mission }}</li>
            @endforeach
          </ul>
        </article>
      </div>
    </div>
  </section>

  <!-- Program Studi Grid -->
  <section id="program-studi" class="py-section-sm lg:py-section-lg bg-light-surface-container-low border-y border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-xl">
      <div class="flex flex-wrap items-end justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs max-w-2xl">
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-accent uppercase">Akademik &amp; Kurikulum</span>
          <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Program Studi Pilihan</h2>
          <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">
            Kurikulum dirancang untuk mahasiswa penuh waktu maupun profesional bekerja dengan sistem SKS fleksibel.
          </p>
        </div>
        <a href="{{ route('programs') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-accent transition-colors duration-state-change">
          <span data-design-text-token="label-lg">Lihat Semua {{ $totalPrograms }} Program Studi</span>
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
        </a>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
        @foreach ($programs as $program)
          <article data-component-id="card-action" data-component-type="card" data-component-variant="action" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col justify-between gap-gutter-md h-full">
            <div class="flex flex-col gap-gutter-sm">
              <header class="flex items-center justify-between gap-gutter-xs">
                <span data-design-text-token="label-sm" class="font-label text-label-sm px-gutter-sm py-gutter-xs rounded-full bg-accent-container text-on-accent-container">{{ $program->accreditation }}</span>
                <span data-design-text-token="mono-sm" class="font-mono text-mono-sm text-light-outline tabular-nums">{{ $program->sks }}</span>
              </header>
              <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-on-surface">{{ $program->name }}</h3>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">{{ $program->description }}</p>
            </div>
            <footer class="pt-gutter-sm border-t border-light-outline-variant">
              <a href="{{ route('programs.show', $program) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-accent hover:text-light-primary">
                <span data-design-text-token="label-lg">Detail Kurikulum</span>
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">arrow_forward</span>
              </a>
            </footer>
          </article>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Fasilitas Digital & Kampus -->
  <section id="fasilitas" class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
      <div class="lg:col-span-5">
        <img src="{{ asset('images/facility_lms.jpg') }}" alt="Studio produksi pembelajaran digital dan perpustakaan elektronik Universitas Terbuka Nusantara" class="w-full h-48 lg:h-80 object-cover rounded-lg border border-light-outline-variant">
      </div>
      <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-gutter-xs">
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-accent uppercase">Ekosistem Belajar</span>
          <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Fasilitas Digital &amp; Sentra Layanan</h2>
          <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">
            Infrastruktur belajar dirancang agar mahasiswa tetap terhubung dengan dosen, pustaka ilmiah, dan layanan administrasi dari perangkat apa pun.
          </p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
          @foreach ($facilities as $facility)
            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-accent shrink-0" aria-hidden="true">{{ $facility->icon }}</span>
              <div>
                <h3 data-design-text-token="title-md" class="font-title text-title-md text-light-on-surface">{{ $facility->title }}</h3>
                <p data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant">{{ $facility->description }}</p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- Berita & Pengumuman -->
  <section id="berita" class="py-section-sm lg:py-section-lg bg-light-surface-container-low border-y border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-xl">
      <div class="flex flex-wrap items-end justify-between gap-gutter-md">
        <div>
          <span data-design-text-token="label-sm" class="font-label text-label-sm text-accent uppercase">Kabar Kampus</span>
          <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Berita &amp; Pengumuman Terbaru</h2>
        </div>
        <a href="{{ route('news') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-accent">
          <span data-design-text-token="label-lg">Arsip Pengumuman</span>
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
        </a>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch">
        @if ($featuredNews)
          <article class="lg:col-span-6 bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
            @if ($featuredNews->image)
              <img src="{{ asset($featuredNews->image) }}" alt="{{ $featuredNews->title }}" class="w-full h-40 lg:h-56 object-cover">
            @endif
            <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1 justify-between">
              <div class="flex flex-col gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <span data-design-text-token="label-sm" class="font-label text-label-sm px-gutter-sm py-gutter-xs rounded bg-light-primary-container text-light-primary">{{ $featuredNews->category }}</span>
                  <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-outline tabular-nums">{{ $featuredNews->published_at?->translatedFormat('d F Y') }}</span>
                </div>
                <h3 data-design-text-token="headline-md" class="font-headline text-headline-md text-light-on-surface">{{ $featuredNews->title }}</h3>
                <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">{{ $featuredNews->excerpt }}</p>
              </div>
              <a href="{{ route('news.show', $featuredNews) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-accent hover:text-light-primary pt-gutter-xs">
                <span data-design-text-token="label-lg">Baca Selengkapnya</span>
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">arrow_forward</span>
              </a>
            </div>
          </article>
        @endif

        <div class="lg:col-span-6 flex flex-col gap-gutter-md justify-between">
          @foreach ($otherNews as $item)
            <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span data-design-text-token="label-sm" class="font-label text-label-sm px-gutter-sm py-gutter-xs rounded bg-accent-container text-on-accent-container">{{ $item->category }}</span>
                <span data-design-text-token="body-sm" class="font-body text-body-sm text-light-outline tabular-nums">{{ $item->published_at?->translatedFormat('d F Y') }}</span>
              </div>
              <h3 data-design-text-token="headline-sm" class="font-headline text-headline-sm text-light-on-surface">
                <a href="{{ route('news.show', $item) }}" class="hover:text-accent">{{ $item->title }}</a>
              </h3>
              <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant">{{ $item->excerpt }}</p>
            </article>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  <!-- Pusat Bantuan & FAQ Terkategorisasi -->
  <section id="pusat-bantuan" class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-5xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-xl">
      <div class="text-center flex flex-col items-center gap-gutter-sm">
        <span data-design-text-token="label-sm" class="font-label text-label-sm text-accent uppercase">Pusat Bantuan Mahasiswa</span>
        <h2 data-design-text-token="headline-lg" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Pertanyaan yang Sering Diajukan (FAQ)</h2>
        <p data-design-text-token="body-md" class="font-body text-body-md text-light-on-surface-variant max-w-2xl">
          Temukan jawaban cepat seputar pendaftaran, penggunaan LMS, ujian daring, dan administrasi keuangan.
        </p>
      </div>

      <!-- Category Filter Tabs with Article Count Badges (Revisi 2) -->
      <div class="flex items-center gap-gutter-sm overflow-x-auto pb-gutter-xs justify-start lg:justify-center" role="tablist" aria-label="Kategori FAQ">
        <button type="button" role="tab" aria-selected="true" class="faq-tab inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full bg-light-primary text-light-on-primary transition-colors duration-state-change shrink-0" data-cat="all">
          <span data-design-text-token="label-lg" class="font-label text-label-sm lg:text-label-lg">Semua Kategori</span>
          <span data-design-text-token="mono-sm" class="font-mono text-mono-sm px-gutter-sm py-gutter-xs rounded-full bg-light-on-primary/20 text-light-on-primary tabular-nums">{{ $totalPublishedFaqs }}</span>
        </button>
        @foreach ($categories as $category)
          <button type="button" role="tab" aria-selected="false" class="faq-tab inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-accent transition-colors duration-state-change shrink-0" data-cat="{{ $category->slug }}">
            <span data-design-text-token="label-lg" class="font-label text-label-sm lg:text-label-lg">{{ $category->name }}</span>
            <span data-design-text-token="mono-sm" class="font-mono text-mono-sm px-gutter-sm py-gutter-xs rounded-full bg-light-surface-container-low text-light-on-surface-variant tabular-nums">{{ $category->published_count }}</span>
          </button>
        @endforeach
      </div>

      <!-- Accordion Group -->
      <div id="faq-list" data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group" class="flex flex-col gap-gutter-md">
        @foreach ($faqs as $faq)
          @include('partials.faq-item', ['showCategory' => false, 'itemClass' => 'faq-item'])
        @endforeach
      </div>

      <div class="text-center">
        <a href="{{ route('help-center') }}" data-component-id="button-secondary" data-component-type="button" data-component-variant="secondary" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-light-surface-container-lowest text-light-primary border border-light-primary hover:bg-light-primary-container transition-colors duration-state-change">
          <span data-design-text-token="label-lg" class="font-label text-label-lg">Buka Halaman Pusat Bantuan Lengkap</span>
          <span class="material-symbols-outlined text-body-md" aria-hidden="true">open_in_new</span>
        </a>
      </div>
    </div>
  </section>
</main>
@endsection

@push('scripts')
<script>
  (function () {
    const tabs = document.querySelectorAll('.faq-tab');
    const items = document.querySelectorAll('.faq-item');
    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const cat = tab.getAttribute('data-cat');
        tabs.forEach((t) => {
          t.setAttribute('aria-selected', 'false');
          t.classList.remove('bg-light-primary', 'text-light-on-primary');
          t.classList.add('bg-light-surface-container-lowest', 'text-light-on-surface', 'border', 'border-light-outline-variant');
        });
        tab.setAttribute('aria-selected', 'true');
        tab.classList.add('bg-light-primary', 'text-light-on-primary');
        tab.classList.remove('bg-light-surface-container-lowest', 'text-light-on-surface', 'border', 'border-light-outline-variant');
        items.forEach((item) => {
          if (cat === 'all' || item.getAttribute('data-cat') === cat) {
            item.removeAttribute('hidden');
          } else {
            item.setAttribute('hidden', 'true');
          }
        });
      });
    });
  })();
</script>
@endpush
