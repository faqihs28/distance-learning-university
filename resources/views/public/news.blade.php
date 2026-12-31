@extends('layouts.public')

@section('title', 'Arsip Berita & Pengumuman — Universitas Terbuka Nusantara')

@section('content')
<section class="bg-light-primary text-light-on-primary py-section-sm">
  <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-sm">
    <span data-design-text-token="label-sm" class="font-label text-label-sm px-gutter-md py-gutter-xs rounded-full bg-accent text-on-accent w-fit">Kabar Kampus</span>
    <h1 data-design-text-token="display-lg" class="font-headline text-display-lg-mobile lg:text-display-lg">Arsip Berita &amp; Pengumuman</h1>
    <p data-design-text-token="body-lg" class="font-body text-body-lg text-light-primary-container">Informasi akademik, beasiswa, dan pembaruan layanan resmi universitas.</p>
  </div>
</section>

<section class="py-section-sm lg:py-section-lg bg-light-surface">
  <div class="max-w-7xl mx-auto px-page-margin lg:px-gutter-lg flex flex-col gap-gutter-xl">
    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
      <div class="flex items-center gap-gutter-sm overflow-x-auto pb-gutter-xs">
        <a href="{{ route('news') }}" class="px-gutter-md py-gutter-xs rounded-full font-label text-label-sm shrink-0 {{ $selectedCategory === 'all' ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant' }}">Semua</a>
        @foreach ($categories as $cat)
          <a href="{{ route('news', ['kategori' => $cat, 'q' => $query]) }}" class="px-gutter-md py-gutter-xs rounded-full font-label text-label-sm shrink-0 {{ $selectedCategory === $cat ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant' }}">{{ $cat }}</a>
        @endforeach
      </div>
      <form action="{{ route('news') }}" method="GET" role="search" class="flex items-center gap-gutter-xs bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-xs">
        <span class="material-symbols-outlined text-accent pl-gutter-sm" aria-hidden="true">search</span>
        <input type="search" name="q" value="{{ $query }}" placeholder="Cari berita..." class="border-0 bg-transparent text-body-sm focus:ring-0">
        <button type="submit" class="px-gutter-md py-gutter-xs rounded bg-accent text-on-accent font-label text-label-sm">Cari</button>
      </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
      @forelse ($items as $item)
        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col">
          @if ($item->image)
            <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" class="w-full h-44 object-cover">
          @endif
          <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
            <div class="flex items-center justify-between gap-gutter-sm">
              <span class="font-label text-label-sm px-gutter-sm py-gutter-xs rounded bg-accent-container text-on-accent-container">{{ $item->category }}</span>
              <span class="font-body text-body-sm text-light-outline tabular-nums">{{ $item->published_at?->translatedFormat('d F Y') }}</span>
            </div>
            <h2 class="font-headline text-headline-sm text-light-on-surface"><a href="{{ route('news.show', $item) }}" class="hover:text-accent">{{ $item->title }}</a></h2>
            <p class="font-body text-body-md text-light-on-surface-variant flex-1">{{ $item->excerpt }}</p>
            <a href="{{ route('news.show', $item) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-accent hover:text-light-primary">
              Baca Selengkapnya <span class="material-symbols-outlined text-body-sm" aria-hidden="true">arrow_forward</span>
            </a>
          </div>
        </article>
      @empty
        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita yang cocok dengan pencarian Anda.</p>
      @endforelse
    </div>
  </div>
</section>
@endsection
