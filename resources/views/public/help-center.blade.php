@extends('layouts.public')

@section('title', 'Pusat Bantuan & FAQ — Universitas Terbuka Nusantara')

@section('content')
<main class="flex-1">
  <!-- Help Center Header + Prominent Searchbar (Revisi 1) -->
  <section class="bg-light-primary text-light-on-primary py-section-sm">
    <div class="max-w-5xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col items-center text-center gap-gutter-md">
      <span data-design-text-token="label-sm" class="font-label text-label-sm px-gutter-md py-gutter-xs rounded-full bg-accent text-on-accent">Pusat Bantuan Resmi (/pusat-bantuan)</span>
      <h1 data-design-text-token="display-lg" class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-primary">Ada yang Bisa Kami Bantu?</h1>
      <p data-design-text-token="body-lg" class="font-body text-body-md lg:text-body-lg text-light-primary-container max-w-2xl">
        Ketik kata kunci pertanyaan Anda atau pilih kategori di bawah untuk menemukan panduan lengkap perkuliahan jarak jauh.
      </p>

      <form action="{{ route('help-center') }}" method="GET" id="faq-live-search-form" data-component-id="searchbar-standard" data-component-type="searchbar" data-component-variant="standard" role="search" class="w-full max-w-2xl flex items-center gap-gutter-sm p-gutter-xs bg-light-surface-container-lowest border-2 border-accent rounded-md">
        <span class="material-symbols-outlined text-accent pl-gutter-xs lg:pl-gutter-sm shrink-0" aria-hidden="true">search</span>
        <input id="faq-live-input" name="q" value="{{ $query }}" type="search" aria-label="Cari artikel FAQ" placeholder="Ketik kata kunci, misalnya: aktivasi LMS, alih kredit, ujian, atau SPP..." class="w-full min-w-0 border-0 bg-transparent text-body-md text-light-on-surface placeholder:text-light-outline focus:ring-0 py-gutter-sm">
        <button type="submit" aria-label="Cari FAQ" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md lg:px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent hover:bg-light-primary shrink-0 transition-colors duration-state-change">
          <span data-design-text-token="label-lg" class="font-label text-label-sm lg:text-label-lg">Cari FAQ</span>
        </button>
      </form>
    </div>
  </section>

  <!-- Categorized FAQ & Live Search Results -->
  <section class="py-section-sm lg:py-section-lg bg-light-surface">
    <div class="max-w-5xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-xl">

      <!-- Category Filter Tabs with Article Count Badges (Revisi 2) -->
      <div class="flex items-center gap-gutter-sm overflow-x-auto pb-gutter-xs" role="tablist" aria-label="Filter Kategori FAQ">
        <button type="button" role="tab" aria-selected="{{ $categorySlug === 'all' ? 'true' : 'false' }}" data-cat="all" class="pb-tab inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full transition-colors duration-state-change shrink-0 {{ $categorySlug === 'all' ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-accent' }}">
          <span data-design-text-token="label-lg" class="font-label text-label-sm lg:text-label-lg">Semua Kategori</span>
          <span data-design-text-token="mono-sm" class="font-mono text-mono-sm px-gutter-sm py-gutter-xs rounded-full {{ $categorySlug === 'all' ? 'bg-light-on-primary/20 text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant' }} tabular-nums">{{ $totalPublishedFaqs }}</span>
        </button>
        @foreach ($categories as $category)
          <button type="button" role="tab" aria-selected="{{ $categorySlug === $category->slug ? 'true' : 'false' }}" data-cat="{{ $category->slug }}" class="pb-tab inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full transition-colors duration-state-change shrink-0 {{ $categorySlug === $category->slug ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant hover:border-accent' }}">
            <span data-design-text-token="label-lg" class="font-label text-label-sm lg:text-label-lg">{{ $category->name }}</span>
            <span data-design-text-token="mono-sm" class="font-mono text-mono-sm px-gutter-sm py-gutter-xs rounded-full {{ $categorySlug === $category->slug ? 'bg-light-on-primary/20 text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant' }} tabular-nums">{{ $category->published_count }}</span>
          </button>
        @endforeach
      </div>

      <!-- Results Counter -->
      <div class="flex items-center justify-between border-b border-light-outline-variant pb-gutter-sm">
        <span id="faq-result-count" data-design-text-token="body-sm" class="font-body text-body-sm text-light-on-surface-variant tabular-nums">Menampilkan {{ $faqs->count() }} panduan utama</span>
        <span data-design-text-token="label-sm" class="font-label text-label-sm text-accent">Diperbarui Desember 2026</span>
      </div>

      <!-- Accordion List -->
      <div id="faq-list" data-component-id="accordion-group" data-component-type="accordion" data-component-variant="group" class="flex flex-col gap-gutter-md">
        @forelse ($faqs as $faq)
          @include('partials.faq-item', ['showCategory' => true, 'itemClass' => 'pb-faq-item'])
        @empty
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xl text-center flex flex-col items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-light-outline text-display-lg">search_off</span>
            <h2 class="font-headline text-headline-sm text-light-on-surface">Panduan tidak ditemukan</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">Coba kata kunci lain atau pilih kategori berbeda.</p>
            <a href="{{ route('help-center') }}" class="mt-gutter-xs inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-light-primary text-light-on-primary font-label text-label-lg">Tampilkan Semua FAQ</a>
          </div>
        @endforelse
      </div>
    </div>
  </section>
</main>
@endsection

@push('scripts')
<script>
  (function () {
    const input = document.getElementById('faq-live-input');
    const tabs = document.querySelectorAll('.pb-tab');
    const items = document.querySelectorAll('.pb-faq-item');
    const countEl = document.getElementById('faq-result-count');
    let activeCat = @json($categorySlug);

    function filterFaqs() {
      const q = (input ? input.value : '').trim().toLowerCase();
      let visible = 0;
      items.forEach((item) => {
        const catMatch = activeCat === 'all' || item.getAttribute('data-cat') === activeCat;
        const textMatch = !q || item.textContent.toLowerCase().includes(q);
        if (catMatch && textMatch) {
          item.removeAttribute('hidden');
          visible++;
        } else {
          item.setAttribute('hidden', 'true');
        }
      });
      if (countEl) {
        countEl.textContent = 'Menampilkan ' + visible + ' panduan ditemukan';
      }
    }

    if (input) {
      input.addEventListener('input', filterFaqs);
    }
    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        activeCat = tab.getAttribute('data-cat') || 'all';
        tabs.forEach((t) => {
          const selected = t === tab;
          t.setAttribute('aria-selected', String(selected));
          t.classList.remove('bg-light-primary', 'text-light-on-primary', 'bg-light-surface-container-lowest', 'text-light-on-surface', 'border', 'border-light-outline-variant');
          t.classList.add(selected ? 'bg-light-primary' : 'bg-light-surface-container-lowest', selected ? 'text-light-on-primary' : 'text-light-on-surface');
          if (!selected) {
            t.classList.add('border', 'border-light-outline-variant');
          }
          const badge = t.querySelector('.font-mono');
          if (badge) {
            badge.classList.toggle('bg-light-on-primary/20', selected);
            badge.classList.toggle('text-light-on-primary', selected);
            badge.classList.toggle('bg-light-surface-container-low', !selected);
            badge.classList.toggle('text-light-on-surface-variant', !selected);
          }
        });
        filterFaqs();
      });
    });

    filterFaqs();

    // Buka otomatis pertanyaan yang ditautkan (mis. /pusat-bantuan#slug)
    if (window.location.hash) {
      const target = document.getElementById(decodeURIComponent(window.location.hash.slice(1)));
      if (target && target.tagName === 'DETAILS') {
        target.setAttribute('open', '');
        setTimeout(() => target.scrollIntoView({ behavior: 'smooth', block: 'center' }), 100);
      }
    }
  })();
</script>
@endpush
